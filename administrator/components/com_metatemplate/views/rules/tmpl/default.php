<?php defined('_JEXEC') or die('Restricted access');

/**
 * Rules View for MetaTemplate Component
 * 
 * @package    MetaTemplate
 * @subpackage Components
 * @license		GNU/GPL
 * @copyright	Copyright (C) 2010 Brandon IT Consulting. All rights reserved.
 */

?>

<h1><?php echo JText::_("Rule Chain");?></h1>

<form action="index.php" method="post" name="adminForm">
<?php echo JHTML::_('form.token'); ?>

<div id="editcell">
	<table class="adminlist">
	<thead>
		<tr>
			<th width="5">
				<?php echo JText::_( 'ID' ); ?>
			</th>
			<th width="20">
				<input type="checkbox" name="toggle" value="" onclick="checkAll(<?php echo count( $this->items ); ?>);" />
			</th>
			<th width="5%" nowrap="nowrap">
				<?php echo JText::_( 'Published' ); ?>
			</th>
			<th>
				<?php echo JText::_( 'MetaTemplate Rule' ); ?>
			</th>
			<th>
				<?php echo JText::_( 'Success template' ); ?>
			</th>
			<th>
				<?php echo JText::_( 'Failure template' ); ?>
			</th>
			
			<th width="8%" nowrap="nowrap">
				<?php echo JHTML::_('grid.order',  $this->items ); ?>
			</th>
		</tr>
	</thead>
	<?php
	$k = 0;
	for ($i=0, $n=count( $this->items ); $i < $n; $i++)	{
		$row = &$this->items[$i];
		JFilterOutput::objectHTMLSafe( $row ); // escape values for display

		$checked 	= JHTML::_('grid.id',   $i, $row->id );
		$link 		= JRoute::_( 'index.php?option=com_metatemplate&controller=rule&task=edit&cid[]='. $row->id );
		$published	= JHTML::_('grid.published', $row, $i );
		$ordering	= true;
		
		?>
		<tr class="<?php echo "row$k"; ?>">
			<td>
				<?php echo $row->id; ?>
			</td>
			<td>
				<?php echo $checked; ?>
			</td>
			<td align="center">
				<?php echo $published; ?>
			</td>
			<td>
				<a href="<?php echo $link; ?>"><?php echo $row->title; ?></a>
			</td>
			<td>
				<?php echo $row->params->get('succeed_name') ? $row->params->get('succeed_name') : ( '<i>' . JText::_('none') . '</i>' ); ?>
				(<?php if ( $row->params->get('succeed_rule') == 0 ) echo JText::_('stop');
					else if ( $row->params->get('succeed_rule') == 1 ) echo JText::_("continue");
					else if ( $row->params->get('succeed_rule') == 2 ) echo JText::_("redirect");  ?>)
			</td>
			<td>
				<?php echo $row->params->get('fail_name') ? $row->params->get('fail_name') : ( '<i>' . JText::_('none') . '</i>' ); ?>
				(<?php if ( $row->params->get('fail_rule') == 0 ) echo JText::_('stop');
					else if ( $row->params->get('fail_rule') == 1 ) echo JText::_("continue");
					else if ( $row->params->get('fail_rule') == 2 ) echo JText::_("redirect");  ?>)
				
			</td>
		
			<td class="order">
				<span><?php echo $this->pagination->orderUpIcon( $i, ($i > 0),'orderup', 'Move Up', $ordering ); ?></span>
				<span><?php echo $this->pagination->orderDownIcon( $i, $n, ($i < $n), 'orderdown', 'Move Down', $ordering ); ?></span>
				<?php $disabled = $ordering ?  '' : 'disabled="disabled"'; ?>
				<input type="text" name="order[]" size="5" value="<?php echo $row->ordering;?>" <?php echo $disabled ?> class="text_area" style="text-align: center" />
			</td>
			
		</tr>
		<?php
		$k = 1 - $k;
	}
	?>
	</table>
</div>

<input type="hidden" name="option" value="com_metatemplate" />
<input type="hidden" name="task" value="nothing" />
<input type="hidden" name="boxchecked" value="0" />
<input type="hidden" name="controller" value="rule" />
</form>
