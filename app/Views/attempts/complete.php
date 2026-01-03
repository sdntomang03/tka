<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Hasil Quiz - Attempt #<?= esc($attempt['id'] ?? '-') ?></title>

  <!-- Bootstrap & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

  <style>
    :root {
      --primary: #4361ee;
      --primary-light: #4895ef;
      --secondary: #3f37c9;
      --success: #4cc9f0;
      --warning: #f72585;
      --info: #7209b7;
      --dark: #212529;
      --light: #f8f9fa;
      --muted: #6c757d;
      --card-bg: #ffffff;
      --radius: 12px;
      --shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
      --shadow-hover: 0 15px 35px rgba(0, 0, 0, 0.1);
    }

    body {
      background: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);
      font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial;
      color: var(--dark);
      line-height: 1.6;
      min-height: 100vh;
    }

    /* Cards & Panels */
    .card {
      border: 0;
      border-radius: var(--radius);
      box-shadow: var(--shadow);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      overflow: hidden;
    }

    .card:hover {
      transform: translateY(-3px);
      box-shadow: var(--shadow-hover);
    }

    /* Buttons */
    .btn {
      border-radius: 10px;
      padding: 10px 20px;
      font-weight: 500;
      transition: all 0.3s ease;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
    }

    .btn-primary {
      background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
      border: none;
    }

    .btn-primary:hover {
      background: linear-gradient(135deg, var(--secondary) 0%, var(--primary) 100%);
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(67, 97, 238, 0.4);
    }

    /* Badges */
    .badge {
      border-radius: 8px;
      font-weight: 600;
      padding: 8px 12px;
    }

    .badge-success {
      background: linear-gradient(135deg, #4cc9f0 0%, #4895ef 100%);
    }

    .badge-danger {
      background: linear-gradient(135deg, #f72585 0%, #b5179e 100%);
    }

    .badge-warning {
      background: linear-gradient(135deg, #fd7e14 0%, #e55a00 100%);
      color: white;
    }

    /* Answer Display */
    .answer-pre {
      background: var(--light);
      padding: 16px;
      border-radius: var(--radius);
      border-left: 4px solid var(--primary);
      word-wrap: break-word;
      font-family: 'Inter', sans-serif;
      line-height: 1.5;
    }

    /* Question Items */
    .question-item {
      border-radius: var(--radius);
      border: 1px solid rgba(0, 0, 0, 0.08);
      transition: all 0.3s ease;
      overflow: hidden;
    }

    .question-item:hover {
      border-color: var(--primary-light);
      box-shadow: var(--shadow);
    }

    .question-item.correct {
      border-left: 4px solid var(--success);
    }

    .question-item.incorrect {
      border-left: 4px solid var(--warning);
    }

    /* Score Display */
    .score-display {
      background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
      color: white;
      border-radius: var(--radius);
      padding: 2rem;
      text-align: center;
    }

    .score-number {
      font-size: 3.5rem;
      font-weight: 800;
      line-height: 1;
      margin-bottom: 0.5rem;
    }

    .score-label {
      font-size: 1.1rem;
      opacity: 0.9;
    }

    /* Progress Bars */
    .progress {
      height: 10px;
      border-radius: 10px;
      background-color: rgba(67, 97, 238, 0.1);
    }

    .progress-bar {
      background: linear-gradient(90deg, var(--primary) 0%, var(--secondary) 100%);
      border-radius: 10px;
      transition: width 0.5s ease;
    }

    /* Typography */
    h1,
    h2,
    h3,
    h4,
    h5,
    h6 {
      font-family: 'Poppins', sans-serif;
      font-weight: 600;
    }

    .text-muted {
      color: var(--muted) !important;
    }

    /* Icons */
    .icon-sm {
      width: 24px;
      height: 24px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
    }

    /* Status Indicators */
    .status-indicator {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 6px 12px;
      border-radius: 20px;
      font-weight: 600;
      font-size: 0.9rem;
    }

    /* Responsive */
    @media (max-width: 768px) {
      .score-number {
        font-size: 2.5rem;
      }

      .card-body {
        padding: 1.25rem;
      }
    }

    /* Custom scrollbar */
    ::-webkit-scrollbar {
      width: 8px;
    }

    ::-webkit-scrollbar-track {
      background: #f1f1f1;
      border-radius: 10px;
    }

    ::-webkit-scrollbar-thumb {
      background: var(--primary-light);
      border-radius: 10px;
    }

    /* Animation */
    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(10px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .fade-in {
      animation: fadeIn 0.5s ease-in;
    }

    /* List group customization */
    .list-group-item {
      border: none;
      border-radius: var(--radius) !important;
      margin-bottom: 1rem;
      padding: 1.5rem;
    }

    .answer-pre p {
      margin: 0;
      padding: 0;
      line-height: 1.2;
    }
  </style>
</head>

<body>
  <div class="container py-5">
    <!-- Header Navigation -->
    <div class="d-flex justify-content-between align-items-center mb-4">
      <a href="<?= site_url('quizzes/') ?>" class="btn btn-outline-primary">
        <i class="fas fa-arrow-left me-2"></i>Kembali ke Quiz
      </a>
      <div class="text-end">
        <small class="text-muted">Generated on <?= date('d M Y H:i') ?></small>
      </div>
    </div>

    <!-- Main Header Card -->
    <div class="card mb-4 fade-in">
      <div class="card-body p-4">
        <div class="row align-items-center">
          <div class="col-md-8">
            <div class="d-flex align-items-center mb-3">
              <i class="fas fa-chart-line text-primary me-3 fs-2"></i>
              <div>
                <h1 class="h3 mb-1">Hasil Attempt Quiz</h1>
                <p class="text-muted mb-0">Detail lengkap performa pengerjaan soal</p>
              </div>
            </div>

            <div class="row g-4">
              <div class="col-sm-6">
                <div class="d-flex align-items-center">
                  <div class="icon-sm bg-light rounded-circle p-2 me-3">
                    <i class="fas fa-user text-primary"></i>
                  </div>
                  <div>
                    <small class="text-muted d-block">User ID</small>
                    <strong><?= esc(user()->nama ?? '-') ?></strong>
                  </div>
                </div>
              </div>
              <div class="col-sm-6">
                <div class="d-flex align-items-center">
                  <div class="icon-sm bg-light rounded-circle p-2 me-3">
                    <i class="fas fa-play text-primary"></i>
                  </div>
                  <div>
                    <small class="text-muted d-block">Mulai</small>
                    <strong><?= esc($attempt['started_at'] ?? '-') ?></strong>
                  </div>
                </div>
              </div>
              <div class="col-sm-6">
                <div class="d-flex align-items-center">
                  <div class="icon-sm bg-light rounded-circle p-2 me-3">
                    <i class="fas fa-flag text-primary"></i>
                  </div>
                  <div>
                    <small class="text-muted d-block">Selesai</small>
                    <strong><?= esc($attempt['finished_at'] ?? '-') ?></strong>
                  </div>
                </div>
              </div>
              <div class="col-sm-6">
                <div class="d-flex align-items-center">
                  <div class="icon-sm bg-light rounded-circle p-2 me-3">
                    <i class="fas fa-tag text-primary"></i>
                  </div>
                  <div>
                    <small class="text-muted d-block">Status</small>
                    <?php if ($attempt['status'] === 'completed'): ?>
                      <span class="status-indicator bg-success text-white">
                        <i class="fas fa-check-circle me-1"></i>Completed
                      </span>
                    <?php elseif ($attempt['status'] === 'in_progress'): ?>
                      <span class="status-indicator bg-warning text-dark">
                        <i class="fas fa-hourglass-half me-1"></i>In Progress
                      </span>
                    <?php else: ?>
                      <span class="status-indicator bg-secondary text-white">
                        <i class="fas fa-pencil-alt me-1"></i><?= esc($attempt['status'] ?? '-') ?>
                      </span>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-md-4 text-center">
            <div class="score-display">
              <div class="score-number"><?= esc(round($totalScore / $totalPossible * 100)) ?></div>
              <div class="score-label">Nilai Akhir</div>
              <div class="mt-3">
                <small class="opacity-80">
                  <?= esc($totalScore) ?> dari <?= esc($totalPossible) ?> poin
                </small>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Progress Summary -->
    <div class="row mb-4">
      <div class="col-md-4">
        <div class="card text-center h-100">
          <div class="card-body">
            <i class="fas fa-check-circle text-success fs-1 mb-3"></i>
            <h3 class="text-success"><?= count(array_filter($details ?? [], function ($d) {
                                        return $d['is_correct'] == 1;
                                      })) ?></h3>
            <p class="text-muted mb-0">Jawaban Benar</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card text-center h-100">
          <div class="card-body">
            <i class="fas fa-times-circle text-danger fs-1 mb-3"></i>
            <h3 class="text-danger"><?= count(array_filter($details ?? [], function ($d) {
                                      return $d['is_correct'] == 0;
                                    })) ?></h3>
            <p class="text-muted mb-0">Jawaban Salah</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card text-center h-100">
          <div class="card-body">
            <i class="fas fa-chart-pie text-primary fs-1 mb-3"></i>
            <h3 class="text-primary"><?= count($details ?? []) ?></h3>
            <p class="text-muted mb-0">Total Soal</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Questions Details -->
    <div class="card fade-in">
      <div class="card-header bg-white py-3">
        <div class="d-flex align-items-center">
          <i class="fas fa-list-check text-primary me-3"></i>
          <h5 class="mb-0">Rincian Per-Soal</h5>
        </div>
      </div>

      <div class="card-body p-4">
        <?php if (empty($details)): ?>
          <div class="text-center py-5">
            <i class="fas fa-inbox fs-1 text-muted mb-3"></i>
            <h5 class="text-muted">Tidak ada jawaban tercatat</h5>
            <p class="text-muted">Belum ada data jawaban yang dapat ditampilkan.</p>
          </div>
        <?php else: ?>
          <?php
          $optionModelLocal = new \App\Models\QuestionOptionModel();
          $qIndex = 0;
          ?>

          <div class="list-group list-group-flush">
            <?php foreach ($details as $d): $qIndex++;
              $q = $d['question'];
              $ar = $d['answer_record'];
              $isCorrect = $d['is_correct'] == 1;
            ?>
              <div class="list-group-item question-item p-0 mb-4 <?= $isCorrect ? 'correct' : 'incorrect' ?>">
                <div class="p-4">
                  <!-- Question Header -->
                  <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="d-flex align-items-start">
                      <div class="icon-sm bg-light rounded-circle p-2 me-3 mt-1">
                        <span class="fw-bold text-dark"><?= $qIndex ?></span>
                      </div>
                      <div>
                        <h6 class="mb-2"><?= esc($q['title'] ?? 'Soal') ?></h6>
                        <div class="text-muted small">
                          <?= $q['stem'] ?>
                        </div>
                      </div>
                    </div>

                    <div class="text-end">
                      <?php if ($isCorrect): ?>
                        <span class="badge badge-success">
                          <i class="fas fa-check me-1"></i>Benar
                        </span>
                      <?php else: ?>
                        <span class="badge badge-danger">
                          <i class="fas fa-times me-1"></i>Salah
                        </span>
                      <?php endif; ?>
                    </div>
                  </div>

                  <!-- Answers Section -->
                  <div class="row g-4 mt-3">
                    <!-- User Answer -->
                    <div class="col-lg-6">
                      <div class="d-flex align-items-center mb-2">
                        <i class="fas fa-user-edit text-primary me-2"></i>
                        <h6 class="mb-0">Jawaban Anda</h6>
                      </div>

                      <?php
                      $display = $d['display_answer'] ?? null;
                      if ($display === null) {
                        $ua = $d['user_answer'];
                        if (in_array($q['type'], ['single', 'truefalse_simple'])) {
                          if (is_scalar($ua) && ctype_digit((string)$ua)) {
                            $opt = $optionModelLocal->find((int)$ua);
                            $display = $opt ? $opt['text'] : "(option #{$ua})";
                          } else {
                            $display = (string)$ua;
                          }
                        } elseif ($q['type'] === 'multiple') {
                          $texts = [];
                          if (is_array($ua)) {
                            foreach ($ua as $id) {
                              if (ctype_digit((string)$id)) {
                                $opt = $optionModelLocal->find((int)$id);
                                $texts[] = $opt ? $opt['text'] : "(option #{$id})";
                              } else {
                                $texts[] = (string)$id;
                              }
                            }
                          } elseif (is_string($ua) && $ua !== '') {
                            $parts = array_map('trim', explode(',', $ua));
                            foreach ($parts as $p) {
                              if ($p === '') continue;
                              if (ctype_digit($p)) {
                                $opt = $optionModelLocal->find((int)$p);
                                $texts[] = $opt ? $opt['text'] : "(option #{$p})";
                              } else {
                                $texts[] = $p;
                              }
                            }
                          }
                          $display = !empty($texts) ? implode(', ', $texts) : null;
                        } elseif ($q['type'] === 'truefalse') {
                          $lines = [];
                          if (is_array($ua)) {
                            foreach ($ua as $st) {
                              $sid = (int)($st['statement_id'] ?? 0);
                              $val = strtolower((string)($st['value'] ?? ''));
                              $opt = $optionModelLocal->find($sid);
                              $stmtText = $opt ? $opt['text'] : "(stmt #{$sid})";
                              $choice = $val === 'true' ? 'Benar' : ($val === 'false' ? 'Salah' : '(no answer)');
                              $lines[] = $stmtText . ' — ' . $choice;
                            }
                          }
                          $display = !empty($lines) ? implode("\n", $lines) : null;
                        } elseif ($q['type'] === 'matching') {
                          if (is_array($ua)) {
                            $pairs = [];
                            foreach ($ua as $p) {
                              if (is_array($p) && isset($p['left'], $p['right'])) $pairs[] = $p['left'] . ' → ' . $p['right'];
                              elseif (is_string($p)) $pairs[] = $p;
                            }
                            $display = !empty($pairs) ? implode('; ', $pairs) : null;
                          } else {
                            $display = is_string($ua) ? $ua : null;
                          }
                        } else {
                          $display = is_array($ua) ? json_encode($ua, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) : (string)$ua;
                        }
                      }
                      ?>

                      <div class="answer-pre">
                        <?= $display ?? '<span class="text-muted">-</span>' ?>
                      </div>
                    </div>

                    <!-- Feedback -->
                    <div class="col-lg-6">
                      <div class="d-flex align-items-center mb-2">
                        <i class="fas fa-comment-dots text-primary me-2"></i>
                        <h6 class="mb-0">Feedback</h6>
                      </div>

                      <div class="answer-pre">
                        <?php if (!empty($ar) && isset($ar['feedback']) && $ar['feedback'] !== ''): ?>
                          <?= $ar['feedback'] ?>
                        <?php else: ?>
                          <span class="text-muted">Tidak ada feedback tambahan</span>
                        <?php endif; ?>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>

    <!-- Footer -->
    <div class="text-center mt-5 mb-4">
      <div class="text-muted">
        <i class="fas fa-graduation-cap me-2"></i>
        Generated by Quiz System • <?= date('Y') ?>
      </div>
    </div>
  </div>

  <!-- JavaScript Libraries -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <!-- MathJax -->
  <script>
    window.MathJax = {
      tex: {
        inlineMath: [
          ['$', '$'],
          ['\\(', '\\)']
        ],
        displayMath: [
          ['$$', '$$'],
          ['\\[', '\\]']
        ]
      },
      svg: {
        fontCache: 'global'
      },
      options: {
        skipHtmlTags: ['script', 'noscript', 'style', 'textarea', 'pre', 'code'],
        renderActions: {
          addMenu: []
        }
      }
    };
  </script>
  <script src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-svg.js" async></script>

  <script>
    // MathJax typesetting
    document.addEventListener('DOMContentLoaded', function() {
      function typeset() {
        if (window.MathJax && MathJax.typesetPromise) {
          MathJax.typesetPromise().catch(function(err) {
            console.error('MathJax error:', err);
          });
        } else {
          setTimeout(typeset, 100);
        }
      }
      typeset();
    });

    // Add smooth animations
    document.addEventListener('DOMContentLoaded', function() {
      const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
      };

      const observer = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
          if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
          }
        });
      }, observerOptions);

      // Observe question items for animation
      document.querySelectorAll('.question-item').forEach(function(item) {
        item.style.opacity = '0';
        item.style.transform = 'translateY(20px)';
        item.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
        observer.observe(item);
      });
    });
  </script>
</body>

</html>