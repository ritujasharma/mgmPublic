<?php include 'header.php'; ?>

<!-- Sidebar page start -->

<div class="top-bar">
  <div class="logo">
      <img src="images/logo.png">
  </div>
  <div class="right-content">
    <nav class="navbar my-css navbar-expand-lg navbar-light bg-light">
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav mr-auto">
          <li class="nav-item dropdown "> 
            <span class="nav-link" id="navbarDropdown">
              <span onclick="zoom1" id="zoom1">A</span>
              <span onclick="zoom2" id="zoom2">A</span>
              <span onclick="zoom3" id="zoom3">A</span> 
            </span>
          </li>
          <li class="nav-item dropdown "> 
            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fa fa-search"></i></a>
            <div class="dropdown-menu notification" aria-labelledby="navbarDropdown">
              <div class="card">
                <div class="card-header">
                  <div class="search-container">
                    <form action="/action_page.php">
                      <input type="text" placeholder="Search.." name="search">
                      <button type="submit"><i class="fa fa-search"></i></button>
                    </form>
                  </div>
                </div>
              </div>
            </div>
          </li>
          <li class="nav-item dropdown "> 
            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fa fa-bell-o"></i></a>
            <div class="dropdown-menu notification" aria-labelledby="navbarDropdown">
              <div class="card">
                <div class="card-header">
                  <h4><b>Notifications</b></h4>
                </div>
                <div class="card-body">
                  <p>You have a new notification</p>
                </div>
              </div>
            </div>
          </li>
          <li class="nav-item dropdown "> 
            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fa fa-globe"></i></a>
            <div class="dropdown-menu notification" aria-labelledby="navbarDropdown" id="languages">
              <div class="card">
                <div class="card-header">
                  <h4><b>Languages</b></h4>
                </div>
                <div class="card-body">
                  <p>English <span><button class="btn"> Enabled </button> </span></p>
                  <p>Marathi <span><button class="btn"> Enabled </button> </span></p>
                </div>
              </div>
            </div>
          </li>
          <li class="nav-item dropdown"> 
            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fa fa-th"></i></a>
            <div class="dropdown-menu notification" aria-labelledby="navbarDropdown" id="application">
              <div class="card">
                <div class="card-header">
                  <h4><b>Application</b></h4>
                </div>
                <div class="card-body">
                  <div class="row">
                    <div class="col-sm-6">
                      <p>Academics</p>
                      <p><a href="#"><i class="fa fa-user"></i> Admissions</a></p>
                      <p><a href="#"><i class="fa fa-user"></i> Student Management</a></p>
                      <p><a href="#"><i class="fa fa-user"></i> Research Management</a></p>
                      <p>Administration</p>
                      <p><a href="#"><i class="fa fa-user"></i> HR Team</a></p>
                      <p><a href="#"><i class="fa fa-user"></i> Finance and Procurement </a></p>
                      <p><a href="#"><i class="fa fa-user"></i> Affiliation</a></p>
                    </div>
                    <div class="col-sm-6">  
                      <p>Learning</p>
                      <p><a href="#"><i class="fa fa-user"></i> Learning Management</a></p>
                      <p><a href="#"><i class="fa fa-user"></i> Library Management</a></p>
                      <p><a href="#"><i class="fa fa-user"></i> Document and Knowledge Management</a></p>
                      <p>Facilities</p>
                      <p><a href="#"><i class="fa fa-user"></i> Guest House</a></p>
                      <p><a href="#"><i class="fa fa-user"></i> Sports and Culturals</a></p>
                      <p><a href="#"><i class="fa fa-user"></i> Manage Hall and Venue</a></p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </li>
          <li class="nav-item dropdown "> 
            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fa fa-user"></i></a>
            <div class="dropdown-menu notification" aria-labelledby="navbarDropdown">
              <div class="card">
                <div class="card-header">
                  <div class="user-pic col-sm-3 ">
                    <span>
                      <i class="fa fa-user-circle-o"></i>
                    </span>
                  </div>
                  <div class="user-name col-sm-9">
                    <h4><b>Mark Andre</b></h4>
                    <p>mark.andre@gmail.com</p>
                  </div>
                </div>
                <div style="clear: both;"></div>
                <div class="card-body">
                  <ul>
                    <li><span><i class="fa fa-user-circle-o"></i></span> My Profile</li>
                    <li><span><i class="fa fa-user-circle-o"></i></span> Change Password</li>
                    <li><span><i class="fa fa-question-circle"></i></span> Help </li>
                    <li><span><i class="fa fa-sign-out"></i></span> Logout </li>
                  </ul>
                </div>
              </div>
            </div>
          </li>
        </ul>
      </div>
    </nav>
  </div>
</div>

<div style="clear: both;"></div>

<div class="primary-nav">
  <div>
    <button href="#" class="hamburger open-panel nav-toggle">
      <span class="screen-reader-text">Menu</span>
    </button>
    <a href="#" class="logotype"><span>Home</span></a>
  </div>
  <nav role="navigation" class="menu">  
    <div class="overflow-container">
      <ul class="menu-dropdown">
        <li><span class="icons"><i class="fa fa-dashboard"></i></span><a href="#">Dashboard</a></li>
        <li class="sidebar-dropdown">
            <span class="icons"><i class="fa fa-folder"></i></span>
            <a href="#">Manage University Campuses  <span class="icon"><i class="fa fa-caret-down"></i></span></a>
            <div class="sidebar-submenu <?php if($page=='index' || $page=='test2'){echo 'active-submenu';}?>">
              <ul>
                <li class="<?php if($page =='index'){echo 'active-menu';}?>"> <a href="index.php">Dashboard </a> </li>
                <li class="<?php if($page =='test2'){echo 'active-menu';}?>"> <a href="test2.php">Manage campuses </a> </li>
              </ul>
            </div>
          </li>
        <li class="sidebar-dropdown">
            <span class="icons"><i class="fa fa-folder"></i></span>
            <a href="#">Manage Venue Bookings<span class="icon"><i class="fa fa-caret-down"></i></span></a>
            <div class="sidebar-submenu">
              <ul>
                <li> <a href="#">Dashboard </a> </li>
                <li> <a href="#">Manage Venue </a> </li>
                <li> <a href="#">Manage Booking </a> </li>
                <li> <a href="#">Report </a> </li>
              </ul>
            </div>
          </li>
      </ul>
    </div>
  </nav>
</div>
<!-- Sidebar page end -->

<script type="text/javascript">
  
function zoom1(){
  var myImg = document.getElementById("openNav");
  var currWidth = myImg.clientWidth;
  myImg.style.width = "90px";
}
function zoom2(){
  var myImg = document.getElementById("openNav");
  var currWidth = myImg.clientWidth;
  if(currWidth == 100) return false;
  else{
    myImg.style.width = "110px";
  }
}
</script>

<!-- Main page start -->
<div class="new-wrapper">
  <div id="main">

    <div class="main-pagination">
      <div class="row">
        <div class="page-name col-sm-6">
          <h4>HOME</h4>
        </div>
        <div class="page-pagination col-sm-6">
          <div class="right-pagination">
            <h6>Manage Venue Bookings</h6>
            <p>Home / Manage Venue Bookings / Manage Booking</p>
          </div>
        </div>
      </div>
    </div>

    <div class="main-page">

