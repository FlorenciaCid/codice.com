<?php defined('_JEXEC') or die('Restricted access');

/**
 * Rule View for MetaTemplate Component
 * 
 * @package		MetaTemplate
 * @subpackage	Components
 * @license		GNU/GPL
 * @copyright	Copyright (C) 2010 Brandon IT Consulting. All rights reserved.
 */


	$style = '.fullwidth {width: 100%;} select.inputbox {width:25em;} table.assigned td, table.assigned th {padding:2px 0; border:1px solid #d0d0d0;} table.assigned{border:1px solid #d0d0d0;} #templates img{cursor:pointer;}';
	$doc = & JFactory::getDocument();
	$doc->addStyleDeclaration($style);

?>

<script language="javascript" type="text/javascript">
	function submitbutton(pressbutton)
	{
		var form = document.adminForm;
		if (pressbutton == 'cancel') {
			submitform( pressbutton );
			return;
		}

		// do field validation
		if (document.getElementById('title').value == ""){
			alert( "<?php echo JText::_( 'Rule must have a title', true ); ?>" );
		} else {
			submitform( pressbutton );
		}
	}
	function allselections( p ) {
		var e = document.getElementById( p );
			e.disabled = true;
		var i = 0;
		var n = e.options.length;
		for (i = 0; i < n; i++) {
			e.options[i].disabled = true;
			e.options[i].selected = true;
		}
	}
	function disableselections( p ) {
		var e = document.getElementById( p );
			e.disabled = true;
	}
	function enableselections( p ) {
		var e = document.getElementById( p );
			e.disabled = false;
	}
	function checkselections( p ) {
		var e = document.getElementById( p );
			e.checked = true;
	}
	
	function checkPhpReturns() {
		var length = $('rule').value.length;
		if ( length == 0 ) {
			$('params_default_php_return0').disabled = true;
			$('params_default_php_return1').disabled = true;
			$('params_default_php_return0').checked = false;
			$('params_default_php_return1').checked = true;
		} else {
			var was_disabled = $('params_default_php_return0').disabled;
			$('params_default_php_return0').disabled = false;
			$('params_default_php_return1').disabled = false;
			if (was_disabled) {
				$('params_default_php_return0').checked = true;
				$('params_default_php_return1').checked = false;
			}
		}
	}
			
	window.addEvent( 'domready', function() {
		<?php if (trim($this->data->rule) == '') { ?>
			$('params_default_php_return0').disabled = true;
			$('params_default_php_return1').disabled = true;
		<?php } ?>

		$('rule').addEvent( 'change', function(event) { checkPhpReturns(); });
		$('rule').addEvent( 'keyup', function(event) { checkPhpReturns(); });
		
		if ($('paramslogged_in_users0') != null) {
			$('paramslogged_in_users0').addEvent( 'click', function(event) { disableselections( 'paramsusergroups') });
			$('paramslogged_in_users1').addEvent( 'click', function(event) { disableselections( 'paramsusergroups') });
			$('paramslogged_in_users2').addEvent( 'click', function(event) { disableselections( 'paramsusergroups') });
			$('paramslogged_in_users3').addEvent( 'click', function(event) { enableselections( 'paramsusergroups') });
			$('paramslogged_in_users4').addEvent( 'click', function(event) { enableselections( 'paramsusergroups') });
<?php if ($this->no_usergroups) { ?>
			disableselections( 'paramsusergroups');
<?php } ?>			
		}		

		$('paramssucceed_rule0').addEvent( 'click', function(event) { disableselections( 'paramssucceed_redirect');disableselections( 'paramssucceed_redirect_url'); });
		$('paramssucceed_rule1').addEvent( 'click', function(event) { disableselections( 'paramssucceed_redirect');disableselections( 'paramssucceed_redirect_url'); });
		$('paramssucceed_rule2').addEvent( 'click', function(event) { enableselections( 'paramssucceed_redirect');enableselections( 'paramssucceed_redirect_url'); });
		
		$('paramsfail_rule0').addEvent( 'click', function(event) { disableselections( 'paramsfail_redirect'); enableselections( 'paramsfail_redirect_url');});
		$('paramsfail_rule1').addEvent( 'click', function(event) { disableselections( 'paramsfail_redirect'); enableselections( 'paramsfail_redirect_url');});
		$('paramsfail_rule2').addEvent( 'click', function(event) { enableselections( 'paramsfail_redirect'); enableselections( 'paramsfail_redirect_url');});

<?php if ($this->no_succeed_redirect) { ?>
		disableselections( 'paramssucceed_redirect');
		disableselections( 'paramssucceed_redirect_url');
<?php } ?>			
<?php if ($this->no_fail_redirect) { ?>
		disableselections( 'paramsfail_redirect');
		disableselections( 'paramsfail_redirect_url');
<?php } ?>			
		});
