<?php
/**
 * Rule View for MetaTemplate Component
 * 
 * @package    MetaTemplate
 * @subpackage Components
 * @license		GNU/GPL
 * @copyright	Copyright (C) 2010 Brandon IT Consulting. All rights reserved.
 */

// No direct access
defined( '_JEXEC' ) or die( 'Restricted access' );

jimport( 'joomla.application.component.view' );

/**
 * Rule Editing View
 *
 * @package    MetaTemplate
 * @subpackage Components
 */
class MetatemplateViewRule extends JView
{
	/**
	 * display method of Rule view
	 * @return void
	 **/
	function display($tpl = null)
	{
		//get the rule

		$data						=& $this->get('Data');
		$templates					=& $this->get('Templates');
		$defaultTemplate			=& $this->get('DefaultTemplate');
		$systemAssignedTemplates	=& $this->get('SystemAssignedTemplates');
		
		$isNew		= ($data->id < 1);

		$lists		= array();

		$text		= $isNew ? JText::_( 'New' ) : JText::_( 'Edit' );
		JToolBarHelper::title(   JText::_( 'MetaTemplate Rule' ).': <small><small>[ ' . $text.' ]</small></small>' );
		JToolBarHelper::customX( 'duplicate', 'copy.png', 'copy_f2.png', 'Save Copy', false, true );
		JToolBarHelper::save();
		JToolBarHelper::apply();
		if ($isNew)  {
			JToolBarHelper::cancel( );
		} else {
			// for existing items the button is renamed `close`
			JToolBarHelper::cancel( 'cancel', 'Close' );
		}

		JFilterOutput::objectHTMLSafe( $data ); // escape values for display

		// build the html select list
		$lists['published'] 		= JHTML::_('select.booleanlist',  'published', 'class="inputbox"', $data->published );

		$file 						= JPATH_COMPONENT.DS.'models'.DS.'rule.xml';
		$params 					= new JParameter( $data->params, $file );
		$this->assignRef( 'params',		$params );

		// trigger plugin to get more parameters. We have to send the current parameters in order to render any extra forms.

		JPluginHelper::importPlugin( 'metatemplate' );		
		$app						= &JFactory::getApplication();
		$extra_params				= $app->triggerEvent('onDisplayMetaTemplateForm', array( &$data->params ));
		
		$lists['plugin_info']		= $app->triggerEvent('metaTemplatePluginVersion', null);
		
		$types = array();
		$types[] = JHTML::_('select.option',  0, 'false' );
		$types[] = JHTML::_('select.option',  1, 'true' );
		
		$lists['default_php_return'] 	= JHTML::_('select.radiolist',
			$types,
			'params[default_php_return]',
			'class="inputbox" ',
			'value',
			'text',
			(trim($data->rule) == '' ? 1: $params->get( 'default_php_return', 0 ) ),
			'params_default_php_return'
		 );
		
		
		/* 
		 * Each element of the $extra_params array will be an array of arrays with 3 elements:
		 * ['params'] the JParameter object, constructed as above,
		 * ['section'] the section in the params file to use (allows more than 1 per file).
		 * ['title'] title of the rules. Will be translated.
		 * The actual parameters will get stored in the main $params object in the database for this rule.
		 * This is triggered in the tmp/form.php: ...params->render( 'params', 'section')
		 */
		$this->assignRef( 'extra_params', $extra_params );
		
		$no_usergroups				= ($params->get('logged_in_users') != "3");
		$no_succeed_redirect		= ($params->get('succeed_rule') != "2");
		$no_fail_redirect			= ($params->get('fail_rule') != "2");
		
		$this->assignRef('lists',					$lists);
		$this->assignRef('templates',				$templates);
		$this->assignRef('defaultTemplate', 		$defaultTemplate );
		$this->assignRef('systemAssignedTemplates',	$systemAssignedTemplates);
		$this->assignRef('data',					$data);
		$this->assignRef('no_usergroups',			$no_usergroups);
		$this->assignRef('no_succeed_redirect',		$no_succeed_redirect);
		$this->assignRef('no_fail_redirect',		$no_fail_redirect);
		
		
		/*
		 * get the app version
		 */
		
		$parser =& JFactory::getXMLParser('Simple');
		// define the path to the XML file
		$pathToXML_File = JPATH_ADMINISTRATOR.DS.'components'.DS.'com_metatemplate'. DS.'manifest.xml';
		// parse the XML
		$parser->loadFile($pathToXML_File);
		$document =& $parser->document;
		// get the version tag
		$version =& $document->version[0];
		$this->assignRef('version',		$version);
		$creationdate =& $document->creationDate[0];
		$this->assignRef('creationdate',		$creationdate);
		
		JHTML::_('behavior.tooltip');

		parent::display($tpl);
	}
	
	
	function helpText() {
		$css = ".mono { 
		  font-family: 'Courier New', Courier, mono;
		  font-weight: bold; }"; 

