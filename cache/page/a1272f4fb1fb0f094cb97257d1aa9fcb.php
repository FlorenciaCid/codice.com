<?php die("Access Denied"); ?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="es-es" lang="es-es">

<head>
  <meta http-equiv="content-type" content="text/html; charset=utf-8" />
  <meta name="robots" content="index, follow" />
  <meta name="keywords" content="joomla, Joomla" />
  <meta name="title" content="Profesores" />
  <meta name="author" content="Administrator" />
  <meta name="description" content="Punto de encuentro de los Docentes Universitarios de Comercialización y cátedras afines de Argentina y América Latina." />
  <meta name="generator" content="Joomla! 1.5 - Open Source Content Management" />
  <title>Profesores</title>
  <link href="/public_html/templates/encuentro/favicon.ico" rel="shortcut icon" type="image/x-icon" />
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
  <script type="text/javascript" src="http://www.educa-al.com.ar/public_html/modules/mod_swmenufree/DropDownMenuX_Packed.js"></script>
  <style type='text/css'>
<!--
.ddmx{
border:0px solid  !important ; 
}
.ddmx a.item1,
.ddmx a.item1:hover,
.ddmx a.item1-active,
.ddmx a.item1-active:hover {
 padding: 5px 5px 5px 5px  !important ; 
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
 background-image: URL("http://www.educa-al.com.ar/public_html/modules/mod_swmenufree/images/menu2.gif") ;
 width:180px; 
 height:20px; 
}
.ddmx td.item11 {
 padding:0 !important ; 
 border-top: 0px solid  !important ; 
 border-left: 0px solid  !important ; 
 border-right: 0px solid  !important ; 
 border-bottom: 0 !important ; 
 white-space: nowrap !important ; 
 width:180px; 
 height:20px; 
}
.ddmx td.item11-last {
 padding:0 !important ; 
 border: 0px solid  !important ; 
 white-space: nowrap; 
 width:180px; 
 height:20px; 
}
.ddmx td.item11-acton {
 padding:0 !important ; 
 border-top: 0px solid  !important ; 
 border-left: 0px solid  !important ; 
 white-space: nowrap; 
 border-right: 0px solid  !important ; 
}
.ddmx td.item11-acton-last {
 border: 0px solid  !important ; 
}
.ddmx .item11-acton-last a.item1,
.ddmx .item11-acton a.item1,
.ddmx .item11-acton-last a:hover,
.ddmx .item11-acton a:hover,
.ddmx .item11 a:hover,
.ddmx .item11-last a:hover,
.ddmx a.item1-active,
.ddmx a.item1-active:hover {
background-image: URL("http://www.educa-al.com.ar/public_html/modules/mod_swmenufree/images/menu2.gif") ;
 color: #f75617 !important ; 
 background-color: #FFFFFF !important ; 
}
.ddmx a.item2,
.ddmx a.item2:hover,
.ddmx a.item2-active,
.ddmx a.item2-active:hover {
 padding: 5px 5px 5px 5px  !important ; 
 font-size: 9px !important ; 
 font-family: Arial, Helvetica, sans-serif !important ; 
 text-align: center !important ; 
 font-weight: bold !important ; 
 text-decoration: none !important ; 
 display: block; 
 white-space: nowrap; 
 position: relative; 
 z-index:500; 
 width:180px; 
 height:20px; 
 opacity:0.75; 
}
.ddmx a.item2 {
 background-image: URL("http://www.educa-al.com.ar/public_html/modules/mod_swmenufree/images/menu2.gif") ;
 color: #FFFFFF !important ; 
 border-top: 0px solid  !important ; 
 border-left: 0px solid  !important ; 
 border-right: 0px solid  !important ; 
}
.ddmx a.item2-last {
 background-image: URL("http://www.educa-al.com.ar/public_html/modules/mod_swmenufree/images/menu2.gif") ;
 color: #FFFFFF !important ; 
 border-bottom: 0px solid  !important ; 
 z-index:500; 
}
.ddmx a.item2:hover,
.ddmx a.item2-active,
.ddmx a.item2-active:hover {
 background-image: URL("http://www.educa-al.com.ar/public_html/modules/mod_swmenufree/images/menu2.gif") ;
 background-color: #FFFFFF !important ; 
 color: #f75617 !important ; 
 border-top: 0px solid  !important ; 
 border-left: 0px solid  !important ; 
 border-right: 0px solid  !important ; 
}
.ddmx .section {
 border: 0px solid  !important ; 
 position: absolute; 
 visibility: hidden; 
 display: block; 
 z-index: -1; 
}
.ddmxframe {
 border: 0px solid  !important ; 
}
* html .ddmx td { position: relative; } /* ie 5.0 fix */

-->
</style>
  <link href='http://www.educa-al.com.ar/public_html/components/com_jcalpro/themes/default/style.css' rel='stylesheet' type='text/css' />
  <!--[if IE 6]><link href='http://www.educa-al.com.ar/public_html/components/com_jcalpro/themes/default/styleie6.css' rel='stylesheet' type='text/css' /><![endif]-->
  <!--[if IE 7]><link href='http://www.educa-al.com.ar/public_html/components/com_jcalpro/themes/default/styleie7.css' rel='stylesheet' type='text/css' /><![endif]-->


