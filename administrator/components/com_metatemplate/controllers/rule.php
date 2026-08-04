<?php
/**
 * Rule Controller for MetaTemplate Component
 * 
 * @package    MetaTemplate
 * @subpackage Components
 * @license		GNU/GPL
 * @copyright	Copyright (C) 2010 Brandon IT Consulting. All rights reserved.
 */

// No direct access
defined( '_JEXEC' ) or die( 'Restricted access' );

/**
 * Rule MetaTemplate Controller
 *
 * @package    MetaTemplate
 * @subpackage Components
 */
class MetatemplateControllerRule extends MetatemplateController
{
	
	/**
	 * constructor (registers additional tasks to methods)
	 * @return void
	 */
	function __construct()
	{
		parent::__construct();

		// Register Extra tasks, (from => to)
		$this->registerTask( 'add', 	'edit' );
	}

	/**
	 * display the edit form
	 * @return void
	 */
	function edit()
	{
		// echo "edit::MetatemplateControllerRule ";
		JRequest::setVar( 'view', "rule" );
		JRequest::setVar( 'layout', 'form'  );
		JRequest::setVar( 'hidemainmenu', 1);
		
		parent::display();
	}

	/**
	 * save a record (and redirect to main page)
	 * @return void
	 */
	function save()
	{
		JRequest::checkToken() or jexit( 'Invalid Token' );
		$model = $this->getModel('rule');

		if ($model->store()) {
			$msg = JText::_( 'Rule Saved!' );
		} else {
			$msg = JText::_( 'Error Saving Rule' ) . " " . $model->getError();
		}

		// Check the table in so it can be edited.... we are done with it anyway
		$link = 'index.php?option=com_metatemplate&task=rules';
		$this->setRedirect($link, $msg);
	}

	/**
	 * apply (save) a record (and don't redirect)
	 * @return void
	 */
	function apply()
	{
		JRequest::checkToken() or jexit( 'Invalid Token' );
		$model = $this->getModel('rule');

		if ($id = $model->store()) {
			$msg = JText::_( 'Rule Saved!' );
		} else {
			$msg = JText::_( 'Error Saving Rule' ) . " " . $model->getError();
		}
		$link	= 'index.php?option=com_metatemplate&controller=rule&task=edit&cid='. $id;
		$this->setRedirect($link, $msg);
	}

	/**
	 * apply (save) a record (and don't redirect) but save the new one under a new name.
	 * @return void
	 */
	function duplicate()
	{
		JRequest::checkToken() or jexit( 'Invalid Token' );
		$model = $this->getModel('rule');
		$_POST['id'] = 0; // force duplicate
		$title = JRequest::getVar('title','','post');
		if ( preg_match( '#^(.*) *(\[copy *([0-9]*)\])$#', $title, $matches ) ) {
			$title = trim( $matches[1] ) . ' [copy ' . (@$matches[3] + 1) . ']';
		} else {
			$title = $title . ' [copy 1]';
		}
		$_POST['title'] = $title;

		$id = 0;
		if ($id = $model->store()) {
			$msg = JText::_( 'Rule Saved!' );
		} else {
			$msg = JText::_( 'Error Saving Rule' ) . " " . $model->getError();
		}
		$link	= 'index.php?option=com_metatemplate&controller=rule&task=edit&cid='. $id;
		$this->setRedirect($link, $msg);
	}

	/**
	 * remove record(s)
	 * @return void
	 */
	function remove()
	{
		JRequest::checkToken() or jexit( 'Invalid Token' );
		$model = $this->getModel('rule');
		if(!$model->delete()) {
			$msg = JText::_( 'Error: One or More Rules Could not be Deleted' );
		} else {
			$msg = JText::_( 'Rules Deleted' );
		}

		$this->setRedirect( 'index.php?option=com_metatemplate&task=rules', $msg );
	}

	/**
	 * cancel editing a record
	 * @return void
	 */
	function cancel()
	{
		$msg = JText::_( 'Operation Cancelled' );
		$this->setRedirect( 'index.php?option=com_metatemplate&task=rules', $msg );
	}

	function display()
	{
		parent::display();
	}
	
}