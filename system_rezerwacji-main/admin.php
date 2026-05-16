<?php
session_start();

$haslo_admina = "admin123";

if (isset($_SESSION['admin'])) {
    header("Location: panel_admina.php");
    exit;
}

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if ($_POST["haslo"] === $haslo_admina) {
        $_SESSION['admin'] = true;
        header("Location: panel_admina.php");
        exit;
    } else {
        $error = "Nieprawidłowe hasło!";
    }
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>AutoFlota — Logowanie</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css?v=2">
</head>
<body>
  <div class="page">

    <header class="nav">
      <div class="container nav__inner">
        <a href="index.php" class="brand">
          <span class="brand__mark" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 17h14M5 17l1.5-5h11L19 17M5 17v2M19 17v2M7.5 12l1-3h7l1 3"/><circle cx="8" cy="17" r="1.5" fill="currentColor"/><circle cx="16" cy="17" r="1.5" fill="currentColor"/></svg>
          </span>
          AutoFlota
        </a>
        <nav>
          <ul class="nav__links">
            <li><a class="nav__link" href="index.php">Strona główna</a></li>
            <li><a class="nav__link" href="lista.php">Rezerwacje</a></li>
            <li><a class="nav__link is-active" href="admin.php">Panel admina</a></li>
          </ul>
        </nav>
      </div>
    </header>

    <main class="auth">
      <div class="auth__card">
        <div class="auth__lock" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
        </div>
        <h2 class="auth__title">Panel administratora</h2>
        <p class="auth__subtitle">Wprowadź hasło, aby kontynuować.</p>

        <?php if (!empty($error)): ?>
          <p class="error"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>

        <form class="form" action="admin.php" method="POST">
          <div class="field">
            <label for="haslo">Hasło</label>
            <input type="password" id="haslo" name="haslo" placeholder="••••••••" autocomplete="current-password" required>
          </div>
          <button type="submit" class="btn btn--primary btn--block">Zaloguj się</button>
        </form>
      </div>
    </main>
  </div>
</body>
</html>
