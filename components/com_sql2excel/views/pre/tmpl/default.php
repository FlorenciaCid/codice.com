<?php defined('_JEXEC') or die('Restricted access'); ?>

<h1><?php echo $this->wbtitle; ?></h1>


<div id="ajaxtabs-container">
<table class="ajax-tabs">
  <tr class="ajax-tabs-top">
  	<?php
  		$i=1;
  		foreach ($this->worksheets as $ws ) {
  			if ( $i == 1 ) {
  				$id = ' id="sheet1" ';
  				$ws1ID = $ws->id;
  			} else {
  				$id='';
  			}
    			echo '<td ' . $id . ' style="" onClick="UpdateTab(this,' . $ws->id . ');" onMouseOver = "selTab(this,1);" onMouseOut  = "selTab(this,0);"><b>&nbsp;' . str_replace(' ', '&nbsp;', $ws->sheetname) . '&nbsp;</b></td> ';		
    			$i++;
    		}
  	?>  	
    <td style="width:100%;"></td>
  </tr>
  <tr>
<?php
	$cspan = count($this->worksheets) + 1;	
    	echo '<td colspan="' . $cspan . '" id="ajax-tabs-content"></td>';
?>
  </tr>
</table>
</div>

<?php if ( $this->downloadButton ) : ?>
<p>
<br>
<form type="get" action="index.php">
<center>
<input type="submit" value="&nbsp;&nbsp;<?php echo JText::_( 'Download Spreadsheet'); ?>&nbsp;&nbsp;">
</center>
<input type="hidden" name="option" value="com_sql2excel">
<input type="hidden" name="controller" value="download">
<input type="hidden" name="task" value="dl">
<input type="hidden" name="id" value="<?php echo $this->wb_id; ?>">
</form>
<br>
</p>
<?php endif; ?>

<script type="text/javascript">
// data load
function UpdateTab( tab, request )
{
  var id_name  = 'ajax-tabs-content';
  var text  = '<img style="position:relative;top:3px;"' + 'src="<?php echo JURI::base(); ?>components/com_sql2excel/assets/images/loading_01.gif"> <?php echo JText::_( 'Loading...'); ?>';
  var caching  = true;
  var template  = '%code%';
  selTab( tab, 2 );
  cbaUpdateElement(
    id_name,
    '<?php echo JURI::base(); ?>index.php?option=com_sql2excel&controller=preview&task=ws&wbid=<?php echo $this->wb_id; ?>&id=' + request,
    text,
    caching,
    template);
}

var tab1H = document.getElementById('sheet1');
var currTabH=tab1H;
var currWS=<?php echo $ws1ID; ?>;
</script>

<script type="text/javascript" defer>
setTimeout ( "UpdateTab(tab1H,<?php echo $ws1ID; ?>)", 100 );
</script>