<link rel="stylesheet" href="http://www.educa-al.com.ar/public_html/templates/system/css/system.css" type="text/css" />
<link rel="stylesheet" href="http://www.educa-al.com.ar/public_html/templates/system/css/general.css" type="text/css" />
<link rel="stylesheet" href="http://www.educa-al.com.ar/public_html/templates/encuentro/css/template.css" type="text/css" />

<script language="javascript" type="text/javascript" src="http://www.educa-al.com.ar/public_html/templates/encuentro/js/ja.script.js"></script>

<script language="javascript" type="text/javascript">
var rightCollapseDefault='show';
var excludeModules='38';
</script>
<script language="javascript" type="text/javascript" src="http://www.educa-al.com.ar/public_html/templates/encuentro/js/ja.rightcol.js"></script>

<link rel="stylesheet" href="http://www.educa-al.com.ar/public_html/templates/encuentro/css/menu.css" type="text/css" />


<link rel="stylesheet" href="http://www.educa-al.com.ar/public_html/templates/encuentro/styles/background/lighter/style.css" type="text/css" />
<link rel="stylesheet" href="http://www.educa-al.com.ar/public_html/templates/encuentro/styles/elements/black/style.css" type="text/css" />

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

<body id="bd" class="fs3 Moz" >
<a name="Top" id="Top"></a>
<!--ul class="accessibility">
	<li><a href="#ja-content" title="Skip to content">Skip to content</a></li>
	<li><a href="#ja-mainnav" title="Skip to main navigation">Skip to main navigation</a></li>
	<li><a href="#ja-col1" title="Skip to 1st column">Skip to 1st column</a></li>
	<li><a href="#ja-col2" title="Skip to 2nd column">Skip to 2nd column</a></li>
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
	<div id="ja-header" class="clearfix" style="background: url(http://www.educa-al.com.ar/public_html/templates/encuentro/images/header/) no-repeat top right;">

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
			Profesores	</h2>




