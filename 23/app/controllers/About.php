<?php

class About extends Controller {
	
	public function index($name = 'Adrian', $job = 'Programmer', $age = 43)
	{
		$data['name'] = $name;//2nd: we make associative array for the data. We keep three data: name, job and age based on the params in the index method above 
		$data['job'] = $job;
		$data['age'] = $age;
		//3rd:
		//http://localhost/mvc/23/public/about/index/Sarah/Doctor/25 -- when we type Sarah/Doctor/25, we already passed the data to index.php, but we are yet using it
		//how to use it? Open index.php in views/about folder

		$this->view('about/index', $data);//1st we add $data in the param to pass the data. But the problem is what's the data. We prepare 1st the data at 2nd above 
	}

	public function page(){
		$this->view('about/page');
	}
}
