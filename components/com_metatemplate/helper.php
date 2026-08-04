<?php
/**
 * 
 * @package		MetaTemplate
 * @subpackage	Components
 * @license		GNU/GPL
 * @copyright	Copyright (C) 2010 Brandon IT Consulting. All rights reserved.
 */

// Check to ensure this file is included in Joomla!
defined('_JEXEC') or die();

define( "MTP_DEBUG", false );

/**
 * TO DO:
 * - grab all the enabled rules out of the database
 * - run them one by one
 */

define("GEOIP_PATH","geoip");


class comMetatemplateHelper
{
	function version() {
		return comMetatemplateHelper::versionMajor() . '.' . comMetatemplateHelper::versionMinor(); 
	}
	function versionMajor() { return 1; }
	function versionMinor() { return 5; }
	
	
	function templateName()
	{
		/**
		 * 1 - get hold of all the rules
		 * 2 - run each of the rules
		 * 3 - conglomerate the results
		 * 4 - return the final template name.
		 */
		
		require_once("models" . DS . "rules.php");
		$model						=& JModel::getInstance("rules","MetatemplateModel");
		$rules						= $model->getData();
		$default					= false;
		
		/* calculate URL parameters, possibly from router. The official routing has not yet been done. */
		
		// get the full request URI
		$uri						= clone(JURI::getInstance());
		$app						= &JFactory::getApplication();

		$router						=& $app->getRouter();
		$get						= $router->parse($uri);

		// standard Joomla router
		$name	= strtolower( get_class( $router ) );

		// special handling for sh404SEF. Other SEF extensions may require different handling.
		if ( $name == 'shrouter' ) {
			// sh404SEF
			$get						= $router->parse($uri);
			if ( $get == null or is_array($get) and count($get) == 0 ) {
				$jrouter = $router->jRouter;
				$get = $jrouter->parse($uri);
			}
		}
		
		// standard Joomla SEF can give the following class names (just for ref):
		//if ( $name == 'jrouter' or $name == 'jroutersite' or $name == 'jrouteradministrator' ) ...
		
		
		// I didn't really want to have to do this. Normally the request vars would not
		// be set until a little further on in the process. But it's too much hassle trying
		// to avoid JRequest calls in the rest of MetaTemplate, or in JomGenius. So we do it
		// early, here.
		if ( is_array( $get ) and count( $get ) ) {
			JRequest::set($get, 'get', false );
		}
		
		// set the timezone constants outside of the individual rules
		
		$app_params					=& $app->getParams('com_metatemplate');
		$timezone 					= trim(   $app_params->get( 'timezone', 'default' ) );
		
		if ($timezone == "default") {
			$config					=& JFactory::getConfig();
			$offset					= $config->getValue('config.offset') * 3600;
		} else {
			$offset					= comMetatemplateHelper::timezone_offset( $timezone );
		}
		
		// set some useful for access by eval'ed script.
		// Note: If MetaTemplate is installed and this plugin is turned on, then these constants
		//       will ALWAYS be set, according to the MetaTemplate parameters. This may upset other
		//       components in the system that may want to set their own versions of MM_TIME etc.
		
		$now_time				= time() + $offset; // can now be compared directly with getData($start_datetime)		
		
		if (!defined("MM_DAY_OF_WEEK"))		define("MM_DAY_OF_WEEK", gmdate("w",$now_time)); // 0=Sunday, 6-Saturday
		if (!defined("MM_DAY_OF_MONTH"))	define("MM_DAY_OF_MONTH", gmdate("j",$now_time)); // 1-31
		if (!defined("MM_MONTH"))			define("MM_MONTH", gmdate("n",$now_time)); // 1-12
		if (!defined("MM_YEAR"))			define("MM_YEAR", gmdate("Y",$now_time));
		if (!defined("MM_HOUR"))			define("MM_HOUR", gmdate("G",$now_time)); // 0-23
		if (!defined("MM_MINUTE"))			define("MM_MINUTE", (int)gmdate("i",$now_time)); // 0-59
		if (!defined("MM_SECOND"))			define("MM_SECOND", (int)gmdate("s",$now_time)); // 0-59
		if (!defined("MM_TIME"))			define("MM_TIME", gmdate("His",$now_time)); // 164523 = 16:45:23 = 4:45:23 PM
		if (!defined("MM_DATE"))			define("MM_DATE", gmdate("Ymd",$now_time)); // 20081225 = 25th Dec 2008

		
		foreach ($rules as $rule) {
			if ( MTP_DEBUG ) echo "starting rule ";
			
			$params					= new JParameter( $rule->params );
			$succeed_rule			= $params->get( 'succeed_rule', 0 );
			$fail_rule				= $params->get( 'fail_rule', 0 );
			$fail_name				= $params->get( 'fail_name' );
			$honour_gpc				= $params->get( 'honour_gpc', 0 );
			
			// retrieve cookie from session, GET, POST or cookie, if allowed.
			if ($honour_gpc) {
				$temp				= comMetatemplateHelper::retrieveGPC();
				if ($temp != '') {
					$default		= $temp;
				}
			}

			if ( MTP_DEBUG ) echo "got cookies ";

			$succeed_name			= $params->get( 'succeed_name' );
			$r						= comMetatemplateHelper::parseRule( $rule, $params, $get, $timezone, $offset );

			if ( MTP_DEBUG ) echo "parsed rules ";

			if ( $r === true or is_string( $r ) ) {
				// give it a chance to set cookies and do redirections based on success.
				comMetatemplateHelper::succeedAction( $params, $get );
			}
			
			if ( $r === false ) {
				// give it a chance to set cookies based on failure.
				comMetatemplateHelper::failAction( $params, $get );
			}
			
			if ( $r === true ) {
				if ( $succeed_name != '' ) {
					$default = $succeed_name;
				}
			}
			else if ( $r === false ) {
				if ( $fail_name != '' ) {
					$default = $fail_name;
				}
			}
			
			// rules return "true" if the rules do not fail, and the PHP block does not return anything.
			if ( $r === true and $succeed_rule == 0 ) {
				return $default;
			}
			if ( $r === true and $succeed_rule == 1 ) {
				// continue processing next rule...
			}

			// rules return false if the rules do not fail, and the PHP block does not return anything.
			if ( $r === false and $fail_rule == 0 ) {
				return $default;
			}
			if ( $r === false and $fail_rule == 1 ) {
				// continue processing next rule...
			}
			
			// if we are returned a string, then we may or may not need to continue.
			if ( is_string($r) ) {
				$cont = ( substr( $r, -9) == ":continue" );
				$default = $cont ? substr( $r, 0, strlen($r) - 9 ) : $r;
				if ( ! $cont ) return $default;
			}
			
		}
		// if a template to return was set earlier on, but rule processing continued, then use the
		// rule if we fell through to bottom of rules.
		if ( $default !== false ) {
			return $default;
		}
	}
	
