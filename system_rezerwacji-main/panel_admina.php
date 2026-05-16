<?php
session_start();

if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header("Location: admin.php");
    exit;
}

require 'config.php';

$today = date('Y-m-d');
$result = $conn->query("SELECT * FROM rezerwacje ORDER BY data_start DESC");

$reservations = [];
$labels_map = ['past' => 'Zakończona', 'active' => 'W toku', 'future' => 'Nadchodząca'];
while ($row = $result->fetch_assoc()) {
    if ($row['data_koniec'] < $today)                                           $row['status_key'] = 'past';
    elseif ($row['data_start'] <= $today && $row['data_koniec'] >= $today)      $row['status_key'] = 'active';
    else                                                                         $row['status_key'] = 'future';
    $row['status_label'] = $labels_map[$row['status_key']];
    $reservations[] = $row;
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>AutoFlota — Panel admina</title>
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

        <div class="page-header">
          <div class="page-header__eyebrow">Administracja</div>
          <h1>Panel administratora</h1>
          <p>Zarządzaj wszystkimi rezerwacjami — edytuj szczegóły lub usuń wpisy z systemu.</p>
        </div>

        <div class="toolbar">
          <div class="toolbar__group">
            <span class="status-badge status-active">W toku</span>
            <span class="status-badge status-future">Nadchodząca</span>
            <span class="status-badge status-past">Zakończona</span>
          </div>
          <a href="rezerwacja.php" class="btn btn--primary">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
            Dodaj rezerwację
          </a>
        </div>

        <div class="card">
          <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Imię</th>
                  <th>Nazwisko</th>
                  <th>Auto</th>
                  <th>Od</th>
                  <th>Do</th>
                  <th>Status</th>
                  <th style="text-align:right;">Akcje</th>
                </tr>
              </thead>
              <tbody>
                <?php if (empty($reservations)): ?>
                  <tr><td colspan="8" class="empty">Brak rezerwacji w systemie.</td></tr>
                <?php else: ?>
                  <?php foreach ($reservations as $r): ?>
                    <tr class="row-<?php echo $r['status_key']; ?>">
                      <td class="id-cell" data-label="ID">#<?php echo $r['id']; ?></td>
                      <td data-label="Imię"><?php echo htmlspecialchars($r['imie']); ?></td>
                      <td data-label="Nazwisko"><?php echo htmlspecialchars($r['nazwisko']); ?></td>
                      <td data-label="Auto"><?php echo htmlspecialchars($r['auto']); ?></td>
                      <td data-label="Od"><?php echo $r['data_start']; ?></td>
                      <td data-label="Do"><?php echo $r['data_koniec']; ?></td>
                      <td data-label="Status">
                        <span class="status-badge status-<?php echo $r['status_key']; ?>">
                          <?php echo $r['status_label']; ?>
                        </span>
                      </td>
                      <td class="actions-cell" data-label="Akcje">
                        <a class="edit-link" href="edytuj.php?id=<?php echo $r['id']; ?>">Edytuj</a>
                        <a class="delete-link" href="usun.php?id=<?php echo $r['id']; ?>" onclick="return confirm('Usunąć rezerwację #<?php echo $r['id']; ?>?');">Usuń</a>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>

      </div>
    </main>
  </div>
</body>
</html>
