<?php

/**
 * 
 * @package    MetaTemplate
 * @subpackage Components
 * @license		GNU/GPL
 * @copyright	Copyright (C) 2010 Brandon IT Consulting. All rights reserved.
 */

// Check to ensure this file is included in Joomla!
defined('_JEXEC') or die( 'Restricted access' );

jimport('joomla.application.component.model');

/**
 * MetaTemplate Component Rules Model
 * Gets an array of rules, in order, to be processed by the helper.
 *
 * to use this, need to:
 * 1 - instantiate model: require_once("models/rules.php"); $model =& JModel::getInstance("rules","MetatemplateModel");
 * 2 - $rules	=& $model->get('data');
 */
class MetatemplateModelRules extends JModel
{
	/**
	 * Rules data array
	 *
	 * @var array
	 */
	var $_data = null;


	function __construct()
	{
		parent::__construct();
	}

	/**
	 * Method to get rule item data
	 *
	 * @access public
	 * @return array
	 */
	function getData()
	{
		if (empty($this->_data))
		{
			$query = $this->_buildQuery();
			$this->_data = $this->_getList($query);
		}

		return $this->_data;
	}

	function _buildQuery()
	{
		$query = 'SELECT r.*'
			.' FROM #__metatemplaterule AS r'
			.' WHERE r.published = 1'
			.' ORDER BY r.ordering';

		return $query;
	}
}
