<?php
	include 'includes/session.php';

	if(isset($_POST['edit'])){
		$id = $_POST['id'];
		$firstname = $_POST['firstname'];
		$lastname = $_POST['lastname'];
		$gradelevel = $_POST['gradelevel'];
		$section = $_POST['section'];  // Fixed: was overwriting $gradelevel
		$password = $_POST['password'];

		// Use prepared statement to prevent SQL injection
		$sql = "SELECT * FROM voters WHERE id = ?";
		$stmt = $conn->prepare($sql);
		$stmt->bind_param("i", $id);
		$stmt->execute();
		$result = $stmt->get_result();
		$row = $result->fetch_assoc();

		if($password == $row['password']){
			$password = $row['password'];
		}
		else{
			$password = password_hash($password, PASSWORD_DEFAULT);
		}

		// Use prepared statement for update to prevent SQL injection
		$sql = "UPDATE voters SET firstname = ?, lastname = ?, gradelevel = ?, section = ?, password = ? WHERE id = ?";
		$stmt = $conn->prepare($sql);
		$stmt->bind_param("sssssi", $firstname, $lastname, $gradelevel, $section, $password, $id);
		
		if($stmt->execute()){
			$_SESSION['success'] = 'Voter updated successfully';
		}
		else{
			$_SESSION['error'] = $conn->error;
		}
		
		$stmt->close();
	}
	else{
		$_SESSION['error'] = 'Fill up edit form first';
	}

	header('location: voters.php');
	exit(); // Always add exit after header redirect

?>