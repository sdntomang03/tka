<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\AttemptModel;
use App\Models\AttemptAnswerModel;
use App\Models\QuestionModel;
use App\Models\QuestionOptionModel;
use App\Models\MatchingPairModel;

class AttemptController extends BaseController
{
    protected $attemptModel;
    protected $answerModel;
    protected $questionModel;
    protected $optionModel;
    protected $matchingModel;
    protected $db;

    public function __construct()
    {
        $this->attemptModel  = new AttemptModel();
        $this->answerModel   = new AttemptAnswerModel();
        $this->questionModel = new QuestionModel();
        $this->optionModel   = new QuestionOptionModel();
        $this->matchingModel = new MatchingPairModel();
        $this->db = \Config\Database::connect();

        helper(['form', 'url', 'text']);
    }

    /**
     * Safely parse JSON request body.
     * - returns assoc array if JSON valid
     * - returns null if no body present
     * - returns [] if invalid JSON (so caller can fallback to form input)
     */
    protected function parseJsonSafe(): ?array
    {
        $body = $this->request->getBody();
        if ($body === null || trim($body) === '') {
            return null; // no body
        }

        $decoded = json_decode($body, true);

        if (json_last_error() === JSON_ERROR_NONE) {
            return is_array($decoded) ? $decoded : [];
        }

        // invalid JSON: log and return empty array so controller falls back to $_POST
        log_message('error', 'parseJsonSafe: invalid JSON body: ' . json_last_error_msg());
        return [];
    }

    // --- di dalam class AttemptController ---
    /**
     * GET /attempts/{attemptId}/question/{questionId}
     * Jika request AJAX -> return partial HTML hanya untuk main content
     */
    public function showQuestion($attemptId = null, $questionId = null)
    {
        if (!$attemptId || !$questionId) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Attempt ID atau Question ID tidak lengkap.');
        }

