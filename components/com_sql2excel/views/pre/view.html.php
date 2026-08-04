<?php
/*
 * @package Joomla 1.5
 * @copyright Copyright (C) 2005 Open Source Matters. All rights reserved.
 * @license http://www.gnu.org/copyleft/gpl.html GNU/GPL, see LICENSE.php
 *
 * @component SQL 2 Excel Component
 * @copyright Copyright (C) Joomla-R-Us, joomla-r-us.com
 * @license http://www.gnu.org/copyleft/gpl.html GNU/GPL
 
 */
// No direct access
defined( '_JEXEC' ) or die( 'Restricted access' );

jimport( 'joomla.application.component.view' );

require_once( JPATH_COMPONENT.DS.'helpers'.DS.'parms.php' );

class Sql2excelViewPre extends JView
{

	function display($tpl = null)
	{
		// Workbook ID
		$wb_id = JRequest::getVar( 'id', 0, 'get', 'int' );
		
		JHTML::stylesheet( 'preview.css', 'components/com_sql2excel/assets/css/' );	

		$document	= &JFactory::getDocument();
		$document->addScript('components/com_sql2excel/assets/js/preview.js');
		
		// Download Button Setting
		$cmpParms = Sql2excelParms::getParms();
		$dlButton = Sql2excelParms::get($cmpParms,'previewdlbutton', 1);		
		
		if ( (int) $wb_id > 0 ) {
			$model	=& $this->getModel();
			$ws = $model->getWorksheets((int) $wb_id);	
			if ( count($ws) >= 1 ) {
			
				$wbDLbtn = $ws[0]->preview_dl_btn;
				if ( $wbDLbtn == 'Show' || ( $wbDLbtn == 'Global' && $dlButton ) ) {
					$dlButton = 1;
				} else {
					$dlButton = 0;
				}
				// Add AJAX Javascript for tabs
				$document	=& JFactory::getDocument();
				$document->addScript('components/com_sql2excel/assets/js/cba.js');

				$this->assignRef('worksheets',$ws);				
				$wbTitle = $ws[0]->wbtitle;
				$this->assignRef('wbtitle',$wbTitle);
				
				$this->assignRef('wb_id',$wb_id);
				
			} else {
				JError::raiseError( 500, JText::_( 'No data' ) );	
			}
		} else {
			JError::raiseError( 500, JText::_( 'Invalid Workbook ID' ) );
		}
		
		$this->assignRef('downloadButton',$dlButton);


		parent::display($tpl);
	}
}
