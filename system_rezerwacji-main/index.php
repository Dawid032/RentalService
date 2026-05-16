<?php
require 'config.php';

$today = date('Y-m-d');
$total_count  = $conn->query("SELECT COUNT(*) AS c FROM rezerwacje")->fetch_assoc()['c'];
$active_count = $conn->query("SELECT COUNT(*) AS c FROM rezerwacje WHERE data_start <= '$today' AND data_koniec >= '$today'")->fetch_assoc()['c'];
$future_count = $conn->query("SELECT COUNT(*) AS c FROM rezerwacje WHERE data_start > '$today'")->fetch_assoc()['c'];
?>
<!DOCTYPE html>
<html lang="pl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>AutoFlota — Strona główna</title>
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
            <li><a class="nav__link is-active" href="index.php">Strona główna</a></li>
            <li><a class="nav__link" href="lista.php">Rezerwacje</a></li>
            <li><a class="nav__link" href="admin.php">Panel admina</a></li>
          </ul>
        </nav>
      </div>
    </header>

    <main>
      <div class="container">

        <div class="page-header">
          <div class="page-header__eyebrow">Przegląd</div>
          <h1>System rezerwacji aut służbowych</h1>
          <p>Zarezerwuj samochód, sprawdź harmonogram floty i zarządzaj historią wyjazdów w jednym miejscu.</p>
        </div>

        <section class="stats" aria-label="Statystyki rezerwacji">
          <div class="stat">
            <div class="stat__label">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
              Wszystkie rezerwacje
            </div>
            <div class="stat__value"><?php echo $total_count; ?></div>
            <div class="stat__hint">w bazie systemu</div>
          </div>
          <div class="stat">
            <div class="stat__label">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
              Aktywne teraz
            </div>
            <div class="stat__value"><?php echo $active_count; ?></div>
            <div class="stat__hint">w toku</div>
          </div>
          <div class="stat">
            <div class="stat__label">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
              Nadchodzące
            </div>
            <div class="stat__value"><?php echo $future_count; ?></div>
            <div class="stat__hint">zaplanowane</div>
          </div>
        </section>

        <div class="section-title">Szybkie akcje</div>
        <section class="card-grid">
          <a href="rezerwacja.php" class="nav-card">
            <span class="nav-card__icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
            </span>
            <div class="nav-card__title">Zarezerwuj auto</div>
            <p class="nav-card__desc">Wybierz pojazd i termin, w którym chcesz z niego skorzystać.</p>
            <span class="nav-card__cta">Rozpocznij rezerwację
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </span>
          </a>
          <a href="lista.php" class="nav-card">
            <span class="nav-card__icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
            </span>
            <div class="nav-card__title">Lista rezerwacji</div>
            <p class="nav-card__desc">Zobacz pełny harmonogram floty i status każdej rezerwacji.</p>
            <span class="nav-card__cta">Otwórz listę
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </span>
          </a>
          <a href="admin.php" class="nav-card">
            <span class="nav-card__icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2l8 4v6c0 5-3.5 9-8 10-4.5-1-8-5-8-10V6l8-4z"/></svg>
            </span>
            <div class="nav-card__title">Panel administratora</div>
            <p class="nav-card__desc">Edytuj i usuwaj rezerwacje. Wymaga zalogowania.</p>
            <span class="nav-card__cta">Zaloguj się
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </span>
          </a>
        </section>

      </div>
    </main>
  </div>
</body>
</html>
