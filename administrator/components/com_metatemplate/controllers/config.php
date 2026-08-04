<?php
/**
 * Config Controller for MetaTemplate Component
 * 
 * @package    MetaTemplate
 * @subpackage Components
 * @license		GNU/GPL
 * @copyright	Copyright (C) 2010 Brandon IT Consulting. All rights reserved.
 */

// No direct access
defined( '_JEXEC' ) or die( 'Restricted access' );

if ( !defined( "GEOIP_DATABASE_PATH" ) ) {
	define( "GEOIP_DATABASE_PATH", JPATH_COMPONENT_ADMINISTRATOR . DS . "geoip" . DS . "GeoIP.dat" );
}
if ( !defined( "GEOLITECITY_DATABASE_PATH" ) ) {
	define( "GEOLITECITY_DATABASE_PATH", JPATH_COMPONENT_ADMINISTRATOR . DS . "geoip" . DS . "GeoLiteCity.dat" );
}


define( "MAXMIND_GEOIP_DAT_GZ_FILE_PATH", "http://geolite.maxmind.com/download/geoip/database/GeoLiteCountry/GeoIP.dat.gz" );
define( "MAXMIND_GEOLITECITY_DAT_GZ_FILE_PATH", "http://geolite.maxmind.com/download/geoip/database/GeoLiteCity.dat.gz" );

/**
 * Config MetaTemplate Controller
 *
 * @package    MetaTemplate
 * @subpackage Components
 */
class MetatemplateControllerConfig extends MetatemplateController
{
	
	
	function update_geoip() {
		JRequest::checkToken() or jexit( 'Invalid Token' );
		$config =& JFactory::getConfig();
		$url						= MAXMIND_GEOIP_DAT_GZ_FILE_PATH;
		$generalname				= 'GeoIP.dat';
		$tmpsavefile_uncompressed	= $config->getValue('config.tmp_path') . DS . $generalname;
		$tmpsavefile				= $tmpsavefile_uncompressed . '.gz';
		$finalfile					= GEOIP_DATABASE_PATH;
		return MetatemplateControllerConfig::_update_geoip( $url, $generalname, $tmpsavefile, $tmpsavefile_uncompressed, $finalfile );
	}
	
	function update_geolitecity() {
		JRequest::checkToken() or jexit( 'Invalid Token' );
		$config =& JFactory::getConfig();
		$url						= MAXMIND_GEOLITECITY_DAT_GZ_FILE_PATH;
		$generalname				= 'GeoLiteCity.dat';
		$tmpsavefile_uncompressed	= $config->getValue('config.tmp_path') . DS . $generalname;
		$tmpsavefile				= $tmpsavefile_uncompressed . '.gz';
		$finalfile					= GEOLITECITY_DATABASE_PATH;
		return MetatemplateControllerConfig::_update_geoip( $url, $generalname, $tmpsavefile, $tmpsavefile_uncompressed, $finalfile );
	}
	
	function _update_geoip( $url, $generalname, $tmpsavefile, $tmpsavefile_uncompressed, $finalfile ) {
	
		/* for redirection */
		$link = 'index.php?option=com_metatemplate&task=config';
		
		$app = &JFactory::getApplication();
		
		if (!function_exists("gzopen")) {
			$app->enqueueMessage( JText::_( 'gzopen PHP function not available on your server'), 'error' );
			$this->setRedirect( $link );
			return;
		}
		
		/* first write the gz files to the tmp directory */
		$config =& JFactory::getConfig();
		
		$read_fd = @fopen( $url, 'rb');
		
		if ( ! is_resource( $read_fd ) ) {
			$app->enqueueMessage( JText::_( 'Could not read file from Maxmind. Please try again later.'), 'error' );
			$this->setRedirect( $link );
			return;
		}

		$write_fd = @fopen( $tmpsavefile, 'wb' );
		if ( ! is_resource( $write_fd ) ) {
			$app->enqueueMessage( JText::_( 'Error saving temporary file. Check tmp folder in Global Configuration'), 'error' );
			$this->setRedirect( $link );
			return;
		}
		
		while ( !feof( $read_fd ) ) {
			$chunk = fread( $read_fd, 8192);
			if ( false === $chunk ) {
				$app->enqueueMessage( JText::_( 'Error reading %s', $url ), 'error' );					
				$this->setRedirect( $link );
				return;
			}
			if ( false === fwrite( $write_fd, $chunk ) ) {
				$app->enqueueMessage( JText::_( 'Error saving temporary file. Check tmp folder in Global Configuration'), 'error' );
				$this->setRedirect( $link );
				return;
			}
		}
		
		fclose( $write_fd );
		fclose( $read_fd );
		
		// we now have a gz file in the tmp folder. uncompress it.
		if ( false === MetatemplateControllerConfig::uncompress( $tmpsavefile, $tmpsavefile_uncompressed ) ) {
			$app->enqueueMessage( JText::_( 'Error uncompressing file. Original download may have been corrupted. Try again later.'), 'error' );
			$this->setRedirect( $link );			
			return;
		}
		
		// delete the compressed file
		
		jimport('joomla.filesystem.file');
		if (! JFile::delete( $tmpsavefile ) ) {
			$app->enqueueMessage( JText::sprintf( 'Could not remove file %s', $tmpsavefile ), 'error' );
			$this->setRedirect( $link );
			return;
		}

		// and move it to final destination
		
		if (! JFile::move( $tmpsavefile_uncompressed, $finalfile ) ) {
			$app->enqueueMessage( JText::sprintf( 'Could not move %s from %s to %s', $generalname, $tmpsavefile_uncompressed, $finalfile ), 'error' );
			$this->setRedirect( $link );
			return;
		}


		$app->enqueueMessage( JText::_( 'File saved' ) );
		$this->setRedirect( $link );
	}
	
	function uncompress($srcName, $dstName) {
		$sfp = @gzopen($srcName, "rb");
		$fp = @fopen($dstName, "w");
		if (! is_resource( $sfp ) or ! is_resource( $fp ) ) {
			return false;
		}

		while ($string = gzread($sfp, 4096)) {
			if ( $string === false ) return false;
			$res = fwrite($fp, $string, strlen($string));
			if ( $res === false ) return false;
		}
		
		gzclose($sfp);
		fclose($fp);
	} 
	
	
}