<div class="article-content">
<ul>   <li>     <p><font face="Verdana" size="2" color="#003399">Almirón, Zunilda</font></p>   </li>   <li>     <p><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=25&amp;Itemid=4" onclick="window.open('/public_html/index.php?option=com_content&view=article&id=25','Aguirre, María Florencia','scrollbars=yes,resizable=yes,dependent=yes,width=500,height=500,left='+(screen.availWidth/2-250)+',top='+(screen.availHeight/2-250)+'');return false;"><font color="#003399">Aguirre,     María Florencia</font></a></font></p>   </li>   <li>     <p><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><a href="/public_html/..//" onclick="window.open('/public_html/index.php?option=com_content&view=article&id=26','Amigo, Adriana','scrollbars=yes,resizable=yes,dependent=yes,width=500,height=500,left='+(screen.availWidth/2-250)+',top='+(screen.availHeight/2-250)+'');return false;"><font color="#003399">Amigo,     Adriana</font></a></font><br /><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><font size="1">(VER CV EN LINK PRESIDENTES)</font></font></p>   </li>   <li>     <p><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><font color="#003399">Aqueveque     Torres, Claudio</font></font></p>   </li>   <li>     <p>      <font face="Verdana, Arial, Helvetica, sans-serif" size="2"><a href="/public_html/..//" onclick="window.open('/public_html/index.php?option=com_content&view=article&id=27','Burone, Raúl','scrollbars=yes,resizable=yes,dependent=yes,width=500,height=500,left='+(screen.availWidth/2-250)+',top='+(screen.availHeight/2-250)+'');return false;"><font color="#003399">Burone,           Raúl O. A.</font></a><br />            <font size="1">(VER CV EN LINK PRESIDENTES)</font></font></p>   </li>    <li>     <p><font color="#003399"><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><font color="#003399">Boiero, Cristian</font></font></font></p>   </li>   <li>     <p><font color="#003399"><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><font color="#003399">Camio,     María Isabel</font></font></font></p>   </li>   <li>     <p><font color="#003399"><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><a href="/public_html/..//" onclick="window.open('/public_html/index.php?option=com_content&view=article&id=28','Castro, Jorge Rubén','scrollbars=yes,resizable=yes,dependent=yes,width=500,height=500,left='+(screen.availWidth/2-250)+',top='+(screen.availHeight/2-250)+'');return false;"><font color="#003399">Castro,         Jorge Rubén</font></a></font></font></p>   </li>   <li>     <p><font color="#003399"><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><font color="#003399">Castro,     José Antonio</font></font></font></p>   </li>    <li>     <p><font color="#003399"><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><font color="#003399">Correa, Soledad</font></font></font></p>   </li>   <li>     <p><font color="#003399"><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=59&amp;Itemid=4" onclick="window.open('/public_html/index.php?option=com_content&view=article&id=59','Chaux Grajales, Victor','scrollbars=yes,resizable=yes,dependent=yes,width=500,height=500,left='+(screen.availWidth/2-250)+',top='+(screen.availHeight/2-250)+'');return false;"><font color="#003399">Chaux     Grajales, Victor A.</font></a></font></font></p>   </li>   <li>     <p><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><a href="/public_html/..//" onclick="window.open('/public_html/index.php?option=com_content&view=article&id=58','Chemes, José María','scrollbars=yes,resizable=yes,dependent=yes,width=500,height=500,left='+(screen.availWidth/2-250)+',top='+(screen.availHeight/2-250)+'');return false;"><font color="#003399">Chemes,     José María</font></a></font></p>   </li>   <li>     <p align="left"><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><a href="/public_html/../" onclick="window.open('/public_html/Chueque, María Graciela','index.php?option=com_content&view=article&id=57','scrollbars=yes,resizable=yes,dependent=yes,width=500,height=500,left='+(screen.availWidth/2-250)+',top='+(screen.availHeight/2-250)+'');return false;"><font color="#003399">Chueque, María Graciela</font></a></font></p>   </li>   <li>     <p><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><a href="/public_html/..//" onclick="window.open('/public_html/index.php?option=com_content&view=article&id=29','Conci, María Cecilia','scrollbars=yes,resizable=yes,dependent=yes,width=500,height=500,left='+(screen.availWidth/2-250)+',top='+(screen.availHeight/2-250)+'');return false;"><font color="#003399">Conci,     María Cecilia</font></a></font></p>   </li>   <li>     <p><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><a href="/public_html/..//" onclick="window.open('/public_html/index.php?option=com_content&view=article&id=30','Cormick, Ana María','scrollbars=yes,resizable=yes,dependent=yes,width=500,height=500,left='+(screen.availWidth/2-250)+',top='+(screen.availHeight/2-250)+'');return false;"><font color="#003399">Cormick,     Ana María</font></a></font></p>   </li>   <li>     <p><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><font color="#003399">Damiani,     Jaime</font></font></p>   </li>   <li>     <p><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=56&amp;Itemid=4" onclick="window.open('/public_html/index.php?option=com_content&view=article&id=56','De Maio, Tomás','scrollbars=yes,resizable=yes,dependent=yes,width=500,height=500,left='+(screen.availWidth/2-250)+',top='+(screen.availHeight/2-250)+'');return false;"><font color="#003399">De             Maio, Tomás Alfredo</font></a></font></p>   </li>   <li>     <p><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=54&amp;Itemid=4" onclick="window.open('/public_html/index.php?option=com_content&view=article&id=54','Di Lorio, Nuncia','scrollbars=yes,resizable=yes,dependent=yes,width=500,height=500,left='+(screen.availWidth/2-250)+',top='+(screen.availHeight/2-250)+'');return false;"><font color="#003399">Di     Lorio, Nuncia</font></a></font></p>   </li>   <li>     <p><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=55&amp;Itemid=4" onclick="window.open('/public_html/index.php?option=com_content&view=article&id=55','Dietert, Alicia','scrollbars=yes,resizable=yes,dependent=yes,width=500,height=500,left='+(screen.availWidth/2-250)+',top='+(screen.availHeight/2-250)+'');return false;"><font color="#003399">Dietert, Alicia</font></a></font></p>   </li>   <li>     <p><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><font color="#003399">Diez,     Mauricio</font></font></p>   </li>   <li>     <p><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=53&amp;Itemid=4" onclick="window.open('/public_html/index.php?option=com_content&view=article&id=53','Dorado Illera, Felipe','scrollbars=yes,resizable=yes,dependent=yes,width=500,height=500,left='+(screen.availWidth/2-250)+',top='+(screen.availHeight/2-250)+'');return false;"><font color="#003399">Dorado         Illera, Felipe</font></a></font></p></li><li>     <p><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=51&amp;Itemid=4" onclick="window.open('/public_html/index.php?option=com_content&view=article&id=51','Fernandez de la Reguera, Pedro','scrollbars=yes,resizable=yes,dependent=yes,width=500,height=500,left='+(screen.availWidth/2-250)+',top='+(screen.availHeight/2-250)+'');return false;"><font color="#003399">Fernández     de la Reguera, Pedro</font></a></font></p>   </li>   <li>     <p><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><font color="#003399">Fernández,     Laura</font></font></p>   </li>   <li><p><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><a href="javascript:popUp('profesores/fernandeznestor.htm')"><font color="#003399">Fernández, </font><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><font color="#003399">Nestor     Omar</font></font></a></font></p>   </li>   <li>     <p><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=50&amp;Itemid=4" onclick="window.open('/public_html/index.php?option=com_content&view=article&id=50','Fernández Robin, Cristóbal','scrollbars=yes,resizable=yes,dependent=yes,width=500,height=500,left='+(screen.availWidth/2-250)+',top='+(screen.availHeight/2-250)+'');return false;"><font color="#003399">Fernández         Robin, Cristóbal</font></a></font></p>   </li>   <li>     <p><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><font color="#003399">Ferrari,       Nestor Donato</font></font></p>   </li>   <li>     <p><font face="Verdana" size="2" color="#003399">Ferreyra, Silvina</font></p>   </li>   <li>     <p><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><font color="#003399">Gallardo     Acuña, Ricardo </font></font></p>   </li>   <li>     <p><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><a href="javascript:popUp('profesores/garcia.htm')"><font color="#003399">García,         María del Carmen</font></a></font></p>   </li>   <li>     <p><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=49&amp;Itemid=4" onclick="window.open('/public_html/index.php?option=com_content&view=article&id=49','Garrido, Norma B.','scrollbars=yes,resizable=yes,dependent=yes,width=500,height=500,left='+(screen.availWidth/2-250)+',top='+(screen.availHeight/2-250)+'');return false;"><font color="#003399">Garrido,     Norma B.</font></a></font></p>   </li>   <li>     <p><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=47&amp;Itemid=4" onclick="window.open('/public_html/index.php?option=com_content&view=article&id=47','Gomez de Costa, Liliana Julia','scrollbars=yes,resizable=yes,dependent=yes,width=500,height=500,left='+(screen.availWidth/2-250)+',top='+(screen.availHeight/2-250)+'');return false;"><font color="#003399">Gómez     de Costa, Liliana Julia</font></a></font></p>   </li>   <li>     <p><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=46&amp;Itemid=4" onclick="window.open('/public_html/index.php?option=com_content&view=article&id=46','González, Juan Carlos','scrollbars=yes,resizable=yes,dependent=yes,width=500,height=500,left='+(screen.availWidth/2-250)+',top='+(screen.availHeight/2-250)+'');return false;"><font color="#003399">González,             Juan Carlos</font></a></font></p>   </li>   <li>     <p><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=48&amp;Itemid=4" onclick="window.open('/public_html/index.php?option=com_content&view=article&id=48','Kosiak De Gesualdo, Graciela','scrollbars=yes,resizable=yes,dependent=yes,width=500,height=500,left='+(screen.availWidth/2-250)+',top='+(screen.availHeight/2-250)+'');return false;"><font color="#003399">Kosiak De Gesualdo, Graciela</font></a></font></p>   </li>   <li>     <p><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=45&amp;Itemid=4" onclick="window.open('/public_html/index.php?option=com_content&view=article&id=45','Lasarte, Guzmán','scrollbars=yes,resizable=yes,dependent=yes,width=500,height=500,left='+(screen.availWidth/2-250)+',top='+(screen.availHeight/2-250)+'');return false;"><font color="#003399">Lasarte, Guzmán</font></a></font></p>   </li>   <li>     <p><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=44&amp;Itemid=4" onclick="window.open('/public_html/index.php?option=com_content&view=article&id=44','Litterio, Arnaldo Mario','scrollbars=yes,resizable=yes,dependent=yes,width=500,height=500,left='+(screen.availWidth/2-250)+',top='+(screen.availHeight/2-250)+'');return false;"><font color="#003399">Litterio,     Arnaldo Mario</font></a></font></p>   </li>   <li>     <p><font face="Verdana, Arial, Helvetica, sans-serif" size="2" color="#003399">Lozano,     Pablo</font><br />     <font face="Verdana, Arial, Helvetica, sans-serif" size="2"><font size="1">(VER     CV EN LINK INVESTIGADORES PARTICIPANTES)</font></font></p>   </li>   <li>     <p><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><font color="#003399">Mahy,     María Susana</font></font></p>   </li>   <li>     <p><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><font color="#003399">Malfitano     Cayuelas, Oscar</font></font></p>   </li>   <li>     <p><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><font color="#003399">Mizahi,     Alain</font></font></p>   </li>   <li>     <p><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><a href="/public_html/../" onclick="window.open('/public_html/index.php?option=com_content&view=article&id=32','Nicolás, Mariela','scrollbars=yes,resizable=yes,dependent=yes,width=500,height=500,left='+(screen.availWidth/2-250)+',top='+(screen.availHeight/2-250)+'');return false;"><font color="#003399">N</font><font color="#003399">icolás             Asfora, Mariela</font></a></font></p>   </li>   <li>     <p><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=33&amp;Itemid=4" onclick="window.open('/public_html/index.php?option=com_content&view=article&id=33','Ocampo, Susana Elena Del Valle','scrollbars=yes,resizable=yes,dependent=yes,width=500,height=500,left='+(screen.availWidth/2-250)+',top='+(screen.availHeight/2-250)+'');return false;"><font color="#003399">Ocampo,     Susana Elena Del Valle</font></a></font></p>   </li>   <li>     <p><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=34&amp;Itemid=4" onclick="window.open('/public_html/index.php?option=com_content&view=article&id=34','Odriozola, Jorge Guillermo','scrollbars=yes,resizable=yes,dependent=yes,width=500,height=500,left='+(screen.availWidth/2-250)+',top='+(screen.availHeight/2-250)+'');return false;"><font color="#003399">Odriozola,     Jorge Guillermo</font></a></font></p>   </li>   <li>     <p><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><font color="#003399">Rigacci,     Andrea</font></font></p>   </li>   <li>     <p><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><a href="/public_html/../" onclick="window.open('/public_html/index.php?option=com_content&view=article&id=36','Sáez, María Angélica','scrollbars=yes,resizable=yes,dependent=yes,width=500,height=500,left='+(screen.availWidth/2-250)+',top='+(screen.availHeight/2-250)+'');return false;"><font color="#003399">Sáez, María Angélica</font></a><br />     <font size="1">(VER CV EN LINK PRESIDENTES)</font></font></p>   </li>   <li>     <p><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><a href="/public_html/../" onclick="window.open('/public_html/index.php?option=com_content&view=article&id=37','Sánchez Rossi, María Rosa','scrollbars=yes,resizable=yes,dependent=yes,width=500,height=500,left='+(screen.availWidth/2-250)+',top='+(screen.availHeight/2-250)+'');return false;"><font color="#003399">Sánchez     de Dusso, Francisca</font></a></font><br />     <font face="Verdana, Arial, Helvetica, sans-serif" size="2"><font size="1">(VER     CV EN LINK PRESIDENTES)</font></font></p>   </li>   <li>     <p><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=38&amp;Itemid=4" onclick="window.open('/public_html/index.php?option=com_content&view=article&id=38','Sánchez Rossi, María Rosa','scrollbars=yes,resizable=yes,dependent=yes,width=500,height=500,left='+(screen.availWidth/2-250)+',top='+(screen.availHeight/2-250)+'');return false;"><font color="#003399">Sánchez             Rossi, María             Rosa</font></a></font></p>   </li>   <li>     <p><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=39&amp;Itemid=4" onclick="window.open('/public_html/index.php?option=com_content&view=article&id=39','Scarone Delgado, Carlos A.','scrollbars=yes,resizable=yes,dependent=yes,width=500,height=500,left='+(screen.availWidth/2-250)+',top='+(screen.availHeight/2-250)+'');return false;"><font color="#003399">Scarone Delgado, Carlos A.</font></a></font></p>   </li>   <li>     <p><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=40&amp;Itemid=4" onclick="window.open('/public_html/index.php?option=com_content&view=article&id=40','Sniechowski, Virginia','scrollbars=yes,resizable=yes,dependent=yes,width=500,height=500,left='+(screen.availWidth/2-250)+',top='+(screen.availHeight/2-250)+'');return false;"><font color="#003399">Sniechowski,     Virginia</font></a></font></p>   </li>   <li>     <p><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><font color="#003399">Stinga,     Bambina</font></font></p>   </li>   <li>     <p><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=41&amp;Itemid=4" onclick="window.open('/public_html/index.php?option=com_content&view=article&id=41','Tamborenea, María Eugenia','scrollbars=yes,resizable=yes,dependent=yes,width=500,height=500,left='+(screen.availWidth/2-250)+',top='+(screen.availHeight/2-250)+'');return false;"><font color="#003399">Tamborenea,     María Eugenia</font></a></font></p>   </li>   <li>     <p><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=42&amp;Itemid=4" onclick="window.open('/public_html/index.php?option=com_content&view=article&id=42','Trifaró, Nora B.','scrollbars=yes,resizable=yes,dependent=yes,width=500,height=500,left='+(screen.availWidth/2-250)+',top='+(screen.availHeight/2-250)+'');return false;"><font color="#003399">Trifaró,     Nora B.</font></a></font></p>   </li>   <li>     <p><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><a href="/" onclick="window.open('/public_html/index.php?option=com_content&view=article&id=43','Verhaeghe, Edgardo Carlos','scrollbars=yes,resizable=yes,dependent=yes,width=500,height=500,left='+(screen.availWidth/2-250)+',top='+(screen.availHeight/2-250)+'');return false;"><font color="#003399">Verhaeghe,           Edgardo Carlos</font></a> <br />           <font size="1">(VER CV EN LINK PRESIDENTES)</font></font></p>   </li> </ul>

