<?php
session_start();
include('../administrator/includes/function.php');
if(!isset($_SESSION['mid']))
{
redirect('index.php');
}

if($_SESSION['mid'])
{
$userid=trim($_POST['userid']);
$loginuser=getMember($conn,$_SESSION['mid'],'userid');

$sqlp="SELECT * FROM `gm_epin` WHERE `epin`='".trim(mysqli_real_escape_string($conn,$_POST['epin']))."' AND `status`='A'";
$resp=query($conn,$sqlp);
$nump=numrows($resp);
if($nump>0)
{
$userid=trim($_POST['userid']);
$loginuser=getMember($conn,$_SESSION['mid'],'userid');

$sponsor=getMemberUserid($conn,trim($_POST['userid']),'sponsor');

$sqlc="SELECT * FROM `gm_member_topup` WHERE `userid`='".trim($loginuser)."' AND `topupid`='".$userid."'";
$resc=query($conn,$sqlc);
$numc=numrows($resc);
if($numc<1)
{
$sql3="INSERT INTO `gm_member_topup`(`userid`,`topupid`,`epin`,`date`) VALUES('".trim($loginuser)."','".$userid."','".trim($_POST['epin'])."','".date('Y-m-d')."')";
$res3=query($conn,$sql3);
}

$sql1="UPDATE `gm_member` SET `paystatus`='A',`approved`='".date('Y-m-d')."',`epin`='".trim($_POST['epin'])."' WHERE `userid`='".trim(mysqli_real_escape_string($conn,$_POST['userid']))."'";
$res1=query($conn,$sql1);

$sql2="UPDATE `gm_epin` SET `status`='U',`usedby`='".$userid."',`usedon`='".date('Y-m-d')."' WHERE `epin`='".trim(mysqli_real_escape_string($conn,$_POST['epin']))."'";
$res2=query($conn,$sql2);

$sqlc1="INSERT INTO `gm_genealogy_one` (`userid`,`sponsor`,`status`,`date`) VALUES ('".trim($_POST['userid'])."','".getMemberUserid($conn,trim($_POST['userid']),'sponsor')."','R','".date('Y-m-d')."')";
$resc1=query($conn,$sqlc1);
 
//------------------Direct Sponsor Bonus--------------------//
$sponsor=getMemberUserid($conn,trim($_POST['userid']),'sponsor');
if($sponsor)
{
$direct=getSettingsPackage($conn,'direct');
if($direct>0)
{
$sqld="INSERT INTO `gm_commission_direct` (`userid`,`fromid`,`bonus`,`date`) VALUES ('".$sponsor."','".trim($_POST['userid'])."','".$direct."','".date('Y-m-d')."')";
$resd=query($conn,$sqld);
}
}
//------------------Direct Sponsor Bonus--------------------//

function getSponsorDownline($conn,$sponsor)
{
$downline=getActiveDownline($conn,$sponsor);
$newdown=($downline+1);

$sqlp="SELECT * FROM `gm_count_downline` WHERE `userid`='".$sponsor."'";
$resp=query($conn,$sqlp);
$nump=numrows($resp);
if($nump>0)
{
$sqlu="UPDATE `gm_count_downline` SET `number`='".$newdown."' WHERE `userid`='".$sponsor."'";
$resu=query($conn,$sqlu);
}else{
$sqlq="INSERT INTO `gm_count_downline`(`userid`,`number`) VALUES('".$sponsor."','".$newdown."')";
$resq=query($conn,$sqlq);
}

$upspon=getMemberUserid($conn,$sponsor,'sponsor');
if($upspon)
{
getSponsorDownline($conn,$upspon);
}
}

//----------------Upline Count-------------------//

$sqlct="INSERT INTO `gm_count_downline`(`userid`,`number`) VALUES('".trim($_POST['userid'])."','0')";
$resct=query($conn,$sqlct);

$sponsor=getMemberUserid($conn,trim($_POST['userid']),'sponsor');
if($sponsor)
{
getSponsorDownline($conn,$sponsor);
}
//------------------End of Upline Count---------------------//

//-------------------Level Income---------------------------//
//------------------------------Level 2----------------//
$upline=getUplineID($conn,trim($_POST['userid']));
if($upline)
{
$upline2=getUplineID($conn,$upline);
if($upline2)
{
$bonus2=getSettingsLevel($conn,'Level 2','income');
if($bonus2>0)
{
$sql4="INSERT INTO `gm_commission_level`(`userid`,`fromid`,`level`,`bonus`,`date`) VALUES ('".$upline2."','".$userid."','Level 2','".$bonus2."','".date('Y-m-d')."')";
$res4=query($conn,$sql4);
}
}
}
//------------------------------Level 3----------------//
$upline3=getUplineID($conn,$upline2);
if($upline3)
{
$bonus3=getSettingsLevel($conn,'Level 3','income');
if($bonus3>0)
{
$sql5="INSERT INTO `gm_commission_level`(`userid`,`fromid`,`level`,`bonus`,`date`) VALUES ('".$upline3."','".$userid."','Level 3','".$bonus3."','".date('Y-m-d')."')";
$res5=query($conn,$sql5);
}
}
//------------------------------Level 4----------------//
$upline4=getUplineID($conn,$upline3);
if($upline4)
{
$bonus4=getSettingsLevel($conn,'Level 4','income');
if($bonus4>0)
{
$sql6="INSERT INTO `gm_commission_level`(`userid`,`fromid`,`level`,`bonus`,`date`) VALUES ('".$upline4."','".$userid."','Level 4','".$bonus4."','".date('Y-m-d')."')";
$res6=query($conn,$sql6);
}
}
//------------------------------Level 5----------------//
$upline5=getUplineID($conn,$upline4);
if($upline5)
{
$bonus5=getSettingsLevel($conn,'Level 5','income');
if($bonus5>0)
{
$sql7="INSERT INTO `gm_commission_level`(`userid`,`fromid`,`level`,`bonus`,`date`) VALUES ('".$upline5."','".$userid."','Level 5','".$bonus5."','".date('Y-m-d')."')";
$res7=query($conn,$sql7);
}
}
//-----------------------------------------//

redirect('topup.php?case=check&m=1');
}else{
redirect('topup.php?e=1&case=add&check=correct&userid='.trim(($_POST['userid'])));
}
}
?>