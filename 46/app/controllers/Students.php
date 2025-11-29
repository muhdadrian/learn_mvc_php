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

	//we add delete method. Just copy the add method above and make some adjustments
	public function delete($id)//it received id from the url. Try to click the delete button once again, the delete/id will appear in the url. It will delete the student data with its specific id
	{
		//call the model and execute the deleteStudentData. Then, passed the id inside deleteStudentData param where it received from $id in delete($id) above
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
}