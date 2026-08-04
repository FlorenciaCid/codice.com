<?php
/**
* @version		$Id: menuitem.php 10707 2008-08-21 09:52:47Z eddieajau $
* @package		Joomla.Framework
* @subpackage	Parameter
* @copyright	Copyright (C) 2005 - 2008 Open Source Matters. All rights reserved. Modifications (c) 2009 Stephen Brandon, Brandon IT Consulting, All Rights Reserved.
* @license		GNU/GPL, see LICENSE.php
* Joomla! is free software. This version may have been modified pursuant
* to the GNU General Public License, and as distributed it includes or
* is derivative of works licensed under the GNU General Public License or
* other free or open source software licenses.
* See COPYRIGHT.php for copyright notices and details.
*/

// Check to ensure this file is within the rest of the framework
defined('JPATH_BASE') or die();

/**
 * Renders a menu item element
 *
 * @package 	Joomla.Framework
 * @subpackage	Parameter
 * @since		1.5
 */

class JElementMenusMenuItems extends JElement
{
	/**
	* Element name
	*
	* @access	protected
	* @var		string
	*/
	var	$_name = 'MenusMenuItems';

	function fetchElement($name, $value, &$node, $control_name)
	{
		$db				=& JFactory::getDBO();
		$multiple		= $node->attributes('multiple') ? true : false;
		$show_previous	= ( $node->attributes('previous') == 'show' );
		$disable_top	= ( $node->attributes('disable_top') == '1' );
		$menuType		= $this->_parent->get('menu_type');
		$class			= $node->attributes('class') ? 'class="'.$node->attributes('class') : 'class="inputbox';
		$size			= $node->attributes('size');

		if ( $show_previous ) {
			$class			.= ' hasTip"';
		} else {
			$class 			.= '"';
		}
		
		$names			= array(); // for calculation of "previously selected"
		$names['']		= '## ' . JText::_('Ignore') . ' ##';

		if ( $size != "" ) $size = ' size="' . $size . '" ';
		
		if (!empty($menuType)) {
			$where = ' WHERE menutype = '.$db->Quote($menuType);
		} else {
			$where = ' WHERE 1';
		}

		// load the list of menu types
		// TODO: move query to model
		$query = 'SELECT menutype, title' .
				' FROM #__menu_types' .
				' ORDER BY title';
		$db->setQuery( $query );
		$menuTypes = $db->loadObjectList();

		if ($state = $node->attributes('state')) {
			$where .= ' AND published = '.(int) $state;
		}

		// load the list of menu items
		// TODO: move query to model
		$query = 'SELECT id, parent, name, menutype, type, published ' .
				' FROM #__menu' .
				$where .
				' ORDER BY menutype, parent, ordering'
				;

		$db->setQuery($query);
		$menuItems = $db->loadObjectList();

		// establish the hierarchy of the menu
		// TODO: use node model
		$children = array();

		if ($menuItems)
		{
			// first pass - collect children
			foreach ($menuItems as $v)
			{
				$pt 	= $v->parent;
				$list 	= @$children[$pt] ? $children[$pt] : array();
				array_push( $list, $v );
				$children[$pt] = $list;
			}
		}

		// second pass - get an indent list of the items
		$list = JHTML::_('menu.treerecurse', 0, '', array(), $children, 9999, 0, 0 );

		// assemble into menutype groups
		$n = count( $list );
		$groupedList = array();
		foreach ($list as $k => $v) {
			$groupedList[$v->menutype][] = &$list[$k];
		}

		// assemble menu items to the array
		$options 	= array();
		$options[]	= JHTML::_('select.option', '', '## '.JText::_('Ignore').' ##');

		foreach ($menuTypes as $type)
		{
			if ($menuType == '')
			{
				$options[]	= JHTML::_('select.option',  '0', '&nbsp;', 'value', 'text', true);
				if ( $disable_top ) {
					$options[]	= JHTML::_('select.option',  $type->menutype, $type->title . ' ' . JText::_( 'Menu' ), 'value', 'text', true );
				} else {
					$options[]	= JHTML::_('select.option',  $type->menutype, $type->title . ' ' . JText::_( 'Menu' ), 'value', 'text' );
				}
				$names[ $type->menutype ] = $type->title;
			}
			if (isset( $groupedList[$type->menutype] ))
			{
				$n = count( $groupedList[$type->menutype] );
				for ($i = 0; $i < $n; $i++)
				{
					$item = &$groupedList[$type->menutype][$i];
					$disable = strpos($node->attributes('disable'), $item->type) !== false ? true : false;
					$itemname = $item->treename;
					if ( $item->published == 0 ) $itemname .= '&nbsp;&nbsp;[' . JText::_('unpublished') . ']';
					if ( $item->published == -2 ) $itemname .= '&nbsp;&nbsp;[' . JText::_('deleted') . ']';
					$options[] = JHTML::_('select.option',  $item->id, '&nbsp;&nbsp;&nbsp;' . $itemname, 'value', 'text', $disable );
					$names[ "" . $item->id ] = $item->treename;
				}
			}
		}

		$tooltip = '';
		if ( $show_previous ) {
			if ( is_array($value) && count($value) == 0 || !is_array( $value) && $value == '' ) {
				$tooltip = JText::_("ignore");
			}
			else if ( is_array($value) ) {
				$a = array();
				foreach ($value as $v) {
					$a[] = $names[ $v ];
				}
				$tooltip = implode( ', ', $a );
			} else {
				$tooltip = $names[ $value ];
			}
			$tooltip = JText::_("Previously selected") . '::' . $tooltip;
			$tooltip = str_replace( '&nbsp;', '', $tooltip );
		}

		if ( $multiple ) {
			$list = JHTML::_('select.genericlist',
				$options,
				''.$control_name.'['.$name.'][]',
				$class . ' multiple="multiple" size="12" ' . ($tooltip ? ' title="' . $tooltip . '"' : '') . $size,
				'value',
				'text',
				$value,
				$control_name.$name);
		} else {
			$list = JHTML::_('select.genericlist',
				$options,
				''.$control_name.'['.$name.']',
				$class . ($tooltip ? ' title="' . $tooltip . '"' : '') . $size,
				'value',
				'text',
				$value,
				$control_name.$name);
		}
		
		if ( $show_previous ) {
			$list = '<span class="editlinktip">' . $list . '</span>';
		}
		
		// check for "ignore" chosen plus others. Illegal.
		if ( is_array( $value ) and count( $value ) > 1 and $value[0] == '' ) {
			$list .= '<br /><b>' . JText::_('WARNING:') . ' ' . JText::_('Please choose either IGNORE, or a selection of other values - not both');
		}
		
		return $list;
		
	}
}