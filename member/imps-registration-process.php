<?php
session_start();
include('../administrator/includes/function.php');

if($_SESSION['mid'])
{
$url="http://api.rechapi.com/moneyTransfer/customerRegistration.php?format=json&userid=earndaily1000&token=5jqFyYp4DaQ8P2aR3Oveq6l1C2tRV9&customerName=".trim($_POST['fname'])."&customerPincode=".trim($_POST['pincode'])."&customerMobile=".trim($_POST['mobile']);
$contents = file_get_contents($url);
$data=json_decode($contents);

$code=$data->data->error_code;
$mes=$data->data->resText;

redirect('imps-registration.php?code='.$code.'&mes='.$mes.'&mob='.trim($_POST['mobile']));
}
?>