<?php include('inc/header.php'); ?>

       

        <!-- Recent Orders -->
        <div class="content-card">
            <div class="card-header-custom">
                <h5>SLider New</h5>
                <button class="btn-primary-custom">View All</button>
            </div>
            <div style="overflow-x: auto;">
                <div class="row">
                    <div class="col-md-12">
                        <form action="./slider_new_act.php" method="post">

                        
                            
                            <div class="mb-3">
                                <label for="slider_title" class="form-label">Slider Title</label>
                                <input type="text" class="form-control" id="slider_title" name="slider_title" required>
                            </div>
                            <div class="mb-3">
                                <label for="slider_text" class="form-label">Slider Description</label>
                                <textarea class="form-control" id="slider_text" name="slider_text" rows="3" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="slider_image" class="form-label">Slider Image</label>
                                <input type="file" class="form-control" id="slider_image" name="slider_image" >
                            </div>
                            <button type="submit" class="btn btn-primary">Add Slider</button>

                            </form>
                    </div>
                </div>
            </div>
        </div>

       
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>