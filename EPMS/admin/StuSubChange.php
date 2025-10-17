<?php
$ShowHeader='1';
$ShowFooter='1';
require("../shared/shared_files.php");
$StuId = base64_decode($_GET["SID"]);
$ReqType = base64_decode($_GET["RTY"]);
$SnNo = base64_decode($_GET["SNO"]);
$ApproveMode = base64_decode($_GET["AMD"]);
$ReqId = base64_decode($_GET["RQI"]);
$RejectMode = base64_decode($_GET["RJM"]);
$BtnReqMode='SaveRequest';
?>
<html>
<head>
	<?
	$SqlFetchData="SELECT * From CorrectionRequest WHERE StuId='$StuId' and ReqType='$ReqType' and ApproveStat!='A' order by ReqId desc limit 1";
	$ResFetchData=fexecute($SqlFetchData);
	$DataFetchData=farray_fetch($ResFetchData);
	extract($DataFetchData);
	unset($PipeArrayEsId);
	$PipeArrayOldData= array_filter(explode("|", $NewData));
	foreach($PipeArrayOldData as $SingleNewData)
	{
		$FinalOldDataArray[]=$SingleNewData;
	} 
	if ($PayStatus == 'N' && $ApproveStat!='A'){
		$BtnReqMode='UpdateRequest';
	?>
		<script type="text/javascript">
        	$(document).ready(function () {
				$("#PatBtn").removeAttr("disabled");
				$("#BtnSaveReq").val("Update");
			});
		</script>
	<?
	}else if ($PayStatus == 'Y' && $ApproveStat!='A' && $RejectRemark!='-11'){
		$BtnReqMode='UpdateRequest';
	?>
        <script type="text/javascript">
        	$(document).ready(function () {
				$("#PatBtn").attr("disabled","disabled");
				$("#BtnSaveReq").val("Update");
			});
		</script>
    <?
	}else if ($PayStatus == 'Y' && $ApproveStat!='A' && $RejectRemark=='-11'){
		$BtnReqMode='UpdateRequest';
	?>
        <script type="text/javascript">
        	$(document).ready(function () {
				$("#PatBtn").attr("disabled","disabled");
				$("#BtnSaveReq").val("Update");
				$("#BtnSaveReq").attr("disabled","disabled");
			});
		</script>
    <?
	}else if ($PayStatus=='Y' && $ApproveStat=='A'){
	?>
        <script type="text/javascript">
        	$(document).ready(function () {
				$("#BtnSaveReq").removeAttr("disabled");
			});
		</script>
    <?
	}
	$GetWrkFlwId=get_val("Select WrkFlwPId from CtWrkFlwProcess where WrkFlwId='8' and WrkFlwOrder='1' limit 1","WrkFlwPId");
	if ($ApproveStat == $GetWrkFlwId && $PayStatus == 'Y' && $RejectRemark != '-11'){
		$BtnReqMode='UpdateRequest';
	?>
        <script type="text/javascript">
        	$(document).ready(function () {
        		$("#BtnSaveReq").val("Update");
				$("#BtnSaveReq").removeAttr("disabled");
				$("#PatBtn").css("display","none");
			});
		</script>
    <?
	}
	?>
	<script type="text/javascript">
		$(document).ready(function () {
			$("#ReasonForCorr").val("<?= $ReasonForCorr ?>");
			<?
			if ($RejectRemark == '-11') {
				?>
				$("#RejectRemark").val("");
				<?
			}else if ($RejectRemark != '-11') {
				?>
				$("#RejectRemark").val("<?= $RejectRemark ?>");
				$("#BtnApproveReq").attr("disabled","disabled");
				$("#BtnRejectReq").attr("disabled","disabled");
				<?
			}
			?>
		});

        $(document).ready(function () {
        	<?
        	if ($RejectMode != '') {
        		?>
        		$("#BtnApproveReq").removeAttr("disabled");
        		<?
        	}
        	?>
			$("#RejectRemark").keyup(function() {
				$("#BtnRejectReq").removeAttr("disabled");
				$("#BtnApproveReq").attr("disabled", "disabled");
				var input = $(this);
				if( input.val() == "" ) {
					$("#BtnRejectReq").attr("disabled", "disabled");
					$("#BtnApproveReq").removeAttr("disabled");
				}   
			});
		});
	</script>
	<?

    $ValidArray=['NewData'];
	foreach($FinalOldDataArray as $Key => $SingleFinaleNewData)
	{
		?>
		<script type="text/javascript">
			$(document).ready(function () {
				$("#<?= $ValidArray[$Key] ?>").val("<?= $SingleFinaleNewData ?>");
			});
		</script>
		<?
	}
	?>
    <style type="text/css">
        .body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
        .body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
    	.Gist_Typing_Popup_CdacImgDiv{display: none;}
    </style>
