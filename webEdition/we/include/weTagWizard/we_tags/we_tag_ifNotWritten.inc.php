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
$this->Groups[] = 'if_tags';
//$this->Module = '';
$this->Description = g_l('weTag', '[' . $tagName . '][description]', true);


$this->Attributes = array(
	new weTagData_selectAttribute('type', array(
		new weTagDataOption('document'),
		new weTagDataOption('object'),
		new weTagDataOption('customer'),
		), false, ''),
	new weTagData_selectAttribute('onerror', array(
		new weTagDataOption('all'),
		new weTagDataOption('nousername'),
		new weTagDataOption('nopassword'),
		new weTagDataOption('userexists'),
		new weTagDataOption('passwordRule'),
		), false, ''),
	new weTagData_textAttribute('formname', false, '')
);
