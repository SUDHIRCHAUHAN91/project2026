<?php
session_start();
include('includes/function.php');
if(!isset($_SESSION['sid']))
{
redirect('index.php');
}

if($_SESSION['sid'])
{
if($_REQUEST['case']=='edit')
{
$sql1="UPDATE `gm_settings_withdrawal` SET `minimum`='".trim(mysqli_real_escape_string($conn,$_POST['minimum']))."',`maximum`='".trim(mysqli_real_escape_string($conn,$_POST['maximum']))."',`tds`='".trim(mysqli_real_escape_string($conn,$_POST['tds']))."',`admin`='".trim(mysqli_real_escape_string($conn,$_POST['admin']))."',`imps`='".trim(mysqli_real_escape_string($conn,$_POST['imps']))."' WHERE `id`='".mysqli_real_escape_string($conn,$_REQUEST['id'])."'";
$res1=query($conn,$sql1);

redirect('settings-withdrawal.php');
}
}
?>
