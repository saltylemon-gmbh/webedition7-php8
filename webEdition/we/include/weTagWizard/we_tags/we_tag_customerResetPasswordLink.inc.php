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
$this->Groups = array();
$this->Module = 'customer';

$this->Attributes = array(
	new weTagData_selectorAttribute('id', FILE_TABLE, we_base_ContentTypes::WEDOCUMENT, true, 'customer'),
	new weTagData_textAttribute('host', false, 'customer'),
	new weTagData_selectAttribute('plain', weTagData_selectAttribute::getTrueFalse(), false, 'customer'),
);
