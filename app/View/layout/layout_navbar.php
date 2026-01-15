<?php
if (!empty($_SESSION['user_id'])) {
?>
        <div id="module-status">
            <ul id="menu">
                <li><a href="/dashboard" class="menu">Dashboard</a></li>
                <li><a href="/logout" class="menu">Logout</a></li>
            </ul>
        </div>
        <div id="module-menu">
            <ul id="menu">
                <li><a href="/intern" class="menu">Startseite</a></li>
                <li><a href="/music" class="menu">Musik</a></li>
                <li><a href="/fahrzeug" class="menu">Fahrzeug Flotte</a></li>
                <li><a href="#" class="menu">Fahrzeug Daten</a>
                    <ul>
                        <?php
                        // Dynamisch Fahrzeug-Links erzeugen (Beispiel)
						require __DIR__ . '/../../../config/db.php';

                        $statement = $pdo->query("SELECT id, kennzeichen FROM flotte ORDER BY kennzeichen ASC");
                        while ($fz = $statement->fetch(PDO::FETCH_ASSOC)) {
                            echo '<li><a href="/fahrzeug/show/'.htmlspecialchars($fz['id']).'" class="menu">'.htmlspecialchars($fz['kennzeichen']).'</a></li>';
                        }
                        ?>
                    </ul>
                </li>
                <li><a href="#" class="menu">Externe Dienstleister</a>
                    <ul>
                        <li><a href="/krueger" class="menu">Krüger Garten & Landtechnik</a></li>
                        <li><a href="/heemann" class="menu">Firma Heemann</a></li>
                    </ul>
                </li>
                <li>
                  <a href="https://cloud.nxt-online.de/index.php/s/Ln2Q9ZcD9mDWfLf" class="menu">Cloud</a> 
                  </li>
              
            </ul>
        </div>
        <div class="clr"></div>
<?php
}
?>
