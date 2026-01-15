<?php require __DIR__ . '/../layout/layout_header.php'; ?>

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

<form method="post" action="/personal/update/<?= (int)$personal['id'] ?>" autocomplete="off">
    <div class="fz-edit-container">

      <!-- SPALTE 1 -->
      <div class="fz-edit-column fz-edit-form">
        <h2 style="text-align:center;margin-bottom:18px;">Allgemeine Daten</h2>
        
        <div class="form-row">
          <label>Vorname</label>
          <input name="vorname" maxlength="100" required value="<?= htmlspecialchars($personal['vorname']) ?>">
        </div>

        <div class="form-row">
          <label>Nachname</label>
          <input name="nachname" maxlength="100" required value="<?= htmlspecialchars($personal['nachname']) ?>">
        </div>

        <div class="form-row">
          <label>Geburtsdatum</label>
          <input type="date" name="geburtsdatum" value="<?= htmlspecialchars($personal['geburtsdatum']) ?>">
        </div>

        <div class="form-row">
          <label>Abteilung</label>
          <input name="abteilung" maxlength="150" value="<?= htmlspecialchars($personal['abteilung']) ?>">
        </div>

        <div class="form-row">
          <label>Position</label>
          <input name="position" maxlength="150" value="<?= htmlspecialchars($personal['position']) ?>">
        </div>
      </div>

      <!-- SPALTE 2 -->
      <div class="fz-edit-column fz-edit-form">
        <h2 style="text-align:center;margin-bottom:18px;">Beschäftigung</h2>
        
        <div class="form-row">
          <label>Eintrittsdatum</label>
          <input type="date" name="eintrittsdatum" value="<?= htmlspecialchars($personal['eintrittsdatum']) ?>">
        </div>

        <div class="form-row">
          <label>Austrittsdatum</label>
          <input type="date" name="austrittsdatum" value="<?= htmlspecialchars($personal['austrittsdatum']) ?>">
        </div>

        <div class="form-row">
          <label>Bemerkungen</label>
          <textarea name="bemerkungen" rows="4"><?= htmlspecialchars($personal['bemerkungen'] ?? '') ?></textarea>
        </div>
      </div>
    </div>

    <!-- Buttons in eigener Zeile -->
    <div class="fz-edit-container">
	  <div class="button-row fz-edit-form" style="flex:1;">
        <button type="submit"><i class="bi bi-save"></i> Speichern</button>
        <a href="/personal/show/<?= (int)$personal['id'] ?>" class="btn" style="margin-left:15px;">Zurück</a>
      </div>
	</div>
</form>

<?php require __DIR__ . '/../layout/layout_footer.php'; ?>