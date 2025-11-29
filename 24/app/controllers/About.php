<?php

class About extends Controller {
	
	//now we have view and we can pass the data when we need to 
	public function index($name = 'Adrian', $job = 'Programmer', $age = 43)
	{
		$data['name'] = $name;
		$data['job'] = $job;
		$data['age'] = $age;

		$this->view('about/index', $data);
	}

	//if we do not need to send the data, the code below will take care of it: 
	public function page(){
		$this->view('about/page');
	}
}
