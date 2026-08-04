<?php
/**
 * Category New/Edit view
 * 
 */

// No direct access
defined( '_JEXEC' ) or die( 'Restricted access' );

jimport( 'joomla.application.component.view' );


class Sql2excelViewSqlexcelcategory extends JView
{

	function display($tpl = null)
	{
		global $mainframe;
		
		JHTML::stylesheet( 'sql2excel.css', 'administrator/components/com_sql2excel/assets/' );

		// Get data from the model
		$model	=& $this->getModel();	
		$sql2excel	= & $this->get( 'Data');
		$sections = $model->getSectionOptions($sql2excel->section);
				

		$required = '&nbsp;&nbsp;<img src="components/com_sql2excel/assets/images/required.gif" alt="' . JText::_( 'Required' ) . '">';
		$this->assignRef('required',$required);

		$this->assignRef('sql2excel',$sql2excel);
		$this->assignRef('sections', $sections);


		// Set toolbar items for the page
		$isNew	= ( $sql2excel->id < 1 );
		$text = $isNew ? JText::_( 'New' ) : JText::_( 'Edit' );
		JToolBarHelper::title(   JText::_( 'SQL 2 Excel : Categories' ).' : ' . $text . ' : Category', 'sql2excelcategories');
		JToolBarHelper::save();
		JToolBarHelper::apply();
		if ($isNew)  {
			JToolBarHelper::cancel();
		} else {
			// for existing items the button is renamed `close`
			JToolBarHelper::cancel( 'cancel', 'Close' );
		}
				

		// build the html select list for ordering
		$query =  'SELECT ordering AS value, title AS text'
			. ' FROM #__sql2excel_categories'
			. ' ORDER BY ordering';
			
		$extradata['ordering'] 			= JHTML::_('list.specificordering',  $sql2excel, $sql2excel->id, $query, false );

		// build the html select list
		$extradata['published'] 		= JHTML::_('select.booleanlist',  'published', 'class="inputbox"', $sql2excel->published );
		
		// build the html select list for the group access
		$extradata['access'] 			= JHTML::_('list.accesslevel',  $sql2excel );		

		$this->assignRef('extradata', $extradata);

		// Get user editor
		$editor =& JFactory::getEditor();
		$this->assignRef('editor', $editor);


		parent::display($tpl);
	}
}