	function retrieveGPC() {		
		foreach ( array('template', 'joomla_template') as $t ) {
			if ( $p = JRequest::getString( $t, '', 'cookie') ) { return $p; }
			if ( $p = JRequest::getString( $t, '', 'get') ) { return $p; }
			if ( $p = JRequest::getString( $t, '', 'post') ) { return $p; }
			if ( $p = @$_SESSION[$t] ) { return $p; }
		}
		
	}
	
	function cookieAndSessionActions( $action ) {
		$tenyears = 60*60*24*365*10;
		switch($action) {
			case 1:
			case 2:
			case 3:
			case 4:
				setcookie( 'MT' . $action, 1, time()+60*60*24*365*10, '/' );
				break;
			case 5:
			case 6:
			case 7:
			case 8:
				$action = $action - 4;
				setcookie( 'MT' . $action, '', time()-$tenyears, '/' );
				break;
			case 9:
				for ($i = 1; $i <= 4; $i++ ) {
					setcookie( 'MT' . $i, '', time()-$tenyears, '/' );
				}
				break;
			case 'sess_a':
			case 'sess_b':
			case 'sess_c':
			case 'sess_d':
				$session =& JFactory::getSession();
				$session->set( $action, true, 'metatemplate');
				break;
			
			case 'xsess_a':
			case 'xsess_b':
			case 'xsess_c':
			case 'xsess_d':
				$session =& JFactory::getSession();
				$session->set( substr( $action, 1), null, 'metatemplate');
				break;

			case 'xx_sess':
				$session =& JFactory::getSession();
				$session->set( 'sess_a', null, 'metatemplate');
				$session->set( 'sess_b', null, 'metatemplate');
				$session->set( 'sess_c', null, 'metatemplate');
				$session->set( 'sess_d', null, 'metatemplate');
				break;
		}
	}
	
