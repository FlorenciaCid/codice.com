<?php 
/*
 * @component SQL 2 Excel Component
 * @copyright Copyright (C) Joomla-R-Us, joomla-r-us.com
 * @license http://www.gnu.org/licenses/gpl-3.0.html GNU/GPLv3
 */
 
defined('_JEXEC') or die('Restricted access'); 
jimport ( 'joomla.html.pane');
$myTabs = & JPane::getInstance ( 'tabs' );

?>

<?php JHTML::_('behavior.tooltip'); ?>

<script type="text/javascript" src="<?php echo JURI::base(); ?>components/com_sql2excel/assets/js/yetii-min.js"></script>
<script type="text/javascript" src="<?php echo JURI::base(); ?>components/com_sql2excel/assets/js/required.js"></script>

<script language="javascript" type="text/javascript">

		function reverse(input) {
			text = "";
			str = input;
			for (i = 0; i <= str.length; i++)
				text = str.substring(i, i+1) + text;
			return text;
		}

		function trim(stringToTrim) {
			return stringToTrim.replace(/^\s+|\s+$/g,"");
		}

		function submitbutton(pressbutton, parent_id) {
			var form = document.adminForm;
			if (pressbutton == 'cancel') {
				var queryStr = form.query.value;
				queryStr = queryStr.replace(/\r\n/g,"@~@");
				queryStr = queryStr.replace(/\n/g,"@~@");
				form.query.value = reverse(queryStr);			
				submitform( pressbutton );
				return;
			}
			
			if ( !trim(form.title.value) ) {
				alert("<?php echo JText::_( 'Worksheet must have a title', true ); ?>");
			} else {
				var msg = trim(form.error_norecords.value);
				if ( msg && msg.length > 255 ) {
					alert("<?php echo JText::_( 'NO_RECORDS_MAXLENGTH', true ); ?>");
				} else {
					getHeaderFooterParms("header");
					getDataParms();
					getHeaderFooterParms("footer");
					getPrintParms();

					var queryStr = form.query.value;
					queryStr = queryStr.replace(/\r\n/g,"@~@");
					queryStr = queryStr.replace(/\n/g,"@~@");
					form.query.value = reverse(queryStr);
					submitform(pressbutton);
				}
			}
		}
		
		
		function getHeaderFooterParms(headfoot)
		{
			var parmStr = "";
			var itemH = document.getElementById(headfoot + "_font_family");
			parmStr = itemH.value;
			itemH = document.getElementById(headfoot + "_font_size");
			parmStr = parmStr + "," + itemH.value;
			itemH = document.getElementById(headfoot + "_font_weight");
			parmStr = parmStr + "," + itemH.value;
			itemH = document.getElementById(headfoot + "_font_color");
			parmStr = parmStr + "," + itemH.value;
			itemH = document.getElementById(headfoot + "_font_bgcolor");
			parmStr = parmStr + "," + itemH.value;	

			if ( headfoot == "header" ) {
				document.adminForm.header_parms.value = parmStr;
			} else {
				document.adminForm.footer_parms.value = parmStr;
			}
		}

		function getDataParms()
		{
			var parmStr = "";
			var itemH = document.getElementById("data_font_family");
			parmStr = itemH.value;
			itemH = document.getElementById("data_font_size");
			parmStr = parmStr + "," + itemH.value;
			itemH = document.getElementById("data_font_weight");
			parmStr = parmStr + "," + itemH.value;
			itemH = document.getElementById("data_font_color");
			parmStr = parmStr + "," + itemH.value;
			itemH = document.getElementById("data_nr_bgcolors");
			parmStr = parmStr + ",None,none,1,none,1";	
			document.adminForm.data_parms.value = parmStr;
		}
		

		function getPrintParms()
		{
			var parmStr = "";			
			var itemH = document.getElementById("print_left_margin");
			var itemV = itemH.value;
			itemV = itemV.replace(/,/g,".");
			parmStr = itemV;
			itemH = document.getElementById("print_right_margin");
			itemV = itemH.value;
			itemV = itemV.replace(/,/g,".");
			parmStr = parmStr + "," + itemV;			
			itemH = document.getElementById("print_top_margin");
			itemV = itemH.value;
			itemV = itemV.replace(/,/g,".");
			parmStr = parmStr + "," + itemV;			
			itemH = document.getElementById("print_bot_margin");
			itemV = itemH.value;
			itemV = itemV.replace(/,/g,".");
			parmStr = parmStr + "," + itemV;						
			document.adminForm.print_parms.value = parmStr + ",0,0,0,0,0";
		}

		
		</script>

		<form action="index.php" method="post" name="adminForm">

		<div class="col60">
		