</div>


<span class="article_separator">&nbsp;</span>


			
		</div>
		</div>
		<!-- END: CONTENT -->

				<!-- BEGIN: LEFT COLUMN -->
		<div id="ja-col1">
					<div class="moduletable">
					
<!--swMenuFree5.0J_1.5 mygosumenu by http://www.swmenupro.com-->
<div align="left">
<table cellspacing="0" cellpadding="0" id="menu" class="ddmx"  > 
<tr> 
<td class='item11'> 
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=60&amp;Itemid=64" class="item1">INICIO</a><div class="section" style="border:0 !important;" ></div> 
</td> 
</tr> 
<tr> 
<td class='item11'> 
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=1&amp;Itemid=3" class="item1">¿QUE ES EDUCA-AL?</a><div class="section" style="border:0 !important;" ></div> 
</td> 
</tr> 
<tr> 
<td class='item11'> 
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=2&amp;Itemid=2" class="item1">¿COMO SER MIEMBRO?</a><div class="section" style="border:0 !important;" ></div> 
</td> 
</tr> 
<tr> 
<td class='item11'> 
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=4&amp;Itemid=8" class="item1">ENCUENTROS REALIZADOS</a><div class="section" style="border:0 !important;" ></div> 
</td> 
</tr> 
<tr> 
<td class='item11'> 
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=3&amp;Itemid=5" class="item1">PRESIDENTES</a><div class="section"  ><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=21&amp;Itemid=25" class="item2" >Jorge Guillermo Odriozzola</a>
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=22&amp;Itemid=26" class="item2" >Juan Rubén Castro</a>
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=24&amp;Itemid=22" class="item2" >Adriana Amigo Ariozzi</a>
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=20&amp;Itemid=24" class="item2" >María Angélica Sáez</a>
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=19&amp;Itemid=23" class="item2" >Francisca Sanchez de Dusso</a>
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=18&amp;Itemid=21" class="item2" >Edgardo Carlos Verhaeghe</a>
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=23&amp;Itemid=27" class="item2"  style="border-bottom:0px solid ">Raúl Oscar Agustín Burone</a>
</div></td> 
</tr> 
<tr> 
<td class='item11'> 
<a href="http://www.educa-al.com.ar/public_html/index.php?option=com_content&amp;view=article&amp;id=11&amp;Itemid=9" class="item1">PROXIMO ENCUENTRO</a><div class="section" style="border:0 !important;" ></div> 
</td> 
</tr> 
<tr> 
<td class='item11-acton'> 
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=5&amp;Itemid=4" class="item1">PROFESORES PARTICIPANTES</a><div class="section"  ><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=25&amp;Itemid=28" class="item2" >Aguirre, María Florencia</a>
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=26&amp;Itemid=29" class="item2" >Amigo, Adriana</a>
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=27&amp;Itemid=30" class="item2" >Burone, Raúl Oscar Agustín</a>
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=28&amp;Itemid=31" class="item2" >Castro, Jorge Rubén</a>
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=59&amp;Itemid=32" class="item2" >Chaux Grajales, Victor A.</a>
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=57&amp;Itemid=34" class="item2" >Chueque, María Graciela</a>
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=29&amp;Itemid=36" class="item2" >Conci, María Cecilia</a>
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=30&amp;Itemid=37" class="item2" >Cormick, Ana María</a>
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=56&amp;Itemid=38" class="item2" >De Maio, Tomás</a>
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=58&amp;Itemid=33" class="item2" >Chemes, José María</a>
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=55&amp;Itemid=40" class="item2" >Dietert, Alicia</a>
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=54&amp;Itemid=39" class="item2" >Di Lorio, Nuncia</a>
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=53&amp;Itemid=41" class="item2" >Dorado Illera, Felipe</a>
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=51&amp;Itemid=42" class="item2" >Fernandez de la Reguera, Pedro</a>
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=50&amp;Itemid=43" class="item2" >Fernández Robin, Cristóbal</a>
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=47&amp;Itemid=45" class="item2" >Gomez de Costa, Liliana Julia</a>
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=49&amp;Itemid=44" class="item2" >Garrido, Norma B.</a>
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=46&amp;Itemid=46" class="item2" >González, Juan Carlos</a>
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=48&amp;Itemid=47" class="item2" >Kosiak De Gesualdo, Graciela</a>
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=45&amp;Itemid=48" class="item2" >Lasarte, Guzmán</a>
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=44&amp;Itemid=49" class="item2" >Litterio, Arnaldo Mario</a>
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=31&amp;Itemid=50" class="item2" >Martínez, Ester</a>
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=32&amp;Itemid=51" class="item2" >Nicolás, Mariela</a>
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=33&amp;Itemid=52" class="item2" >Ocampo, Susana Elena Del Valle</a>
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=34&amp;Itemid=53" class="item2" >Odriozola, Jorge Guillermo</a>
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=35&amp;Itemid=54" class="item2" >Pérez Romero, Luis Alfonso</a>
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=36&amp;Itemid=55" class="item2" >Sáez, María Angélica</a>
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=37&amp;Itemid=56" class="item2" >Sánchez de Dusso, Francisca</a>
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=38&amp;Itemid=57" class="item2" >Sánchez Rossi, María Rosa</a>
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=39&amp;Itemid=58" class="item2" >Scarone Delgado, Carlos A.</a>
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=40&amp;Itemid=59" class="item2" >Sniechowski, Virginia</a>
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=41&amp;Itemid=60" class="item2" >Tamborenea, María Eugenia</a>
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=42&amp;Itemid=61" class="item2" >Trifaró, Nora B.</a>
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=43&amp;Itemid=62" class="item2"  style="border-bottom:0px solid ">Verhaeghe, Edgardo Carlos</a>
</div></td> 
</tr> 
<tr> 
<td class='item11'> 
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=6&amp;Itemid=6" class="item1">TRABAJOS PRESENTADOS</a><div class="section"  ><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=12&amp;Itemid=15" class="item2" >2001</a>
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=13&amp;Itemid=16" class="item2" >2002</a>
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=14&amp;Itemid=17" class="item2" >2003</a>
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=15&amp;Itemid=18" class="item2" >2004</a>
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=16&amp;Itemid=19" class="item2" >2005</a>
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=17&amp;Itemid=20" class="item2" >2006</a>
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=61&amp;Itemid=65" class="item2"  style="border-bottom:0px solid ">2007</a>
</div></td> 
</tr> 
<tr> 
<td class='item11'> 
<a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=7&amp;Itemid=7" class="item1">NOVEDADES BIBLIOGRAFICAS</a><div class="section" style="border:0 !important;" ></div> 
</td> 
</tr> 
<tr> 
<td class='item11'> 
<a href="/public_html/index.php?option=com_morfeoshow&amp;task=view&amp;gallery=1&amp;Itemid=66" class="item1">GALERIA DE FOTOS EDUCA-AL</a><div class="section" style="border:0 !important;" ></div> 
</td> 
</tr> 
<tr> 
<td class='item11-last'> 
<a href="/public_html/index.php?option=com_mad4joomla&amp;jid=4&amp;Itemid=79" class="item1">CONTACTENOS</a><div class="section" style="border:0 !important;" ></div> 
</td> 
</tr> 
</table></div> 
<script type="text/javascript">
<!--
function makemenu(){
var ddmx = new DropDownMenuX('menu');
ddmx.type = "vertical"; 
ddmx.delay.show = 0;
ddmx.iframename = 'ddmx';
ddmx.delay.hide = 300;
ddmx.position.levelX.left = 0;
ddmx.position.levelX.top = 0;
ddmx.position.level1.left = 0;
ddmx.position.level1.top = 15; 
ddmx.fixIeSelectBoxBug = true;
ddmx.init(); 
}
if ( typeof window.addEventListener != "undefined" )
window.addEventListener( "load", makemenu, false );
else if ( typeof window.attachEvent != "undefined" ) { 
window.attachEvent( "onload", makemenu );
}
else {
if ( window.onload != null ) {
var oldOnload = window.onload;
window.onload = function ( e ) { 
oldOnload( e ); 
makemenu() 
} 
}  
else  { 
window.onload = makemenu();
} }
--> 
</script>  

