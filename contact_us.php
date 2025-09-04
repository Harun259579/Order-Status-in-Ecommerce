<?php
require_once __DIR__.'/partials/header.php';
require_once __DIR__.'/partials/navbar.php';
require_once __DIR__ .'/config/dbconfig.php';

$flag = $_GET['msg'] ?? '';
?>

<div class="container mt-4">
	<div class="row">
		<div class="col-lg-7">
			<div class="card">
				<div class="card-body">
					<h4 class="mb-3">Contact Us</h4>
					<?php if($flag === 'ok'):?>
						<div class="alert alert-success">Thanks! your messbage has been submitted.</div>
						<?php elseif($flag === 'err'):?>
							<div class="alert alert-danger">Something went wrong. Please try again.</div>
						<?php endif; ?>

						<form method="POST" action="save_contact.php" class="needs-validation" novalidate>
							<div class="form-group">
								<label>Your Name</label>
								<input type="text" name="name" class="form-control">
								<div class="invalid-feedback">Name is required.</div>
							</div>

							<div class="form-group">
								<label>Email</label>
								<input type="email" name="email" class="form-control" required>
								<div class="invalid-feedback">Valid email is required.</div>
							</div>

							<div class="form-group">
								<label>Subject</label>
								<input type="text" name="subject" class="form-control" required>
								<div class="invalid-feedback">Enter Your Subject</div>
							</div>

							<div class="form-group">
								<label>Message</label>
								<textarea name="message" rows="5" class="form-control" required></textarea>
								<div class="invalid-feedback">Message cannot be empty</div>
							</div>

							<button class="btn btn-primary">Send</button>
						</form>					
				</div>
			</div>
		</div>

		<div class="col-lg-5 mt-3 mt-lg-0">
			<div class="card">
				<div class="card-body">
					<h5>Our Office</h5>
					<p>29 Purana Paltan, Noorjahan Sharif Plaza</p>
					<p><strong>Phone No:</strong>+88 01711-554785</p>
					<p><strong>Email:</strong>info@cogent.com</p>
				</div>
			</div>
		</div>
	</div>
</div>

<script type="text/javascript">
	(function(){

		'use strict';
		var forms = document.getElementsByClassName('needs-validation');
		Array.prototype.slice.call(forms).forEach(function(form){

			form.addEventListener('submit', function(e){
				if(!form.checkValidity())
				{
					e.preventDefault();
					e.stopPropagation();
				}

				for.classList.add('was-validated');
			}, false);	
		});
	})();
</script>

<?php require_once __DIR__ .'/partials/footer.php'; ?>