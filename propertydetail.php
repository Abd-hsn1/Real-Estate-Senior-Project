<?php 
ini_set('session.cache_limiter', 'public');
session_cache_limiter(false);
session_start();
include("config.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Meta -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Real Estate PHP">
    <meta name="author" content="Unicoder">
    <link rel="shortcut icon" href="images/favicon.ico">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Muli:400,500,600,700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Comfortaa:400,700" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/bootstrap-slider.css">
    <link rel="stylesheet" href="css/jquery-ui.css">
    <link rel="stylesheet" href="css/layerslider.css">
    <link rel="stylesheet" href="css/color.css" id="color-change">
    <link rel="stylesheet" href="css/owl.carousel.min.css">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="fonts/flaticon/flaticon.css">
    <link rel="stylesheet" href="css/style.css">

    <title>Property Detail | Real Estate PHP</title>
</head>
<body>
<div id="page-wrapper">
    <div class="row"> 
        <!-- Header -->
        <?php include("include/header.php"); ?>

        <!-- Banner -->
        <div class="banner-full-row page-banner" style="background-image:url('images/breadcromb.jpg');">
            <div class="container">
                <div class="row">
                    <div class="col-md-6">
                        <h2 class="page-name float-left text-white text-uppercase mt-1 mb-0"><b>Property Detail</b></h2>
                    </div>
                    <div class="col-md-6">
                        <nav aria-label="breadcrumb" class="float-left float-md-right">
                            <ol class="breadcrumb bg-transparent m-0 p-0">
                                <li class="breadcrumb-item text-white"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">Property Detail</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
        <!-- Banner End -->

        <div class="full-row">
            <div class="container">
                <div class="row">
                    <?php
                    $query = mysqli_query($con, "
                        SELECT property.*, user.* 
                        FROM property, user 
                        WHERE property.uid = user.uid 
                     ");

                    while ($row = mysqli_fetch_assoc($query)) {
                    ?>
                    <!-- Property Detail Section -->
                    <div class="col-lg-8">
                        <div class="row">
                            <div class="col-md-12">
                                <div id="single-property" style="width:1200px; height:700px; margin:30px auto 50px;">
                                    <div class="ls-slide"><img src="admin/property/<?php echo $row['pimage']; ?>" class="ls-bg" alt=""></div>
                                    <div class="ls-slide"><img src="admin/property/<?php echo $row['pimage1']; ?>" class="ls-bg" alt=""></div>
                                    <div class="ls-slide"><img src="admin/property/<?php echo $row['pimage2']; ?>" class="ls-bg" alt=""></div>
                                    <div class="ls-slide"><img src="admin/property/<?php echo $row['pimage3']; ?>" class="ls-bg" alt=""></div>
                                    <div class="ls-slide"><img src="admin/property/<?php echo $row['pimage4']; ?>" class="ls-bg" alt=""></div>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="bg-success d-table px-3 py-2 rounded text-white text-capitalize">
                                    For <?php echo $row['stype']; ?>
                                </div>
                                
                                <span class="d-block text-capitalize">
                                    <i class="fas fa-map-marker-alt text-success font-12"></i> 
                                    &nbsp;<?php echo $row['city']; ?>
                                </span>
                            </div>
                            <div class="col-md-6 text-md-right">
                                <div class="text-success h5 my-2">$<?php echo number_format($row['price']); ?></div>
                                <div>Price</div>
                            </div>
                        </div>

                        <div class="property-details">
                            <div class="bg-gray property-quantity px-4 pt-4 w-100">
                                <ul>
                                    <li><span class="text-secondary"><?php echo $row['size']; ?></span> Sqft</li>
                                    <li><span class="text-secondary"><?php echo $row['bedroom']; ?></span> Bedroom</li>
                                    <li><span class="text-secondary"><?php echo $row['bathroom']; ?></span> Bathroom</li>
                                    <li><span class="text-secondary"><?php echo $row['balcony']; ?></span> Balcony</li>
                                    <li><span class="text-secondary"><?php echo $row['hall']; ?></span> Hall</li>
                                    <li><span class="text-secondary"><?php echo $row['kitchen']; ?></span> Kitchen</li>
                                </ul>
                            </div>


                            
                            <h5 class="mt-5 mb-4 text-secondary">Property Summary</h5>
                            <div class="table-striped font-14 pb-2">
                                <table class="w-100">
                                    <tbody>
                                        <tr>
                                            <td>BHK :</td>
                                            <td><?php echo $row['bhk']; ?></td>
                                            <td>Property Type :</td>
                                            <td><?php echo $row['type']; ?></td>
                                        </tr>
                                        <tr>
                                            <td>Floor :</td>
                                            <td><?php echo $row['floor']; ?></td>
                                            <td>Total Floor :</td>
                                            <td><?php echo $row['totalfloor']; ?></td>
                                        </tr>
                                        <tr>
                                            <td>City :</td>
                                            <td><?php echo $row['city']; ?></td>
                                            <td>State :</td>
                                            <td><?php echo $row['state']; ?></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            

                            <h5 class="mt-5 mb-4 text-secondary">Floor Plans</h5>
                            <div class="accordion" id="accordionExample">
                                <button class="bg-gray hover-bg-success text-ordinary py-3 px-4 mb-1 w-100 text-left rounded" 
                                        type="button" data-toggle="collapse" data-target="#collapseOne">Floor Plans</button>
                                <div id="collapseOne" class="collapse show p-4">
                                    <img src="admin/property/<?php echo $row['mapimage']; ?>" alt="Not Available">
                                </div>

                                <button class="bg-gray hover-bg-success text-ordinary py-3 px-4 mb-1 w-100 text-left rounded collapsed" 
                                        type="button" data-toggle="collapse" data-target="#collapseTwo">Basement Floor</button>
                                <div id="collapseTwo" class="collapse p-4">
                                    <img src="admin/property/<?php echo $row['topmapimage']; ?>" alt="Not Available">
                                </div>

                                <button class="bg-gray hover-bg-success text-ordinary py-3 px-4 mb-1 w-100 text-left rounded collapsed" 
                                        type="button" data-toggle="collapse" data-target="#collapseThree">Ground Floor</button>
                                <div id="collapseThree" class="collapse p-4">
                                    <img src="admin/property/<?php echo $row['groundmapimage']; ?>" alt="Not Available">
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End Property Detail Section -->
                    <?php } ?>

                    <!-- Sidebar Section -->
                    <div class="col-lg-4">
                        <h4 class="double-down-line-left text-secondary position-relative pb-4 my-4">Instalment Calculator</h4>
                        <form action="calc.php" method="post">
                            <div class="input-group mb-2">
                                <div class="input-group-prepend"><div class="input-group-text">$</div></div>
                                <input type="text" class="form-control" name="amount" placeholder="Property Price">
                            </div>
                            <div class="input-group mb-2">
                                <div class="input-group-prepend"><div class="input-group-text"><i class="far fa-calendar-alt"></i></div></div>
                                <input type="text" class="form-control" name="month" placeholder="Duration Year">
                            </div>
                            <div class="input-group mb-2">
                                <div class="input-group-prepend"><div class="input-group-text">%</div></div>
                                <input type="text" class="form-control" name="interest" placeholder="Interest Rate">
                            </div>
                            <button type="submit" name="calc" class="btn btn-danger mt-4 w-100">Calculate Instalment</button>
                        </form>

                        <h4 class="double-down-line-left text-secondary position-relative pb-4 mb-4 mt-5">Featured Property</h4>
                        <ul class="property_list_widget">
                            <?php 
                            $featured = mysqli_query($con, "SELECT * FROM property WHERE isFeatured = 1 ORDER BY date DESC LIMIT 3");
                            while ($row = mysqli_fetch_assoc($featured)) {
                            ?>
                            <li>
                                <img src="admin/property/<?php echo $row['pimage']; ?>" alt="Property">
                                <h6 class="text-secondary hover-text-success text-capitalize">
                                    <a href="propertydetail.php?pid=<?php echo $row['pid']; ?>"><?php echo $row['type']; ?></a>
                                </h6>
                                <span class="font-14"><i class="fas fa-map-marker-alt icon-success icon-small"></i> <?php echo $row['city']; ?></span>
                            </li>
                            <?php } ?>
                        </ul>

                        <div class="sidebar-widget mt-5">
                            <h4 class="double-down-line-left text-secondary position-relative pb-4 mb-4">Recently Added Property</h4>
                            <ul class="property_list_widget">
                                <?php 
                                $recent = mysqli_query($con, "SELECT * FROM property ORDER BY date DESC LIMIT 7");
                                while ($row = mysqli_fetch_assoc($recent)) {
                                ?>
                                <li>
                                    <img src="admin/property/<?php echo $row['pimage']; ?>" alt="Property">
                                    <h6 class="text-secondary hover-text-success text-capitalize">
                                        <a href="propertydetail.php?pid=<?php echo $row['pid']; ?>"><?php echo $row['type']; ?></a>
                                    </h6>
                                    <span class="font-14"><i class="fas fa-map-marker-alt icon-success icon-small"></i> <?php echo $row['city']; ?></span>
                                </li>
                                <?php } ?>
                            </ul>
                        </div>
                    </div>
                    <!-- End Sidebar -->
                </div>
            </div>
        </div>

        <!-- Footer -->
        <?php include("include/footer.php"); ?>
        <a href="#" class="bg-secondary text-white hover-text-secondary" id="scroll"><i class="fas fa-angle-up"></i></a>
    </div>
</div>

<!-- Scripts -->
<script src="js/jquery.min.js"></script>
<script src="js/greensock.js"></script>
<script src="js/layerslider.transitions.js"></script>
<script src="js/layerslider.kreaturamedia.jquery.js"></script>
<script src="js/popper.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/owl.carousel.min.js"></script>
<script src="js/jquery.slider.js"></script>
<script src="js/wow.js"></script>
<script src="js/custom.js"></script>
</body>
</html>
