<?php
/*-----------------Database Connection-----------------------*/
$conn=mysqli_connect('localhost','getmaxno_getmax','getmax123!@#','getmaxno_getmax');
date_default_timezone_set('Asia/Calcutta');
/*-----------------Database Connection-----------------------*/
function redirect($url)
{
header('Location: '.$url);
exit();
}

function query($conn,$sql)
{
$res=mysqli_query($conn,$sql);
return $res;
}

function numrows($exe)
{
$no=mysqli_num_rows($exe);
return $no;
}

function fetcharray($res)
{
$fetch=mysqli_fetch_array($res);
return $fetch;
}

function input($string)
{
$string=addslashes(trim(strip_tags($string)));
return $string;
}

function output($string)
{
$string=stripslashes(trim(strip_tags($string)));
return $string;
} 

function getUser($conn,$id,$field)
{
$sql="SELECT * FROM `gm_admin` WHERE `id`='".$id."'";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
$fetch=fetcharray($res);
return $fetch[$field];
}
}


function getAdminName($conn,$id,$field)
{
$sql="SELECT * FROM `gm_admin` WHERE `id`='".$id."'";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
$fetch=fetcharray($res);
return $fetch[$field];
}
}


function getPackage($conn,$id,$field)
{
$sql="SELECT * FROM `gm_settings_package` WHERE `id`='".$id."'";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
$fetch=fetcharray($res);
return $fetch[$field];
}
}

//-------------23-07-2019-----------//
function getFirstMember($conn)
{
$sql="SELECT * FROM `gm_member` ";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
$fetch=fetcharray($res);
return $num;
}
}


function getNoAnnouncement($conn)
{
$sql="SELECT * FROM `gm_announcement` ";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
$fetch=fetcharray($res);
return $num;
}
}

function getFromUserID($conn,$userid,$field)
{
$sql="SELECT * FROM `gm_member` WHERE `userid`='".$userid."'";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
$fetch=fetcharray($res);

return $fetch[$field];
}
}

function getUserID($conn,$userid,$field)
{
$sql="SELECT * FROM `gm_member` WHERE `userid`='".$userid."'";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
$fetch=fetcharray($res);

return $fetch[$field];
}
}

//-------------26-07-2019-----------//

function getMember($conn,$id,$field)
{
$sql="SELECT * FROM `gm_member` WHERE `id`='".$id."'";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
$fetch=fetcharray($res);

return $fetch[$field];
}
}


function getSettingsPackage($conn,$field)
{
$sql="SELECT * FROM `gm_settings_package` ORDER BY `id` LIMIT 1";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
$fetch=fetcharray($res);

return $fetch[$field];
}
}



function getAnnouncement($conn,$field)
{
$sql="SELECT * FROM `gm_announcement` ORDER BY `id` DESC";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
$fetch=fetcharray($res);

return $fetch[$field];
}
}

function getMemberUserid($conn,$userid,$field)
{
$sql="SELECT * FROM `gm_member` WHERE `userid`='".$userid."'";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
$fetch=fetcharray($res);

return $fetch[$field];
}
}

/*------------31-07-2019---------------------*/
function getTotalMember($conn)
{
$sql="SELECT `id` FROM `gm_member`";
$res=query($conn,$sql);
$num=numrows($res);
return $num;
}


function getApprovedMember($conn)
{
$sql="SELECT `id` FROM `gm_member` WHERE `status`='A' AND `paystatus`='A'";
$res=query($conn,$sql);
$num=numrows($res);
return $num;
}

function getInactiveMember($conn)
{
$sql="SELECT `id` FROM `gm_member` WHERE `status`='A' AND `paystatus`='I'";
$res=query($conn,$sql);
$num=numrows($res);
return $num;
}



function getEpinAdmin($conn)
{
$sql="SELECT * FROM `gm_epin` WHERE `status`='A'";
$res=query($conn,$sql);
$num=numrows($res);
return $num;
}

function getTotalEpinAdmin($conn)
{
$sql="SELECT * FROM `gm_epin`";
$res=query($conn,$sql);
$num=numrows($res);
return $num;
}


function getUsedEpinAdmin($conn)
{
$sql="SELECT * FROM `gm_epin` WHERE `status`='U'";
$res=query($conn,$sql);
$num=numrows($res);
return $num;
}


