# System rezerwacji aut służbowych

Aplikacja webowa do rezerwacji samochodów służbowych. PHP 8.2 + MySQL 8, uruchamiana przez Docker — bez XAMPP.

## Wymagania

- [Docker Desktop](https://www.docker.com/products/docker-desktop/) (Mac / Windows / Linux)

## Uruchomienie

```bash
docker-compose up --build
```

Następnie otwórz: [http://localhost:8080](http://localhost:8080)

Przy pierwszym uruchomieniu baza danych ładuje się automatycznie (~15 sekund). Jeśli strona wyświetla błąd połączenia, odczekaj chwilę i odśwież.

## Zatrzymanie

```bash
docker-compose down
```

Aby usunąć też dane z bazy (reset):
```bash
docker-compose down -v
```

## Dane logowania administratora

- Hasło: `admin123`
- Panel: [http://localhost:8080/admin.php](http://localhost:8080/admin.php)

## Funkcje

- Dodawanie rezerwacji auta z walidacją kolizji dat
- Publiczna lista rezerwacji
- Panel administratora (edycja, usuwanie)
- Sprawdzenie dostępności auta przed rezerwacją

## Struktura projektu

| Plik | Opis |
|------|------|
| `index.php` | Formularz rezerwacji |
| `lista.php` | Lista rezerwacji (publiczna) |
| `admin.php` | Logowanie administratora |
| `panel_admina.php` | Panel admina |
| `edytuj.php` | Edycja rezerwacji |
| `usun.php` | Usuwanie rezerwacji |
| `config.php` | Połączenie z bazą danych |
| `baza.sql` | Schemat + przykładowe dane |
| `Dockerfile` | Obraz PHP 8.2 + Apache |
| `docker-compose.yml` | Konfiguracja środowiska |

## Technologie

- PHP 8.2 + Apache (obraz `php:8.2-apache`)
- MySQL 8.0
- HTML5 / CSS3
- Docker Compose

---

### Fallback — uruchomienie przez XAMPP (bez Dockera)

1. Zainstaluj XAMPP, uruchom Apache + MySQL
2. Skopiuj folder do `C:\xampp\htdocs\`
3. W phpMyAdmin utwórz bazę `rezerwacja_auta` i zaimportuj `baza.sql`
4. Otwórz `http://localhost/system_rezerwacji-main`
5. W `config.php` zmień `DB_HOST` fallback na `localhost` (domyślnie już tak jest)
