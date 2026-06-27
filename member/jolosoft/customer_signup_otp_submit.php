<?
//Send money

include"setting.php";

if(isset($_POST["otp"])){
$otp=$_POST["otp"];
}
if(empty($otp)){
echo "otp is empty.";
exit;
}


if(isset($_POST["service"])){
$service=$_POST["service"];
}
if(empty($service)){
echo "Customer mobile number is empty.";
exit;
}


$otp=urlencode($otp);
$service=urlencode($service);


$ch = curl_init();
$timeout = 61;
$myurl = "https://jolosoft.com/dmr/cdmr_signup_verify.php?mode=$mode&key=$key&service=$service&otp=$otp";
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
$desc = $jsondata['desc'];//created
}else{
//failed
$rcstatus = $jsondata['status'];
$errormsg = $jsondata['error'];
}

if($rcstatus=='SUCCESS'){
echo $desc;
}

if($rcstatus=='FAILED'){
echo $errormsg;
}

?>

<html>
<h2>--</h2>
<div style="float:left;"><a href="checkmobile.php?number=<?echo $service;?>"><i>Go Back</i></a>


</html>