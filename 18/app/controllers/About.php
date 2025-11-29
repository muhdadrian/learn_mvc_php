<?php

class About {

	public function index($name = 'Adrian', $job = 'Programmer')
	{
		echo "Hello, my name is $name, I am a $job";//http://localhost/mvc/18/public/about -- this is empty so it will use the default value in the params above
		//http://localhost/mvc/18/public/about/Sarah/Doctor -- Hello, my name is Sarah, I am a Doctor
	}

	public function page(){
		echo 'About/page';
	}
}