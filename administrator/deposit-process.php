<?php
session_start();
include('includes/function.php');
if(!isset($_SESSION['sid']))
{
redirect('index.php');
}

if($_SERVER['REQUEST_METHOD']=='POST')
{
if($_REQUEST['case']=='add')
{
$sql="SELECT * FROM `gm_member` WHERE `userid`='".trim(mysqli_real_escape_string($conn,$_POST['userid']))."' AND `status`='A'";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
if(trim($_POST['amount'])>0)
{
$sql1="INSERT INTO `gm_deposit` (`userid`,`amount`,`remarks`,`date`) VALUES('".trim($_POST['userid'])."','".trim($_POST['amount'])."','".trim($_POST['remarks'])."','".date('Y-m-d')."')";
$res1=query($conn,$sql1);    
$id=mysqli_insert_id($conn);
if($id)
{
$discount=getSettingsFund($conn,trim($_POST['amount']));
$bonus=(trim($_POST['amount'])*$discount)/100;
if($bonus>0)
{
$sql2="INSERT INTO `gm_commission_fund`(`userid`,`depositid`,`total`,`discount`,`bonus`,`date`) VALUES('".trim($_POST['userid'])."','".$id."','".trim($_POST['amount'])."','".$discount."','".$bonus."','".date('Y-m-d')."')";
$res2=query($conn,$sql2);  
}
}
 
redirect('deposit.php?case=add&m=1');
}else{
redirect('deposit.php?case=add&e=1');
}
}else{
redirect('deposit.php?case=add&f=2');
}
}
}

if($_REQUEST['case']=='delete')
{
$sql="DELETE FROM `gm_deposit` WHERE `id`='".mysqli_real_escape_string($conn,$_REQUEST['id'])."'";
$res=query($conn,$sql);

$sql1="DELETE FROM `gm_commission_fund` WHERE `depositid`='".mysqli_real_escape_string($conn,$_REQUEST['id'])."'";
$res1=query($conn,$sql1);

redirect('deposit.php');
}
?>