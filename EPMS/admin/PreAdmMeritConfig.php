<?php 
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
?>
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
function FuncDelete(Id)
{
    var del=confirm("Are you sure you want to delete?");
        if (del==true)
        {
            ajax_combo3("PreAdmMeritConfigSave.php","#AdmElg","#SaveMsg","",".body_overlay","Delete",Id)
        }
        else
        {
            exit();
        }
}
</script>
</head>
<body>
<form method="post" name="AdmElg" id="AdmElg" autocomplete="off" class="form-group" target="_blank" >
    <input type='hidden' name='IndexId' id='IndexId' value='-11'>
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-10" style="margin-bottom:0px;">
                        <strong>Pre Admission Merit Configuration</strong>
                    </div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-2">
                        <?php  select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("PreAdmMeritConfigSave.php","#AdmElg","#Res","",".body_overlay","Session");','1'); ?>
                    </div>
                    <div class="form-group col-md-2" id="TdFaculty">
                        <?php  select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("PreAdmMeritConfigSave.php","#AdmElg","#TdCourse","",".body_overlay","Faculty")','','','','1'); ?>
                    </div>
                    <div class="form-group col-md-2" id="TdCourse">
                        <?php  select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("PreAdmMeritConfigSave.php","#AdmElg","#TdBranch","",".body_overlay","Course")','','','','1'); ?>
                    </div>
                    <div class="form-group col-md-2" id="TdBranch">
                        <?php  select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("PreAdmMeritConfigSave.php","#AdmElg","#TdAdmMode","",".body_overlay","Branch")','','1'); ?>
                    </div>
                    <div class="form-group col-md-2" id="TdAdmMode">
                        <?php  SelectCodes("",$refresh,"form-control input-sm multiselect ","MeritMasterAdmMode",$onclick,'1','Admission Mode','ADM_TYPE',$disabled,''); ?>
                    </div>
                    <div class="form-group col-md-2" id="TdExam">
                        <? select_exam('1','1',$size,'form-control input-sm',$disabled,' and EmId=0','ajax_combo3("PreAdmMeritConfigSave.php","#AdmElg","#DivGrp","",".body_overlay","CheckSrnNo")','Exam','AdmEmSrNo',$IsLabel,'1',$multicheckbox,'EmSrNo');?>
                    </div>
                </div>
                <div class="row" id="DivQualification" style='margin-top:20px;'>
                    <div class="form-group col-md-2" id="DivGrp">
                        <label for="SelQual">Select Qualification Group</label>
                        <select name="MeritMasterGrpCode" id="MeritMasterGrpCode" class="form-control input-sm" onchange='ajax_combo3("PreAdmMeritConfigSave.php","#AdmElg","#QualComboBox","",".body_overlay","ShowQualifications")'>
                            <option value="">Select</option>
                        </select>
                    </div>
                    <div class="form-group col-md-4" id="QualComboBox">
                    <label for="Qualifications">Select Qualification</label>
                        <select name="Qualifications[]" id="QualificationsId" class="form-control input-sm" multiple>
                            <option value="NA">Not Available</option>
                        </select>
                    </div>
                    <div class="form-group col-md-2" id="TieComboBox">
                        <?php  SelectCodes("",'',"form-control input-sm","TieId",'',$compl,'Select Tie','TieMast',$disabled,''); ?>
                    </div>
                    <div class="form-group col-md-2" id="PercentsBox">
                        <label>Marks %</labeL>
                        <input type="number" class="form-control input-sm" name="MarksPercent" id="MarksPercent">
                    </div>
                    <div class="form-group col-md-1" id="SaveBtn">
                        <div style="margin-top:25px;">  
                            <input class="btn btn-primary btn-sm" type="button" name="AdmElg_btn_save" id="AdmElg_btn_save" value="Save" onclick='ajax_combo3("PreAdmMeritConfigSave.php","#AdmElg","#SaveMsg","",".body_overlay","SaveMeritConfig")' style="width:100%;"/>
                        </div>
                    </div>
                    <div class="col-md-1 form-group">
                            <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:25px; width:100%;" /></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="Res">

    </div>
    <div id="SaveMsg">

    </div>
</form>
</body>
</html>