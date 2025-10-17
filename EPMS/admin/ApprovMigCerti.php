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
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
    .modal-dialog{left: 0px!important;}
</style>
<script type="text/javascript">
function UploadMigCertiFile()
{
    $.ajax({
        url: "ApprovMigCertiSave.php?spcl_value=ApprvMig",
        type: "POST",
        data:  new FormData(MigApprvFrom),
        contentType: false,
        processData:false,
        beforeSend: function() {
            $(".body_overlay").show();
        },
        success: function(response) {
            $("#SaveMessage").html(response);
            $(".body_overlay").hide();
        }           
    });
}

//To Check Whether Image Is Selected On Click Of Browse Button...
function CheckUploaded(objFileInput, LabelId,ImgName)
{
    if(objFileInput.files[0])
    {
        $("#"+LabelId).css("color", "green");
        ///alert(objFileInput.files[0].name);
        ///$("#"+LabelId).html("<a href='"+objFileInput.files[0].name+"'>"+objFileInput.files[0].name+"</a>");
        $("#"+ImgName).html(objFileInput.files[0].name);
    }
    else
    {
        return false;
    }
}
</script>
</head>
<body>
<form method="post" name="MigApprvFrom" id="MigApprvFrom" autocomplete="off" class="form-group">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-10" style="margin-bottom:0px;">
                        <strong>Migration Certificate Approval</strong>
                    </div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-2">
                        <?  ///$condition=" and CdId IN('5','6')";
                            $condition=" and CdId IN('3')";
                            SelectCodes($condition,"1","form-control input-sm","TcLc_Type",'ajax_combo3("ApprovMigCertiSave.php","#MigApprvFrom", "#SaveMessage", "", ".body_overlay", "TcLc_Type")',"1","Document Type ","TcLc","");
                        ?>
                    </div>
                	<div class="form-group col-md-2">
                       <? select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("ApprovMigCertiSave.php","#MigApprvFrom","#SaveMessage","",".body_overlay","Session")',"1"); ?>
                    </div>
                    <div class="form-group col-md-2" id="DivFaculty">
                    	<? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("ApprovMigCertiSave.php","#MigApprvFrom","#SaveMessage","",".body_overlay","Faculty")',"","","","1"); ?>
                    </div>
                    <div class="form-group col-md-3" id="DivCoLevel">
                        <label style="padding-left:0;" class="control-label" for="textinput">Course Level</label><span style="color:red"> *</span>
                        <? select_level("","1","","","form-control input-sm",$disabled,"","","",'ajax_combo3("ApprovMigCertiSave.php","#MigApprvFrom","#DivCourse","",".body_overlay","CoLevel");',$compl,"","","1","1"); ?>
                    </div>
                    <div class="form-group col-md-3">
                        <label style="padding-left:0;" class="control-label" for="textinput">Course</label><span style="color:red"> *</span>
                        <div id="DivCourse">
                            <? select_course("","1","","","form-control input-sm",$disabled,'ajax_combo3("ApprovMigCertiSave.php","#MigApprvFrom","#DivCollege","",".body_overlay","Course");',"","","",$compl,$IsAcad,$IsExam,$IsBoth,"1",$AllId,$AllLabel,"1","1",$selectAllActive); ?>
                        </div>
                    </div>
                    <? if($_SESSION['CgId']==''){?>
                        <div class="form-group col-md-4">
                            <label style="padding-left:0;" class="control-label" for="textinput">Source College</label><span style="color:red"> *</span>
                            <div id="DivCollege">
                            <?
                                $Condition=" where CfFcId like '%$sel_faculty%'";
                                select_college("1","","","form-control input-sm chosen","",$Condition,"",'ajax_combo3("ApprovMigCertiSave.php","#MigApprvFrom","#ShowStudList","",".body_overlay","ShowStudList");',$compl,$AllId,$AllLabel,$IncludeCgCode,"","1");
                            ?>
                            </div>
                        </div>
                    <?}?>
                    <!-- <div class="col-md-2">
                        <label style="padding-left:0;" class="control-label" for="textinput">Approve Status</label><span style="color:red"> *</span>
                        <? ///SelectCodes("","1","form-control input-sm","ApproveStat",'ajax_combo3("ApplyTcLcVerifySave.php","#MigApprvFrom","#ShowStudList","",".body_overlay","ShowStudList");',$compl,"","StudAppr"); ?>
                    </div> -->
                    <div class="form-group col-md-1">
                        <div style="margin-top:25px;">
                        <!-- <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" onclick='ajax_combo3("ApprovMigCertiSave.php","#MigApprvFrom","#SaveMessage","",".body_overlay","ApprvTcLc")' style="width:100%;"/> -->

                        <input class="btn btn-primary btn-sm" type="button" name="btn_apprv" id="btn_apprv" value="Approve" onclick='UploadMigCertiFile()' style="width:100%;"/>
                        </div>
                    </div>
                    <div class="form-group col-md-1">
                        <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:25px; width:100%;" /></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="ShowStudList"  class="table-responsive abc"></div>
    <div id="SaveMessage"></div>   
</form>
<script type="text/javascript">
    $(".chosen").chosen();
</script>
</body>
</html>