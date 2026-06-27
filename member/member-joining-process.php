<?php
session_start();
include('../administrator/includes/function.php');
if(!isset($_SESSION['mid']))
{
redirect('index.php');
}

if($_SESSION['mid'])
{
$sqlp="SELECT * FROM `gm_member` WHERE `phone`='".trim($_POST['phone'])."'";
$resp=query($conn,$sqlp);
$nump=numrows($resp);
if($nump<999)
{
$userid='GM'.rand(1111111,9999999);

$sql="INSERT INTO `gm_member` (`userid`,`sponsor`,`password`,`name`,`email`,`phone`,`address`,`bname`,`branch`,`accname`,`accno`,`ifscode`,`status`,`paystatus`,`date`,`epin`,`approved`,`pancard`) VALUES('".trim($userid)."','".trim($_POST['sponsor'])."','".base64_encode(trim($_POST['password']))."','".trim($_POST['name'])."','','".trim($_POST['phone'])."','','','','','','','A','I','".date('Y-m-d')."','','".date('Y-m-d')."','')";
$res=query($conn,$sql);
$id=mysqli_insert_id($conn);
if($id)
{

function getSponsorDownlineTotal($conn,$sponsor)
{
$downline=getTotalDownline($conn,$sponsor);
$newdown=($downline+1);

$sqlp="SELECT * FROM `gm_total_count_downline` WHERE `userid`='".$sponsor."'";
$resp=query($conn,$sqlp);
$nump=numrows($resp);
if($nump>0)
{
$sqlu="UPDATE `gm_total_count_downline` SET `number`='".$newdown."' WHERE `userid`='".$sponsor."'";
$resu=query($conn,$sqlu);
}else{
$sqlq="INSERT INTO `gm_total_count_downline`(`userid`,`number`) VALUES('".$sponsor."','".$newdown."')";
$resq=query($conn,$sqlq);
}

$upspon=getMemberUserid($conn,$sponsor,'sponsor');
if($upspon)
{
getSponsorDownlineTotal($conn,$upspon);
}
}

//----------------Upline Count-------------------//
$sponsor=trim($_POST['sponsor']);

$sqlct="INSERT INTO `gm_total_count_downline`(`userid`,`number`) VALUES('".$userid."','0')";
$resct=query($conn,$sqlct);

if($sponsor)
{
getSponsorDownlineTotal($conn,$sponsor);
}
//------------------End of Upline Count---------------------//


/*---------------mail-------------------*/
if($_POST['email'])
{
$headers="From: support@skywayline.com\r\n";
$headers.="MIME-Version: 1.0" . "\r\n";
$headers.="Content-type:text/html;charset=iso-8859-1"."\r\n";

$to=trim($_POST['email']);
$subject="Welcome To GetMaxNow. Your registration is successfully completed!";
$message="Dear ".trim($_POST['name'])." ,<br/> Welcome To GetMaxNow. User ID: ".$userid." , Password: ".trim($_POST['password']).", Visit us www.skywayline.com to login into your account. <br />Thanks GetMaxNow.";

//mail($to,$subject,$message,$headers);
}
}
redirect('send-sms.php?phone='.trim($_POST['phone']).'&userid='.$userid.'&password='.trim($_POST['password']).'&id='.base64_encode($id).'&name='.trim($_POST['name']));

}else{
redirect('member-joining.php?reg='.$_POST['sponsor'].'&e=1');
}

}
?>