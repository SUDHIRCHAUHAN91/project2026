<?
//Add new customer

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
<h2><u>Add new customer</u></h2>  

<form name="customerform" id="customerform" method="post" action="customer_signup_submit.php">

<h4>Customer Mobile :</h4>
<input type="text" name="service"  id="service"  value="<?echo $service; ?>" required>    <br/>  <br/> 

<h4>Customer Name :</h4>
<input type="text" name="name"  id="name"   required>    <br/>  <br/>    

<h4>Customer Email :</h4>
<input type="text" name="email"  id="email"   required>    <br/>  <br/> 

<h4>Customer Address :</h4>
<input type="text" name="address"  id="address"   required>    <br/>  <br/> 

 <input type="submit" value="Signup">   
</form>         
         


</div>  
</html>