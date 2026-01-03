<?php
// $question, $pairs (array of matching pairs rows)
?>
<div class="mt-3">
    <h6 class="mb-2">Matching Pairs</h6>

    <?php if (! empty($pairs)): ?>
        <div class="row">
            <div class="col-md-6">
                <ul class="list-group">
                    <?php foreach ($pairs as $p): ?>
                        <li class="list-group-item">
                            <strong><?= esc($p['order']) ?>.</strong>
                            <div><?= nl2br(esc($p['left_text'])) ?></div>
                            <?php if (! empty($p['left_media'])): ?>
                                <div class="mt-1"><img src="<?= esc($p['left_media']) ?>" alt="left-media" class="img-fluid" style="max-height:80px"></div>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="col-md-6">
                <ul class="list-group">
                    <?php foreach ($pairs as $p): ?>
                        <li class="list-group-item">
                            <strong><?= esc($p['order']) ?>.</strong>
                            <div><?= nl2br(esc($p['right_text'])) ?></div>
                            <?php if (! empty($p['right_media'])): ?>
                                <div class="mt-1"><img src="<?= esc($p['right_media']) ?>" alt="right-media" class="img-fluid" style="max-height:80px"></div>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    <?php else: ?>
        <div class="text-muted small">Belum ada pasangan untuk soal ini.</div>
    <?php endif; ?>
</div>