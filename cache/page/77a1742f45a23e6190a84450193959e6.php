<?php die("Access Denied"); ?>
<?xml version="1.0" encoding="utf-8"?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="es-es" lang="es-es" dir="ltr" >
<head>
	  <meta http-equiv="content-type" content="text/html; charset=utf-8" />
  <meta name="robots" content="index, follow" />
  <meta name="keywords" content="joomla, Joomla" />
  <meta name="title" content="Presentación de trabajos" />
  <meta name="author" content="Administrator" />
  <meta name="description" content="Punto de encuentro de los Docentes Universitarios de Comercialización y cátedras afines de Argentina y América Latina." />
  <meta name="generator" content="Joomla! 1.5 - Open Source Content Management" />
  <title>Presentación de trabajos</title>
  <link href="/public_html/templates/beez/favicon.ico" rel="shortcut icon" type="image/x-icon" />
  <script type="text/javascript" src="/public_html/media/system/js/mootools.js"></script>
  <script type="text/javascript" src="/public_html/media/system/js/caption.js"></script>
  <script type="text/javascript" src="http://www.educa-al.com.ar/public_html/components/com_jcalpro/lib/shajax.js"></script>
  <script type="text/javascript">
/* default values for unobtrusive ajax function of shajax */
<!--/*--><![CDATA[//><!--
shajax.shajaxProgressImage = '<img src="http://www.educa-al.com.ar/public_html/components/com_jcalpro/images/ajax-loader.gif" border="0"  alt="progress" style="vertical-align: middle" hspace="2"/>';
shajax.shajaxLiveSiteUrl = 'http://www.educa-al.com.ar/public_html/';
//--><!]]>

<!--
/*
 **********************************************
 Copyright (c) 2006-2009 Anything-Digital.com
 **********************************************
 This program is free software; you can redistribute it and/or modify
 it under the terms of the GNU General Public License as published by
 the Free Software Foundation; either version 2 of the License, or
 (at your option) any later version.
 This header must not be removed. Additional contributions/changes
 may be added to this header as long as no information is deleted.
 **********************************************
 $Id: template.js 312 2009-06-01 18:19:26Z shumisha $
 */

document.imageArray = new Array(10);
preloadImage(0, 'http://www.educa-al.com.ar/public_html/components/com_jcalpro/themes/default/images/addsign.gif',
  'http://www.educa-al.com.ar/public_html/components/com_jcalpro/themes/default/images/addsign_a.gif');

function preloadImage() {
  var args = preloadImage.arguments;
  document.imageArray[args[0]] = new Array(args.length - 1);

  for ( var i = 1; i < args.length; i++) {
    document.imageArray[args[0]][i - 1] = new Image;
    document.imageArray[args[0]][i - 1].src = args[i];
  }
}

function showOnBar(Str) {
  window.status = Str;
  return true;
}

function cOn(myObject, color) {
  if (document.getElementById || (document.all && !(document.getElementById))) {
    if (!color)
      color = "#6187E5"

    myObject.style.backgroundColor = color;
  }
}

function cOut(myObject, color) {
  if (document.getElementById || (document.all && !(document.getElementById))) {
    if (!color)
      color = "#5177C5"

    myObject.style.backgroundColor = color;
  }
}

function cal_switchImage(imgName, imgSrc) {
  if (document.images) {
    if (imgSrc != "none") {
      document.images[imgName].src = imgSrc;
    }
  }
}

function verify(msg) {
  if (!msg)
    msg = "Are you absolutely sure that you want to delete this item?";

  // all we have to do is return the return value of the confirm() method
  return confirm(msg);
}

function jclGetElement(psID) {
  if (document.all) {
    return document.all[psID];
  }

  else if (document.getElementById) {
    return document.getElementById(psID);
  }

  else {
    for (iLayer = 1; iLayer < document.layers.length; iLayer++) {
      if (document.layers[iLayer].id == psID)
        return document.layers[iLayer];
    }
  }

  return Null;
}

/*
 * returns a cookie variable with the given name.
 */
function jclGetCookie(name) {
  var dc = document.cookie;
  var prefix = extcal_cookie_id + '_' + name + "=";
  var begin = dc.indexOf("; " + prefix);

  if (begin == -1) {
    begin = dc.indexOf(prefix);

    if (begin != 0)
      return null;
  }

  else {
    begin += 2;
  }

  var end = document.cookie.indexOf(";", begin);

  if (end == -1) {
    end = dc.length;
  }

  return unescape(dc.substring(begin + prefix.length, end));
}

/*
 * Sets a Cookie with the given name and value.
 */
function jclSetCookie(name, value, persistent) {
  var today = new Date();
  var expiry = new Date(today.getTime() + 364 * 24 * 60 * 60 * 1000); // 364
  // days
  var expires = "";
  var domain = extcal_cookie_domain;
  var path = extcal_cookie_path;
  var secure = false;
  var prefix = extcal_cookie_id + '_' + name + "=";

  if (persistent) {
    expires = "; expires = " + expiry.toGMTString();
  }

  document.cookie = prefix + escape(value) + ((expires) ? expires : "")
  + ((path) ? "; path=" + path : "")
  + ((domain) ? "; domain=" + domain : "")
  + ((secure) ? "; secure" : "") + ';';
}

// ==========================================
// Set DIV ID to hide
// ==========================================

function jcl_hide_div(itm) {
  if (!itm)
    return;

  itm.style.display = "none";
}

// ==========================================
// Set DIV ID to show
// ==========================================

function jcl_show_div(itm) {
  if (!itm)
    return;

  itm.style.display = "";
}

// ==========================================
// Toggle category
// ==========================================

function togglecategory(fid, add) {
  saved = new Array();
  clean = new Array();

  // ==========================================
  // Get any saved info
  // ==========================================

  if (tmp = jclGetCookie('collapseprefs')) {
    saved = tmp.split(",");
  }

  // ==========================================
  // Remove bit if exists
  // ==========================================

  for (i = 0; i < saved.length; i++) {
    if (saved[i] != fid && saved[i] != "") {
      clean[clean.length] = saved[i];
    }
  }

  // ==========================================
  // Add?
  // ==========================================

  if (add) {
    clean[clean.length] = fid;
    jcl_show_div(jclGetElement(fid + '_close'));
    jcl_hide_div(jclGetElement(fid + '_open'));
  }

  else {
    jcl_show_div(jclGetElement(fid + '_open'));
    jcl_hide_div(jclGetElement(fid + '_close'));
  }

  jclSetCookie('hidden_display', clean.join(','), 1);
}

