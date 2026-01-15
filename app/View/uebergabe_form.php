<?php require __DIR__ . '/layout/layout_header.php'; ?>
<style>
.form-card{background:#fff;border:1px solid #e2e8f0;border-radius:12px;box-shadow:0 2px 12px #0001;padding:18px 18px 8px;margin:18px auto;max-width:1100px}
.form-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}
@media (max-width:900px){.form-grid{grid-template-columns:1fr}}
fieldset{border:1px solid #dbe5f3;border-radius:10px;padding:12px 12px 6px}
legend{font-weight:700;color:#17457c}
label{display:block;font-weight:600;color:#17457c;margin:6px 0 4px}
input[type=text],input[type=date],input[type=time],input[type=number],textarea,select{width:100%;border:1px solid #cfd8ea;border-radius:8px;padding:8px}
.ck-row{display:flex;flex-wrap:wrap;gap:14px}
.btn-primary{background:#2264f2;color:#fff;border:0;padding:10px 18px;border-radius:8px;font-weight:700}
</style>

<div class="form-card">
  <h2 style="margin:0 0 12px;color:#2264f2">Fahrzeugübergabe – Formular</h2>
  <form method="post" action="/uebergabe/save" autocomplete="off">
    <input type="hidden" name="fahrzeug_id" value="<?= isset($fahrzeug['id']) ? (int)$fahrzeug['id'] : 0 ?>">
    <div class="form-grid">
      <fieldset>
        <legend>Stammdaten</legend>
        <label>Hersteller / Modell</label>
        <input type="text" name="hersteller_modell" value="<?= htmlspecialchars($fahrzeug['fahrzeugtyp'] ?? '') ?>">
        <label>Kennzeichen *</label>
        <input type="text" name="kennzeichen" required value="<?= htmlspecialchars($fahrzeug['kennzeichen'] ?? '') ?>">
        <label>Von (abgebend) *</label>
        <input type="text" name="von_name" required>
        <label>An (übernehmend) *</label>
        <input type="text" name="an_name" required>
        <div style="display:flex;gap:10px">
          <div style="flex:1">
            <label>Aktueller KM-Stand</label>
            <input type="number" name="km_aktuell" min="0">
          </div>
          <div style="flex:1">
            <label>Uhrzeit</label>
            <input type="time" name="uhrzeit" value="<?= date('H:i') ?>">
          </div>
        </div>
        <div style="display:flex;gap:10px">
          <div style="flex:1">
            <label>Ort</label>
            <input type="text" name="ort">
          </div>
          <div style="flex:1">
            <label>Datum</label>
            <input type="date" name="datum" value="<?= date('Y-m-d') ?>">
          </div>
        </div>
      </fieldset>

      <fieldset>
        <legend>Erschwerte Übernahme</legend>
        <div class="ck-row">
          <label><input type="checkbox" name="erschw_schmutz"> Verschmutzung</label>
          <label><input type="checkbox" name="erschw_regen"> Regen / Nässe</label>
          <label><input type="checkbox" name="erschw_dunkel"> Dunkelheit</label>
          <label><input type="checkbox" name="erschw_schnee"> Schnee / Eis</label>
        </div>
        <label style="margin-top:10px">Außenbeschädigungen (B/D/K/R/S)</label>
        <textarea name="aussen_bemerkung" rows="4" placeholder="Position & Kürzel (z.B. Tür links: K)"></textarea>
      </fieldset>

      <fieldset>
        <legend>Zustand Innenbereich</legend>
        <label>Vordersitze</label>
        <input type="text" name="vordersitze"><label><input type="checkbox" name="vordersitze_bezug"> Schonbezüge</label>
        <label>Teppichboden</label>
        <input type="text" name="teppichboden">
        <label>Dachhimmel</label>
        <input type="text" name="dachhimmel">
        <label>Rücksitz(e)</label>
        <input type="text" name="ruecksitze"><label><input type="checkbox" name="ruecksitze_bezug"> Schonbezüge</label>
      </fieldset>

      <fieldset>
        <legend>Innen / Laderaum</legend>
        <label>Kofferraum</label>
        <input type="text" name="kofferraum">
        <div class="ck-row">
          <label><input type="checkbox" name="lade_regal"> Ladefläche: Regal</label>
          <label><input type="checkbox" name="lade_verkl"> Ladefläche: Verkleidung</label>
        </div>
        <label>Innenverkleidung</label>
        <input type="text" name="innenverkl">
        <label>Armaturentafel</label>
        <input type="text" name="armaturen">
        <label>Mittelkonsole</label>
        <input type="text" name="mittelkonsole">
        <label>Allgemeine Sauberkeit</label>
        <input type="text" name="sauberkeit" placeholder="z.B. gut / mittel / schlecht">
      </fieldset>

      <fieldset>
        <legend>Vorhanden / geprüft i. O.</legend>
        <div class="ck-row">
          <label><input type="checkbox" name="chk_schluessel"> Fzg-Schlüssel</label>
          <label><input type="checkbox" name="chk_schein"> Fahrzeugschein</label>
          <label><input type="checkbox" name="chk_oel"> Ölstand / Nachfüll-Öl</label>
          <label><input type="checkbox" name="chk_licht"> Beleuchtung außen</label>
          <label><input type="checkbox" name="chk_spiegel"> Außenspiegel</label>
          <label><input type="checkbox" name="chk_frontscheibe"> Frontscheibe</label>
          <label><input type="checkbox" name="chk_inspektion"> letzte Inspektion</label>
        </div>
        <div style="display:flex;gap:10px;margin-top:8px">
          <div style="flex:1"><label>Nächste HU</label><input type="date" name="chk_hu"></div>
          <div style="flex:1"><label>Letzte UVV/BGV D29</label><input type="date" name="chk_uvv"></div>
          <div style="flex:1"><label>Verbandskasten MHD</label><input type="date" name="chk_vk_mhd"></div>
        </div>
        <div class="ck-row" style="margin-top:8px">
          <label><input type="checkbox" name="chk_fahrtenbuch"> Fahrtenbuch</label>
          <label><input type="checkbox" name="chk_werkstattue"> Werkstattübersicht</label>
          <label><input type="checkbox" name="chk_parkuhr"> Parkuhr</label>
          <label><input type="checkbox" name="chk_eiskratzer"> Eiskratzer</label>
          <label><input type="checkbox" name="chk_warnweste"> Warnweste</label>
          <label><input type="checkbox" name="chk_warndreieck"> Warndreieck</label>
          <label><input type="checkbox" name="chk_dieb_sich"> Diebstahlsicherung</label>
          <label><input type="checkbox" name="chk_formular_schaden"> Formular Schadenmeldung</label>
          <label><input type="checkbox" name="chk_unfallbericht"> EU-Unfallbericht (2fach)</label>
          <label><input type="checkbox" name="chk_ladungssich"> Hilfsmittel Ladungssicherung</label>
        </div>
      </fieldset>

      <fieldset>
        <legend>Karten / Nachweise</legend>
        <label>Schlüsselanhänger / Nr.</label>
        <input type="text" name="key_anhaenger">
        <label>Tankkarte (Nr.)</label>
        <input type="text" name="tankkarte">
        <label>ATU-Kundenkarte</label>
        <input type="text" name="atu_karte">
        <div class="ck-row">
          <label><input type="checkbox" name="fuehrerschein_gepr"> Führerschein geprüft</label>
          <label><input type="checkbox" name="fotos_erstellt"> Fotos erstellt</label>
          <label><input type="checkbox" name="dienstwagen_belehr"> Vereinbarung/Belehrung Dienstwagen</label>
        </div>
      </fieldset>

      <fieldset style="grid-column:1/-1">
        <legend>Sonstiges / Hinweise</legend>
        <textarea name="sonstiges" rows="3"></textarea>
      </fieldset>
    </div>

    <div style="text-align:center;margin-top:14px">
      <button type="submit" class="btn-primary">Protokoll speichern & anzeigen</button>
    </div>
  </form>
</div>

<?php require __DIR__ . '/layout/layout_footer.php'; ?>