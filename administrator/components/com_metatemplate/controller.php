<?php
/**
 * MetaTemplate default controller
 * 
 * @package    MetaTemplate
 * @subpackage Components
 * @license		GNU/GPL
 * @copyright	Copyright (C) 2010 Brandon IT Consulting. All rights reserved.
 */

// No direct access
defined( '_JEXEC' ) or die( 'Restricted access' );

jimport('joomla.application.component.controller');

/**
 * MetaTemplate Component Controller
 *
 * @package    MetaTemplate
 * @subpackage Components
 */
class MetatemplateController extends JController
{
	
	function __construct()
	{		
		parent::__construct();

	}
	
	/**
	 * Method to display the view
	 *
	 * @access	public
	 */
	function display()
	{
		// echo "display::MetatemplateController ";
		parent::display();
	}
	
	function config()
	{
		JRequest::setVar( 'view', 'config' );
		parent::display();		
	}
		
	function rules()
	{
		// echo "rules::MetatemplateController ";
		JRequest::setVar( 'view', 'rules' );
		parent::display();		
	}
	
	/**
	 * Users element
	 */
	function users()
	{
		$model	= &$this->getModel( 'users' );
		$view	= &$this->getView( 'users');
		$view->setModel( $model, true );
		$view->display();
	}
	
	
	function publish()
	{
		// Check for request forgeries
		JRequest::checkToken() or jexit( 'Invalid Token' );

		$cid = JRequest::getVar( 'cid', array(), 'post', 'array' );
		JArrayHelper::toInteger($cid);

		if (count( $cid ) < 1) {
			JError::raiseError(500, JText::_( 'Select an item to publish' ) );
		}

		$model = $this->getModel('rule');
		if(!$model->publish($cid, 1)) {
			echo "<script> alert('".$model->getError(true)."'); window.history.go(-1); </script>\n";
		}

		$this->setRedirect( 'index.php?option=com_metatemplate&task=rules' );
	}


	function unpublish()
	{
		// Check for request forgeries
	 	JRequest::checkToken() or jexit( 'Invalid Token' );

		$cid = JRequest::getVar( 'cid', array(), 'post', 'array' );
		JArrayHelper::toInteger($cid);

		if (count( $cid ) < 1) {
			JError::raiseError(500, JText::_( 'Select an item to unpublish' ) );
		}

		$model = $this->getModel('rule');
		if(!$model->publish($cid, 0)) {
			echo "<script> alert('".$model->getError(true)."'); window.history.go(-1); </script>\n";
		}

		$this->setRedirect( 'index.php?option=com_metatemplate&task=rules' );
	}
	
	function orderup()
	{
		// Check for request forgeries
		JRequest::checkToken() or jexit( 'Invalid Token' );

		$model = $this->getModel('rule');
		$model->move(-1);

		$this->setRedirect( 'index.php?option=com_metatemplate&task=rules' );
	}

	function orderdown()
	{
		// Check for request forgeries
		JRequest::checkToken() or jexit( 'Invalid Token' );

		$model = $this->getModel('rule');
		$model->move(1);

		$this->setRedirect( 'index.php?option=com_metatemplate&task=rules' );
	}

	function saveorder()
	{
		// Check for request forgeries
		JRequest::checkToken() or jexit( 'Invalid Token' );

		$cid 	= JRequest::getVar( 'cid', array(), 'post', 'array' );
		$order 	= JRequest::getVar( 'order', array(), 'post', 'array' );
		JArrayHelper::toInteger($cid);
		JArrayHelper::toInteger($order);

		$model = $this->getModel('rule');
		$model->saveorder($cid, $order);

		$msg = 'New ordering saved';
		$this->setRedirect( 'index.php?option=com_metatemplate&task=rules', $msg );
	}
	
	
}