<?php
		echo $myTabs->startPane( "mytabs" );
		 		 
		// Start the Tab1 definition
     		echo $myTabs->startPanel(JText::_('Main'),"tab1-id")
?>
			<div class="clr"></div>
			<fieldset class="adminform">
				<legend><?php echo JText::_( 'General' ); ?></legend>

					<table class="admintable">
					<tr>
						<td class="key">
							<label for="title" class="hasTip" title="<?php echo JText::_( 'Title' ); ?> :: <?php echo JText::_( 'WS_TITLE_DESCR' ); ?>">
								<?php echo JText::_( 'Title' ); ?>:
							</label>
						</td>
						<td colspan="2">
							<input class="text_area" type="text" name="title" id="title" value="<?php echo $this->sql2excel->title; ?>" size="50" maxlength="255" onKeyUp="check_required('title_req_div',this);" /><div id="title_req_div" style="display: inline;"><?php if ( $this->sql2excel->title == "" ) { echo $this->required; } ?></div>
						</td>
					</tr>
					<tr>
						<td class="key" >
							<label id="sheetname" for="sheetname" class="hasTip" title="[<?php echo JText::_( 'Optional' ); ?>] <?php echo JText::_( 'Sheet Name' ); ?> :: <?php echo JText::_( 'WS_SHEETNAME_DESCR' ); ?>">
								<?php echo JText::_( 'Sheet Name' ); ?>:
							</label>
						</td>
						<td colspan="2">
							<input class="text_area" type="text" name="sheetname" id="sheetname" value="<?php echo substr($this->sql2excel->sheetname,0,30); ?>" size="20" maxlength="30" />
						</td>
					</tr>

					<tr>
						<td class="key">
							<label for="include_no_records" class="hasTip" title="<?php echo JText::_( 'Include no records' ); ?> :: <?php echo JText::_( 'WS_INCLUDE_NR_DESCR' ); ?>">
								<?php echo JText::_( 'Include no records' ); ?>:
							</label>
						</td>
						<td colspan="2">
							<?php echo $this->extradata['include_no_records']; ?>
						</td>
					</tr>
					<tr>
						<td class="key" valign="top">
							<label for="error_norecords" width="100" class="hasTip" title="[<?php echo JText::_( 'Optional' ); ?>] <?php echo JText::_( 'Message no records' ); ?> :: <?php echo JText::_( 'WS_MSG_NO_REC_DESCR' ); ?>">
								<?php echo JText::_( 'Message no records' ); ?>:
							</label>
						</td>
						<td colspan="2">
							<textarea class="text_area" name="error_norecords" id="error_norecords" rows="3" cols="80"><?php echo $this->sql2excel->error_norecords; ?></textarea>
						</td>
					</tr>

					<tr>
						<td class="key">
							<?php echo JText::_( 'Published' ); ?>:
						</td>
						<td>
							<?php echo $this->extradata['published']; ?>
						</td>
					</tr>
				
					<tr>
						<td class="key">
							<label for="ordering">
								<?php echo JText::_( 'Ordering' ); ?>:
							</label>
						</td>
						<td colspan="2">
							<?php echo $this->extradata['ordering']; ?>
						</td>
					</tr>
					<tr>
						<td valign="top" class="key" >
							<label for="access">
								<?php echo JText::_( 'Access Level' ); ?>:
							</label>
						</td>
						<td >
							<?php echo $this->extradata['access']; ?>
						</td>
					</tr>
					
					<?php if ( $this->sql2excel->id > 0 ) : ?>
					<tr>
						<td class="key" >
							<label for="count" class="hasTip" title="<?php echo JText::_( 'Hits' ); ?> :: <?php echo JText::_( 'Number of hits for the Worksheet' ); ?>">
								<?php echo JText::_( 'Hits' ); ?>:
							</label>
						</td>
						<td colspan="2">
							<input class="text_area" type="text" name="count" id="count" value="<?php echo $this->sql2excel->count; ?>" size="20" maxlength="20" />
						</td>
					</tr>	
					<?php endif; ?>
					
				</table>
			</fieldset>

			<fieldset class="adminform">
				<legend><?php echo JText::_( 'Query' ); ?></legend>

				<table class="admintable">
					<tr>
						<td valign="top" class="key">
							<label for="heading_text_col" class="hasTip" title="<?php echo JText::_( 'Column Heading' ); ?> :: <?php echo JText::_( 'WS_COL_HEAD_SHOW' ); ?>">
								<?php echo JText::_( 'Column Heading' ); ?>:
							</label>
						</td>
						<td colspan="2">
							<?php echo $this->sql2excel->show_colheader; ?>
						</td>
					</tr>				
					<tr>
						<td valign="top" class="key" >
							<label for="heading_bg_col" class="hasTip" title="<?php echo JText::_( 'Column Heading Bg Col' ); ?> :: <?php echo JText::_( 'WS_COL_HEAD_BG_COL_DESCR' ); ?>">
								<?php echo JText::_( 'Column Heading Bg Col' ); ?>:
							</label>
						</td>
						<td colspan="2">
							<?php echo $this->extradata['heading_bg_col']; ?>
						</td>
					</tr>
					<tr>
						<td valign="top" class="key">
							<label for="heading_text_col" class="hasTip" title="<?php echo JText::_( 'Column Heading Text Col' ); ?> :: <?php echo JText::_( 'WS_COL_HEAD_TEXT_COL_DESCR' ); ?>">
								<?php echo JText::_( 'Column Heading Text Col' ); ?>:
							</label>
						</td>
						<td colspan="2">
							<?php echo $this->extradata['heading_text_col']; ?>
						</td>
					</tr>
					<tr>
						<td valign="top" class="key" >
							<label for="heading_text_col" class="hasTip" title="<?php echo JText::_( 'Column Heading Text Size' ); ?> :: <?php echo JText::_( 'WS_COL_HEAD_TEXT_SIZE_DESCR' ); ?>">
								<?php echo JText::_( 'Column Heading Text Size' ); ?>:
							</label>
						</td>
						<td colspan="2">
							<?php echo $this->extradata['heading_text_size']; ?>
						</td>
					</tr>

					<tr>
						<td class="key">
							<label for="colwidths" class="hasTip" title="[<?php echo JText::_( 'Optional' ); ?>] <?php echo JText::_( 'Col Widths' ); ?> :: <?php echo JText::_( 'WS_COL_WIDTHS_DESCR' ); ?>">
								<?php echo JText::_( 'Col Widths' ); ?>:
							</label>
						</td>
						<td colspan="2">
							<input class="text_area" type="text" name="colwidths" id="colwidths" value="<?php echo $this->sql2excel->colwidths; ?>" size="50" maxlength="255" />
						</td>
					</tr>

					<tr>
						<td class="key">
							<label for="colwidths" class="hasTip" title="[<?php echo JText::_( 'Optional' ); ?>] <?php echo JText::_( 'Formulas in Columns' ); ?> :: <?php echo JText::_( 'WS_FORMULAS_DESCR' ); ?>">
								<?php echo JText::_( 'Formulas in Columns' ); ?>:
							</label>
						</td>
						<td colspan="2">
							<input class="text_area" type="text" name="formulas" id="formulas" value="<?php echo $this->sql2excel->formulas; ?>" size="50" maxlength="255" />
						</td>
					</tr>


					<tr>
						<td valign="top" class="key" >
							<label for="query" class="hasTip" title="<?php echo JText::_( 'SQL Query' ); ?> :: <?php echo JText::_( 'WS_SQL_QUERY_DESCR' ); ?>">
								<?php echo JText::_( 'SQL Query' ); ?>:
							</label>
						</td>
						<td colspan="2">
							<textarea class="text_area" name="query" id="query" rows="10" cols="80"><?php echo $this->sql2excel->query; ?></textarea><br>
							<?php echo $this->helpTabs;?>
						</td>
					</tr>
					
					<tr>
						<td valign="top" class="key" >
							<label for="header_params" class="hasTip" title="<?php echo JText::_( 'Font' ); ?> :: <?php echo JText::_( 'Font settings for data rows' ); ?>">
								<?php echo JText::_( 'Font' ); ?>:
							</label>
						</td>
						<td colspan="2">
							<table>
								<tr>
									<td><?php echo JText::_( 'Font Family' ); ?></td>
									<td><?php echo $this->sql2excel->data_font_family; ?></td>
									<td><?php echo JText::_( 'Size' ); ?></td>
									<td><?php echo $this->sql2excel->data_font_size; ?></td>
									<td><?php echo JText::_( 'Weight' ); ?></td>
									<td><?php echo $this->sql2excel->data_font_weight; ?></td>
									<td><?php echo JText::_( 'Color' ); ?></td>
									<td><?php echo $this->sql2excel->data_font_color; ?></td>																	
								</tr>
							</table
						</td>

					</tr>	
					<tr>
						<td valign="top" class="key" >
							<label for="header_params" class="hasTip" title="<?php echo JText::_( 'Background Colors' ); ?> :: <?php echo JText::_( 'Background colors for rata rows' ); ?>">
								<?php echo JText::_( 'Background Colors' ); ?>:
							</label>
						</td>
						<td colspan="2" valign="top">
							<p>Define background color(s) for the data rows in <a href="http://joomla-r-us.com/sql2excelpro" target="_NEW">SQL 2 Excel Pro</a></p>
						</td>
					</tr>
					</table>
			</fieldset>

