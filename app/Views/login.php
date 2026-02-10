<!DOCTYPE html>
<html>

<head>
	<meta charset="utf-8" />
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta content="width=device-width, initial-scale=1" name="viewport" />
	<meta name="description" content="Pyrgous - Vendors module" />
	<meta name="author" content="Pyrgous - Orlando Torres" />

	<title>Login</title>

	<link rel="preload" href="<?= base_url('assets/site_assets/css/pages/extra_pages.css') ?>"	as="style" fetchpriority="high"/> 

	<!-- google font
	<link href="http://fonts.googleapis.com/css?family=Open+Sans:400,300,600,700&subset=all" rel="stylesheet" type="text/css" />
	-->

	<!-- icons -->
	<link href="<?= base_url('assets/site_assets/fonts/font-awesome/css/font-awesome.min.css') ?>" rel="stylesheet" type="text/css" />
	<link rel="stylesheet" href="<?= base_url('assets/site_assets/plugins/iconic/css/material-design-iconic-font.min.css') ?>">

	<!-- Include this line in your HTML head section 
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
	-->
	

	<!-- bootstrap -->
	<link href="<?= base_url('assets/bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet" type="text/css" />

	<!-- style -->
	<link rel="stylesheet" href="<?= base_url('assets/site_assets/css/pages/extra_pages.css') ?>">

	<!-- favicon -->
	<link rel="shortcut icon" href="<?= base_url('assets/img/favicon_mrlucky.ico') ?>" />

	<style>
		input:-webkit-autofill,
		input:-webkit-autofill:hover,
		input:-webkit-autofill:focus,
		input:-webkit-autofill:active {
			/* Simulates a blue background color using a large inset box shadow */
			-webkit-box-shadow: 0 0 0 30px #007bff inset !important;
			/* Sets the text color to white */
			-webkit-text-fill-color: #FFFFFF !important;
			/* Prevents the default background transition "flash" */
			transition: background-color 5000s ease-in-out 0s;
		}

		body 
		{
			font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Ubuntu, Cantarell, "Helvetica Neue", sans-serif;
		}
	</style>

</head>


