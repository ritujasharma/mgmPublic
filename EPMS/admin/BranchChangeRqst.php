<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
// echo "<pre>";
// print_r($_GET);
// foreach ($_GET as $key => $value) 
// {
//     echo "<br>$key - ". base64_decode($value);
// }
// ini_set('display_errors', 1); ini_set('display_startup_errors', 1); error_reporting(E_ALL);
$BcReqAutoId = base64_decode($_GET['BcReqId']);
$EditRequest = base64_decode($_GET['Edit']);
$ClgTyp = base64_decode($_GET['ClgTyp']);
$AppStatus = $_GET['AppStatus'];
$StuId = base64_decode($_GET['Stu']);
$RequestTyp = base64_decode($_GET['RTY']);
$AcadSn = base64_decode($_GET['SNO']);
$CoId = base64_decode($_GET['C']);
$BrId = base64_decode($_GET['B']);
$EmId = base64_decode($_GET['E']);
$FacId = base64_decode($_GET['F']);
$ClgId = base64_decode($_GET['Cl']);
$ExamSrNo = GetEmSrNo($EmId);
$PayStatusOfNewBr = base64_decode($_GET['PaymentStat']);
$WrkFlwAutoId = base64_decode($_GET['WrkFlwElgId']);

$StuDoc = get_val("SELECT ReqChangeDoc FROM CorrectionRequest WHERE ReqId = '$BcReqAutoId' AND ReqType='$RequestTyp'","ReqChangeDoc");
if ($StuDoc != '') 
{
   $DocPath = "../uploads/BranchChangeDoc/".$StuDoc;
}

$IcrAutoId = get_val("SELECT FormNo FROM icrregnforms WHERE StuId = '$StuId' AND CfCoId = '$CoId' LIMIT 1","FormNo");
if (empty($IcrAutoId)) { $IcrAutoId = 0; }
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
	#BtnSave, #BtnSubmit { display: none; }
    .modal-dialog { position: initial; }
    .text-red{ color: red; }
    .text-green{ color: green; }
