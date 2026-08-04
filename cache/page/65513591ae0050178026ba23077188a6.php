<?php die("Access Denied"); ?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="es-es" lang="es-es">

<head>
  <meta http-equiv="content-type" content="text/html; charset=utf-8" />
  <meta name="robots" content="index, follow" />
  <meta name="keywords" content="joomla, Joomla" />
  <meta name="description" content="Punto de encuentro de los Docentes Universitarios de Comercialización y cátedras afines de Argentina y América Latina." />
  <meta name="generator" content="Joomla! 1.5 - Open Source Content Management" />
  <title>Viernes, Agosto 20, 2010 | Reglamento de presentación de los Trabajos</title>
  <link href="/public_html/index.php?option=com_jcalpro&amp;Itemid=76&amp;view=feeds&amp;format=feed" rel="alternate" type="application/rss+xml" title="RSS 2.0" />
  <link href="/public_html/index.php?option=com_jcalpro&amp;Itemid=76&amp;view=feeds&amp;format=feed" rel="alternate" type="application/atom+xml" title="Atom 1.0" />
  <link href="/public_html/templates/ja_purity/favicon.ico" rel="shortcut icon" type="image/x-icon" />
  <script type="text/javascript" src="http://www.educa-al.com.ar/public_html/components/com_jcalpro/lib/shajax.js"></script>
  <script type="text/javascript" src="/public_html/media/system/js/mootools.js"></script>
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
  </script>
  <link href='http://www.educa-al.com.ar/public_html/components/com_jcalpro/themes/default/style.css' rel='stylesheet' type='text/css' />
  <!--[if IE 6]><link href='http://www.educa-al.com.ar/public_html/components/com_jcalpro/themes/default/styleie6.css' rel='stylesheet' type='text/css' /><![endif]-->
  <!--[if IE 7]><link href='http://www.educa-al.com.ar/public_html/components/com_jcalpro/themes/default/styleie7.css' rel='stylesheet' type='text/css' /><![endif]-->
  <script type="text/javascript" src="http://www.educa-al.com.ar/public_html/modules/mod_swmenupro/DropDownMenuX_Packed.js"></script>
  <style type='text/css'>
