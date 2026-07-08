<?php
include('includes/initial.php');

?>
    <div class="container ">
        <div class="row">
            <div class="col-md-3 text-center">
                <div class="box">
                    <i class="fa-solid fa-user fa-2xl"></i> 
                    <h3 class="mt-3">Users</h3>
                    <h5>100</h5>
                    <a href="users.php" class="btn btn-primary">View </a>
                    
                </div>
                
            </div>
                <div class="col-md-3 text-center">
                <div class="box">
                   <i class="fa-solid fa-layer-group fa-2xl"></i>
                    <h3 class="mt-3">Categories</h3>
                    <h5>100</h5>
                    <a href="categories.php" class="btn btn-warning">View </a>
                    
                </div>
                
            </div>
                <div class="col-md-3 text-center">
                <div class="box">
                   <i class="fa-solid fa-envelope fa-2xl"></i>
                    <h3 class="mt-3">Posts</h3>
                    <h5>100</h5>
                    <a href="posts.php" class="btn btn-danger">View </a>
                    
                </div>
                
            </div>
                <div class="col-md-3 text-center">
                <div class="box">
                   <i class="fa-solid fa-message fa-2xl"></i> 
                    <h3 class="mt-3">Comments</h3>
                    <h5>100</h5>
                    <a href="comments.php" class="btn btn-success">View </a>
                    
                </div>
                
            </div>
        </div>
    </div>

<?php
include('includes/temp/footer.php');
?>