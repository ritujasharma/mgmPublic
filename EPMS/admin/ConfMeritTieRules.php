<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$MCaptSchmId=base64_decode($_REQUEST['A']);
$MCaptSchmName=get_val("select MCaptSchmName from MarkCaptSchmMaster where MCaptSchmId='$MCaptSchmId' limit 1","MCaptSchmName");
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
<script type="text/javascript">
function ToPdf()
{
    // document.getElementById("ConfMeritTieRules").target = "_blank";
    // document.ConfMeritTieRules.action = "ConfMeritTieRulesPdf.php";
    // document.ConfMeritTieRules.submit();
}
</script>
</head>
<body>
<form method="post" name="ConfMeritTieRules" id="ConfMeritTieRules" autocomplete="off">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <!-- Start Define Schema Master -->
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Configure Merit Tie Rules</strong>
                <!-- <button name="Entpdf" id="Entpdf"  onclick='ToPdf();' style="float: right;background-color: #ececec; border: #ededed;" disabled><i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red; height: 15px; font-size: 18px; float: right;"></i></button> -->
            </div>
            <div class="panel-body" style="background-color:#eeeeee; font-size:14px !important;">
                <div class="row">
                    <div class="col-md-4">
                        <label style="padding-left:0;" class="control-label" for="textinput">Schema</label><span style="color:red"> *</span>
                        <? SelectMarkCaptSchema($condition,"1","form-control input-sm","MCaptSchmId",'ajax_combo3("ConfMeritTieRulesSave.php","#ConfMeritTieRules","#DivUniversity","",".body_overlay","Schema")'); ?>
                    </div>

                    <div class="col-md-2">
                        <label style="padding-left:0;" class="control-label" for="textinput">University</label><span style="color:red"> *</span>
                        <div id="DivUniversity">
                            <? SelectCodes(" and CdId in (select distinct(QualUniType) from MarkCaptQualMaster where MCaptSchmId='$MCaptSchmId')","1","form-control input-sm","QualUniType",'ajax_combo3("ConfMeritTieRulesSave.php","#ConfMeritTieRules","#DivQualification","",".body_overlay","University")',$compl,"","PRE_UNI"); ?>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <label style="padding-left:0;" class="control-label" for="textinput">Qualification</label><span style="color:red"> *</span>
                        <div id="DivQualification">
                            <? SelectMarkCaptQualification(" and MCaptSchmId='$MCaptSchmId' and QualUniType='$QualUniType'","1","form-control input-sm","QualId",'ajax_combo3("ConfMeritTieRulesSave.php","#ConfMeritTieRules","#DivTieType","",".body_overlay","Qualification")'); ?>
                        </div>
                    </div>

                    <div class="col-md-2">
                        <label style="padding-left:0;" class="control-label" for="textinput">Tie Type</label><span style="color:red"> *</span>
                        <div id="DivTieType">
                            <? SelectCodes("","1","form-control input-sm","TieType",'ajax_combo3("ConfMeritTieRulesSave.php","#ConfMeritTieRules","#DivTieRule","",".body_overlay","TieType")',$compl,"","TieType"); ?>
                        </div>
                    </div>
                </div>
                
                <div class="row" style="padding-top:15px;">
                    <div class="col-md-2">
                        <label style="padding-left:0;" class="control-label" for="textinput">Tie Rule</label><span style="color:red"> *</span>
                        <div id="DivTieRule">
                            <? SelectCodes("","1","form-control input-sm","TieRule",'ajax_combo3("ConfMeritTieRulesSave.php","#ConfMeritTieRules","#DivExam","",".body_overlay","TieRule")',$compl,"","TieRule"); ?>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <label style="padding-left:0;" class="control-label" for="textinput">Exam</label><span style="color:red"> *</span>
                        <div id="DivExam">
                            <select id="TieOn" name="TieOn[]" class="form-control input-sm" multiple style="height:70px;">
                                <?
                                $Sql="SELECT ExmId, ExmName FROM `MarkCaptExmMaster` where ExmStat='1' and EntryStat='E' and MCaptSchmId='$MCaptSchmId' and QualId='$QualId'";
                                $Res=fexecute($Sql);
                                while($Get=farray_fetch($Res))
                                {
                                    extract($Get);
                                    ?><option value="<? echo $ExmId; ?>"><? echo $ExmName; ?></option><?
                                }
                                ?>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-2">
                        <label style="padding-left:0;" class="control-label" for="textinput">Weightage (%)</label><span style="color:red"> *</span>
                        <input class="form-control input-sm" type="text" id="TieWeight" name="TieWeight" />
                    </div>

                    <div class="col-md-2">
                        <label style="padding-left:0;" class="control-label" for="textinput">Active Status</label><span style="color:red"> *</span>
                        <? select_yesno("","AdmMeritStat","AdmMeritStat",$disabled,$onclick); ?>
                    </div>

                    <div class="col-md-1">
                        <input type="button" class="btn btn-primary btn-sm" name="BtnSave" id="BtnSave" onclick='ajax_combo3("ConfMeritTieRulesSave.php","#ConfMeritTieRules","#SaveMessage","",".body_overlay","SaveMeritTieRules");' value="Save" style="width:100%; margin-top:22px;" />
                    </div>

                    <div class="col-md-1">
                        <a href="DefMarksCapSchema.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
                    </div>
                </div>

                <!-- <div class="row" style="padding-top:15px;">  
                </div> -->
            </div>
        </div>
        <!-- End Define Schema Master -->

        <div id="ShowSchemaList" class="table-responsive">
            <? require("ConfMeritTieRulesTbl.php"); ?>
        </div>
    </div>
    <div id="SaveMessage"></div>
</form>
<script>
    $("#MCaptSchmId").val("<? echo $MCaptSchmId; ?>");
</script>
</body>
</html>