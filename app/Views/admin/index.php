<?php
// admin/quiz/index.php (menggunakan Bootstrap 5 + modal untuk tambah & edit)
?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">Daftar Quiz</h1>
        <div>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">Buat Quiz Baru</button>
        </div>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Judul</th>
                            <th>Waktu</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($quizzes as $q): ?>
                            <tr>
                                <td><?= $q['id'] ?></td>
                                <td><?= esc($q['title']) ?></td>
                                <td><?= esc($q['time_limit_seconds']) ?> detik</td>
                                <td class="text-end">
                                    <a href="<?= base_url('admin/quiz/show/' . $q['id']) ?>" class="btn btn-sm btn-info">Detail</a>

                                    <!-- tombol edit akan membuka modal dan mengisi data -->
                                    <button
                                        class="btn btn-sm btn-warning btn-edit"
                                        data-id="<?= $q['id'] ?>"
                                        data-title="<?= esc($q['title'], 'attr') ?>"
                                        data-description="<?= esc($q['description'], 'attr') ?>"
                                        data-time_limit_seconds="<?= $q['time_limit_seconds'] ?>"
                                        data-settings="<?= esc($q['settings'], 'attr') ?>"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editModal">Edit</button>

                                    <!-- hapus via form POST untuk CSRF -->
                                    <form action="<?= base_url('admin/quiz/delete/' . $q['id']) ?>" method="post" class="d-inline-block" onsubmit="return confirm('Hapus quiz?')">
                                        <?= csrf_field() ?>
                                        <button class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-3">
        <?= $pager->links() ?>
    </div>
</div>


<!-- Modal Create -->
<div class="modal fade" id="createModal" tabindex="-1" aria-labelledby="createModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createModalLabel">Buat Quiz Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= base_url('admin/quiz/store') ?>" method="post">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Judul</label>
                        <input type="text" name="title" value="<?= old('title') ?>" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="description" class="form-control" rows="3"><?= old('description') ?></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Waktu (detik)</label>
                            <input type="number" name="time_limit_seconds" value="<?= old('time_limit_seconds') ?>" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Settings (JSON)</label>
                            <input type="text" name="settings" value="<?= old('settings') ?>" class="form-control">
                        </div>
                    </div>

                    <?php if (session()->getFlashdata('errors')): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach (session()->getFlashdata('errors') as $e): ?>
                                    <li><?= esc($e) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>


<!-- Modal Edit -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editModalLabel">Edit Quiz</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- form update, akan action di-set dinamis oleh JS -->
            <form id="editForm" method="post">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <input type="hidden" name="id" id="edit-id">

                    <div class="mb-3">
                        <label class="form-label">Judul</label>
                        <input type="text" name="title" id="edit-title" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="description" id="edit-description" class="form-control" rows="3"></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Waktu (detik)</label>
                            <input type="number" name="time_limit_seconds" id="edit-time_limit_seconds" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Settings (JSON)</label>
                            <input type="text" name="settings" id="edit-settings" class="form-control">
                        </div>
                    </div>

                    <div id="edit-errors"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>


<!-- Script kecil untuk mengisi modal edit dan set action form -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var editButtons = document.querySelectorAll('.btn-edit');
        var editForm = document.getElementById('editForm');

        editButtons.forEach(function(btn) {
            btn.addEventListener('click', function() {
                var id = this.getAttribute('data-id');
                var title = this.getAttribute('data-title');
                var description = this.getAttribute('data-description');
                var time_limit_seconds = this.getAttribute('data-time_limit_seconds');
                var settings = this.getAttribute('data-settings');

                // isi field
                document.getElementById('edit-id').value = id;
                document.getElementById('edit-title').value = title;
                document.getElementById('edit-description').value = description;
                document.getElementById('edit-time_limit_seconds').value = time_limit_seconds;
                document.getElementById('edit-settings').value = settings;

                // set action ke route update
                editForm.action = '<?= base_url('admin/quiz/update/') ?>' + id;
            });
        });

        // Jika server mengembalikan errors via flashdata dan menyertakan old input untuk edit,
        // kamu bisa membuka modal dan mengisi datanya di sini. (Opsional: implementasi tergantung bagaimana controller mengirimkan data.)
    });
</script>


<?php
// admin/quiz/show.php (tetap sederhana)
?>

<div class="container py-4">
    <h1 class="h3 mb-4">Detail Quiz</h1>

    <div class="card shadow-sm">
        <div class="card-body">
            <h4><?= esc($quiz['title']) ?></h4>
            <p class="text-muted"><?= esc($quiz['description']) ?></p>

            <p><strong>Waktu:</strong> <?= $quiz['time_limit_seconds'] ?> detik</p>
            <p><strong>Settings:</strong></p>
            <pre class="bg-light p-3 rounded border"><?= esc($quiz['settings']) ?></pre>
        </div>
    </div>

    <a href="<?= base_url('admin/quiz') ?>" class="btn btn-secondary mt-3">Kembali</a>
</div>