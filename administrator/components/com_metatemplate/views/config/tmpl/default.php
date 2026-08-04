<?php
/**
 * @package    MetaTemplate
 * @license    GNU/GPL
 * @copyright	Copyright (C) 2010 Brandon IT Consulting. All rights reserved.
 */

	defined('_JEXEC') or die('Restricted access');
	require_once( JPATH_COMPONENT_ADMINISTRATOR . DS . 'controllers' . DS . 'config.php' );

?>

<h1><?php echo JText::_("MetaTemplate Configuration");?></h1>

	<table class="adminlist" cellspacing="0" cellpadding="3">
	<thead>
		<tr>
			<th style="text-align:left;">GeoIP.dat <?php echo JText::_( $this->geoip_readable ? "location" : "location will be" ); ?>:</th>
			<th style="text-align:center; width:80px;"><?php echo JText::_("found"); ?></th>
			<th style="text-align:center; width:80px;"><?php echo JText::_("writable"); ?></th>
			<th style="text-align:center; width:80px;"><?php echo JText::_("age (days)"); ?></th>
		</tr>
	</thead>
		<tr>
			<td><?php echo $this->geoip_path ?></td>
			<td style="text-align:center;"><?php echo $this->geoip_readable ? JText::_("yes") : JText::_("no"); ?></td>
			<td style="text-align:center;"><?php echo $this->geoip_writable ? JText::_("yes") : JText::_("no"); ?></td>
			<td style="text-align:center;">
				<?php if ( $this->geoip_readable ) { ?>
					<?php echo $this->geoip_age; ?>
				<?php } else echo "-"; ?>
			</td>
		</tr>
	
		<?php if ( $this->geoip_age > date("j") ) { ?>
			<tr><td colspan="4"><span style="color:red"><i><?php echo JText::_("TIME TO UPDATE"); ?></i></span></td></tr>
		<?php } ?>
	
	</table>

	<table class="adminlist" cellspacing="0" cellpadding="3">
	<thead>
		<tr>
			<th style="text-align:left;">GeoLiteCity.dat <?php echo JText::_( $this->geolitecity_readable ? "location" : "location will be" ); ?>:</th>
			<th style="text-align:center; width:80px;"><?php echo JText::_("found"); ?></th>
			<th style="text-align:center; width:80px;"><?php echo JText::_("writable"); ?></th>
			<th style="text-align:center; width:80px;"><?php echo JText::_("age (days)"); ?></th>
		</tr>
	</thead>
		<tr>
			<td><?php echo $this->geolitecity_path ?></td>
			<td style="text-align:center;"><?php echo $this->geolitecity_readable ? JText::_("yes") : JText::_("no"); ?></td>
			<td style="text-align:center;"><?php echo $this->geolitecity_writable ? JText::_("yes") : JText::_("no"); ?></td>
			<td style="text-align:center;">
				<?php if ( $this->geolitecity_readable ) { ?>
					<?php echo $this->geolitecity_age; ?>
				<?php } else echo "-"; ?>
			</td>
		</tr>

		<?php if ( $this->geolitecity_age > date("j") ) { ?>
			<tr><td colspan="4"><span style="color:red"><i><?php echo JText::_("TIME TO UPDATE"); ?></i></span></td></tr>
		<?php } ?>

	</table>

<table style="margin:8px 0">
<tr><td>
<form action="index.php" method="post" name="updateForm" id="updateForm" onsubmit="javascript:return confirm('<?php echo JText::_('Depending the speed of your network connection, it can take some time for this file to download. Continue?'); ?>')">
	<?php echo JHTML::_('form.token'); ?>
	<input type="submit" name="submit" value="<?php echo JText::_("Download latest GeoLite Country database"); ?>..." style="cursor:pointer;" />
	<input type="hidden" name="option" value="com_metatemplate" />
	<input type="hidden" name="task" value="update_geoip" />
	<input type="hidden" name="controller" value="config" />
</form>
</td>
<td>
<form action="index.php" method="post" name="updateFormCity" id="updateFormCity" onsubmit="javascript:return confirm('<?php echo JText::_('Depending the speed of your network connection, it can take some time for this file to download. Continue?'); ?>')">
	<?php echo JHTML::_('form.token'); ?>
	<input type="submit" name="submit" value="<?php echo JText::_("Download latest GeoLite City database"); ?>..." style="cursor:pointer;" />
	<input type="hidden" name="option" value="com_metatemplate" />
	<input type="hidden" name="task" value="update_geolitecity" />
	<input type="hidden" name="controller" value="config" />
</td>
</tr>
</table>

<p><b>GeoIP.dat.gz</b> <?php echo JText::_("can also be obtained from"); ?> <?php echo MAXMIND_GEOIP_DAT_GZ_FILE_PATH; ?></p>
<p><b>GeoLiteCity.dat.gz</b> <?php echo JText::_("can also be obtained from"); ?> <?php echo MAXMIND_GEOLITECITY_DAT_GZ_FILE_PATH; ?></p>