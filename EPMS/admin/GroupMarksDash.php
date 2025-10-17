<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$CgId=$_SESSION['CgId'];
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
    .Print{
	border: none;
    background-color: #f5f5f5;
	float: right;
	font-size: 20px;
	}
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<script>
function ToPdf()
{
    document.getElementById("GrpMarksDashboard").target = "_blank";
    document.GrpMarksDashboard.action = "GroupMarksDashPdf.php";
    document.GrpMarksDashboard.submit();
}

function ToExcel()
{
    document.getElementById("GrpMarksDashboard").target = "_blank";
    document.GrpMarksDashboard.action = "GroupMarksDashExl.php";
    document.GrpMarksDashboard.submit();
}

function ToAllExcel()
{
    document.getElementById("GrpMarksDashboard").target = "_blank";
    document.GrpMarksDashboard.action = "GroupMarksDashExl.php?ModeOfData=All";
    document.GrpMarksDashboard.submit();
}

</script>
</head>
<body>
<form method="post" name="GrpMarksDashboard" id="GrpMarksDashboard" autocomplete="off" class="form-group" action="GroupMarksDashExl.php">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-12" style="margin-bottom:0px;">
                        <strong>Group Subject Marks Dashboard</strong>
                        <button  class="Print" name="Entpdf" id="Entpdf"  onclick='ToPdf();' style="float: right; "><i class="fa fa-file-pdf-o" aria-hidden="true" title="PDF" style="color:red;"></i></button>
                    </div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-2">
                        <? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("GroupMarksDashSave.php","#GrpMarksDashboard","#TdExmName","",".body_overlay","Session");'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdExmName">
                        <? select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("GroupMarksDashSave.php","#GrpMarksDashboard","#TdFaculty","",".body_overlay","ExamName")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdFaculty">
                        <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("GroupMarksDashSave.php","#GrpMarksDashboard","#TdCourse","",".body_overlay","Faculty")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdCourse">
                        <? select_course("","1","0","","form-control input-sm",$disabled,$ShowStudListFunc); ?>
                    </div>

                    <?if($_SESSION['CgId']==""){?>
                    <div class="col-md-4 form-group" id="TdCollege">
						<? select_college("1","","","form-control input-sm chosen",$disabled," where CgId='0'","",'ajax_combo3("GroupMarksDashSave.php","#GrpMarksDashboard","#TdBranch","",".body_overlay","Course2")','','','','1'); ?>
                    </div>
                    <?}?>

                    <div class="form-group col-md-2" id="TdBranch">
                        <? select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("GroupMarksDashSave.php","#GrpMarksDashboard","#TdExam","",".body_overlay","Branch")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdExam">
                        <? select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("GroupMarksDashSave.php","#GrpMarksDashboard","#TdGroup","",".body_overlay","TdGroup")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdGroup">
                        <?
                            $sqlFetch="select OpCode,OpGrpName from EsOptions where OpEmId='$EmId' and OpStrId='$sel_branch'";
                            $ResFetch=fexecute($sqlFetch);
                        ?>
                        <label>Subject Group</label>
                        <select name="GrpNameSelect" id="GrpNameSelect" class="form-control input-sm" onchange='return ajax_combo3("GroupMarksDashSave.php","#GrpMarksDashboard","#StudentMarksList","",".body_overlay","Exam") '>
                            <option value="">Select</option>
                            <? while ($FetchData=farray_fetch($ResFetch)) 
                            {extract($FetchData);
                                ?>
                            <option value="<?echo $OpCode; ?>"><? echo $OpGrpName; ?></option>
                            <? }?>
                        </select>
                    </div>
                    <div class="form-group col-md-1" id="SaveBtn">
                        <div style="margin-top:25px;">  
                            <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Excel"  onclick='ToExcel();' style="width:100%;"/>
                        </div>
                    </div>
                    <div class="form-group col-md-2" id="SaveBtnAll" style="display:none;">
                        <div style="margin-top:25px;">  
                            <input class="btn btn-primary btn-sm" type="button" name="btn_all_save" id="btn_all_save" value="All College Excel"  onclick='ToAllExcel();' style="width:100%;"/>
                        </div>
                    </div>
                    <div class="form-group col-md-1">
                        <div style="margin-top:25px;">
                            <button style="width:100%;" class="btn btn-danger btn-sm" type="button" name="BtnBack" onclick="window.location.assign('univ_home.php');">Back</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="StudentMarksList" class="table_responsive abc">
    </div>
    <div id="SaveMsg"></div>
    <input type="hidden" name="EndOfSeq" id="EndOfSeq" value="" /> 
</form>
<script type="text/javascript">
    $(".chosen").chosen();
</script>
</body>
</html>
<?php 
$user = $_SESSION['UsrRoleId'];
if ($user == 'R2') 
{
    ?>
    <script type="text/javascript">$('#SaveBtnAll').show();</script>
    <?php
}
 ?>