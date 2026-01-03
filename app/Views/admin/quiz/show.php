<div class="container py-4">
    <!-- Header Section dengan Gradient -->
    <div class="card bg-gradient-primary border-0 shadow-lg mb-4">
        <div class="card-body py-4">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="d-flex align-items-center mb-2">
                        <i class="bi bi-journal-text display-6 text-white me-3"></i>
                        <div>
                            <h1 class="h2 mb-1 text-white"><?= esc($quiz['title']) ?></h1>
                            <p class="lead mb-0 text-white opacity-75"><?= esc($quiz['description']) ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 text-md-end">
                    <div class="d-flex flex-column flex-md-row gap-2 justify-content-md-end">
                        <a href="<?= base_url('admin/quiz') ?>" class="btn btn-light btn-sm">
                            <i class="bi bi-arrow-left me-1"></i>Kembali
                        </a>
                        <a href="<?= base_url('admin/question/create?quiz_id=' . $quiz['id']) ?>" class="btn btn-success btn-sm">
                            <i class="bi bi-plus-circle me-1"></i>Tambah Soal
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card card-stats border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="icon icon-shape bg-gradient-primary text-white rounded-circle shadow">
                                <i class="bi bi-clock"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h5 class="card-title text-muted mb-0">Waktu Pengerjaan</h5>
                            <span class="h4 font-weight-bold mb-0"><?= (int)$quiz['time_limit_seconds'] ?> detik</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card card-stats border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="icon icon-shape bg-gradient-success text-white rounded-circle shadow">
                                <i class="bi bi-list-check"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h5 class="card-title text-muted mb-0">Total Soal</h5>
                            <span class="h4 font-weight-bold mb-0"><?= count($questions) ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-transparent py-3">
                    <h6 class="mb-0">
                        <i class="bi bi-gear me-2"></i>Pengaturan Quiz
                    </h6>
                </div>
                <div class="card-body">
                    <div class="settings-preview">
                        <pre class="bg-light p-3 rounded border small mb-0 font-monospace"><?= esc($quiz['settings']) ?></pre>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>
    <!-- Questions Section -->
    <div class="card border-0 shadow-lg">
        <div class="card-header bg-white py-3 border-bottom">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bi bi-pencil-square me-2 text-primary"></i>
                    Daftar Soal
                    <span class="badge bg-primary ms-2"><?= count($questions) ?></span>
                </h5>
                <div class="d-flex gap-2">
                    <button class="btn btn-outline-secondary btn-sm" id="toggle-all">
                        <i class="bi bi-arrows-expand me-1"></i>Toggle All
                    </button>
                    <button class="btn btn-outline-primary btn-sm" id="expand-all">
                        <i class="bi bi-chevron-down me-1"></i>Expand All
                    </button>
                    <button class="btn btn-outline-primary btn-sm" id="collapse-all">
                        <i class="bi bi-chevron-up me-1"></i>Collapse All
                    </button>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            <?php if (! empty($questions)): ?>
                <div class="list-group list-group-flush">
                    <?php foreach ($questions as $idx => $item):
                        $q = $item['question'];
                        $extras = $item['extras'];
                        $uiId = 'q-' . $q['id'];
                        $typeColors = [
                            'single_choice' => 'primary',
                            'multiple_choice' => 'success',
                            'multiple_answer' => 'warning',
                            'matching' => 'info',
                            'essay' => 'secondary'
                        ];
                        $typeColor = $typeColors[$q['type'] ?? 'default'] ?? 'secondary';
                    ?>
                        <div class="list-group-item border-0 p-0">
                            <div class="card question-card mb-0 border-0 rounded-0">
                                <div class="card-header bg-light border-bottom-0 py-3" id="heading-<?= $uiId ?>">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="d-flex align-items-center flex-grow-1">
                                            <button class="btn btn-sm btn-link text-decoration-none p-0 me-3"
                                                data-bs-toggle="collapse"
                                                data-bs-target="#collapse-<?= $uiId ?>"
                                                aria-expanded="false"
                                                aria-controls="collapse-<?= $uiId ?>">
                                                <i class="bi bi-chevron-down toggle-icon"></i>
                                            </button>
                                            <div class="d-flex align-items-center">
                                                <span class="badge bg-<?= $typeColor ?> me-2">
                                                    <?= strtoupper(esc($q['type'])) ?>
                                                </span>
                                                <div>
                                                    <h6 class="mb-0 fw-bold">Soal <?= esc($q['order']) ?></h6>
                                                    <small class="text-muted"><?= esc($q['title']) ?></small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex gap-2">
                                            <span class="badge bg-light text-dark border">
                                                <i class="bi bi-star-fill text-warning me-1"></i>
                                                <?= esc($q['points']) ?> pts
                                            </span>
                                            <div class="btn-group btn-group-sm">
                                                <a href="<?= base_url('admin/question/edit/' . $q['id']) ?>"
                                                    class="btn btn-outline-primary"
                                                    data-bs-toggle="tooltip"
                                                    title="Edit Soal">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <button class="btn btn-outline-danger delete-question"
                                                    data-id="<?= $q['id'] ?>"
                                                    data-title="<?= esc($q['title']) ?>"
                                                    data-bs-toggle="tooltip"
                                                    title="Hapus Soal">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div id="collapse-<?= $uiId ?>" class="collapse" aria-labelledby="heading-<?= $uiId ?>">
                                    <div class="card-body pt-3">
                                        <!-- Question Content -->
                                        <div class="question-content mb-4">
                                            <?php if (! empty($q['stem'])): ?>
                                                <div class="bg-light p-3 rounded mb-3">
                                                    <h6 class="text-muted mb-2">Pertanyaan:</h6>
                                                    <div class="question-stem"><?= $q['stem'] ?></div>
                                                </div>
                                            <?php endif; ?>

                                            <?php if (! empty($q['media_url'])): ?>
                                                <div class="media-preview mb-3">
                                                    <h6 class="text-muted mb-2">Media:</h6>
                                                    <img src="<?= esc($q['media_url']) ?>"
                                                        alt="Media soal"
                                                        class="img-fluid rounded shadow-sm"
                                                        style="max-height: 250px">
                                                </div>
                                            <?php endif; ?>
                                        </div>

                                        <!-- Question Type Specific Content -->
                                        <div class="question-answer-section">
                                            <?php
                                            $type = $q['type'] ?? 'default';
                                            switch ($type) {
                                                case 'multiple_choice':
                                                case 'single_choice':
                                                case 'multiple_answer':
                                                    echo view('admin/quiz/partials/question_mc', [
                                                        'question' => $q,
                                                        'options' => ($extras['options'] ?? [])
                                                    ]);
                                                    break;
                                                case 'matching':
                                                    echo view('admin/quiz/partials/question_matching', [
                                                        'question' => $q,
                                                        'pairs' => ($extras['pairs'] ?? [])
                                                    ]);
                                                    break;
                                                default:
                                                    echo view('admin/quiz/partials/question_default', ['question' => $q]);
                                                    break;
                                            }
                                            ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <!-- Empty State -->
                <div class="text-center py-5">
                    <div class="empty-state">
                        <i class="bi bi-journal-x display-1 text-muted mb-3"></i>
                        <h5 class="text-muted mb-3">Belum Ada Soal</h5>
                        <p class="text-muted mb-4">Mulai tambahkan soal pertama untuk quiz ini</p>
                        <a href="<?= base_url('admin/question/create?quiz_id=' . $quiz['id']) ?>"
                            class="btn btn-primary">
                            <i class="bi bi-plus-circle me-1"></i>Tambah Soal Pertama
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title text-danger" id="deleteModalLabel">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>Konfirmasi Hapus
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center py-4">
                <i class="bi bi-trash display-4 text-danger mb-3"></i>
                <h6 class="mb-3">Yakin ingin menghapus soal ini?</h6>
                <p class="text-muted mb-0" id="questionTitle"></p>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form id="deleteForm" method="post" class="d-inline">
                    <?= csrf_field() ?>
                    <input type="hidden" name="_method" value="DELETE">
                    <button type="submit" class="btn btn-danger">Hapus Soal</button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-gradient-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
    }

    .card-stats .icon {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .question-card {
        transition: all 0.3s ease;
        border-left: 4px solid transparent !important;
    }

    .question-card:hover {
        background-color: #f8f9fa;
        border-left-color: #007bff !important;
    }

    .question-card .card-header {
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    .question-card .card-header:hover {
        background-color: #e9ecef !important;
    }

    .toggle-icon {
        transition: transform 0.3s ease;
    }

    .collapsed .toggle-icon {
        transform: rotate(-90deg);
    }

    .empty-state {
        max-width: 400px;
        margin: 0 auto;
    }

    .settings-preview pre {
        font-size: 0.875rem;
        max-height: 120px;
        overflow-y: auto;
    }

    .question-stem {
        line-height: 1.6;
    }

    .question-stem img {
        max-width: 100%;
        height: auto;
    }

    @media (max-width: 768px) {
        .card-header .d-flex {
            flex-direction: column;
            align-items: flex-start !important;
            gap: 1rem;
        }

        .card-header .btn-group {
            align-self: flex-end;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize tooltips
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        const tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });

        // Toggle all questions
        document.getElementById('toggle-all')?.addEventListener('click', function() {
            const collapses = document.querySelectorAll('.question-card .collapse');
            const anyOpen = Array.from(collapses).some(collapse => collapse.classList.contains('show'));

            collapses.forEach(collapse => {
                if (anyOpen) {
                    bootstrap.Collapse.getInstance(collapse)?.hide();
                } else {
                    new bootstrap.Collapse(collapse).show();
                }
            });
        });

        // Expand all questions
        document.getElementById('expand-all')?.addEventListener('click', function() {
            document.querySelectorAll('.question-card .collapse').forEach(collapse => {
                new bootstrap.Collapse(collapse).show();
            });
        });

        // Collapse all questions
        document.getElementById('collapse-all')?.addEventListener('click', function() {
            document.querySelectorAll('.question-card .collapse').forEach(collapse => {
                bootstrap.Collapse.getInstance(collapse)?.hide();
            });
        });

        // Delete question modal
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        const deleteForm = document.getElementById('deleteForm');
        const questionTitle = document.getElementById('questionTitle');

        document.querySelectorAll('.delete-question').forEach(button => {
            button.addEventListener('click', function() {
                const questionId = this.getAttribute('data-id');
                const title = this.getAttribute('data-title');

                questionTitle.textContent = `"${title}"`;
                deleteForm.action = `<?= base_url('admin/question/delete/') ?>${questionId}`;
                deleteModal.show();
            });
        });

        // Update toggle icons on collapse
        document.querySelectorAll('.question-card .collapse').forEach(collapse => {
            collapse.addEventListener('show.bs.collapse', function() {
                const toggleIcon = this.closest('.question-card').querySelector('.toggle-icon');
                toggleIcon.style.transform = 'rotate(0deg)';
            });

            collapse.addEventListener('hide.bs.collapse', function() {
                const toggleIcon = this.closest('.question-card').querySelector('.toggle-icon');
                toggleIcon.style.transform = 'rotate(-90deg)';
            });
        });
    });
</script>