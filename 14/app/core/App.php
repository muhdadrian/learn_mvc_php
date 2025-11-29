<?php

class App {
	protected $controller = 'Home';
	protected $method = 'index';
	protected $params = [];

	public function __construct()
	{
		$url = $this->parseURL();
		if(file_exists('../app/controllers/' . $url[0] . '.php')){
			$this->controller = $url[0];
			unset($url[0]);
		}

		require_once '../app/controllers/' . $this->controller . '.php';

		$this->controller = new $this->controller;
		if(isset($url[1])){
			if(method_exists($this->controller, $url[1])){
				$this->method = $url[1];
				unset($url[1]);
			}
		}

		if(!empty($url)) {
			//2nd we capture the data in the url by using array_values() function
			$this->params = array_values($url);//this will be passed to protected $params = []; above
			//until here we already have controller, method and parameter
		}

			//Now we execute the controller and method, and passed the params if any by using a function named, call_user_func_array()
			call_user_func_array([$this->controller, $this->method], $this->params);//http://localhost/mvc/14/public/ -- the default is we call home/index
			//http://localhost/mvc/14/public/addss -- if controller is none it will still call the home/index 
			//http://localhost/mvc/14/public/home/addss -- if we call controller that is existed, but the method is not existed, it will still call the default method
			//http://localhost/mvc/14/public/about/ -- this will cause error. We do have About.php, but we do not have the default method, as the default method is index
			//what we have is http://localhost/mvc/14/public/about/page -- About/page
			//make sure when you want to make a method, make a default method. Go to 15 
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