<div style="overflow:auto;">
<table class="table table-head-bg-primary mt-1" style="color:#000000; background-image: radial-gradient(circle, #f0ffef, #f0fee7, #f3fdde, #f8fbd5, #fff8cc);">
<thead>
<tr align="center">
<th align="center">Sl_No</th>
<th align="center">Level</th>
<th align="center">No_of_Member</th>
<th align="center">Bonus</th>
<th align="center">No_Of_Direct_Sponsor</th>
<!--<th align="center">Achieved</th>-->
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
if($fetch['level']=='Level 1'){$table='gm_genealogy_one';}
if($fetch['level']=='Level 2'){$table='gm_genealogy_two';}
if($fetch['level']=='Level 3'){$table='gm_genealogy_three';}
if($fetch['level']=='Level 4'){$table='gm_genealogy_four';}
if($fetch['level']=='Level 5'){$table='gm_genealogy_five';}
if($fetch['level']=='Level 6'){$table='gm_genealogy_six';}
if($fetch['level']=='Level 7'){$table='gm_genealogy_seven';}
if($fetch['level']=='Level 8'){$table='gm_genealogy_eight';}
if($fetch['level']=='Level 9'){$table='gm_genealogy_nine';}
if($fetch['level']=='Level 10'){$table='gm_genealogy_ten';}

