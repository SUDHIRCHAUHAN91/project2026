<?php
session_start();
include('../administrator/includes/function.php');

if($_REQUEST['case']=='add')
{
if(mysqli_real_escape_string($conn,$_POST['noofpin'])>0)
{
$userid=getMember($conn,$_SESSION['mid'],'userid');
$avawallet=getAvailableWallet($conn,$userid);

$amt=getSettingsPackage($conn,'package');
$epinper=getSettingsEpinCharge($conn);

$totepin=($_POST['noofpin']*$amt);
$charge=($totepin*$epinper)/100;

$total=$totepin+$charge;

if($avawallet>=$total)
{
$noepin=mysqli_real_escape_string($conn,$_POST['noofpin']);

$sql1="INSERT INTO `gm_member_epin` (`userid`,`noepin`,`epincost`,`charge`,`total`,`date`) VALUES('".getMember($conn,$_SESSION['mid'],'userid')."','".$noepin."','".$amt."','".$charge."','".$total."','".date('Y-m-d')."')";
$res1=query($conn,$sql1);

for($i=0;$i<$noepin;$i++)
{
$rand=substr(md5(rand(1111111111,9999999999)),0,15);

if($rand)
{
$sql2="INSERT INTO `gm_epin` (`userid`,`toid`,`epin`,`generate`,`date`,`usedon`,`usedby`,`status`) VALUES('".getMember($conn,$_SESSION['mid'],'userid')."','".getMember($conn,$_SESSION['mid'],'userid')."','".strtoupper($rand)."','".getMember($conn,$_SESSION['mid'],'userid')."','".date('Y-m-d')."','','','A')";
$res2=query($conn,$sql2);
}
}
redirect('epin.php');
}else{
redirect('epin.php?case=add&e=1');

}
}else{
redirect('epin.php?case=add&m=3');
}
}
?>