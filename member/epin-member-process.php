<?php
session_start();
include('../administrator/includes/function.php');
if(!isset($_SESSION['mid']))
{
redirect('index.php');
}

if($_SESSION['mid'])
{
for($i=0; $i<count($_POST['emp_name']);$i++)
{
$epinid=$_POST['emp_name'][$i];
$eid=$_POST['emp_name'][$i];
$userid=getEpinID($conn,$eid,'userid');
$epin=getEpinID($conn,$eid,'epin');

$toid=trim(mysqli_real_escape_string($conn,$_POST['toid']));
$sql="SELECT * FROM `gm_member` WHERE `userid`='".$toid."'";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{ 

if($userid!=$toid)
{
$sql2="UPDATE `gm_epin` SET `toid`='".$toid."' WHERE `id`='".$epinid."'";
$res2=query($conn,$sql2);

}else{
redirect('epin-member.php?case=add&m=1');
}
}else{
redirect('epin-member.php?case=add&e=1');
}
}

redirect('epin-member.php?case=add&f=2');
}
?>