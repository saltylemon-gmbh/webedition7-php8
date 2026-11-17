<?php
// Modified 2026-11 by saltylemon GmbH for PHP 8 compatibility (webEdition 7.0.4 PHP-8-Fix 1.0.0), see CHANGES.md
/**
 * webEdition CMS
 *
 * $Rev: 12368 $
 * $Author: mokraemer $
 * $Date: 2016-06-28 21:19:14 +0200 (Tue, 28 Jun 2016) $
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

$menuItems = we_tool_lookup::getAllTools(true, false);
$tool = we_base_request::_(we_base_request::STRING, 'tool');

foreach($menuItems as $menuItem){
	switch($menuItem["name"]){
		case "weSearch":
			break;
		case 'toolfactory':
			$text = $menuItem["text"];
			break;
	}
	if(permissionhandler::hasPerm($menuItem['startpermission'])){
		$we_tabs->addTab(new we_tab($menuItem["text"], ($tool == $menuItem["name"]), "openTool('" . $menuItem["name"] . "');", array("id" => $menuItem["name"])));
	}
}

echo we_tabs::getHeader('
var current = "' . $tool . '";
function openTool(tool) {
	if (top.content.hot === 1) {
		if (confirm("' . g_l('alert', '[discard_changed_data]') . '")) {
			top.content.hot = 0;
			current = tool;
			top.content.location.replace(WE().consts.dirs.WE_INCLUDES_DIR + "we_tools/tools_content.php?tool=" + tool);
		} else {
			top.navi.weTabs.setActiveTab(current);
		}
	} else {
		top.content.hot = 0;
		current = tool;
		top.content.location.replace(WE().consts.dirs.WE_INCLUDES_DIR + "we_tools/tools_content.php?tool=" + tool);
	}
}');
?>
<div id="main" ><?php echo $we_tabs->getHTML(); ?></div>
