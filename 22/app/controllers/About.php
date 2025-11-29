<?php

//1st: we are yet giving this class extends so this will result error.
//previously, we only we extends to class Home
//now give extends to this class

class About extends Controller {
	
	public function index($name = 'Adrian', $job = 'Programmer', $age = 43)
	{
		$this->view('about/index');//2nd: we are passing data to this view at class Controller at Controller.php ($data = []) 
		//Now go to 23
	}

	public function page(){
		$this->view('about/page');
	}
}

//http://localhost/mvc/22/public/about/index -- this index page

//http://localhost/mvc/22/public/about/page -- this is page page