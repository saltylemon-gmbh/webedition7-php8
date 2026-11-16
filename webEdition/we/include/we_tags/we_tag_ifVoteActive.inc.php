<?php

/**
 * webEdition CMS
 *
 * $Rev: 9000 $
 * $Author: mokraemer $
 * $Date: 2015-01-15 16:45:17 +0100 (Thu, 15 Jan 2015) $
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
function we_tag_ifVoteActive(){
	return isset($GLOBALS['_we_voting']) && is_object($GLOBALS['_we_voting']) && $GLOBALS['_we_voting']->Active;
}
