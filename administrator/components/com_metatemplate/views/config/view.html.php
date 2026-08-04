<?php
/**
 * Configuration View for MetaTemplate Component
 * 
 * @package		MetaTemplate
 * @subpackage	Components
 * @license		GNU/GPL
 * @copyright	Copyright (C) 2010 Brandon IT Consulting. All rights reserved.
 */

// No direct access
defined( '_JEXEC' ) or die( 'Restricted access' );

jimport( 'joomla.application.component.view' );

if ( !defined( "GEOIP_DATABASE_PATH" ) ) {
	define( "GEOIP_DATABASE_PATH", JPATH_COMPONENT_ADMINISTRATOR . DS . "geoip" . DS . "GeoIP.dat" );
}
if ( !defined( "GEOLITECITY_DATABASE_PATH" ) ) {
	define( "GEOLITECITY_DATABASE_PATH", JPATH_COMPONENT_ADMINISTRATOR . DS . "geoip" . DS . "GeoLiteCity.dat" );
}



/**
 * MetaTemplate Config Editing View
 *
 * @package    MetaTemplate
 * @subpackage Components
 */
class MetatemplateViewConfig extends JView
{

	/**
	 * display method of Configuration view
	 * @return void
	 **/
	function display($tpl = null)
	{

		JToolBarHelper::title(   JText::_( 'MetaTemplate' ) );
		JToolBarHelper::preferences('com_metatemplate' , '500' );

		// need to display some of the following things:
		// 1 - status of the GeoIP.dat file (existance, writability, age)
		
		$geoip_readable = file_exists( GEOIP_DATABASE_PATH ) ? true : false;
		$writable = $this->is__writable( GEOIP_DATABASE_PATH ) ? true : false;
		$geolitecity_readable = file_exists( GEOLITECITY_DATABASE_PATH ) ? true : false;
		$geolitecity_writable = $this->is__writable( GEOLITECITY_DATABASE_PATH ) ? true : false;
		$geoip_age = 0;
		$geolitecity_age = 0;
		if ($geoip_readable) {
			$geoip_age = intval( (time() - filectime( GEOIP_DATABASE_PATH )) / (24*60*60));
		}
		if ($geolitecity_readable) {
			$geolitecity_age = intval( (time() - filectime( GEOLITECITY_DATABASE_PATH )) / (24*60*60));
		}
		$geoip_path = GEOIP_DATABASE_PATH;
		$this->assignRef( "geoip_path", $geoip_path );
		$geolitecity_path = GEOLITECITY_DATABASE_PATH;
		$this->assignRef( "geolitecity_path", $geolitecity_path );
		$this->assignRef( "geoip_age", $geoip_age );
		$this->assignRef( "geolitecity_age", $geolitecity_age );
		$this->assignRef( "geoip_readable", $geoip_readable );
		$this->assignRef( "geoip_writable", $writable );
		$this->assignRef( "geolitecity_readable", $geolitecity_readable );
		$this->assignRef( "geolitecity_writable", $geolitecity_writable );
		
		jimport('joomla.filesystem.folder');
		jimport('joomla.filesystem.file');

		parent::display($tpl);
	}


	
	function is__writable( $path ) {
		
		$rm = file_exists( $path );
		$f = @fopen( $path, 'a' );
		if ( $f === false or $f == null) {
			return false;
		}

		fclose( $f );
		if ( !$rm ) {
			unlink($path);
		}
		
		return true;
	}
}