</head>
<body>
	<form method="post" name="StuSubChangeForm" id="StuSubChangeForm" enctype="multipart/form-data" autocomplete="off">
		<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
		<div class="container-fluid">
			<div class="panel panel-default">
				<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
					<div class="row">
						<div class="form-group col-md-12" style="margin-bottom:0px;">
							<strong>Apply For Subject Correction</strong>
						</div>
					</div>
				</div>
				<div class="panel-body" style="background-color:#eeeeee;">
					<div class="form-group col-md-2">
						<label>Course</label>
						<select class="form-control input-sm" name="StuCoId" id="StuCoId" onchange='ajax_combo3("StuSubChangeSave.php","#StuSubChangeForm", "#DivExam", "", ".body_overlay", "Exam");'>
							<option value="">Select</option>
							<? 
							$SqlCourse="select * From TabStuAcademic where StuId='$StuId' and StuStat='1'";
							$ResCourse=fexecute($SqlCourse);
							while ($DataCourse=farray_fetch($ResCourse)) 
							{
								extract($DataCourse);
								$CourseName=get_val("select CoName from Courses where CfCoId='$StuAcadCoId'","CoName");
									//echo $StuAcadCoId;
								?>
								<option value="<?= $StuAcadCoId ?>"><?= $CourseName ?></option>
								<?
							}
							?>
						</select>
					</div>   
					<div class="form-group col-md-2">
						<label>Exam</label>
						<div id="DivExam">
							<select class="form-control input-sm" name="StuEmId" id="StuEmId">
								<option value="">Select</option>
							</select>
						</div>
					</div>
					<div class="form-group col-md-2">
						<label>Branch</label>
						<div id="DivBranch">
							<select class="form-control input-sm" name="StuBrId" id="StuBrId">
								<option value="">Select</option>
							</select>
						</div>
					</div>
					<div class="form-group col-md-2">
						<label>Old Subject </label>
						<div id="DivSubject">
							<select class="form-control input-sm" name="OldData" id="OldData">
								<option value="">Select</option>
							</select>
						</div>
					</div>
					<div class="form-group col-md-2">
						<label>Optional Subject </label>
						<div id="DivOpSubject">
							<select class="form-control input-sm" name="NewData" id="NewData">
								<option value="">Select</option>
							</select>
						</div>
					</div>
					<!-- <div style="clear: both;"></div>
					<? if ($ApproveMode == '' || $RejectMode == '') { ?>
						<div class="form-group col-md-2">
							<label>Upload Address Proof</label>
							<input type="file" name="ReqChangeDoc" id="ReqChangeDoc" class="form-control input-sm">
						</div>
					<? } ?>
					<? if ($BtnReqMode == 'UpdateRequest' || $ApproveMode != '' || $RejectMode != '' ) {
						?>
						<div class="form-group col-md-2">
							<label>Address Proof</label><br>
							<a href='<?= "../uploads/RequestProfileChange/".$StuId."/".$ReqChangeDoc; ?>'><i class="fa fa-file-pdf-o" style='font-size: 30px; color: red;'></i></a>
						</div>
						<?
					} ?>  -->
					<div class="form-group col-md-4 col-sm-12">
						<label>Reason For Subject Change</label>
						<textarea type="text" name="ReasonForCorr" id="ReasonForCorr" class="form-control input-sm"></textarea>
					</div>
					<? if ($ApproveMode != '' || $RejectMode != '') { ?>
						<div class="form-group col-md-4 col-sm-12">
							<label>Rejection Remark</label>
							<textarea type="text" name="RejectRemark" id="RejectRemark" class="form-control input-sm"></textarea>
						</div>
					<? } ?>
					<input type="hidden" name="SnNo" value="<?= $SnNo; ?>">
					<input type="hidden" name="ReqId" id="ReqId" value="<?= $ReqId; ?>">
					<input type="hidden" name="StuId" id="StuId" value="<?= $StuId; ?>">
	                <div class="col-md-4">
	                	<?
	                		if ($ApproveMode == '' && $RejectMode=='') {
	                		?>
			                    <input type="button" class="btn btn-primary btn-sm BtnSaveReq" name="BtnSaveReq" id="BtnSaveReq"  value="Save" onclick='return ReqChange(<?= $ReqId; ?>);' style="width: 20%; margin-right:28px; margin-top: 35px;" />
			                    <input type="button" class="btn btn-success btn-sm PatBtn" name="PatBtn" id="PatBtn" onclick='ajax_combo3("StuSubChangeSave.php","#StuSubChangeForm","#ShowList","",".body_overlay","PayNow","<? echo $ReqId; ?>");' value="Pay Now" style="width: 20%; margin-top: 35px; margin-right:28px;" disabled="" />
                        		<a href="StuCorrReq.php" name="backbtn" id="backbtn" class="btn btn-danger" style="border-radius: 1px; margin-top: 35px;width: 20%; padding: 5px 8px;font-size: 12px;">Back</a>
	                		<?
	                		}else{
	                		?>
			                    <input type="button" class="btn btn-primary btn-sm BtnApproveReq" name="BtnApproveReq" id="BtnApproveReq" onclick='ajax_combo3("StuSubChangeSave.php","#StuSubChangeForm","#ShowList","",".body_overlay","ApproveRequest","<? echo $ReqId; ?>");' value="Approve" style="width: 20%; margin-right:28px; margin-top: 35px;" />
			                    <input type="button" class="btn btn-primary btn-sm BtnRejectReq" name="BtnRejectReq" id="BtnRejectReq" onclick='ajax_combo3("StuSubChangeSave.php","#StuSubChangeForm","#ShowList","",".body_overlay","RejectRequest","<? echo $ReqId; ?>");' value="Reject" style="width: 20%; margin-right:28px; margin-top: 35px;" disabled />
                        		<a href="StuCorrReqApprove.php" name="backbtn" id="backbtn" class="btn btn-danger" style="border-radius: 1px; margin-top: 35px;width: 20%; padding: 5px 8px;font-size: 12px;">Back</a>
	                		<?
	                		}
	                	?>
	                </div>
				</div>
			</div>
		</div>
		<div id="ShowList"></div>
	</form>
</body>
</html>

	<script type="text/javascript">
		function ReqChange(ReqId)
	    {
	        $.ajax({
	            url: "StuSubChangeSave.php?spcl_value=<?= $BtnReqMode; ?>&del_id="+ReqId,
	            type: "POST",
	            data:  new FormData($('#StuSubChangeForm')[0]),
	            beforeSend: function() {
	                $('.body_overlay').show();
	            },
	            contentType: false,
	            processData:false,
	            success: function(response) {
	                $('#ShowList').html(response);
	                $('.body_overlay').hide();
	            }           
	        });
	    }
	</script>
