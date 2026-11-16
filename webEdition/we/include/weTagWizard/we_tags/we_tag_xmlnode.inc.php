<?php
/**
 * //NOTE you are inside the constructor of weTagData.class.php
 * webEdition CMS
 *
 * $Rev: 13951 $
 * $Author: mokraemer $
 * $Date: 2017-08-03 15:59:29 +0200 (Thu, 03 Aug 2017) $
 */
$this->NeedsEndTag = false;
//$this->Groups[] = 'input_tags';
//$this->Module = '';
$this->Description = g_l('weTag', '[' . $tagName . '][description]', true);

$this->Attributes[] = new weTagData_textAttribute('xpath', true, '');
$this->Attributes[] = new weTagData_textAttribute('url', false, '');
$this->Attributes[] = new weTagData_textAttribute('feed', false, '');
