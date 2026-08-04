<?php die("Access Denied"); ?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="es-es" lang="es-es">

<head>
  <meta http-equiv="content-type" content="text/html; charset=utf-8" />
  <meta name="robots" content="index, follow" />
  <meta name="keywords" content="joomla, Joomla" />
  <meta name="title" content="Dictamen de los trabajos" />
  <meta name="author" content="Administrator" />
  <meta name="description" content="Punto de encuentro de los Docentes Universitarios de Comercialización y cátedras afines de Argentina y América Latina." />
  <meta name="generator" content="Joomla! 1.5 - Open Source Content Management" />
  <title>Dictamen de los trabajos</title>
  <link href="/public_html/templates/ja_purity/favicon.ico" rel="shortcut icon" type="image/x-icon" />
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
  </script>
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
  <link href='http://www.educa-al.com.ar/public_html/components/com_jcalpro/themes/default/style.css' rel='stylesheet' type='text/css' />
  <!--[if IE 6]><link href='http://www.educa-al.com.ar/public_html/components/com_jcalpro/themes/default/styleie6.css' rel='stylesheet' type='text/css' /><![endif]-->
  <!--[if IE 7]><link href='http://www.educa-al.com.ar/public_html/components/com_jcalpro/themes/default/styleie7.css' rel='stylesheet' type='text/css' /><![endif]-->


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
			
			
<h2 class="contentheading">
			Dictamen de los trabajos	</h2>




