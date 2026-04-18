<?php 
   $permission = $this->session->userdata('permission');
   
      $userRole = array();
      foreach ($permission as $value) {
        array_push($userRole, $value->display_name);
      }
      $this->session->set_userdata("userRole",$userRole);
      $user_session = $this->session->userdata('userRole');
   // echo "<pre>";
   // print_r($user_session);
   // echo "</pre>";
   ?>
<nav class="navbar header-navbar pcoded-header">
   <div class="navbar-wrapper">
      <div class="navbar-logo">
         <a class="mobile-menu" id="mobile-collapse" href="#!">
         <i class="feather icon-menu"></i>
         </a>
         <a href="<?php echo base_url('Dashboard');?>">
         <img class="img-fluid" src="<?php echo base_url();?>assets/files/assets/images/logo.png" alt="Theme-Logo" />
         </a>
         <a class="mobile-options">
         <i class="feather icon-more-horizontal"></i>
         </a>
      </div>
      <div class="navbar-container">
         <ul class="nav-left">
            <!-- <li class="header-search">
               <div class="main-search morphsearch-search">
                  <div class="input-group">
                     <span class="input-group-addon search-close"><i class="feather icon-x"></i></span>
                     <input type="text" class="form-control">
                     <span class="input-group-addon search-btn"><i class="feather icon-search"></i></span>
                  </div>
               </div>
            </li> -->
            <li>
               <a href="#!" onclick="javascript:toggleFullScreen()">
               <i class="feather icon-maximize full-screen"></i>
               </a>
            </li>
         </ul>
         <ul class="nav-right">
            <!-- <li class="header-notification">
               <div class="dropdown-primary dropdown">
                  <div class="dropdown-toggle" data-toggle="dropdown">
                     <i class="feather icon-bell"></i>
                     <span class="badge bg-c-pink">5</span>
                  </div>
                  <ul class="show-notification notification-view dropdown-menu" data-dropdown-in="fadeIn" data-dropdown-out="fadeOut">
                     <li>
                        <h6>Notifications</h6>
                        <label class="label label-danger">New</label>
                     </li>
                     <li>
                        <div class="media">
                           <img class="d-flex align-self-center img-radius" src="<?php echo base_url();?>assets/files/assets/images/avatar-4.jpg" alt="Generic placeholder image">
                           <div class="media-body">
                              <h5 class="notification-user">John Doe</h5>
                              <p class="notification-msg">Lorem ipsum dolor sit amet, consectetuer
                                 elit.
                              </p>
                              <span class="notification-time">30 minutes ago</span>
                           </div>
                        </div>
                     </li>
                     <li>
                        <div class="media">
                           <img class="d-flex align-self-center img-radius" src="<?php echo base_url();?>assets/files/assets/images/avatar-4.jpg" alt="Generic placeholder image">
                           <div class="media-body">
                              <h5 class="notification-user">Joseph William</h5>
                              <p class="notification-msg">Lorem ipsum dolor sit amet, consectetuer
                                 elit.
                              </p>
                              <span class="notification-time">30 minutes ago</span>
                           </div>
                        </div>
                     </li>
                     <li>
                        <div class="media">
                           <img class="d-flex align-self-center img-radius" src="<?php echo base_url();?>assets/files/assets/images/avatar-4.jpg" alt="Generic placeholder image">
                           <div class="media-body">
                              <h5 class="notification-user">Sara Soudein</h5>
                              <p class="notification-msg">Lorem ipsum dolor sit amet, consectetuer
                                 elit.
                              </p>
                              <span class="notification-time">30 minutes ago</span>
                           </div>
                        </div>
                     </li>
                  </ul>
               </div>
            </li>
            <li class="header-notification">
               <div class="dropdown-primary dropdown">
                  <div class="displayChatbox dropdown-toggle" data-toggle="dropdown">
                     <i class="feather icon-message-square"></i>
                     <span class="badge bg-c-green">3</span>
                  </div>
               </div>
            </li> -->
            <li class="user-profile header-notification">
               <div class="dropdown-primary dropdown">
                  <div class="dropdown-toggle" data-toggle="dropdown">
                     <span><?php  echo $this->session->userdata("first_name").' '.$this->session->userdata("last_name");?></span>
                     <img src="<?php echo base_url();?>assets/images/<?php echo $this->session->userdata('pro_img');?>" class="img-radius">
                     <span><?php  echo $this->session->userdata("name");?></span>
                     <i class="feather icon-chevron-down"></i>
                  </div>
                  <ul class="show-notification profile-notification dropdown-menu" data-dropdown-in="fadeIn" data-dropdown-out="fadeOut">
                     <li>
                        <a href="<?php echo base_url();?>Users/profile/<?php  echo $this->session->userdata("user_id");?>"><i class="feather icon-user"></i> Profile</a>
                     </li>
                     <li>
                        <a href="<?php echo base_url('Logout');?>"><i class="feather icon-log-out"></i>Logout</a>
                     </li>
                  </ul>
               </div>
            </li>
         </ul>
      </div>
   </div>
