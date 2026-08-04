<?php 
/*
 * @component SQL 2 Excel Component
 * @copyright Copyright (C) Joomla-R-Us, joomla-r-us.com
 * @license http://www.gnu.org/licenses/gpl-3.0.html GNU/GPLv3
 */
 
 defined('_JEXEC') or die('Restricted access'); ?>

<?php 

JHTML::_('behavior.tooltip'); 
jimport ( 'joomla.html.pane');
$myTabs = & JPane::getInstance ( 'tabs' );

?>
<script language="javascript" type="text/javascript">
		function submitbutton(pressbutton, parent_id) {
			var form = document.adminForm;
			if (pressbutton == 'cancel') {
				submitform( pressbutton );
				return;
			}
			
		/*	if (form.parentid.value == "0"){
			alert( "<?php echo JText::_( 'You must select a category', true ); ?>" );
		} else */ if ( form.title.value == "" ) {
				alert("<?php echo JText::_( 'Section must have a title', true ); ?>");
			} else {
				<?php
				//echo $this->editor->save( 'description' ) ; ?>
				submitform(pressbutton);
			}
		}
		</script>

		<form action="index.php" method="post" name="adminForm">

<?php
		echo $myTabs->startPane( "mytabs" );
		 		 
		// Start the Tab1 definition
     		echo $myTabs->startPanel("Section List","tab1-id")
