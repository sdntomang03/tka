<?php namespace App\Models;

use CodeIgniter\Model;

class QuestionOptionModel extends Model
{
    protected $table            = 'question_options';
    protected $primaryKey       = 'id';
    protected $allowedFields    = [
        'question_id', 'label', 'text', 'media_url',
        'is_correct', 'order', 'meta'
    ];

    public function getByQuestion($questionId)
    {
        return $this->where('question_id', $questionId)
                    ->orderBy('order', 'ASC')
                    ->findAll();
    }
}
