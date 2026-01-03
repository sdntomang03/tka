<?php

/** Create Question view
 * Expected variables:
 *  - $quiz_id (optional)
 */
?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Tambah Soal — Admin</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- jQuery (required per request) -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- CKEditor 5 Classic -->
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>

    <style>
        .panel {
            border-radius: 12px;
            box-shadow: 0 6px 18px rgba(15, 23, 42, 0.06);
        }

        .mc-row .input-group-text {
            width: 48px;
            justify-content: center;
        }

        .match-row .col {
            padding-right: .5rem;
            padding-left: .5rem;
        }
    </style>
</head>

<body>
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="card panel p-3">
                    <div class="card-body">
                        <h3 class="mb-3">Buat Soal Baru</h3>

                        <?php if (session()->getFlashdata('errors')): ?>
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    <?php foreach (session()->getFlashdata('errors') as $e): ?><li><?= esc($e) ?></li><?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <form id="questionForm" action="<?= base_url('admin/question/store') ?>" method="post">
                            <?= csrf_field() ?>

                            <input type="hidden" name="quiz_id" value="<?= esc($quiz_id ?? '') ?>">

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Tipe Soal</label>
                                    <select name="type" id="typeSelect" class="form-select" required>
                                        <option value="">-- Pilih tipe soal --</option>
                                        <option value="single">Single Choice</option>
                                        <option value="multiple">Multiple Choice</option>
                                        <option value="truefalse">True / False (Per-statemen)</option>
                                        <option value="matching">Matching (Menjodohkan)</option>
                                        <option value="essay">Essay / Isian</option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Points</label>
                                    <input type="number" name="points" class="form-control" value="<?= old('points', 1) ?>">
                                </div>

                                <div class="col-12">
                                    <label class="form-label">Judul Soal</label>
                                    <input type="text" name="title" class="form-control" value="<?= old('title') ?>" required>
                                </div>

                                <div class="col-12">
                                    <label class="form-label">Stem (Isi Soal) — gunakan LaTeX dengan \\( ... \\) atau $$ ... $$</label>
                                    <textarea id="stemEditor" name="stem"><?= old('stem') ?></textarea>
                                </div>

                                <div class="col-md-8">
                                    <label class="form-label">Media URL (opsional)</label>
                                    <input type="text" id="media_url" name="media_url" class="form-control" value="<?= old('media_url') ?>" placeholder="URL akan terisi setelah upload">
                                    <div id="mediaPreviewWrap" class="mt-2"></div>
                                </div>
                                <div class="col-md-4 d-flex align-items-end">
                                    <button type="button" id="btnUploadMedia" class="btn btn-outline-secondary w-100">Upload Media</button>
                                    <input type="file" id="mediaFileInput" accept="image/*" style="display:none;">
                                </div>

                                <!-- --- DYNAMIC AREAS --- -->

                                <!-- Multiple / Single / TrueFalse area -->
                                <div id="areaChoices" class="col-12" style="display:none;">
                                    <label class="form-label">Pilihan / Pernyataan</label>

                                    <div id="choicesList">
                                        <!-- default 4 choices -->
                                        <?php for ($i = 0; $i < 4; $i++): ?>
                                            <div class="input-group mb-2 mc-row">
                                                <span class="input-group-text"><?= chr(65 + $i) ?></span>
                                                <input type="text" name="opt_text[]" class="form-control" placeholder="Teks pilihan / pernyataan">
                                                <input type="hidden" name="opt_label[]" value="<?= chr(65 + $i) ?>">
                                                <div class="input-group-text">
                                                    <input type="checkbox" name="opt_correct[]" value="<?= $i ?>" aria-label="Mark correct">
                                                </div>
                                            </div>
                                        <?php endfor; ?>
                                    </div>

                                    <div class="d-flex gap-2">
                                        <button type="button" id="addChoice" class="btn btn-sm btn-outline-primary">Tambah Pilihan</button>
                                        <button type="button" id="removeChoice" class="btn btn-sm btn-outline-danger">Hapus Pilihan Terakhir</button>
                                        <small class="text-muted align-self-center ms-2">Centang jawaban yang benar (untuk single choice, pilih 1)</small>
                                    </div>
                                </div>

                                <!-- Matching area -->
                                <div id="areaMatching" class="col-12" style="display:none;">
                                    <label class="form-label">Matching Pairs (kiri → kanan)</label>
                                    <div id="pairList">
                                        <div class="row g-2 pair-row mb-2">
                                            <div class="col-6"><input type="text" name="pair_left[]" class="form-control" placeholder="Teks kiri"></div>
                                            <div class="col-6"><input type="text" name="pair_right[]" class="form-control" placeholder="Teks kanan"></div>
                                        </div>
                                    </div>

                                    <div class="d-flex gap-2">
                                        <button type="button" id="addPair" class="btn btn-sm btn-outline-primary">Tambah Pair</button>
                                        <button type="button" id="removePair" class="btn btn-sm btn-outline-danger">Hapus Pair Terakhir</button>
                                    </div>
                                </div>

                                <!-- Essay area -->
                                <div id="areaEssay" class="col-12" style="display:none;">
                                    <div class="alert alert-secondary mb-0">
                                        Tipe Essay: peserta akan menuliskan jawaban teks saat mengerjakan. Tidak perlu menambahkan pilihan.
                                    </div>
                                </div>

                                <!-- meta, order -->
                                <div class="col-md-6">
                                    <label class="form-label">Order (urutan, angka)</label>
                                    <input type="number" name="order" class="form-control" value="<?= old('order', 0) ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Meta (opsional, JSON)</label>
                                    <input type="text" name="meta" class="form-control" value="<?= old('meta') ?>">
                                </div>

                                <div class="col-12 d-flex gap-2">
                                    <button type="submit" class="btn btn-primary">Simpan Soal</button>
                                    <a href="<?= base_url('admin/quiz/show/' . ($quiz_id ?? '')) ?>" class="btn btn-secondary">Batal</a>
                                </div>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // expose csrf token name/value for JS
        const CSRF_TOKEN_NAME = '<?= csrf_token() ?>';
        const CSRF_TOKEN_HASH = '<?= csrf_hash() ?>';
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(function() {
            // Init CKEditor once
            let editorInstance;
            ClassicEditor.create(document.querySelector('#stemEditor'), {
                simpleUpload: {
                    uploadUrl: '<?= base_url('admin/question/uploadImage') ?>'
                    // Note: CKEditor SimpleUploadAdapter sends file in field 'upload'.
                    // Our upload endpoint accepts 'upload' or 'file' and reads CSRF from form field, but
                    // some servers require token in headers — here we rely on server-side accepting FormData CSRF.
                }
            }).then(ed => {
                editorInstance = ed;
                window.editor = ed;
            }).catch(err => console.error(err));

            // cached selectors
            const $type = $('#typeSelect');
            const $areaChoices = $('#areaChoices');
            const $areaMatching = $('#areaMatching');
            const $areaEssay = $('#areaEssay');

            function showAreaForType(t) {
                // hide all first
                $areaChoices.hide();
                $areaMatching.hide();
                $areaEssay.hide();

                if (t === 'single' || t === 'multiple' || t === 'truefalse') {
                    $areaChoices.show();
                    // for truefalse, we may want to auto-label options as A/B or statements
                    if (t === 'truefalse') {
                        // change placeholder to statement style
                        $('#choicesList .mc-row input[type="text"]').attr('placeholder', 'Pernyataan (jawab True/False saat attempt)');
                    } else {
                        $('#choicesList .mc-row input[type="text"]').attr('placeholder', 'Teks pilihan');
                    }
                } else if (t === 'matching') {
                    $areaMatching.show();
                } else if (t === 'essay') {
                    $areaEssay.show();
                }
            }

            // on change type
            $type.on('change', function() {
                const t = $(this).val();
                showAreaForType(t);
            });

            // initialize based on old value (server may repopulate)
            showAreaForType($type.val());

            // CHOICES: add / remove
            $('#addChoice').on('click', function() {
                const idx = $('#choicesList .mc-row').length;
                const label = String.fromCharCode(65 + idx);
                const $row = $(`
      <div class="input-group mb-2 mc-row">
        <span class="input-group-text">${label}</span>
        <input type="text" name="opt_text[]" class="form-control" placeholder="Teks pilihan">
        <input type="hidden" name="opt_label[]" value="${label}">
        <div class="input-group-text">
          <input type="checkbox" name="opt_correct[]" value="${idx}">
        </div>
      </div>
    `);
                $('#choicesList').append($row);
            });

            $('#removeChoice').on('click', function() {
                const $rows = $('#choicesList .mc-row');
                if ($rows.length <= 1) return;
                $rows.last().remove();
            });

            // PAIRS: add/remove
            $('#addPair').on('click', function() {
                const $row = $(`
      <div class="row g-2 pair-row mb-2">
        <div class="col-6"><input type="text" name="pair_left[]" class="form-control" placeholder="Teks kiri"></div>
        <div class="col-6"><input type="text" name="pair_right[]" class="form-control" placeholder="Teks kanan"></div>
      </div>
    `);
                $('#pairList').append($row);
            });

            $('#removePair').on('click', function() {
                const $rows = $('#pairList .pair-row');
                if ($rows.length <= 1) return;
                $rows.last().remove();
            });

            // MEDIA upload (button)
            $('#btnUploadMedia').on('click', function() {
                $('#mediaFileInput').click();
            });

            $('#mediaFileInput').on('change', function() {
                const f = this.files[0];
                if (!f) return;
                if (f.size > 5 * 1024 * 1024) {
                    alert('Maks 5 MB');
                    return;
                }

                const fd = new FormData();
                fd.append('file', f);
                // append CSRF in FormData so CI4 accepts it
                fd.append(CSRF_TOKEN_NAME, CSRF_TOKEN_HASH);

                // disable button while upload
                const $btn = $('#btnUploadMedia').prop('disabled', true).text('Uploading...');

                fetch('<?= base_url('admin/question/uploadImage') ?>', {
                        method: 'POST',
                        body: fd,
                        credentials: 'same-origin'
                    }).then(r => r.json())
                    .then(j => {
                        if (j.url) {
                            $('#media_url').val(j.url);
                            $('#mediaPreviewWrap').html(`<img src="${j.url}" class="img-fluid rounded" style="max-height:160px">`);
                        } else {
                            alert('Upload error: ' + (j.error || 'Unknown'));
                        }
                    }).catch(err => {
                        console.error(err);
                        alert('Gagal upload.');
                    }).finally(() => {
                        $btn.prop('disabled', false).text('Upload Media');
                        // refresh CSRF token if server returns new one (optional)
                    });
            });

            // Optional: on submit ensure editor data is in textarea (CKEditor already does this)
            $('#questionForm').on('submit', function() {
                // if using ajax, you would extract editorInstance.getData()
                return true; // allow normal submit
            });

        });
    </script>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>