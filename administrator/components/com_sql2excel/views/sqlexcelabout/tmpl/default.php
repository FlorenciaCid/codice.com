<?php 
defined('_JEXEC') or die('Restricted access'); 

echo $this->upgradeMsg;


// System Info stuff
$db		= & JFactory::getDBO();		
$dbVersion 	= $db->getVersion();
$dbUTF		= $db->hasUTF();
$phpVersion = phpversion();
if ( substr($phpVersion,0,1) < 5 ) {
	$phpVersion = '<font color="red">' . $phpVersion . '</font>';
} else {
	$phpVersion = '<font color="green">' . $phpVersion . '</font>';
}
if ( $dbUTF ) {
	$dbUTF = '<font color="green">Yes</font>';
} else {
	$dbUTF = '<font color="red">No</font>';
}

if ( function_exists('iconv') ) {
	$iconv = '<font color="green">Yes</font>';
} else {
	$iconv = '<font color="red">No</font>';
}

if ( function_exists('mb_strlen') ) {
	$mbstring = '<font color="green">Yes</font>';
} else {
	$mbstring = '<font color="red">No</font>';
}


?>

<form action="index.php" method="post" name="adminForm">
<table class="adminform">
<tr>
	<td width="75%">
		<table>
		<tr>
			<td width=100>
				<img src="<?php echo JURI::base(); ?>components/com_sql2excel/assets/images/sql2excel_logo.gif">
			</td>
			<td valign="middle" align="left">
				<h1>SQL 2 Excel</h1>
				<span class="small">Version: <?php echo $this->version; ?></span>
			</td>
		</tr>
		<tr>
			<td colspan=2>
				<h3>Help</h3>
				<ul>
					<li> <a href="http://Joomla-R-Us.com/sql2exceldoc"><?php echo JText::_('Documentation'); ?></a>
					<li> <a href="http://Joomla-R-Us.com/forum"><?php echo JText::_('Forum'); ?></a>
					<li> <a href="http://Joomla-R-Us.com/index.php?option=com_joomversion&view=check&f=com_sql2excel&v=<?php echo urlencode($this->version); ?>&Itemid=65"><?php echo JText::_('Check for Updates'); ?></a>
					<li> <a href="http://Joomla-R-Us.com/sql2excelreports"><b><?php echo JText::_('Download sample reports'); ?></b></a>
					<li> <a href="http://Joomla-R-Us.com">Joomla-R-Us</a>
				</ul>
					
			</td>
		</tr>
		<tr>
			<td colspan=2>
				<h3>System Info</h3>
				<ul>
					<li>PHP Version : <?php echo $phpVersion; ?> </li>
					<li>Database Version : <?php echo $dbVersion; ?> </li>
					<li>Database UTF Support : <?php echo $dbUTF; ?> </li>					
					<li>iconv : <?php echo $iconv; ?></li>
					<li>mbstring : <?php echo $mbstring; ?></li>
				</ul>
				<ul>
					<p><a href="http://Joomla-R-Us.com/sql2excelsysreq">System Requirements</a></p>	
				</ul>				
			</td>
		</tr>		
		<tr>
			<td colspan=2>
				<h3>Acknowledgements</h3>
				<ul>
					<li> Parts of SQL 2 Excel are based on:
						<ul>
							<li> Phoca Download by <a href="http://www.phoca.cz">Phoca</a>
							<li> Spreadsheet::WriteExcel:  A library for generating Excel Spreadsheets, Copyright (C) 2002 Xavier Noguer <a href="mailto:xnoguer@rezebra.com">xnoguer@rezebra.com</a>							
						</ul>
				</ul>
					
			</td>
		</tr>		
		</table>
	</td>
	<td valign="top">
		<span style="float: right;">
<?php	
		echo Sql2excelControlPanel::addLogo();	
?>	
	</td>
		</span>
</tr>
</table>
</form>