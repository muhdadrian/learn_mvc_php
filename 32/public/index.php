<?php

require_once '../app/init.php';

$app = new App;

//1st in http://localhost/mvc/32/public/about. If we enter index method in about then we enter data Sarah/Doctor (http://localhost/mvc/32/public/about/index/Sarah/Doctor/25). The data will work even we omit the 'index' in the URL.

//2nd we get the data not from URL, but from other place we called model. 

//3rd, open controllers/Home.php 