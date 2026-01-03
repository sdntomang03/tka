<?php
// File: app/Controllers/Admin/AdminQuestion.php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\QuestionModel;
use App\Models\QuestionOptionModel;
use App\Models\MatchingPairModel;

class AdminQuestion extends BaseController
{
    protected $questionModel;
    protected $optionModel;
    protected $matchingModel;

    public function __construct()
    {
        $this->questionModel = new QuestionModel();
        $this->optionModel = new QuestionOptionModel();
        $this->matchingModel = new MatchingPairModel();
        helper(['form', 'url']);
    }

    // Show create form
    public function create()
    {
        // jika perlu, kirim data quiz seleksi (misal ?quiz_id=1)
        $quizId = $this->request->getGet('quiz_id') ?? null;

        return view('admin/question/create', ['quiz_id' => $quizId]);
    }

    // Persist new question + related options/pairs
    public function store()
    {
        $post = $this->request->getPost();

        // Basic validation
        $rules = [
            'quiz_id' => 'required|integer',
            'type' => 'required',
            'stem' => 'permit_empty',
            'points' => 'required|numeric'
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // mapping default title berdasarkan tipe
        $defaultTitles = [
            'single'   => 'Pilihan tunggal',
            'multiple' => 'Pilihan ganda (komplek)',
            'truefalse' => 'Benar / Salah',
            'isian'    => 'Isian (free text)',
            'matching' => 'Matching (pasangan)'
        ];

        // pastikan type ada dan valid
        $type = $post['type'] ?? 'single';
        if (! array_key_exists($type, $defaultTitles)) {
            $type = 'single';
        }
        $title = $defaultTitles[$type];
        $quizId = (int) $post['quiz_id'];

        // Hitung order untuk question baru:
        // ambil nilai order terbesar untuk quiz_id ini, lalu +1
        // jika belum ada, gunakan 1 (atau 0 jika mau mulai dari 0 — di sini saya pakai +1 sehingga dimulai dari 1)
        $maxRow = $this->questionModel
            ->select('MAX(`order`) AS max_order')
            ->where('quiz_id', $quizId)
            ->get()
            ->getRowArray();

        $maxOrder = isset($maxRow['max_order']) && $maxRow['max_order'] !== null ? (int)$maxRow['max_order'] : 0;
        $newOrder = $maxOrder + 1;
        $data = [
            'quiz_id' => (int)$post['quiz_id'],
            'type' => $post['type'],
            'title' => $title,
            'stem' => $post['stem'] ?? null,
            'points' => (float)$post['points'],
            'order' => $newOrder,
        ];

        $this->questionModel->insert($data);
        $qid = $this->questionModel->getInsertID();

        // handle options or matching pairs according to type
        // helper kecil untuk menghasilkan label A, B, ..., Z, AA, AB, ...
        if (! function_exists('optionLabel')) {
            function optionLabel(int $index): string
            {
                $label = '';
                while ($index >= 0) {
                    $label = chr($index % 26 + 65) . $label;
                    $index = intval($index / 26) - 1;
                }
                return $label;
            }
        }

        if (in_array($post['type'], ['single', 'multiple', 'truefalse', 'truefalse_simple'])) {
            // expect option_text[] (text), option_correct[] (indices or ids)
            $opts = $post['option_text'] ?? [];
            $correct = $post['option_correct'] ?? [];

            $order = 0; // untuk menyimpan order berurutan tanpa celah (skip jika text kosong)
            foreach ($opts as $i => $text) {
                $text = trim($text);
                if ($text === '') continue; // lewati opsi kosong

                $row = [
                    'question_id' => $qid,
                    // label otomatis: A, B, C, ..., Z, AA, AB, ...
                    'label' => optionLabel($order),
                    'text' => $text,
                    // is_correct masih mengacu pada index asli $i (sesuai apa yang dikirim di form)
                    'is_correct' => in_array((string)$i, (array)$correct, true) ? 1 : 0,
                    'order' => $order,
                ];

                $this->optionModel->insert($row);
                $order++;
            }
        } elseif ($post['type'] === 'matching') {
            // expect pairs as arrays left_text[] right_text[]
            $lefts = $post['left_text'] ?? [];
            $rights = $post['right_text'] ?? [];
            foreach ($lefts as $i => $lt) {
                $lt = trim($lt);
                $rt = isset($rights[$i]) ? trim($rights[$i]) : '';
                if ($lt === '' && $rt === '') continue;
                $this->matchingModel->insert([
                    'question_id' => $qid,
                    'left_text' => $lt,
                    'right_text' => $rt,
                    'order' => $i,
                ]);
            }
        }

        return redirect()->to(site_url('admin/quiz/show/' . (int)$post['quiz_id']))->with('success', 'Soal berhasil dibuat.');
    }
    // app/Controllers/Admin/AdminQuestion.php
    public function ckeditor()
    {
        // 1. Dapatkan layanan request dan validation
        $request = service('request');
        $validation = service('validation');

        // 2. Aturan validasi (penting!)
        // File akan datang dengan nama 'upload' (sesuai JS Anda)
        $rules = [
            'upload' => 'uploaded[upload]|is_image[upload]|mime_in[upload,image/jpg,image/jpeg,image/png,image/gif]|max_size[upload,2048]',
        ];

        $messages = [
            'upload' => [
                'uploaded' => 'Gambar wajib diunggah.',
                'is_image' => 'File harus berupa gambar.',
                'mime_in'  => 'Format gambar harus jpg, jpeg, png, atau gif.',
                'max_size' => 'Ukuran gambar maksimal 2MB.',
            ],
        ];

        // 3. Validasi file
        if (!$this->validate($rules, $messages)) {
            // Jika validasi gagal, kirim error
            // Format respons error CKEditor/Summernote
            return $this->response->setJSON([
                'error' => [
                    'message' => $validation->getError('upload')
                ],
                'csrf_hash' => csrf_hash() // Kirim hash CSRF baru
            ]);
        }

        // 4. Dapatkan file
        $file = $request->getFile('upload');

        if (!$file->isValid() || $file->hasMoved()) {
            return $this->response->setJSON([
                'error' => [
                    'message' => 'Terjadi kesalahan pada file.'
                ],
                'csrf_hash' => csrf_hash()
            ]);
        }

        // 5. Buat nama acak dan pindahkan file
        $newName = $file->getRandomName();
        // Pastikan folder ini ada dan writable!
        $uploadPath = FCPATH . 'uploads/images';

        try {
            $file->move($uploadPath, $newName);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'error' => [
                    'message' => 'Gagal memindahkan file: ' . $e->getMessage()
                ],
                'csrf_hash' => csrf_hash()
            ]);
        }

