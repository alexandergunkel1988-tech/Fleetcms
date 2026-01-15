<?php require __DIR__ . '/layout/layout_header.php'; ?>

<style>
.pdf-card{background:#fff;border:1px solid #e2e8f0;border-radius:12px;box-shadow:0 2px 12px #0001;padding:12px;margin:18px auto;max-width:1100px}
.pdf-head{display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:10px}
.pdf-head h2{margin:0;color:#2264f2}
.pdf-list{border:1px solid #eef3fb;border-radius:10px;overflow:hidden}
.pdf-row{display:flex;gap:10px;justify-content:space-between;align-items:center;padding:10px 12px;border-bottom:1px solid #eef3fb}
.pdf-row:last-child{border-bottom:none}
.pdf-name{flex:1;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.pdf-meta{color:#6b7a90;font-size:.92em;min-width:210px;text-align:right}
.pdf-actions{display:flex;gap:8px;flex-wrap:wrap}
.pdf-btn{background:#2264f2;color:#fff;text-decoration:none;padding:6px 10px;border-radius:8px}
.pdf-btn.alt{background:#17457c}
@media(max-width:720px){
  .pdf-meta{display:none}
}
</style>

<div class="pdf-card">
  <div class="pdf-head">
    <h2><?= htmlspecialchars($title ?? 'PDF-Dokumente') ?></h2>
    <div style="color:#6b7a90">Ordner: <code>/public/uploads/pdfs</code></div>
  </div>

  <div class="pdf-list">
    <?php if (empty($files)): ?>
      <div class="pdf-row"><div class="pdf-name" style="color:#888">Keine PDFs gefunden.</div></div>
    <?php else: foreach ($files as $f): ?>
      <div class="pdf-row">
        <div class="pdf-name">📄 <?= htmlspecialchars($f['name']) ?></div>
        <div class="pdf-meta">
          <?= number_format($f['size']/1024, 1, ',', '.') ?> KB ·
          <?= date('d.m.Y H:i', $f['mtime']) ?>
        </div>
        <div class="pdf-actions">
          <a class="pdf-btn" href="/dokumente/view?f=<?= urlencode($f['name']) ?>">Anzeigen</a>
          <a class="pdf-btn alt" href="/dokumente/serve?f=<?= urlencode($f['name']) ?>&inline=0">Download</a>
        </div>
      </div>
    <?php endforeach; endif; ?>
  </div>
</div>

<?php require __DIR__ . '/layout/layout_footer.php'; ?>
