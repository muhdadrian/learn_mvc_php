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

	public function getedit(){

		//echo $_POST['id'];
		
		//we ask data from the student we choose: 
		//$this->model('Students_model')->getStudentById($_POST['id']); //this model->we execute the method of getStudentById by passing id so that we can execute the query. But this will not perform due to array associative. We convert the array associative to json at below

		echo json_encode($this->model('Students_model')->getStudentById($_POST['id']));// this json will be sent to data in script.js
	}
}