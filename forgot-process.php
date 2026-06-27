<?php
session_start();
include('administrator/includes/function.php');

if($_POST['phone'])
{
$sql="SELECT * FROM `gm_member` WHERE `phone`='".trim($_POST['phone'])."' AND `userid`='".trim($_POST['userid'])."' AND `status`='A'";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
$fetch=fetcharray($res);

redirect('forgot.php?m=1');
}else{
redirect('forgot.php?m=2');
}
}
?>