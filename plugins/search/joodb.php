<?php
/**
*
* Plugin to search in all active JooDB databases usins the Joomla sitesearch
*
* @package		JooDatabase - http://joodb.feenders.de
* @copyright	Copyright (C) Computer - Daten - Netze : Feenders. All rights reserved.
* @license		GNU/GPL, see LICENSE.php
* @author		Dirk Hoeschen (hoeschen@feenders.de)
**/

// no direct access
defined( '_JEXEC' ) or die( 'Restricted access' );

$mainframe->registerEvent( 'onSearch', 'plgSearchJoodb' );
$mainframe->registerEvent( 'onSearchAreas', 'plgSearchJoodbAreas' );

JPlugin::loadLanguage( 'com_joodb' );

/**
 * @return array An array of search areas
 */
function &plgSearchJoodbAreas()
{
	static $areas = array(
		'joodb' => 'Databases'
	);
	return $areas;
}

/**
* Weblink Search method
* @param string Target search string
* @param string mathcing option, exact|any|all
* @param string ordering option, newest|oldest|popular|alpha|category
 * @param mixed An array if the search it to be restricted to areas, null if search all
 */
function plgSearchJoodb( $text, $phrase='', $ordering='', $areas=null )
{
	$db		=& JFactory::getDBO();

	global $mainframe;

	// skip if not selected
	if (is_array( $areas )) {
		if (!array_intersect( $areas, array_keys( plgSearchJoodbAreas() ) )) {
			return array();
		}
	}

	$pluginParams = new JParameter( $plugin->params );
	$limit = $pluginParams->def( 'search_limit', 50 );

	$text = trim( $text );
	if ($text == '') {
		return array();
	}

	// get the enabled joodb-databases
	$db->setQuery('SELECT * FROM `#__joodb` WHERE published=1;');
	$databases = $db->loadObjectList();

	// try to find correspondending menu item
	$component =& JComponentHelper::getComponent('com_joodb');
	$menus	= &JApplication::getMenu('site', array());
	$mitems	= $menus->getItems('componentid', $component->id);

	$allrows = array();
	foreach ($databases as $joodb) {

		// find the first correspondending menu item for routing
		$mItemid = 0;
		if ($mitems) {
	 		foreach ($mitems AS $mitem) {
				$params = new JParameter($mitem->params);
				if ($joodb->id == $params->get('joobase')) {
					$mItemid = $mitem->id;
					break;
				}
	 		}
		}

		$wheres 	= array();
		switch ($phrase) {
		case 'exact':
			$qtext = $db->Quote( $db->getEscaped( $text, true ), false );
			$wheres 	= array();
			$wheres[] 	= 'c.'.$joodb->ftitle.' LIKE '.$qtext;
			$wheres[] 	= 'c.'.$joodb->fcontent.' LIKE '.$qtext;
			if (!empty($joodb->fabstract)) $wheres[] 	= 'c.'.$joodb->fabstract.' LIKE '.$qtext;
			$where 		= '(' . implode( ') OR (', $wheres ) . ')';
			break;
		case 'all':
			$qtext		= $db->Quote( '%'.$db->getEscaped( $text, true ).'%', false );
			$wheres[] 	= 'c.'.$joodb->ftitle.' LIKE '.$qtext;
			$wheres[] 	= 'c.'.$joodb->fcontent.' LIKE '.$qtext;
			if (!empty($joodb->fabstract)) $wheres[] 	= 'c.'.$joodb->fabstract.' LIKE '.$qtext;
			$where 		= '(' . implode( ') OR (', $wheres ) . ')';
			break;
		case 'any':
		default:
			$words 	= explode( ' ', $text );
			foreach ($words as $word)
			{
				$word		= $db->Quote( '%'.$db->getEscaped( $word, true ).'%', false );
				$wheres2 	= array();
				$wheres2[] 	= 'c.'.$joodb->ftitle.' LIKE '.$word;
				$wheres2[] 	= 'c.'.$joodb->fcontent.' LIKE '.$word;
				if (!empty($joodb->fabstract)) $wheres2[] 	= 'c.'.$joodb->fabstract.' LIKE '.$word;
				$wheres[]	= '(' . implode( ') OR (', $wheres2 ) . ')';
			}
			$where 	= '(' . implode( ') OR (' , $wheres ) . ')';
			break;
		}

		switch ( $ordering ){
		case 'oldest':
			$order = (!empty($joodb->fdate)) ?  'c.'.$joodb->fdate.' ASC' :  'c.'.$joodb->fid.' ASC';
			break;
		case 'newest':
			$order = (!empty($joodb->fdate)) ?  'c.'.$joodb->fdate.' DESC' :  'c.'.$joodb->fid.' DESC';
			break;
		case 'alpha':
			$order = 'c.'.$joodb->ftitle.' ASC';
			break;
		case 'category':
		case 'popular':
		default:
			$order = 'c.'.$joodb->fid.' ASC';
		}

		$query = 'SELECT c.'.$joodb->fid.' AS id, c.'.$joodb->ftitle.' AS title, c.'.$joodb->fcontent.' AS text ';
		if (!empty($joodb->fdate)) $query .=',  c.'.$joodb->fdate.' AS created ';
		$query .= ' FROM '.$joodb->table.' AS c '
				.' WHERE ('. $where .') '
				.' GROUP BY c.'.$joodb->fid.' ORDER BY '. $order;
		$db->setQuery( $query, 0, $limit );

		$rows = $db->loadObjectList();
 		if ($mItemid>0) {
 			$mItemid = "&Itemid=".$mItemid;
 			$titlelink = "index.php?option=com_joodb&view=article&id=";
 		} else {
 			$mItemid = "";
 			$titlelink = "index.php?option=com_joodb&joobase=".$joodb->id.":".JFilterOutput::stringURLSafe($joodb->name)."&view=article&id=";
 		}
 		$section = Jtext::_('Database').': '.$joodb->name;
		foreach($rows as $row) {
			$row->section = $section;
			$row->href = JRoute::_($titlelink.$row->id.':'.JFilterOutput::stringURLSafe($row->title).$mItemid);
			array_push($allrows,$row);
		}
	}

	return $allrows;
}
