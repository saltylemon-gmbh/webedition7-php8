<?php

/**
 * webEdition CMS
 *
 * $Rev: 11901 $
 * $Author: mokraemer $
 * $Date: 2016-04-12 22:59:36 +0200 (Tue, 12 Apr 2016) $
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
class weTagData_linkAttribute extends weTagDataAttribute{

	/**
	 * @param string $name
	 * @param boolean $required
	 */
	function __construct($name, $required = false, $module = '', $value = '', $description = '', $deprecated = false){

		parent::__construct($name, $required, $module, $description, $deprecated);
		$this->Value = $value;
	}

	/**
	 * @return string
	 */
	function getCodeForTagWizard(){
		return '<table class="attribute"><tr>
						<td class="attributeName defaultfont">&nbsp;</td><td class="attributeField">' .
				we_html_element::htmlSpan(array(
					'name' => $this->Name,
					'id' => $this->getIdName(),
					'value' => '',
					'class' => 'defaultfont'
						), '<a href="http://' . $this->Value . '" target="TagRef">' . g_l('taged', '[tagreference_linktext]') . '</a>') . '</td>
					</tr></table>';
	}

}
