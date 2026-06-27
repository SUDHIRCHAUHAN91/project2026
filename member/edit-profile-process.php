<?php
session_start();
include('../administrator/includes/function.php');
if(!isset($_SESSION['mid']))
{
redirect('index.php');
}

if($_SESSION['mid'])
{
$sql="UPDATE `gm_member` SET `name`='".trim($_POST['name'])."',`address`='".trim($_POST['address'])."',`bname`='".trim($_POST['bname'])."',`branch`='".trim($_POST['branch'])."',`accname`='".trim($_POST['accname'])."',`accno`='".trim($_POST['accno'])."',`ifscode`='".trim($_POST['ifscode'])."',`pancard`='".trim($_POST['pancard'])."',`aadhar`='".trim($_POST['aadhar'])."',`state`='".trim($_POST['state'])."',`postal`='".trim($_POST['postal'])."',`phonepe`='".trim($_POST['phonepe'])."',`googlepe`='".trim($_POST['googlepe'])."',`paytm`='".trim($_POST['paytm'])."' WHERE `id`='".trim($_SESSION['mid'])."'";
$res=query($conn,$sql);

redirect('edit-profile.php?m=1');
}
?>