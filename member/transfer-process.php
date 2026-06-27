<?php
session_start();
include('../administrator/includes/function.php');
if(!isset($_SESSION['mid']))
{
redirect('index.php');
}

if($_SESSION['mid'])
{

//-------------------------//
if(trim($_POST['amount'])>0)
{
$userid=getMember($conn,$_SESSION['mid'],'userid');
if($userid!=trim($_POST['userid']))
{
$avaretopup=getAvailableRetopup($conn,$userid);

$sql1="SELECT * FROM `gm_member` WHERE `userid`='".trim($_POST['userid'])."'";
$res1=query($conn,$sql1);
$num1=numrows($res1);
if($num1>0)
{
if($avaretopup>=trim($_POST['amount']))
{
$sql="INSERT INTO `gm_transfer_retoup_others`(`userid`,`toid`,`total`,`remarks`,`date`) values('".$userid."','".trim($_POST['userid'])."','".trim($_POST['amount'])."','".trim(addslashes($_POST['remarks']))."','".date('Y-m-d')."')";
$res=query($conn,$sql);

redirect('transfer.php?case=add&m=1&page='.$_REQUEST['page']);
}else{
redirect('transfer.php?case=add&e=2&page='.$_REQUEST['page']);
}
}else{
redirect('transfer.php?case=add&e=1&page='.$_REQUEST['page']);
}
//------------------------------//


}else{
redirect('transfer.php?case=add&e=4&page='.$_REQUEST['page']);
}
}else{
redirect('transfer.php?case=add&e=3&page='.$_REQUEST['page']);
}
//----------------//


}
?> 