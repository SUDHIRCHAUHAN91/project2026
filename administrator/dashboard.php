<?php
include('header.php');
$left=1;
include('calculate-roi-release.php');
include('calculate-royalty-release.php');
?>
<!-- main menu-->
<?php include('leftpanel.php') ?>
<!-- / main menu-->

<div class="app-content content container-fluid" style="background:#fff;">
<div class="content-wrapper">
<div class="content-header row">
</div>

<div>&nbsp;</div>
<div class="row">
<?php
include('calculate-royalty-release.php');
?>
<div class="col-xl-3 col-lg-6 col-xs-12">
<div class="card" style="border-radius:40px;">
<div class="card-body" style="background:#1eb2a6; min-height:115px;border-radius:40px;">
<div class="card-block"><a href="member.php" style="color:#000; font-size:18px;">
<div class="media">
<div class="media-body text-xs-left">
<h4 style="color:#fff; font-size:18px;">Total Member</h4>
<span style="color:#FFFFFF;"><?=getTotalMember($conn)?></span>
</div>
<div class="media-right media-middle">
<i class="icon-diagram white font-large-2 float-xs-right"></i>
</div>
</div></a>
</div>
</div>
</div>
</div>

<div class="col-xl-3 col-lg-6 col-xs-12">
<div class="card" style="border-radius:40px;">
<div class="card-body" style="background:#ffa34d; min-height:115px;border-radius:40px;">
<div class="card-block"><a href="member.php" style="color:#000; font-size:18px;">
<div class="media">
<div class="media-body text-xs-left">
<h4 style="color:#fff; font-size:18px;">Active Member</h4>
<span style="color:#FFFFFF;"><?=getApprovedMember($conn)?></span>
</div>
<div class="media-right media-middle">
<i class="icon-diagram white font-large-2 float-xs-right"></i>
</div>
</div></a>
</div>
</div>
</div>
</div>

<div class="col-xl-3 col-lg-6 col-xs-12">
<div class="card" style="border-radius:40px;">
<div class="card-body" style="background:#f67575; min-height:115px;border-radius:40px;">
<div class="card-block"><a href="member.php" style="color:#000; font-size:18px;">
<div class="media">
<div class="media-body text-xs-left">
<h4  style="color:#fff; font-size:18px;">Inactive Member</h4>
<span style="color:#fff;"><?=getInactiveMember($conn)?></span>
</div>
<div class="media-right media-middle">
<i class="icon-diagram white font-large-2 float-xs-right"></i>
</div>
</div></a>
</div>
</div>
</div>
</div>

<div class="col-xl-3 col-lg-6 col-xs-12">
<div class="card" style="border-radius:40px;">
<div class="card-body" style="background:#f8615a; min-height:115px;border-radius:40px;">
<div class="card-block"><a href="commission-direct.php" style="color:#000; font-size:18px;">
<div class="media">
<div class="media-body text-xs-left">
<h4  style="color:#fff; font-size:18px;">Direct Bonus</h4>
<span style="color:#FFFFFF;"><?=getDirectBonusAdmin($conn)?></span>
</div>
<div class="media-right media-middle">
<i class="icon-diagram white font-large-2 float-xs-right"></i>
</div>
</div></a>
</div>
</div>
</div>
</div>

<div class="col-xl-3 col-lg-6 col-xs-12">
<div class="card" style="border-radius:25px 60px;">
<div class="card-body"  style="background:#1eb2a6; min-height:115px;border-radius:25px 60px;">
<div class="card-block"><a href="commission-level.php" style="color:#000; font-size:18px;">
<div class="media">
<div class="media-body text-xs-left">
<h4 style="color:#fff; font-size:18px;">Level Bonus</h4>
<span style="color:#FFFFFF;"><?=getTotalLevelBonus($conn)?></span>
</div>
<div class="media-right media-middle">
<i class="icon-diagram white font-large-2 float-xs-right"></i>
</div>
</div>
</a>
</div>
</div>
</div>
</div>

<div class="col-xl-3 col-lg-6 col-xs-12">
<div class="card" style="border-radius:25px 60px;">
<div class="card-body" style="background:#f67575; min-height:115px; border-radius:25px 60px;">
<div class="card-block"><a href="commission-fund.php" style="color:#000; font-size:18px;">
<div class="media">
<div class="media-body text-xs-left">
<h4  style="color:#fff; font-size:18px;">Fund Bonus</h4>
<span style="color:#FFFFFF;"><?=getTotalFundBonus($conn)?></span>
</div><div class="media-right media-middle">
<i class="icon-diagram white font-large-2 float-xs-right"></i>
</div>
</div></a>
</div>
</div>
</div>
</div>

