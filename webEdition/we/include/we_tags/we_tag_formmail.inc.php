<?php

/**
 * webEdition CMS
 *
 * $Rev: 10365 $
 * $Author: mokraemer $
 * $Date: 2015-08-27 20:35:33 +0200 (Thu, 27 Aug 2015) $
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
function we_tag_formmail(){
	if(!$GLOBALS['WE_MAIN_DOC']->InWebEdition){
		include_once(WEBEDITION_PATH . 'we_formmail.php');
	}
	return '';
}
