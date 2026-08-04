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
 width:190px; 
 height:30px; 
}
.ddmx td.item11 {
 padding:0 !important ; 
 border-top: 0px solid  !important ; 
 border-left: 0px solid  !important ; 
 border-right: 0px solid  !important ; 
 border-bottom: 0 !important ; 
 white-space: nowrap !important ; 
 width:190px; 
 height:30px; 
}
.ddmx td.item11-last {
 padding:0 !important ; 
 border: 0px solid  !important ; 
 white-space: nowrap; 
 width:190px; 
 height:30px; 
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
 width:190px; 
 height:30px; 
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
<!--[if lte IE 6]>
<script type="text/javascript">
var siteurl = 'http://www.educa-al.com.ar/public_html/';

window.addEvent ('load', makeTransBG);
function makeTransBG() {
	fixIEPNG($E('.ja-headermask'), '', '', 1);
	fixIEPNG($E('h1.logo a'));
	fixIEPNG($$('img'));
	fixIEPNG ($$('#ja-mainnav ul.menu li ul'), '', 'scale', 0, 2);
}
</script>
<style type="text/css">
.ja-headermask, h1.logo a, #ja-cssmenu li ul { background-position: -1000px; }
#ja-cssmenu li ul li, #ja-cssmenu li a { background:transparent url(http://www.educa-al.com.ar/public_html/templates/encuentro/images/blank.png) no-repeat right;}
.clearfix {height: 1%;}
</style>
<![endif]-->

<style type="text/css">
#ja-header,#ja-mainnav,#ja-container,#ja-botsl,#ja-footer {width: 97%;margin: 0 auto;}
#ja-wrapper { /*min-width: ;*/}
</style>
</head>

<body id="bd" class="fs3 IE6" >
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
			Jorge Guillermo Odriozzola 	</h2>




<div class="article-content">
<table border="0" cellspacing="0" cellpadding="00" width="95%">   <tbody><tr>     <td width="78%"><p><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><strong>LUGAR Y FECHA DE NACIMIENTO: </strong>Capital Federal. 20 de Junio de 1952.  </font></p>     <p><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><strong>TELÉFONOS:</strong> (54) 3783 - 424467.  </font></p>     <p><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><strong>E MAIL: </strong>
 <script language='JavaScript' type='text/javascript'>
 <!--
 var prefix = '&#109;a' + 'i&#108;' + '&#116;o';
 var path = 'hr' + 'ef' + '=';
 var addy94867 = 'g&#111;dr&#105;&#111;z&#111;l&#97;' + '&#64;';
 addy94867 = addy94867 + '&#101;c&#111;' + '&#46;' + '&#117;nn&#101;' + '&#46;' + '&#101;d&#117;' + '&#46;' + '&#97;r';
 document.write( '<a ' + path + '\'' + prefix + ':' + addy94867 + '\'>' );
 document.write( addy94867 );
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
 var addy8405 = 'g&#117;&#105;ll&#111;dr&#105;&#111;z&#111;l&#97;' + '&#64;';
 addy8405 = addy8405 + 'g&#105;g&#97;r&#101;d' + '&#46;' + 'c&#111;m';
 document.write( '<a ' + path + '\'' + prefix + ':' + addy8405 + '\'>' );
 document.write( addy8405 );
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
<td class='item11-acton'> 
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
<td class='item11'> 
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
					  <a href="/public_html/index.php?option=com_content&amp;view=article&amp;id=21&amp;Itemid=25&amp;layout=default&amp;date=2010-09-01" rel="shajaxLinkNextMonthMinical26 extcal_minical26 prefetch">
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

		<td height='15' class='extcal_daycell' align='center' valign='top' onmouseover="extcal_showOnBar('11-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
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

		<td height='15' class='extcal_todaycell' align='center' valign='top' onmouseover="extcal_showOnBar('18-Aug-2010');return true;" onmouseout="extcal_showOnBar('');return true;">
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
