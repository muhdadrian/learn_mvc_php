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
			unset($url[0]);//if the file is not there, nothing will be displayed from the url:
			//http://localhost/mvc/12/public/about/index/satu/dua -- we changed the home to about
			//the controller we are using is the default controller -- Home at above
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