</nav>
<div id="sidebar" class="users p-chat-user showChat">
   <div class="had-container">
      <div class="card card_main p-fixed users-main">
         <div class="user-box">
            <div class="chat-inner-header">
               <div class="back_chatBox">
                  <div class="right-icon-control">
                     <input type="text" class="form-control  search-text" placeholder="Search Friend" id="search-friends">
                     <div class="form-icon">
                        <i class="icofont icofont-search"></i>
                     </div>
                  </div>
               </div>
            </div>
            <div class="main-friend-list">
               <div class="media userlist-box" data-id="1" data-status="online" data-username="Josephin Doe" data-toggle="tooltip" data-placement="left"        ="Josephin Doe">
               <a class="media-left" href="#!">
                  <img class="media-object img-radius img-radius" src="<?php echo base_url();?>assets/files/assets/images/avatar-4.jpg" alt="Generic placeholder image ">
                  <div class="live-status bg-success"></div>
               </a>
               <div class="media-body">
                  <div class="f-13 chat-header">Josephin Doe</div>
               </div>
            </div>
            <div class="media userlist-box" data-id="2" data-status="online" data-username="Lary Doe" data-toggle="tooltip" data-placement="left" title="Lary Doe">
               <a class="media-left" href="#!">
                  <img class="media-object img-radius" src="<?php echo base_url();?>assets/files/assets/images/avatar-2.jpg" alt="Generic placeholder image">
                  <div class="live-status bg-success"></div>
               </a>
               <div class="media-body">
                  <div class="f-13 chat-header">Lary Doe</div>
               </div>
            </div>
            <div class="media userlist-box" data-id="3" data-status="online" data-username="Alice" data-toggle="tooltip" data-placement="left" title="Alice">
               <a class="media-left" href="#!">
                  <img class="media-object img-radius" src="<?php echo base_url();?>assets/files/assets/images/avatar-4.jpg" alt="Generic placeholder image">
                  <div class="live-status bg-success"></div>
               </a>
               <div class="media-body">
                  <div class="f-13 chat-header">Alice</div>
               </div>
            </div>
            <div class="media userlist-box" data-id="4" data-status="online" data-username="Alia" data-toggle="tooltip" data-placement="left" title="Alia">
               <a class="media-left" href="#!">
                  <img class="media-object img-radius" src="<?php echo base_url();?>assets/files/assets/images/avatar-4.jpg" alt="Generic placeholder image">
                  <div class="live-status bg-success"></div>
               </a>
               <div class="media-body">
                  <div class="f-13 chat-header">Alia</div>
               </div>
            </div>
            <div class="media userlist-box" data-id="5" data-status="online" data-username="Suzen" data-toggle="tooltip" data-placement="left" title="Suzen">
               <a class="media-left" href="#!">
                  <img class="media-object img-radius" src="<?php echo base_url();?>assets/files/assets/images/avatar-2.jpg" alt="Generic placeholder image">
                  <div class="live-status bg-success"></div>
               </a>
               <div class="media-body">
                  <div class="f-13 chat-header">Suzen</div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
