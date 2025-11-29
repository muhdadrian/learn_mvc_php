<?php

//1st, we create this file 

class About {
	public function page(){
		echo 'About/page';//this is controller about / method page
		//now the url of this will output result to show that the input is there: http://localhost/mvc/14/public/about/page/10/20
		//http://localhost/mvc/14/public/home/index/10/20 -- if we change to home/index/10/20 -- home/index is not there as we have controller home and index method just like its original url above
		//now go to App.php
	}
}