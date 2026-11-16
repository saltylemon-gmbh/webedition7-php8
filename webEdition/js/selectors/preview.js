/* global WE */

/**
 * webEdition CMS
 *
 * $Rev: 12139 $
 * $Author: mokraemer $
 * $Date: 2016-05-20 19:17:44 +0200 (Fri, 20 May 2016) $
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
function setInfoSize() {
	infoSize = document.body.clientHeight;
	if ((infoElem = document.getElementById("info"))) {
		infoElem.style.height = document.body.clientHeight - (prieviewpic = document.getElementById("previewpic") ? 160 : 0) + "px";
	}
}

function weWriteBreadCrumb(BreadCrumb) {
	//FIXME: this function should not need a timeout - check
	if (top.document.getElementById("fspath")) {
		top.document.getElementById("fspath").innerHTML = BreadCrumb;
	}
}