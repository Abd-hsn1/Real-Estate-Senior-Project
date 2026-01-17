<?php 
ini_set('session.cache_limiter','public');
session_cache_limiter(false);
session_start();
include("config.php");

if (!isset($_SESSION['uemail'])) {
    header("location:login.php");
    exit();
}

$msg = "";
$pid = $_REQUEST['id'];

if (isset($_POST['add'])) {
    // Collect form data
    $ptype = $_POST['ptype'];
    $bhk = $_POST['bhk'];
    $bed = $_POST['bed'];
    $balc = $_POST['balc'];
    $hall = $_POST['hall'];
    $stype = $_POST['stype'];
    $bath = $_POST['bath'];
    $kitc = $_POST['kitc'];
    $floor = $_POST['floor'];
    $price = $_POST['price'];
    $city = $_POST['city'];
    $asize = $_POST['asize'];
    $loc = $_POST['loc'];
    $state = $_POST['state'];
    $status = $_POST['status'];
    $uid = $_SESSION['uid'];
    $totalfloor = $_POST['totalfl'];
    $isFeatured = $_POST['isFeatured'];

    // Fetch current images first
    $old = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM property WHERE pid='$pid'"));

    // Image names: preserve old if new not uploaded
    $aimage  = !empty($_FILES['aimage']['name'])  ? $_FILES['aimage']['name']  : $old['pimage'];
    $aimage1 = !empty($_FILES['aimage1']['name']) ? $_FILES['aimage1']['name'] : $old['pimage1'];
    $aimage2 = !empty($_FILES['aimage2']['name']) ? $_FILES['aimage2']['name'] : $old['pimage2'];
    $aimage3 = !empty($_FILES['aimage3']['name']) ? $_FILES['aimage3']['name'] : $old['pimage3'];
    $aimage4 = !empty($_FILES['aimage4']['name']) ? $_FILES['aimage4']['name'] : $old['pimage4'];
    $fimage  = !empty($_FILES['fimage']['name'])  ? $_FILES['fimage']['name']  : $old['mapimage'];
    $fimage1 = !empty($_FILES['fimage1']['name']) ? $_FILES['fimage1']['name'] : $old['topmapimage'];
    $fimage2 = !empty($_FILES['fimage2']['name']) ? $_FILES['fimage2']['name'] : $old['groundmapimage'];

    // Move uploaded files if new
    $images = [
        'aimage' => $aimage, 'aimage1' => $aimage1, 'aimage2' => $aimage2,
        'aimage3' => $aimage3, 'aimage4' => $aimage4,
        'fimage' => $fimage, 'fimage1' => $fimage1, 'fimage2' => $fimage2
    ];
    foreach ($images as $field => $filename) {
        if (!empty($_FILES[$field]['name'])) {
            move_uploaded_file($_FILES[$field]['tmp_name'], "admin/property/" . $filename);
        }
    }

    // Update database
    $sql = "UPDATE property SET 
        type='$ptype', bhk='$bhk', stype='$stype',
        bedroom='$bed', bathroom='$bath', balcony='$balc', kitchen='$kitc', hall='$hall',
        floor='$floor', size='$asize', price='$price', location='$loc', city='$city',
        state='$state', pimage='$aimage', pimage1='$aimage1', pimage2='$aimage2',
        pimage3='$aimage3', pimage4='$aimage4', uid='$uid', status='$status',
        mapimage='$fimage', topmapimage='$fimage1', groundmapimage='$fimage2',
        totalfloor='$totalfloor', isFeatured='$isFeatured'
        WHERE pid='$pid'";

    if (mysqli_query($con, $sql)) {
        header("Location: feature.php?msg=" . urlencode("<p class='alert alert-success'>Property Updated</p>"));
        exit();
    } else {
        header("Location: feature.php?msg=" . urlencode("<p class='alert alert-warning'>Property Not Updated</p>"));
        exit();
    }
}

