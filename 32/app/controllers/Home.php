<?php

class Home extends Controller {

	public function index()
	{
	
		$data['title'] = 'Home';//we can send data (title) to view header at A below
		//so how to send data to B. Data will be sent after the user has logged in (name data for e.g) 
		$data['name'] = $this->model('User_model')->getUser();//4th, we will not write your name here: $data['name'] = 'Adrian'. But we will request from model.  
		//how read the code? we will call $this->model to execute the model. Inside () means which model. We will make model name: User_model
		//After we call the model as the model is in class, we'll call the method inside it by using another -> (the -> means to get inside the method)
		//we will make a method called getUser().
		//Now, we call model: $this->model('User_model'), then we call the method getUser()
		//whoever (user) that has logged in, the name data will be sent to name ($data['name']). Then, the name will be sent to $data at C
		//Now, we will make 'model('User_model')'
		//Go to 33
		$this->view('templates/header', $data);//A
		//$this->view('home/index'); //B
		$this->view('home/index', $data);//C
		$this->view('templates/footer');
	}
}

