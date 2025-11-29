<?php

require_once '../app/init.php';

$app = new App;

//1st, we adjust the code in Students_model.php. Now the data is being displayed in the browser (it means that we already connected to the database).

//2nd we want to know to fetch only a data for a example a name. If we want to know the details, we go to other view

//3rd, we open bootstrap page in browser. Go to documentation/components/list group 

//4th, copy and paste the code to views/students/index.php. Delete the ul and paste the code. But, we just need an item of the copied code. Delete the rest.

//5th, now only the name list is being displayed in the browser. Now we want to add button for each name, when we clicked the button, it will direct to the student detail. Go to 40 