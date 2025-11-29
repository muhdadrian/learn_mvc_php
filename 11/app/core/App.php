<?php

class App {
	//1st we make a property to determine default controller, method and parameter
	protected $controller = 'Home';
	protected $method = 'index';
	protected $params = [];//the parameter might be more than one

	public function __construct()
	{
		$url = $this->parseURL();
		//3rd. Is there any file in the controllers folder where its name is similar to the input in the URL? 
		//home/index -- home is controller, index is method 
		//the filename below means that we are in index.php, as the file being accessed 1st is the index, then we go out then go to app folder, and then to controllers, then combine with url in 0 index and combine with .php
		//http://localhost/mvc/10/public/home/index
		//the index above is in 0 position
		if(file_exists('../app/controllers/' . $url[0] . '.php')){
			//if there's any, we overwrite the $controller above
			//we take the $controller above by using $this
			$this->controller = $url[0];//http://localhost/mvc/10/public/about/index
			//the about will overwrite the home (home/index)
			unset($url[0]);//we then remove the controller from the array element in $url  
			//here we're already managed to get the controller, if the file is there.If the file is not there, go to 12 
			var_dump($url);//http://localhost/mvc/11/public/home/index/satu/dua (try to write this url)
			//[0]=>string(4) "home" -- this we already made a controller, then we destroy it by using unset() function 
			//to see the result try to comment the unset function above
		
		}
	}
	public function parseURL()
	{
		if(isset($_GET['url'])){
			$url = rtrim($_GET['url'], '/');
			$url = filter_var($url, FILTER_SANITIZE_URL); 
			$url = explode('/', $url);
			return $url;
		}
	}
}