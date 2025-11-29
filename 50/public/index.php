<?php
if(!session_id())
{
	session_start();
}
require_once '../app/init.php';

$app = new App;

//1st, in Students.php we update the getedit method. Comment the echo $_POST['id'];

//2nd, when we perform the ajax, we go to method getedit in Students.php, then we ask for data to model. If we echo the $this->model('Students_model')->getStudentById($_POST['id']); in Students.php, it will not performed as it will return array associative. We convert it to jason. The json will be sent to data in the script.js.

//3rd, now try to click the edit button and see the result in console. If we click edit for Adrian Nandu, the result below will appear in the console. It's not in array associative, but in json format
//{id: 1, name: 'Adrian Nandu', matric: '00112233', email: 'adriannandu@mit.edu', faculty: 'Software Enginnering'}

//4th, the result above means we get the data. We just need to take each data and put in the input inside the form. Now comment the .then((data) => console.log(data))

//5th, in views/students/index.php we already have id in each input like id="name", id="matric" etc. We'll use them. Go to script.js

//6th, go back to the browser. Try to click the edit button for each student. Each of their name will be displayed in the name input in the form. Go to 51.  