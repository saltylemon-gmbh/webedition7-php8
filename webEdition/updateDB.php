<?php
// Added 2026-11 by saltylemon GmbH (webEdition 7.0.4 PHP-8-Fix 1.0.0), see CHANGES.md
/**
 * webEdition CMS - database update after a manual file update (webEdition 7.0.4 PHP 8 fix)
 *
 * After the webEdition files have been replaced by hand (FTP), the database still has the
 * schema of the old version. webEdition only runs its updater from the LiveUpdate or after
 * restoring a backup. This page runs the same updater (we_updater::doUpdate(true)):
 * it applies the table definitions of webEdition/liveUpdate/sqldumps and the data migrations.
 *
 * Access: only for a logged in webEdition administrator. Open
 *   https://<domain>/webEdition/updateDB.php
 * in the browser after logging in to webEdition. The update only runs after confirmation.
 * CLI alternative: php webEdition/cli/updateDB.php
 *
 * This source is part of webEdition CMS. webEdition CMS is
 * free software; you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation; either version 3 of the License, or
 * any later version.
 *
 * @license    http://www.gnu.org/copyleft/gpl.html  GPL
 */
require_once($_SERVER['DOCUMENT_ROOT'] . '/webEdition/we/include/we.inc.php');

we_html_tools::protect(array('ADMINISTRATOR'));

$run = (we_base_request::_(we_base_request::STRING, 'run', '') === 'yes') && (we_base_request::_(we_base_request::STRING, 'token', '') === session_id());

echo we_html_tools::getHtmlTop('webEdition database update') . '</head><body style="font-family:sans-serif;margin:2em;">';
echo '<h1>webEdition ' . WE_VERSION . ' (SVN ' . WE_SVNREV . ') - Datenbank-Update</h1>' .
	'<p>PHP ' . PHP_VERSION . ', Datenbank: ' . htmlspecialchars(strip_tags($GLOBALS['DB_WE']->getInfo(false))) . '</p>';

if(!$run){
	echo '<p>Diese Seite führt den webEdition-Updater aus (Tabellenstruktur und Daten-Migrationen),
	wie es sonst das LiveUpdate bzw. die Backup-Wiederherstellung tut.<br/>
	<strong>Bitte vorher ein Backup der Datenbank erstellen.</strong></p>
	<form method="post"><input type="hidden" name="run" value="yes"/><input type="hidden" name="token" value="' . htmlspecialchars(session_id()) . '"/>
	<button type="submit">Datenbank-Update jetzt ausführen</button></form>';
} else {
	@set_time_limit(0);
	ob_start();
	we_updater::doUpdate(true);
	$out = ob_get_clean();
	echo '<p style="color:green"><strong>Datenbank-Update ausgeführt.</strong> Details stehen im webEdition-Fehlerlog (Typ "Notice": "time for updates", ggf. "Errors while updating tables").</p>' .
	($out ? '<pre>' . htmlspecialchars($out) . '</pre>' : '') .
	'<p>Danach in webEdition: <em>Extras &gt; Rebuild &gt; Alle Dokumente und Vorlagen</em> ausführen.</p>';
}
echo '</body></html>';
