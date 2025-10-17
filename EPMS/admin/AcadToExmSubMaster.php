<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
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
    .body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: absolute;left: 0;top: 0;width: 100%;height: 170%;display: none;}
    .body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<script type="text/javascript">
function ToPdf()
{
    document.getElementById("AcadSub").target = "_blank";
    document.AcadSub.action = "AcadToExmSubMasterPdf.php";
    document.AcadSub.submit();
}
</script>
<script>
$(document).ready(function(){
    $("#myInput").on("keyup", function() {
        var value = $(this).val().toLowerCase();
        $("#myTable tbody tr").filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
        });
    });
});

function SaveAcadSub()
{
    ajax_combo3("AcadToExmSubMasterSave.php","#AcadSub","#SaveMsg","",".body_overlay","AcadSave");
}

function AcadSubEdit(edit_id)
{
    ajax_combo3("AcadSubMasterSave.php","#AcadSub","#AcadSubList","",".body_overlay","AcadEdit",edit_id);
}

function AcadSubDel(del_id)
{
    ajax_combo3("AcadSubMasterSave.php","#AcadSub","#AcadSubList","",".body_overlay","AcadDel",del_id);
}

function PrintAcadSub()
{
    document.AcadSub.action="AcadSubMasterPdf.php";
	return true;
}
</script>
<script src="../js/choosen.js"></script>
<script src="../js/JsFunctions.js"></script>
<link rel="stylesheet" href="../css/styles.css">

</head>
<body>
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<form method="post" name="AcadSub" id="AcadSub" autocomplete="off">
<div class="container-fluid">
<div class="panel panel-default">
<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><b>Academic Subject Details</b></div>
<div class="panel-body" style="background-color:#EEEEEE;">
<div class="row">
                       
    <div class="col-md-2" id="TdFac">
        <? select_faculty("","1","0","","form-control input-sm",$disabled,'ajax_combo3("AcadToExmSubMasterSave.php","#AcadSub","#TdCourse","",".body_overlay","AcadFac")','','AcadSelFaculty'); ?>
    </div>
    <div class="col-md-3" >
        <div id="TdCourse">
             <?select_course("where CfFcId='$AcadSelFaculty' and  IsAcadDept='1' and CoStat='1'","1",$required,$size," form-control input-sm chosen",$disabled,'ajax_combo3("AcadToExmSubMasterSave.php","#AcadSub","#TdDept","",".body_overlay","AcadCourse")',$label,'AcadCourse',$value,$compl,'1',$IsExam,$IsBoth,$IsLevel,$AllId,$AllLabel,$NoDept,'1',$selectAllActive,$multicheckbox);?>
        </div>
       
    </div>
    <div class="col-md-2 HideForMuhs" id="TdBranch">
        <? select_branch("1","","","form-control input-sm",""," and CfCoId='$AcadCourse' and PBrId='0'",'ajax_combo3("AcadToExmSubMasterSave.php","#AcadSub","#SaveMsg","",".body_overlay","EmptyField")',$label,'',$IsLabel,"EmptyField"); ?>
    </div>
    <div class="col-md-2" id="TdDept">
        <? select_dept($condition,"1","","","form-control input-sm chosen",$disabled,'ajax_combo3("AcadToExmSubMasterSave.php","#AcadSub","#AcadSubList","",".body_overlay","AcadDept")');
        ?>
    </div>
    <div class="col-md-3" id="AcSub">
        <?acad_sub($refresh,$required,$size,"form-control input-sm chosen",$disabled," where CfFacId='$AcadSelFaculty' and CfCoId='$AcadCourse' and DeptLvl='$sel_level' and DeptId='$sel_dept' ",$onclick,"Academic Subject",$name,$value,$compl);?>
    </div>
   
</div>
</div>
</div>
</div>
<div class="panel panel-default">
<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><b>Exam Subject Details</b></div>
<div class="panel-body" style="background-color:#EEEEEE;padding-top: 6px !important;padding-bottom: 6px !important;">
<div class="row">
                       
    <div class="col-md-2" id="">
        <? select_faculty("","1","0","","form-control input-sm",$disabled,'ajax_combo3("AcadToExmSubMasterSave.php","#AcadSub","#DivExmCourse","",".body_overlay","ExmFac")','','ExmSelFaculty'); 

        ?>
    </div>
    <div class="col-md-3" >
        <div id="DivExmCourse">
        <? select_course("where  CfFcId='$ExmSelFaculty' and CoStat='1'","1",$required,$size,"form-control input-sm chosen",$disabled,'ajax_combo3("AcadToExmSubMasterSave.php","#AcadSub","#DivExmSelBranch","",".body_overlay","ExmCourse")',"",'ExmSelCourse',$value,$compl,'',$IsExam,$IsBoth,$IsLevel,$AllId,$AllLabel,$NoDept,'1',$selectAllActive,$multicheckbox);
        ?>
        </div>
    </div>
    <div class="form-group col-md-2" id="DivExmSelBranch">
        <? select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("AcadToExmSubMasterSave.php","#AcadSub","#DivExmExam","",".body_overlay","Exmbranch")','','',''); ?>
    </div>
    <div class="form-group col-md-2" id="DivExmExam">
        <? select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("AcadToExmSubMasterSave.php","#AcadSub","#td_sub","",".body_overlay","cts_exams")'); ?>
    </div>
    <div class="col-md-1" style="padding-top:25px;"> 
        <input type="button" name="BtnSave" id="BtnSave" value="Save" class="btn btn-primary btn-sm" onclick="return SaveAcadSub();" style="width:100%;" />
    </div>
                        
    <div class="col-md-1" style="padding-top:25px;">
         <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="width:100%;" /></a>
    </div>
    <? if(PARAM_CONFIG_MODE=='MUHS'){?>
    <div class="col-md-1" style="padding-top:25px;">
            <input formtarget="_blank" type="submit" name="printBtn" id="printBtn" value="Print" class="btn btn-primary btn-sm" style="width:100%;" onclick="return ToPdf();" />
    </div>
    <? } ?>
</div>
</div>
</div>

<div class="container-fluid abc" id="AcadSubList">
    <? require("AcadToExmSubMasterTbl.php"); ?>
</div>
<div id="SaveMsg"></div>
</form>
</body>
</html>
<script type="text/javascript">
    $(".chosen").chosen();
</script><?
if(PARAM_CONFIG_MODE=='MUHS')
{?>
    <script> $('.HideForMuhs').hide();</script><?
}
