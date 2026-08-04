<?php
/**
 * Language Include File (Spanish)
 * Can overrule set variables in the certain elements
 *
 * @package    Content Templater
 * @version    1.2.2
 *
 * @author     Peter van Westen <peter@nonumber.nl>
 * @link       http://www.nonumber.nl/contenttemplater
 * @copyright  Copyright (C) 2009 NoNumber! All Rights Reserved
 * @license    http://www.gnu.org/licenses/gpl-2.0.html GNU/GPL
 * @Spanish    translation by Miguel Tuyaré <info@moatsoft.com.ar> Desarrollo Web
 */

// Ensure this file is being included by a parent file
defined('_JEXEC') or die( 'Restricted access' );

/**
 * Variables that can be overruled:
 * $image
 * $title
 * $description
 * $help
 */

if ( $description == 'Por favor, vea la configuraci&oacute;n del componente Content Templater' ) {
	$description = '
		<p>Este bot&oacute;n del editor muestra una lista de las plantillas de contenido disponibles.</p>
		<p>Ud. puede crear plantillas y encontrar m&aacute;s informaci&oacute;n en el componente <a href="index.php?option=com_contenttemplater">Content Templater</a></p>
		';
}