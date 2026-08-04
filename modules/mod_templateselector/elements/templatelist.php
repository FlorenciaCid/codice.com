<?php
/**
 * 			Element Template List
 * @version	 	1.0.0
 * @package		Template Selector
 * @copyright		Copyright (C) 2009 Joomler!.net. All rights reserved.
 * @license		http://www.gnu.org/licenses/gpl-2.0.html GNU/GPL
 *
 * @author		Joomler!.net  joomlers@gmail.com
 * @link 			http://www.joomler.net/
 */

/**
* @package		Joomla
* @copyright		Copyright (C) 2005 - 2008 Open Source Matters. All rights reserved.
* @license		GNU/GPL
*/

// no direct access
defined('_JEXEC') or die( 'Restricted access' );

class JElementTemplateList extends JElement
{
	/**
	 * Element name
	 *
	 * @access	protected
	 * @var		string
	 */
	var	$_name = 'TemplateList';

	function fetchElement($name, $value, &$node, $control_name)
	{
		$fieldName	= $control_name.'['.$name.']';

		require_once JPATH_SITE. DS. 'administrator'. DS. 'components'. DS. 'com_templates'. DS. 'helpers'. DS. 'template.php';

		$rows = TemplatesHelper::parseXMLTemplateFiles(JPATH_SITE. DS. 'templates');
		if(count($rows) < 1){
			return '';
		}

		$attribs = '';
		$form = '';
		$javascript = '';

		$js = 'var assignText=function(from){if(from.options[0].selected)document.getElementById(\''. $control_name. $name. '\').value=\'\';var selected = Array();for(var i=1; i < from.options.length; i++){if(from.options[i].selected)selected.push(from.options[i].value);}if(selected.length > 0)document.getElementById(\''. $control_name. $name. '\').value=selected.join(\',\');};';
		$javascript = ' onclick="'. $js. 'assignText(this)"';
		$form = '<input type="hidden" name="'. $control_name. '['. $name. ']"  value="'. $value. '" id="'. $control_name.$name. '" readonly="readonly"/><br />';

		$attribs = ' multiple="multiple"';
		$value = explode(',', $value);
		$fieldName = 'templatesselector';

		$options = array();

		$options[] = JHTML::_('select.option', '', JText::_('All templates'), 'directory', 'name');
		if(count($rows) > 0){
			$options = array_merge($options, $rows);
		}

		return $form. JHTML::_('select.genericlist', $options, 'templatesselector', $attribs. $javascript, 'directory', 'name', $value);
	}
}
