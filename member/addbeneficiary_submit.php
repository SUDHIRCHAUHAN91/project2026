<?
//Send money

include"setting.php";

if(isset($_POST["beneficiary_account_no"])){
$beneficiary_account_no=$_POST["beneficiary_account_no"];
}
if(empty($beneficiary_account_no)){
echo "beneficiary_account_no is empty.";
exit;
}
if(isset($_POST["beneficiary_ifsc"])){
$beneficiary_ifsc=$_POST["beneficiary_ifsc"];
}
if(empty($beneficiary_ifsc)){
echo "beneficiary_ifsc is empty.";
exit;
}
if(isset($_POST["beneficiary_name"])){
$beneficiary_name=$_POST["beneficiary_name"];
}
if(empty($beneficiary_name)){
echo "Customer mobile number is empty.";
exit;
}
if(isset($_POST["service"])){
$service=$_POST["service"];
}
if(empty($service)){
echo "Customer mobile number is empty.";
exit;
}


$beneficiary_name=urlencode($beneficiary_name);
$beneficiary_account_no=urlencode($beneficiary_account_no);
$beneficiary_ifsc=urlencode($beneficiary_ifsc);
$service=urlencode($service);


$ch = curl_init();
$timeout = 61;
$myurl = "https://jolosoft.com/dmr/cdmr_beneficiary_reg_skipotp.php?mode=$mode&key=$key&service=$service&beneficiary_name=$beneficiary_name&beneficiary_ifsc=$beneficiary_ifsc&beneficiary_account_no=$beneficiary_account_no";
curl_setopt ($ch, CURLOPT_URL, $myurl);
curl_setopt ($ch, CURLOPT_HEADER, 0);
curl_setopt ($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt ($ch, CURLOPT_CONNECTTIMEOUT, $timeout);
$file_contents = curl_exec($ch);
$curl_error = curl_errno($ch);
curl_close($ch);
if(!empty($file_contents)){
$jsondata = json_decode($file_contents, true);
$countxx = count($jsondata);    
}else{
$countxx="0";//fake    
}
if($countxx > 2)
{
//success
$rcstatus = $jsondata['status'];
$errormsg = $jsondata['error'];
$beneficiaryid = $jsondata['beneficiaryid'];
}else{
//failed
$rcstatus = $jsondata['status'];
$errormsg = $jsondata['error'];
}

if($rcstatus=='SUCCESS'){
echo "Beneficiary added successfully. Beneficiary ID: $beneficiaryid";
}

if($rcstatus=='FAILED'){
echo"$errormsg";
}

?>

<html>
<h2>--</h2>
<div style="float:left;"><a href="checkmobile.php?number=<?echo $service;?>"><i>Go Back</i></a>


</html>