<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$CgId=$_SESSION['CgId'];
$sel_college=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
?>
<html>
<head>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
<style type="text/css">
    table thead tr {
        background-color:#d8d6d4;
    }
    table thead th {
        font-size:12px;
        padding:3px !important;
        padding-left:05px !important;
    }
    table tbody td {
        font-size:12px;
        padding:2px !important;
        padding-left:05px !important;
    }
    .body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
    .body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
</head>
<body>
	<form method="post" name="PayAdmFeeOnlnByClgForm" id="PayAdmFeeOnlnByClgForm" autocomplete="off" class="form-group" action="">
		<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    	<div class="container-fluid">
    		<div class="panel panel-default">
	            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
	                <div class="row">
	                    <div class="col-md-10" style="margin-left:0px; padding-top:1px;">
	                    	<strong>Admission Fees Online</strong>
	                    </div>
	                </div>
	            </div>
	            <div class="panel-body" style="background-color:#eeeeee;">
	                <div class="row">
	                	<div class="col-md-3 form-group" id="DivSession">
	                    <?php
	                        select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("PayAdmFeeOnlineByClgSave.php","#PayAdmFeeOnlnByClgForm","#DivFaculty","",".body_overlay","Session")',"1");
	                    ?>
	                    </div>
	                    <div class="col-md-3 form-group" id="DivFaculty">
	                    <?php
	                        select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("PayAdmFeeOnlineByClgSave.php","#PayAdmFeeOnlnByClgForm","#DivCourse","",".body_overlay","Faculty")',"","","","1");
	                    ?>
	                    </div>
	                    <div class="col-md-3 form-group" id="DivCourse">
	                    <?php
	                        select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("PayAdmFeeOnlineByClgSave.php","#PayAdmFeeOnlnByClgForm","#DivBranch","",".body_overlay","Course")',"","","","1");
	                    ?>
	                    </div>
	                    <div class="col-md-3 form-group" id="DivBranch">
	                    <?
	                        select_branch("1","","0","form-control input-sm",$disabled,"",'ajax_combo3("PayAdmFeeOnlineByClgSave.php","#PayAdmFeeOnlnByClgForm","#DivExam","",".body_overlay","Branch")',"","1");
	                    ?>
	                    </div>
	                    <div class="col-md-3 form-group" id="DivExam">
	                    <?
	                        select_exam("1","","","form-control input-sm","","",'ajax_combo3("PayAdmFeeOnlineByClgSave.php","#PayAdmFeeOnlnByClgForm","#DivCollege","",".body_overlay","Exam")',"","","","1");
	                    ?>
	                    </div>
	                    <div class="form-group col-md-3 col-sm-12">
	                        <label>College</label><span style="color:red"> *</span>
	                        <div id="DivCollege">
		                        <?  
		                            ///if($_SESSION['CgId']!=''){$ColgDisabled="disabled";}
		                            /*$condition = " where CfFcId ='$sel_faculty'";*/
		                            $Condition=" where CfFcId like '%|$sel_faculty|%' and CgId in (select CfCgId from cocolleges where SnNo='$sel_session' and CfIntkLvl='2' and CfCoId='$sel_course' and CfBrId='$sel_branch' and CfLevelId='$sel_level')";
		                            select_college("1","","","form-control input-sm",$ColgDisabled,$Condition,"",'ajax_combo3("PayAdmFeeOnlineByClgSave.php","#PayAdmFeeOnlnByClgForm", "#ShowList", "", ".body_overlay", "ShowList")',$compl,$AllId,$AllLabel,$IncludeCgCode,"","1");
		                            $Condition="";
		                        ?>
	                        </div>
                    	</div> 
	                </div>
            	</div>
        	</div>
        	<div id="ShowList" class="table_responsive abc2"></div>
        	<div id="SaveMessage"></div>
    	</div>
	</form>
</body>
</html>