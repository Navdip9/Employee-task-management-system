<?php

require_once ('dbh.php');

if(isset($_POST['updatepic']))
{
    $id = mysqli_real_escape_string($conn, $_POST['id']);
    
    // Handle file upload
    $files = $_FILES['file'];
    $filename = $files['name'];
    $filrerror = $files['error'];
    $filetemp = $files['tmp_name'];
    $fileext = explode('.', $filename);
    $filecheck = strtolower(end($fileext));
    $fileextstored = array('png' , 'jpg' , 'jpeg');

    if(in_array($filecheck, $fileextstored)){
        // Generate unique filename to avoid conflicts
        $newfilename = 'profile_' . $id . '_' . time() . '.' . $filecheck;
        $destinationfile = 'images/'.$newfilename;
        
        if(move_uploaded_file($filetemp, $destinationfile)){
            // Update the database with new picture path
            $result = mysqli_query($conn, "UPDATE `employee` SET `pic`='$destinationfile' WHERE id=$id");
            
            if($result){
                echo ("<SCRIPT LANGUAGE='JavaScript'>
                window.alert('Profile Picture Updated Successfully!')
                window.location.href='../myprofile.php?id=$id';
                </SCRIPT>");
            } else {
                echo ("<SCRIPT LANGUAGE='JavaScript'>
                window.alert('Failed to update profile picture in database')
                window.location.href='../myprofile.php?id=$id';
                </SCRIPT>");
            }
        } else {
            echo ("<SCRIPT LANGUAGE='JavaScript'>
            window.alert('Failed to upload file')
            window.location.href='../myprofile.php?id=$id';
            </SCRIPT>");
        }
    } else {
        echo ("<SCRIPT LANGUAGE='JavaScript'>
        window.alert('Invalid file type. Please upload PNG, JPG, or JPEG files only.')
        window.location.href='../myprofile.php?id=$id';
        </SCRIPT>");
    }
}

?> 