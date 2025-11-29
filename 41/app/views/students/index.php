<div class="container mt-5">
	<div class="row">
		<div class="col-6">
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