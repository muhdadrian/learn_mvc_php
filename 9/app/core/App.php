<?php

class App {
	public function __construct()
	{
		$url = $this->parseURL();
		var_dump($url);
	}
	public function parseURL()
	{
		if(isset($_GET['url'])){
			$url = rtrim($_GET['url'], '/');//remove the slash char in the end of the URL
			$url = filter_var($url, FILTER_SANITIZE_URL); // we protect our URL from being hacked (unwanted character)
			//filter_var is a function to clean the URL
			//($url, FILTER_SANITIZE_URL): we clean the URL by using filter sanitize..
			$url = explode('/', $url);//we turn URL into an array
			return $url;
		}
	}
}