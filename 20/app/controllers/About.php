<?php

class About {
	
	public function index($name = 'Adrian', $job = 'Programmer', $age = 43)
	{
		echo "Hello, my name is $name, I am a $job. I am aged $age years old";
	}

	public function page(){
		echo 'About/page';
	}
}
