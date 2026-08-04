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

jimport('joomla.application.component.controller');
 
$view	= JRequest::getVar( 'view', '', '', 'string', JREQUEST_ALLOWRAW );
if ($view == 'sqlexcelsections') {
 	JSubMenuHelper::addEntry(JText::_('Control Panel'), 'index.php?option=com_sql2excel&view=sql2excel');
 	JSubMenuHelper::addEntry(JText::_('Sections'), 'index.php?option=com_sql2excel&view=sqlexcelsections',true);
 	JSubMenuHelper::addEntry(JText::_('Categories'), 'index.php?option=com_sql2excel&view=sqlexcelcategories');
 	JSubMenuHelper::addEntry(JText::_('Worksheets'), 'index.php?option=com_sql2excel&view=sqlexcelworksheets');
 	JSubMenuHelper::addEntry(JText::_('Workbooks'), 'index.php?option=com_sql2excel&view=sqlexcelworkbooks');
	JSubMenuHelper::addEntry(JText::_('Databases'), 'index.php?option=com_sql2excel&view=sqlexceldatabases'); 
	JSubMenuHelper::addEntry(JText::_('Schedules'), 'index.php?option=com_sql2excel&view=sqlexcelschedules');
	JSubMenuHelper::addEntry(JText::_('Settings'), 'index.php?option=com_sql2excel&view=sqlexcelsettings');
 	JSubMenuHelper::addEntry(JText::_('About'), 'index.php?option=com_sql2excel&view=sqlexcelabout');
}
elseif ( $view == 'sqlexcelcategories') {
 	JSubMenuHelper::addEntry(JText::_('Control Panel'), 'index.php?option=com_sql2excel&view=sql2excel');
 	JSubMenuHelper::addEntry(JText::_('Sections'), 'index.php?option=com_sql2excel&view=sqlexcelsections');
 	JSubMenuHelper::addEntry(JText::_('Categories'), 'index.php?option=com_sql2excel&view=sqlexcelcategories',true);
 	JSubMenuHelper::addEntry(JText::_('Worksheets'), 'index.php?option=com_sql2excel&view=sqlexcelworksheets');
 	JSubMenuHelper::addEntry(JText::_('Workbooks'), 'index.php?option=com_sql2excel&view=sqlexcelworkbooks');
	JSubMenuHelper::addEntry(JText::_('Databases'), 'index.php?option=com_sql2excel&view=sqlexceldatabases'); 
	JSubMenuHelper::addEntry(JText::_('Schedules'), 'index.php?option=com_sql2excel&view=sqlexcelschedules'); 
	JSubMenuHelper::addEntry(JText::_('Settings'), 'index.php?option=com_sql2excel&view=sqlexcelsettings');
 	JSubMenuHelper::addEntry(JText::_('About'), 'index.php?option=com_sql2excel&view=sqlexcelabout');
} 	
elseif ( $view == 'sqlexcelworksheets') {
 	JSubMenuHelper::addEntry(JText::_('Control Panel'), 'index.php?option=com_sql2excel&view=sql2excel');
 	JSubMenuHelper::addEntry(JText::_('Sections'), 'index.php?option=com_sql2excel&view=sqlexcelsections');
 	JSubMenuHelper::addEntry(JText::_('Categories'), 'index.php?option=com_sql2excel&view=sqlexcelcategories');
 	JSubMenuHelper::addEntry(JText::_('Worksheets'), 'index.php?option=com_sql2excel&view=sqlexcelworksheets', true);
 	JSubMenuHelper::addEntry(JText::_('Workbooks'), 'index.php?option=com_sql2excel&view=sqlexcelworkbooks');
	JSubMenuHelper::addEntry(JText::_('Databases'), 'index.php?option=com_sql2excel&view=sqlexceldatabases'); 
	JSubMenuHelper::addEntry(JText::_('Schedules'), 'index.php?option=com_sql2excel&view=sqlexcelschedules'); 
	JSubMenuHelper::addEntry(JText::_('Settings'), 'index.php?option=com_sql2excel&view=sqlexcelsettings');
 	JSubMenuHelper::addEntry(JText::_('About'), 'index.php?option=com_sql2excel&view=sqlexcelabout');
}
elseif ( $view == 'sqlexcelworkbooks') {
 	JSubMenuHelper::addEntry(JText::_('Control Panel'), 'index.php?option=com_sql2excel&view=sql2excel');
 	JSubMenuHelper::addEntry(JText::_('Sections'), 'index.php?option=com_sql2excel&view=sqlexcelsections');
 	JSubMenuHelper::addEntry(JText::_('Categories'), 'index.php?option=com_sql2excel&view=sqlexcelcategories');
 	JSubMenuHelper::addEntry(JText::_('Worksheets'), 'index.php?option=com_sql2excel&view=sqlexcelworksheets');
 	JSubMenuHelper::addEntry(JText::_('Workbooks'), 'index.php?option=com_sql2excel&view=sqlexcelworkbooks', true);
	JSubMenuHelper::addEntry(JText::_('Databases'), 'index.php?option=com_sql2excel&view=sqlexceldatabases'); 
	JSubMenuHelper::addEntry(JText::_('Schedules'), 'index.php?option=com_sql2excel&view=sqlexcelschedules'); 
	JSubMenuHelper::addEntry(JText::_('Settings'), 'index.php?option=com_sql2excel&view=sqlexcelsettings');
 	JSubMenuHelper::addEntry(JText::_('About'), 'index.php?option=com_sql2excel&view=sqlexcelabout');
}
elseif ( $view == 'sqlexceldatabases') {
 	JSubMenuHelper::addEntry(JText::_('Control Panel'), 'index.php?option=com_sql2excel&view=sql2excel');
 	JSubMenuHelper::addEntry(JText::_('Sections'), 'index.php?option=com_sql2excel&view=sqlexcelsections');
 	JSubMenuHelper::addEntry(JText::_('Categories'), 'index.php?option=com_sql2excel&view=sqlexcelcategories');
 	JSubMenuHelper::addEntry(JText::_('Worksheets'), 'index.php?option=com_sql2excel&view=sqlexcelworksheets');
 	JSubMenuHelper::addEntry(JText::_('Workbooks'), 'index.php?option=com_sql2excel&view=sqlexcelworkbooks');
 	JSubMenuHelper::addEntry(JText::_('Databases'), 'index.php?option=com_sql2excel&view=sqlexceldatabases', true);
	JSubMenuHelper::addEntry(JText::_('Schedules'), 'index.php?option=com_sql2excel&view=sqlexcelschedules'); 
	JSubMenuHelper::addEntry(JText::_('Settings'), 'index.php?option=com_sql2excel&view=sqlexcelsettings');
 	JSubMenuHelper::addEntry(JText::_('About'), 'index.php?option=com_sql2excel&view=sqlexcelabout'); 	
}
elseif ( $view == 'sqlexcelschedules') {
 	JSubMenuHelper::addEntry(JText::_('Control Panel'), 'index.php?option=com_sql2excel&view=sql2excel');
 	JSubMenuHelper::addEntry(JText::_('Sections'), 'index.php?option=com_sql2excel&view=sqlexcelsections');
 	JSubMenuHelper::addEntry(JText::_('Categories'), 'index.php?option=com_sql2excel&view=sqlexcelcategories');
 	JSubMenuHelper::addEntry(JText::_('Worksheets'), 'index.php?option=com_sql2excel&view=sqlexcelworksheets');
 	JSubMenuHelper::addEntry(JText::_('Workbooks'), 'index.php?option=com_sql2excel&view=sqlexcelworkbooks');
	JSubMenuHelper::addEntry(JText::_('Databases'), 'index.php?option=com_sql2excel&view=sqlexceldatabases'); 
	JSubMenuHelper::addEntry(JText::_('Schedules'), 'index.php?option=com_sql2excel&view=sqlexcelschedules',true); 	
	JSubMenuHelper::addEntry(JText::_('Settings'), 'index.php?option=com_sql2excel&view=sqlexcelsettings');
 	JSubMenuHelper::addEntry(JText::_('About'), 'index.php?option=com_sql2excel&view=sqlexcelabout');
}
elseif ( $view == 'sqlexcelsettings') {
 	JSubMenuHelper::addEntry(JText::_('Control Panel'), 'index.php?option=com_sql2excel&view=sql2excel');
 	JSubMenuHelper::addEntry(JText::_('Sections'), 'index.php?option=com_sql2excel&view=sqlexcelsections');
 	JSubMenuHelper::addEntry(JText::_('Categories'), 'index.php?option=com_sql2excel&view=sqlexcelcategories');
 	JSubMenuHelper::addEntry(JText::_('Worksheets'), 'index.php?option=com_sql2excel&view=sqlexcelworksheets');
 	JSubMenuHelper::addEntry(JText::_('Workbooks'), 'index.php?option=com_sql2excel&view=sqlexcelworkbooks');
	JSubMenuHelper::addEntry(JText::_('Databases'), 'index.php?option=com_sql2excel&view=sqlexceldatabases'); 
	JSubMenuHelper::addEntry(JText::_('Schedules'), 'index.php?option=com_sql2excel&view=sqlexcelschedules'); 	
	JSubMenuHelper::addEntry(JText::_('Settings'), 'index.php?option=com_sql2excel&view=sqlexcelsettings',true);
 	JSubMenuHelper::addEntry(JText::_('About'), 'index.php?option=com_sql2excel&view=sqlexcelabout');
}
elseif ( $view == 'sqlexcelabout') {
 	JSubMenuHelper::addEntry(JText::_('Control Panel'), 'index.php?option=com_sql2excel&view=sql2excel');
 	JSubMenuHelper::addEntry(JText::_('Sections'), 'index.php?option=com_sql2excel&view=sqlexcelsections');
 	JSubMenuHelper::addEntry(JText::_('Categories'), 'index.php?option=com_sql2excel&view=sqlexcelcategories');
 	JSubMenuHelper::addEntry(JText::_('Worksheets'), 'index.php?option=com_sql2excel&view=sqlexcelworksheets');
 	JSubMenuHelper::addEntry(JText::_('Workbooks'), 'index.php?option=com_sql2excel&view=sqlexcelworkbooks');
	JSubMenuHelper::addEntry(JText::_('Databases'), 'index.php?option=com_sql2excel&view=sqlexceldatabases'); 
	JSubMenuHelper::addEntry(JText::_('Schedules'), 'index.php?option=com_sql2excel&view=sqlexcelschedules'); 
	JSubMenuHelper::addEntry(JText::_('Settings'), 'index.php?option=com_sql2excel&view=sqlexcelsettings');
 	JSubMenuHelper::addEntry(JText::_('About'), 'index.php?option=com_sql2excel&view=sqlexcelabout', true);
}
else {
 	JSubMenuHelper::addEntry(JText::_('Control Panel'), 'index.php?option=com_sql2excel&view=sql2excel', true);
 	JSubMenuHelper::addEntry(JText::_('Sections'), 'index.php?option=com_sql2excel&view=sqlexcelsections');
 	JSubMenuHelper::addEntry(JText::_('Categories'), 'index.php?option=com_sql2excel&view=sqlexcelcategories');
 	JSubMenuHelper::addEntry(JText::_('Worksheets'), 'index.php?option=com_sql2excel&view=sqlexcelworksheets');
 	JSubMenuHelper::addEntry(JText::_('Workbooks'), 'index.php?option=com_sql2excel&view=sqlexcelworkbooks');
	JSubMenuHelper::addEntry(JText::_('Databases'), 'index.php?option=com_sql2excel&view=sqlexceldatabases'); 
	JSubMenuHelper::addEntry(JText::_('Schedules'), 'index.php?option=com_sql2excel&view=sqlexcelschedules'); 
	JSubMenuHelper::addEntry(JText::_('Settings'), 'index.php?option=com_sql2excel&view=sqlexcelsettings');
 	JSubMenuHelper::addEntry(JText::_('About'), 'index.php?option=com_sql2excel&view=sqlexcelabout');
}

class Sql2excelController extends JController
{
	/**
	 * Method to display the view
	 *
	 * @access	public
	 */
	function display()
	{
		parent::display();
	}
}