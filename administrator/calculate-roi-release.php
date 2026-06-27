<?php
$sqlr="SELECT * FROM `gm_commission_roi` WHERE `status`='H' AND `date`<='".date('Y-m-d')."' ORDER BY `id`";
$resr=query($conn,$sqlr);
$numr=numrows($resr);
if($numr>0)
{
while($fetchr=fetcharray($resr))
{
$sqlu="UPDATE `gm_commission_roi` SET `status`='R' WHERE `id`='".$fetchr['id']."'";
$resu=query($conn,$sqlu);
}
}

?>