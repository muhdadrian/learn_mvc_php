<?php

//we'll apply a technique to configure our directory by using htaccess file
//htaccess file to be used to modify our configuration from our Apache Server. We can do it per folder.

//we go to our browser and watch our URL (http://localhost/mvc/6/APP/)...if we click the app folder, we can see its content, and we can execute the init file. User should not be able to access app folder. We can block the access by making a file (.htaccess). We make it in code editor.

//now go to .htaccess file to make our server configuration for the app folder

//the meaning of the configuration (Options -Indexes):
//if there's a user opens the app folder and its folders. As long as there's no index file in the folder (such as index.html/index.php etc), do not display the folder content (blocked its access).

//now try to access 'http://localhost/mvc/7/APP/' url. The access block is working.

//we can't also access into 'http://localhost/mvc/7/APP/controllers/' url

//this can be a method to block the user access

//we'll do the same for the public folder in 8


class App {
	public function __construct()
	{
		$url = $this->parseURL();
		var_dump($url);
	}
	public function parseURL()
	{
		if(isset($_GET['url'])){
			$url = $_GET['url']; 
			return $url;
		}
	}
}