<?php		
	echo $myTabs->endPanel();


	// Start the Tab2 definition
     	echo $myTabs->startPanel(JText::_('Header / Footer'),"tab2-id")

?>
			<div class="clr"></div>
			
			<fieldset class="adminform">
				<legend><?php echo JText::_( 'Repeatable Print Header' ); ?></legend>

				<table class="admintable">
					<tr>
						<td valign="top" class="key" >
							<label for="header_params" class="hasTip" title="<?php echo JText::_( 'MARGIN' ); ?> :: <?php echo JText::_( 'WS_PRINT_HEAD_MARGIN_DESCR' ); ?>">
								<?php echo JText::_( 'Margin' ); ?>:
							</label>
						</td>
						<td colspan="2">
							<input class="text_area" type="text" name="page_header_margin" id="page_header_margin" value="<?php echo $this->sql2excel->page_header_margin; ?>" size="6" maxlength="5" />
						</td>
					</tr>	
					<tr>
						<td valign="top" class="key" >
							<label for="header" class="hasTip" title="[<?php echo JText::_( 'Optional' ); ?>] <?php echo JText::_( 'Text' ); ?> :: <?php echo JText::_( 'WS_PRINT_HEAD_TEXT_DESCR' ); ?>">
								<?php echo JText::_( 'Text' ); ?>:
							</label>
						</td>
						<td colspan="2">
							<input class="text_area" type="text" name="page_header_text" id="page_header_text" value="<?php echo $this->sql2excel->page_header_text; ?>" size="120" maxlength="255" />
						</td>
					</tr>					
				</table>
			</fieldset>
			
			<fieldset class="adminform">
				<legend><?php echo JText::_( 'Header - one time' ); ?></legend>

				<table class="admintable">
					<tr>
						<td valign="top" class="key" >
							<label for="header" class="hasTip" title="[<?php echo JText::_( 'Optional' ); ?>] <?php echo JText::_( 'Text' ); ?> :: <?php echo JText::_( 'WS_HEAD_TEXT_DESCR' ); ?>">
								<?php echo JText::_( 'Text' ); ?>:
							</label>
						</td>
						<td colspan="2">
							<textarea class="text_area" name="header" id="header" rows="6" cols="80">
