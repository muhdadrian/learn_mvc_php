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

	public function getStudentById($id)
	{
		$this->db->query('SELECT * FROM ' . $this->table . ' WHERE id=:id');
		$this->db->bind('id', $id);
		return $this->db->single();
	}

	public function addStudentData($data)
	{
		$query = "INSERT INTO students VALUES
		(NULL, :name, :matric, :email, :faculty)";
		$this->db->query($query);
		$this->db->bind('name', $data['name']); 
		$this->db->bind('matric', $data['matric']); 
		$this->db->bind('email', $data['email']); 
		$this->db->bind('faculty', $data['faculty']); 
		$this->db->execute();

		return $this->db->rowCount();
	}

	public function deleteStudentData($id)
	{
		$query = "DELETE FROM students WHERE id = :id";
		$this->db->query($query); 
		$this->db->bind('id', $id);
		$this->db->execute();
		return $this->db->rowCount();
	}

	//we make a new method below. Copy and paste from addStudentData above and make some adjustments

	public function editStudentData($data)
	{
		//change the query to the new one. We make binding
		$query = "UPDATE students SET 
		name = :name,
		matric = :matric,
		email = :matric,
		faculty = :faculty
		WHERE id = :id";

		$this->db->query($query);
		$this->db->bind('name', $data['name']); 
		$this->db->bind('matric', $data['matric']); 
		$this->db->bind('email', $data['email']); 
		$this->db->bind('faculty', $data['faculty']); 
		$this->db->bind('id', $data['id']); //we add id
		$this->db->execute();

		return $this->db->rowCount();
	}


}