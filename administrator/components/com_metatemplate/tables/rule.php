<?php
/**
 * Rule table class
 * 
 * @subpackage Components
 * @license		GNU/GPL
 * @copyright	Copyright (C) 2010 Brandon IT Consulting. All rights reserved.
 */

// No direct access
defined( '_JEXEC' ) or die( 'Restricted access' );

/**
 * MetaTemplate Table Rule class
 *
 * @subpackage Components
 */
class TableRule extends JTable
{
	/**
	 * Primary Key
	 *
	 * @var int
	 */
	var $id = null;

	/**
	 * @var string
	 */
	var $title = null;

	/**
	 * @var string
	 */
	var $comments = null;

	/**
	 * @var string
	 */
	var $rule = null;

	/**
	 * @var int
	 */
	var $ordering = null;

	/**
	 * @var int
	 */
	var $published = null;
	
	/**
	 * @var string
	 */
	var $params = null;
	
	
	/** 
	 * Constructor 
	 * 
	 * @param database Database object 
	 */ 
	function __construct( &$db ) 
	{ 
		parent::__construct('#__metatemplaterule', 'id', $db);
	} 

	/** 
	 * Validation 
	 * 
	 * @return boolean True if buffer is valid
	 */ 
	function check() 
	{ 
		if(!$this->title) 
		{ 
			$this->setError(JText::_('Your rule must contain a title'));
			return false; 
		}
		return true;
	}
	
	function bind($array, $ignore = '')
	{
		if (key_exists( 'params', $array ) && is_array( $array['params'] ))
		{
			$registry = new JRegistry();
			$registry->loadArray($array['params']);
			$array['params'] = $registry->toString();
		}

		return parent::bind($array, $ignore);
	}
	
	
}