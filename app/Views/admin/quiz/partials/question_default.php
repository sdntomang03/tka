<?php
// $question
?>
<div class="mt-3">
    <h6 class="mb-2">Detail Soal</h6>
    <div class="text-muted small">
        <div><strong>Points:</strong> <?= esc($question['points'] ?? '-') ?></div>
        <?php if (! empty($question['meta'])): ?>
            <div class="mt-1"><strong>Meta:</strong> <?= esc($question['meta']) ?></div>
        <?php endif; ?>
    </div>
</div>