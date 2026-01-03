<h1>Detail Quiz</h1>
<div class="card p-3">
    <h4><?= esc($quiz['title']) ?></h4>
    <p><?= esc($quiz['description']) ?></p>
    <p><strong>Waktu:</strong> <?= $quiz['time_limit_seconds'] ?> detik</p>
    <p><strong>Settings:</strong></p>
    <pre><?= esc($quiz['settings']) ?></pre>
</div>


<a href="<?= base_url('admin/quiz') ?>" class="btn btn-secondary mt-3">Kembali