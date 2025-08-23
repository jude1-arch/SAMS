<?php
    include 'includes/lock.php';
    include('includes/config.php');
	
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link href="bootstrap-5.3.2-dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="bootstrap-5.3.2-dist/js/bootstrap.bundle.min.js"></script>
	<title>Home</title>
</head>
</style>
<body>
	<?php
		include('includes/user-header.php');

	?>

	<!-- About section -->
	<section style="background-image: url('image/bg.jpg'); background-size: cover; background-position: center; padding: 50px 0;">
		 <div class="container p-3">
			<div class="row px-5">
				<div class="col-lg-12 col-md-12 col-12 text-light text-center">
					<h1 class="display-5 mb-3 fw-bolder">About Our Scholarships</h1>
					<p class="text-light fs-5 mb-4">Our scholarships offer financial assistance to deserving students, ensuring they can focus on their education. We are committed to helping students achieve their academic goals and succeed.</p>
            		<a class="btn text-light" style="background-color: brown;" href="scholarships.php" role="button">Browse Scholarships</a>
				</div>
			</div>	
		 </div>
	</section>

	<!-- Features Section -->
	<section class="features py-5 bg-light">
	<div class="container">
		<div class="row text-center">
		<div class="col-md-12">
			<h2 class="mb-4" style="color: brown;">Key Features</h2>
			<p class="mb-5">Discover how our system makes managing scholarships easier and more accessible.</p>
		</div>

		<!-- Feature 1 -->
		<div class="col-md-4 mb-4">
			<div class="feature-box p-4 shadow-sm bg-white">
			<i class="bi bi-clipboard-check display-4 text-primary mb-3"></i>
			<h5 class="feature-title" style="color: brown;">Easy Application Process</h5>
			<p class="feature-description">Simplify your scholarship application with our user-friendly interface.</p>
			</div>
		</div>

		<!-- Feature 2 -->
		<div class="col-md-4 mb-4">
			<div class="feature-box p-4 shadow-sm bg-white">
			<i class="bi bi-graph-up display-4 text-success mb-3"></i>
			<h5 class="feature-title" style="color: brown;">Real-Time Status Tracking</h5>
			<p class="feature-description">Monitor your application progress and get instant updates.</p>
			</div>
		</div>

		<!-- Feature 3 -->
		<div class="col-md-4 mb-4">
			<div class="feature-box p-4 shadow-sm bg-white">
			<i class="bi bi-shield-lock display-4 text-warning mb-3"></i>
			<h5 class="feature-title" style="color: brown;">Secure Data Management</h5>
			<p class="feature-description">Your information is safe with our robust data security measures.</p>
			</div>
		</div>

		</div>
	</div>
	</section>

	<hr>

	<!-- Steps to Apply Section -->
	<section class="steps-to-apply py-5">
  <div class="container-lg">
    <div class="row text-center">
      <div class="col-md-12">
        <h2 class="mb-4" style="color: brown;">Steps to Apply</h2>
        <p class="mb-5">Follow these simple steps to apply for scholarships with ease.</p>
      </div>
    </div>
    <div class="row text-center align-items-stretch">
      
      <!-- Step 1 -->
      <div class="col-md-4 mb-4">
        <div class="step-box p-4 shadow-sm bg-white border h-100">
          <i class="bi bi-person-plus display-4 text-primary mb-3"></i>
          <h5 class="step-title" style="color: brown;">Step 1: Register</h5>
          <p class="step-description">Create an account with your details to get started.</p>
        </div>
      </div>

      <!-- Step 2 -->
      <div class="col-md-4 mb-4">
        <div class="step-box p-4 shadow-sm bg-white border h-100">
          <i class="bi bi-search display-4 text-success mb-3"></i>
          <h5 class="step-title" style="color: brown;">Step 2: Browse Scholarships</h5>
          <p class="step-description">Explore available scholarships that match your profile.</p>
        </div>
      </div>

      <!-- Step 3 -->
      <div class="col-md-4 mb-4">
        <div class="step-box p-4 shadow-sm bg-white border h-100">
          <i class="bi bi-file-earmark-check display-4 text-warning mb-3"></i>
          <h5 class="step-title" style="color: brown;">Step 3: Apply</h5>
          <p class="step-description">Submit your application online with a few simple clicks.</p>
        </div>
      </div>

    </div>
  </div>
</section>


	<!-- Call to Action Section -->
	<section class="call-to-action py-5 text-dark" style="background-color:rgb(239, 234, 234);">
	<div class="container text-center">
		<h2 class="mb-4">Don’t Miss Out on Scholarship Opportunities!</h2>
		<p class="mb-3">Apply today and take the next step toward achieving your educational dreams.</p>
		<a href="scholarships.php" style="background-color: brown;" class="btn text-light">Apply Now</a>
	</div>
	</section>

	<?php
		include('includes/footer.php');
	?>
</body>
</html>