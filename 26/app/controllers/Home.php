<?php

class Home extends Controller {

	public function index()
	{
	
		$this->view('templates/header');	//4th. This will use header.php
	

		$this->view('home/index');//3rd Now we are not only using this view. We are also using the new code at 4th and 5th

		$this->view('templates/footer');//5th. This will use footer.php
	
		//6th, try access: http://localhost/mvc/24/public/ -- it still works with header (title) and footer

		//we'll apply the same for the methods in controllers/About.php
	}
}

