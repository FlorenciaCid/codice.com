<?php
/**
 * @package Joomla 1.5
 * @copyright Copyright (C) 2005 Open Source Matters. All rights reserved.
 * @license http://www.gnu.org/copyleft/gpl.html GNU/GPL, see LICENSE.php
 *
 * @component SQL 2 Excel
 * @copyright Copyright (C) Joomla-R-Us, joomla-r-us.com
 * @license http://www.gnu.org/copyleft/gpl.html GNU/GPL
 */

// No direct access
defined( '_JEXEC' ) or die( 'Restricted access' );

jimport( 'joomla.application.component.view' );


require_once( JPATH_ADMINISTRATOR.DS.'components'.DS.'com_sql2excel'.DS.'helpers'.DS.'sql2excel.php' );

class Sql2excelViewSqlexcelabout extends JView
{

	function display($tpl = null)
	{
	
		// Upgrade Message?
		$upgradeMsg = Sql2excelControlPanel::upgradeMessage();
		$this->assignRef('upgradeMsg',$upgradeMsg);
	
		JHTML::stylesheet( 'sql2excel.css', 'administrator/components/com_sql2excel/assets/' );	
		
		// Get SQL 2 Excel Component Version
		$sql2excelVer = Sql2excelControlPanel::getVersion('?');
		$this->assignRef('version', $sql2excelVer);
		
		parent::display($tpl);
	}
}