<!--
.ddmx29{
border:0px solid  !important ; 
}
.ddmx29 a.item1,
.ddmx29 a.item1:hover,
.ddmx29 a.item1-active,
.ddmx29 a.item1-active:hover {
 padding: 5px 5px 5px 5px !important ; 
 top: 0px !important ; 
 left: 0px; 
 font-size: 10px !important ; 
 font-family: Arial, Helvetica, sans-serif !important ; 
 text-align: center !important ; 
 font-weight: normal !important ; 
 color: #FFFFFF !important ; 
 text-decoration: none !important ; 
 display: block; 
 white-space: nowrap; 
 position: relative; 
 background-image: URL("http://www.educa-al.com.ar/public_html//modules/mod_swmenupro/images/menu3.gif") ;
 width:200px; 
 height:20px; 
}
.ddmx29 td.item11 {
 padding:0 !important ; 
 border-top: 0px solid  !important ; 
 border-left: 0px solid  !important ; 
 border-right: 0px solid  !important ; 
 border-bottom: 0 !important ; 
 white-space: nowrap !important ; 
 width:200px; 
 height:20px; 
}
.ddmx29 td.item11-last {
 padding:0 !important ; 
 border: 0px solid  !important ; 
 white-space: nowrap; 
 width:200px; 
 height:20px; 
}
.ddmx29 td.item11-acton {
 padding:0 !important ; 
 border-top: 0px solid  !important ; 
 border-left: 0px solid  !important ; 
 white-space: nowrap; 
 border-right: 0px solid  !important ; 
}
.ddmx29 td.item11-acton-last {
 border: 0px solid  !important ; 
}
.ddmx29 .item11-acton-last a.item1,
.ddmx29 .item11-acton a.item1,
.ddmx29 .item11-acton-last a:hover,
.ddmx29 .item11-acton a:hover,
.ddmx29 .item11 a:hover,
.ddmx29 .item11-last a:hover,
.ddmx29 a.item1-active,
.ddmx29 a.item1-active:hover {
background-image: URL("http://www.educa-al.com.ar/public_html//modules/mod_swmenupro/images/menu3.gif") ;
 color: #F75617 !important ; 
 background-color: #FFFFFF !important ; 
}
.ddmx29 a.item2,
.ddmx29 a.item2:hover,
.ddmx29 a.item2-active,
.ddmx29 a.item2-active:hover {
 padding: 5px 5px 5px 5px !important ; 
 font-size: 9px !important ; 
 font-family: Arial, Helvetica, sans-serif !important ; 
 text-align: center !important ; 
 font-weight: bold !important ; 
 text-decoration: none !important ; 
 display: block; 
 white-space: nowrap; 
 width:200px; 
 height:20px; 
 opacity:0.85; 
}
.ddmx29 a.item2 {
 background-image: URL("http://www.educa-al.com.ar/public_html//modules/mod_swmenupro/images/menu_sub.gif") ;
 color: #005a75 !important ; 
 border-top: 0px solid  !important ; 
 border-left: 0px solid  !important ; 
 border-right: 0px solid  !important ; 
}
.ddmx29 a.item2-last {
 background-image: URL("http://www.educa-al.com.ar/public_html//modules/mod_swmenupro/images/menu_sub.gif") ;
 color: #005a75 !important ; 
 border-bottom: 0px solid  !important ; 
 z-index:500; 
}
.ddmx29 a.item2:hover,
.ddmx29 a.item2-active,
.ddmx29 a.item2-active:hover {
 background-image: URL("http://www.educa-al.com.ar/public_html//modules/mod_swmenupro/images/menu_sub.gif") ;
 background-color: #FFFFFF !important ; 
 color: #F75617 !important ; 
 border-top: 0px solid  !important ; 
 border-left: 0px solid  !important ; 
 border-right: 0px solid  !important ; 
}
.ddmx29 .section {
 border: 0px solid  !important ; 
 position: absolute; 
 visibility: hidden; 
 display: block; 
 z-index: -1; 
}
.ddmx29 .subsection a{
 width:200px; 
 white-space:normal !important; 
}
.ddmx29frame {
 border: 0px solid  !important ; 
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


<link rel="stylesheet" href="http://www.educa-al.com.ar/public_html/templates/system/css/system.css" type="text/css" />
<link rel="stylesheet" href="http://www.educa-al.com.ar/public_html/templates/system/css/general.css" type="text/css" />
<link rel="stylesheet" href="http://www.educa-al.com.ar/public_html/templates/ja_purity/css/template.css" type="text/css" />

<script language="javascript" type="text/javascript" src="http://www.educa-al.com.ar/public_html/templates/ja_purity/js/ja.script.js"></script>

<script language="javascript" type="text/javascript">
var rightCollapseDefault='show';
var excludeModules='38';
</script>
<script language="javascript" type="text/javascript" src="http://www.educa-al.com.ar/public_html/templates/ja_purity/js/ja.rightcol.js"></script>

<link rel="stylesheet" href="http://www.educa-al.com.ar/public_html/templates/ja_purity/css/menu.css" type="text/css" />


<link rel="stylesheet" href="http://www.educa-al.com.ar/public_html/templates/ja_purity/styles/background/lighter/style.css" type="text/css" />
<link rel="stylesheet" href="http://www.educa-al.com.ar/public_html/templates/ja_purity/styles/elements/black/style.css" type="text/css" />

<!--[if gte IE 7.0]>
<style type="text/css">
.clearfix {display: inline-block;}
</style>
<![endif]-->

<style type="text/css">
#ja-header,#ja-mainnav,#ja-container,#ja-botsl,#ja-footer {width: 97%;margin: 0 auto;}
#ja-wrapper { /*min-width: ;*/}
</style>
</head>

<body id="bd" class="fs3 FF" >
<a name="Top" id="Top"></a>
<!--ul class="accessibility">
	<li><a href="#ja-content" title="Saltar al contenido">Saltar al contenido</a></li>
	<li><a href="#ja-mainnav" title="Saltar a la navegación principal">Saltar a la navegación principal</a></li>
	<li><a href="#ja-col1" title="Saltar a la primera columna">Saltar a la primera columna</a></li>
	<li><a href="#ja-col2" title="Saltar a la segunda columna">Saltar a la segunda columna</a></li>
</ul-->

<div id="ja-wrapper">
<!-- BEGIN: BOTTOM SPOTLIGHT -->
<div id="ja-botslwrap" >
	<div id="ja-botsl" class="clearfix">

	  
	  
	  
	  
	</div>
</div>
<!-- END: BOTTOM SPOTLIGHT -->
<!-- BEGIN: HEADER -->
<div id="ja-headerwrap">
	<div id="ja-header" class="clearfix" style="background: url(http://www.educa-al.com.ar/public_html/templates/ja_purity/images/header/) no-repeat top right;">

	<div class="ja-headermask">&nbsp;</div>

			<h1 class="logo">
			<a href="/public_html/index.php" title="educa-al.com.ar"><span>educa-al.com.ar</span></a>
		</h1>
	
	<!--?php $tmpTools->genToolMenu(JA_TOOL_FONT, 'png'); ?-->

	
	</div>
</div>
<!-- END: HEADER -->
<!-- BEGIN: MAIN NAVIGATION -->
<!-- END: MAIN NAVIGATION -->


<div id="ja-containerwrap-fr">
<div id="ja-containerwrap2">
	<div id="ja-container">
	<div id="ja-container2" class="clearfix">

		<div id="ja-mainbody-fr" class="clearfix">

		<!-- BEGIN: CONTENT -->
		<div id="ja-contentwrap">
		<div id="ja-content">

			

						<div id="ja-pathway">
				
			</div>
			
			<div class="componentheading"> Reglamento de presentación de los Trabajos </div>
<div align="center" id="extcalendar">
<div style="width: 100%;">
                <table class="toolbar" >
                 <tr>
                  <td class="tableh1" align="center">
                                          <table border="0" cellpadding="0" cellspacing="0">
                                <tr>

<!-- BEGIN monthly_view -->
                                        <td class="buttontext" align="center" valign="middle" nowrap='nowrap'>
                                                <a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=76&amp;extmode=cal&amp;date=2010-08-01" title="Vista Mensual" class="buttontext">
                                                        <img src="http://www.educa-al.com.ar/public_html/components/com_jcalpro/themes/default/images/icon-calendarview.gif" border="0" alt="Vista Mensual" /><br />
                                                        Vista Mensual</a>
                                        </td>
<!-- END monthly_view -->
<!-- BEGIN flyer_view -->
                                        <td class="buttontext" align="center" valign="middle" nowrap='nowrap'>
                                                <a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=76&amp;extmode=flat&amp;date=2010-08-01" title="Vista Plana" class="buttontext">
                                                        <img src="http://www.educa-al.com.ar/public_html/components/com_jcalpro/themes/default/images/icon-flyer.gif" border="0" alt="Vista Plana" /><br />
                                                        Vista Plana</a>
                                        </td>
<!-- END flyer_view -->
<!-- BEGIN weekly_view -->
                                        <td class="buttontext" align="center" valign="middle" nowrap='nowrap'>
                                                <a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=76&amp;extmode=week&amp;date=2010-08-15" title="Vista Semanal" class="buttontext">
                                                        <img src="http://www.educa-al.com.ar/public_html/components/com_jcalpro/themes/default/images/icon-weekly.gif" border="0" alt="Vista Semanal" /><br />
                                                        Vista Semanal</a>
                                        </td>
<!-- END weekly_view -->
<!-- BEGIN daily_view -->
                                        <td class="buttontext" align="center" valign="middle" nowrap='nowrap'>
                                                <a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=76&amp;extmode=day&amp;date=2010-08-20" title="Vista Diaria" class="buttontext">
                                                        <img src="http://www.educa-al.com.ar/public_html/components/com_jcalpro/themes/default/images/icon-daily.gif" border="0" alt="Vista Diaria" /><br />
                                                        Vista Diaria</a>
                                        </td>
<!-- END daily_view -->
<!-- BEGIN cat_view -->
                                        <td class="buttontext" align="center" valign="middle" nowrap='nowrap'>
                                                <a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=76&amp;extmode=cats" title="Categorías" class="buttontext">
                                                        <img src="http://www.educa-al.com.ar/public_html/components/com_jcalpro/themes/default/images/icon-cats.gif" border="0" alt="Categorías" /><br />
                                                        Categorías</a>
                                        </td>
<!-- END cat_view -->
<!-- BEGIN search_view -->
                                        <td class="buttontext" align="center" valign="middle" nowrap='nowrap'>
                                                <a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=76&amp;extmode=extcal_search" title="Buscar" class="buttontext">
                                                        <img src="http://www.educa-al.com.ar/public_html/components/com_jcalpro/themes/default/images/icon-search.gif" border="0" alt="Buscar" /><br />
                                                        Buscar</a>
                                        </td>
<!-- END search_view -->
<!-- BEGIN ical_view -->
                                        <td class="buttontext" align="center" valign="middle" nowrap='nowrap'>
                                                <a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=76&amp;extmode=day&amp;date=&amp;date=2010-08-20&amp;format=ical" title="get as iCal" class="buttontext">
                                                        <img src="http://www.educa-al.com.ar/public_html/components/com_jcalpro/themes/default/images/icon-ical.gif" border="0" alt="get as iCal" /><br />
                                                        get as iCal</a>
                                        </td>
<!-- END ical_view -->
<!-- BEGIN print_view -->
                                        <td class="buttontext" align="center" valign="middle" nowrap='nowrap'>
                                          <a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=76&amp;extmode=day&amp;date=&amp;date=2010-08-20&amp;print=1&amp;tmpl=component" onClick="jclPrintWindow=window.open('/public_html/index.php?option=com_jcalpro&amp;Itemid=76&amp;extmode=day&amp;date=&amp;date=2010-08-20&amp;print=1&amp;tmpl=component','jclPrintWindow','toolbar=no,location=no,directories=no,status=no,menubar=yes,scrollbars=yes,resizable=yes,width=800,height=600'); return false;" target="_blank">
                                          <img src="http://www.educa-al.com.ar/public_html/components/com_jcalpro/themes/default/images/icon-print.gif" border="0" alt="Print" /><br />
                                          Print</a>
                                        </td>
<!-- END print_view -->
                                </tr>
                                <!-- BEGIN cal_select_view -->
                                        
                                 <!-- END cal_select_view -->
                        </table>
                  </td>
                 </tr>
                </table>
                   

                     <!-- Start standard table -->
                     <div class="jcl_center">
                     <table class="maintable">
                     <tr>
                     <td class="tableh1" colspan="3">
                     <table class="jcl_basetable" >
                     <tr>
                     <td class="today">Vista Diaria</td>    </tr>
                        </table>
          </td>
        </tr>
<tr class='tablec'><td class='previousday' nowrap='nowrap' width='33%'><span id='shajaxProgressPrevDay'></span><a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=76&amp;extmode=day&amp;date=2010-08-19" rel='shajaxLinkPrevDay extcalendar prefetch' >Día previo</a></td><td class='currentday currentdaytoday' nowrap='nowrap'>Viernes, Agosto 20, 2010</td><td class='nextday' nowrap='nowrap' width='33%'><a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=76&amp;extmode=day&amp;date=2010-08-21" rel='shajaxLinkNextDay extcalendar prefetch' >Próximo día</a><span id='shajaxProgressNextDay'></span></td></tr>

      <!-- BEGIN message_row -->
      <tr class='tableb'>
      <td class='tableb' colspan='3'>
      <p class='cal_message'>No hay eventos en este día</p>

      </td>
      </tr>
      <!-- END message_row -->
      
                 <tr>
                 <td colspan="3" class="tablec">
                 <table border="0" cellspacing="5" cellpadding="0" width="100%">
                 
                 <tr>
                 
                 <td bgcolor="#000000" class="legend-color-borders">
                 <img src="http://www.educa-al.com.ar/public_html/components/com_jcalpro/images/spacer.gif" width="5" height="5" alt="" />
                 </td>
                 <td class="legend">
                 <a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=76&amp;extmode=cat&amp;cat_id=1">General</a>&nbsp;&nbsp;
                 </td>
                 
                 <td width='5' height='5'>
                 <img src="http://www.educa-al.com.ar/public_html/components/com_jcalpro/images/spacer.gif" width="5" height="5" alt="" />
                                </td>
                                <td>&nbsp;</td>

                 <td width='5' height='5'>
                 <img src="http://www.educa-al.com.ar/public_html/components/com_jcalpro/images/spacer.gif" width="5" height="5" alt="" />
                                </td>
                                <td>&nbsp;</td>

                 <td width='5' height='5'>
                 <img src="http://www.educa-al.com.ar/public_html/components/com_jcalpro/images/spacer.gif" width="5" height="5" alt="" />
                                </td>
                                <td>&nbsp;</td>

                        </tr>

                </table>
        </td>
</tr>
  </table>
</div>
<!-- End standard table -->

                     <!-- Start standard table -->
                     <div class="jcl_center">
                     <table class="maintable">
                     <tr>
                     <td class="tableh1" colspan="1">
                     <table class="jcl_basetable" >
                     <tr>
                     <td class="today">Búsqueda en Calendario</td>    </tr>
                        </table>
          </td>
        </tr>
                 <!-- BEGIN message_row -->
                 <tr class="tableb_search">
                 <td colspan="3" align="center" valign="middle" class="tableb_search">
                 <form action="http://www.educa-al.com.ar/public_html/index.php?option=com_jcalpro&amp;Itemid=76" method="post">
                            <input type='text' name='extcal_search' class='textinput' value="Ingrese algunas palabras clave..." onfocus="if(this.value == 'Ingrese algunas palabras clave...') this.value='';" onblur="if(!this.value) this.value = 'Ingrese algunas palabras clave...';" size='25' />
                                <input name='submit' type='submit' value="Go" class='button' />
                                <input name='extmode' type='hidden' value="extcal_search" />
            </form>
                        </td>
                </tr>
  </table>
</div>
<!-- End standard table -->
<div class="atomic atomic_colored">Hecho por <a title="JCal Pro, the Joomla calendar" href="http://dev.anything-digital.com/" target="_blank">JCal Pro Calendar 2</a></div><br /></div>
</div>

			
		</div>
		</div>
		<!-- END: CONTENT -->

				<!-- BEGIN: LEFT COLUMN -->
		<div id="ja-col1">
					<div class="moduletable">
					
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
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=10&amp;Itemid=10" class="item1">PRESENTACIÓN DE TRABAJOS</a><div class="subsection"  ><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=62&amp;Itemid=76" class="item2" >Reglamento de presentación de los Trabajos</a>
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=63&amp;Itemid=75" class="item2" >Fecha de presentación de Trabajos</a>
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=64&amp;Itemid=74" class="item2" >Temáticas abordadas en el Encuentro</a>
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=65&amp;Itemid=73" class="item2" >Miembros del Comité Evaluador</a>
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=66&amp;Itemid=72" class="item2" >Dictamen de los Trabajos</a>
<a href="/public_html/index.php?option=com_mad4joomla&amp;jid=2&amp;Itemid=77" class="item2"  style="border-bottom:0px solid ">Formulario de Inscripción para Trabajos</a>
</div></td> 
</tr> 
<tr> 
<td class='item11'> 
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=9&amp;Itemid=11" class="item1">INFORMACIÓN SOBRE EL ENCUENTRO</a><div class="section"  ><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=68&amp;Itemid=81" class="item2" >Programa del Encuentro</a>
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=69&amp;Itemid=70" class="item2" >Costo de la Matrícula</a>
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=71&amp;Itemid=68" class="item2" >Hospedaje</a>
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=70&amp;Itemid=69" class="item2" >Como llegar</a>
<a href="/public_html/index.php?option=com_mad4joomla&amp;jid=3&amp;Itemid=78" class="item2"  style="border-bottom:0px solid ">Inscripción al Encuentro</a>
</div></td> 
</tr> 
<tr> 
<td class='item11-last'> 
<a href="http://www.educa-al.com.ar/public_html/index.php" class="item1">INFORMACIÓN INSTITUCIONAL</a><div class="section" style="border:0 !important;"></div> 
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
ddmx29.position.levelX.left = 10;
ddmx29.position.levelX.top = 0;
ddmx29.position.level1.left = 0;
ddmx29.position.level1.top = 10; 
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
shajax.shajaxUrlMap["shajaxLinkPrevMonthMinical26"] = "/public_html/index.php?option=com_jcalpro&minical_id=26&extmode=minical&Itemid=76&date=2010-07-01";
shajax.shajaxUrlMap["shajaxLinkNextMonthMinical26"] = "/public_html/index.php?option=com_jcalpro&minical_id=26&extmode=minical&Itemid=76&date=2010-09-01";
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
					  <a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=76&amp;extmode=day&amp;date=2010-09-01" rel="shajaxLinkNextMonthMinical26 extcal_minical26 prefetch">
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
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=76&amp;extmode=week&amp;date=2010-08-07" target="_self"><img src="http://www.educa-al.com.ar/public_html/components/com_jcalpro/themes/default/images/icon-mini-week.gif" width="5" height="20" border="0" alt="" /></a>
			</td> -->

		<td height='15' class='extcal_sundaycell' align='center' valign='top' onmouseover="extcal_showOnBar('01-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=76&amp;extmode=day&amp;date=2010-08-01" title="" rel="nofollow" class="extcal_sundaylink" target="_self">1</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('02-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=76&amp;extmode=day&amp;date=2010-08-02" title="" rel="nofollow" class="extcal_daylink" target="_self">2</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('03-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=76&amp;extmode=day&amp;date=2010-08-03" title="" rel="nofollow" class="extcal_daylink" target="_self">3</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('04-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=76&amp;extmode=day&amp;date=2010-08-04" title="" rel="nofollow" class="extcal_daylink" target="_self">4</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('05-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=76&amp;extmode=day&amp;date=2010-08-05" title="" rel="nofollow" class="extcal_daylink" target="_self">5</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('06-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=76&amp;extmode=day&amp;date=2010-08-06" title="" rel="nofollow" class="extcal_daylink" target="_self">6</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('07-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=76&amp;extmode=day&amp;date=2010-08-07" title="" rel="nofollow" class="extcal_daylink" target="_self">7</a>
<!-- END linkable_row -->

		</td>

		</tr>

		<tr>

		<!-- <td class='extcal_weekcell' align='center'
				onmouseover="extcal_showOnBar('');return true;" 
				onmouseout="extcal_showOnBar('');return true;">
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=76&amp;extmode=week&amp;date=2010-08-14" target="_self"><img src="http://www.educa-al.com.ar/public_html/components/com_jcalpro/themes/default/images/icon-mini-week.gif" width="5" height="20" border="0" alt="" /></a>
			</td> -->

		<td height='15' class='extcal_sundaycell' align='center' valign='top' onmouseover="extcal_showOnBar('08-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=76&amp;extmode=day&amp;date=2010-08-08" title="" rel="nofollow" class="extcal_sundaylink" target="_self">8</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('09-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=76&amp;extmode=day&amp;date=2010-08-09" title="" rel="nofollow" class="extcal_daylink" target="_self">9</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('10-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=76&amp;extmode=day&amp;date=2010-08-10" title="" rel="nofollow" class="extcal_daylink" target="_self">10</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('11-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=76&amp;extmode=day&amp;date=2010-08-11" title="" rel="nofollow" class="extcal_daylink" target="_self">11</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('12-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=76&amp;extmode=day&amp;date=2010-08-12" title="" rel="nofollow" class="extcal_daylink" target="_self">12</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('13-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=76&amp;extmode=day&amp;date=2010-08-13" title="" rel="nofollow" class="extcal_daylink" target="_self">13</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('14-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=76&amp;extmode=day&amp;date=2010-08-14" title="" rel="nofollow" class="extcal_daylink" target="_self">14</a>
<!-- END linkable_row -->

		</td>

		</tr>

		<tr>

		<!-- <td class='extcal_weekcell' align='center'
				onmouseover="extcal_showOnBar('');return true;" 
				onmouseout="extcal_showOnBar('');return true;">
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=76&amp;extmode=week&amp;date=2010-08-21" target="_self"><img src="http://www.educa-al.com.ar/public_html/components/com_jcalpro/themes/default/images/icon-mini-week.gif" width="5" height="20" border="0" alt="" /></a>
			</td> -->

		<td height='15' class='extcal_sundaycell' align='center' valign='top' onmouseover="extcal_showOnBar('15-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=76&amp;extmode=day&amp;date=2010-08-15" title="" rel="nofollow" class="extcal_sundaylink" target="_self">15</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('16-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=76&amp;extmode=day&amp;date=2010-08-16" title="" rel="nofollow" class="extcal_daylink" target="_self">16</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('17-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=76&amp;extmode=day&amp;date=2010-08-17" title="" rel="nofollow" class="extcal_daylink" target="_self">17</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('18-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=76&amp;extmode=day&amp;date=2010-08-18" title="" rel="nofollow" class="extcal_daylink" target="_self">18</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('19-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=76&amp;extmode=day&amp;date=2010-08-19" title="" rel="nofollow" class="extcal_daylink" target="_self">19</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_todaycell' align='center' valign='top' onmouseover="extcal_showOnBar('20-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=76&amp;extmode=day&amp;date=2010-08-20" title="" rel="nofollow" class="extcal_daylink" target="_self">20</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('21-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=76&amp;extmode=day&amp;date=2010-08-21" title="" rel="nofollow" class="extcal_daylink" target="_self">21</a>
<!-- END linkable_row -->

		</td>

		</tr>

		<tr>

		<!-- <td class='extcal_weekcell' align='center'
				onmouseover="extcal_showOnBar('');return true;" 
				onmouseout="extcal_showOnBar('');return true;">
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=76&amp;extmode=week&amp;date=2010-08-28" target="_self"><img src="http://www.educa-al.com.ar/public_html/components/com_jcalpro/themes/default/images/icon-mini-week.gif" width="5" height="20" border="0" alt="" /></a>
			</td> -->

		<td height='15' class='extcal_sundaycell' align='center' valign='top' onmouseover="extcal_showOnBar('22-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=76&amp;extmode=day&amp;date=2010-08-22" title="" rel="nofollow" class="extcal_sundaylink" target="_self">22</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('23-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=76&amp;extmode=day&amp;date=2010-08-23" title="" rel="nofollow" class="extcal_daylink" target="_self">23</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('24-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=76&amp;extmode=day&amp;date=2010-08-24" title="" rel="nofollow" class="extcal_daylink" target="_self">24</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('25-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=76&amp;extmode=day&amp;date=2010-08-25" title="" rel="nofollow" class="extcal_daylink" target="_self">25</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('26-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=76&amp;extmode=day&amp;date=2010-08-26" title="" rel="nofollow" class="extcal_daylink" target="_self">26</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('27-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=76&amp;extmode=day&amp;date=2010-08-27" title="" rel="nofollow" class="extcal_daylink" target="_self">27</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('28-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=76&amp;extmode=day&amp;date=2010-08-28" title="" rel="nofollow" class="extcal_daylink" target="_self">28</a>
<!-- END linkable_row -->

		</td>

		</tr>

		<tr>

		<!-- <td class='extcal_weekcell' align='center'
				onmouseover="extcal_showOnBar('');return true;" 
				onmouseout="extcal_showOnBar('');return true;">
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=76&amp;extmode=week&amp;date=2010-09-04" target="_self"><img src="http://www.educa-al.com.ar/public_html/components/com_jcalpro/themes/default/images/icon-mini-week.gif" width="5" height="20" border="0" alt="" /></a>
			</td> -->

		<td height='15' class='extcal_sundaycell' align='center' valign='top' onmouseover="extcal_showOnBar('29-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=76&amp;extmode=day&amp;date=2010-08-29" title="" rel="nofollow" class="extcal_sundaylink" target="_self">29</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('30-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=76&amp;extmode=day&amp;date=2010-08-30" title="" rel="nofollow" class="extcal_daylink" target="_self">30</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('31-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=76&amp;extmode=day&amp;date=2010-08-31" title="" rel="nofollow" class="extcal_daylink" target="_self">31</a>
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
	
		</div><br />
		<!-- END: LEFT COLUMN -->
		
		</div>

		
	</div>
	</div>
</div>
</div>


<!-- BEGIN: FOOTER -->
<div id="ja-footerwrap">
<div id="ja-footer" class="clearfix">
	<div id="ja-footnav">
		<!--jdoc:include type="modules" name="user3" /-->
 <a href="http://www.educa-al.com.ar/" target="_blank" title="Our site is valid CSS" style="text-decoration: none;">
		<img src="http://www.educa-al.com.ar/public_html/templates/ja_purity/images/logo_footer.png" border="none" alt="Our site is valid CSS" />
		</a>
		<!--a href="http://validator.w3.org/check/referer" target="_blank" title="Our site is valid XHTML 1.0 Transitional" style="text-decoration: none;">
		<img src="http://www.educa-al.com.ar/public_html/templates/ja_purity/images/but-xhtml10.gif" border="none" alt="Our site is valid XHTML 1.0 Transitional" />
		</a-->
     	</div>

	<div class="copyright">
		
        
	</div>

	<div class="ja-cert">
		
           <!--a href="http://www.educa-al.com.ar" target="_blank" title="Our site is valid CSS" style="text-decoration: none;">
		<img src="http://www.educa-al.com.ar/public_html/templates/ja_purity/images/logo_footer.png" border="none" alt="Our site is valid CSS" />
		</a>
		<a href="http://validator.w3.org/check/referer" target="_blank" title="Our site is valid XHTML 1.0 Transitional" style="text-decoration: none;">
		<img src="http://www.educa-al.com.ar/public_html/templates/ja_purity/images/but-xhtml10.gif" border="none" alt="Our site is valid XHTML 1.0 Transitional" />
		</a-->
	</div>

	<br />
</div>
</div>
<!-- END: FOOTER -->

</div>



</body>

</html>