	function succeedAction( $params, $get ) {
		
		if ( MTP_DEBUG ) echo "reached succeed action - ";
		
		$defaultMenu	= $params->get('succeed_default_menu', 0);
		if ( $defaultMenu != 0 ) {
			$menu = &JSite::getMenu();
			$menu->setDefault( $defaultMenu );
		}

		if ( MTP_DEBUG ) echo "set default menu - ";
		
		foreach( array('succeed_action1', 'succeed_action2' ) as $name ) {
			$action = $params->get( $name, 0 );
			comMetatemplateHelper::cookieAndSessionActions( $action );
		}
		
		if ( MTP_DEBUG ) echo "did cookie and session actions -  ";
		
		$succeed_php		= $params->get( 'succeed_php' );
		if ( strlen( $succeed_php ) ) {
			eval( ' ' . $succeed_php . ' ' );
		}
		if ( $params->get('succeed_rule') == 2 ) {
			$app			= &JFactory::getApplication();
			$Itemid			= $params->get('succeed_redirect');
			$redirect_url	= $params->get('succeed_redirect_url');
			// only redirect if we're not already on that page.
			if ( $Itemid and $Itemid != @$get['Itemid'] ) {
				$app->redirect( str_replace( '&amp;', '&', JRoute::_(  "index.php?Itemid=$Itemid" ) ) );
			}
			if ($redirect_url) {
				$app->redirect( $redirect_url );
			}
		}
	}
	
	function failAction( $params, $get ) {
		
		$defaultMenu	= $params->get('fail_default_menu', 0);
		if ( $defaultMenu != 0 ) {
			$menu = &JSite::getMenu();
			$menu->setDefault( $defaultMenu );
		}
		
		foreach( array('fail_action1', 'fail_action2' ) as $name ) {
			$action = $params->get( $name, 0 );
			comMetatemplateHelper::cookieAndSessionActions( $action );
		}
		
		$fail_php				= $params->get( 'fail_php' );
		if ( strlen( $fail_php ) ) {
			eval( ' ' . $fail_php . ' ' );
		}
		if ( $params->get('fail_rule') == 2 ) {
			$app			= &JFactory::getApplication();
			$Itemid			= $params->get('fail_redirect');
			$redirect_url	= $params->get('fail_redirect_url');
			// only redirect if we're not already on that page.
			if ( $Itemid and $Itemid != @$get['Itemid'] ) {
				$app->redirect( str_replace( '&amp;', '&', JRoute::_(  "index.php?Itemid=$Itemid" ) ) );
			}
			if ( $redirect_url ) {
				$app->redirect( $redirect_url );
			}
		}
	}
	
	function get( $var, $prop, $default=null) {
		if (isset($var->$prop) and ($p = $var->$prop) != null) return $p;
		return $default;
	}
	
