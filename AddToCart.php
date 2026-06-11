<?php 
require_once'server.php';
if(isset($_SESSION['login'])){
      if (isset($_GET['ProductID']) && filter_var($_GET['ProductID'], FILTER_VALIDATE_INT)) {
        $UserID=$_SESSION['login'];
        $ProductID = $_GET['ProductID'];
        $select = mysqli_query($connection, "SELECT * FROM `tblproducts` WHERE `ProductID`='$ProductID'");
        $result = mysqli_fetch_assoc($select);
        if($result){
            $checkcart= mysqli_query($connection, "SELECT * FROM `tblcart` WHERE `UserID`='$UserID' AND `ProductID`='$ProductID' AND `PaymentStatus`=0");
            if(mysqli_num_rows($checkcart)==0){
                mysqli_query($connection,"INSERT INTO `tblcart` (`UserID`,`ProductID`,`PaymentStatus`) VALUES ('$UserID','$ProductID',0)");
                if(mysqli_affected_rows($connection)){
                 $_SESSION['AddToCart']="";

            }else{
                $_SESSION['NotAddToCart']="";
                }
            }else{
                  $_SESSION['NotAddToCart']="";
            }

        }
    }
}
header('location:index.php');
die();
