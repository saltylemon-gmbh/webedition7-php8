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

$this->Attributes[] = new weTagData_textAttribute('match', true, '');
$this->Attributes[] = new weTagData_selectAttribute('type', array(new weTagDataOption('img'),
	new weTagDataOption('flashmovie'),
	new weTagDataOption('quicktime'),
	new weTagDataOption('binary'),
	new weTagDataOption('href'),
	new weTagDataOption('object'),
	new weTagDataOption('multiobject'),
	new weTagDataOption('calendar'),
	new weTagDataOption('checkbox'),
	new weTagDataOption('int'),
	new weTagDataOption('float'),
	new weTagDataOption('collection'),
	), false, '');
