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

	//add new method here
	//the $data in param of addStudentData below received data from $_POST in Students.php (add method)
	public function addStudentData($data)
	{
		//we make query insert data 
	
		$query = "INSERT INTO students VALUES
		(NULL, :name, :matric, :email, :faculty)";

		//we execute the query
		$this->db->query($query);

		//we bind: name below from :name above. It's filled with $data in param above. The ['name'] we get from the form (name="name")
		$this->db->bind('name', $data['name']); 
		//copy and paste the rest for matric etc at below
		$this->db->bind('matric', $data['matric']); 
		$this->db->bind('email', $data['email']); 
		$this->db->bind('faculty', $data['faculty']); 

		//lastly we execute
		$this->db->execute();

		//all of the code above are yet returning value as we need value for to be > 0 in add method. If the method resulted a number 1, it means there's a new line being added in our table. we need to return a value, but, in our database class we are yet having a method to count added the line or being deleted or edited. We make in our database wrapper 

		return $this->db->rowCount();//if this is successful, it will return number 1
	}
}