		$doc = & JFactory::getDocument(); 
		$doc->addStyleDeclaration($css);
		return JText::_('Create some PHP code to determine which template should be used. Once the script has decided which template to display, "return" values as shown below. For more help and recipes, see the MetaTemplate and JomGenius home pages. e.g.') .
		'<pre>
/* rule succeeded: */
return true;
/* rule failed: */
return false;
/* rule succeeded. Use template "Beez" and quit processing: */
return "beez";
/* rule succeeded. Use "beez", and continue to next rule: */
return "beez:continue";

if ( MM_NOT_LOGGED_IN )
    return "beez";
if ( MM_LOGGED_IN )
    return "ja_purity";
if ( $core_genius->inTimeSpan( "Wed 09:00 - Thu 23:00" ) )
    return true; // ' . JText::_('Weekly time span') .'
if ( $core_genius->inTimeSpan( "22:00 - 06:00" ) )
    return true;  // ' . JText::_('Daily time span') .'
if ( MM_DAY_OF_WEEK == 1 )
    return "rt_versatility"; // ' . JText::_('Monday is &quot;1&quot;') .'
if ( MM_DAY_OF_MONTH == 1 )
    return true; // ' . JText::_('only show on 1st day of every month') .'
if ( MM_MONTH == 5 )
    return "rt_versatility"; // ' . JText::_('only show during month of May') .'
if ( MM_YEAR == 2010 )
    return "ja_purity"; // ' . JText::_('only show during year 2010') .'
if ( MM_HOUR >= 9 && MM_HOUR < 17 )
    return "ja_purity"; // ' . JText::_('9AM-4:59:59PM daily') .'
if ( MM_TIME >= 93010 && MM_TIME <= 171500)
    return "rt_versatility"; // ' . JText::_('09:30:10 to 17:15:00 daily') .'
if ( MM_DATE >= 20090101 && MM_DATE <= 20090723)
    return false; // ' . JText::_('1 Jan 2009 to 23 July 2009') .'

if ( $fromCountryId == "US" )
    return "beez";
if ( $fromCountryId == "GB" )
    return "ja_purity";
if ( $fromCountryId == "NL" )
    return "rt_versatility";
if ( $fromCountryName == "New Zealand" )
    return "beez";</pre>
		<p>' . JText::_('You have access to the following PHP variables:') .'
			<ul>
			<li><b>$get</b> - ' . JText::_('the GET variables. Use get instead of _GET because get will contain get Itemid, get view, get option etc even when these were not directly requested by the browser. e.g. on the front page component, get view equals frontpage whereas _GET view will be null.') .'</li>
			<li><b>$fromCountryId</b> - ' . JText::_('the upper-case 2-letter ISO country code (e.g. GB, US, FR, DE)') .'</li>
			<li><b>$fromCountryName</b> - ' . JText::_('the official ISO country name') .'</li>
			<li><b>$geoip</b> - ' . JText::_('if you have enabled GeoLiteCity or GeoIPCity, a record containing the following items:') .'</li>
			<ul>
			<li><b>$geoip-&gt;country_name</b> - ' . JText::_('full country name, as above') .'</li>
			<li><b>$geoip-&gt;country_code</b> - ' . JText::_('2-letter ISO country code, as above') .'</li>
			<li><b>$geoip-&gt;country_code3</b> - ' . JText::_('3-letter ISO country code (e.g. GBR, USA, FRA, DEU)') .'</li>
			<li><b>$geoip-&gt;region</b> - ' . JText::_('2-letter code. For US/Canada, ISO-3166-2 code for the state/province name, e.g. &quot;GA&quot; (Georgia, USA). Outside of the US and Canada, FIPS 10-4 code, e.g. &quot;M9&quot; (Staffordshire, UK)') .'</li>
			<li><b>$geoip-&gt;city</b> - ' . JText::_('full city name') .'</li>
			<li><b>$geoip-&gt;postal_code</b> - ' . JText::_('For US, Zipcodes; for Canada, postal codes. Available for about 56% of US GeoIP Records. More info.') . '</li>
			<li><b>$geoip-&gt;latitude</b></li>
			<li><b>$geoip-&gt;longitude</b></li>
			<li><b>$geoip-&gt;dma_code</b> - ' . JText::_('3-digit DMAMetro code (US only)') .'</li>
			<li><b>$geoip-&gt;area_code</b> - ' . JText::_('3-digit telephone prefix (US Only)') .'</li>
			</ul>
			<li><b>$Itemid</b> - ' . JText::_('the Itemid of the main component on the page') .'</li>
			<li><b>$option</b> - ' . JText::_('the option of the main component on the page (e.g. com_content)') .'</li>
			<li><b>$view</b> - ' . JText::_('the view of the main component on the page (e.g. article)') .'</li>
			<li><b>$id</b> - ' . JText::_('the id of the item in the main component on the page (e.g. 24:content-layouts)') .'</li>
			<li><b>$db</b> - ' . JText::_('in case you want to query the database for anything (for experts!)') .'</li>
			<li><b>$language</b> - ' . JText::_('a lower-case language code. By default this returns the default language of the web visitor&rsquo;s browser, but can alternatively return the language code of the Joomla front-end, or intelligently find the best match between a user&rsquo;s browser languages and a list of languages that you provide. Typical language strings returned include: en, en-gb, en-us, fr, de and many others.') .'</li>
			<li><b>$language_code</b> - ' . JText::_('the 2-letter language code without region (lower case) e.g. en') .'</li>
			<li><b>$language_region</b> - ' . JText::_('if it exists, the 2-letter region code (lower case). e.g. if $language is en-us, $languagecode is en and $languageregion is us. Having them in separate variables like this makes it easier to put into MetaTemplate rules.') .'</li>
			<li><b>$user</b> - ' . JText::_('information about the user, if they are logged in....') .'</li>
			<ul>
			<li><b>$user-&gt;id</b> - ' . JText::_('If 0, the user is not logged in') . '</li>
			<li><b>$user-&gt;name</b></li>
			<li><b>$user-&gt;username</b></li>
			<li><b>$user-&gt;email</b></li>
			<li><b>$user-&gt;usertype</b> - ' . JText::_('e.g. &quot;&quot; or &quot;Public Frontend&quot; means not logged in (test for both), otherwise &quot;Registered&quot;, &quot;Author&quot;, &quot;Editor&quot;, &quot;Publisher&quot;, &quot;Manager&quot;, &quot;Administrator&quot; or &quot;Super Administrator&quot;') .'</li>
			<li><b>$user-&gt;registerDate</b> - ' . JText::_('e.g. 2007-05-17 01:25:52') .'</li>
			<li><b>$user-&gt;lastvisitDate</b> - ' . JText::_('e.g. 2007-11-02 18:51:29') .'</li>
			</ul>

