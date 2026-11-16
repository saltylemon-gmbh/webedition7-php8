<?php

/**
 * webEdition CMS
 *
 * $Rev: 12258 $
 * $Author: lukasimhof $
 * $Date: 2016-06-17 10:41:51 +0200 (Fri, 17 Jun 2016) $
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
class rpcChangeDocTypeView extends we_rpc_view{

	function getResponse($response){
		return json_encode(array('elems' => $response->getData("elements")));
	}

}
