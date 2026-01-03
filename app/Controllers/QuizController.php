<?php namespace App\Controllers;

use App\Models\QuizModel;
use CodeIgniter\Controller;
use App\Models\AttemptModel;
use App\Models\AttemptAnswerModel;
use App\Models\QuestionModel;
use App\Models\QuestionOptionModel;
class QuizController extends BaseController
{
 protected $quizModel;
    protected $questionModel;
    protected $attemptModel;

    public function __construct()
    {
        $this->quizModel = new QuizModel();
        $this->questionModel = new QuestionModel();
        $this->attemptModel = new AttemptModel();
        helper(['form', 'url', 'text']);
    }

    /**
     * Tampilkan daftar quiz dengan pagination dan pencarian sederhana.
     * URL contoh: /quizzes?page=2&q=latihan
     */
    public function index()
    {
        // ambil query pencarian (opsional)
        $q = $this->request->getGet('q');

        // jumlah item per halaman
        $perPage = 10;

        $builder = $this->quizModel;

        if (!empty($q)) {
            // cari di title atau description
            $builder = $builder->like('title', $q)->orLike('description', $q);
        }

        // ordering terbaru dulu
        $quizzes = $builder->orderBy('created_at', 'DESC')->paginate($perPage);
        $pager = $this->quizModel->pager;

        $data = [
            'title'   => 'Daftar Quiz',
            'quizzes' => $quizzes,
            'pager'   => $pager,
            'q'       => $q,
        ];

        return view('quizzes/index', $data);
    }

    /**
     * Optional: tampilkan detail quiz (link dari daftar)
     */
    public function show($id = null)
    {
        $quiz = $this->quizModel->find($id);
        if (!$quiz) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Quiz dengan ID {$id} tidak ditemukan.");
        }

        return view('quizzes/show', [
            'title' => $quiz['title'],
            'quiz'  => $quiz,
        ]);
    }

    public function start($quizId = null)
    {
        // pastikan user login — Myth/Auth biasanya menyediakan helper user()
        if (! function_exists('user') || ! user()) {
            // atur sesuai route login Anda (Myth/Auth default: 'login')
            return redirect()->to(site_url('login'))->with('error', 'Silakan login untuk memulai quiz.');
        }

        $user = user(); // objek user dari Myth/Auth
        $userId = $user->id ?? $user->user_id ?? null;

        // cek quiz
        $quiz = $this->quizModel->find($quizId);
        if (!$quiz) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Quiz tidak ditemukan.");
        }

        // ambil soal pertama (order ASC)
        $firstQuestion = $this->questionModel
                              ->where('quiz_id', $quizId)
                              ->orderBy('order', 'ASC')
                              ->first();

        // buat attempt baru
        $attemptData = [
            'user_id' => $userId,
            'quiz_id' => $quizId,
            'status'  => 'in_progress',
            'score'   => null,
            'started_at' => date('Y-m-d H:i:s'),
            'current_question_id' => $firstQuestion ? $firstQuestion['id'] : null,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        $attemptId = $this->attemptModel->insert($attemptData);
        if (!$attemptId) {
            return redirect()->back()->with('error', 'Gagal membuat attempt.');
        }

        // redirect ke tampilan soal pertama pada attempt
        if ($firstQuestion) {
            return redirect()->to(site_url("attempts/{$attemptId}/question/{$firstQuestion['id']}"));
        }

        // jika tidak ada soal
        return redirect()->to(site_url('quizzes/'.$quizId))->with('warning', 'Quiz belum memiliki soal.');
    }
}
