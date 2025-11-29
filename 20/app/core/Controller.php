<?php

class Controller {
	//1st we make a method with two parameters
	//the para $view below will capture (home/index) in class Home
	//$data will capture data from the view. We give it a default value of empty array. It could be many data or none at all.
	public function view($view, $data = [])
	{
		//we call view (index.php) that is inside views folder
		require_once '../app/views/' . $view . '.php';//we require like controller in class App
	}

}