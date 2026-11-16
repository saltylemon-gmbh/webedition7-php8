<?php
/**
 * //NOTE you are inside the constructor of weTagData.class.php
 * webEdition CMS
 *
 * $Rev: 13462 $
 * $Author: mokraemer $
 * $Date: 2017-03-05 19:07:25 +0100 (Sun, 05 Mar 2017) $
*/
include(WE_INCLUDES_PATH . 'weTagWizard/we_tags/we_tag_' . str_replace('Not', '', $tagName) . '.inc.php');
$this->Description = g_l('weTag', '[ifIsActive][description]', true);
