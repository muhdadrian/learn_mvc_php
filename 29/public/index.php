<?php

require_once '../app/init.php';

$app = new App;

//1st we are using the downloaded version of bootstrap. For css, use bootstrap.css. We cannot point it by using relative url (../foldername). But, you have to use absolute URL (http://)

//2nd do the same for js in footer

//3rd to make js absolute url works for all pages, we need to keep it in a constant file (Make a file named Constants.php inside core folder) 

//4th we write inside Constants.php: define('BASEURL', 'http://localhost/mvc/29/public');

//5th we add in init.php: require_once 'core/Constants.php';

//6th Now, we can call the Constants.php, we need to replace what we have in header at 30  