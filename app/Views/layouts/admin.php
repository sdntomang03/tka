<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Admin - Quiz</title>

    <!-- Bootstrap 5 CSS (CDN) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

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
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light mb-4">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?= base_url('admin/quiz') ?>">
                <i class="bi bi-journal-text me-2"></i>Admin Quiz
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('admin/quiz') ?>">
                            <i class="bi bi-list-check me-1"></i>Quiz
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('admin/question') ?>">
                            <i class="bi bi-pencil-square me-1"></i>Soal
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <?php
    // allow controller to pass pager/quizzes into layout as variables
    // render content view and pass current variables
    echo view($content ?? 'admin/quiz/index', isset($data) ? $data : []);
    ?>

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

    <!-- Bootstrap 5 JS (CDN) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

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
</body>

</html>