<?php

class Students_model {

	//we'll make vew vars to organise our database
	//to connect with the database, we'll use PDO driver (PHP Data Object). By using PDO, it's more flexible when you are going to change our database by not using MySQLi anymore.
	//with PDO, it's more convenient than using MySQLi driver

	//we make var 1st to contain the PDO connection. In php.net tutorial, it's called dbh(database handler), but it could be anything;
	private $dbh;//for connection purpose
	private $stmt;//to keep the query 

	//we make the connection to the database in construct method so that when this model is called, the 1st thing it does is to connect to the database
	public function __construct()
	{
		//don't keep your username and password of your database in this file. But, keep it in other file so that it won't be accessible to others. 
		$dsn = 'mysql:host=localhost;dbname=phpmvc';//data source name. filled this var with connection to the PDO 
		//read - mysql, its host=localhost, then its dbname is phpmvc

		//below we check whether the connection is successful or not
		try {
			$this->dbh = new PDO($dsn, 'root', '');// this->its handler(dbh), we call PDO handler(new PDO), then we fill with dsn, username(root) and password(root).
			//the username default is root.
			//if you are using XAMPP in windows, its password is empty string (''). In MAMP it's default password is root.  
		} catch(PDOException $e)//then catch the exception when it's error. Put it inside $e var.
		{
			die($e->getMessage());//when error, stopped the program and give message
		}
	}
	
	//we already make the connection above. We just need to replace the commented return below.
	//to get all students data we need query 
	public function getAllStudents()
	{
		//return $this->std;
		$this->stmt = $this->dbh->prepare('SELECT * FROM students');//to make the query ($this->stmt) and filled it with the handler ($this->dbh)
		//when we are using PDO we prepare the query 1st (prepare())
		//then, we fill the query (SELECT * FROM ..)
		
		//now we execute by using execute order(it's twice if we are using PDO)
		$this->stmt->execute();
		//after querying above, now we fetch the data at below
		return $this->stmt->fetchAll(PDO::FETCH_ASSOC);//in parameter we want the data in array_associative
		//if we are using MySQLi: MySQLi_FETCH_ASSOC
		//them return to the browser and refresh the page. The data will be displayed in the browser. They are from database. And we need not to edit the controller as (	$data['std'] = $this->model('Students_model')->getAllStudents(); ) the code inside the bracket is similar -- we call model and we call method where the result is in array associative. Then we pass the data to $data in view ($this->view('students/index', $data);) in Students.php to be displayed in view ($data['std'] as $std) in index.php (students folder)
		//we'll improve more in 38
	}
}