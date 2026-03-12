<?php
include "db_connect.php";

session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Quality Record</title>
</head>
<body>

<?php if (isset($_POST['step1'])) {?>
    <h1> Step 1 : Enter supplier name</h1>
<form method="POST" action="add_record.php">
    <input type="text" name="supplier_name" required>
    <br><br>
    <button type="submit" name="step1">Next</button>
</form>
<?php} else{
    $_SESSION['supplier_name']=$_POST['supplier_name'];
?>
   <?php if(isset($_POST['step 1']))?>

    <h2>Step 2:select variety</h2>
    <form method="POST" action="add_record.php">
        <select name="variety" required>
            <option value="hass">Hass</option>
            <option value="fuerte">Fuerte</option>
            <option value="giant">Giant</option>
            <option value="jumbo">Jumbo</option>
            <option value="reject">Reject</option>
            <option value="export">Export</option>
        </select>
        <br><br>
        <button type="submit" name="step2">Next</button>
    </form>

<?php
}

if (isset($_POST['step2'])) {
    $_SESSION['variety'] = $_POST['variety'];
    ?>
    
    <h2>Step 3: Enter Tonnes</h2>
    <form method="POST" action="add_record.php">
        <input type="number" step="0.01" name="tonnes" required>
        <br><br>
        <button type="submit" name="step3">Next</button>
    </form>

<?php
}

if (isset($_POST['step3'])) {
    $_SESSION['tonnes'] = $_POST['tonnes'];
    ?>
    
    <h2>Step 4: Select Quality</h2>
    <form method="POST" action="add_record.php">
        <select name="quality" required>
            <option value="very good">Very Good</option>
            <option value="good">Good</option>
            <option value="bad">Bad</option>
        </select>
        <br><br>
        <button type="submit" name="finish">Save</button>
    </form>

<?php
}

if (isset($_POST['finish'])) {
    $_SESSION['quality'] = $_POST['quality'];

    $supplier = $_SESSION['supplier_name'];
    $variety = $_SESSION['variety'];
    $tonnes = $_SESSION['tonnes'];
    $quality = $_SESSION['quality'];

    $sql = "INSERT INTO quality_records (supplier_name, variety, tonnes, quality)
            VALUES ('$supplier', '$variety', '$tonnes', '$quality')";

    if ($conn->query($sql) === TRUE) {
        echo "<h3>Record Saved Successfully ✅</h3>";
        session_destroy();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

</body>
</html>