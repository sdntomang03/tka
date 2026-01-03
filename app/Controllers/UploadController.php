<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class UploadController extends BaseController
{
    /**
     * Menangani upload gambar dari Summernote.
     */
    public function summernote()
    {
        // Dapatkan layanan request dan validation
        $request = \Config\Services::request();
        $validation = \Config\Services::validation();

        // Aturan validasi untuk gambar
        $rules = [
            'image' => 'uploaded[image]|is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png,image/gif]|max_size[image,2048]',
        ];

        // Pesan error kustom
        $messages = [
            'image' => [
                'uploaded'  => 'Harus ada gambar yang diunggah.',
                'is_image'  => 'File yang diunggah harus berupa gambar.',
                'mime_in'   => 'Format gambar harus jpg, jpeg, png, atau gif.',
                'max_size'  => 'Ukuran gambar maksimal 2MB.',
            ],
        ];

        // Jalankan validasi
        if (!$this->validate($rules, $messages)) {
            // Jika validasi gagal, kirim respons error
            return $this->response->setJSON([
                'success'   => false,
                'error'     => $validation->getError('image'),
                'csrf_hash' => csrf_hash() // Kirim hash CSRF baru
            ]);
        }

        // Dapatkan file gambar dari request
        $file = $request->getFile('image');

        // Pastikan file valid dan belum dipindahkan
        if ($file->isValid() && !$file->hasMoved()) {

            // Buat nama file acak baru
            $newName = $file->getRandomName();

            // Tentukan path upload (di dalam folder /public)
            // Pastikan folder ini ada dan writable
            $uploadPath = FCPATH . 'uploads/images';

            try {
                // Pindahkan file ke direktori tujuan
                if ($file->move($uploadPath, $newName)) {

                    // Dapatkan URL gambar yang bisa diakses publik
                    $url = base_url('uploads/images/' . $newName);

                    // Kirim respons sukses
                    return $this->response->setJSON([
                        'success'   => true,
                        'url'       => $url,
                        'csrf_hash' => csrf_hash() // Kirim hash CSRF baru
                    ]);
                }
            } catch (\Exception $e) {
                // Tangani jika ada error saat pemindahan file
                return $this->response->setJSON([
                    'success'   => false,
                    'error'     => 'Gagal memindahkan file: ' . $e->getMessage(),
                    'csrf_hash' => csrf_hash()
                ]);
            }
        }

        // Jika terjadi error yang tidak terduga
        return $this->response->setJSON([
            'success'   => false,
            'error'     => 'Terjadi kesalahan server yang tidak diketahui.',
            'csrf_hash' => csrf_hash()
        ]);
    }
}
