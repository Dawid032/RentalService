<?php
session_start();
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header("Location: admin.php");
    exit;
}
require 'config.php';

if (!isset($_GET['id'])) {
    echo "Brak ID rezerwacji!";
    exit;
}

$id = (int) $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $auto        = $_POST['auto'];
    $data_start  = $_POST['data_start'];
    $data_koniec = $_POST['data_koniec'];

    $stmt = $conn->prepare("UPDATE rezerwacje SET auto = ?, data_start = ?, data_koniec = ? WHERE id = ?");
    $stmt->bind_param("sssi", $auto, $data_start, $data_koniec, $id);
    $stmt->execute();

    header("Location: panel_admina.php");
    exit;
}

$stmt = $conn->prepare("SELECT * FROM rezerwacje WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$r = $stmt->get_result()->fetch_assoc();

if (!$r) {
    echo "Nie znaleziono rezerwacji.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>AutoFlota — Edycja rezerwacji</title>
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
            <li><a class="nav__link nav__link--danger" href="wyloguj.php">Wyloguj</a></li>
          </ul>
        </nav>
      </div>
    </header>

    <main>
      <div class="container">

        <a class="back-link" href="panel_admina.php">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M11 18l-6-6 6-6"/></svg>
          Powrót do panelu
        </a>

        <div class="page-header">
          <div class="page-header__eyebrow">Rezerwacja #<?php echo $r['id']; ?></div>
          <h1>Edycja rezerwacji</h1>
          <p>Zaktualizuj pojazd lub termin. Zmiany zostaną zapisane natychmiast.</p>
        </div>

        <div class="card" style="max-width:640px;">
          <div class="card__body">
            <form class="form form--grid-2" action="edytuj.php?id=<?php echo $r['id']; ?>" method="POST">
              <div class="field field--full">
                <label for="auto">Auto</label>
                <input type="text" id="auto" name="auto" value="<?php echo htmlspecialchars($r['auto']); ?>" required>
              </div>
              <div class="field">
                <label for="data_start">Data od</label>
                <input type="date" id="data_start" name="data_start" value="<?php echo $r['data_start']; ?>" required>
              </div>
              <div class="field">
                <label for="data_koniec">Data do</label>
                <input type="date" id="data_koniec" name="data_koniec" value="<?php echo $r['data_koniec']; ?>" required>
              </div>
              <div class="form__actions field--full">
                <button type="submit" class="btn btn--primary">Zapisz zmiany</button>
                <a href="panel_admina.php" class="btn btn--secondary">Anuluj</a>
              </div>
            </form>
          </div>
        </div>

      </div>
    </main>
  </div>
</body>
</html>
