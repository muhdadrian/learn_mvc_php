<?php

require_once '../app/init.php';

$app = new App;

//1st, open views/students/index.php. We are going to add a button.

//2nd, open bootstrap. Look for modal (live demo). Copy and past the script. Copy the button trigger modal 1st and put over the h3 in index.php.

//3rd, copy the modal and paste under the code in index.php. It will hide 1st, it will appear when the button is clicked

//4th, the mt changed to 3 and make br between the button and h3

//5th, change the Launch demo modal to Add Student Data

//6th, #exampleModal change to #formModal in button. The target name should equal with the id in Modal. Change also the exampleModal to formModal in the div.

//7th, change also the id name in id (modal) from exampleModalLabel to titleModal. In aria-labelledby, change it also from exampleModalLabel to titleModal

//8th, the title in h1 change it from Modal title to 		Add Student Data

//9th, the button in modal also change from Save changes to Add Data

//10th, go to form in bootstrap. Find for Form controls. Copy only a div. Delete the ... in < class="modal-body">. Make a form 1st to replace the three dots. Put the form closing under the button, as the button is part of the form.

//11th, in form, we past the code from the bootstrap

//12th, the for in label change to name. The type (in input) for name, we use text. Its id also changed to name. Add a name property as each input needs a name property, so that it the PHP associative array can catch it. And delete the placeholder. 

//13th, the method we set to post

//14th, in action make a PHP tag

//15th, copy the div for name. We create second div for matric.

//16th, we copy for email

//17th, we need combo box. Back to bootstrap, copy the script from Floating labels

//18th, change the type in button to submit in <div class="modal-footer">

//19th, now our form is complete and we are ready to organise the data.

//20th, go to controllers/Students.php and we make a new method

//21st, we add method in the models/Students_model.php

//22nd, open core/Database.php. Add a new method

//23rd, returned back to Students_model.php and return the value (return $this->db->rowCount();)

//24th, go to our browser. Try to add a data

//25th, we need feedback to inform us that the data has been added. Go to 43