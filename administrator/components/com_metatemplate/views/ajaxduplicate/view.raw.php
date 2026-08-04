<?php
/**
 * Ajax Duplicate View for MetaTemplate Component
 * 
 * @package		MetaTemplate
 * @subpackage	Components
 * @license		GNU/GPL
 * @copyright	Copyright (C) 2010 Brandon IT Consulting. All rights reserved.
 */

// no direct access
defined('_JEXEC') or die('Restricted access');

jimport('joomla.application.component.view');

define( 'METATEMPLATE_OK', 0 );
define( 'METATEMPLATE_INVALID_SOURCE_FOLDER', 1 );
define( 'METATEMPLATE_NO_SOURCE_XML', 2 );
define( 'METATEMPLATE_DESTINATION_FOLDER_EXISTS', 3 );
define( 'METATEMPLATE_ERROR_COPYING', 4 );
define( 'METATEMPLATE_ERROR_EDITING_DESTINATION_XML', 5 );
define( 'METATEMPLATE_INVALID_SOURCE', 6 );
define( 'METATEMPLATE_INVALID_TOKEN', 7 );

class MetatemplateViewAjaxduplicate extends JView
{

	function display() {
		// echo '<?xml version="1.0" encoding="UTF-8" ' . '?' . '>'."\n";
		// echo "this is the response";
		
		if (! JRequest::checkToken() ) return METATEMPLATE_INVALID_TOKEN;
		
		$app_params			=& JComponentHelper::getParams( 'com_metatemplate' );
		$suffix 			= trim(   $app_params->get( 'suffix', '_new' ) );
		
		$names				= JRequest::getVar( 'template_id' );
		$names				= explode('##', $names);
		if ( !is_array($names) or count($names) < 2 ) {
			return METATEMPLATE_INVALID_SOURCE;
		}
		
		$old_folder_name	= $names[0];
		array_shift( $names );
		$old_internal_name	= implode( '##', $names );

		$counter			= '';
		
		// remove previous suffix from old folder name
		$matches			= null;
		$has_suffix = preg_match( '#' . $suffix . '([0-9]*)$#', $old_folder_name, $matches);
		
		if ($has_suffix) {
			$counter		= $matches[1];
			$base			= preg_replace( '#' . $suffix . '[0-9]*$#', '', $old_folder_name);
		} else {
			$base			= $old_folder_name;
		}
		
		// remove previous suffix from old internal name
		$matches			= null;
		$has_suffix			= preg_match( '#' . $suffix . '([0-9]*)$#', $old_internal_name, $matches);
		
		if ($has_suffix) {
			$counter		= $matches[1];
			$base_internal	= preg_replace( '#' . $suffix . '[0-9]*$#', '', $old_internal_name);
		} else {
			$base_internal	= $old_internal_name;
		}
		
		
		$template_path		= JPATH_ROOT . DS . 'templates' . DS;
		
		while( JFolder::exists( $template_path . $base . $suffix . $counter ) ) {
			$counter++;
			if ($counter > 1000) break;
		}
		
		$new_folder_name	= $base . $suffix . $counter;
		$new_internal_name	= $base_internal . $suffix . $counter;
		
		
		//echo "$old_internal_name $new_internal_name $old_folder_name $new_folder_name "; return;
		
		echo MetatemplateViewAjaxduplicate::duplicate( $old_folder_name, $old_internal_name, $new_folder_name, $new_internal_name );
	}
	
	function duplicate( $old_folder_name, $old_internal_name, $new_folder_name, $new_internal_name) {
		
		jimport('joomla.filesystem.file');
		jimport('joomla.filesystem.folder');
		
		$template_path = JPATH_ROOT . DS . 'templates' . DS;
		
		$from = $template_path . $old_folder_name;
		$to = $template_path . $new_folder_name;
		
		if ($old_folder_name == '') {
			return METATEMPLATE_INVALID_SOURCE_FOLDER;
		}
		if (! JFolder::exists( $from ) ) {
			return METATEMPLATE_INVALID_SOURCE_FOLDER;
		}
		if (JFolder::exists( $to ) ) {
			return METATEMPLATE_DESTINATION_FOLDER_EXISTS;
		}
		$ok = JFolder::copy( $from, $to, null, false ); // false = do not force; raise error if already exists
		if ( $ok !== true ) {
			// return an error code...
			return METATEMPLATE_ERROR_COPYING;
		}
		
		// now make an edit to the xml file, with the new name
		$error = MetatemplateViewAjaxduplicate::changeXML( $to, $old_internal_name, $new_internal_name );
		if ($error) {
			return $error;
		}
		
		// now do a global search and replace for the old string
		MetatemplateViewAjaxduplicate::searchAndReplaceOldTemplateName( $to, $old_folder_name, $new_folder_name );
		
		// and copy language files
		MetatemplateViewAjaxduplicate::duplicateLanguageFiles( $old_folder_name, $new_folder_name );
		
		
		return METATEMPLATE_OK . "##" . $old_folder_name . '##' . $new_folder_name . '##' . $new_internal_name;
	}
	
