<?php

class App {
	protected $controller = 'Home';
	protected $method = 'index';
	protected $params = [];

	public function __construct()
	{
		$url = $this->parseURL();
		//controller
		if(file_exists('../app/controllers/' . $url[0] . '.php')){
			$this->controller = $url[0];
			unset($url[0]);
		}
		//1st, we already know the controller at below:
		//$this->controller = $url[0]; 
		//now, we call the controller:
		require_once '../app/controllers/' . $this->controller . '.php';
		//now we instantiate
		$this->controller = new $this->controller;//we overwrite with instance. We instantiate the class so that we can call the method

		//2nd we make the method:
		if(isset($url[1])){
			//the param below: object (that we already instantiated), method_name)
			if(method_exists($this->controller, $url[1])){
				$this->method = $url[1];//if there's we overwrite it
				unset($url[1]);//the balance only the param if there's any
			}
		}

		//3rd, we organise the params. Parameter is the data being sent in the url 
		//http://localhost/mvc/13/public/about/page/10/20 -- controller about, method page and the 10 and 20 are the parameters
		//if it's empty there's no problem, but if there's any we'll organise it
		//http://localhost/mvc/13/public/about/page/10/20 -- we check the input in the url by using the code below
		if(!empty($url)) {
			var_dump($url);
		}
		
		//the input in the url is not gone even we already unset it, as we do not have controller about and page method. Go to 14 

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