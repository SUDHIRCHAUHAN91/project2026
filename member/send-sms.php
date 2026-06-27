<?php 
/*$varUserName='t1Miltonway';
$varPWD='99191190';
$varSenderID='INFSMS';

$varPhNo=$_REQUEST['phone'];
$varMSG="Hello ".trim($_REQUEST['name'])."You have successfully joined in GetMaxNow. Your User ID is : ".trim($_REQUEST['userid'])." and Password : ".trim($_REQUEST['password']).". for more deatails please visit www.skywayline.com";

$url="http://nimbusit.co.in/api/swsend.asp?";
$data="username=".$varUserName."&password=".$varPWD."&sender=".$varSenderID."&sendto=".$varPhNo."&message=".urlencode($varMSG);
postData($url,$data);

function postdata($url,$data)
{
//The function uses CURL for posting data to
$objURL = curl_init($url); curl_setopt($objURL,
CURLOPT_RETURNTRANSFER,1);
curl_setopt($objURL,CURLOPT_POST,1);
curl_setopt($objURL, CURLOPT_POSTFIELDS,$data);
$retval = trim(curl_exec($objURL));
curl_close($objURL);
return $retval;
}
*/
header('Location: member-joining.php?msg=4&id='.base64_decode($_REQUEST['id']));
?>