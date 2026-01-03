<!-- app/Views/quizzes/index.php -->
<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?= esc($title) ?></title>
  <!-- Bootstrap CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome untuk ikon -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    .navbar-brand {
      font-weight: 600;
    }

    .table th {
      border-top: none;
      font-weight: 600;
    }

    .user-dropdown {
      min-width: 200px;
    }

    .main-content {
      min-height: calc(100vh - 120px);
    }

    .footer {
      background-color: #f8f9fa;
      border-top: 1px solid #dee2e6;
    }
  </style>
</head>

<body class="bg-light">
  <!-- Navigation Bar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
      <a class="navbar-brand" href="<?= site_url() ?>">
        <i class="fas fa-tachometer-alt me-2"></i>QuizApp
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav me-auto">
          <li class="nav-item">
            <a class="nav-link active" href="<?= site_url('quizzes') ?>">
              <i class="fas fa-list me-1"></i> Daftar Quiz
            </a>
          </li>
        </ul>

        <!-- User Menu dengan Dropdown -->
        <ul class="navbar-nav">
          <?php if (logged_in()): ?>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                <i class="fas fa-user-circle me-1"></i>
                <?= user()->username ?? 'User' ?>
              </a>
              <ul class="dropdown-menu dropdown-menu-end user-dropdown">
                <li>
                  <span class="dropdown-item-text">
                    <small>Login sebagai</small><br>
                    <strong><?= user()->nama ?? 'User' ?></strong>
                  </span>
                </li>
                <li>
                  <hr class="dropdown-divider">
                </li>
                <li>
                  <a class="dropdown-item" href="#">
                    <i class="fas fa-user me-2"></i> Profil Saya
                  </a>
                </li>
                <li>
                  <a class="dropdown-item" href="#">
                    <i class="fas fa-chart-line me-2"></i> Hasil Saya
                  </a>
                </li>
                <li>
                  <hr class="dropdown-divider">
                </li>
                <li>
                  <a class="dropdown-item text-danger" href="<?= site_url('logout') ?>">
                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                  </a>
                </li>
              </ul>
            </li>
          <?php else: ?>
            <li class="nav-item">
              <a class="nav-link" href="<?= site_url('login') ?>">
                <i class="fas fa-sign-in-alt me-1"></i> Login
              </a>
            </li>
          <?php endif; ?>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Main Content -->
  <div class="main-content">
    <div class="container py-4">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
          <h1 class="h3 mb-1 text-dark"><?= esc($title) ?></h1>
          <p class="text-muted mb-0">Daftar kuis yang tersedia untuk dikerjakan</p>
        </div>
        <form class="d-flex" method="get" action="<?= site_url('quizzes') ?>">
          <div class="input-group">
            <input name="q" class="form-control form-control-sm" type="search" placeholder="Cari quiz..." value="<?= esc($q) ?>">
            <button class="btn btn-sm btn-primary" type="submit">
              <i class="fas fa-search me-1"></i> Cari
            </button>
          </div>
        </form>
      </div>

      <?php if (empty($quizzes)): ?>
        <div class="card shadow-sm">
          <div class="card-body text-center py-5">
            <i class="fas fa-clipboard-list fa-3x text-muted mb-3"></i>
            <h4 class="text-muted">Belum ada quiz tersedia</h4>
            <p class="text-muted">Silakan periksa kembali nanti atau hubungi administrator.</p>
          </div>
        </div>
      <?php else: ?>
        <div class="card shadow-sm">
          <div class="table-responsive">
            <table class="table table-hover mb-0">
              <thead class="table-light">
                <tr>
                  <th style="width:60px">#</th>
                  <th>Judul</th>
                  <th>Deskripsi</th>
                  <th style="width:140px">Waktu</th>
                  <th style="width:160px">Dibuat</th>
                  <th style="width:120px" class="text-center">Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php $i = ($pager->getCurrentPage() - 1) * $pager->getPerPage() + 1; ?>
                <?php foreach ($quizzes as $quiz): ?>
                  <tr>
                    <td class="text-muted"><?= $i++ ?></td>
                    <td>
                      <div class="fw-semibold"><?= esc($quiz['title']) ?></div>
                    </td>
                    <td style="max-width:320px">
                      <?= esc(character_limiter(strip_tags($quiz['description']), 120)) ?>
                    </td>
                    <td>
                      <?php
                      $s = isset($quiz['time_limit_seconds']) ? (int)$quiz['time_limit_seconds'] : null;
                      if ($s !== null) {
                        $minutes = floor($s / 60);
                        $seconds = $s % 60;
                        echo $minutes . ' menit' . ($seconds > 0 ? ' ' . $seconds . ' detik' : '');
                      } else {
                        echo '-';
                      }
                      ?>
                    </td>
                    <td class="text-muted">
                      <small><?= date('d M Y', strtotime($quiz['created_at'])) ?></small><br>
                      <small class="text-muted"><?= date('H:i', strtotime($quiz['created_at'])) ?></small>
                    </td>
                    <td class="text-center">
                      <a href="<?= site_url('quizzes/' . $quiz['id']) ?>" class="btn btn-sm btn-success">
                        <i class="fas fa-play me-1"></i> Kerjakan
                      </a>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>

        <!-- pagination -->
        <div class="d-flex justify-content-center mt-4">
          <?= $pager->links() ?>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Footer -->
  <footer class="footer mt-5 py-3">
    <div class="container">
      <div class="d-flex justify-content-between align-items-center">
        <span class="text-muted">&copy; <?= date('Y') ?> QuizApp. All rights reserved.</span>
        <div>
          <a href="#" class="text-muted me-3"><i class="fas fa-question-circle"></i> Bantuan</a>
          <a href="#" class="text-muted"><i class="fas fa-envelope"></i> Kontak</a>
        </div>
      </div>
    </div>
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>