if($fetch['level']=='Level 1')
{
$frdatel1=getFromDateGenealogy($conn,'gm_genealogy_one',$userid);

$todate=getFromDateGenealogy($conn,'gm_genealogy_two',$userid);
if($todate)
{
$todate1=$todate;
}else{
$todate1=date('Y-m-d');
}

if($frdatel1!='' && $todate1!='')
{
$nospon=getMemberSponsorByDate($conn,$userid,$frdatel1,$todate1);
}else{
$nospon=0;
}

$achieved=getAchievedMember($conn,$userid,$table,$fetch['nosponsor'],$frdatel1,$todate1);
if($achieved>$fetch['nomember']){$show=$fetch['nomember'];}else{$show=$achieved;}

}else if($fetch['level']=='Level 2')
{
$frdatel2=getFromDateGenealogy($conn,'gm_genealogy_two',$userid);

$todate=getFromDateGenealogy($conn,'gm_genealogy_three',$userid);
if($todate)
{
$todate2=$todate;
}else{
$todate2=date('Y-m-d');
}

if($frdatel2!='' && $todate2!='')
{
$nospon=getMemberSponsorByDate($conn,$userid,$frdatel2,$todate2);
}else{
$nospon=0;
}

$achieved=getAchievedMember($conn,$userid,$table,$fetch['nosponsor'],$frdatel2,$todate2);
if($achieved>$fetch['nomember']){$show=$fetch['nomember'];}else{$show=$achieved;}


}else if($fetch['level']=='Level 3')
{
$frdate3=getFromDateGenealogy($conn,'gm_genealogy_three',$userid);

$todate=getFromDateGenealogy($conn,'gm_genealogy_four',$userid);
if($todate)
{
$todate3=$todate;
}else{
$todate3=date('Y-m-d');
}

if($frdate3!='' && $todate3!='')
{
$nospon=getMemberSponsorByDate($conn,$userid,$frdate3,$todate3);
}else{
$nospon=0;
}

$achieved=getAchievedMember($conn,$userid,$table,$fetch['nosponsor'],$frdate3,$todate3);
if($achieved>$fetch['nomember']){$show=$fetch['nomember'];}else{$show=$achieved;}


}else if($fetch['level']=='Level 4')
{
$frdate4=getFromDateGenealogy($conn,'gm_genealogy_four',$userid);

$todate=getFromDateGenealogy($conn,'gm_genealogy_five',$userid);
if($todate)
{
$todate4=$todate;
}else{
$todate4=date('Y-m-d');
}

if($frdate4!='' && $todate4!='')
{
$nospon=getMemberSponsorByDate($conn,$userid,$frdate4,$todate4);
}else{
$nospon=0;
}

$achieved=getAchievedMember($conn,$userid,$table,$fetch['nosponsor'],$frdate4,$todate4);
if($achieved>$fetch['nomember']){$show=$fetch['nomember'];}else{$show=$achieved;}


}else if($fetch['level']=='Level 5')
{
$frdate5=getFromDateGenealogy($conn,'gm_genealogy_five',$userid);

$todate=getFromDateGenealogy($conn,'gm_genealogy_six',$userid);
if($todate)
{
$todate5=$todate;
}else{
$todate5=date('Y-m-d');
}

if($frdate5!='' && $todate5!='')
{
$nospon=getMemberSponsorByDate($conn,$userid,$frdate5,$todate5);
}else{
$nospon=0;
}

$achieved=getAchievedMember($conn,$userid,$table,$fetch['nosponsor'],$frdate5,$todate5);
if($achieved>$fetch['nomember']){$show=$fetch['nomember'];}else{$show=$achieved;}


}else if($fetch['level']=='Level 6')
{
$frdate6=getFromDateGenealogy($conn,'gm_genealogy_six',$userid);

$todate=getFromDateGenealogy($conn,'gm_genealogy_seven',$userid);
if($todate)
{
$todate6=$todate;
}else{
$todate6=date('Y-m-d');
}

if($frdate6!='' && $todate6!='')
{
$nospon=getMemberSponsorByDate($conn,$userid,$frdate6,$todate6);
}else{
$nospon=0;
}

$achieved=getAchievedMember($conn,$userid,$table,$fetch['nosponsor'],$frdate6,$todate6);
if($achieved>$fetch['nomember']){$show=$fetch['nomember'];}else{$show=$achieved;}


}else if($fetch['level']=='Level 7')
{
$frdate7=getFromDateGenealogy($conn,'gm_genealogy_seven',$userid);

$todate=getFromDateGenealogy($conn,'gm_genealogy_eight',$userid);
if($todate)
{
$todate7=$todate;
}else{
$todate7=date('Y-m-d');
}

if($frdate7!='' && $todate7!='')
{
$nospon=getMemberSponsorByDate($conn,$userid,$frdate7,$todate7);
}else{
$nospon=0;
}

$achieved=getAchievedMember($conn,$userid,$table,$fetch['nosponsor'],$frdate7,$todate7);
if($achieved>$fetch['nomember']){$show=$fetch['nomember'];}else{$show=$achieved;}


}else if($fetch['level']=='Level 8')
{
$frdate8=getFromDateGenealogy($conn,'gm_genealogy_eight',$userid);

$todate=getFromDateGenealogy($conn,'gm_genealogy_nine',$userid);
if($todate)
{
$todate8=$todate;
}else{
$todate8=date('Y-m-d');
}

if($frdate8!='' && $todate8!='')
{
$nospon=getMemberSponsorByDate($conn,$userid,$frdate8,$todate8);
}else{
$nospon=0;
}

$achieved=getAchievedMember($conn,$userid,$table,$fetch['nosponsor'],$frdate8,$todate8);
if($achieved>$fetch['nomember']){$show=$fetch['nomember'];}else{$show=$achieved;}

}else if($fetch['level']=='Level 9')
{
$frdate9=getFromDateGenealogy($conn,'gm_genealogy_nine',$userid);

$todate=getFromDateGenealogy($conn,'gm_genealogy_ten',$userid);
if($todate)
{
$todate9=$todate;
}else{
$todate9=date('Y-m-d');
}

if($frdate9!='' && $todate9!='')
{
$nospon=getMemberSponsorByDate($conn,$userid,$frdate9,$todate9);
}else{
$nospon=0;
}

$achieved=getAchievedMember($conn,$userid,$table,$fetch['nosponsor'],$frdate9,$todate9);
if($achieved>$fetch['nomember']){$show=$fetch['nomember'];}else{$show=$achieved;}


}else if($fetch['level']=='Level 10')
{
$frdate10=getFromDateGenealogy($conn,'gm_genealogy_ten',$userid);

$todate10=date('Y-m-d');

if($frdate10!='' && $todate10!='')
{
$nospon=getMemberSponsorByDate($conn,$userid,$frdate10,$todate10);
}else{
$nospon=0;
}

$achieved=getAchievedMember($conn,$userid,$table,$fetch['nosponsor'],$frdate10,$todate10);
if($achieved>$fetch['nomember']){$show=$fetch['nomember'];}else{$show=$achieved;}

}else{
$nospon=0;
}
?>
<td align="center" style="color:#000000;"><?=$i?></td>
<td align="center" style="color:#000000;"><?=$fetch['level']?></td>
<td align="center" style="color:#000000;font-weight:bold;"><span style="color:#00CC00;"><?=$show?></span> / <span style="color:#FF0000;"><?=$fetch['nomember']?></span></td>
<td align="center" style="color:#000000;"><?=$fetch['income']?></td>
<td align="center" style="color:#000000;font-weight:bold;"><span style="color:#00CC00;"><?=$nospon?></span> / <span style="color:#FF0000;"><?=$fetch['nosponsor']?></span></td>
<!--<td align="center" style="color:#000000;font-weight:bold;"><span style="color:#00CC00;"><?=getSingleLegBonus($conn,$userid,$fetch['level'])?></span></td>-->
</tr>
<?php $i++;}}?>
</tbody>
</table>
</div>