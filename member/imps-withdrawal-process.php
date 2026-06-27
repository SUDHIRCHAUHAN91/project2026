<?php
session_start();
include('../administrator/includes/function.php');

if($_SESSION['mid'])
{
$urid=rand(111111,999999);

$userid=getMember($conn,$_SESSION['mid'],'userid');
$avabal=getAvailableWallet($conn,$userid);
$min=getSettingsWithdrawal($conn,'minimum');

$amount=trim($_POST['amount']);

if($amount%$min==0)
{
if($avabal>=trim($_POST['amount']))
{
if(trim($_POST['amount'])>=$min)
{
$service=getSettingsWithdrawal($conn,'admin');
$tds=getSettingsWithdrawal($conn,'tds');
$imps=getSettingsWithdrawal($conn,'imps');
$tdsamt=(trim($_POST['amount']) * $tds)/100;
$adminamt=(trim($_POST['amount']) * $service)/100;

$payout=(trim($_POST['amount'])-($tdsamt+$adminamt+$imps));

$string=$_POST['account'];
$explode=explode('-',$string);

$benid=$explode[0];
$benname=$explode[1];
$benaccno=$explode[2];
$benifsc=$explode[3];
$benmobile=$explode[4];

$url="http://api.rechapi.com/moneyTransfer/sendMoney.php?format=json&token=5jqFyYp4DaQ8P2aR3Oveq6l1C2tRV9&&customerMobile=".trim($_POST['mobile'])."&amount=".trim($payout)."&beneficiaryId=".trim($benid)."&urid=".$urid;
$contents = file_get_contents($url);
$data=json_decode($contents);

$code=$data->data->error_code;
$mes=$data->data->resText;

if($code=='200')
{
$sql1="INSERT INTO `sab_withdrawal` (`userid`,`request`,`tds`,`admin`,`imps`,`payout`,`bname`,`branch`,`accname`,`accno`,`ifscode`,`date`,`status`,`urid`) VALUES('".getMember($conn,$_SESSION['mid'],'userid')."','".mysqli_real_escape_string($conn,$_POST['amount'])."','".$tdsamt."','".$adminamt."','".$imps."','".$payout."','','','".trim($benname)."','".trim($benaccno)."','".trim($benifsc)."','".date('Y-m-d')."','C','".$urid."')";
$res1=query($conn,$sql1);

redirect('imps-withdrawal.php?case=check&code='.$code.'&mes='.$mes.'&mobile='.trim($_POST['mobile']));
}else{
redirect('imps-withdrawal.php?case=check&code='.$code.'&mes='.$mes.'&mobile='.trim($_POST['mobile']));
}

}else{
redirect('imps-withdrawal.php?case=check&e=1&mobile='.trim($_POST['mobile']));
}
}else{
redirect('imps-withdrawal.php?case=check&e=2&mobile='.trim($_POST['mobile']));
}
}else{
redirect('imps-withdrawal.php?case=check&e=3&mobile='.trim($_POST['mobile']));
}

}

?>