        $attempt = $this->attemptModel->find($attemptId);
        if (!$attempt) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Attempt tidak ditemukan.');
        }

        $question = $this->questionModel->find($questionId);
        if (!$question) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Question tidak ditemukan.');
        }

        // opsi/pairs untuk soal ini
        $options = ($question['type'] === 'matching')
            ? $this->matchingModel->getByQuestion($questionId)
            : $this->optionModel->getByQuestion($questionId);
        if ($question['type'] === 'matching') {
            // pastikan array berindeks numerik
            $pairs = array_values($options);

            // lefts tetap berurutan sesuai pasangan asli
            $lefts = array_map(fn($p) => $p['left_text'] ?? '', $pairs);

            // ambil semua right_text lalu reindex dan shuffle
            $rights = array_map(fn($p) => $p['right_text'] ?? '', $pairs);
            $shuffled_rights = array_values($rights);
            shuffle($shuffled_rights);

            // kirimkan ke view sebagai struktur spesifik untuk matching
            $data['matching_lefts'] = $lefts;
            $data['matching_rights'] = $shuffled_rights;

            // jangan kirim $options ke view sebagai pairs (untuk menghindari kebingungan)
            // tapi tetap sediakan $options jika bagian lain menggunakannya
            $data['options'] = $pairs;
        } else {
            $data['options'] = $options;
        }
        // prevAnswer
        $prevAnswer = $this->answerModel->where(['attempt_id' => $attemptId, 'question_id' => $questionId])->first();

        // sidebar: ambil minimal kolom agar ringan
        $allQuestionsMin = $this->questionModel
            ->select('id, title, `order`')
            ->where('quiz_id', $attempt['quiz_id'])
            ->orderBy('order', 'ASC')
            ->findAll();

        // answered ids — ambil hanya question_id untuk attempt ini (satu query)
        $answeredRows = $this->answerModel
            ->select('question_id')
            ->where('attempt_id', $attemptId)
            ->findAll();

        $answeredIds = [];
        foreach ($answeredRows as $r) {
            $answeredIds[] = (int)$r['question_id'];
        }

        // compute current index in the $allQuestionsMin array
        $currentIndex = 0;
        foreach ($allQuestionsMin as $i => $q) {
            if ($q['id'] == $question['id']) {
                $currentIndex = $i;
                break;
            }
        }
        // --- hitung waktu selesai attempt (end timestamp) ---
        $endTs = null;

        // 1) jika attempt sudah memiliki finished_at atau ends_at (explicit), pakai itu
        if (!empty($attempt['finished_at'])) {
            $endTs = @strtotime($attempt['finished_at']);
        } elseif (!empty($attempt['ends_at'])) {
            $endTs = @strtotime($attempt['ends_at']);
        }

        // 2) jika belum ada explicit end, coba hitung dari started_at + duration
        if ($endTs === null && !empty($attempt['started_at'])) {
            // prioritas: attempt.duration (detik) -> attempt.duration_minutes -> quiz.time_limit_seconds
            $durationSeconds = 0;

            if (!empty($attempt['duration'])) {
                $durationSeconds = (int)$attempt['duration']; // asumsi sudah detik
            } elseif (!empty($attempt['duration_minutes'])) {
                $durationSeconds = (int)$attempt['duration_minutes'] * 60;
            } else {
                // ambil durasi dari table quizzes: kolom time_limit_seconds
                // gunakan query yang sederhana dan aman
                $quizRow = $this->db->table('quizzes')->select('time_limit_seconds')->where('id', $attempt['quiz_id'])->get()->getRowArray();
                if ($quizRow && !empty($quizRow['time_limit_seconds'])) {
                    $durationSeconds = (int)$quizRow['time_limit_seconds'];
                }
            }

            if ($durationSeconds > 0) {
                $started = @strtotime($attempt['started_at']);
                if ($started !== false) {
                    $endTs = $started + $durationSeconds;
                }
            }
        }

        // 3) compute remaining seconds (server-side) dan ISO string
        $now = time();
        $remaining = null;
        $endIso = null;
        if ($endTs !== null) {
            $remaining = max(0, $endTs - $now);
            // gunakan date('c') agar JS Date dapat parse reliably (ISO 8601)
            $endIso = date('c', $endTs);
        }

        $data = [
            'attempt' => $attempt,
            'question' => $question,
            'options' => $options,
            'prevAnswer' => $prevAnswer,
            'allQuestionsMin' => $allQuestionsMin,
            'answeredIds' => $answeredIds,
            'currentIndex' => $currentIndex,
            'end_iso' => $endIso,                // string ISO atau null
            'remaining_seconds' => $remaining,   // int (detik) atau null
        ];

        return $this->request->isAJAX()
            ? view('attempts/_question_partial', $data)
            : view('attempts/question', $data);
    }



    /**
     * POST /attempts/{attemptId}/answer
     * Upsert answer and score it immediately.
     * Jika AJAX -> return JSON {ok:true}
     */
    public function saveAnswer($attemptId = null)
    {
        if (!$attemptId) return $this->response->setStatusCode(400)->setJSON(['ok' => false, 'message' => 'Attempt ID missing.']);

        $attempt = $this->attemptModel->find($attemptId);
        if (!$attempt) return $this->response->setStatusCode(404)->setJSON(['ok' => false, 'message' => 'Attempt not found.']);

        $post = $this->request->getPost();
        // accept JSON or form; reuse parseJsonSafe jika Anda punya
        $json = $this->parseJsonSafe();
        if ($json === null) $json = []; // fallback

        $questionId = isset($json['question_id']) ? (int)$json['question_id'] : (int)($post['question_id'] ?? 0);
        if (!$questionId) {
            if ($this->request->isAJAX()) return $this->response->setJSON(['ok' => false, 'message' => 'question_id required.']);
            return redirect()->back()->with('error', 'question_id required.');
        }

        $question = $this->questionModel->find($questionId);
        if (!$question) {
            if ($this->request->isAJAX()) return $this->response->setJSON(['ok' => false, 'message' => 'Question not found.']);
            return redirect()->back()->with('error', 'Question not found.');
        }

        // normalize same logic seperti sebelumnya (single/multiple/truefalse/matching)
        $qtype = $question['type'] ?? 'single';
        $valueToStore = null;

        if ($qtype === 'single' || $qtype === 'truefalse_simple') {
            $val = $json['answer'] ?? ($post['answer'] ?? null);
            $valueToStore = $val !== null ? (string)$val : null;
        } elseif ($qtype === 'multiple') {
            $vals = $json['answer'] ?? ($post['answer'] ?? []);
            if (!is_array($vals)) {
                if ($vals === null || $vals === '') $vals = [];
                else $vals = array_map('trim', explode(',', (string)$vals));
            }
            $valueToStore = json_encode(array_values($vals), JSON_UNESCAPED_UNICODE);
        } elseif ($qtype === 'truefalse') {
            $statementIds = $json['statement_id'] ?? ($post['statement_id'] ?? []);
            $tfAnswers = $json['answer'] ?? ($post['answer'] ?? []);
            $struct = [];
            if (is_array($statementIds) && !empty($statementIds)) {
                foreach ($statementIds as $idx => $sid) {
                    $val = $tfAnswers[$idx] ?? null;
                    $struct[] = ['statement_id' => (int)$sid, 'value' => $val === null ? '' : (string)$val];
                }
            } else {
                $raw = $json['value'] ?? ($post['value'] ?? null);
                if ($raw !== null) {
                    $decoded = json_decode((string)$raw, true);
                    $struct = is_array($decoded) ? $decoded : [];
                }
            }
            $valueToStore = json_encode($struct, JSON_UNESCAPED_UNICODE);
        } elseif ($qtype === 'matching') {
            $raw = $json['answer'] ?? ($post['answer'] ?? null);
            if ($raw === null) $valueToStore = json_encode([], JSON_UNESCAPED_UNICODE);
            else {
                if (is_array($raw)) $valueToStore = json_encode($raw, JSON_UNESCAPED_UNICODE);
                else {
                    $dec = json_decode((string)$raw, true);
                    $valueToStore = $dec === null ? json_encode((string)$raw, JSON_UNESCAPED_UNICODE) : json_encode($dec, JSON_UNESCAPED_UNICODE);
                }
            }
        } elseif ($qtype === 'isian') {
            // support JSON or form field 'answer' or 'value'
            $raw = $json['answer'] ?? ($post['answer'] ?? $json['value'] ?? ($post['value'] ?? null));
            if (is_array($raw)) {
                // jika kebetulan dikirim array, gabungkan jadi string
                $raw = implode(' ', $raw);
            }
            $raw = $raw !== null ? (string)$raw : null;
            // minimal trim (simpan original trimmed form)
            $valueToStore = $raw !== null ? trim($raw) : null;
        } else {
            $raw = $json['answer'] ?? ($post['answer'] ?? $json['value'] ?? $post['value'] ?? null);
            if (is_array($raw)) $valueToStore = json_encode($raw, JSON_UNESCAPED_UNICODE);
            else $valueToStore = $raw !== null ? (string)$raw : null;
        }

        if (is_array($valueToStore) || is_object($valueToStore)) $valueToStore = json_encode($valueToStore, JSON_UNESCAPED_UNICODE);
        $is_flagged = isset($json['is_flagged']) ? (int)$json['is_flagged'] : (int)($post['is_flagged'] ?? 0);

        $data = [
            'attempt_id'  => (int)$attemptId,
            'question_id' => (int)$questionId,
            'answer'      => $valueToStore,
            'is_flagged'  => $is_flagged ? 1 : 0,
            'answered_at' => date('Y-m-d H:i:s'),
        ];

        // upsert
        $existing = $this->answerModel->where(['attempt_id' => $attemptId, 'question_id' => $questionId])->first();
        if ($existing) $this->answerModel->update($existing['id'], $data);
        else $this->answerModel->insert($data);

        // score (wrap in try so AJAX still returns ok even if scoring errors logged)
        try {
            $this->scoreAnswer($attemptId, $questionId);
        } catch (\Throwable $e) {
            log_message('error', 'Scoring error: ' . $e->getMessage());
        }

        // AJAX -> return JSON OK (client will then load partial)
        if ($this->request->isAJAX()) {
            return $this->response->setJSON(['ok' => true]);
        }

        $allQuestions = $this->questionModel->select('id')->where('quiz_id', $attempt['quiz_id'])->orderBy('order', 'ASC')->findAll();
        $nextQ = null;
        $isLast = false;
        foreach ($allQuestions as $i => $q) {
            if ($q['id'] == $questionId) {
                $nextQ = $allQuestions[$i + 1] ?? null;
                if ($nextQ === null) $isLast = true;
                break;
            }
        }

        // AJAX -> return JSON OK (tidak auto-finish)
        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'ok' => true,
                'is_last' => $isLast,
                'next_question_id' => $nextQ['id'] ?? null,
            ]);
        }

        // non-AJAX fallback: jika ada next question redirect ke sana; kalau tidak ada, tetap pada soal terakhir
        if ($nextQ) {
            return redirect()->to(site_url("attempts/{$attemptId}/question/{$nextQ['id']}"));
        }

        // tetap di soal terakhir (jangan selesaiin otomatis)
        return redirect()->to(site_url("attempts/{$attemptId}/question/{$questionId}"))->with('success', 'Jawaban disimpan. Anda berada di soal terakhir. Tekan "Selesaikan" untuk mengakhiri.');
    }

    /**
     * Score a single question and update attempt totals.
     */
    public function scoreAnswer(int $attemptId, int $questionId): array
    {
        $attempt = $this->attemptModel->find($attemptId);
        if (!$attempt) throw new \RuntimeException('Attempt not found.');

        $question = $this->questionModel->find($questionId);
        if (!$question) throw new \RuntimeException('Question not found.');

        $answerRow = $this->answerModel->where(['attempt_id' => $attemptId, 'question_id' => $questionId])->first();
        if (!$answerRow) throw new \RuntimeException('Answer record not found.');

        $raw = $answerRow['answer'] ?? $answerRow['value'] ?? null;
        $userAnswer = null;
        if ($raw !== null && $raw !== '') {
            $dec = json_decode((string)$raw, true);
            $userAnswer = $dec === null ? (string)$raw : $dec;
        }

        $points = (float)($question['points'] ?? 0);
        $isCorrect = null;
        $scoreAwarded = null;

        $this->db->transStart();

        $type = $question['type'] ?? 'single';

        if (in_array($type, ['single', 'truefalse_simple'])) {
            $correctOptions = $this->optionModel->where('question_id', $questionId)->where('is_correct', 1)->findAll();
            $correctIds = array_map(fn($o) => (string)$o['id'], $correctOptions);
            $userChoice = (string)($userAnswer ?? '');
            if ($userChoice !== '' && in_array($userChoice, $correctIds, true)) {
                $isCorrect = 1;
                $scoreAwarded = $points;
            } else {
                $isCorrect = 0;
                $scoreAwarded = 0.0;
            }
        } elseif ($type === 'multiple') {
            $correctOptions = $this->optionModel->where('question_id', $questionId)->where('is_correct', 1)->findAll();
            $correctIds = array_map(fn($o) => (string)$o['id'], $correctOptions);
            $userSet = is_array($userAnswer) ? array_map('strval', $userAnswer) : [];
            sort($userSet);
            sort($correctIds);
            if ($userSet === $correctIds && !empty($correctIds)) {
                $isCorrect = 1;
                $scoreAwarded = $points;
            } else {
                if (!empty($correctIds)) {
                    $matched = count(array_intersect($userSet, $correctIds));
                    $scoreAwarded = $points * ($matched / count($correctIds));
                    $scoreAwarded = min($scoreAwarded, $points);
                    $isCorrect = ($matched === count($correctIds) && !empty($correctIds)) ? 1 : 0;
                } else {
                    $isCorrect = 0;
                    $scoreAwarded = 0.0;
                }
            }
        } elseif ($type === 'truefalse') {
            $statements = is_array($userAnswer) ? $userAnswer : [];
            $opts = $this->optionModel->where('question_id', $questionId)->findAll();
            $correctMap = [];
            foreach ($opts as $o) $correctMap[(string)$o['id']] = (int)$o['is_correct'];
            $totalStmts = count($statements);
            $matched = 0;
            foreach ($statements as $st) {
                $sid = (string)($st['statement_id'] ?? '');
                $val = strtolower((string)($st['value'] ?? ''));
                if ($sid === '') continue;
                $correctTrue = ($correctMap[$sid] ?? 0) === 1 ? 'true' : 'false';
                if ($val === $correctTrue) $matched++;
            }
            if ($totalStmts > 0) {
                $scoreAwarded = $points * ($matched / $totalStmts);
                $isCorrect = ($matched === $totalStmts) ? 1 : 0;
            } else {
                $isCorrect = null;
                $scoreAwarded = null;
            }
        } elseif ($type === 'matching') {
            $pairs = $this->matchingModel->where('question_id', $questionId)->findAll();
            $correctPairs = [];
            foreach ($pairs as $p) $correctPairs[] = trim((string)$p['left_text']) . '||' . trim((string)$p['right_text']);
            sort($correctPairs);
            $userPairs = [];
            if (is_array($userAnswer)) {
                foreach ($userAnswer as $up) {
                    if (is_array($up) && isset($up['left'], $up['right'])) $userPairs[] = trim((string)$up['left']) . '||' . trim((string)$up['right']);
                    elseif (is_string($up)) $userPairs[] = $up;
                }
            }
            sort($userPairs);
            if ($userPairs === $correctPairs) {
                $isCorrect = 1;
                $scoreAwarded = $points;
            } else {
                $matched = count(array_intersect($userPairs, $correctPairs));
                $scoreAwarded = !empty($correctPairs) ? ($points * ($matched / count($correctPairs))) : 0.0;
                $isCorrect = ($matched === count($correctPairs) && !empty($correctPairs)) ? 1 : 0;
            }
        } elseif ($type === 'isian') {
            $userAnsRaw = is_scalar($userAnswer) ? (string)$userAnswer : '';
            $userNorm = $this->normalizeAnswerString($userAnsRaw);

            // ambil semua opsi jawaban yang ditandai is_correct=1
            $correctOptions = $this->optionModel->where('question_id', $questionId)->where('is_correct', 1)->findAll();

            if (empty($correctOptions)) {
                // jika tidak ada kunci jawaban, tidak otomatis benar — beri null supaya manual scoring bisa dilakukan
                $isCorrect = null;
                $scoreAwarded = null;
            } else {
                $matched = false;
                $bestSimilarity = 0.0;

                foreach ($correctOptions as $opt) {
                    $optText = (string)($opt['text'] ?? '');
                    if ($optText === '') continue;

                    // regex pattern if starts with "re:"
                    if (str_starts_with($optText, 're:')) {
                        $pattern = substr($optText, 3);
                        // ensure delimiters and u flag
                        $delim = '/';
                        // escape delimiter if present — better to use # if pattern contains /
                        $patternDelimiter = '#' . $pattern . '#u';
                        try {
                            if (@preg_match($patternDelimiter, $userAnsRaw)) {
                                $matched = true;
                                $bestSimilarity = 100.0;
                                break;
                            }
                        } catch (\Throwable $e) {
                            // invalid regex: skip
                            continue;
                        }
                    } else {
                        // normal comparison: normalize both
                        $optNorm = $this->normalizeAnswerString($optText);
                        if ($optNorm === $userNorm && $optNorm !== '') {
                            $matched = true;
                            $bestSimilarity = 100.0;
                            break;
                        } else {
                            // fuzzy similarity measure: similar_text
                            similar_text($optNorm, $userNorm, $percent);
                            $percent = (float)$percent; // 0..100
                            if ($percent > $bestSimilarity) $bestSimilarity = $percent;
                        }
                    }
                }

                if ($matched || $bestSimilarity >= 95.0) {
                    // near-exact or regex matched -> full points
                    $isCorrect = 1;
                    $scoreAwarded = $points;
                } elseif ($bestSimilarity >= 70.0) {
                    // partial credit proportional to similarity (threshold 70%)
                    $isCorrect = 0;
                    $scoreAwarded = round($points * ($bestSimilarity / 100.0), 2);
                } else {
                    $isCorrect = 0;
                    $scoreAwarded = 0.0;
                }
            }
        } else {
            $isCorrect = null;
            $scoreAwarded = null;
        }

        if (is_numeric($scoreAwarded)) $scoreAwarded = round($scoreAwarded, 2);

        $update = ['is_correct' => $isCorrect, 'score_awarded' => $scoreAwarded, 'updated_at' => date('Y-m-d H:i:s')];
        $this->answerModel->update($answerRow['id'], $update);

        // recompute attempt total
        $rows = $this->answerModel->where('attempt_id', $attemptId)->select('SUM(COALESCE(score_awarded,0)) as total')->first();
        $totalScore = (float)($rows['total'] ?? 0.0);
        $this->attemptModel->update($attemptId, ['score' => round($totalScore, 2), 'updated_at' => date('Y-m-d H:i:s')]);

        $this->db->transComplete();

        return ['attempt_id' => $attemptId, 'question_id' => $questionId, 'is_correct' => $isCorrect, 'score_awarded' => $scoreAwarded, 'attempt_total' => round($totalScore, 2)];
    }

    /**
     * GET /attempts/{attemptId}/complete
     */
    public function complete($attemptId = null)
    {
        if (!$attemptId) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Attempt ID required.');
        }

        $attempt = $this->attemptModel->find($attemptId);
        if (!$attempt) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Attempt not found.');
        }

        // Ambil semua jawaban untuk attempt ini (satu query)
        $answers = $this->answerModel->where('attempt_id', $attemptId)->findAll();

        // Ambil semua soal untuk quiz ini (semua, bukan hanya yang dijawab)
        $questionsRaw = $this->questionModel->where('quiz_id', $attempt['quiz_id'])->orderBy('order', 'ASC')->findAll();

        // map question id -> question
        $questions = [];
        foreach ($questionsRaw as $q) $questions[$q['id']] = $q;

        // buat map question_id -> answerRow (jika ada)
        $answersMap = [];
        foreach ($answers as $a) {
            $answersMap[(int)$a['question_id']] = $a;
        }

        $optionModel = $this->optionModel;
        $matchingModel = $this->matchingModel;

        // --- PREPARE: collect all option IDs referenced in answers so we can fetch texts in one query ---
        $optionIds = [];
        foreach ($answers as $ans) {
            $raw = $ans['answer'] ?? null;
            if ($raw === null || $raw === '') continue;
            $decoded = json_decode((string)$raw, true);
            $userAnswer = ($decoded === null) ? (string)$raw : $decoded;

            if (is_string($userAnswer) && ctype_digit($userAnswer)) {
                $optionIds[] = (int)$userAnswer;
            } elseif (is_array($userAnswer)) {
                if (!empty($userAnswer)) {
                    $first = $userAnswer[0];
                    if (is_array($first) && array_key_exists('statement_id', $first)) {
                        foreach ($userAnswer as $st) {
                            $sid = (int)($st['statement_id'] ?? 0);
                            if ($sid) $optionIds[] = $sid;
                        }
                    } else {
                        foreach ($userAnswer as $v) {
                            if (is_scalar($v) && ctype_digit((string)$v)) $optionIds[] = (int)$v;
                        }
                    }
                }
            } else {
                if (is_string($userAnswer) && strpos($userAnswer, ',') !== false) {
                    $parts = array_map('trim', explode(',', $userAnswer));
                    foreach ($parts as $p) if ($p !== '' && ctype_digit($p)) $optionIds[] = (int)$p;
                }
            }
        }

        $optionIds = array_values(array_unique(array_filter($optionIds, fn($x) => (int)$x > 0)));

        $optMap = [];
        if (!empty($optionIds)) {
            $opts = $optionModel->whereIn('id', $optionIds)->findAll();
            foreach ($opts as $o) $optMap[(int)$o['id']] = $o;
        }

        // Now iterate through ALL questions (not only answered) to prepare details
        $totalPossible = 0.0;
        $totalScore = 0.0;
        $details = [];

        foreach ($questionsRaw as $question) {
            $qId = $question['id'];
            $points = (float)($question['points'] ?? 0);
            $totalPossible += $points;

            $ansRow = $answersMap[$qId] ?? null;

            $userAnswer = null;
            if ($ansRow && isset($ansRow['answer']) && $ansRow['answer'] !== null && $ansRow['answer'] !== '') {
                $dec = json_decode((string)$ansRow['answer'], true);
                $userAnswer = ($dec === null) ? (string)$ansRow['answer'] : $dec;
            }

            // build human-readable displayAnswer (reuse existing logic)
            $displayAnswer = null;
            $type = $question['type'] ?? 'single';

            if (in_array($type, ['single', 'truefalse_simple'])) {
                $optId = 0;
                if (is_array($userAnswer)) {
                    foreach ($userAnswer as $v) {
                        if (is_scalar($v) && ctype_digit((string)$v)) {
                            $optId = (int)$v;
                            break;
                        }
                    }
                } else {
                    if (is_scalar($userAnswer) && ctype_digit((string)$userAnswer)) {
                        $optId = (int)$userAnswer;
                    } else {
                        $maybe = preg_replace('/\D+/', '', (string)$userAnswer);
                        if ($maybe !== '') $optId = (int)$maybe;
                    }
                }

                if ($optId > 0) {
                    if (isset($optMap[$optId])) {
                        $displayAnswer = $optMap[$optId]['text'] ?? ("(option #{$optId})");
                    } else {
                        $optRow = $optionModel->find($optId);
                        if ($optRow) $displayAnswer = $optRow['text'] ?? ("(option #{$optId})");
                        else $displayAnswer = "(option #{$optId})";
                    }
                } else {
                    $displayAnswer = null;
                }
            } elseif ($type === 'multiple') {
                $displayItems = [];
                if (is_array($userAnswer)) {
                    foreach ($userAnswer as $uid) {
                        if (is_scalar($uid) && ctype_digit((string)$uid) && isset($optMap[(int)$uid])) {
                            $displayItems[] = $optMap[(int)$uid]['text'];
                        } elseif (is_scalar($uid) && ctype_digit((string)$uid)) {
                            $displayItems[] = "(option #{$uid})";
                        }
                    }
                } elseif (is_string($userAnswer) && $userAnswer !== '') {
                    $ids = array_map('trim', explode(',', $userAnswer));
                    foreach ($ids as $uid) {
                        if ($uid === '') continue;
                        if (ctype_digit($uid) && isset($optMap[(int)$uid])) $displayItems[] = $optMap[(int)$uid]['text'];
                        else $displayItems[] = "(option #{$uid})";
                    }
                }
                $displayAnswer = !empty($displayItems) ? implode(', ', $displayItems) : null;
            } elseif ($type === 'truefalse') {
                $rows = [];
                if (is_array($userAnswer)) {
                    foreach ($userAnswer as $st) {
                        $sid = (int)($st['statement_id'] ?? 0);
                        $val = strtolower((string)($st['value'] ?? ''));
                        $stmtText = isset($optMap[$sid]) ? $optMap[$sid]['text'] : ("(stmt #{$sid})");
                        $choiceLabel = $val === 'true' ? 'Benar' : ($val === 'false' ? 'Salah' : '(no answer)');
                        $rows[] = $stmtText . ' — ' . $choiceLabel;
                    }
                }
                $displayAnswer = !empty($rows) ? implode("\n", $rows) : null;
            } elseif ($type === 'matching') {
                if (is_array($userAnswer)) {
                    $pairs = [];
                    foreach ($userAnswer as $p) {
                        if (is_array($p) && isset($p['left'], $p['right'])) $pairs[] = $p['left'] . ' → ' . $p['right'];
                        elseif (is_string($p)) $pairs[] = $p;
                    }
                    $displayAnswer = !empty($pairs) ? implode('; ', $pairs) : null;
                } else {
                    $displayAnswer = is_string($userAnswer) ? $userAnswer : null;
                }
            } else {
                $displayAnswer = is_array($userAnswer) ? json_encode($userAnswer, JSON_UNESCAPED_UNICODE) : (string)$userAnswer;
            }

            $isCorrect = $ansRow['is_correct'] ?? null;
            $scoreAwarded = $ansRow['score_awarded'] ?? null;
            if (is_numeric($scoreAwarded)) $totalScore += (float)$scoreAwarded;

            $details[] = [
                'question' => $question,
                'answer_record' => $ansRow, // may be null if not answered
                'user_answer' => $userAnswer,
                'display_answer' => $displayAnswer,
                'is_correct' => $isCorrect,
                'score_awarded' => $scoreAwarded,
            ];
        }

        // ensure attempt summary updated (in case)
        $this->attemptModel->update($attemptId, [
            'score' => round($totalScore, 2),
            'status' => 'finished',
            'finished_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        return view('attempts/complete', [
            'attempt' => $this->attemptModel->find($attemptId),
            'totalScore' => round($totalScore, 2),
            'totalPossible' => round($totalPossible, 2),
            'details' => $details,
        ]);
    }


    protected function normalizeAnswerString(?string $s): string
    {
        if ($s === null) return '';
        // ubah ke NFKC jika perlu (PHP tidak built-in, minimal trim + lowercase + collapse spaces)
        $s = trim($s);
        // collapse whitespace
        $s = preg_replace('/\s+/u', ' ', $s);
        // lowercase (gunakan mb)
        $s = mb_strtolower($s, 'UTF-8');
        return $s;
    }
    public function finishAttempt($attemptId = null)
    {
        if (!$attemptId) return $this->response->setStatusCode(400)->setJSON(['ok' => false, 'message' => 'Attempt ID required.']);

        $attempt = $this->attemptModel->find($attemptId);
        if (!$attempt) return $this->response->setStatusCode(404)->setJSON(['ok' => false, 'message' => 'Attempt not found.']);

        if (!empty($attempt['finished_at'])) {
            return $this->response->setJSON(['ok' => true, 'finished' => true, 'complete_url' => site_url("attempts/{$attemptId}/complete")]);
        }

        $this->db->transStart();
        try {
            // rescore setiap jawaban (safety)
            $answers = $this->answerModel->where('attempt_id', $attemptId)->findAll();
            foreach ($answers as $ans) {
                try {
                    $this->scoreAnswer((int)$attemptId, (int)$ans['question_id']);
                } catch (\Throwable $e) {
                    log_message('error', $e->getMessage());
                }
            }

            $rows = $this->answerModel->where('attempt_id', $attemptId)->select('SUM(COALESCE(score_awarded,0)) as total')->first();
            $totalScore = (float)($rows['total'] ?? 0.0);

            $this->attemptModel->update($attemptId, [
                'status' => 'finished',
                'finished_at' => date('Y-m-d H:i:s'),
                'score' => round($totalScore, 2),
                'updated_at' => date('Y-m-d H:i:s')
            ]);

            $this->db->transComplete();

            return $this->response->setJSON(['ok' => true, 'finished' => true, 'complete_url' => site_url("attempts/{$attemptId}/complete")]);
        } catch (\Throwable $e) {
            $this->db->transRollback();
            log_message('error', 'finishAttempt error: ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setJSON(['ok' => false, 'message' => 'Finish failed.']);
        }
    }
}
