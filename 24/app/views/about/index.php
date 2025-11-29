<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>About</title>
</head>
<body>
	<h1>About Me</h1>
	<!-- 1st we replace the paragraph below to the next paragraph -->

	 <!-- <p>Hello, I am Adrian, I am aged 43 and I am a programmer.</p> -->
	 
	 <!-- we capture the data below from the controller in About.php -->
	 <p>Hello, I am <?= $data['name']; ?>, I am aged <?= $data['age']; ?> and I am a <?= $data['job']; ?>.</p>

	 <!-- now we can use the data in the view. Try accessing the URL below -->
	 <!-- http://localhost/mvc/24/public/about/index/Sarah/Doctor/25  -->

	 <!-- 2nd, check About.php -->

	 <!-- 3rd, change the relevant HMTL in php file to template for convenience in using css/bootsrap/jQuery -->
	<!-- 4th, we make a new folder in views named template -->
	 <!-- 5th we make files in template folder: header.php -->
		<!-- 6th go to 25 -->
</body>
</html>