function getPendingWithdrawalMember($conn,$userid)
{
$sql="SELECT SUM(`request`) AS total FROM `gm_withdrawal` WHERE `userid`='".$userid."' AND `status`='P'";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
$fetch=fetcharray($res);
if($fetch['total']>0)
{
$total=$fetch['total'];
}else{
$total=0;
}
}else{
$total=0;
}
return $total;
}

function getApprovedWithdrawalMember($conn,$userid)
{
$sql="SELECT SUM(`request`) AS total FROM `gm_withdrawal` WHERE `userid`='".$userid."' AND  `status`='C'";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
$fetch=fetcharray($res);
if($fetch['total']>0)
{
$total=$fetch['total'];
}else{
$total=0;
}
}else{
$total=0;
}
return $total;
}


function getWithdrawalMember($conn,$userid)
{
$sql="SELECT SUM(`request`) AS total FROM `gm_withdrawal` WHERE `userid`='".$userid."'";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
$fetch=fetcharray($res);
if($fetch['total']>0)
{
$total=$fetch['total'];
}else{
$total=0;
}
}else{
$total=0;
}
return $total;
}



function getSettingsWithdrawal($conn,$field)
{
$sql="SELECT * FROM `gm_settings_withdrawal` ORDER BY `id` DESC LIMIT 1";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
$fetch=fetcharray($res);
return $fetch[$field];
}
}



function getAddress($conn,$id,$field)
{
$sql="SELECT * FROM `gm_contact` WHERE `id`='".$id."'";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
$fetch=fetcharray($res);
return $fetch[$field];
}
}


function getDirectBonusAdmin($conn)
{
$sql="SELECT SUM(`bonus`) AS total FROM `gm_commission_direct` ORDER BY `id` DESC";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
$fetch=fetcharray($res);
if($fetch['total']>0)
{
$total=$fetch['total'];
}else{
$total=0;
}
}else{
$total=0;
}
return $total;
}


function getPendingWithdrawalAdmin($conn)
{
$sql="SELECT SUM(`request`) AS total FROM `gm_withdrawal` WHERE `status`='P' ";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
$fetch=fetcharray($res);
if($fetch['total']>0)
{
$total=$fetch['total'];
}else{
$total=0;
}
}else{
$total=0;
}
return $total;
}

function getApprovedWithdrawalAdmin($conn)
{
$sql="SELECT SUM(`request`) AS total FROM `gm_withdrawal` WHERE `status`='C'";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
$fetch=fetcharray($res);
if($fetch['total']>0)
{
$total=$fetch['total'];
}else{
$total=number_format(0,2);
}
}else{
$total=number_format(0,2);
}
return $total;
}


function getNoOfFeedback($conn)
{
$sql="SELECT `id` FROM `gm_feedback`";
$res=query($conn,$sql);
$num=numrows($res);
return $num;
}

function getTotalSupport($conn)
{
$sql="SELECT `id` FROM `gm_support`";
$res=query($conn,$sql);
$num=numrows($res);
return $num;
}



function getApprovedPayment($conn)
{
$sql="SELECT SUM(`amount`) AS total FROM `gm_member_payment` WHERE`status`='A' ";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
$fetch=fetcharray($res);

if($fetch['total']>0)
{
$total=$fetch['total'];
}else{
$total=number_format(0,2);
}
}else{
$total=number_format(0,2);
}
return $total;
}



function getNoOfSponsor($conn,$sponsorid)
{
$sql="SELECT `id` FROM `gm_member` WHERE `sponsor`='".$sponsorid."'";
$res=query($conn,$sql);
$num=numrows($res);
return $num;
}




function getWithdrawalAdmin($conn)
{
$sql="SELECT SUM(`request`) AS total FROM `gm_withdrawal` ";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
$fetch=fetcharray($res);
if($fetch['total']>0)
{
$total=$fetch['total'];
}else{
$total=0;
}
}else{
$total=0;
}
return $total;
}


function getPendingWithdrawal($conn)
{
$sql="SELECT SUM(`payout`) AS total FROM `gm_withdrawal` WHERE `status`='P' ORDER BY `id` DESC";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
$fetch=fetcharray($res);
if($fetch['total']>0)
{
$total=$fetch['total'];
}else{
$total=0;
}
}else{
$total=0;
}
return $total;
}

