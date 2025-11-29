<div class="container mt-3">
	 <div class="row">
		<div class="col-lg-6">
			<?php Flasher::flash(); ?>
		</div>
	 </div>

	<div class="row">
		<div class="col-lg-6">
			<!-- we add the addDataButton to the class at below -->
			<button type="button" class="btn btn-primary addDataButton" data-bs-toggle="modal" 		data-bs-target="#formModal">
  			Add Student Data
			</button>
			<br><br>
			<h3>Students Registration</h3>
					<ul class="list-group">
					<?php foreach($data['std'] as $std) : ?>
 					 	<li class="list-group-item">
							<?= $std['name']; ?>
							<a href="<?= BASEURL; ?>/students/delete/<?= $std['id']; ?>" 
							class="badge text-bg-danger float-end ms-1" onclick="return confirm('Are you sure?')">delete</a>
							<!-- change the primary to warning (yellow) / success (green) color at below -->
							 <!-- copy these: data-bs-toggle="modal" 		data-bs-target="#formModal" from button at above so that whenever we click the edit button, the same form will appear when we clicked Add Student Data button  -->
								<!-- we'll change the words in the form by using jQuery -->

							<a href="<?= BASEURL; ?>/students/edit/<?= $std['id']; ?>" class="badge text-bg-success float-end ms-1 displayEditModal" data-bs-toggle="modal" data-bs-target="#formModal">edit</a>

							<a href="<?= BASEURL; ?>/students/detail/<?= $std['id']; ?>" class="badge text-bg-primary float-end ms-1">detail</a>
						</li>
							<?php endforeach; ?>
					</ul>
		</div>
	</div>
</div>

<div class="modal fade" id="formModal" tabindex="-1" aria-labelledby="titleModal" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="titleModal">Add Student Data</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
				 <form action="<?= BASEURL; ?>/students/add" method="post">
				 <div class="mb-3">
					<label for="name" class="form-label">Name</label>
					<input type="text" class="form-control" id="name" name="name" >
				</div>

				<div class="mb-3">
					<label for="matric" class="form-label">Matric No</label>
					<input type="number" class="form-control" id="matric" name="matric" >
				</div>

				<div class="mb-3">
					<label for="email" class="form-label">Email</label>
					<input type="email" class="form-control" id="email" name="email" >
				</div>

				<div class="form-floating">
					<select class="form-select" id="faculty" name="faculty" aria-label="Floating label select example">
						<option value="Software Engineering">Software Engineering</option>
						<option value="Islamic Finance">Islamic Finance</option>
						<option value="Medicine">Medicine</option>
						<option value="Syariah">Syariah</option>
			
					</select>
					<label for="faculty">Faculty</label>
				</div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Add Data</button>
				</form>
      </div>
    </div>
  </div>
</div>