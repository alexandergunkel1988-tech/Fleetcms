<?php 
require __DIR__ . '/layout/layout_header.php';

$musikBase = __DIR__ . "/../../public/uploads/mp3";

// Unterordner sammeln
$unterordner = [];
if (is_dir($musikBase)) {
    foreach (scandir($musikBase) as $ordner) {
        if ($ordner !== '.' && $ordner !== '..' && is_dir($musikBase . '/' . $ordner)) {
            $unterordner[] = $ordner;
        }
    }
}

// Aktueller Ordner
$aktuellerOrdner = (isset($_GET['folder']) && in_array($_GET['folder'], $unterordner))
    ? $_GET['folder']
    : (count($unterordner) ? $unterordner[0] : '');

// Alben (mit Covern) vorbereiten
$alben = [];
$fallbackCover = '/assets/img/default_cover.png'; // lege eine neutrale Grafik ab
foreach ($unterordner as $ordner) {
    $coverFs = $musikBase . '/' . $ordner . '/cover.png';
    $coverUrl = file_exists($coverFs)
        ? '/uploads/mp3/' . rawurlencode($ordner) . '/cover.png'
        : $fallbackCover;

    $alben[] = [
        'name'  => $ordner,
        'cover' => $coverUrl,
        'url'   => '?folder=' . rawurlencode($ordner),
        'active'=> ($ordner === $aktuellerOrdner),
    ];
}

