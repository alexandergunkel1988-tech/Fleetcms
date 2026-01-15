<?php require __DIR__ . '/layout/layout_header.php'; ?>

<style>
.fz-edit-container {
  display: flex;
  flex-wrap: wrap;
  gap: 34px;
  margin: 32px auto 36px auto;
  max-width: 1100px;
}
.fz-edit-column {
  flex: 1 1 380px;
  background: #f8fafc;
  padding: 28px 28px 16px 28px;
  border-radius: 12px;
  border: 1px solid #dde4f1;
  box-shadow: 0 3px 15px #0022;
  min-width: 300px;
}
@media (max-width: 900px) {
  .fz-edit-container { flex-direction: column; gap: 18px;}
}
.fz-edit-form label { font-weight: 500; color: #17457c; }
.fz-edit-form input, .fz-edit-form select, .fz-edit-form textarea {
    width: 100%; border-radius: 6px; border: 1px solid #ccd3e6; font-size:1em;
}
.fz-edit-form textarea { resize: vertical; min-height: 46px; }
.fz-edit-form .form-row { margin-bottom: 15px; }
.fz-edit-form .button-row { text-align: center; margin-top:20px; }
.fz-edit-form button { background: #2264f2; color:#fff; border:none; border-radius:6px; padding:9px 35px; font-size:1.05em; }
.fz-edit-form .msg { margin-bottom: 15px; font-weight:600; }
</style>

<form method="post" autocomplete="off">
    <div class="fz-edit-container">

      <!-- SPALTE 1 -->
      <div class="fz-edit-column fz-edit-form">
        <h2 style="text-align:center;margin-bottom:18px;">Allgemeine Fahrzeugdaten</h2>
        <?php if (!empty($error)): ?><div class="msg" style="color:#c00;"><?= $error ?></div><?php endif; ?>
        <?php if (!empty($success)): ?><div class="msg" style="color:#090;"><?= $success ?></div><?php endif; ?>

        <div class="form-row">
          <label>Kennzeichen</label>
          <input name="kennzeichen" maxlength="10" readonly value="<?= htmlspecialchars($fahrzeug['kennzeichen']) ?>">
        </div>
        <div class="form-row">
          <label>Fahrer</label>
          <input name="fahrer" maxlength="50" value="<?= htmlspecialchars($fahrzeug['fahrer']) ?>">
        </div>
        <div class="form-row">
          <label>Fahrzeugart</label>
          <select name="fahrzeugart" required>
              <option value="A"<?= $fahrzeug['fahrzeugart']=='A'?' selected':'' ?>>Auto</option>
              <option value="H"<?= $fahrzeug['fahrzeugart']=='H'?' selected':'' ?>>Hänger</option>
              <option value="T"<?= $fahrzeug['fahrzeugart']=='T'?' selected':'' ?>>Trecker</option>
              <option value="W"<?= $fahrzeug['fahrzeugart']=='W'?' selected':'' ?>>Werkstatt</option>
              <option value="L"<?= $fahrzeug['fahrzeugart']=='L'?' selected':'' ?>>Lager</option>
          </select>
        </div>
        <div class="form-row">
          <label>Fahrzeugtyp</label>
          <input name="fahrzeugtyp" maxlength="50" readonly value="<?= htmlspecialchars($fahrzeug['fahrzeugtyp']) ?>">
        </div>
        <div class="form-row">
          <label>VIN</label>
          <input name="vin" maxlength="17" readonly value="<?= htmlspecialchars($fahrzeug['vin']) ?>">
        </div>
        <div class="form-row">
          <label>Kraftstoffart</label>
		  <input name="fuel_type" maxlength="50" readonly value="<?= htmlspecialchars($fahrzeug['fuel_type']) ?>">
        </div>
        <div class="form-row">
          <label>Letzter Service</label>
          <input type="date" name="last_service" value="<?= htmlspecialchars($fahrzeug['last_service']) ?>">
        </div>
        <div class="form-row">
          <label>Kilometerstand</label>
          <input name="fz_km" maxlength="10" value="<?= htmlspecialchars($fahrzeug['fz_km']) ?>">
        </div>
        <div class="form-row">
          <label>TÜV</label>
          <input type="date" name="fz_hu" value="<?= htmlspecialchars($fahrzeug['fz_hu']) ?>">
        </div>
        <div class="form-row">
          <label>UVV</label>
          <input type="date" name="fz_uvv" value="<?= htmlspecialchars($fahrzeug['fz_uvv']) ?>">
        </div>
      </div>

      <!-- SPALTE 2 -->
      <div class="fz-edit-column fz-edit-form">
        <h2 style="text-align:center;margin-bottom:18px;">Ausstattung & Notfall</h2>
        <div class="form-row">
          <label>Verbandskasten (Datum)</label>
          <input type="date" name="fz_vk" value="<?= htmlspecialchars($fahrzeug['fz_vk']) ?>">
        </div>
        <div class="form-row">
          <label>Warndreieck</label>
          <input name="fz_wd" maxlength="1" value="<?= htmlspecialchars($fahrzeug['fz_wd']) ?>">
        </div>
        <div class="form-row">
          <label>Warnweste</label>
          <input name="fz_ww" maxlength="1" value="<?= htmlspecialchars($fahrzeug['fz_ww']) ?>">
        </div>
        <div class="form-row">
          <label>Parkuhr</label>
          <input name="fz_pu" maxlength="1" value="<?= htmlspecialchars($fahrzeug['fz_pu']) ?>">
        </div>
        <div class="form-row">
          <label>Tankkarte</label>
          <input name="fz_tankkarte" maxlength="20" value="<?= htmlspecialchars($fahrzeug['fz_tankkarte']) ?>">
        </div>
        <div class="form-row">
          <label>Tankkarten-PIN</label>
          <input name="fz_tk_pin" maxlength="5" value="<?= htmlspecialchars($fahrzeug['fz_tk_pin']) ?>">
        </div>
        <div class="form-row">
          <label>Radio-Code</label>
          <input name="fz_radio_code" maxlength="5" value="<?= htmlspecialchars($fahrzeug['fz_radio_code']) ?>">
        </div>
        <div class="form-row">
          <label>Bemerkungen</label>
          <textarea name="bemerkungen" rows="3" maxlength="512"><?= htmlspecialchars($fahrzeug['bemerkungen']) ?></textarea>
        </div>
        <div class="form-row">
          <label>Fahrzeug QR-Code-ID</label>
          <input name="fz_qr_code" maxlength="10" readonly value="<?= htmlspecialchars($fahrzeug['fz_qr_code']) ?>">
        </div>
      </div>
  <!-- Buttons in einer eigenen Zeile unter beiden Spalten: -->
    </div>
    <div class="fz-edit-container">
	  <div class="button-row fz-edit-form">
        <button type="submit"><i class="bi bi-save"></i> Speichern</button>
        &nbsp; 
        <a href="/fahrzeug/show/<?= (int)$fahrzeug['id'] ?>" class="btn" style="margin-left:15px;">Zurück</a>
      </div>
	</div>
</form>

<?php require __DIR__ . '/layout/layout_footer.php'; ?>

