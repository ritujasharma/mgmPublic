<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];

$ShowStudListFunc='ajax_combo3("ResultStatSave.php","#ResultStat","#TdCollege","",".body_overlay","Course1")';
if($_SESSION['CgId']!="" or PARAM_CONFIG_MODE=='MUHS')
{
    $ShowStudListFunc='ajax_combo3("ResultStatSave.php","#ResultStat","#TdBranch","",".body_overlay","Course2")';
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
function CheckUncheck(RgNo)
{
   $('#HeldBck_'+RgNo).val('');
}
function ToPdf()
{
    document.getElementById("ResultStat").target = "_blank";
    document.ResultStat.action = "ResultStatTbl.php";
    document.ResultStat.submit();
}
</script>
</head>
<body>
<form method="post" name="ResultStat" id="ResultStat" autocomplete="off" class="form-group">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-10" style="margin-bottom:0px;">
                        <strong>Result Statistics Report</strong></div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-2">
                       <!-- <label>Report Type</label>
                        <select class="form-control input-sm" name="RptTyp" id="RptTyp">
                            <option value=''>Select</option>
                            <option value='COCLG'>Course -College Wise Report</option>
                            <option value='CO'>Course Wise Report</option>
                        </select> -->
                        <? SelectCodes($condition,"1","form-control input-sm","RepotType",'ajax_combo3("ResultStatSave.php","#ResultStat","#SaveMsg","",".body_overlay","RptDisplay")',"1","Report Type",'RptTyp');
                        ?>
                    </div>
                    <div class="form-group col-md-2">
                        <? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("ResultStatSave.php","#ResultStat","#TdExmName","",".body_overlay","Session");'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdExmName">
                        <? select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("ResultStatSave.php","#ResultStat","#TdFaculty","",".body_overlay","ExamName")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdFaculty">
                        <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("ResultStatSave.php","#ResultStat","#TdCourse","",".body_overlay","Faculty")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdCourse">
                        <? select_course("","1","0","","form-control input-sm",$disabled,$ShowStudListFunc); ?>
                    </div>

                    <?if($_SESSION['CgId']=="" and PARAM_CONFIG_MODE!='MUHS')
                    {
                        ?>
                        <div class="col-md-4 form-group" id="TdCollege">
                        <label style="padding-left:0;" class="control-label" for="textinput">College</label><span style="color:red"> *</span>
                            <?// select_college("1","","","form-control input-sm chosen",$disabled," where CgId='0'","",'ajax_combo3("ResultStatSave.php","#ResultStat","#TdBranch","",".body_overlay","Course2")'); 

                            select_college("1","","","form-control input-sm chosen","",$Condition,"",'ajax_combo3("ResultStatSave.php","#ResultStat","#TdBranch","",".body_overlay","Course2");',$compl,"1","",$IncludeCgCode,"","1");
                        
                            ?>
                        </div>
                        <? 
                    }?>

                    <div class="form-group col-md-2" id="TdBranch">
                        <? select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("ResultStatSave.php","#ResultStat","#TdExam","",".body_overlay","Branch")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdExam">
                        <? select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("ResultStatSave.php","#ResultStat","#StudentList","",".body_overlay","StuData")'); ?>
                    </div>

                    <div class="form-group col-md-1" id="SaveBtn">
                        <div style="margin-top:25px;">  
                            <input class="btn btn-primary btn-sm" type="button" name="btn_print" id="btn_print" value="Print" onclick='ToPdf();' style="width:100%;" disabled/>
                        </div>
                    </div>
                    <div class="col-md-1">
                     <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:25px; width:100%;" /></a>
                </div>
                </div>
            </div>
        </div>
        <div id="StudentList" class="table_responsive abc">
        </div>
        <div id="SaveMsg"></div>
        <input type="hidden" name="EndOfSeq" id="EndOfSeq" value="" /> 
    </div>
</form>
<script type="text/javascript">
    $(".chosen").chosen();
</script>
</body>
</html>