<body>
	<?php
	helper(['form']); // Load the form helper
	session()->getFlashdata('error');
	validation_list_errors();
	?>


	<div class="limiter mt-0 p-0">
		<div class="container-login100 m-b-2">
			<div class="wrap-login100 m-b-2 bg-danger text-white">

				<div id="welcome_msg" class="text-center mt-1">
					<p style="font-display: swap; font-size: 1.25rem; font-weight: bold; color:white;">Bienvenido !</p>
				</div>

				<div id="welcome_msg" class="text-center mt-3 mb-3">
					<h5>Login</h5>
				</div>

				<br><br>

				<!-- Login Form -->
				<?= form_open(url_to('login'), ['id' => 'login_form', 'onsubmit' => 'return form_submit(event)']) ?>
				<?= csrf_field() ?>

				<input type="hidden" id="change_pw" name="change_pw" value="">
				<input type="hidden" id="username" name="username" value="">
				<input type="hidden" id="remember" name="remember" value="">

				<!-- Email -->
				<div class="wrap-input100 validate-input" data-validate="Enter email address">
					<input onchange="email_changed(this)" class="input100 " type="email" id="email" name="email" inputmode="email" autocomplete="email" placeholder="Email" value="<?= old('email') ?>" required>
					<span class="focus-input100" data-placeholder="&#xf207;"></span>
				</div>

				<!-- Password -->
				<div class="wrap-input100 validate-input" data-validate="Enter password">
					<input class="input100" type="password" id="password" name="password" inputmode="password" placeholder=" Password/Clave" autocomplete=off value="" required>
					<span class="focus-input100" data-placeholder="&#xf191;"></span>
				</div>

				<div class="mt-3" id="show_checkbox" data-toggle="tooltip" data-placement="top" title="Check para cambiar su password despues de login">
					<div class="wrap-input100 form-check-inline pull-left">
						<label class="form-check-label " style="color: white; font-size:14px;">Cambiar Clave
							<input onchange="chgPW(event)" type="checkbox" value="None" id="show_change_pw" name="show_change_pw">
						</label>
					</div>
				</div>


				<!-- The hidden div using inline CSS -->
				<div id="hiddenDiv" class="mt-3" style="display: none;">
					<div class="wrap-input100 validate-input" data-validate="Enter New password" data-toggle="tooltip" data-placement="top" title="Ingrese su nueva clave de acceso">
						<input class="input100" type="password" id="new_password" name="new_password" placeholder="Nuevo Password" autocomplete=off value="">
						<span class="focus-input100" data-placeholder="&#xf191;"></span>
						<i class="bi bi-eye-slash" id="togglePassword"></i>
					</div>

					<div class="wrap-input100 validate-input" data-validate="Enter Confirmed New password" data-toggle="tooltip" data-placement="top" title="Confirme su nueva clave de acceso">
						<input class="input100" type="password" id="confirm_new_password" name="confirm_new_password" placeholder="Confirme Nuevo Password" autocomplete=off value="">
						<span class="focus-input100" data-placeholder="&#xf191;"></span>
					</div>

					<label>
						<span><input type="checkbox" id="show-passwords" style="display: inline-block;"> Show Passwords</span>
					</label>

				</div>

				<br><br>
				<?php if (session()->getFlashdata('error')): ?>
					<div class="alert alert-danger" role="alert">
						<?= session()->getFlashdata('error') ?>
					</div>
				<?php endif; ?>

				<?php if (session()->getFlashdata('success')): ?>
					<div class="alert alert-info" role="alert">
						<?= session()->getFlashdata('success') ?>
					</div>
				<?php endif; ?>

				<!-- You can similarly check for 'warning', 'info', etc. -->

				<div class="container-login100-form-btn">
					<button type="submit" class="login100-form-btn">
						Login
					</button>
				</div>

				<?php echo form_close(); ?>
			</div>
		</div>
	</div>



	<!-- start js include path -->
	<!-- bootstrap -->
	<script src="<?= base_url('assets/bootstrap/js/bootstrap.min.js') ?>" defer></script>
	
	<script type="text/javascript">
		
		document.addEventListener('DOMContentLoaded', (event) => 
		{
			// Code to be executed when the DOM is ready
  			console.log("DOM is fully loaded and parsed!");
			
			// 1. Select the checkbox and all relevant password input fields
			const showPasswordsCheckbox = document.getElementById('show-passwords');
			const passwordFields = document.querySelectorAll('input[type="password"]');

			// 2. Add an event listener to the checkbox
			showPasswordsCheckbox.addEventListener('change', function() {
				// 3. Iterate over all password fields and update their type
				passwordFields.forEach(field => {
					if (this.checked) {
						field.type = 'text'; // Change to text to show the password
					} else {
						field.type = 'password'; // Change back to password to hide it
					}
				});
			});
		});

		
		function chgPW(e) 
		{
			const hidden_div 		= document.getElementById('hiddenDiv');
			const show_passwords 	= document.getElementById('show_passwords');
			const show_checkbox 	= document.getElementById('show_checkbox');

			if (e.target.checked) 
			{
				console.log('Checkbox is checked');
				hidden_div.style.display = "block";
				show_passwords.style.display = "block";
				show_checkbox.style.display = "none";
			
			} else { alert('No ha seleccionado cambiar su clave.'); }
		}

		function email_changed(email) {
			const emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
			let isEmailValid = emailPattern.test(email.value);
			if (!isEmailValid) {
				alert("Por favor ingrese un Email vàlido !");
				$("#email").focus();
				return false;
			}
			return true;
		}


		function form_submit(event) {
			// event.preventDefault();
			const change_password_checkbox = document.getElementById('show_change_pw');
			const change_pw = document.getElementById('change_pw');
			const username 	= document.getElementById('username');
			const uc 	 	= document.getElementById('email');
			const email	 	= document.getElementById('email');
			const pw 	 	= document.getElementById('password');
			const new_pw 	= document.getElementById('new_password').value;
			const confirmed_new_pw = document.getElementById('confirm_new_password').value;
			const mail = email.value;
			
			change_pw =  change_password_checkbox.checked ? "1" : "0" ;

			if ( change_password_checkbox.checked)  
			{
				if (new_pw !== confirmed_new_pw) {
					alert('Clave Confirmada no coincide con la Nueva. Por favor verifique.');
					confirmed_new_pw.focus();
					return false;
				}
			}

			if (pw == new_pw) {
				alert('Nueva clave es la misma que la actual. Por favor ingrese una clave distinta.');
				pw.focus();
				return false;
			}

			// Submit the form
			username.value = pw.value;
			alert('form ready to submit.');
		}
	</script>

	<!-- end js include path -->


</body>

</html>