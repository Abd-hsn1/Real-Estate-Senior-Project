<?php 
ini_set('session.cache_limiter','public');
session_cache_limiter(false);
session_start();
include("config.php");
?> 

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<meta name="description" content="Real Estate PHP">
<meta name="author" content="Unicoder">
<link rel="shortcut icon" href="images/favicon.ico">

<link href="https://fonts.googleapis.com/css?family=Muli:400,400i,500,600,700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css?family=Comfortaa:400,700" rel="stylesheet">

<link rel="stylesheet" href="css/bootstrap.min.css">
<link rel="stylesheet" href="css/bootstrap-slider.css">
<link rel="stylesheet" href="css/jquery-ui.css">
<link rel="stylesheet" href="css/layerslider.css">
<link rel="stylesheet" href="css/color.css">
<link rel="stylesheet" href="css/owl.carousel.min.css">
<link rel="stylesheet" href="css/font-awesome.min.css">
<link rel="stylesheet" href="fonts/flaticon/flaticon.css">
<link rel="stylesheet" href="css/style.css">

<title>Filter Property</title>
</head>
<body>

<div id="page-wrapper">
<div class="row">

<?php include("include/header.php"); ?>

<div class="banner-full-row page-banner" style="background-image:url('images/breadcromb.jpg');">
<div class="container">
<h2 class="text-white"><b>Filter Property</b></h2>
</div>
</div>

<div class="full-row">
<div class="container">
<div class="row">

<div class="col-lg-8">
<div class="row">

<?php 
if (isset($_REQUEST['filter'])) {

$type = $_REQUEST['type'];
$stype = $_REQUEST['stype'];
$city = $_REQUEST['city'];

$sql = "SELECT property.*, user.uname, user.uphone, admin.aphone 
        FROM property
        LEFT JOIN user ON property.uid = user.uid
        LEFT JOIN admin ON 1=1
        WHERE property.type = '$type' 
        AND property.stype = '$stype' 
        AND property.city = '$city'";

$result = mysqli_query($con, $sql);

if (mysqli_num_rows($result) > 0) {
while ($row = mysqli_fetch_assoc($result)) {

// ------------------------------------------
//  GET PHONE: USER FIRST → THEN ADMIN
// ------------------------------------------
$raw_phone = "";

if (!empty($row['uphone'])) {
    $raw_phone = $row['uphone'];
} 
else if (!empty($row['aphone'])) {
    $raw_phone = $row['aphone'];
}
if (empty($raw_phone)) {
    $raw_phone = "070123456";
}

// ------------------------------------------
//  CLEAN PHONE FOR WHATSAPP
// ------------------------------------------
$default_country_code = "961";

// keep digits only
$digits = preg_replace('/\D+/', '', $raw_phone);

// remove starting 0 → add 961
if (strlen($digits) > 0 && $digits[0] === "0") {
    $digits = $default_country_code . substr($digits, 1);
}

// if 961 not included → add it
if (substr($digits, 0, 3) !== $default_country_code) {
    $digits = $default_country_code . $digits;
}

// if invalid → fallback safe
if (!preg_match('/^\d{8,15}$/', $digits)) {
    $digits = "96170123456";
}

// final whatsapp URL
$wa_text = "Hello, I am interested in this property (ID: " . $row['pid'] . ")";
$wa_url  = "https://wa.me/" . $digits . "?text=" . urlencode($wa_text);

?>

<div class="col-md-6">
<div class="featured-thumb hover-zoomer mb-4">

<div class="overlay-black overflow-hidden position-relative">
<img src="admin/property/<?php echo htmlspecialchars($row['pimage']); ?>" class="img-fluid">

<div class="sale bg-success text-white">
For <?php echo htmlspecialchars($row['stype']); ?>
</div>

<div class="price text-primary">
$<?php echo number_format($row['price']); ?>
<span class="text-white">
<?php echo htmlspecialchars($row['size']); ?> Sqft
</span>
</div>
</div>

<div class="featured-thumb-data shadow-one">
<div class="p-4">

<!-- TYPE + SEE DETAILS + WHATSAPP -->
<h5 class="text-secondary hover-text-success mb-2 text-capitalize d-flex justify-content-between align-items-center">

<a href="propertydetail.php?pid=<?php echo urlencode($row['pid']);?>">
    <div style="background-color: green; padding: 6px 10px; color:white; border-radius:4px;">
        See Details
    </div>
</a>

<a href="<?php echo $wa_url; ?>" 
   target="_blank"
   class="btn btn-success btn-sm text-white">
   <i class="fab fa-whatsapp"></i>
</a>

</h5>

<span class="location">
<i class="fas fa-map-marker-alt text-success"></i>
<?php echo htmlspecialchars($row['city']); ?>
</span>

</div>

<div class="px-4 pb-4 d-inline-block w-100">
<div class="float-left">
<i class="fas fa-user text-success mr-1"></i>
By:
<?php 
if (!empty($row['uname'])) {
    echo htmlspecialchars($row['uname']);
} else {
    echo "Admin";
}
?>
</div>

<div class="float-right">
<i class="far fa-calendar-alt text-success mr-1"></i>
<?php echo date('d-m-Y', strtotime($row['date'])); ?>
</div>
</div>

</div>
</div>
</div>

<?php } } else { echo "<h3>No Property Found</h3>"; } } ?>

</div>
</div>

<div class="col-lg-4">
<div class="sidebar-widget">
<h4>Instalment Calculator</h4>
<form action="calc.php" method="post">
<input type="text" name="amount" class="form-control mb-2" placeholder="Price">
<input type="text" name="month" class="form-control mb-2" placeholder="Months">
<input type="text" name="interest" class="form-control mb-2" placeholder="Interest">
<button class="btn btn-danger w-100" name="calc">Calculate</button>
</form>
</div>
</div>

</div>
</div>
</div>

<?php include("include/footer.php"); ?>

<script src="js/jquery.min.js"></script>
<script src="js/bootstrap.min.js"></script>

</body>
</html>
