<?php
session_start();
include('includes/function.php');
if(!isset($_SESSION['sid']))
{
redirect('index.php');
}

if($_SESSION['sid'])
{
if($_SERVER['REQUEST_METHOD']=='POST')
{
if($_REQUEST['case']=='edit')
{
$sql2="UPDATE `gm_settings_package` SET `package`='".mysqli_real_escape_string($conn,$_POST['package'])."',`direct`='".mysqli_real_escape_string($conn,$_POST['direct'])."',`royaltynodays`='".mysqli_real_escape_string($conn,$_POST['royaltynodays'])."' WHERE `id`='".mysqli_real_escape_string($conn,$_REQUEST['id'])."'";
$res2=query($conn,$sql2);

redirect('settings-package.php');
}
}

}
?>