<div class="col-xl-3 col-lg-6 col-xs-12">
<div class="card" style="border-radius:60px 25px;">
<div class="card-body" style="background:#f8615a; min-height:115px; border-radius:60px 25px;">
<div class="card-block"><a href="commission-royalty.php" style="color:#000; font-size:18px;">
<div class="media">
<div class="media-body text-xs-left">
<h4  style="color:#fff; font-size:18px;">Royalty Bonus</h4>
<span style="color:#FFFFFF;"><?=getTotalRoyaltyBonus($conn)?></span>
</div><div class="media-right media-middle">
<i class="icon-diagram white font-large-2 float-xs-right"></i>
</div>
</div></a>
</div>
</div>
</div>
</div>

<div class="col-xl-3 col-lg-6 col-xs-12">
<div class="card" style="border-radius:60px 25px;">
<div class="card-body" style="background:#1eb2a6; min-height:115px; border-radius:60px 25px;">
<div class="card-block"><a href="deposit.php" style="color:#000; font-size:18px;">
<div class="media">
<div class="media-body text-xs-left">
<h4  style="color:#fff; font-size:18px;">Total Fund</h4>
<span style="color:#FFFFFF;"><?=getTotalDeposit($conn)?></span>
</div><div class="media-right media-middle">
<i class="icon-diagram white font-large-2 float-xs-right"></i>
</div>
</div></a>
</div>
</div>
</div>
</div>


<div class="col-xl-3 col-lg-6 col-xs-12">
<div class="card" style="border-radius:60px 25px;">
<div class="card-body"  style="background:#f67575; min-height:115px; border-radius:60px 25px;">
<div class="card-block"><a href="withdrawal.php?case=pending" style="color:#000; font-size:18px;">
<div class="media">
<div class="media-body text-xs-left">
<h4  style="color:#fff; font-size:18px;">Pending Withdrawal</h4>
<span style="color:#fff;"><?=getPendingWithdrawalAdmin($conn)?></span>
</div><div class="media-right media-middle">
<i class="icon-diagram white font-large-2 float-xs-right"></i>
</div>
</div></a>
</div>
</div>
</div>
</div>

<div class="col-xl-3 col-lg-6 col-xs-12">
<div class="card" style="border-radius:25px 60px;">
<div class="card-body" style="background:#f8615a; min-height:115px;border-radius:25px 60px;">
<div class="card-block"><a href="withdrawal.php?case=approve" style="color:#000; font-size:18px;">
<div class="media">
<div class="media-body text-xs-left">
<h4  style="color:#fff; font-size:18px;">Approved Withdrawal</h4>
<span style="color:#fff;"><?=getApprovedWithdrawalAdmin($conn)?></span>
</div>
<div class="media-right media-middle">
<i class="icon-diagram white font-large-2 float-xs-right"></i>
</div>
</div></a>
</div>
</div>
</div>
</div>

<div class="col-xl-3 col-lg-6 col-xs-12">
<div class="card" style="border-radius:40px;">
<div class="card-body" style="background:#1eb2a6; min-height:115px;border-radius:40px;">
<div class="card-block"><a href="feedback.php" style="color:#000; font-size:18px;">
<div class="media">
<div class="media-body text-xs-left">
<h4  style="color:#fff; font-size:18px;">Total Feedback</h4>
<span style="color:#fff;"><?=getNoOfFeedback($conn)?></span>
</div>
<div class="media-right media-middle">
<i class="icon-diagram white font-large-2 float-xs-right"></i>
</div>
</div></a>
</div>
</div>
</div>
</div>

<div class="col-xl-3 col-lg-6 col-xs-12">
<div class="card" style="border-radius:40px;">
<div class="card-body" style="background:#ffa34d; min-height:115px;border-radius:40px;" >
<div class="card-block"><a href="support.php" style="color:#000; font-size:18px;">
<div class="media">
<div class="media-body text-xs-left">
<h4 style="color:#fff;font-size:18px;">Total Support</h4>
<span style="color:#FFFFFF;"><?=getTotalSupport($conn)?></span>
</div>
<div class="media-right media-middle">
<i class="icon-diagram white font-large-2 float-xs-right"></i>
</div>
</div></a>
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
<!-- BEGIN VENDOR JS-->
<!-- BEGIN PAGE VENDOR JS-->
<script src="app-assets/vendors/js/charts/chart.min.js" type="text/javascript"></script>
<!-- END PAGE VENDOR JS-->
<!-- BEGIN ROBUST JS-->
<script src="app-assets/js/core/app-menu.js" type="text/javascript"></script>
<script src="app-assets/js/core/app.js" type="text/javascript"></script>
<!-- END ROBUST JS-->
<!-- BEGIN PAGE LEVEL JS-->
<script src="app-assets/js/scripts/pages/dashboard-lite.js" type="text/javascript"></script>
<!-- END PAGE LEVEL JS-->
</body>
</html>
