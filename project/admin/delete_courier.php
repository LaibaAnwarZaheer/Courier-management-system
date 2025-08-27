<?php
include '../db.php';

// Check agar delid set hai
if (isset($_GET['delid'])) {
    $getid = intval($_GET['delid']); // ensure integer value

    // Query run karo
    $sql = "DELETE FROM courier WHERE id = $getid";
    $query = mysqli_query($conn, $sql);

    if ($query) {
        header('Location: view_courier.php');
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    
    header('Location: view_courier.php');
    exit();
}
?>
