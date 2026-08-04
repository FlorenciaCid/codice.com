<?php defined('_JEXEC') or die('Restricted access'); 
JHTML::_('behavior.tooltip');
echo $this->upgradeMsg;
?>
<form action="<?php echo $this->request_url; ?>" method="post" name="adminForm">
<table>
	<tr>
		<td align="left" width="100%"><?php echo JText::_( 'Filter' ); ?>:
			<input type="text" name="search" id="search" value="<?php echo $this->lists['search'];?>" class="text_area" onchange="document.adminForm.submit();" />
			<button onclick="this.form.submit();"><?php echo JText::_( 'Go' ); ?></button>
			<button onclick="document.getElementById('search').value='';this.form.submit();"><?php echo JText::_( 'Reset' ); ?></button>
		</td>
		<td nowrap="nowrap">
				<?php				
				echo $this->lists['state'];
				echo $this->lists['filter_sectionid'];
				echo $this->lists['filter_categoryid'];
				?>
		</td>
	</tr>
</table>

<div id="editcell">
	<table class="adminlist">
	<thead>
		<tr>
			<th width="5">
				<?php echo JText::_( '#' ); ?>
			</th>
			<th width="5">
				<input type="checkbox" name="toggle" value="" onclick="checkAll(<?php echo count( $this->items ); ?>);" />
			</th>	
			<th class="title" width="25%">
				<?php echo JHTML::_('grid.sort',  'Title', 'title', $this->lists['order_Dir'], $this->lists['order'] ); ?>
			</th>	
			<th class="title" width="15%">
				<?php echo JHTML::_('grid.sort',  'Link Title', 'link_title', $this->lists['order_Dir'], $this->lists['order'] ); ?>
			</th>
			<th width="5%">
				<?php echo JHTML::_('grid.sort',  'Hits', 'count', $this->lists['order_Dir'], $this->lists['order'] ); ?>
			</th>			
			<th width="5%">
				<?php echo JHTML::_('grid.sort',  'Published', 'published', $this->lists['order_Dir'], $this->lists['order'] ); ?>
			</th>	
			<th width="50">
				<?php echo JHTML::_('grid.sort',  'Order', 'ordering', $this->lists['order_Dir'], $this->lists['order'] ); ?>
				<?php echo JHTML::_('grid.order',  $this->items ); ?></th>
			</th>			
			<th width="25">
				<?php echo JHTML::_('grid.sort',  'Access Level', 'access', $this->lists['order_Dir'], $this->lists['order'] ); ?>
			</th>
			<th width="10%">
				<?php echo JHTML::_('grid.sort',  'Section', 'sectionname', $this->lists['order_Dir'], $this->lists['order'] ); ?>
			</th>
			<th width="10%">
				<?php echo JHTML::_('grid.sort',  'Category', 'categoryname', $this->lists['order_Dir'], $this->lists['order'] ); ?>
			</th>
			<th width="40">
				<?php echo JText::_( 'Download' ); ?>
			</th>			
			<th width="5">
				<?php echo JHTML::_('grid.sort',  'ID', 'id', $this->lists['order_Dir'], $this->lists['order'] ); ?>
			</th>				
		</tr>
	</thead>
	<tfoot>
		<tr>
			<td colspan="12"><?php echo $this->pagination->getListFooter(); ?></td>
		</tr>
	</tfoot>
	<?php
	$k = 0;
	for ($i=0, $n=count( $this->items ); $i < $n; $i++)	{
		$row = &$this->items[$i];
		$checked 	= JHTML::_('grid.id',   $i, $row->id );
		$link 		= JRoute::_( 'index.php?option=com_sql2excel&controller=sqlexcelworkbook&task=edit&cid[]='. $row->id );
		$published 	= JHTML::_('grid.published', $row, $i );
		$access 	= JHTML::_('grid.access',   $row, $i );


		?>
		<tr class="<?php echo "row$k"; ?>">
			<td align="center">
				<?php echo $row->id; ?>
			</td>
			<td align="center">
				<?php echo $checked; ?>
			</td>
			<td>
				<a href="<?php echo $link; ?>"><?php echo $row->title; ?></a>
			</td>
			<td>
				<a href="<?php echo $link; ?>"><?php echo $row->link_title; ?></a>
			</td>	
			<td align="center">
				<?php echo $row->count; ?>
			</td>			
			<td align="center">
				<?php echo $published;?>
			</td>	
			<td class="order">
				<span><?php echo $this->pagination->orderUpIcon( $i, true, 'orderup', 'Move Up', $this->ordering); ?></span>
				<span><?php echo $this->pagination->orderDownIcon( $i, $n, true, 'orderdown', 'Move Down', $this->ordering ); ?></span>
				<?php $disabled = $this->ordering ?  '' : 'disabled="disabled"'; ?>
				<input type="text" name="order[]" size="5" value="<?php echo $row->ordering;?>" <?php echo $disabled ?> class="text_area" style="text-align: center" />
				
			</td>	
			<td align="center">
				<?php echo $access; ?>
			</td>
			<td align="center">
				<?php echo $row->sectionname; ?>
			</td>
			<td align="center">
				<?php echo $row->categoryname; ?>
			</td>
			<td align="center">
				<?php 
	        			// Download link
	        			$url = 'index.php?option=com_sql2excel&controller=download&task=dl&id='.$row->id;
					echo '<a href="' . $url . '">' . JText::_( 'Download' ) . '</a>'; 
				?>
			</td>			
			<td align="center">
				<?php echo $row->id; ?>
			</td>				
		</tr>
		<?php
		$k = 1 - $k;
	}
	?>
	</table>
</div>

<input type="hidden" name="option" value="com_sql2excel" />
<input type="hidden" name="task" value="" />
<input type="hidden" name="boxchecked" value="0" />
<input type="hidden" name="filter_order" value="<?php echo $this->lists['order']; ?>" />
<input type="hidden" name="filter_order_Dir" value="<?php echo $this->lists['order_Dir']; ?>" />
<input type="hidden" name="controller" value="sqlexcelworkbook" />
<?php echo JHTML::_( 'form.token' ); ?>
</form>
