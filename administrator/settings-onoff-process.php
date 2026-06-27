<?php
session_start();
include('includes/function.php');
if(!isset($_SESSION['sid']))
{
redirect('index.php');
}

if($_SESSION['sid'])
{
$sql="UPDATE `gm_settings_onoff` SET `imps`='".trim($_POST['imps'])."',`manual`='".trim($_POST['manual'])."' WHERE `id`='".trim($_REQUEST['id'])."'";
$res=query($conn,$sql);

redirect('settings-onoff.php');
}
?>