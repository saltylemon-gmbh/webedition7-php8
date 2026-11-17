#!/usr/bin/php
<?php
// Added 2026-11 by saltylemon GmbH (webEdition 7.0.4 PHP-8-Fix 1.0.0), see CHANGES.md
/**
 * webEdition CMS - database update after a manual file update (CLI)
 * Runs we_updater::doUpdate(true) like the LiveUpdate / backup restore does.
 * Usage: php updateDB.php      (needs cli/cliConfig.php, see README.txt)
 *
 * @license    http://www.gnu.org/copyleft/gpl.html  GPL
 */
require_once('cliConfig.php');
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once ($_SERVER['DOCUMENT_ROOT'] . '/webEdition/we/include/we_error_handler.inc.php');
we_error_handler(false);

$_SESSION['perms'] = array('ADMINISTRATOR' => true);
$_SESSION['user']['Username'] = 1;
if(!isset($_SERVER['SERVER_NAME'])){
	$_SERVER['SERVER_NAME'] = $SERVER_NAME;
}
require_once($_SERVER['DOCUMENT_ROOT'] . '/webEdition/we/include/we.inc.php');

print 'webEdition ' . WE_VERSION . ' (SVN ' . WE_SVNREV . ') on PHP ' . PHP_VERSION . "\nRunning database update...\n";
we_updater::doUpdate(true);
print "done. See the webEdition error log (\"time for updates\") for details.\n";
