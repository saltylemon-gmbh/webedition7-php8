<?php

/**
 * webEdition CMS
 *
 * $Rev: 8797 $
 * $Author: andreaswitt $
 * $Date: 2014-12-21 13:34:18 +0100 (Sun, 21 Dec 2014) $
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
 * @package    webEdition_base
 * @license    http://www.gnu.org/copyleft/gpl.html  GPL
 */
function we_tag_ifNotHtmlMail(){
	if(isset($GLOBALS['WE_HTMLMAIL'])){
		return !((bool) $GLOBALS['WE_HTMLMAIL']);
	}

	if(isset($GLOBALS['we_editmode'])){
		return ($GLOBALS['we_editmode'] ? //editmode always HTML Mode
						false :
						($GLOBALS['we_doc']->InWebEdition ? (bool) $GLOBALS['we_doc']->getEditorPersistent('newsletterFormat') : false) //newsletterFormat: html=false, text=true
				);
	}
	return false;
}
