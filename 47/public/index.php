<?php
if(!session_id())
{
	session_start();
}
require_once '../app/init.php';

$app = new App;

//1st, go to views/students/index.php. We need to add edit button. Copy the detail button link (<a></a>). Paste in the middle of detail and delete button.

//2nd, we make a js file in public/js. Make a new file called script.js. We call the file at views/templates/footer.php. To test if our js is already working, type console.log("ok");, and then open the console in browser

//3rd, now if we click the edit button, the label will display Edit Student Data, likewise whenever we click add student data, the edit label still there. We add to the class 'addDataButton' at the top of the students/index.php. For further js code go to 48