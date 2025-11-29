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

	//make a delete method where it received an $id
	public function deleteStudentData($id)
	{
		$query = "DELETE FROM students WHERE id = :id";// :id means we bind
		$this->db->query($query); //we execute the query
		//we then binding at below ('id' is bound by using $id)
		$this->db->bind('id', $id);// the 'id' is from :id above. It takes the data in $id from $id in the param above
		//we execute at below
		$this->db->execute();
		//lastly, we find whether there's any affected line or not:
		return $this->db->rowCount();//if successful to be deleted, it will return number 1. If it returned 1, so the $this->model('Students_model')->deleteStudentData($id) > 0 in Students.php (delete method) will return true . If it returned true, the page will be redirect (header) to controller student (index method) and the flash message will be set. Now try to delete one data
	}
}