</div>
<!-- <div class="showChat_inner">
   <div class="media chat-inner-header">
      <a class="back_chatBox">
      <i class="feather icon-chevron-left"></i> Josephin Doe
      </a>
   </div>
   <div class="media chat-messages">
      <a class="media-left photo-table" href="#!">
      <img class="media-object img-radius img-radius m-t-5" src="<?php echo base_url();?>assets/files/assets/images/avatar-4.jpg" alt="Generic placeholder image">
      </a>
      <div class="media-body chat-menu-content">
         <div class="">
            <p class="chat-cont">I'm just looking around. Will you tell me something about yourself?</p>
            <p class="chat-time">8:20 a.m.</p>
         </div>
      </div>
   </div>
   <div class="media chat-messages">
      <div class="media-body chat-menu-reply">
         <div class="">
            <p class="chat-cont">I'm just looking around. Will you tell me something about yourself?</p>
            <p class="chat-time">8:20 a.m.</p>
         </div>
      </div>
      <div class="media-right photo-table">
         <a href="#!">
         <img class="media-object img-radius img-radius m-t-5" src="<?php echo base_url();?>assets/files/assets/images/avatar-4.jpg" alt="Generic placeholder image">
         </a>
      </div>
   </div>
   <div class="chat-reply-box p-b-20">
      <div class="right-icon-control">
         <input type="text" class="form-control search-text" placeholder="Share Your Thoughts">
         <div class="form-icon">
            <i class="feather icon-navigation"></i>
         </div>
      </div>
   </div>
