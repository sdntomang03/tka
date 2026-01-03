<!-- app/Views/quizzes/show.php -->
<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= esc($title) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    .card {
      border: none;
      box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    }

    .token-display {
      font-family: 'Courier New', monospace;
      font-size: 1.5rem;
      letter-spacing: 2px;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      padding: 1rem;
      border-radius: 8px;
      text-align: center;
    }

    .info-card {
      background: #f8f9fa;
      border-left: 4px solid #007bff;
    }

    .step-indicator {
      display: flex;
      align-items: center;
      margin-bottom: 1.5rem;
    }

    .step {
      width: 30px;
      height: 30px;
      border-radius: 50%;
      background: #e9ecef;
      color: #6c757d;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-right: 10px;
      font-size: 0.9rem;
      font-weight: 600;
    }

    .step-line {
      flex: 1;
      height: 2px;
      background: #e9ecef;
      margin: 0 10px;
    }

    .step.active {
      background: #007bff;
      color: white;
    }

    .step.completed {
      background: #28a745;
      color: white;
    }

    .step-text {
      font-size: 0.9rem;
      color: #6c757d;
    }

    .step-text.active {
      color: #007bff;
      font-weight: 600;
    }

    .step-text.completed {
      color: #28a745;
      font-weight: 600;
    }

    .token-input {
      font-family: 'Courier New', monospace;
      letter-spacing: 2px;
      font-weight: 600;
    }

    .success-message {
      display: none;
      animation: fadeIn 0.5s ease-in;
    }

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
  </style>
</head>

