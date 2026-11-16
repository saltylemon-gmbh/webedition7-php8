# Update-Anleitung: webEdition 7.0.x → 7.0.4.0 PHP-8-Fix

Diese Anleitung gilt für bestehende webEdition-7-Installationen (7.0.3.x oder 7.0.4.0). Ziel ist PHP 8.3, 8.4 oder 8.5.

Es gibt zwei Wege. **Weg A** ist die schnellste Variante, **Weg B** die sicherste: Die alte Seite läuft dabei unverändert weiter, bis die neue fertig getestet ist.

## Voraussetzungen

- PHP 7.4 oder 8.3–8.5 mit den Erweiterungen `mysqli`, `gd`, `mbstring`, `iconv`, `xml`, `zip`, `curl`, `exif` (`intl` empfohlen)
- MySQL ≥ 5.7 bzw. MariaDB ≥ 10.2 (MySQL 8 und MariaDB 10.6+ sind unterstützt)
- `max_input_vars` ≥ 2000, `memory_limit` ≥ 256M
- FTP- oder SSH-Zugang, Zugriff auf die PHP-Einstellungen beim Hoster

## Vorbereitung (beide Wege)

1. **webEdition-Backup** im Backend anlegen (*Datei → Backup → Backup erstellen*, alle Optionen). Die Datei herunterladen.
2. Zusätzlich einen **Datenbank-Dump** (phpMyAdmin oder `mysqldump`) und eine **Kopie aller Dateien** per FTP sichern.
3. Die eigenen Templates auf PHP-Code prüfen (siehe [Templates](#eigene-templates-prüfen)).

## Weg A: Dateien austauschen (in place)

1. Das Paket `webEdition_7.0.4.0_php8-fix-<version>.zip` entpacken.
2. Den Ordner `webEdition/` per FTP in den Webroot hochladen und **vorhandene Dateien überschreiben**. Bitte nicht vorher löschen.
   - Unangetastet bleiben dabei: `webEdition/we/include/conf/*.inc.php` (eure Konfiguration), `webEdition/site/`, `webEdition/we/templates/`, `webEdition/we_backup/`, `webEdition/we/versions/` sowie alle Website-Dateien außerhalb von `webEdition/`.
   - `setup.php` **nicht** hochladen. Sie wird nur für Neuinstallationen gebraucht.
3. Noch unter der alten PHP-Version im webEdition-Backend als **Administrator** anmelden.
4. `https://<eure-domain>/webEdition/updateDB.php` aufrufen und **„Datenbank-Update jetzt ausführen“** klicken. Alternativ per SSH: `php webEdition/cli/updateDB.php` (vorher `cli/cliConfig.php` anlegen, siehe `cli/README.txt`).
5. *Extras → Rebuild → Alle Dokumente und Vorlagen* ausführen.
6. Die Website und das Kontaktformular kurz testen.
7. Beim Hoster die **PHP-Version auf 8.3/8.4/8.5 umstellen**.
8. Erneut testen: Frontend, Backend-Login, ein Dokument bearbeiten und veröffentlichen, Kontaktformular abschicken. Im Fehlerfall *Extras → Fehlerlog* prüfen.

Die Schritte 1 bis 6 sind auch unter PHP 7.4 lauffähig. So lassen sich Code-Update und PHP-Wechsel getrennt durchführen und Fehler eindeutig zuordnen.

## Weg B: Neuinstallation + Backup wiederherstellen (empfohlen)

Diesen Ablauf deckt die automatische Testumgebung (`test/prepare.sh`) vollständig ab.

1. Eine neue (Sub-)Domain oder einen neuen Webspace mit **PHP 8.x** und eine **neue, leere Datenbank** anlegen.
2. Den Paketinhalt (`setup.php` + `webEdition/`) in den Webroot hochladen.
3. `https://<neue-domain>/setup.php` aufrufen und die Installation durchlaufen (Datenbankzugang, Sprache Deutsch, Kollation `utf8_unicode_ci`). Danach `setup.php` über den letzten Schritt löschen lassen.
4. Mit `admin`/`admin` anmelden und unter *Datei → Backup → Backup wiederherstellen* das Backup der alten Installation einspielen (alle Optionen inkl. Binärdateien).
   - Bei großen Backups (mehrere hundert MB) entweder per SSH mit `php webEdition/cli/recoverBackup.php --all <datei>` einspielen oder die Datei vorher per FTP nach `webEdition/we_backup/data/` hochladen.
5. Neu anmelden, jetzt mit den Benutzern aus dem Backup. *Extras → Rebuild → Alle Dokumente und Vorlagen* ausführen.
6. Die Mail-Einstellungen unter *Extras → Einstellungen → E-Mail* prüfen. Sie kommen aus dem Backup.
7. Auf der neuen Domain ausgiebig testen. Danach die Live-Domain auf den neuen Webspace umstellen.

## Eigene Templates prüfen

PHP-Code in euren Templates gehört nicht zu diesem Fix. Unter PHP 8 werden einige frühere *Notices* zu *Warnings*, manches bricht sogar ab. Die typischen Stellen:

| Muster | PHP 8 | Korrektur |
|---|---|---|
| `$_GET['x'] != ""` ohne `isset` | Warning „Undefined array key“ | `($_GET['x'] ?? '') != ""` |
| `count($var)` mit `$var` = `null`/String | **TypeError (Abbruch)** | `count((array) $var)` oder `is_countable()` |
| `$GLOBALS['we_doc']->elements['feld']['dat']` | Warning, falls das Feld fehlt | `$GLOBALS['we_doc']->getElement('feld')` |
| `function foo(){…}` in einem mehrfach eingebundenen Template | Fatal „Cannot redeclare“ (wie bisher) | `if(!function_exists('foo'))` |
| `$x == 0` mit `$x = ''` | ergibt jetzt `false` | explizit `$x === '' \|\| $x == 0` |
| `each()`, `create_function()`, `split()`, `ereg()`, `mysql_*` | **entfernt** | `foreach`, Closures, `explode`/`preg_*`, DB-Klasse von webEdition |

Prüfen lässt sich das am einfachsten in einer Kopie (Weg B) mit aktiviertem Fehlerlog: *Extras → Einstellungen → Fehlerbehandlung → Warnungen protokollieren*.

## Zurück (Rollback)

- Weg A: Die gesicherten Dateien zurückspielen, den DB-Dump einspielen und die PHP-Version zurückstellen.
- Weg B: Die Live-Domain zeigt bis zur Umstellung weiter auf die alte Installation. Ein Rollback ist nicht nötig.
