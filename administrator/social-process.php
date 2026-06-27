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
$sql1="UPDATE `gm_social` SET `facebook`='".trim(mysqli_real_escape_string($conn,$_POST['facebook']))."',`telegram`='".trim(mysqli_real_escape_string($conn,$_POST['telegram']))."',`whatsapp`='".trim(mysqli_real_escape_string($conn,$_POST['whatsapp']))."' WHERE `id`='".mysqli_real_escape_string($conn,$_REQUEST['id'])."'";
$res1=query($conn,$sql1);

redirect('social.php');
}
}
?>
