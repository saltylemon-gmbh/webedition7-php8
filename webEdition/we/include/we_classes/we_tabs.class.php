<?php
// Modified 2026-11 by saltylemon GmbH for PHP 8 compatibility (webEdition 7.0.4 PHP-8-Fix 1.0.0), see CHANGES.md

/**
 * webEdition CMS
 *
 * $Rev: 12296 $
 * $Author: mokraemer $
 * $Date: 2016-06-21 20:14:47 +0200 (Tue, 21 Jun 2016) $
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
#[\AllowDynamicProperties]
class we_tabs{
	private $container = '';

	public function addTab(we_tab $tab){
		$this->container .= $tab->getHTML();
	}

	static function getHeader($js = ''){
		return we_html_element::cssLink(CSS_DIR . 'we_tab.css') .
			we_html_element::jsElement('weTabs=new (WE().layout.we_tabs)(document,window);' . $js);
	}

	function getHTML(){
		return '<div id="tabContainer" name="tabContainer">' . $this->container . '</div>';
	}

}
