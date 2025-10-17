<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
$ShowStudListFunc='ajax_combo3("ClgStudAttendSave.php","#StudAttend","#TdCollege","",".body_overlay","Course1")';
if($_SESSION['CgId']!="")
{
    $ShowStudListFunc='ajax_combo3("ClgStudAttendSave.php","#StudAttend","#TdBranch","",".body_overlay","Course2")';
}
?>
<html>
<head>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
<style type="text/css">
table thead tr th {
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
function SubAttendDoThis()
{
	var button = document.getElementById('toggle2');

	if(button.value == 'Select All'){
		button.value = 'Deselect All';
		$(".AllSub").prop("checked", true);
		$(".AllSubT").val("100.00");
	}
	else{
		button.value = 'Select All';
		$(".AllSub").prop("checked", false);
        $(".AllSubT").val("0.00");
	}
}

function ThAttendDoThis()
{
	var button = document.getElementById('toggle');

	if(button.value == 'Select All'){
		button.value = 'Deselect All';
		$(".AllTh").prop("checked", true);
		$(".AllThT").val("100.00");
	}
	else{
		button.value = 'Select All';
		$(".AllTh").prop("checked", false);
        $(".AllThT").val("0.00");
	}
}

function PrAttendDoThis()
{
	var button = document.getElementById('toggle1');

	if(button.value == 'Select All'){
		button.value = 'Deselect All';
		$(".AllPr").prop("checked", true);
		$(".AllPrT").val("100.00");
	}
	else{
		button.value = 'Select All';
		$(".AllPr").prop("checked", false);
        $(".AllPrT").val("0.00");
	}
}

function ExportAtnd()
{
    document.StudAttend.action="ClgStudAttendXl.php";
    document.getElementById("StudAttend").submit();
}
function PrintAtnd()
{
    document.StudAttend.action="BlockAttendanceEntryPrint.php";
    document.getElementById("StudAttend").submit();
}
function PaperAtnd()
{
    <?
    if (BLOCK_ATTENDANCE=='HBSU_ATT') 
    {?>
        document.StudAttend.action="PaperWiseAttendance_hbsu.php";
    <?}if (BLOCK_ATTENDANCE=='RAM_ATT') 
    {?>
        document.StudAttend.action="PaperWiseAttendance.php";
   <? }
   elseif (BLOCK_ATTENDANCE=='YCMOU_ATT') 
   {
        ?>
        document.StudAttend.action="PaperWiseAttendance.php";
        <?
   }
    ?>
    
    document.getElementById("StudAttend").submit();
}
function PaperAtndSeating()
{
    document.StudAttend.action="BlockAttendanceSeating.php";
    document.getElementById("StudAttend").submit();
}
function StuAtnd()
{
    document.StudAttend.action="PaperWiseStuAttendance.php";
    document.getElementById("StudAttend").submit();
}
</script>
</head>
<body>
<form method="post" name="StudAttend" id="StudAttend" autocomplete="off" class="form-group" target="_blank">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <!-- <div class="row">
                    <div class="form-group col-md-8" style="margin-bottom:0px;"> -->
                        <strong>Examination Attendance List</strong>
                        <span style="float: right;">
                        <input class="btn btn-primary btn-xs" onclick="return PaperAtndSeating();" formtarget="_blank" type="button" name="btn_ppr" id="btn_ppr" value="Seating Arrangement" />
                        <input class="btn btn-primary btn-xs" onclick="return PaperAtnd();" formtarget="_blank" type="button" name="btn_ppr" id="btn_ppr" value="Paper Wise Attendance Sheet" />
                        <input class="btn btn-primary btn-xs" onclick="return StuAtnd();" formtarget="_blank" type="button" name="btn_stu" id="btn_stu" value="Student Attendance Sheet" />
                        <input class="btn btn-primary btn-xs" onclick="return PrintAtnd();" formtarget="_blank" type="button" name="btn_print" id="btn_print" value="Print" disabled/>
                        </span>
                    <!-- </div> -->
                    <!-- <div class="form-group col-md-3" style="margin-bottom:0px;">
                        <input class="btn btn-primary btn-xs" onclick="return ExportAtnd();" formtarget="_blank" type="button" name="btn_xl" id="btn_xl" value="Export Low Attendance Report" style="width:100%;" disabled/>
                    </div>
                    <div class="form-group col-md-1" style="margin-bottom:0px;">
                        <input class="btn btn-primary btn-xs" onclick="return PrintAtnd();" formtarget="_blank" type="button" name="btn_print" id="btn_print" value="Print" style="width:100%;" disabled/>
                    </div> 
                </div>-->
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-2">
                        <? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("BlockAttendanceEntrySave.php","#StudAttend","#TdExmName","",".body_overlay","Session");'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdExmName">
                        <? select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("BlockAttendanceEntrySave.php","#StudAttend","#TdFaculty","",".body_overlay","ExamName")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdFaculty">
                        <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("BlockAttendanceEntrySave.php","#StudAttend","#TdCourse","",".body_overlay","Faculty")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdCourse">
                        <? select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("ClgStudAttendSave.php","#StudAttend","#TdCollege","",".body_overlay","Course1")'); ?>
                    </div>

                    <?if($_SESSION['CgId']==""){?>
                    <div class="col-md-4 form-group" id="TdCollege">
						<? select_center("1","0","","form-control input-sm chosen","","  where CgId IN(SELECT distinct(CenterId) from CtAssign_student_th where EntryStat='1' and ExmId='$ExmId' and SnNo='$sel_session' )",'ajax_combo3("BlockAttendanceEntrySave.php","#StudAttend","#TdBranch","",".body_overlay","Course2")'); ?>
                    </div>
                    <?}?>

                    <div class="form-group col-md-2" id="TdBranch">
                        <? select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("BlockAttendanceEntrySave.php","#StudAttend","#TdExam","",".body_overlay","Branch")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdExam">
                        <? select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("BlockAttendanceEntrySave.php","#StudAttend","#TdSubject","",".body_overlay","Exam")'); ?>
                    </div>

                    <div class="form-group col-md-3" id="TdSubject">
                        <? select_subject("1","","","form-control input-sm",$disabled,"",'ajax_combo3("BlockAttendanceEntrySave.php","#StudAttend","#StudentAttendList","",".body_overlay","ShowStudList")'); ?>
                    </div>
                    <div class="col-md-3 form-group" id="PaperId">   
                    <label>Paper</label>
                    <?
                    $EsId_Part=get_val("select EsId from ". TABLE_EXAMSUB ." where EsType='E' and EsParent='$sel_subject' and EsThPr='EX' and EsEmId='$EmId' and EntryStat='1'","EsId");
                    $EsId_Th=get_val("select EsId from ". TABLE_EXAMSUB ." where EsEmId='$EmId' and EsParent='$EsId_Part' and EsThPr='TH' and EsType='H' and EntryStat='1'","EsId");
                    $sql_paper="select * from ". TABLE_EXAMSUB ." where EsEmId='$EmId' and EsType='P' and EsParent='$EsId_Th' and EntryStat='1'";
                    $PaperCount=get_val("select count(*) as PCount from ". TABLE_EXAMSUB ." where EsEmId='$EmId' and EsType='P' and EsParent='$EsId_Th' and EntryStat='1'","PCount");
                    sel_property("sel_paper",$sql_paper,"EsId","EsName",$sel_paper,"0","0","","form-control input-sm",$disabled);  
                    ?>
                    </div>  
                    <div class="form-group col-md-1" id="SaveBtn">
                        <div style="margin-top:25px;">  
                            <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" onclick='ajax_combo3("BlockAttendanceEntrySave.php","#StudAttend","#SaveMsg","",".body_overlay","SaveAttendance")' style="width:100%;"/>
                        </div>
                    </div>
                    <div class="form-group col-md-1">
                        <div style="margin-top:25px;">
                            <input style="width:100%;" class="btn btn-danger btn-sm" type="button" name="BtnBack" onclick="window.location.assign('univ_home.php');" value="Back">
                        </div>
                    </div>
                </div>
            </div>
        </div>
		<div id="SaveMsg"></div>
        <div id="StudentAttendList" class="table_responsive abc">
            <? //require("ClgStudAttendTbl.php"); ?>
        </div>
    </div>
</form>
<script type="text/javascript">
    $(".chosen").chosen();
</script>
</body>
</html>