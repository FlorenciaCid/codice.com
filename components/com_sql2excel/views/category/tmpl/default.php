<?php

/*
 * @component SQL 2 Excel Pro Component
 * @copyright Copyright (C) Joomla-R-Us, joomla-r-us.com
 * @license http://www.gnu.org/licenses/gpl-3.0.html GNU/GPLv3
 *
 * Original code by Jan Pavelka (www.phoca.cz) 
 * Adapted by Joomla-R-Us for SQl 2 Excel Pro
 *
 */

/*
 * @package Joomla 1.5
 * @copyright Copyright (C) 2005 Open Source Matters. All rights reserved.
 * @license http://www.gnu.org/copyleft/gpl.html GNU/GPL, see LICENSE.php
 *
 * @component Phoca Component
 * @copyright Copyright (C) Jan Pavelka www.phoca.cz
 * @license http://www.gnu.org/copyleft/gpl.html GNU/GPL
 */ 
 
// no direct access
defined('_JEXEC') or die('Restricted access'); 

global $mainframe;

if ( $this->show_page_title ) : ?>
	<div class="componentheading<?php echo $this->cmpparams->get( 'pageclass_sfx' ); ?>">
		<?php echo $this->cmpparams->get('page_title'); ?>
	</div>
<?php endif; ?>

<div id="sql2excel-category-container"><?php

if (!empty($this->section[0])) {
	// Append section to pathway
	$mainframe->appendPathWay($this->section[0]->title, JRoute::_('index.php?option=com_sql2excel&view=section&id=' . $this->section[0]->id . ':' . $this->section[0]->alias . '&Itemid=' . JRequest::getVar('Itemid', 1, 'get', 'int')));	

	echo '<div class="sql2excel-category"><div class="sql2excel-top"><a title="'.JText::_('Section').'" href="'. JRoute::_('index.php?option=com_sql2excel&view=section&id='.$this->section[0]->id.':'.$this->section[0]->alias.'&Itemid='. JRequest::getVar('Itemid', 1, 'get', 'int')).'" >'.JHTML::_('image', 'components/com_sql2excel/assets/images/up.png', JText::_('Up'),'border=0').  '</a></div>';
} else {
	echo '<div class="sql2excel-category"><div class="sql2excel-top"></div>';
}

