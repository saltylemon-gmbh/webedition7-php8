# webEdition 7.0.4 – PHP 8 kompatibel (Update-Fix)

Community-Fix für **webEdition CMS 7.0.4.0** (SVN 14222, 2017), mit dem webEdition 7 unter **PHP 8.3, 8.4 und 8.5** läuft. Er funktioniert weiterhin auch unter **PHP 7.4**.

Das Original 7.0.4.0 läuft unter PHP 8 nicht: 41 Dateien brechen schon beim Parsen ab, dazu kommen Laufzeitfehler bei jedem Request (`get_magic_quotes_gpc()`), im Editor, beim Speichern und beim Mailversand. Dieser Fix behebt das mit möglichst kleinen Änderungen, die das Verhalten nicht verändern. Für das Frontend ist das über einen Regressionstest nachgewiesen (siehe [Tests](#tests)).

> Das ist **kein offizielles Release** des webEdition e.V. Die aktuelle offizielle Version (webEdition 10.x) unterstützt PHP 8.3+ nativ. Dieser Fix ist für Installationen gedacht, die bewusst bei webEdition 7 bleiben.

## Status

| | |
|---|---|
| Basis | webEdition 7.0.4.0, [`webEdition_7040.tgz`](https://download.webedition.org/releases/webEdition_7040.tgz) von [download.webedition.org](https://download.webedition.org/releases/) (erster Commit = unverändertes Original, siehe [Herkunft prüfen](#herkunft-prüfen)) |
| PHP | 7.4, 8.3, 8.4, 8.5: Lint ohne Fehler, Warnungen oder Deprecations |
| Datenbank | MySQL 5.7/8.0, MariaDB 10.x/11.x (reserviertes Wort `Offset` behoben) |
| Fix-Version | `WE_PHP8_FIX_VERSION` = 1.0.0 (in `webEdition/we/include/fixOldPhp.inc.php`) |
| Lizenz | GPL v3, wie webEdition (siehe [Lizenz](#lizenz)) |

## Was geändert wurde

Kurzfassung. Alle Details stehen in [CHANGES.md](CHANGES.md), jede Änderung ist im Git-Verlauf nachvollziehbar.

- **Syntax (PHP 8.0):** `$str{0}` → `$str[0]`, verschachtelte Ternaries geklammert, `continue` in `switch`, Referenz auf `func_get_args()`
- **Laufzeit (PHP 8.0/8.1):** `get_magic_quotes_gpc()`, `each()`, `create_function()`, `count(null)` → TypeError, 10 inkompatible Methodensignaturen, `$errcontext` im Error-Handler, `@`-Unterdrückung, Resources → Objekte (XML-Parser, GD, cURL), `mysqli` wirft Exceptions, String-/Zahl-Vergleiche
- **Deprecations (PHP 8.1–8.5):** dynamische Properties, implizit nullable Parameter, `#[\ReturnTypeWillChange]`, `FILTER_SANITIZE_STRING`, `E_STRICT`, nicht-kanonische Casts, `"${var}"`, `case …;`, No-op-Funktionen (`xml_parser_free` u. a.)
- **Bugs im Original 7.0.4 (auch unter PHP 7):**
  - `include_path` falsch zusammengesetzt: **Kontaktformulare (Formmail) und Mailversand schlagen fehl** (HTTP 500)
  - CLI-Backup, -Restore und -Rebuild nicht lauffähig
  - Installation unter MariaDB ≥ 10.6 / MySQL 8 schlägt fehl (reserviertes Wort `Offset`), ebenso die Newsletter-Abfragen
  - nach einer Neuinstallation unvollständige Konfiguration: Verzeichnisse wurden mit Rechten `0000` angelegt
  - Error-Handler: Das Fallback-Logging schrieb Fehler nie ins Fehlerlog (Variable überschrieben)
  - 3 falsch ausgewertete verschachtelte Ternaries (CSV-Zeilenenden im Kunden-Export, Objektpfad im Import, `getFieldLink()` mit `only="content"`)
- **Neu:** `webEdition/updateDB.php` (nur für Admins) und `webEdition/cli/updateDB.php`. Sie führen nach einem manuellen Datei-Update die Datenbank-Migration aus.

Die Kompatibilitätsschicht liegt zentral in `webEdition/we/include/fixOldPhp.inc.php`: `each()`-Polyfill, `we_compat_count()` (`count()` mit PHP-7-Semantik), `we_compat_filter_string()` und `mysqli_report(OFF)`.

## Herkunft prüfen

Grundlage ist das offizielle Release des webEdition e.V.:

- Release-Verzeichnis: https://download.webedition.org/releases/
- Original-Archiv: https://download.webedition.org/releases/webEdition_7040.tgz
  SHA256 `9e5ddb834387e39360a150313282288653aabb069916f8bbac660c3e2eeeaa51` (Stand 2026-11-17)

Der erste Commit (`37fea23`) enthält dieses Archiv unverändert: alle 5.462 Dateien sind byte-identisch. Zusätzlich gibt es dort nur eine `.gitignore`. Fünf leere Verzeichnisse des Archivs fehlen, weil Git keine leeren Ordner speichert; webEdition benötigt sie nicht. So lässt sich jede Änderung gegenüber dem Original nachvollziehen:

```sh
mkdir orig && tar -xzf webEdition_7040.tgz -C orig
git diff --no-index --stat orig/webEdition webEdition   # bzw. vollständig: git diff 37fea23 HEAD
```

Das Komplettpaket dieses Fixes enthält alle Dateien des Originals außer `README.txt`, `INSTALL.txt` und `BUILD.txt`. Diese Texte sind veraltet (sie nennen webEdition 6.x und PHP 5.2) und werden durch diese README und [docs/UPDATE.md](docs/UPDATE.md) ersetzt.

## Installation / Update

Die Schritt-für-Schritt-Anleitung steht in [docs/UPDATE.md](docs/UPDATE.md). Kurz:

1. **Backup** von Dateien und Datenbank anlegen (webEdition-Backup und DB-Dump).
2. Inhalt des Pakets in den Webroot hochladen und dabei vorhandene Dateien überschreiben. Eure `webEdition/we/include/conf/*.inc.php` und die Website-Inhalte sind nicht im Paket enthalten und bleiben unangetastet.
3. Als Administrator anmelden, `https://<domain>/webEdition/updateDB.php` aufrufen und das Datenbank-Update ausführen.
4. *Extras → Rebuild → Alle Dokumente und Vorlagen*.
5. PHP-Version auf 8.3/8.4/8.5 umstellen und testen.

Alternativ (das ist der Weg, den der Testlauf verwendet): eine Neuinstallation mit `setup.php` und anschließend das Backup der alten Installation wiederherstellen.

## Tests

`test/` enthält eine Docker-Umgebung, die das Original unter PHP 7.4 (Referenz) mit dem Fix unter PHP 8.5 und PHP 7.4 vergleicht:

```sh
cd test
docker compose up -d --build
sh fulltest.sh /backup/<euer-webEdition-backup>.xml.gz   # Setup, Restore, Rebuild, Frontend-Vergleich
```

- `install.sh`: führt `setup.php` automatisiert aus
- `prepare.sh`: Installation, Backup-Restore (`cli/recoverBackup.php`) und Rebuild aller Dokumente. Die Mail-Konfiguration wird dabei entschärft.
- `compare.sh`: ruft jede veröffentlichte Seite auf Referenz und Fix ab und vergleicht das HTML
- `mailpit`: lokaler SMTP-Server für Formular-Tests, es werden keine Mails nach außen versendet

Ergebnis mit einer realen Website (ca. 270 Seiten, Objekte, Sammlungen, Kontaktformular): **alle Seiten sind identisch**, bis auf Sicherheitstoken, Cache-Hashes und Thumbnail-Zeitstempel. Getestet wurden außerdem Backend-Login, Editmode, Veröffentlichen, Template speichern inkl. Syntaxprüfung, Objekte und Klassen öffnen, Thumbnails, Backup erstellen/wiederherstellen (auch PHP 8.5 → 7.4), Formmail und Mailversand.

`tools/` enthält die Werkzeuge, mit denen die Änderungen erzeugt bzw. gefunden wurden. Sie arbeiten tokenbasiert, nicht mit Regex:

| Werkzeug | Zweck |
|---|---|
| `php8fix.php` | `{}`-Offsets, Casts, `${}`, `case;`, nullable Parameter |
| `php82fix.php` | `#[\AllowDynamicProperties]`, No-op-Funktionen |
| `count_compat.php` | `count()`/`sizeof()` → `we_compat_count()` |
| `continue2break.php` | `continue` in `switch` → `break` (aus Lint-Ausgabe) |
| `find_nested_ternary.php` | findet unklammerte verschachtelte Ternaries |
| `classload_check.php/.sh` | lädt alle Klassen, um Signatur-Fatals zu finden |
| `lint.sh` | `php -l` inkl. Compile-Time-Deprecations |

## Bekannte Grenzen

- Getestet wurde mit den Modulen und Funktionen einer realen Website (Dokumente, Vorlagen, Objekte, Sammlungen, Formmail, Backup). Module wie Shop, Newsletter, Kundenverwaltung und Workflow sind syntaktisch und beim Laden der Klassen geprüft, aber **nicht funktional getestet**.
- PHP 8 vergleicht `'' == 0` jetzt als `false`. Die riskanten Stellen sind geprüft, eine vollständige Garantie für alle ca. 500 losen Vergleiche mit `0` gibt es nicht.
- Die mitgelieferten Fremdbibliotheken (Zend Framework 1, PEAR, Less, scssphp) sind nur so weit angepasst, wie webEdition sie nutzt. Zend-Klassen mit `Serializable` erzeugen unter PHP 8.1+ eine Deprecation, wenn sie geladen werden. webEdition selbst lädt sie nicht.
- Eigene PHP-Codes in **euren Templates** sind nicht Teil dieses Fixes. Typisch sind undefinierte `$_GET`-/`$_POST`-Schlüssel (unter PHP 8 Warnung statt Notice) und `count()` auf Nicht-Arrays.

## Lizenz

webEdition CMS steht unter der **GNU General Public License v3** oder später ([`LICENSE`](LICENSE)). Für einzelne Bestandteile gelten eigene Lizenzen, die unverändert beiliegen:

| Bestandteil | Lizenz |
|---|---|
| webEdition CMS | GPL v3 oder später |
| webEdition SDK (`webEdition/lib`, soweit nicht Fremdbibliothek) | LGPL 3 |
| Fremdbibliotheken (Zend Framework 1, PEAR, Less, scssphp, Horde, PHPLIB, TinyMCE, YUI, CodeMirror, Font Awesome u. a.) | jeweils eigene Lizenz, siehe [`webEdition/licenses/`](webEdition/licenses/) und die Kopfzeilen der Dateien |

Die Änderungen dieses Fixes stehen unter derselben Lizenz wie die jeweils geänderte Datei. Jede geänderte Datei ist mit einem Hinweis gekennzeichnet (siehe [CHANGES.md](CHANGES.md#7-lizenz-und-änderungshinweise)). `LICENSE.txt` ist die unveränderte Datei aus dem Original-Paket.

„webEdition“ wird hier nur zur Bezeichnung der Software verwendet, für die dieser Fix gedacht ist. Das Projekt steht in keiner Verbindung zum webEdition e.V.

## Haftung

Ohne Gewähr, siehe GPL. Vor jedem Update bitte ein vollständiges Backup anlegen und zuerst auf einer Kopie testen.
