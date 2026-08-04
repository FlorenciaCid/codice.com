<?php 
/*
 * @component SQL 2 Excel Component
 * @copyright Copyright (C) Joomla-R-Us, joomla-r-us.com
 * @license http://www.gnu.org/licenses/gpl-3.0.html GNU/GPLv3
 */

defined('_JEXEC') or die('Restricted access'); 

JHTML::_('behavior.tooltip');
jimport ( 'joomla.html.pane');
$myTabs = & JPane::getInstance ( 'tabs' );

?>


<script type="text/javascript" src="<?php echo JURI::base(); ?>components/com_sql2excel/assets/js/workbook.js"></script>
<script type="text/javascript" src="<?php echo JURI::base(); ?>components/com_sql2excel/assets/js/required.js"></script>

<script language="javascript" type="text/javascript">
<?php echo $this->catArray; ?>
		
<?php echo $this->sheetNames; ?>

		function trim(stringToTrim) {
			return stringToTrim.replace(/^\s+|\s+$/g,"");
		}
		
		function checkSection(elem) {
			// Check that Section is selected
			check_required('section_req_div',elem,'0');
			// Check that Category is selected
			check_required('category_req_div',document.adminForm.category,'0');
		}		

		function submitbutton(pressbutton, parent_id) {
			var form = document.adminForm;
			if (pressbutton == 'cancel') {
				submitform( pressbutton );
				return;
			}
			
			if ( !trim(form.title.value) ) {
				alert("<?php echo JText::_( 'Workbook must have a title', true ); ?>");
			} else {
				if ( !trim(form.link_title.value) ) {
					alert("<?php echo JText::_( 'Please specify a link title!', true ); ?>");
				} else {

					if ( document.adminForm.section.value == 0 ) {
						alert("<?php echo JText::_( 'Please select a section!', true ); ?>");
					} else {
						if ( document.adminForm.category.value == 0 ) {
							alert("<?php echo JText::_( 'Please select a category!', true ); ?>");
						} else {
							var ws = document.adminForm.selected_worksheets;
							if ( ws.length < 1 ) {
								alert("<?php echo JText::_( 'Please select one or more worksheets!', true ); ?>");
							} else {
								var myWS = "";
								for ( i=0; i<ws.length;i++ ) {
							   	myWS = myWS + ws.options[i].value + ",";
								}
								document.adminForm.worksheets.value = myWS;
								submitform(pressbutton);
							}
						}
					}
				}
			}
		}
		</script>

		<form action="index.php" method="post" name="adminForm">

		<div class="col60">
		

<?php
		echo $myTabs->startPane( "mytabs" );
		 		 
		// Start the Tab1 definition
     		echo $myTabs->startPanel(JText::_('General'),"tab1-id")