function getApprovedWithdrawal($conn)
{
$sql="SELECT SUM(`payout`) AS total FROM `gm_withdrawal` WHERE `status`='A' ORDER BY `id` DESC";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
$fetch=fetcharray($res);
if($fetch['total']>0)
{
$total=$fetch['total'];
}else{
$total=0;
}
}else{
$total=0;
}
return $total;
}


function getCountSponsor($conn,$sponsor,$date)
{
$sql="SELECT * FROM `gm_member` WHERE `sponsor`='".$sponsor."' AND `date`<='".$date."' AND `paystatus`='A'";
$res=query($conn,$sql);
$num=numrows($res);
return $num;
}

function getMemberFirstMember($conn)
{
$sql="SELECT * FROM `gm_member` ORDER BY `id` LIMIT 1";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
$fetch=fetcharray($res);
return $fetch['userid'];
}
}


function getCountSponsorPackage($conn,$sponsor,$date,$package_amount)
{
$sql="SELECT * FROM `gm_member` WHERE `sponsor`='".$sponsor."' AND `date`<='".$date."' AND `paystatus`='A' AND `package_amount`>='".$package_amount."'";
$res=query($conn,$sql);
$num=numrows($res);
return $num;
}


function getDirectBonusMember($conn,$userid)
{
$sql="SELECT SUM(`bonus`) AS total FROM `gm_commission_direct` WHERE `userid`='".$userid."' ORDER BY `id`";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
$fetch=fetcharray($res);

if($fetch['total']>0)
{
$total=$fetch['total'];
}else{
$total=number_format(0,2);
}
}else{
$total=number_format(0,2);
}
return $total;
}

function getTotalLevelBonus($conn)
{
$sql="SELECT SUM(`bonus`) AS total FROM `gm_commission_level` ORDER BY `id`";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
$fetch=fetcharray($res);

if($fetch['total']>0)
{
$total=$fetch['total'];
}else{
$total=number_format(0,2);
}
}else{
$total=number_format(0,2);
}
return $total;
}

function getLevelBonus($conn,$userid)
{
$sql="SELECT SUM(`bonus`) AS total FROM `gm_commission_level` WHERE `userid`='".$userid."' ORDER BY `id`";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
$fetch=fetcharray($res);

if($fetch['total']>0)
{
$total=$fetch['total'];
}else{
$total=number_format(0,2);
}
}else{
$total=number_format(0,2);
}
return $total;
}


function getFundBonus($conn,$userid)
{
$sql="SELECT SUM(`bonus`) AS total FROM `gm_commission_fund` WHERE `userid`='".$userid."' ORDER BY `id`";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
$fetch=fetcharray($res);

if($fetch['total']>0)
{
$total=$fetch['total'];
}else{
$total=number_format(0,2);
}
}else{
$total=number_format(0,2);
}
return $total;
}

function getTotalFundBonus($conn)
{
$sql="SELECT SUM(`bonus`) AS total FROM `gm_commission_fund` ORDER BY `id`";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
$fetch=fetcharray($res);

if($fetch['total']>0)
{
$total=$fetch['total'];
}else{
$total=number_format(0,2);
}
}else{
$total=number_format(0,2);
}
return $total;
}


function getRoyaltyBonus($conn,$userid)
{
$sql="SELECT SUM(`bonus`) AS total FROM `gm_commission_royalty` WHERE `userid`='".$userid."' ORDER BY `id`";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
$fetch=fetcharray($res);

if($fetch['total']>0)
{
$total=$fetch['total'];
}else{
$total=number_format(0,2);
}
}else{
$total=number_format(0,2);
}
return $total;
}

function getTotalRoyaltyBonus($conn)
{
$sql="SELECT SUM(`bonus`) AS total FROM `gm_commission_royalty` ORDER BY `id`";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
$fetch=fetcharray($res);

if($fetch['total']>0)
{
$total=$fetch['total'];
}else{
$total=number_format(0,2);
}
}else{
$total=number_format(0,2);
}
return $total;
}


function getROIBonus($conn,$userid)
{
$sql="SELECT SUM(`bonus`) AS total FROM `gm_commission_roi` WHERE `userid`='".$userid."' AND `status`='R' ORDER BY `id`";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
$fetch=fetcharray($res);

if($fetch['total']>0)
{
$total=$fetch['total'];
}else{
$total=number_format(0,2);
}
}else{
$total=number_format(0,2);
}
return $total;
}


