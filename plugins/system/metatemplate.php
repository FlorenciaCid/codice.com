<?php
// no direct access
defined( '_JEXEC' ) or die( 'Restricted access' );

/**
 * System plugin for MetaTemplate Component
 * 
 * @package		MetaTemplate
 * @subpackage	Plugins
 * @license		GNU/GPL
 * @copyright	Copyright (C) 2010 Brandon IT Consulting. All rights reserved.
 */

jimport( 'joomla.plugin.plugin' );

class plgSystemMetatemplate extends JPlugin
{
	function onAfterInitialise() {
		global $mainframe;
		if ($mainframe->isAdmin()) {
	      return;
	    }
	
		// VirtueMart fix:
		$app			= &JFactory::getApplication();		
		$app_params		=& $app->getParams('com_metatemplate');
		$vmfix 			= $app_params->get( 'vmfix', 1 );
		
		if ($vmfix && strtolower($_SERVER['REQUEST_METHOD']) == "post") {
			$uri = JURI::getInstance();
			if ( substr($uri->_uri,-10) == '/index.php' 
			 && @$_POST['option'] != '') {
				$newuri = $uri->_uri . '?option='
					.  htmlentities(@$_POST['option'],ENT_QUOTES,'UTF-8') 
					. '&Itemid='
					. htmlentities(@$_POST['Itemid'],ENT_QUOTES,'UTF-8');
			   $uri->parse($newuri);
			}
		}
		
		// Main routine
		include_once( JPATH_BASE . DS . "components" . DS . "com_metatemplate" . DS . "helper.php");
		$template = comMetatemplateHelper::templateName();

	    $mainframe->setTemplate( $template );
	}

}