<div data-scroll-to-active="true" class="main-menu menu-fixed menu-dark menu-accordion menu-shadow">
<div class="main-menu-content">
<ul id="main-menu-navigation" data-menu="menu-navigation" class="navigation navigation-main">
<li class=" nav-item"><a href="#"><i class="icon-home3"></i><span data-i18n="nav.dash.main" class="menu-title">Home</span></a>
<ul class="menu-content">
<li class="<?php if($left=='1'){?> active<?php }?>"><a href="dashboard.php" data-i18n="nav.dash.main" class="menu-item"><i class="icon-home"></i>Dashboard</a></li>
<li class="<?php if($left=='1'){?> active<?php }?>"><a href="change-password.php" data-i18n="nav.dash.main" class="menu-item"><i class="icon-ios-locked"></i>Change Password</a></li>
<li class="<?php if($left=='1'){?> active<?php }?>"><a href="logout.php" data-i18n="nav.dash.main" class="menu-item" onclick="return confirm('Are you sure want to logout?');"><i class="icon-power3"></i>Logout</a></li>
</ul>
</li>

<li class=" nav-item"><a href="#"><i class="icon-gear"></i><span data-i18n="nav.dash.main" class="menu-title">Settings</span></a>
<ul class="menu-content">
<li class="<?php if($left=='2'){?> active<?php }?>"><a href="settings-package.php" data-i18n="nav.page_layouts.2_columns" class="menu-item"><i class="icon-arrow-right3"></i>Package</a></li>
<li class="<?php if($left=='2'){?> active<?php }?>"><a href="settings-level.php" data-i18n="nav.page_layouts.2_columns" class="menu-item"><i class="icon-arrow-right3"></i>Level Income</a></li>
<li class="<?php if($left=='2'){?> active<?php }?>"><a href="settings-fund.php" data-i18n="nav.page_layouts.2_columns" class="menu-item"><i class="icon-arrow-right3"></i>Fund Income</a></li>
<li class="<?php if($left=='2'){?> active<?php }?>"><a href="settings-royalty.php" data-i18n="nav.page_layouts.2_columns" class="menu-item"><i class="icon-arrow-right3"></i>Royalty Income</a></li>
<li class="<?php if($left=='2'){?> active<?php }?>"><a href="settings-lifetime.php" data-i18n="nav.page_layouts.2_columns" class="menu-item"><i class="icon-arrow-right3"></i>Lifetime Income</a></li>
<li class="<?php if($left=='2'){?> active<?php }?>"><a href="settings-withdrawal.php" data-i18n="nav.page_layouts.2_columns" class="menu-item"><i class="icon-arrow-right3"></i>Withdrawal</a></li>
<li class="<?php if($left=='2'){?> active<?php }?>"><a href="settings-epin-charge.php" data-i18n="nav.page_layouts.2_columns" class="menu-item"><i class="icon-arrow-right3"></i>E-Pin Charge</a></li>
<li class="<?php if($left=='2'){?> active<?php }?>"><a href="settings-onoff.php" data-i18n="nav.page_layouts.2_columns" class="menu-item"><i class="icon-arrow-right3"></i>On/Off</a></li>
</ul>
</li>
<li class=" nav-item"><a href="#"><i class="icon-group"></i><span data-i18n="nav.dash.main" class="menu-title">Member</span></a>
<ul class="menu-content">
<?php if(!getFirstMember($conn)){?>
<li class="<?php if($left=='3'){?> active<?php }?>"><a href="member.php?case=add" data-i18n="nav.page_layouts.2_columns" class="menu-item"><i class="icon-arrow-right3"></i>First Member</a>
</li>
<?php }?>
<li class="<?php if($left=='3'){?> active<?php }?>"><a href="member.php" data-i18n="nav.page_layouts.2_columns" class="menu-item"><i class="icon-arrow-right3"></i>View Member</a></li>
<li class="<?php if($left=='3'){?> active<?php }?>"><a href="bank-details.php" data-i18n="nav.page_layouts.2_columns" class="menu-item"><i class="icon-arrow-right3"></i>Bank Statement</a></li>
<li class="<?php if($left=='3'){?> active<?php }?>"><a href="income-statement.php" data-i18n="nav.page_layouts.2_columns" class="menu-item"><i class="icon-arrow-right3"></i>Income Statement</a></li>
<li class="<?php if($left=='3'){?> active<?php }?>"><a href="member-reward.php" data-i18n="nav.page_layouts.2_columns" class="menu-item"><i class="icon-arrow-right3"></i>Reward Statement</a></li>
<li class="<?php if($left=='3'){?> active<?php }?>"><a href="member-royalty.php" data-i18n="nav.page_layouts.2_columns" class="menu-item"><i class="icon-arrow-right3"></i>Royalty Statement</a></li>
<li class="<?php if($left=='3'){?> active<?php }?>"><a href="member-fund.php" data-i18n="nav.page_layouts.2_columns" class="menu-item"><i class="icon-arrow-right3"></i>Fund Used</a></li>
</ul>
</li>


