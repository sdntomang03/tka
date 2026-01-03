<?php namespace App\Models;

use CodeIgniter\Model;

class MatchingPairModel extends Model
{
    protected $table            = 'matching_pairs';
    protected $primaryKey       = 'id';
    protected $allowedFields    = [
        'question_id', 'left_text', 'left_media',
        'right_text', 'right_media', 'order'
    ];

    public function getByQuestion($questionId)
    {
        return $this->where('question_id', $questionId)
                    ->orderBy('order', 'ASC')
                    ->findAll();
    }
}
