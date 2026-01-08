<?php
    include 'includes/session.php';

    if(isset($_POST['add'])){
        $firstname = $_POST['firstname'];
        $lastname = $_POST['lastname'];
        $position = $_POST['position'];
        $platform = $_POST['platform'];
        $filename = $_FILES['photo']['name'];

        if(!empty($filename)){
            move_uploaded_file($_FILES['photo']['tmp_name'], '../images/'.$filename);   
        }

        // 1. Prepare the SQL template with placeholders (?)
        $sql = "INSERT INTO candidates (position_id, firstname, lastname, photo, platform) VALUES (?, ?, ?, ?, ?)";
        
        // 2. Prepare the statement
        $stmt = $conn->prepare($sql);
        
        // 3. Bind the parameters 
        // "issss" means: integer, string, string, string, string
        $stmt->bind_param("issss", $position, $firstname, $lastname, $filename, $platform);

        // 4. Execute the statement
        if($stmt->execute()){
            $_SESSION['success'] = 'Candidate added successfully';
        }
        else{
            $_SESSION['error'] = $stmt->error;
        }
        
        $stmt->close();
    }
    else{
        $_SESSION['error'] = 'Fill up add form first';
    }

    header('location: candidates.php');
?>