	function parseRule( $rule, $params, &$get, $timezone, $offset ) {

		$Itemid					= @$get['Itemid'];
		$id						= @$get['id'];
		$view					= @$get['view'];
		$option					= @$get['option'];
		
				
		// Retrieve parameters
		$php 					= trim(   comMetatemplateHelper::get( $rule,  'rule', '' ) );
		$start_datetime			= trim(   $params->get( 'start_datetime', '' ) );
		$end_datetime			= trim(   $params->get( 'end_datetime', '' ) );

		$use_geoip 				= intval( $params->get('use_geoip', '1' ) );
		$succeed_name 			= trim(   $params->get('succeed_name', '' ) );

		if ( MTP_DEBUG ) echo "retrieved parameters - ";


		$now_time				= time() + $offset; // can now be compared directly with getData($start_datetime)		
		// if you were to print this date, it should print in the locale set up in Joomla


		// LANGUAGE HANDLING PREP
		list($language,$language_code,$language_region) = comMetatemplateHelper::languages( $params );

		if ( MTP_DEBUG ) echo "got languages - ";

		// COOKIE SET?
		
		if (! comMetatemplateHelper::checkCookies( $params )) {
			return false;
		}
		
		if ( MTP_DEBUG ) echo "checked cookies - ";

		// START AND END TIMES
		// quit if we're not to start yet

		if ($start_datetime != '') {
			$then = &JFactory::getDate($start_datetime);
		 	if ($then->toUnix() > $now_time) {
				return false;
			}
		}

		// quit if we are too late to display this item
		if ($end_datetime != '') {
			$then = &JFactory::getDate($end_datetime);
			if ($then->toUnix() <= $now_time) {
				return false;
			}
		}
		
		if ( MTP_DEBUG ) echo "checked dates and times - ";
		
		// INCLUDE AND EXCLUDE COUNTRIES, & GEOIP FUNCTIONALITY
		$include_countries	= strtoupper(trim( $params->get( 'include_countries', '' ) ));
		$exclude_countries	= strtoupper(trim( $params->get( 'exclude_countries', '' ) ));

		static $geoip = null;

		$fromCountryId		= defined('_GEOIP_FROM_COUNTRY_ID') ? _GEOIP_FROM_COUNTRY_ID : '';
		$fromCountryName	= defined('_GEOIP_FROM_COUNTRY_NAME') ? _GEOIP_FROM_COUNTRY_NAME : '';

		$ip = comMetatemplateHelper::getUserIP();

		if ($use_geoip) {
			if ($fromCountryId == '' && $fromCountryName == '' && $geoip == null) {

				// find the location of the geoip data file, depending on which we are to use
				$include_file = comMetatemplateHelper::locateGeoIPInclude($use_geoip);
				if ($include_file == null) {
					$use_geoip = 0;
				} else {
					$geoIPFiles = array('','geoip.inc.php','geoipcity.inc.php','geoipcity.inc.php');
				
					// grab the appropriate code for whichever geoip stuff we have 
					if (!function_exists("geoip_open")) {
						include_once(JPATH_SITE . DS . "administrator" . DS . "components" . DS . "com_metatemplate" . DS . "geoip" . DS . $geoIPFiles[$use_geoip]);
					}
				
					// open the data file
					$gi = geoip_open( $include_file, GEOIP_STANDARD );

					if ($use_geoip == 1) { // GeoIP Country (free or commercial)
						$fromCountryId		= utf8_encode(geoip_country_code_by_addr($gi, $ip));
						$fromCountryName	= utf8_encode(geoip_country_name_by_addr($gi, $ip));
					} else { // GeoCity or GeoLiteCity
						$geoip				= geoip_record_by_addr($gi, $ip);
						comMetatemplateHelper::convertToUtf8($geoip);
						$fromCountryId		= $geoip->country_code;
						$fromCountryName	= $geoip->country_name;
					}
					geoip_close( $gi );

					// set some defaults if necessary (probably can't happen)
					if ($fromCountryId == '')	$fromCountryId = "GB";
					if ($fromCountryName == '')	$fromCountryName = "United Kingdom";
					// save these away for next time
					define ( "_GEOIP_FROM_COUNTRY_ID", $fromCountryId );
					define ( "_GEOIP_FROM_COUNTRY_NAME", $fromCountryName );
				} // we found the geoip data file
			} // we needed to cache the geoip for the current request
		} // we were told to use a particular variant of GeoIP


		if ( $use_geoip ) {
			if ( strlen( $include_countries ) ) {
				// reject if fromCountryId is not in the list
				if ( strpos( $include_countries, $fromCountryId ) === false) {
					return false;
				}
			}
			if ( strlen( $exclude_countries ) ) {
				// reject if fromCountryId is in the list
				if (! ( strpos( $exclude_countries, $fromCountryId ) === false ) ) {
					return false;
				}
			}
		}
		
		if ( MTP_DEBUG ) echo "passed geoip stuff - ";

		// RANDOM NUMBER CHECKING
		
		if (! comMetatemplateHelper::checkRandom( $params )) {
			return false;
		}

		if ( MTP_DEBUG ) echo "did random numbers - ";

		// for access by eval'ed script
		$db 	=& JFactory::getDBO();
		$user 	=& JFactory::getUser();
		
		// SET USER CONSTANTS
		comMetatemplateHelper::setUserConstants( $user );
		

		if ( MTP_DEBUG ) echo "did user constants - ";


		// PLUGIN RULES
		
		JPluginHelper::importPlugin( 'metatemplate' );		
		$app = &JFactory::getApplication();
		$args = array(
			'params'	=>&$params,
			'Itemid'	=>$Itemid,
			'option'	=>$option,
			'id'		=>$id,
			'view'		=>$view,
			'Itemid'	=>$Itemid,
			'get'		=>$get,
			'user'		=>$user,
			'language'			=>$language,
			'language_code'		=>$language_code,
			'language_region'	=>$language_region
			);
		
		if ( MTP_DEBUG ) echo "about to create geniuses - ";
		
		// include jomgenius system
		// after this we can use:  $vm = JomGenius('virtuemart');
		// then utilise $vm and all its methods.
		include_once dirname(__FILE__) . DS . 'JomGenius.class.php';
		$content_genius = JomGenius( 'content' );
		$menu_genius = JomGenius( 'menu' );
		$core_genius = JomGenius( 'core' );
		$core_genius->setTimezone( $timezone );
		
		if ( MTP_DEBUG ) echo "created genuises - ";
		
		
		$args['content_genius'] =& $content_genius;
		$args['core_genius'] =& $core_genius;
		$args['menu_genius'] =& $menu_genius;
		
		$extra_rules = $app->triggerEvent('onProcessMetaTemplateRule', array( &$args ) );
		
		if ( MTP_DEBUG ) echo "got back from triggered rules - ";
		
		foreach ( $extra_rules as $result ) {
			if ( $result === false ) return $result;
			if ( is_string( $result ) and strlen( $result ) ) {
				return $result;
			}
		}
		
		// if there was no PHP rule, automatically return true.
		if ( $php == '' ) {
			return true;
		}
		
		// get results from php script
		$templatename = eval( ' ' . $php . ' ' );

		// if the PHP code returned a boolean, return that. This forces use of succeed_name and fail_name.
		if ( $templatename === false or $templatename === true ) {
			return $templatename;
		}
		
		// if returned in the form "mytemplate" (implies "stop") or "mytemplate:continue"
		if ( strlen( $templatename ) > 0 ) {
			return $templatename;
		}
		
		// if we got here, then there was no explicit return of true or false, nor a valid string.
		// Therefore we rely on the default_php_return parameter to guide what to return.
		return $params->get( 'default_php_return', 1) ? true : false;
	}
	
