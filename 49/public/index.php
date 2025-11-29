<?php
if(!session_id())
{
	session_start();
}
require_once '../app/init.php';

$app = new App;

//1st, go to views/students/index.php. Go to edit link. 

//2nd, go to script.js. Make id const. 

//3rd, to test the code. Open the console in browser and try to click the edit button, each id will appear in the console. Now we already get the id. Comment the console.log. We want to execute our ajax now.

//4th, go to controllers/Students.php. We add a new method at the bottom. When we click the edit button, it will return error as the ok in echo 'ok' (Students.php) is not json, but str.

//5th, now change from echo 'ok' to echo $_POST. Now, when you click, the edit button in the browser, the id no will be printed in the console. It means the ajax is now working well. Go to 50.