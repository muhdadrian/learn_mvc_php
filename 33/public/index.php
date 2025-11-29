<?php

require_once '../app/init.php';

$app = new App;

//1st, go to models folder. Make a new file (User_model.php). Why we use _? It's to avoid bug when we make controller named user. We'll know which one controller and model. The model we give _model.

//2nd we make script (class etc) inside User_model.php

//3 now we open core/Controller.php. We make the model

//4th, open the views/home/index.php

//5th, now you can see 'Hello, my name is Adrian' is written in the Home Page. The data is now being displayed from the model, and not from URL. Try to change another name, Sarah for example.

//6th we make another model to display student data. We'll make another menu (student) in the navbar. Go to 34