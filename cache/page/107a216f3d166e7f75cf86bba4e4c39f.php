<?php die("Access Denied"); ?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="es-es" lang="es-es">

<head>
  <meta http-equiv="content-type" content="text/html; charset=utf-8" />
  <meta name="robots" content="index, follow" />
  <meta name="keywords" content="joomla, Joomla" />
  <meta name="title" content="Jorge Guillermo Odriozzola " />
  <meta name="author" content="Administrator" />
  <meta name="description" content="Punto de encuentro de los Docentes Universitarios de Comercialización y cátedras afines de Argentina y América Latina." />
  <meta name="generator" content="Joomla! 1.5 - Open Source Content Management" />
  <title>Jorge Guillermo Odriozzola </title>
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

<body id="bd" class="fs3 Moz" >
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

	  	  <div class="ja-box" style="width: ;">
			
	  </div>
	  
	  	  <div class="ja-box" style="width: ;">
			
	  </div>
	  
	  	<!--ESTE ES EL MENU PRINCIPAL BORRADO-->  <!--div class="ja-box" style="width: ;">
					<div class="moduletable_menu">
					<h3>Menú principal</h3>
					<table width="100%" border="0" cellpadding="0" cellspacing="1"><tr><td nowrap="nowrap"><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=60&amp;Itemid=64" class="mainlevel" >INICIO</a><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=1&amp;Itemid=3" class="mainlevel" >¿QUE ES EDUCA-AL?</a><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=2&amp;Itemid=2" class="mainlevel" >¿COMO SER MIEMBRO?</a><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=4&amp;Itemid=8" class="mainlevel" >ENCUENTROS REALIZADOS</a><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=3&amp;Itemid=5" class="mainlevel" >PRESIDENTES</a><a href="/public_html/www.educa-al.com.ar" class="mainlevel" >PROXIMO ENCUENTRO</a><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=5&amp;Itemid=4" class="mainlevel" >PROFESORES PARTICIPANTES</a><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=6&amp;Itemid=6" class="mainlevel" >TRABAJOS PRESENTADOS</a><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=7&amp;Itemid=7" class="mainlevel" >NOVEDADES BIBLIOGRAFICAS</a><a href="/public_html/index.php?option=com_contact&amp;view=contact&amp;id=1&amp;Itemid=13" class="mainlevel" >CONTACTENOS</a><a href="/public_html/index.php?option=com_morfeoshow&amp;task=view&amp;gallery=1&amp;Itemid=66" class="mainlevel" >GALERIA DE FOTOS EDUCA-AL</a><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=25&amp;Itemid=28" class="mainlevel" >Aguirre, María Florencia</a><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=26&amp;Itemid=29" class="mainlevel" >Amigo, Adriana</a><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=27&amp;Itemid=30" class="mainlevel" >Burone, Raúl Oscar Agustín</a><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=28&amp;Itemid=31" class="mainlevel" >Castro, Jorge Rubén</a><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=59&amp;Itemid=32" class="mainlevel" >Chaux Grajales, Victor A.</a><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=57&amp;Itemid=34" class="mainlevel" >Chueque, María Graciela</a><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=29&amp;Itemid=36" class="mainlevel" >Conci, María Cecilia</a><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=30&amp;Itemid=37" class="mainlevel" >Cormick, Ana María</a><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=56&amp;Itemid=38" class="mainlevel" >De Maio, Tomás</a><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=58&amp;Itemid=33" class="mainlevel" >Chemes, José María</a><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=55&amp;Itemid=40" class="mainlevel" >Dietert, Alicia</a><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=54&amp;Itemid=39" class="mainlevel" >Di Lorio, Nuncia</a><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=53&amp;Itemid=41" class="mainlevel" >Dorado Illera, Felipe</a><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=51&amp;Itemid=42" class="mainlevel" >Fernandez de la Reguera, Pedro</a><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=50&amp;Itemid=43" class="mainlevel" >Fernández Robin, Cristóbal</a><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=47&amp;Itemid=45" class="mainlevel" >Gomez de Costa, Liliana Julia</a><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=49&amp;Itemid=44" class="mainlevel" >Garrido, Norma B.</a><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=46&amp;Itemid=46" class="mainlevel" >González, Juan Carlos</a><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=48&amp;Itemid=47" class="mainlevel" >Kosiak De Gesualdo, Graciela</a><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=45&amp;Itemid=48" class="mainlevel" >Lasarte, Guzmán</a><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=44&amp;Itemid=49" class="mainlevel" >Litterio, Arnaldo Mario</a><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=31&amp;Itemid=50" class="mainlevel" >Martínez, Ester</a><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=32&amp;Itemid=51" class="mainlevel" >Nicolás, Mariela</a><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=33&amp;Itemid=52" class="mainlevel" >Ocampo, Susana Elena Del Valle</a><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=34&amp;Itemid=53" class="mainlevel" >Odriozola, Jorge Guillermo</a><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=35&amp;Itemid=54" class="mainlevel" >Pérez Romero, Luis Alfonso</a><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=36&amp;Itemid=55" class="mainlevel" >Sáez, María Angélica</a><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=37&amp;Itemid=56" class="mainlevel" >Sánchez de Dusso, Francisca</a><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=38&amp;Itemid=57" class="mainlevel" >Sánchez Rossi, María Rosa</a><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=39&amp;Itemid=58" class="mainlevel" >Scarone Delgado, Carlos A.</a><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=40&amp;Itemid=59" class="mainlevel" >Sniechowski, Virginia</a><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=41&amp;Itemid=60" class="mainlevel" >Tamborenea, María Eugenia</a><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=42&amp;Itemid=61" class="mainlevel" >Trifaró, Nora B.</a><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=43&amp;Itemid=62" class="mainlevel" >Verhaeghe, Edgardo Carlos</a><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=21&amp;Itemid=25" class="mainlevel" id="active_menu">Jorge Guillermo Odriozzola</a><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=22&amp;Itemid=26" class="mainlevel" >Juan Rubén Castro</a><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=24&amp;Itemid=22" class="mainlevel" >Adriana Amigo Ariozzi</a><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=20&amp;Itemid=24" class="mainlevel" >María Angélica Sáez</a><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=19&amp;Itemid=23" class="mainlevel" >Francisca Sanchez de Dusso</a><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=18&amp;Itemid=21" class="mainlevel" >Edgardo Carlos Verhaeghe</a><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=23&amp;Itemid=27" class="mainlevel" >Raúl Oscar Agustín Burone</a><a href="https://www.educa-al.com.ar/public_html/index.php?option=com_content&amp;view=article&amp;id=12&amp;Itemid=15" class="mainlevel" >2001</a><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=13&amp;Itemid=16" class="mainlevel" >2002</a><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=14&amp;Itemid=17" class="mainlevel" >2003</a><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=15&amp;Itemid=18" class="mainlevel" >2004</a><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=16&amp;Itemid=19" class="mainlevel" >2005</a><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=17&amp;Itemid=20" class="mainlevel" >2006</a><a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=61&amp;Itemid=65" class="mainlevel" >2007</a></td></tr></table>		</div>
	
	  </div-->
	  
	  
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
	
			<ul class="ja-usertools-font">
	      <li><img style="cursor: pointer;" title="Aumentar fuente" src="http://www.educa-al.com.ar/public_html/templates/ja_purity/images/user-increase.png" alt="Aumentar fuente" id="ja-tool-increase" onclick="switchFontSize('ja_purity_ja_font','inc'); return false;" /></li>
		  <li><img style="cursor: pointer;" title="Fuente predeterminada" src="http://www.educa-al.com.ar/public_html/templates/ja_purity/images/user-reset.png" alt="Fuente predeterminada" id="ja-tool-reset" onclick="switchFontSize('ja_purity_ja_font',3); return false;" /></li>
		  <li><img style="cursor: pointer;" title="Disminuir fuente" src="http://www.educa-al.com.ar/public_html/templates/ja_purity/images/user-decrease.png" alt="Disminuir fuente" id="ja-tool-decrease" onclick="switchFontSize('ja_purity_ja_font','dec'); return false;" /></li>
		</ul>
		<script type="text/javascript">var CurrentFontSize=parseInt('3');</script>
		
	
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
			Jorge Guillermo Odriozzola 	</h2>




