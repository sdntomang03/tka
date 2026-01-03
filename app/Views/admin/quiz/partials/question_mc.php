<?php
// $question, $options (array of option rows)
?>
<div class="mt-3">
    <h6 class="mb-2">Pilihan</h6>
    <?php if (! empty($options)): ?>
        <div class="list-group">
            <?php foreach ($options as $opt): ?>
                <div class="list-group-item d-flex justify-content-between align-items-start">
                    <div>
                        <strong><?= esc($opt['label']) ?>.</strong>
                        <span class="ms-2"><?= nl2br(esc($opt['text'])) ?></span>
                        <?php if (! empty($opt['media_url'])): ?>
                            <div class="mt-2"><img src="<?= esc($opt['media_url']) ?>" alt="opt-media" class="img-fluid" style="max-height:120px"></div>
                        <?php endif; ?>
                    </div>
                    <div class="text-end">
                        <?php if ($opt['is_correct']): ?>
                            <span class="badge bg-success">Benar</span>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="text-muted small">Belum ada pilihan untuk soal ini.</div>
    <?php endif; ?>
</div>