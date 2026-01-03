<?php
// app/Views/attempts/_question_partial.php
// Controller harus mengirim: $attempt, $question, $options, $prevAnswer, $allQuestionsMin, $currentIndex, $answeredIds
// Partial ini hanya markup utama yang akan dimasukkan ke #mainContent
?>
<div id="mainContent">
  <div class="card">
    <div class="card-body">
      <h5><?= esc($question['title'] ?? 'Soal') ?></h5>
      <p><?= nl2br(esc($question['stem'] ?? '')) ?></p>

      <form id="qFormPartial" method="post" action="<?= site_url('attempts/'.$attempt['id'].'/answer') ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="question_id" value="<?= esc($question['id']) ?>">
        <input type="hidden" name="nav_target" id="nav_target_partial" value="">

        <?php
          // decode prev answer once
          $prevVal = null;
          if (!empty($prevAnswer['answer'])) {
            $tmp = json_decode((string)$prevAnswer['answer'], true);
            $prevVal = (json_last_error() === JSON_ERROR_NONE) ? $tmp : (string)$prevAnswer['answer'];
          }
        ?>

        <?php if (!empty($options) && in_array($question['type'], ['single','multiple','truefalse'])): ?>

          <?php if ($question['type'] === 'multiple'): 
            $prevSet = is_array($prevVal) ? array_map('strval',$prevVal) : [];
          ?>
            <?php foreach ($options as $opt): ?>
              <div class="form-check mb-1">
                <input class="form-check-input" type="checkbox" name="answer[]" id="opt<?= esc($opt['id']) ?>" value="<?= esc($opt['id']) ?>" <?= in_array((string)$opt['id'],$prevSet,true) ? 'checked' : '' ?>>
                <label class="form-check-label" for="opt<?= esc($opt['id']) ?>"><?= esc($opt['label']) ?>. <?= esc($opt['text']) ?></label>
              </div>
            <?php endforeach; ?>

          <?php elseif ($question['type'] === 'truefalse'):
            $mapTF = [];
            if (is_array($prevVal)) {
              foreach ($prevVal as $k=>$v) {
                if (is_array($v) && isset($v['statement_id'])) $mapTF[(string)$v['statement_id']] = (string)($v['value'] ?? '');
                elseif ($v==='true' || $v==='false') $mapTF[(string)$k] = $v;
              }
            }
          ?>
            <p class="small text-muted">Tandai tiap pernyataan Benar / Salah</p>
            <table class="table table-sm">
              <thead><tr><th>Pernyataan</th><th class="text-center">Benar</th><th class="text-center">Salah</th></tr></thead>
              <tbody>
                <?php foreach ($options as $idx => $opt):
                  $sid = (string)$opt['id']; $prevChoice = $mapTF[$sid] ?? $mapTF[(string)$idx] ?? null;
                ?>
                  <tr>
                    <td><?= esc($opt['text']) ?></td>
                    <td class="text-center"><input type="radio" name="answer[<?= $idx ?>]" value="true" <?= $prevChoice==='true' ? 'checked' : '' ?>></td>
                    <td class="text-center"><input type="radio" name="answer[<?= $idx ?>]" value="false" <?= $prevChoice==='false' ? 'checked' : '' ?>></td>
                  </tr>
                  <input type="hidden" name="statement_id[<?= $idx ?>]" value="<?= esc($opt['id']) ?>">
                <?php endforeach; ?>
              </tbody>
            </table>

          <?php else: // single ?>
            <?php $prevSingle = is_scalar($prevVal) ? (string)$prevVal : null; ?>
            <?php foreach ($options as $opt): ?>
              <div class="form-check mb-1">
                <input class="form-check-input" type="radio" name="answer" id="opt<?= esc($opt['id']) ?>" value="<?= esc($opt['id']) ?>" <?= $prevSingle === (string)$opt['id'] ? 'checked' : '' ?>>
                <label class="form-check-label" for="opt<?= esc($opt['id']) ?>"><?= esc($opt['label']) ?>. <?= esc($opt['text']) ?></label>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>

        <?php elseif ($question['type'] === 'matching'): ?>

          <?php
            // $options = array of matching pairs
            $pairs = $options;
            $lefts=[]; $rights=[];
            foreach ($pairs as $p){ $lefts[]=$p['left_text']; $rights[]=$p['right_text']; }
            $shuffled = $rights; shuffle($shuffled);
          ?>
          <div class="row">
            <div class="col-md-6">
              <div id="leftColumnPartial">
                <?php foreach ($lefts as $i=>$l): ?><div class="match-item" data-index="<?= $i ?>" id="left-<?= $i ?>"><?= esc($l) ?></div><?php endforeach; ?>
              </div>
            </div>
            <div class="col-md-6">
              <div id="rightColumnPartial">
                <?php foreach ($shuffled as $j=>$r): ?><div class="match-item" data-value="<?= esc($r) ?>" id="right-<?= $j ?>"><?= esc($r) ?></div><?php endforeach; ?>
              </div>
            </div>
          </div>

          <input type="hidden" name="answer" id="matchingPayloadPartial" value="<?= esc(json_encode($prevVal ?? [], JSON_UNESCAPED_UNICODE)) ?>">
          <div class="mt-2"><button type="button" id="clearPairsPartial" class="btn btn-sm btn-outline-secondary">Reset</button></div>

        <?php else: ?>
          <div class="mb-3">
            <label for="answerTextPartial" class="form-label">Jawaban</label>
            <input id="answerTextPartial" class="form-control" name="answer" value="<?= esc(is_string($prevVal) ? $prevVal : (is_array($prevVal) ? json_encode($prevVal, JSON_UNESCAPED_UNICODE) : '')) ?>">
          </div>
        <?php endif; ?>

        <div class="mt-3 d-flex gap-2">
          <button id="saveBtnPartial" type="submit" class="btn btn-primary">Simpan</button>
          <a class="btn btn-outline-secondary" href="<?= site_url('quizzes/'.$attempt['quiz_id']) ?>">Batal</a>
        </div>
      </form>

      <div class="mt-3 d-flex justify-content-between">
        <?php $prevQ = $allQuestionsMin[$currentIndex-1] ?? null; $nextQ = $allQuestionsMin[$currentIndex+1] ?? null; ?>
        <div><?= $prevQ ? '<a id="navPrevPartial" data-target="'.site_url('attempts/'.$attempt['id'].'/question/'.$prevQ['id']).'" class="btn btn-sm btn-outline-primary">&larr; Sebelumnya</a>' : '' ?></div>
        <div><?= $nextQ ? '<a id="navNextPartial" data-target="'.site_url('attempts/'.$attempt['id'].'/question/'.$nextQ['id']).'" class="btn btn-sm btn-primary">Selanjutnya &rarr;</a>' : '<a id="finishPartial" href="'.site_url('attempts/'.$attempt['id'].'/complete').'" class="btn btn-sm btn-success">Selesaikan</a>' ?></div>
      </div>

    </div>
  </div>
