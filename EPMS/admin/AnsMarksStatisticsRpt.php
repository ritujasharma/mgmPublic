<?
session_start();
$login_id=$_SESSION['login_id'];
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
if($_SESSION['CgId']!='')
{
    $sel_college=$_SESSION['CgId'];
}
?>
<html>
<head>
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
<form method="post" name="AnsStat" id="AnsStat" autocomplete="off" class="form-group">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>CAP Marks Entry Statistics</strong></div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-2">
                        <? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("AnsMarksStatisticsRptSave.php","#AnsStat","#TdExmName","",".body_overlay","Session");','1'); ?>
                    </div>
                    <div class="form-group col-md-3" id="TdExmName">
                        <? select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("AnsMarksStatisticsRptSave.php","#AnsStat","#TdFaculty","",".body_overlay","Faculty")','','1'); ?>
                    </div>
                    <div class="form-group col-md-2" id="TdFaculty">
					    <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("AnsMarksStatisticsRptSave.php","#AnsStat","#ShowData","",".body_overlay","ExamName")',"","","","1"); ?>
				    </div>
                    <div class="form-group col-md-3" id="TdCourse">
                        <? select_course(" and CfCoId='0'","1","0","","chosen form-control input-sm",$disabled,$ShowStudListFunc,'','','','1'); ?>
                    </div>
                    <div class="form-group col-md-2" id="TdBranch">
                        <? select_branch("1","0","","form-control input-sm",$disabled," and CfBrId='0' limit 1",'ajax_combo3("AnsMarksStatisticsRptSave.php","#AnsStat","#TdExam","",".body_overlay","Branch")','','1'); ?>
                    </div>
                    <div class="form-group col-md-2" id="TdExam">
                        <? select_exam("1","0","","form-control input-sm",$disabled,' and EmId=0 limit 1','ajax_combo3("AnsMarksStatisticsRptSave.php","#AnsStat","#ShowData","",".body_overlay","ShowList")',$label,$value,$IsLabel,"1",""); ?>
                    </div>
                    <div class="form-group col-md-3" id="TdSub">
                        <? select_subject("1","1",$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("AnsMarksStatisticsRptSave.php","#AnsStat","#TdCollege","",".body_overlay","Center")',$multicheckbox); ?>
                    </div>
                    <div class="col-md-3 form-group" id="TdCollege">
                        <? select_college("1","1",$size," form-control input-sm",$disabled," where CgId IN(select CapCentId from  BundleMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and BundleStat='1' and EntryStat='1')","CAP Center",'ajax_combo3("AnsMarksStatisticsRptSave.php","#AnsStat","#ShowData","",".body_overlay","ShowData")','1',$AllId,$AllLabel, $IncludeCgCode,$name,'2',$NonAff_CgId); ?>
                    </div>
                    <div  class="col-md-2 form-group" id="BundleNo"> 
                        <? SelectCodes($condition,"0","form-control input-sm","Exminr",$onclick,'1',"Examiner","EXMNR",$disabled,$multicheckbox);?>
                    </div>
                    <div class="form-group col-md-1" id="TdGenerateData">
                        <input class="btn btn-primary btn-sm" type="button" name="ShowList" id="ShowList" value="Show" style="margin-top:25px;" onclick='return ajax_combo3("AnsMarksStatisticsRptSave.php","#AnsStat","#ShowData","",".body_overlay","ShowData");'/>
                    </div>
                    
                    <div class="form-group col-md-1" id="DivBackBtn">
                        <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:25px;" /></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="ShowData"> </div>
</form>
</body>
</html>
<?php
if($_SESSION['login_id']!='' and $_SESSION['CgId']!='')
{
    ?><script>$('#TdCollege').hide()</script><?php
}
?>