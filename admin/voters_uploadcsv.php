<?php
include 'includes/session.php';

if(isset($_POST['add'])){
    // Check if file was uploaded
    if(isset($_FILES['csv_file']) && $_FILES['csv_file']['error'] == 0){
        $file = $_FILES['csv_file'];
        
        // Validate file type
        $file_extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        if(strtolower($file_extension) != 'csv'){
            $_SESSION['error'] = 'Please upload a CSV file only.';
            header('location: voters.php');
            exit();
        }
        
        // Validate file size (5MB max)
        if($file['size'] > 5000000){
            $_SESSION['error'] = 'File size too large. Maximum 5MB allowed.';
            header('location: voters.php');
            exit();
        }
        
        $temp_file = $file['tmp_name'];
        
        // Open and read CSV file
        if(($handle = fopen($temp_file, 'r')) !== FALSE){
            $row_count = 0;
            $success_count = 0;
            $error_count = 0;
            $errors = array();
            
            // Skip header row if exists
            $header = fgetcsv($handle, 1000, ',');
            
            while(($data = fgetcsv($handle, 1000, ',')) !== FALSE){
                $row_count++;
                
                // Validate required fields (adjust based on your CSV structure)
                if(count($data) < 4){
                    $errors[] = "Row $row_count: Insufficient data columns";
                    $error_count++;
                    continue;
                }
                
                // Assuming CSV format: voters_id, lastname, firstname, password
                $voters_id = trim($data[0]);
                $password = trim($data[1]);
                $firstname = trim($data[2]);
                $lastname = trim($data[3]);
                $gradelevel = isset($data[4]) ? trim($data[4]) : '0'; // Optional field
                $section = isset($data[5]) ? trim($data[5]) : '0'; // Optional field
                $photo = isset($data[6]) ? trim($data[6]) : 'profile.png'; // Optional field
                
                // Validate data
                if(empty($voters_id) || empty($password) || empty($firstname) || empty($lastname) || empty($gradelevel) || empty($section) || empty($photo)){
                    $errors[] = "Row $row_count: Missing required fields";
                    $error_count++;
                    continue;
                }
                
                // Check if voter ID already exists
                $sql = "SELECT id FROM voters WHERE voters_id = '$voters_id'";
                $query = $conn->query($sql);
                
                if($query->num_rows > 0){
                    $errors[] = "Row $row_count: Voter ID '$voters_id' already exists";
                    $error_count++;
                    continue;
                }
                
                // Hash password using SHA256
                $hashed_password = hash('sha256', $password);
                
                // Insert voter data
                $sql = "INSERT INTO voters (voters_id, password, firstname, lastname, gradelevel, section, photo) 
                        VALUES ('$voters_id', '$hashed_password', '$firstname', '$lastname', '$gradelevel', '$section', '$photo')";
                
                if($conn->query($sql)){
                    $success_count++;
                } else {
                    $errors[] = "Row $row_count: Database error - " . $conn->error;
                    $error_count++;
                }
            }
            
            fclose($handle);
            
            // Set success/error messages
            if($success_count > 0){
                $_SESSION['success'] = "Successfully uploaded $success_count voters.";
            }
            
            if($error_count > 0){
                $error_msg = "Failed to upload $error_count records. ";
                if(count($errors) <= 5){
                    $error_msg .= "Errors: " . implode('; ', $errors);
                } else {
                    $error_msg .= "First 5 errors: " . implode('; ', array_slice($errors, 0, 5));
                }
                $_SESSION['error'] = $error_msg;
            }
            
        } else {
            $_SESSION['error'] = 'Error reading CSV file.';
        }
        
    } else {
        $_SESSION['error'] = 'Please select a CSV file to upload.';
    }
    
} else {
    $_SESSION['error'] = 'Invalid request.';
}

header('location: voters.php');
exit();
?>