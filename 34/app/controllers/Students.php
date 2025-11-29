<?php

class Students {
	//we make this class default method
	//now the controller already worked, but, it's still error when we clicked the students menu, as we still cannot access the view. To make it work adds extends to Controller class in 35 so that we can use the view method at A below
	public function index() {
		$data['title'] = 'Student Registration';//D: we make data, title where its content is Student Registration. We'll pass the data to A below by writing $data.
		$this->view('templates/header', $data);//A
		$this->view('students/index');//C: for view index() above. We'll make a folder in view named student/index
		$this->view('templates/footer');//B
	} 
}