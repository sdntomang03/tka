<?php namespace App\Models;

use CodeIgniter\Model;

class AttemptAnswerModel extends Model
{
    protected $table            = 'attempt_answers';
    protected $primaryKey       = 'id';
    protected $allowedFields    = [
        'attempt_id', 'question_id', 'answer',
        'is_correct', 'score_awarded',
        'answered_at', 'meta'
    ];

    public function saveAnswer($attemptId, $questionId, $data)
    {
        $existing = $this->where([
            'attempt_id'   => $attemptId,
            'question_id'  => $questionId
        ])->first();

        if ($existing) {
            return $this->update($existing['id'], $data);
        }

        return $this->insert($data);
    }
}
