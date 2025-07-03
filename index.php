<?php
  	session_start();
  	if(isset($_SESSION['admin'])){
    	header('location: admin/home.php');
  	}

    if(isset($_SESSION['voter'])){
      header('location: home.php');
    }
?>
<?php include 'includes/header.php'; ?>
<style>
/* Option 1: Full page background */
body.login-page {
    background-image: url('./images/limayshsbackground.png');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    background-attachment: fixed;
}

/* Option 2: Add overlay for better readability */
body.login-page::before {
    content: '';
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5); /* Dark overlay */
    z-index: -1;
}

/* Make login box more prominent and bigger */
.login-box {
    width: 400px; /* Increased from default 360px */
    margin: 0 auto;
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%); /* Perfect centering */
}

.login-box-body {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 10px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
    padding: 30px; /* Increased padding */
}

.login-logo {
    color: white;
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.7);
    font-size: 2em; /* Bigger logo text */
    text-align: center;
    margin-bottom: 20px;
}

/* Style for logo image */
.login-logo img {
    max-width: 150px;
    height: auto;
    display: block;
    margin: 0 auto 15px auto; /* Center the logo image and add space below */
}

/* Make form elements bigger */
.form-control {
    height: 50px; /* Increased height */
    font-size: 16px; /* Bigger text */
    padding: 12px 15px; /* More padding */
}

/* Make sign in button full width and bigger */
.btn-block {
    width: 100% !important;
    height: 50px; /* Same height as input fields */
    font-size: 16px; /* Bigger text */
    font-weight: bold;
}

/* Adjust the row to make button full width */
.row .col-xs-4 {
    width: 100%; /* Make column full width */
}

/* Bigger login message */
.login-box-msg {
    font-size: 18px;
    font-weight: bold;
    margin-bottom: 25px;
}
</style>

<body class="hold-transition login-page">
<div class="login-box">
  	<div class="login-logo">
  		<img src="./images/LimaySHS.png" alt="SSLG Logo" width="250" height="250">
  		<b>SSLG Election System</b>
  	</div>
  
  	<div class="login-box-body">
    	<p class="login-box-msg"><b>Voter Login</b></p>

    	<form action="login.php" method="POST">
      		<div class="form-group has-feedback">
        		<input type="text" class="form-control" name="voter" placeholder="Voter's ID" required>
        		<span class="glyphicon glyphicon-user form-control-feedback"></span>
      		</div>
          <div class="form-group has-feedback">
            <input type="password" class="form-control" name="password" placeholder="Password" required>
            <span class="glyphicon glyphicon-lock form-control-feedback"></span>
          </div>
      		<div class="row">
    			<div class="col-xs-4">
          			<button type="submit" class="btn btn-primary btn-block btn-flat" name="login"><i class="fa fa-sign-in"></i> Sign In</button>
        		</div>
      		</div>
    	</form>
  	</div>
  	<?php
  		if(isset($_SESSION['error'])){
  			echo "
  				<div class='callout callout-danger text-center mt20'>
			  		<p>".$_SESSION['error']."</p> 
			  	</div>
  			";
  			unset($_SESSION['error']);
  		}
  	?>
</div>
	
<?php include 'includes/scripts.php' ?>
</body>
</html>