<li class=" nav-item"><a href="#"><i class="icon-dollar"></i><span data-i18n="nav.dash.main" class="menu-title">Commission</span></a>
<ul class="menu-content">
<li class="<?php if($left=='4'){?> active<?php }?>"><a href="commission-direct.php" data-i18n="nav.page_layouts.2_columns" class="menu-item"><i class="icon-arrow-right3"></i>Direct Bonus</a></li>
<li class="<?php if($left=='4'){?> active<?php }?>"><a href="commission-level.php" data-i18n="nav.page_layouts.2_columns" class="menu-item"><i class="icon-arrow-right3"></i>Level Bonus</a></li>
<li class="<?php if($left=='4'){?> active<?php }?>"><a href="commission-fund.php" data-i18n="nav.page_layouts.2_columns" class="menu-item"><i class="icon-arrow-right3"></i>Fund Bonus</a></li>
<li class="<?php if($left=='4'){?> active<?php }?>"><a href="commission-royalty.php" data-i18n="nav.page_layouts.2_columns" class="menu-item"><i class="icon-arrow-right3"></i>Royalty Bonus</a></li>
</ul>
</li>

<li class=" nav-item">
<a href="#"><i class="icon-envelope"></i><span data-i18n="nav.dash.main" class="menu-title">E-Pin</span></a>
<ul class="menu-content">
<li class="<?php if($left=='5'){?> active<?php }?>"><a href="epin.php?case=member" data-i18n="nav.page_layouts.2_columns" class="menu-item"><i class="icon-arrow-right3"></i>E-pin User</a></li>
<li class="<?php if($left=='5'){?> active<?php }?>"><a href="epin.php?case=admin" data-i18n="nav.page_layouts.2_columns" class="menu-item"><i class="icon-arrow-right3"></i>E-pin Admin</a></li>
<li class="<?php if($left=='5'){?> active<?php }?>"><a href="epin.php" data-i18n="nav.page_layouts.2_columns" class="menu-item"><i class="icon-arrow-right3"></i>View E-pin</a></li>
</ul>
</li>


<li class=" nav-item"><a href="#"><i class="icon-dollar"></i><span data-i18n="nav.dash.main" class="menu-title">Deposit Fund</span></a>
<ul class="menu-content">
<li class="<?php if($left=='6'){?> active<?php }?>"><a href="deposit.php?case=add" data-i18n="nav.page_layouts.2_columns" class="menu-item"><i class="icon-arrow-right3"></i>New Deposit</a></li>
<li class="<?php if($left=='6'){?> active<?php }?>"><a href="deposit.php" data-i18n="nav.page_layouts.2_columns" class="menu-item"><i class="icon-arrow-right3"></i>View Deposit</a></li>
</ul>
</li>

<li class=" nav-item"><a href="#"><i class="icon-dollar"></i><span data-i18n="nav.dash.main" class="menu-title">Deduct Fund</span></a>
<ul class="menu-content">
<li class="<?php if($left=='7'){?> active<?php }?>"><a href="deduct.php?case=add" data-i18n="nav.page_layouts.2_columns" class="menu-item"><i class="icon-arrow-right3"></i>New Deduct</a></li>
<li class="<?php if($left=='7'){?> active<?php }?>"><a href="deduct.php" data-i18n="nav.page_layouts.2_columns" class="menu-item"><i class="icon-arrow-right3"></i>View Deduct</a></li>
</ul>
</li>

<!--<li class=" nav-item"><a href="#"><i class="icon-dollar"></i><span data-i18n="nav.dash.main" class="menu-title">Payment UPI</span></a>
<ul class="menu-content">
<li class="<?php if($left=='81'){?> active<?php }?>"><a href="payment-upi.php" data-i18n="nav.page_layouts.2_columns" class="menu-item"><i class="icon-arrow-right3"></i>Success Statement</a></li>
<li class="<?php if($left=='81'){?> active<?php }?>"><a href="payment-upi-fail.php" data-i18n="nav.page_layouts.2_columns" class="menu-item"><i class="icon-arrow-right3"></i>Failure Statement</a></li>
</ul>
</li>-->

<li class=" nav-item"><a href="#"><i class="icon-dollar"></i><span data-i18n="nav.dash.main" class="menu-title">Payment Request</span></a>
<ul class="menu-content">
<li class="<?php if($left=='8'){?> active<?php }?>"><a href="payment.php" data-i18n="nav.page_layouts.2_columns" class="menu-item"><i class="icon-arrow-right3"></i>View Statement</a></li>
</ul>
</li>


