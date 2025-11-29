<?php
if(!session_id())
{
	session_start();
}
require_once '../app/init.php';

$app = new App;

//1st, go to views/students/index.php. We make a new button at A.

//2nd, after adding button addons, try to check the new button in the browser. 

//3rd, go to controllers/Students.php. We make a new method

//4th, we make a new method of findStudentData at Students_model.php

//5th, go to browser. Type sarah name, and sarah data will appear. It's done.