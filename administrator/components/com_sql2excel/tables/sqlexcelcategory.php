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

class TableSqlexcelcategory extends JTable
{  
	// #__sql2excel_categories
	var $id 		= null;
	var $parent_id 		= null;
	var $section 		= null;	
	var $title 		= null;
	var $alias 		= null;
	var $description	= null;
	var $published		= null;
	var $checked_out	= null;
	var $checked_out_time	= null;
	var $ordering 		= null;
	var $access		= null;
	var $count 		= null;
	
	
	function __construct(& $db) {
		parent::__construct('#__sql2excel_categories', 'id', $db);
	}
	
	function check()
	{
		// Make sure the section has a title specified
		if (trim( $this->title ) == '') {
			$this->setError( JText::_( 'The category must have a title') );
			return false;
		}

		// Make sure we do have an alias
		if(empty($this->alias)) {
			$this->alias = $this->title;
		}

		// Make alias URL safe
		$this->alias = JFilterOutput::stringURLSafe($this->alias);
		$this->alias = str_replace('-','',$this->alias);
		if($this->alias == '') {
		   $datenow =& JFactory::getDate();
		   $this->alias = $datenow->toFormat("%Y-%m-%d-%H-%M-%S");
		}
		return true;
	}
}
?>
