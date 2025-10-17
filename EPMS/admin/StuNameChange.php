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
$WrkFlwId=get_val("SELECT WrkFlwId from CtWrkFlwMaster WHERE WrkFlwName='Approval For Profile Correction' limit 1","WrkFlwId");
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
	if ($PayStatus == 'Y' && $ApproveStat!='A'){ //$PayStatus == 'N' if payment method is there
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
	$GetWrkFlwId=get_val("Select WrkFlwPId from CtWrkFlwProcess where WrkFlwId='$WrkFlwId' and WrkFlwOrder='1' limit 1","WrkFlwPId");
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
	$ValidArray=['FirstNameEng','MiddleNameEng','LastNameEng','MotherNameEng','FirstNameMr','MiddleNameMr','LastNameMr','MotherNameMr','FullNameEng','FullNameMr','ReasonForCorr'];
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
	<script type="text/javascript">
		function valAlphabetic(evt) {
			var charCode;
			var e = evt; 
			charCode = (e.which) ? e.which : event.keyCode;
			if (charCode >= 97 && charCode <= 122 || charCode >= 65 && charCode <= 90 || charCode == 8 || charCode == 32) {
				return true;
			}
			else {
				return false;
			}
		}
	</script>
	 <script type="text/javascript">
        $(document).ready(function () {
            debugger;
            try {
                enableTyping(new Array('FirstNameMr','MiddleNameMr','LastNameMr','MotherNameMr','FullNameMr'), null, 'NAME', 'mr_in',false);
            }catch(err){

            }
        });
    </script>
    <style type="text/css">
        .body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
        .body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
    	.Gist_Typing_Popup_CdacImgDiv{display: none;}
    </style>
</head>
<body>
	<form method="post" name="StuNameChangeForm" id="StuNameChangeForm" enctype="multipart/form-data" autocomplete="off">
		<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
		<div class="container-fluid">
			<div class="panel panel-default">
				<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
					<div class="row">
						<div class="form-group col-md-12" style="margin-bottom:0px;">
							<strong>Apply For Name Correction</strong>
						</div>
					</div>
				</div>
				<div class="panel-body" style="background-color:#eeeeee;">
					<?
					$SqlNameReq="select * From TabStuPersonal where StuId='$StuId' and StuStat='1' limit 1";
					$ResNameReq=fexecute($SqlNameReq);
					while ($DataNameReq=farray_fetch($ResNameReq)) 
					{
						extract($DataNameReq);
						?>   
						<div class="form-group col-md-2">
							<label>First Name</label> 
							<input type="text" name="OldFirstNameEng" id="OldFirstNameEng" class="form-control input-sm" value="<?= $StuFirstNameEng ?>" readonly>
						</div>
						<div class="form-group col-md-2">
							<label>Middle Name</label> 
							<input type="text" name="OldMiddleNameEng" id="OldMiddleNameEng" class="form-control input-sm" value="<?= $StuMidNameEng ?>" readonly>
						</div>
						<div class="form-group col-md-2">
							<label>Last Name</label> 
							<input type="text" name="OldLastNameEng" id="OldLastNameEng" class="form-control input-sm" value="<?= $StuLastNameEng ?>" readonly>
						</div>
						<div class="form-group col-md-2">
							<label>Mother Name</label> 
							<input type="text" name="OldMotherNameEng" id="OldMotherNameEng" class="form-control input-sm" value="<?= $StuMothNameEng ?>" readonly>
						</div>
						<div class="form-group col-md-2">
							<label>पहिले नाव</label>
							<input type="text" name="OldFirstNameMr" id="OldFirstNameMr" class="form-control input-sm" value="<?= $StuFirstNameMar ?>" readonly>
						</div>
						<div class="form-group col-md-2">
							<label>वडिलांचे / पतीचे / पालकाचे नाव</label> 
							<input type="text" name="OldMiddleNameMr" id="OldMiddleNameMr" class="form-control input-sm" value="<?= $StuMidNameMar ?>" readonly>
						</div>
						<div class="form-group col-md-2">
							<label>आडनाव</label> 
							<input type="text" name="OldLastNameMr" id="OldLastNameMr" class="form-control input-sm" value="<?= $StuLastNameMar ?>" readonly>
						</div>
						<div class="form-group col-md-2">
							<label>आईचे नाव</label> 
							<input type="text" name="OldMotherNameMr" id="OldMotherNameMr" class="form-control input-sm" value="<?= $StuMothNameMar ?>" readonly>
						</div>
						<div class="form-group col-md-4">
							<label>Full Name</label> 
							<input type="text" name="OldFullNameEng" id="OldFullNameEng" class="form-control input-sm" value="<?= $StuFullNameEng ?>" readonly>
						</div>
						<div class="form-group col-md-4">
							<label>पूर्ण नाव</label> 
							<input type="text" name="OldFullNameMr" id="OldFullNameMr" class="form-control input-sm" value="<?= $StuFullNameMar ?>" readonly>
						</div>
						<!-- new data -->
						<div class="form-group col-md-12">
							<hr>
						</div>
						<div class="form-group col-md-2">
							<label>First Name</label>
							<input type="text" name="FirstNameEng" id="FirstNameEng" class="form-control input-sm" onkeyup="this.value = this.value.toUpperCase();" oncopy="return false" onkeypress="return valAlphabetic(event);" onpaste="return false" value="<?= $StuFirstNameEng ?>">
						</div>
						<div class="form-group col-md-2">
							<label>Middle Name</label>
							<input type="text" name="MiddleNameEng" id="MiddleNameEng" class="form-control input-sm" onkeyup="this.value = this.value.toUpperCase();" oncopy="return false" onkeypress="return valAlphabetic(event);" onpaste="return false" value="<?= $StuMidNameEng ?>">
						</div>
						<div class="form-group col-md-2">
							<label>Last Name</label>
							<input type="text" name="LastNameEng" id="LastNameEng" class="form-control input-sm" onkeyup="this.value = this.value.toUpperCase();" oncopy="return false" onkeypress="return valAlphabetic(event);" onpaste="return false" value="<?= $StuLastNameEng ?>">
						</div>
						<div class="form-group col-md-2">
							<label>Mother Name</label>
							<input type="text" name="MotherNameEng" id="MotherNameEng" class="form-control input-sm" onkeyup="this.value = this.value.toUpperCase();" oncopy="return false" onkeypress="return valAlphabetic(event);" onpaste="return false" value="<?= $StuMothNameEng ?>">
						</div>

						<div class="form-group col-md-2">
							<label>पहिले नाव</label>
							<input type="text" name="FirstNameMr" id="FirstNameMr" class="form-control input-sm" oncopy="return false" onkeypress="return valAlphabetic(event);" onpaste="return false" value="<?= $StuFirstNameMar ?>">
						</div>

						<div class="form-group col-md-2">
							<label>वडिलांचे / पतीचे / पालकाचे नाव</label>
							<input type="text" name="MiddleNameMr" id="MiddleNameMr" class="form-control input-sm" oncopy="return false" onkeypress="return valAlphabetic(event);" onpaste="return false" value="<?= $StuMidNameMar ?>">
						</div>

						<div class="form-group col-md-2">
							<label>आडनाव</label>
							<input type="text" name="LastNameMr" id="LastNameMr" class="form-control input-sm" oncopy="return false" onkeypress="return valAlphabetic(event);" onpaste="return false" value="<?= $StuLastNameMar ?>">
						</div>

						<div class="form-group col-md-2">
							<label>आईचे नाव</label>
							<input type="text" name="MotherNameMr" id="MotherNameMr" class="form-control input-sm" oncopy="return false" onkeypress="return valAlphabetic(event);" onpaste="return false" value="<?= $StuMothNameMar ?>">
						</div>

						<div class="form-group col-md-4">
							<label>Full Name</label>
							<input type="text" name="FullNameEng" id="FullNameEng" class="form-control input-sm" onkeyup="this.value = this.value.toUpperCase();" oncopy="return false" onkeypress="return valAlphabetic(event);" onpaste="return false" value="<?= $StuFullNameEng ?>">
						</div>

						<div class="form-group col-md-4">
							<label>पूर्ण नाव</label>
							<input type="text" name="FullNameMr" id="FullNameMr" class="form-control input-sm" oncopy="return false" onkeypress="return valAlphabetic(event);" onpaste="return false" value="<?= $StuFullNameMar ?>">
						</div>
					<?
					}
					?>
					<? if ($ApproveMode == '' || $RejectMode == '') { ?>
						<div class="form-group col-md-2">
							<label>Upload Identity Proof</label>
							<input type="file" name="ReqChangeDoc" id="ReqChangeDoc" class="form-control input-sm">
						</div>
					<? } ?>
					<? if ($BtnReqMode == 'UpdateRequest' || $ApproveMode != '' || $RejectMode != '' ) {
						?>
						<div class="form-group col-md-2">
							<label>Identity Proof</label><br>
							<a href='<?= "../uploads/RequestProfileChange/".$StuId."/".$ReqChangeDoc; ?>'><i class="fa fa-file-pdf-o" style='font-size: 30px; color: red;'></i></a>
						</div>
						<?
					} ?> 
					<div class="form-group col-md-4">
						<label>Reason For Name Change</label>
						<textarea type="text" name="ReasonForCorr" id="ReasonForCorr" class="form-control input-sm"></textarea>
					</div>
					<? if ($ApproveMode != '' || $RejectMode != '') { ?>
						<div class="form-group col-md-4">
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
			                    <!-- <input type="button" class="btn btn-success btn-sm PatBtn" name="PatBtn" id="PatBtn" onclick='ajax_combo3("StuNameChangeSave.php","#StuNameChangeForm","#ShowList","",".body_overlay","PayNow","<? echo $ReqId; ?>");' value="Pay Now" style="width: 20%; margin-top: 35px; margin-right:28px;" disabled="" /> -->
                        		<a href="StuCorrReq.php" name="backbtn" id="backbtn" class="btn btn-danger" style="border-radius: 1px; margin-top: 35px;width: 20%; padding: 5px 8px;font-size: 12px;">Back</a>
	                		<?
	                		}else{
	                		?>
			                    <input type="button" class="btn btn-primary btn-sm BtnApproveReq" name="BtnApproveReq" id="BtnApproveReq" onclick='ajax_combo3("StuNameChangeSave.php","#StuNameChangeForm","#ShowList","",".body_overlay","ApproveRequest","<? echo $ReqId; ?>");' value="Approve" style="width: 20%; margin-right:28px; margin-top: 35px;" />
			                    <input type="button" class="btn btn-primary btn-sm BtnRejectReq" name="BtnRejectReq" id="BtnRejectReq" onclick='ajax_combo3("StuNameChangeSave.php","#StuNameChangeForm","#ShowList","",".body_overlay","RejectRequest","<? echo $ReqId; ?>");' value="Reject" style="width: 20%; margin-right:28px; margin-top: 35px;" disabled />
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
	<script type="text/javascript">
		function ReqChange(ReqId)
	    {
	        $.ajax({
	            url: "StuNameChangeSave.php?spcl_value=<?= $BtnReqMode; ?>&del_id="+ReqId,
	            type: "POST",
	            data:  new FormData($('#StuNameChangeForm')[0]),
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
</body>
</html>