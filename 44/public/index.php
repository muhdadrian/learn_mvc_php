<?php
if(!session_id())//if in our apps, there's no session detection, then execute the session
{
	session_start();
}//you can ignore the {} if there's only a line of code like session_start();
require_once '../app/init.php';

$app = new App;

//1st, we must execute the session to access the $_SESSION. We start the session in this file

//2nd, go to views/students/index.php

//3rd, to set the Flasher::flash(), we set at its controller -- controllers/Students.php

//4th, to test if the data failed to be added made the public function addStudentData in Students_model.php empty by commenting them.