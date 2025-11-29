<?php

class Students_model {

	// private $dbh;
	// private $stmt;
	
	// public function __construct()
	// {

	// 	$dsn = 'mysql:host=localhost;dbname=phpmvc';

	// 	try {
	// 		$this->dbh = new PDO($dsn, 'root', '');
	// 	} catch(PDOException $e)
	// 	{
	// 		die($e->getMessage());
	// 	}
	// }

	//A
	private $table = 'students';//specific for this model we are using which table. We are using students table.
	private $db; //the var to contain the class database 

	public function __construct()
	{
		$this->db = new Database; //when this construct is called in controller(Students.php: model('Students_model')), it will be directly connected to the database class (instantiated) where we can use all the methods. Go to 39 
	}

	
	//B: the code from previous (37).
	public function getAllStudents()
	{
		$this->stmt = $this->dbh->prepare('SELECT * FROM students');
		$this->stmt->execute();
		return $this->stmt->fetchAll(PDO::FETCH_ASSOC);
	}
}