<?php

class Flasher {
	//we make two static method so that we can call them without instantiating

	//the params:$message (the display ), $action (general usage, could be add or delete ). If the display failed then what action. Lastly, $type (from which bootstrap class -- if successful what color to use and if failed what color to use)
	public static function setFlash($message, $action, $type)
	{
		$_SESSION['flash'] = [
			'message' => $message,
			'action' => $action,
			'type' => $action
		];
	} 

	//another method to display the message
	public static function flash()
	{
		//we check 1st if there's session in the page when we call the flash() above -- isset
		if(isset($_SESSION['flash'])){
			//if there's we display the message (bootstrap script -- Holy guacamole! )
			//we delete the 'warning' as it will display the yellow color. We'll display the right color based on what being sent in the $type at the param above. Then close the str with single quotes and concate them with $_SESSION
			//we add Students Data below
			//we delete the Holy guacamole! and we concate it with $_SESSION (succeed or fail). Don't forget the close the str with singles quotes before and after.
			//Lastly, it's action, delete the str after the </strong>. Close with single quotes before and after the $_SESSION 
			echo '<div class="alert alert-' . $_SESSION['flash']['type'] . 'alert-dismissible fade show" role="alert">
  Students Data<strong>' . $_SESSION['flash']['message'] . '</strong> ' . $_SESSION['flash']['action'] . '
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>';
//after the data has been displayed, we destroyed its session. It just happened once by using unset function. When the page is refreshed or move to another page, the session is gone.
			unset($_SESSION['flash']);
		}
	}

}