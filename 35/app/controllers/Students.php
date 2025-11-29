<?php

class Students extends Controller{
	public function index() {
		$data['title'] = 'Student Registration';
		$data['std'] = $this->model('Students_model')->getAllStudents(); //we sent the data from models/Students_model.php to here
		//we get the data from class model ($this->model('Students_model')) and we get its method (getAllStudents()).
		//then we pass the data to $data at A below 
		$this->view('templates/header', $data);
		$this->view('students/index', $data);//A
		$this->view('templates/footer');
	} 
}