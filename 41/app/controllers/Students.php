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
		// $data['title'] = 'Student Registration';//A, we change the name to below
		$data['title'] = 'Student Details';
		//$data['std'] = $this->model('Students_model')->getAllStudents(); //B, change this code to below
		$data['std'] = $this->model('Students_model')->getStudentById($id);//we get the id from id inside the parameter above  
		$this->view('templates/header', $data);
		// $this->view('students/index', $data);//change this to below
		$this->view('students/detail', $data);
		$this->view('templates/footer');
	} 
}