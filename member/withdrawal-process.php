<?php
session_start();
include('../administrator/includes/function.php');
if(!isset($_SESSION['mid']))
{
redirect('index.php');
}

if($_SESSION['mid'])
{
if($_REQUEST['case']=='add')
{
$sqlc="SELECT * FROM `gm_withdrawal` WHERE `userid`='".getMember($conn,$_SESSION['mid'],'userid')."' AND `date`='".date('Y-m-d')."'";
$resc=query($conn,$sqlc);
$numc=numrows($resc);
if($numc<1)
{
//------------------------------------//
if($_POST['amount']>0)
{
$userid=getMember($conn,$_SESSION['mid'],'userid');

$avabal=getAvailableWallet($conn,$userid);

$service=getSettingsWithdrawal($conn,'admin');
$tds=getSettingsWithdrawal($conn,'tds');
$imps=getSettingsWithdrawal($conn,'imps');

$tdsamt=(trim($_POST['amount']) * $tds)/100;
$adminamt=(trim($_POST['amount']) * $service)/100;

$payout=(trim($_POST['amount'])-($tdsamt+$adminamt+$imps));

if($avabal>=trim($_POST['amount']))
{
$min=getSettingsWithdrawal($conn,'minimum');
$max=getSettingsWithdrawal($conn,'maximum');

$amt=trim($_POST['amount']);

if($amt>=$min && $amt<=$max)
{
if($_POST['type']=='Bank')
{
$sql1="INSERT INTO `gm_withdrawal` (`userid`,`request`,`tds`,`admin`,`imps`,`payout`,`bname`,`branch`,`accname`,`accno`,`ifscode`,`date`,`status`,`type`,`phonepe`,`googlepe`,`paytm`) VALUES('".getMember($conn,$_SESSION['mid'],'userid')."','".mysqli_real_escape_string($conn,$_POST['amount'])."','".$tdsamt."','".$adminamt."','".$imps."','".$payout."','".getMember($conn,$_SESSION['mid'],'bname')."','".getMember($conn,$_SESSION['mid'],'branch')."','".getMember($conn,$_SESSION['mid'],'accname')."','".getMember($conn,$_SESSION['mid'],'accno')."','".getMember($conn,$_SESSION['mid'],'ifscode')."','".date('Y-m-d')."','P','".trim($_POST['type'])."','".trim($phonepe)."','".trim($googlepe)."','".trim($paytm)."')";
$res1=query($conn,$sql1);
}
if($_POST['type']=='PhonePe')
{
$sql1="INSERT INTO `gm_withdrawal` (`userid`,`request`,`tds`,`admin`,`imps`,`payout`,`bname`,`branch`,`accname`,`accno`,`ifscode`,`date`,`status`,`type`,`phonepe`,`googlepe`,`paytm`) VALUES('".getMember($conn,$_SESSION['mid'],'userid')."','".mysqli_real_escape_string($conn,$_POST['amount'])."','".$tdsamt."','".$adminamt."','".$imps."','".$payout."','','','','','','".date('Y-m-d')."','P','".trim($_POST['type'])."','".getMember($conn,$_SESSION['mid'],'phonepe')."','','')";
$res1=query($conn,$sql1);
}
if($_POST['type']=='GooglePe')
{
$sql1="INSERT INTO `gm_withdrawal` (`userid`,`request`,`tds`,`admin`,`imps`,`payout`,`bname`,`branch`,`accname`,`accno`,`ifscode`,`date`,`status`,`type`,`phonepe`,`googlepe`,`paytm`) VALUES('".getMember($conn,$_SESSION['mid'],'userid')."','".mysqli_real_escape_string($conn,$_POST['amount'])."','".$tdsamt."','".$adminamt."','".$imps."','".$payout."','','','','','','".date('Y-m-d')."','P','".trim($_POST['type'])."','','".getMember($conn,$_SESSION['mid'],'phonepe')."','')";
$res1=query($conn,$sql1);
}
if($_POST['type']=='PayTm')
{
$sql1="INSERT INTO `gm_withdrawal` (`userid`,`request`,`tds`,`admin`,`imps`,`payout`,`bname`,`branch`,`accname`,`accno`,`ifscode`,`date`,`status`,`type`,`phonepe`,`googlepe`,`paytm`) VALUES('".getMember($conn,$_SESSION['mid'],'userid')."','".mysqli_real_escape_string($conn,$_POST['amount'])."','".$tdsamt."','".$adminamt."','".$imps."','".$payout."','','','','','','".date('Y-m-d')."','P','".trim($_POST['type'])."','','','".getMember($conn,$_SESSION['mid'],'phonepe')."')";
$res1=query($conn,$sql1);
}

redirect('withdrawal.php?case=add&p=1');
}else{
redirect('withdrawal.php?case=add&e=1');
}

}else{
redirect('withdrawal.php?case=add&e=2');
}
}else{
redirect('withdrawal.php?case=add&e=3');
}
//--------------------------------------//
}else{
redirect('withdrawal.php?case=add&e=4');
}
}
}
?> 