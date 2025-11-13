<?php
require_once './db/conn.php';  

if (isset($_POST['primary_key'])) {

    $client_id = intval($_POST['primary_key']);

   
    $sql = "DELETE FROM client_info WHERE client_id = $client_id";

    if (mysqli_query($conn, $sql)) {

        echo "
        <div style='text-align:center; margin-top:40px;'>
            <h2 style='color:green;'>Record Deleted Successfully!</h2>
            <a href='index.php' class='btn btn-primary mt-3'>Go Back</a>
        </div>";
        
    } else {

        echo "
        <div style='text-align:center; margin-top:40px;'>
            <h2 style='color:red;'>Error deleting record.</h2>
            <p>" . mysqli_error($conn) . "</p>
            <a href='index.php' class='btn btn-secondary mt-3'>Go Back</a>
        </div>";
    }

    mysqli_close($conn);
} else {
    echo "<h3 style='color:red; text-align:center;'>No Primary Key Provided!</h3>";
}
?>
