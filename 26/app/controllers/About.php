<?php

class About extends Controller {

	public function index($name = 'Adrian', $job = 'Programmer', $age = 43)
	{
		//here we are also using header and footer
		$data['name'] = $name;
		$data['job'] = $job;
		$data['age'] = $age;
		$this->view('templates/header'); //7th
		$this->view('about/index', $data);
		$this->view('templates/footer');//8th
		//7th and 8th will call the same header and footer
		//9th now we cut the header and footer in about/index.php. We don't need them anymore, as we take from its own view
		//10th likewise about/page.php, we cut the header and footer
		//11th, it works but there's a mistake when we type this url: http://localhost/mvc/26/public/about/index -- the page should be in about, but the title is Home Page, which means it's in the home page. Why this happened? because its header is home page.
		//how to make each page different in its title? We can do it by passing the data in its each method. Go to 27
	}

	public function page(){
		$this->view('about/page');
	}
}
