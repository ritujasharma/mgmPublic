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
	$PipeArrayOldData= array_filter(explode("|", $OldData));
	$PipeArrayNewData= array_filter(explode("|", $NewData));
	// foreach($PipeArrayNewData as $SingleNewData)
	// {
	// 	$FinalOldDataArray[]=$SingleNewData;
	// } 
	?>
	<script>
	/*$(document).ready(function(){
	    $("select.country").change(function(){
	        var selectedCountry = $(this).children("option:selected").val();
	        alert("You have selected the country - " + selectedCountry);
	    });
	});*/
	</script>
	<?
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
	/*
	$ValidArray=['NewStuAddrC','NewStuCountryC','NewStuStateC','NewStuDistrictC','NewStuTehsilC','NewStuCityC','NewStuPinC','NewStuAddrP','NewStuCountryP','NewStuStateP','NewStuDistrictP',' NewStuTehsilP','NewStuCityP','NewStuPinP'];
	foreach($FinalOldDataArray as $Key => $SingleFinaleNewData)
	{
		?>
		<?
	}*/
	$ValidOldArray=['OldCountry','OldState', 'OldDistrict','OldTehsil','OldCity','OldPincode','OldCountryP','OldStateP','OldDistrictP','OldTehsilP','OldCityP','OldPincodeP'];
	foreach($ValidOldArray as $Key => $ElementOldArry)
	{
		?>
		<script type="text/javascript">
			$(document).ready(function () {
				$("#<?= $ElementOldArry ?>").attr("readonly","readonly");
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
	<form method="post" name="StuAddrChangeForm" id="StuAddrChangeForm" enctype="multipart/form-data" autocomplete="off">
		<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
		<div class="container-fluid">
			<div class="panel panel-default">
				<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
					<div class="row">
						<div class="form-group col-md-12" style="margin-bottom:0px;">
							<strong>Apply For Address Correction</strong>
						</div>
					</div>
				</div>
				<div class="panel-body" style="background-color:#eeeeee;">
					<?	
					$SqlAddrReq="select * From TabStuAddress where StuId='$StuId' and StuStat='1' limit 1";
					$ResAddrReq=fexecute($SqlAddrReq);
					while ($DataAddrReq=farray_fetch($ResAddrReq)) 
					{
						extract($DataAddrReq);
						?>   
						<!--<div class="form-group col-md-2">
							<label>Old Nationality</label>
							<? $GetNationality=get_val("select CountryName from CtCountryMaster where CountryId='$StuNationality'","CountryName"); ?>
							<input name="OldNationality" id="OldNationality" class="form-control input-sm" value="<?= $GetNationality ?>" readonly />
						</div>
						<div class="form-group col-md-2">
							<label>Old Domicile</label>
							<? $GetDomicile=get_val("select CdDesc from codes where CdId='$StuDomicile' and CdType='DO'","CdDesc");?>
							<input name="OldDomicile" id="OldDomicile" class="form-control input-sm" value="<?= $GetDomicile ?>" readonly />
						</div>
						<div class="form-group col-md-2">
							<label>Old Region</label>
							<? $GetRegion=get_val("select CdDesc from codes where CdId='$StuRegion' and CdType='REGN'","CdDesc");?>
							<input name="OldRegion" id="OldRegion" class="form-control input-sm" value="<?= $GetRegion ?>" readonly />
						</div>-->
						<div class="col-sm-6" style="padding: 0px;">
							<div class="row">
								<!-- Correspondance address -->
								<div class="form-group col-md-12 col-sm-12">
									<label style="padding-left:0; font-size: 20px;" id="LabelPAddress" class="control-label" for="textinput">Old Correspondance Address</label>
								</div>
								<div class="form-group col-md-12">
									<label>Old Address</label>
									<input name="OldAddress" id="OldAddress" class="form-control input-sm" value="<?= $StuAddrC ?>" readonly />
								</div>
								<div class="form-group col-md-6">
									<label>Old Country</label>
									<? 
										$OldCountry = $StuCountryC;
										select_country("","1","","","form-control input-sm",$disabled,"",$compl,"OldCountry",''); 
									?>
								</div>
								<div class="form-group col-md-6">
									<label>Old State</label>
									<?
										$OldState = $StuStateC;
										select_state("1","","","form-control input-sm",$disabled,'','',"OldState","0");
									?>
								</div>
								<div class="form-group col-md-6">
									<label>Old District</label>
									<? 
										$OldDistrict = $StuDistrictC;
										select_district("1",$required,$size,"form-control input-sm",$disabled,"1",'',"1","OldDistrict","",$StuStateC,"0"); 
									?>
								</div>
								<div class="form-group col-md-6">
									<label>Old Tehsil</label>
									<? 
										$OldTehsil = $StuTehsilC;
										$condition=" where CfTnDsId='$StuDistrictC'";
										select_town("1",$required,$size,"form-control input-sm",$disabled,$condition,'',"OldTehsil","0");
									?>
								</div>
								<div class="form-group col-md-6">
									<label>Old City</label>
									<? 
										$OldCity = $StuCityC;
									?>
									<input name="OldCity" id="OldCity" class="form-control input-sm" value="<?= $OldCity ?>" readonly />
								</div>
								<div class="form-group col-md-6">
									<label>Old Pincode</label>
									<? 
										$OldPincode = $StuPinC;
									?>
									<input name="OldPincode" id="OldPincode" class="form-control input-sm" value="<?= $OldPincode ?>" readonly />
								</div>
							</div>
						</div>

						<div class="col-sm-6" style="padding: 0px;">
							<div class="row">
								<!-- prmanent address -->
								<div class="form-group col-md-12 col-sm-12">
									<label style="padding-left:0; font-size: 20px;" id="LabelPAddress" class="control-label" for="textinput">Old Permanent Address</label>
								</div>
								<div class="form-group col-md-12">
									<label>Old Address</label>
									<input name="OldAddressP" id="OldAddressP" class="form-control input-sm" value="<?= $StuAddrP ?>" readonly />
								</div>
								<div class="form-group col-md-6">
									<label>Old Country</label>
									<? 
										$OldCountryP = $StuCountryP;
										select_country("","1","","","form-control input-sm",$disabled,"",$compl,"OldCountryP",''); 
									?>
								</div>
								<div class="form-group col-md-6">
									<label>Old State</label>
									<? 
										$OldStateP = $StuStateP;
										select_state("1","","","form-control input-sm",$disabled,'','',"OldStateP","0");
									?>
								</div>
								<div class="form-group col-md-6">
									<label>Old District</label>
									<? 
										$OldDistrictP = $StuDistrictP;
										select_district("1",$required,$size,"form-control input-sm",$disabled,"1",'',"1","OldDistrictP","",$StuStateP,"0");
									?>
								</div>
								<div class="form-group col-md-6">
									<label>Old Tehsil</label>
									<? 
										$OldTehsilP = $StuTehsilP;
										$condition=" where CfTnDsId='$StuDistrictP'";
										select_town("1",$required,$size,"form-control input-sm",$disabled,$condition,'',"OldTehsilP","0");
									?>
								</div>
								<div class="form-group col-md-6">
									<label>Old City</label>
									<?
										$OldCityP = $StuCityP;
									?>
									<input name="OldCityP" id="OldCityP" class="form-control input-sm" value="<?= $OldCityP ?>" readonly />
								</div>
								<div class="form-group col-md-6">
									<label>Old Pincode</label>
									<? 
										$OldPincodeP = $StuPinP;
									?>
									<input name="OldPincodeP" id="OldPincodeP" class="form-control input-sm" value="<?= $OldPincodeP ?>" readonly />
								</div>
							</div>
						</div>
						
						<!-- <div class="form-group col-md-2 col-sm-12">
							<label style="padding-left:0;" id="LabelNationality" class="control-label" for="textinput">Nationality</label><span style="color:red"> *</span>
							<? 
							select_country("","1","","","form-control input-sm",$disabled,"",$compl,"StuNationality",'ajax_combo3("StuAddrChangeSave.php","#StuAddrChangeForm","#DivCountry","",".body_overlay","DisplayContry");');
							?>
						</div>
						<div class="form-group col-md-2 col-sm-12">
							<label style="padding-left:0;" id="LabelDomicile" class="control-label" for="textinput">Domicile</label><span style="color:red">*</span>
							<div id="divDom">
								<? SelectCodes("","","form-control input-sm","StuDomicile",$onclick,$compl,"","DO"); ?>
							</div>
						</div>
						<div class="form-group col-md-2 col-sm-12">
							<label style="padding-left:0;" id="LabelRegion" class="control-label" for="textinput">Region</label>
							<? SelectCodes("","","form-control input-sm","StuRegion",$onclick,$compl,"","REGN"); ?>
						</div> -->
						<div class="col-sm-6" style="padding: 0px;">
							<div class="row">
								<!-- Correspondance address -->
								<div class="form-group col-md-12 col-sm-12">
									<label style="padding-left:0; font-size: 20px;" id="LabelPAddress" class="control-label" for="textinput">New Correspondance Address</label>
								</div>
								<div class="form-group col-md-12">
									<label>New Address</label>
									<input name="NewStuAddrC" id="NewStuAddrC" class="form-control input-sm" value="<?= $StuAddrC ?>" >
								</div>
								<div class="form-group col-md-6 col-sm-12" id="DivCountry">
									<? $NewStuCountryC=$StuCountryC;?>
									<label style="padding-left:0;" id="LabelCountry" class="control-label" for="textinput">Country</label><span style="color:red"> *</span>
									<? select_country("","1","","","form-control input-sm",$disabled,"",$compl,"NewStuCountryC",''); ?>
								</div>
								<div class="form-group col-md-6 col-sm-12">
									<? 
									if ($PipeArrayNewData[2] == '') {
										$NewStuStateC=$StuStateC;
									}else{
										$NewStuStateC=$PipeArrayNewData[2];
									}
									?>
									<label style="padding-left:0;" id="LabelState" class="control-label" for="textinput">State</label><span style="color:red"> *</span>
									<div id="DivStateC">
										<?
										select_state("1","","","form-control input-sm",$disabled,'','ajax_combo3("StuAddrChangeSave.php","#StuAddrChangeForm","#DivDistrictC","",".body_overlay","StateC");',"NewStuStateC","0");
										?>
									</div>
								</div>

								<div class="form-group col-md-6 col-sm-12">
									<? 
									if ($PipeArrayNewData[3] == '') {
										$NewStuDistrictC=$StuDistrictC;
									}else{
										$NewStuDistrictC=$PipeArrayNewData[3];
									}
									?>
									<label style="padding-left:0;" id="LabelDistrict" class="control-label" for="textinput">District</label>
									<div id="DivDistrictC">
										<? select_district("1",$required,$size,"form-control input-sm",$disabled,"1",'ajax_combo3("StuAddrChangeSave.php","#StuAddrChangeForm","#DivTownC","",".body_overlay","DistrictC");',"1","NewStuDistrictC","",$NewStuStateC,"0"); ?>
									</div>
								</div>
								<div class="form-group col-md-6 col-sm-12">
									<? 
									if ($PipeArrayNewData[4] == '') {
										$NewStuTehsilC=$StuTehsilC;
									}else{
										$NewStuTehsilC=$PipeArrayNewData[4];
									}
									?>
									<label style="padding-left:0;" id="LabelTehsil" class="control-label" for="textinput">Tehsil</label><!--<span style="color:red"> *</span>-->
									<div id="DivTownC">
										<?
										$condition=" where CfTnDsId='$NewStuDistrictC'";
										select_town("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("StuAddrChangeSave.php","#StuAddrChangeForm","#ShowList","",".body_overlay","TownC");',"NewStuTehsilC","0");
										$condition="";
										?>
									</div>
								</div>
								<div style="clear: both;"></div>
								<div class="form-group col-md-6 col-sm-12">
									<label style="padding-left:0;" id="LabelCity"  class="control-label" for="textinput">City / Village</label><span style="color:red"> *</span>
									<? 
									if ($PipeArrayNewData[5] == '') {
										$NewStuCityC=$StuCityC;
									}else{
										$NewStuCityC=$PipeArrayNewData[5];
									}
									?>
									<input class="form-control input-sm" type="text" id="NewStuCityC" name="NewStuCityC" value="<?= $NewStuCityC?>" />
								</div>
								<div class="form-group col-md-6 col-sm-12">
									<label style="padding-left:0;" id="LabelPincode" class="control-label" for="textinput">Pincode</label><span style="color:red"> *</span>
									<? 
									if ($PipeArrayNewData[6] == '') {
										$NewStuPinC=$StuPinC;
									}else{
										$NewStuPinC=$PipeArrayNewData[6];
									}
									?>
									<input class="form-control input-sm" type="text" id="NewStuPinC" name="NewStuPinC" maxlength="6" pattern="[1-9][0-9]{5}" value="<?= $NewStuPinC?>" />
								</div>
							</div>
						</div>

						<div class="col-sm-6" style="padding: 0px;">
							<div class="row">
								<!-- prmanent address -->
								<div class="form-group col-md-12 col-sm-12">
									<label style="padding-left:0; font-size: 20px;" id="LabelPAddress" class="control-label" for="textinput">New Permanent Address</label>
								</div>
								<div class="form-group col-md-12 col-sm-12">
									<label style="padding-left:0;" id="LabelPAddress" class="control-label" for="textinput">Address</label>
									&nbsp;&nbsp;<input type="checkbox" name="StuSameAddr" id="StuSameAddr" value="1" onchange="ChkAddress();" /> Same as Correspondance Address
									<input class="form-control input-sm" type="text" id="NewStuAddrP" name="NewStuAddrP" value="<?= $StuAddrP ?>" />
								</div>
								<div class="form-group col-md-6 col-sm-12" id="DivCountry">
									<label style="padding-left:0;" id="LabelCountry" class="control-label" for="textinput">Country</label><span style="color:red"> *</span>
									<? $NewStuCountryP = $StuCountryP ?>
									<? select_country("","1","","","form-control input-sm",$disabled,"",$compl,"NewStuCountryP",'ajax_combo3("StuAddrChangeSave.php","#StuAddrChangeForm","#DivStateP","",".body_overlay","CountryP");'); ?>
								</div>
								<div class="form-group col-md-6 col-sm-12">
									<? 
									if ($PipeArrayNewData[9] == '') {
										$NewStuStateP=$StuStateP;
									}else{
										$NewStuStateP=$PipeArrayNewData[9];
									}
									?>
									<label style="padding-left:0;" id="LabelState" class="control-label" for="textinput">State</label><span style="color:red"> *</span>
									<div id="DivStateP">
										<?
										$condition=" where CountryId='$StuCountryP'";
										select_state("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("StuAddrChangeSave.php","#StuAddrChangeForm","#DivDistrictP","",".body_overlay","StateP");',"NewStuStateP","0");
										$condition="";
										?>
									</div>
								</div>
								<div class="form-group col-md-6 col-sm-12">
									<? 
									if ($PipeArrayNewData[10] == '') {
										$NewStuDistrictP=$StuDistrictP;
									}else{
										$NewStuDistrictP=$PipeArrayNewData[10];
									}
									?>
									<label style="padding-left:0;" id="LabelDistrict" class="control-label" for="textinput">District</label>
									<div id="DivDistrictP">
										<? select_district("1",$required,$size,"form-control input-sm",$disabled,"1",'ajax_combo3("StuAddrChangeSave.php","#StuAddrChangeForm","#DivTownP","",".body_overlay","DistrictP");',"1","NewStuDistrictP","",$StuStateC,"0"); ?>
									</div>
								</div>
								<div class="form-group col-md-6 col-sm-12">
									<? 
									if ($PipeArrayNewData[11] == '') {
										$NewStuTehsilP=$StuTehsilP;
									}else{
										$NewStuTehsilP=$PipeArrayNewData[11];
									}
									?>
									<label style="padding-left:0;" id="LabelTehsil" class="control-label" for="textinput">Tehsil</label><!--<span style="color:red"> *</span>-->
									<div id="DivTownP">
										<?
										$condition=" where CfTnDsId='$NewStuDistrictP'";
										select_town("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("StuAddrChangeSave.php","#StuAddrChangeForm","#ShowList","",".body_overlay","TownP");',"NewStuTehsilP","0");
										$condition="";
										?>
									</div>
								</div>
								<div style="clear: both;"></div>
								<div class="form-group col-md-6 col-sm-12">
									<label style="padding-left:0;" id="LabelCity"  class="control-label" for="textinput">City / Village</label><span style="color:red"> *</span>
									<? 
									if ($PipeArrayNewData[12] == '') {
										$NewStuCityP=$StuCityP;
									}else{
										$NewStuCityP=$PipeArrayNewData[12];
									}
									?>
									<input class="form-control input-sm" type="text" id="NewStuCityP" name="NewStuCityP" value="<?= $NewStuCityP;?>" />
								</div>
								<div class="form-group col-md-6 col-sm-12">
									<label style="padding-left:0;" id="LabelPincode" class="control-label" for="textinput">Pincode</label><span style="color:red"> *</span>
									<? 
									if ($PipeArrayNewData[13] == '') {
										$NewStuPinP=$StuPinP;
									}else{
										$NewStuPinP=$PipeArrayNewData[13];
									}
									?>
									<input class="form-control input-sm" type="text" id="NewStuPinP" name="NewStuPinP" maxlength="6" pattern="[1-9][0-9]{5}" value="<?= $NewStuPinP;?>" />
								</div>
							</div>
						</div>
						

						
						<!-- Line Four Start -->
						
						<!-- Line Four End -->
						<?
					}
					?>
					<div style="clear: both;"></div>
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
					} ?> 
					<div class="form-group col-md-4 col-sm-12">
						<label>Reason For Address Change</label>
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
			                    <!-- <input type="button" class="btn btn-success btn-sm PatBtn" name="PatBtn" id="PatBtn" onclick='ajax_combo3("StuAddrChangeSave.php","#StuAddrChangeForm","#ShowList","",".body_overlay","PayNow","<? echo $ReqId; ?>");' value="Pay Now" style="width: 20%; margin-top: 35px; margin-right:28px;" disabled="" /> -->
                        		<a href="StuCorrReq.php" name="backbtn" id="backbtn" class="btn btn-danger" style="border-radius: 1px; margin-top: 35px;width: 20%; padding: 5px 8px;font-size: 12px;">Back</a>
	                		<?
	                		}else{
	                		?>
			                    <input type="button" class="btn btn-primary btn-sm BtnApproveReq" name="BtnApproveReq" id="BtnApproveReq" onclick='ajax_combo3("StuAddrChangeSave.php","#StuAddrChangeForm","#ShowList","",".body_overlay","ApproveRequest","<? echo $ReqId; ?>");' value="Approve" style="width: 20%; margin-right:28px; margin-top: 35px;" />
			                    <input type="button" class="btn btn-primary btn-sm BtnRejectReq" name="BtnRejectReq" id="BtnRejectReq" onclick='ajax_combo3("StuAddrChangeSave.php","#StuAddrChangeForm","#ShowList","",".body_overlay","RejectRequest","<? echo $ReqId; ?>");' value="Reject" style="width: 20%; margin-right:28px; margin-top: 35px;" disabled />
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
	            url: "StuAddrChangeSave.php?spcl_value=<?= $BtnReqMode; ?>&del_id="+ReqId,
	            type: "POST",
	            data:  new FormData($('#StuAddrChangeForm')[0]),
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
<script type="text/javascript">
	function ChkAddress()
	{
		if($("#StuSameAddr").prop("checked") == true)
		{
			var StuAddrC=$("#NewStuAddrC").val();
			var StuCountryC=$("#NewStuCountryC").val();
			var StuStateC=$("#NewStuStateC").val();
			var StuDistrictC=$("#NewStuDistrictC").val();
			var StuTehsilC=$("#NewStuTehsilC").val();
			var StuCityC=$("#NewStuCityC").val();
			var StuPinC=$("#NewStuPinC").val();
			$("#NewStuAddrP").val(StuAddrC);
			$("#NewStuCountryP").val(StuCountryC);
			ajax_combo3("StuAddrChangeSave.php","#StuAddrChangeForm","#DivStateP","",".body_overlay","CountryS");
			ajax_combo3("StuAddrChangeSave.php","#StuAddrChangeForm","#DivDistrictP","",".body_overlay","StateS");
			ajax_combo3("StuAddrChangeSave.php","#StuAddrChangeForm","#DivTownP","",".body_overlay","DistrictS");
			$("#NewStuCityP").val(StuCityC);
			$("#NewStuPinP").val(StuPinC);
			$("#NewStuAddrP").prop("disabled",true);
			$("#NewStuCountryP").prop("disabled",true);
			$("#NewStuCityP").prop("disabled",true);
			$("#NewStuPinP").prop("disabled",true);

		}
		else
		{
			$("#NewStuAddrP").val("");
			$("#NewStuCountryP").val("");
			$("#NewStuStateP").val("");
			$("#NewStuDistrictP").val("");
			$("#NewStuTehsilP").val("");
			$("#NewStuCityP").val("");
			$("#NewStuPinP").val("");

			$("#NewStuAddrP").prop("disabled",false);
			$("#NewStuCountryP").prop("disabled",false);
			$("#NewStuStateP").prop("disabled",false);
			$("#NewStuDistrictP").prop("disabled",false);
			$("#NewStuTehsilP").prop("disabled",false);
			$("#NewStuCityP").prop("disabled",false);
			$("#NewStuPinP").prop("disabled",false);
		}
	}

	function UnChkAddress()
	{
		if($("#StuSameAddr").prop("checked") == true)
		{
			$("#NewStuSameAddr").prop("checked", false);
			$("#NewStuAddrP").val("");
			$("#NewStuCountryP").val("");
			$("#NewStuStateP").val("");
			$("#NewStuDistrictP").val("");
			$("#NewStuTehsilP").val("");
			$("#NewStuCityP").val("");
			$("#NewStuPinP").val("");

			$("#NewStuAddrP").prop("disabled",false);
			$("#NewStuCountryP").prop("disabled",false);
			$("#NewStuStateP").prop("disabled",false);
			$("#NewStuDistrictP").prop("disabled",false);
			$("#NewStuTehsilP").prop("disabled",false);
			$("#NewStuCityP").prop("disabled",false);
			$("#NewStuPinP").prop("disabled",false);
		}
	}
</script>
	<script>
		
		// setTimeout(function(){ ajax_combo3("StuAddrChangeSave.php","#StuAddrChangeForm","#DivDistrictC","","","StateC","<? echo $PipeArrayOldData[2]; ?>"); }, 500);
		// setTimeout(function(){ ajax_combo3("StuAddrChangeSave.php","#StuAddrChangeForm","#DivDistrictP","","","StateP","<? echo $PipeArrayOldData[9]; ?>"); }, 500);
		// setTimeout(function(){ ajax_combo3("StuAddrChangeSave.php","#StuAddrChangeForm","#DivTownC","","","DistrictC","<? echo $PipeArrayOldData[3]; ?>"); }, 500);
		// setTimeout(function(){ ajax_combo3("StuAddrChangeSave.php","#StuAddrChangeForm","#DivTownP","","","DistrictP","<? echo $PipeArrayOldData[10]; ?>"); }, 500);
		// setTimeout(function(){
		// 	$("#NewStuStateC option[value='<? echo $PipeArrayOldData[2]; ?>']").attr("selected","selected");
		// 	$("#NewStuStateP").val("<? echo $PipeArrayOldData[9]; ?>");
		// 	//$("#NewStuStateC").val("<? echo $PipeArrayOldData[2]; ?>");
		// 	$("#NewStuDistrictP").val("<? echo $PipeArrayOldData[10]; ?>");
		// 	$("#NewStuDistrictC").val("<? echo $PipeArrayOldData[3]; ?>");
		// 	$("#NewStuTehsilP").val("<? echo $PipeArrayOldData[11]; ?>");
		// 	$("#NewStuTehsilC").val("<? echo $PipeArrayOldData[4]; ?>");
		// 	//
		// 	$("#NewStuAddrC").val("<?= $PipeArrayOldData[0] ?>"); 
		// 	$("#NewStuCityC").val("<?= $PipeArrayOldData[5] ?>");
		// 	$("#NewStuPinC").val("<?= $PipeArrayOldData[6] ?>"); 
		// 	$("#NewStuAddrP").val("<?= $PipeArrayOldData[7] ?>"); 
		// 	$("#NewStuCityP").val("<?= $PipeArrayOldData[12] ?>"); 
		// 	$("#NewStuPinP").val("<?= $PipeArrayOldData[13] ?>");
		// }, 8000);
	</script>