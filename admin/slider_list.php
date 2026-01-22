<?php include('inc/header.php'); 
include('inc/db.php');
?>

       

        <!-- Recent Orders -->
        <div class="content-card">
            <div class="card-header-custom">
                <h5>SLider New</h5>
                <button class="btn-primary-custom">View All</button>
            </div>
            <div style="overflow-x: auto;">

            <div class="row">
                <div class="col-md-12">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>S No </th>
                                <th>Slider Title</th>
                                <th>Slider Text</th>
                                <!-- <th>Slider Image</th> -->
                                <th>Action</th>
                            </tr>

                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT * FROM sliders";
                            $result = $con->prepare($sql);
                            $result->execute();
                            $sn = 1;
                                while($row = $result->fetch(PDO::FETCH_OBJ)){ ?>
                                    
                                    <tr>
                                        <td><?php echo $sn; ?></td>
                                        <td><?php echo $row->slider_title; ?></td>
                                        <td><?php echo $row->slider_text; ?></td>
                                        <!-- <td><img src="<?php echo $row->slider_image; ?>" alt="<?php echo $row->slider_title; ?> " width="100"></td> -->
                                        <td>
                                            <a href="slider_edit.php?edit_id=<?php echo $row->id; ?>" class="btn btn-sm btn-warning">Edit</a>
                                            <a href="slider_delete.php?delete_id=<?php echo $row->id; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this slider?')">Delete</a>
                                        </td>
                                    </tr>

                                <?php 
                            $sn++;
                            } ?>
                                    
                    </table>
                </div>
            </div>
                
            </div>
        </div>

       
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>