<?php
if(!session_id())
{
	session_start();
}
require_once '../app/init.php';

$app = new App;

//1st, in script.js copy and paste the document.getElementById("name").value = data.name; for matric etc

//2nd, we need to fix the Edit Data button in the form. When we clicked it, it will add a new student data. Go to views/students/index.php, and check the form. The students/add after the php tag in modal-body div class, will automatically add the data (due to the form action). We need to change it. Go to script.js

//3rd, in script.js, check A.

//4th, we add input in form at A

//5th, back to script.js at B

//6th, we go to Students.php and we make a new method at A

//7th, we make the editStudentData method at Students_model.php

//8th, now go to the browser and try to edit student name. Alhamdulillah (الحمدللله). It worked