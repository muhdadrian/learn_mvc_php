	<!-- below is a bootstrap class -->
<div class="container mt-5">
	<div class="row">
		<div class="col-6">
			<h3>Students Registration</h3>
				<?php foreach($data['std'] as $std) : ?>
					<ul>
						<li><?= $std['name']; ?></li>
						<li><?= $std['matric']; ?></li>
						<li><?= $std['email']; ?></li>
						<li><?= $std['faculty']; ?></li>
					</ul>
					<?php endforeach; ?>
		</div>
	</div>
</div>