<body class="bg-light">

  <div class="container py-4">
    <!-- Navigation -->
    <nav class="mb-4">
      <a href="<?= site_url('quizzes') ?>" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar Quiz
      </a>
    </nav>

    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="card">
          <div class="card-header bg-white py-3">
            <h1 class="h4 mb-0 text-center text-primary">
              <i class="fas fa-clipboard-check me-2"></i><?= esc($quiz['title']) ?>
            </h1>
          </div>

          <div class="card-body p-4">
            <!-- Step Indicator -->
            <div class="step-indicator">
              <div class="step completed">
                <i class="fas fa-check"></i>
              </div>
              <div class="step-text completed">Informasi Quiz</div>

              <div class="step-line"></div>

              <div class="step active">
                <span>2</span>
              </div>
              <div class="step-text active">Verifikasi Token</div>

              <div class="step-line"></div>

              <div class="step">
                <span>3</span>
              </div>
              <div class="step-text">Mulai Quiz</div>
            </div>

            <?php if (!empty($quiz['description'])): ?>
              <div class="alert alert-info info-card">
                <div class="d-flex">
                  <i class="fas fa-info-circle me-3 mt-1 text-primary"></i>
                  <div>
                    <h6 class="alert-heading mb-2">Deskripsi Quiz</h6>
                    <?= nl2br(esc($quiz['description'])) ?>
                  </div>
                </div>
              </div>
            <?php endif; ?>

            <!-- Quiz Information -->
            <div class="row mb-4">
              <div class="col-md-6">
                <div class="card h-100 border-0 shadow-sm">
                  <div class="card-body text-center">
                    <i class="fas fa-clock fa-2x text-warning mb-3"></i>
                    <h6 class="card-title">Waktu Pengerjaan</h6>
                    <p class="card-text h5">
                      <?php
                      $s = isset($quiz['time_limit_seconds']) ? (int)$quiz['time_limit_seconds'] : null;
                      if ($s !== null) {

                        $minutes = floor($s / 60);
                        $seconds = $s % 60;
                        echo '<span class="text-dark">' . $minutes . ' menit</span>';
                        if ($seconds > 0) {
                          echo ' <span class="text-muted">' . $seconds . ' detik</span>';
                        }
                      } else {
                        echo '<span class="text-muted">Tidak dibatasi</span>';
                      }
                      ?>
                    </p>
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="card h-100 border-0 shadow-sm">
                  <div class="card-body text-center">
                    <i class="fas fa-calendar-alt fa-2x text-info mb-3"></i>
                    <h6 class="card-title">Dibuat Pada</h6>
                    <p class="card-text h5">
                      <span class="text-dark"><?= date('d M Y', strtotime($quiz['created_at'])) ?></span>
                      <br>
                      <small class="text-muted"><?= date('H:i', strtotime($quiz['created_at'])) ?> WIB</small>
                    </p>
                  </div>
                </div>
              </div>
            </div>

            <!-- Token Section -->
            <div class="token-section">
              <div class="text-center mb-3">
                <h4 class="text-success">
                  <i class="fas fa-shield-alt me-2"></i>Token Verifikasi
                </h4>
                <p class="text-muted">Masukkan token berikut untuk memulai quiz</p>
              </div>

              <div class="token-display mb-3">
                <strong id="quizToken">Loading token...</strong>
                <button class="btn btn-sm btn-light ms-2" onclick="copyToken()" title="Salin token">
                  <i class="fas fa-copy"></i>
                </button>
                <button class="btn btn-sm btn-light ms-1" onclick="generateNewToken()" title="Generate token baru">
                  <i class="fas fa-sync-alt"></i>
                </button>
              </div>

              <form id="tokenForm">
                <div class="mb-3">
                  <label for="tokenInput" class="form-label">
                    <i class="fas fa-key me-1"></i>Masukkan Token
                  </label>
                  <input
                    type="text"
                    class="form-control form-control-lg text-center token-input"
                    id="tokenInput"
                    name="token"
                    placeholder="Ketik token di sini..."
                    required
                    maxlength="8">
                  <div class="form-text">
                    Token terdiri dari 8 karakter acak (huruf dan angka)
                  </div>
                  <div class="invalid-feedback text-center">
                    <i class="fas fa-times-circle me-1"></i>Token tidak sesuai!
                  </div>
                </div>

                <div class="d-grid gap-2">
                  <button type="submit" class="btn btn-success btn-lg" id="submitBtn">
                    <i class="fas fa-play-circle me-2"></i>Verifikasi & Mulai Quiz
                  </button>
                </div>
              </form>

              <!-- Success Message -->
              <div class="alert alert-success success-message mt-3" id="successMessage">
                <div class="d-flex align-items-center">
                  <i class="fas fa-check-circle fa-2x me-3"></i>
                  <div>
                    <h5 class="alert-heading mb-1">Token Valid!</h5>
                    <p class="mb-0">Mengarahkan ke halaman quiz...</p>
                  </div>
                </div>
              </div>
            </div>

            <!-- Important Notes -->
            <div class="alert alert-warning mt-4">
              <div class="d-flex">
                <i class="fas fa-exclamation-triangle me-3 mt-1 text-warning"></i>
                <div>
                  <h6 class="alert-heading mb-2">Perhatian!</h6>
                  <ul class="mb-0 ps-3">
                    <li>Token harus dimasukkan dengan tepat (case-sensitive)</li>
                    <li>Klik ikon refresh untuk mendapatkan token baru</li>
                    <li>Quiz akan dimulai setelah token berhasil diverifikasi</li>
                    <li>Pastikan koneksi internet stabil selama pengerjaan quiz</li>
                    <li>Waktu akan terus berjalan setelah quiz dimulai</li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Generate random token
    function generateToken() {
      const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
      let token = '';
      for (let i = 0; i < 8; i++) {
        token += chars.charAt(Math.floor(Math.random() * chars.length));
      }
      return token;
    }

    // Initialize token
    let currentToken = generateToken();
    document.getElementById('quizToken').textContent = currentToken;

    // Generate new token
    function generateNewToken() {
      currentToken = generateToken();
      document.getElementById('quizToken').textContent = currentToken;
      document.getElementById('tokenInput').value = '';
      document.getElementById('tokenInput').classList.remove('is-invalid');
      document.getElementById('successMessage').style.display = 'none';

      // Show feedback
      const btn = event.target.closest('button');
      const originalHTML = btn.innerHTML;
      btn.innerHTML = '<i class="fas fa-check"></i>';
      btn.classList.remove('btn-light');
      btn.classList.add('btn-success');

      setTimeout(() => {
        btn.innerHTML = originalHTML;
        btn.classList.remove('btn-success');
        btn.classList.add('btn-light');
      }, 1000);
    }

    // Copy token to clipboard
    function copyToken() {
      navigator.clipboard.writeText(currentToken).then(() => {
        const btn = event.target.closest('button');
        const originalHTML = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-check"></i>';
        btn.classList.remove('btn-light');
        btn.classList.add('btn-success');

        setTimeout(() => {
          btn.innerHTML = originalHTML;
          btn.classList.remove('btn-success');
          btn.classList.add('btn-light');
        }, 2000);
      });
    }

    // Auto-focus on token input
    document.getElementById('tokenInput').focus();

    // Auto-uppercase and remove spaces
    document.getElementById('tokenInput').addEventListener('input', function(e) {
      this.value = this.value.toUpperCase().replace(/[^A-Z0-9]/g, '');
    });

    // Form validation
    document.getElementById('tokenForm').addEventListener('submit', function(e) {
      e.preventDefault();

      const tokenInput = document.getElementById('tokenInput').value.trim();
      const inputField = document.getElementById('tokenInput');
      const successMessage = document.getElementById('successMessage');

      if (tokenInput === currentToken) {
        // Success
        inputField.classList.remove('is-invalid');
        inputField.classList.add('is-valid');
        successMessage.style.display = 'block';

        // Disable form
        document.getElementById('submitBtn').disabled = true;
        document.getElementById('tokenInput').disabled = true;

        // Redirect to quiz start page after 2 seconds
        setTimeout(() => {
          window.location.href = '<?= site_url('quizzes/' . $quiz['id'] . '/start') ?>';
        }, 2000);

      } else {
        // Error
        inputField.classList.remove('is-valid');
        inputField.classList.add('is-invalid');
        successMessage.style.display = 'none';

        // Shake animation for error
        inputField.style.animation = 'shake 0.5s';
        setTimeout(() => {
          inputField.style.animation = '';
        }, 500);
      }
    });

    // Real-time validation
    document.getElementById('tokenInput').addEventListener('input', function(e) {
      const tokenInput = this.value.trim();

      if (tokenInput.length === 0) {
        this.classList.remove('is-valid', 'is-invalid');
      } else if (tokenInput === currentToken) {
        this.classList.remove('is-invalid');
        this.classList.add('is-valid');
      } else {
        this.classList.remove('is-valid');
        this.classList.add('is-invalid');
      }
    });

    // Add shake animation for error
    const style = document.createElement('style');
    style.textContent = `
    @keyframes shake {
      0%, 100% { transform: translateX(0); }
      25% { transform: translateX(-5px); }
      75% { transform: translateX(5px); }
    }
  `;
    document.head.appendChild(style);
  </script>
</body>

</html>