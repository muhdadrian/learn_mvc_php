<?php

require_once '../app/init.php';

$app = new App;

//1st, we need to separate the classes. 

//2nd we make a folder containing the MySQL configuration. Go to app and make a new folder named config. Inside it we make a file named config.php where its content is containing data from database in terms of constant

//3rd, inside core folder, we have file named Constants.php. We move its content to config.php. Delete the file.

//4th, we need to change a line of code in init.php from require_once 'core/Constants.php' to require_once 'config/config.php';

//5th, in config.php. We keep for our database (// DB)

//6th, we make a new file in core folder named Database.php.

//7th, open Students_model.php. Delete the var and construct to be copied and pasted at Database.php.

//8th, make some adjustment in construct

//9th, before we can use the Database.php in Students_model.php, we must load it 1st at init.php. Go to init.php. We call require_once 'core/Database.php';. 

//10th, go to Students_model.php. Make the 'A'.
