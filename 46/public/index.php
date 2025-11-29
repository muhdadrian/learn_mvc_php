<?php
if(!session_id())
{
	session_start();
}
require_once '../app/init.php';

$app = new App;

//1st, change the delete color in views/students/index.php

//2nd, when you click the delete button in the browser, look at the URL. There's a delete with id (to redirect to controller/students with delete method). But we are yet have delete method. 

//3rd, before we execute the delete, we provide the confirmation to the user 1st. Now we add onclick at views/students/index.php. Try to click the delete button, a confirmation message will appear. For better display, we can use sweet alert plugin.

//4th, now we make the method in controllers/Students.php.

//5th, make a new method in models/Students_model.php