<?php echo $this->sql2excel->header; ?></textarea>
						</td>

					</tr>
					
					<tr>
						<td valign="top" class="key" >
							<label for="header_params" class="hasTip" title="<?php echo JText::_( 'Font' ); ?> :: <?php echo JText::_( 'Font settings for Worksheet Header Text' ); ?>">
								<?php echo JText::_( 'Font' ); ?>:
							</label>
						</td>
						<td colspan="2">
							<table>
								<tr>
									<td><?php echo JText::_( 'Font Family' ); ?></td>
									<td><?php echo $this->sql2excel->header_font_family; ?></td>
									<td><?php echo JText::_( 'Size' ); ?></td>
									<td><?php echo $this->sql2excel->header_font_size; ?></td>
									<td><?php echo JText::_( 'Weight' ); ?></td>
									<td><?php echo $this->sql2excel->header_font_weight; ?></td>
									<td><?php echo JText::_( 'Color' ); ?></td>
									<td><?php echo $this->sql2excel->header_font_color; ?></td>
									<td><?php echo JText::_( 'Bg Color' ); ?></td>
									<td><?php echo $this->sql2excel->header_font_bgcolor; ?></td>																		
								</tr>
							</table
						</td>

					</tr>
					
					</table>
			</fieldset>
			
			<fieldset class="adminform">
				<legend><?php echo JText::_( 'Footer - one time' ); ?></legend>

				<table class="admintable">
					<tr>
						<td valign="top" class="key" >
							<label for="footer" class="hasTip" title="[<?php echo JText::_( 'Optional' ); ?>] <?php echo JText::_( 'Text' ); ?> :: <?php echo JText::_( 'WS_FOOTER_TEXT_DESCR' ); ?>">
								<?php echo JText::_( 'Text' ); ?>:
							</label>
						</td>
						<td colspan="2">
							<textarea class="text_area" name="footer" id="footer" rows="6" cols="80">
