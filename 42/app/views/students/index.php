<!-- <div class="container mt-5"> -->
<div class="container mt-3">
	<div class="row">
		<div class="col-6">
			<!-- add button at below -->
			 <!-- Button trigger modal -->
			<button type="button" class="btn btn-primary" data-bs-toggle="modal" 		data-bs-target="#formModal">
  			Add Student Data
			</button>
			<br><br>
			<h3>Students Registration</h3>
					<ul class="list-group">
					<?php foreach($data['std'] as $std) : ?>
 					 	<li class="list-group-item d-flex justify-content-between align-items-start">
							<?= $std['name']; ?>
						<a href="<?= BASEURL; ?>/students/detail/<?= $std['id']; ?>" class="badge text-bg-primary ">detail</a>
						</li>
							<?php endforeach; ?>
					</ul>
		</div>
	</div>
</div>

<!-- Modal -->
<div class="modal fade" id="formModal" tabindex="-1" aria-labelledby="titleModal" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="titleModal">Add Student Data</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <!-- make a form 1st -->
				 <!-- method below is the default property of the action -->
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

				<!-- combo box -->
				<div class="form-floating">
					 <!-- change the id below to faculty and add name also faculty -->
					<select class="form-select" id="faculty" name="faculty" aria-label="Floating label select example">
						<!-- fill the option below -->
						<option value="Software Engineering">Software Engineering</option>
						<option value="Islamic Finance">Islamic Finance</option>
						<option value="Medicine">Medicine</option>
						<option value="Syariah">Syariah</option>
			
					</select>
					  <!-- change the for below to faculty -->
					<label for="faculty">Faculty</label>
				</div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
				<!-- change the type below from button to submit so that it will send data -->
        <button type="submit" class="btn btn-primary">Add Data</button>
				</form>
      </div>
    </div>
  </div>
</div>