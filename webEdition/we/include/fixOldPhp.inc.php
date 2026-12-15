<?php
// Modified 2026-12 by saltylemon GmbH for PHP 8 compatibility (webEdition 7.0.4 PHP-8-Fix 1.0.1), see CHANGES.md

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
if(!defined('WE_PHP8_FIX_VERSION')){
	define('WE_PHP8_FIX_VERSION', '1.0.1'); //version of the community PHP 8 compatibility fix for webEdition 7.0.4.0
}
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

if(!function_exists('we_compat_count')){

	/**
	 * count() with PHP 7 semantics: PHP 8 throws a TypeError for non-countable values,
	 * PHP 7 returned 0 for null and 1 for any other non-countable value.
	 */
	function we_compat_count($value, $mode = COUNT_NORMAL){
		if(is_array($value) || $value instanceof Countable){
			return count($value, $mode);
		}
		return $value === null ? 0 : 1;
	}

}

if(!function_exists('we_compat_filter_string')){

	/**
	 * Replacement for filter_var($v, FILTER_SANITIZE_STRING [, FILTER_FLAG_NO_ENCODE_QUOTES]),
	 * the filter is deprecated since PHP 8.1. Same behaviour: strip tags, encode ' and " as &#39; / &#34;.
	 */
	function we_compat_filter_string($value, $encodeQuotes = true){
		if(PHP_VERSION_ID < 80100){
			return filter_var($value, constant('FILTER_SANITIZE_STRING'), ($encodeQuotes ? 0 : FILTER_FLAG_NO_ENCODE_QUOTES));
		}
		if(is_array($value) || (is_object($value) && !method_exists($value, '__toString'))){
			return false;
		}
		//the filter also treats "< tag" (whitespace after <) as a tag, strip_tags() does not
		$value = strip_tags(preg_replace('/<\s+/', '<', (string) $value));
		return $encodeQuotes ? str_replace(array("'", '"'), array('&#39;', '&#34;'), $value) : $value;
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