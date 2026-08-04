<?php
/**
 * Rules View for MetaTemplate Component
 * 
 * @package    MetaTemplate
 * @subpackage Components
 * @license		GNU/GPL
 * @copyright	Copyright (C) 2010 Brandon IT Consulting. All rights reserved.
 */

// No direct access
defined( '_JEXEC' ) or die( 'Restricted access' );

jimport( 'joomla.application.component.view' );

/**
 * Rules View
 *
 * @package    MetaTemplate
 * @subpackage Components
 */
class MetatemplateViewRules extends JView
{
	/**
	 * Rules view display method
	 * @return void
	 **/
	function display($tpl = null)
	{
		JToolBarHelper::title( JText::_( 'MetaTemplate Rule Chain Manager' ), 'generic.png' );
		JToolBarHelper::deleteList();
		JToolBarHelper::editListX();
		JToolBarHelper::addNewX();
		JToolBarHelper::preferences('com_metatemplate' , '500' );

		// Get data from the model
		$items =& $this->get( 'Data');
		$pagination = & $this->get( 'Pagination' );

		$this->assignRef('items', $items);
		$this->assignRef('pagination',	$pagination);

		parent::display($tpl);
	}
}