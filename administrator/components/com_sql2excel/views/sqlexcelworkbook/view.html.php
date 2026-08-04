<?php
/**
 * Workbook New/Edit view
 * 
 */

// No direct access
defined( '_JEXEC' ) or die( 'Restricted access' );

jimport( 'joomla.application.component.view' );


class Sql2excelViewSqlexcelworkbook extends JView
{

	function display($tpl = null)
	{

		global $mainframe;
		$db =& JFactory::getDBO();

		// Add CSS and Javascript to the page		
		JHTML::stylesheet( 'sql2excel.css', 'administrator/components/com_sql2excel/assets/' );
		$document = JFactory::getDocument();
		
		// This doesn't work on all systems...Joomla bug?  Adding it in the form HTML directly.
        	// $document->addScript( JURI::base() . 'components/com_sql2excel/assets/js/workbook.js' ); 


		// Get data from the model
		$model	=& $this->getModel();	
		$sql2excel	= & $this->get( 'Data');

		$required = '&nbsp;&nbsp;<img src="components/com_sql2excel/assets/images/required.gif" alt="' . JText::_( 'Required' ) . '">';
		$this->assignRef('required',$required);


		$sections = $model->getSectionOptions($sql2excel->section);
		$categories = $model->getCategoryOptions($sql2excel->section, $sql2excel->category);	
		$catArray = $model->getCategoryArray(); // Javascript array
		$sheetNames = $model->getSheetNameArray(); // Javascript array
		
		$worksheetList = $model->getWorksheetList($sql2excel->id,420);
		$selworksheetList = $model->getSelWorksheetList($sql2excel->id,420);	

		$nrWS = $model->getNumberSelWorksheets($sql2excel->id);

		// Preview Download Button
		$preview_dl_btn   = $model->getPreviewDLOptions('preview_dl_btn', $sql2excel->preview_dl_btn);
		

		$this->assignRef('sql2excel',$sql2excel);
		$this->assignRef('sections', $sections);
		$this->assignRef('categories', $categories);
		$this->assignRef('catArray', $catArray);
		$this->assignRef('sheetNames', $sheetNames);		
		$this->assignRef('worksheets', $worksheetList);
		$this->assignRef('selworksheets', $selworksheetList);
		$this->assignRef('nrselws',$nrWS);
		$this->assignRef('preview_dl_btn', $preview_dl_btn);

		// Set toolbar items for the page
		$isNew	= ( $sql2excel->id < 1 );
		$text = $isNew ? JText::_( 'New' ) : JText::_( 'Edit' );
		$toolbarTitle = JText::_('SQL 2 Excel : Workbooks' ) . ' : ' . $text . ' : ' . JText::_('Workbook');
		if ( !$isNew ) {
			$toolbarTitle .= ' : ' . $sql2excel->title;
		}
		JToolBarHelper::title($toolbarTitle, 'sql2excelworkbooks');		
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
			. ' FROM #__sql2excel_workbooks'
			. ' ORDER BY ordering';
			
		$extradata['ordering'] 			= JHTML::_('list.specificordering',  $sql2excel, $sql2excel->id, $query, false );

		// Published / Not Published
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
