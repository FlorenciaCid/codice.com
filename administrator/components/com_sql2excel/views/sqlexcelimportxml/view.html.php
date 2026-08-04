<?php
/*
 * @component SQL 2 Excel Component
 * @copyright Copyright (C) Joomla-R-Us, joomla-r-us.com
 * @license http://www.gnu.org/licenses/gpl-3.0.html GNU/GPLv3
 */


// No direct access
defined( '_JEXEC' ) or die( 'Restricted access' );

jimport( 'joomla.application.component.view' );


class Sql2excelViewSqlexcelimportxml extends JView
{

	function display($tpl = null)
	{
		JHTML::stylesheet( 'sql2excel.css', 'administrator/components/com_sql2excel/assets/' );

		// Get data from the model
		$model	=& $this->getModel();	


		$sections = $model->getSectionOptions(0);
		$categories = $model->getCategoryOptions(0,0);	
		$catArray = $model->getCategoryArray(); // Javascript array
		
		$this->assignRef('sections', $sections);
		$this->assignRef('categories', $categories);
		$this->assignRef('catArray', $catArray);

		parent::display($tpl);
	}
}