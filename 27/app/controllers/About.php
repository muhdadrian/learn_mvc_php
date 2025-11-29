<?php

class About extends Controller {

	public function index($name = 'Adrian', $job = 'Programmer', $age = 43)
	{
		$data['name'] = $name;
		$data['job'] = $job;
		$data['age'] = $age;
		$data['title'] = 'About Me';//6th we passed this data to 7th ($data)
		$this->view('templates/header', $data);//7th add $data
		$this->view('about/index', $data);
		$this->view('templates/footer');
	}

	public function page(){
		$data['title'] = 'Pages'; //8th we make data to be sent to 9th
		$this->view('templates/header', $data); //9th we add $data

		//when we enter this url: http://localhost/mvc/27/public/about/index -- it will show the right title

		//try this url: http://localhost/mvc/27/public/about/page -- this will also show the right titl
		
		//http://localhost/mvc/27/public/index -- this will go to the home page

		//now we already managed to make view for our mvc apps
		$this->view('about/page');
		$this->view('templates/footer');
	}
}
