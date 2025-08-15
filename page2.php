<?php
$conn = mysqli_connect("127.0.0.1", "phpuser", "Passstrong@123", "testdb");

if (!$conn) {
    die("failed: " . mysqli_connect_error());
}

if (isset($_POST['singleinput'])) {
    $singleinput = $_POST['singleinput'];
    $st=$conn->prepare("SELECT * FROM demo WHERE singleinput = ?");
    $st->bind_param("s",$singleinput);
    $st->execute();
    $result = $st->get_result();

    if ($result->num_rows > 0) {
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