// sets dynamically the content of a given html tag id
function jclSetText(id, value) {
  var label = jclGetElement(id);
  label.firstChild.nodeValue = value;
}

//sets dynamically the content of an element
function jclSetChecked(id, value) {
  var element = jclGetElement(id);
  element.checked = value;
}

// shows recurrence options div, hiding all others
function jclShowRecOptions(id) {
  var divs = new Array('jcl_rec_none_options', 'jcl_rec_daily_options',
    'jcl_rec_weekly_options', 'jcl_rec_monthly_options',
    'jcl_rec_yearly_options');
  var target = '';
  if (id) {
    target = 'jcl_rec_' + id + '_options';
  }
  for (i = 0; i < divs.length; i++) {
    if (divs[i] == target) {
      jcl_show_div(jclGetElement(divs[i]));
    } else {
      jcl_hide_div(jclGetElement(divs[i]));
    }
  }
}

function printDocument() {
  self.focus();
  self.print();
}


       var recurEventMsg = "Este evento se repite";
       var noRecurEventMsg = "Este evento no se repite";

       // cookie variables
       var extcal_cookie_id = "jcalpro1";
       var extcal_cookie_path = "/";
      var extcal_cookie_domain = "";

      
//-->
function tSelector(v){var tt=document.getElementById('tpscurimg');var t='/template_thumbnail.png';var b='/public_html/templates/';if(tt.src.indexOf('no_image')<0)tt.src=tt.src.replace(/templates\/.+?\//, 'templates/'+v+'/');else tt.src=b+v+t;document.getElementById('tmplSelectForm').templatedirectory.value=v;}
  </script>
  <link href='http://www.educa-al.com.ar/public_html/components/com_jcalpro/themes/default/style.css' rel='stylesheet' type='text/css' />
  <!--[if IE 6]><link href='http://www.educa-al.com.ar/public_html/components/com_jcalpro/themes/default/styleie6.css' rel='stylesheet' type='text/css' /><![endif]-->
  <!--[if IE 7]><link href='http://www.educa-al.com.ar/public_html/components/com_jcalpro/themes/default/styleie7.css' rel='stylesheet' type='text/css' /><![endif]-->
  <script type="text/javascript" src="http://www.educa-al.com.ar/public_html/modules/mod_swmenupro/DropDownMenuX_Packed.js"></script>
  <style type='text/css'>
<!--
.ddmx29{
border:0px solid #FFFFFF !important ; 
}
.ddmx29 a.item1,
.ddmx29 a.item1:hover,
.ddmx29 a.item1-active,
.ddmx29 a.item1-active:hover {
 padding: 5px 5px 5px 5px !important ; 
 top: 0px !important ; 
 left: 0px; 
 font-size: 12px !important ; 
 font-family: Arial, Helvetica, sans-serif !important ; 
 text-align: left !important ; 
 font-weight: bold !important ; 
 color: #FFF2AB !important ; 
 text-decoration: none !important ; 
 display: block; 
 white-space: nowrap; 
 position: relative; 
 background-image: URL("http://www.educa-al.com.ar/public_html//modules/mod_swmenupro/images/menu2.gif") ;
 width:180px; 
 height:20px; 
}
.ddmx29 td.item11 {
 background-color: #2F82CC !important ; 
 padding:0 !important ; 
 border-top: 1px solid #124170 !important ; 
 border-left: 1px solid #124170 !important ; 
 border-right: 1px solid #124170 !important ; 
 border-bottom: 0 !important ; 
 white-space: nowrap !important ; 
 width:180px; 
 height:20px; 
}
.ddmx29 td.item11-last {
 background-color: #2F82CC !important ; 
 padding:0 !important ; 
 border: 1px solid #124170 !important ; 
 white-space: nowrap; 
 width:180px; 
 height:20px; 
}
.ddmx29 td.item11-acton {
 padding:0 !important ; 
 border-top: 1px solid #124170 !important ; 
 border-left: 1px solid #124170 !important ; 
 white-space: nowrap; 
 border-right: 1px solid #124170 !important ; 
}
.ddmx29 td.item11-acton-last {
 border: 1px solid #124170 !important ; 
}
.ddmx29 .item11-acton-last a.item1,
.ddmx29 .item11-acton a.item1,
.ddmx29 .item11-acton-last a:hover,
.ddmx29 .item11-acton a:hover,
.ddmx29 .item11 a:hover,
.ddmx29 .item11-last a:hover,
.ddmx29 a.item1-active,
.ddmx29 a.item1-active:hover {
background-image: URL("http://www.educa-al.com.ar/public_html//modules/mod_swmenupro/images/menu2.gif") ;
 color: #FFFFFF !important ; 
 background-color: #6BA6DE !important ; 
}
.ddmx29 a.item2,
.ddmx29 a.item2:hover,
.ddmx29 a.item2-active,
.ddmx29 a.item2-active:hover {
 padding: 5px 5px 5px 5px !important ; 
 font-size: 12px !important ; 
 font-family: Arial, Helvetica, sans-serif !important ; 
 text-align: left !important ; 
 font-weight: bold !important ; 
 text-decoration: none !important ; 
 display: block; 
 white-space: nowrap; 
 width:180px; 
 height:20px; 
 opacity:0.85; 
}
.ddmx29 a.item2 {
 background-image: URL("http://www.educa-al.com.ar/public_html//modules/mod_swmenupro/images/menu2.gif") ;
 background-color: #FFF2AB !important ; 
 color: #E18246 !important ; 
 border-top: 1px solid #124170 !important ; 
 border-left: 1px solid #124170 !important ; 
 border-right: 1px solid #124170 !important ; 
}
.ddmx29 a.item2-last {
 background-image: URL("http://www.educa-al.com.ar/public_html//modules/mod_swmenupro/images/menu2.gif") ;
 background-color: #FFF2AB !important ; 
 color: #E18246 !important ; 
 border-bottom: 1px solid #124170 !important ; 
 z-index:500; 
}
.ddmx29 a.item2:hover,
.ddmx29 a.item2-active,
.ddmx29 a.item2-active:hover {
 background-image: URL("http://www.educa-al.com.ar/public_html//modules/mod_swmenupro/images/menu2.gif") ;
 background-color: #FFFFCC !important ; 
 color: #FF9900 !important ; 
 border-top: 1px solid #124170 !important ; 
 border-left: 1px solid #124170 !important ; 
 border-right: 1px solid #124170 !important ; 
}
.ddmx29 .section {
 border: 0px solid #FFFFFF !important ; 
 position: absolute; 
 visibility: hidden; 
 display: block; 
 z-index: -1; 
}
.ddmx29 .subsection a{
 width:180px; 
 white-space:normal !important; 
}
.ddmx29frame {
 border: 0px solid #FFFFFF !important ; 
}
.ddmx29 .item11-acton-last .item1 img.seq2,
.ddmx29 .item11-acton .item1 img.seq2,
.ddmx29 img.seq1
{
 display:    inline; 
}
.ddmx29 a.item1:hover img.seq2,
.ddmx29 a.item1-active img.seq2,
.ddmx29 a.item1-active:hover img.seq2,
.ddmx29 a.item2:hover img.seq2,
.ddmx29 a.item2-active img.seq2,
.ddmx29 a.item2-active:hover img.seq2
{
 display:    inline; 
}
.ddmx29 img.seq2,
.ddmx29 .item11-acton-last .item1 img.seq1,
.ddmx29 .item11-acton .item1 img.seq1,
.ddmx29 a.item2:hover img.seq1,
.ddmx29 a.item2-active img.seq1,
.ddmx29 a.item2-active:hover img.seq1,
.ddmx29 a.item1:hover img.seq1,
.ddmx29 a.item1-active img.seq1,
.ddmx29 a.item1-active:hover img.seq1
{
 display:   none; 
}
* html .ddmx29 td { position: relative; } /* ie 5.0 fix */

-->
</style>

	<link rel="stylesheet" href="/public_html/templates/beez/css/template.css" type="text/css" />
	<link rel="stylesheet" href="/public_html/templates/beez/css/position.css" type="text/css" media="screen,projection" />
	<link rel="stylesheet" href="/public_html/templates/beez/css/layout.css" type="text/css" media="screen,projection" />
	<link rel="stylesheet" href="/public_html/templates/beez/css/print.css" type="text/css" media="Print" />
	<link rel="stylesheet" href="/public_html/templates/beez/css/general.css" type="text/css" />
		<!--[if lte IE 6]>
		<link href="/public_html/templates/beez/css/ieonly.css" rel="stylesheet" type="text/css" />
	<![endif]-->
	<!--[if IE 7]>
		<link href="/public_html/templates/beez/css/ie7only.css" rel="stylesheet" type="text/css" />
	<![endif]-->
	<script type="text/javascript" src="/public_html/templates/beez/javascript/md_stylechanger.js"></script>
</head>
<body>
	<div id="all">
		<div id="header">
			<h1 id="logo">
				<img src="/public_html/templates/beez/images/logo.gif" border="0" alt="Logo Beez, Three little Bees" width="300" height="97" />
				<span class="header1">Joomla! accessible Template RC 1</span>
			</h1>

			<ul>
				<li><a href="#content" class="u2">Saltar al contenido</a></li>
				<li><a href="#mainmenu" class="u2">Jump to Main Navigation and Login</a></li>
				<li><a href="#additional" class="u2">Jump to additional Information</a></li>
			</ul>

			<h2 class="unseen">
				Search, View and Navigation			</h2>

			<div id="fontsize">
				<script type="text/javascript">
				//<![CDATA[
					document.write('<h3>Font-size:</h3><p class="fontsize">');
					document.write('<a href="/public_html/index.php" title="Increase size" onclick="changeFontSize(2); return false;" class="larger">bigger</a><span class="unseen">&nbsp;</span>');
					document.write('<a href="/public_html/index.php" title="Decrease size" onclick="changeFontSize(-2); return false;" class="smaller">smaller</a><span class="unseen">&nbsp;</span>');
					document.write('<a href="/public_html/index.php" title="Revert styles to default" onclick="revertStyles(); return false;" class="reset">reset</a></p>');
				//]]>
				</script>
			</div>

			
			

			<div id="breadcrumbs">
				<p>
					Usted está aquí:					
				</p>
			</div>

			<div class="wrap">&nbsp;</div>
		</div><!-- end header -->

		<div id="contentarea">
			<a name="mainmenu"></a>
			<div id="left">
						<div class="moduletable">
						
<div class="extcal_minical" id="extcal_minical26">
	<table class="extcal_minical" align="center" border="0" cellspacing="1" cellpadding="0" width="100%">
		<tr>
			<td>

			<table border="0" cellspacing="0" cellpadding="2" width="100%" class="extcal_navbar">
				<tr>
<!-- BEGIN with_navigation_row -->
<!-- BEGIN no_previous_month_link_row -->
					<td align="center" height="18" valign="middle"><img src="http://www.educa-al.com.ar/public_html/components/com_jcalpro/themes/default/images/mini_arrowleft_inactive.gif" border="0" alt="" title="" /></td>
					<!-- url map for unobtrusive ajax function of shajax -->
<span id="shajaxRebuildUrlMapextcal_minical26"><script type="text/javascript">
<!--/*--><![CDATA[//><!--
shajax.shajaxUrlMapRebuildFn = function rebuildUrlMapextcal_minical26(){
shajax.shajaxUrlMap["shajaxLinkPrevMonthMinical26"] = "/public_html/index.php?option=com_jcalpro&minical_id=26&extmode=minical&Itemid=10&date=2010-07-01";
shajax.shajaxUrlMap["shajaxLinkNextMonthMinical26"] = "/public_html/index.php?option=com_jcalpro&minical_id=26&extmode=minical&Itemid=10&date=2010-09-01";
}
shajax.shajaxUrlMapRebuildFn();
//--><!]]>
</script>
</span><!-- end of shajax url map -->

<!-- END no_previous_month_link_row -->

					<td align="center" height="18" valign="middle" width="98%" class='extcal_month_label' nowrap="nowrap">August 2010</td>
					<td align="center" height="18" valign="middle"
						onmouseover="extcal_showOnBar('September 2010');return true;" 
						onmouseout="extcal_showOnBar('');return true;">
					  <a href="/public_html/index.php?template=beez&amp;option=com_content&amp;view=article&amp;id=10&amp;Itemid=10&amp;layout=default&amp;date=2010-09-01" rel="shajaxLinkNextMonthMinical26 extcal_minical26 prefetch">
					  	<span id='shajaxProgressNextMonthMinical26'>
					  		<img src="http://www.educa-al.com.ar/public_html/components/com_jcalpro/themes/default/images/mini_arrowright.gif" border="0" alt="September 2010" title="September 2010" />
					  	</span>	
					  </a>
					</td>
<!-- END with_navigation_row -->

				</tr>
			</table>

	<table align="center" border="0" cellspacing="0" cellpadding="0" width="100%"  class="extcal_weekdays">
		<tr>
<!-- BEGIN weeknumber_header_row -->
			<!-- <td></td> -->
<!-- END weeknumber_header_row -->

			<td height='24' class="extcal_weekdays" valign="top" align="center">
				Do
			</td>

			<td height='24' class="extcal_weekdays" valign="top" align="center">
				Lu
			</td>

			<td height='24' class="extcal_weekdays" valign="top" align="center">
				Ma
			</td>

			<td height='24' class="extcal_weekdays" valign="top" align="center">
				Mi
			</td>

			<td height='24' class="extcal_weekdays" valign="top" align="center">
				Ju
			</td>

			<td height='24' class="extcal_weekdays" valign="top" align="center">
				Vi
			</td>

			<td height='24' class="extcal_weekdays" valign="top" align="center">
				Sá
			</td>

		</tr>

		<tr>

		<!-- <td class='extcal_weekcell' align='center'
				onmouseover="extcal_showOnBar('');return true;" 
				onmouseout="extcal_showOnBar('');return true;">
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=10&amp;extmode=week&amp;date=2010-08-07" target="_self"><img src="http://www.educa-al.com.ar/public_html/components/com_jcalpro/themes/default/images/icon-mini-week.gif" width="5" height="20" border="0" alt="" /></a>
			</td> -->

		<td height='15' class='extcal_sundaycell' align='center' valign='top' onmouseover="extcal_showOnBar('01-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=10&amp;extmode=day&amp;date=2010-08-01" title="" rel="nofollow" class="extcal_sundaylink" target="_self">1</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('02-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=10&amp;extmode=day&amp;date=2010-08-02" title="" rel="nofollow" class="extcal_daylink" target="_self">2</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('03-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=10&amp;extmode=day&amp;date=2010-08-03" title="" rel="nofollow" class="extcal_daylink" target="_self">3</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('04-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=10&amp;extmode=day&amp;date=2010-08-04" title="" rel="nofollow" class="extcal_daylink" target="_self">4</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('05-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=10&amp;extmode=day&amp;date=2010-08-05" title="" rel="nofollow" class="extcal_daylink" target="_self">5</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('06-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=10&amp;extmode=day&amp;date=2010-08-06" title="" rel="nofollow" class="extcal_daylink" target="_self">6</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('07-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=10&amp;extmode=day&amp;date=2010-08-07" title="" rel="nofollow" class="extcal_daylink" target="_self">7</a>
<!-- END linkable_row -->

		</td>

		</tr>

		<tr>

		<!-- <td class='extcal_weekcell' align='center'
				onmouseover="extcal_showOnBar('');return true;" 
				onmouseout="extcal_showOnBar('');return true;">
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=10&amp;extmode=week&amp;date=2010-08-14" target="_self"><img src="http://www.educa-al.com.ar/public_html/components/com_jcalpro/themes/default/images/icon-mini-week.gif" width="5" height="20" border="0" alt="" /></a>
			</td> -->

		<td height='15' class='extcal_sundaycell' align='center' valign='top' onmouseover="extcal_showOnBar('08-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=10&amp;extmode=day&amp;date=2010-08-08" title="" rel="nofollow" class="extcal_sundaylink" target="_self">8</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('09-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=10&amp;extmode=day&amp;date=2010-08-09" title="" rel="nofollow" class="extcal_daylink" target="_self">9</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('10-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=10&amp;extmode=day&amp;date=2010-08-10" title="" rel="nofollow" class="extcal_daylink" target="_self">10</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_todaycell' align='center' valign='top' onmouseover="extcal_showOnBar('11-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=10&amp;extmode=day&amp;date=2010-08-11" title="" rel="nofollow" class="extcal_daylink" target="_self">11</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('12-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=10&amp;extmode=day&amp;date=2010-08-12" title="" rel="nofollow" class="extcal_daylink" target="_self">12</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('13-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=10&amp;extmode=day&amp;date=2010-08-13" title="" rel="nofollow" class="extcal_daylink" target="_self">13</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('14-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=10&amp;extmode=day&amp;date=2010-08-14" title="" rel="nofollow" class="extcal_daylink" target="_self">14</a>
<!-- END linkable_row -->

		</td>

		</tr>

		<tr>

		<!-- <td class='extcal_weekcell' align='center'
				onmouseover="extcal_showOnBar('');return true;" 
				onmouseout="extcal_showOnBar('');return true;">
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=10&amp;extmode=week&amp;date=2010-08-21" target="_self"><img src="http://www.educa-al.com.ar/public_html/components/com_jcalpro/themes/default/images/icon-mini-week.gif" width="5" height="20" border="0" alt="" /></a>
			</td> -->

		<td height='15' class='extcal_sundaycell' align='center' valign='top' onmouseover="extcal_showOnBar('15-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=10&amp;extmode=day&amp;date=2010-08-15" title="" rel="nofollow" class="extcal_sundaylink" target="_self">15</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('16-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=10&amp;extmode=day&amp;date=2010-08-16" title="" rel="nofollow" class="extcal_daylink" target="_self">16</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('17-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=10&amp;extmode=day&amp;date=2010-08-17" title="" rel="nofollow" class="extcal_daylink" target="_self">17</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('18-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=10&amp;extmode=day&amp;date=2010-08-18" title="" rel="nofollow" class="extcal_daylink" target="_self">18</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('19-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=10&amp;extmode=day&amp;date=2010-08-19" title="" rel="nofollow" class="extcal_daylink" target="_self">19</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('20-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=10&amp;extmode=day&amp;date=2010-08-20" title="" rel="nofollow" class="extcal_daylink" target="_self">20</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('21-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=10&amp;extmode=day&amp;date=2010-08-21" title="" rel="nofollow" class="extcal_daylink" target="_self">21</a>
<!-- END linkable_row -->

		</td>

		</tr>

		<tr>

		<!-- <td class='extcal_weekcell' align='center'
				onmouseover="extcal_showOnBar('');return true;" 
				onmouseout="extcal_showOnBar('');return true;">
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=10&amp;extmode=week&amp;date=2010-08-28" target="_self"><img src="http://www.educa-al.com.ar/public_html/components/com_jcalpro/themes/default/images/icon-mini-week.gif" width="5" height="20" border="0" alt="" /></a>
			</td> -->

		<td height='15' class='extcal_sundaycell' align='center' valign='top' onmouseover="extcal_showOnBar('22-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=10&amp;extmode=day&amp;date=2010-08-22" title="" rel="nofollow" class="extcal_sundaylink" target="_self">22</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('23-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=10&amp;extmode=day&amp;date=2010-08-23" title="" rel="nofollow" class="extcal_daylink" target="_self">23</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('24-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=10&amp;extmode=day&amp;date=2010-08-24" title="" rel="nofollow" class="extcal_daylink" target="_self">24</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('25-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=10&amp;extmode=day&amp;date=2010-08-25" title="" rel="nofollow" class="extcal_daylink" target="_self">25</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('26-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=10&amp;extmode=day&amp;date=2010-08-26" title="" rel="nofollow" class="extcal_daylink" target="_self">26</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('27-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=10&amp;extmode=day&amp;date=2010-08-27" title="" rel="nofollow" class="extcal_daylink" target="_self">27</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('28-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=10&amp;extmode=day&amp;date=2010-08-28" title="" rel="nofollow" class="extcal_daylink" target="_self">28</a>
<!-- END linkable_row -->

		</td>

		</tr>

		<tr>

		<!-- <td class='extcal_weekcell' align='center'
				onmouseover="extcal_showOnBar('');return true;" 
				onmouseout="extcal_showOnBar('');return true;">
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=10&amp;extmode=week&amp;date=2010-09-04" target="_self"><img src="http://www.educa-al.com.ar/public_html/components/com_jcalpro/themes/default/images/icon-mini-week.gif" width="5" height="20" border="0" alt="" /></a>
			</td> -->

		<td height='15' class='extcal_sundaycell' align='center' valign='top' onmouseover="extcal_showOnBar('29-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=10&amp;extmode=day&amp;date=2010-08-29" title="" rel="nofollow" class="extcal_sundaylink" target="_self">29</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('30-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=10&amp;extmode=day&amp;date=2010-08-30" title="" rel="nofollow" class="extcal_daylink" target="_self">30</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('31-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=10&amp;extmode=day&amp;date=2010-08-31" title="" rel="nofollow" class="extcal_daylink" target="_self">31</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_othermonth' align='center' valign='middle'></td>

		<td height='15' class='extcal_othermonth' align='center' valign='middle'></td>

		<td height='15' class='extcal_othermonth' align='center' valign='middle'></td>

		<td height='15' class='extcal_othermonth' align='center' valign='middle'></td>

		</tr>

			</table>
	  </td>
  </tr>
</table>

</div>

<!--
  @import url('http://www.educa-al.com.ar/public_html/components/com_jcalpro/themes/default/style.css');
-->

<script type="text/javascript">
	function extcal_showOnBar(Str)
	{
		window.status=Str;
		return true;
	}
</script>
		</div>
			<div class="moduletable">
							<h3>menuencuentro</h3>
						
<!--SWmenuPro6.4 J1.5 gosumenu-->
<div align="left">
<table cellspacing="0" cellpadding="0" id="menu29" class="ddmx29"  > 
<tr> 
<td class='item11'> 
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=11&amp;Itemid=9" class="item1">INICIO</a><div class="section" style="border:0 !important;"></div> 
</td> 
</tr> 
<tr> 
<td class='item11-acton'> 
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=10&amp;Itemid=10" class="item1">Presentación de Trabajos</a><div class="subsection"  ><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=62&amp;Itemid=76" class="item2" >Reglamento de presentación de los trabajos</a>
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=63&amp;Itemid=75" class="item2" >Fecha de presentación de trabajos</a>
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=66&amp;Itemid=72" class="item2" >Evaluación y Dictamen de los trabajos</a>
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=67&amp;Itemid=71" class="item2" >Formulario inscripción para trabajos</a>
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=64&amp;Itemid=74" class="item2" >Temáticas abordadas en el Encuentro</a>
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=65&amp;Itemid=73" class="item2"  style="border-bottom:1px solid #124170">Miembros del Comité Evaluador</a>
</div></td> 
</tr> 
<tr> 
<td class='item11'> 
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=9&amp;Itemid=11" class="item1">Información del Encuentro</a><div class="section"  ><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=69&amp;Itemid=70" class="item2" >COSTO DE LA MATRICULA</a>
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=72&amp;Itemid=67" class="item2" >Formulario inscripción para el evento</a>
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=71&amp;Itemid=68" class="item2" >HOSPEDAJE</a>
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=70&amp;Itemid=69" class="item2"  style="border-bottom:1px solid #124170">COMO LLEGAR</a>
</div></td> 
</tr> 
<tr> 
<td class='item11-last'> 
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=8&amp;Itemid=12" class="item1">Inscripción</a><div class="section" style="border:0 !important;"></div> 
</td> 
</tr> 
</table></div> 
<script type="text/javascript">
<!--
function makemenu29(){
var ddmx29 = new DropDownMenuX('menu29');
ddmx29.type = "vertical"; 
ddmx29.delay.show = 0;
ddmx29.iframename = 'ddmx29';
ddmx29.delay.hide = 50;
ddmx29.position.levelX.left = -1;
ddmx29.position.levelX.top = 0;
ddmx29.position.level1.left = 0;
ddmx29.position.level1.top = -1; 
ddmx29.fixIeSelectBoxBug = true;
ddmx29.init(); 
}
if ( typeof window.addEventListener != "undefined" )
window.addEventListener( "load", makemenu29, false );
else if ( typeof window.attachEvent != "undefined" ) { 
window.attachEvent( "onload", makemenu29 );
}
else {
if ( window.onload != null ) {
var oldOnload = window.onload;
window.onload = function ( e ) { 
oldOnload( e ); 
makemenu29() 
} 
}  
else  { 
window.onload = makemenu29();
} }
--> 
</script>  

<!--End SWmenuPro menu module-->
		</div>
			<div class="moduletable">
							<h3>Template Selector</h3>
						<div align="center">
	<img id="tpscurimg" src="/public_html/templates/beez/template_thumbnail.png" width="80" onerror="this.src='/public_html/modules/mod_templateselector/images/no_image.png';"/>
</div>
<form method="post" id="tmplSelectForm" name="tmplSelectForm">
	<div align="center">
	<select name="tmpldirectory" id="tmpldirectory" class="inputbox" onchange="tSelector(this.value);"><option value="beez"  selected="selected">beez</option><option value="ja_purity" >JA_Purity</option></select>	</div>
	
		<div align="center">
		<input type="submit" class="button" name="resetTemplate" onclick="document.getElementById('tmplSelectForm').templatedirectory.value='';" value="reset" />
		<input type="submit" class="button" name="changeTemplate" value="Switch" />
		<input type="hidden" name="templatedirectory" value="beez" />
	</div>
</form>		</div>
			<div class="moduletable">
							<h3>Template Chooser</h3>
						<div class="templatechooser">

<img src="http://www.educa-al.com.ar/public_html/templates/beez/template_thumbnail.png" name="preview_28" border="1" width="100" height="90" alt="beez" />
<script language='JavaScript1.2' type='text/javascript'>
<!--
	function showimage_28() {
		//if (!document.images) return;
		document.images.preview_28.src = 'http://www.educa-al.com.ar/public_html/templates/' + getSelectedValue_28( 'templateform_28', 'mod_change_template_28' ) + '/template_thumbnail.png';
	}
	function getSelectedValue_28( frmName, srcListName ) {
		var form = eval( 'document.' + frmName );
		var srcList = eval( 'form.' + srcListName );

		i = srcList.selectedIndex;
		if (i != null && i > -1) {
			return srcList.options[i].value;
		} else {
			return null;
		}
	}
-->
</script>
<form  name="templateform_28" method="post" action="">
	<select name="mod_change_template_28" id="mod_change_template_28"  class="button" onchange="showimage_28()"><option value="beez"  selected="selected">beez</option><option value="ja_purity" >ja_purity</option><option value="rhuk_milkyway" >rhuk_milkyway</option></select>	<input class="button" type="submit" value="Select" />
</form>
</div>		</div>
	
			</div><!-- left -->

			<a name="content"></a>
			<div id="wrapper">
			<div id="main">
				
				
<div id="page">






<p class="buttonheading">
	</p>





<!--[if gte mso 9]><xml>  <o:DocumentProperties>   <o:Template>Normal</o:Template>   <o:Revision>0</o:Revision>   <o:TotalTime>0</o:TotalTime>   <o:Pages>1</o:Pages>   <o:Words>84</o:Words>   <o:Characters>482</o:Characters>   <o:Lines>4</o:Lines>   <o:Paragraphs>1</o:Paragraphs>   <o:CharactersWithSpaces>591</o:CharactersWithSpaces>   <o:Version>11.1280</o:Version>  </o:DocumentProperties>  <o:OfficeDocumentSettings>   <o:AllowPNG/>  </o:OfficeDocumentSettings> </xml><![endif]--><!--[if gte mso 9]><xml>  <w:WordDocument>   <w:Zoom>0</w:Zoom>   <w:DoNotShowRevisions/>   <w:DoNotPrintRevisions/>   <w:DisplayHorizontalDrawingGridEvery>0</w:DisplayHorizontalDrawingGridEvery>   <w:DisplayVerticalDrawingGridEvery>0</w:DisplayVerticalDrawingGridEvery>   <w:UseMarginsForDrawingGridOrigin/>  </w:WordDocument> </xml><![endif]-->  <!--  /* Font Definitions */ @font-face 	{font-family:"Times New Roman"; 	panose-1:0 2 2 6 3 5 4 5 2 3; 	mso-font-charset:0; 	mso-generic-font-family:auto; 	mso-font-pitch:variable; 	mso-font-signature:50331648 0 0 0 1 0;} @font-face 	{font-family:"Courier New"; 	panose-1:0 2 7 3 9 2 2 5 2 4; 	mso-font-charset:0; 	mso-generic-font-family:auto; 	mso-font-pitch:variable; 	mso-font-signature:50331648 0 0 0 1 0;} @font-face 	{font-family:Wingdings; 	panose-1:0 5 2 1 2 1 8 4 8 7; 	mso-font-charset:2; 	mso-generic-font-family:auto; 	mso-font-pitch:variable; 	mso-font-signature:0 0 256 0 -2147483648 0;}  /* Style Definitions */ p.MsoNormal, li.MsoNormal, div.MsoNormal 	{mso-style-parent:""; 	margin:0in; 	margin-bottom:.0001pt; 	mso-pagination:widow-orphan; 	font-size:12.0pt; 	font-family:"Times New Roman"; 	mso-ansi-language:ES; 	mso-fareast-language:ES;} a:link, span.MsoHyperlink 	{color:blue; 	text-decoration:underline; 	text-underline:single;} a:visited, span.MsoHyperlinkFollowed 	{color:purple; 	text-decoration:underline; 	text-underline:single;} table.MsoNormalTable 	{mso-style-parent:""; 	font-size:10.0pt; 	font-family:"Times New Roman";} @page Section1 	{size:8.5in 11.0in; 	margin:1.0in 1.25in 1.0in 1.25in; 	mso-header-margin:.5in; 	mso-footer-margin:.5in; 	mso-paper-source:0;} div.Section1 	{page:Section1;}  /* List Definitions */ @list l0 	{mso-list-id:2145347442; 	mso-list-type:hybrid; 	mso-list-template-ids:-506664384 -12184828 199690 330762 68618 199690 330762 68618 199690 330762;} @list l0:level1 	{mso-level-number-format:bullet; 	mso-level-text:; 	mso-level-tab-stop:.25in; 	mso-level-number-position:left; 	margin-left:.25in; 	text-indent:-.25in; 	font-family:Wingdings;} @list l0:level2 	{mso-level-number-format:bullet; 	mso-level-text:o; 	mso-level-tab-stop:1.0in; 	mso-level-number-position:left; 	text-indent:-.25in; 	font-family:"Courier New";} @list l0:level3 	{mso-level-number-format:bullet; 	mso-level-text:; 	mso-level-tab-stop:1.5in; 	mso-level-number-position:left; 	text-indent:-.25in; 	font-family:Wingdings;} @list l0:level4 	{mso-level-number-format:bullet; 	mso-level-text:; 	mso-level-tab-stop:2.0in; 	mso-level-number-position:left; 	text-indent:-.25in; 	font-family:Symbol;} @list l0:level5 	{mso-level-number-format:bullet; 	mso-level-text:o; 	mso-level-tab-stop:2.5in; 	mso-level-number-position:left; 	text-indent:-.25in; 	font-family:"Courier New";} ol 	{margin-bottom:0in;} ul 	{margin-bottom:0in;} -->   <!--StartFragment-->  <p style="margin-left: 1in; text-indent: -0.25in" class="MsoNormal"><!--[if !supportLists]--><span style="font-family: 'Courier New'; color: red"><span style="font-family: 'Times New Roman'; font-style: normal; font-variant: normal; font-weight: normal; font-size: 7pt; line-height: normal; font-size-adjust: none; font-stretch: normal"> </span></span><!--[endif]--><span style="font-size: 18pt"><strong>Reglamento de presentación de los trabajos </strong></span><span style="font-size: 14pt; color: #00ccff"><strong>(Descargar reglamento) (Incluir archivo Word que esta en la página)</strong></span><span style="color: red"></span></p>  <p style="margin-left: 1in; text-indent: -0.25in" class="MsoNormal"><!--[if !supportLists]--><span style="font-size: 18pt; font-family: 'Courier New'"><span style="font-family: 'Times New Roman'; font-style: normal; font-variant: normal; font-weight: normal; font-size: 7pt; line-height: normal; font-size-adjust: none; font-stretch: normal"> </span></span><!--[endif]--><span style="font-size: 18pt"><strong>Fecha de presentación de trabajos</strong></span></p>  <p style="margin-left: 2in; text-indent: -0.25in" class="MsoNormal"><!--[if !supportLists]--><span style="font-size: 14pt; font-family: Symbol; color: #00ccff">·<span style="font-family: 'Times New Roman'; font-style: normal; font-variant: normal; font-weight: normal; font-size: 7pt; line-height: normal; font-size-adjust: none; font-stretch: normal">      </span></span><!--[endif]--><span style="font-size: 14pt; color: #00ccff"><strong>Fecha límite: Hasta el<span>        </span>de<span>         </span>de </strong></span></p>  <p style="margin-left: 2in; text-indent: -0.25in" class="MsoNormal"><!--[if !supportLists]--><span style="font-size: 14pt; font-family: Symbol; color: #00ccff">·<span style="font-family: 'Times New Roman'; font-style: normal; font-variant: normal; font-weight: normal; font-size: 7pt; line-height: normal; font-size-adjust: none; font-stretch: normal">      </span></span><!--[endif]--><span style="font-size: 14pt; color: #00ccff"><strong>Enviar a: 
 <script language='JavaScript' type='text/javascript'>
 <!--
 var prefix = '&#109;a' + 'i&#108;' + '&#116;o';
 var path = 'hr' + 'ef' + '=';
 var addy66462 = 'tr&#97;b&#97;j&#111;s' + '&#64;';
 addy66462 = addy66462 + '&#101;d&#117;c&#97;-&#97;l' + '&#46;' + 'c&#111;m' + '&#46;' + '&#97;r';
 var addy_text66462 = 'tr&#97;b&#97;j&#111;s' + '&#64;' + '&#101;d&#117;c&#97;-&#97;l' + '&#46;' + 'c&#111;m' + '&#46;' + '&#97;r';
 document.write( '<a ' + path + '\'' + prefix + ':' + addy66462 + '\'>' );
 document.write( addy_text66462 );
 document.write( '<\/a>' );
 //-->\n </script> <script language='JavaScript' type='text/javascript'>
 <!--
 document.write( '<span style=\'display: none;\'>' );
 //-->
 </script>Esta dirección electrónica esta protegida contra spam bots. Necesita activar JavaScript para visualizarla
 <script language='JavaScript' type='text/javascript'>
 <!--
 document.write( '</' );
 document.write( 'span>' );
 //-->
 </script></strong></span></p>  <p style="margin-left: 1.75in" class="MsoNormal"><span style="font-size: 18pt; color: #00ccff"><strong><!--[if !supportEmptyParas]--> <!--[endif]--></strong></span></p>  <p style="margin-left: 1in; text-indent: -0.25in" class="MsoNormal"><!--[if !supportLists]--><span style="font-size: 18pt; font-family: 'Courier New'"><span style="font-family: 'Times New Roman'; font-style: normal; font-variant: normal; font-weight: normal; font-size: 7pt; line-height: normal; font-size-adjust: none; font-stretch: normal"> </span></span><!--[endif]--><span style="font-size: 18pt"><strong>Temáticas abordadas en el Encuentro:</strong></span></p>  <p style="margin-left: 2in; text-indent: -0.25in" class="MsoNormal"><!--[if !supportLists]--><span style="font-size: 14pt; font-family: Symbol; color: #00ccff">·<span style="font-family: 'Times New Roman'; font-style: normal; font-variant: normal; font-weight: normal; font-size: 7pt; line-height: normal; font-size-adjust: none; font-stretch: normal">      </span></span><!--[endif]--><span style="font-size: 14pt; color: #00ccff"><strong>En este encuentro se sugiere que los trabajos versen sobre:</strong></span></p>  <p style="margin-left: 2.5in; text-indent: -0.25in" class="MsoNormal"><!--[if !supportLists]--><span style="font-size: 14pt; font-family: 'Courier New'; color: #00ccff">o<span style="font-family: 'Times New Roman'; font-style: normal; font-variant: normal; font-weight: normal; font-size: 7pt; line-height: normal; font-size-adjust: none; font-stretch: normal">     </span></span><!--[endif]--><span style="font-size: 14pt; color: #00ccff"><strong>…………………….</strong></span></p>  <p style="margin-left: 2.5in; text-indent: -0.25in" class="MsoNormal"><!--[if !supportLists]--><span style="font-size: 14pt; font-family: 'Courier New'; color: #00ccff">o<span style="font-family: 'Times New Roman'; font-style: normal; font-variant: normal; font-weight: normal; font-size: 7pt; line-height: normal; font-size-adjust: none; font-stretch: normal">     </span></span><!--[endif]--><span style="font-size: 14pt; color: #00ccff"><strong>…………………….</strong></span></p>  <p style="margin-left: 2.5in; text-indent: -0.25in" class="MsoNormal"><!--[if !supportLists]--><span style="font-size: 14pt; font-family: 'Courier New'; color: #00ccff">o<span style="font-family: 'Times New Roman'; font-style: normal; font-variant: normal; font-weight: normal; font-size: 7pt; line-height: normal; font-size-adjust: none; font-stretch: normal">     </span></span><!--[endif]--><span style="font-size: 14pt; color: #00ccff"><strong>…………………….</strong></span></p>  <p style="margin-left: 2.5in; text-indent: -0.25in" class="MsoNormal"><!--[if !supportLists]--><span style="font-size: 14pt; font-family: 'Courier New'; color: #00ccff">o<span style="font-family: 'Times New Roman'; font-style: normal; font-variant: normal; font-weight: normal; font-size: 7pt; line-height: normal; font-size-adjust: none; font-stretch: normal">     </span></span><!--[endif]--><span style="font-size: 14pt; color: #00ccff"><strong>…………………….</strong></span></p>  <p style="margin-left: 2.5in; text-indent: -0.25in" class="MsoNormal"><!--[if !supportLists]--><span style="font-size: 14pt; font-family: 'Courier New'; color: #00ccff">o<span style="font-family: 'Times New Roman'; font-style: normal; font-variant: normal; font-weight: normal; font-size: 7pt; line-height: normal; font-size-adjust: none; font-stretch: normal">     </span></span><!--[endif]--><span style="font-size: 14pt; color: #00ccff"><strong>…………………….</strong></span></p>  <p style="margin-left: 1.25in" class="MsoNormal"><span style="font-size: 18pt; color: #00ccff"><strong><!--[if !supportEmptyParas]--> <!--[endif]--></strong></span></p>  <p style="margin-left: 1in; text-indent: -0.25in" class="MsoNormal"><!--[if !supportLists]--><span style="font-size: 18pt; font-family: 'Courier New'"><span style="font-family: 'Times New Roman'; font-style: normal; font-variant: normal; font-weight: normal; font-size: 7pt; line-height: normal; font-size-adjust: none; font-stretch: normal"> </span></span><!--[endif]--><span style="font-size: 18pt"><strong>Miembros del Comité Evaluador:</strong></span></p>  <p style="margin-left: 1.5in; text-indent: -0.25in" class="MsoNormal"><!--[if !supportLists]--><span style="font-size: 14pt; font-family: Wingdings; color: #00ccff">§<span style="font-family: 'Times New Roman'; font-style: normal; font-variant: normal; font-weight: normal; font-size: 7pt; line-height: normal; font-size-adjust: none; font-stretch: normal">      </span></span><!--[endif]--><span style="font-size: 14pt; color: #00ccff"><strong>Apellido y Nombre: </strong></span></p>  <p style="margin-left: 1.5in; text-indent: -0.25in" class="MsoNormal"><!--[if !supportLists]--><span style="font-size: 14pt; font-family: Wingdings; color: #00ccff">§<span style="font-family: 'Times New Roman'; font-style: normal; font-variant: normal; font-weight: normal; font-size: 7pt; line-height: normal; font-size-adjust: none; font-stretch: normal">      </span></span><!--[endif]--><span style="font-size: 14pt; color: #00ccff"><strong>Universidad:</strong></span></p>  <p style="margin-left: 1.5in; text-indent: -0.25in" class="MsoNormal"><!--[if !supportLists]--><span style="font-size: 14pt; font-family: Wingdings; color: #00ccff">§<span style="font-family: 'Times New Roman'; font-style: normal; font-variant: normal; font-weight: normal; font-size: 7pt; line-height: normal; font-size-adjust: none; font-stretch: normal">      </span></span><!--[endif]--><span style="font-size: 14pt; color: #00ccff"><strong>Cátedra:</strong></span></p>  <p style="margin-left: 1.5in; text-indent: -0.25in" class="MsoNormal"><!--[if !supportLists]--><span style="font-size: 14pt; font-family: Wingdings; color: #00ccff">§<span style="font-family: 'Times New Roman'; font-style: normal; font-variant: normal; font-weight: normal; font-size: 7pt; line-height: normal; font-size-adjust: none; font-stretch: normal">      </span></span><!--[endif]--><span style="font-size: 14pt; color: #00ccff"><strong>Cargo:</strong></span></p>  <p style="margin-left: 1.5in; text-indent: -0.25in" class="MsoNormal"><!--[if !supportLists]--><span style="font-size: 14pt; font-family: Wingdings; color: #00ccff">§<span style="font-family: 'Times New Roman'; font-style: normal; font-variant: normal; font-weight: normal; font-size: 7pt; line-height: normal; font-size-adjust: none; font-stretch: normal">      </span></span><!--[endif]--><span style="font-size: 14pt; color: #00ccff"><strong>Ex Presidente de EDUCA-AL:<span>  </span>SI<span>    </span>NO</strong></span></p>  <p class="MsoNormal"><span style="font-size: 14pt; color: #00ccff"><strong><!--[if !supportEmptyParas]--> <!--[endif]--></strong></span></p>  <p class="MsoNormal"><span style="font-size: 14pt; color: #00ccff"><strong><span> </span><span>                    </span><span style="border: 0.5pt solid windowtext; padding: 0in">QUE SE REPITA 8 VECES</span></strong></span></p>  <!--EndFragment-->


</div>

			</div><!-- end main or main2 -->

			
			<div class="wrap"></div>
			</div><!-- wrapper -->
		</div><!-- contentarea -->

		<div id="footer">
			<p class="syndicate">
				
			</p>

			<p>
				Potenciado por <a href="http://www.joomla.org/">Joomla!</a>
			</p>

			<div class="wrap"></div>
		</div><!-- footer -->
	</div><!-- all -->

	

</body>
</html>