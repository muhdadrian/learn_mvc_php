<?php

class About {

	//1st we put the parameter
	public function index($name, $job)
	{
		echo "Hello, my name is $name, I am a $job";//http://localhost/mvc/17/public/about/Adrian/Programmer -- try to enter Adrian/Programmer in the url, the result will be:
		//Hello, my name is Adrian, I am a Programmer
		//http://localhost/mvc/17/public/about -- but if the parameter is empty then it will output error/ To resolve this problem, we give default value in the parameter in 18
	}

	public function page(){
		echo 'About/page';
	}
}