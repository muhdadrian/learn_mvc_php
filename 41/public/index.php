<?php

require_once '../app/init.php';

$app = new App;

//1st, we go to controller/Students.php. Copy the public function index and paste it at the bottom. Change the method name to detail and in parameter there's $id to capture the id from the url. When you click the detail button in browser, the url will be shown at the left side of the bottom and there's a number in the end of the url. That's the id that we take.

//2nd, go to models/Students_model.php. 

//3rd, now returned to controller/Students.php. The data will be sent to:
//$data['std'] = $this->model('Students_model')->getStudentById($id);
//Then, it will be passed to:
//$data in $this->view('students/index', $data);

//4th, but what we need is view is not index, but detail. So change it.

//5th, go to views/students and we make a new view called detail.php

//6th, when we click the detail button of the 1st student, look at the URL. There's an id of the 1st student (we go to the detail page of the 1st student).
