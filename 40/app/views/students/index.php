<div class="container mt-5">
	<div class="row">
		<div class="col-6">
			<h3>Students Registration</h3>
			
					<ul class="list-group">
					<?php foreach($data['std'] as $std) : ?>
 					 	<li class="list-group-item d-flex justify-content-between align-items-start">
							<?= $std['name']; ?>
						<!-- <a href="" class="badge text-bg-primary ">detail</a> -->
						 <!-- we create php tag link above to below inside href. The detail will send the if of the student from the php tag -->
						<a href="<?= BASEURL; ?>/students/detail/<?= $std['id']; ?>" class="badge text-bg-primary ">detail</a>
						</li>
							<?php endforeach; ?>
					</ul>
		</div>
	</div>
</div>