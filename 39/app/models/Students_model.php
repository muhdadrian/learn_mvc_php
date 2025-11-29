<?php

class Students_model {

	private $table = 'students';
	private $db; 

	public function __construct()
	{
		$this->db = new Database; 
	}

	public function getAllStudents()
	{
		// $this->stmt = $this->dbh->prepare('SELECT * FROM students');
		// $this->stmt->execute();
		// return $this->stmt->fetchAll(PDO::FETCH_ASSOC);

		//above code already replaced by the wrapper

		//we make query in class query in Database.php
		$this->db->query('SELECT * FROM ' . $this->table);
		return $this->db->resultSet();
	}
}