<?php
/**
 * Sql2excel Info view
 * Joomla-R-Us
 * 
 */

// No direct access
defined( '_JEXEC' ) or die( 'Restricted access' );

jimport( 'joomla.application.component.view' );


require_once( JPATH_ADMINISTRATOR.DS.'components'.DS.'com_sql2excel'.DS.'helpers'.DS.'sql2excel.php' );

class Sql2excelViewSql2excel extends JView
{

	function display($tpl = null)
	{
		JHTML::stylesheet( 'sql2excel.css', 'administrator/components/com_sql2excel/assets/' );	

		JToolBarHelper::title(   JText::_( 'SQL 2 Excel' ), 'sql2excellogo' );
		JToolBarHelper::help( 'sql2excel_help', true );	
		
		// Upgrade Message?
		$upgradeMsg = Sql2excelControlPanel::upgradeMessage();
		$this->assignRef('upgradeMsg',$upgradeMsg);
		
		// Get SQL 2 Excel Component Version
		$sql2excelVer = Sql2excelControlPanel::getVersion('?');
		$this->assignRef('version', $sql2excelVer);		

		parent::display($tpl);
	}
}
