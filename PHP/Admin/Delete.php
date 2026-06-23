<?php
require_once'../../server.php';
if(isset($_SESSION['Adminlogin'])){
     if (isset($_GET['ProductID']) && filter_var($_GET['ProductID'], FILTER_VALIDATE_INT)) {
          $ProductID = $_GET['ProductID'];
          mysqli_query($connection,"DELETE From `tblProducts` WHERE `ProductID`='$ProductID'");
          if(mysqli_affected_rows($connection)){
            $_SESSION['DeleteProduct']="";
          }
          header('location:Products.php');
          die();
    }elseif (isset($_GET['UserID']) && filter_var($_GET['UserID'], FILTER_VALIDATE_INT)) {
          $UserID = $_GET['UserID'];
          mysqli_query($connection,"DELETE From `tblusers` WHERE `UserID`='$UserID'");
          if(mysqli_affected_rows($connection)){
            $_SESSION['DeleteUser']="";
          }
          header('location:Users.php');   
    }elseif (isset($_GET['CartID']) && filter_var($_GET['CartID'], FILTER_VALIDATE_INT)) {
          $CartID = $_GET['CartID'];
          mysqli_query($connection,"DELETE From `tblcart` WHERE `UserID`='$CartID'");
          if(mysqli_affected_rows($connection)){
            $_SESSION['DeleteOrder']="";
          }
          header('location:Orders.php');
          die();
}
}

?>
<script src="../../JS/sweetalert2.all.min.js"></script>
<?php 
if(isset($_SESSION['DeleteUser'])){
   echo "<script> Swal.fire({title: ' DELETED Successful!', icon: 'success', draggable: true}) </script>";
}
?>