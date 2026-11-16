<?php

/**
 * webEdition CMS
 *
 * $Rev: 12196 $
 * $Author: mokraemer $
 * $Date: 2016-06-01 23:00:00 +0200 (Wed, 01 Jun 2016) $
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
function we_tag_ifNotVote(array $attribs){
	if(isset($GLOBALS['_we_voting_status'])){
		switch(weTag_getAttribute('type', $attribs, '', we_base_request::STRING)){
			case 'error':
				return ($GLOBALS['_we_voting_status'] == we_voting_voting::ERROR);
			case 'revote':
				return ($GLOBALS['_we_voting_status'] == we_voting_voting::ERROR_REVOTE);
			case 'active':
				return ($GLOBALS['_we_voting_status'] == we_voting_voting::ERROR_ACTIVE);
			case 'forbidden':
				return ($GLOBALS['_we_voting_status'] == we_voting_voting::ERROR_BLACKIP);
			default:
				return ($GLOBALS['_we_voting_status'] != weVoting::SUCCESS);
		}
	}
	return false;
}