<?php echo $this->sql2excel->footer; ?></textarea>
						</td>
					</tr>
					
					<tr>
						<td valign="top" class="key" >
							<label for="footer_params" class="hasTip" title="<?php echo JText::_( 'Font' ); ?> :: <?php echo JText::_( 'Font settings for Worksheet footer Text' ); ?>">
								<?php echo JText::_( 'Font' ); ?>:
							</label>
						</td>
						<td colspan="2">
							<table>
								<tr>
									<td><?php echo JText::_( 'Font Family' ); ?></td>
									<td><?php echo $this->sql2excel->footer_font_family; ?></td>
									<td><?php echo JText::_( 'Size' ); ?></td>
									<td><?php echo $this->sql2excel->footer_font_size; ?></td>
									<td><?php echo JText::_( 'Weight' ); ?></td>
									<td><?php echo $this->sql2excel->footer_font_weight; ?></td>
									<td><?php echo JText::_( 'Color' ); ?></td>
									<td><?php echo $this->sql2excel->footer_font_color; ?></td>
									<td><?php echo JText::_( 'Bg Color' ); ?></td>
									<td><?php echo $this->sql2excel->footer_font_bgcolor; ?></td>																		
								</tr>
							</table
						</td>

					</tr>
					
					</table>
			</fieldset>
			

			<fieldset class="adminform">
				<legend><?php echo JText::_( 'Repeatable Print Footer' ); ?></legend>

				<table class="admintable">
					<tr>
						<td valign="top" class="key" >
							<label for="header" class="hasTip" title="[<?php echo JText::_( 'Optional' ); ?>] <?php echo JText::_( 'Text' ); ?> :: <?php echo JText::_( 'WS_PRINT_FOOT_TEXT_DESCR' ); ?>">
								<?php echo JText::_( 'Text' ); ?>:
							</label>
						</td>
						<td colspan="2">
							<input class="text_area" type="text" name="page_footer_text" id="page_footer_text" value="<?php echo $this->sql2excel->page_footer_text; ?>" size="120" maxlength="255" />
						</td>
					</tr>				
					<tr>
						<td valign="top" class="key" >
							<label for="header_params" class="hasTip" title="<?php echo JText::_( 'MARGIN' ); ?> :: <?php echo JText::_( 'WS_PRINT_FOOT_MARGIN_DESCR' ); ?>">
								<?php echo JText::_( 'Margin' ); ?>:
							</label>
						</td>
						<td colspan="2">
							<input class="text_area" type="text" name="page_footer_margin" id="page_footer_margin" value="<?php echo $this->sql2excel->page_footer_margin; ?>" size="6" maxlength="5" />
						</td>
					</tr>				
				
				</table>
			</fieldset>			
			

<?php		
	echo $myTabs->endPanel();


	// Start the Tab3 definition
     	echo $myTabs->startPanel(JText::_('Extra Cells'),"tab3-id")