			</ul>
			</p>
			<p>
					' . JText::_('Note: $fromCountryName and $fromCountryId will only be available if you have one of the Enable GeoIP options selected above, and if you have one of the GeoLite Country, GeoIP Country, GeoLiteCity or GeoIPCity databases installed (see Maxmind, direct GeoLite Country download, or direct GeoLite City download)') .'
					</p>
	<p><b>CONSTANTS:</b> These constants can be used in your rules just like variables, except they don&rsquo;t need a "$" in front of them.</p>
	<ul>
	<li>Time and Date related. These constants are calculated according to the time zone set in the time zone drop-down in MetaTemplate. If you choose your nearest region/city with the time zone drop-down, then the times and dates also respect daylight savings time.                
	<ul>
	<li><span class="mono">MM_DAY_OF_WEEK</span> – 0=Sunday, 6=Saturday </li>
	<li><span class="mono">MM_DAY_OF_MONTH</span> – 1 to 31 </li>
	<li><span class="mono">MM_MONTH</span> – 1-12 </li>
	<li><span class="mono">MM_YEAR</span> – YYYY format </li>
	<li><span class="mono">MM_HOUR</span> – 0-23 </li>
	<li><span class="mono">MM_MINUTE</span> – 0-59 </li>
	<li><span class="mono">MM_SECOND</span> – 0-59 </li>
	<li><span class="mono">MM_TIME</span> – this is presented as a 24-hour clock number, including seconds, but without “:” characters. e.g. 10:11:59 AM = “101159”, 15:29 (3:29 PM) = “152900”. This makes it easy to use a template between two times of day, e.g. <span class="mono">if (MM_TIME &gt;= 101159 && MM_TIME &lt;= 152900) return 101;</span> </li>
	<li><span class="mono">MM_DATE</span> – this is presented as a YYYYMMDD number e.g. 25th Dec 2008 = 20081225. This makes it easy to use a template between two dates, e.g. between 1st and 24th May 2009 (inclusive): <span class="mono">if (MM_DATE &gt;= 20090501 && MM_DATE &lt;= 20090524) return "ja_purity";</span> </li>
	</ul>
	</li>
	<li>User/group related. These make it as easy as possible to make rules based on what group a logged-in user is a member of.                
	<ul>
	<li><span class="mono">MM_LOGGED_IN</span> – true if the user is logged in, no matter what group thay are part of </li>
	<li><span class="mono">MM_NOT_LOGGED_IN</span> – true if the user is not logged in </li>
	<li><span class="mono">MM_USER_REGISTERED</span> / <span class="mono">MM_USER_NOT_REGISTERED</span> – true if the user is logged in and a member (or NOT) of the “Registered” group </li>
	<li><span class="mono">MM_USER_AUTHOR</span> / <span class="mono">MM_USER_NOT_AUTHOR</span> – true if the user is logged in and a member (or NOT) of the “Author” group </li>
	<li><span class="mono">MM_USER_EDITOR</span> / <span class="mono">MM_USER_NOT_EDITOR</span> – true if the user is logged in and a member (or NOT) of the “Editor” group </li>
	<li><span class="mono">MM_USER_PUBLISHER</span> / <span class="mono">MM_USER_NOT_PUBLISHER</span> – true if the user is logged in and a member (or NOT) of the “Publisher” group </li>
	<li><span class="mono">MM_USER_MANAGER</span> / <span class="mono">MM_USER_NOT_MANAGER</span> – true if the user is logged in and a member (or NOT) of the “Manager” group </li>
	<li><span class="mono">MM_USER_ADMINISTRATOR</span> / <span class="mono">MM_USER_NOT_ADMINISTRATOR</span> – true if the user is logged in and a member (or NOT) of the “Administrator” group </li>
	<li><span class="mono">MM_USER_SUPER_ADMINISTRATOR</span> / <span class="mono">MM_USER_NOT_SUPER_ADMINISTRATOR</span> – true if the user is logged in and a member (or NOT) of the “Super Administrator ” group </li>
	</ul>
	</li>
	</ul>
';
		
	}
}