        // 6. Kirim respons sukses
        // Format respons sukses CKEditor/Summernote
        return $this->response->setJSON([
            'url'       => base_url('uploads/images/' . $newName),
            'default'   => base_url('uploads/images/' . $newName),
            'csrf_hash' => csrf_hash() // Kirim hash CSRF baru
        ]);
    }

    public function delete($id)
    {
        try {
            // Cari question beserta quiz_id untuk redirect
            $question = $this->questionModel->find($id);

            if (!$question) {
                return redirect()->back()->with('error', 'Soal tidak ditemukan.');
            }

            $quizId = $question['quiz_id'];

            // Mulai transaction untuk memastikan konsistensi data
            $this->questionModel->db->transBegin();

            // Hapus question itu sendiri
            $this->questionModel->delete($id, true);

            // Reorder questions setelah penghapusan
            $this->reorderQuestions($quizId);

            // Commit transaction
            $this->questionModel->db->transCommit();

            return redirect()->to(site_url('admin/quiz/show/' . $quizId))
                ->with('success', 'Soal berhasil dihapus.');
        } catch (\Exception $e) {
            // Rollback transaction jika ada error
            $this->questionModel->db->transRollback();

            log_message('error', 'Error deleting question: ' . $e->getMessage());

            return redirect()->back()->with('error', 'Terjadi kesalahan saat menghapus soal: ' . $e->getMessage());
        }
    }
    private function reorderQuestions($quizId)
    {
        // Ambil semua questions untuk quiz ini, diurutkan oleh order
        $questions = $this->questionModel
            ->where('quiz_id', $quizId)
            ->orderBy('order', 'ASC')
            ->findAll();

        // Update order secara sequential
        $order = 1;
        foreach ($questions as $question) {
            $this->questionModel->update($question['id'], ['order' => $order]);
            $order++;
        }
    }


    /**
     * Handle options update for single/multiple/truefalse questions
     */
    private function handleOptionsUpdate($questionId, $post)
    {
        $opts = $post['option_text'] ?? [];
        $correct = $post['option_correct'] ?? [];

        $order = 0;
        foreach ($opts as $i => $text) {
            $text = trim($text);
            if ($text === '') continue;

            $row = [
                'question_id' => $questionId,
                'label' => $this->optionLabel($order),
                'text' => $text,
                'is_correct' => in_array((string)$i, (array)$correct, true) ? 1 : 0,
                'order' => $order,
            ];

            $this->optionModel->insert($row);
            $order++;
        }
    }

    /**
     * Handle matching pairs update
     */
    private function handleMatchingUpdate($questionId, $post)
    {
        $lefts = $post['left_text'] ?? [];
        $rights = $post['right_text'] ?? [];

        foreach ($lefts as $i => $lt) {
            $lt = trim($lt);
            $rt = isset($rights[$i]) ? trim($rights[$i]) : '';
            if ($lt === '' && $rt === '') continue;

            $this->matchingModel->insert([
                'question_id' => $questionId,
                'left_text' => $lt,
                'right_text' => $rt,
                'order' => $i,
            ]);
        }
    }

    /**
     * Handle isian (free text) update
     */
    private function handleIsianUpdate($questionId, $post)
    {
        $opts = $post['option_text'] ?? [];

        $order = 0;
        foreach ($opts as $i => $text) {
            $text = trim($text);
            if ($text === '') continue;

            $row = [
                'question_id' => $questionId,
                'label' => 'KEY_' . ($order + 1),
                'text' => $text,
                'is_correct' => 1, // Semua kunci isian dianggap benar
                'order' => $order,
            ];

            $this->optionModel->insert($row);
            $order++;
        }
    }

    /**
     * Delete related data based on question type
     */
    private function deleteRelatedData($questionId, $questionType)
    {
        switch ($questionType) {
            case 'single':
            case 'multiple':
            case 'truefalse':
            case 'truefalse_simple':
            case 'isian':
                $this->optionModel->where('question_id', $questionId)->delete();
                break;

            case 'matching':
                $this->matchingModel->where('question_id', $questionId)->delete();
                break;
        }
    }

    /**
     * Helper function untuk generate option label
     */
    private function optionLabel(int $index): string
    {
        $label = '';
        while ($index >= 0) {
            $label = chr($index % 26 + 65) . $label;
            $index = intval($index / 26) - 1;
        }
        return $label;
    }

    public function edit($id)
    {
        // Cari question
        $question = $this->questionModel->find($id);

        if (!$question) {
            return redirect()->back()->with('error', 'Soal tidak ditemukan.');
        }

        // Ambil data terkait berdasarkan tipe soal
        $relatedData = [];

        if (in_array($question['type'], ['single', 'multiple', 'truefalse', 'truefalse_simple'])) {
            $relatedData['options'] = $this->optionModel->where('question_id', $id)->orderBy('order')->findAll();
        } elseif ($question['type'] === 'matching') {
            $relatedData['pairs'] = $this->matchingModel->where('question_id', $id)->orderBy('order')->findAll();
        } elseif ($question['type'] === 'isian') {
            $relatedData['options'] = $this->optionModel->where('question_id', $id)->orderBy('order')->findAll();
        }

        $data = [
            'content' => 'admin/question/edit',
            'question' => $question,
            'relatedData' => $relatedData,
            'quiz_id' => $question['quiz_id'] // Tambahkan quiz_id untuk link kembali
        ];

        return view('admin/question/edit', $data);
    }
    public function update($id)
    {


        $post = $this->request->getPost();

        // Basic validation
        $rules = [
            'quiz_id' => 'required|integer',
            'type' => 'required',
            'stem' => 'permit_empty',
            'points' => 'required|numeric'
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // pastikan soal ada
        $question = $this->questionModel->find($id);
        if (! $question) {
            return redirect()->back()->with('error', 'Soal tidak ditemukan.');
        }

        // mapping default title berdasarkan tipe
        $defaultTitles = [
            'single'   => 'Pilihan tunggal',
            'multiple' => 'Pilihan ganda (komplek)',
            'truefalse' => 'Benar / Salah',
            'isian'    => 'Isian (free text)',
            'matching' => 'Matching (pasangan)'
        ];

        $type = $post['type'] ?? 'single';
        if (! array_key_exists($type, $defaultTitles)) {
            $type = 'single';
        }
        $title = $defaultTitles[$type];
        $quizId = (int) $post['quiz_id'];

        // Jika quiz_id berubah, hitung order baru untuk quiz tujuan
        $orderToSet = $question['order'];
        if ((int)$question['quiz_id'] !== $quizId) {
            $maxRow = $this->questionModel
                ->select('MAX(`order`) AS max_order')
                ->where('quiz_id', $quizId)
                ->get()
                ->getRowArray();

            $maxOrder = isset($maxRow['max_order']) && $maxRow['max_order'] !== null ? (int)$maxRow['max_order'] : 0;
            $orderToSet = $maxOrder + 1;
        }

        $data = [
            'quiz_id' => $quizId,
            'type' => $type,
            'title' => $title,
            'stem' => $post['stem'] ?? null,
            'points' => (float)$post['points'],
            'order' => $orderToSet,
        ];

        // helper untuk label opsi
        if (! function_exists('optionLabel')) {
            function optionLabel(int $index): string
            {
                $label = '';
                while ($index >= 0) {
                    $label = chr($index % 26 + 65) . $label;
                    $index = intval($index / 26) - 1;
                }
                return $label;
            }
        }

        // gunakan transaksi agar perubahan konsisten
        $db = \Config\Database::connect();
        $db->transStart();

        try {
            // update data soal
            $this->questionModel->update($id, $data);

            // hapus opsi/matching lama
            $this->optionModel->where('question_id', $id)->delete();
            $this->matchingModel->where('question_id', $id)->delete();

            // handle options or matching pairs according to type
            if (in_array($type, ['single', 'multiple', 'truefalse', 'truefalse_simple'])) {
                $opts = $post['option_text'] ?? [];
                $correct = $post['option_correct'] ?? [];

                $order = 0;
                foreach ($opts as $i => $text) {
                    $text = trim($text);
                    if ($text === '') continue; // lewati opsi kosong

                    $row = [
                        'question_id' => $id,
                        'label' => optionLabel($order),
                        'text' => $text,
                        'is_correct' => in_array((string)$i, (array)$correct, true) ? 1 : 0,
                        'order' => $order,
                    ];

                    $this->optionModel->insert($row);
                    $order++;
                }
            } elseif ($type === 'matching') {
                $lefts = $post['left_text'] ?? [];
                $rights = $post['right_text'] ?? [];
                foreach ($lefts as $i => $lt) {
                    $lt = trim($lt);
                    $rt = isset($rights[$i]) ? trim($rights[$i]) : '';
                    if ($lt === '' && $rt === '') continue;
                    $this->matchingModel->insert([
                        'question_id' => $id,
                        'left_text' => $lt,
                        'right_text' => $rt,
                        'order' => $i,
                    ]);
                }
            } elseif ($type === 'isian') {
                // PERBAIKAN: Handle tipe isian
                $keys = $post['option_text'] ?? [];
                $order = 0;
                foreach ($keys as $text) {
                    $text = trim($text);
                    if ($text === '') continue;

                    $this->optionModel->insert([
                        'question_id' => $id,
                        'label' => optionLabel($order),
                        'text' => $text,
                        'is_correct' => 1, // Semua kunci isian dianggap benar
                        'order' => $order,
                    ]);
                    $order++;
                }
            }

            $db->transComplete();

            if ($db->transStatus() === false) {
                return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan saat menyimpan perubahan soal.');
            }

            return redirect()->to(site_url('admin/quiz/show/' . $quizId))->with('success', 'Soal berhasil diperbarui.');
        } catch (\Exception $e) {
            $db->transRollback();
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
