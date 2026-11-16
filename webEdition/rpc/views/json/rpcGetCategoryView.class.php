<?php

/**
 * webEdition CMS
 *
 * $Rev: 12184 $
 * $Author: lukasimhof $
 * $Date: 2016-05-31 17:36:34 +0200 (Tue, 31 May 2016) $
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
class rpcGetCategoryView extends we_rpc_view{

	function getResponse($response){
		return (json_encode($response->getData("elementsById")));
	}

}
