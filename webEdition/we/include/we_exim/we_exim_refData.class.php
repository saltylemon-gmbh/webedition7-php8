<?php
// Modified 2026-11 by saltylemon GmbH for PHP 8 compatibility (webEdition 7.0.4 PHP-8-Fix 1.0.0), see CHANGES.md

/**
 * webEdition CMS
 *
 * $Rev: 10846 $
 * $Author: mokraemer $
 * $Date: 2015-12-01 01:50:33 +0100 (Tue, 01 Dec 2015) $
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
#[\AllowDynamicProperties]
class we_exim_refData{
	var $ID;
	var $ParentID;
	var $TemplateID;
	var $Table;
	var $Path;
	var $ContentType;
	var $DocType;
	var $Category;
	var $OldID;
	var $OldParentID;
	var $OldPath;
	var $OldTemplatePath;
	public $OldDocTypeName;
	var $Examined = 0;
	var $elements = 0;
	private $slots = array('ID', 'ParentID', 'Path', 'Table', 'ContentType', 'TemplateID', 'DocType', 'Category');

	function init($object, $extra = array()){
		foreach($this->slots as $slot){
			if(isset($object->$slot)){
				$this->$slot = $object->$slot;
			}
		}
		foreach($extra as $ek => $ev){
			$this->$ek = $ev;
		}
	}

	function match($param){
		foreach($param as $k => $v){
			if($k != 'level' && $this->$k != $v){
				return false;
			}
		}
		return true;
	}

	public function __sleep(){
		$tmp = get_object_vars($this);
		unset($tmp['elements']);
		return array_keys($tmp);
	}
/*
	public function __debugInfo(){
		$ret = array();
		foreach($this->slots as $slot){
			$ret[$slot] = $this->$slot;
		}
		return $ret;
	}
*/
}
