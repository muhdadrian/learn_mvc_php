<?php

class Home extends Controller {

	public function index()
	{
	
		$data['title'] = 'Home';//3rd

		$this->view('templates/header', $data);//4th add the $data. For this moment, we sent in header 1st
		//5th open controllers/About.php
	
		$this->view('home/index');

		$this->view('templates/footer');
	}
}

