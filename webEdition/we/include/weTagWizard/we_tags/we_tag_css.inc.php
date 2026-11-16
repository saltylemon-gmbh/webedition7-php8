<?php
/**
 * //NOTE you are inside the constructor of weTagData.class.php
 * webEdition CMS
 *
 * $Rev: 13462 $
 * $Author: mokraemer $
 * $Date: 2017-03-05 19:07:25 +0100 (Sun, 05 Mar 2017) $
*/

$this->NeedsEndTag = false;
//$this->Groups[] = 'input_tags';
//$this->Module = '';
$this->Description = g_l('weTag', '[' . $tagName . '][description]', true);

if(defined('FILE_TABLE')){
	$this->Attributes[] = new weTagData_selectorAttribute('id', FILE_TABLE, 'text/css', true, '');
}
$this->Attributes[] = new weTagData_selectAttribute('rel', array(new weTagDataOption('stylesheet'),
	new weTagDataOption('alternate stylesheet'),
	), false, '');
$this->Attributes[] = new weTagData_textAttribute('title', false, '');
$this->Attributes[] = new weTagData_choiceAttribute('media', array(new weTagDataOption('all'),
	new weTagDataOption('braille'),
	new weTagDataOption('embossed'),
	new weTagDataOption('handheld'),
	new weTagDataOption('print'),
	new weTagDataOption('projection'),
	new weTagDataOption('screen'),
	new weTagDataOption('speech'),
	new weTagDataOption('tty'),
	new weTagDataOption('tv'),
	), false, false, '');
$this->Attributes[] = new weTagData_selectAttribute('applyto', array(new weTagDataOption('all'),
	new weTagDataOption('wysiwyg'),
	new weTagDataOption('around'),
	), false, '');
$this->Attributes[] = new weTagData_selectAttribute('xml', weTagData_selectAttribute::getTrueFalse(), false, '');
