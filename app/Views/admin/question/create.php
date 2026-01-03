<!-- app/Views/admin/question_create.php -->
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Buat Soal - Admin</title>

    <meta name="csrf-name" content="<?= csrf_token() ?>">
    <meta name="csrf-hash" content="<?= csrf_hash() ?>">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <!-- MathJax config MUST come BEFORE loading MathJax script -->
    <script>
        window.MathJax = {
            tex: {
                inlineMath: [
                    ['\\(', '\\)'],
                    ['$', '$']
                ],
                displayMath: [
                    ['\\[', '\\]']
                ]
            },
            options: {
                // abaikan elemen yang punya kelas ini
                ignoreHtmlClass: 'mathjax-ignore',
                // tetap skip tag tertentu
                skipHtmlTags: ['script', 'noscript', 'style', 'textarea', 'pre', 'code']
            }
        };
    </script>
    <script src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js"></script>

    <!-- jQuery (Summernote membutuhkan jQuery) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Summernote (Lite) CSS + JS -->
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.js"></script>

    <style>
        :root {
            --primary-color: #4361ee;
            --secondary-color: #3f37c9;
            --success-color: #4cc9f0;
            --light-bg: #f8f9fa;
            --card-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            --card-shadow-hover: 0 8px 15px rgba(0, 0, 0, 0.07);
        }

        body {
            background: var(--light-bg);
            padding: 20px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .header-section {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            border-radius: 10px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: var(--card-shadow);
        }

        .card {
            border: none;
            border-radius: 10px;
            box-shadow: var(--card-shadow);
            transition: all 0.3s ease;
            margin-bottom: 1.5rem;
        }

        .card:hover {
            box-shadow: var(--card-shadow-hover);
        }

        .card-header {
            background-color: white;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            font-weight: 600;
            padding: 1rem 1.25rem;
            border-radius: 10px 10px 0 0 !important;
        }

        .form-label {
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #495057;
        }

        .form-control,
        .form-select {
            border-radius: 8px;
            padding: 0.75rem;
            border: 1px solid #dee2e6;
            transition: all 0.2s;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(67, 97, 238, 0.25);
        }

        .btn {
            border-radius: 8px;
            font-weight: 500;
            padding: 0.75rem 1.5rem;
            transition: all 0.2s;
        }

        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .btn-primary:hover {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
            transform: translateY(-2px);
        }

        .btn-outline-secondary:hover {
            transform: translateY(-2px);
        }

        .option-row,
        .match-row,
        .isian-row {
            gap: .75rem;
            display: flex;
            align-items: center;
            padding: 1rem;
            border-radius: 8px;
            background-color: #f8f9fa;
            margin-bottom: 0.75rem;
            transition: all 0.2s;
        }

        .option-row:hover,
        .match-row:hover,
        .isian-row:hover {
            background-color: #e9ecef;
        }

        .option-row textarea,
        .match-row input[type="text"],
        .isian-row input[type="text"] {
            flex: 1;
        }

        .btn-remove-option,
        .btn-remove-match {
            border-radius: 6px;
        }

        .sidebar-card {
            position: sticky;
            top: 20px;
        }

        .step-indicator {
            display: flex;
            margin-bottom: 1.5rem;
            background: white;
            border-radius: 10px;
            padding: 0.5rem;
            box-shadow: var(--card-shadow);
        }

        .step {
            flex: 1;
            text-align: center;
            padding: 0.75rem;
            border-radius: 8px;
            font-weight: 500;
            color: #6c757d;
            transition: all 0.3s;
        }

        .step.active {
            background-color: var(--primary-color);
            color: white;
        }

        .step.completed {
            background-color: #e7f1ff;
            color: var(--primary-color);
        }

        .step-number {
            display: inline-block;
            width: 24px;
            height: 24px;
            line-height: 24px;
            border-radius: 50%;
            background: #dee2e6;
            color: #6c757d;
            margin-right: 0.5rem;
            font-size: 0.8rem;
        }

        .step.active .step-number {
            background: white;
            color: var(--primary-color);
        }

        .step.completed .step-number {
            background: var(--primary-color);
            color: white;
        }

        .editor-header {
            display: flex;
            justify-content: between;
            align-items: center;
            margin-bottom: 0.5rem;
        }

        .editor-header .form-label {
            margin-bottom: 0;
            flex-grow: 1;
        }

        .math-button {
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            color: white;
            border: none;
            border-radius: 6px;
            padding: 0.4rem 0.8rem;
            font-weight: 500;
            font-size: 0.875rem;
            transition: all 0.2s;
            margin-left: 0.5rem;
        }

        .math-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .preview-card {
            background: #f8f9fa;
            border: 1px dashed #adb5bd;
        }

        /* agar area editor punya tinggi minimal */
        .summernote-textarea {
            min-height: 80px;
        }

        @media (max-width: 768px) {

            .option-row,
            .match-row,
            .isian-row {
                flex-direction: column;
                align-items: stretch;
            }

            .step-indicator {
                flex-direction: column;
            }

            .step {
                margin-bottom: 0.5rem;
            }

            .editor-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .math-button {
                margin-left: 0;
                margin-top: 0.5rem;
                align-self: flex-end;
            }
        }
    </style>

</head>

<body>
    <div class="container">
        <!-- Header Section -->
        <div class="header-section">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="mb-1"><i class="bi bi-pencil-square me-2"></i>Buat Soal Baru</h2>
                    <p class="mb-0 opacity-75">Buat dan kelola soal untuk kuis Anda</p>
                </div>
                <a href="<?= site_url('admin/quiz/show/' . $quiz_id) ?>" class="btn btn-light">
                    <i class="bi bi-arrow-left me-1"></i>Kembali ke Daftar
                </a>
            </div>
        </div>

        <!-- Step Indicator -->
        <div class="step-indicator">
            <div class="step active">
                <span class="step-number">1</span>
                <span>Informasi Dasar</span>
            </div>
            <div class="step">
                <span class="step-number">2</span>
                <span>Konten Soal</span>
            </div>
            <div class="step">
                <span class="step-number">3</span>
                <span>Opsi Jawaban</span>
            </div>
            <div class="step">
                <span class="step-number">4</span>
                <span>Tinjau & Simpan</span>
            </div>
        </div>

        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger d-flex align-items-center">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <div>
                    <h6 class="alert-heading mb-1">Terjadi Kesalahan</h6>
                    <ul class="mb-0 ps-3">
                        <?php foreach (session()->getFlashdata('errors') as $e): ?>
                            <li><?= esc($e) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        <?php endif; ?>

        <form id="question-create-form" action="<?= site_url('admin/question/store') ?>" method="post" class="needs-validation" novalidate>
            <?= csrf_field() ?>
            <input type="hidden" name="quiz_id" value="<?= esc($quiz_id ?? '') ?>">

            <div class="row g-4">
                <!-- Sidebar -->
                <div class="col-lg-4">
                    <div class="card sidebar-card">
                        <div class="card-header">
                            <i class="bi bi-gear me-2"></i>Pengaturan Soal
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label for="q-type" class="form-label">Tipe Soal</label>
                                <select class="form-select" name="type" id="q-type" required>
                                    <option value="single">Pilihan Tunggal</option>
                                    <option value="multiple">Pilihan Ganda Kompleks</option>
                                    <option value="truefalse">Benar / Salah</option>
                                    <option value="isian">Isian (Free Text)</option>
                                    <option value="matching">Matching (Pasangan)</option>
                                </select>
                                <div class="form-text">Pilih format pertanyaan yang sesuai</div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Bobot (Points)</label>
                                <div class="input-group">
                                    <input type="number" step="0.1" name="points" class="form-control" value="1" required>
                                    <span class="input-group-text">pts</span>
                                </div>
                                <div class="form-text">Nilai untuk jawaban yang benar</div>
                            </div>

                            <div class="d-grid gap-2 mt-4">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-check-circle me-1"></i>Simpan Soal
                                </button>
                                <a href="<?= site_url('admin/question') ?>" class="btn btn-outline-secondary">
                                    <i class="bi bi-x-circle me-1"></i>Batal
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <i class="bi bi-info-circle me-2"></i>Panduan Cepat
                        </div>
                        <div class="card-body">
                            <div class="d-flex mb-2">
                                <i class="bi bi-image text-primary me-2"></i>
                                <span>Gunakan tombol <strong>Gambar</strong> untuk menyisipkan gambar</span>
                            </div>
                            <div class="d-flex mb-2">
                                <i class="bi bi-calculator text-primary me-2"></i>
                                <span>Gunakan tombol <strong>Insert Math</strong> untuk memasukkan LaTeX</span>
                            </div>
                            <div class="d-flex">
                                <i class="bi bi-eye text-primary me-2"></i>
                                <span>MathJax akan merender LaTeX pada tampilan soal</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Main Content -->
                <div class="col-lg-8">
                    <!-- Question Stem -->
                    <div class="card">
                        <div class="card-header">
                            <i class="bi bi-chat-left-text me-2"></i>Pertanyaan
                        </div>
                        <div class="card-body">
                            <div class="editor-header">
                                <label class="form-label">Stem / Soal (HTML diperbolehkan)</label>
                                <button type="button" class="btn math-button insert-math-btn" data-target="stem-editor">
                                    <i class="bi bi-calculator me-1"></i>Insert Math
                                </button>
                            </div>
                            <textarea id="stem-editor" name="stem" rows="6" class="form-control summernote-textarea" placeholder="Tulis pertanyaan di sini..."></textarea>
                            <div class="form-text mt-2">
                                <i class="bi bi-lightbulb"></i> Gunakan editor untuk memformat teks, menambahkan gambar, atau menyisipkan rumus matematika.
                            </div>
                        </div>
                    </div>

                    <!-- Answer Options -->
                    <div id="type-panels">
                        <!-- Single/Multiple/TrueFalse Options -->
                        <div class="card type-panel" data-types="single,multiple,truefalse">
                            <div class="card-header">
                                <i class="bi bi-list-check me-2"></i>Opsi Jawaban
                            </div>
                            <div class="card-body">
                                <div id="options-list" class="mb-3"></div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <button id="add-option" type="button" class="btn btn-outline-primary">
                                        <i class="bi bi-plus-circle me-1"></i>Tambah Opsi
                                    </button>
                                    <div class="text-muted small">
                                        <i class="bi bi-info-circle me-1"></i>Setiap opsi mendukung gambar dan LaTeX
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Isian Options -->
                        <div class="card type-panel d-none" data-types="isian">
                            <div class="card-header">
                                <i class="bi bi-keyboard me-2"></i>Kunci Jawaban Isian
                            </div>
                            <div class="card-body">
                                <div id="isian-keys" class="mb-3"></div>
                                <button id="add-isian-key" type="button" class="btn btn-outline-primary">
                                    <i class="bi bi-plus-circle me-1"></i>Tambah Kunci
                                </button>
                                <div class="form-text mt-2">
                                    Siswa akan dianggap benar jika jawabannya cocok dengan salah satu kunci.
                                </div>
                            </div>
                        </div>

                        <!-- Matching Options -->
                        <div class="card type-panel d-none" data-types="matching">
                            <div class="card-header">
                                <i class="bi bi-arrow-left-right me-2"></i>Pasangkan Item
                            </div>
                            <div class="card-body">
                                <div id="matching-list" class="mb-3"></div>
                                <button id="add-match" type="button" class="btn btn-outline-primary">
                                    <i class="bi bi-plus-circle me-1"></i>Tambah Pasangan
                                </button>
                                <div class="form-text mt-2">
                                    Buat pasangan antara item di kolom kiri dan kanan.
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Preview Section -->
                    <div class="card preview-card">
                        <div class="card-header">
                            <i class="bi bi-eye me-2"></i>Pratinjau Soal
                        </div>
                        <div class="card-body">
                            <div id="question-preview" class="p-3 bg-light rounded">
                                <p class="text-muted mb-0">Pratinjau akan muncul di sini saat Anda mengetik...</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        (function($) {
            const csrfHash = $('meta[name="csrf-hash"]').attr('content') || '';
            const csrfName = $('meta[name="csrf-name"]').attr('content') || '';

            // Map of option editors: optId => taId
            const optionEditors = new Map();

            function uid(prefix = 'id') {
                return prefix + '-' + Math.random().toString(36).slice(2, 9);
            }

            /* ===== helper: upload image file to server and return URL via callback =====
               Reuse endpoint <?= site_url('admin/uploads/ckeditor') ?> (ubah jika perlu)
            */
            function uploadImageFile(file, onSuccess, onError, onProgress) {
                const xhr = new XMLHttpRequest();
                xhr.open('POST', '<?= base_url('admin/uploads/ckeditor') ?>', true);
                if (csrfHash) xhr.setRequestHeader('X-CSRF-Token', csrfHash);

                xhr.onreadystatechange = function() {
                    if (xhr.readyState === 4) {
                        if (xhr.status === 200) {
                            try {
                                const res = JSON.parse(xhr.responseText);
                                const url = res.url || res.default;
                                if (url) {
                                    onSuccess(url);
                                } else {
                                    onError((res && res.error && res.error.message) ? res.error.message : 'Upload gagal');
                                }
                            } catch (e) {
                                onError('Invalid JSON response');
                            }
                        } else {
                            onError('HTTP Error: ' + xhr.status);
                        }
                    }
                };

                if (xhr.upload && typeof onProgress === 'function') {
                    xhr.upload.onprogress = function(e) {
                        if (e.lengthComputable) {
                            onProgress(e.loaded / e.total * 100);
                        }
                    };
                }

                const fd = new FormData();
                fd.append('upload', file);
                if (csrfName && csrfHash) fd.append(csrfName, csrfHash);
                fd.append('original_name', file.name);
                xhr.send(fd);
            }

            /* ===== init Summernote on a textarea ID ===== */
            function initSummerOn(taId, onReady) {
                const $ta = $('#' + taId);
                if (!$ta.length) return;
                $ta.summernote({
                    placeholder: '',
                    tabsize: 2,
                    height: 160,
                    toolbar: [
                        ['style', ['bold', 'italic', 'underline', 'clear']],
                        ['para', ['ul', 'ol', 'paragraph']],
                        ['insert', ['link', 'picture', 'table']],
                        ['view', ['codeview']]
                    ],
                    callbacks: {
                        onInit: function() {
                            try {
                                // Summernote menaruh .note-editor setelah textarea; ambil .note-editable spesifik
                                const $editable = $ta.next('.note-editor').find('.note-editable');
                                if ($editable.length) $editable.addClass('mathjax-ignore');
                            } catch (e) {
                                console.warn('Could not add mathjax-ignore class to summernote editable', e);
                            }

                            if (typeof onReady === 'function') onReady();
                        },
                        onImageUpload: function(files) {
                            // only handle first file for simplicity
                            if (!files || files.length === 0) return;
                            const file = files[0];
                            // upload, then insert returned URL
                            uploadImageFile(file, function(url) {
                                try {
                                    // insert image into this editor
                                    $ta.summernote('insertImage', url);
                                } catch (e) {
                                    console.error('insertImage error', e);
                                }
                            }, function(err) {
                                alert('Upload gambar gagal: ' + err);
                            });
                        },
                        onPaste: function(e) {
                            // optional: you can sanitize pasted HTML here
                        },
                        onChange: function(contents) {
                            updatePreview();
                        }
                    }
                });
            }

            /* ===== create stem editor ===== */
            const stemTaId = 'stem-editor';
            initSummerOn(stemTaId, function() {
                // ready
            });

            /* ===== create option row + summernote editor ===== */
            function createOptionRow(text = '', checked = false) {
                const optId = uid('opt');
                const taId = optId + '-ta';
                const correctId = optId + '-c';

                const $row = $(`
      <div class="option-row mb-3" data-optid="${optId}">
        <div class="flex-grow-1">
          <div class="editor-header mb-2">
            <label class="form-label mb-0">Opsi Jawaban</label>
            <button type="button" class="btn math-button insert-math-btn" data-target="${taId}">
              <i class="bi bi-calculator me-1"></i>Insert Math
            </button>
          </div>
          <textarea id="${taId}" class="form-control option-text summernote-textarea" name="option_text[]" rows="3" placeholder="Tulis opsi jawaban di sini...">${text}</textarea>
        </div>
        <div style="width:140px" class="d-flex flex-column align-items-start">
          <div class="form-check mb-2">
            <input class="form-check-input option-correct" type="checkbox" name="option_correct_ui[]" value="" id="${correctId}" ${checked ? 'checked' : ''}>
            <label class="form-check-label" for="${correctId}">Jawaban Benar</label>
          </div>
          <button type="button" class="btn btn-outline-danger btn-sm btn-remove-option">
            <i class="bi bi-trash me-1"></i>Hapus
          </button>
        </div>
      </div>
    `);

                $('#options-list').append($row);

                // init summernote on new textarea
                initSummerOn(taId, function() {
                    optionEditors.set(optId, taId);
                    reindexOptionCorrect();
                });
            }

            function destroyOptionEditor(optId) {
                const taId = optionEditors.get(optId);
                if (!taId) return;
                try {
                    const $ta = $('#' + taId);
                    if ($ta.length && $ta.summernote) {
                        $ta.summernote('destroy');
                    }
                } catch (e) {
                    console.warn(e);
                }
                optionEditors.delete(optId);
            }

            function reindexOptionCorrect() {
                $('#options-list .option-row').each(function(i, el) {
                    $(el).find('.option-correct').val(i);
                });
            }

            function syncEditorsToTextareas() {
                // stem
                try {
                    const $stem = $('#' + stemTaId);
                    if ($stem.length && $stem.summernote) {
                        const html = $stem.summernote('code');
                        $stem.val(html);
                    }
                } catch (e) {
                    console.warn(e);
                }

                // options
                optionEditors.forEach((taId, optId) => {
                    try {
                        const $ta = $('#' + taId);
                        if ($ta.length && $ta.summernote) {
                            const html = $ta.summernote('code');
                            $ta.val(html);
                        }
                    } catch (e) {
                        console.warn(e);
                    }
                });
            }

            /* Update preview */
            function updatePreview() {
                try {
                    const $stem = $('#' + stemTaId);
                    let html = '';
                    if ($stem.length && $stem.summernote) {
                        html = $stem.summernote('code');
                    } else {
                        html = $stem.val();
                    }

                    if (html.trim() === '') {
                        $('#question-preview').html('<p class="text-muted mb-0">Pratinjau akan muncul di sini saat Anda mengetik...</p>');
                    } else {
                        $('#question-preview').html(html);
                        // Trigger MathJax to render
                        if (window.MathJax) {
                            MathJax.typesetPromise([document.getElementById('question-preview')]).catch(function(err) {
                                console.log('MathJax typeset error:', err);
                            });
                        }
                    }
                } catch (e) {
                    console.warn('Preview update error:', e);
                }
            }

            /* Insert Math function */
            async function insertMathToEditor(targetEditorId) {
                // Template LaTeX
                const templates = {
                    frac: "\\frac{a}{b}",
                    sqrt: "\\sqrt{x}",
                    power: "x^{2}",
                    subsup: "x_{1}^{2}",
                    sum: "\\sum_{i=1}^{n} a_i",
                    int: "\\int_{0}^{1} f(x) dx",
                    matrix: "\\begin{pmatrix} a & b \\\\ c & d \\end{pmatrix}",
                    custom: ""
                };

                const options = `
          <option value="frac">Pecahan (\\frac{a}{b})</option>
          <option value="sqrt">Akar (\\sqrt{})</option>
          <option value="power">Pangkat (x^2)</option>
          <option value="subsup">Subscript & Superscript</option>
          <option value="sum">Sigma (\\sum)</option>
          <option value="int">Integral</option>
          <option value="matrix">Matrix</option>
          <option value="custom">Custom</option>
        `;

                const formHtml = `
            <div class="text-start">
                <label class="form-label">Pilih Template</label>
                <select id="latex-template" class="form-select mb-2">
                    ${options}
                </select>

                <label class="form-label">Kode LaTeX (tanpa delimiter)</label>
                <textarea id="latex-code" class="form-control" rows="4"></textarea>

                <div class="form-check mt-2">
                    <input type="checkbox" class="form-check-input" id="latex-display">
                    <label class="form-check-label" for="latex-display">Display mode (block)</label>
                </div>
            </div>
        `;

                const swal = await Swal.fire({
                    title: "Insert LaTeX",
                    html: formHtml,
                    focusConfirm: false,
                    showCancelButton: true,
                    confirmButtonText: "Sisipkan",
                    didOpen: () => {
                        $("#latex-template").on("change", function() {
                            $("#latex-code").val(templates[this.value]);
                        });
                        $("#latex-template").trigger("change"); // default: fraction
                    },
                    preConfirm: () => {
                        const latex = $("#latex-code").val().trim();
                        if (!latex) {
                            Swal.showValidationMessage("Kode LaTeX tidak boleh kosong");
                            return false;
                        }
                        return {
                            latex: latex,
                            display: $("#latex-display").is(":checked")
                        };
                    }
                });

                if (!swal.value) return;

                const {
                    latex,
                    display
                } = swal.value;

                // Sisipkan sebagai literal
                const finalCode = display ? `\\[${latex}\\]` : `\\(${latex}\\)`;

                // Insert ke editor yang ditargetkan
                $("#" + targetEditorId).summernote("pasteHTML", finalCode);

                Swal.fire({
                    icon: "success",
                    title: "LaTeX disisipkan!",
                    timer: 900,
                    showConfirmButton: false
                });
            }

            /* UI bindings and form submit */
            $(function() {
                function showPanelFor(type) {
                    $('.type-panel').addClass('d-none');
                    $('.type-panel').each(function() {
                        const types = ($(this).data('types') || '').toString().split(',').map(s => s.trim());
                        if (types.includes(type)) $(this).removeClass('d-none');
                    });
                    if (type === 'single' || type === 'multiple' || type === 'truefalse') {
                        if ($('#options-list .option-row').length === 0) {
                            createOptionRow();
                            createOptionRow();
                        }
                    }

                    // Update step indicator
                    $('.step').removeClass('active completed');
                    $('.step').eq(0).addClass('completed');
                    $('.step').eq(1).addClass('active');
                    if (type === 'single' || type === 'multiple' || type === 'truefalse' || type === 'isian' || type === 'matching') {
                        $('.step').eq(1).addClass('completed');
                        $('.step').eq(2).addClass('active');
                    }
                }
                showPanelFor($('#q-type').val());

                function enforceSingle(enable) {
                    if (enable) {
                        $(document).on('change.singleCorrect', '.option-correct', function() {
                            if ($(this).is(':checked')) $('.option-correct').not(this).prop('checked', false);
                        });
                    } else $(document).off('change.singleCorrect');
                }
                enforceSingle($('#q-type').val() === 'single');
                $('#q-type').on('change', function() {
                    const t = $(this).val();
                    showPanelFor(t);
                    enforceSingle(t === 'single');
                });

                // Event handler untuk semua tombol Insert Math
                $(document).on('click', '.insert-math-btn', function() {
                    const targetEditorId = $(this).data('target');
                    insertMathToEditor(targetEditorId);
                });

                $(document).on('click', '#add-option', () => createOptionRow());
                $(document).on('click', '.btn-remove-option', function() {
                    const $r = $(this).closest('.option-row');
                    const optId = $r.data('optid');
                    destroyOptionEditor(optId);
                    $r.remove();
                    reindexOptionCorrect();
                });

                $(document).on('click', '#add-isian-key', function() {
                    $('#isian-keys').append('<div class="isian-row mb-2"><input type="text" name="option_text[]" class="form-control" placeholder="Kunci jawaban (opsional)"><button type="button" class="btn btn-outline-danger btn-sm btn-remove-match">Hapus</button></div>');
                });
                $(document).on('click', '#add-match', function() {
                    $('#matching-list').append('<div class="match-row mb-2"><input type="text" name="left_text[]" class="form-control me-2" placeholder="Teks kiri"><input type="text" name="right_text[]" class="form-control me-2" placeholder="Teks kanan"><button type="button" class="btn btn-outline-danger btn-sm btn-remove-match">Hapus</button></div>');
                });
                $(document).on('click', '.btn-remove-match', function() {
                    $(this).closest('.match-row, .isian-row').remove();
                });

                $('#question-create-form').on('submit', function(e) {
                    e.preventDefault();
                    const form = this;
                    syncEditorsToTextareas();

                    // remove old generated hidden inputs
                    $('input[name="option_correct[]"].generated').remove();

                    const selected = [];
                    $('#options-list .option-correct').each(function() {
                        if ($(this).is(':checked')) selected.push($(this).val());
                    });
                    selected.forEach(idx => $(form).append($(`<input type="hidden" name="option_correct[]" class="generated">`).val(idx)));
                    reindexOptionCorrect();

                    if (!form.checkValidity()) {
                        form.classList.add('was-validated');
                        const $firstInvalid = $(form).find(':invalid').first();
                        if ($firstInvalid.length) $('html,body').animate({
                            scrollTop: $firstInvalid.offset().top - 80
                        }, 300);
                        return false;
                    }

                    // Update step indicator to completed
                    $('.step').removeClass('active').addClass('completed');

                    form.submit();
                });

                // Initialize preview
                updatePreview();

                // cleanup on unload - destroy summernote instances
                $(window).on('beforeunload', function() {
                    try {
                        // destroy stem
                        const $stem = $('#' + stemTaId);
                        if ($stem.length && $stem.summernote) $stem.summernote('destroy');

                        // destroy all options
                        optionEditors.forEach((taId, optId) => {
                            const $ta = $('#' + taId);
                            if ($ta.length && $ta.summernote) $ta.summernote('destroy');
                        });
                    } catch (e) {}
                });
            });

        })(jQuery);
    </script>

</body>

</html>