</script>

<form action="index.php" method="post" name="adminForm" id="adminForm">
<?php echo JHTML::_('form.token'); ?>

<div class="col100">

<div class="col width-50">
	<fieldset class="adminform">
		<legend><?php echo JText::_( 'Details' ); ?></legend>

		<table class="admintable" width="100%">
			<tr>
				<td width="100" align="right" class="key">
					<label for="title" class="editlinktip hasTip" title="<?php echo JText::_( 'Template Title' ); ?>::<?php echo JText::_( 'A descriptive title for your own use.' ); ?>">
						<span><?php echo JText::_( 'Title' ); ?>:</span>
					</label>
				</td>
				<td>
					<input class="text_area" type="text" name="title" id="title" size="50" maxlength="250" value="<?php echo $this->data->title;?>" />
				</td>
			</tr>

			<tr>
				<td valign="top" align="right" class="key">
					<label for="published" class="editlinktip hasTip" title="<?php echo JText::_( 'Published' ); ?>::<?php echo JText::_( 'Should the rule be used?' ); ?>">
						<?php echo JText::_( 'Published' ); ?>:
					</label>
				</td>
				<td>
					<?php echo $this->lists['published']; ?>
				</td>
			</tr>

			<tr>
				<td width="100" align="right" class="key">
					<label for="comments" class="editlinktip hasTip" title="<?php echo JText::_( 'Comments' ); ?>::<?php echo JText::_( 'For your own reference' ); ?>">
						<span><?php echo JText::_( 'Comments' ); ?>:</span>
					</label>
				</td>
				<td>
					<textarea class="text_area" style="width:100%" rows="3" name="comments" id="comments"><?php echo $this->data->comments; ?></textarea>

				</td>
			</tr>


		</table>
		
		<?php echo $this->params->render( 'params', 'details' ); ?>
		
	</fieldset>
	

	<fieldset class="adminform">
		<legend><?php echo JText::_( 'Quick Rules' ); ?></legend>
		
		<?php echo $this->params->render( 'params', 'quick');?>
		
	</fieldset>
	
	<?php if ( is_array( $this->extra_params ) && count( $this->extra_params ) ) {
		foreach ( $this->extra_params as $extra_array ) {
			if ( is_array( $extra_array ) ) foreach ( $extra_array as $extra ) {
	?>
	
		<fieldset class="adminform">
			<legend><?php echo JText::_( $extra['title'] ); ?></legend>
			<?php echo $extra['params']->render( 'params', $extra['section'] ); ?>
		</fieldset>
		
	<?php
			}
		}
	}
	?>
	
	<fieldset class="adminform">
		<legend><?php echo JText::_( 'Advanced' ); ?></legend>

		<table class="admintable" style="width:100%">


			<tr>
				<td width="100" align="right" class="key">
					<label for="rule" class="editlinktip hasTip" title="<?php echo JText::_( 'Rule' ); ?>::<?php echo JText::_( 'create your PHP rule here, returning the name of the template to display.' ); ?>">
						<span><?php echo JText::_( 'PHP' ); ?>:</span>
					</label>
				</td>
				<td>
					<textarea class="text_area" style="width:100%" rows="18" name="rule" id="rule"><?php echo $this->data->rule; ?></textarea><br/>
				</td>
			</tr>

			<tr>
				<td valign="top" align="right" class="key">
					<label for="default_php_return" class="editlinktip hasTip" title="<?php echo JText::_( 'Default PHP return value' ); ?>::<?php echo JText::_( 'If the PHP rule above does not return true, false, or a template name, then what value should be returned by default?' ); ?>">
						<?php echo JText::_( 'Default PHP return value' ); ?>:
					</label>
				</td>
				<td>
					<?php echo $this->lists['default_php_return']; ?>
				</td>
			</tr>


		</table>
	</fieldset>
	
</div>

