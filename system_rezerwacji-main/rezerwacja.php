<?php
require 'config.php';

$message = '';
$message_class = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $imie      = $_POST["imie"];
    $nazwisko  = $_POST["nazwisko"];
    $auto      = $_POST["auto"];
    $data_start  = $_POST["data_start"];
    $data_koniec = $_POST["data_koniec"];

    $sql = "SELECT * FROM rezerwacje WHERE auto = ? AND NOT (data_koniec < ? OR data_start > ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $auto, $data_start, $data_koniec);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 0) {
        $sql = "INSERT INTO rezerwacje (imie, nazwisko, auto, data_start, data_koniec) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssss", $imie, $nazwisko, $auto, $data_start, $data_koniec);
        $stmt->execute();
        $message = "Rezerwacja dodana pomyślnie.";
        $message_class = "success";
    } else {
        $message = "To auto jest już zarezerwowane w podanym terminie.";
        $message_class = "error";
    }
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>AutoFlota — Rezerwacja</title>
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
            <li><a class="nav__link is-active" href="lista.php">Rezerwacje</a></li>
            <li><a class="nav__link" href="admin.php">Panel admina</a></li>
          </ul>
        </nav>
      </div>
    </header>

    <main>
      <div class="container">

        <div class="page-header">
          <div class="page-header__eyebrow">Nowa rezerwacja</div>
          <h1>Zarezerwuj samochód</h1>
          <p>Wypełnij formularz, aby zarezerwować pojazd na wybrany termin.</p>
        </div>

        <div class="card" style="max-width:640px;">
          <div class="card__body">

            <?php if (!empty($message)): ?>
              <p class="<?php echo $message_class; ?>"><?php echo htmlspecialchars($message); ?></p>
            <?php endif; ?>

            <form class="form form--grid-2" action="rezerwacja.php" method="POST">
              <div class="field">
                <label for="imie">Imię</label>
                <input type="text" id="imie" name="imie" placeholder="np. Anna" required>
              </div>
              <div class="field">
                <label for="nazwisko">Nazwisko</label>
                <input type="text" id="nazwisko" name="nazwisko" placeholder="np. Kowalska" required>
              </div>
              <div class="field field--full">
                <label for="auto">Auto</label>
                <select id="auto" name="auto" required>
                  <option value="" disabled selected>Wybierz pojazd</option>
                  <option value="Ford Focus">Ford Focus</option>
                  <option value="Toyota Corolla">Toyota Corolla</option>
                  <option value="Opel Astra">Opel Astra</option>
                </select>
              </div>
              <div class="field">
                <label for="data_start">Data rozpoczęcia</label>
                <input type="date" id="data_start" name="data_start" required>
              </div>
              <div class="field">
                <label for="data_koniec">Data zakończenia</label>
                <input type="date" id="data_koniec" name="data_koniec" required>
              </div>
              <div class="form__actions field--full">
                <button type="submit" class="btn btn--primary">Zarezerwuj</button>
                <a href="lista.php" class="btn btn--ghost">Anuluj</a>
              </div>
            </form>

          </div>
        </div>

      </div>
    </main>
  </div>
  <script>
    const today = new Date().toISOString().split('T')[0];
    const start = document.getElementById('data_start');
    const end   = document.getElementById('data_koniec');
    start.min = today;
    end.min   = today;
    start.addEventListener('change', function () {
      end.min = this.value;
      if (end.value && end.value < this.value) end.value = this.value;
    });
  </script>
</body>
</html>
