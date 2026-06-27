<?php 
session_start();
include('administrator/includes/function.php');

if($_SERVER['REQUEST_METHOD']=='POST')
{
if($_POST['captcha']==$_POST['security'])
{
$sql="SELECT * FROM `gm_member` WHERE `userid`='".trim(mysqli_real_escape_string($conn,$_POST['sponsor']))."' AND `status`='A'";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
$sqlp="SELECT * FROM `gm_member` WHERE `phone`='".trim(mysqli_real_escape_string($conn,$_POST['phone']))."'";
$resp=query($conn,$sqlp);
$nump=numrows($resp);
if($nump<999)
{
$fetch=fetcharray($res);
$userid='GM'.rand(1111111,9999999);
$password=rand(1111,9999);

$sql="INSERT INTO `gm_member`(`userid`,`sponsor`,`name`,`password`,`phone`,`date`,`status`) VALUES('".trim($userid)."','".trim($_POST['sponsor'])."','".trim($_POST['name'])."','".base64_encode(trim($password))."','".trim($_POST['phone'])."','".date('Y-m-d')."','A')";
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
$headers="From: welcome@getmaxnow.com\r\n";
$headers.="MIME-Version: 1.0" . "\r\n";
$headers.="Content-type:text/html;charset=iso-8859-1"."\r\n";

$to=trim($_POST['email']);
$subject="Welcome To GetMaxNow. Your registration is successfully completed!";

$message="Dear ".trim($_POST['name'])." ,<br/> Welcome To GetMaxNow. User ID: ".$userid." , Password: ".trim($_POST['password']).", Visit us www.getmaxnow.com to login into your account. <br />Thanks GetMaxNow.";

mail($to,$subject,$message,$headers);
}
}

if($_REQUEST['case']=='introducer')
{
redirect('introducer.php?intr='.trim($_POST['sponsor']).'&msg=4&id='.$id);
}else{
redirect('registration.php?intr='.trim($_POST['sponsor']).'&msg=4&id='.$id);
}
}else{

if($_REQUEST['case']=='introducer')
{
redirect('introducer.php?intr='.trim($_POST['sponsor']).'&e=1');
}else{
redirect('registration.php?reg='.trim($_POST['sponsor']).'&e=1');
}
}

}else{

if($_REQUEST['case']=='introducer')
{
redirect('introducer.php?intr='.trim($_POST['sponsor']).'&q=4');
}else{
redirect('registration.php?reg='.trim($_POST['sponsor']).'&q=4');
}

}
}else{
if($_REQUEST['case']=='introducer')
{
redirect('introducer.php?intr='.trim($_POST['sponsor']).'&e=2');
}else{
redirect('registration.php?reg='.trim($_POST['sponsor']).'&e=2');
}
}
}
?>