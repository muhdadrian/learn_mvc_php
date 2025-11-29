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
			Flasher::setFlash('successfully', 'added','success');
			header('Location: ' . BASEURL . '/students');
			exit;
		} else {
			Flasher::setFlash('failed', 'to be added','danger');
			header('Location: ' . BASEURL . '/students');
			exit;
		}
	}

	public function delete($id)
	{
		if($this->model('Students_model')->deleteStudentData($id) > 0){
			Flasher::setFlash('successfully', 'deleted','success');
			header('Location: ' . BASEURL . '/students');
			exit;
		} else {
			Flasher::setFlash('failed', 'to be deleted','danger');
			header('Location: ' . BASEURL . '/students');
			exit;
		}
	}

	//we add a new method
	public function getedit(){
		//echo 'ok';
		echo $_POST['id'];//this will accept id that is being sent from script.js. It's sent by post and it can be captured by using $_POST
	}
}