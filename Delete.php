<?php
require_once 'server.php';
$UserID = $_SESSION['login'];
if (isset($_SESSION['login'])) {
    if (isset($_GET['ProductID']) && filter_var($_GET['ProductID'], FILTER_VALIDATE_INT)) {
        $ProductID = $_GET['ProductID'];
        mysqli_query($connection, "DELETE From `tblcart` WHERE `ProductID`='$ProductID' AND `UserID`='$UserID' AND `PaymentStatus`=0 ");
        if (mysqli_affected_rows($connection)) {
            $_SESSION['DeleteCart'] = "";
        }
        header('location:Cart.php');
        exit;
    }
}

?>
<script src="../../JS/sweetalert2.all.min.js"></script>
<?php
if (isset($_SESSION['DeleteUser'])) {
    echo "<script> Swal.fire({title: ' DELETED Successful!', icon: 'success', draggable: true}) </script>";
}
?>