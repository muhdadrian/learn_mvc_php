<?php

require_once '../app/init.php';

$app = new App;

//1st download css and js from bootstrap and then move both of the folders to public folder (they will overwrite the previous css and js folders)

//2nd we need to include or call the bootstrap file in our view. Go to Introduction in bootstrap page (Quick Start) to see how to manage css and js files  

//3rd we copy css (put in header.php) and js (put in footer.php) -- href="copy paste the code here"

//4th the CDN that we are using is an online version not the one we already downloaded in 1st above.

//5th to use the downloaded version, change the href in 29