function getTotalROIBonus($conn)
{
$sql="SELECT SUM(`bonus`) AS total FROM `gm_commission_roi` WHERE `status`='R' ORDER BY `id`";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
$fetch=fetcharray($res);

if($fetch['total']>0)
{
$total=$fetch['total'];
}else{
$total=number_format(0,2);
}
}else{
$total=number_format(0,2);
}
return $total;
}

function getAvailableWallet($conn,$userid)
{
$total=(getDirectBonusMember($conn,$userid)+getLevelBonus($conn,$userid)+getROIBonus($conn,$userid)+getFundBonus($conn,$userid)+getRoyaltyBonus($conn,$userid))-(getWithdrawalMember($conn,$userid)+getIMPSWithdrawal($conn,$userid)+getMemberEpin($conn,$userid));

return $total;
}

function geTotalCommission($conn,$userid)
{
$total=(getDirectBonusMember($conn,$userid)+getLevelBonus($conn,$userid)+getROIBonus($conn,$userid)+getFundBonus($conn,$userid)+getRoyaltyBonus($conn,$userid));

return $total;
}

function getAvailableFund($conn,$userid)
{
$total=(getDepositMember($conn,$userid)+getDepositUPI($conn,$userid))-(getDeductMember($conn,$userid));

return $total;
}


function getDepositUPI($conn,$userid)
{
$sql="SELECT SUM(`amount`) AS total FROM `gm_deposit_upi` WHERE `userid`='".$userid."' AND `status`='C' ORDER BY `id`";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
$fetch=fetcharray($res);

if($fetch['total']>0)
{
$total=$fetch['total'];
}else{
$total=number_format(0,2);
}
}else{
$total=number_format(0,2);
}
return $total;
}


function getDepositMember($conn,$userid)
{
$sql="SELECT SUM(`amount`) AS total FROM `gm_deposit` WHERE `userid`='".$userid."' ORDER BY `id`";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
$fetch=fetcharray($res);

if($fetch['total']>0)
{
$total=$fetch['total'];
}else{
$total=number_format(0,2);
}
}else{
$total=number_format(0,2);
}
return $total;
}

function getTotalDeposit($conn)
{
$sql="SELECT SUM(`amount`) AS total FROM `gm_deposit` ORDER BY `id`";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
$fetch=fetcharray($res);

if($fetch['total']>0)
{
$total=$fetch['total'];
}else{
$total=number_format(0,2);
}
}else{
$total=number_format(0,2);
}
return $total;
}


function getDeductMember($conn,$userid)
{
$sql="SELECT SUM(`amount`) AS total FROM `gm_deduct` WHERE `userid`='".$userid."' ORDER BY `id`";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
$fetch=fetcharray($res);

if($fetch['total']>0)
{
$total=$fetch['total'];
}else{
$total=number_format(0,2);
}
}else{
$total=number_format(0,2);
}
return $total;
}


function getPendingTotalWithdrawal($conn,$column)
{
$sql="SELECT SUM(`".$column."`) AS total FROM `gm_withdrawal` WHERE`status`='P' ";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
$fetch=fetcharray($res);

if($fetch['total']>0)
{
$total=$fetch['total'];
}else{
$total=number_format(0,2);
}
}else{
$total=number_format(0,2);
}
return $total;
}

function getApprovedTotalWithdrawal($conn,$column)
{
$sql="SELECT SUM(`".$column."`) AS total FROM `gm_withdrawal` WHERE `status`='C'";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
$fetch=fetcharray($res);

if($fetch['total']>0)
{
$total=$fetch['total'];
}else{
$total=number_format(0,2);
}
}else{
$total=number_format(0,2);
}
return $total;
}


//---------------------------18/12/2019---------------------//
function getNoOfActiveSponsor($conn,$userid)
{
$sql="SELECT `id` FROM `gm_genealogy_one` WHERE `sponsor`='".$userid."'";
$res=mysqli_query($conn,$sql);
$num=numrows($res);
return $num;
}


//---------------------19/12/2019-----------------------//

