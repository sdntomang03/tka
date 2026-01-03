<?php namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\QuizAttemptModel;
use App\Models\QuizAnswerModel;
use CodeIgniter\HTTP\ResponseInterface;

class AttemptController extends BaseController
{
    protected $attemptModel;
    protected $answerModel;

    public function __construct()
    {
        $this->attemptModel = new QuizAttemptModel();
        $this->answerModel  = new QuizAnswerModel();
    }

    // POST /api/attempts/create
    public function create()
    {
        // authentication: using Myth/Auth session
        $user = auth()->user();
        $userId = $user ? $user->id : null;

        $payload = $this->request->getJSON(true) ?? [];
        $quiz_id = $payload['quiz_id'] ?? $this->request->getPost('quiz_id');

        if (!$quiz_id) {
            return $this->response->setStatusCode(400)->setJSON(['error'=>'quiz_id is required']);
        }

        // create unique attempt_key (client also keeps it)
        $attemptKey = bin2hex(random_bytes(16));

        $data = [
            'quiz_id'     => (int)$quiz_id,
            'user_id'     => $userId,
            'attempt_key' => $attemptKey,
            'status'      => 'in_progress',
            'started_at'  => date('Y-m-d H:i:s'),
            'meta'        => json_encode(['client'=>$this->request->getUserAgent()->getAgentString()]),
        ];

        $id = $this->attemptModel->insert($data);
        $attempt = $this->attemptModel->find($id);

        return $this->response->setStatusCode(201)->setJSON(['attempt'=>$attempt]);
    }

    // GET /api/attempts/{attempt_key}
    public function getAttempt($attempt_key = null)
    {
        if (!$attempt_key) return $this->failNotFound('attempt_key required');
        $attempt = $this->attemptModel->where('attempt_key', $attempt_key)->first();
        if (!$attempt) return $this->failNotFound('attempt not found');
        return $this->response->setJSON(['attempt'=>$attempt]);
    }

    // POST /api/attempts/{attempt_key}/answer  body: question_id, answer_key (optional), value
    public function saveAnswer($attempt_key = null)
    {
        if (!$attempt_key) return $this->failNotFound('attempt_key required');

        $attempt = $this->attemptModel->where('attempt_key', $attempt_key)->first();
        if (!$attempt) return $this->failNotFound('attempt not found');

        $json = $this->request->getJSON(true);
        $question_id = $json['question_id'] ?? $this->request->getPost('question_id');
        $answer_key  = $json['answer_key']  ?? $this->request->getPost('answer_key');
        $value       = $json['value']       ?? $this->request->getPost('value');
        $is_flagged  = isset($json['is_flagged']) ? (int)$json['is_flagged'] : (int)$this->request->getPost('is_flagged', FILTER_SANITIZE_NUMBER_INT);

        if (!$question_id) return $this->failValidationErrors('question_id required');

        $data = [
            'attempt_id'  => $attempt['id'],
            'question_id' => (int)$question_id,
            'answer_key'  => $answer_key ?? null,
            'value'       => is_array($value) ? json_encode($value) : (string)$value,
            'is_flagged'  => $is_flagged ? 1 : 0,
        ];

        try {
            $this->answerModel->upsertAnswer($data);
            return $this->response->setJSON(['ok'=>true]);
        } catch (\Exception $e) {
            return $this->failServerError('DB error: '.$e->getMessage());
        }
    }

    // POST /api/attempts/{attempt_key}/finish
    public function finish($attempt_key = null)
    {
        if (!$attempt_key) return $this->failNotFound('attempt_key required');
        $attempt = $this->attemptModel->where('attempt_key', $attempt_key)->first();
        if (!$attempt) return $this->failNotFound('attempt not found');

        $this->attemptModel->update($attempt['id'], [
            'status' => 'submitted',
            'ended_at' => date('Y-m-d H:i:s'),
        ]);

        return $this->response->setJSON(['ok'=>true]);
    }
  

}
