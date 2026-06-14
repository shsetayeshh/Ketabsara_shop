<?php
session_start();?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<script src="../../JS/sweetalert2.all.min.js"> </script>
<?php
if(isset($_SESSION['Adminlogin'])){
    unset($_SESSION['Adminlogin']);
    echo  "<script> Swal.fire({title: 'Log out Successful!', icon: 'success', draggable: true}).then(function(){
    window.location.href='../../index.php';}); </script>";
  
}else{
echo "<script>window.location.href='../../index.php';</script>";
}if(isset($_SESSION['login'])){
    unset($_SESSION['login']);
     echo  "<script> Swal.fire({title: 'Log out Successful!', icon: 'success', draggable: true}).then(function(){
    window.location.href='../../index.php';}); </script>";
}else{
echo "<script>window.location.href='../../index.php';</script>";

}
?>
</body>
</html>

