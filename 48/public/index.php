<?php
if(!session_id())
{
	session_start();
}
require_once '../app/init.php';

$app = new App;

//1st, go to script.js and do the adjustment for the add and edit label to be displayed in the flash message in browser

//2nd, in students/index.php go to the div at the bottom with class modal-footer and take the button with type submit. We want to change the button name for add if add and for edit if edit

//3rd, we'll use ajax in 49