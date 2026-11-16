<?php

/**
 * webEdition CMS
 *
 * $Rev: 12239 $
 * $Author: mokraemer $
 * $Date: 2016-06-10 21:16:01 +0200 (Fri, 10 Jun 2016) $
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
class rpcGetNaviItemsCmd extends we_rpc_cmd{

	function execute(){
		$resp = new we_rpc_response();
		$navi = new we_navigation_navigation(we_base_request::_(we_base_request::INT, 'nid', 0));
		$items = $navi->getChilds();
		$data = array();

		foreach($items as $item){
			$data[] = $item['id'] . ':' . $item['text'];
		}
		$resp->setData('data', implode(',', $data));
		return $resp;
	}

}
