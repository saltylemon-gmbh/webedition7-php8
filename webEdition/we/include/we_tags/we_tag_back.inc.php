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
function we_parse_tag_back($attribs, $content){
	return '<?php printElement(' . we_tag_tagParser::printTag('back', $attribs) . ');?>' . $content . '<?php printElement(' . we_tag_tagParser::printTag('back', array('_type' => 'stop')) . ');?>';
}

function we_tag_back(array $attribs){
	switch(weTag_getAttribute('_type', $attribs, '', we_base_request::STRING)){
		default:
			$attribs = removeAttribs($attribs, array('_type'));
			if(isset($GLOBALS["_we_voting_list"])){
				return $GLOBALS["_we_voting_list"]->getBackLink($attribs);
			}
			return $GLOBALS["lv"]->getBackLink($attribs);

		case 'stop':
			if(isset($GLOBALS["_we_voting_list"])){
				return ($GLOBALS["_we_voting_list"]->hasPrevPage() ? '</a>' : '');
			}
			return ($GLOBALS["lv"]->hasPrevPage() && $GLOBALS["lv"]->close_a() ? '</a>' : '');
	}
}