<div class="col width-50">

	<fieldset class="adminform">
		<legend><?php echo JText::_( 'SUCCEED Actions' ); ?></legend>
		<?php echo $this->params->render( 'params', 'succeedactions');?>
	</fieldset>

	<fieldset class="adminform">
		<legend><?php echo JText::_( 'FAIL Actions' ); ?></legend>
		<?php echo $this->params->render( 'params', 'failactions');?>
	</fieldset>


	<fieldset class="adminform">
		<legend><?php echo JText::_( 'Version Information' ); ?></legend>

		<table class="admintable" width="100%">
			<tr>
				<td class="key">MetaTemplate Component</td>
				<td><?php $v = $this->version; echo $v->data(); ?> <i>(<?php $v = $this->creationdate; echo $v->data(); ?>)</i></td>
			<tr>
			<?php foreach($this->lists['plugin_info'] as $version) { ?>
			<tr>
				<td class="key"><?php echo JText::_( 'Plugin' ); ?></td>
				<td><?php echo @$version['name'] . ' v' .
					@$version['version'] . ' - ' . 
					'<a href="mailto:' . @$version['authoremail'] . '">' . @$version['author'] . '</a> - ' .
					@$version['license'] . ' <i>(' . @$version['creationdate'] . ')</i>'; ?></td>
			</tr>	
			<?php } ?>
			<tr>
				<td colspan="2">See <a href="http://www.metamodpro.com/software/metatemplate" target="_blank">www.metamodpro.com/software/metatemplate</a>
					for upgrades, plugins and support.
				</td>
			</tr>
		</table>
	</fieldset>
	
	<input type="hidden" name="olddefaulttemplate" value="<?php echo htmlentities( $this->defaultTemplate, ENT_QUOTES, 'utf-8');?>" />
	
	<fieldset class="adminform">
		<legend><?php echo JText::_( 'Available Templates' ); ?></legend>
		<div id="templatemessage" class="message" style="display:none"><span id="innermessage"></span><img src="components/com_metatemplate/images/spinner.gif" style="display:none" id="spinner" /></div>
		<table class="admintable" width="100%">
			<tr>
				<td class="key" style="width:100% !important; text-align:left !important;">
					<table cellpadding="0" cellspacing="0" border="0" class="assigned" style="width:100%" id="templates">
						<tr>
							<th style="padding-right: 5px; text-align:center; width:50px" nowrap="nowrap"><?php echo JText::_( 'System Default' ); ?></th>
							<th style="text-align:center"><?php echo JText::_( 'Template' ); ?></th>
							<th style="text-align:center"><?php echo JText::_( 'Actions' ); ?></th>
							<th style="text-align:center"><?php echo JText::_( 'Menu Assignment' ); ?></th>
						</tr>
						<?php foreach ($this->templates as $t) { ?>
						<tr id="tr_<?php echo htmlentities( $t->directory, ENT_QUOTES, 'utf-8'); ?>">
							<td style="text-align:center;padding:0" valign="top">
								<input type="radio" name="defaulttemplate" <?php if ($t->directory == $this->defaultTemplate ) echo 'checked="checked" '; ?>value="<?php echo htmlentities( $t->directory, ENT_QUOTES, 'utf-8'); ?>" />
							</td>
							<td valign="top">
								<a href="index.php?option=com_templates&task=edit&cid[]=<?php echo htmlentities( $t->directory, ENT_QUOTES, 'utf-8'); ?>&client=0" target="_blank" title="<?php echo JText::_("click to edit template in a new window"); ?>"><?php echo htmlentities( $t->name, ENT_QUOTES, 'utf-8'); ?></a>
								<?php if ($t->directory != $t->mosname) echo " (" . JText::_("folder") . ": $t->directory)"; ?>
							</td>
							<td valign="top" align="center">
								<span class="dup" rel="<?php echo htmlentities( $t->directory, ENT_QUOTES, 'utf-8'); ?>##<?php echo htmlentities( $t->name, ENT_QUOTES, 'utf-8'); ?>"><img src="components/com_metatemplate/images/duplicate.gif" alt="duplicate" title="<?php echo JText::_('duplicate'); ?>"/></span>
							</td>
							<td align="center">
							<?php if (array_key_exists( $t->directory, $this->systemAssignedTemplates)) {
								foreach ( $this->systemAssignedTemplates[ $t->directory ] as $assigned ) {
									echo '' . $assigned['name'] . '<br />';
								}
							} else echo '-'; ?>
							</td>
						</tr>
						<?php } ?>
					</table>
				</td>
			</tr>
		</table>
	</fieldset>


	<fieldset class="adminform">
		<legend><?php echo JText::_( 'PHP Help' ); ?></legend>
		<table class="admintable" width="100%">
			<tr>
				<td class="key" style="width:100% !important; text-align:left !important; font-weight:normal;">
				<?php echo $this->helpText(); ?>
				</td>
			</tr>
		</table>
	</fieldset>
</div>


</div>
<div class="clr"></div>

<input type="hidden" name="option" value="com_metatemplate" />
<input type="hidden" name="id" value="<?php echo $this->data->id; ?>" />
<input type="hidden" name="task" value="rules" />
<input type="hidden" name="controller" value="rule" />
</form>

<!-- hidden form for handling template duplication -->

<form id="template_duplication" method="post" action="<?php echo JRoute::_('index.php?option=com_metatemplate'); ?>">
	<?php echo JHTML::_('form.token'); ?>
	<input type="hidden" name="template_id" id="from_template" value="" />
	<input type="hidden" name="format" value="raw" />
	<input type="hidden" name="view" value="ajaxduplicate" />
