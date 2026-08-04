<?php
/**
 * Rule Model for MetaTemplate Component
 *
 * 
 * @package    MetaTemplate
 * @subpackage Components
 * @license		GNU/GPL
 * @copyright	Copyright (C) 2010 Brandon IT Consulting. All rights reserved.
 */


// No direct access
defined( '_JEXEC' ) or die( 'Restricted access' );

jimport('joomla.application.component.model');

/**
 * Rule Layout Model
 *
 */
class MetatemplateModelRule extends JModel
{
	/**
	 * Constructor that retrieves the ID from the request
	 *
	 * @access	public
	 * @return	void
	 */
	function __construct()
	{
		parent::__construct();

		$array = JRequest::getVar('cid',  0, '', 'array');
		$this->setId((int)$array[0]);
	}

	/**
	 * Method to set the layout identifier
	 *
	 * @access	public
	 * @param	int Layout identifier
	 * @return	void
	 */
	function setId($id)
	{
		// Set id and wipe data
		$this->_id		= $id;
		$this->_data	= null;
	}

	/**
	 * Method to get a layout
	 * @return object with data
	 */
	function &getData()
	{
		// Load the data
		if (empty( $this->_data )) {
			$query = ' SELECT * FROM #__metatemplaterule '.
					'  WHERE id = '.$this->_id;
			$this->_db->setQuery( $query );
			$this->_data = $this->_db->loadObject();
		}
		if (!$this->_data) {
			$this->_data = new stdClass();
			$this->_data->id = 0;
			$this->_data->title = null;
			$this->_data->comments = null;
			$this->_data->rule = null;

			$this->_data->published = 1;
			$this->_data->params = null;
		}

		return $this->_data;
	}
	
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
	
	function getDefaultTemplate() {
		$db =& JFactory::getDBO();

		// Get the current default template
		$query = ' SELECT template '
				.' FROM #__templates_menu '
				.' WHERE client_id = 0 '
				.' AND menuid = 0 ';
		$db->setQuery($query);
		return $db->loadResult();
	}
	
	function getSystemAssignedTemplates()
	{
		$db =& JFactory::getDBO();

		// check if template is assigned
		$query = 'SELECT tm.template, m.name, m.menutype' .
				' FROM #__templates_menu tm, #__menu m ' .
				' WHERE tm.client_id = 0' .
				' AND tm.menuid <> 0' .
				' AND tm.menuid = m.id';
		$db->setQuery($query);
		$results = $db->loadAssocList();
		$r = array();
		foreach ($results as $result) {
			$t = $result['template'];
			if ( array_key_exists( $t, $r )) {
				$array = $r[$t];
			} else {
				$array = array();
			}
			$array[] = $result;
			$r[$t] = $array;
		}
		return $r;
	}
	
	/**
	 * Method to store a record
	 *
	 * @access	public
	 * @return	boolean	True on success
	 */
	function store()
	{	
		$row =& $this->getTable();

		$data = JRequest::get( 'post', JREQUEST_ALLOWRAW );

		// Bind the form fields to the layout table
		if (!$row->bind($data)) {
			$this->setError($this->_db->getErrorMsg() . "(binding)");
			return false;
		}

		// if new item, order last in appropriate group
		if (!$row->id) {
			$row->ordering = $row->getNextOrder();
		}

		// Make sure the layout record is valid
		if (!$row->check()) {
			$this->setError($this->_db->getErrorMsg() . $row->getError());
			return false;
		}

		// Store the table to the database
		if (!$row->store()) {
			$this->setError( $row->getErrorMsg() . "(storing)");
			return false;
		}

		// store default template
		$defaulttemplate = $data['defaulttemplate'];
		$olddefaulttemplate = $data['olddefaulttemplate'];
		if ( $defaulttemplate != $olddefaulttemplate ) {
			$db		=& JFactory::getDBO();
			$query = 'DELETE FROM #__templates_menu where menuid = 0 and client_id = 0; ';
			$db->execute($query);
			$query = 'INSERT INTO #__templates_menu (template, menuid, client_id ) VALUES ( '
			 	. $db->Quote( $db->getEscaped( $defaulttemplate ) )
				. ', 0, 0 )';
			$db->execute($query);
	//		exit("executed " . print_r($db, true));
		}
		return $row->id;
	}

	/**
	 * Method to delete record(s)
	 *
	 * @access	public
	 * @return	boolean	True on success
	 */
	function delete()
	{
		$cids = JRequest::getVar( 'cid', array(0), 'post', 'array' );

		$row =& $this->getTable();

		if (count( $cids )) {
			foreach($cids as $cid) {
				if (!$row->delete( $cid )) {
					$this->setError( $row->getErrorMsg() );
					return false;
				}
			}
		}
		return true;
	}
	
	/**
	 * Method to (un)publish a rule
	 *
	 * @access	public
	 * @return	boolean	True on success
	 */
	function publish($cid = array(), $publish = 1)
	{
		if (count( $cid ))
		{
			JArrayHelper::toInteger($cid);
			$cids = implode( ',', $cid );

			$query = 'UPDATE #__metatemplaterule'
				. ' SET published = '.(int) $publish
				. ' WHERE id IN ( '.$cids.' )';
			;
			$this->_db->setQuery( $query );
			if (!$this->_db->query()) {
				$this->setError($this->_db->getErrorMsg());
				return false;
			}
		}

		return true;
	}
	
	/**
	 * Method to move a rule
	 *
	 * @access	public
	 * @return	boolean	True on success
	 * @since	1.5
	 */
	function move($direction)
	{
		$row =& $this->getTable();

		if (!$row->load($this->_id)) {
			$this->setError($this->_db->getErrorMsg());
			return false;
		}

		if (!$row->move( $direction )) {
			$this->setError($this->_db->getErrorMsg()); // actually this always fails - bug in Joomla.
			return false;
		}

		return true;
	}

	/**
	 * Method to move a weblink
	 *
	 * @access	public
	 * @return	boolean	True on success
	 * @since	1.5
	 */
	function saveorder($cid = array(), $order)
	{
		$row =& $this->getTable();

		// update ordering values
		for( $i=0; $i < count($cid); $i++ )
		{
			$row->load( (int) $cid[$i] );

			if ($row->ordering != $order[$i])
			{
				$row->ordering = $order[$i];
				if (!$row->store()) {
					$this->setError($this->_db->getErrorMsg());
					return false;
				}
			}
		}

		$row->reorder();

		return true;
	}
	

}