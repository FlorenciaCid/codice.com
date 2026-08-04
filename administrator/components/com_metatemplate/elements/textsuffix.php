<?php

/**
 * @version		1.0
 * @license		GNU/GPL
 * @copyright	Copyright (C) 2010 Brandon IT Consulting. All rights reserved.
 */

// Check to ensure this file is included in Joomla!
defined('_JEXEC') or die();

/**
 * Allows us to set a text suffix onto a text field.
 */

class JElementTextsuffix extends JElement {
	/**
	 * Element type 
	 * 
	 * @access    protected 
	 * @var        string 
	 */
	var    $_name = 'Textsuffix'; 

	function fetchElement($name, $value, &$node, $control_name)
	{
		$class 	= ( $node->attributes('class') ? 'class="'.$node->attributes('class').'"' : 'class="text_area"' );
		$suffix	= ( $node->attributes('suffix') ? $node->attributes('suffix') : '' );
		$size	= ( $node->attributes('size') ? 'size="'.$node->attributes('size').'"' : '' );

		$value = (float) $value;
		if ($value == 0) $value = '';
		
		$ret = '<input type="text" name="' . $control_name . '[' . $name . ']" id="' .
			$control_name . $name . '" value="' . $value . '" ' . $class. ' ' . $size . ' /> ';
		$ret .= JText::_($suffix);
		return $ret;
	}

} 
