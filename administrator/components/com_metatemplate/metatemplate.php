<?php
/**
 * @package    MetaTemplate
 * @license    GNU/GPL
 * @copyright	Copyright (C) 2010 Brandon IT Consulting. All rights reserved.
 */

// No direct access
defined( '_JEXEC' ) or die( 'Restricted access' );

// Require the base controller
require_once( JPATH_COMPONENT.DS.'controller.php' );

// Require specific controller if requested
if( $controllerName = JRequest::getWord( 'controller' ) ) {
	//echo "controllerName = $controllerName";
	$path = JPATH_COMPONENT.DS.'controllers'.DS.$controllerName.'.php';
	if ( file_exists( $path ) ) {
		require_once $path;
	} else {
		$controllerName = '';
	//	echo "can't find controller?";
	}
}

// Create the controller
$classname	= 'MetatemplateController'.$controllerName;
 //echo "new controller: $classname<br>";

$controller	= new $classname( );

// Perform the Request task
$task = JRequest::getVar( 'task' );
 //echo "task is: $task<br>";
if ( $task == '' and JRequest::getVar('view') != 'ajaxduplicate') $task = "config";
$controller->execute( $task );

// Redirect if set by the controller
$controller->redirect();