	/**
	 * prepare the $language, $language_code and $language_region variables
	 */
	
	function languages( $params ) {
		$opt_option			= $params->get( 'language_option', '0' );
		$opt_compare_strict	= $params->get( 'language_compare_strict', '1' );
		$opt_preferred		= trim( $params->get( 'language_preferred', '' ) );
		// for $language_preferred, order doesn't matter. MetaTemplate will just
		// look through the browser's list of languages one at a time, and
		// use the first one that also appears in $language_preferred.

		$language = '';
		$language_code = '';
		$language_region = '';
		$languages = explode(",",array_key_exists('HTTP_ACCEPT_LANGUAGE',$_SERVER) ? $_SERVER['HTTP_ACCEPT_LANGUAGE'] : '');


		if ($opt_option == 0) {
			// main browser lang
			if (count($languages)) {
				$language = JString::strtolower($languages[0]);
				$l = explode( ";", trim( $language ) );
				$language = @$l[0];
			}
		}

		if ($opt_option == 1) { // preferred language from list
			// want to go through each of the languages in the browser string, from the 1st one,
			// and see if any of these are in the list that the admin supplied.
			$preferred_languages = explode( ",", $opt_preferred );
			for ($i = 0 ; $i < count( $preferred_languages ); $i++) {
				$preferred_languages[$i] = trim( JString::strtolower( $preferred_languages[$i] ) );
			}

			for ($i = 0 ; $i < count( $languages ); $i++) {
				// first get rid of ";q=XX" suffixes 
				$l = explode( ";", trim( JString::strtolower( $languages[$i] )));
				$try_this = $l[0];
				preg_match( "/([a-z]+)-/", $try_this, $try_this_matches );
				if (
					// strict or not strict, both need this
					in_array($try_this, $preferred_languages)
					||
					// if not strict, try the browser "major" type against "preferred" ones
					( !$opt_compare_strict && count($try_this_matches) > 0 && in_array($try_this_matches[1], $preferred_languages) ) 

				) {
					$language = $try_this;
					break;
				}
			}
		}

		if ($opt_option == 2) {
			// The language of the Joomla front-end
			$langObj =& JFactory::getLanguage();
			$language = JString::strtolower($langObj->getTag());			
		}

		if ($language != '') {
			preg_match("/([a-z]+)(-([a-z]+))?/",$language,$language_matches);
			$language_code = $language_matches[1];
			if (count($language_matches) > 3) $language_region = $language_matches[3];
		}
				
		return array($language,$language_code,$language_region);
	}
	
	
	/**
	 * Set constants such as MM_LOGGED_IN, MM_NOT_LOGGED_IN etc.
	 */
	