if (!empty($this->category[0])) {
	// Append category to pathway
	$mainframe->appendPathWay($this->category[0]->title, JRoute::_('index.php?option=com_sql2excel&view=category&id=' . $this->category[0]->id . '&Itemid=' . JRequest::getVar('Itemid', 1, 'get', 'int')));	


	echo '<h3>'.$this->category[0]->title. '</h3>';


	// Description
	echo '<div class="contentpane'.$this->cmpparams->get( 'pageclass_sfx' ).'">';
	if ( $this->show_cat_descr && (isset($this->category[0]->description) && $this->category[0]->description != '' )) {
		echo '<div class="contentdescription'.$this->cmpparams->get( 'pageclass_sfx' ).'">';
		if ( isset($this->tmpl['image']) ) {
			echo $this->tmpl['image'];
		}
		echo $this->category[0]->description
			.'</div><p>&nbsp;</p>';
	}
	echo '</div>';
	

	echo '<form action="'.$this->request_url.'" method="post" name="adminForm">';
	echo '<table width="100%">';	
	if (!empty($this->workbooks)) {	
		foreach ($this->workbooks as $valueDoc) {
		
				echo '<tr><td colspan="3" class="textonly"><div class="description">';
				//echo $valueDoc->description;
				echo '</div></td></tr>' . "\n";
								
				if ($this->paramstmpl['display_downloads'] == 1) {
					$details .= '<div>'.JText::_('Downloads').': '.$valueDoc->hits.' x</div>';
				}
				

				// DESCRIPTION
				$classMiddle 			= 'class="wbdownload"';
				$descriptionOutputTop 		= '';
				$descriptionOutputBottom 	= '';
				$descriptionOutputOverlib	= '';
				
				if ($valueDoc->description != '' && $valueDoc->description != '<p>&nbsp;</p>' && $valueDoc->description != '<p></p>' && $valueDoc->description != '<br />') {
					
					if ($this->paramstmpl['display_description'] == 1 ) {
						$descriptionOutputTop 		= '<tr><td colspan="3">'.$valueDoc->description.'</td>';
						$classMiddle 				= 'class="wbdownload"';
					}
					if ($this->paramstmpl['display_description'] == 2 ) {	
						$descriptionOutputBottom 	= '<tr><td class="wbdownload" colspan="3">'.$valueDoc->description.'</td>';
						$classMiddle 				= '';
					}
					
					if ($this->paramstmpl['display_description'] == 3  ) {	
						$details .= '<div>'.JText::_('Description').':<br />'.$valueDoc->description.'</div>';
						$classMiddle 				= 'class="wbdownload"';
					}
				}				
				
				$fn = $valueDoc->filename;
				if ( strlen($fn) > 4 ) {
					if ( substr(strtolower($fn),strlen($fn)-4) != '.xls' ) {
						$fn .= '.xls';
					}
				}				
				
				$displayNameHead = '';
				if ( $this->link_mode == 2 ) {
					$displayName = $valueDoc->title;
				} elseif( $this->link_mode == 3 ) {	
					$displayName = $fn;
				} elseif( $this->link_mode == 4 ) {	
					$displayName = $valueDoc->link_title . ' : [' . $fn . ']';
				} elseif( $this->link_mode == 5 ) {	
					$displayName = $valueDoc->title . ' : [' . $fn . ']';
				} elseif( $this->link_mode == 6 ) {	
					$displayName = $fn . ' : ' . $valueDoc->title;	
				} elseif( $this->link_mode == 7 ) {	
					$displayName = $fn . ' : ' . $valueDoc->link_title;					
				} else {	
					$displayName = $valueDoc->link_title;
				}

				$linkDownloadB = '<a href="' . JRoute::_($valueDoc->download_url[0]) . '" ' . $valueDoc->download_url[1] . '>';
				$linkDownloadE ='</a>';
				
			
				// OUTPUT
				echo $descriptionOutputTop;
				echo '<tr><td width="90%" '.$classMiddle.'>'.$displayNameHead.'<div class="sql2excel-document">';
				echo $linkDownloadB;
				echo $displayName;
				echo $linkDownloadE;
				
								
				echo '</div></td>' . "\n";
				echo '<td '.$classMiddle.'>';
				if ($this->previewButton == 1) {
					$linkPreviewB = '<a href="' . JRoute::_($valueDoc->preview_url[0]) . '" ' . $valueDoc->preview_url[1] . '>';
					$linkPreviewE ='</a>';
					echo '<div class="sql2excelpreview"><div>';
					echo $linkPreviewB;
					echo JText::_('Preview');
					echo $linkPreviewE;					
					//echo '<a href="#">'. JText::_('Preview').'</a>';
					echo '</div></div>';
				}	
				echo 	'</td>' . "\n";
				if ( $this->downloadButton == 1) {
					echo '<td '.$classMiddle.'><div class="wb-download"><div>';
					echo $linkDownloadB;
					echo JText::_('Download');
					echo $linkDownloadE;
					echo '</div></div></td>' . "\n";
				}
				echo '</tr>' . "\n";
				echo $descriptionOutputBottom;
		}
	}
	echo '</table>';
	

	if (count($this->workbooks)) {
		echo '<div class="sql2excel-pagination"><center>';
		if ($this->cmpparams->get('show_pagination_limit')) {
			
			echo '<div style="margin:0 10px 0 10px;display:inline;">'
				.JText::_('Display Num') .'&nbsp;'
				.$this->tmpl['pagination']->getLimitBox()
				.'</div>';
		}
		
		if ($this->cmpparams->get('show_pagination')) {
		
			echo '<div style="margin:0 10px 0 10px;display:inline;" class="sectiontablefooter'.$this->cmpparams->get( 'pageclass_sfx' ).'" >'
				.$this->tmpl['pagination']->getPagesLinks()
				.'</div>'
			
				.'<div style="margin:0 10px 0 10px;display:inline;" class="pagecounter">'
				.$this->tmpl['pagination']->getPagesCounter()
				.'</div>';
		}
		echo '</center></div>';
	}
	
	echo '</form>';
	
} else {
	echo '<h3>&nbsp;</h3>';
}
echo '</div></div>';

?>
