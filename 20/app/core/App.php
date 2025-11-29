<?php

class App {
	protected $controller = 'Home';
	protected $method = 'index';
	protected $params = [];

	public function __construct()
	{
		$url = $this->parseURL();

		//add $url && below to remove the warning
		if($url && file_exists('../app/controllers/' . $url[0] . '.php')){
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
			$this->params = array_values($url);
		}
			call_user_func_array([$this->controller, $this->method], $this->params);
	}
	
	public function parseURL()
	{
		if(isset($_GET['url'])){
			$url = rtrim($_GET['url'], '/');
			$url = filter_var($url, FILTER_SANITIZE_URL); 
			$url = explode('/', $url);
			return $url;
		}
		 // Return an empty array if 'url' is not set (this is from chatGPT)
		 return [];
	}
}

/*
Key Changes:
1. Check if $url is not null before accessing its elements:

	if($url && file_exists('../app/controllers/' . $url[0] . '.php')){

2. Return an empty array from parseURL() if $_GET['url'] is not set:

	return [];

With these changes, you avoid the possibility of trying to access an offset on a null value, which should resolve the warning.

*/

/*
from chatGPT:

<?php

class App {
    protected $controller = 'Home';
    protected $method = 'index';
    protected $params = [];

    public function __construct()
    {
        $url = $this->parseURL();

        // Ensure $url is an array before accessing its elements
        if($url && file_exists('../app/controllers/' . $url[0] . '.php')){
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
            $this->params = array_values($url);
        }

        call_user_func_array([$this->controller, $this->method], $this->params);
    }
    
    public function parseURL()
    {
        if(isset($_GET['url'])){
            $url = rtrim($_GET['url'], '/');
            $url = filter_var($url, FILTER_SANITIZE_URL); 
            $url = explode('/', $url);
            return $url;
        }
        // Return an empty array if 'url' is not set
        return [];
    }
}


*/