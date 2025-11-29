<?php

class App {
	public function __construct()
	{
		echo 'OK!';
		echo '<br>';
		var_dump($_GET);//we capture what is written by the user in the URL. This will result empty as there's none being written in the URL 
		
	//I will send a data (names URL):
	//http://localhost/mvc/5/public/index.php?url=asasas

	//Whatever being written after '=' in the URL will be changed into pretty URL where '/index.php?url=asasas' will be hidden.  
	
	//We'll do parsing from the URL
	
	//go to 6 where we'll make a method in the App class to fetch URL and to turn it according to our wish
	}
}