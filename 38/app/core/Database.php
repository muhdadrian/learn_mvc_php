<?php

class Database {

	//1st we write the data from our database in config.php
	private $host = DB_HOST;
	private $user = DB_USER;
	private $pass = DB_PASS;
	private $db_name = DB_NAME;

	//2nd, we make var for its connection
	private $dbh;
	private $stmt;

	//3rd, we make its contruct which containing the connection to the database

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

	//4th, make some adjustment from the construct above to below (we change from manual to be able to get from property at vars at the top )

	public function __construct()
	{
		$dsn = 'mysql:host=' . $this->host . ';dbname=' . $this->db_name;

		//6th, option with array content (this is parameter from the database configuration) 
		$option = [
			PDO::ATTR_PERSISTENT => true,//to make our connection stable
			PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
		];

		try {
			$this->dbh = new PDO($dsn, $this->user, $this->pass, $option);//5th, we need a new parameter ($option) to optimize our database connection. Before that make the option var at 6th above 
		} catch(PDOException $e)
		{
			die($e->getMessage());
		}
	}

	//we need function to execute the query
	public function query($query){
		$this->stmt = $this->dbh->prepare($query);
	}

	//we need data binding after the query prepared at above.
	public function bind($param, $value, $type = null)//$param (insert, update etc), $value (what value) and what type. We set null so that its app that will determine, not us
	{
		if(is_null($type)) {
			switch(true){
				//if its type is int, the type we'll set automatically as int param
				case is_int($value) : 
					$type = PDO::PARAM_INT;
					break;
				//if bool
				case is_bool($value) :
					$type = PDO::PARAM_BOOL;
					break;
				//if value is null then its type also param null
				case is_null($value) :
					$type = PDO::PARAM_NULL;
					break;
				default : 
					$type = PDO::PARAM_STR;
			}
		}
		$this->stmt->bindValue($param, $value, $type);
	}

	//we execute
	public function execute()
	{
		$this->stmt->execute();
	}

	//we want single or many data. if many we make:
		public function resultSet()
		{
			$this->execute();
			return $this->stmt->fetchAll(PDO::FETCH_ASSOC);
		}

		//if only a single data
		public function single()
		{
			$this->execute();
			return $this->stmt->fetch(PDO::FETCH_ASSOC);
		}
	}

	//all of the code above are wrapper where we can use for any table