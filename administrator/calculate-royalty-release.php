<?php
$date=strtotime(date("Y-m-d"));
$yesterday=date('Y-m-d',strtotime('-1 days',$date));

if($yesterday>='2020-08-04')
{
$sqlc="SELECT * FROM `gm_royalty_date` WHERE `date`='".$yesterday."'";
$resc=query($conn,$sqlc);
$numc=numrows($resc);
if($numc<1)
{
$pack=getSettingsPackage($conn,'package');

$sqlr="SELECT * FROM `gm_member` WHERE `paystatus`='A' AND `approved`='".$yesterday."' ORDER BY `id`";
$resr=query($conn,$sqlr);
$numr=numrows($resr);

$totjoin=($pack*$numr);

$sql1="SELECT * FROM `gm_settings_royalty` ORDER BY `id`";
$res1=query($conn,$sql1);
$num1=numrows($res1);
if($num1>0)
{
while($fetch1=fetcharray($res1))
{
$percent=$fetch1['royalty'];
$totbonus=($totjoin*$percent)/100;

$sql2="SELECT * FROM `gm_member_royalty` WHERE `percentage`='".$percent."' AND `status`='R'";
$res2=query($conn,$sql2);
$num2=numrows($res2);
if($num2>0)
{
$bonus=($totbonus/$num2);

while($fetch2=fetcharray($res2))
{
$sql21="SELECT * FROM `gm_member_royalty` WHERE `percentage`='".$percent."' AND `userid`='".$fetch2['userid']."' AND `status`='R'";
$res21=query($conn,$sql21);
$num21=numrows($res21);
if($num21<30)
{
$sql3="INSERT INTO `gm_commission_royalty` (`userid`,`total`,`percentage`,`amount`,`nomember`,`bonus`,`date`) VALUES('".$fetch2['userid']."','".$totjoin."','".$percent."','".$totbonus."','".$num2."','".$bonus."','".date('Y-m-d')."')";
$res3=query($conn,$sql3);
}else{

$sqlu1="UPDATE `gm_member_royalty` SET `status`='C' WHERE `percentage`='".$percent."' AND `userid`='".$fetch2['userid']."' AND `status`='R'";
$resu1=query($conn,$sqlu1);

}
}
}

}
}

$sqln="INSERT INTO `gm_royalty_date` (`date`) VALUES('".$yesterday."')";
$resn=query($conn,$sqln);
}
}
?>