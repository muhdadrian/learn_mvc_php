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

	public function editStudentData($data)
	{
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
		$this->db->bind('id', $data['id']); 
		$this->db->execute();

		return $this->db->rowCount();
	}

	//we make a new method here
	public function findStudentData(){
		$keyword = $_POST['keyword']; //we capture the keyword from the search bar in the browser and we make a query at below
		$query = "SELECT * FROM students WHERE name LIKE :keyword";//we use LIKE for wildcard. If we use WHERE name =, the name must be precise. So, don't use = but LIKE. We bind with :keyword 
		$this->db->query($query); //we execute the query
		$this->db->bind('keyword', "%$keyword%"); //we bind the keyword and fill it with %$keyword%
		return $this->db->resultSet();//resultSet will return many data
		//the data will be sent to Students.php, then sent to $data['std'] in find method. Then, passed to index ($this->view('students/index', $data);) in the same method. After that, the data sent to students/index.php. It is used in foreach below the <ul class="list-group"> in Students Registration.
	}
}