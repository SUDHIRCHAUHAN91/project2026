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
$arr[0][3]="Active_Sponsor";
$arr[0][4]="Total_Income";
$arr[0][5]="Current_Wallet";
$arr[0][6]="Withdrawal";

$sqlm="SELECT * FROM `gm_member` ORDER BY `id` DESC";
$resm=query($conn,$sqlm);
$numm=numrows($resm);
if($numm>0)
{
$i=1;
while($fetchm=fetcharray($resm))
{
$arr[$i][0]=$i;
$arr[$i][1]=$fetchm['userid'];
$arr[$i][2]=getMemberUserid($conn,$fetchm['userid'],'name');
$arr[$i][3]=getDirectActive($conn,$fetchm['userid']);
$arr[$i][4]=geTotalCommission($conn,$fetchm['userid']);
$arr[$i][5]=getAvailableWallet($conn,$fetchm['userid']);
$arr[$i][6]=getWithdrawalMember($conn,$fetchm['userid']);

$i++;
}}

$name='Income-Statement-'.date('Y-m-d');

$fp = fopen('csvfile/'.$name.'.csv', 'w');

foreach ($arr as $fields) {
fputcsv($fp, $fields);
}

fclose($fp);
redirect('download2.php?f='.$name.'.csv');
}
?>