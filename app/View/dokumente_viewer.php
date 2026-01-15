<?php require __DIR__ . '/layout/layout_header.php'; ?>

<style>
.viewer-wrap{max-width:1200px;margin:0 auto 18px}
.viewer-toolbar{
  display:flex;align-items:center;justify-content:space-between;gap:10px;
  background:#111a2e;color:#fff;border-radius:10px;padding:10px 12px;margin:14px 0 8px;
}
.viewer-title{font-weight:700;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.viewer-actions{display:flex;gap:8px;flex-wrap:wrap}
.viewer-actions a{background:#2264f2;color:#fff;text-decoration:none;padding:7px 12px;border-radius:8px}
.viewer-iframe{height:75vh;border:1px solid #1c2740;border-radius:10px;overflow:hidden;background:#1a2238}
.viewer-iframe iframe{width:100%;height:100%;border:0}
@media(max-width:720px){
  .viewer-toolbar{flex-direction:column;align-items:flex-start}
  .viewer-iframe{height:70vh}
}
</style>

<div class="viewer-wrap">
  <div class="viewer-toolbar">
    <div class="viewer-title">📄 <?= htmlspecialchars($file ?? '') ?></div>
    <div class="viewer-actions">
      <a target="_blank" href="/dokumente/serve?f=<?= urlencode($file ?? '') ?>&inline=1">In neuem Tab öffnen</a>
      <a href="/dokumente/serve?f=<?= urlencode($file ?? '') ?>&inline=0">Download</a>
      <a href="/dokumente">Zurück</a>
    </div>
  </div>

  <div class="viewer-iframe">
    <iframe src="/dokumente/serve?f=<?= urlencode($file ?? '') ?>&inline=1" allow="autoplay"></iframe>
  </div>
</div>

<?php require __DIR__ . '/layout/layout_footer.php'; ?>
