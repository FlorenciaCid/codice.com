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

// no direct access
defined('_JEXEC') or die('Restricted access');

// Include library dependencies
jimport('joomla.filter.input');

class TableSqlexcelworkbook extends JTable
{
	// #__sql2excel_sections
	var $id 		= null;
	var $title 		= null;
	var $link_title		= null;
	var $filename		= 'report.xls';
	var $section		= null;
	var $category		= null;
	var $published		= null;
	var $checked_out	= null;
	var $checked_out_time	= null;
	var $created		= null;
	var $ordering 		= null;
	var $access		= null;
	var $count 		= null;
	var $description	= null;
	var $keywords 		= null;
	var $preview_dl_btn	= null;
	
  
	function __construct(& $db) {
		parent::__construct('#__sql2excel_workbooks', 'id', $db);
	}
	
	function check()
	{
		// Make sure the section has a title specified
		if (trim( $this->title ) == '') {
			$this->setError( JText::_( 'The worksheet must have a title') );
			return false;
		}
		
		return true;
	}
}
?>
