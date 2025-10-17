<?$ShowHeader='1';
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
</style>
<script type="text/javascript">
function UploadFile()
{
    $.ajax({
        url: "ApprvReqDupCertiSave.php?spcl_value=ApproveDupCerti",
        type: "POST",
        data:  new FormData(ApprvFrom),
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
<form method="post" name="ApprvFrom" id="ApprvFrom" autocomplete="off" class="form-group">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-10" style="margin-bottom:0px;">
                        <strong>Duplicate Certificate Approval</strong>
                    </div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-2">
                        <?SelectCodes($condition,"1","form-control input-sm","Req_Type",'ajax_combo3("ApprvReqDupCertiSave.php","#ApprvFrom", "#SaveMessage", "", ".body_overlay", "Req_Type")',"1","Document Type ","DUPCERTI","");?>
                    </div>
                    <div class="form-group col-md-2">
                       <? select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("ApprvReqDupCertiSave.php","#ApprvFrom","#SaveMessage","",".body_overlay","Session")',"1"); ?>
                    </div>
                    <div class="form-group col-md-2" id="DivFaculty">
                    	<? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("ApprvReqDupCertiSave.php","#ApprvFrom","#SaveMessage","",".body_overlay","Faculty")',"","","","1"); ?>
                    </div>
                    <div class="form-group col-md-3" id="DivCoLevel">
                        <label style="padding-left:0;" class="control-label" for="textinput">Course Level</label><span style="color:red"> *</span>
                        <? select_level("","1","","","form-control input-sm",$disabled,"","","",'ajax_combo3("ApprvReqDupCertiSave.php","#ApprvFrom","#DivCourse","",".body_overlay","CoLevel");',$compl,"","","1","1"); ?>
                    </div>
                    <div class="form-group col-md-3">
                        <label style="padding-left:0;" class="control-label" for="textinput">Course</label><span style="color:red"> *</span>
                        <div id="DivCourse">
                            <? select_course("","1","","","form-control input-sm",$disabled,'ajax_combo3("ApprvReqDupCertiSave.php","#ApprvFrom","#SaveMessage","",".body_overlay","Course");',"","","",$compl,$IsAcad,$IsExam,$IsBoth,"1",$AllId,$AllLabel,"1","1",$selectAllActive); ?>
                        </div>
                    </div>
                    <div class="form-group col-md-1">
                        <div style="margin-top:25px;">
                        <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" onclick='UploadFile()' style="width:100%;"/>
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