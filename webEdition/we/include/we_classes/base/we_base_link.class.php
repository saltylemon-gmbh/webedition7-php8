<?php
// Modified 2026-11 by saltylemon GmbH for PHP 8 compatibility (webEdition 7.0.4 PHP-8-Fix 1.0.0), see CHANGES.md

/**
 * webEdition CMS
 *
 * $Rev: 7953 $
 * $Author: mokraemer $
 * $Date: 2014-07-21 21:20:49 +0200 (Mon, 21 Jul 2014) $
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
class we_base_link{
	const MAGIC_INFIX = '_we_jkhdsf_';
	const MAGIC_INT_LINK = '_we_jkhdsf_int';
	const MAGIC_INT_LINK_ID = '_we_jkhdsf_intID';
	const MAGIC_INT_LINK_PATH = '_we_jkhdsf_intPath';
	const MAGIC_INT_LINK_EXTPATH = '_we_jkhdsf_extPath';
	const TYPE_INT = 'int';
	const TYPE_EXT = 'ext';
	const TYPE_MAIL = 'mail';
	const TYPE_OBJ = 'obj';
	const TYPE_ALL = 'all';
	const CONTENT_TEXT = 'text';
	const CONTENT_INT = 'int';
	const CONTENT_EXT = 'ext';
	const EMPTY_EXT = 'http://';
	const TYPE_INT_PREFIX = 'document:';
	const TYPE_MAIL_PREFIX = 'mailto:';
	const TYPE_OBJ_PREFIX = 'object:';
	const TYPE_THUMB_PREFIX = 'thumbnail:';

}