<div class="article-content">
<!--[if gte mso 9]><xml>  <o:DocumentProperties>   <o:Template>Normal</o:Template>   <o:Revision>0</o:Revision>   <o:TotalTime>0</o:TotalTime>   <o:Pages>1</o:Pages>   <o:Words>62</o:Words>   <o:Characters>358</o:Characters>   <o:Lines>2</o:Lines>   <o:Paragraphs>1</o:Paragraphs>   <o:CharactersWithSpaces>439</o:CharactersWithSpaces>   <o:Version>11.1280</o:Version>  </o:DocumentProperties>  <o:OfficeDocumentSettings>   <o:AllowPNG/>  </o:OfficeDocumentSettings> </xml><![endif]--><!--[if gte mso 9]><xml>  <w:WordDocument>   <w:Zoom>0</w:Zoom>   <w:DoNotShowRevisions/>   <w:DoNotPrintRevisions/>   <w:DisplayHorizontalDrawingGridEvery>0</w:DisplayHorizontalDrawingGridEvery>   <w:DisplayVerticalDrawingGridEvery>0</w:DisplayVerticalDrawingGridEvery>   <w:UseMarginsForDrawingGridOrigin/>  </w:WordDocument> </xml><![endif]-->  <!--  /* Font Definitions */ @font-face 	{font-family:"Times New Roman"; 	panose-1:0 2 2 6 3 5 4 5 2 3; 	mso-font-charset:0; 	mso-generic-font-family:auto; 	mso-font-pitch:variable; 	mso-font-signature:50331648 0 0 0 1 0;} @font-face 	{font-family:Arial; 	panose-1:0 2 11 6 4 2 2 2 2 2; 	mso-font-charset:0; 	mso-generic-font-family:auto; 	mso-font-pitch:variable; 	mso-font-signature:50331648 0 0 0 1 0;}  /* Style Definitions */ p.MsoNormal, li.MsoNormal, div.MsoNormal 	{mso-style-parent:""; 	margin:0in; 	margin-bottom:.0001pt; 	mso-pagination:widow-orphan; 	font-size:12.0pt; 	font-family:"Times New Roman"; 	mso-ansi-language:ES; 	mso-fareast-language:ES;} table.MsoNormalTable 	{mso-style-parent:""; 	font-size:10.0pt; 	font-family:"Times New Roman";} @page Section1 	{size:8.5in 11.0in; 	margin:1.0in 1.25in 1.0in 1.25in; 	mso-header-margin:.5in; 	mso-footer-margin:.5in; 	mso-paper-source:0;} div.Section1 	{page:Section1;} -->   <!--StartFragment-->  <table border="0" cellspacing="0" cellpadding="0" style="margin-left: 12.5pt; border-collapse: collapse">  <tbody><tr style="height: 22.5pt">   <td rowspan="2" width="28" style="border-style: solid solid none; border-color: white white -moz-use-text-color; border-width: 1pt 1pt medium; padding: 0in 3.5pt; background: navy none repeat scroll 0% 0%; width: 27.75pt; -moz-background-clip: border; -moz-background-origin: padding; -moz-background-inline-policy: continuous; height: 22.5pt">   <p style="text-align: center" class="MsoNormal" align="center"><span style="font-size: 9pt; font-family: Arial; color: white"><strong>Nro</strong></span></p>   </td>   <td rowspan="2" width="80" style="border-style: solid solid none none; border-color: white white -moz-use-text-color -moz-use-text-color; border-width: 1pt 1pt medium medium; padding: 0in 3.5pt; background: navy none repeat scroll 0% 0%; width: 80.25pt; -moz-background-clip: border; -moz-background-origin: padding; -moz-background-inline-policy: continuous; height: 22.5pt">   <p style="text-align: center" class="MsoNormal" align="center"><span style="font-size: 9pt; font-family: Arial; color: white"><strong>TITULO DE LA   PONENCIA</strong></span></p>   </td>   <td rowspan="2" width="72" style="border-style: solid solid none none; border-color: white white -moz-use-text-color -moz-use-text-color; border-width: 1pt 1pt medium medium; padding: 0in 3.5pt; background: navy none repeat scroll 0% 0%; width: 1in; -moz-background-clip: border; -moz-background-origin: padding; -moz-background-inline-policy: continuous; height: 22.5pt">   <p style="text-align: center" class="MsoNormal" align="center"><span style="font-size: 9pt; font-family: Arial; color: white"><strong>AUTOR</strong></span></p>   <p style="text-align: center" class="MsoNormal" align="center"><span style="font-size: 9pt; font-family: Arial; color: white"><strong>AUTORES</strong></span></p>   </td>   <td rowspan="2" width="72" style="border-style: solid solid none none; border-color: white white -moz-use-text-color -moz-use-text-color; border-width: 1pt 1pt medium medium; padding: 0in 3.5pt; background: navy none repeat scroll 0% 0%; width: 1in; -moz-background-clip: border; -moz-background-origin: padding; -moz-background-inline-policy: continuous; height: 22.5pt">   <p style="text-align: center" class="MsoNormal" align="center"><span style="font-size: 9pt; font-family: Arial; color: white"><strong>UNIVERSIDAD</strong></span></p>   <p style="text-align: center" class="MsoNormal" align="center"><span style="font-size: 9pt; font-family: Arial; color: white"><strong>EMPRESA</strong></span></p>   </td>   <td rowspan="2" width="63" style="border-style: solid solid none none; border-color: white white -moz-use-text-color -moz-use-text-color; border-width: 1pt 1pt medium medium; padding: 0in 3.5pt; background: navy none repeat scroll 0% 0%; width: 63pt; -moz-background-clip: border; -moz-background-origin: padding; -moz-background-inline-policy: continuous; height: 22.5pt">   <p style="text-align: center" class="MsoNormal" align="center"><span style="font-size: 9pt; font-family: Arial; color: white"><strong>DICTAMEN FINAL</strong></span></p>   </td>   <!--[if !supportMisalignedRows]-->   <td width="0" height="23" style="border: medium none ; height: 22.5pt">&nbsp;</td>   <!--[endif]-->  </tr>  <tr style="height: 12.75pt">   <span style="font-size: 9pt; font-family: Arial; color: white"><strong><!--[if !supportMisalignedRows]-->   </strong></span><td width="0" height="13" style="border: medium none ; height: 12.75pt">&nbsp;</td>   <!--[endif]-->  </tr>  <tr style="height: 12.75pt">   <td width="28" valign="bottom" style="border: 0.5pt solid windowtext; padding: 0in 3.5pt; width: 27.75pt; height: 12.75pt">   <p style="text-align: center" class="MsoNormal" align="center"><span style="font-size: 9pt; font-family: Arial">1</span></p>   </td>   <td width="80" valign="bottom" style="border-style: solid solid solid none; border-color: windowtext windowtext windowtext -moz-use-text-color; border-width: 0.5pt 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 80.25pt; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 9pt; font-family: Arial"> </span></p>   </td>   <td width="72" valign="bottom" style="border-style: solid solid solid none; border-color: windowtext windowtext windowtext -moz-use-text-color; border-width: 0.5pt 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 1in; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 9pt; font-family: Arial"> </span></p>   </td>   <td width="72" valign="bottom" style="border-style: solid solid solid none; border-color: windowtext windowtext windowtext -moz-use-text-color; border-width: 0.5pt 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 1in; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 9pt; font-family: Arial"> </span></p>   </td>   <td width="63" valign="bottom" style="border-style: solid solid solid none; border-color: windowtext windowtext windowtext -moz-use-text-color; border-width: 0.5pt 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 63pt; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 9pt; font-family: Arial"> </span></p>   </td>   <!--[if !supportMisalignedRows]-->   <td width="0" height="13" style="border: medium none ; height: 12.75pt">&nbsp;</td>   <!--[endif]-->  </tr>  <tr style="height: 12.75pt">   <td width="28" valign="bottom" style="border-style: none solid solid; border-color: -moz-use-text-color windowtext windowtext; border-width: medium 0.5pt 0.5pt; padding: 0in 3.5pt; width: 27.75pt; height: 12.75pt">   <p style="text-align: center" class="MsoNormal" align="center"><span style="font-size: 10pt; font-family: Arial">2</span></p>   </td>   <td width="80" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 80.25pt; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="72" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 1in; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="72" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 1in; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="63" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 63pt; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <!--[if !supportMisalignedRows]-->   <td width="0" height="13" style="border: medium none ; height: 12.75pt">&nbsp;</td>   <!--[endif]-->  </tr>  <tr style="height: 12.75pt">   <td width="28" valign="bottom" style="border-style: none solid solid; border-color: -moz-use-text-color windowtext windowtext; border-width: medium 0.5pt 0.5pt; padding: 0in 3.5pt; width: 27.75pt; height: 12.75pt">   <p style="text-align: center" class="MsoNormal" align="center"><span style="font-size: 10pt; font-family: Arial">3</span></p>   </td>   <td width="80" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 80.25pt; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="72" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 1in; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="72" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 1in; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="63" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 63pt; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <!--[if !supportMisalignedRows]-->   <td width="0" height="13" style="border: medium none ; height: 12.75pt">&nbsp;</td>   <!--[endif]-->  </tr>  <tr style="height: 12.75pt">   <td width="28" valign="bottom" style="border-style: none solid solid; border-color: -moz-use-text-color windowtext windowtext; border-width: medium 0.5pt 0.5pt; padding: 0in 3.5pt; width: 27.75pt; height: 12.75pt">   <p style="text-align: center" class="MsoNormal" align="center"><span style="font-size: 10pt; font-family: Arial">4</span></p>   </td>   <td width="80" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 80.25pt; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="72" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 1in; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="72" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 1in; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="63" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 63pt; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <!--[if !supportMisalignedRows]-->   <td width="0" height="13" style="border: medium none ; height: 12.75pt">&nbsp;</td>   <!--[endif]-->  </tr>  <tr style="height: 12.75pt">   <td width="28" valign="bottom" style="border-style: none solid solid; border-color: -moz-use-text-color windowtext windowtext; border-width: medium 0.5pt 0.5pt; padding: 0in 3.5pt; width: 27.75pt; height: 12.75pt">   <p style="text-align: center" class="MsoNormal" align="center"><span style="font-size: 10pt; font-family: Arial">5</span></p>   </td>   <td width="80" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 80.25pt; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="72" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 1in; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="72" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 1in; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="63" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 63pt; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <!--[if !supportMisalignedRows]-->   <td width="0" height="13" style="border: medium none ; height: 12.75pt">&nbsp;</td>   <!--[endif]-->  </tr>  <tr style="height: 12.75pt">   <td width="28" valign="bottom" style="border-style: none solid solid; border-color: -moz-use-text-color windowtext windowtext; border-width: medium 0.5pt 0.5pt; padding: 0in 3.5pt; width: 27.75pt; height: 12.75pt">   <p style="text-align: center" class="MsoNormal" align="center"><span style="font-size: 10pt; font-family: Arial">6</span></p>   </td>   <td width="80" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 80.25pt; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="72" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 1in; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="72" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 1in; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="63" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 63pt; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <!--[if !supportMisalignedRows]-->   <td width="0" height="13" style="border: medium none ; height: 12.75pt">&nbsp;</td>   <!--[endif]-->  </tr>  <tr style="height: 12.75pt">   <td width="28" valign="bottom" style="border-style: none solid solid; border-color: -moz-use-text-color windowtext windowtext; border-width: medium 0.5pt 0.5pt; padding: 0in 3.5pt; width: 27.75pt; height: 12.75pt">   <p style="text-align: center" class="MsoNormal" align="center"><span style="font-size: 10pt; font-family: Arial">7</span></p>   </td>   <td width="80" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 80.25pt; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="72" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 1in; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="72" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 1in; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="63" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 63pt; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <!--[if !supportMisalignedRows]-->   <td width="0" height="13" style="border: medium none ; height: 12.75pt">&nbsp;</td>   <!--[endif]-->  </tr>  <tr style="height: 12.75pt">   <td width="28" valign="bottom" style="border-style: none solid solid; border-color: -moz-use-text-color windowtext windowtext; border-width: medium 0.5pt 0.5pt; padding: 0in 3.5pt; width: 27.75pt; height: 12.75pt">   <p style="text-align: center" class="MsoNormal" align="center"><span style="font-size: 10pt; font-family: Arial">8</span></p>   </td>   <td width="80" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 80.25pt; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="72" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 1in; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="72" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 1in; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="63" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 63pt; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <!--[if !supportMisalignedRows]-->   <td width="0" height="13" style="border: medium none ; height: 12.75pt">&nbsp;</td>   <!--[endif]-->  </tr>  <tr style="height: 12.75pt">   <td width="28" valign="bottom" style="border-style: none solid solid; border-color: -moz-use-text-color windowtext windowtext; border-width: medium 0.5pt 0.5pt; padding: 0in 3.5pt; width: 27.75pt; height: 12.75pt">   <p style="text-align: center" class="MsoNormal" align="center"><span style="font-size: 10pt; font-family: Arial">9</span></p>   </td>   <td width="80" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 80.25pt; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="72" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 1in; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="72" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 1in; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="63" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 63pt; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <!--[if !supportMisalignedRows]-->   <td width="0" height="13" style="border: medium none ; height: 12.75pt">&nbsp;</td>   <!--[endif]-->  </tr>  <tr style="height: 12.75pt">   <td width="28" valign="bottom" style="border-style: none solid solid; border-color: -moz-use-text-color windowtext windowtext; border-width: medium 0.5pt 0.5pt; padding: 0in 3.5pt; width: 27.75pt; height: 12.75pt">   <p style="text-align: center" class="MsoNormal" align="center"><span style="font-size: 10pt; font-family: Arial">10</span></p>   </td>   <td width="80" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 80.25pt; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="72" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 1in; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="72" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 1in; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="63" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 63pt; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <!--[if !supportMisalignedRows]-->   <td width="0" height="13" style="border: medium none ; height: 12.75pt">&nbsp;</td>   <!--[endif]-->  </tr>  <tr style="height: 12.75pt">   <td width="28" valign="bottom" style="border-style: none solid solid; border-color: -moz-use-text-color windowtext windowtext; border-width: medium 0.5pt 0.5pt; padding: 0in 3.5pt; width: 27.75pt; height: 12.75pt">   <p style="text-align: center" class="MsoNormal" align="center"><span style="font-size: 10pt; font-family: Arial">11</span></p>   </td>   <td width="80" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 80.25pt; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="72" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 1in; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="72" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 1in; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="63" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 63pt; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <!--[if !supportMisalignedRows]-->   <td width="0" height="13" style="border: medium none ; height: 12.75pt">&nbsp;</td>   <!--[endif]-->  </tr>  <tr style="height: 12.75pt">   <td width="28" valign="bottom" style="border-style: none solid solid; border-color: -moz-use-text-color windowtext windowtext; border-width: medium 0.5pt 0.5pt; padding: 0in 3.5pt; width: 27.75pt; height: 12.75pt">   <p style="text-align: center" class="MsoNormal" align="center"><span style="font-size: 10pt; font-family: Arial">12</span></p>   </td>   <td width="80" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 80.25pt; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="72" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 1in; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="72" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 1in; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="63" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 63pt; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <!--[if !supportMisalignedRows]-->   <td width="0" height="13" style="border: medium none ; height: 12.75pt">&nbsp;</td>   <!--[endif]-->  </tr>  <tr style="height: 12.75pt">   <td width="28" valign="bottom" style="border-style: none solid solid; border-color: -moz-use-text-color windowtext windowtext; border-width: medium 0.5pt 0.5pt; padding: 0in 3.5pt; width: 27.75pt; height: 12.75pt">   <p style="text-align: center" class="MsoNormal" align="center"><span style="font-size: 10pt; font-family: Arial">13</span></p>   </td>   <td width="80" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 80.25pt; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="72" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 1in; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="72" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 1in; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="63" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 63pt; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <!--[if !supportMisalignedRows]-->   <td width="0" height="13" style="border: medium none ; height: 12.75pt">&nbsp;</td>   <!--[endif]-->  </tr>  <tr style="height: 12.75pt">   <td width="28" valign="bottom" style="border-style: none solid solid; border-color: -moz-use-text-color windowtext windowtext; border-width: medium 0.5pt 0.5pt; padding: 0in 3.5pt; width: 27.75pt; height: 12.75pt">   <p style="text-align: center" class="MsoNormal" align="center"><span style="font-size: 10pt; font-family: Arial">14</span></p>   </td>   <td width="80" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 80.25pt; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="72" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 1in; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="72" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 1in; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="63" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 63pt; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <!--[if !supportMisalignedRows]-->   <td width="0" height="13" style="border: medium none ; height: 12.75pt">&nbsp;</td>   <!--[endif]-->  </tr>  <tr style="height: 12.75pt">   <td width="28" valign="bottom" style="border-style: none solid solid; border-color: -moz-use-text-color windowtext windowtext; border-width: medium 0.5pt 0.5pt; padding: 0in 3.5pt; width: 27.75pt; height: 12.75pt">   <p style="text-align: center" class="MsoNormal" align="center"><span style="font-size: 10pt; font-family: Arial">15</span></p>   </td>   <td width="80" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 80.25pt; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="72" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 1in; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="72" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 1in; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="63" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 63pt; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <!--[if !supportMisalignedRows]-->   <td width="0" height="13" style="border: medium none ; height: 12.75pt">&nbsp;</td>   <!--[endif]-->  </tr>  <tr style="height: 12.75pt">   <td width="28" valign="bottom" style="border-style: none solid solid; border-color: -moz-use-text-color windowtext windowtext; border-width: medium 0.5pt 0.5pt; padding: 0in 3.5pt; width: 27.75pt; height: 12.75pt">   <p style="text-align: center" class="MsoNormal" align="center"><span style="font-size: 10pt; font-family: Arial">16</span></p>   </td>   <td width="80" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 80.25pt; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="72" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 1in; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="72" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 1in; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="63" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 63pt; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <!--[if !supportMisalignedRows]-->   <td width="0" height="13" style="border: medium none ; height: 12.75pt">&nbsp;</td>   <!--[endif]-->  </tr>  <tr style="height: 12.75pt">   <td width="28" valign="bottom" style="border-style: none solid solid; border-color: -moz-use-text-color windowtext windowtext; border-width: medium 0.5pt 0.5pt; padding: 0in 3.5pt; width: 27.75pt; height: 12.75pt">   <p style="text-align: center" class="MsoNormal" align="center"><span style="font-size: 10pt; font-family: Arial">17</span></p>   </td>   <td width="80" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 80.25pt; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="72" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 1in; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="72" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 1in; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="63" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 63pt; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <!--[if !supportMisalignedRows]-->   <td width="0" height="13" style="border: medium none ; height: 12.75pt">&nbsp;</td>   <!--[endif]-->  </tr>  <tr style="height: 12.75pt">   <td width="28" valign="bottom" style="border-style: none solid solid; border-color: -moz-use-text-color windowtext windowtext; border-width: medium 0.5pt 0.5pt; padding: 0in 3.5pt; width: 27.75pt; height: 12.75pt">   <p style="text-align: center" class="MsoNormal" align="center"><span style="font-size: 10pt; font-family: Arial">18</span></p>   </td>   <td width="80" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 80.25pt; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="72" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 1in; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="72" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 1in; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="63" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 63pt; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <!--[if !supportMisalignedRows]-->   <td width="0" height="13" style="border: medium none ; height: 12.75pt">&nbsp;</td>   <!--[endif]-->  </tr>  <tr style="height: 12.75pt">   <td width="28" valign="bottom" style="border-style: none solid solid; border-color: -moz-use-text-color windowtext windowtext; border-width: medium 0.5pt 0.5pt; padding: 0in 3.5pt; width: 27.75pt; height: 12.75pt">   <p style="text-align: center" class="MsoNormal" align="center"><span style="font-size: 10pt; font-family: Arial">19</span></p>   </td>   <td width="80" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 80.25pt; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="72" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 1in; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="72" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 1in; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="63" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 63pt; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <!--[if !supportMisalignedRows]-->   <td width="0" height="13" style="border: medium none ; height: 12.75pt">&nbsp;</td>   <!--[endif]-->  </tr>  <tr style="height: 12.75pt">   <td width="28" valign="bottom" style="border-style: none solid solid; border-color: -moz-use-text-color windowtext windowtext; border-width: medium 0.5pt 0.5pt; padding: 0in 3.5pt; width: 27.75pt; height: 12.75pt">   <p style="text-align: center" class="MsoNormal" align="center"><span style="font-size: 10pt; font-family: Arial">20</span></p>   </td>   <td width="80" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 80.25pt; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="72" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 1in; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="72" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 1in; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="63" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 63pt; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <!--[if !supportMisalignedRows]-->   <td width="0" height="13" style="border: medium none ; height: 12.75pt">&nbsp;</td>   <!--[endif]-->  </tr>  <tr style="height: 12.75pt">   <td width="28" valign="bottom" style="border-style: none solid solid; border-color: -moz-use-text-color windowtext windowtext; border-width: medium 0.5pt 0.5pt; padding: 0in 3.5pt; width: 27.75pt; height: 12.75pt">   <p style="text-align: center" class="MsoNormal" align="center"><span style="font-size: 10pt; font-family: Arial">21</span></p>   </td>   <td width="80" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 80.25pt; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="72" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 1in; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="72" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 1in; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="63" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 63pt; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <!--[if !supportMisalignedRows]-->   <td width="0" height="13" style="border: medium none ; height: 12.75pt">&nbsp;</td>   <!--[endif]-->  </tr>  <tr style="height: 12.75pt">   <td width="28" valign="bottom" style="border-style: none solid solid; border-color: -moz-use-text-color windowtext windowtext; border-width: medium 0.5pt 0.5pt; padding: 0in 3.5pt; width: 27.75pt; height: 12.75pt">   <p style="text-align: center" class="MsoNormal" align="center"><span style="font-size: 10pt; font-family: Arial">22</span></p>   </td>   <td width="80" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 80.25pt; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="72" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 1in; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="72" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 1in; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="63" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 63pt; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <!--[if !supportMisalignedRows]-->   <td width="0" height="13" style="border: medium none ; height: 12.75pt">&nbsp;</td>   <!--[endif]-->  </tr>  <tr style="height: 12.75pt">   <td width="28" valign="bottom" style="border-style: none solid solid; border-color: -moz-use-text-color windowtext windowtext; border-width: medium 0.5pt 0.5pt; padding: 0in 3.5pt; width: 27.75pt; height: 12.75pt">   <p style="text-align: center" class="MsoNormal" align="center"><span style="font-size: 10pt; font-family: Arial">23</span></p>   </td>   <td width="80" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 80.25pt; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="72" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 1in; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="72" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 1in; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="63" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 63pt; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <!--[if !supportMisalignedRows]-->   <td width="0" height="13" style="border: medium none ; height: 12.75pt">&nbsp;</td>   <!--[endif]-->  </tr>  <tr style="height: 12.75pt">   <td width="28" valign="bottom" style="border-style: none solid solid; border-color: -moz-use-text-color windowtext windowtext; border-width: medium 0.5pt 0.5pt; padding: 0in 3.5pt; width: 27.75pt; height: 12.75pt">   <p style="text-align: center" class="MsoNormal" align="center"><span style="font-size: 10pt; font-family: Arial">24</span></p>   </td>   <td width="80" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 80.25pt; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="72" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 1in; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="72" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 1in; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="63" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 63pt; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <!--[if !supportMisalignedRows]-->   <td width="0" height="13" style="border: medium none ; height: 12.75pt">&nbsp;</td>   <!--[endif]-->  </tr>  <tr style="height: 12.75pt">   <td width="28" valign="bottom" style="border-style: none solid solid; border-color: -moz-use-text-color windowtext windowtext; border-width: medium 0.5pt 0.5pt; padding: 0in 3.5pt; width: 27.75pt; height: 12.75pt">   <p style="text-align: center" class="MsoNormal" align="center"><span style="font-size: 10pt; font-family: Arial">25</span></p>   </td>   <td width="80" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 80.25pt; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="72" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 1in; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="72" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 1in; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="63" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 63pt; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <!--[if !supportMisalignedRows]-->   <td width="0" height="13" style="border: medium none ; height: 12.75pt">&nbsp;</td>   <!--[endif]-->  </tr>  <tr style="height: 12.75pt">   <td width="28" valign="bottom" style="border-style: none solid solid; border-color: -moz-use-text-color windowtext windowtext; border-width: medium 0.5pt 0.5pt; padding: 0in 3.5pt; width: 27.75pt; height: 12.75pt">   <p style="text-align: center" class="MsoNormal" align="center"><span style="font-size: 10pt; font-family: Arial">26</span></p>   </td>   <td width="80" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 80.25pt; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="72" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 1in; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="72" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 1in; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="63" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 63pt; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <!--[if !supportMisalignedRows]-->   <td width="0" height="13" style="border: medium none ; height: 12.75pt">&nbsp;</td>   <!--[endif]-->  </tr>  <tr style="height: 12.75pt">   <td width="28" valign="bottom" style="border-style: none solid solid; border-color: -moz-use-text-color windowtext windowtext; border-width: medium 0.5pt 0.5pt; padding: 0in 3.5pt; width: 27.75pt; height: 12.75pt">   <p style="text-align: center" class="MsoNormal" align="center"><span style="font-size: 10pt; font-family: Arial">27</span></p>   </td>   <td width="80" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 80.25pt; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="72" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 1in; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="72" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 1in; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="63" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 63pt; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <!--[if !supportMisalignedRows]-->   <td width="0" height="13" style="border: medium none ; height: 12.75pt">&nbsp;</td>   <!--[endif]-->  </tr>  <tr style="height: 12.75pt">   <td width="28" valign="bottom" style="border-style: none solid solid; border-color: -moz-use-text-color windowtext windowtext; border-width: medium 0.5pt 0.5pt; padding: 0in 3.5pt; width: 27.75pt; height: 12.75pt">   <p style="text-align: center" class="MsoNormal" align="center"><span style="font-size: 10pt; font-family: Arial">28</span></p>   </td>   <td width="80" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 80.25pt; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="72" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 1in; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="72" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 1in; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="63" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 63pt; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <!--[if !supportMisalignedRows]-->   <td width="0" height="13" style="border: medium none ; height: 12.75pt">&nbsp;</td>   <!--[endif]-->  </tr>  <tr style="height: 12.75pt">   <td width="28" valign="bottom" style="border-style: none solid solid; border-color: -moz-use-text-color windowtext windowtext; border-width: medium 0.5pt 0.5pt; padding: 0in 3.5pt; width: 27.75pt; height: 12.75pt">   <p style="text-align: center" class="MsoNormal" align="center"><span style="font-size: 10pt; font-family: Arial">29</span></p>   </td>   <td width="80" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 80.25pt; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="72" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 1in; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="72" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 1in; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="63" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 63pt; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <!--[if !supportMisalignedRows]-->   <td width="0" height="13" style="border: medium none ; height: 12.75pt">&nbsp;</td>   <!--[endif]-->  </tr>  <tr style="height: 12.75pt">   <td width="28" valign="bottom" style="border-style: none solid solid; border-color: -moz-use-text-color windowtext windowtext; border-width: medium 0.5pt 0.5pt; padding: 0in 3.5pt; width: 27.75pt; height: 12.75pt">   <p style="text-align: center" class="MsoNormal" align="center"><span style="font-size: 10pt; font-family: Arial">30</span></p>   </td>   <td width="80" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 80.25pt; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="72" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 1in; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="72" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 1in; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <td width="63" valign="bottom" style="border-style: none solid solid none; border-color: -moz-use-text-color windowtext windowtext -moz-use-text-color; border-width: medium 0.5pt 0.5pt medium; padding: 0in 3.5pt; width: 63pt; height: 12.75pt">   <p class="MsoNormal"><span style="font-size: 10pt; font-family: Arial"> </span></p>   </td>   <!--[if !supportMisalignedRows]-->   <td width="0" height="13" style="border: medium none ; height: 12.75pt">&nbsp;</td>   <!--[endif]-->  </tr> </tbody></table>  <p class="MsoNormal"><span style="font-size: 14pt; color: red"><strong><!--[if !supportEmptyParas]--> <!--[endif]--></strong></span></p>  <!--EndFragment-->

