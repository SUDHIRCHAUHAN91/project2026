<div style="overflow:auto;">
<table class="table table-head-bg-primary mt-1" style="color:#000000; background-image: radial-gradient(circle, #f0ffef, #f0fee7, #f3fdde, #f8fbd5, #fff8cc);">
<thead>
<tr align="center">
<th align="center">Sl_No</th>
<th align="center">Level</th>
<th align="center">Team</th>
<th align="center">Daily_Bonus</th>
<th align="center">No_Of_Days</th>
<th align="center">Bonus</th>
<th align="center">No_Of_Direct_Sponsor</th>
</tr>
</thead>
<tbody>

<?php
$sql="SELECT * FROM `gm_settings_singleleg` ORDER BY `id`";
$res=query($conn,$sql);
$num=numrows($res);
$i=1;
if($num>0)
{
while($fetch=fetcharray($res))
{
$nospon=getNoOfActiveSponsor($conn,$userid);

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

if($nospon>$tot15)
{
$lspon1=$lsp1;
$lspon2=$lsp2;
$lspon3=$lsp3;
$lspon4=$lsp4;
$lspon5=$lsp5;
$lspon6=$lsp6;
$lspon7=$lsp7;
$lspon8=$lsp8;
$lspon9=$lsp9;
$lspon10=$lsp10;
$lspon11=$lsp11;
$lspon12=$lsp12;
$lspon13=$lsp13;
$lspon14=$lsp14;
$lspon15=$lsp15;
}else{
if($nospon>$tot14)
{
$lspon1=$lsp1;
$lspon2=$lsp2;
$lspon3=$lsp3;
$lspon4=$lsp4;
$lspon5=$lsp5;
$lspon6=$lsp6;
$lspon7=$lsp7;
$lspon8=$lsp8;
$lspon9=$lsp9;
$lspon10=$lsp10;
$lspon11=$lsp11;
$lspon12=$lsp12;
$lspon13=$lsp13;
$lspon14=$lsp14;
}else{

if($nospon>$tot13)
{
$lspon1=$lsp1;
$lspon2=$lsp2;
$lspon3=$lsp3;
$lspon4=$lsp4;
$lspon5=$lsp5;
$lspon6=$lsp6;
$lspon7=$lsp7;
$lspon8=$lsp8;
$lspon9=$lsp9;
$lspon10=$lsp10;
$lspon11=$lsp11;
$lspon12=$lsp12;
$lspon13=$lsp13;
}else{

if($nospon>$tot12)
{
$lspon1=$lsp1;
$lspon2=$lsp2;
$lspon3=$lsp3;
$lspon4=$lsp4;
$lspon5=$lsp5;
$lspon6=$lsp6;
$lspon7=$lsp7;
$lspon8=$lsp8;
$lspon9=$lsp9;
$lspon10=$lsp10;
$lspon11=$lsp11;
$lspon12=$lsp12;
}else{

if($nospon>$tot11)
{
$lspon1=$lsp1;
$lspon2=$lsp2;
$lspon3=$lsp3;
$lspon4=$lsp4;
$lspon5=$lsp5;
$lspon6=$lsp6;
$lspon7=$lsp7;
$lspon8=$lsp8;
$lspon9=$lsp9;
$lspon10=$lsp10;
$lspon11=$lsp11;
}else{

if($nospon>$tot10)
{
$lspon1=$lsp1;
$lspon2=$lsp2;
$lspon3=$lsp3;
$lspon4=$lsp4;
$lspon5=$lsp5;
$lspon6=$lsp6;
$lspon7=$lsp7;
$lspon8=$lsp8;
$lspon9=$lsp9;
$lspon10=$lsp10;
}else{
if($nospon>$tot9)
{
$lspon1=$lsp1;
$lspon2=$lsp2;
$lspon3=$lsp3;
$lspon4=$lsp4;
$lspon5=$lsp5;
$lspon6=$lsp6;
$lspon7=$lsp7;
$lspon8=$lsp8;
$lspon9=$lsp9;
$lspon10=$nospon-($tot9);
}else{
if($nospon>$tot8)
{
$lspon1=$lsp1;
$lspon2=$lsp2;
$lspon3=$lsp3;
$lspon4=$lsp4;
$lspon5=$lsp5;
$lspon6=$lsp6;
$lspon7=$lsp7;
$lspon8=$lsp8;
$lspon9=$nospon-($tot8);
}else{
if($nospon>$tot7)
{
$lspon1=$lsp1;
$lspon2=$lsp2;
$lspon3=$lsp3;
$lspon4=$lsp4;
$lspon5=$lsp5;
$lspon6=$lsp6;
$lspon7=$lsp7;
$lspon8=$nospon-($tot7);
}else{
if($nospon>$tot6)
{
$lspon1=$lsp1;
$lspon2=$lsp2;
$lspon3=$lsp3;
$lspon4=$lsp4;
$lspon5=$lsp5;
$lspon6=$lsp6;
$lspon7=$nospon-($tot6);
}else{
if($nospon>$tot5)
{
$lspon1=$lsp1;
$lspon2=$lsp2;
$lspon3=$lsp3;
$lspon4=$lsp4;
$lspon5=$lsp5;
$lspon6=$nospon-($tot5);
}else{
if($nospon>$tot4)
{
$lspon1=$lsp1;
$lspon2=$lsp2;
$lspon3=$lsp3;
$lspon4=$lsp4;
$lspon5=$nospon-($tot4);
}else{
if($nospon>$tot3)
{
$lspon1=$lsp1;
$lspon2=$lsp2;
$lspon3=$lsp3;
$lspon4=$nospon-($tot3);
}else{
if($nospon>$tot2)
{
$lspon1=$lsp1;
$lspon2=$lsp2;
$lspon3=$nospon-($tot2);
}else{
if($nospon>$lsp1)
{
$lspon1=$lsp1;
$lspon2=$nospon-$lsp1;
}else{
$lspon1=$nospon;
}

}
}
}
}
}
}
}
}
}
}
}
}
}
}


if($fetch['level']=='Level 1')
{
$achieved1=getAchievedMember($conn,$userid,$lsp1,$last,$time);
if($achieved1>$fetch['nomember']){$show1=$fetch['nomember'];}else{$show1=$achieved1;}
}else if($fetch['level']=='Level 2')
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
}else if($fetch['level']=='Level 3')
{
if($last1)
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
}else{
$show3=0;
}

}else if($fetch['level']=='Level 4')
{
if($last2)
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
}else{
$show4=0;
}

}else if($fetch['level']=='Level 5')
{
if($last3)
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
}else{
$show5=0;
}
}else if($fetch['level']=='Level 6')
{

if($last4)
{
$last5=getLastLevelID($conn,$userid,$tot5,$show5,$last4);
if($last5)
{
if($show5>0)
{
$achieved6=getAchievedMember($conn,$userid,$tot6,$last5,$time);
if($achieved6>$fetch['nomember']){$show6=$fetch['nomember'];}else{$show6=$achieved6;}
}else{
$show6=0;
}
}else{
$show6=0;
}
}else{
$show6=0;
}


}else if($fetch['level']=='Level 7')
{

if($last5)
{
$last6=getLastLevelID($conn,$userid,$tot6,$show6,$last5);
if($last6)
{
if($show6>0)
{
$achieved7=getAchievedMember($conn,$userid,$tot7,$last6,$time);
if($achieved7>$fetch['nomember']){$show7=$fetch['nomember'];}else{$show7=$achieved7;}
}else{
$show7=0;
}
}else{
$show7=0;
}
}else{
$show7=0;
}


}else if($fetch['level']=='Level 8')
{
if($last6)
{
$last7=getLastLevelID($conn,$userid,$tot7,$show7,$last6);
if($last7)
{
if($show7>0)
{
$achieved8=getAchievedMember($conn,$userid,$tot8,$last7,$time);
if($achieved8>$fetch['nomember']){$show8=$fetch['nomember'];}else{$show8=$achieved8;}
}else{
$show8=0;
}
}else{
$show8=0;
}
}else{
$show8=0;
}

}else if($fetch['level']=='Level 9')
{

if($last7)
{
$last8=getLastLevelID($conn,$userid,$tot8,$show8,$last7);
if($last8)
{
if($show8>0)
{
$achieved9=getAchievedMember($conn,$userid,$tot9,$last8,$time);
if($achieved9>$fetch['nomember']){$show9=$fetch['nomember'];}else{$show9=$achieved9;}
}else{
$show9=0;
}
}else{
$show9=0;
}
}else{
$show9=0;
}

}else if($fetch['level']=='Level 10')
{

if($last8)
{
$last9=getLastLevelID($conn,$userid,$tot9,$show9,$last8);
if($last9)
{
if($show9>0)
{
$achieved10=getAchievedMember($conn,$userid,$tot10,$last9,$time);
if($achieved10>$fetch['nomember']){$show10=$fetch['nomember'];}else{$show10=$achieved10;}
}else{
$show10=0;
}
}else{
$show10=0;
}
}else{
$show10=0;
}
}else if($fetch['level']=='Level 11')
{

if($last9)
{
$last10=getLastLevelID($conn,$userid,$tot10,$show10,$last9);
if($last10)
{
if($show10>0)
{
$achieved11=getAchievedMember($conn,$userid,$tot11,$last10,$time);
if($achieved11>$fetch['nomember']){$show11=$fetch['nomember'];}else{$show11=$achieved11;}
}else{
$show11=0;
}
}else{
$show11=0;
}
}else{
$show11=0;
}

}else if($fetch['level']=='Level 12')
{

if($last10)
{
$last11=getLastLevelID($conn,$userid,$tot11,$show11,$last10);
if($last11)
{
if($show11>0)
{
$achieved12=getAchievedMember($conn,$userid,$tot12,$last11,$time);
if($achieved12>$fetch['nomember']){$show12=$fetch['nomember'];}else{$show12=$achieved12;}
}else{
$show12=0;
}
}else{
$show12=0;
}
}else{
$show12=0;
}
}else if($fetch['level']=='Level 13')
{

if($last11)
{
$last12=getLastLevelID($conn,$userid,$tot12,$show12,$last10);
if($last12)
{
if($show12>0)
{
$achieved13=getAchievedMember($conn,$userid,$tot13,$last12,$time);
if($achieved13>$fetch['nomember']){$show13=$fetch['nomember'];}else{$show13=$achieved13;}
}else{
$show13=0;
}
}else{
$show13=0;
}
}else{
$show13=0;
}
}else if($fetch['level']=='Level 14')
{

if($last12)
{
$last13=getLastLevelID($conn,$userid,$tot13,$show13,$last12);
if($last13)
{
if($show13>0)
{
$achieved14=getAchievedMember($conn,$userid,$tot14,$last13,$time);
if($achieved14>$fetch['nomember']){$show14=$fetch['nomember'];}else{$show14=$achieved14;}
}else{
$show14=0;
}
}else{
$show14=0;
}
}else{
$show14=0;
}
}else if($fetch['level']=='Level 15')
{

if($last13)
{
$last14=getLastLevelID($conn,$userid,$tot14,$show14,$last13);
if($last14)
{
if($show14>0)
{
$achieved15=getAchievedMember($conn,$userid,$tot15,$last14,$time);
if($achieved15>$fetch['nomember']){$show15=$fetch['nomember'];}else{$show15=$achieved15;}
}else{
$show15=0;
}
}else{
$show15=0;
}
}else{
$show15=0;
}

}else{
$show1=0;
}

