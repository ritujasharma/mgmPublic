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
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
    
</style>
<script>
function checkthis(ChkBoxId,TextId)
{
	var checkBox = document.getElementById(ChkBoxId);
	if (checkBox.checked == true){
		$("#"+TextId).prop("disabled",false);
	}else{
		$("#"+TextId).val("");
		$("#"+TextId).prop("disabled",true);
	}
}

function PrintPdf()
{
    document.getElementById("AssignAdmMode").target = "_blank";
    document.AssignAdmMode.action = "AssignAdmModePdf.php";
    document.AssignAdmMode.submit();
}
</script>
</head>
<body>
<form method="post" name="AssignAdmMode" id="AssignAdmMode" autocomplete="off" class="form-group" target="_blank" >
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-10" style="margin-bottom:0px;">
                        <strong>Assignment of Admission Mode</strong>
                    </div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-2" id="TdSession">
                        <? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("AssignAdmModeSave.php","#AssignAdmMode","#Res","",".body_overlay","Session");',"1"); ?>
                    </div>
                    <div class="form-group col-md-2" id="TdAdmMode">
                        <? SelectCodes("","1","form-control input-sm","AdmModeType",'return ajax_combo3("AssignAdmModeSave.php","#AssignAdmMode","#Res","",".body_overlay","FlushTextBoxes1");',$compl,"Admission Mode<font color='red'>*</font>","ADM_TYPE"); ?>
                    </div>
                    <div class="col-md-2 form-group" id="TdAdmLevel">
                        <? select_level("","1",$required,$size,"form-control input-sm",$disabled,'Admission Mode Level','AdmModeLevel',$AdmModeLevel,'ajax_combo3("AssignAdmModeSave.php","#AssignAdmMode","#TdAdmModeType","",".body_overlay","ShowAdmModeTyp");','1',$AllId,$multicheckbox,$IsLabel,$IsEduDets,$AllLabel,$sql); ?>
                    </div>
                    <div class="col-md-4 form-group" id="TdAdmModeType">
                        <? SelectAdmModeType($condition,$refresh,"form-control input-sm","AdmModeId",$onclick,'1',"Admission Mode Child") ?>
                    </div>
                    <div class="form-group col-md-2" id="TdFaculty">
                        <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("AssignAdmModeSave.php","#AssignAdmMode","#TdCourse","",".body_overlay","Faculty")',"","","","1"); ?>
                    </div>
                    <div class="form-group col-md-2" id="TdCourse">
                        <? select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("AssignAdmModeSave.php","#AssignAdmMode","#TdBranch","",".body_overlay","Course")',"","","","1"); ?>
                    </div>
                    <div class="form-group col-md-2" id="TdBranch">
                        <? select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("AssignAdmModeSave.php","#AssignAdmMode","#TdExam","",".body_overlay","Branch")',"","1"); ?>
                    </div>
                    <div class="form-group col-md-2" id="TdExam">
                        <? select_exam('1','1',$size,'form-control input-sm',$disabled,$condition,'ajax_combo3("AssignAdmModeSave.php","#AssignAdmMode","#Res","",".body_overlay","CheckSrnNo")','Exam','AdmEmSrNo',$IsLabel,'1',$multicheckbox,'EmSrNo');?>
                    </div>
                    <div class="form-group col-md-1" >
                        <input type="button" name="BtnAssign" id='BtnAssign' value="Save" onclick='ajax_combo3("AssignAdmModeSave.php","#AssignAdmMode","#Res","",".body_overlay","AssignClg")' class="btn btn-success btn-sm" style="margin-top:22px; width:100%;">
                    </div> 
                    <div class="form-group col-md-1" >
                        <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;"></a>
                    </div> 
                    <div class="form-group col-md-1" >
                        <input class="btn btn-primary btn-sm" onclick="return PrintPdf();" type="button" name="PrintPdf1" id="PrintPdf1" value="Print" style="margin-top:22px; width:100%;"/>
                    </div>
                </div>
            </div>
           
        </div>
    </div>
    <div id="ShowTbl"></div> <div id="Res"></div>
</form>

</body>
</html>
<script>
    $("#PrintPdf1").prop("disabled", true);
</script>