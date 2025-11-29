<?php

class Home extends Controller {

	public function index()
	{
	
		$data['title'] = 'Home';
		$data['name'] = $this->model('User_model')->getUser();//we call the model class plus we instantiate it and we call the method
		$this->view('templates/header', $data);
		$this->view('home/index', $data);
		$this->view('templates/footer');
	}
}

