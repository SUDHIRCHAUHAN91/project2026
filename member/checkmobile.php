<?php
//checking customer mobile is registered or not

include"setting.php";

if(isset($_POST["number"])){
$number=$_POST["number"];
}else{
 $number=$_GET["number"];   //FOR GO BACK BUTTON
}

if(empty($number)){
//echo "Customer mobile number is empty.";
exit;
}

$ch = curl_init();
$timeout = 61;
$myurl = "https://jolosoft.com/dmr/cdmr_detail.php?mode=$mode&key=$key&service=$number";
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
$fulldata = $jsondata['fulldata'];
}else{
//failed
$rcstatus = $jsondata['status'];
$errormsg = $jsondata['error'];
}

if($rcstatus=='SUCCESS'){
//store in session
$_SESSION["fulldata"]=$fulldata;
//REDIRECT
?>
<script>
 window.location = "customer_detail.php";
 </script>
 <?
exit;
}else{
 //echo "API RESPONSE: $errormsg";

if($errormsg=='Mobile number is not registered yet'){
//redirect to customer signup    
?>
<script>
 window.location = "customer_signup.php?service=<? echo $number;?>";
 </script>
 <?
 exit;
}

}
?>