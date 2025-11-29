<?php

//the data below can be retrieved from anywhere such as database query, API etc
class Students_model {
	private $std = [
		[
			"name" => "Adrian Nandu",
			"matric" => "00112233",
			"email" => "adriannandu@mit.edu",
			"faculty" => "Software Enginnering"
		],
		[
			"name" => "Hafizah Hamran",
			"matric" => "00112234",
			"email" => "hafizahhamran@uitm.edu",
			"faculty" => "Islamic Finance"
		],
		[
			"name" => "Sarah Sophia binti Adrian",
			"matric" => "00112235",
			"email" => "sarahsophia@alazhar.edu",
			"faculty" => "Medicine"
		],
	];

	//we make method at below to get the std data above
	public function getAllStudents()
	{
		return $this->std;//we sent the data to controllers/Students.php
	}
}