</div>


<span class="article_separator">&nbsp;</span>


			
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
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=66&amp;Itemid=72" class="item2"  style="border-bottom:0px solid ">Dictamen de los Trabajos</a>
</div></td> 
</tr> 
<tr> 
<td class='item11'> 
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=9&amp;Itemid=11" class="item1">INFORMACIÓN SOBRE EL ENCUENTRO</a><div class="section"  ><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=68&amp;Itemid=81" class="item2" >Programa del Encuentro</a>
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=69&amp;Itemid=70" class="item2" >Costo de la Matrícula</a>
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=71&amp;Itemid=68" class="item2" >Hospedaje</a>
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=70&amp;Itemid=69" class="item2"  style="border-bottom:0px solid ">Como llegar</a>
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
shajax.shajaxUrlMap["shajaxLinkPrevMonthMinical26"] = "/public_html/index.php?option=com_jcalpro&minical_id=26&extmode=minical&Itemid=72&date=2010-07-01";
shajax.shajaxUrlMap["shajaxLinkNextMonthMinical26"] = "/public_html/index.php?option=com_jcalpro&minical_id=26&extmode=minical&Itemid=72&date=2010-09-01";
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
					  <a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=66&amp;Itemid=72&amp;layout=default&amp;date=2010-09-01" rel="shajaxLinkNextMonthMinical26 extcal_minical26 prefetch">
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
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=72&amp;extmode=week&amp;date=2010-08-07" target="_self"><img src="http://www.educa-al.com.ar/public_html/components/com_jcalpro/themes/default/images/icon-mini-week.gif" width="5" height="20" border="0" alt="" /></a>
			</td> -->

		<td height='15' class='extcal_sundaycell' align='center' valign='top' onmouseover="extcal_showOnBar('01-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=72&amp;extmode=day&amp;date=2010-08-01" title="" rel="nofollow" class="extcal_sundaylink" target="_self">1</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('02-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=72&amp;extmode=day&amp;date=2010-08-02" title="" rel="nofollow" class="extcal_daylink" target="_self">2</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('03-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=72&amp;extmode=day&amp;date=2010-08-03" title="" rel="nofollow" class="extcal_daylink" target="_self">3</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('04-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=72&amp;extmode=day&amp;date=2010-08-04" title="" rel="nofollow" class="extcal_daylink" target="_self">4</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('05-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=72&amp;extmode=day&amp;date=2010-08-05" title="" rel="nofollow" class="extcal_daylink" target="_self">5</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('06-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=72&amp;extmode=day&amp;date=2010-08-06" title="" rel="nofollow" class="extcal_daylink" target="_self">6</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('07-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=72&amp;extmode=day&amp;date=2010-08-07" title="" rel="nofollow" class="extcal_daylink" target="_self">7</a>
<!-- END linkable_row -->

		</td>

		</tr>

		<tr>

		<!-- <td class='extcal_weekcell' align='center'
				onmouseover="extcal_showOnBar('');return true;" 
				onmouseout="extcal_showOnBar('');return true;">
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=72&amp;extmode=week&amp;date=2010-08-14" target="_self"><img src="http://www.educa-al.com.ar/public_html/components/com_jcalpro/themes/default/images/icon-mini-week.gif" width="5" height="20" border="0" alt="" /></a>
			</td> -->

		<td height='15' class='extcal_sundaycell' align='center' valign='top' onmouseover="extcal_showOnBar('08-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=72&amp;extmode=day&amp;date=2010-08-08" title="" rel="nofollow" class="extcal_sundaylink" target="_self">8</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('09-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=72&amp;extmode=day&amp;date=2010-08-09" title="" rel="nofollow" class="extcal_daylink" target="_self">9</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('10-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=72&amp;extmode=day&amp;date=2010-08-10" title="" rel="nofollow" class="extcal_daylink" target="_self">10</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('11-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=72&amp;extmode=day&amp;date=2010-08-11" title="" rel="nofollow" class="extcal_daylink" target="_self">11</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('12-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=72&amp;extmode=day&amp;date=2010-08-12" title="" rel="nofollow" class="extcal_daylink" target="_self">12</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('13-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=72&amp;extmode=day&amp;date=2010-08-13" title="" rel="nofollow" class="extcal_daylink" target="_self">13</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('14-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=72&amp;extmode=day&amp;date=2010-08-14" title="" rel="nofollow" class="extcal_daylink" target="_self">14</a>
<!-- END linkable_row -->

		</td>

		</tr>

		<tr>

		<!-- <td class='extcal_weekcell' align='center'
				onmouseover="extcal_showOnBar('');return true;" 
				onmouseout="extcal_showOnBar('');return true;">
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=72&amp;extmode=week&amp;date=2010-08-21" target="_self"><img src="http://www.educa-al.com.ar/public_html/components/com_jcalpro/themes/default/images/icon-mini-week.gif" width="5" height="20" border="0" alt="" /></a>
			</td> -->

		<td height='15' class='extcal_sundaycell' align='center' valign='top' onmouseover="extcal_showOnBar('15-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=72&amp;extmode=day&amp;date=2010-08-15" title="" rel="nofollow" class="extcal_sundaylink" target="_self">15</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('16-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=72&amp;extmode=day&amp;date=2010-08-16" title="" rel="nofollow" class="extcal_daylink" target="_self">16</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('17-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=72&amp;extmode=day&amp;date=2010-08-17" title="" rel="nofollow" class="extcal_daylink" target="_self">17</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('18-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=72&amp;extmode=day&amp;date=2010-08-18" title="" rel="nofollow" class="extcal_daylink" target="_self">18</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('19-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=72&amp;extmode=day&amp;date=2010-08-19" title="" rel="nofollow" class="extcal_daylink" target="_self">19</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_todaycell' align='center' valign='top' onmouseover="extcal_showOnBar('20-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=72&amp;extmode=day&amp;date=2010-08-20" title="" rel="nofollow" class="extcal_daylink" target="_self">20</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('21-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=72&amp;extmode=day&amp;date=2010-08-21" title="" rel="nofollow" class="extcal_daylink" target="_self">21</a>
<!-- END linkable_row -->

		</td>

		</tr>

		<tr>

		<!-- <td class='extcal_weekcell' align='center'
				onmouseover="extcal_showOnBar('');return true;" 
				onmouseout="extcal_showOnBar('');return true;">
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=72&amp;extmode=week&amp;date=2010-08-28" target="_self"><img src="http://www.educa-al.com.ar/public_html/components/com_jcalpro/themes/default/images/icon-mini-week.gif" width="5" height="20" border="0" alt="" /></a>
			</td> -->

		<td height='15' class='extcal_sundaycell' align='center' valign='top' onmouseover="extcal_showOnBar('22-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=72&amp;extmode=day&amp;date=2010-08-22" title="" rel="nofollow" class="extcal_sundaylink" target="_self">22</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('23-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=72&amp;extmode=day&amp;date=2010-08-23" title="" rel="nofollow" class="extcal_daylink" target="_self">23</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('24-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=72&amp;extmode=day&amp;date=2010-08-24" title="" rel="nofollow" class="extcal_daylink" target="_self">24</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('25-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=72&amp;extmode=day&amp;date=2010-08-25" title="" rel="nofollow" class="extcal_daylink" target="_self">25</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('26-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=72&amp;extmode=day&amp;date=2010-08-26" title="" rel="nofollow" class="extcal_daylink" target="_self">26</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('27-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=72&amp;extmode=day&amp;date=2010-08-27" title="" rel="nofollow" class="extcal_daylink" target="_self">27</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('28-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=72&amp;extmode=day&amp;date=2010-08-28" title="" rel="nofollow" class="extcal_daylink" target="_self">28</a>
<!-- END linkable_row -->

		</td>

		</tr>

		<tr>

		<!-- <td class='extcal_weekcell' align='center'
				onmouseover="extcal_showOnBar('');return true;" 
				onmouseout="extcal_showOnBar('');return true;">
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=72&amp;extmode=week&amp;date=2010-09-04" target="_self"><img src="http://www.educa-al.com.ar/public_html/components/com_jcalpro/themes/default/images/icon-mini-week.gif" width="5" height="20" border="0" alt="" /></a>
			</td> -->

		<td height='15' class='extcal_sundaycell' align='center' valign='top' onmouseover="extcal_showOnBar('29-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=72&amp;extmode=day&amp;date=2010-08-29" title="" rel="nofollow" class="extcal_sundaylink" target="_self">29</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('30-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=72&amp;extmode=day&amp;date=2010-08-30" title="" rel="nofollow" class="extcal_daylink" target="_self">30</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('31-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=72&amp;extmode=day&amp;date=2010-08-31" title="" rel="nofollow" class="extcal_daylink" target="_self">31</a>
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
