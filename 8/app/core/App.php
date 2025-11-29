<?php

//Options -Multiviews in .htaccess in public folder is to avoid the mistake when we call a folder or file in public

//RewriteEngine On -- this is important -- we rewrite the url in the browser

//the rewrite process has a few configuration:
//the parameter of REQUEST_FILENAME: if in the url is a folder (being write or request), it will be ignored
//The flag of '!-f' is to avoid when there's a folder or file name that has similar name with our controller and method  
//Lastly, the rule to rewrite the URL (RewriteRule...) -- to write the ReGex (regular expression). ^ -- the carrot means we'll read the input in URL after public/ 
// ^(>*)$ -- it means take all char except enter. Then, direct the input to $1. The flag [L] means if there's a fulfilled rule, do not execute the other rule to avoid hacker. 
//to trim the slash in url in 9

class App {
	public function __construct()
	{
		$url = $this->parseURL();
		var_dump($url);//this will print NULL
	}
	public function parseURL()
	{
		if(isset($_GET['url'])){
			$url = $_GET['url']; 
			return $url;
		}
	}
}