<?php
require '../../config/db.php';

$kfz_anzeige = 180;

$stmt = $pdo->query("SELECT * FROM flotte WHERE fz_show_dashboard = 1 ORDER BY fahrzeugart ASC, kennzeichen ASC;");
$fahrzeuge = $stmt->fetchAll(PDO::FETCH_ASSOC);
$totalRows = count($fahrzeuge);
$half = ceil($totalRows / 2);
$spalten = [array_slice($fahrzeuge, 0, $half), array_slice($fahrzeuge, $half)];

function fahrzeug_icon($fahrzeugart) {
    switch($fahrzeugart) {
        case 'A': return '<span class="icon"><i class="fa-solid fa-car"></i></span>';
        case 'H': return '<span class="icon"><i class="fa-solid fa-trailer"></i></span>';
        case 'T': return '<span class="icon"><i class="fa-solid fa-tractor"></i></span>';
        case 'W': return '<span class="icon"><i class="fa-solid fa-tools"></i></span>';
        default:  return '';
    }
}

?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Fahrzeugflotte Übersicht</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
	<style>
		body {
			min-height: 100vh;
			background-size: 45vw auto;
		}
		body::before {
			content: "";
			position: fixed;
			top: 0; left: 0; width: 100vw; height: 100vh;
			opacity: 0.11;
			z-index: 0;
			pointer-events: none;
		}
img {
    opacity: 0.7;
}
		.flotte-tables {
			display: flex; gap: 23px; justify-content: center;
			position: relative; z-index: 2;
		}
		table {
			background: rgba(255,255,255,0.50);
			width: 100%; min-width: 540px;
			border-collapse: collapse;
			box-shadow: 0 3px 18px #0022;
			border-radius: 12px;
			overflow: hidden;
			position: relative;
		}
		th { 
			background-color: rgba(234,241,251,0.50); 
			color: #17457c; 
			font-weight: 600; 
		}
        th, td { padding: 6px 5px; border: 1px solid #dde6f7; text-align: left; font-size: 1.5em; }

		tr:hover td {
			background: rgba(246,248,253,0.50);
		}
		.icon { font-size: 1.2em; color: #2264f2; vertical-align: middle; margin-right: 6px;}
		@media (max-width: 1050px) {
			.flotte-tables { flex-direction: column; gap: 20px; align-items: center; }
			table { min-width: 90vw;}
		}
	</style>

</head>
<body>
  <div class="flotte-tables">
    <?php foreach ($spalten as $fahrzeuge): ?>
    <table>
      <thead>
        <tr>
          <th style="width:<?= $kfz_anzeige ?>px">Kennzeichen</th>
          <th style="width:140px">Fahrer</th>
          <th style="width:60px">Art</th>
          <th style="width:170px">Fahrzeugtyp</th>
          <th style="width:70px">KM Stand</th>
          <th style="width:70px">TÜV</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($fahrzeuge as $fahrzeug):
          $tuevDatum = strtotime($fahrzeug['fz_hu'] ?? '');
          $heute = time();
          $in2Monaten = strtotime('+2 months');
          if ($tuevDatum < $heute)         $tuevFarbe = '#ffcccc';
          elseif ($tuevDatum <= $in2Monaten) $tuevFarbe = '#ffe5b4';
          else                               $tuevFarbe = '#ffffff';
        ?>
        <tr>
          <td>
            <a href="edit.php?id=<?= (int)$fahrzeug['id'] ?>">
              <img class="kennzeichen" width="<?= $kfz_anzeige ?>" src="kennzeichen.php?text=<?= urlencode($fahrzeug['kennzeichen']) ?>" alt="Kennzeichen">
            </a>
          </td>
          <td><?= htmlspecialchars($fahrzeug['fahrer']) ?></td>
          <td><?= fahrzeug_icon($fahrzeug['fahrzeugart']) ?></td>
          <td><?= htmlspecialchars($fahrzeug['fahrzeugtyp']) ?></td>
          <td><?= htmlspecialchars($fahrzeug['fz_km']) ?></td>
          <td style="background-color:<?= $tuevFarbe ?>;">
            <?= $fahrzeug['fz_hu'] ? date('m/Y', strtotime($fahrzeug['fz_hu'])) : '-' ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <?php endforeach; ?>
  </div>
</body>
</html>