function getActiveSponsorDate($conn,$sponsor,$fmdate,$todate)
{
$sql="SELECT * FROM `gm_member` WHERE `sponsor`='".$sponsor."' AND `paystatus`='A' AND `date` BETWEEN '".$fmdate."' AND '".$todate."'";
$res=query($conn,$sql);
$num=numrows($res);
return $num;
}

function getAchievedMember($conn,$userid,$nomember,$last,$time)
{
$noactive=getNoOfActiveSponsor($conn,$userid);
if($noactive>=$nomember)
{
if($nomember>0)
{
$next=($nomember-1);
}else{
$next=$nomember;
}

if($nomember>0)
{
$sql2="SELECT * FROM `gm_genealogy_one` WHERE `sponsor`='".$userid."' ORDER BY `id` LIMIT $next,1";
}else{
$sql2="SELECT * FROM `gm_genealogy_one` WHERE `userid`='".$userid."' ORDER BY `id` LIMIT $next,1";
}
$res2=mysqli_query($conn,$sql2);
$num2=numrows($res2);
if($num2>0)
{
$fetch2=fetcharray($res2);

if($last>$fetch2['id'])
{
$id=$last;
}else{
$id=$fetch2['id'];
}


if($id)
{
if($nomember>0)
{
if($time!='' && $id!='')
{
$sql1="SELECT * FROM `gm_genealogy_one` WHERE `id`>'".$id."' AND `datetime`>'".$time."'";
}else{
$sql1="SELECT * FROM `gm_genealogy_one` WHERE `id`>'".$id."'";
}
}else{
$sql1="SELECT * FROM `gm_genealogy_one` WHERE `id`>'".$id."'";
}
$res1=mysqli_query($conn,$sql1);
$num1=numrows($res1);

if($num1>0){$total=$num1;}else{$total=0;}

}else{
$total=0;
}
}else{
$total=0;
}
}else{
$total=0;
}

return $total;
}

function getLastLevelID($conn,$userid,$nomember,$show,$last)
{
$noactive=getNoOfActiveSponsor($conn,$userid);
if($noactive>=$nomember)
{
if($nomember>0)
{
$next=($nomember-1);
}else{
$next=$nomember;
}

if($nomember>0)
{
$sql2="SELECT * FROM `gm_genealogy_one` WHERE `sponsor`='".$userid."' ORDER BY `id` LIMIT $next,1";
}else{
$sql2="SELECT * FROM `gm_genealogy_one` WHERE `userid`='".$userid."' ORDER BY `id` LIMIT $next,1";
}
$res2=mysqli_query($conn,$sql2);
$num2=numrows($res2);
if($num2>0)
{
$fetch2=fetcharray($res2);

$neshow=($show-1);

if($last!='')
{
if($last>$fetch2['id'])
{
$check=$last;
}else{
$check=$fetch2['id'];
}

}else{

$check=$fetch2['id'];

}

if($show>0)
{
$neshow=($show-1);
}else{
$neshow=0;
}

if($check)
{
$sql1="SELECT * FROM `gm_genealogy_one` WHERE `id`>'".$check."' ORDER BY `id` LIMIT $neshow,1";
$res1=mysqli_query($conn,$sql1);
$num1=numrows($res1);
if($num1>0)
{
$fetch1=fetcharray($res1);

$total=$fetch1['id'];
}
}else{
$total=0;
}

}
}

return $total;
}


function getSingleLegBonus($conn,$userid,$level)
{
$sql="SELECT * FROM `gm_commission_roi` WHERE `userid`='".$userid."' AND `level`='".$level."'";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
$fetch=fetcharray($res);

if($fetch['bonus']>0){$total=$fetch['bonus'];}else{$total=0;}
}else{
$total=0;
}

return $total;
}


function getAvailableEpinMember($conn,$userid)
{
$sql="SELECT * FROM `gm_epin` WHERE `status`='A' AND `toid`='".$userid."'";
$res=query($conn,$sql);
$num=numrows($res);
return $num;
}

function getFromDateGenealogy($conn,$table,$userid)
{
$sql="SELECT * FROM `".$table."` WHERE `userid`='".$userid."' ORDER BY `id`";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
$fetch=fetcharray($res);

return $fetch['date'];
}
}

function getMemberSponsorByDate($conn,$userid,$fromdate,$todate)
{
$sql="SELECT `id` FROM `gm_member` WHERE `sponsor`='".$userid."' AND `paystatus`='A' AND `approved` BETWEEN '".$fromdate."' AND '".$todate."'";
$res=query($conn,$sql);
$num=numrows($res);
return $num;
}

