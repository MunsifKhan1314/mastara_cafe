<?php 
include('inc/db.php');

try {
    $slider_title = $_POST['slider_title'];
    $slider_text = $_POST['slider_text'];


    // Handle file upload
    // if(isset($_FILES['slider_image']) && $_FILES['slider_image']['error'] == 0){
    //     $target_dir = "uploads/";
    //     $target_file = $target_dir . basename($_FILES["slider_image"]["name"]);
    //     move_uploaded_file($_FILES["slider_image"]["tmp_name"], $target_file);
    //     $slider_image = $target_file;
    // } else {
    //     $slider_image = null; // or set a default image path
    // }


    $sql = "INSERT INTO sliders (slider_title, slider_text) 
                        VALUES (:slider_title, :slider_text)";
    $stm = $con->prepare($sql);

    // var_dump($sql);
    // die();


    $stm->bindParam(':slider_title', $slider_title);
    $stm->bindParam(':slider_text', $slider_text);
    // $stm->bindParam(':slider_image', $slider_image);
    $stm->execute();


    
    // Set parame   ters and execute
    
    
    

    
    header("Location: slider_list.php");
    exit();
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}