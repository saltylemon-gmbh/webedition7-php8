<?php
/**
 * webEdition CMS
 *
 * $Rev: 11901 $
 * $Author: mokraemer $
 * $Date: 2016-04-12 22:59:36 +0200 (Tue, 12 Apr 2016) $
 *
 * This source is part of webEdition CMS. webEdition CMS is
 * free software; you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation; either version 3 of the License, or
 * any later version.
 *
 * The GNU General Public License can be found at
 * http://www.gnu.org/copyleft/gpl.html.
 * A copy is found in the textfile
 * webEdition/licenses/webEditionCMS/License.txt
 *
 * @category   webEdition
 * @package none
 * @license    http://www.gnu.org/copyleft/gpl.html  GPL
 */
// Database wrapper class of webEdition
if(!defined('DB_CONNECT')){
	define('DB_CONNECT', 'undefined in we_conf');
}
switch(DB_CONNECT){
	case 'connect':
	case 'pconnect':
		if(function_exists('mysql_connect')){
			require_once ($_SERVER['DOCUMENT_ROOT'] . '/webEdition/we/include/we_classes/database/we_database_mysql.class.php');
			break;
		}
	case 'mysqli_connect':
	case 'mysqli_pconnect':
		require_once ($_SERVER['DOCUMENT_ROOT'] . '/webEdition/we/include/we_classes/database/we_database_mysqli.class.php');
		break;
	default:
		echo 'unknown DB connection type "' . DB_CONNECT . "\"\n";
		die('unknown DB connection type');
}