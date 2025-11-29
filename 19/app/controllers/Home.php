<?php

class Home {

	public function index()
	{
		//2nd we call views from the views folder (make a new file in the home folder -- index.php ):
		$this->view('home/index');//this will result error as it tries to access into view method that is yet existed. Go to 20
	
	}
}

