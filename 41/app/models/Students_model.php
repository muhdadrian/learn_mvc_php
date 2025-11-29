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
		$this->db->query('SELECT * FROM ' . $this->table);
		return $this->db->resultSet();
	}

	//we make a method to get the id from controllers/Students.php
	public function getStudentById($id)
	{
		$this->db->query('SELECT * FROM ' . $this->table . ' WHERE id=:id');//to keep the data that we are going to bind. We cannot put $id after id= to avoid MySQL injection (for query security)
		$this->db->bind('id', $id);//we keep the id here and we bind. we get from the Database.php in function bind. There are two params: $param, $value as the type will be automatically filled
		//the 'id' (from id before = at above and it's filled with id from the $id inside the param in getStudentById($id))
		return $this->db->single();
	}
}