</div>

<!-- Inline script: initialize behaviors for this partial only -->
<script>
(function(){
  // small helper to serialize form (used by AJAX)
  function serialize(form){ return new URLSearchParams(new FormData(form)).toString(); }

  const form = document.getElementById('qFormPartial');
  if (!form) return;

  // AJAX save (returns promise)
  async function ajaxSave() {
    const btn = document.getElementById('saveBtnPartial');
    btn.disabled = true;
    try {
      const res = await fetch(form.action, {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded', 'X-Requested-With':'XMLHttpRequest'},
        body: serialize(form),
        credentials: 'same-origin'
      });
      if (!res.ok) throw new Error('Status '+res.status);
      const data = await res.json().catch(()=>({}));
      return data;
    } finally { btn.disabled = false; }
  }

  // navigation handlers: when clicked -> save via AJAX then load partial target
  async function loadPartial(url) {
    try {
      const res = await fetch(url, { headers: {'X-Requested-With':'XMLHttpRequest'}, credentials:'same-origin' });
      if (!res.ok) throw new Error('Failed load partial: '+res.status);
      const html = await res.text();
      const main = document.getElementById('mainContent');
      if (main) { main.outerHTML = html; }
      else { document.getElementById('mainContent')?.insertAdjacentHTML('afterend', html); }
      // run any inline scripts in returned partial (simple approach)
      // (Note: some browsers ignore scripts appended via innerHTML; using outerHTML replacement typically executes inline scripts in the new element)
    } catch (e) {
      alert('Gagal memuat soal: ' + e.message);
    }
  }

  document.addEventListener('click', function(ev){
    const a = ev.target.closest('#navPrevPartial, #navNextPartial, #finishPartial');
    if (!a) return;
    ev.preventDefault();
    const target = a.dataset.target || a.href;
    if (!target) return;
    if (a.id === 'finishPartial' && !confirm('Anda yakin menyelesaikan quiz?')) return;
    // set nav_target so server can optionally read it (not required)
    document.getElementById('nav_target_partial').value = target;
    ajaxSave().then(()=> loadPartial(target)).catch(err=> alert('Gagal menyimpan/redirect: '+err.message));
  });

  // Save button: do AJAX save and show small feedback
  form.addEventListener('submit', function(ev){
    ev.preventDefault();
    ajaxSave().then(data=>{
      // after save we may want to reload same question partial to refresh statuses
      // simplest: reload partial for current question
      const curUrl = "<?= site_url('attempts/'.$attempt['id'].'/question/'.$question['id']) ?>";
      loadPartial(curUrl);
    }).catch(err=> alert('Gagal menyimpan: '+err.message));
  });

  // MATCHING logic (scoped to partial) - lazy load LeaderLine only when used
  const leftCol = document.getElementById('leftColumnPartial'), rightCol = document.getElementById('rightColumnPartial');
  if (leftCol && rightCol) {
    let firstLeft = null, pairings = [];
    function writePayload(){ document.getElementById('matchingPayloadPartial').value = JSON.stringify(pairings.map(p=>({left: p.leftText, right: p.rightValue}))); }
    function loadLeaderLine() {
      return new Promise((resolve, reject) => {
        if (window.LeaderLine) return resolve();
        const s = document.createElement('script'); s.src='https://cdnjs.cloudflare.com/ajax/libs/leader-line/1.0.7/leader-line.min.js';
        s.onload = resolve; s.onerror = reject; document.head.appendChild(s);
      });
    }
    async function pair(leftEl, rightEl) {
      // remove existing using same right
      pairings = pairings.filter(p => {
        if (p.rightId === rightEl.id) {
          try { p.line.remove(); } catch(e){}
          document.getElementById('left-'+p.leftIndex)?.classList.remove('paired');
          document.getElementById(p.rightId)?.classList.remove('paired');
          return false;
        }
        return true;
      });
      let line = null;
      if (window.LeaderLine) {
        try { line = new LeaderLine(leftEl, rightEl, {color:'#0d6efd', size:2, path:'straight'}); setTimeout(()=>line.position(),40); } catch(e){}
      }
      const leftIndex = parseInt(leftEl.dataset.index);
      pairings.push({ leftIndex, leftText: leftEl.textContent.trim(), rightId: rightEl.id, rightValue: rightEl.dataset.value, line });
      leftEl.classList.add('paired'); rightEl.classList.add('paired');
      writePayload();
    }

    document.addEventListener('click', async function(e){
      const l = e.target.closest('#leftColumnPartial .match-item');
      const r = e.target.closest('#rightColumnPartial .match-item');
      if (l) {
        if (firstLeft === l) { l.classList.remove('selected-left'); firstLeft = null; }
        else { document.querySelectorAll('#leftColumnPartial .selected-left').forEach(x=>x.classList.remove('selected-left')); l.classList.add('selected-left'); firstLeft = l; }
        return;
      }
      if (r) {
        if (!firstLeft) { alert('Klik item kiri dulu.'); return; }
        try { await loadLeaderLine(); } catch(e){ /* fail silently, still save pairing text */ }
        await pair(firstLeft, r);
        document.querySelectorAll('#leftColumnPartial .selected-left').forEach(x=>x.classList.remove('selected-left'));
        firstLeft = null;
      }
    });

    document.getElementById('clearPairsPartial')?.addEventListener('click', function(){
      if (!confirm('Reset pasangan?')) return;
      pairings.forEach(p=>p.line?.remove?.());
      pairings = []; document.querySelectorAll('.paired').forEach(x=>x.classList.remove('paired')); writePayload();
    });

    // restore previous pairings if present
    try {
      const prev = JSON.parse(document.getElementById('matchingPayloadPartial').value || '[]');
      (async function restore(){
        if (!prev || !prev.length) return;
        await loadLeaderLine().catch(()=>{});
        for (const pr of prev) {
          const leftEl = Array.from(document.querySelectorAll('#leftColumnPartial .match-item')).find(x=>x.textContent.trim() === (pr.left ?? '').trim());
          const rightEl = Array.from(document.querySelectorAll('#rightColumnPartial .match-item')).find(x=> (x.dataset.value && x.dataset.value.trim() === (pr.right ?? '').trim()) || x.textContent.trim() === (pr.right ?? '').trim());
          if (leftEl && rightEl) await pair(leftEl, rightEl);
        }
      })();
    } catch(e){}
  }

})();
</script>