</style>
</head>
<body>
<form method="post" name="BranchChange" id="BranchChange" autocomplete="off" class="form-group" enctype="multipart/form-data">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="col-md-9">
                        <strong>Branch Change Request</strong>
                    </div>

                    <!-- Document Modal -->
                    <?php 
                    // $StuDoc = '';
                    if ($StuDoc != '') { ?>
                        <div class="col-md-3" id="DivDocumentContainer">
                            <strong  style="float:right;">Branch Change Document
                                <a type="button" class="ModalDocumentViewer" data-toggle="modal" data-target="#DocModalBrChg" data-id="<?php echo $DocPath; ?>">
                                <i class="fa fa-file" aria-hidden="true" style="color: grey;"></i>
                                </a>
                            </strong>
                        </div>
                    <?php } ?>
                    <!-- Document Modal -->

                </div>
            </div>
            
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                	<input type="hidden" name="stuid" id="stuid" value="<?php echo $StuId; ?>">
                	<input type="hidden" name="snno" id="snno" value="<?php echo $AcadSn; ?>">
                	<input type="hidden" name="faculty" id="faculty" value="<?php echo $FacId; ?>">
                	<input type="hidden" name="course" id="course" value="<?php echo $CoId; ?>">
                	<input type="hidden" name="branch" id="branch" value="<?php echo $BrId; ?>">
                	<input type="hidden" name="exam" id="exam" value="<?php echo $EmId; ?>">
                	<input type="hidden" name="examsrno" id="examsrno" value="<?php echo $ExamSrNo; ?>">
                	<input type="hidden" name="collegeid" id="collegeid" value="<?php echo $ClgId; ?>">
                	<input type="hidden" name="requestTyp" id="requestTyp" value="<?php echo $RequestTyp; ?>">
                	<input type="hidden" name="collegeTyp" id="collegeTyp" value="<?php echo $ClgTyp; ?>">
                	<input type="hidden" name="AppStatus" id="AppStatus" value="<?php echo $AppStatus; ?>">
                    <input type="hidden" name="Doc" id="Doc" value="<?php echo $StuDoc; ?>">
                    <input type="hidden" name="IcrAutoId" id="IcrAutoId" value="<?php echo $IcrAutoId; ?>">
                    <input type="hidden" name="WrkFlwAutoId" id="WrkFlwAutoId" value="<?php echo $WrkFlwAutoId; ?>">
                	<div class="col-md-2" id="DivTyp">
                		<?php  
                            $condition = " AND CdCode='INCLG'";
                			SelectCodes($condition,"1","form-control input-sm","BrChgClgTyp",'ajax_combo3("BranchChangeRqstSave.php","#BranchChange","#DivCollege","",".body_overlay","ChangeType");',"1","Select Type","CHG_CLG_TY","");
                		?>
                	</div>
                	<div class="col-md-3" id="DivCollege">
                		<?php
                		 $Condition=" where CfFcId='$faculty' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where SnNo='$snno' and CfCoId='$course' and CfBrId='$branch' and EntryStat='1')";
	                		select_college("1","","","form-control input-sm","",$Condition,"Select College",'ajax_combo3("BranchChangeRqstSave.php","#BranchChange","#ajax_response","",".body_overlay","college");','1',"","","","","");
						?>
                	</div>
                	<div class="col-md-2" id="DivBranch">
                		<?php select_branch("1","0","","form-control input-sm",""," AND CfCoId='$course'",'ajax_combo3("BranchChangeRqstSave.php","#BranchChange","#DivExam","",".body_overlay","Branch")',"Branch to be Chnage",'1',"",$name); ?>
                	</div>
                	<div class="col-md-2" id="DivExam">
                		<?php select_exam("1","1","","form-control input-sm",""," and CfCoId='$course' and EntryStat='1'",'ajax_combo3("BranchChangeRqstSave.php","#BranchChange","#ajax_response","",".body_overlay","Exam");',"","Emid","0",'1'); ?>
                	</div>
                    <div class="col-md-3" id="DivDocument">
                        <label>Branch change Allotment Letter<span style="color:red"> *</span></label>
                        <input type="file" name="document" id="document" class="form-control input-sm">
                    </div>
                </div>

                <div class="row">
                	<div class="form-group col-md-1">
		                <div style="margin-top:25px;">
		                    <!-- <input type="button" class="btn btn-primary btn-sm" name="BtnSave" id="BtnSave" value="Save" onclick='ajax_combo3("BranchChangeRqstSave.php","#BranchChange","#ajax_response","",".body_overlay","SaveBranchChange");' style="width:100%;border-radius: 3px;"> -->
                            <input type="button" class="btn btn-primary btn-sm" name="BtnSave" id="BtnSave" value="Save" onclick='SaveBranchChangeRqst()' style="width:100%;border-radius: 3px;">
		                </div>
		            </div>
                	<div class="form-group col-md-2" style="width: 10%;">
		                <div style="margin-top:25px;">
		                    <input type="button" class="btn btn-success btn-sm" name="BtnSubmit" id="BtnSubmit" value="Final Submit" onclick='ajax_combo3("BranchChangeRqstSave.php","#BranchChange","#ajax_response","",".body_overlay","SubmitBranchChange");' style="width:100%;border-radius: 3px;">
		                </div>
		            </div>
		            <div class="form-group col-md-1">
		                <div style="margin-top:25px;">
		                    <button style="width:100%;" class="btn btn-danger btn-sm" type="button" name="BtnBack" onclick="window.location.assign('<?php echo 'stu_home.php';?>');">Back</button>
		                </div>
		            </div>
                </div>
            </div>
        </div>
        <div id="ajax_response"></div>
        <div id="ReqData">
            <?php
            $AppRejMsg = '';
            $ArrApproveCodes = ['A','IA','OA'];
            $ArrProccedCodes = ['7','9'];
            $SqlStudReqDetails="SELECT StuSnNo AS BcSn, ReqMode AS BcReqMode, OldData AS BcOldData, NewData AS BcNewData, ApproveStat AS BcApproveStat FROM `CorrectionRequest` where ReqId = '$BcReqAutoId' LIMIT 1";
            $ResStudReqDetails = fexecute($SqlStudReqDetails);
            $GetStudReqDetails = farray_fetch($ResStudReqDetails);
            $NoOfStudReqDetails = mysqli_num_rows($ResStudReqDetails);
            if (!empty($NoOfStudReqDetails)) 
            {
                extract($GetStudReqDetails);

                $StuReqSnName=GetSnName($BcSn);
                $ExplodeOldData = array_filter(explode('|', $BcOldData));
                                            
                $StuOldBrId = $ExplodeOldData[1];
                $StuOldEmId = $ExplodeOldData[2];
                $StuOldCgId = $ExplodeOldData[3];
                $StuOldBrName=GetMasterName("branch",$StuOldBrId);
                $StuOldEmName=GetEmName($StuOldEmId);
                $StuOldCgName=GetMasterName("Colleges",$StuOldCgId);

                $ExplodeNewData = array_filter(explode('|', $BcNewData));
                
                $StuReqBrId = $ExplodeNewData[1];
                $StuReqEmId = $ExplodeNewData[2];
                $StuReqCgId = $ExplodeNewData[3];
                $StuReqBrName=GetMasterName("branch",$StuReqBrId);
                $StuReqEmName=GetEmName($StuReqEmId);
                $StuReqCgName=GetMasterName("Colleges",$StuReqCgId);

                if ($BcApproveStat == 'S') 
                {
                    $AppRejMsg = 'Request Submitted';
                }
                elseif ($PayStatusOfNewBr == 1) 
                {
                    if (in_array($BcApproveStat, $ArrApproveCodes)) 
                    {
                        $AppRejMsg = '<p class="text-green">Branch Change Request Approved By College.</p>';
                        $AppRejMsg .= '<p class="text-red">Wait For Further Process.</p>';
                    }
                    elseif (in_array($BcApproveStat, $ArrProccedCodes)) 
                    {
                        $AppRejMsg = '<p class="text-green">Your Branch Has changed.</p>';
                    }
                    elseif ($BcApproveStat == '-1' || $BcApproveStat == '-2') 
                    { 
                        $AppRejMsg = '<p class="text-red">Your Branch Change Request Rejected By Your College.</p>';
                    }
                    elseif ($BcApproveStat == '-3') 
                    { 
                        $AppRejMsg = '<p class="text-red">Your Branch Change Request Rejected By Requested College.</p>';  
                    }
                }
                else
                {
                    if ($BcApproveStat == 'IA') 
                    {
                        $AppRejMsg = "<p class='text-green'>Branch Change Request Approved By Your College.</p>";
                        $AppRejMsg .= "<p class='text-red'>Please Pay Fees Of New Branch.</p>";
                    }
                    elseif ($BcApproveStat == 'OA') 
                    {
                        $AppRejMsg = "<p class='text-green'>Branch Change Request Approved By Your College.</p>";
                        $AppRejMsg .= "<p class='text-red'>Branch Change Request Approval Pending From Requested College.</p>";
                    }
                    elseif ($BcApproveStat == 'A') 
                    {
                        $AppRejMsg = "<p class='text-green'>Branch Change Request Approved By Requested College.</p>";
                        $AppRejMsg .= "<p class='text-red'>Please Pay Fees Of New Branch.</p>";
                    }
                }                
                ?>
                <table class="table table-responsive">
                    <thead>
                        <thead>
                            <tr>
                                <th class="text-center">Sr. No.</th>
                                <th class="text-center">Academic Year</th>
                                <th>Old Academic Detail</th>
                                <th>New Academic Detail</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="text-center">1</td>
                                <td class="text-center"><?php echo $StuReqSnName; ?></td>
                                <td>
                                    <?php echo '<b>College:</b> '.$StuOldCgName; ?><br>
                                    <?php echo '<b>Branch:</b> '.$StuOldBrName; ?><br>
                                    <?php echo '<b>Exam:</b> '.$StuOldEmName; ?>
                                </td>
                                <td>
                                    <?php echo '<b>College:</b> '.$StuReqCgName; ?><br>
                                    <?php echo '<b>Branch:</b> '.$StuReqBrName; ?><br>
                                    <?php echo '<b>Exam:</b> '.$StuReqEmName; ?>
                                </td>
                                <td><?php echo $AppRejMsg; ?></td>
                            </tr>
                        </tbody>
                    </thead>
                </table>
                <?php 
            } 
        ?>
        </div>
    </div>
    <?php 
	if ($EditRequest == 'EditRqst')
	{
		?>
		<script>
			ajax_combo3("BranchChangeRqstSave.php","#BranchChange","#ajax_response","",".body_overlay","EditRequest","<?php echo $StuId; ?>");
		</script>
		<?php
	} 
	?>
