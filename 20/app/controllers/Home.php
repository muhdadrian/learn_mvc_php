<?php

//2nd, we make class Home below as a child class for controller
class Home extends Controller {

	public function index()
	{
		
		$this->view('home/index');
	
	}
}

