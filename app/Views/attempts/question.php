<?php // app/Views/attempts/question.php

/** Controller harus mengirim:
 *  $attempt, $question, $options, $prevAnswer, $allQuestionsMin, $currentIndex, $answeredIds
 */
?>
<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Soal - <?= esc($question['title'] ?? 'Soal') ?></title>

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
      --soft: #f1f5f9;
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
    .panel {
      border: 0;
      border-radius: var(--radius);
      box-shadow: var(--shadow);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      overflow: hidden;
    }

    .panel:hover {
      transform: translateY(-3px);
      box-shadow: var(--shadow-hover);
    }

    /* Navigation */
    .navbar {
      border-radius: var(--radius);
      box-shadow: var(--shadow);
    }

    /* Timer */
    .timer-pill {
      min-width: 140px;
      font-weight: 700;
      border-radius: 50px;
      padding: 10px 16px;
      background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
      color: white;
      box-shadow: 0 4px 12px rgba(67, 97, 238, 0.3);
    }

    .timer-pulse {
      animation: pulse 1.5s infinite;
    }

    @keyframes pulse {
      0% {
        transform: scale(1);
      }

      50% {
        transform: scale(1.05);
      }

      100% {
        transform: scale(1);
      }
    }

    /* Question Grid */
    .question-grid a {
      width: 48px;
      height: 48px;
      font-weight: 600;
      border-radius: 10px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      text-decoration: none;
      transition: all 0.3s ease;
      border: 2px solid transparent;
    }

    .question-grid a:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    /* Progress & Status */
    .progress-small {
      height: 8px;
      border-radius: 10px;
      background-color: rgba(67, 97, 238, 0.1);
    }

    .progress-bar {
      background: linear-gradient(90deg, var(--primary) 0%, var(--secondary) 100%);
      border-radius: 10px;
      transition: width 0.5s ease;
    }

    /* Question Content */
    .stem {
      font-size: 1.1rem;
      line-height: 1.7;
      background: var(--light);
      padding: 1.5rem;
      border-radius: var(--radius);
      border-left: 4px solid var(--primary);
    }



    /* Form Controls */
    .form-check-input:checked {
      background-color: var(--primary);
      border-color: var(--primary);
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

    /* Matching Questions */
    .match-container {
      display: flex;
      gap: 60px;
      align-items: flex-start;
    }

    .match-item {
      cursor: pointer;
      padding: 16px 20px;
      border-radius: 10px;
      background: var(--card-bg);
      border: 2px solid rgba(15, 23, 42, 0.08);
      transition: all 0.3s ease;
      margin-bottom: 12px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
    }

    .match-item:hover {
      transform: translateY(-3px);
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
      border-color: var(--primary-light);
    }

    .match-item.selected-left {
      background: var(--primary);
      color: white;
      border-color: var(--primary);
      box-shadow: 0 4px 15px rgba(67, 97, 238, 0.4);
    }

    .match-item.paired {
      background: var(--success);
      color: white;
      border-color: var(--success);
      box-shadow: 0 4px 15px rgba(76, 201, 240, 0.4);
    }

    /* Table Styling */
    .table {
      border-radius: var(--radius);
      overflow: hidden;
      box-shadow: var(--shadow);
    }

    .table th {
      background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
      color: white;
      border: none;
      font-weight: 600;
      padding: 1rem;
    }

    /* Modal Enhancements */
    .modal-content {
      border: none;
      border-radius: var(--radius);
      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
    }

    .modal-header {
      background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
      color: white;
      border-bottom: none;
      padding: 1.5rem;
    }

    /* Legend & Indicators */
    .legend-dot {
      width: 14px;
      height: 14px;
      border-radius: 4px;
      display: inline-block;
      margin-right: 8px;
      vertical-align: middle;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
      .match-container {
        flex-direction: column;
        gap: 20px;
      }

      .question-grid a {
        width: 40px;
        height: 40px;
        font-size: 0.9rem;
      }

      .stem {
        padding: 1rem;
        font-size: 1rem;
      }
    }

    /* Loading States */
    .btn:disabled {
      opacity: 0.7;
      cursor: not-allowed;
      transform: none !important;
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
  </style>
</head>

<body data-endtime="<?= esc($end_iso ?? '') ?>"
  data-remaining="<?= isset($remaining_seconds) ? (int)$remaining_seconds : '' ?>">

  <div class="container py-4">
    <?php
    $totalQuestions = isset($allQuestionsMin) && is_array($allQuestionsMin) ? count($allQuestionsMin) : 0;
    $currentNumber  = isset($currentIndex) ? (int)$currentIndex + 1 : 0;
    $answered       = isset($answeredIds) && is_array($answeredIds) ? count($answeredIds) : 0;
    $progress       = $totalQuestions > 0 ? ($answered / $totalQuestions) * 100 : 0;
    ?>

    <!-- Enhanced Header -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white mb-4 py-3 panel">
      <div class="container-fluid">
        <div class="d-flex align-items-center">
          <i class="fas fa-graduation-cap text-primary me-2 fs-4"></i>
          <span class="navbar-brand fw-bold">
            Soal <?= esc($currentNumber) ?> dari <?= esc($totalQuestions) ?>
          </span>
        </div>

        <div class="d-flex align-items-center gap-3">
          <!-- Progress Bar -->
          <div class="d-none d-md-flex align-items-center gap-2">
            <small class="text-muted fw-semibold">Progress</small>
            <div class="progress progress-small" style="width: 120px;">
              <div class="progress-bar" role="progressbar" style="width: <?= $progress ?>%"></div>
            </div>
            <small class="text-muted fw-semibold"><?= round($progress) ?>%</small>
          </div>

          <!-- Timer -->
          <div id="timerDisplay"
            class="timer-pill d-flex align-items-center justify-content-center"
            aria-live="polite" role="status" style="display:none;">
            <i class="fas fa-clock me-2"></i>
            <div class="d-flex flex-column align-items-start">
              <small class="text-white-50 lh-1">Sisa Waktu</small>
              <strong id="timerLabel" class="lh-1">--:--</strong>
            </div>
          </div>

          <!-- Question List Button -->
          <button class="btn btn-primary d-flex align-items-center"
            data-bs-toggle="modal" data-bs-target="#modalDaftarSoal"
            title="Buka daftar soal" aria-controls="modalDaftarSoal">
            <i class="fas fa-list-check me-2"></i>
            <span class="d-none d-sm-inline">Daftar Soal</span>
          </button>
        </div>
      </div>
    </nav>

    <div class="row">
      <!-- Main Content -->
      <main class="col-lg-9">
        <div id="mainContent" class="panel p-4 bg-white">
          <!-- Question Header -->
          <div class="d-flex justify-content-between align-items-start mb-4">
            <div>
              <h4 class="mb-1 text-primary"><?= esc($question['title'] ?? 'Soal') ?></h4>
              <small class="text-muted">
                <i class="fas fa-info-circle me-1"></i>
                Tipe: <?= esc(ucfirst($question['type'] ?? 'single')) ?>
              </small>
            </div>
            <div class="badge bg-light text-dark fs-6">
              <i class="fas fa-star me-1 text-warning"></i>
              <?= esc($currentNumber) ?>/<?= esc($totalQuestions) ?>
            </div>
          </div>

          <!-- Question Stem -->
          <div class="stem mb-2">
            <?= $question['stem'] ?? '' ?>
          </div>

          <!-- Answer Form -->
          <form id="qForm" method="post" action="<?= site_url('attempts/' . $attempt['id'] . '/answer') ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="question_id" value="<?= esc($question['id']) ?>">
            <input type="hidden" name="nav_target" id="nav_target" value="">

            <?php
            $prevVal = null;
            if (!empty($prevAnswer['answer'])) {
              $tmp = json_decode((string)$prevAnswer['answer'], true);
              $prevVal = (json_last_error() === JSON_ERROR_NONE) ? $tmp : (string)$prevAnswer['answer'];
            }
            ?>

            <!-- Options -->
            <?php if (!empty($options) && in_array($question['type'], ['single', 'multiple', 'truefalse'])): ?>

              <?php if ($question['type'] === 'multiple'):
                $prevSet = is_array($prevVal) ? array_map('strval', $prevVal) : [];
              ?>
                <div class="options-container">
                  <?php foreach ($options as $opt): ?>
                    <div class="form-check mb-3 p-3 border rounded">
                      <input class="form-check-input" type="checkbox" name="answer[]"
                        id="opt<?= esc($opt['id']) ?>" value="<?= esc($opt['id']) ?>"
                        <?= in_array((string)$opt['id'], $prevSet, true) ? 'checked' : '' ?>>
                      <label class="form-check-label fs-6" for="opt<?= esc($opt['id']) ?>">
                        <strong class="text-primary"><?= esc($opt['label']) ?>.</strong>
                        <span class="ms-1"><?= $opt['text'] ?></span>
                      </label>
                    </div>
                  <?php endforeach; ?>
                </div>

              <?php elseif ($question['type'] === 'truefalse'):
                $mapTF = [];
                if (is_array($prevVal)) {
                  foreach ($prevVal as $k => $v) {
                    if (is_array($v) && isset($v['statement_id'])) $mapTF[(string)$v['statement_id']] = (string)($v['value'] ?? '');
                    elseif ($v === 'true' || $v === 'false') $mapTF[(string)$k] = $v;
                  }
                }
              ?>
                <div class="alert alert-info mb-4">
                  <i class="fas fa-lightbulb me-2"></i>
                  <strong>Petunjuk:</strong> Tandai setiap pernyataan sebagai Benar atau Salah
                </div>
                <div class="table-responsive">
                  <table class="table table-hover">
                    <thead>
                      <tr>
                        <th width="60%">Pernyataan</th>
                        <th class="text-center" width="20%">Benar</th>
                        <th class="text-center" width="20%">Salah</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php foreach ($options as $idx => $opt):
                        $sid = (string)$opt['id'];
                        $prevChoice = $mapTF[$sid] ?? $mapTF[(string)$idx] ?? null;
                      ?>
                        <tr>
                          <td class="fw-medium"><?= $opt['text'] ?></td>
                          <td class="text-center">
                            <input type="radio" name="answer[<?= $idx ?>]" value="true"
                              class="form-check-input"
                              <?= $prevChoice === 'true' ? 'checked' : '' ?>>
                          </td>
                          <td class="text-center">
                            <input type="radio" name="answer[<?= $idx ?>]" value="false"
                              class="form-check-input"
                              <?= $prevChoice === 'false' ? 'checked' : '' ?>>
                          </td>
                        </tr>
                        <input type="hidden" name="statement_id[<?= $idx ?>]" value="<?= esc($opt['id']) ?>">
                      <?php endforeach; ?>
                    </tbody>
                  </table>
                </div>

              <?php else: // single 
              ?>
                <?php $prevSingle = is_scalar($prevVal) ? (string)$prevVal : null; ?>
                <div class="options-container">
                  <table class="table table-borderless align-middle">
                    <tbody>
                      <?php foreach ($options as $opt): ?>
                        <tr class="option-row">
                          <td class="pe-3" style="width: 40px;">
                            <input class="form-check-input" type="radio"
                              name="answer" id="opt<?= esc($opt['id']) ?>"
                              value="<?= esc($opt['id']) ?>"
                              <?= $prevSingle === (string)$opt['id'] ? 'checked' : '' ?>>
                          </td>
                          <td class="pe-3" style="width: 40px;">
                            <label for="opt<?= esc($opt['id']) ?>" class="fw-bold text-primary mb-0">
                              <?= esc($opt['label']) ?>.
                            </label>
                          </td>
                          <td>
                            <label for="opt<?= esc($opt['id']) ?>" class="mb-0 cursor-pointer">
                              <?= $opt['text'] ?>
                            </label>
                          </td>
                        </tr>
                      <?php endforeach; ?>
                    </tbody>
                  </table>
                </div>
              <?php endif; ?>

              <!-- Matching Question -->
            <?php elseif ($question['type'] === 'matching'): ?>
              <?php
              $pairs = $options;
              $lefts = [];
              $rights = [];
              foreach ($pairs as $p) {
                $lefts[] = $p['left_text'];
                $rights[] = $p['right_text'];
              }
              $shuffled = $rights;
              shuffle($shuffled);
              ?>

              <div class="alert alert-info mb-4">
                <i class="fas fa-project-diagram me-2"></i>
                <strong>Petunjuk:</strong> Klik item di kolom kiri, lalu klik item yang sesuai di kolom kanan
              </div>

              <div class="match-container">
                <div class="col" id="leftColumn" style="pointer-events:auto;">
                  <h6 class=" text-center mb-3 text-primary">
                    <i class="fas fa-list me-2"></i>KIRI
                  </h6>
                  <?php foreach ($lefts as $i => $l): ?>
                    <div class="match-item" data-index="<?= $i ?>" id="left-<?= $i ?>">
                      <strong><?= esc($l) ?></strong>
                    </div>
                  <?php endforeach; ?>
                </div>

                <div class="col" id="rightColumn" style="pointer-events:auto;">
                  <h6 class="text-center mb-3 text-primary">
                    <i class="fas fa-list me-2"></i>KANAN
                  </h6>
                  <?php foreach ($shuffled as $j => $r): ?>
                    <div class="match-item" data-value="<?= esc($r) ?>" id="right-<?= $j ?>">
                      <strong><?= esc($r) ?></strong>
                    </div>
                  <?php endforeach; ?>
                </div>
              </div>

              <input type="hidden" name="answer" id="matchingPayload"
                value="<?= esc(json_encode($prevVal ?? [], JSON_UNESCAPED_UNICODE)) ?>">
              <div class="mt-4 text-center">
                <button type="button" id="clearPairs" class="btn btn-outline-danger">
                  <i class="fas fa-eraser me-2"></i>Reset Semua Pasangan
                </button>
              </div>

            <?php else: ?>
              <div class="mb-4">
                <label for="answerText" class="form-label fw-semibold">
                  <i class="fas fa-edit me-2"></i>Jawaban Anda
                </label>

                <input
                  id="answerText"
                  class="form-control"
                  type="text"
                  name="answer"
                  placeholder="Ketik jawaban Anda di sini..."
                  value="<?= esc($prevVal) ?>">

              </div>
            <?php endif; ?>

            <!-- Navigation Controls -->
            <div class="controls-bottom mt-5 pt-4 border-top">
              <!-- Save Button -->
              <div class="d-flex justify-content-center mb-4">
                <button id="saveBtn" type="submit" class="btn btn-success px-5">
                  <i class="fas fa-save me-2"></i>Simpan Jawaban
                </button>
              </div>

              <!-- Navigation Buttons -->
              <div class="d-flex flex-column flex-lg-row justify-content-between align-items-center gap-3">
                <!-- Previous Button -->
                <div class="d-flex w-100 w-lg-auto">
                  <?php $prevQ = $allQuestionsMin[$currentIndex - 1] ?? null; ?>
                  <?php if ($prevQ): ?>
                    <a id="navPrev"
                      data-target="<?= site_url('attempts/' . $attempt['id'] . '/question/' . $prevQ['id']) ?>"
                      class="btn btn-outline-primary w-100"
                      role="button">
                      <i class="fas fa-arrow-left me-2"></i>Soal Sebelumnya
                    </a>
                  <?php endif; ?>
                </div>

                <!-- Next/Finish Button -->
                <div class="d-flex w-100 w-lg-auto">
                  <?php $nextQ = $allQuestionsMin[$currentIndex + 1] ?? null; ?>
                  <?php if ($nextQ): ?>
                    <a id="navNext"
                      data-target="<?= site_url('attempts/' . $attempt['id'] . '/question/' . $nextQ['id']) ?>"
                      class="btn btn-primary w-100"
                      role="button">
                      Soal Selanjutnya<i class="fas fa-arrow-right ms-2"></i>
                    </a>
                  <?php else: ?>
                    <button id="finish" type="button"
                      data-attempt-id="<?= (int)$attempt['id'] ?>"
                      class="btn btn-success w-100">
                      <i class="fas fa-flag-checkered me-2"></i>Selesaikan Quiz
                    </button>
                  <?php endif; ?>
                </div>
              </div>
            </div>
          </form>
        </div>
      </main>

      <!-- Sidebar -->
      <aside class="col-lg-3">
        <div class="panel p-4 bg-white sticky-top" style="top: 20px;">
          <h6 class="mb-3 text-primary">
            <i class="fas fa-chart-bar me-2"></i>Ringkasan Pengerjaan
          </h6>

          <!-- Progress Stats -->
          <div class="mb-4 p-3 bg-light rounded">
            <div class="d-flex justify-content-between mb-2">
              <small class="text-muted">Terkumpul</small>
              <small class="fw-bold text-primary"><?= $answered ?>/<?= $totalQuestions ?></small>
            </div>
            <div class="progress progress-small mb-2">
              <div class="progress-bar" role="progressbar" style="width: <?= $progress ?>%"></div>
            </div>
            <small class="text-muted"><?= round($progress) ?>% selesai</small>
          </div>

          <!-- Question Grid -->
          <div class="mb-4">
            <h6 class="mb-3">Daftar Soal</h6>
            <div class="d-flex flex-wrap gap-2 question-grid">
              <?php foreach ($allQuestionsMin as $i => $q):
                $isCurrent   = ($q['id'] == $question['id']);
                $isAnswered  = in_array((int)$q['id'], $answeredIds, true);
                $displayNum  = $q['order'] ?? ($i + 1);

                if ($isCurrent) {
                  $color = 'bg-primary text-white border-primary';
                } elseif ($isAnswered) {
                  $color = 'bg-success text-white border-success';
                } else {
                  $color = 'bg-light text-dark border';
                }
              ?>
                <a href="<?= site_url('attempts/' . $attempt['id'] . '/question/' . $q['id']) ?>"
                  class="<?= $color ?>"
                  title="Soal <?= esc($displayNum) ?>">
                  <?= esc($displayNum) ?>
                </a>
              <?php endforeach; ?>
            </div>
          </div>

          <!-- Legend -->
          <div class="border-top pt-3">
            <h6 class="mb-2">Keterangan</h6>
            <div class="small">
              <div class="d-flex align-items-center mb-2">
                <span class="legend-dot bg-primary"></span>
                <span>Sedang dikerjakan</span>
              </div>
              <div class="d-flex align-items-center mb-2">
                <span class="legend-dot bg-success"></span>
                <span>Sudah dijawab</span>
              </div>
              <div class="d-flex align-items-center">
                <span class="legend-dot bg-light border"></span>
                <span>Belum dijawab</span>
              </div>
            </div>
          </div>
        </div>
      </aside>
    </div>
  </div>
  <!-- Modal Gambar -->
  <!-- Modal gambar -->
  <div class="modal fade" id="imgModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content bg-transparent border-0">
        <img id="imgModalSrc" class="w-100 rounded shadow">
      </div>
    </div>
  </div>

  <!-- Modal: Daftar Soal -->
  <div class="modal fade" id="modalDaftarSoal" tabindex="-1" aria-labelledby="modalDaftarSoalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header">
          <div>
            <h5 class="modal-title" id="modalDaftarSoalLabel">
              <i class="fas fa-list-ol me-2"></i>Daftar Soal
            </h5>
            <div class="small text-white-80"><?= esc($answered) ?> terjawab dari <?= esc($totalQuestions) ?> soal</div>
          </div>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body">
          <!-- Search -->
          <div class="d-flex mb-4">
            <div class="input-group">
              <span class="input-group-text bg-light">
                <i class="fas fa-search text-muted"></i>
              </span>
              <input id="searchQuestion" class="form-control" placeholder="Cari nomor soal...">
            </div>
          </div>

          <!-- Question Grid -->
          <div id="modalQuestionGrid" class="d-flex flex-wrap gap-3 justify-content-center">
            <?php foreach ($allQuestionsMin as $i => $q):
              $isCurrent   = ($q['id'] == $question['id']);
              $isAnswered  = in_array((int)$q['id'], $answeredIds, true);
              $displayNum  = $q['order'] ?? ($i + 1);

              if ($isCurrent) {
                $color = 'bg-primary text-white border-primary';
              } elseif ($isAnswered) {
                $color = 'bg-success text-white border-success';
              } else {
                $color = 'bg-light text-dark border';
              }
            ?>
              <a href="<?= site_url('attempts/' . $attempt['id'] . '/question/' . $q['id']) ?>"
                class="d-flex justify-content-center align-items-center rounded <?= $color ?>"
                style="width: 60px; height: 60px; text-decoration: none; font-weight: 700; font-size: 1.1rem;"
                data-bs-dismiss="modal"
                title="Soal <?= esc($displayNum) ?>">
                <?= esc($displayNum) ?>
              </a>
            <?php endforeach; ?>
          </div>
        </div>
        <div class="modal-footer">
          <small class="text-muted">Klik nomor soal untuk langsung menuju ke soal tersebut</small>
        </div>
      </div>
    </div>
  </div>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
  <!-- MathJax -->
  <script>
    window.MathJax = {
      tex: {
        inlineMath: [
          ['\\(', '\\)'],
          ['$', '$']
        ],
        displayMath: [
          ['\\[', '\\]'],
          ['$$', '$$']
        ]
      },
      options: {
        skipHtmlTags: ['script', 'noscript', 'style', 'textarea', 'pre', 'code'],
        renderActions: {
          addMenu: []
        }
      }
    };
  </script>
  <script src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js"></script>

  <script>
    (function() {
      // -------------------------
      // Helper: serialize form
      // -------------------------
      function serialize(form) {
        return new URLSearchParams(new FormData(form)).toString();
      }
      // flag untuk menghindari pemanggilan auto-finish berulang
      let _autoFinishing = false;

      /**
       * Auto-finish: simpan jawaban sekarang (AJAX) lalu redirect ke halaman complete.
       * Bypass konfirmasi manual.
       */
      async function autofinish(attemptId) {
        if (!attemptId) return console.error('autofinish: attemptId required');
        if (window.__autofinish_running) return;
        window.__autofinish_running = true;

        try {
          // Ambil CSRF token dari form (CI4 renders <?= csrf_field() ?> di form)
          // csrf_token() mengembalikan nama field, mis: csrf_test_name
          const csrfFieldName = '<?= csrf_token() ?>';
          const csrfInput = document.querySelector('input[name="' + csrfFieldName + '"]');
          const fd = new FormData();

          if (csrfInput) {
            fd.append(csrfFieldName, csrfInput.value);
          } else {
            // Jika tidak ditemukan, coba meta (opsional)
            const metaName = document.querySelector('meta[name="csrf-name"]')?.getAttribute('content');
            const metaHash = document.querySelector('meta[name="csrf-hash"]')?.getAttribute('content');
            if (metaName && metaHash) fd.append(metaName, metaHash);
          }

          fd.append('autofinish', '1'); // flag optional

          const resp = await fetch('/attempts/' + encodeURIComponent(attemptId) + '/finish', {
            method: 'POST',
            body: fd,
            credentials: 'same-origin', // kirim cookie session
            headers: {
              'X-Requested-With': 'XMLHttpRequest'
            }
          });

          const txt = await resp.text();
          let data = null;
          try {
            data = JSON.parse(txt);
          } catch (e) {
            data = null;
          }

          if (!resp.ok) {
            console.error('autofinish failed', resp.status, txt);
            // jangan spam alert, tampilkan pesan singkat
            // fallback: reload halaman agar user tahu
            alert('Gagal menyelesaikan tes secara otomatis. Silakan refresh halaman.');
            return;
          }

          // jika server mengembalikan URL complete, redirect ke sana
          if (data && data.complete_url) {
            window.location.href = data.complete_url;
            return;
          }
          // jika server memberi redirect property
          if (data && data.redirect) {
            window.location.href = data.redirect;
            return;
          }
          // jika server mengonfirmasi finished, menuju halaman lengkap standar
          if (data && data.finished) {
            window.location.href = '/attempts/' + attemptId + '/complete';
            return;
          }

          // fallback: reload halaman
          window.location.reload();

        } catch (err) {
          console.error('autofinish error', err);
          alert('Terjadi kesalahan saat auto-finish. Silakan refresh halaman.');
        } finally {
          window.__autofinish_running = false;
        }
      }

      // -------------------------
      // AJAX save then navigate (keamanan: fallback non-AJAX)
      // -------------------------
      async function ajaxSaveThen(target) {
        const form = document.getElementById('qForm');
        if (!form) {
          location.href = target;
          return;
        }
        document.getElementById('saveBtn').disabled = true;
        try {
          const res = await fetch(form.action, {
            method: 'POST',
            headers: {
              'Content-Type': 'application/x-www-form-urlencoded',
              'X-Requested-With': 'XMLHttpRequest'
            },
            body: serialize(form),
            credentials: 'same-origin'
          });
          if (res.ok) {
            // jika target adalah link biasa, gunakan location (controller non-AJAX expects redirect)
            location.href = target;
          } else {
            alert('Gagal menyimpan (status ' + res.status + ')');
            document.getElementById('saveBtn').disabled = false;
          }
        } catch (e) {
          alert('Koneksi gagal.');
          document.getElementById('saveBtn').disabled = false;
        }
      }

      // nav handlers (prev/next/finish)
      document.addEventListener('click', function(e) {
        const a = e.target.closest('#navPrev, #navNext, #finish, #modalQuestionGrid a, .question-grid a');
        if (!a) return;
        // if modal grid item clicked: allow default (full navigation) so controller loads page
        // but for prev/next/finish, we intercept and save first
        if (a.matches('#modalQuestionGrid a, .question-grid a')) return;
        e.preventDefault();
        const target = a.dataset.target || a.href;
        if (!target) return;
        ajaxSaveThen(target);
      });

      // panggil server finish endpoint ketika user tekan Selesaikan
      document.addEventListener('click', async function(e) {
        const finishBtn = e.target.closest('#finish');
        if (!finishBtn) return;

        if (!confirm('Anda yakin ingin menyelesaikan quiz?')) return;

        try {
          $("#saveBtn").click();
          finishBtn.disabled = true;
          const attemptId = finishBtn.dataset.attemptId;
          // ambil CSRF token dari form (jika CSRF aktif). Contoh: input[name=csrf_test_name]
          const csrfTokenInput = document.querySelector('input[name="<?= csrf_token() ? csrf_token() : 'csrf_test_name' ?>"]');
          const headers = {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
          };
          const body = {}; // kosong jika CSRF via header/cookie; kalau via field, include token

          // jika CSRF memerlukan header/cookie, sesuaikan. Jika CSRF hanya via form field, gunakan fetch form data.
          const res = await fetch(`/attempts/${attemptId}/finish`, {
            method: 'POST',
            headers,
            body: JSON.stringify(body),
            credentials: 'same-origin'
          });

          if (!res.ok) {
            const txt = await res.text();
            alert('Gagal menyelesaikan quiz: ' + res.status + '\n' + txt);
            finishBtn.disabled = false;
            return;
          }

          const data = await res.json();
          if (data && data.finished && data.complete_url) {
            window.location = data.complete_url;
          } else {
            // fallback: ke halaman complete standard
            window.location = `/attempts/${attemptId}/complete`;
          }
        } catch (err) {
          alert('Terjadi kesalahan saat menyelesaikan quiz.');
          finishBtn.disabled = false;
        }
      });


      // -------------------------
      // Timer: uses body.dataset.endtime
      // -------------------------
      // -------------------------
      // Timer: uses body.dataset.endtime
      // -------------------------
      (function initTimer() {
        let tid;

        const body = document.body;
        const endIso = body.dataset.endtime || '';
        const remaining = parseInt(body.dataset.remaining || '0', 10) || 0;
        const timerEl = document.getElementById('timerDisplay');
        const timerLabel = document.getElementById('timerLabel');

        if (!timerEl || !timerLabel) return;

        let endTime = null;
        if (endIso) {
          endTime = new Date(endIso);
          if (isNaN(endTime)) endTime = null;
        }
        if (!endTime && remaining > 0) {
          endTime = new Date(Date.now() + remaining * 1000);
        }

        if (!endTime) {
          timerEl.style.display = 'none';
          return;
        }

        timerEl.style.display = 'inline-flex';

        function fmt(ms) {
          if (ms <= 0) return '00:00';
          const s = Math.floor(ms / 1000);
          const hh = Math.floor(s / 3600);
          const mm = Math.floor((s % 3600) / 60);
          const ss = s % 60;
          if (hh > 0) return `${String(hh).padStart(2,'0')}:${String(mm).padStart(2,'0')}:${String(ss).padStart(2,'0')}`;
          return `${String(mm).padStart(2,'0')}:${String(ss).padStart(2,'0')}`;
        }

        const attemptId = <?= (int) ($attempt['id'] ?? 0) ?>; // render server-side attempt id

        const tick = () => {
          const diff = endTime - new Date();
          if (diff <= 0) {
            timerLabel.textContent = 'Waktu habis';
            timerEl.classList.remove('bg-danger');
            timerEl.classList.add('bg-secondary', 'text-white');
            // panggil autoFinish dengan attemptId dari PHP
            autofinish(attemptId);
            if (tid) clearInterval(tid);
            return;
          }

          timerLabel.textContent = fmt(diff);
          if (diff <= 60000) timerEl.classList.add('timer-pulse');
          if (diff <= 5 * 60 * 1000) {
            timerEl.classList.remove('bg-danger');
            timerEl.classList.add('bg-warning', 'text-dark');
          }
        };

        tick();
        tid = setInterval(tick, 1000);
      })();

      // -------------------------
      // Matching logic (same approach: lazy load LeaderLine)
      // -------------------------
      let leftCol = document.getElementById('leftColumn');
      let rightCol = document.getElementById('rightColumn');
      if (!leftCol || !rightCol) {
        const row = document.querySelector('.row');
        if (row) {
          const cols = row.querySelectorAll('.col-md-6');
          if (!leftCol && cols[0]) leftCol = cols[0];
          if (!rightCol && cols[1]) rightCol = cols[1];
        }
      }
      if (leftCol && rightCol) {
        let firstLeft = null,
          pairings = [];

        function writePayload() {
          document.getElementById('matchingPayload').value = JSON.stringify(pairings.map(p => ({
            left: p.leftText,
            right: p.rightValue
          })));
        }

        function loadLeaderLine() {
          return new Promise((res, rej) => {
            if (window.LeaderLine) return res();
            const s = document.createElement('script');
            s.src = 'https://cdnjs.cloudflare.com/ajax/libs/leader-line/1.0.7/leader-line.min.js';
            s.onload = () => res();
            s.onerror = rej;
            document.head.appendChild(s);
          });
        }

        async function pair(leftEl, rightEl) {
          // remove any using same right
          pairings = pairings.filter(p => {
            if (p.rightId === rightEl.id) {
              try {
                p.line.remove()
              } catch (e) {};
              document.getElementById('left-' + p.leftIndex)?.classList.remove('paired');
              document.getElementById(p.rightId)?.classList.remove('paired');
              return false;
            }
            return true;
          });
          let line = null;
          if (window.LeaderLine) try {
            line = new LeaderLine(leftEl, rightEl, {
              color: '#0d6efd',
              size: 2,
              path: 'straight'
            });
            setTimeout(() => line.position(), 40);
          } catch (e) {}
          const leftIndex = parseInt(leftEl.dataset.index);
          pairings.push({
            leftIndex,
            leftText: leftEl.innerText.trim(),
            rightId: rightEl.id,
            rightValue: rightEl.dataset.value,
            line
          });
          leftEl.classList.add('paired');
          rightEl.classList.add('paired');
          writePayload();
        }

        document.addEventListener('click', async function(e) {
          const l = e.target.closest('#leftColumn .match-item');
          const r = e.target.closest('#rightColumn .match-item');
          if (l) {
            if (firstLeft === l) {
              l.classList.remove('selected-left');
              firstLeft = null;
            } else {
              document.querySelectorAll('#leftColumn .selected-left').forEach(x => x.classList.remove('selected-left'));
              l.classList.add('selected-left');
              firstLeft = l;
            }
            return;
          }
          if (r) {
            if (!firstLeft) {
              alert('Klik item kiri dulu.');
              return;
            }
            await loadLeaderLine().catch(() => {});
            pair(firstLeft, r);
            document.querySelectorAll('#leftColumn .selected-left').forEach(x => x.classList.remove('selected-left'));
            firstLeft = null;
          }
        });

        document.getElementById('clearPairs')?.addEventListener('click', function() {
          if (!confirm('Reset pasangan?')) return;
          pairings.forEach(p => p.line?.remove?.());
          pairings = [];
          document.querySelectorAll('.paired').forEach(x => x.classList.remove('paired'));
          writePayload();
        });

        // restore previous pairs if any
        try {
          const prev = JSON.parse(document.getElementById('matchingPayload').value || '[]');
          (async function restore() {
            if (!prev || !prev.length) return;
            await loadLeaderLine().catch(() => {});
            for (const pr of prev) {
              const leftEl = Array.from(document.querySelectorAll('#leftColumn .match-item')).find(x => x.textContent.trim() === (pr.left ?? '').trim());
              const rightEl = Array.from(document.querySelectorAll('#rightColumn .match-item')).find(x => (x.dataset.value && x.dataset.value.trim() === (pr.right ?? '').trim()) || x.textContent.trim() === (pr.right ?? '').trim());
              if (leftEl && rightEl) await pair(leftEl, rightEl);
            }
          })();
        } catch (e) {}
      }

      // -------------------------
      // Modal search filtering
      // -------------------------
      const search = document.getElementById('searchQuestion');
      if (search) {
        search.addEventListener('input', function() {
          const q = this.value.trim().toLowerCase();
          document.querySelectorAll('#modalQuestionGrid a').forEach(a => {
            const text = (a.textContent || '').toLowerCase();
            a.style.display = (!q || text.indexOf(q) !== -1) ? '' : 'none';
          });
        });
      }

    })();
  </script>
  <script>
    document.addEventListener("DOMContentLoaded", function() {
      const imgs = document.querySelectorAll(".stem img");

      imgs.forEach(img => {
        img.style.cursor = "zoom-in";
        img.addEventListener("click", function() {
          document.getElementById("imgModalSrc").src = this.src;
          new bootstrap.Modal(document.getElementById('imgModal')).show();
        });
      });
    });
  </script>

  <!-- Bootstrap JS (includes Popper) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>