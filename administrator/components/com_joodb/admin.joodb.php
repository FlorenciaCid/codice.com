<?php
/**
* @package		JooDatabase - http://joodb.feenders.de
* @copyright	Copyright (C) Computer - Daten - Netze : Feenders. All rights reserved.
* @license		GNU/GPL, see LICENSE.php
* @author		Dirk Hoeschen (hoeschen@feenders.de)
*/

// no direct access
defined( '_JEXEC' ) or die( 'Restricted access' );

/*
 * Make sure the user is authorized to view this page
 */
//$user = & JFactory::getUser();
//if (!$user->authorize( 'com_joodb', 'manage' )) {
//	$mainframe->redirect( 'index.php', JText::_('ALERTNOTAUTH') );
//}

// Set the table directory
JTable::addIncludePath(JPATH_COMPONENT.DS.'tables');

// Require the helper library
require_once( JPATH_COMPONENT.DS.DS.'helper'.DS.'joodb.php' );

// add some custem styles
$document =& JFactory::getDocument();
$document->addStyleSheet('components/com_joodb/images/icon.css');

// get the helper
require_once( JPATH_COMPONENT.DS.'helper'.DS.'joodb.php' );
$controllerName = JRequest::getCmd( 'c', 'joodb' );

// loads the joomla base controller
require_once( JPATH_COMPONENT.DS.'controllers'.DS.$controllerName.'.php' );
$controllerName = 'JooDBController'.$controllerName;

$controller = new $controllerName( array('default_task' => 'display') );
$controller->registerTask('apply', 'save', 'unpublish','publish');
$controller->execute( JRequest::getCmd( 'task' ) );
$controller->redirect();

?>
