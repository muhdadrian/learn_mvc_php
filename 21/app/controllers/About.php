<?php

//1st we improve this class
//we have two methods: index and page
//we will make two views

class About {
	
	public function index($name = 'Adrian', $job = 'Programmer', $age = 43)
	{
		// echo "Hello, my name is $name, I am a $job. I am aged $age years old";

		//change the code above to below:
		$this->view('about/index');
	}

	public function page(){
		//echo 'About/page';

		//replace the code above:
		$this->view('about/page');
	}
}

//there will be index.php and page.php files in about folder

//when we enter: http://localhost/mvc/21/public/about/index -- this will be error as we are yet have the view. We create a new folder according to the controller name. Now create the about folder inside the views folder. One controller has its own folder. Inside the folder we make two views: index.php and page.php.Go to 22