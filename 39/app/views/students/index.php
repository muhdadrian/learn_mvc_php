<div class="container mt-5">
	<div class="row">
		<div class="col-6">
			<h3>Students Registration</h3>
			
					<!-- a, move the foreach above to in between the ul below -->

					<ul class="list-group">
					<?php foreach($data['std'] as $std) : ?>
 					 	<li class="list-group-item"><?= $std['name']; ?></li>
						<!-- c, change the li content to php echo  -->
							<?php endforeach; ?>
					</ul>
				
					 <!-- b, move the endfor each also to under li at above -->
		</div>
	</div>
</div>