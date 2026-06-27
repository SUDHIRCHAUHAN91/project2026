<?php
$userid=getMember($conn,$_SESSION['mid'],'userid');
$nospon=getNoOfActiveSponsor($conn,$userid);

$sqlr="SELECT * FROM `gm_settings_lifetime` ORDER BY `id`";
$resr=query($conn,$sqlr);
$numr=numrows($resr);
if($numr>0)
{
while($fetchr=fetcharray($resr))
{

if($nospon>=$fetchr['nodirect'])
{
$sqlr1="SELECT * FROM `gm_member_reward` WHERE `userid`='".$userid."' AND `nodirect`='".$fetchr['nodirect']."' ORDER BY `id`";
$resr1=query($conn,$sqlr1);
$numr1=numrows($resr1);
if($numr1<1)
{
$sqln="INSERT INTO `gm_member_reward`(`userid`,`rewardid`,`nodirect`,`giftcard`,`date`) VALUES('".$userid."','".$fetchr['id']."','".$fetchr['nodirect']."','".$fetchr['giftcard']."','".date('Y-m-d')."')";
$resn=query($conn,$sqln);
}
}

}
}

?>