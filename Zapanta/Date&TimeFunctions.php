<?php 
$nh1_date = date('F d, Y', strtotime("2026-01-01"));
$nh2_date = date('F d, Y', strtotime("2026-06-12"));
$nh3_date = date('F d, Y', strtotime("2026-08-31"));
$nh4_date = date('F d, Y', strtotime("2026-11-30"));
$nh5_date = date('F d, Y', strtotime("2026-12-25"));
$nh6_date = date('F d, Y', strtotime("2026-12-30"));
$lh1_date = date('F d, Y', strtotime("2026-02-02"));
$lh2_date = date('F d, Y', strtotime("2026-02-10"));
$lh3_date = date('F d, Y', strtotime("2026-05-07"));
$lh4_date = date('F d, Y', strtotime("2026-06-15"));
$lh5_date = date('F d, Y', strtotime("2026-12-11"));
$lh6_date = date('F d, Y', strtotime("2026-12-19"));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>D&T</title>
    <link rel="stylesheet" href="styles.css">
</head>

<?php include 'header.php'; ?>

<body>
    <h1>National Holidays</h1>

    <div class="card-grid">
        <div class="card">
            <img src="images/nh1.png" alt="Avatar" style="width:100%">
            <div class="container">
                <h3><b>New Year's Day</b></h3>
                <p><?= $nh1_date; ?></p>
            </div>
        </div>

        <div class="card">
            <img src="images/nh2.png" alt="Avatar" style="width:100%">
            <div class="container">
                <h3><b>Independence Day</b></h3>
                <p><?= $nh2_date; ?></p>
            </div>
        </div>

        <div class="card">
            <img src="images/nh3.png" alt="Avatar" style="width:100%">
            <div class="container">
                <h3><b>National Heroes Day</b></h3>
                <p><?= $nh3_date; ?></p>
            </div>
        </div>

        <div class="card">
            <img src="images/nh4.png" alt="Avatar" style="width:100%">
            <div class="container">
                <h3><b>Bonifacio Day</b></h3>
                <p><?= $nh4_date; ?></p>
            </div>
        </div>

        <div class="card">
            <img src="images/nh5.png" alt="Avatar" style="width:100%">
            <div class="container">
                <h3><b>Christmas Day</b></h3>
                <p><?= $nh5_date; ?></p>
            </div>
        </div>

        <div class="card">
            <img src="images/nh6.png" alt="Avatar" style="width:100%">
            <div class="container">
                <h3><b>Rizal Day</b></h3>
                <p><?= $nh6_date; ?></p>
            </div>
        </div>
    </div>

    <h1>Local Holidays</h1>

    <div class="card-grid">
        <div class="card">
            <img src="images/lh1.png" alt="Avatar" style="width:100%">
            <div class="container">
                <h3><b>Bacolor Day</b></h3>
                <p><?= $lh1_date; ?></p>
            </div>
        </div>

        <div class="card">
            <img src="images/lh2.png" alt="Avatar" style="width:100%">
            <div class="container">
                <h3><b>Mabalacat City's 314th Founding Anniversary</b></h3>
                <p><?= $lh2_date; ?></p>
            </div>
        </div>

        <div class="card">
            <img src="images/lh3.png" alt="Avatar" style="width:100%">
            <div class="container">
                <h3><b>Jose Abad Santos Day</b></h3>
                <p><?= $lh3_date; ?></p>
            </div>
        </div>

        <div class="card">
            <img src="images/lh4.png" alt="Avatar" style="width:100%">
            <div class="container">
                <h3><b>Mt. Pinatubo Day</b></h3>
                <p><?= $lh4_date; ?></p>
            </div>
        </div>

        <div class="card">
            <img src="images/lh5.png" alt="Avatar" style="width:100%">
            <div class="container">
                <h3><b>Pampanga Day</b></h3>
                <p><?= $lh5_date; ?></p>
            </div>
        </div>

        <div class="card">
            <img src="images/lh6.png" alt="Avatar" style="width:100%">
            <div class="container">
                <h3><b>Giant Lantern Festival</b></h3>
                <p><?= $lh6_date; ?></p>
            </div>
        </div>
    </div>

<?php include 'footer.php'; ?>
</body>
</html>


