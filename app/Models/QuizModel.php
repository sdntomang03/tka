<?php namespace App\Models;

use CodeIgniter\Model;

class QuizModel extends Model
{
    protected $table            = 'quizzes';
    protected $primaryKey       = 'id';
    protected $allowedFields    = [
        'title', 'description', 'time_limit_seconds',
        'settings', 'created_at', 'updated_at', 'deleted_at'
    ];

    protected $useSoftDeletes   = true;
    protected $useTimestamps    = true;
}