//----------------------18/03/2020---------------------//
function getEpinByID($conn,$id,$field)
{
$sql="SELECT * FROM `gm_epin` WHERE `id`='".$id."'";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
$fetch=fetcharray($res);

return $fetch[$field];
}
}

function getActiveDownline($conn,$userid)
{
$sql="SELECT * FROM `gm_count_downline` WHERE `userid`='".$userid."' ORDER BY `id`";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
$fetch=fetcharray($res);
if($fetch['number']>0)
{
$total=$fetch['number'];
}else{
$total=0;
}
}else{
$total=0;
}
return $total;
}

function getTotalDownline($conn,$userid)
{
$sql="SELECT * FROM `gm_total_count_downline` WHERE `userid`='".$userid."' ORDER BY `id`";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
$fetch=fetcharray($res);
if($fetch['number']>0)
{
$total=$fetch['number'];
}else{
$total=0;
}
}else{
$total=0;
}
return $total;
}

function getUplineID($conn,$userid)
{
$sql="SELECT * FROM `gm_member` WHERE `userid`='".$userid."'";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
$fetch=fetcharray($res);
return $fetch['sponsor'];
}
}

function getSettingsLevel($conn,$level,$field)
{
$sql="SELECT * FROM `gm_settings_level` WHERE `level`='".$level."'";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
$fetch=fetcharray($res);
return $fetch[$field];
}
}


function getSettingsEpin($conn,$noepin)
{
$sql="SELECT * FROM `gm_settings_epin` WHERE `noepin`='".$noepin."'";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
$fetch=fetcharray($res);
return $fetch['freepin'];
}
}


function getSettingsSingleLeg($conn,$level,$field)
{
$sql="SELECT * FROM `gm_settings_singleleg` WHERE `level`='".$level."'";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
$fetch=fetcharray($res);
return $fetch[$field];
}
}

function getSettingsUpgrade($conn,$level,$field)
{
$sql="SELECT * FROM `gm_settings_withdraw_limit` WHERE `id`='".$level."'";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
$fetch=fetcharray($res);
return $fetch[$field];
}
}

function getMemberUpgrade($conn,$userid,$level)
{
$sql="SELECT * FROM `gm_member_retopup` WHERE `level`='".$level."' AND `userid`='".$userid."'";
$res=query($conn,$sql);
$num=numrows($res);
return $num;
}

function getUpgradeTime($conn,$userid,$level)
{
$sql="SELECT * FROM `gm_member_retopup` WHERE `level`='".$level."' AND `userid`='".$userid."'";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
$fetch=fetcharray($res);
return $fetch['datetime'];
}
}

function getRetopupUpgrade($conn,$userid)
{
$sql="SELECT SUM(`retopup`) AS total FROM `gm_member_retopup` WHERE `userid`='".$userid."' ORDER BY `id`";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
$fetch=fetcharray($res);

if($fetch['total']>0)
{
$total=$fetch['total'];
}else{
$total=number_format(0,2);
}
}else{
$total=number_format(0,2);
}
return $total;
}

function getReTopUpTransfer($conn,$userid)
{
$sql="SELECT SUM(`total`) AS total FROM `gm_transfer_retoup_others` WHERE `userid`='".$userid."' ORDER BY `id`";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
$fetch=fetcharray($res);

if($fetch['total']>0)
{
$total=$fetch['total'];
}else{
$total=number_format(0,2);
}
}else{
$total=number_format(0,2);
}
return $total;
}

function getReTopUpReceived($conn,$userid)
{
$sql="SELECT SUM(`total`) AS total FROM `gm_transfer_retoup_others` WHERE `toid`='".$userid."' ORDER BY `id`";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
$fetch=fetcharray($res);

if($fetch['total']>0)
{
$total=$fetch['total'];
}else{
$total=number_format(0,2);
}
}else{
$total=number_format(0,2);
}
return $total;
}

function getMemberReward($conn,$userid)
{
$sql="SELECT * FROM `gm_member_reward` WHERE `userid`='".$userid."' ORDER BY `id` DESC LIMIT 1";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
$fetch=fetcharray($res);
return $fetch['giftcard'];
}
}