	/**
	 * Searches for the string $oldname anywhere in any text files in the copied template. If it finds
	 * that string, delimited by non-allowed characters, replaces it with the new version, and saves the file.
	 * Allowable characters in a template folder name: JString::strtolower( str_replace( ' ', '_', $row->name ) );
	 * I simply search for the string, delimited on both sides by anything other than [0-9a-z_]. It
	 * need not be the same on both sides.
	 */
	function searchAndReplaceOldTemplateName( $path, $oldname, $newname ) {
		$files = JFolder::files($path, '.', true, true );
		$quoted_oldname = preg_quote( $oldname );
		
		foreach( $files as $file ) {
			if (! preg_match( '#\.(png|PNG|jpg|JPG|jpeg|JPEG|ico|ICO|gif|GIF|psd|PSD|aiff|AIFF|mp3|MP3|wav|WAV|swf|SWF|fla|FLA)$#', $file ) ) {
				$contents = JFile::read( $file );
				$count = 0;
				// we allow _ as a possible prefix, in order to allow changes to en-GB_tpl_NAME.ini
				$edited = preg_replace( '#([^a-z0-9])' . $quoted_oldname . '([^a-z0-9_])#', '$1' . $newname . '$2', $contents, -1, $count );
				if ( $count ) {
					JFile::write( $file, $edited );
				}
			}
		}
	}

	function duplicateLanguageFiles( $oldname, $newname ) {
		$languages_path = JPATH_ROOT . DS . 'language';
		$admin_languages_path = JPATH_ROOT . DS . 'administrator' . DS . 'language';
		
		$end_of_string = '\.tpl_' . preg_quote( $oldname ) . '\.ini$';
		$files = JFolder::files( $languages_path, $end_of_string, true, true );
		$admin_files = JFolder::files( $admin_languages_path, $end_of_string, true, true );
		
		foreach( $files as $file ) {
			JFile::copy( $file, preg_replace( '#(' . $end_of_string . ')$#', '.tpl_' . $newname . '.ini', $file ) );
		}
		
		foreach( $admin_files as $file ) {
			JFile::copy( $file, preg_replace( '#(' . $end_of_string . ')$#', '.tpl_' . $newname . '.ini', $file ) );
		}
	}

	/**
	 * There's a problem with the SimpleXMLParser, in that:
	 * (i) it maps all entity names to lower case,
	 * (ii) it changes CDATA sections to HTML entities instead, which can mess things up in Joomla.
	 * Therefore we only edit using the XML parser as a last resort.
	 * Our first approach is to find <name>THE NAME</name> and do a search-and-replace. If that does
	 * not return 1 replacement, then we do it the XML way and suffer the consequences.
	 */
	function changeXML( $to, $old_internal_name, $new_internal_name ) {

		$templateDetails = $to . DS . 'templateDetails.xml';

		$quoted_old_internal_name = preg_quote( $old_internal_name );

		$contents = JFile::read( $templateDetails );
		$count = 0;
		$edited = preg_replace( '#<name>\s*' . $quoted_old_internal_name . '\s*</name>#', '<name>' . $new_internal_name . '</name>', $contents, -1, $count );
		
		if ( $count == 1 ) { /* we succeeded! */
			
			JFile::write( $templateDetails, $edited );
			return METATEMPLATE_OK;
			
		} else {
			
			$parser =& JFactory::getXMLParser('Simple');
			if ( ! $parser ) return METATEMPLATE_ERROR_EDITING_DESTINATION_XML;
		
		
			$parser->loadFile( $templateDetails );
		
			$root =& $parser->document;
			if ( ! $root ) {
				return METATEMPLATE_ERROR_EDITING_DESTINATION_XML;
			}

			$name =& $root->name;
			if ( ! $name or ! is_array( $name ) or count($name) != 1 ) {
				return METATEMPLATE_ERROR_EDITING_DESTINATION_XML;
			}

			$name[0]->setData( $new_internal_name );
		
			$xmlString = '<?xml version="1.0" encoding="UTF-8" ' .'?' . '>' ."\n". $root->toString();
			$ok = JFile::write( $templateDetails, $xmlString );
			// when using FTP, returns true/false, otherwise returns number of bytes written.
			if ($ok === true or $ok > 0 ) return METATEMPLATE_OK;
		
			return METATEMPLATE_ERROR_EDITING_DESTINATION_XML;
		}
	}
}