</form>

<script	type="text/javascript">

function addToSucceedFail( old_folder_name, folder_name, internal_name ) {	
	var old_succeed = $$('#paramssucceed_name option[value=' + old_folder_name + ']');
	var old_fail = $$('#paramsfail_name option[value=' + old_folder_name + ']');
	if (old_fail == null || old_succeed == null) {
		alert("could not find them");
		return;
	}
	var new_succeed = new Element('option', {'value': folder_name });
	new_succeed.appendText( internal_name );
	new_succeed.injectAfter( old_succeed[0] );

	var new_fail = new Element('option', {'value': folder_name });
	new_fail.appendText( internal_name );
	new_fail.injectAfter( old_fail[0] );
}

window.addEvent('domready', function() {
	
	function attachDupClickHandler( dupspan, name ) {
		var myname = name;
		dupspan.addEvent('click', function( e ) {
			$('from_template').setProperty('value', myname );
			$('spinner').setStyle('display','');
			$('templatemessage').setStyle('display','');
			$('innermessage').setHTML( '' );
			
			$('template_duplication').send(
				{
					onComplete: function( response, responseXML) { handleResponse( response ); }
				}
			);
		});
		
	}
	
	function handleResponse( response ) {						
		var message = '';
		var folder_name = '';
		var internal_name = '';
		var old_folder_name = '';
		
		if ( response.substring(0,1) == '0' ) {
			message = '<?php echo str_replace("'", "\'", 
				JText::_("Template duplicated successfully.")); ?>';
			var strings = response.split("##");
			if (strings.length == 4) {
				old_folder_name = strings[1];
				folder_name = strings[2];
				internal_name = strings[3];
			}
		}
		else if ( response == '1' ) message = '<?php echo str_replace("'", "\'", 
			JText::_("Source folder for template was invalid. Please check your template to ensure it is valid.")); ?>';
		else if ( response == '2' ) message = '<?php echo str_replace("'", "\'", 
			JText::_("Duplication failed. templateDetails.xml in source folder was missing or unreadable.")); ?>';
		else if ( response == '3' ) message = '<?php echo str_replace("'", "\'", 
			JText::_("Duplication failed. A folder/template already existed with the new name.")); ?>';
		else if ( response == '4' ) message = '<?php echo str_replace("'", "\'", 
			JText::_("Duplication failed. An error occurred while copying files into the new template folder.")); ?>';
		else if ( response == '5' ) message = '<?php echo str_replace("'", "\'", 
			JText::_("Duplication failed. An error occurred while attempting to edit templateDetails.xml in the new template folder.")); ?>';
		else if ( response == '6' ) message = '<?php echo str_replace("'", "\'", 
			JText::_("Duplication failed. There was an error accessing the source template (this should not happen).")); ?>';
		else if ( response == '7' ) message = '<?php echo str_replace("'", "\'", 
			JText::_("Duplication failed. Invalid session token.")); ?>';
		else {
			message = 	'<?php echo str_replace("'", "\'", 
				JText::_("There was an unknown error, and the template may or may not have been duplicated.")); ?>';
			message += "Message received from Joomla: " + response;
		}
		$('innermessage').setHTML( message );
		$('templatemessage').setStyle('display','');
		$('spinner').setStyle('display','none');
		
		if (folder_name != '') {
			var el = new Element('tr', {'id': 'tr_' + folder_name });
			var td1 = new Element('td', {'style': 'text-align:center;padding:0', 'valign': 'top'});
			td1.setHTML('<input type="radio" name="defaulttemplate" value="' + folder_name + '" />');

			var td2 = new Element('td', {'valign': 'top'});
			td2.setHTML('<a href="index.php?option=com_templates&task=edit&cid[]=' + folder_name + '&client=0" target="_blank" title="<?php echo JText::_("click to edit template in a new window"); ?>">' + internal_name + '</a>');

			var td3 = new Element('td', {'valign': 'top', 'align': 'center'});
			td3.setHTML('<span class="dup" rel="' + folder_name + '##' + internal_name + '"><img src="components/com_metatemplate/images/duplicate.gif" alt="duplicate" title="<?php echo JText::_('duplicate'); ?>"/></span>');

			attachDupClickHandler( td3.getElement("span"), folder_name + '##' + internal_name);
			
			var td4 = new Element('td', {'align': 'center'});
			td4.setHTML('-');

			td1.inject(el);
			td2.inject(el);
			td3.inject(el);							
			td4.inject(el);							
			$(el).injectAfter('tr_' + old_folder_name);
			addToSucceedFail( old_folder_name, folder_name, internal_name );
		}
	}
	
	
	$$('span.dup').each( function(dupspan) {
		attachDupClickHandler( dupspan, dupspan.getProperty('rel') );
	});

});
</script>