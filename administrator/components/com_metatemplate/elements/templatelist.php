<?php

// Check to ensure this file is included in Joomla!
defined('_JEXEC') or die();

/**
* @version		2.2
* @license		GNU/GPL
* @copyright	Copyright (C) 2010 Brandon IT Consulting. All rights reserved.
*/

class JElementTemplatelist extends JElement
{
	/**
	* Element type
	*
	* @access	protected
	* @var		string
	*/
	var	$_name = 'Templatelist';

	function &getTemplates() {
		require_once( JPATH_BASE . DS . 'components' . DS . 'com_templates' . DS . 'helpers' . DS . 'template.php');
		// Initialize some variables
		$db		=& JFactory::getDBO();
		$client	=& JApplicationHelper::getClientInfo(0);
		$baseDir = $client->path . DS . 'templates';

		//get template xml file info
		$rows = array();
		$rows = TemplatesHelper::parseXMLTemplateFiles($baseDir);
		return $rows;
	}

	function fetchElement($name, $value, &$node, $control_name)
	{
		$class = ( $node->attributes('class') ? 'class="'.$node->attributes('class').'"' : 'class="inputbox"' );

		$templates = $this->getTemplates();
		$options = array();
		$options[] = JHTML::_('select.option', '', '## ' . JText::_('Ignore') . ' ##');
		foreach ( $templates as $template)
		{
			$val	= $template->name;
			$options[] = JHTML::_('select.option', $template->directory, $val);
		}

		return JHTML::_('select.genericlist',  $options, ''.$control_name.'['.$name.']', $class, 'value', 'text', $value, $control_name.$name);
	}
}
