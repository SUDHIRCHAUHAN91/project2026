<div class="sidebar">

<div class="sidebar-background" ></div>
<div class="sidebar-wrapper scrollbar-inner">
<div class="sidebar-content">
<div class="user" >	
<div class="avatar-sm float-left mr-2">
<img src="assets/img/profile.jpg" alt="..." class="avatar-img rounded-circle">

</div>
<div class="info">
<a data-toggle="collapse" href="#collapseExample" aria-expanded="true">
<span>
<?=getMember($conn,$_SESSION['mid'],'name')?>
<span class="user-level"><?=getMember($conn,$_SESSION['mid'],'userid')?></span>
<span class="caret"></span>
</span>
</a>
<div class="clearfix"></div>

<div class="collapse in" id="collapseExample" >
<ul class="nav">
<li><a href="dashboard.php"><span class="link-collapse">Home</span></a></li>
<li><a href="edit-profile.php"><span class="link-collapse">Edit Profile</span></a></li>
<li><a href="change-password.php"><span class="link-collapse">Change Password</span></a></li>
<li><a href="logout.php"onclick="return confirm('Are you sure want to logout?')"><span class="link-collapse">Logout</span></a></li>
</ul>
</div>
</div>
</div>

<ul class="nav">
<li class="nav-item active"><a href="dashboard.php"><i class="fas fa-home"></i><p>Dashboard</p></a></li>
<li class="nav-item">
<a data-toggle="collapse" href="#base">
<i class="fas fa-layer-group"></i>
<p>Member</p>
<span class="caret"></span>
</a>
<div class="collapse" id="base">
<ul class="nav nav-collapse">
<li><a href="member-joining.php"><span class="sub-item">New Joining</span></a></li>
<li><a href="member-direct-downline.php"><span class="sub-item">My Sponsor</span></a></li>
</ul>
</div>
</li>

<li class="nav-item">
<a data-toggle="collapse" href="#comm">
<i class="fas fa-table"></i>
<p>Commission</p>
<span class="caret"></span>
</a>
<div class="collapse" id="comm">
<ul class="nav nav-collapse">
<li><a href="commission-direct.php"><span class="sub-item">Direct Bonus</span></a></li>
<li><a href="commission-level.php"><span class="sub-item">Level Bonus</span></a></li>
<li><a href="commission-fund.php"><span class="sub-item">Fund Bonus</span></a></li>
<li><a href="commission-royalty.php"><span class="sub-item">Royalty Bonus</span></a></li>
</ul>
</div>
</li>

<li class="nav-item">
<a data-toggle="collapse" href="#tabs">
<i class="fas fa-table"></i>
<p>Reward & Royalty</p>
<span class="caret"></span>
</a>
<div class="collapse" id="tabs">
<ul class="nav nav-collapse">
<li><a href="reward.php"><span class="sub-item">View Reward</span></a></li>
<li><a href="royalty.php"><span class="sub-item">View Royalty</span></a></li>
</ul>
</div>
</li>

<li class="nav-item">
<a data-toggle="collapse" href="#tabsfund">
<i class="fas fa-table"></i>
<p>Fund Report</p>
<span class="caret"></span>
</a>
<div class="collapse" id="tabsfund">
<ul class="nav nav-collapse">
<li><a href="fund.php"><span class="sub-item">View Statement</span></a></li>
</ul>
</div>
</li>

<li class="nav-item">
<a data-toggle="collapse" href="#tabs2">
<i class="fas fa-table"></i>
<p>Manual Payment</p>
<span class="caret"></span>
</a>
<div class="collapse" id="tabs2">
<ul class="nav nav-collapse">
<li><a href="payment.php?case=add"><span class="sub-item">New Payment</span></a></li>
<li><a href="payment-statement.php"><span class="sub-item">View Statement</span></a></li>
</ul>
</div>
</li>

<li class="nav-item">
<a data-toggle="collapse" href="#tables">
<i class="fas fa-table"></i>
<p>Activation Pin</p>
<span class="caret"></span>
</a>
<div class="collapse" id="tables">
<ul class="nav nav-collapse">
<li><a href="epin.php?case=add"><span class="sub-item">Generate Epin</span></a></li>
<li><a href="epin.php"><span class="sub-item">View Pin</span></a></li>
<li><a href="epin-member.php?case=add"><span class="sub-item">Transfer To Member</span></a></li>
<li><a href="epin-member.php"><span class="sub-item">Transfer History</span></a></li>
<li><a href="topup.php?case=check"><span class="sub-item">Other Member Activation</span></a></li>
<li><a href="topup.php"><span class="sub-item">Topup Statement</span></a></li>
</ul>
</div>
</li>


<li class="nav-item">
<a data-toggle="collapse" href="#tab">
<i class="fas fa-table"></i>
<p>Genealogy</p>
<span class="caret"></span>
</a>
<div class="collapse" id="tab">
<ul class="nav nav-collapse">
<li><a href="grid-view.php"><span class="sub-item">Grid View</span></a></li>
</ul>
</div>
</li>

<li class="nav-item">
<a data-toggle="collapse" href="#with">
<i class="fas fa-bars"></i>
<p>Withdrawal</p>
<span class="caret"></span>
</a>
<div class="collapse" id="with">
<ul class="nav nav-collapse">
<li><a href="withdrawal.php?case=add"><span class="sub-item">New Request</span></a></li>
<li><a href="withdrawal-statement.php"><span class="sub-item">View Statement</span></a></li>
</ul>
</div>
</li>


<li class="nav-item">
<a data-toggle="collapse" href="#charts">
<i class="far fa-chart-bar"></i>
<p>Support</p>
<span class="caret"></span>
</a>
<div class="collapse" id="charts">
<ul class="nav nav-collapse">
<li><a href="support.php?case=add"><span class="sub-item">New Request</span></a></li>
<li><a href="support-statement.php"><span class="sub-item">View Support</span></a></li>
</ul>
</div>
</li>

<li class="nav-item active">
<a href="logout.php" onclick="return confirm('Are you sure want to logout now?');"><i class="fas fa-lock"></i><p>Logout</p></a>
</li>
</ul>


</div>
</div>
</div>