?>
		<div class="clr"></div>
		<div class="col60">
			<fieldset class="adminform">
				<legend><?php echo JText::_( 'Section List Settings' ); ?></legend>

					<table class="admintable">

					<tr>
						<td class="key" valign="top">
							<label for="templatestyle" class="hasTip" title="<?php echo JText::_( 'Template Style' ); ?> :: <?php echo JText::_( 'The Template style to use in the Section List' ); ?>">
								<?php echo JText::_( 'Template Style' ); ?>:
							</label>
						</td>						
						<td colspan="2">
							<?php echo $this->settings->templatestyle; ?>
						</td>
					</tr>										
					
					<tr>
						<td class="key" valign="top">
							<label for="show_ptitle" class="hasTip" title="<?php echo JText::_( 'Show page title' ); ?> :: <?php echo JText::_( 'Show the page title in the Section List' ); ?>">
								<?php echo JText::_( 'Show page title' ); ?>:
							</label>
						</td>						
						<td colspan="2">
							<?php echo $this->settings->show_ptitle; ?>
						</td>
					</tr>
					
					<tr>
						<td class="key" valign="top">
							<label for="show_section_descr" class="hasTip" title="<?php echo JText::_( 'Show Section Description' ); ?> :: <?php echo JText::_( 'Show Section Description in the Section List' ); ?>">
								<?php echo JText::_( 'Show Section Description' ); ?>:
							</label>
						</td>						
						<td colspan="2">
							<?php echo $this->settings->show_section_descr; ?>
						</td>
					</tr>

					<tr>
						<td class="key" valign="top">
							<label for="show_category_descr" class="hasTip" title="<?php echo JText::_( 'Show Category Description' ); ?> :: <?php echo JText::_( 'Show Category Description in the Section List' ); ?>">
								<?php echo JText::_( 'Show Category Description' ); ?>:
							</label>
						</td>						
						<td colspan="2">
							<?php echo $this->settings->show_category_descr; ?>
						</td>
					</tr>
					
					<tr>
						<td class="key" valign="top">
							<label for="display_description" class="hasTip" title="<?php echo JText::_( 'Display Description' ); ?> :: <?php echo JText::_( 'Display Description for each Workbook' ); ?>">
								<?php echo JText::_( 'Display Description' ); ?>:
							</label>
						</td>						
						<td colspan="2">
							<?php echo $this->settings->display_description; ?>
						</td>
					</tr>
					
					<tr>
						<td class="key" valign="top">
							<label for="show_number_cat_reports_head" class="hasTip" title="<?php echo JText::_( 'Show number of Categories/Workbooks' ); ?> :: <?php echo JText::_( 'Show the number of Categories and Workbooks in the Section Header in the Section List' ); ?>">
								<?php echo JText::_( 'Show number of Categories/Workbooks' ); ?>:
							</label>
						</td>						
						<td colspan="2">
							<?php echo $this->settings->show_number_cat_reports_head; ?>
						</td>
					</tr>
					
					<tr>
						<td class="key" valign="top">
							<label for="show_number_reports_in_cat" class="hasTip" title="<?php echo JText::_( 'Show number of Workbooks in Category' ); ?> :: <?php echo JText::_( 'Show the number of Workbooks in each Category in the Section List' ); ?>">
								<?php echo JText::_( 'Show number of Workbooks in Category' ); ?>:
							</label>
						</td>						
						<td colspan="2">
							<?php echo $this->settings->show_number_reports_in_cat; ?>
						</td>
					</tr>
					
					<tr>
						<td class="key" valign="top">
							<label for="show_download_button" class="hasTip" title="<?php echo JText::_( 'Show Download Button' ); ?> :: <?php echo JText::_( 'Show Download button in the Section List' ); ?>">
								<?php echo JText::_( 'Show Download Button' ); ?>:
							</label>
						</td>						
						<td colspan="2">
							<?php echo $this->settings->show_download_button; ?>
						</td>
					</tr>
					
					<tr>
						<td class="key" valign="top">
							<label for="show_preview_button" class="hasTip" title="<?php echo JText::_( 'Show Preview Button' ); ?> :: <?php echo JText::_( 'Show Preview button in the Section List' ); ?>">
								<?php echo JText::_( 'Show Preview Button' ); ?>:
							</label>
						</td>						
						<td colspan="2">
							<?php echo $this->settings->show_preview_button; ?>
						</td>
					</tr>
					
					<tr>
						<td class="key" valign="top">
							<label for="preview_mode" class="hasTip" title="<?php echo JText::_( 'Preview Mode' ); ?> :: <?php echo JText::_( 'Controls how the Preview is displayed' ); ?>">
								<?php echo JText::_( 'Preview Mode' ); ?>:
							</label>
						</td>						
						<td colspan="2">
							<?php echo $this->settings->preview_mode; ?>
						</td>
					</tr>
					
					<tr>
						<td class="key" valign="top">
							<label for="link_mode" class="hasTip" title="<?php echo JText::_( 'Link / Title' ); ?> :: <?php echo JText::_( 'What to display as the link for the Workbook in the Section List' ); ?>">
								<?php echo JText::_( 'Link / Title' ); ?>:
							</label>
						</td>						
						<td colspan="2">
							<?php echo $this->settings->link_mode; ?>
						</td>
					</tr>					
					
					<tr>
						<td class="key" valign="top">
							<label for="file_ordering" class="hasTip" title="<?php echo JText::_( 'Section Ordering' ); ?> :: <?php echo JText::_( 'Section Ordering DESC' ); ?>">
								<?php echo JText::_( 'Section Ordering' ); ?>:
							</label>
						</td>						
						<td colspan="2">
							<?php echo $this->settings->section_ordering; ?>
						</td>
					</tr>

					<tr>
						<td class="key" valign="top">
							<label for="file_ordering" class="hasTip" title="<?php echo JText::_( 'Category Ordering' ); ?> :: <?php echo JText::_( 'Category Ordering DESC' ); ?>">
								<?php echo JText::_( 'Category Ordering' ); ?>:
							</label>
						</td>						
						<td colspan="2">
							<?php echo $this->settings->category_ordering; ?>
						</td>
					</tr>
					
					
					<tr>
						<td class="key" valign="top">
							<label for="file_ordering" class="hasTip" title="<?php echo JText::_( 'Workbook Ordering' ); ?> :: <?php echo JText::_( 'Workbook Ordering in the Section List' ); ?>">
								<?php echo JText::_( 'Workbook Ordering' ); ?>:
							</label>
						</td>						
						<td colspan="2">
							<?php echo $this->settings->file_ordering; ?>
						</td>
					</tr>
					
					
					<tr>
						<td class="key" valign="top">
							<label for="pagination" class="hasTip" title="<?php echo JText::_( 'Workbook Pagination Choices' ); ?> :: <?php echo JText::_( 'The list of Pagination values to choose between' ); ?>">
								<?php echo JText::_( 'Workbook Pagination Choices' ); ?>:
							</label>
						</td>						
						<td colspan="2">
							<input type="text" size=40 name="pagination" id="pagination" value="<?php echo $this->settings->pagination; ?>">
						</td>
					</tr>

					<tr>
						<td class="key" valign="top">
							<label for="default_pagination" class="hasTip" title="<?php echo JText::_( 'Default Pagination Value' ); ?> :: <?php echo JText::_( 'Default Value for Pagination of the Workbooks' ); ?>">
								<?php echo JText::_( 'Default Pagination Value' ); ?>:
							</label>
						</td>						
						<td colspan="2">
							<input type="text" size=4 name="default_pagination" id="pagination" value="<?php echo $this->settings->default_pagination; ?>">
						</td>
					</tr>
					
					
					</table>
			</fieldset>
		</div>
		
