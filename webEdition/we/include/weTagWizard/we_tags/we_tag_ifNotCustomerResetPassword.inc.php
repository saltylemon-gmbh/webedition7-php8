<?php
/**
 * //NOTE you are inside the constructor of weTagData.class.php
 * webEdition CMS
 *
 * $Rev: 13462 $
 * $Author: mokraemer $
 * $Date: 2017-03-05 19:07:25 +0100 (Sun, 05 Mar 2017) $
*/
$this->NeedsEndTag = true;
//$this->Groups[] = 'input_tags';
$this->Module = 'customer';
$this->Description = g_l('weTag', '[' . $tagName . '][description]', true);

$this->TypeAttribute = new weTagData_typeAttribute('type', array(
	new weTagDataOption('all'),
	new weTagDataOption('passwordMismatch'),
	new weTagDataOption('passwordRule'),
	new weTagDataOption('required'),
	new weTagDataOption('token'),
	), true, '');

