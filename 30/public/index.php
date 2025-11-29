<?php

require_once '../app/init.php';

$app = new App;

//1st replace the href in header.php to get the data from Constants.php

//2nd do the same for footer.php

//3rd we find navbar in bootstrap. Copy paste the code below <body> in header.php

//4th we just need Home and About for this moment. Delete the rest

//5th make div container so that the navbar not too close to the left

//6th change inside the link: <a class="navbar-brand" href="#">PHP MVC</a> to BASEURL like in the current link

//7th do the same for the link in Home and About, but in About add /about after the >., as it calling controller about. No need to call the method, as there's default method of index

//8th open index.php in views/home. We give div.container so that it will not too close to the left 

//9th we add jumbotron. Go to 31 
