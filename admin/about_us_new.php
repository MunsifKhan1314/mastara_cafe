<?php include('inc/header.php'); ?>

       

        <!-- Recent Orders -->
        <div class="content-card">
            <div class="card-header-custom">
                <h5>Add about us</h5>
                <!-- <button class="btn-primary-custom">View All</button> -->
            </div>
            <div style="overflow-x: auto;">
                <div class="row">
                    <div class="col-md-12">

                        <form action="./about_us_new_act.php" method="post">

                        
                            
                            <div class="mb-3">
                                <label for="about_us_title" class="form-label">About Us Title</label>
                                <input type="text" class="form-control" id="about_us_title" name="about_us_title" required>
                            </div>
                            <div class="mb-3">
                                <label for="about_us_image" class="form-label">About Us Image</label>
                                <input type="file" class="form-control" id="about_us_image" name="about_us_image" >
                            </div>
                            <div class="mb-3">
                                <label for="about_us_text" class="form-label">About Us Description</label>
                                <textarea class="form-control" id="about_us_text" name="about_us_text" rows="3" required></textarea>
                            </div>

                            <button type="submit" class="btn btn-primary">Add About Us</button>

                        </form>

                    </div>
                </div>
            </div>
        </div>

       
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>