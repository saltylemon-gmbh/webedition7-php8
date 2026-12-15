# Änderungen gegenüber webEdition 7.0.4.0 (SVN 14222)

Fix-Version 1.0.1. Insgesamt sind 730 Dateien geändert und 2 neu. Der größte Teil sind mechanische, verhaltensneutrale Änderungen, die mit den Werkzeugen in `tools/` erzeugt wurden.

## Versionen

- **1.0.1** (2026-12-15): Der Dialog „Grafik einfügen/ändern“ im WYSIWYG-Editor blieb unter PHP 8 weiß, wenn Breite und Höhe leer waren (`TypeError` bei der Berechnung des Seitenverhältnisses). Geändert: `we_dialog_image.class.php`.
- **1.0.0** (2026-11): Erste Version.

## 1. Syntax (Parse-/Compile-Fehler ab PHP 8.0)

| Problem | Änderung | Umfang |
|---|---|---|
| String-/Array-Zugriff mit `{}` (`$s{0}`) | `$s[0]` | 155 Stellen, 41 Dateien brachen ab |
| Verschachtelte Ternaries ohne Klammern | Klammern gesetzt. Wo PHP 7 links-assoziativ etwas anderes ergab, siehe Abschnitt 5 | 15 Stellen |
| `$x = &func_get_args()` (Archive_Tar) | Referenz entfernt | 1 |
| `parent::` in einer Klasse ohne Elternklasse (`we_util_Sys_Php`) | `extends we_util_Sys` ergänzt (wie bei den Schwesterklassen) | 1 |
| `continue` innerhalb von `switch` | durch gleichwertiges `break` ersetzt (Verhalten wie bisher) | 50 |
| Optionaler Parameter vor Pflichtparameter | Default entfernt (war schon bisher faktisch Pflicht) | 4 |

## 2. Laufzeitfehler ab PHP 8.0/8.1

| Problem | Datei | Änderung |
|---|---|---|
| `get_magic_quotes_gpc()` entfernt → Fatal bei **jedem Request** | `we/include/fixOldPhp.inc.php` | Block nur noch für PHP < 5.4 |
| `each()` entfernt (23 Aufrufe, u. a. im Core `we_root`) | `fixOldPhp.inc.php` | Polyfill mit identischer Semantik |
| `create_function()` entfernt (Syntaxprüfung beim Speichern von Templates) | `we_template.class.php` | Kompilieren als nie ausgeführte Closure (`eval`) mit `ParseError`-Behandlung |
| `count()`/`sizeof()` auf `null`/Skalar → `TypeError` (u. a. Editmode leer) | 564 Aufrufe im webEdition-Code | `we_compat_count()` mit PHP-7-Semantik (`null` → 0, Skalar → 1) |
| 10 inkompatible Methodensignaturen → Fatal beim Laden der Klasse | u. a. `we_webEditionDocument::insertAtIndex`, `we_collection::registerMediaLinks`, `we_backup_tableItem::load`, `we_fileupload_resp_import`, `we_core_Translate`, `Image_Transform_Driver_GD`, `Zend_Rest_Route`, toolfactory | Signaturen kompatibel gemacht, Verhalten bei bisherigen Aufrufen unverändert |
| Error-Handler mit Pflichtparameter `$errcontext` (PHP 8 übergibt nur 4) | `we_error_handler.inc.php`, Zend, liveUpdate | Parameter optional |
| `@`-Unterdrückung: `error_reporting()` ist unter `@` nicht mehr 0 | `we_error_handler.inc.php` | `!(error_reporting() & $type)` |
| Fallback-Logging im Error-Handler überschrieb die SQL-Variable `$query` | `we_error_handler.inc.php` | Variable umbenannt (Bug im Original) |
| `mysqli` wirft ab PHP 8.1 standardmäßig Exceptions | `fixOldPhp.inc.php` (wird von `we_defines`/`we_global` zuerst geladen) | `mysqli_report(MYSQLI_REPORT_OFF)` |
| XML-Parser, GD-Bilder und cURL-Handles sind Objekte statt Resources | `XML_Parser`, `Image_Transform_Driver_GD`, Zend Curl | `is_resource() \|\| is_object()` |
| Undefinierte Konstanten sind ein `Error` (Setup) | `setup.php` | Defaults und vorhandene Konfiguration werden vorher geladen |
| `'' != 0` ist jetzt `true` → leeres `SMTP_ENCRYPTION` brach den SMTP-Versand ab | `we_helpers_mail.class.php` | `!empty(SMTP_ENCRYPTION)` |
| `md5(null)`, `list()` mit fehlendem Index | `we_base_model`, Getopt, Autoloader | `(string)`-Cast bzw. `+ array(1 => null)` |
| `'' * ''` (leere Breite/Höhe) → `TypeError`, der Dialog „Grafik einfügen/ändern“ im Editor blieb weiß | `we_dialog_image.class.php` | `floatval()` in `getRatio()` |
| `'…' + '…'` als String-Verkettung (Less) → `TypeError` | `Less/Tree/*.php` | `.` |

## 3. Deprecations PHP 8.1–8.5 (Logs sauber halten, PHP 9 vorbereiten)