<?php		
	echo $myTabs->endPanel();


	// Start the Tab2 definition
     	echo $myTabs->startPanel("Worksheet","tab2-id")

?>		
		
		<div class="clr"></div>
		<div class="col60">
			<fieldset class="adminform">
				<legend><?php echo JText::_( 'Worksheet Settings' ); ?></legend>

					<table class="admintable">
					<tr>
						<td class="key" valign="top">
							<label for="show_sql_errors" class="hasTip" title="<?php echo JText::_( 'Show SQL Errors' ); ?> :: <?php echo JText::_( 'Show SQL errors in the Excel Spreadsheet output' ); ?>">
								<?php echo JText::_( 'Show SQL Errors' ); ?>:
							</label>
						</td>						
						<td colspan="2">
							<?php echo $this->settings->show_sql_errors; ?>
						</td>
					</tr>
					
					<tr>
						<td class="key" valign="top">
							<label for="show_sql_errors" class="hasTip" title="<?php echo JText::_( 'Substitute Header/Footer' ); ?> :: <?php echo JText::_( 'Substitute dynamic variables in Header / Footer' ); ?>">
								<?php echo JText::_( 'Substitute Header/Footer' ); ?>:
							</label>
						</td>						
						<td colspan="2">
							<?php echo $this->settings->subst_head_footer; ?>
						</td>
					</tr>
					
					
					<tr>
						<td class="key" valign="top">
							<label for="subst_sql" class="hasTip" title="<?php echo JText::_( 'Substitute SQL' ); ?> :: <?php echo JText::_( 'Substitute dynamic variables in SQL Query' ); ?>">
								<?php echo JText::_( 'Substitute SQL' ); ?>:
							</label>
						</td>						
						<td colspan="2">
							<?php echo $this->settings->subst_sql; ?>
						</td>
					</tr>

					<tr>
						<td class="key" valign="top">
							<label for="subst_sql" class="hasTip" title="<?php echo JText::_( 'Date Mode' ); ?> :: <?php echo JText::_( 'Date Mode for date/time substitutions. Server time relies on the server setting - ignores Joomla timezone setting. Joomla date/time will take into account the timezone/time that you configure in Global Config > Server.' ); ?>">
								<?php echo JText::_( 'Date Mode' ); ?>:
							</label>
						</td>						
						<td colspan="2">
							<?php echo $this->settings->datemode; ?>
						</td>
					</tr>					


					<tr>
						<td class="key" valign="top">
							<label for="subst_sql" class="hasTip" title="<?php echo JText::_( 'Show SQL Help Tabs' ); ?> :: <?php echo JText::_( 'Show tabs with help links and more under the SQL Query box.' ); ?>">
								<?php echo JText::_( 'Show SQL Help Tabs' ); ?>:
							</label>
						</td>						
						<td colspan="2">
							<?php echo $this->settings->showsqlhelptabs; ?>
						</td>
					</tr>
					
					<tr>
						<td class="key" valign="top">
							<label for="subst_sql" class="hasTip" title="<?php echo JText::_( 'SQL Help Links' ); ?> :: <?php echo JText::_( 'Links shown in the SQL Help tab' ); ?>">
								<?php echo JText::_( 'SQL Help Links' ); ?>:
							</label>
						</td>						
						<td colspan="2">
							<textarea name="sqlhelplinks" id="sqlhelplinks" cols=80 rows=10><?php echo $this->settings->sqlhelplinks; ?></textarea>
						</td>
					</tr>

					<tr>
						<td class="key" valign="top">
							<label for="marginscalefactor" class="hasTip" title="<?php echo JText::_( 'Margin Scale Factor' ); ?> :: <?php echo JText::_( 'Margin scale factor. Margins not scaled correctly in Excel on some computers. Use this scale factor for correction.' ); ?>">
								<?php echo JText::_( 'Margin Scale Factor' ); ?>:
							</label>
						</td>						
						<td colspan="2">
							<input type="text" name="marginscalefactor" id="marginscalefactor" size=6 value="<?php echo $this->settings->marginscalefactor; ?>">
						</td>
					</tr>					
					
					</table>
			</fieldset>
		</div>

<?php		
	echo $myTabs->endPanel();

	// Start the Tab3 definition
     	echo $myTabs->startPanel("Excel Writer","tab3-id")

