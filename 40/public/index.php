<?php

require_once '../app/init.php';

$app = new App;

//1st, in views/students/index.php, create the detail button link.

//2nd, go to bootstrap. Find badge. Copy the class name to be put in the button link.

//3rd, positon the link in the right. Go to list group. Copy part of the button class (d-flex justify-content-between align-items-start) and concatenate it with 'list-group-item' in the class

//4th, we create php tag in the link in the href

//5th, Now when we click the detail button, an info will pop out at the bottom left (the url). We are going to create its method and view. Go to 41