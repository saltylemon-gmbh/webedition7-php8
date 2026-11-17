<?php
// Modified 2026-11 by saltylemon GmbH for PHP 8 compatibility (webEdition 7.0.4 PHP-8-Fix 1.0.0), see CHANGES.md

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

/**
 * Document Definition base class
 */
#[\AllowDynamicProperties]
abstract class we_banner_base{ // FIXME: base on we_ModelBase to us registerFileLink()

	protected $db;
	public $persistents = array();
	protected $table = "";
	var $ClassName = __CLASS__;

	protected function __construct(){
		$this->db = new DB_WE();
	}

	public function load(){
		$tableInfo = $this->db->metadata($this->table);
		$this->db->query('SELECT * FROM ' . $this->db->escape($this->table) . ' WHERE ID=' . intval($this->ID));
		if($this->db->next_record()){
			foreach($tableInfo as $cur){
				$fieldName = $cur["name"];
				if(isset($this->persistents[$fieldName])){
					$foo = $this->db->f($fieldName);
					$this->{$fieldName} = $foo;
				}
			}
		}
	}

	public function save(){
		$sets = array();
		foreach(array_keys($this->persistents) as $val){
			if($val != 'ID'){
				$sets[$val] = $this->$val;
			}
		}
		if($this->ID == 0){
			$this->db->query('INSERT INTO ' . $this->db->escape($this->table) . ' SET ' . we_database_base::arraySetter($sets));
			# get ID #
			$this->ID = $this->db->getInsertId();
		} else {
			$this->db->query('UPDATE ' . $this->db->escape($this->table) . ' SET ' . we_database_base::arraySetter($sets) . ' WHERE ID=' . intval($this->ID));
		}
	}

	public function delete(){
		if(!$this->ID){
			return false;
		}
		$this->db->query('DELETE FROM ' . $this->db->escape($this->table) . ' WHERE ID=' . intval($this->ID));
		return true;
	}

}
