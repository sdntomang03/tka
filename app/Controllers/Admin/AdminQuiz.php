<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\QuizModel;

class AdminQuiz extends BaseController
{
    protected $model;
    protected $rules = [
        'title' => 'required|min_length[3]|max_length[255]',
        'description' => 'permit_empty|max_length[1000]',
        'time_limit_seconds' => 'required|integer',
        'settings' => 'permit_empty'
    ];

    public function __construct()
    {
        // Jika belum login → redirect ke login
        if (!logged_in()) {
            return redirect()->to('/login')->with('error', 'Silakan login dulu.');
        }

        // Jika bukan admin → lempar ke halaman utama
        if (!in_groups('admin')) {
            return redirect()->to('/login')->with('error', 'Anda tidak punya akses admin.');
        }
        $this->model = new QuizModel();
        helper(['form', 'url']);
    }

    /**
     * Index - show list + modals
     */
    public function index()
    {
        $perPage = 10;
        $quizzes = $this->model->orderBy('created_at', 'DESC')->paginate($perPage);
        $data = [
            'quizzes' => $quizzes,
            'pager' => $this->model->pager,
        ];
        return view('layouts/admin', $data + ['content' => 'admin/quiz/index']);
        // layout will render the content view
    }

    /**
     * Store new quiz (POST)
     */
    public function store()
    {
        if (! $this->validate($this->rules)) {
            // open create modal and keep old input + errors
            return redirect()->to(base_url('admin/quiz'))
                ->withInput()
                ->with('errors', $this->validator->getErrors())
                ->with('open_modal', 'create');
        }

        $data = [
            'title' => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'time_limit_seconds' => (int) $this->request->getPost('time_limit_seconds'),
            'settings' => $this->request->getPost('settings') ?: null,
        ];

        $this->model->insert($data);

        return redirect()->to(base_url('admin/quiz'))->with('success', 'Quiz berhasil dibuat.');
    }

    /**
     * Update (POST)
     */
    public function update($id = null)
    {
        if (! $id) {
            return redirect()->to(base_url('admin/quiz'))->with('error', 'ID tidak disertakan.');
        }

        if (! $this->validate($this->rules)) {
            // redirect to index, open edit modal for this id, and keep old input + errors
            return redirect()->to(base_url('admin/quiz'))
                ->withInput()
                ->with('errors', $this->validator->getErrors())
                ->with('open_modal', 'edit_' . $id);
        }

        $quiz = $this->model->find($id);
        if (! $quiz) {
            return redirect()->to(base_url('admin/quiz'))->with('error', 'Quiz tidak ditemukan.');
        }

        $data = [
            'title' => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'time_limit_seconds' => (int) $this->request->getPost('time_limit_seconds'),
            'settings' => $this->request->getPost('settings') ?: null,
        ];

        $this->model->update($id, $data);

        return redirect()->to(base_url('admin/quiz'))->with('success', 'Quiz berhasil diperbarui.');
    }

    /**
     * Soft delete (POST)
     */
    public function delete($id = null)
    {
        if (! $id) {
            return redirect()->to(base_url('admin/quiz'))->with('error', 'ID tidak disertakan.');
        }

        $quiz = $this->model->find($id);
        if (! $quiz) {
            return redirect()->to(base_url('admin/quiz'))->with('error', 'Quiz tidak ditemukan.');
        }

        $this->model->delete($id);

        return redirect()->to(base_url('admin/quiz'))->with('success', 'Quiz berhasil dihapus.');
    }

    /**
     * Restore soft-deleted
     */
    public function restore($id = null)
    {
        if (! $id) {
            return redirect()->to(base_url('admin/quiz'))->with('error', 'ID tidak disertakan.');
        }

        // Temporarily disable protection to update deleted_at
        $this->model->protect(false);
        $restored = $this->model->set(['deleted_at' => null])->where('id', $id)->update();
        $this->model->protect(true);

        if ($restored) {
            return redirect()->to(base_url('admin/quiz'))->with('success', 'Quiz berhasil direstore.');
        }

        return redirect()->to(base_url('admin/quiz'))->with('error', 'Gagal merestore quiz.');
    }

    /**
     * Show single quiz (separate view)
     */
    public function show($id = null)
    {
        // load quiz
        $quiz = $this->model->find($id);
        if (! $quiz) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Quiz tidak ditemukan: ' . $id);
        }

        // load QuestionModel dan ambil soal untuk quiz ini
        $questionModel = new \App\Models\QuestionModel();
        $questions = $questionModel->getByQuiz($id);

        // prepare array yang menyatukan question + extra data tergantung tipe
        $questionsWithExtras = [];

        // models yang perlu
        $optionModel = new \App\Models\QuestionOptionModel();
        $pairModel   = new \App\Models\MatchingPairModel();

        foreach ($questions as $q) {
            $item = [
                'question' => $q,
                'extras'   => null, // will hold options or pairs etc.
            ];

            switch ($q['type']) {
                case 'multiple_choice':
                case 'single_choice':
                case 'multiple_answer':
                    $options = $optionModel->getByQuestion($q['id']);
                    $item['extras'] = [
                        'options' => $options,
                    ];
                    break;

                case 'matching':
                    $pairs = $pairModel->getByQuestion($q['id']);
                    $item['extras'] = [
                        'pairs' => $pairs,
                    ];
                    break;

                // bisa ditambah tipe lain (true_false, essay, fill-in) dan modelnya bila perlu
                default:
                    $item['extras'] = null;
                    break;
            }

            $questionsWithExtras[] = $item;
        }

        // render view show dengan data quiz + questionsWithExtras
        return view('layouts/admin', [
            'content'   => 'admin/quiz/show',
            'quiz'      => $quiz,
            'questions' => $questionsWithExtras,
        ]);
    }


    /**
     * Simple API index JSON
     */
    public function apiIndex()
    {
        $quizzes = $this->model->orderBy('created_at', 'DESC')->findAll();
        return $this->response->setJSON($quizzes);
    }
}
