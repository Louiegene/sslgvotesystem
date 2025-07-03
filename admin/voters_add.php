<?php
	include 'includes/session.php';

	if(isset($_POST['add'])){
		$firstname = $_POST['firstname'];
		$lastname = $_POST['lastname'];
		$gradelevel = $_POST['gradelevel'];
		$section = $_POST['section'];
		$password = hash('sha256', $_POST['password']);
		// $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
		$filename = $_FILES['photo']['name'];
		if(!empty($filename)){
			move_uploaded_file($_FILES['photo']['tmp_name'], '../images/'.$filename);	
		}
		//generate voters id with format YYYY-MMDD + sequential number
		$current_date = date('Y-md'); // Gets current year and month-day (e.g., 2025-0629)
		
		// Get the highest existing voter ID for today to determine next number
		$check_sql = "SELECT voters_id FROM voters WHERE voters_id LIKE '$current_date%' ORDER BY voters_id DESC LIMIT 1";
		$result = $conn->query($check_sql);
		
		if($result->num_rows > 0){
			$row = $result->fetch_assoc();
			$last_id = $row['voters_id'];
			// Extract the number part and increment
			$last_number = intval(substr($last_id, -1));
			$next_number = $last_number + 1;
		} else {
			$next_number = 1;
		}
		
		$voter = $current_date . $next_number;

		$sql = "INSERT INTO voters (voters_id, password, firstname, lastname, gradelevel, section, photo) VALUES ('$voter', '$password', '$firstname', '$lastname', '$gradelevel', '$section', '$filename')";
		if($conn->query($sql)){
			$_SESSION['success'] = 'Voter added successfully';
		}
		else{
			$_SESSION['error'] = $conn->error;
		}

	}
	else{
		$_SESSION['error'] = 'Fill up add form first';
	}

	header('location: voters.php');
?>