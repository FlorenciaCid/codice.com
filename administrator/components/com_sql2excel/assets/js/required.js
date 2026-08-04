/*
 * @component SQL 2 Excel Component
 * @copyright Copyright (C) Joomla-R-Us, joomla-r-us.com
 * @license http://www.gnu.org/licenses/gpl-3.0.html GNU/GPLv3
 */ 

var requiredField = "&nbsp;&nbsp;<img src=\"components/com_sql2excel/assets/images/required.gif\" alt=\"Required\">";

function check_required(divID, elem, notVal ) {
	var divH = document.getElementById(divID);
	if ( divH ) {
		var str = "";
		var elemStr = trim(elem.value);
		
		if(typeof(notVal) != "undefined"){ 			
			if ( elemStr == notVal ) {
				str = requiredField;
			}
			
		} else {		
			if ( elemStr.length == 0 ) {
				str = requiredField;
			}
		}
		divH.innerHTML = str;
	}
}


function trim(stringToTrim) {
	return stringToTrim.replace(/^\s+|\s+$/g,"");
}