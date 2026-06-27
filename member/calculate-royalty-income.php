<?php
$userid=getMember($conn,$_SESSION['mid'],'userid');
$approved=getMember($conn,$_SESSION['mid'],'approved');

$sqldr="SELECT * FROM `gm_settings_royalty` ORDER BY `id`";
$resdr=query($conn,$sqldr);
$numdr=numrows($resdr);
if($numdr>0)
{
while($fetchdr=fetcharray($resdr))
{
$nodirect=$fetchdr['nodirect'];
$nodays=$fetchdr['nodays'];
$royalty=$fetchdr['royalty'];

$date=strtotime($approved);
$stdate=date('Y-m-d',strtotime('+'.$nodays.' days',$date));

$noactive=getActiveSponsorByDate($conn,$userid,$approved,$stdate);
if($noactive>=$nodirect)
{
$sqlrc="SELECT * FROM `gm_member_royalty` WHERE `userid`='".$userid."' AND `royaltyid`='".$fetchdr['id']."' AND `percentage`='".$royalty."'";
$resrc=query($conn,$sqlrc);
$numrc=numrows($resrc);
if($numrc<1)
{
$sqlr1="INSERT INTO `gm_member_royalty`(`userid`,`royaltyid`,`percentage`,`date`) VALUES('".$userid."','".$fetchdr['id']."','".$royalty."','".date('Y-m-d')."')";
$resr1=query($conn,$sqlr1);
}
}

}
}

?>