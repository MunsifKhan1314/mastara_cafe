<?php 
include('inc/db.php');

try {
    $about_us_title = $_POST['about_us_title'];
    $about_us_text = $_POST['about_us_text'];


    // Handle file upload
    // if(isset($_FILES['slider_image']) && $_FILES['slider_image']['error'] == 0){
    //     $target_dir = "uploads/";
    //     $target_file = $target_dir . basename($_FILES["slider_image"]["name"]);
    //     move_uploaded_file($_FILES["slider_image"]["tmp_name"], $target_file);
    //     $slider_image = $target_file;
    // } else {
    //     $slider_image = null; // or set a default image path
    // }


    $sql = "INSERT INTO about_us (about_us_title, about_us_text) 
                        VALUES (:about_us_title, :about_us_text)";
    $stm = $con->prepare($sql);

    // var_dump($sql);
    // die();


    $stm->bindParam(':about_us_title', $about_us_title);
    $stm->bindParam(':about_us_text', $about_us_text);
    // $stm->bindParam(':slider_image', $slider_image);
    $stm->execute();


    
    // Set parameters and execute



    header("Location: about_us_list.php");
    exit();
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}