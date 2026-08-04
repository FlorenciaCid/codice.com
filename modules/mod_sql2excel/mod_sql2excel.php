<?php
/*
 * @package Joomla 1.5
 * @copyright Copyright (C) 2005 Open Source Matters. All rights reserved.
 * @license http://www.gnu.org/copyleft/gpl.html GNU/GPL, see LICENSE.php
 *
 * @module SQL 2 Excel
 * @copyright Copyright (C) Joomla-R-Us, http://Joomla-R-Us.com
 * @license http://www.gnu.org/copyleft/gpl.html GNU/GPL
 *
 * Module  : SQL 2 Excel
 * Joomla-R-Us.com
 */
 
defined('_JEXEC') or die('Restricted access');// no direct access

$queryFN = JPATH_SITE.DS.'components'.DS.'com_sql2excel'.DS.'helpers'.DS.'query.php';
if ( file_exists($queryFN) ) {

	// Check if Pro is installed
	$proFN = JPATH_SITE.DS.'components'.DS.'com_sql2excel'.DS.'views'.DS.'rtparms'.DS.'view.html.php';
	if ( file_exists($proFN) ) {
		$output = '<p>ERROR: Please upgrade to SQL 2 Excel Pro Module</p>';
	} else {

		require_once ( $queryFN );

		$db 		=& JFactory::getDBO();

		// Module Parameters
		$display_sections 	= $params->get( 'display_sections', '' );
		$hide_sections 		= $params->get( 'hide_sections', '' );
		$display_categories 	= $params->get( 'display_categories', '' );
		$hide_categories 	= $params->get( 'hide_categories', '' );
		$maxlen 		= $params->get( 'maxlen', '40' );
		$sort_by 		= $params->get( 'sort_by', 'a.created' );
		$sort_order 		= $params->get( 'sort_order', 'DESC' );
		$number_to_show		= $params->get( 'number_to_show', '5' );
		$link_to		= $params->get( 'link_to', 'download' );
		$listclass		= $params->get( 'listclass', '' );
		$showdate		= $params->get( 'showdate', '0' );
		$dateformat		= $params->get( 'dateformat', 'm/d/y' );
		$showdownloads		= $params->get( 'showdownloads', '0' );
		$preview		= $params->get( 'preview', '0' );


		// Build query
		$query = Sql2excelQuery::getBaseQuery(	"a.id, a.link_title, a.count, UNIX_TIMESTAMP(a.created) as utime, count(*) as ws_cnt", 
							null, 
							'GROUP BY a.id, a.link_title',
							$sort_by . " " . $sort_order . ' LIMIT 0, ' . $number_to_show,
							$display_sections,
							$hide_sections,
							$display_categories,
							$hide_categories);

		$db->setQuery( $query );
		$workbooks = $db->loadObjectList();

		$output = '<div id="sql2excel-module">';
		if (!empty($workbooks)) {
			if ( trim($listclass) != '' ) {
				$output .= '<ul class="' . trim($listclass) . '">';
			} else {
				$output .= '<ul>';
			}
			foreach ($workbooks as $value) {
				$dltitle = $value->link_title;
				if ( strlen($dltitle) > $maxlen )  {
					$dltitle = substr($dltitle,0,$maxlen) . '...';
				}
				$target = '';	        	        
				if ( $preview == 'inline' ) {
					$url = 'index.php?option=com_sql2excel&controller=preview&task=popup&id='.$value->id;
				} elseif ( $preview == 'inlinewt' )  {
					$url = 'index.php?option=com_sql2excel&view=pre&id='.$value->id;
				} elseif ( $preview == 'popup' )  {
					$url = 'index.php?option=com_sql2excel&controller=preview&task=popup&id='.$value->id;
					$target = ' target="_NEW" ';
				} elseif ( $preview == 'popupwt' )  {
					$url = 'index.php?option=com_sql2excel&view=pre&id='.$value->id;
					$target = ' target="_NEW" ';	        
				} else {
					$url = 'index.php?option=com_sql2excel&controller=download&task=dl&id='.$value->id;
				}

				$linkDownloadB = '<a href="'. JRoute::_($url).'"' . $target . '>';				
				$linkDownloadE ='</a>';
				if ( $showdate ) {
					$linkDownloadE .=' <span class="small">[' . date($dateformat, $value->utime) . ']</span>';
				} 				
				if ( $showdownloads ) {
					$linkDownloadE .=' <span class="small">[' . $value->count . ']</span>';
				} 	        
				$output .= '<li>' . $linkDownloadB . $dltitle . $linkDownloadE . '</li>';
			}
			$output .= '</ul>';	
		}
		$output .= '</div>';
	}
} else {
	$output = '<p>ERROR: Could not locate SQL 2 Excel Component</p>';
}

require(JModuleHelper::getLayoutPath('mod_sql2excel'));
?>