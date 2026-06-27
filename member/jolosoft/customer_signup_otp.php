<?
//otp

include"setting.php";

if(isset($_POST["service"])){
$service=$_POST["service"];
}else{
 $service=$_GET["service"];  
}

if(empty($service)){
echo "Customer mobile number is empty.";
exit;
}

?>
<html>
<div style="float:left;">    
<h2><u>OTP</u></h2>  

<form name="otpform" id="otpform" method="post" action="customer_signup_otp_submit.php">

OTP is sent on mobile number: <?echo $service; ?>

<h4>Enter OTP :</h4>
<input type="text" name="otp"  id="otp"  required>    <br/>  <br/> 

<input type="hidden" name="service"  id="service"  value="<? echo $service;?>"> 

 <input type="submit" value="Submit">   
</form>         
         


</div>  
</html>