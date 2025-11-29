<div class="container mt-5">
	<!-- we make card. go to bootstrap. Find card. Copy and paste the code -->
	<div class="card" style="width: 18rem;">
  <div class="card-body">

    <!-- <h5 class="card-title">Card title</h5> -->
				<!-- change the title above to below with php tag -->
				<h5 class="card-title"><?= $data['std']['name']; ?></h5>
    <!-- <h6 class="card-subtitle mb-2 text-body-secondary">Card subtitle</h6> -->
		 <!-- inject code above to php tag to below -->
		 <h6 class="card-subtitle mb-2 text-body-secondary"><?= $data['std']['matric']; ?></h6>
    <!-- <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p> -->
		 <!-- inject code above to php tag at below -->
		 <p class="card-text"><?= $data['std']['email']; ?></p>
		 <p class="card-text"><?= $data['std']['faculty']; ?></p>
    <!-- <a href="#" class="card-link">Card link</a> -->
		 <!-- change code above to below -->
		 <a href="<?= BASEURL; ?>/students" class="card-link">Return</a>
    <!-- <a href="#" class="card-link">Another link</a> | Delete this line-->
  </div>
</div>
</div>
