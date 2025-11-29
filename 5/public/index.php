<?php

require_once '../app/init.php';

$app = new App;

//we make pretty URL here in this routing topic

//this is the main URL: http://localhost/mvc/5/public/

//if we do not write anything after the main URL, we'll automatically a default controller named home:http://localhost/mvc/5/public/home

//the default controller above will call its default method called index:http://localhost/mvc/5/public/home/index

//if we write something in the end of the URL it will look for the controller for example 'about'. If it cannot find it, it will execute the default controller and method. 