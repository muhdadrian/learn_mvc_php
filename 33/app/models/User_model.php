<?php

//this is only simple example.
//you will get data from anywhere (database query, API etc)
class User_model {
	private $name = 'Adrian';

	public function getUser()
	{
		return $this->name;
	}
}