?>
			<div class="clr"></div>
			<fieldset class="adminform">
				<legend><?php echo JText::_( 'General' ); ?></legend>

					<table class="admintable">
					<tr>
						<td class="key">
							<label for="title" class="hasTip" title="<?php echo JText::_( 'Title' ); ?> :: <?php echo JText::_( 'WB_TITLE_DESCR' ); ?>">
								<?php echo JText::_( 'Title' ); ?>:
							</label>
						</td>
						<td colspan="2">
							<input class="text_area" type="text" name="title" id="title" value="<?php echo $this->sql2excel->title; ?>" size="50" maxlength="255" onKeyUp="check_required('title_req_div',this);"/><div id="title_req_div" style="display: inline;"><?php if ( $this->sql2excel->title == "" ) { echo $this->required; } ?></div>
						</td>
					</tr>
					<tr>
						<td class="key" >
							<label for="link_title" class="hasTip" title="<?php echo JText::_( 'Link Title' ); ?> :: <?php echo JText::_( 'WB_LINK_TITLE_DESCR' ); ?>">
								<?php echo JText::_( 'Link Title' ); ?>:
							</label>
						</td>
						<td colspan="2">
							<input class="text_area" type="text" name="link_title" id="link_title" value="<?php echo $this->sql2excel->link_title; ?>" size="40" maxlength="255" onKeyUp="check_required('ltitle_req_div',this);" /><div id="ltitle_req_div" style="display: inline;"><?php if ( $this->sql2excel->link_title == "" ) { echo $this->required; } ?></div>
						</td>
					</tr>
					
					<tr>
						<td class="key" >
							<label for="filename" class="hasTip" title="[<?php echo JText::_( 'Optional' ); ?>] <?php echo JText::_( 'Filename' ); ?> :: <?php echo JText::_( 'WB_FN_DESCR' ); ?>">
								<?php echo JText::_( 'Filename' ); ?>:
							</label>
						</td>
						<td colspan="2">
							<input class="text_area" type="text" name="filename" id="filename" value="<?php echo $this->sql2excel->filename; ?>" size="40" maxlength="255" onKeyUp="check_required('filename_req_div',this);" /><div id="filename_req_div" style="display: inline;"><?php if ( $this->sql2excel->filename == "" ) { echo $this->required; } ?></div>
						</td>
					</tr>					

					<tr>
						<td class="key">
							<label for="section" class="hasTip" title="<?php echo JText::_( 'Section' ); ?> :: <?php echo JText::_( 'WB_SECTION_DESCR' ); ?>">
								<?php echo JText::_( 'Section' ); ?>:
							</label>
						</td>
						<td colspan="2">
							<?php echo $this->sections; ?><div id="section_req_div" style="display: inline;"><?php if ( $this->sql2excel->section == 0 ) { echo $this->required; } ?></div>
						</td>
					</tr>
					<tr>
						<td class="key" valign="top">
							<label for="category" class="hasTip" title="<?php echo JText::_( 'Category' ); ?> :: <?php echo JText::_( 'WB_CATEGORY_DESCR' ); ?>">
								<?php echo JText::_( 'Category' ); ?>:
							</label>
						</td>
						<td colspan="2">
							<?php echo $this->categories; ?><div id="category_req_div" style="display: inline;"><?php if ( $this->sql2excel->category == 0 ) { echo $this->required; } ?></div>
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
					
					<tr>
						<td class="key" >
							<label for="keywords" class="hasTip" title="<?php echo JText::_( 'Keywords' ); ?> :: <?php echo JText::_( 'Add keywords for search engines' ); ?>">
								<?php echo JText::_( 'Keywords' ); ?>:
							</label>
						</td>
						<td colspan="2">
							<input class="text_area" type="text" name="keywords" id="keywords" value="<?php echo $this->sql2excel->keywords; ?>" size="50" maxlength="255" />
						</td>
					</tr>
					
					<?php if ( $this->sql2excel->id > 0 ) : ?>
					<tr>
						<td class="key" >
							<label for="count" class="hasTip" title="<?php echo JText::_( 'Hits' ); ?> :: <?php echo JText::_( 'Number of hits for the Workbook' ); ?>">
								<?php echo JText::_( 'Hits' ); ?>:
							</label>
						</td>
						<td colspan="2">
							<input class="text_area" type="text" name="count" id="count" value="<?php echo $this->sql2excel->count; ?>" size="50" maxlength="255" />
						</td>
					</tr>	
					<?php endif; ?>						
					
				</table>
			</fieldset>

			<fieldset class="adminform">
				<legend><?php echo JText::_( 'Description' ); ?></legend>

				<table class="admintable">
					<tr>
						<td valign="top" colspan="3">
							<?php
							// parameters : areaname, content, width, height, cols, rows, show xtd buttons
							echo $this->editor->display( 'description',  $this->sql2excel->description, '750', '300', '60', '20', array('pagebreak', 'readmore') ) ;
							?>
						</td>
					</tr>
					

					</table>
			</fieldset>

<?php		
	echo $myTabs->endPanel();


	// Start the Tab2 definition
     	echo $myTabs->startPanel(JText::_('Worksheets'),"tab2-id")

