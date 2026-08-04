// last selected Tab
var old_tab = null;
// styles for events
var styles = {
  'over' : ['#ccc', 'pointer','rgb(0,0,0)'],
  'out'  : ['#ECE9D5', 'auto','rgb(0,0,0)'],
  'click': ['rgb(255,255,255)', 'default','#222']
};

// handler for Tabs
function selTab( tab, type_select )
{
  // method ignore for select Tab
  if (tab.className != 'sel-tabs')
  {
    with (tab.style)
    {
      if (type_select == 1) // onMouseOver
      {
        // set background
        backgroundColor = styles['over'][0];
        // set cursor type
        cursor = styles['over'][1];
        // set color
        color  = styles['over'][2];
      }
      else if (type_select == 2)  // onClick
      {
        if (old_tab)
        {
          // unset of class name
          old_tab.className = '';
          // reconstruction of default style
          selTab( old_tab, 0 );
        }
        // set class name (for the selected Tab)
        tab.className = 'sel-tabs';
        // set background
        backgroundColor = styles['click'][0];
        // set cursor type
        cursor = styles['click'][1];
        // set color
        color  = styles['click'][2];
        // save select tab
        old_tab = tab;
      }
      else // onMouseOut
      {
        // set background
        backgroundColor = styles['out'][0];
        // set cursor type
        cursor = styles['out'][1];
        // set color
        color  = styles['out'][2];
      }
    }
  }
}