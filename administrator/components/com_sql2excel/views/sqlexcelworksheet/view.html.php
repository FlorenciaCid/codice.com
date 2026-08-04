<?php
/**
 * Worksheet New/Edit view
 * 
 */

// No direct access
defined( '_JEXEC' ) or die( 'Restricted access' );

jimport( 'joomla.application.component.view' );


class Sql2excelViewSqlexcelworksheet extends JView
{

	function display($tpl = null)
	{
		global $mainframe;
		
		$params 	= Sql2excelParms::getParms();

		JHTML::stylesheet( 'sql2excel.css', 'administrator/components/com_sql2excel/assets/' );
		JHTML::stylesheet( 'white.css', 'administrator/components/com_sql2excel/assets/' );
		JHTML::stylesheet( 'custom.css', 'administrator/components/com_sql2excel/assets/' );

		// Get data from the model
		$model	=& $this->getModel();	
		$sql2excel	= & $this->get( 'Data');
		

		// Header Font
		$header_parms   = $model->getHeaderParms($sql2excel->header_parms);
		$header_font_family = '';
		if ( isset($header_parms->header_font_family) )
			$header_font_family = $header_parms->header_font_family;			
		$sql2excel->header_font_family = $model->getFontTypes('header_font_family',$header_font_family);

		
		$header_font_size = 12;
		if ( isset($header_parms->header_font_size) )
			$header_font_size = $header_parms->header_font_size;
		$sql2excel->header_font_size = $model->getExcelTextSizes('header_font_size',$header_font_size);
		

		$header_font_weight = '';
		if ( isset($header_parms->header_font_weight) )
			$header_font_weight = $header_parms->header_font_weight;
		$sql2excel->header_font_weight = $model->getFontWeights('header_font_weight',$header_font_weight);

		$header_font_color = 'black';
		if ( isset($header_parms->header_font_color) )
			$header_font_color = $header_parms->header_font_color;
		$sql2excel->header_font_color = $model->getExcelColors('header_font_color',$header_font_color,'color');


		$header_font_bgcolor = '';
		if ( isset($header_parms->header_font_bgcolor) )
			$header_font_bgcolor = $header_parms->header_font_bgcolor;
		$sql2excel->header_font_bgcolor = $model->getExcelColors('header_font_bgcolor',$header_font_bgcolor);
		

		// Show Column Heading
		$sql2excel->show_colheader = JHTML::_('select.booleanlist',  'show_colheader', 'class="inputbox"', $sql2excel->show_colheader );		

		// Data Rows Font
		$data_parms   = $model->getDataParms($sql2excel->data_parms);
		$data_font_family = '';
		if ( isset($data_parms->data_font_family) )
			$data_font_family = $data_parms->data_font_family;			
		$sql2excel->data_font_family = $model->getFontTypes('data_font_family',$data_font_family);

		
		$data_font_size = 10;
		if ( isset($data_parms->data_font_size) )
			$data_font_size = $data_parms->data_font_size;
		$sql2excel->data_font_size = $model->getExcelTextSizes('data_font_size',$data_font_size);
		

		$data_font_weight = '';
		if ( isset($data_parms->data_font_weight) )
			$data_font_weight = $data_parms->data_font_weight;
		$sql2excel->data_font_weight = $model->getFontWeights('data_font_weight',$data_font_weight);

		$data_font_color = 'black';
		if ( isset($data_parms->data_font_color) )
			$data_font_color = $data_parms->data_font_color;
		$sql2excel->data_font_color = $model->getExcelColors('data_font_color',$data_font_color);


		$data_font_bgcolor = '';
		if ( isset($data_parms->data_font_bgcolor) )
			$data_font_bgcolor = $data_parms->data_font_bgcolor;
		$sql2excel->data_font_bgcolor = $model->getExcelColors('data_font_bgcolor',$data_font_bgcolor);

		$data_nr_bgcolors = 'None';
		if ( isset($data_parms->data_nr_bgcolors) )
			$data_nr_bgcolors = $data_parms->data_nr_bgcolors;
		$sql2excel->data_nr_bgcolors = $model->getDataBGcolOptions('data_nr_bgcolors',$data_nr_bgcolors, 'onChange="data_nr_bgcolors_ch()"');
		$sql2excel->data_nr_bgcolors_val = $data_nr_bgcolors;

		$data_bgcolor_1 = 'none';
		if ( isset($data_parms->data_bgcolor_1) )
			$data_bgcolor_1 = $data_parms->data_bgcolor_1;
		$sql2excel->data_bgcolor_1 = $model->getExcelColors('data_bgcolor_1',$data_bgcolor_1);

		$data_bgcolor_1_cnt = '1';
		if ( isset($data_parms->data_bgcolor_1_cnt) )
			$data_bgcolor_1_cnt = $data_parms->data_bgcolor_1_cnt;
		$sql2excel->data_bgcolor_1_cnt = $data_bgcolor_1_cnt;

		$data_bgcolor_2_cnt = '1';
		if ( isset($data_parms->data_bgcolor_2_cnt) )
			$data_bgcolor_1_cnt = $data_parms->data_bgcolor_2_cnt;
		$sql2excel->data_bgcolor_2_cnt = $data_bgcolor_2_cnt;			

		$data_bgcolor_2 = 'silver';
		if ( isset($data_parms->data_bgcolor_2) )
			$data_bgcolor_2 = $data_parms->data_bgcolor_2;
		$sql2excel->data_bgcolor_2 = $model->getExcelColors('data_bgcolor_2',$data_bgcolor_2);


		// Footer Font
		$footer_parms   = $model->getHeaderParms($sql2excel->footer_parms);
		$footer_font_family = '';
		if ( isset($footer_parms->header_font_family) )
			$footer_font_family = $footer_parms->header_font_family;			
		$sql2excel->footer_font_family = $model->getFontTypes('footer_font_family',$footer_font_family);

		
		$footer_font_size = 10;
		if ( isset($footer_parms->header_font_size) )
			$footer_font_size = $footer_parms->header_font_size;
		$sql2excel->footer_font_size = $model->getExcelTextSizes('footer_font_size',$footer_font_size);
		

		$footer_font_weight = '';
		if ( isset($footer_parms->header_font_weight) )
			$footer_font_weight = $footer_parms->header_font_weight;
		$sql2excel->footer_font_weight = $model->getFontWeights('footer_font_weight',$footer_font_weight);

		$footer_font_color = 'black';
		if ( isset($footer_parms->header_font_color) )
			$footer_font_color = $footer_parms->header_font_color;
		$sql2excel->footer_font_color = $model->getExcelColors('footer_font_color',$footer_font_color,'color');


		$footer_font_bgcolor = '';
		if ( isset($footer_parms->header_font_bgcolor) )
			$footer_font_bgcolor = $footer_parms->header_font_bgcolor;
		$sql2excel->footer_font_bgcolor = $model->getExcelColors('footer_font_bgcolor',$footer_font_bgcolor);
		

		// Print Settings
		$print_parms   = $model->getPrintParms($sql2excel->print_parms);		

		$print_left_margin = '0.75';
		if ( isset($print_parms->print_left_margin) )
			$print_left_margin = $print_parms->print_left_margin;
		$sql2excel->print_left_margin = $print_left_margin;

		$print_right_margin = '0.75';
		if ( isset($print_parms->print_right_margin) )
			$print_right_margin = $print_parms->print_right_margin;
		$sql2excel->print_right_margin = $print_right_margin;
		
		$print_top_margin = '1.0';
		if ( isset($print_parms->print_top_margin) )
			$print_top_margin = $print_parms->print_top_margin;
		$sql2excel->print_top_margin = $print_top_margin;

		$print_bot_margin = '1.0';
		if ( isset($print_parms->print_bot_margin) )
			$print_bot_margin = $print_parms->print_bot_margin;
		$sql2excel->print_bot_margin = $print_bot_margin;
		
		
		$this->assignRef('sql2excel',$sql2excel);


		
		// SQL Help Tabs
		$helpTabs = $model->getHelpTabs($params);
		$this->assignRef('helpTabs',$helpTabs);
		

		// Set toolbar items for the page
		$isNew	= ( $sql2excel->id < 1 );
		$text = $isNew ? JText::_( 'New' ) : JText::_( 'Edit' );
		$toolbarTitle = JText::_('SQL 2 Excel : Worksheets' ) . ' : ' . $text . ' : ' . JText::_('Worksheet');
		if ( !$isNew ) {
			$toolbarTitle .= ' : ' . $sql2excel->title;
		}
		JToolBarHelper::title($toolbarTitle, 'sql2excelworksheets');		
		JToolBarHelper::save();
		JToolBarHelper::apply();
		if ($isNew)  {
			JToolBarHelper::cancel();
		} else {
			// for existing items the button is renamed `close`
			JToolBarHelper::cancel( 'cancel', 'Close' );
		}
				

		$required = '&nbsp;&nbsp;<img src="components/com_sql2excel/assets/images/required.gif" alt="' . JText::_( 'Required' ) . '">';
		$this->assignRef('required',$required);


		// build the html select list for ordering
		$query =  'SELECT ordering AS value, title AS text'
			. ' FROM #__sql2excel_worksheets'
			. ' ORDER BY ordering';
			
		$extradata['ordering'] 			= JHTML::_('list.specificordering',  $sql2excel, $sql2excel->id, $query, false );

		// Published / Not Published
		$extradata['published'] 		= JHTML::_('select.booleanlist',  'published', 'class="inputbox"', $sql2excel->published );

		// Include when no records
		$extradata['include_no_records'] 	= JHTML::_('select.booleanlist',  'include_no_records', 'class="inputbox"', $sql2excel->include_no_records );

		// Column Heading Background Color
		$selCol = $sql2excel->heading_bg_col;
		if ( $selCol == '' ) { $selCol = 'grey'; }
		$headBgCol = $model->getExcelColors('heading_bg_col', $selCol);
		$extradata['heading_bg_col'] = $headBgCol;

		// Column Heading Text Color
		$selCol = $sql2excel->heading_text_col;
		if ( $selCol == '' ) { $selCol = 'black'; }
		$headTextCol = $model->getExcelColors('heading_text_col', $selCol);
		$extradata['heading_text_col'] = $headTextCol;

		// Column Heading Text Size
		$selSize = $sql2excel->heading_text_size;
		if ( $selSize == '' ) { $selSize = 10; }
		$headTextSize = $model->getExcelTextSizes('heading_text_size', $selSize);
		$extradata['heading_text_size'] = $headTextSize;

		// Max Rows
		if ( $sql2excel->preview_rows < 1 ) { $sql2excel->preview_rows = ''; }
				
		// Preview - Show Formulas?
		$selOpt = $sql2excel->preview_formulas;
		$preFormulas = $model->getFormulaOptions('preview_formulas', $selOpt);
		$extradata['preview_formulas'] = $preFormulas;
				
		// build the html select list for the group access
		$extradata['access'] 			= JHTML::_('list.accesslevel',  $sql2excel );	
		
		// Zoom
		$zoom = $model->getZoomOptions('zoom',$sql2excel->zoom);
		$extradata['zoom'] = $zoom;		

		$this->assignRef('extradata', $extradata);
				

		// Get user editor
		$editor =& JFactory::getEditor();
		$this->assignRef('editor', $editor);
				

		parent::display($tpl);
	}
}
