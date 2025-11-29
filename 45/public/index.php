<?php
if(!session_id())
{
	session_start();
}
require_once '../app/init.php';

$app = new App;

//1st, we are going to add delete button. Go to views/students/index.php

//2nd, switch the detail to the bottom of delete. Go tp 46