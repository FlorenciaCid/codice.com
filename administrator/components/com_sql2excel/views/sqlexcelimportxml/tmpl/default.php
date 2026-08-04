<?php 
/*
 * @component SQL 2 Excel Component
 * @copyright Copyright (C) Joomla-R-Us, joomla-r-us.com
 * @license http://www.gnu.org/licenses/gpl-3.0.html GNU/GPLv3
 */
defined('_JEXEC') or die('Restricted access'); 
?>

<script type="text/javascript" src="<?php echo JURI::base(); ?>components/com_sql2excel/assets/js/workbook.js"></script>


<div class="header icon-48-sql2excelworkbooks">
<?php echo JText::_( 'SQL 2 Excel Pro : Workbooks' ) . ' : ' . JText::_( 'Import'); ?>
</div>

<p><br></p>

<script language="javascript" type="text/javascript">
<?php echo $this->catArray; ?>

function validateForm() {
	var sectionH = document.getElementById('section');
	var section = sectionH.options[sectionH.selectedIndex].value;
	if ( section == 0 ) {
		alert("<?php echo JText::_( 'Please select a Section'); ?>");	
		return false;
	}
	var catH = document.getElementById('category');
	if ( catH.selectedIndex < 0 ) {
		alert("<?php echo JText::_( 'Please select a Category'); ?>");	
		return false;

	} else {
		var category = catH.options[catH.selectedIndex].value;
		if ( category == 0 ) {
			alert("<?php echo JText::_( 'Please select a Category'); ?>");	
			return false;		
		}
	}
	
	var fileH = document.getElementById('uploadedfile');
	var fileName = fileH.value;
	if ( fileName.length > 0 ) {
		var ext = fileName.substr(fileName.lastIndexOf('.') + 1);
		var extUpper=ext.toUpperCase();
		if ( extUpper != "XML" ) {
			alert("<?php echo JText::_( 'Invalid file type. Only XML files are allowed!'); ?>");
			return false;
		}
	} else {
		alert("<?php echo JText::_( 'Please specify a filename'); ?>");
		return false;
	}
	
	return true;
}


</script>

			<form enctype="multipart/form-data" action="index.php" method="POST" name="adminForm" onSubmit="return validateForm();">
			<div class="col60">
			
				<ul>
				<p><?php echo JText::_('IMPORT_XML_DESCR'); ?></p>
				<p><?php echo JText::_( 'Download sample reports from' ); ?> <a href="http://Joomla-R-Us.com/sql2excelreports" target="_NEW">http://Joomla-R-Us.com/sql2excelreports</a></p> 
				</ul>
				
				<fieldset class="adminform">
					<legend><?php echo JText::_( 'File' ); ?></legend>
	
					<table class="admintable">
						<tr>
							<td class="key">
								<label for="section" width="100">
									<?php echo JText::_( 'Section' ); ?>:
								</label>
							</td>
							<td colspan="2">
								<?php echo $this->sections; ?>
							</td>
						</tr>
						
						<tr>
							<td class="key">
								<label for="category" width="100">
									<?php echo JText::_( 'Category' ); ?>:
								</label>
							</td>
							<td colspan="2">
								<?php echo $this->categories; ?>
							</td>
						</tr>						
					
						<tr>
							<td class="key">
								<label for="uploadedfile" width="100">
									<?php echo JText::_( 'XML file' ); ?>:
								</label>
							</td>
							<td colspan="2">
								<input name="uploadedfile" id="uploadedfile" type="file" size="80" />
							</td>
						</tr>
						
						<tr>
							<td height=30 valign="bottom" colspan=3><input type="submit" value="<?php echo JText::_( 'Import' ); ?>"></td>
						</tr>
	
					</table>
			</fieldset>
			
			
			</div>
			
			<input type="hidden" name="option" value="com_sql2excel" />
			<input type="hidden" name="task" value="importxml" />
			<input type="hidden" name="controller" value="sqlexcelimportxml" />
			<?php echo JHTML::_( 'form.token' ); ?>
			</form>
		