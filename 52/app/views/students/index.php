<div class="container mt-3">
	 <div class="row">
		<div class="col-lg-6">
			<?php Flasher::flash(); ?>
		</div>
	 </div>

	 <!-- A, make a new button. You can add mb-3 to make some adjustment  -->
		<div class="row mb-3">
			<div class="col-lg-6">
			<button type="button" class="btn btn-primary addDataButton" data-bs-toggle="modal" 		data-bs-target="#formModal">
  			Add Student Data
			</button>
			</div>
		</div>

		<!-- B, we make another new button. Copy and paste from A. Then, delete the button -->
		<div class="row mb-2">
			<div class="col-lg-6">
				<!-- C, we make a new form, which its action will point to find method in Students.php by using post method -->
				 <form action="<?= BASEURL; ?>/students/find" method="post">
					<!-- D, we make input element. go to bootstrap at input group (Button addons ). Delete mb-3 at div class below -->
					<!-- <div class="input-group mb-3"> -->
					<div class="input-group">
						<!-- E, change the placeholder input and delete the other label and write new label: name and id. Add also autocomplete to switch off the text being displayed automatically when we click at the search bar -->
						<!-- <input type="text" class="form-control" placeholder="Recipient's username" aria-label="Recipient's username" aria-describedby="button-addon2"> -->
						<input type="text" class="form-control" placeholder="student name" name="keyword" id="keyword" autocomplete="off">
						<!-- F, change the color from outline-secondary to primary. Change the type to submit and its id to searchButton -->
						<!-- <button class="btn btn-outline-secondary" type="button" id="button-addon2">Button</button> -->
						<button class="btn btn-primary" type="submit" id="searchButton">Search</button>
						<!-- G, when the search button is clicked, capture the the keyword data above and passed to find in students/find -->
					</div>
				 </form>
			</div>
		</div>

	<div class="row">
		<div class="col-lg-6">
			<!-- we cut the button below to be paste at A  -->
			<!-- <button type="button" class="btn btn-primary addDataButton" data-bs-toggle="modal" 		data-bs-target="#formModal">
  			Add Student Data
			</button> -->
			<!-- delete the br below also -->
			<!-- <br><br> -->
			<h3>Students Registration</h3>
					<ul class="list-group">
					<?php foreach($data['std'] as $std) : ?>
 					 	<li class="list-group-item">
							<?= $std['name']; ?>
							<a href="<?= BASEURL; ?>/students/delete/<?= $std['id']; ?>" 
							class="badge text-bg-danger float-end ms-1" onclick="return confirm('Are you sure?')">delete</a>
		
							<a href="<?= BASEURL; ?>/students/edit/<?= $std['id']; ?>" class="badge text-bg-success float-end ms-1 displayEditModal" data-bs-toggle="modal" data-bs-target="#formModal" data-id="<?= $std['id']; ?>" >edit</a>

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
				 <input type="hidden" name="id" id="id">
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