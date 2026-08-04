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

class TableSqlexcelworksheet extends JTable
{
	// #__sql2excel_sections
	var $id 		= null;
	var $title 		= null;
	var $sheetname		= null;
	var $published		= null;
	var $checked_out	= null;
	var $checked_out_time	= null;
	var $created		= null;
	var $ordering 		= null;
	var $access		= null;
	var $count 		= null;
	var $header 		= null;
	var $header_parms	= null;
	var $heading_bg_col 	= null;
	var $heading_text_col 	= null;
	var $heading_text_size 	= null;
	var $colwidths 		= null;
	var $data_parms		= null;
	var $show_colheader	= null;
	var $footer 		= null;
	var $footer_parms	= null;
	var $include_no_records = null;
	var $error_norecords 	= null;
	var $query 		= null;
	var $formulas 		= null;
	var $preview_rows 	= null;
	var $preview_formulas 	= null;
	var $preview_hidecols 	= null;
	var $print_parms 	= null;
	var $zoom	 	= null;
	var $page_header_text	= null;
	var $page_header_margin	= null;
	var $page_footer_text	= null;
	var $page_footer_margin	= null;	
	
  
	function __construct(& $db) {
		parent::__construct('#__sql2excel_worksheets', 'id', $db);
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
