<?php
session_start();
include('includes/function.php');
if(!isset($_SESSION['sid']))
{
redirect('index.php');
}

if($_SESSION['sid'])
{
$rand=rand(11111,99999);

$arr=array();
$arr[0][0]="Sl_No";
$arr[0][1]="User_ID";
$arr[0][2]="Name";
$arr[0][3]="Request";
$arr[0][4]="TDS";
$arr[0][5]="Admin";
$arr[0][6]="IMPS";
$arr[0][7]="Payout";

$arr[0][8]="Type";
$arr[0][9]="Bank";
$arr[0][10]="Branch";
$arr[0][11]="Account_Name";
$arr[0][12]="Account_No.";
$arr[0][13]="IFS_Code";
$arr[0][14]="PhonePe";
$arr[0][15]="GooglePe.";
$arr[0][16]="PayTm";

$arr[0][17]="Status";
$arr[0][18]="Date";

$sqlm="SELECT * FROM `gm_withdrawal` WHERE `status`='C' ORDER BY `id` DESC";
$resm=query($conn,$sqlm);
$numm=numrows($resm);
if($numm>0)
{
$i=1;
while($fetchm=fetcharray($resm))
{
if($fetchm['status']=='C'){$status='Approved';}
$arr[$i][0]=$i;
$arr[$i][1]=$fetchm['userid'];
$arr[$i][2]=getMemberUserid($conn,$fetchm['userid'],'name');
$arr[$i][3]=$fetchm['request'];
$arr[$i][4]=$fetchm['tds'];
$arr[$i][5]=$fetchm['admin'];
$arr[$i][6]=$fetchm['admin'];
$arr[$i][7]=$fetchm['payout'];

$arr[$i][8]=$fetchm['type'];
$arr[$i][9]=$fetchm['bname'];
$arr[$i][10]=$fetchm['branch'];
$arr[$i][11]=$fetchm['accname'];
$arr[$i][12]=$fetchm['accno'];
$arr[$i][13]=$fetchm['ifscode'];
$arr[$i][14]=$fetchm['phonepe'];
$arr[$i][15]=$fetchm['googlepe'];
$arr[$i][16]=$fetchm['paytm'];

$arr[$i][17]=$status;
$arr[$i][18]=$fetchm['date'];

$i++;
}}

$name='Approved-Statement-'.date('Y-m-d');

$fp = fopen('csvfile/'.$name.'.csv', 'w');

foreach ($arr as $fields) {
fputcsv($fp, $fields);
}

fclose($fp);
redirect('download2.php?f='.$name.'.csv');

}
?>