<!--End swMenuFree menu module-->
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
shajax.shajaxUrlMap["shajaxLinkPrevMonthMinical26"] = "/public_html/index.php?option=com_jcalpro&minical_id=26&extmode=minical&Itemid=4&date=2010-07-01";
shajax.shajaxUrlMap["shajaxLinkNextMonthMinical26"] = "/public_html/index.php?option=com_jcalpro&minical_id=26&extmode=minical&Itemid=4&date=2010-09-01";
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
					  <a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=5&amp;Itemid=4&amp;layout=default&amp;date=2010-09-01" rel="shajaxLinkNextMonthMinical26 extcal_minical26 prefetch">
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
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=4&amp;extmode=week&amp;date=2010-08-07" target="_self"><img src="http://www.educa-al.com.ar/public_html/components/com_jcalpro/themes/default/images/icon-mini-week.gif" width="5" height="20" border="0" alt="" /></a>
			</td> -->

		<td height='15' class='extcal_sundaycell' align='center' valign='top' onmouseover="extcal_showOnBar('01-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=4&amp;extmode=day&amp;date=2010-08-01" title="" rel="nofollow" class="extcal_sundaylink" target="_self">1</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('02-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=4&amp;extmode=day&amp;date=2010-08-02" title="" rel="nofollow" class="extcal_daylink" target="_self">2</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('03-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=4&amp;extmode=day&amp;date=2010-08-03" title="" rel="nofollow" class="extcal_daylink" target="_self">3</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('04-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=4&amp;extmode=day&amp;date=2010-08-04" title="" rel="nofollow" class="extcal_daylink" target="_self">4</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('05-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=4&amp;extmode=day&amp;date=2010-08-05" title="" rel="nofollow" class="extcal_daylink" target="_self">5</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('06-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=4&amp;extmode=day&amp;date=2010-08-06" title="" rel="nofollow" class="extcal_daylink" target="_self">6</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('07-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=4&amp;extmode=day&amp;date=2010-08-07" title="" rel="nofollow" class="extcal_daylink" target="_self">7</a>
<!-- END linkable_row -->

		</td>

		</tr>

		<tr>

		<!-- <td class='extcal_weekcell' align='center'
				onmouseover="extcal_showOnBar('');return true;" 
				onmouseout="extcal_showOnBar('');return true;">
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=4&amp;extmode=week&amp;date=2010-08-14" target="_self"><img src="http://www.educa-al.com.ar/public_html/components/com_jcalpro/themes/default/images/icon-mini-week.gif" width="5" height="20" border="0" alt="" /></a>
			</td> -->

		<td height='15' class='extcal_sundaycell' align='center' valign='top' onmouseover="extcal_showOnBar('08-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=4&amp;extmode=day&amp;date=2010-08-08" title="" rel="nofollow" class="extcal_sundaylink" target="_self">8</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('09-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=4&amp;extmode=day&amp;date=2010-08-09" title="" rel="nofollow" class="extcal_daylink" target="_self">9</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('10-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=4&amp;extmode=day&amp;date=2010-08-10" title="" rel="nofollow" class="extcal_daylink" target="_self">10</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('11-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=4&amp;extmode=day&amp;date=2010-08-11" title="" rel="nofollow" class="extcal_daylink" target="_self">11</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('12-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=4&amp;extmode=day&amp;date=2010-08-12" title="" rel="nofollow" class="extcal_daylink" target="_self">12</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('13-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=4&amp;extmode=day&amp;date=2010-08-13" title="" rel="nofollow" class="extcal_daylink" target="_self">13</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('14-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=4&amp;extmode=day&amp;date=2010-08-14" title="" rel="nofollow" class="extcal_daylink" target="_self">14</a>
<!-- END linkable_row -->

		</td>

		</tr>

		<tr>

		<!-- <td class='extcal_weekcell' align='center'
				onmouseover="extcal_showOnBar('');return true;" 
				onmouseout="extcal_showOnBar('');return true;">
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=4&amp;extmode=week&amp;date=2010-08-21" target="_self"><img src="http://www.educa-al.com.ar/public_html/components/com_jcalpro/themes/default/images/icon-mini-week.gif" width="5" height="20" border="0" alt="" /></a>
			</td> -->

		<td height='15' class='extcal_sundaycell' align='center' valign='top' onmouseover="extcal_showOnBar('15-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=4&amp;extmode=day&amp;date=2010-08-15" title="" rel="nofollow" class="extcal_sundaylink" target="_self">15</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('16-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=4&amp;extmode=day&amp;date=2010-08-16" title="" rel="nofollow" class="extcal_daylink" target="_self">16</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('17-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=4&amp;extmode=day&amp;date=2010-08-17" title="" rel="nofollow" class="extcal_daylink" target="_self">17</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('18-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=4&amp;extmode=day&amp;date=2010-08-18" title="" rel="nofollow" class="extcal_daylink" target="_self">18</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_todaycell' align='center' valign='top' onmouseover="extcal_showOnBar('19-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=4&amp;extmode=day&amp;date=2010-08-19" title="" rel="nofollow" class="extcal_daylink" target="_self">19</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('20-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=4&amp;extmode=day&amp;date=2010-08-20" title="" rel="nofollow" class="extcal_daylink" target="_self">20</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('21-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=4&amp;extmode=day&amp;date=2010-08-21" title="" rel="nofollow" class="extcal_daylink" target="_self">21</a>
<!-- END linkable_row -->

		</td>

		</tr>

		<tr>

		<!-- <td class='extcal_weekcell' align='center'
				onmouseover="extcal_showOnBar('');return true;" 
				onmouseout="extcal_showOnBar('');return true;">
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=4&amp;extmode=week&amp;date=2010-08-28" target="_self"><img src="http://www.educa-al.com.ar/public_html/components/com_jcalpro/themes/default/images/icon-mini-week.gif" width="5" height="20" border="0" alt="" /></a>
			</td> -->

		<td height='15' class='extcal_sundaycell' align='center' valign='top' onmouseover="extcal_showOnBar('22-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=4&amp;extmode=day&amp;date=2010-08-22" title="" rel="nofollow" class="extcal_sundaylink" target="_self">22</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('23-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=4&amp;extmode=day&amp;date=2010-08-23" title="" rel="nofollow" class="extcal_daylink" target="_self">23</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('24-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=4&amp;extmode=day&amp;date=2010-08-24" title="" rel="nofollow" class="extcal_daylink" target="_self">24</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('25-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=4&amp;extmode=day&amp;date=2010-08-25" title="" rel="nofollow" class="extcal_daylink" target="_self">25</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('26-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=4&amp;extmode=day&amp;date=2010-08-26" title="" rel="nofollow" class="extcal_daylink" target="_self">26</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('27-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=4&amp;extmode=day&amp;date=2010-08-27" title="" rel="nofollow" class="extcal_daylink" target="_self">27</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('28-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=4&amp;extmode=day&amp;date=2010-08-28" title="" rel="nofollow" class="extcal_daylink" target="_self">28</a>
<!-- END linkable_row -->

		</td>

		</tr>

		<tr>

		<!-- <td class='extcal_weekcell' align='center'
				onmouseover="extcal_showOnBar('');return true;" 
				onmouseout="extcal_showOnBar('');return true;">
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=4&amp;extmode=week&amp;date=2010-09-04" target="_self"><img src="http://www.educa-al.com.ar/public_html/components/com_jcalpro/themes/default/images/icon-mini-week.gif" width="5" height="20" border="0" alt="" /></a>
			</td> -->

		<td height='15' class='extcal_sundaycell' align='center' valign='top' onmouseover="extcal_showOnBar('29-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=4&amp;extmode=day&amp;date=2010-08-29" title="" rel="nofollow" class="extcal_sundaylink" target="_self">29</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('30-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=4&amp;extmode=day&amp;date=2010-08-30" title="" rel="nofollow" class="extcal_daylink" target="_self">30</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('31-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=4&amp;extmode=day&amp;date=2010-08-31" title="" rel="nofollow" class="extcal_daylink" target="_self">31</a>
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
 <a href="http://www.educa-al.com.ar/" target="_blank" title="CSS Validity" style="text-decoration: none;">
		<img src="http://www.educa-al.com.ar/public_html/templates/encuentro/images/logo_footer.png" border="none" alt="CSS Validity" />
		</a>
		<!--a href="http://validator.w3.org/check/referer" target="_blank" title="XHTML Validity" style="text-decoration: none;">
		<img src="http://www.educa-al.com.ar/public_html/templates/encuentro/images/but-xhtml10.gif" border="none" alt="XHTML Validity" />
		</a-->
     	</div>

	<div class="copyright">
		
        
	</div>

	<div class="ja-cert">
		
           <!--a href="http://www.educa-al.com.ar" target="_blank" title="CSS Validity" style="text-decoration: none;">
		<img src="http://www.educa-al.com.ar/public_html/templates/encuentro/images/logo_footer.png" border="none" alt="CSS Validity" />
		</a>
		<a href="http://validator.w3.org/check/referer" target="_blank" title="XHTML Validity" style="text-decoration: none;">
		<img src="http://www.educa-al.com.ar/public_html/templates/encuentro/images/but-xhtml10.gif" border="none" alt="XHTML Validity" />
		</a-->
	</div>

	<br />
</div>
</div>
<!-- END: FOOTER -->

</div>



</body>

</html>
