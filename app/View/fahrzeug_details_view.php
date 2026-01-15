<?php $title='Fahrzeugdetails'; $activeMenu='fahrzeug'; require __DIR__.'/layout/layout_header.php'; ?>

<div class="card card-primary card-outline">
  <div class="card-header p-2">
    <ul class="nav nav-pills">
      <li class="nav-item"><a class="nav-link active" href="#tabDaten" data-toggle="tab">Daten</a></li>
      <li class="nav-item"><a class="nav-link" href="#tabBilder" data-toggle="tab">Bilder</a></li>
      <li class="nav-item"><a class="nav-link" href="#tabInventar" data-toggle="tab">Inventar</a></li>
      <li class="nav-item"><a class="nav-link" href="#tabWartung" data-toggle="tab">Wartung</a></li>
      <li class="nav-item"><a class="nav-link" href="#tabFahrer" data-toggle="tab">Fahrerhistorie</a></li>
      <li class="nav-item"><a class="nav-link" href="#tabEvent" data-toggle="tab">Eventlog</a></li>
    </ul>
  </div>
  <div class="card-body">
    <div class="tab-content">

      <div class="active tab-pane" id="tabDaten">
        <div class="row">
          <div class="col-md-4">
            <div class="card"><div class="card-header"><h3 class="card-title">Fahrzeugdaten</h3></div>
              <div class="card-body">
                <dl class="row mb-0">
                  <dt class="col-sm-5">Kennzeichen</dt><dd class="col-sm-7"><?= htmlspecialchars($fahrzeug['kennzeichen']) ?></dd>
                  <dt class="col-sm-5">Typ</dt><dd class="col-sm-7"><?= htmlspecialchars($fahrzeug['fahrzeugtyp']) ?></dd>
                  <dt class="col-sm-5">VIN</dt><dd class="col-sm-7"><code><?= htmlspecialchars($fahrzeug['vin']) ?></code></dd>
                </dl>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card"><div class="card-header"><h3 class="card-title">Ausstattung & Notfall</h3></div>
              <div class="card-body">
                <ul class="list-unstyled mb-0">
                  <li>Warndreieck: <?= $fahrzeug['fz_wd']?'✅':'❌' ?></li>
                  <li>Warnwesten: <?= $fahrzeug['fz_ww']?'✅':'❌' ?></li>
                  <li>Verbandskasten: <?= $fahrzeug['fz_vk']?htmlspecialchars($fahrzeug['fz_vk']):'—' ?></li>
                </ul>
              </div>
            </div>
          </div>
          <div class="col-md-4 text-center">
            <div class="card h-100"><div class="card-header"><h3 class="card-title">QR / Fahrzeug-ID</h3></div>
              <div class="card-body d-flex flex-column justify-content-center">
                <img class="img-fluid mb-2" style="max-height:140px" src="/inc/qrcode.php?code=<?= htmlspecialchars($fahrzeug['fz_qr_code']) ?>">
                <div class="text-muted">ID: <?= htmlspecialchars($fahrzeug['fz_qr_code']) ?></div>
              </div>
            </div>
          </div>
        </div>

        <div class="card"><div class="card-header"><h3 class="card-title">Bemerkungen</h3></div>
          <div class="card-body"><?= $fahrzeug['bemerkungen']? nl2br(htmlspecialchars($fahrzeug['bemerkungen'])) : '<span class="text-muted">Keine Bemerkungen.</span>' ?></div>
        </div>
      </div>

      <div class="tab-pane" id="tabBilder">
        <div class="card"><div class="card-body">
          <?php if(!empty($bilder)): ?>
            <?php foreach($bilder as $img): ?>
              <a data-fancybox="fz" href="<?= htmlspecialchars($img) ?>"><img class="img-thumbnail mr-2 mb-2" style="max-width:120px" src="<?= htmlspecialchars($img) ?>"></a>
            <?php endforeach; ?>
          <?php else: ?>
            <span class="text-muted">Keine Bilder vorhanden.</span>
          <?php endif; ?>
        </div></div>
      </div>

      <!-- Inventar/Wartung/Fahrer/Eventlog analog in Cards/Lists rendern -->
    </div>
  </div>
</div>

<?php require __DIR__.'/layout/layout_footer.php'; ?>
