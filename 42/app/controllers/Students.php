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

	//we make a new method
	public function add()
	{
		//when the Add Data clicked the data will be sent to var $_POST. We are yet making the addStudentData below 
		//addStudentData sends data $_POST and it resulted value > 0 (it means there's a new added line). Therefore, the data has been inserted successfully.
		//when it's successful, we redirect (header) to main student page 
		if($this->model('Students_model')->addStudentData($_POST) > 0){
			header('Location: ' . BASEURL . '/students');
			exit;
		}
		//var_dump($_POST);//we just this name: aaa, matric: 123, email: 123@123 and click the Add Data button. 
	}
}