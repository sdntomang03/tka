<h1>Edit Quiz</h1>
<form action="<?= base_url('admin/quiz/update/' . $quiz['id']) ?>" method="post">
    <?= csrf_field() ?>


    <div class="mb-3">
        <label>Judul</label>
        <input type="text" name="title" value="<?= old('title', $quiz['title']) ?>" class="form-control">
    </div>


    <div class="mb-3">
        <label>Deskripsi</label>
        <textarea name="description" class="form-control"><?= old('description', $quiz['description']) ?></textarea>
    </div>


    <div class="mb-3">
        <label>Waktu (detik)</label>
        <input type="number" name="time_limit_seconds" value="<?= old('time_limit_seconds', $quiz['time_limit_seconds']) ?>" class="form-control">
    </div>


    <div class="mb-3">
        <label>Settings (JSON)</label>
        <textarea name="settings" class="form-control"><?= old('settings', $quiz['settings']) ?></textarea>
    </div>


    <button class="btn btn-warning">Update</button>
</form>