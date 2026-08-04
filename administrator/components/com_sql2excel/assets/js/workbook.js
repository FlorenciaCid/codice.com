function addWS()
{
	moveOptions(document.adminForm.available_worksheets, document.adminForm.selected_worksheets,1);
	check_ws_req();
	return false;
}

function remWS()
{
	moveOptions(document.adminForm.selected_worksheets, document.adminForm.available_worksheets,0);
	//sortWSList();
	sortSelect(document.adminForm.available_worksheets);
	check_ws_req();
	return false;
}

function check_ws_req()
{
	var elem = document.adminForm.selected_worksheets;
	var str="";
	if ( elem.length == 0 ) {
		str = requiredField;
	}
	divH = document.getElementById("ws_req_div");
	divH.innerHTML=str;
}


function addOption(theSel, theText, theValue, checkSheet)
{

  if ( checkSheet == 1 ) {
	var selLength = theSel.length;
  	for(i=selLength-1; i>=0; i--)
	{
		var sheetID = theSel.options[i].value;
		if ( trim(sheetNames[theValue].toLowerCase()) == trim(sheetNames[sheetID].toLowerCase()) ) {
			alert("ERROR: Another Worksheet has the same Sheet Names : " + trim(sheetNames[theValue]) + "\n\nPlease rename the Sheet Name for the Worksheet(s) so that they are unique");
			return;
		}
	}
  }
  
  var newOpt = new Option(theText, theValue);
  var selLength = theSel.length;
  theSel.options[selLength] = newOpt;
}

function deleteOption(theSel, theIndex)
{ 
  var selLength = theSel.length;
  if(selLength>0)
  {
    theSel.options[theIndex] = null;
  }
}

function moveOptions(theSelFrom, theSelTo, checkSheets)
{
  
  var selLength = theSelFrom.length;
  var selectedText = new Array();
  var selectedValues = new Array();
  var selectedCount = 0;
  
  var i;
  
  // Find the selected Options in reverse order
  // and delete them from the 'from' Select.
  for(i=selLength-1; i>=0; i--)
  {
    if(theSelFrom.options[i].selected)
    {
      selectedText[selectedCount] = theSelFrom.options[i].text;
      selectedValues[selectedCount] = theSelFrom.options[i].value;
      deleteOption(theSelFrom, i);
      selectedCount++;
    }
  }
  
  // Add the selected text/values in reverse order.
  // This will add the Options to the 'to' Select
  // in the same order as they were in the 'from' Select.
  for(i=selectedCount-1; i>=0; i--)
  {
    addOption(theSelTo, selectedText[i], selectedValues[i], checkSheets);
  }
  
  return false;
}

// sort function - ascending (case-insensitive)
function sortFuncAsc(record1, record2) {
            var value1 = record1.optText.toLowerCase();
            var value2 = record2.optText.toLowerCase();
            if (value1 > value2) return(1);
            if (value1 < value2) return(-1);
            return(0);
}

// sort function - descending (case-insensitive)
function sortFuncDesc(record1, record2) {
            var value1 = record1.optText.toLowerCase();
            var value2 = record2.optText.toLowerCase();
            if (value1 > value2) return(-1);
            if (value1 < value2) return(1);
            return(0);
}

function sortSelect(selectToSort, ascendingOrder) {
	if (arguments.length == 1) ascendingOrder = true;    // default to ascending sort

	// copy options into an array
	var myOptions = [];
	for (var loop=0; loop<selectToSort.options.length; loop++) {
                myOptions[loop] = { optText:selectToSort.options[loop].text, optValue:selectToSort.options[loop].value };
	}

	// sort array
	if (ascendingOrder) {
                myOptions.sort(sortFuncAsc);
            } else {
                myOptions.sort(sortFuncDesc);
            }

            // copy sorted options from array back to select box
            selectToSort.options.length = 0;
            for (var loop=0; loop<myOptions.length; loop++) {
                var optObj = document.createElement('option');
                optObj.text = myOptions[loop].optText;
                optObj.value = myOptions[loop].optValue;
                selectToSort.options.add(optObj);
            }
}
        
function moveUpList(listField) {
   if ( listField.length == -1) {  // If the list is empty
      return false;
   } else {
      var selected = listField.selectedIndex;
      if (selected == -1) {
         alert("You must select a Worksheet to be moved!");
      } else {  // Something is selected
         if ( listField.length == 0 ) {  // If there's only one in the list
            alert("There is only one Worksheet!\nThe one Worksheet will remain in place.");
         } else {  // There's more than one in the list, rearrange the list order
            if ( selected == 0 ) {
               alert("The first Worksheet in the list cannot be moved up.");
            } else {
               // Get the text/value of the one directly above the hightlighted entry as
               // well as the highlighted entry; then flip them
               var moveText1 = listField[selected-1].text;
               var moveText2 = listField[selected].text;
               var moveValue1 = listField[selected-1].value;
               var moveValue2 = listField[selected].value;
               listField[selected].text = moveText1;
               listField[selected].value = moveValue1;
               listField[selected-1].text = moveText2;
               listField[selected-1].value = moveValue2;
               listField.selectedIndex = selected-1; 
            }  
         }  
      } 
   }  
   return false;
}

function moveDownList(listField) {
   if ( listField.length == -1) {  // If the list is empty
      return false;
   } else {
      var selected = listField.selectedIndex;
      if (selected == -1) {
         alert("You must select a Worksheet to be moved!");
      } else {  // Something is selected
         if ( listField.length == 0 ) {  // If there's only one in the list
            alert("There is only one Worksheet!\nThe one Worksheet will remain in place.");
         } else {  // There's more than one in the list, rearrange the list order
            if ( selected == listField.length-1 ) {
               alert("The last Worksheet in the list cannot be moved down.");
            } else {
               // Get the text/value of the one directly below the hightlighted entry as
               // well as the highlighted entry; then flip them
               var moveText1 = listField[selected+1].text;
               var moveText2 = listField[selected].text;
               var moveValue1 = listField[selected+1].value;
               var moveValue2 = listField[selected].value;
               listField[selected].text = moveText1;
               listField[selected].value = moveValue1;
               listField[selected+1].text = moveText2;
               listField[selected+1].value = moveValue2;
               listField.selectedIndex = selected+1; 
            }  
         }  
      }  
   }  
   return false;
}

function Right(str, n) {
	if (n <= 0)
		return "";
	else if (n > String(str).length)
		return str;
	else {
		var iLen = String(str).length;
		return String(str).substring(iLen, iLen - n);
	}
}
