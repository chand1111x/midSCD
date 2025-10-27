<?php 
include('../db.php'); 
$id = intval($_GET['id']);

// Check if customer has any sales
$check_sales = "SELECT COUNT(*) as count FROM sales WHERE customer_id=$id";
$result = mysqli_query($conn, $check_sales);
$row = mysqli_fetch_assoc($result);

if ($row['count'] > 0) {
    // Customer has sales, cannot delete
    header("Location: view_customers.php?msg=Cannot delete customer as they have sales records.");
} else {
    $sql = "DELETE FROM customers WHERE customer_id=$id";
    if (mysqli_query($conn, $sql)) {
        header("Location: view_customers.php");
    } else {
        header("Location: view_customers.php?msg=Error deleting customer.");
    }
}
exit;
?>
