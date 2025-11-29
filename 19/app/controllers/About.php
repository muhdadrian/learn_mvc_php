<?php

class About {

	//method index is the default method -- if the data is written in URL -- method name that is not existed
	//1st we can add parameter below for example $age

	public function index($name = 'Adrian', $job = 'Programmer', $age = 43)
	{
		echo "Hello, my name is $name, I am a $job. I am aged $age years old";
	}

	public function page(){
		echo 'About/page';
	}
}

//http://localhost/mvc/19/public/about/index -- when we type about/index -- it will direct us to controller about and method index

//http://localhost/mvc/19/public/about/index/asd/asd -- if we fill asd/asd data, the method will capture the data and to be used in the page -- Hello, my name is asd, I am a asd