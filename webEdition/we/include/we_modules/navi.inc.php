<?php
/**
 * webEdition CMS
 *
 * $Rev: 12365 $
 * $Author: mokraemer $
 * $Date: 2016-06-28 17:51:22 +0200 (Tue, 28 Jun 2016) $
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
$we_tabs = new we_tabs();

$name = array();

//TODO: remove when implemented completely
$mods = we_base_moduleInfo::getAllModules();
we_base_moduleInfo::orderModuleArray($mods);
$mod = we_base_request::_(we_base_request::STRING, 'mod');
//END TODO

foreach($mods as $menuItem){
	if((!empty($menuItem['inModuleMenu'])) || (!empty($menuItem['inModuleWindow']))){
		if(we_base_moduleInfo::isActive($menuItem["name"])){ //	MODULE INSTALLED
			if(we_users_util::canEditModule($menuItem["name"])){
				$we_tabs->addTab(new we_tab(
					($menuItem['icon'] ? '<i class="fa fa-lg ' . $menuItem['icon'] . '"></i> ' : '') .
					$menuItem["text"]
					, ( $mod == $menuItem["name"]), "openModule('" . $menuItem["name"] . "');", array("id" => $menuItem["name"])));
			}
		}
	}
}
?>
<div id="main" ><?php echo $we_tabs->getHTML(); ?> </div>
