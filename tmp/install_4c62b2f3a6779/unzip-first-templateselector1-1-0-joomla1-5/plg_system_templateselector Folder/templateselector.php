<?php
/**
 * 			plg System Template Selector
 * @version	 	1.0.1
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
defined('_JEXEC') or die('Restricted access');

jimport( 'joomla.plugin.plugin' );

class  plgSystemTemplateSelector extends JPlugin
{

	function plgSystemTemplateSelector(& $subject, $config)
	{
		parent::__construct($subject, $config);

	}

	function onAfterInitialise()
	{
		$mainframe = & JFactory::getApplication();

		if($mainframe->isAdmin()){
			return;
		}

		$directory = $mainframe->getUserStateFromRequest('templateSelector', 'templatedirectory', '', 'cmd');

		if(empty($directory)){
			return;
		}

		if($mainframe->getTemplate() != $directory && file_exists(JPATH_THEMES. DS. $directory)){
			$mainframe->setTemplate($directory);
		}
	}



}