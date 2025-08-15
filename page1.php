<?php
$conn = mysqli_connect("127.0.0.1", "phpuser", "Passstrong@123", "testdb");

if (!$conn) {
    die("failed: " . mysqli_connect_error());
}

if (isset($_POST['singleinput'])) {
    $singleinput = $_POST['singleinput'];
    $query = "SELECT * FROM demo WHERE singleinput = '$singleinput'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        echo "<h2>successful!</h2>";
    } else {
        echo "<h2>Invalid</h2>";
    }
}
?>

<form method="POST">
    singleinput: <input type="text" name="singleinput">
    <input type="submit" value="Send">
</form>