</div> -->
<div class="pcoded-main-container">
<div class="pcoded-wrapper">
<nav class="pcoded-navbar">
   <div class="pcoded-inner-navbar main-menu">
      <div class="pcoded-navigatio-lavel">Navigation</div>
      <ul class="pcoded-item pcoded-left-item">
         <li class="active ">
            <a href="<?php echo base_url('Dashboard');?>">
            <span class="pcoded-micon"><i class="feather icon-home text-info"></i></span>
            <span class="pcoded-mtext">Dashboard</span>
            </a>
         </li>
         <!-- Relationship --> 
         <?php if(isset($user_session)){
            if(in_array("relationship",$user_session)){?>
         <li class="pcoded-hasmenu">
            <a href="javascript:void(0)">
            <span class="pcoded-micon"><i class="fa fa-users text-aqua text-success"></i></span>
            <span class="pcoded-mtext">Relationship</span>
            </a>
            <ul class="pcoded-submenu">
            <?php if(isset($user_session)){
                        if(in_array("customer",$user_session)){?>
               <li class=" ">
                  <a href="<?php echo base_url('customers');?>" target="_self">
                  <span class="pcoded-mtext">Customers</span>
                  </a>
               </li>
            <?php }} ?>
            <?php if(isset($user_session)){
                        if(in_array("supplier",$user_session)){?>
               <li class=" ">
                  <a href="<?php echo base_url('suppliers');?>" target="_self">
                  <span class="pcoded-mtext">Suppliers</span>
                  </a>
               </li>
            <?php }} ?>
            <?php if(isset($user_session)){
                        if(in_array("supplier",$user_session)){?>
               <li class=" ">
                  <a href="<?php echo base_url('salescenter');?>" target="_self">
                  <span class="pcoded-mtext">Sales Center</span>
                  </a>
               </li>
            <?php }} ?>
            </ul>
         </li>
         <?php }} ?>

         <!-- Inventory -->
         <?php if(isset($user_session)){
                  if(in_array("inventory",$user_session)){?>
         <li class="pcoded-hasmenu">
            <a href="javascript:void(0)">
            <span class="pcoded-micon"><i class="fa fa-bar-chart text-success"></i></span>
            <span class="pcoded-mtext">Inventory</span>
            </a>
            <ul class="pcoded-submenu">
            <?php if(isset($user_session)){
                  if(in_array("Item",$user_session)){?>
               <li class=" ">
                  <a href="<?php echo base_url('Item');?>">
                  <span class="pcoded-mtext">Items</span>
                  </a>
               </li>
               <?php }} ?>

                   <?php if(isset($user_session)){
                        if(in_array("opening_RM_stock",$user_session)){?>
                     <li class=" ">
                        <a href="<?php echo base_url('Opening_stock/opening_RM_stock');?>" target="_self" >
                        <span class="pcoded-mtext">Raw Materials Stock</span>
                        </a>
                     </li>
                   <?php }} ?>

                     <?php if(isset($user_session)){
                        if(in_array("opening_FG_stock",$user_session)){?>
                     <li class=" ">
                        <a href="<?php echo base_url('Opening_stock/opening_FG_stock');?>" target="_self" >
                        <span class="pcoded-mtext">Finish Goods Stock</span>
                        </a>
                     </li>
                   <?php }} ?>

            </ul>
         </li>
         <?php }} ?>


         <!-- Production -->
           
         <?php if(isset($user_session)){
            if(in_array("Production",$user_session)){?>
           <li class="pcoded-hasmenu">
            <a href="javascript:void(0)">
            <span class="pcoded-micon"><i class="fa fa-ravelry text-success"></i></span>
            <span class="pcoded-mtext">Production</span>
            </a>
            <ul class="pcoded-submenu">
            <?php if(isset($user_session)){
               if(in_array("Procurement",$user_session)){?>
               <li class=" pcoded-hasmenu">
                  <a href="javascript:void(0)">
                  <span class="pcoded-mtext">Procurement</span>
                  </a>
                  <ul class="pcoded-submenu">
                    
                     <?php if(isset($user_session)){
                        if(in_array("production_local_purchase",$user_session)){?>
                     <li class=" ">
                        <a href="<?php echo base_url('Production_purchase/production_local_purchase');?>" target="_self">
                        <span class="pcoded-mtext">Local Purchase</span>
                        </a>
                     </li>
                     <?php }} ?>
                     
                     <?php if(isset($user_session)){
                        if(in_array("production_foreign_purchase",$user_session)){?>
                     <li class=" ">
                        <a href="<?php echo base_url('Production_purchase');?>" target="_self">
                        <span class="pcoded-mtext">Foreign Purchase</span>
                        </a>
                     </li>
                     <?php }} ?>

                     <?php if(isset($user_session)){
                        if(in_array("production_service_purchase",$user_session)){?>
                     <li class=" ">
                        <a href="<?php echo base_url('Production_purchase/service');?>" target="_self">
                        <span class="pcoded-mtext">Service Purchase</span>
                        </a>
                     </li>
                     <?php }} ?>

                     <?php //if(isset($user_session)){
                        //if(in_array("unused_disposal",$user_session)){?>
                     <!-- <li class=" ">
                        <a href="<?php //echo base_url('Production_Unused');?>" target="_self">
                        <span class="pcoded-mtext">Disposal Unused Item</span>
                        </a>
                     </li> -->
                     <?php //}} ?>

                     <?php if(isset($user_session)){
                        if(in_array("Production_Debitnote",$user_session)){?>
                     <li class=" ">
                        <a href="<?php echo base_url('Production_Debitnote');?>" target="_self">
                        <span class="pcoded-mtext">Debit Note</span>
                        </a>
                     </li>
                     <?php }} ?>

                     <?php if(isset($user_session)){
                        if(in_array("production_issueVDS",$user_session)){?>
                     <li class=" ">
                        <a href="<?php echo base_url('Production_Vds_Issue');?>" target="_self">
                        <span class="pcoded-mtext">Issue VDS</span>
                        </a>
                     </li>
                     <?php }} ?>

                  </ul>
               </li>
               <?php }} ?>

               <?php if(isset($user_session)){
                        if(in_array("ProductionBom",$user_session)){?>
                  <li class=" ">
                     <a href="<?php echo base_url('Production_bom/ProductionBom');?>" target="_self" >
                     <span class="pcoded-mtext">Production BOM</span>
                     </a>
                  </li>
                <?php }} ?>


            <?php if(isset($user_session)){
                  if(in_array("Production_wip",$user_session)){?>
               <li class=" ">
                  <a href="<?php echo base_url('Production_wip/production');?>" target="_self">
                  <span class="pcoded-mtext">Production WIP</span>
                  </a>
               </li>
              <?php }} ?>


               <li class=" pcoded-hasmenu">
                  <a href="javascript:void(0)">
                  <span class="pcoded-mtext">Sales</span>
                  </a>
                  <ul class="pcoded-submenu">
                  <?php if(isset($user_session)){
                        if(in_array("P_localsales",$user_session)){?>
                     <li class=" ">
                        <a href="<?php echo base_url('Production_sales/localSales');?>" target="_self">
                        <span class="pcoded-mtext">Local Sales</span>
                        </a>
                     </li>
                    <?php }} ?>

                     <?php if(isset($user_session)){
                        if(in_array("P_Foreign_sales",$user_session)){?>
                     <li class=" ">
                        <a href="<?php echo base_url('Production_sales/foreignSales');?>" target="_self">
                        <span class="pcoded-mtext">Foreign Sales</span>
                        </a>
                     </li>
                    <?php }} ?>

                     <?php //if(isset($user_session)){
                        //if(in_array("P_damage_disposal",$user_session)){?>
                     <!-- <li class=" ">
                        <a href="<?php //echo base_url('Production_damage_item/damageDisposal');?>" target="_self">
                        <span class="pcoded-mtext">Damage Item Disposal</span>
                        </a>
                     </li> -->
                    <?php //}} ?>

                     <?php if(isset($user_session)){
                        if(in_array("P_credit_note",$user_session)){?>
                     <li class=" ">
                        <a href="<?php echo base_url('Production_sales_creditnote/creditNote');?>" target="_self">
                        <span class="pcoded-mtext">Credit Note</span>
                        </a>
                     </li>
                    <?php }} ?>

                     <?php if(isset($user_session)){
                        if(in_array("P_receive_vds",$user_session)){?>
                     <li class=" ">
                        <a href="<?php echo base_url('Production_receive_vds/receiveVds');?>" target="_self">
                        <span class="pcoded-mtext">Receive VDS</span>
                        </a>
                     </li>
                    <?php }} ?>

                  </ul>
               </li>
            </ul>
         </li>
         <?php }} ?>

        <!-- Production -->

         <!--Start Wastage-->
         <?php if(isset($user_session)){
            if(in_array("wastage_management",$user_session)){?>
               <li class=" pcoded-hasmenu">
                  <a href="javascript:void(0)">
                  <span class="pcoded-micon"><i class="fa fa-archive text-success"></i></span>
                  <span class="pcoded-mtext">Wastage Management</span>
                  </a>
                  <ul class="pcoded-submenu">
                        <?php if(isset($user_session)){
                              if(in_array("item_wastage_management",$user_session)){?>
                           <li class=" ">
                              <a href="<?php echo base_url('WastageManagement');?>" target="_self">
                              <span class="pcoded-mtext">Item Wastage</span>
                              </a>
                           </li>
                        <?php }} ?>

                        <?php if(isset($user_session)){
                              if(in_array("wastage_bom",$user_session)){?>
                           <li class=" ">
                              <a href="<?php echo base_url('Wastage_bom/WastageBom');?>" target="_self">
                              <span class="pcoded-mtext">Wastage Bom</span>
                              </a>
                           </li>
                        <?php }} ?>

                           <?php if(isset($user_session)){
                              if(in_array("wastage_sales",$user_session)){?>
                           <li class=" ">
                              <a href="<?php echo base_url('Wastage_sales/SaleWastage');?>" target="_self">
                              <span class="pcoded-mtext">Wastage Sales</span>
                              </a>
                           </li>
                        <?php }} ?>
                        
                  </ul>
               </li>
               <?php }} ?>
               <!--End Wastage -->
 
         
         <!-- Sales center Transfer -->
         <?php if(isset($user_session)){
            if(in_array("sales",$user_session)){?>
         <li class="pcoded-hasmenu">
            <a href="javascript:void(0)">
            <span class="pcoded-micon"><i class="feather icon-trending-up text-success"></i></span>
            <span class="pcoded-mtext">Sales Transfer</span>
            </a>
            <ul class="pcoded-submenu">
                  <?php if(isset($user_session)){
                        if(in_array("sales_transfer",$user_session)){?>
                     <li class=" ">
                        <a href="<?php echo base_url('SalesCenterTransfer/index');?>" target="_self">
                        <span class="pcoded-mtext">Transfer To Sales Center</span>
                        </a>
                     </li>
                    <?php }} ?>


                  </ul>
               </li>
               <?php }} ?>


         <!-- Sales Center -->
      <?php if(isset($user_session)){
         if(in_array("sales_center",$user_session)){?>
         <li class="pcoded-hasmenu">
            <a href="javascript:void(0)">
            <span class="pcoded-micon"><i class="feather icon-trending-up text-success"></i></span>
            <span class="pcoded-mtext">Sales-Center Received</span>
            </a>
            <ul class="pcoded-submenu">
                  <?php if(isset($user_session)){
                        if(in_array("SalesCenterReceived",$user_session)){?>
                     <li class=" ">
                        <a href="<?php echo base_url('SalesCenterReceived');?>" target="_self">
                        <span class="pcoded-mtext">Received To Sales Center</span>
                        </a>
                     </li>
                    <?php }} ?>
                  <?php if(isset($user_session)){
                        if(in_array("salesCentersales",$user_session)){?>
                     <li class=" ">
                        <a href="<?php echo base_url('SalesCenterPos');?>" target="_self">
                        <span class="pcoded-mtext">Local Sales</span>
                        </a>
                     </li>
                    <?php }} ?>



                  <?php if(isset($user_session)){
                        if(in_array("sc_all_reports",$user_session)){?>
                        <li class=" pcoded-hasmenu">
                           <a href="javascript:void(0)">
                           <span class="pcoded-mtext">All Reports</span>
                           </a>
                           <ul class="pcoded-submenu">

                                 <li class=" ">
                                    <a href="<?php echo base_url('SalesCenterReport');?>" target="_self">
                                    <span class="pcoded-mtext">Generate Mushak</span>
                                    </a>
                                 </li>
                          
                           </ul>
                        </li>
                    <?php }} ?>

                  </ul>
               </li>
            <?php }} ?>


            
 
         <!-- All Reports -->
         <?php if(isset($user_session)){
               if(in_array("Report",$user_session)){?>
         <li class="pcoded-hasmenu">
            <a href="javascript:void(0)">
               <span class="pcoded-micon"><i class="feather icon-clipboard text-success"></i></span>
               <span class="pcoded-mtext">Report</span>
               <!-- <span class="pcoded-badge label label-warning">NEW</span> -->
            </a>
            <ul class="pcoded-submenu">
            <?php if(isset($user_session)){
               if(in_array("Production_report",$user_session)){?>
               <li class=" pcoded-hasmenu">
                  <a href="javascript:void(0)">
                  <span class="pcoded-mtext">Production</span>
                  </a>
                  <ul class="pcoded-submenu">
                  <?php if(isset($user_session)){
                        if(in_array("p_generate_mushak",$user_session)){?>
                     <li class=" ">
                        <a href="<?php echo base_url('ProductionReport/GenerateMushak');?>" target="_self">
                        <span class="pcoded-mtext">Generate Mushak</span>
                        </a>
                     </li>
                     <?php }} ?>

                     <?php if(isset($user_session)){
                        if(in_array("p_treasury_challan",$user_session)){?>
                     <li class=" ">
                        <a href="<?php echo base_url('ProductionReport/Production_Treasurychallan');?>"  target="_self">
                        <span class="pcoded-mtext">Treasury Challan</span>
                        </a>
                     </li>
                     <?php }} ?>

                     <?php if(isset($user_session)){
                        if(in_array("p_payble_91",$user_session)){?>
                     <li class=" ">
                        <a href="<?php echo base_url('ProductionReport/Production_Payble91');?>" target="_self">
                        <span class="pcoded-mtext">Payble 9.1</span>
                        </a>
                     </li>
                     <?php }} ?>

                     <?php if(isset($user_session)){
                        if(in_array("p_payable_voucher",$user_session)){?>
                     <li class=" ">
                        <a href="<?php echo base_url('ProductionReport/Production_PaybleVoucher');?>" target="_self" >
                        <span class="pcoded-mtext">Payble Voucher </span>
                        </a>
                     </li>
                     <?php }} ?>

                     <?php if(isset($user_session)){
                        if(in_array("p_receivable_voucher",$user_session)){?>
                     <li class=" ">
                        <a href="<?php echo base_url('ProductionReport/Production_ReceivableVoucher');?>" target="_self">
                        <span class="pcoded-mtext">Receivable Voucher </span>
                        </a>
                     </li>
                     <?php }} ?>

                     <?php if(isset($user_session)){
                        if(in_array("p_west_management",$user_session)){?>
                     <li class=" ">
                        <a href="<?php echo base_url('ProductionReport/Production_wastemanagement');?>" target="_self">
                        <span class="pcoded-mtext">Waste Management</span>
                        </a>
                     </li>
                     <?php }} ?>

                  </ul>
               </li>
               <?php }} ?>


  

               <!-- Management_report -->
               <?php if(isset($user_session)){
                   if(in_array("p_management_report",$user_session)){?>
               <li class=" pcoded-hasmenu">
                  <a href="javascript:void(0)">
                  <span class="pcoded-mtext">Management Report</span>
                  </a>
                   <ul class="pcoded-submenu">
                     <?php if(isset($user_session)){
                           if(in_array("t_treasury_challan",$user_session)){?>
                        <li class=" ">
                           <a href="<?php echo base_url('ManagementReport/PurchaseReport');?>" target="_blank">
                           <span class="pcoded-mtext">Purchase Report</span>
                           </a>
                        </li>
                        <?php }} ?>

                        <?php if(isset($user_session)){
                           if(in_array("p_management_report",$user_session)){?>
                        <li class=" ">
                           <a href="<?php echo base_url('LogReport/index');?>" target="_blank">
                           <span class="pcoded-mtext">Log Report</span>
                           </a>
                        </li>
                        <?php }} ?>

                        <?php if(isset($user_session)){
                           if(in_array("t_treasury_challan",$user_session)){?>
                        <li class=" ">
                           <a href="<?php echo base_url('ManagementReport/SalesReport');?>" target="_blank">
                           <span class="pcoded-mtext">Sales Report</span>
                           </a>
                        </li>
                        <?php }} ?>

                     </ul>
               </li>
             <?php }} ?>


               <?php if(isset($user_session)){
                  if(in_array("Items_Stock",$user_session)){?>
               <li class=" pcoded-hasmenu">
                  <a href="javascript:void(0)">
                  <span class="pcoded-mtext">Items Stock</span>
                  </a>
                  <ul class="pcoded-submenu">
                  <?php if(isset($user_session)){
                        if(in_array("item_r_stock",$user_session)){?>
                     <li class=" ">
                        <a href="<?php echo base_url('item/ItemRStock');?>" target="_blank">
                        <span class="pcoded-mtext">Raw Materials</span>
                        </a>
                     </li>
                   <?php }} ?>

                     <?php if(isset($user_session)){
                        if(in_array("item_f_stock",$user_session)){?>
                     <li class=" ">
                        <a href="<?php echo base_url('item/ItemFStock');?>" target="_blank">
                        <span class="pcoded-mtext">Finish Goods</span>
                        </a>
                     </li>
                   <?php }} ?>

                 
                  </ul>
               </li>
             <?php }} ?>



            </ul>
         </li>
         <?php }} ?>
        <!-- General Settings -->
        <?php if(isset($userRole)){
               if(in_array("General_settings",$userRole)){?>
        <li class="pcoded-hasmenu">
            <a href="javascript:void(0)">
            <span class="pcoded-micon"><i class="feather icon-settings text-danger"></i></span>
            <span class="pcoded-mtext">General Settings</span>
            </a>
            <ul class="pcoded-submenu">
               <?php if(isset($userRole)){
                  if(in_array("company_settings",$userRole)){?>
               <li class="">
                  <a href="<?php echo base_url('CompanySettings');?>" target="_self">
                  <span class="pcoded-mtext">Company Settings</span>
                  </a>
               </li>
               <?php }} ?>
               <?php if(isset($user_session)){
                  if(in_array("permission",$user_session)){?>
               <li class="">
                  <a href="<?php echo base_url('Permission');?>" target="_self">
                  <span class="pcoded-mtext">Permissions</span>
                  </a>
               </li>
               <?php }} ?>
               <?php if(isset($user_session)){
                  if(in_array("userrole",$user_session)){?>
               <li class="">
                  <a href="<?php echo base_url('Userrole');?>" target="_self">
                  <span class="pcoded-mtext">User Role</span>
                  </a>
               </li>
               <?php }} ?>
               <?php if(isset($userRole)){
                  if(in_array("employee",$userRole)){?>
               <li class="">
                  <a href="<?php echo base_url('Users');?>" target="_self">
                  <span class="pcoded-mtext">Employee Manage</span>
                  </a>
               </li>
               <?php }} ?>
               <?php if(isset($userRole)){
                  if(in_array("costings",$userRole)){?>
               <li class="">
                  <a href="<?php echo base_url('Costings');?>" target="_self">
                  <span class="pcoded-mtext">Costing</span>
                  </a>
               </li>
               <?php }} ?>
               <?php if(isset($userRole)){
                  if(in_array("customHouse",$userRole)){?>
               <li class="">
                  <a href="<?php echo base_url('CustomHouse');?>" target="_self">
                  <span class="pcoded-mtext">Custom-House</span>
                  </a>
               </li>
               <?php }} ?>
               <?php if(isset($userRole)){
                  if(in_array("currency",$userRole)){?>
               <li class="">
                  <a href="<?php echo base_url('Currency');?>" target="_self">
                  <span class="pcoded-mtext">Currency</span>
                  </a>
               </li>
               <?php }} ?>
               <?php if(isset($userRole)){
                  if(in_array("unit",$userRole)){?>
               <li class="">
                  <a href="<?php echo base_url('Unit');?>" target="_self">
                  <span class="pcoded-mtext">Unit</span>
                  </a>
               </li>
               <?php }} ?>
               <?php if(isset($userRole)){
                  if(in_array("cpccode",$userRole)){?>
               <li class="">
                  <a href="<?php echo base_url('Cpccode');?>" target="_self">
                  <span class="pcoded-mtext">Cpc-Code</span>
                  </a>
               </li>
               <?php }} ?>
               <?php if(isset($userRole)){
                  if(in_array("hscode",$userRole)){?>
               <li class="">
                  <a href="<?php echo base_url('Hscode');?>" target="_self">
                  <span class="pcoded-mtext">HS-Code</span>
                  </a>
               </li>
               <?php }} ?>
            </ul>
         </li>
         <?php }} ?>
      </ul>
      
   </div>
</nav>