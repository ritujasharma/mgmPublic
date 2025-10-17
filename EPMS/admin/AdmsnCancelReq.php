<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$CfFcId=$_SESSION['CfFcId'];
$login_id=$_SESSION['login_id'];
$UsrRoleId=$_SESSION['UsrRoleId'];
$UsrRoleAutoId=get_val("select id from RoleMaster where role_id='$UsrRoleId' and role_type='LOGIN' limit 1","id");

$ShowStudListFunc='ajax_combo3("AdmsnCancelReqSave.php","#AdmsnCanclFrm","#DivCollege","",".body_overlay","Course1")';
if($_SESSION['CgId']!="")
{
    $ShowStudListFunc='ajax_combo3("AdmsnCancelReqSave.php","#AdmsnCanclFrm","#DivBranch","",".body_overlay","Course2")';
}

if($_SESSION['uniq_id']!='')
{
    $DisplyNone='display:none';
    include("AdmsnCancelReqTbl.php");
}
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
<script>
   
</script>
</head>
<body>
<form method="post" name="AdmsnCanclFrm" id="AdmsnCanclFrm" autocomplete="off" class="form-group" action="">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default" style="<?echo $DisplyNone;?>">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-11" style="margin-bottom:0px;">
                        <strong>Admission Cancellation Request</strong>
                    </div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-2">
                        <? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("AdmsnCancelReqSave.php","#AdmsnCanclFrm","#DivFaculty","",".body_overlay","Session");'); ?>
                    </div>

                    <div class="form-group col-md-2" id="DivFaculty">
                        <?  select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("AdmsnCancelReqSave.php","#AdmsnCanclFrm","#DivCourse","",".body_overlay","Faculty")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="DivCourse">
                        <? select_course("","1","0","","form-control input-sm",$disabled,$ShowStudListFunc); ?>
                    </div>
                    <?if($_SESSION['CgId']==""){?>
                    <div class="col-md-4 form-group" id="DivCollege">
                        <? 
                        if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
                        {
                            $condition=" where CfFcId='$sel_faculty' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course')";
                        }
                        elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
                        {
                            $condition=" where CfFcId like '%|$sel_faculty|%' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course')";
                        }
                        select_college("1","","","form-control input-sm",$disabled," $condition ","",'ajax_combo3("AdmsnCancelReqSave.php","#AdmsnCanclFrm","#DivBranch","",".body_overlay","Course2")');

                        //select_college("1","","","form-control input-sm ",$disabled," where CgId='0'","",'ajax_combo3("AdmsnCancelReqSave.php","#AdmsnCanclFrm","#DivBranch","",".body_overlay","Course2")'); ?>
                    </div>
                    <?}?>

                    <div class="form-group col-md-2" id="DivBranch">
                        <? select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("AdmsnCancelReqSave.php","#AdmsnCanclFrm","#DivExam","",".body_overlay","Branch")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="DivExam">
                        <? select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("AdmsnCancelReqSave.php","#AdmsnCanclFrm","#StudentList","",".body_overlay","Exam")'); ?>
                    </div>
					<div class="col-md-1">
						 <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
					</div>
                    <div class="col-md-4">
                        <div style="margin-top:25px;">
                            <input class="form-control input-sm" name="myInput" id="myInput" type="text" placeholder="Enter PRN..." onkeyup='ajax_combo3("AdmsnCancelReqSave.php","#AdmsnCanclFrm","#SaveMsg","",".body_overlay","TextPrn")'>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
        <div id="StudentList" class="table_responsive abc"></div>
        <div id="SaveMsg"></div>
        <? 
            if($_SESSION['uniq_id']=='')
            {
                if($EmId!='')
                {
                ?> <script>ajax_combo3("AdmsnCancelReqSave.php", "#AdmsnCanclFrm","#StudentList","", ".body_overlay", "Exam");</script>
            <?  } 
            }?> 
    </div>
</form>
</body>
</html>