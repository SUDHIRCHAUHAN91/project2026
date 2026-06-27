<?php include('header.php');
$left=4;
?>

<!-- main menu-->
<?php include('leftpanel.php'); ?>
<!-- / main menu-->
<script src="assets/js/ajax.js" type="text/javascript"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<link rel="stylesheet" href="pagination.css">
<link rel="stylesheet" href="assets/css/style.css">
<div class="app-content content container-fluid">
<div class="content-wrapper" style="min-height:590px;">
<div class="content-body">
<div class="row">
<div class="col-xs-12">
<div class="card">
<div class="card-header">
<h4 class="card-title">IMPS Withdrawal Statement</h4>
<a class="heading-elements-toggle"><i class="icon-ellipsis font-medium-3"></i></a>
<div class="heading-elements">
<ul class="list-inline mb-0">
<li><a data-action="collapse"><i class="icon-minus4"></i></a></li>
<li><a data-action="reload"><i class="icon-reload"></i></a></li>
<li><a data-action="expand"><i class="icon-expand2"></i></a></li>
</ul>
</div>
</div>
<div class="table-responsive">
<div align="right" style="padding:5px;"><form name="frm1" method="post" action="imps-withdrawal.php?act=search"><input type="text" name="search" id="search" class="form-control input-line input-medium" value="<?=$_REQUEST['search']?>" required placeholder="User ID" style="width:150px;" />
</form></div>

<table class="table table-bordered table-striped">
<thead class="bg-teal bg-lighten-4">
<tr>
<th style="text-align:center;">Sl_No</th>
<th style="text-align:center;">User_ID</th>
<th style="text-align:center;">Name</th>
<th style="text-align:center;">Request</th>
<th style="text-align:center;">TDS</th>
<th style="text-align:center;">Admin</th>
<th style="text-align:center;">IMPS</th>
<th style="text-align:center;">Payout</th>
<th style="text-align:center;">Status</th>
<th style="text-align:center;">Message</th>
<th style="text-align:center;">OPerator_ID</th>
<th style="text-align:center;">Tracker</th>
<th style="text-align:center;">Actual_Name</th>
<th style="text-align:center;">Date</th>
<th style="text-align:center;">Action</th>
</tr>
</thead>
<tbody>

<?php
$tname='gm_withdrawal_imps';
$lim=100;
$tpage='imps-withdrawal.php';
if($_REQUEST['act']=='search')
{
$where="WHERE `userid` LIKE '".trim($_POST['search'])."' ORDER BY `id` DESC";
}else{
$where="ORDER BY `id` DESC";
}
include('pagination.php');
$num=numrows($result);
$i=1;
if($num>0)
{
while($fetch=fetcharray($result))
{
?>
<tr>
<td style="text-align:center;padding:2px;"><?=$i?></td>
<td style="text-align:center;padding:2px;"><?=$fetch['userid']?></td>
<td style="text-align:center;padding:2px;"><?=getFromUserID($conn,$fetch['userid'],'name')?></td>
<td style="text-align:center;padding:2px;"><?=$fetch['request']?></td>
<td style="text-align:center;padding:2px;"><?=$fetch['tds']?></td>
<td style="text-align:center;padding:2px;"><?=$fetch['admin']?></td>
<td style="text-align:center;padding:2px;"><?=$fetch['imps']?></td>
<td style="text-align:center;padding:2px;"><?=$fetch['payout']?></td>
<td style="text-align:center;padding:2px;"><?=$fetch['rcstatus']?></td>
<td style="text-align:center;padding:2px;"><?=$fetch['errormsg']?></td>
<td style="text-align:center;padding:2px;"><?=$fetch['operatorid']?></td>
<td style="text-align:center;padding:2px;"><?=$fetch['tracker']?></td>
<td style="text-align:center;padding:2px;"><?=$fetch['actualname']?></td>
<td style="text-align:center;padding:2px;"><?=$fetch['date']?></td>
<td style="text-align:center;padding:2px;"><a href="delete.php?case=imps&id=<?=$fetch['id']?>" onclick="return confirm('Are you sure want to delete?')"><img src="images/delete.png" /></a></td>
</tr>
<?php $i++;}}else{?>
<tr><td colspan="15" align="center" style="color:#FF0000;">No Record Found!</td></tr>
<?php }?>

</tbody>
</table>
</div>
<div align="center"><?=$pagination?></div>
</div>
</div>
</div>
</div>


</div>
</div>
</div>


<?php include('footer.php') ?>

<!-- BEGIN VENDOR JS-->
<script src="app-assets/js/core/libraries/jquery.min.js" type="text/javascript"></script>
<script src="app-assets/vendors/js/ui/tether.min.js" type="text/javascript"></script>
<script src="app-assets/js/core/libraries/bootstrap.min.js" type="text/javascript"></script>
<script src="app-assets/vendors/js/ui/perfect-scrollbar.jquery.min.js" type="text/javascript"></script>
<script src="app-assets/vendors/js/ui/unison.min.js" type="text/javascript"></script>
<script src="app-assets/vendors/js/ui/blockUI.min.js" type="text/javascript"></script>
<script src="app-assets/vendors/js/ui/jquery.matchHeight-min.js" type="text/javascript"></script>
<script src="app-assets/vendors/js/ui/screenfull.min.js" type="text/javascript"></script>
<script src="app-assets/vendors/js/extensions/pace.min.js" type="text/javascript"></script>
<!-- END VENDOR JS-->
<!-- BEGIN ROBUST JS-->
<script src="app-assets/js/core/app-menu.js" type="text/javascript"></script>
<script src="app-assets/js/core/app.js" type="text/javascript"></script>
<!-- END ROBUST JS-->
</body>
</html>