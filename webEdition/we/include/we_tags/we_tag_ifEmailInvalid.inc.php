<?php

/**
 * webEdition CMS
 *
 * $Rev: 7705 $
 * $Author: mokraemer $
 * $Date: 2014-06-10 21:46:56 +0200 (Tue, 10 Jun 2014) $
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
function we_tag_ifEmailInvalid(){
	if(isset($GLOBALS['WE_REMOVENEWSLETTER_STATUS'])){
		return ($GLOBALS['WE_REMOVENEWSLETTER_STATUS'] == we_newsletter_base::STATUS_EMAIL_INVALID);
	} else if(isset($GLOBALS['WE_WRITENEWSLETTER_STATUS'])){
		return ($GLOBALS['WE_WRITENEWSLETTER_STATUS'] == we_newsletter_base::STATUS_EMAIL_INVALID);
	} else {
		return false;
	}
}
