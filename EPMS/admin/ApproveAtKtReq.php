<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
$login_id=$_SESSION['login_id'];
$role_id=$_SESSION['Role'];
$RId = get_val("select id from RoleMaster where role_id='$role_id' limit 1","id");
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
function UploadAtKtFile()
{
    $.ajax({
        url: "ApproveAtKtReqSave.php?spcl_value=ApprvAtKt",
        type: "POST",
        data:  new FormData(AtKtApprvFrom),
        contentType: false,
        processData:false,
        beforeSend: function() {
            $(".body_overlay").show();
        },
        success: function(response) {
            $("#SaveMsg").html(response);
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

$(document).on("click", ".ModalDocumentViewer", function () 
{
    var Path = $(this).data('id');
    var DocumentName = $(this).data('prod-id');
    jQuery('embed#Show').attr('src', Path);
    $('p#Title').text(DocumentName)
});
</script>
</head>
<body>
<form method="post" name="AtKtApprvFrom" id="AtKtApprvFrom" autocomplete="off" class="form-group">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-10" style="margin-bottom:0px;">
                        <strong>ATKT Request Approval</strong>
                    </div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="col-md-3 form-group" id="DivSession">
                    <?
                        select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("ApproveAtKtReqSave.php","#AtKtApprvFrom","#DivExamination","",".body_overlay","Session")',"1");
                    ?>
                    </div>
                    
                    <div class="col-md-3 form-group" id="DivExamination">
                    <? 
                        select_exm_def("1","1",$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("ApproveAtKtReqSave.php","#AtKtApprvFrom","#DivCenter","",".body_overlay","Examination")',"","1");
                    ?>
                    </div>
                    <div class="col-md-3 form-group" id="DivFaculty">
                    <?
                        select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("ApproveAtKtReqSave.php","#AtKtApprvFrom","#DivCourse","",".body_overlay","Faculty")',"","","","1");
                    ?>
                    </div>

                    <div class="col-md-3 form-group" id="DivCourse">
                    <?
                        select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("ApproveAtKtReqSave.php","#AtKtApprvFrom","#DivBranch","",".body_overlay","Course")',"","","","1");
                    ?>
                    </div>

                    <div class="col-md-3 form-group" id="DivBranch">
                    <?
                        select_branch("1","","0","form-control input-sm",$disabled,"",'ajax_combo3("ApproveAtKtReqSave.php","#AtKtApprvFrom","#DivExam","",".body_overlay","Branch")',"","1");
                    ?>
                    </div>

                    <div class="col-md-3 form-group" id="DivExam">
                    <?
                        select_exam("1","","","form-control input-sm","","",'ajax_combo3("ApproveAtKtReqSave.php","#AtKtApprvFrom","#SaveMsg","",".body_overlay","Exam")',"","","","1");
                    ?>
                    </div>

                    <div class="col-md-2">
                        <label style="padding-left:0;" class="control-label" for="textinput">Approve Status</label><span style="color:red"> *</span>
                        <? SelectCodes("","1","form-control input-sm","ApproveStat",'ajax_combo3("ApproveAtKtReqSave.php","#AtKtApprvFrom","#ShowAtKtReqList","",".body_overlay","ShowList");',$compl,"","StudAppr"); ?>
                    </div>

                    <div class="form-group col-md-1" id="btn_apprv">
                        <div style="margin-top:25px;">
                        <!-- <input class="btn btn-primary btn-sm" type="button" name="btn_apprv" id="btn_apprv" value="Approve" onclick='ajax_combo3("ApproveAtKtReqSave.php","#AtKtApprvFrom","#SaveMsg","",".body_overlay","ApprvAtKt")' style="width:100%;"/> -->
                        <input class="btn btn-primary btn-sm" type="button" name="btn_apprv"  value="Approve" onclick='UploadAtKtFile()' style="width:100%;"/>
                        </div>
                    </div>
                    <div class="form-group col-md-1">
                        <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:25px; width:100%;" /></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="ShowAtKtReqList"  class="table-responsive abc"></div>
    <div id="SaveMsg"></div>
    <div id="ModalView" class="modal fade" role="dialog">
        <div class="modal-dialog" style="left:auto !important; width:80% !important; height:70% !important; padding-top:0px;">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title"><p id="Title" style="margin-bottom:0px;"></p></h4>
                </div>
                <div class="modal-body">
                    <embed scr="" id='Show' frameborder="0" width="100%" height="100%"/>
                </div>  
            </div> 
        </div>
    </div>   
</form>
<script type="text/javascript">
    $(".chosen").chosen();
</script>
<script>
$(".abc").hide();
$("#Entpdf").prop("disabled", true);
///$("#btn_apprv").prop("disabled", true);
$("#btn_apprv").hide();
</script>
</body>
</html>