?>
			<div class="clr"></div>
			<fieldset class="adminform">
				<legend><?php echo JText::_( 'Worksheets' ); ?></legend>

					<table class="admintable">
					<tr>
						<td colspan="3">
							<table>
							<tr>
								<td align="center"><b><?php echo JText::_( 'Available Worksheets' ); ?></b></td>
								<td></td>
								<td align="center"><b><?php echo JText::_( 'Selected Worksheets' ); ?></b></td>
								<td></td>
							</tr>
							<tr>
								<td><?php echo $this->worksheets; ?></td>
								<td align="center" valign="middle">
									<a href="#" onClick="return addWS();">
									<img src="<?php echo JURI::base(); ?>components/com_sql2excel/assets/images/arrow-32-right.png" 										 
								 		alt="[Add]"
								 		name="addws"
								 		title="<?php echo JText::_('Add selected worksheet'); ?>"></a><br> <br>
								 	<a href="#" onClick="return remWS();">
								 	<img src="<?php echo JURI::base(); ?>components/com_sql2excel/assets/images/arrow-32-left.png" 										
										alt="[Rem]"
										name="remws"
								 		title="<?php echo JText::_('Add selected worksheet'); ?>"></a><br>
								</td>
								<td><?php echo $this->selworksheets; ?></td>
								<td valign="middle">
									<a href="#" onClick="return moveUpList(document.adminForm.selected_worksheets);">
								 	<img src="<?php echo JURI::base(); ?>components/com_sql2excel/assets/images/arrow-32-up.png"
										alt="[Up]"
										name="moveUp"
								 		title="<?php echo JText::_('Move selected worksheet up'); ?>"></a><br>	<br>
									<a href="#" onClick="return moveDownList(document.adminForm.selected_worksheets);">								 		
								 	<img src="<?php echo JURI::base(); ?>components/com_sql2excel/assets/images/arrow-32-down.png"
										alt="[Down]"
										name="moveDown"
								 		title="<?php echo JText::_( 'Move selected worksheet up'); ?>"></a>								 		
								</td>
							</tr>
							</table>
						</td>
					</tr>
					</table>
			</fieldset>

<?php		
	echo $myTabs->endPanel();


	// Start the Tab3 definition
     	echo $myTabs->startPanel(JText::_('Workbook Parameters'),"tab3-id")

?>

			<div class="clr"></div>
			<fieldset class="adminform">
				<legend><?php echo JText::_( 'Workbook Parameters' ); ?></legend>								
				<table class="admintable">
					<tr>
						<td colspan=9 align="center">Define <a href="http://joomla-r-us.com/sql2excelprowbparms" target="_NEW">Workbook Parameters</a> and create Parameterized Reports using <a href="http://joomla-r-us.com/sql2excelpro" target="_NEW">SQL 2 Excel Pro</a>.</td>
					</tr>					
				</table>
			</fieldset>

<?php		
	echo $myTabs->endPanel();


	// Start the Tab4 definition
     	echo $myTabs->startPanel(JText::_('Preview'),"tab4-id")

?>
			<div class="clr"></div>
			<fieldset class="adminform">
				<legend><?php echo JText::_( 'Preview' ); ?></legend>								
				<table class="admintable">

					<tr>
						<td class="key">
							<label for="preview_hidecols" class="hasTip" title="<?php echo JText::_( 'Show Download Button in Preview' ); ?>">
								<?php echo JText::_( 'Download Button' ); ?>:
							</label>
						</td>
						<td colspan="2">
							<?php echo $this->preview_dl_btn; ?>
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
		</div>
		<div class="clr"></div>
		<input type="hidden" name="worksheets" value="" />
		<input type="hidden" name="option" value="com_sql2excel" />
		<input type="hidden" name="cid[]" value="<?php echo $this->sql2excel->id; ?>" />
		<input type="hidden" name="task" value="" />
		<input type="hidden" name="controller" value="sqlexcelworkbook" />
		<input type="hidden" name="created" value="<?php echo $this->sql2excel->created; ?>" />
		<?php echo JHTML::_( 'form.token' ); ?>
		</form>
