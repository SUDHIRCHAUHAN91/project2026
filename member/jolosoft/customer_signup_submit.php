<?
//Send money

include"setting.php";

if(isset($_POST["name"])){
$name=$_POST["name"];
}
if(empty($name)){
echo "Customer name is empty.";
exit;
}
if(isset($_POST["email"])){
$email=$_POST["email"];
}
if(empty($email)){
echo "Customer email is empty.";
exit;
}
if(isset($_POST["address"])){
$address=$_POST["address"];
}
if(empty($address)){
echo "Customer address is empty.";
exit;
}
if(isset($_POST["service"])){
$service=$_POST["service"];
}
if(empty($service)){
echo "Customer mobile number is empty.";
exit;
}


$name=urlencode($name);
$email=urlencode($email);
$address=urlencode($address);
$service=urlencode($service);


$ch = curl_init();
$timeout = 61;
$myurl = "https://jolosoft.com/dmr/cdmr_signup.php?mode=$mode&key=$key&service=$service&name=$name&address=$address&email=$email";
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
$otp = $jsondata['otp'];//0 is ok, 1: verification is must
}else{
//failed
$rcstatus = $jsondata['status'];
$errormsg = $jsondata['error'];
}

if($rcstatus=='SUCCESS'){
if($otp=='1'){
//redirect to otp verification   
?>
<script>
 window.location = "customer_signup_otp.php?service=<? echo $service;?>";
 </script>
 <?
 exit;
}else{
echo "Customer signup completed successfully.";    
}
}

if($rcstatus=='FAILED'){
echo"$errormsg";
}

?>

<html>
<h2>--</h2>
<div style="float:left;"><a href="checkmobile.php?number=<?echo $service;?>"><i>Go Back</i></a>


</html>