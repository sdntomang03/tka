<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use Myth\Auth\Models\UserModel;
use Myth\Auth\Entities\User;

class UserController extends BaseController
{
    protected $userModel;
    protected $db;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->db = \Config\Database::connect();
    }





    // --- EDIT USER ---
    public function edit($id)
    {
        $user = $this->userModel->find($id);
        if (!$user) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();

        // Ambil grup user saat ini
        $userGroup = $this->db->table('auth_groups_users')
            ->where('user_id', $id)
            ->get()->getRow();

        $groups = $this->db->table('auth_groups')->get()->getResultArray();

        return view('admin/users/edit', [
            'title' => 'Edit User',
            'user'  => $user,
            'groups' => $groups,
            'currentGroup' => $userGroup ? $userGroup->group_id : null
        ]);
    }

    public function update($id)
    {
        $rules = [
            'username' => "required|alpha_numeric_space|min_length[3]|is_unique[users.username,id,{$id}]",
            'email'    => "required|valid_email|is_unique[users.email,id,{$id}]",
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Update data dasar
        $data = [
            'username' => $this->request->getPost('username'),
            'email'    => $this->request->getPost('email'),
        ];

        // Jika password diisi, update password
        if ($this->request->getPost('password')) {
            $data['password'] = $this->request->getPost('password');
        }

        $this->userModel->update($id, $data);

        // Update Group (Hapus yang lama, masukkan yang baru)
        $this->db->table('auth_groups_users')->where('user_id', $id)->delete();
        $this->db->table('auth_groups_users')->insert([
            'group_id' => $this->request->getPost('group'),
            'user_id'  => $id
        ]);

        return redirect()->to('/admin/users')->with('success', 'User berhasil diperbarui.');
    }

    // --- DELETE USER ---
    public function delete($id)
    {
        // Myth/Auth mendukung soft delete jika dikonfigurasi, 
        // tapi ini akan menghapus permanen dari tabel users & groups_users
        $this->db->table('auth_groups_users')->where('user_id', $id)->delete();
        $this->userModel->delete($id);

        return redirect()->to('/admin/users')->with('success', 'User berhasil dihapus.');
    }
    public function index()
    {
        // Mengambil semua user beserta grup/role-nya
        // Myth/Auth menyimpan user di tabel 'users'
        $users = $this->userModel->select('users.id, users.username, users.email, users.active, auth_groups.name as role')
            ->join('auth_groups_users', 'auth_groups_users.user_id = users.id', 'left')
            ->join('auth_groups', 'auth_groups.id = auth_groups_users.group_id', 'left')
            ->findAll();

        $data = [
            'title' => 'Daftar Pengguna',
            'users' => $users
        ];

        return view('admin/users/index', $data);
    }
    public function toggleActive($id)
    {
        $user = $this->userModel->find($id);
        if (!$user) {
            return redirect()->back()->with('error', 'User tidak ditemukan.');
        }

        // Toggle status: jika 1 jadi 0, jika 0 jadi 1
        $newStatus = $user->active ? 0 : 1;

        $this->userModel->update($id, ['active' => $newStatus]);

        $statusText = $newStatus ? 'diaktifkan' : 'dinonaktifkan';
        return redirect()->back()->with('success', "User {$user->username} berhasil {$statusText}.");
    }

    // Menampilkan halaman form tambah user
    public function create()
    {
        // Ambil semua grup/role yang tersedia di database Myth/Auth
        $groups = $this->db->table('auth_groups')->get()->getResultArray();

        $data = [
            'title'  => 'Tambah User Baru',
            'groups' => $groups
        ];

        return view('admin/users/create', $data);
    }

    // Memproses penyimpanan data user baru
    public function store()
    {
        // 1. Validasi Input
        $rules = [
            'username' => 'required|alpha_numeric_space|min_length[3]|is_unique[users.username]',
            'email'    => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|strong_password',
            'group'    => 'required'
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // 2. Siapkan Entity User dari Myth/Auth
        $user = new \Myth\Auth\Entities\User([
            'username' => $this->request->getPost('username'),
            'email'    => $this->request->getPost('email'),
            'password' => $this->request->getPost('password'),
            'active'   => 1, // Otomatis aktif saat dibuat oleh admin
        ]);

        // 3. Simpan User dan sekaligus masukkan ke Group (Role)
        // withGroup() adalah helper Myth/Auth untuk mapping ke tabel auth_groups_users
        if ($this->userModel->withGroup($this->request->getPost('group'))->insert($user)) {
            return redirect()->to('/admin/users')->with('success', 'User baru berhasil dibuat.');
        }

        return redirect()->back()->withInput()->with('error', 'Gagal menambahkan user.');
    }
}
