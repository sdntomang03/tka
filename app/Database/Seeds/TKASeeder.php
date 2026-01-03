<?php namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class TKASeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        //
        // CLEAR TABLES (opsional — hapus jika tidak ingin truncate)
        //
        $tables = [
            'matching_pairs',
            'question_options',
            'questions',
            'quizzes'
        ];
        foreach ($tables as $t) {
            $this->db->table($t)->truncate();
        }

        // ============================================================
        // QUIZ
        // ============================================================
        $this->db->table('quizzes')->insert([
            'title' => 'Latihan TKA Basic',
            'description' => 'Tes kemampuan akademik dasar.',
            'time_limit_seconds' => 1800,
            'settings' => json_encode(['shuffle' => true], JSON_UNESCAPED_UNICODE),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $quizId = 1; // karena table di-truncate, ID = 1

        // ============================================================
        // QUESTIONS
        // ============================================================
        $questions = [
            [
                'id' => 1,
                'quiz_id' => $quizId,
                'type' => 'single',
                'title' => 'Soal Pilihan Ganda',
                'stem' => 'Berapakah hasil 2 + 2?',
                'order' => 1,
                'points' => 1,
                'created_at' => $now,
            ],
            [
                'id' => 2,
                'quiz_id' => $quizId,
                'type' => 'multiple',
                'title' => 'Soal Pilihan Ganda Kompleks',
                'stem' => 'Pilih semua bilangan prima.',
                'order' => 2,
                'points' => 2,
                'created_at' => $now,
            ],
            [
                'id' => 3,
                'quiz_id' => $quizId,
                'type' => 'truefalse',
                'title' => 'Soal Benar/Salah (Beberapa Pernyataan)',
                'stem' => 'Tentukan benar/salah beberapa pernyataan berikut:',
                'order' => 3,
                'points' => 2,
                'created_at' => $now,
            ],
            [
                'id' => 4,
                'quiz_id' => $quizId,
                'type' => 'matching',
                'title' => 'Soal Menjodohkan',
                'stem' => 'Padankan pasangan yang sesuai.',
                'order' => 4,
                'points' => 3,
                'created_at' => $now,
            ],
        ];

        $this->db->table('questions')->insertBatch($questions);

        // ============================================================
        // QUESTION OPTIONS (INCLUDING TRUE/FALSE STATEMENTS)
        // ============================================================

        $options = [
            // --- SINGLE CHOICE ---
            ['question_id'=>1,'label'=>'A','text'=>'3','is_correct'=>0,'order'=>1],
            ['question_id'=>1,'label'=>'B','text'=>'4','is_correct'=>1,'order'=>2],
            ['question_id'=>1,'label'=>'C','text'=>'5','is_correct'=>0,'order'=>3],

            // --- MULTIPLE CHOICE ---
            ['question_id'=>2,'label'=>'A','text'=>'2','is_correct'=>1,'order'=>1],
            ['question_id'=>2,'label'=>'B','text'=>'3','is_correct'=>1,'order'=>2],
            ['question_id'=>2,'label'=>'C','text'=>'4','is_correct'=>0,'order'=>3],
            ['question_id'=>2,'label'=>'D','text'=>'5','is_correct'=>1,'order'=>4],

            // --- TRUE/FALSE: MULTIPLE STATEMENTS ---
            // Peraturan: text = isi pernyataan, is_correct = 1=Benar, 0=Salah
            ['question_id'=>3,'label'=>null,'text'=>'Bumi berbentuk bulat.','is_correct'=>1,'order'=>1],
            ['question_id'=>3,'label'=>null,'text'=>'Matahari mengelilingi bumi.','is_correct'=>0,'order'=>2],
            ['question_id'=>3,'label'=>null,'text'=>'Air mendidih pada 100°C.','is_correct'=>1,'order'=>3],
        ];

        $this->db->table('question_options')->insertBatch($options);

        // ============================================================
        // MATCHING PAIRS
        // ============================================================

        $matching = [
            [
                'question_id' => 4,
                'left_text'   => 'Ibukota Indonesia',
                'right_text'  => 'Jakarta',
                'order'       => 1,
            ],
            [
                'question_id' => 4,
                'left_text'   => 'Ibukota Jepang',
                'right_text'  => 'Tokyo',
                'order'       => 2,
            ],
            [
                'question_id' => 4,
                'left_text'   => 'Ibukota India',
                'right_text'  => 'New Delhi',
                'order'       => 3,
            ],
        ];

        $this->db->table('matching_pairs')->insertBatch($matching);
    }
}
