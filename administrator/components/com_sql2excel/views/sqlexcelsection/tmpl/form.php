<?php defined('_JEXEC') or die('Restricted access'); ?>

<?php JHTML::_('behavior.tooltip'); ?>

<script type="text/javascript" src="<?php echo JURI::base(); ?>components/com_sql2excel/assets/js/required.js"></script>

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

		<div class="col60">
			<fieldset class="adminform">
				<legend><?php echo JText::_( 'Details' ); ?></legend>

					<table class="admintable">
					<tr>
						<td class="key">
							<label for="title" width="100">
								<?php echo JText::_( 'Title' ); ?>:
							</label>
						</td>
						<td colspan="2">
							<input class="text_area" type="text" name="title" id="title" value="<?php echo $this->sql2excel->title; ?>" size="50" maxlength="255" title="<?php echo JText::_( 'A long name to be displayed in headings' ); ?>" onKeyUp="check_required('title_req_div',this);" /><div id="title_req_div" style="display: inline;"><?php if ( $this->sql2excel->title == "" ) { echo $this->required; } ?></div>
						</td>
					</tr>
					<tr>
						<td class="key">
							<label for="alias">
								<?php echo JText::_( 'Alias' ); ?>:
							</label>
						</td>
						<td colspan="2">
							<input class="text_area" type="text" name="alias" id="alias" value="<?php echo $this->sql2excel->alias; ?>" size="50" maxlength="255" title="<?php echo JText::_( 'A short name to appear in menus' ); ?>" />
						</td>
					</tr>
					
					<tr>
						<td width="120" class="key">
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
						<td valign="top" class="key">
							<label for="access">
								<?php echo JText::_( 'Access Level' ); ?>:
							</label>
						</td>
						<td>
							<?php echo $this->extradata['access']; ?>
						</td>
					</tr>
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

			<p><br><?php echo $this->required . ' : ' .   JText::_( 'Required Field'); ?></p>

		</div>
		<div class="clr"></div>

		<input type="hidden" name="option" value="com_sql2excel" />
		<input type="hidden" name="cid[]" value="<?php echo $this->sql2excel->id; ?>" />
		<input type="hidden" name="task" value="" />
		<input type="hidden" name="controller" value="sqlexcelsection" />
		<?php echo JHTML::_( 'form.token' ); ?>
		</form>
