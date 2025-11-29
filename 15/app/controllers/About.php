<?php

class About {
	//default method
	public function index()
	{
		echo 'About/index';
	}
	//http://localhost/mvc/15/public/about -- if it's empty -- this will result About/index
	//http://localhost/mvc/15/public/about/akakakaka -- if there's no -- it will go to index as it's default
	//lastly, we want to capture the data in URL. Go to 16

	public function page(){
		echo 'About/page';
	}
}