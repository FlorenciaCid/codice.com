<?php defined( '_JEXEC' ) or die( 'Restricted access' );?>
<div align="center">
	<img id="tpscurimg" src="<?php echo $lists['current_image'];?>" width="<?php echo $params->get('width', 140);?>" onerror="this.src='<?php echo JURI::base(true);?>/modules/mod_templateselector/images/no_image.png';"/>
</div>
<form method="post" id="tmplSelectForm" name="tmplSelectForm">
	<div align="center">
	<?php echo $lists['list'];?>
	</div>
	<?php if($params->get('displaythumbnail')):?>

	<?php endif;?>
	<div align="center">
		<input type="submit" class="button" name="resetTemplate" onclick="document.getElementById('tmplSelectForm').templatedirectory.value='';" value="<?php echo $params->get('resetbtn', JText::_('Reset'));?>" />
		<input type="submit" class="button" name="changeTemplate" value="<?php echo $params->get('switchbtn', JText::_('Switch'));?>" />
		<input type="hidden" name="templatedirectory" value="<?php echo $lists['selected'];?>" />
	</div>
</form>