</form>

<!-- Delete Modal -->
<div class="modal fade" id="DocModalBrChg" tabindex="-1" role="dialog" aria-labelledby="DocModalBrChgLabel" aria-hidden="true">
  <div class="modal-dialog  modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header" style="background: #1e3561;">
        <h5 class="modal-title" id="DocModalBrChgLabel" style="color: #fff;">Document
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
        </h5>
      </div>
      <div class="modal-body">
        <img id="brDoc" src="" class="img-fluid" alt="Responsive image" height="100%" width="100%">
      </div>
    </div>
  </div>
</div>

<script>
/* Branch Change Document Modal */
$(document).on("click", ".ModalDocumentViewer", function () {
    var DocIdVal = $(this).data('id');
    // alert(DeleteId);
    $("#brDoc").attr('src',DocIdVal);
});
/* Branch Change Document Modal */

function SaveBranchChangeRqst(SaveContinue)
{
    $.ajax({
        url: "BranchChangeRqstSave.php?spcl_value=SaveBranchChange&del_id="+SaveContinue,
        type: "POST",
        data:  new FormData($('#BranchChange')[0]),
        beforeSend: function() {
            $('.body_overlay').show();
        },
        contentType: false,
        processData:false,
        success: function(response) {
            $('#ajax_response').html(response);
            $('.body_overlay').hide();
        }           
    });
}
</script>
<?php 
$ViewApplication = base64_decode($_GET['view']);
if ($ViewApplication == 'yes') 
{
    $ArrDisableEle = ['BrChgClgTyp','sel_college','sel_branch','Emid','document'];
    foreach ($ArrDisableEle as $IndexEle => $DisableEle) 
    {
        ?>
        <script>$("#<?php echo $DisableEle; ?>").prop('disabled', true);</script>
        <?php
    }
}
?>
</body>
</html>