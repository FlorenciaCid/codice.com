<?php

// no direct access
defined('_JEXEC') or die('Restricted access');

?>

<form action="index.php" method="post" name="adminForm">
<div id="editcell">
	<table>
				<tr>
					<td width="100%">
						<?php echo JText::_( 'Filter' ); ?>:
						<input type="text" name="search" id="search" value="<?php echo $this->lists['search'];?>" class="text_area" onchange="document.adminForm.submit();" title="<?php echo JText::_( 'Filter by title or enter article ID' );?>"/>
						<button onclick="this.form.submit();"><?php echo JText::_( 'Go' ); ?></button>
						<button onclick="document.getElementById('search').value='';this.form.getElementById('filter_state').value='';this.form.submit();"><?php echo JText::_( 'Reset' ); ?></button>
					</td>
				</tr>
			</table>
	<table class="adminlist" cellspacing="1">
	<thead>
		<tr>
		<tr>
			<th width="30" align = "right"><?php echo JHTML::_('grid.sort',   'ID', 'c.'.$this->lists['fid'], $this->lists['order_Dir'], $this->lists['order'] ); ?></th>
			<th width="30"><input type="checkbox" name="toggle" value="" onclick="checkAll(<?php echo count( $this->items ); ?>);" /></th>
			<th class="title"><?php echo JHTML::_('grid.sort',   'Title', 'c.'.$this->lists['ftitle'], $this->lists['order_Dir'], $this->lists['order'] ); ?></th>
			<th ><?php echo JText::_('Content'); ?></th>
		</tr>
	</thead>
	<tfoot>
		<tr>
			<td colspan="4">
				<?php echo $this->page->getListFooter(); ?>
			</td>
	</tfoot>
	<tbody>	<?php
	$k = 0;
	for ($i=0, $n=count( $this->items ); $i < $n; $i++)
	{
		$row = &$this->items[$i];
		$checked 	= JHTML::_('grid.id',   $i, $row->id );
		$editLink	= JRoute::_("index.php?option=com_joodb&task=editdata&view=editdata&joodbid=".$this->lists['joodbid']."&cid[]=".$row->{$this->lists['fid']});
		?>
		<tr class="<?php echo "row$k"; ?>">
			<td align = "right"><?php echo $row->{$this->lists['fid']}; ?></td>
			<td align = "center"><?php echo $checked; ?></td>
			<td><a href='<?php echo $editLink; ?>'><?php  echo $row->{$this->lists['ftitle']}; ?></a></td>
			<td><?php echo substr(strip_tags($row->{$this->lists['fcontent']}),0,120); ?> &hellip;</td>
		</tr>
		<?php
		$k = 1 - $k;
	}
	?>
	</tbody>
</table>

<input type="hidden" name="option" value="com_joodb" />
<input type="hidden" name="boxchecked" value="0" />
<input type="hidden" name="joodbid" value="<?php echo $this->lists['joodbid']; ?>" />
<input type="hidden" name="task" value="" />
<input type="hidden" name="view" value="listdata" />
<input type="hidden" name="filter_order" value="<?php echo $this->lists['order']; ?>" />
<input type="hidden" name="filter_order_Dir" value="<?php echo $this->lists['order_Dir']; ?>" />
<?php echo JHTML::_( 'form.token' );?>
</div>
</form>

