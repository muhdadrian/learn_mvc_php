<?php

require_once '../app/init.php';

$app = new App;

//1st, go to http://localhost/phpmyadmin/ to change the students ($std in Students_model.php) array to database

//2nd, create database: phpmvc | Collation

//3rd, create table: name(students) | no colums(5) including id

//4th, type id (INT), name (VARCHAR), matric (VARCHAR), email (VARCHAR) and faculty (VARCHAR)

//all length are 100 except id

//let the other boxes empty except the id we make it auto increment by ticking the box (it becomes primary automatically). Then, clicked save button. The table will be displayed

//we fill few data. Go to insert. Fill the data such as name etc except id. After filling up all the data, then clicked the Go button.

//now go to models/Students_model.php. Comment/delete all the students data, as we are going to get data from database

//We are connecting the model in class Model to get the data in database. Go to 37