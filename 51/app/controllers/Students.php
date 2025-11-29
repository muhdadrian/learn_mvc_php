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

		echo json_encode($this->model('Students_model')->getStudentById($_POST['id']));
	}

	//A, we make a new method at below
	public function edit(){
		//copy and paste the insert from add() above and make some adjustments
		if($this->model('Students_model')->editStudentData($_POST) > 0){
			Flasher::setFlash('successfully', 'edited','success');
			header('Location: ' . BASEURL . '/students');
			exit;
		} else {
			Flasher::setFlash('failed', 'edited','danger');
			header('Location: ' . BASEURL . '/students');
			exit;
		}
	}
}