<?php
// Modified 2026-11 by saltylemon GmbH for PHP 8 compatibility (webEdition 7.0.4 PHP-8-Fix 1.0.0), see CHANGES.md

/**
 * webEdition CMS
 *
 * $Rev: 8252 $
 * $Author: mokraemer $
 * $Date: 2014-09-17 13:23:23 +0200 (Wed, 17 Sep 2014) $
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
class validationService{

	var $id;
	var $art;	//  custom | default
	var $category; //  xhtml | link | css | accessibility
	var $name;
	var $host;
	var $path;
	var $method;
	var $varname;
	var $checkvia;
	var $additionalVars;
	var $ctype;
	var $fileEndings;
	var $active;

	public function __construct($id = 0, $art = "", $category = "", $name = "", $host = "", $path = "", $method = "", $varname = "", $checkvia = "", $ctype = "", $additionalVars = "", $fileEndings = "", $active = true){

		$this->id = $id;	//  id to edit this service

		$this->art = $art;
		$this->category = $category;

		$this->name = $name;
		$this->host = $host;
		$this->path = $path;
		$this->method = $method;
		$this->varname = $varname;
		$this->checkvia = $checkvia;
		$this->ctype = $ctype;
		$this->additionalVars = $additionalVars;

		$this->fileEndings = $fileEndings;

		$this->active = $active;
	}

	function getName(){
		return $this->art . '_' . $this->id;
	}

}
