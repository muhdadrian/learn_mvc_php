<?php

class App {
	public function __construct()
	{
		$url = $this->parseURL();//we call the method below
		var_dump($url);
		//try to fill try after the '=' below and see the result
		//http://localhost/mvc/6/public/index.php?url=try 
		//we make the URL pretty in 7
	}
	public function parseURL()
	{
		//if there's URL being sent iu
		if(isset($_GET['url'])){
			$url = $_GET['url']; //we fill the URL and return it at below to be called by the construct above.
			return $url;
		}
	}
}