// Playlist laden
$playlist = [];
if ($aktuellerOrdner) {
    $files = glob($musikBase . "/" . $aktuellerOrdner . "/*.mp3");
    foreach ($files as $file) {
        $playlist[] = [
            'title' => basename($file),
            'src'   => "/uploads/mp3/" . rawurlencode($aktuellerOrdner) . "/" . rawurlencode(basename($file))
        ];
    }
}
?>
<style>
.player-container {
    max-width: 820px; margin: 24px auto; background: #f5f7fa;
    padding: 18px; border-radius: 12px; box-shadow: 0 2px 12px #0000001a;
}
.album-grid {
    display: grid; grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
    gap: 14px; margin-bottom: 14px;
}
.album-card {
    background: #fff; border-radius: 10px; box-shadow: 0 2px 8px #0000001a;
    overflow: hidden; text-align: center; text-decoration: none; color: #17457c;
    border: 2px solid transparent; transition: transform .15s, border-color .15s;
    display: flex; flex-direction: column; align-items: stretch;
}
.album-card:hover { transform: translateY(-2px); border-color: #2264f2; }
.album-card.active { border-color: #2264f2; }
.album-cover {
    width: 100%; aspect-ratio: 1 / 1; object-fit: cover; display: block;
}
.album-name {
    padding: 8px 8px 10px; font-size: .95em; font-weight: 600; white-space: nowrap;
    overflow: hidden; text-overflow: ellipsis; background: #eef4ff;
}
.player-flex {
    display: grid; grid-template-columns: 1fr 1fr; gap: 16px; align-items: start;
}
@media (max-width: 720px){ .player-flex { grid-template-columns: 1fr; } }
.player-box {
    background: #fff; border-radius: 10px; box-shadow: 0 2px 8px #00000012; padding: 12px;
}
.player-controls {
    display: flex; gap: 8px; justify-content: center; margin: 10px 0 6px;
}
button {
    background: #2264f2; border: none; color: #fff; padding: 8px 12px;
    border-radius: 6px; cursor: pointer;
}
button:hover { background: #17457c; }
.playlist {
    list-style: none; padding: 0; margin: 0; max-height: 270px; overflow-y: auto;
}
.playlist li {
    padding: 8px; cursor: pointer; border-bottom: 1px solid #e6e6e6;
    display: flex; align-items: center; gap: 8px;
}
.playlist li.active { background: #2264f2; color: #fff; }
.track-index {
    font-size: .85em; opacity: .7; min-width: 24px; text-align: right;
}
</style>

<div class="player-container">
    <?php if (!empty($alben)): ?>
        <div class="album-grid">
            <?php foreach ($alben as $album): ?>
                <a class="album-card<?= $album['active'] ? ' active' : '' ?>"
                   href="<?= htmlspecialchars($album['url']) ?>"
                   title="<?= htmlspecialchars($album['name']) ?>">
                    <img class="album-cover" src="<?= htmlspecialchars($album['cover']) ?>" alt="<?= htmlspecialchars($album['name']) ?>">
                </a>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p style="color:#c00">Keine Alben/Ordner in <code>/uploads/mp3</code> gefunden.</p>
    <?php endif; ?>

    <?php if (!empty($playlist)): ?>
        <div class="player-flex">
            <div class="player-box">
                <audio id="audioPlayer" controls style="width:100%;">
                    Ihr Browser unterstützt kein Audio.
                </audio>
                <div class="player-controls">
                    <button id="prevBtn" title="Zurück">⏮</button>
                    <button id="playBtn" title="Play/Pause">▶ / ⏸</button>
                    <button id="nextBtn" title="Weiter">⏭</button>
                </div>
                <div style="text-align:center;font-size:.9em;color:#667;">
                    Album: <b><?= htmlspecialchars(substr($aktuellerOrdner, 5)) ?></b>
                </div>
            </div>

            <div class="player-box">
                <ul class="playlist" id="playlist">
                    <?php foreach ($playlist as $index => $track): ?>
                        <li data-index="<?= $index ?>">
                            <span class="track-index"><?= $index+1 ?>.</span>
                            <span><?= htmlspecialchars(substr($track['title'], 5)) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    <?php else: ?>
        <p style="color:#666;margin-top:10px;">Keine MP3-Dateien in diesem Ordner.</p>
    <?php endif; ?>

<?php
    if (empty($_SESSION['user_id'])) {
?>
<center><br><br>
<a href="/login"><button type="submit">Zum Login</button></a>
</center>

<?php
    }
?>
</div>

<?php if (!empty($playlist)): ?>
<script>
const playlist = <?php echo json_encode($playlist); ?>;
let currentIndex = 0;
const audioPlayer = document.getElementById('audioPlayer');
const playBtn = document.getElementById('playBtn');
const nextBtn = document.getElementById('nextBtn');
const prevBtn = document.getElementById('prevBtn');
const playlistEl = document.getElementById('playlist');

function loadTrack(index) {
  if (!playlist[index]) return;
  currentIndex = index;
  audioPlayer.src = playlist[index].src;
  document.querySelectorAll('#playlist li').forEach(li => li.classList.remove('active'));
  const active = playlistEl.querySelector(`li[data-index="${index}"]`);
  if (active) active.classList.add('active');
  audioPlayer.play().catch(()=>{/* Autoplay Block – ok */});
}

playBtn?.addEventListener('click', () => {
  if (audioPlayer.paused) audioPlayer.play().catch(()=>{});
  else audioPlayer.pause();
});
nextBtn?.addEventListener('click', () => {
  currentIndex = (currentIndex + 1) % playlist.length;
  loadTrack(currentIndex);
});
prevBtn?.addEventListener('click', () => {
  currentIndex = (currentIndex - 1 + playlist.length) % playlist.length;
  loadTrack(currentIndex);
});
playlistEl?.addEventListener('click', (e) => {
  const li = e.target.closest('li[data-index]');
  if (!li) return;
  loadTrack(parseInt(li.dataset.index, 10));
});
audioPlayer?.addEventListener('ended', () => {
  currentIndex = (currentIndex + 1) % playlist.length;
  loadTrack(currentIndex);
});

// Starttitel
if (playlist.length > 0) {
    loadTrack(0, false);
}</script>
<?php endif; ?>

<?php require __DIR__ . '/layout/layout_footer.php'; ?>