?>
<td align="center" style="color:#000000;"><?=$i?></td>
<td align="center" style="color:#000000;"><?=$fetch['level']?></td>
<td align="center" style="color:#000000;font-weight:bold;"><span style="color:#00CC00;">
<?php
if($fetch['level']=='Level 1'){echo $show1;}
if($fetch['level']=='Level 2'){echo $show2;}
if($fetch['level']=='Level 3'){echo $show3;}
if($fetch['level']=='Level 4'){echo $show4;}
if($fetch['level']=='Level 5'){echo $show5;}
if($fetch['level']=='Level 6'){echo $show6;}
if($fetch['level']=='Level 7'){echo $show7;}
if($fetch['level']=='Level 8'){echo $show8;}
if($fetch['level']=='Level 9'){echo $show9;}
if($fetch['level']=='Level 10'){echo $show10;}
if($fetch['level']=='Level 11'){echo $show11;}
if($fetch['level']=='Level 12'){echo $show12;}
if($fetch['level']=='Level 13'){echo $show13;}
if($fetch['level']=='Level 14'){echo $show14;}
if($fetch['level']=='Level 15'){echo $show15;}
?>
</span> / <span style="color:#FF0000;"><?=$fetch['nomember']?></span></td>
<td align="center" style="color:#000000;"><?=$fetch['roibonus']?></td>
<td align="center" style="color:#000000;"><?=$fetch['noday']?></td>
<td align="center" style="color:#000000;"><?=$fetch['income']?></td>
<td align="center" style="color:#000000;font-weight:bold;"><span style="color:#00CC00;">
<?php
if($fetch['level']=='Level 1'){echo $lspon1;}
if($fetch['level']=='Level 2'){echo $lspon2;}
if($fetch['level']=='Level 3'){echo $lspon3;}
if($fetch['level']=='Level 4'){echo $lspon4;}
if($fetch['level']=='Level 5'){echo $lspon5;}
if($fetch['level']=='Level 6'){echo $lspon6;}
if($fetch['level']=='Level 7'){echo $lspon7;}
if($fetch['level']=='Level 8'){echo $lspon8;}
if($fetch['level']=='Level 9'){echo $lspon9;}
if($fetch['level']=='Level 10'){echo $lspon10;}
if($fetch['level']=='Level 11'){echo $lspon11;}
if($fetch['level']=='Level 12'){echo $lspon12;}
if($fetch['level']=='Level 13'){echo $lspon13;}
if($fetch['level']=='Level 14'){echo $lspon14;}
if($fetch['level']=='Level 15'){echo $lspon15;}
?>

</span> / <span style="color:#FF0000;"><?=$fetch['nosponsor']?></span></td>
</tr>
<?php $i++;}}?>
</tbody>
</table>
</div>