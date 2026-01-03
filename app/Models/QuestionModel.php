<?php namespace App\Models;

use CodeIgniter\Model;

class QuestionModel extends Model
{
    protected $table            = 'questions';
    protected $primaryKey       = 'id';
    protected $allowedFields    = [
        'quiz_id', 'type', 'title', 'stem', 'media_url',
        'points', 'order', 'meta',
        'created_at', 'updated_at', 'deleted_at'
    ];

    protected $useSoftDeletes   = true;
    protected $useTimestamps    = true;

    public function getByQuiz($quizId)
    {
        return $this->where('quiz_id', $quizId)->orderBy('order', 'ASC')->findAll();
    }
}
