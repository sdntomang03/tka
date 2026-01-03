<?php namespace App\Models;

use CodeIgniter\Model;

class AttemptModel extends Model
{
    protected $table            = 'attempts';
    protected $primaryKey       = 'id';
    protected $allowedFields    = [
        'user_id', 'quiz_id', 'status', 'score',
        'started_at', 'finished_at',
        'current_question_id', 'meta',
        'created_at', 'updated_at'
    ];

    protected $useTimestamps = true;
}