?>	

		<div class="clr"></div>
		<div class="col60">
			<fieldset class="adminform">
				<legend><?php echo JText::_( 'Excel Writer Settings' ); ?></legend>

					<table class="admintable">
					<tr>
						<td class="key" valign="top">
							<label for="excelwriter" class="hasTip" title="<?php echo JText::_( 'Excel Writer' ); ?> :: <?php echo JText::_( 'Excel writer selection. Auto-detect will try to detect if you have all required functions installed for UTF8 support and use that if possible. Fallbacks to original Excel 97/2000 writer with limited UTF8 support.' ); ?>">
								<?php echo JText::_( 'Excel Writer' ); ?>:
							</label>
						</td>						
						<td colspan="2">
							<?php echo $this->settings->excelwriter; ?>
						</td>
					</tr>	
					<tr>
						<td class="key" valign="top">
							<label for="excelwriter" class="hasTip" title="<?php echo JText::_( 'CR/LF' ); ?> :: <?php echo JText::_( 'How to handleCarriage Return / Linefeeds.' ); ?>">
								<?php echo JText::_( 'CR/LF' ); ?>:
							</label>
						</td>						
						<td colspan="2">
							<?php echo $this->settings->removereturnxls; ?>
						</td>
					</tr>						
					</table>
			</fieldset>
		</div>

<?php		
	echo $myTabs->endPanel();

	// Start the Tab4 definition
     	echo $myTabs->startPanel("Security","tab4-id")

?>	
		
		<div class="clr"></div>
		<div class="col60">
			<fieldset class="adminform">
				<legend><?php echo JText::_( 'Security Settings' ); ?></legend>

					<table class="admintable">
					<tr>
						<td class="key" valign="top">
							<label for="badwordssql" class="hasTip" title="<?php echo JText::_( 'Check SQL' ); ?> :: <?php echo JText::_( 'CHECK_SQL_DESCR' ); ?>">
								<?php echo JText::_( 'Check SQL' ); ?>:
							</label>
						</td>						
						<td colspan="2">
							<?php echo $this->settings->badwordssql; ?>
						</td>
					</tr>

					<tr>
						<td class="key" valign="top">
							<label for="badwords" class="hasTip" title="<?php echo JText::_( 'Bad Words' ); ?> :: <?php echo JText::_( 'BAD_WORDS_DESCR' ); ?>">
								<?php echo JText::_( 'Bad Words' ); ?>:
							</label>
						</td>						
						<td colspan="2">
							<input type="text" size=80 name="badwords" id="badwords" value="<?php echo $this->settings->badwords; ?>">
						</td>
					</tr>					
					</table>
			</fieldset>
		</div>

<?php		
	echo $myTabs->endPanel();

	// Start the Tab5 definition
     	echo $myTabs->startPanel("Preview","tab5-id")

?>	
		
		<div class="clr"></div>
		<div class="col60">
			<fieldset class="adminform">
				<legend><?php echo JText::_( 'Global Preview Settings' ); ?></legend>

					<table class="admintable">
					<tr>
						<td class="key" valign="top">
							<label for="previewmaxrows" class="hasTip" title="<?php echo JText::_( 'Max Rows' ); ?> :: <?php echo JText::_( 'Max number of rows to show in Preview mode (per Worksheet).' ); ?>">
								<?php echo JText::_( 'Max Rows' ); ?>:
							</label>
						</td>						
						<td colspan="2">
							<input type="text" name="previewmaxrows" id="previewmaxrows" size=4 value="<?php echo $this->settings->previewmaxrows; ?>">
						</td>
					</tr>		
					<tr>
						<td class="key" valign="top">
							<label for="formulas_in_preview" class="hasTip" title="<?php echo JText::_( 'Show Formulas' ); ?> :: <?php echo JText::_( 'Show Formulas in Preview' ); ?>">
								<?php echo JText::_( 'Show Formulas' ); ?>:
							</label>
						</td>						
						<td colspan="2">
							<?php echo $this->settings->formulas_in_preview; ?>
						</td>
					</tr>	
					<tr>
						<td class="key" valign="top">
							<label for="previewdlbutton" class="hasTip" title="<?php echo JText::_( 'Show Download Button' ); ?> :: <?php echo JText::_( 'Show Download Button in Preview' ); ?>">
								<?php echo JText::_( 'Show Download Button' ); ?>:
							</label>
						</td>						
						<td colspan="2">
							<?php echo $this->settings->previewdlbutton; ?>
						</td>
					</tr>					
					</table>
			</fieldset>
		</div>
		
<?php		
	echo $myTabs->endPanel();
 	echo $myTabs->endPane();
?>		
		
		
		
		<div class="clr"></div>

		<input type="hidden" name="option" value="com_sql2excel" />
		<input type="hidden" name="task" value="" />
		<input type="hidden" name="controller" value="sqlexcelsettings" />
		<?php echo JHTML::_( 'form.token' ); ?>
		</form>
