<?php defined('_JEXEC') or die('Restricted access'); ?>

<form action="index.php" method="post" name="adminForm">
<table class="adminform">
<tr>
	<td width="75%" valign="top">
	<div id="cpanel">
			
<?php
	echo Sql2excelControlPanel::addButton( 	'index.php?option=com_sql2excel&view=sqlexcelsections', 
						'icon-48-sections.png', 
						JText::_( 'Sections' ) );
	echo Sql2excelControlPanel::addButton( 	'index.php?option=com_sql2excel&view=sqlexcelcategories', 
						'icon-48-categories.png', 
						JText::_( 'Categories' ) );					
	echo Sql2excelControlPanel::addButton( 	'index.php?option=com_sql2excel&view=sqlexcelworksheets', 
						'icon-48-worksheets.gif', 
						JText::_( 'Worksheets' ) );
	echo Sql2excelControlPanel::addButton( 	'index.php?option=com_sql2excel&view=sqlexcelworkbooks', 
						'icon-48-workbooks.png', 
						JText::_( 'Workbooks' ) );	
	echo Sql2excelControlPanel::addButton( 	'index.php?option=com_sql2excel&view=sqlexceldatabases', 
						'icon-48-databases.png', 
						JText::_( 'Databases' ) );	
	echo Sql2excelControlPanel::addButton( 	'index.php?option=com_sql2excel&view=sqlexcelschedules', 
						'icon-48-schedules.png', 
						JText::_( 'Schedules' ) );
	echo Sql2excelControlPanel::addButton( 	'index.php?option=com_sql2excel&view=sqlexcelsettings', 
						'icon-48-settings.png', 
						JText::_( 'Settings' ) );						
	echo Sql2excelControlPanel::addButton( 	'index.php?option=com_sql2excel&view=sqlexcelabout', 
						'icon-48-about.png', 
						JText::_( 'About' ) );							
?>

	<div style="clear:both">&nbsp;</div>
	</div>
	<div style="margin: 25px;">
		<?php
		if ( $this->upgradeMsg != '' ) {
			echo $this->upgradeMsg;
		} else {
			echo '<a href="index.php?option=com_sql2excel&controller=sqlexcelsampledata&task=add"><img src="' . JURI::base() . 'components/com_sql2excel/assets/images/add-sample-data.png" alt="' . JText::_('Add Sample Data') . '"></a>';
			echo '&nbsp;&nbsp;&nbsp;';
			echo '<a href="http://Joomla-R-Us.com/index.php?option=com_joomversion&view=check&f=com_sql2excel&v=' . $this->version . '&Itemid=65"><img src="' . JURI::base() . 'components/com_sql2excel/assets/images/check_for_updates.png" alt="' . JText::_('Check for Updates') . '"></a>';				
		}
		?>
	</div>	
	</td>
	
	<td align="right" valign="top">
		<span style="float: right;">	
<?php
		echo Sql2excelControlPanel::addLogo();	
?><object height="350" width="290" codebase="http://download.macromedia.com/pub/shockwave/cabs/flash/swflash.cab#version=9,0,124,0" classid="clsid:d27cdb6e-ae6d-11cf-96b8-444553540000">
<param name="id" value="TwitterWidget" />
<param name="align" value="middle" />
<param name="allowScriptAccess" value="always" />
<param name="allowFullScreen" value="false" />
<param name="quality" value="high" />
<param name="bgcolor" value="#000000" />
<param name="FlashVars" value="userID=64222029&styleURL=http://static.twitter.com/flash/widgets/profile/smooth.xml" />
<param name="src" value="http://static.twitter.com/flash/widgets/profile/TwitterWidget.swf" /><embed height="350" width="290" src="http://static.twitter.com/flash/widgets/profile/TwitterWidget.swf" flashvars="userID=64222029&styleURL=http://static.twitter.com/flash/widgets/profile/smooth.xml" bgcolor="#000000" quality="high" allowfullscreen="false" allowscriptaccess="always" align="middle" id="TwitterWidget" type="application/x-shockwave-flash"></embed>
</object>
		</span>
	</td>
</tr>
</table>
</form>