- `#[\AllowDynamicProperties]` an den 487 Wurzelklassen. Das Attribut wird vererbt, Verhalten wie unter PHP 7.
- Implizit nullable Parameter `Foo $x = null` → `?Foo $x = null` (196)
- `#[\ReturnTypeWillChange]` bei Implementierungen interner Interfaces (`ArrayAccess`, `Iterator`, `Countable`, …) (137)
- Nicht-kanonische Casts `(boolean)`/`(integer)`/`(double)` (65), `"${var}"` (14), `case …;` (6)
- `FILTER_SANITIZE_STRING` → `we_compat_filter_string()` (identische Ausgabe, auch bei `< tag`)
- `E_STRICT` (8.4) → Wert 2048
- `xml_parser_free()`, `curl_close()`, `imagedestroy()`, `finfo_close()` (8.5, seit 8.0 wirkungslos) → nur noch unter PHP < 8

## 4. Fehler im Original 7.0.4 (auch unter PHP 7)

- **`include_path` mit `/` statt `PATH_SEPARATOR`** (`we_autoload.inc.php`): Der Zend-Autoloader wird nicht gefunden. **Kontaktformulare (Formmail) und Mailversand schlagen fehl** (HTTP 500 unter PHP 7.4).
- **CLI** (`cli/recoverBackup.php`, `rebuild.php`, `makeBackup.php`): `getScriptName()` wurde vor `we_global` aufgerufen, dadurch Fatal Error. `SERVER_NAME` fehlt auf der CLI.
- **MariaDB ≥ 10.6 / MySQL 8:** `Offset` ist ein reserviertes Wort. Die Installation (`tblNewsletter`) und die Newsletter-Queries schlugen fehl.
- **Error-Handler** (`we_error_handler.inc.php`): Im Fallback-Logging (ohne webEdition-Datenbankobjekt) überschrieb der Funktionsname `mysqli_query` die Variable `$query` mit dem SQL-Text. Statt des INSERT wurde der Funktionsname als SQL ausgeführt, der Fehler landete also nie im Fehlerlog.
- Nach einer Neuinstallation fehlen in `we_conf_global.inc.php` die meisten Werte, bis sich jemand zum ersten Mal im Backend anmeldet. PHP 7 machte daraus stillschweigend Strings (z. B. wurden Verzeichnisse mit Modus `0000` angelegt, weil `intval('WE_NEW_FOLDER_MOD')` 0 ergab), PHP 8 bricht mit einem `Error` ab. `setup.php` vervollständigt die Konfiguration jetzt am Ende der Installation (`we_base_preferences::check_global_config()`).

## 5. Bewusste Verhaltensänderungen

PHP 7 wertete verschachtelte Ternaries links-assoziativ aus. An diesen Stellen lieferte das nachweislich ein falsches Ergebnis. Sie verhalten sich jetzt wie offensichtlich gemeint:

- `we_customer_EIWizard`: Bei der CSV-Zeilenende-Erkennung kam nie `windows` heraus (immer `mac`).
- `we_import_wizard`: Der vorbelegte Objektpfad wurde durch `$first` ersetzt.
- `we_document::getFieldLink()` mit `only="content"`: liefert jetzt den Linkinhalt.

## 6. Neu

- `webEdition/updateDB.php`: führt `we_updater::doUpdate(true)` aus (nur für Administratoren, mit Bestätigung und Token)
- `webEdition/cli/updateDB.php`: dasselbe für die Kommandozeile
- `WE_PHP8_FIX_VERSION`
- `test/`, `tools/`: Testumgebung und Werkzeuge (nicht Teil des Upload-Pakets)

## 7. Lizenz und Änderungshinweise

Geändert im November 2026 von der saltylemon GmbH. Jede geänderte PHP-Datei trägt direkt nach `<?php` den Hinweis

```php
// Modified 2026-11 by saltylemon GmbH for PHP 8 compatibility (webEdition 7.0.4 PHP-8-Fix 1.0.0), see CHANGES.md
```

Neue Dateien tragen `// Added 2026-11 …`. Die einzige geänderte Nicht-PHP-Datei, `webEdition/liveUpdate/sqldumps/tblNewsletter.sql`, hat keinen Hinweis in der Datei, weil webEdition Kommentare in diesen Dateien als Trennzeichen zwischen Abfragen auswertet. Die Änderung dort ist das Quoting von `Offset` (Abschnitt 4).

Copyright- und Lizenzhinweise des Originals und der Fremdbibliotheken sind unverändert. Die Änderungen stehen unter derselben Lizenz wie die jeweilige Datei:

- webEdition CMS: GPL v3 oder später (`LICENSE`, `webEdition/licenses/webEditionCMS/`)
- webEdition SDK (`webEdition/lib`, soweit nicht Fremdbibliothek): LGPL 3
- Fremdbibliotheken, u. a. Zend Framework 1 (BSD), Less (Apache 2.0), scssphp (MIT), Horde und PHPLIB (LGPL), PEAR (BSD/PHP License): siehe `webEdition/licenses/` und die Kopfzeilen der Dateien
