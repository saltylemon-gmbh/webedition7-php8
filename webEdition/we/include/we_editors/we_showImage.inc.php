<?php
/**
 * webEdition CMS
 *
 * $Rev: 14060 $
 * $Author: mokraemer $
 * $Date: 2017-08-18 14:00:24 +0200 (Fri, 18 Aug 2017) $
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
$we_doc = new we_imageDocument();
$we_doc->we_initSessDat($_SESSION['weS']['we_data'][we_base_request::_(we_base_request::STRING, 'we_cmd', '', 1)]);
session_write_close();
$ct = we_base_util::getMimeType($we_doc->Extension, '', we_base_util::MIME_BY_EXTENSION);
header('Content-Type: ' . $ct);
$dataPath = $we_doc->getElement('data');
readfile($dataPath);
