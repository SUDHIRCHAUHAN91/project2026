<?
//Add new beneficiary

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
<h2><u>Add new beneficiary</u></h2>  

<form name="beneficiaryform" id="beneficiaryform" method="post" action="addbeneficiary_submit.php">

<h4>Beneficiary Bank Account No. :</h4>
<input type="text" name="beneficiary_account_no"  id="beneficiary_account_no"   required>    <br/>  <br/>    

<h4>Beneficiary Bank IFSC :</h4>
<input type="text" name="beneficiary_ifsc"  id="beneficiary_ifsc"   required>    <br/>  <br/> 

<h4>Beneficiary Account Holder Name :</h4>
<input type="text" name="beneficiary_name"  id="beneficiary_name"   required>    <br/>  <br/> 

<input type="hidden" name="service"  id="service"  value="<? echo $service;?>"> 

 <input type="submit" value="Add beneficiary">   
</form>         
         


</div>  
</html>