function getSettingsFund($conn,$amount)
{
$sql="SELECT * FROM `gm_settings_fund` WHERE `amount`='".$amount."'";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
$fetch=fetcharray($res);
return $fetch['discount'];
}
}

function getSocialLink($conn,$field)
{
$sql="SELECT * FROM `gm_social` ORDER BY `id` LIMIT 1";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
$fetch=fetcharray($res);
return $fetch[$field];
}
}

//-----------------------------//
function getDirectActive($conn,$userid)
{
$sql="SELECT `id` FROM `gm_member` WHERE `sponsor`='".$userid."' AND `status`='A' AND `paystatus`='A'";
$res=query($conn,$sql);
$num=numrows($res);
return $num;
}

function getDirectInactive($conn,$userid)
{
$sql="SELECT `id` FROM `gm_member` WHERE `sponsor`='".$userid."' AND `status`='A' AND `paystatus`='I'";
$res=query($conn,$sql);
$num=numrows($res);
return $num;
}

//------------------------------------//
function getActiveDownlineNew($conn,$userid)
{
$sql="SELECT * FROM `gm_genealogy_one` WHERE `userid`='".$userid."' ORDER BY `id`";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
$fetch=fetcharray($res);

$sql1="SELECT * FROM `gm_genealogy_one` WHERE `id`>'".$fetch['id']."' ORDER BY `id`";
$res1=query($conn,$sql1);
$num1=numrows($res1);

}
return $num1;
}

function getActiveSponsorByDate($conn,$userid,$frdate,$todate)
{
$sql="SELECT `id` FROM `gm_member` WHERE `sponsor`='".$userid."' AND `status`='A' AND `paystatus`='A' AND `approved` BETWEEN '".$frdate."' AND '".$todate."' ORDER BY `id`";
$res=query($conn,$sql);
$num=numrows($res);
return $num;
}

function getSettingsRoyalty($conn,$id,$field)
{
$sql="SELECT * FROM `gm_settings_royalty` WHERE `id`='".$id."'";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
$fetch=fetcharray($res);
return $fetch[$field];
}
}

function getIMPSWithdrawal($conn,$userid)
{
$sql="SELECT SUM(`request`) AS total FROM `gm_withdrawal_imps` WHERE `userid`='".$userid."'";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
$fetch=fetcharray($res);
if($fetch['total']>0)
{
$total=$fetch['total'];
}else{
$total=0;
}
}else{
$total=0;
}
return $total;
}

function getTotalIMPSWithdrawal($conn)
{
$sql="SELECT SUM(`request`) AS total FROM `gm_withdrawal_imps` ORDER BY `id`";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
$fetch=fetcharray($res);
if($fetch['total']>0)
{
$total=$fetch['total'];
}else{
$total=0;
}
}else{
$total=0;
}
return $total;
}

function getNoOfActiveSponsorNew($conn,$sponsor)
{
$sql="SELECT `id` FROM `gm_member` WHERE `sponsor`='".$sponsor."' AND `paystatus`='A'";
$res=query($conn,$sql);
$num=numrows($res);
return $num;
}

function getSettingsOnOff($conn,$field)
{
$sql="SELECT * FROM `gm_settings_onoff` ORDER BY `id` DESC LIMIT 1";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
$fetch=fetcharray($res);
return $fetch[$field];
}
}

function getState($conn,$id,$field)
{
$sql="SELECT * FROM `gm_state` WHERE `id`='".$id."'";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
$fetch=fetcharray($res);
return $fetch[$field];
}
}

function getEpinID($conn,$id,$field)
{
$sql="SELECT * FROM `gm_epin` WHERE `id`='".$id."'";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
$fetch=fetcharray($res);
return $fetch[$field];
}
}

function getMemberEpin($conn,$userid)
{
$sql="SELECT SUM(`total`) AS total FROM `gm_member_epin` WHERE `userid`='".$userid."' ORDER BY `id`";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
$fetch=fetcharray($res);
if($fetch['total']>0)
{
$total=$fetch['total'];
}else{
$total=0;
}
}else{
$total=0;
}
return $total;
}


function getSettingsEpinCharge($conn)
{
$sql="SELECT * FROM `gm_settings_epin` ORDER BY `id` DESC LIMIT 1";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
$fetch=fetcharray($res);
return $fetch['charge'];
}
}
?>