<div class="article-content">
<table border="0" cellspacing="0" cellpadding="00" width="95%">   <tbody><tr>     <td width="78%"><p><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><strong>LUGAR Y FECHA DE NACIMIENTO: </strong>Capital Federal. 20 de Junio de 1952.  </font></p>     <p><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><strong>TELÉFONOS:</strong> (54) 3783 - 424467.  </font></p>     <p><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><strong>E MAIL: </strong>
 <script language='JavaScript' type='text/javascript'>
 <!--
 var prefix = '&#109;a' + 'i&#108;' + '&#116;o';
 var path = 'hr' + 'ef' + '=';
 var addy28791 = 'g&#111;dr&#105;&#111;z&#111;l&#97;' + '&#64;';
 addy28791 = addy28791 + '&#101;c&#111;' + '&#46;' + '&#117;nn&#101;' + '&#46;' + '&#101;d&#117;' + '&#46;' + '&#97;r';
 document.write( '<a ' + path + '\'' + prefix + ':' + addy28791 + '\'>' );
 document.write( addy28791 );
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
 </script> 
 <script language='JavaScript' type='text/javascript'>
 <!--
 var prefix = '&#109;a' + 'i&#108;' + '&#116;o';
 var path = 'hr' + 'ef' + '=';
 var addy39809 = 'g&#117;&#105;ll&#111;dr&#105;&#111;z&#111;l&#97;' + '&#64;';
 addy39809 = addy39809 + 'g&#105;g&#97;r&#101;d' + '&#46;' + 'c&#111;m';
 document.write( '<a ' + path + '\'' + prefix + ':' + addy39809 + '\'>' );
 document.write( addy39809 );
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
 </script> </font></p>     <p>&nbsp;</p>    <p><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><strong>TÍTULOS PROFESIONALES:   </strong></font></p>    </td>     <td width="22%" valign="top"><img src="/public_html/../EDUCAL/imagenes/odriozola.jpg" border="0" width="175" height="216" /></td>   </tr>   <tr>     <td colspan="2"><p><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><strong>TITULO UNIVERSITARIO: </strong><br />       CONTADOR PUBLICO expedido por  la Facultad de Ciencias Económicas de la Universidad Nacional  del Nordeste - 1974. </font></p>     <p><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><strong>TÍTULOS DE POSGRADO</strong>: <br />       LICENCIADO EN  ADMINISTRACIÓN expedido por la Facultad de Ciencias Económicas de  la Universidad Nacional del Nordeste - 1975. <br />     </font><font face="Verdana, Arial, Helvetica, sans-serif" size="2">ESPECIALISTA EN GESTIÓN COMERCIAL Y MARKETING – Universidad Politécnica de Madrid <br />     CENTRO DE ESTUDIOS DE POSTGRADO DE ADMINISTRACIÓN DE EMPRESAS - CEPADE - 2000. <br />     MASTER EN DIRECCIÓN DE MARKETING – Universidad Politécnica de Madrid.      CENTRO DE ESTUDIOS DE POSTGRADO DE ADMINISTRACIÓN DE EMPRESAS - CEPADE - 2004. </font></p>          <font size="2"><strong><font face="Verdana, Arial, Helvetica, sans-serif">IV.- ANTECEDENTES DOCENTES. </font></strong> <font face="Verdana, Arial, Helvetica, sans-serif">Profesor Titular de COMERCIALIZACION. Facultad de Ciencias Económicas, U.N.N.E. Desde 1988  Profesor Titular de INVESTIGACIÓN  DE MERCADOS, Facultad de Ciencias Económicas, U.N.N.E. Desde 1976.  Profesor  Titular de MARKETING I y II – Instituto Superior de Tecnologías - Fundación de la Universidad Nacional del Nordeste – Goya (Corrientes). Año 1999 a 2003.  Profesor Titular c átedra de INVESTIGACIÓN DE MERCADOS – Maestría en Administración de Negocios – Universidad Tecnológica Nacional – Facultad Regional Resistencia. 2003.  Profesor Titular cátedra de MARKETING GENERAL – Maestría en Gestión Empresarial - Facultad de Ciencias Económicas - U.N.N.E.- Año 2004.  Profesor Titular cátedra de COMERCIALIZACIÓN ESTRATÉGICA – Maestría en Administración de Negocios – Universidad Tecnológica Nacional – Facultad Regional Resistencia. Año 2004.  Cátedra de INVESTIGACIÓN DE MERCADOS Y DESARROLLO DE NUEVOS PRODUCTOS Y SERVICIOS – Maestría en Administración de Negocios – Universidad Tecnológica Nacional – Facultad Regional Resistencia. Año 2005.   V.- ANTECEDENTES PROFESIONALES.-  Jefe de Departamento de Evaluación de Proyectos -  Dirección de Industria. Secretaria de Estado de Industria  y Comercio. Ministerio de Industria y Comercio de  la Provincia de Corrientes. Desde julio 1974 a octubre 1979.  Presidente  de la Comisión Asesora  de  Promoción Industrial. Ministerio de Industria y Comercio de la Provincia de Corrientes. Desde enero a diciembre de 1975.  Coordinador de la Comisión de  Investigación  de Mercados de los Proyectos Prioritarios: soja y lavadero  de lana, de la Provincia de Corrientes. Año 1976.  Formulador del anteproyecto del Parque  Industrial en Puerto Tirol. Provincia del Chaco. Año 1979.  Evaluador  económico financiero del  Estudio  de determinación  del Área Industrial  de Presidencia Roque Sáenz Peña y su área de influencia. Ministerio de Economía. Provincia del Chaco. Año 1980.  Asesor de la Subsecretaria de Industria y  Comercio. Ministerio de Economía. Provincia del Chaco. Años 1981 a junio 1982.  Gerente de Administración y Finanzas de la Compañía Azucarera  Las Palmas S.A.I.C.A. (Chaco). Mayo 1982 a setiembre 1983.  Asesor  Técnico de la  Administración  de  Obras Sanitarias  Corrientes.  Provincia  de Corrientes.  Noviembre 1983 a noviembre 1984.  Analista  Senior de Proyectos de  Inversión  de COFIRENE  Banco  de Inversión S.A. Noviembre 1984 a octubre de 1990.  Subgerente Departamental de Negocios de  COFIRENE Banco de Inversión S.A. Noviembre 1990 a diciembre de 1991.  Gerente  Departamental de Créditos  de  COFIRENE Banco de Inversión S.A. Enero a diciembre de 1992.  Secretario General Administrativo de la Universidad  Nacional  del Nordeste. Diciembre 1992  a junio 1994.  Secretario Técnico del Consejo  Profesional  de Ciencias  Económicas  de la Provincia de Corrientes. Sede Central. Marzo 1986 a abril 1988.  Formulador y Analista de proyectos de  inversión, estudios  de factibilidad, de rentabilidad y sensibilidad, de ingresos y costos industriales, planeamiento financiero, análisis de mercado y comercialización. Desde 1976.  Consultor Senior de la Secretaria de  Agricultura y  Ganadería  de la Nación - Programa BID-PROSAP-MAGIC - Provincia de Corrientes. Año 1.994/5  Estudio de mercado socioeconómico y demográfico para la localidad de Asunción y Area Metropolitana. PRODESA S.A. - Asunción - Paraguay - Diciembre 1994.  Formulación, conducción y análisis de resultados del grupo focal para 12 personas sobre juegos de azar - PRODESA S.A - Asunción - Paraguay – Año 1995.  Desarrollo de estrategia comercial para el Mercosur del Hotel Guaraní - Empresa Hotelera Paraguaya S.R.L. - Asunción - Paraguay – Marzo a Agosto 1995.  Estudio de mercado Cementerios Parque para Asunción y Area Metropolitana - INAR S.A. Asunción - Paraguay - Años 1994/95.  Formulación y dimensionamiento de demanda esperada para Cementerio Parque en la localidad de Lambaré - Paraguay - PEGASUS S.A. - Marzo a julio 1996.  Director Comercial PEGASUS S.A. - Asunción - Paraguay - Mayo 1997 a abril 2003.  Coordinador de la Tecnicatura en Administración y Marketing para PyMEs Fundación de la Universidad Nacional del Nordeste – FUNDUNE Goya (Corrientes). Marzo 1999 a diciembre 2001.  Coordinador de la Tecnicatura en Gestión Empresarial. Fundación de la Universidad Nacional del Nordeste – FUNDUNE Goya (Corrientes). Desde marzo 2002.  Consultor Senior - Programa BID-PROSAP-EPDA - Provincia del Chaco. Desarrollo Comercial y Estrategias de Marketing para la Producción Porcina de la Provincia del Chaco. Año 2005 <strong>VI.- TRABAJOS PROFESIONALES MAS IMPORTANTES – últimos 10 años - </strong> PROGRAMA  DE  REFORMA DEL ESTADO  -  SECRETARIA  DE HACIENDA  DE LA NACION: SISTEMATIZACION  ADMINISTRATIVA  - Primera  etapa  Diagnóstico y propuestas de programas estratégicos  - Universidad Nacional  del  Nordeste.- Año 1994. CENTRO PROVINCIAL DE PROMOCION DE INVERSIONES - Programa BID-PROSAP para la formulación de un Centro Provincial de Promoción de  Inversiones - Provincia de Corrientes. Año 1.994.  SEGMENTACIÓN DE MERCADO PARA EL GRAN ASUNCIÓN Y PRONOSTICO DEMANDA – 1998/9 y 2000 – Compañía General de Servicios S.A. Asunción – Paraguay.  DETERMINACIÓN DEL NIVEL SOCIOECONOMICO DE LAS CLASES SOCIALES EN LA CIUDAD DE GOYA (Corrientes) – Universidad Nacional del Nordeste – Cámara de Empresarios y Sociedad Rural de Goya. Setiembre 2000.  SEGMENTACIÓN EN EL GRAN ASUNCIÓN Y CLASES SOCIALES de la Dirección General de Estadísticas, Encuestas y Censo – Paraíso S.A. – Asunción – Paraguay. 2002.  CREDIBILIDAD DE LAS INSTITUCIONES EN LAS CIUDADES DEL GRAN RESISTENCIA Y DE LA CIUDAD DE CORRIENTES - Encuesta telefónica – Facultad de Ciencias Económicas – Noviembre 2002.  OPINIÓN SOBRE EL TRANSPORTE PÚBLICO EN LAS CIUDADES DE RESISTENCIA Y CORRIENTES – Encuesta personal a pasajeros – Facultad de Ciencias Económicas – Octubre 2003.  ENCUESTA DE ACTIVIDAD Y OPINIÓN EN EL COMERCIO MINORISTA DE LA CIUDAD DE CORRIENTES – Proyecto de Transferencia UNNE – APICC – 2004.  DETERMINACIÓN DEL NIVEL SOCIOECONÓMICO DEL GRAN RESISTENCIA 2004 – Facultad de Ciencias Económicas – Gobierno del Chaco – Unión Industrial del Chaco – Cámara de Comercio de Resistencia – 2004.  DETERMINACIÓN DEL NIVEL SOCIOECONÓMICO DE LA CIUDAD DE CORRIENTES 2005 - Facultad de Ciencias Económicas – U.V.T-UNNE – APICC – 2005.  DESARROLLO COMERCIAL Y ESTRATEGIAS DE MARKETING PARA LA PRODUCCIÓN PORCINA EN LA PROVINCIA DEL CHACO – Convenio Facultad de Ciencias Económicas – Ministerio de la Producción del Chaco – INTA E.E.A. Las Breñas – EPDA – Proyecto BIRF 4150 – 2005/6.   VII.- TRABAJOS PROFESIONALES INTERDISCIPLINARIOS - últimos 15 años -   CENTRO REGIONAL DE LA MADERA  Estudio  preliminar para la instalación de un centro de formación, capacitación y  servicios para el sector maderero del  parque chaqueño. Provincias  del N.E.A. para la Cooperación  Italiana.  Año 1987.  PROGRAMA DE MANEJO AGRO-FORESTAL EN LAS  ESTACIONES FORESTALES DE GENERAL OBLIGADO Y PRESIDENCIA DE LA PLAZA. Modelo de  manejo a perpetuidad del recurso  forestal  en forma integral  y tareas de enriquecimiento  con especies nativas y exóticas. – IFONA – COFIRENE BANCO DE INVERSIÓN - Año 1988.  PROYECTO DEMOSTRATIVO DE ENERGIAS RENOVABLES PARA LA INDUSTRIA DE LA MADERA EN LAS PROVINCIAS DEL  CHACO,  CORRIENTES, FORMOSA, MISIONES, SANTA FE Y ENTRE RIOS  Documento de gestión para la instalación de gasógenos. Documento para la Cooperación Italiana. Año 1989.  PROGRAMA DE CALIDAD, MEJORAMIENTO Y DESARROLLO  DEL SECTOR FORESTAL-INDUSTRIAL  DE LA PROVINCIA  DE  FORMOSA. Propuesta  para la reconversión del sector forestal  en la Provincia de Formosa. Documento de trabajo - Provincia  de Formosa. Año 1990. FONDO REGIONAL PARA EL DESARROLLO FORESTAL  DE  LAS PYMES DEL NORDESTE ARGENTINO  Versión preliminar para F.A.O. AÑO 1990.  SISTEMA INTEGRADO DE CONTROL DE PRODUCTOS DE CONSUMO HUMANO Análisis de prefactibilidad de un sistema integrado  en módulos de control para alimentos de consumo  humano para  la Municipalidad de la Ciudad de  Corrientes.-  Año 1993.  SISTEMA  INTEGRADO ADMINISTRATIVO PARA  EMISION  DE INFORMACION  - C.I.A Vinculación de subsistemas de  expedientes, patrimonio, contabilidad presupuestaria, tesorería y contabilidad general para la Universidad  Nacional  del Nordeste.- Año 1993.  PROGRAMA DE REFORMA DEL ESTADO: SISTEMA  INTEGRADO DE INFORMACION FINANCIERA PARA UNIVERSIDADES - S.I.I.F.U. Integración de sistemas de la Ley de Administración Financiera:  Tesorería,  Compras,  Contabilidad, Presupuesto  y Recursos Humanos.- Marzo 1994.   VIII.- OTRAS ACTIVIDADES PROFESIONALES Y ACADÉMICAS  Pro-tesorero del Consejo Profesional de Ciencias Económicas de la Provincia de Corrientes. Desde abril 1984.  Tesorero del Consejo Profesional de Ciencias  Económicas de la Provincia de Corrientes. Años 1986/87. Pro-secretario del Consejo Profesional de  Ciencias Económicas de la Provincia de Corrientes. Año 1987.  Secretario  del Consejo  Profesional  de  Ciencias Económicas de la Provincia de Corrientes. Años1989/90.  Miembro Titular Asociación Argentina de Marketing – AAM – Desde 1998.  Miembro Titular INSTITUTO DE CIENCIAS DE LA ADMINISTRACIÓN DE NEGOCIOS – Facultad de Ciencias Económicas – UNNE – 2003.  Miembro Titular GRUPO DE INVESTIGACIÓN EN ADMINISTRACIÓN DE NEGOCIOS – GIAN – Universidad Tecnológica Nacional – Regional Resistencia- 2004. Consejero Titular 2004-2008 – Facultad de Ciencias Económicas – UNNE. <strong>IX.- PRODUCCIÓN EN DOCENCIA   </strong>Innovaciones pedagógicas y material didáctico sistematizado::  Cátedra de <strong>COMERCIALIZACIÓN </strong>: “Simulador de marketing MSM 03” En Gabinete de Computación de la Facultad de Ciencias Económicas Ciclos académicos anuales desde el año 2001.  Taller de Simulador de Marketing para empresarios y profesionales – 1as Jornadas de Administración del NEA - 2004 <strong>COMERCIALIZACIÓN - </strong>Guía y transparencias de cátedra (guías de trabajos, reseñas y recopilación de resultados de investigaciones regionales, informes de la Asociación Argentina de Marketing, transparencias de temas dictados) – Facultad de Ciencias Económicas - Universidad Nacional del Nordeste - utilización anual - Año 2002/3/4/5. <strong>MARKETING PARA EMPRENDEDORES - </strong>Guía de ejercicios y transparencias (guías de trabajos, reseñas y resultados de investigaciones regionales, análisis FODA y logística) – Convenio: Universidad Nacional del Nordeste – Municipalidad de San Martín (Chaco). <strong>INVESTIGACIÓN DE MERCADOS – </strong>Guía de trabajos prácticos y transparencias de cátedra – Facultad de Ciencias Económicas - Universidad Nacional del Nordeste - utilización anual – Desde año 1990. <strong>COMERCIALIZACIÓN - </strong>Guía de trabajos y casos 2006 – Facultad de Ciencias Económicas - Universidad Nacional del Nordeste - utilización anual. <strong>INVESTIGACIÓN DE MERCADOS Y DESARROLLO DE PRODUCTOS Y SERVICIOS - </strong>Trabajos y casos – Maestría en Administración de Negocios – UTN-Regional Resistencia – Desde año 2003. <strong>COMERCIALIZACIÓN ESTRATÉGICA – </strong>Trabajos y casos – Maestría en Administración de Negocios – UTN-Regional Resistencia – Desde año 2004. <strong>  MARKETING GENERAL - </strong>Trabajos y casos – Maestría en Gestión Empresarial - Facultad de Ciencias Económicas - Universidad Nacional del Nordeste – Desde 2004. <strong>  </strong> <strong>X- INTEGRANTE DE JURADOS Y ACTIVIDADES DE EVALUACIÓN   </strong>Jurado Titular de materias del área de Administración: Comercialización, Administración Estratégica, Gestión de Empresas, Organización de Empresas, Principios de Administración, Sociología de las Organizaciones, Dirección Comercial para cargos de profesor Titular y Adjunto en la Universidad Nacional del Nordeste, en la Universidad de la Cuenca del Plata y en la Universidad Tecnológica Nacional-Regional Resistencia, Regional Concepción del Uruguay.  Integrante de Tesis de grado en las áreas de Comercialización e Investigación de mercados - Facultad de Ciencias Económicas - Universidad Nacional del Nordeste – Desde 2004.  Director de Tesis de maestrandos de la UTN-Regional Resistencia. Desde 2004.  Director de becas de prestación de servicios - Facultad de Ciencias Económicas - Universidad Nacional del Nordeste – Desde 2004. <strong>XI- INVESTIGACIÓN CIENTÍFICA O DESARROLLO TECNOLÓGICO </strong> <strong>Director de proyecto: </strong> <strong>SISTEMATIZACIÓN  ADMINISTRATIVA - </strong>  PROGRAMA  DE  REFORMA DEL ESTADO  -  SECRETARIA  DE HACIENDA  DE LA NACIÓN - Primera  etapa  Diagnóstico y propuestas de programas estratégicos  - Universidad Nacional  del  Nordeste - Año 1994. <strong>CENTRO PROVINCIAL DE PROMOCIÓN DE INVERSIONES </strong> - Programa BID - PROSAP para la formulación de un Centro Provincial de Promoción de  Inversiones - Provincia de Corrientes. Año 1.994. <strong>SEGMENTACIÓN DE MERCADO PARA EL GRAN ASUNCIÓN Y PRONOSTICO DEMANDA </strong> – 1998/9 y 2000 – Compañía General de Servicios S.A. Asunción – Paraguay. <strong>ANÁLISIS SICOGRÁFICO Y COMPORTAMIENTOS DE COMPRA Y DETERMINACIÓN DEL NIVEL SOCIOECONÓMICO DE LAS CLASES SOCIALES EN LA CIUDAD DE GOYA </strong> (Corrientes) - Co-financiantes: Universidad Nacional del Nordeste - Cámara de Empresarios y Sociedad Rural de Goya - Aprobación UNNE: Resolución N° 1637/00 - Octubre 1999/Diciembre 2000 –  <strong>CREDIBILIDAD DE LAS INSTITUCIONES en GOYA (Corrientes) </strong> – Encuesta telefónica - Instituto Superior de Tecnologías y Universidad Nacional del Nordeste – 2001. <strong>SEGMENTACIÓN EN EL GRAN ASUNCIÓN Y CLASES SOCIALES </strong> de la Dirección General de Estadísticas, Encuestas y Censo – Paraíso S.A. – Asunción – Paraguay - 2002. <strong>CREDIBILIDAD DE LAS INSTITUCIONES EN LAS CIUDADES DEL GRAN RESISTENCIA Y DE LA CIUDAD DE CORRIENTES </strong> - Encuesta telefónica – Facultad de Ciencias Económicas – 2002. <strong>OPINIÓN SOBRE EL TRANSPORTE PÚBLICO EN LAS CIUDADES DE RESISTENCIA Y CORRIENTES </strong> – Encuesta personal a pasajeros – Facultad de Ciencias Económicas – 2003. <strong>ENCUESTA DE OPINIÓN SOBRE CREDIBILIDAD DE LAS INSTITUCIONES EN LAS CIUDADES DEL GRAN RESISTENCIA </strong> - Proyecto de Investigación aprobado por Resolución U. T .N. - Facultad Regional Resistencia N° 495/03 – 2003. <strong>ENCUESTA DE ACTIVIDAD Y OPINIÓN EN EL COMERCIO MINORISTA DE LA CIUDAD DE CORRIENTES </strong> – Proyecto de Transferencia UNNE – APICC – 2004. <strong>DETERMINACIÓN DEL NIVEL SOCIOECONÓMICO DEL GRAN RESISTENCIA 2004 - Resistencia – Barranqueras – Fontana – Vilelas - Algunos comportamientos sectoriales </strong>– Facultad de Ciencias Económicas – Gobierno del Chaco - CFI - Cámara de Comercio de Resistencia – Unión Industrial del Chaco - Resolución FCE 12070/04 – Febrero 2004/Marzo 2005. PROGRAMA ACREDITADO PI 56/04. <strong>DETERMINACIÓN DEL NIVEL SOCIOECONÓMICO DE LA CIUDAD DE CORRIENTES 2005 - Algunos comportamientos sectoriales </strong>– Facultad de Ciencias Económicas – Resolución FCE 6563/05. Marzo 2005/Abril 2006 PROGRAMA ACREDITADO PI 015/05 – Res CS 525/05. <strong>PROGRAMA AUTOEVALUACIÓN UNNE 2005 – </strong>Integrante del Equipo Técnico Profesional – Proceso de Autoevaluación de la Universidad Nacional del Nordeste – Res 4480/05 – Octubre 2005/abril 2006. <strong>DETERMINACIÓN DEL NIVEL SOCIOECONÓMICO DE LA CIUDAD DE FORMOSA 2006 - Algunos comportamientos sectoriales </strong>– Red VITEC – UNIVERSIDAD NACIONAL DE FORMOSA – UNIVERSIDAD NACIONAL DEL NORDESTE – Transferencia Tecnológica - Abril 2006/Marzo 2008 PROGRAMA ACREDITADO PI 07/06. <strong>GEORREFERENCIACIÓN DE LOS NIVELES SOCIOECONÓMICOS DEL GRAN RESISTENCIA Y LA CIUDAD DE CORRIENTES </strong>– Facultad de Ciencias Económicas y Facultad de Humanidades – UNNE - CONICET - Enero 2007/Diciembre 2008 PROGRAMA ACREDITADO PI 09/07. <strong>Co-director de proyecto: </strong> <strong>LA COMUNICACIÓN Y LA INFORMACIÓN COMO HERRAMIENTAS PARA EL DESARROLLO DEL SECTOR DE PEQUEÑOS PRODUCTORES AGROPECUARIOS </strong> – PROGRAMA LA UNIVERSIDAD EN EL MEDIO -Facultad de Cs. Exactas, Naturales y Agrimensura y Facultad de Ciencias Económicas - U.N.N.E - Res. Nº 328/03 - junio 2003 - julio 2004. <strong>  Integrante de grupo interdisciplinario de investigación:   CENTRO REGIONAL DE LA MADERA </strong>- Estudio  preliminar para la instalación de un centro de formación, capacitación y  servicios para el sector maderero del  parque chaqueño. Provincias  del  N.E.A. para la Cooperación  Italiana.  Año 1987. <strong>PROGRAMA DE MANEJO AGRO-FORESTAL EN LAS  ESTACIONES FORESTALES DE GENERAL OBLIGADO Y PRESIDENCIA DE LA PLAZA - </strong> Modelo de  manejo a perpetuidad del  recurso  forestal  en forma integral  y tareas de enriquecimiento  con especies nativas y exóticas. Año 1988. <strong>PROYECTO DEMOSTRATIVO DE ENERGÍAS RENOVABLES PARA LA INDUSTRIA DE LA MADERA EN LAS PROVINCIAS DEL  CHACO, CORRIENTES, FORMOSA, MISIONES, SANTA FE Y ENTRE RÍOS </strong>Documento de gestión para la instalación de gasógenos. Documento para la Cooperación Italiana. Año 1989. <strong>PROGRAMA DE CALIDAD, MEJORAMIENTO Y DESARROLLO  DEL SECTOR FORESTAL-INDUSTRIAL  DE LA PROVINCIA  DE  FORMOSA </strong>. Propuesta  para la reconversión del sector forestal  en la Provincia de Formosa. Documento de trabajo - Provincia  de Formosa. Año 1990. <strong>FONDO REGIONAL PARA EL DESARROLLO FORESTAL  DE  LAS PyMES DEL NORDESTE ARGENTINO </strong>  - Versión preliminar para F.A.O. AÑO 1990. <strong>SISTEMA INTEGRADO DE CONTROL DE PRODUCTOS DE CONSUMO HUMANO </strong> - Análisis de prefactibilidad de un sistema integrado  en módulos de control para alimentos de consumo  humano para  la Municipalidad de la Ciudad de  Corrientes.-  Año 1993. <strong>SISTEMA  INTEGRADO ADMINISTRATIVO PARA  EMISIÓN  DE INFORMACIÓN </strong>  - Vinculación de subsistemas de  expedientes, patrimonio, contabilidad presupuestaria, tesorería y contabilidad general para la Universidad Nacional  del Nordeste.- Año 1993. <strong>PROGRAMA DE REFORMA DEL ESTADO: SISTEMA  INTEGRADO DE INFORMACIÓN FINANCIERA PARA UNIVERSIDADES </strong> - S.I.I.F.U. Integración de sistemas de la Ley de Administración Financiera:  Tesorería, Compras,  Contabilidad, Presupuesto  y Recursos Humanos.- Marzo 1994. <strong>  FORMULACIÓN Y ANÁLISIS DE RESULTADOS DEL GRUPO FOCAL </strong> - 12 personas sobre juegos de azar - PRODESA S.A - Asunción - Paraguay – Año 1995. <strong>ADAPTACIÓN DE TECNOLOGÍAS PARA LA PREPARACIÓN DE VEGETALES FRESCOS CORTADOS – </strong>Consultor del Estudio de mercado para las ciudades de Corrientes y Resistencia – Res. FACENA Nº 2886/05 - Proyecto PFIP 2004. <strong>PROGRAMA AUTOEVALUACIÓN UNNE 2005 – </strong>Integrante del Equipo Técnico Profesional – Proceso de Autoevaluación de la Universidad Nacional del Nordeste – Res 4480/05 – Octubre 2005/abril 2006. <strong>XII- PRODUCCIÓN EN INVESTIGACIÓN CIENTÍFICA Y/O ARTÍSTICA   Publicaciones sin referato: </strong> <strong>ANÁLISIS SICOGRÁFICO Y COMPORTAMIENTOS DE COMPRA Y DETERMINACIÓN DEL NIVEL SOCIOECONÓMICO DE LAS CLASES SOCIALES EN LA CIUDAD DE GOYA (Corrientes) </strong> - Universidad Nacional del Nordeste - Cámara de Empresarios y Sociedad Rural de Goya. Setiembre 2000 - Aprobación UNNE: Resolución N° 1637/00 <strong>CREDIBILIDAD DE LAS INSTITUCIONES en GOYA (Corrientes) </strong> - Encuesta telefónica - Instituto Superior de Tecnologías - Fundación de la Universidad Nacional del Nordeste - Octubre 2001. <strong>  ENCUESTA DE OPINIÓN SOBRE EL TRANSPORTE PÚBLICO EN RESISTENCIA - </strong>Revista de la facultad de ciencias económicas - Año 2 - Nº 2 - Autor - Ed. Impresiones UNNE - julio 2004 - pag 147 a 178. <strong>CONSUMO EN RESISTENCIA - </strong>Diario Norte – Suplemento Económico pag. 6, 7 Y 8 – 21.12.2004. <strong>MARKETING: COMO DAR EN EL BLANCO EN GRAN RESISTENCIA: </strong>Diario Norte – Suplemento Económico pag. 8 – 01.03.2005. <strong>INFORMACIÓN: CLAVE DEL ÉXITO EN EL MERCADO: </strong>Diario Norte – Suplemento Económico pag. 2 y 3 – 08.03.2005. <strong>EL NIVEL SOCIOECONÓMICO DEL GRAN RESISTENCIA: </strong>Diario Norte – Suplemento Económico pag. 8 – 22.03.2005. <strong>COMO Y QUE COMPRAN LAS MUJERES DEL GRAN RESISTENCIA </strong>: Boletín Mensual de la Cámara de Comercio de Resistencia – Nº 93 – Abril 2005. <strong>EL MIX DE MARKETING </strong>: <strong>cuatro pasos para el éxito - </strong>Diario Norte – Suplemento Económico pag. 8 – 28.06.2005. <strong>  EL PERFIL DE LOS CONSUMIDORES DE LA CIUDAD DE CORRIENTES : </strong>Diario Época - Suplemento NegocioNea pag. 3/4. 13.03.06 <strong>  EL NIVEL SOCIOECONÓMICO DE LA CIUDAD DE CORRIENTES : </strong>Diario El Libertador – pag 7 – 14.03.06. <strong>  ¿COMO COMPRAN LAS MUJERES CORRENTINAS? </strong>: Diario Época - Suplemento NegocioNea pag. 2 - 20.03.06. <strong>  DONDE COMPRAN ALIMENTOS LOS CORRENTINOS: </strong>Diario Época - Suplemento NegocioNea pag. 2 - 24.04.06 <strong>  LA REFERENCIA GEOGRÁFICA COMO SOPORTE PARA LA TOMA DE DECISIONES: </strong>Diario Norte – ECONOMÍA Y NEGOCIOS pag. 4 - 07.08.07 <strong>  Publicaciones con referato: </strong> <strong>ANÁLISIS SICOGRÁFICO Y COMPORTAMIENTOS DE COMPRA Y DETERMINACIÓN DEL NIVEL SOCIOECONÓMICO DE LAS CLASES SOCIALES EN LA CIUDAD DE GOYA (Corrientes) </strong> - UNNE - Cámara de Empresarios y Sociedad Rural de Goya. Setiembre 2000 - Resolución N° 1637/00 - <a href="ftp://www.unne.edu.ar/pub/publicaciones/sicografia/sicograf.pdf">ftp://www.unne.edu.ar/pub/publicaciones/sicografia/sicograf.pdf </a>  <strong>EL TRANSPORTE PÚBLICO EN LA CIUDAD DE RESISTENCIA </strong>- Síntesis de una encuesta de opinión – Revista de la Facultad de Ciencias Económicas – UNNE – Nº 2 – 2004. <strong>INVESTIGACIÓN DE MERCADO NEA ARGENTINA </strong> – Alta Gerencia Digital - <a href="http://www.altagerencia.com.ar/Articulo/VerArticulo.asp?id=211">http://www.altagerencia.com.ar/Articulo/VerArticulo.asp?id=211# </a> - Abril 2006. <strong>Libros: </strong> <strong>SEGMENTOS SOCIOECONÓMICOS DEL GRAN RESISTENCIA – Construya Ud su propio mercado – </strong>Co-Edición Facultad de Ciencias Económicas – Librería de la Paz – Obra con CD de aplicación - 2005. <strong>Publicaciones técnicas: </strong> <strong>CREDIBILIDAD DE LAS INSTITUCIONES EN LAS CIUDADES DE RESISTENCIA Y CORRIENTES </strong> - EDUCA XVII (www.educa-al.com.ar) - Encuentro de Docentes Universitarios en Comercialización de Argentina – Mar del Plata - Octubre 2003. <strong>  MATRIZ DE DIAGNÓSTICO ESTRATÉGICO PARA MICRO Y PYMES DE LA PROVINCIA DEL CHACO COMO INSTRUMENTO DE OPTIMIZACIÓN DFE LOS SERVICIOS DE ASISTENCIA TÉCNICA PROVINCIALES A PROYECTOS PRODUCTIVOS. </strong>1as Jornadas de Administración del NEA – Facultad de Ciencias Económicas – UNNE – CD Compendio de Trabajos Presentados – Área 1 – Trabajo 5 - Setiembre 2004. <strong>  OPINIÓN SOBRE EL TRANSPORTE PÚBLICO EN LAS CIUDADES DE RESISTENCIA Y CORRIENTES </strong> - EDUCA XVIII (www.educa-al.com.ar) - Encuentro de Docentes Universitarios en Comercialización de Argentina – Universidad Nacional del Litoral - Octubre 2004. <strong>  LA DIFERENCIACIÓN COMO INSTRUMENTO DE PENETRACIÓN AL MERCADO DE LOS PRODUCTOS PORCINOS </strong>– Memoria Técnica – INTA – UNNE – Provincia del Chaco - Curso de Capacitación y Tecnificación Porcina – Pag. 65/68. Las Breñas (Chaco) 15 y 16.08.2005. <strong>  RESULTADOS DE UN PROYECTO DE INVESTIGACIÓN TRANSFORMADOS EN UN SOFT DE APLICACIÓN PRÁCTICA </strong> - EDUCA XIX (www.educa-al.com.ar) - Encuentro de Docentes Universitarios en Comercialización de Argentina – Resistencia (Chaco) - Setiembre 2005. <strong>  DETERMINACIÓN DEL NIVEL SOCIOECONÓMICO DE GRAN RESISTENCIA 2004 - ALGUNOS COMPORTAMEINTO SECTORIALES </strong> - EDUCA XIX (www.educa-al.com.ar) - Encuentro de Docentes Universitarios en Comercialización de Argentina - Resistencia (Chaco) - Setiembre 2005. <strong>  ASISTENCIA TÉCNICA AL DESARROLLO COMERCIAL Y ESTRATEGIAS DE MARKETING PARA LA PRODUCCIÓN PORCINA EN LA PROVINCIA DEL CHACO - Programa Porcino Del Chaco </strong> - Boletines de información comercial Nº 5, 6, 8, 9 y 10 – Ministerio de la Producción de la Provincia del Chaco. Proyecto Desarrollo Comercial de Productos No Tradicionales. 10/2005, 11/2005, 01/2006, 02/2006 y 03/2006. <strong>DESARROLLO COMERCIAL Y ESTRATEGIAS DE MARKETING PARA LA PRODUCCIÓN PORCINA EN LA PROVINCIA DEL CHACO </strong> – <strong>Programa Porcino del Chaco </strong> - Cart@ de Novedades PROSAP – SAGPYA – Sección: Chaco -Proyecto Desarrollo Comercial de Productos No Tradicionales capitulo III. 15/12/2005 <strong>SEGMENTACIÓN A PRIORI VS. SEGMENTACIÓN ÓPTIMA. ANÁLISIS CLUSTER – </strong>EDUCA XX (www.educa-al.com.ar) - Encuentro de Docentes Universitarios en Comercialización de Argentina - Rosario (Santa Fe) - Octubre 2006. <strong>LOS ÍNDICES DE NSE COMO INDICADOR DE LAS CAPACIDADES DE COMPRA </strong> – Análisis comparativo 1996-2006 - EDUCA XX (www.educa-al.com.ar) - Encuentro de Docentes Universitarios en Comercialización de Argentina - Rosario (Santa Fe) - Octubre 2006. <strong>Presentaciones en Reuniones Científicas: </strong> <strong>DESARROLLO FORESTAL DEL NEA ARGENTINO Y SUS POTENCIALIDADES - </strong>Jornadas Internacionales para el Desarrollo Forestal Argentino <strong> - </strong> Reunión técnica quinquenal - Organizadores: SAGyP – GTZ –JIKA - Comisión Nacional de la Madera –IFONA -. El parque chaqueño y los implantados. Las proyecciones. Congreso anual del sector forestal rotativo por países – Corrientes - Noviembre 1989. <strong>PROGRAMA DE REFORMA DEL ESTADO: SISTEMA INTEGRADO DE INFORMACIÓN FINANCIERA PARA UNIVERSIDADES </strong> - UNNE - Secretaría de Hacienda de la Nación - Integración de sistemas de la Ley de Administración Financiera: Tesorería, Compras, Contabilidad, Presupuesto y Recursos Humanos - X Congreso Nacional de Profesionales en Ciencias Económicas. Marzo 1994. <strong>CREDIBILIDAD DE LAS INSTITUCIONES EN LAS CIUDADES DE RESISTENCIA Y CORRIENTES </strong> - EDUCA XVII (www.educa-al.com.ar) - Encuentro de Docentes Universitarios en Comercialización de Argentina - Octubre 2003. <strong>  OPINIÓN SOBRE EL TRANSPORTE PÚBLICO EN LAS CIUDADES DE RESISTENCIA Y CORRIENTES </strong> - EDUCA XVIII (www.educa-al.com.ar) - Encuentro de Docentes Universitarios en Comercialización de Argentina – Octubre 2004. <strong>LA DIFERENCIACIÓN COMO INSTRUMENTO DE PENETRACIÓN AL MERCADO DE LOS PRODUCTOS PORCINOS </strong> – Curso de Capacitación y tecnificación porcina – INTA – Gobierno del Chaco – PROSAP – Agosto 2005. <strong>RESULTADOS DE UN PROYECTO DE INVESTIGACIÓN TRANSFORMADOS EN UN SOFT DE APLICACIÓN PRÁCTICA </strong> - EDUCA XIX (www.educa-al.com.ar) - Encuentro de Docentes Universitarios en Comercialización de Argentina - Setiembre 2005. <strong>DETERMINACIÓN DEL NIVEL SOCIOECONÓMICO DE GRAN RESISTENCIA 2004 - ALGUNOS COMPORTAMEINTO SECTORIALES </strong> - EDUCA XIX (www.educa-al.com.ar) - Encuentro de Docentes Universitarios en Comercialización de Argentina - Setiembre 2005. <a name="OLE_LINK6" title="OLE_LINK6"></a><a name="OLE_LINK5" title="OLE_LINK5"></a><strong>SEGMENTACIÓN A PRIORI VS. SEGMENTACIÓN ÓPTIMA. ANÁLISIS CLUSTER – </strong>EDUCA XX (www.educa-al.com.ar) - Encuentro de Docentes Universitarios en Comercialización de Argentina - Rosario (Santa Fe) - Octubre 2006. <strong>LOS ÍNDICES DE NSE COMO INDICADOR DE LAS CAPACIDADES DE COMPRA </strong> – Análisis comparativo 1996-2006 - EDUCA XX (www.educa-al.com.ar) - Encuentro de Docentes Universitarios en Comercialización de Argentina - Rosario (Santa Fe) - Octubre 2006. <strong>INTA EXPONE 2007 – </strong>Representante de la Facultad de Ciencias Económicas para la exposición de los proyectos: <strong>TRÁFICO DE PRODUCTOS PORCINOS EN LA PROVINCIA DEL CHACO – COMPORTAMIENTOS DE COMPRA DE PRODUCTOS Y SUBPRODUCTOS DEL CERDO EN RESISTENCIA – LA CADENA DE VALOR PORCINA DEL CHACO </strong>. El Sombrero (Corrientes) mayo 2007. Res FCE 15659/07  <strong>MERCADOS Y TENDENCIAS </strong>– PROGRAMA DE TECNIFICACION DE LA PRODUCCION PORCINA PROVINCIAL <strong>- </strong>Convenio Facultad de Ciencias Económicas – INTA – Ministerio de la Producción (Chaco). Villa Ángela (Chaco) - 27.07.2007. <strong>  LA GEO-REFERENCIACIÓN COMO HERRAMIENTA PARA LA TOMA DE DECISIONES – GEO-REFERENCIACIÓN DE LOS NIVELES SOCIOECONÓMICOS DEL GRAN RESISTENCIA Y CIUDAD DE CORRIENTES </strong>– 2ª FERIA DEL LIBRO – Facultad de Ciencias Económicas – UNNE – Resistencia – 23 de Setiembre 2007. <strong>XIII- ACTIVIDADES DE EXTENSIÓN Y TRANSFERENCIA </strong> <strong>Director de Proyecto. </strong> CURSO FORMADOR DE FORMADORES PARA EL DESARROLLO DE CAPACIDADES EMPRENDEDORAS – Marketing e Investigación de Mercado - Convenio UNNE - Ministerio de Educación y Cultura de Corrientes – Setiembre y octubre 2003. <strong>  ENCUESTA DE ACTIVIDAD Y OPINIÓN EN EL COMERCIO MINORISTA DE LA CIUDAD DE CORRIENTES </strong> - Panel mensual sobre evolución de distintas variables del comercio minorista de la ciudad de Corrientes. Integración de las encuestas mensuales a la Cámara Argentina de Comercio. Convenio UNNE - APICC (Asociación de la Producción Industria y Comercio de Corrientes) - Contrato por 18 meses. Ejecutado a través de la Unidad de Transferencia UNNE. 2004/5.  CURSO FORMADOR DE FORMADORES PARA EL DESARROLLO DE CAPACIDADES EMPRENDEDORAS – Investigación de Mercados y Marketing - Convenio UNNE - Ministerio de Educación y Cultura de Corrientes – Ejecutado a través de la Unidad de Vinculación Tecnológica UNNE – Setiembre a noviembre 2005.  PROGRAMA LA UNIVERSIDAD EN EL MEDIO - TRÁFICO DE PRODUCTOS PORCINOS EN LA PROVINCIA DEL CHACO –MEDICIÓN DEL MOVIMIENTO DE INGRESO Y EGRESO - convocatoria 2005 – Director de Proyecto – Co-financiamiento UNNE-E.E.A.INTA Las Breñas – Res. C.S. 495/05. <strong><br />     </strong> XIV.- CONGRESOS Y REUNIONES PROFESIONALES.   Participación en representación del Consejo  Profesional  de Ciencias Económicas de la Provincia de Corrientes,  Facultad de Ciencias Económicas (U.N.N.E.),  Universidad Nacional del Nordeste y  en carácter personal, como docente, relator, coordinador,  moderador, miembro activo o participante, a Congresos, Convenciones, Reuniones y Cursos en temas de Comercialización e Investigación de Mercados.   XV.- CONGRESOS Y REUNIONES ACADEMICAS Y REUNIONES CIENTIFICAS   Participación como profesor titular de las  Cátedras de Comercialización y de Investigación de Mercados  de la Facultad  de  Ciencias Económicas (U.N.N.E.),  a  jornadas, seminarios, y como jurado docente en temas de Marketing  y de Análisis de Mercado. Miembro titular de EDUCA (Encuentro de Docentes Universitarios de Comercialización de Argentina). Socio de la Asociación Argentina de Marketing. </font></font></td>   </tr> </tbody></table>

