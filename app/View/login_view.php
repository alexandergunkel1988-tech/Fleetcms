<?php
require __DIR__ . '/layout/layout_header.php';

?>
    <style>
      form { min-width: 300px; max-width: 300px; margin:auto; padding:20px; border:1px solid #ccc; border-radius:8px; }
      input { width:280px; margin-bottom:10px; padding:8px; }
      button { width:300px; padding:8px; background:#2264f2; color:white; border:none; border-radius:5px; }
      .error { color:red; margin-bottom:10px; }
	  img { width:100%; }
    </style>

    <form method="POST" autocomplete="off">
        <img src="assets/img/placeholder.png" alt="Firmenlogo"><br><br>
        <?php if (!empty($error)): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <input style="padding: 1px 4px 2px 24px; width: 270px;" name="username" placeholder="Benutzername" required autofocus>
        <input style="padding: 1px 4px 2px 24px; width: 270px;" type="password" name="password" placeholder="Passwort" required>
        <button type="submit">Login</button>
    </form>


<?php require __DIR__ . '/layout/layout_footer.php'; ?>