?>

			<div class="clr"></div>
			<fieldset class="adminform">
				<legend><?php echo JText::_( 'Add Extra Cells' ); ?></legend>	
				<table class="admintable">
					<tr>
						<td>
							<p>Add extra cells with text or formulas in your spreadsheet in <a href="http://joomla-r-us.com/sql2excelpro" target="_NEW">SQL 2 Excel Pro</a>.</p>
							<p><a href="http://joomla-r-us.com/?option=com_content&id=94&Itemid=68"><h3>Read More</h3></a>
						</td>
					</tr>
				</table>
			</fieldset>
			
			
<?php		
	echo $myTabs->endPanel();


	// Start the Tab4 definition
     	echo $myTabs->startPanel(JText::_('Format'),"tab4-id")

?>
			
			<div class="clr"></div>
			<fieldset class="adminform">
				<legend><?php echo JText::_( 'Format Cells' ); ?></legend>	
				<table class="admintable">
					<tr>
						<td>
							<p>Apply formatting to arbitrary cells/ranges in your sheet in <a href="http://joomla-r-us.com/sql2excelpro" target="_NEW">SQL 2 Excel Pro</a>.</p>
							<p><a href="http://joomla-r-us.com/sql2excelformatting"><h3>Read More</h3></a>
						</td>
					</tr>
				</table>
			</fieldset>						

<?php		
	echo $myTabs->endPanel();


	// Start the Tab5 definition
     	echo $myTabs->startPanel(JText::_('Preview'),"tab5-id")

?>
			<div class="clr"></div>
			<fieldset class="adminform">
				<legend><?php echo JText::_( 'Preview' ); ?></legend>

				<table class="admintable">				
					<tr>
						<td class="key">
							<label for="preview_rows" class="hasTip" title="[<?php echo JText::_( 'Optional' ); ?>] <?php echo JText::_( 'Max Rows' ); ?> :: <?php echo JText::_( 'MAX_ROWS_PREVIEW_DESC' ); ?>">
								<?php echo JText::_( 'Max Rows' ); ?>:
							</label>
						</td>
						<td colspan="2">
							<input class="text_area" type="text" name="preview_rows" id="preview_rows" value="<?php echo $this->sql2excel->preview_rows; ?>" size="5" maxlength="5" />
						</td>
					</tr>		
					<tr>
						<td class="key">
							<label for="preview_formulas" class="hasTip" title="[<?php echo JText::_( 'Optional' ); ?>] <?php echo JText::_( 'Show Formulas' ); ?> :: <?php echo JText::_( 'SHOW FORMULAS IN PREVIEW' ); ?>">
								<?php echo JText::_( 'Show Formulas' ); ?>:
							</label>
						</td>
						<td colspan="2">
							<?php echo $this->extradata['preview_formulas']; ?>
						</td>
					</tr>	
					<tr>
						<td class="key">
							<label for="preview_hidecols" class="hasTip" title="[<?php echo JText::_( 'Optional' ); ?>] <?php echo JText::_( 'Hide Columns' ); ?> :: <?php echo JText::_( 'HIDE_COLS_PREVIEW_DESCR' ); ?>">
								<?php echo JText::_( 'Hide Columns' ); ?>:
							</label>
						</td>
						<td colspan="2">
							<input class="text_area" type="text" name="preview_hidecols" id="preview_hidecols" value="<?php echo $this->sql2excel->preview_hidecols; ?>" size="40" maxlength="255" />
						</td>
					</tr>							
				</table>
			</fieldset>
			

<?php		
	echo $myTabs->endPanel();


	// Start the Tab6 definition
     	echo $myTabs->startPanel(JText::_('Other'),"tab6-id")

