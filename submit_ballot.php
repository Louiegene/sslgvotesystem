<?php
    include 'includes/session.php';
    include 'includes/slugify.php';

    if(isset($_POST['vote'])){
        // 1. Check if the voter has already submitted a ballot
        $voter_id = $voter['id'];
        $check_vote = "SELECT * FROM votes WHERE voters_id = '$voter_id'";
        $vquery = $conn->query($check_vote);

        if($vquery->num_rows > 0){
            $_SESSION['error'][] = 'You have already submitted your ballot.';
        }
        elseif(count($_POST) == 1){
            $_SESSION['error'][] = 'Please vote at least one candidate';
        }
        else{
            $_SESSION['post'] = $_POST;
            $sql = "SELECT * FROM positions";
            $query = $conn->query($sql);
            $error = false;
            $sql_array = array();

            while($row = $query->fetch_assoc()){
                $position = slugify($row['description']);
                $pos_id = $row['id'];
                if(isset($_POST[$position])){
                    if($row['max_vote'] > 1){
                        if(count($_POST[$position]) > $row['max_vote']){
                            $error = true;
                            $_SESSION['error'][] = 'You can only choose '.$row['max_vote'].' candidates for '.$row['description'];
                        }
                        else{
                            foreach($_POST[$position] as $key => $values){
                                $sql_array[] = "INSERT INTO votes (voters_id, candidate_id, position_id) VALUES ('$voter_id', '$values', '$pos_id')";
                            }
                        }
                    }
                    else{
                        $candidate = $_POST[$position];
                        $sql_array[] = "INSERT INTO votes (voters_id, candidate_id, position_id) VALUES ('$voter_id', '$candidate', '$pos_id')";
                    }
                }
            }

            if(!$error){
                // Execute all queries
                foreach($sql_array as $sql_row){
                    $conn->query($sql_row);
                }
                unset($_SESSION['post']);
                $_SESSION['success'] = 'Ballot Submitted';
            }
        }
    }
    else{
        $_SESSION['error'][] = 'Select candidates to vote first';
    }

    header('location: home.php');
    exit(); // Always use exit after header redirect
?>