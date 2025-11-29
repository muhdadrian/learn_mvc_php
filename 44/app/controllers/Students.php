<?php

class Students extends Controller{
	public function index() {
		$data['title'] = 'Student Registration';
		$data['std'] = $this->model('Students_model')->getAllStudents(); 
		$this->view('templates/header', $data);
		$this->view('students/index', $data);
		$this->view('templates/footer');
	} 

	public function detail($id) {
		$data['title'] = 'Student Details';
		$data['std'] = $this->model('Students_model')->getStudentById($id);
		$this->view('templates/header', $data);
		$this->view('students/detail', $data);
		$this->view('templates/footer');
	} 

	public function add()
	{
		if($this->model('Students_model')->addStudentData($_POST) > 0){
			//before we redirect, we set the flash message 1st
			Flasher::setFlash('successfully', 'added','success');// there are 3 params. The 3rd, success is an alert color, we want green color
			//if the set session is successful, direct it to /students below
			header('Location: ' . BASEURL . '/students');//if it successful, then the Flasher::flash() in views/students/index.php will be filled with data
			exit;
			//if it failed then else: 
		} else {
			Flasher::setFlash('failed', 'to be added','danger');//danger means the color is red
			header('Location: ' . BASEURL . '/students');
			exit;
		}
	}
}