<li class=" nav-item"><a href="#"><i class="icon-group"></i><span data-i18n="nav.dash.main" class="menu-title">Genealogy</span></a>
<ul class="menu-content">
<li class="<?php if($left=='9'){?> active<?php }?>"><a href="grid-view.php" data-i18n="nav.page_layouts.2_columns" class="menu-item"><i class="icon-arrow-right3"></i>Grid View</a></li>
</ul>
</li>

<!--<li class=" nav-item"><a href="#"><i class="icon-money"></i><span data-i18n="nav.dash.main" class="menu-title">IMPS Withdrawal</span></a>
<ul class="menu-content">
<li class="<?php if($left=='71'){?> active<?php }?>"><a href="imps-withdrawal.php" data-i18n="nav.page_layouts.2_columns" class="menu-item"><i class="icon-arrow-right3"></i>View Statement</a></li>
</ul>
-->

<li class=" nav-item"><a href="#"><i class="icon-money"></i><span data-i18n="nav.dash.main" class="menu-title">Withdrawal</span></a>
<ul class="menu-content">
<li class="<?php if($left=='10'){?> active<?php }?>"><a href="pending-withdrawal.php" data-i18n="nav.page_layouts.2_columns" class="menu-item"><i class="icon-arrow-right3"></i>Pending Withdrawal</a></li>
<li class="<?php if($left=='10'){?> active<?php }?>"><a href="approved-withdrawal.php" data-i18n="nav.page_layouts.2_columns" class="menu-item"><i class="icon-arrow-right3"></i>Approved Withdrawal</a>
</li>
</ul>



<li class=" nav-item"><a href="#"><i class="icon-phone"></i><span data-i18n="nav.dash.main" class="menu-title">Contact</span></a>
<ul class="menu-content">
<li class="<?php if($left=='11'){?> active<?php }?>"><a href="contact.php?case=add" data-i18n="nav.page_layouts.2_columns" class="menu-item"><i class="icon-arrow-right3"></i>New Contact</a></li>
<li class="<?php if($left=='11'){?> active<?php }?>"><a href="contact.php" data-i18n="nav.page_layouts.2_columns" class="menu-item"><i class="icon-arrow-right3"></i>View Contact</a></li>
</ul>
</li>

<li class=" nav-item"><a href="#"><i class="icon-th"></i><span data-i18n="nav.dash.main" class="menu-title">Banner</span></a>
<ul class="menu-content">
<li class="<?php if($left=='21'){?> active<?php }?>"><a href="banner.php?case=add" data-i18n="nav.page_layouts.2_columns" class="menu-item"><i class="icon-arrow-right3"></i>New Banner</a></li>
<li class="<?php if($left=='21'){?> active<?php }?>"><a href="banner.php" data-i18n="nav.page_layouts.2_columns" class="menu-item"><i class="icon-arrow-right3"></i>View Banner</a></li>
</ul>
</li>

<li class=" nav-item"><a href="#"><i class="icon-envelope"></i><span data-i18n="nav.dash.main" class="menu-title">Feedback</span></a>
<ul class="menu-content">
<li class="<?php if($left=='12'){?> active<?php }?>"><a href="feedback.php" data-i18n="nav.page_layouts.2_columns" class="menu-item"><i class="icon-arrow-right3"></i>View Feedback</a></li>
</ul>
</li>


<li class=" nav-item"><a href="#"><i class="icon-th"></i><span data-i18n="nav.dash.main" class="menu-title">News</span></a>
<ul class="menu-content">
<li class="<?php if($left=='22'){?> active<?php }?>"><a href="notice.php?case=add" data-i18n="nav.page_layouts.2_columns" class="menu-item"><i class="icon-arrow-right3"></i>New News</a></li>
<li class="<?php if($left=='22'){?> active<?php }?>"><a href="notice.php" data-i18n="nav.page_layouts.2_columns" class="menu-item"><i class="icon-arrow-right3"></i>View News</a></li>
</ul>
</li>

<li class=" nav-item"><a href="#"><i class="icon-th"></i><span data-i18n="nav.dash.main" class="menu-title">Social Link</span></a>
<ul class="menu-content">
<li class="<?php if($left=='23'){?> active<?php }?>"><a href="social.php" data-i18n="nav.page_layouts.2_columns" class="menu-item"><i class="icon-arrow-right3"></i>View Link</a></li>
</ul>
</li>


<li class="nav-item"><a href="#"><i class="icon-gear"></i><span data-i18n="nav.dash.main" class="menu-title">Support Ticket</span></a>
<ul class="menu-content">
<li class="<?php if($left=='13'){?> active<?php }?>"><a href="support.php" data-i18n="nav.page_layouts.2_columns" class="menu-item"><i class="icon-arrow-right3"></i>View Ticket</a></li>
</ul>
</li>

<li class=" nav-item"><a href="logout.php"  onclick="return confirm('Are you sure want to logout?');"><i class="icon-power3"></i><span data-i18n="nav.dash.main" class="menu-title">Logout</span></a></li>

</div>
</div>