?>
			<div class="clr"></div>
			
			<fieldset class="adminform">
				<legend><?php echo JText::_( 'Misc' ); ?></legend>

				<table class="admintable">				
					<tr>
						<td class="key">
							<label for="colwidths" class="hasTip" title="[<?php echo JText::_( 'Optional' ); ?>] <?php echo JText::_('Password for edit'); ?> :: <?php echo JText::_( 'WS_PASSWD_FOR_EDIT' ); ?>">
								<?php echo JText::_('Password for edit'); ?>:
							</label>
						</td>
						<td colspan="2">
							<a href="http://joomla-r-us.com/sql2excelpro" target="_NEW">SQL 2 Excel Pro</a> only.
						</td>
					</tr>
					<tr>
						<td class="key">
							<label for="colwidths" class="hasTip" title="[<?php echo JText::_( 'Optional' ); ?>] <?php echo JText::_('Horizontal Freeze Pane'); ?> :: <?php echo JText::_( 'WS_HORIZ_PANE_DESCR' ); ?>">
								<?php echo JText::_('Horizontal Freeze Pane'); ?>:
							</label>
						</td>
						<td colspan="2">
							<a href="http://joomla-r-us.com/sql2excelpro" target="_NEW">SQL 2 Excel Pro</a> only.
						</td>
					</tr>
					<tr>
						<td class="key">
							<label for="colwidths" class="hasTip" title="[<?php echo JText::_( 'Optional' ); ?>] <?php echo JText::_('Vertical Freeze Pane'); ?> :: <?php echo JText::_( 'WS_VERT_PANE_DESCR' ); ?>">
								<?php echo JText::_('Vertical Freeze Pane'); ?>:
							</label>
						</td>
						<td colspan="2">
							<a href="http://joomla-r-us.com/sql2excelpro" target="_NEW">SQL 2 Excel Pro</a> only.
						</td>
					</tr>
					<tr>
						<td class="key">
							<label for="colwidths" class="hasTip" title="<?php echo JText::_('Hide Gridlines'); ?> :: <?php echo JText::_( 'WS_HIDEGRID_DESCR' ); ?>">
								<?php echo JText::_('Hide Gridlines'); ?>:
							</label>
						</td>
						<td colspan="2">
							<a href="http://joomla-r-us.com/sql2excelpro" target="_NEW">SQL 2 Excel Pro</a> only.
						</td>
					</tr>
					<tr>
						<td class="key">
							<label for="colwidths" class="hasTip" title="<?php echo JText::_('Zoom Level'); ?> :: <?php echo JText::_( 'WS_ZOOM_DESCR' ); ?>">
								<?php echo JText::_('Zoom Level'); ?>:
							</label>
						</td>
						<td colspan="2">
							<?php echo $this->extradata['zoom']; ?> %
						</td>
					</tr>					
				</table>
			</fieldset>	
			
			
			<fieldset class="adminform">
				<legend><?php echo JText::_('Print Settings'); ?></legend>

				<table class="admintable">
					<tr>
						<td class="key">
							<label for="print_left_margin" class="hasTip" title="<?php echo JText::_('Left Margin'); ?> :: <?php echo JText::_('WS_LEFT_MARG_DESCR'); ?>">
								<?php echo JText::_('Left Margin'); ?>:
							</label>
						</td>
						<td colspan="2">
							<input class="text_area" type="text" name="print_left_margin" id="print_left_margin" value="<?php echo $this->sql2excel->print_left_margin; ?>" size="10" maxlength="20"  />&nbsp;&nbsp;<?php echo JText::_('inches'); ?>
						</td>
					</tr>
					<tr>
						<td class="key">
							<label for="print_right_margin" class="hasTip" title="<?php echo JText::_('Right Margin'); ?> :: <?php echo JText::_('WS_RIGHT_MARG_DESCR'); ?>">
								<?php echo JText::_('Right Margin'); ?>:
							</label>
						</td>
						<td colspan="2">
							<input class="text_area" type="text" name="print_right_margin" id="print_right_margin" value="<?php echo $this->sql2excel->print_right_margin; ?>" size="10" maxlength="20"  />&nbsp;&nbsp;<?php echo JText::_('inches'); ?>
						</td>
					</tr>
					<tr>
						<td class="key">
							<label for="print_top_margin" class="hasTip" title="<?php echo JText::_('Top Margin'); ?> :: <?php echo JText::_('WS_TOP_MARG_DESCR'); ?>">
								<?php echo JText::_('Top Margin'); ?>:
							</label>
						</td>
						<td colspan="2">
							<input class="text_area" type="text" name="print_top_margin" id="print_top_margin" value="<?php echo $this->sql2excel->print_top_margin; ?>" size="10" maxlength="20"  />&nbsp;&nbsp;<?php echo JText::_('inches'); ?>
						</td>
					</tr>
					<tr>
						<td class="key">
							<label for="print_bot_margin" class="hasTip" title="<?php echo JText::_('Bottom Margin'); ?> :: <?php echo JText::_('WS_BOTTOM_MARG_DESCR'); ?>">
								<?php echo JText::_('Bottom Margin'); ?>:
							</label>
						</td>
						<td colspan="2">
							<input class="text_area" type="text" name="print_bot_margin" id="print_bot_margin" value="<?php echo $this->sql2excel->print_bot_margin; ?>" size="10" maxlength="20"  />&nbsp;&nbsp;<?php echo JText::_('inches'); ?>
						</td>
					</tr>
					<tr>
						<td class="key">
							<label for="title" class="hasTip" title="<?php echo JText::_('Orientation'); ?> :: <?php echo JText::_('WS_ORIENT_DESCR'); ?>">
								<?php echo JText::_('Orientation' ); ?>:
							</label>
						</td>
						<td colspan="2">
							<a href="http://joomla-r-us.com/sql2excelpro" target="_NEW">SQL 2 Excel Pro</a> only.
						</td>
					</tr>
					<tr>
						<td class="key">
							<label for="title" class="hasTip" title="<?php echo JText::_('Paper Size'); ?> :: <?php echo JText::_('WS_PSIZE_DESCR'); ?>">
								<?php echo JText::_('Paper Size' ); ?>:
							</label>
						</td>
						<td colspan="2">
							<a href="http://joomla-r-us.com/sql2excelpro" target="_NEW">SQL 2 Excel Pro</a> only.
						</td>
					</tr>
					<tr>
						<td class="key">
							<label for="title" class="hasTip" title="<?php echo JText::_('Center Horizontally'); ?> :: <?php echo JText::_('WS_HCENTER_DESCR'); ?>">
								<?php echo JText::_('Center Horizontally' ); ?>:
							</label>
						</td>
						<td colspan="2">
							<a href="http://joomla-r-us.com/sql2excelpro" target="_NEW">SQL 2 Excel Pro</a> only.
						</td>
					</tr>	
					<tr>
						<td class="key">
							<label for="title" class="hasTip" title="<?php echo JText::_('Center Vertically'); ?> :: <?php echo JText::_('WS_VCENTER_DESCR'); ?>">
								<?php echo JText::_('Center Vertically' ); ?>:
							</label>
						</td>
						<td colspan="2">
							<a href="http://joomla-r-us.com/sql2excelpro" target="_NEW">SQL 2 Excel Pro</a> only.
						</td>
					</tr>
					<tr>
						<td class="key">
							<label for="title" class="hasTip" title="<?php echo JText::_('Hide Gridlines'); ?> :: <?php echo JText::_('WS_HIDEGRID_PR_DESCR'); ?>">
								<?php echo JText::_('Hide Gridlines' ); ?>:
							</label>
						</td>
						<td colspan="2">
							<a href="http://joomla-r-us.com/sql2excelpro" target="_NEW">SQL 2 Excel Pro</a> only.
						</td>
					</tr>						
				</table>
			</fieldset>			

<?php		
	echo $myTabs->endPanel();
 	echo $myTabs->endPane();
?>


			<p><br><?php echo $this->required . ' : ' .   JText::_( 'Required Field'); ?></p>
			

		</div>
		<div class="clr"></div>

		<input type="hidden" name="option" value="com_sql2excel" />
		<input type="hidden" name="cid[]" value="<?php echo $this->sql2excel->id; ?>" />
		<input type="hidden" name="task" value="" />
		<input type="hidden" name="controller" value="sqlexcelworksheet" />
		<input type="hidden" name="created" value="<?php echo $this->sql2excel->created; ?>" />
		<input type="hidden" name="header_parms" value="<?php echo $this->sql2excel->header_parms; ?>" />
		<input type="hidden" name="data_parms" value="<?php echo $this->sql2excel->data_parms; ?>" />
		<input type="hidden" name="footer_parms" value="<?php echo $this->sql2excel->footer_parms; ?>" />
		<input type="hidden" name="print_parms" value="<?php echo $this->sql2excel->print_parms; ?>" />		
		<?php echo JHTML::_( 'form.token' ); ?>
		</form>
		
		


