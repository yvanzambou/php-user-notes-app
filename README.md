# PHP User Notes App

![PHP](https://img.shields.io/badge/PHP-8.3-777BB4?logo=php&logoColor=white)
![MariaDB](https://img.shields.io/badge/MariaDB-11.4-003545?logo=mariadb&logoColor=white)
![Apache](https://img.shields.io/badge/Apache-2.4-D22128?logo=apache&logoColor=white)
![PHPUnit](https://img.shields.io/badge/PHPUnit-11-366488?logo=php&logoColor=white)
![Docker Compose](https://img.shields.io/badge/Docker-Compose-2496ED?logo=docker&logoColor=white)
![CI](https://github.com/yvanzambou/php-user-notes-app/actions/workflows/ci.yml/badge.svg)

Eine Notizen-App mit Registrierung, Login und persönlicher Notizverwaltung.
Jeder Benutzer legt eigene Notizen an, bearbeitet und löscht sie. Fremde Notizen sind nicht erreichbar.

Das Backend ist in reinem PHP geschrieben (kein Framework) und greift mit PDO direkt auf MariaDB zu.
Das Frontend besteht aus HTML-Templates, CSS und etwas JavaScript.
Die gesamte Umgebung (Webserver und Datenbank) startet mit Docker Compose.

## Screenshots

| Anmeldung | Notizen | Notiz bearbeiten |
|---|---|---|
| ![Anmeldung](docs/screenshots/00-anmeldung.png) | ![Notizen](docs/screenshots/05-notizen.png) | ![Bearbeiten](docs/screenshots/06-bearbeiten.png) |

## Funktionen

**Benutzerkonto und Authentifizierung**
- Registrierung mit Name, Benutzername, E-Mail-Adresse und Passwort
- Validierung auf dem Server, auch der E-Mail-Adresse, und Prüfung auf doppelte Benutzernamen und E-Mails
- Login mit Benutzername oder E-Mail-Adresse
- Passwörter werden nur als Hash gespeichert (`password_hash`)
- Abmelden

**Notizen**
- Notizen anlegen, bearbeiten und löschen
- Jeder Benutzer sieht nur seine eigenen Notizen, die neuesten zuerst
- Hinweis „bearbeitet“, wenn eine Notiz geändert wurde

**Datenbank und Infrastruktur**
- MariaDB mit zwei Tabellen (`users`, `notes`), die Tabellen werden beim ersten Start automatisch angelegt
- Webserver und Datenbank laufen in Docker-Containern
- Tests mit PHPUnit, automatisch ausgeführt über GitHub Actions

## Verwendete Technologien

| Bereich | Technologie |
|---|---|
| Sprache | PHP 8.3 |
| Webserver | Apache 2.4 (Docker-Image `php:8.3-apache`) |
| Datenbank | MariaDB 11.4, Zugriff über PDO (`pdo_mysql`) |
| Frontend | HTML-Templates, CSS, JavaScript ohne Framework |
| Schrift | Newsreader (selbst gehostet, Lizenz: OFL) |
| Tests | PHPUnit 11 |
| Werkzeuge | Composer, Docker Compose, GitHub Actions |

## Projektarchitektur

```
Browser  →  Apache (public/)  →  PHP-Seiten  →  src/  →  PDO  →  MariaDB
                                     │
                                     └──→  templates/  (HTML-Ausgabe)
```

- **`public/`** enthält die Seiten, die der Browser aufruft. Sie nehmen die Anfrage entgegen, prüfen Eingaben und leiten weiter.
- **`src/`** enthält die Logik: Anmeldung, Sitzungen, CSRF-Schutz, Validierung und die Datenbankzugriffe.
- **`templates/`** enthält das HTML. Die Seiten übergeben nur Daten, die Templates geben sie aus.
- Apache liefert ausschließlich `public/` aus. Code und Templates liegen außerhalb des Web-Roots.

## Projektstruktur

```
php-user-notes-app/
├── public/                  Seiten und statische Dateien
│   ├── index.php            leitet je nach Anmeldung weiter
│   ├── login.php, register.php, logout.php
│   ├── notes.php            Übersicht und neue Notiz
│   ├── note-edit.php        Notiz bearbeiten
│   ├── note-delete.php      Notiz löschen
│   └── assets/              css, js, fonts, img
├── src/
│   ├── Auth.php             Login, Logout, aktueller Benutzer
│   ├── Csrf.php             CSRF-Token
│   ├── Session.php, Flash.php
│   ├── Config.php, Database.php
│   ├── View.php, helpers.php
│   ├── bootstrap.php        gemeinsamer Start jeder Seite
│   ├── Http/Http.php        Weiterleitungen, Sicherheits-Header
│   ├── Repository/          UserRepository, NoteRepository (SQL)
│   └── Validation/          RegistrationValidator, NoteValidator
├── templates/               HTML-Templates
├── database/schema.sql      Datenbankschema
├── tests/                   PHPUnit-Tests
├── Dockerfile
├── docker-compose.yml
├── composer.json
└── phpunit.xml
```

## Installation mit Docker

### Voraussetzungen

- Docker mit Docker Compose
- Git

### Projekt klonen

```bash
git clone https://github.com/yvanzambou/php-user-notes-app.git
cd php-user-notes-app
```

### Konfiguration

Die Zugangsdaten stehen in einer `.env`-Datei, die nicht im Repository liegt. Als Vorlage dient `.env.example`:

```bash
cp .env.example .env
```

Unter Windows (PowerShell): `Copy-Item .env.example .env`

| Variable | Bedeutung |
|---|---|
| `DB_NAME` | Name der Datenbank |
| `DB_USER` | Datenbank-Benutzer der Anwendung |
| `DB_PASS` | Passwort dieses Benutzers |
| `DB_ROOT_PASSWORD` | Root-Passwort der Datenbank |

Die Passwörter in der `.env` sollten vor dem Start geändert werden.

### Starten

```bash
docker compose up --build
```

Der erste Start dauert länger, weil die Images geladen und gebaut werden und die Datenbank angelegt wird.
Danach genügt `docker compose up`.

### Dienste und Ports

| Dienst | Aufgabe | Adresse |
|---|---|---|
| `app` | Apache mit PHP | http://localhost:8080 |
| `db` | MariaDB | `127.0.0.1:3307` (nur lokal erreichbar, z. B. für DBeaver) |

### Logs ansehen

```bash
docker compose logs -f app
docker compose logs -f db
```

## Seiten

| Seite | Methode | Zweck |
|---|---|---|
| `/` | GET | leitet zur Notizübersicht oder zum Login weiter |
| `/register.php` | GET, POST | Konto erstellen |
| `/login.php` | GET, POST | Anmelden |
| `/logout.php` | POST | Abmelden |
| `/notes.php` | GET, POST | Notizen anzeigen und neue Notiz speichern (nur angemeldet) |
| `/note-edit.php?id=…` | GET, POST | Notiz bearbeiten (nur angemeldet, nur eigene) |
| `/note-delete.php` | POST | Notiz löschen (nur angemeldet, nur eigene) |

## Datenbank

Das Schema steht in `database/schema.sql` und wird beim ersten Start des Datenbank-Containers ausgeführt.

| Tabelle | Wichtige Spalten |
|---|---|
| `users` | `id`, `name`, `username` (eindeutig), `email` (eindeutig), `password_hash`, `created_at`, `updated_at` |
| `notes` | `id`, `user_id`, `content`, `created_at`, `updated_at` |

Jede Notiz gehört über `notes.user_id` zu einem Benutzer. Wird ein Benutzer gelöscht, werden seine Notizen mit gelöscht (`ON DELETE CASCADE`).

Die Datenbank in der Konsole öffnen (das Passwort steht in der `.env`):

```bash
docker compose exec db mariadb -u <DB_USER> -p <DB_NAME>
```

Die Daten liegen im Docker-Volume `db_data` und bleiben beim Stoppen der Container erhalten.

## Tests

```bash
docker compose exec app composer test
```

Die Tests prüfen die Validierung (E-Mail, Benutzername, Passwort, Notiz) und die Datenbankzugriffe, unter anderem, dass fremde Notizen weder geändert noch gelöscht werden können.
Die Datenbanktests laufen jeweils in einer Transaktion, die danach zurückgerollt wird. Die Daten in der Datenbank bleiben dadurch unverändert.

Bei jedem Push führt GitHub Actions die Tests mit einer eigenen MariaDB aus (`.github/workflows/ci.yml`).

## Sicherheit

- Passwörter werden mit `password_hash()` gespeichert und mit `password_verify()` geprüft
- Neue Session-ID nach dem Login (Schutz vor Session Fixation), Session-Cookie mit `HttpOnly` und `SameSite=Lax`
- Das Login braucht bei unbekanntem Benutzer gleich lang wie bei bekanntem (kein Hinweis, ob ein Konto existiert)
- SQL-Injection: ausschließlich Prepared Statements
- XSS: alle Ausgaben werden mit `htmlspecialchars` maskiert, zusätzlich eine Content-Security-Policy ohne Inline-Skripte
- CSRF: Token in allen Formularen; Abmelden und Löschen sind nur per POST möglich
- Notizen sind an die `user_id` gebunden. Fremde Notizen liefern „nicht gefunden“
- Eingabegrenzen: Name 2–100 Zeichen, Benutzername 3–30 Zeichen (Buchstaben, Ziffern, `.`, `_`, `-`), Passwort 8–72 Zeichen, Notiz höchstens 5000 Zeichen
- Zugangsdaten stehen nur in der `.env` und nicht im Repository
- Weitere Header: `X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`

Die Docker-Umgebung ist für die Entwicklung gedacht und läuft ohne HTTPS. Für den produktiven Einsatz sollte die App hinter HTTPS betrieben werden.

## Anwendung stoppen

```bash
docker compose down          # Container stoppen, Daten bleiben erhalten
docker compose up            # wieder starten
docker compose up --build    # nach Änderungen am Dockerfile oder an composer.json neu bauen
```

> **Achtung:** `docker compose down -v` löscht zusätzlich das Datenbank-Volume. Alle Benutzer und Notizen sind danach weg.

Änderungen an `public/`, `src/` und `templates/` sind sofort sichtbar, weil die Ordner in den Container eingebunden sind.

## Mögliche Erweiterungen

- Suche und Pagination in den Notizen
- Kategorien oder Tags
- Passwort ändern und Passwort zurücksetzen
- E-Mail-Bestätigung bei der Registrierung
- Begrenzung der Login-Versuche
- Markdown-Unterstützung in Notizen
- Bereitstellung im Internet mit HTTPS

## Hinweis

Dieses Projekt ist ein Lern- und Portfolio-Projekt.

## Autor

**Yvan Zambou**

[![GitHub](https://img.shields.io/badge/GitHub-yvanzambou-181717?logo=github&logoColor=white)](https://github.com/yvanzambou)
[![LinkedIn](https://img.shields.io/badge/LinkedIn-Yvan%20Zambou-0A66C2?logo=linkedin&logoColor=white)](https://linkedin.com/in/yvan-zambou-29aba9261)
