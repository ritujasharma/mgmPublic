<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>
      <?php
       if(isset($_SESSION['param']) && $_SESSION['param'] != ''){
              echo UNIVERSITY_TITLE;
            }else{
              echo "University of Mumbai, Mumbai";
            }?>
    </title>
    <!-- Bootstrap -->
    <link type="text/css" href="./bootstrap/css/bootstrap.min.css" rel="stylesheet">
	<link type="text/css" href="./css/hd.css" rel="stylesheet">
	<link href='./sidebar/css/sidebar.css' rel='stylesheet' type='text/css' />

<link rel="stylesheet" href="./sidebar/css/font-awesome.css"> 
<script src='./sidebar/js/font-awesome.js'></script>
 <style type="text/css">
  #head_bg {
   background-image: url("shared/images/header_banner.jpg");
  }
 </style>
</head>

<body>
<!-- header-->
<!--<div class="container-fluid" id="head_bg" style="background-color: blanchedalmond;">
	<div class="row">
	<div class="col-md-10 col-md-offset-1">
	<div class="logo">
		<img src="<?//echo UNIVERSITY_LOGO_FRONT;?>" height="90" class="img" class="img-responsive">
	</div>
	<h3 class="top"><?//echo UNIVERSITY_NAME;?></h3>
	</div>
	</div>
</div>-->
<!-- Sidebar page start -->

<div class="top-bar" style="padding-left: 15px; padding-right: 15px;">
  <div class="logo" style="padding: 0px; width: 70%;" >
  	<div class="col-md-2" style="padding-right: 0px;">
      <img src="<?php if(isset($_SESSION['param']) && $_SESSION['param'] != ''){
              echo UNIVERSITY_LOGO_FRONT;
            }else{
              echo "../EDPS/shared/images/mumbailogo.png";
            }?>" class="img-responsive" style="height: 60px; ">
    </div>
  	<div class="col-md-10" style="padding-left: 10px;">
      <h3>
             <?
             if(isset($_SESSION['param']) && $_SESSION['param'] != ''){
              echo UNIVERSITY_NAME;
            }else{
              echo "University of Mumbai, Mumbai";
            }?>
        </h3>
      </div>
      

  </div>
<!--  <div class="right-content">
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
            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fa fa-globe"></i></a>
            <div class="dropdown-menu notifications" aria-labelledby="navbarDropdown" id="languages">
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
        </ul>
      </div>
    </nav>
  </div>-->
</div>

<div style="clear: both;"></div>
  <script type="text/javascript" src="./js/jquery.min.js"></script>
	<script type="text/javascript" src="./js/bootstrap.min.js"></script>
 </body>
 </html>