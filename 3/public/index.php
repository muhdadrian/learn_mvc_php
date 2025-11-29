<?php

require_once '../app/init.php';//we call a file (init.php). The init will call all the files those we need. This technique we call it as bootstrapping (we call a file, and that file will call all the MVC application)

//after setting up all the files, then you instantiate the App class
$app = new App;//this will print nothing (means there's error)
//to test if the App is already called make construct in the App class at 4  

