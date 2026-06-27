<?
//Send money

include"setting.php";

if(isset($_POST["dt_operator"])){
$dt_operator=$_POST["dt_operator"];
}
if(empty($dt_operator)){
echo "Beneficiary is empty.";
exit;
}
if(isset($_POST["dt_amount"])){
$dt_amount=$_POST["dt_amount"];
}
if(empty($dt_amount)){
echo "Amount is empty.";
exit;
}
if(isset($_POST["service"])){
$service=$_POST["service"];
}
if(empty($service)){
echo "Customer mobile number is empty.";
exit;
}


//generating unique random order id
$myorderid= substr(number_format(time() * rand(),0,'',''),0,8);
if(empty($myorderid)){
echo "Client order ID not generated.";
exit;
}

$ch = curl_init();
$timeout = 61;
$myurl = "https://jolosoft.com/dmr/cdmr_transfer.php?mode=$mode&key=$key&service=$service&beneficiaryid=$dt_operator&orderid=$myorderid&amount=$dt_amount";
curl_setopt ($ch, CURLOPT_URL, $myurl);
curl_setopt ($ch, CURLOPT_HEADER, 0);
curl_setopt ($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt ($ch, CURLOPT_CONNECTTIMEOUT, $timeout);
$file_contents = curl_exec($ch);
$curl_error = curl_errno($ch);
curl_close($ch);
echo "API RESPONSE: <br/> $file_contents";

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
$operatorid = $jsondata['bankid'];
$tracker = $jsondata['txid'];
$actualname=$jsondata['beneficiary_name'];
if(empty($operatorid)){
$operatorid="0";	
}
}else{
//failed
$rcstatus = $jsondata['status'];
$errormsg = $jsondata['error'];
}



if($rcstatus=='SUCCESS'){
echo "<br/><br/>Status: $rcstatus <br/>Bank IMPS RRN: $operatorid <br/> JoloSOFT Order ID: $tracker <br/> My Order ID: $myorderid";
}

if($rcstatus=='FAILED'){
echo "<br/><br/>Status: $rcstatus <br/> My Order ID: $myorderid <br/> Failed Reason: $errormsg";
}
?>

<html>
<h2>--</h2>
<div style="float:left;"><a href="checkmobile.php?number=<?echo $service;?>"><i>Go Back</i></a>


</html>