</div>


<span class="article_separator">&nbsp;</span>


			
		</div>
		</div>
		<!-- END: CONTENT -->

				<!-- BEGIN: LEFT COLUMN -->
		<div id="ja-col1">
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
shajax.shajaxUrlMap["shajaxLinkPrevMonthMinical26"] = "/public_html/index.php?option=com_jcalpro&minical_id=26&extmode=minical&Itemid=25&date=2010-07-01";
shajax.shajaxUrlMap["shajaxLinkNextMonthMinical26"] = "/public_html/index.php?option=com_jcalpro&minical_id=26&extmode=minical&Itemid=25&date=2010-09-01";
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
					  <a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=21&amp;Itemid=25&amp;template=ja_purity&amp;layout=default&amp;date=2010-09-01" rel="shajaxLinkNextMonthMinical26 extcal_minical26 prefetch">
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
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=25&amp;extmode=week&amp;date=2010-08-07" target="_self"><img src="http://www.educa-al.com.ar/public_html/components/com_jcalpro/themes/default/images/icon-mini-week.gif" width="5" height="20" border="0" alt="" /></a>
			</td> -->

		<td height='15' class='extcal_sundaycell' align='center' valign='top' onmouseover="extcal_showOnBar('01-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=25&amp;extmode=day&amp;date=2010-08-01" title="" rel="nofollow" class="extcal_sundaylink" target="_self">1</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('02-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=25&amp;extmode=day&amp;date=2010-08-02" title="" rel="nofollow" class="extcal_daylink" target="_self">2</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('03-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=25&amp;extmode=day&amp;date=2010-08-03" title="" rel="nofollow" class="extcal_daylink" target="_self">3</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('04-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=25&amp;extmode=day&amp;date=2010-08-04" title="" rel="nofollow" class="extcal_daylink" target="_self">4</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('05-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=25&amp;extmode=day&amp;date=2010-08-05" title="" rel="nofollow" class="extcal_daylink" target="_self">5</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('06-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=25&amp;extmode=day&amp;date=2010-08-06" title="" rel="nofollow" class="extcal_daylink" target="_self">6</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('07-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=25&amp;extmode=day&amp;date=2010-08-07" title="" rel="nofollow" class="extcal_daylink" target="_self">7</a>
<!-- END linkable_row -->

		</td>

		</tr>

		<tr>

		<!-- <td class='extcal_weekcell' align='center'
				onmouseover="extcal_showOnBar('');return true;" 
				onmouseout="extcal_showOnBar('');return true;">
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=25&amp;extmode=week&amp;date=2010-08-14" target="_self"><img src="http://www.educa-al.com.ar/public_html/components/com_jcalpro/themes/default/images/icon-mini-week.gif" width="5" height="20" border="0" alt="" /></a>
			</td> -->

		<td height='15' class='extcal_sundaycell' align='center' valign='top' onmouseover="extcal_showOnBar('08-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=25&amp;extmode=day&amp;date=2010-08-08" title="" rel="nofollow" class="extcal_sundaylink" target="_self">8</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('09-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=25&amp;extmode=day&amp;date=2010-08-09" title="" rel="nofollow" class="extcal_daylink" target="_self">9</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('10-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=25&amp;extmode=day&amp;date=2010-08-10" title="" rel="nofollow" class="extcal_daylink" target="_self">10</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_todaycell' align='center' valign='top' onmouseover="extcal_showOnBar('11-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=25&amp;extmode=day&amp;date=2010-08-11" title="" rel="nofollow" class="extcal_daylink" target="_self">11</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('12-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=25&amp;extmode=day&amp;date=2010-08-12" title="" rel="nofollow" class="extcal_daylink" target="_self">12</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('13-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=25&amp;extmode=day&amp;date=2010-08-13" title="" rel="nofollow" class="extcal_daylink" target="_self">13</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('14-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=25&amp;extmode=day&amp;date=2010-08-14" title="" rel="nofollow" class="extcal_daylink" target="_self">14</a>
<!-- END linkable_row -->

		</td>

		</tr>

		<tr>

		<!-- <td class='extcal_weekcell' align='center'
				onmouseover="extcal_showOnBar('');return true;" 
				onmouseout="extcal_showOnBar('');return true;">
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=25&amp;extmode=week&amp;date=2010-08-21" target="_self"><img src="http://www.educa-al.com.ar/public_html/components/com_jcalpro/themes/default/images/icon-mini-week.gif" width="5" height="20" border="0" alt="" /></a>
			</td> -->

		<td height='15' class='extcal_sundaycell' align='center' valign='top' onmouseover="extcal_showOnBar('15-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=25&amp;extmode=day&amp;date=2010-08-15" title="" rel="nofollow" class="extcal_sundaylink" target="_self">15</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('16-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=25&amp;extmode=day&amp;date=2010-08-16" title="" rel="nofollow" class="extcal_daylink" target="_self">16</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('17-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=25&amp;extmode=day&amp;date=2010-08-17" title="" rel="nofollow" class="extcal_daylink" target="_self">17</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('18-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=25&amp;extmode=day&amp;date=2010-08-18" title="" rel="nofollow" class="extcal_daylink" target="_self">18</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('19-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=25&amp;extmode=day&amp;date=2010-08-19" title="" rel="nofollow" class="extcal_daylink" target="_self">19</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('20-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=25&amp;extmode=day&amp;date=2010-08-20" title="" rel="nofollow" class="extcal_daylink" target="_self">20</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('21-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=25&amp;extmode=day&amp;date=2010-08-21" title="" rel="nofollow" class="extcal_daylink" target="_self">21</a>
<!-- END linkable_row -->

		</td>

		</tr>

		<tr>

		<!-- <td class='extcal_weekcell' align='center'
				onmouseover="extcal_showOnBar('');return true;" 
				onmouseout="extcal_showOnBar('');return true;">
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=25&amp;extmode=week&amp;date=2010-08-28" target="_self"><img src="http://www.educa-al.com.ar/public_html/components/com_jcalpro/themes/default/images/icon-mini-week.gif" width="5" height="20" border="0" alt="" /></a>
			</td> -->

		<td height='15' class='extcal_sundaycell' align='center' valign='top' onmouseover="extcal_showOnBar('22-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=25&amp;extmode=day&amp;date=2010-08-22" title="" rel="nofollow" class="extcal_sundaylink" target="_self">22</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('23-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=25&amp;extmode=day&amp;date=2010-08-23" title="" rel="nofollow" class="extcal_daylink" target="_self">23</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('24-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=25&amp;extmode=day&amp;date=2010-08-24" title="" rel="nofollow" class="extcal_daylink" target="_self">24</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('25-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=25&amp;extmode=day&amp;date=2010-08-25" title="" rel="nofollow" class="extcal_daylink" target="_self">25</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('26-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=25&amp;extmode=day&amp;date=2010-08-26" title="" rel="nofollow" class="extcal_daylink" target="_self">26</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('27-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=25&amp;extmode=day&amp;date=2010-08-27" title="" rel="nofollow" class="extcal_daylink" target="_self">27</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('28-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=25&amp;extmode=day&amp;date=2010-08-28" title="" rel="nofollow" class="extcal_daylink" target="_self">28</a>
<!-- END linkable_row -->

		</td>

		</tr>

		<tr>

		<!-- <td class='extcal_weekcell' align='center'
				onmouseover="extcal_showOnBar('');return true;" 
				onmouseout="extcal_showOnBar('');return true;">
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=25&amp;extmode=week&amp;date=2010-09-04" target="_self"><img src="http://www.educa-al.com.ar/public_html/components/com_jcalpro/themes/default/images/icon-mini-week.gif" width="5" height="20" border="0" alt="" /></a>
			</td> -->

		<td height='15' class='extcal_sundaycell' align='center' valign='top' onmouseover="extcal_showOnBar('29-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=25&amp;extmode=day&amp;date=2010-08-29" title="" rel="nofollow" class="extcal_sundaylink" target="_self">29</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('30-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=25&amp;extmode=day&amp;date=2010-08-30" title="" rel="nofollow" class="extcal_daylink" target="_self">30</a>
<!-- END linkable_row -->

		</td>

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('31-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
<!-- BEGIN linkable_row -->
			<a href="/public_html/index.php?option=com_jcalpro&amp;Itemid=25&amp;extmode=day&amp;date=2010-08-31" title="" rel="nofollow" class="extcal_daylink" target="_self">31</a>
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
					<h3>Template Chooser</h3>
					<div class="templatechooser">

<img src="http://www.educa-al.com.ar/public_html/templates/ja_purity/template_thumbnail.png" name="preview_28" border="1" width="100" height="90" alt="ja_purity" />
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
	<select name="mod_change_template_28" id="mod_change_template_28"  class="button" onchange="showimage_28()"><option value="beez" >beez</option><option value="encuentro" >encuentro</option><option value="encuentro_new" >encuentro_new</option><option value="ja_purity"  selected="selected">ja_purity</option><option value="rhuk_milkyway" >rhuk_milkyway</option></select>	<input class="button" type="submit" value="Select" />
</form>
</div>		</div>
	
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
 <a href="http://www.linkedin.com/" target="_blank" title="Our site is valid CSS" style="text-decoration: none;">
		<img src="http://www.educa-al.com.ar/public_html/templates/ja_purity/images/link.gif" border="none" alt="Our site is valid CSS" />
		</a>
		<!--a href="http://validator.w3.org/check/referer" target="_blank" title="Our site is valid XHTML 1.0 Transitional" style="text-decoration: none;">
		<img src="http://www.educa-al.com.ar/public_html/templates/ja_purity/images/but-xhtml10.gif" border="none" alt="Our site is valid XHTML 1.0 Transitional" />
		</a-->
     	</div>

	<div class="copyright">
		
        
	</div>

	<div class="ja-cert">
		
           <a href="http://www.educa-al.com.ar" target="_blank" title="Our site is valid CSS" style="text-decoration: none;">
		<img src="http://www.educa-al.com.ar/public_html/templates/ja_purity/images/logo_footer.png" border="none" alt="Our site is valid CSS" />
		</a>
		<!--a href="http://validator.w3.org/check/referer" target="_blank" title="Our site is valid XHTML 1.0 Transitional" style="text-decoration: none;">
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
