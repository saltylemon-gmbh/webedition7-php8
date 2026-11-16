<?php

/**
 * webEdition CMS
 *
 * $Rev: 10554 $
 * $Author: mokraemer $
 * $Date: 2015-10-07 23:06:16 +0200 (Wed, 07 Oct 2015) $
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
function we_tag_navigationEntries(){
	if(isset($GLOBALS['weNavigationItemArray']) && is_array($GLOBALS['weNavigationItemArray'])){
		$element = end($GLOBALS['weNavigationItemArray']);
		$code = '';
		if($element->items){
			reset($element->items)->setLevel();
		}
		foreach($element->items as $item){
			$code .= $item->writeItem($GLOBALS['weNavigationObject'], $GLOBALS['weNavigationDepth']);
		}

		return $code;
	}
}
