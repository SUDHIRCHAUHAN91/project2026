<?php
$userid=getMember($conn,$_SESSION['mid'],'userid');

$sql="SELECT * FROM `gm_settings_singleleg` ORDER BY `id`";
$res=query($conn,$sql);
$num=numrows($res);
$i=1;
if($num>0)
{
while($fetch=fetcharray($res))
{
$lsp1=getSettingsSingleLeg($conn,'Level 1','nosponsor');
$lsp2=getSettingsSingleLeg($conn,'Level 2','nosponsor');
$lsp3=getSettingsSingleLeg($conn,'Level 3','nosponsor');
$lsp4=getSettingsSingleLeg($conn,'Level 4','nosponsor');
$lsp5=getSettingsSingleLeg($conn,'Level 5','nosponsor');
$lsp6=getSettingsSingleLeg($conn,'Level 6','nosponsor');
$lsp7=getSettingsSingleLeg($conn,'Level 7','nosponsor');
$lsp8=getSettingsSingleLeg($conn,'Level 8','nosponsor');
$lsp9=getSettingsSingleLeg($conn,'Level 9','nosponsor');
$lsp10=getSettingsSingleLeg($conn,'Level 10','nosponsor');
$lsp11=getSettingsSingleLeg($conn,'Level 11','nosponsor');
$lsp12=getSettingsSingleLeg($conn,'Level 12','nosponsor');
$lsp13=getSettingsSingleLeg($conn,'Level 13','nosponsor');
$lsp14=getSettingsSingleLeg($conn,'Level 14','nosponsor');
$lsp15=getSettingsSingleLeg($conn,'Level 15','nosponsor');

$tot2=($lsp1+$lsp2);
$tot3=($lsp1+$lsp2+$lsp3);
$tot4=($lsp1+$lsp2+$lsp3+$lsp4);
$tot5=($lsp1+$lsp2+$lsp3+$lsp4+$lsp5);
$tot6=($lsp1+$lsp2+$lsp3+$lsp4+$lsp5+$lsp6);
$tot7=($lsp1+$lsp2+$lsp3+$lsp4+$lsp5+$lsp6+$lsp7);
$tot8=($lsp1+$lsp2+$lsp3+$lsp4+$lsp5+$lsp6+$lsp7+$lsp8);
$tot9=($lsp1+$lsp2+$lsp3+$lsp4+$lsp5+$lsp6+$lsp7+$lsp8+$lsp9);
$tot10=($lsp1+$lsp2+$lsp3+$lsp4+$lsp5+$lsp6+$lsp7+$lsp8+$lsp9+$lsp10);
$tot11=($lsp1+$lsp2+$lsp3+$lsp4+$lsp5+$lsp6+$lsp7+$lsp8+$lsp9+$lsp10+$lsp11);
$tot12=($lsp1+$lsp2+$lsp3+$lsp4+$lsp5+$lsp6+$lsp7+$lsp8+$lsp9+$lsp10+$lsp11+$lsp12);
$tot13=($lsp1+$lsp2+$lsp3+$lsp4+$lsp5+$lsp6+$lsp7+$lsp8+$lsp9+$lsp10+$lsp11+$lsp12+$lsp13);
$tot14=($lsp1+$lsp2+$lsp3+$lsp4+$lsp5+$lsp6+$lsp7+$lsp8+$lsp9+$lsp10+$lsp11+$lsp12+$lsp13+$lsp14);
$tot15=($lsp1+$lsp2+$lsp3+$lsp4+$lsp5+$lsp6+$lsp7+$lsp8+$lsp9+$lsp10+$lsp11+$lsp12+$lsp13+$lsp14+$lsp15);
//---------------Level 1------------------//
if($fetch['level']=='Level 1')
{
$achieved1=getAchievedMember($conn,$userid,$lsp1,$last,$time);
if($achieved1>$fetch['nomember']){$show1=$fetch['nomember'];}else{$show1=$achieved1;}

if($achieved1>=$fetch['nomember'])
{
$sqlc="SELECT * FROM `gm_member_singleleg` WHERE `userid`='".$userid."' AND `level`='Level 1'";
$resc=query($conn,$sqlc);
$numc=numrows($resc);
if($numc<1)
{
$sqll1="INSERT INTO `gm_member_singleleg` (`userid`,`level`,`team`,`nodirect`,`totol`,`bonus`,`noday`,`date`) VALUES('".$userid."','Level 1','".$fetch['nomember']."','".$fetch['nosponsor']."','".$fetch['income']."','".$fetch['roibonus']."','".$fetch['noday']."','".date('Y-m-d')."')";
$resl1=query($conn,$sqll1);

//--------------------ROI-----------------------//
$date=strtotime(date("Y-m-d"));
$stdate=date('Y-m-d',strtotime('+1 days',$date));
$nodays=$fetch['noday'];

if($nodays>0)
{
for($i=0;$i<$nodays;$i++)
{
$stdate1=date('Y-m-d',strtotime('+'.$i.' days',strtotime($stdate)));
$day=date('l',strtotime($stdate1));

$sql7="INSERT INTO `gm_commission_roi` (`userid`,`level`,`bonus`,`status`,`date`) VALUES('".$userid."','Level 1','".$fetch['roibonus']."','H','".$stdate1."')";
$res7=query($conn,$sql7);
}
}else{
$sql7="INSERT INTO `gm_commission_roi` (`userid`,`level`,`bonus`,`status`,`date`) VALUES('".$userid."','Level 1','".$fetch['income']."','R','".date('Y-m-d')."')";
$res7=query($conn,$sql7);
}
//-----------------------------------------//

}
}
}
//---------------Level 2------------------//
if($fetch['level']=='Level 2')
{
$last1=getLastLevelID($conn,$userid,$lsp1,$show1,$last);
if($last1)
{
if($show1>0)
{
$achieved2=getAchievedMember($conn,$userid,$tot2,$last1,$time);
if($achieved2>$fetch['nomember']){$show2=$fetch['nomember'];}else{$show2=$achieved2;}
}else{
$show2=0;
}
}else{
$show2=0;
}

if($achieved2>=$fetch['nomember'])
{
$sqlc="SELECT * FROM `gm_member_singleleg` WHERE `userid`='".$userid."' AND `level`='Level 2'";
$resc=query($conn,$sqlc);
$numc=numrows($resc);
if($numc<1)
{
$sqll1="INSERT INTO `gm_member_singleleg` (`userid`,`level`,`team`,`nodirect`,`totol`,`bonus`,`noday`,`date`) VALUES('".$userid."','Level 2','".$fetch['nomember']."','".$fetch['nosponsor']."','".$fetch['income']."','".$fetch['roibonus']."','".$fetch['noday']."','".date('Y-m-d')."')";
$resl1=query($conn,$sqll1);

//--------------------ROI-----------------------//
$date=strtotime(date("Y-m-d"));
$stdate=date('Y-m-d',strtotime('+1 days',$date));
$nodays=$fetch['noday'];

if($nodays>0)
{
for($i=0;$i<$nodays;$i++)
{
$stdate1=date('Y-m-d',strtotime('+'.$i.' days',strtotime($stdate)));
$day=date('l',strtotime($stdate1));

$sql7="INSERT INTO `gm_commission_roi` (`userid`,`level`,`bonus`,`status`,`date`) VALUES('".$userid."','Level 2','".$fetch['roibonus']."','H','".$stdate1."')";
$res7=query($conn,$sql7);
}
}else{
$sql7="INSERT INTO `gm_commission_roi` (`userid`,`level`,`bonus`,`status`,`date`) VALUES('".$userid."','Level 2','".$fetch['income']."','R','".date('Y-m-d')."')";
$res7=query($conn,$sql7);
}
//-----------------------------------------//

}
}
}

//---------------Level 3------------------//
if($fetch['level']=='Level 3')
{
$last2=getLastLevelID($conn,$userid,$tot2,$show2,$last1);
if($last2)
{
if($show2>0)
{
$achieved3=getAchievedMember($conn,$userid,$tot3,$last2,$time);
if($achieved3>$fetch['nomember']){$show3=$fetch['nomember'];}else{$show3=$achieved3;}
}else{
$show3=0;
}
}else{
$show3=0;
}

if($achieved3>=$fetch['nomember'])
{
$sqlc="SELECT * FROM `gm_member_singleleg` WHERE `userid`='".$userid."' AND `level`='Level 3'";
$resc=query($conn,$sqlc);
$numc=numrows($resc);
if($numc<1)
{
$sqll1="INSERT INTO `gm_member_singleleg` (`userid`,`level`,`team`,`nodirect`,`totol`,`bonus`,`noday`,`date`) VALUES('".$userid."','Level 3','".$fetch['nomember']."','".$fetch['nosponsor']."','".$fetch['income']."','".$fetch['roibonus']."','".$fetch['noday']."','".date('Y-m-d')."')";
$resl1=query($conn,$sqll1);

//--------------------ROI-----------------------//
$date=strtotime(date("Y-m-d"));
$stdate=date('Y-m-d',strtotime('+1 days',$date));
$nodays=$fetch['noday'];

if($nodays>0)
{
for($i=0;$i<$nodays;$i++)
{
$stdate1=date('Y-m-d',strtotime('+'.$i.' days',strtotime($stdate)));
$day=date('l',strtotime($stdate1));

$sql7="INSERT INTO `gm_commission_roi` (`userid`,`level`,`bonus`,`status`,`date`) VALUES('".$userid."','Level 3','".$fetch['roibonus']."','H','".$stdate1."')";
$res7=query($conn,$sql7);
}
}else{
$sql7="INSERT INTO `gm_commission_roi` (`userid`,`level`,`bonus`,`status`,`date`) VALUES('".$userid."','Level 3','".$fetch['income']."','R','".date('Y-m-d')."')";
$res7=query($conn,$sql7);
}
//-----------------------------------------//
}
}
}
//---------------Level 4------------------//
if($fetch['level']=='Level 4')
{
$last3=getLastLevelID($conn,$userid,$tot3,$show3,$last2);
if($last3)
{
if($show3>0)
{
$achieved4=getAchievedMember($conn,$userid,$tot4,$last3,$time);
if($achieved4>$fetch['nomember']){$show4=$fetch['nomember'];}else{$show4=$achieved4;}
}else{
$show4=0;
}
}else{
$show4=0;
}

if($achieved4>=$fetch['nomember'])
{
$sqlc="SELECT * FROM `gm_member_singleleg` WHERE `userid`='".$userid."' AND `level`='Level 4'";
$resc=query($conn,$sqlc);
$numc=numrows($resc);
if($numc<1)
{
$sqll1="INSERT INTO `gm_member_singleleg` (`userid`,`level`,`team`,`nodirect`,`totol`,`bonus`,`noday`,`date`) VALUES('".$userid."','Level 4','".$fetch['nomember']."','".$fetch['nosponsor']."','".$fetch['income']."','".$fetch['roibonus']."','".$fetch['noday']."','".date('Y-m-d')."')";
$resl1=query($conn,$sqll1);

//--------------------ROI-----------------------//
$date=strtotime(date("Y-m-d"));
$stdate=date('Y-m-d',strtotime('+1 days',$date));
$nodays=$fetch['noday'];

if($nodays>0)
{
for($i=0;$i<$nodays;$i++)
{
$stdate1=date('Y-m-d',strtotime('+'.$i.' days',strtotime($stdate)));
$day=date('l',strtotime($stdate1));

$sql7="INSERT INTO `gm_commission_roi` (`userid`,`level`,`bonus`,`status`,`date`) VALUES('".$userid."','Level 4','".$fetch['roibonus']."','H','".$stdate1."')";
$res7=query($conn,$sql7);
}
}else{
$sql7="INSERT INTO `gm_commission_roi` (`userid`,`level`,`bonus`,`status`,`date`) VALUES('".$userid."','Level 4','".$fetch['income']."','R','".date('Y-m-d')."')";
$res7=query($conn,$sql7);
}
//-----------------------------------------//
}
}
}
//---------------Level 5------------------//
if($fetch['level']=='Level 5')
{
$last4=getLastLevelID($conn,$userid,$tot4,$show4,$last3);
if($last4)
{
if($show4>0)
{
$achieved5=getAchievedMember($conn,$userid,$tot5,$last4,$time);
if($achieved5>$fetch['nomember']){$show5=$fetch['nomember'];}else{$show5=$achieved5;}
}else{
$show5=0;
}
}else{
$show5=0;
}

if($achieved5>=$fetch['nomember'])
{
$sqlc="SELECT * FROM `gm_member_singleleg` WHERE `userid`='".$userid."' AND `level`='Level 5'";
$resc=query($conn,$sqlc);
$numc=numrows($resc);
if($numc<1)
{
$sqll1="INSERT INTO `gm_member_singleleg` (`userid`,`level`,`team`,`nodirect`,`totol`,`bonus`,`noday`,`date`) VALUES('".$userid."','Level 5','".$fetch['nomember']."','".$fetch['nosponsor']."','".$fetch['income']."','".$fetch['roibonus']."','".$fetch['noday']."','".date('Y-m-d')."')";
$resl1=query($conn,$sqll1);

//--------------------ROI-----------------------//
$date=strtotime(date("Y-m-d"));
$stdate=date('Y-m-d',strtotime('+1 days',$date));
$nodays=$fetch['noday'];

if($nodays>0)
{
for($i=0;$i<$nodays;$i++)
{
$stdate1=date('Y-m-d',strtotime('+'.$i.' days',strtotime($stdate)));
$day=date('l',strtotime($stdate1));

$sql7="INSERT INTO `gm_commission_roi` (`userid`,`level`,`bonus`,`status`,`date`) VALUES('".$userid."','Level 5','".$fetch['roibonus']."','H','".$stdate1."')";
$res7=query($conn,$sql7);
}
}else{
$sql7="INSERT INTO `gm_commission_roi` (`userid`,`level`,`bonus`,`status`,`date`) VALUES('".$userid."','Level 5','".$fetch['income']."','R','".date('Y-m-d')."')";
$res7=query($conn,$sql7);
}
//-----------------------------------------//
}
}
}

//---------------Level 6------------------//
if($fetch['level']=='Level 6')
{

//-------------------------------//
$last5=getLastLevelID($conn,$userid,$tot5,$show5,$last4);
if($last5)
{
if($show5>0)
{
$achieved6=getAchievedMember($conn,$userid,$tot6,$last5,$time6);
if($achieved6>$fetch['nomember']){$show6=$fetch['nomember'];}else{$show6=$achieved6;}
}else{
$show6=0;
}
}else{
$show6=0;
}

if($achieved6>=$fetch['nomember'])
{
$sqlc="SELECT * FROM `gm_member_singleleg` WHERE `userid`='".$userid."' AND `level`='Level 6'";
$resc=query($conn,$sqlc);
$numc=numrows($resc);
if($numc<1)
{
$sqll1="INSERT INTO `gm_member_singleleg` (`userid`,`level`,`team`,`nodirect`,`totol`,`bonus`,`noday`,`date`) VALUES('".$userid."','Level 6','".$fetch['nomember']."','".$fetch['nosponsor']."','".$fetch['income']."','".$fetch['roibonus']."','".$fetch['noday']."','".date('Y-m-d')."')";
$resl1=query($conn,$sqll1);
}

$nolev6=getMemberUpgrade($conn,$userid,'Level 6');
if($nolev6>0)
{
$sqlc6="SELECT * FROM `gm_commission_roi` WHERE `userid`='".$userid."' AND `level`='Level 6'";
$resc6=query($conn,$sqlc6);
$numc6=numrows($resc6);
if($numc6<1)
{
//--------------------ROI-----------------------//
$date=strtotime(date("Y-m-d"));
$stdate=date('Y-m-d',strtotime('+1 days',$date));
$nodays=$fetch['noday'];

if($nodays>0)
{
for($i=0;$i<$nodays;$i++)
{
$stdate1=date('Y-m-d',strtotime('+'.$i.' days',strtotime($stdate)));
$day=date('l',strtotime($stdate1));

$sql7="INSERT INTO `gm_commission_roi` (`userid`,`level`,`bonus`,`status`,`date`) VALUES('".$userid."','Level 6','".$fetch['roibonus']."','H','".$stdate1."')";
$res7=query($conn,$sql7);
}
}else{
$sql7="INSERT INTO `gm_commission_roi` (`userid`,`level`,`bonus`,`status`,`date`) VALUES('".$userid."','Level 6','".$fetch['income']."','R','".date('Y-m-d')."')";
$res7=query($conn,$sql7);
}
//-----------------------------------------//
}
}
}
//-------------------------------//


}
//---------------Level 7------------------//
if($fetch['level']=='Level 7')
{

//-------------------------------//
$last6=getLastLevelID($conn,$userid,$tot6,$show6,$last5);
if($last6)
{
if($show6>0)
{
$achieved7=getAchievedMember($conn,$userid,$tot7,$last6,$time7);
if($achieved7>$fetch['nomember']){$show7=$fetch['nomember'];}else{$show7=$achieved7;}
}else{
$show7=0;
}
}else{
$show7=0;
}

if($achieved7>=$fetch['nomember'])
{
$sqlc="SELECT * FROM `gm_member_singleleg` WHERE `userid`='".$userid."' AND `level`='Level 7'";
$resc=query($conn,$sqlc);
$numc=numrows($resc);
if($numc<1)
{
$sqll1="INSERT INTO `gm_member_singleleg` (`userid`,`level`,`team`,`nodirect`,`totol`,`bonus`,`noday`,`date`) VALUES('".$userid."','Level 7','".$fetch['nomember']."','".$fetch['nosponsor']."','".$fetch['income']."','".$fetch['roibonus']."','".$fetch['noday']."','".date('Y-m-d')."')";
$resl1=query($conn,$sqll1);
}

$nolev7=getMemberUpgrade($conn,$userid,'Level 7');
if($nolev7>0)
{
$sqlc7="SELECT * FROM `gm_commission_roi` WHERE `userid`='".$userid."' AND `level`='Level 7'";
$resc7=query($conn,$sqlc7);
$numc7=numrows($resc7);
if($numc7<1)
{
//--------------------ROI-----------------------//
$date=strtotime(date("Y-m-d"));
$stdate=date('Y-m-d',strtotime('+1 days',$date));
$nodays=$fetch['noday'];

if($nodays>0)
{
for($i=0;$i<$nodays;$i++)
{
$stdate1=date('Y-m-d',strtotime('+'.$i.' days',strtotime($stdate)));
$day=date('l',strtotime($stdate1));

$sql7="INSERT INTO `gm_commission_roi` (`userid`,`level`,`bonus`,`status`,`date`) VALUES('".$userid."','Level 7','".$fetch['roibonus']."','H','".$stdate1."')";
$res7=query($conn,$sql7);
}
}else{
$sql7="INSERT INTO `gm_commission_roi` (`userid`,`level`,`bonus`,`status`,`date`) VALUES('".$userid."','Level 7','".$fetch['income']."','R','".date('Y-m-d')."')";
$res7=query($conn,$sql7);
}
//-----------------------------------------//
}
}
}
//-------------------------------//

}
//---------------Level 8------------------//
if($fetch['level']=='Level 8')
{

//-------------------------------//
$last7=getLastLevelID($conn,$userid,$tot7,$show7,$last6);
if($last7)
{
if($show7>0)
{
$achieved8=getAchievedMember($conn,$userid,$tot8,$last7,$time8);
if($achieved8>$fetch['nomember']){$show8=$fetch['nomember'];}else{$show8=$achieved8;}
}else{
$show8=0;
}
}else{
$show8=0;
}
if($achieved8>=$fetch['nomember'])
{
$sqlc="SELECT * FROM `gm_member_singleleg` WHERE `userid`='".$userid."' AND `level`='Level 8'";
$resc=query($conn,$sqlc);
$numc=numrows($resc);
if($numc<1)
{
$sqll1="INSERT INTO `gm_member_singleleg` (`userid`,`level`,`team`,`nodirect`,`totol`,`bonus`,`noday`,`date`) VALUES('".$userid."','Level 8','".$fetch['nomember']."','".$fetch['nosponsor']."','".$fetch['income']."','".$fetch['roibonus']."','".$fetch['noday']."','".date('Y-m-d')."')";
$resl1=query($conn,$sqll1);
}

$nolev8=getMemberUpgrade($conn,$userid,'Level 8');
if($nolev8>0)
{
$sqlc8="SELECT * FROM `gm_commission_roi` WHERE `userid`='".$userid."' AND `level`='Level 8'";
$resc8=query($conn,$sqlc8);
$numc8=numrows($resc8);
if($numc8<1)
{
//--------------------ROI-----------------------//
$date=strtotime(date("Y-m-d"));
$stdate=date('Y-m-d',strtotime('+1 days',$date));
$nodays=$fetch['noday'];

if($nodays>0)
{
for($i=0;$i<$nodays;$i++)
{
$stdate1=date('Y-m-d',strtotime('+'.$i.' days',strtotime($stdate)));
$day=date('l',strtotime($stdate1));

$sql7="INSERT INTO `gm_commission_roi` (`userid`,`level`,`bonus`,`status`,`date`) VALUES('".$userid."','Level 8','".$fetch['roibonus']."','H','".$stdate1."')";
$res7=query($conn,$sql7);
}
}else{
$sql7="INSERT INTO `gm_commission_roi` (`userid`,`level`,`bonus`,`status`,`date`) VALUES('".$userid."','Level 8','".$fetch['income']."','R','".date('Y-m-d')."')";
$res7=query($conn,$sql7);
}
//-----------------------------------------//
}
}
}
//-------------------------------//

}

//---------------Level 9------------------//
if($fetch['level']=='Level 9')
{

//-------------------------------//
$last8=getLastLevelID($conn,$userid,$tot8,$show8,$last7);
if($last8)
{
if($show8>0)
{
$achieved9=getAchievedMember($conn,$userid,$tot9,$last8,$time9);
if($achieved9>$fetch['nomember']){$show9=$fetch['nomember'];}else{$show9=$achieved9;}
}else{
$show9=0;
}
}else{
$show9=0;
}

if($achieved9>=$fetch['nomember'])
{
$sqlc="SELECT * FROM `gm_member_singleleg` WHERE `userid`='".$userid."' AND `level`='Level 9'";
$resc=query($conn,$sqlc);
$numc=numrows($resc);
if($numc<1)
{
$sqll1="INSERT INTO `gm_member_singleleg` (`userid`,`level`,`team`,`nodirect`,`totol`,`bonus`,`noday`,`date`) VALUES('".$userid."','Level 9','".$fetch['nomember']."','".$fetch['nosponsor']."','".$fetch['income']."','".$fetch['roibonus']."','".$fetch['noday']."','".date('Y-m-d')."')";
$resl1=query($conn,$sqll1);
}

$nolev9=getMemberUpgrade($conn,$userid,'Level 9');
if($nolev9>0)
{
$sqlc9="SELECT * FROM `gm_commission_roi` WHERE `userid`='".$userid."' AND `level`='Level 9'";
$resc9=query($conn,$sqlc9);
$numc9=numrows($resc9);
if($numc9<1)
{
//--------------------ROI-----------------------//
$date=strtotime(date("Y-m-d"));
$stdate=date('Y-m-d',strtotime('+1 days',$date));
$nodays=$fetch['noday'];

if($nodays>0)
{
for($i=0;$i<$nodays;$i++)
{
$stdate1=date('Y-m-d',strtotime('+'.$i.' days',strtotime($stdate)));
$day=date('l',strtotime($stdate1));

$sql7="INSERT INTO `gm_commission_roi` (`userid`,`level`,`bonus`,`status`,`date`) VALUES('".$userid."','Level 9','".$fetch['roibonus']."','H','".$stdate1."')";
$res7=query($conn,$sql7);
}
}else{
$sql7="INSERT INTO `gm_commission_roi` (`userid`,`level`,`bonus`,`status`,`date`) VALUES('".$userid."','Level 9','".$fetch['income']."','R','".date('Y-m-d')."')";
$res7=query($conn,$sql7);
}
//-----------------------------------------//
}
}
}
//-------------------------------//
}

//---------------Level 10------------------//
if($fetch['level']=='Level 10')
{
//-------------------------------//
$last9=getLastLevelID($conn,$userid,$tot9,$show9,$last8);
if($last9)
{
if($show9>0)
{
$achieved10=getAchievedMember($conn,$userid,$tot10,$last9,$time10);
if($achieved10>$fetch['nomember']){$show10=$fetch['nomember'];}else{$show10=$achieved10;}
}else{
$show10=0;
}
}else{
$show10=0;
}

if($achieved10>=$fetch['nomember'])
{
$sqlc="SELECT * FROM `gm_member_singleleg` WHERE `userid`='".$userid."' AND `level`='Level 10'";
$resc=query($conn,$sqlc);
$numc=numrows($resc);
if($numc<1)
{
$sqll1="INSERT INTO `gm_member_singleleg` (`userid`,`level`,`team`,`nodirect`,`totol`,`bonus`,`noday`,`date`) VALUES('".$userid."','Level 10','".$fetch['nomember']."','".$fetch['nosponsor']."','".$fetch['income']."','".$fetch['roibonus']."','".$fetch['noday']."','".date('Y-m-d')."')";
$resl1=query($conn,$sqll1);
}

$nolev10=getMemberUpgrade($conn,$userid,'Level 10');
if($nolev10>0)
{
$sqlc10="SELECT * FROM `gm_commission_roi` WHERE `userid`='".$userid."' AND `level`='Level 10'";
$resc10=query($conn,$sqlc10);
$numc10=numrows($resc10);
if($numc10<1)
{
//--------------------ROI-----------------------//
$date=strtotime(date("Y-m-d"));
$stdate=date('Y-m-d',strtotime('+1 days',$date));
$nodays=$fetch['noday'];

if($nodays>0)
{
for($i=0;$i<$nodays;$i++)
{
$stdate1=date('Y-m-d',strtotime('+'.$i.' days',strtotime($stdate)));
$day=date('l',strtotime($stdate1));

$sql7="INSERT INTO `gm_commission_roi` (`userid`,`level`,`bonus`,`status`,`date`) VALUES('".$userid."','Level 10','".$fetch['roibonus']."','H','".$stdate1."')";
$res7=query($conn,$sql7);
}
}else{
$sql7="INSERT INTO `gm_commission_roi` (`userid`,`level`,`bonus`,`status`,`date`) VALUES('".$userid."','Level 10','".$fetch['income']."','R','".date('Y-m-d')."')";
$res7=query($conn,$sql7);
}
//-----------------------------------------//
}
}
}
//-------------------------------//
}
//---------------End Level 10-------------------//


//---------------Level 11------------------//
if($fetch['level']=='Level 11')
{
//-------------------------------//
$last10=getLastLevelID($conn,$userid,$tot10,$show10,$last9);
if($last10)
{
if($show10>0)
{
$achieved11=getAchievedMember($conn,$userid,$tot11,$last10,$time11);
if($achieved11>$fetch['nomember']){$show11=$fetch['nomember'];}else{$show11=$achieved11;}
}else{
$show11=0;
}
}else{
$show11=0;
}

if($achieved11>=$fetch['nomember'])
{
$sqlc="SELECT * FROM `gm_member_singleleg` WHERE `userid`='".$userid."' AND `level`='Level 11'";
$resc=query($conn,$sqlc);
$numc=numrows($resc);
if($numc<1)
{
$sqll2="INSERT INTO `gm_member_singleleg` (`userid`,`level`,`team`,`nodirect`,`totol`,`bonus`,`noday`,`date`) VALUES('".$userid."','Level 11','".$fetch['nomember']."','".$fetch['nosponsor']."','".$fetch['income']."','".$fetch['roibonus']."','".$fetch['noday']."','".date('Y-m-d')."')";
$resl2=query($conn,$sqll2);
}

$nolev11=getMemberUpgrade($conn,$userid,'Level 11');
if($nolev11>0)
{
$sqlc11="SELECT * FROM `gm_commission_roi` WHERE `userid`='".$userid."' AND `level`='Level 11'";
$resc11=query($conn,$sqlc11);
$numc11=numrows($resc11);
if($numc11<1)
{
//--------------------ROI-----------------------//
$date=strtotime(date("Y-m-d"));
$stdate=date('Y-m-d',strtotime('+1 days',$date));
$nodays=$fetch['noday'];

if($nodays>0)
{
for($i=0;$i<$nodays;$i++)
{
$stdate1=date('Y-m-d',strtotime('+'.$i.' days',strtotime($stdate)));
$day=date('l',strtotime($stdate1));

$sql7="INSERT INTO `gm_commission_roi` (`userid`,`level`,`bonus`,`status`,`date`) VALUES('".$userid."','Level 11','".$fetch['roibonus']."','H','".$stdate1."')";
$res7=query($conn,$sql7);
}
}else{
$sql7="INSERT INTO `gm_commission_roi` (`userid`,`level`,`bonus`,`status`,`date`) VALUES('".$userid."','Level 11','".$fetch['income']."','R','".date('Y-m-d')."')";
$res7=query($conn,$sql7);
}
//-----------------------------------------//
}
}
}
//-------------------------------//
}
//---------------End Level 11-------------------//

//---------------Level 12------------------//
if($fetch['level']=='Level 12')
{
//-------------------------------//
$last11=getLastLevelID($conn,$userid,$tot11,$show11,$last10);
if($last11)
{
if($show11>0)
{
$achieved12=getAchievedMember($conn,$userid,$tot12,$last11,$time12);
if($achieved12>$fetch['nomember']){$show12=$fetch['nomember'];}else{$show12=$achieved12;}
}else{
$show12=0;
}
}else{
$show12=0;
}

if($achieved12>=$fetch['nomember'])
{
$sqlc="SELECT * FROM `gm_member_singleleg` WHERE `userid`='".$userid."' AND `level`='Level 12'";
$resc=query($conn,$sqlc);
$numc=numrows($resc);
if($numc<1)
{
$sqll3="INSERT INTO `gm_member_singleleg` (`userid`,`level`,`team`,`nodirect`,`totol`,`bonus`,`noday`,`date`) VALUES('".$userid."','Level 12','".$fetch['nomember']."','".$fetch['nosponsor']."','".$fetch['income']."','".$fetch['roibonus']."','".$fetch['noday']."','".date('Y-m-d')."')";
$resl3=query($conn,$sqll3);
}

$nolev12=getMemberUpgrade($conn,$userid,'Level 12');
if($nolev12>0)
{
$sqlc12="SELECT * FROM `gm_commission_roi` WHERE `userid`='".$userid."' AND `level`='Level 12'";
$resc12=query($conn,$sqlc12);
$numc12=numrows($resc12);
if($numc12<1)
{
//--------------------ROI-----------------------//
$date=strtotime(date("Y-m-d"));
$stdate=date('Y-m-d',strtotime('+1 days',$date));
$nodays=$fetch['noday'];

if($nodays>0)
{
for($i=0;$i<$nodays;$i++)
{
$stdate1=date('Y-m-d',strtotime('+'.$i.' days',strtotime($stdate)));
$day=date('l',strtotime($stdate1));

$sql7="INSERT INTO `gm_commission_roi` (`userid`,`level`,`bonus`,`status`,`date`) VALUES('".$userid."','Level 12','".$fetch['roibonus']."','H','".$stdate1."')";
$res7=query($conn,$sql7);
}
}else{
$sql7="INSERT INTO `gm_commission_roi` (`userid`,`level`,`bonus`,`status`,`date`) VALUES('".$userid."','Level 12','".$fetch['income']."','R','".date('Y-m-d')."')";
$res7=query($conn,$sql7);
}
//-----------------------------------------//
}
}
}
//-------------------------------//
}
//---------------End Level 12-------------------//


//---------------Level 13------------------//
if($fetch['level']=='Level 13')
{
//-------------------------------//
$last12=getLastLevelID($conn,$userid,$tot12,$show12,$last11);
if($last12)
{
if($show12>0)
{
$achieved13=getAchievedMember($conn,$userid,$tot13,$last12,$time13);
if($achieved13>$fetch['nomember']){$show13=$fetch['nomember'];}else{$show13=$achieved13;}
}else{
$show13=0;
}
}else{
$show13=0;
}

if($achieved13>=$fetch['nomember'])
{
$sqlc="SELECT * FROM `gm_member_singleleg` WHERE `userid`='".$userid."' AND `level`='Level 13'";
$resc=query($conn,$sqlc);
$numc=numrows($resc);
if($numc<1)
{
$sqll4="INSERT INTO `gm_member_singleleg` (`userid`,`level`,`team`,`nodirect`,`totol`,`bonus`,`noday`,`date`) VALUES('".$userid."','Level 13','".$fetch['nomember']."','".$fetch['nosponsor']."','".$fetch['income']."','".$fetch['roibonus']."','".$fetch['noday']."','".date('Y-m-d')."')";
$resl4=query($conn,$sqll4);
}

$nolev13=getMemberUpgrade($conn,$userid,'Level 13');
if($nolev13>0)
{
$sqlc13="SELECT * FROM `gm_commission_roi` WHERE `userid`='".$userid."' AND `level`='Level 13'";
$resc13=query($conn,$sqlc13);
$numc13=numrows($resc13);
if($numc13<1)
{
//--------------------ROI-----------------------//
$date=strtotime(date("Y-m-d"));
$stdate=date('Y-m-d',strtotime('+1 days',$date));
$nodays=$fetch['noday'];

if($nodays>0)
{
for($i=0;$i<$nodays;$i++)
{
$stdate1=date('Y-m-d',strtotime('+'.$i.' days',strtotime($stdate)));
$day=date('l',strtotime($stdate1));

$sql7="INSERT INTO `gm_commission_roi` (`userid`,`level`,`bonus`,`status`,`date`) VALUES('".$userid."','Level 13','".$fetch['roibonus']."','H','".$stdate1."')";
$res7=query($conn,$sql7);
}
}else{
$sql7="INSERT INTO `gm_commission_roi` (`userid`,`level`,`bonus`,`status`,`date`) VALUES('".$userid."','Level 13','".$fetch['income']."','R','".date('Y-m-d')."')";
$res7=query($conn,$sql7);
}
//-----------------------------------------//
}
}
}
//-------------------------------//
}
//---------------End Level 13-------------------//

//---------------Level 14------------------//
if($fetch['level']=='Level 14')
{
//-------------------------------//
$last13=getLastLevelID($conn,$userid,$tot13,$show13,$last12);
if($last13)
{
if($show13>0)
{
$achieved14=getAchievedMember($conn,$userid,$tot14,$last13,$time14);
if($achieved14>$fetch['nomember']){$show14=$fetch['nomember'];}else{$show14=$achieved14;}
}else{
$show14=0;
}
}else{
$show14=0;
}

if($achieved14>=$fetch['nomember'])
{
$sqlc="SELECT * FROM `gm_member_singleleg` WHERE `userid`='".$userid."' AND `level`='Level 14'";
$resc=query($conn,$sqlc);
$numc=numrows($resc);
if($numc<1)
{
$sqll5="INSERT INTO `gm_member_singleleg` (`userid`,`level`,`team`,`nodirect`,`totol`,`bonus`,`noday`,`date`) VALUES('".$userid."','Level 14','".$fetch['nomember']."','".$fetch['nosponsor']."','".$fetch['income']."','".$fetch['roibonus']."','".$fetch['noday']."','".date('Y-m-d')."')";
$resl5=query($conn,$sqll5);
}

$nolev14=getMemberUpgrade($conn,$userid,'Level 14');
if($nolev14>0)
{
$sqlc14="SELECT * FROM `gm_commission_roi` WHERE `userid`='".$userid."' AND `level`='Level 14'";
$resc14=query($conn,$sqlc14);
$numc14=numrows($resc14);
if($numc14<1)
{
//--------------------ROI-----------------------//
$date=strtotime(date("Y-m-d"));
$stdate=date('Y-m-d',strtotime('+1 days',$date));
$nodays=$fetch['noday'];

if($nodays>0)
{
for($i=0;$i<$nodays;$i++)
{
$stdate1=date('Y-m-d',strtotime('+'.$i.' days',strtotime($stdate)));
$day=date('l',strtotime($stdate1));

$sql7="INSERT INTO `gm_commission_roi` (`userid`,`level`,`bonus`,`status`,`date`) VALUES('".$userid."','Level 14','".$fetch['roibonus']."','H','".$stdate1."')";
$res7=query($conn,$sql7);
}
}else{
$sql7="INSERT INTO `gm_commission_roi` (`userid`,`level`,`bonus`,`status`,`date`) VALUES('".$userid."','Level 14','".$fetch['income']."','R','".date('Y-m-d')."')";
$res7=query($conn,$sql7);
}
//-----------------------------------------//
}
}
}
//-------------------------------//
}
//---------------End Level 14-------------------//


//---------------Level 15------------------//
if($fetch['level']=='Level 15')
{
//-------------------------------//
$last14=getLastLevelID($conn,$userid,$tot14,$show14,$last13);
if($last14)
{
if($show14>0)
{
$achieved15=getAchievedMember($conn,$userid,$tot15,$last14,$time15);
if($achieved15>$fetch['nomember']){$show15=$fetch['nomember'];}else{$show15=$achieved15;}
}else{
$show15=0;
}
}else{
$show15=0;
}

if($achieved15>=$fetch['nomember'])
{
$sqlc="SELECT * FROM `gm_member_singleleg` WHERE `userid`='".$userid."' AND `level`='Level 15'";
$resc=query($conn,$sqlc);
$numc=numrows($resc);
if($numc<1)
{
$sqll6="INSERT INTO `gm_member_singleleg` (`userid`,`level`,`team`,`nodirect`,`totol`,`bonus`,`noday`,`date`) VALUES('".$userid."','Level 15','".$fetch['nomember']."','".$fetch['nosponsor']."','".$fetch['income']."','".$fetch['roibonus']."','".$fetch['noday']."','".date('Y-m-d')."')";
$resl6=query($conn,$sqll6);
}

$nolev15=getMemberUpgrade($conn,$userid,'Level 15');
if($nolev15>0)
{
$sqlc15="SELECT * FROM `gm_commission_roi` WHERE `userid`='".$userid."' AND `level`='Level 15'";
$resc15=query($conn,$sqlc15);
$numc15=numrows($resc15);
if($numc15<1)
{
//--------------------ROI-----------------------//
$date=strtotime(date("Y-m-d"));
$stdate=date('Y-m-d',strtotime('+1 days',$date));
$nodays=$fetch['noday'];

if($nodays>0)
{
for($i=0;$i<$nodays;$i++)
{
$stdate1=date('Y-m-d',strtotime('+'.$i.' days',strtotime($stdate)));
$day=date('l',strtotime($stdate1));

$sql7="INSERT INTO `gm_commission_roi` (`userid`,`level`,`bonus`,`status`,`date`) VALUES('".$userid."','Level 15','".$fetch['roibonus']."','H','".$stdate1."')";
$res7=query($conn,$sql7);
}
}else{
$sql7="INSERT INTO `gm_commission_roi` (`userid`,`level`,`bonus`,`status`,`date`) VALUES('".$userid."','Level 15','".$fetch['income']."','R','".date('Y-m-d')."')";
$res7=query($conn,$sql7);
}
//-----------------------------------------//
}
}
}
//-------------------------------//
}
//---------------End Level 15-------------------//


}
}

?>