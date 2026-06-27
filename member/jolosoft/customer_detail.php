<?
//customer dashboard

include"setting.php";

$showdetail="";

//get agent detail    
if(isset($_SESSION["fulldata"]))
{
    $fulldata = $_SESSION["fulldata"];
    if(!empty($fulldata["agent"])){
    $agent_array = $fulldata["agent"];
    $service = $agent_array["service"];
    $name = $agent_array["name"];
    $remaininglimit = $agent_array["remaininglimit"];
    $totallimit = $agent_array["totallimit"];
    }
    
    if(!empty($fulldata["beneficiary"])){
    $beneficiary_array = $fulldata["beneficiary"];
    $beneficiary_status = $beneficiary_array["status"];
    $beneficiary_maxlimit = $beneficiary_array["maxlimit"];
    }
    
    $showdetail="1";
}

?>
<html>
<div style="float:left;">    
<h2><u>Customer Dashboard</u></h2>  

<? if(!empty($showdetail)){?>
<h5>Customer Mobile: <?echo $service;?></h5>
<h5>Customer Name: <?echo $name;?></h5>
<h5>Remaining Limit: <?echo $remaininglimit;?></h5>
<h5>Total Limit: <?echo $totallimit;?></h5>

<form name="mobileform" id="mobileform" method="post" action="transfer.php">
    
<h4>Send Money To:</h4> 
<select name="dt_operator" id="dt_operator" required>
<option value="">Choose Beneficiary</option>
<?
if(isset($beneficiary_array))
{
    foreach ($beneficiary_array as $topping) 
    {
         echo "<option value='$topping[beneficiaryid]'>$topping[beneficiary_name] ($topping[beneficiary_account_no]) ($topping[beneficiary_bank]) $statusimg</option>";
        
    }
}
?>
         </select>
         <br/><div style="float:right;"><a href="addbeneficiary.php?service=<?echo $service;?>"><i>+ Add new beneficiary</i></a></div>
         
<h4>Amount:</h4>
<input type="text" name="dt_amount"  id="dt_amount"  maxlength="5" required>    <br/>  <br/>    

<input type="hidden" name="service"  id="service"  value="<? echo $service;?>"> 

 <input type="submit" value="Send Money">   
</form>         
         
<? }else{ echo "Unable to fetch customer detail from API. SESSION fulldata is empty"; }?>

</div>  
</html>