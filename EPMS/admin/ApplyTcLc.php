<?
$ShowHeader='1';
$ShowFooter='1';
require("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
$sturoleid=$_SESSION['sturoleid'];
$UniqId=$_SESSION['uniq_id'];

$StuId = base64_decode($_REQUEST['A']);
$TcLc_Type = base64_decode($_REQUEST['B']);
$sel_faculty = base64_decode($_REQUEST['C']);
$m_sel_course = base64_decode($_REQUEST['D']);
$sel_branch = base64_decode($_REQUEST['E']);
$EmId = base64_decode($_REQUEST['F']);
  
//$sql = "SELECT * from ".TABLE_ICRREGN." where uniq_id ='$UniqId' and StuId='$StuId' limit 1";
$sql = "SELECT * from ".TABLE_ICRREGN." where uniq_id ='$UniqId' limit 1";
$res = fexecute($sql);
$row=farray_fetch($res);
//extract($row);
$StuFormNo = $row['FormNo'];
$StuEmId = $row['EmId'];
$CfCoId = $row['CfCoId'];
$CfFcId = $row['CfFcId'];
$CgId = $row['CgId'];
$StuId = $row['StuId'];
$RgNo = $row['RgNo'];

$CfBrId=get_val("select CfBrId from Exams where EmId='$StuEmId' limit 1","CfBrId");
if ($CfCoId!='') 
{
    $ArrCourse = explode("|",$CfCoId);
}
if ($CfFcId!='') 
{
    $ArrFaculty = explode("|",$CfFcId);
}
if ($CfBrId!='') 
{
    $ArrBranch = explode("|",$CfBrId);
}  

$SqlFetchData="select * from CtStuWrkFlwElgMaster where RgNo='$RgNo'  and ElgStat='1' order by ElgId DESC";
$ResSqlFetchData = fexecute($SqlFetchData);
$DataFetchData=farray_fetch($ResSqlFetchData);
$EmId=$DataFetchData['EmId'];

$FcId=GetMasterName(Faculty,$CfFcId);
$EmName=GetEmName($EmId);
$CfCoId=GetCfCoId($EmId);
$CfBrId=GetCfBrId($EmId);
$CoName=GetMasterName('Courses',$CfCoId);
$BrName=GetMasterName('branch',$CfBrId);


?>
<html>
<head>
<style type="text/css">
    label{font-size: 12px!important;}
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
    .document_table tr>th{padding: 4px!important;}
    .document_table tr>th,td{font-size: 12px!important;}
    .modal-dialog{left: 0px!important;}
</style>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
<script>
function UploadTcLc(){
    $.ajax({
        url: "ApplyTcLcSave.php?spcl_value=ApplyTcLc",
        type: "POST",
        data:  new FormData(TcLcForm),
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

function UploadDoc(){
    $.ajax({
        url: "ApplyTcLcSave.php?spcl_value=UploadDoc",
        type: "POST",
        data:  new FormData(TcLcForm),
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

$(document).on("click", ".ModalDocumentViewer", function () {
            var Path = $(this).data('id');
            var DocumentName = $(this).data('prod-id');
            jQuery('embed#Show').attr('src', Path);
            $('p#Title').text(DocumentName)
        });
</script>
</head>
<body>
    <form method="post" name="TcLcForm" id="TcLcForm" enctype="multipart/form-data" autocomplete="off">
        <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
        <div class="container-fluid">
            <div class="panel panel-default">
                <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                    <div class="row">
                        <div class="form-group col-md-12" style="margin-bottom:0px;">
                            <strong>Apply For TC | LC | MC</strong>
                        </div>
                    </div>
                </div>
                <div class="panel-body" style="background-color:#eeeeee;">
                    <div class="row">
                        <div class="form-group col-md-3">
                            <label>Faculty</label>
                            <input type="hidden" class="form-control input-sm" name="sel_faculty" value="<?echo $CfFcId;?>" readonly/>
                            <input type="text" class="form-control input-sm" value="<?echo $FcId;?>" readonly/>
                        </div>
                        <div class="form-group col-md-3">
                                <label><?php echo $CourseCaption; ?></label>
                                <input type="hidden" class="form-control input-sm" name="sel_course" value="<?echo $CfCoId;?>" readonly/>
                                <input type="text" class="form-control input-sm" value="<?echo $CoName;?>" readonly/>
                        </div>
                        <div class="form-group col-md-3">
                                <label>Branch</label>
                                <input type="hidden" class="form-control input-sm" name="sel_branch" value="<?echo $CfBrId;?>" readonly/>
                                <input type="text" class="form-control input-sm" value="<?echo $BrName;?>" readonly/>
                        </div>
                        <div class="form-group col-md-3">
                                <label>Exam</label>
                                <input type="hidden" class="form-control input-sm" name="EmId" value="<?echo $EmId;?>" readonly/>
                                <input type="text" class="form-control input-sm" value="<?echo $EmName;?>" readonly/>
                        </div>
                    </div>
                    <div class="row">
                        
                        <!-- <div class="form-group col-md-3" id="DivExam">
                           <? 
                        //    if ($StuFormNo!="") 
                        //     {
                        //        $condition = " and  EmId IN (SELECT distinct(EfEmId) FROM ".TABLE_EXAMFORMS." WHERE EfRgId = '$RgNo' and EfFormNo='$StuFormNo' ) ";
                        //     }
                        //     select_exam("1","","","form-control input-sm","",$condition,'ajax_combo3("ApplyTcLcSave.php", "#TcLcForm","#DivDestiColg","", ".body_overlay", "Exam")',"","","","1");
                        //     $condition = "";
                            ?>
                        </div> -->

                        <div class="form-group col-md-3">
                            <?SelectCodes($condition,"1","form-control input-sm","TcLc_Type",'ajax_combo3("ApplyTcLcSave.php","#TcLcForm", "#SaveMsg", "", ".body_overlay", "TcLc_Type")',"1","Request For ","TcLc","");?>
                        </div>

                        <div class="form-group col-md-3" id="DivDestiColg">
                            <span id='DestiSpan'></span>
                            <?
                            $condition = " where CgId!='$CgId'";
                            select_college("1","1","","form-control input-sm","",$condition,"Destination College",'ajax_combo3("ApplyTcLcSave.php", "#TcLcForm","#TcLcList","", ".body_overlay", "College")',"","","","1");
                            $condition = "";
                            ?>
                        </div>
                        <div class="form-group col-md-3" id="OtherUniv" style="display: none">
                            <label>College Name</label>
                            <input type="text" name="TcLcOtherUniv" id="TcLcOtherUniv" class="form-control input-sm">
                        </div>
						<div class="form-group col-md-3">
                            <label>Reason</label>
                            <input type="text" name="TcLcReason" id="TcLcReason" class="form-control input-sm">
                        </div>

                        <div class="form-group col-md-1">
                            <div  id="savediv" style="margin-top:22px;">
                            <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" <?echo $disabled ;?> onclick='return UploadTcLc();' style="width:100%;background: none;background-color: #21315e!important;"/>
                            </div>
                        </div>
                        <div class="form-group col-md-1">
                            <div style="margin-top:22px;">
                                <button style="width:100%;" class="btn btn-danger btn-sm" type="button" name="BtnBack" onclick="window.location.assign('ApplyTcLcReq.php');">Back</button>
                            </div>
                        </div>

                        <!-- <div class="form-group col-md-2">
                            <label>Upload File</label>
                            <input type="file" name="TcLcFile" id="TcLcFile" class="form-control input-sm">
                        </div> -->
                    <!-- </div>
                    <div class="row"> -->
                        <div class="form-group col-md-3" id="TcCertDiv">
                            <label>Upload Transfer Certificate</label>
                            <input type="file" name="TcCertFile" id="TcCertFile" class="form-control input-sm">
                            <input type="hidden" name="TcCertFileComp" id="TcCertFileComp" value="1" class="form-control input-sm">
                            <span id="TcCertLable"></span>
                        </div>
    
                        <div class="form-group col-md-8" id="DynmDocDiv">
                            <?//include('DynamicDocUploadTbl.php');?>
                        </div>

                        <!-- <div class="form-group col-md-1">
                            <div  id="savediv" style="margin-top:22px;">
                            <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" <?echo $disabled ;?> onclick='return UploadTcLc();' style="width:100%;background: none;background-color: #21315e!important;"/>
                            </div>
                        </div>
                        <div class="form-group col-md-1">
                            <div style="margin-top:22px;">
                                <button style="width:100%;" class="btn btn-danger btn-sm" type="button" name="BtnBack" onclick="window.location.assign('ApplyTcLcReq.php');">Back</button>
                            </div>
                        </div> -->
                    </div>
                </div>
            </div>
        </div>

        <div id='DocList'></div>
        <div id="TcLcList" class="abc"></div>
        <div id="SaveMsg"></div>
        
        <input type="hidden" name="CfFcId" value="<?php echo $CfFcId;?>">
        <input type="hidden" name="CfCoId" value="<?php echo $CfCoId;?>">
        <input type="hidden" name="CfBrId" value="<?php echo $CfBrId;?>">
        <input type="hidden" name="RgNo" value="<?php echo $RgNo;?>">
        <input type="hidden" name="UniqId" value="<?php echo $UniqId;?>">
        <input type="hidden" name="StuId" id="StuId" value="<?echo $StuId;?>">
        <input type="hidden" name="CgId" value="<?php echo $CgId;?>">
        <input type="hidden" name="TcLcId" id="TcLcId" value="<?php echo $TcLcId;?>">
        <input type="hidden" name="GetCdSpFlag" id="GetCdSpFlag" value="<?php echo $GetCdSpFlag ;?>">
    </form>
<script type="text/javascript">
    $(".chosen").chosen();

    function EditTcLc(TcLcId)
    {
        ajax_combo3("ApplyTcLcSave.php", "#TcLcForm","#TcLcList","", ".body_overlay", "EditTcLc",TcLcId);
    }

    function DeleteTcLc(TcLcId)
    {
        $.confirm({
            icon: 'fa fa-trash',
            title: 'Delete',
            content: 'Are You Sure?',
            type: 'red',
            typeAnimated: true,
            buttons: {
                yes: function () {
                    ajax_combo3('ApplyTcLcSave.php','#TcLcForm','#TcLcList','','.body_overlay','DeleteTcLc',TcLcId);
                },
                cancel: function () {
                }
            }
        });
    }

    function  DocumentAlert(TcLcId)
    {
        $.confirm({
            icon: 'fa fa-exclamation-circle',
            title: 'Document Alert',
            content: 'Please Upload Documents...!!',
            type: 'red',
            typeAnimated: true,
            buttons: {
                cancel: function () {
                }
            }
        });
    }

    /* function ApplyTcLc()
    {
        $.ajax({
            url: "ApplyTcLcSave.php?spcl_value=ApplyTcLc",
            type: "POST",
            data:  new FormData($('#TcLcForm')[0]),
            beforeSend: function() {
                $('.body_overlay').show();
            },
            contentType: false,
            processData:false,
            success: function(response) {
                $('#SaveMsg').html(response);
                $('.body_overlay').hide();
            }	        
        });
    } */
</script>
<?if($EmId!=""){?>
<script type="text/javascript">
    ajax_combo3("ApplyTcLcSave.php", "#TcLcForm","#TcLcList","", ".body_overlay", "ShowTcLcList");
</script>
<?}?>
<?php 
$GetCdSpFlag = get_val("select CdSpFlag from codes where CdType='TcLc' and CdId='$TcLc_Type' limit 1","CdSpFlag");
if ($GetCdSpFlag=="|N|") 
{
    ?>
        <script type="text/javascript">$("#sel_college").prop("disabled",true);</script>
        <script type="text/javascript">$("#sel_college option[value='-1']").remove();</script>
    <? 
}
else
{   
    if (IS_OTHER_THAN_HOME_UNIV=='True') 
    {
        if ($TcLc_Type=='1' and $EmId!='') 
        {
            ?>
                <script type="text/javascript">
                $('#sel_college').append($('<option>', {
                    value: -1,
                    text: 'Other Than Home University'
                }));
                </script>
            <?
        }
    }
    ?>
        <script type="text/javascript">$("#sel_college").prop("disabled",false);</script>
    <?
}
if ($TcLcType=='43') 
{
    ?>
    <script type="text/javascript">$('#TcCertDiv').show();</script>
    <?
}
else
{
    ?>
    <script type="text/javascript">$('#TcCertDiv').hide();</script>
    <?
}
?>
<span id="error"></span>
</body>
</html>