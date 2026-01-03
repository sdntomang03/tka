<?php
// Migrations for TKA web (CodeIgniter 4)
// Put each class in its own file under App/Database/Migrations if you prefer.
// These classes are ordered so you can run them in sequence.

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;



class CreateAttemptAnswers extends Migration
{
    public function up()
    {
        // Each time a user answers a question, we save a row. Designed for single-question REST saves.
        $this->forge->addField([
            'id' => [ 'type'=>'BIGINT', 'constraint'=>20, 'unsigned'=>true, 'auto_increment'=>true ],
            'attempt_id' => [ 'type'=>'INT', 'constraint'=>11, 'unsigned'=>true ],
            'question_id' => [ 'type'=>'INT', 'constraint'=>11, 'unsigned'=>true ],
            'answer' => [ 'type' => 'TEXT', 'null' => true ], // json payload depends on question type
            'is_correct' => [ 'type' => 'TINYINT', 'constraint' => 1, 'null' => true ],
            'score_awarded' => [ 'type' => 'FLOAT', 'null' => true ],
            'answered_at' => [ 'type' => 'DATETIME', 'null' => true ],
            'meta' => [ 'type' => 'TEXT', 'null' => true ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['attempt_id','question_id']);
        $this->forge->createTable('attempt_answers');
    }

    public function down()
    {
        $this->forge->dropTable('attempt_answers');
    }
}

// End of migrations
