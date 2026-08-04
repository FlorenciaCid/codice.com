<?php
/**
 * @version		$Id: element.php 10381 2008-06-01 03:35:53Z pasamio $
 * @package		Joomla
 * @subpackage	Content
 * @copyright	Copyright (C) 2005 - 2008 Open Source Matters. All rights reserved.
 * @license		GNU/GPL, see LICENSE.php
 * Joomla! is free software. This version may have been modified pursuant to the
 * GNU General Public License, and as distributed it includes or is derivative
 * of works licensed under the GNU General Public License or other free or open
 * source software licenses. See COPYRIGHT.php for copyright notices and
 * details.
 */

// no direct access
defined('_JEXEC') or die('Restricted access');

jimport( 'joomla.application.component.helper');
jimport( 'joomla.application.component.model');

/**
 * MetaTemplate Component Users Model
 *
 * @package		Joomla
 * @subpackage	Content
 * @since		1.5
 */
class MetaTemplateModelUsers extends JModel
{
	/**
	 * Content data in category array
	 *
	 * @var array
	 */
	var $_list = null;

	var $_page = null;

	/**
	 * Method to get content article data for the frontpage
	 *
	 * @since 1.5
	 */
	function getList()
	{
		global $mainframe;

		if (!empty($this->_list)) {
			return $this->_list;
		}

		// Initialize variables
		$db		=& $this->getDBO();
		$filter	= null;

		// Get some variables from the request
		$option				= JRequest::getCmd( 'option' );
		$filter_order		= $mainframe->getUserStateFromRequest('userselement.filter_order',		'filter_order',		'',	'cmd');
		$filter_order_Dir	= $mainframe->getUserStateFromRequest('userselement.filter_order_Dir',	'filter_order_Dir',	'',	'word');
		$gid				= $mainframe->getUserStateFromRequest('userselement.gid',				'gid',				0,	'int');
		$filter_gid			= $mainframe->getUserStateFromRequest('userselement.filter_gid',		'filter_gid',		0,	'int');
		$limit				= $mainframe->getUserStateFromRequest('global.list.limit',				'limit', $mainframe->getCfg('list_limit'), 'int');
		$limitstart			= $mainframe->getUserStateFromRequest('userselement.limitstart',		'limitstart',		0,	'int');
		$search				= $mainframe->getUserStateFromRequest('userselement.search',			'search',			'',	'string');
		$search				= JString::strtolower($search);

		if (!$filter_order) {
			$filter_order = 'u.name';
		}
		$order = ' ORDER BY '. $filter_order .' '. $filter_order_Dir .', u.gid';
		$all = 1;

		/*
		 * Add the filter specific information to the where clause
		 */
		// Group filter
		if ($filter_gid > 0) {
			$where[] = 'u.gid = '.(int) $filter_gid;
		}

		// Only unblocked people
		$where[] = 'u.block = 0';

		// Keyword filter
		if ($search) {
			$where[] = '( LOWER( u.name ) LIKE '.$db->Quote( '%'.$db->getEscaped( $search, true ).'%', false ) . ' OR ' .
						' LOWER( u.email ) LIKE '.$db->Quote( '%'.$db->getEscaped( $search, true ).'%', false ) . 'OR ' .
						' LOWER( u.username ) LIKE '.$db->Quote( '%'.$db->getEscaped( $search, true ).'%', false ) . ')';
		}

		// Build the where clause of the content record query
		$where = (count($where) ? ' WHERE '.implode(' AND ', $where) : '');

		// Get the total number of records
		$query = 'SELECT COUNT(*)' .
				' FROM #__users AS u ' .
				$where;
		$db->setQuery($query);
		$total = $db->loadResult();

		// Create the pagination object
		jimport('joomla.html.pagination');
		$this->_page = new JPagination($total, $limitstart, $limit);

		// Get the users
		$query = 'SELECT u.*, g.name AS groupname ' .
				' FROM #__users AS u' .
				' LEFT JOIN #__core_acl_aro_groups AS g ON u.gid = g.id' .
				$where .
				$order;
		$db->setQuery($query, $this->_page->limitstart, $this->_page->limit);
		$this->_list = $db->loadObjectList();

		// If there is a db query error, throw a HTTP 500 and exit
		if ($db->getErrorNum()) {
			JError::raiseError( 500, $db->stderr() );
			return false;
		}

		return $this->_list;
	}

	function getPagination()
	{
		if (is_null($this->_list) || is_null($this->_page)) {
			$this->getList();
		}
		return $this->_page;
	}
}
?>