	function setUserConstants( $user ) {
		$user_type			= JString::strtolower($user->usertype);
		$user_types			= array("Public Frontend", "Registered", "Author",
				"Editor", "Publisher", "Manager", "Administrator", "Super Administrator");

		foreach ($user_types as $u) {
			$constant = "MM_USER_" . strtoupper(str_replace(" ","_",$u));
			$constant_not = "MM_USER_NOT_" . strtoupper(str_replace(" ","_",$u));
			if (!defined($constant))		define($constant, ($user_type == JString::strtolower($u)));
			if (!defined($constant_not))	define($constant_not, ($user_type != JString::strtolower($u)));
		}
		if (!defined("MM_NOT_LOGGED_IN"))	define("MM_NOT_LOGGED_IN", ($user->id == 0));
		if (!defined("MM_LOGGED_IN"))		define("MM_LOGGED_IN", ! MM_NOT_LOGGED_IN);
	}
	
	
	
	function checkCookies( $params ) {
		$cookieset = $params->get( 'cookieset' );
		if ($cookieset == '' or $cookieset == "0" ) return true;
		switch( $cookieset ) {
			case 1:
			case 2:
			case 3:
			case 4:
				$cookie = JRequest::getInt('MT' . $cookieset, 0, 'cookie');
				if ($cookie) return true;
				return false;
			case 'sess_a':
			case 'sess_b':
			case 'sess_c':
			case 'sess_d':
				$session =& JFactory::getSession();
				$res = $session->get( $cookieset, null, 'metatemplate');
				if ( $res ) return true;
				return false;
		}
		return true;
	}
	
	
	
	function checkRandom( $params ) {
		$random = $params->get( 'random', '');
		if ( $random === '' or $random == '100' or (int)$random > 100) return true;
		if ( (int) $random <= 0 ) return false;
		$num = rand( 1, 100 );
		if ( $random <= $num ) return true;
		return false;
	}
	
	
	function locateGeoIPInclude($use_geoip) {
		// determine which file we are going to import, based on MetaTemplate parameter
		$geoIPDataFiles = array('','GeoIP.dat','GeoLiteCity.dat','GeoIPCity.dat');

		$target = $geoIPDataFiles[$use_geoip];
		$proposed_file = JPATH_SITE . DS . "administrator" . DS . "components" . DS . "com_metatemplate" . DS . "geoip" . DS . $target;
		
		if (is_file($proposed_file) && is_readable($proposed_file)) {
			return $proposed_file;
		}
	}
	
	
	function timezone_offset( $zone ) {
		if ( function_exists( 'date_offset_get' ) and function_exists( 'date_create' ) and function_exists( 'timezone_open' ) ) {
			$offset = date_offset_get( date_create( "now", timezone_open( $zone ) ) );
		} else {
			$old_tz = getenv('TZ');
			putenv("TZ=$zone");
			$offset = date('Z',$timestamp);
			putenv("TZ=$old_tz");
		}
    	return $offset;
	}

	function getUserIP() {
		if ( isset( $_SERVER ) ) {
			if ( isset( $_SERVER["HTTP_X_FORWARDED_FOR"] ) ) {
				$ip = $_SERVER["HTTP_X_FORWARDED_FOR"];
				if ( $ip != '' && JString::strtolower($ip) != 'unknown' ) {
					$addresses = explode( ',', $ip );
					return trim( $addresses[ count($addresses) - 1 ] ); // format is client1, proxy1, ... proxy(n-1), where proxy(n) is given remote address of request. 
				}
			}

			if (isset($_SERVER["HTTP_CLIENT_IP"]) && $_SERVER["HTTP_CLIENT_IP"] != '' )
				return $_SERVER["HTTP_CLIENT_IP"];

			return @$_SERVER["REMOTE_ADDR"];
		}

		if ( $ip = getenv( 'HTTP_X_FORWARDED_FOR' )) {
			if ( JString::strtolower($ip) != 'unknown' ) {
				$addresses = explode( ',', $ip );
				return trim( $addresses[ count($addresses) - 1 ] );
			}
		}

		if ($ip = getenv('HTTP_CLIENT_IP')) {
			return $ip;
		}

		return getenv('REMOTE_ADDR');
	}

	function convertToUtf8( &$geoip ) {
		if ($geoip == null) return;
		$attributes			= get_object_vars($geoip);
		foreach ($attributes as $key => $value) $geoip->$key = utf8_encode($value);
	}
	
}