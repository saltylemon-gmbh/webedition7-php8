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
//magic quotes were removed in PHP 5.4, get_magic_quotes_gpc() was removed in PHP 8.0
if(PHP_VERSION_ID < 50400 && function_exists('get_magic_quotes_gpc') && get_magic_quotes_gpc()){
	$process = array(&$_GET, &$_POST, &$_COOKIE, &$_REQUEST);
	foreach($process as $key => $val){
		foreach($val as $k => $v){
			unset($process[$key][$k]);
			if(is_array($v)){
				$process[$key][stripslashes($k)] = $v;
				$process[] = &$process[$key][stripslashes($k)];
			} else {
				$process[$key][stripslashes($k)] = stripslashes($v);
			}
		}
	}
	unset($process);
}

/* PHP 8 compatibility layer (webEdition 7 PHP 8 fix) */
if(!function_exists('each')){

	/**
	 * Polyfill for each(), removed in PHP 8.0. Same semantics incl. advancing the internal array pointer.
	 */
	function each(&$array){
		if(!is_array($array) && !is_object($array)){
			return false;
		}
		$key = key($array);
		if($key === null){
			return false;
		}
		$value = current($array);
		next($array);
		return array(1 => $value, 'value' => $value, 0 => $key, 'key' => $key);
	}

}

//PHP 8.1 changed the default to throw mysqli_sql_exception on errors - webEdition expects the old error handling
if(function_exists('mysqli_report')){
	mysqli_report(MYSQLI_REPORT_OFF);
}

//FIMXE: remove with end of php support 5.4
if(!function_exists('boolval')){

	function boolval($val){
		return $val ? true : false;
	}

}

//FIXME: for php 5.3
if(!defined('JSON_UNESCAPED_UNICODE')){
	define('JSON_UNESCAPED_UNICODE', 0);
}