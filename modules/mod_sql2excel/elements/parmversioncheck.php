<?php
/*
 * @package Joomla 1.5
 * @copyright Copyright (C) 2005 Open Source Matters. All rights reserved.
 * @license http://www.gnu.org/copyleft/gpl.html GNU/GPL, see LICENSE.php
 *
 * Phoca Download Latest Module
 * @copyright Copyright (C) Joomla-R-Us, Joomla-R-Us.com
 * @license http://www.gnu.org/copyleft/gpl.html GNU/GPL
 */
defined('_JEXEC') or die();

class JElementParmversioncheck extends JElement
{
	var	$_name = 'versionCheck';

	function fetchTooltip($label, $description, &$node, $control_name, $name) {
		return '&nbsp;';
	}

	function fetchElement($name, $value, &$node, $control_name)
	{
		$retStr = '';
		
		if ($value) {
			$valueArr = explode(',', $value);
			if ( sizeof($valueArr) == 3 ) {
				$mVer = $this->getModuleVersion($valueArr[0]);			
				$retStr = '<hr><h2>' . $valueArr[2] . ' by Joomla-R-Us</h2><ul><li><a href="' . $valueArr[1] . '/index.php?option=com_joomversion&view=check&f=' . urlencode($valueArr[0]) . '&v=' . urlencode($mVer) . '&Itemid=65"><h2>' . JText::_('Check for Updates') . '</h2></a></li><li><a href="' . $valueArr[1] . '/forum"><h2>Support</h2></a></li></ul>';
			}
		}  		
		return $retStr;
	}
	
	
	function getModuleVersion($module, $defaultVer='') {
		
		$version = $defaultVer;		
		$xmlFN = JPATH_SITE.DS.'modules'.DS.$module.DS.$module.'.xml';		
		
		if ( file_exists($xmlFN) ) {
				$xmltokens = JApplicationHelper::parseXMLInstallFile($xmlFN);
				if ( is_array($xmltokens ) ) {
					if ( isset( $xmltokens{'version'} ) ) {
						$version = $xmltokens{'version'};
					}
				}
		}		
		return $version;
	}
}
?>