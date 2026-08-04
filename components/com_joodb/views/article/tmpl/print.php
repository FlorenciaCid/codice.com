<?php // no direct access
defined('_JEXEC') or die('Restricted access');

	// print out the whole text
	$pagetext = JoodbHelper::parseTemplate($this->joobase,$this->joobase->tpl_print,$this->item,$this->param);
	// replace wildcards with page navigation elements
	preg_match_all('/\{joodb ([^}]+)\}/U',$pagetext, $matches);
   	foreach( $matches[1] as $wildcard ) {
			$pagetext = str_replace("{joodb ".$wildcard."}","",$pagetext);
	}
	echo $pagetext;


?>