// Fetch property data for form
$query = mysqli_query($con, "SELECT * FROM property WHERE pid='$pid'");
$row = mysqli_fetch_assoc($query);

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<link rel="shortcut icon" href="images/favicon.ico">
<link href="https://fonts.googleapis.com/css?family=Muli:400,400i,500,600,700&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css?family=Comfortaa:400,700" rel="stylesheet">
<link rel="stylesheet" href="css/bootstrap.min.css">
<link rel="stylesheet" href="css/color.css">
<link rel="stylesheet" href="css/style.css">
<title>Update Property</title>
</head>
<body>
<div id="page-wrapper">
    <div class="row">
        <?php include("include/header.php"); ?>

        <div class="full-row">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <h2 class="text-secondary double-down-line text-center">Update Property</h2>
                    </div>
                </div>

                <div class="row p-5 bg-white">
                    <form method="post" enctype="multipart/form-data">
                        <div class="description">

                            <!-- Basic Information -->
                            <h5 class="text-secondary">Basic Information</h5><hr>
                            <div class="row">
                                <div class="col-xl-6">
                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label">Property Type</label>
                                        <div class="col-lg-9">
                                            <select class="form-control" name="ptype" required>
                                                <?php 
                                                $types = ["apartment","flat","building","house","villa","office"];
                                                foreach ($types as $t) {
                                                    $sel = ($row['type']==$t)?'selected':'';
                                                    echo "<option value='$t' $sel>".ucfirst($t)."</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label">Selling Type</label>
                                        <div class="col-lg-9">
                                            <select class="form-control" name="stype" required>
                                                <option value="rent" <?= ($row['stype']=="rent"?'selected':'') ?>>Rent</option>
                                                <option value="sale" <?= ($row['stype']=="sale"?'selected':'') ?>>Sale</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label">Bathroom</label>
                                        <div class="col-lg-9">
                                            <input type="text" class="form-control" name="bath" value="<?= $row['bathroom'] ?>" required>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label">Kitchen</label>
                                        <div class="col-lg-9">
                                            <input type="text" class="form-control" name="kitc" value="<?= $row['kitchen'] ?>" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-xl-6">
                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label">BHK</label>
                                        <div class="col-lg-9">
                                            <select class="form-control" name="bhk" required>
                                                <?php 
                                                $bhks = ["1 BHK","2 BHK","3 BHK","4 BHK","5 BHK","1,2 BHK","2,3 BHK","2,3,4 BHK"];
                                                foreach ($bhks as $b) {
                                                    $sel = ($row['bhk']==$b)?'selected':'';
                                                    echo "<option value='$b' $sel>$b</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label">Bedroom</label>
                                        <div class="col-lg-9">
                                            <input type="text" class="form-control" name="bed" value="<?= $row['bedroom'] ?>" required>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label">Balcony</label>
                                        <div class="col-lg-9">
                                            <input type="text" class="form-control" name="balc" value="<?= $row['balcony'] ?>" required>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label">Hall</label>
                                        <div class="col-lg-9">
                                            <input type="text" class="form-control" name="hall" value="<?= $row['hall'] ?>" required>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Price & Location -->
                            <h5 class="text-secondary">Price & Location</h5><hr>
                            <div class="row">
                                <div class="col-xl-6">
                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label">Floor</label>
                                        <div class="col-lg-9">
                                            <input type="text" class="form-control" name="floor" value="<?= $row['floor'] ?>" required>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label">Price</label>
                                        <div class="col-lg-9">
                                            <input type="text" class="form-control" name="price" value="<?= $row['price'] ?>" required>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label">City</label>
                                        <div class="col-lg-9">
                                            <input type="text" class="form-control" name="city" value="<?= $row['city'] ?>" required>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label">State</label>
                                        <div class="col-lg-9">
                                            <input type="text" class="form-control" name="state" value="<?= $row['state'] ?>" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-xl-6">
                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label">Total Floor</label>
                                        <div class="col-lg-9">
                                            <input type="text" class="form-control" name="totalfl" value="<?= $row['totalfloor'] ?>" required>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label">Area Size</label>
                                        <div class="col-lg-9">
                                            <input type="text" class="form-control" name="asize" value="<?= $row['size'] ?>" required>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label">Address</label>
                                        <div class="col-lg-9">
                                            <input type="text" class="form-control" name="loc" value="<?= $row['location'] ?>" required>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Images & Status -->
                            <h5 class="text-secondary">Images & Status</h5><hr>
                            <div class="row">
                                <div class="col-xl-6">
                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label">Main Image</label>
                                        <div class="col-lg-9">
                                            <input class="form-control" name="aimage" type="file">
                                            <img src="admin/property/<?= $row['pimage'] ?>" height="100">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label">Image 2</label>
                                        <div class="col-lg-9">
                                            <input class="form-control" name="aimage2" type="file">
                                            <img src="admin/property/<?= $row['pimage2'] ?>" height="100">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label">Status</label>
                                        <div class="col-lg-9">
                                            <select class="form-control" name="status" required>
                                                <option value="available" <?= ($row['status']=="available"?'selected':'') ?>>Available</option>
                                                <option value="sold out" <?= ($row['status']=="sold out"?'selected':'') ?>>Sold Out</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label">Featured</label>
                                        <div class="col-lg-9">
                                            <select class="form-control" name="isFeatured" required>
                                                <option value="1" <?= ($row['isFeatured']==1?'selected':'') ?>>Yes</option>
                                                <option value="0" <?= ($row['isFeatured']==0?'selected':'') ?>>No</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-xl-6">
                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label">Image 1</label>
                                        <div class="col-lg-9">
                                            <input class="form-control" name="aimage1" type="file">
                                            <img src="admin/property/<?= $row['pimage1'] ?>" height="100">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label">Image 3</label>
                                        <div class="col-lg-9">
                                            <input class="form-control" name="aimage3" type="file">
                                            <img src="admin/property/<?= $row['pimage3'] ?>" height="100">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label">Image 4</label>
                                        <div class="col-lg-9">
                                            <input class="form-control" name="aimage4" type="file">
                                            <img src="admin/property/<?= $row['pimage4'] ?>" height="100">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <input type="submit" value="Update Property" class="btn btn-success" name="add" style="margin-left:200px;">

                        </div>
                    </form>
                </div>
            </div>
        </div>

        <?php include("include/footer.php"); ?>
    </div>
</div>

<script src="js/jquery.min.js"></script>
<script src="js/bootstrap.min.js"></script>
</body>
</html>
