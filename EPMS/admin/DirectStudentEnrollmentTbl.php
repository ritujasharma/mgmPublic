<script>
function FuncSelectAll()
{
	var checkboxes = document.getElementsByName('StudentList[]');
	var button = document.getElementById('SelectAll');

	if(button.value == 'Select All'){
		button.value = 'Deselect All';
		for (var i in checkboxes){
			checkboxes[i].checked = 'FALSE';
		}
	}
	else{
		button.value = 'Select All';
		for (var i in checkboxes){
			checkboxes[i].checked = '';
		}
	}
}
</script>
<table id="myTable" class="table table-hover" width="100%">
    <thead>
        <tr>
            <th style="text-align:center">Sr. No</th>
            <th style="text-align:center">PR No.</th>
            <th style="text-align:center">Eligibility No </th>
            <th style="text-align:left">Student Name</th>
            <th style="text-align:center">Mobile No.</th>
            <th style="text-align:left">Email Id</th>
           
            <th style="text-align:left">Category</th>
           
			<th style="text-align:center">Remark</th>
			<th style="text-align:center">Fees Paid</th>
			<!-- <th style="text-align:center">View Profile</th> -->
			<th style="text-align:center">Enrollement Form</th>
			
			<th style="text-align:center">Action</th>
        </tr>
    </thead>
    <tbody>
    <?
		$SqlCtWrkFlwProcess="SELECT WrkFlwPId FROM `CtWrkFlwProcess` WHERE `WrkFlwId` = 2 and WrkFlwOrder in ('1','2')";
		$ResCtWrkFlwProcess=fexecute($SqlCtWrkFlwProcess);
        unset($WrkFlw);
        while($GetCtWrkFlwProcess=farray_fetch($ResCtWrkFlwProcess))
        {
			extract($GetCtWrkFlwProcess);
			$WrkFlw[]=$WrkFlwPId;
		}

		$SqlStudentList="select distinct(a.StuUniqId), a.StuId, a.StuFullNameEng, a.StuFirstNameEng, a.StuMidNameEng, a.StuLastNameEng, a.StuGender, a.StuBirthDate, a.EntryStat, a.RejectStat, a.StuWrkFlwMode ,a.StuRgNo,a.StuEnrollNo,a.EntryRemark,a.RejectStat from TabStuPersonal as a inner join TabStuAcademic as b on a.StuId=b.StuId and a.StuUniqId=b.StuUniqId and a.StuStat=b.StuStat and a.StuSnNo='$sel_session' and a.StuStat='1' and b.StuAcadFacId='$FacId' and b.StuAcadCoLvl='$sel_level' and b.StuAcadCoId='$sel_course' and b.StuAcadBrId='$sel_branch' and b.StuAcadEmId='$EmId' and b.StuAcadCgId='$sel_college' and a.StuStat='1' and b.StuStat='1'";
        $ResStudentList=fexecute($SqlStudentList);
        $Count=0;
        while($GetStudentList=farray_fetch($ResStudentList))
        {
            extract($GetStudentList);
			$StudentName=$StuFirstNameEng." ".$StuMidNameEng." ".$StuLastNameEng;
			if(PARAM_CONFIG_MODE=='SSUHS'){
				$StudentName=$StuFullNameEng;
			}
			$StuMobNo='NA';
			$StuEmailId='NA';
			$SqlTabStuAddress="select StuMobNo, StuEmailId from TabStuAddress where StuUniqId='$StuUniqId' and StuId='$StuId' limit 1";
			$ResSqlTabStuAddress=fexecute($SqlTabStuAddress);
			$RowSqlTabStuAddress=farray_fetch($ResSqlTabStuAddress);
			extract($RowSqlTabStuAddress);
			$StuCaste=get_val("select CatCode from CtCatMaster where CatId=(select StuConstiCate from TabStuReservation where StuUniqId='$StuUniqId' limit 1) limit 1","CatCode");
			///$StuPhyHand=get_val("select PhyHandName from PhyHandMaster where PhyHandId=(select StuPhyHand from TabStuReservation where StuUniqId='$StuUniqId' limit 1) limit 1","PhyHandName");
			//if($StuPhyHand==''){$StuPhyHand="NA";}
			//if($StuGender=="M"){ $StuGenderVal="Male"; }
			//elseif($StuGender=="F"){ $StuGenderVal="Female"; }
			$CfIsProv=get_val("select CfIsProv from icrregnforms where RgNo='$StuRgNo' and CfCoId='$sel_course' limit 1","CfIsProv");
			
			$PROV_PRN_IDENTIFIER='';
			
			if(SHOW_PROV_PRN_IDENTIFIER=='True' and $CfIsProv=='Y')
			{
				$PROV_PRN_IDENTIFIER=PROV_PRN_IDENTIFIER;
			}
?>
			<tr>
				<td style="text-align:center; vertical-align:middle;"><? echo ++$Count; ?></td>
				<td style="text-align:center; vertical-align:middle;"><? echo $PROV_PRN_IDENTIFIER.$StuRgNo; ?></td>
				<td style="text-align:center; vertical-align:middle;"><? echo $PROV_PRN_IDENTIFIER.$StuEnrollNo; ?></td>
				<td style="text-align:left; vertical-align:middle;"><? echo $StudentName; ?></td>
				<td style="text-align:center; vertical-align:middle;"><? echo $StuMobNo; ?></td>
				<td style="text-align:left; vertical-align:middle;"><? echo $StuEmailId; ?></td>
				<td style="text-align:left; vertical-align:middle;"><? echo $StuCaste; ?></td>
				<td style="text-align:center; vertical-align:middle;">
					<?PHP 
					if(!empty($EntryRemark))
					{?>
						<a href="#" class="ModalForRemark" style="color:green; text-decoration:none;" data-toggle="modal" data-target="#ModalForRemark<? echo $StuId; ?>" data-prod-id="Remark<? echo $StuId; ?>" data-id="<? echo $StuId.'|'.$RejectStat; ?>" title="View Details">
							<i class="fa fa-comment" style="font-size:15px;padding-right:2px;" aria-hidden="true"></i>
						</a> <?
					}?>
				</td>
				<td style="text-align:center; vertical-align:middle;">
					<i class='fa fa-inr'></i>
					<?php
						$StudPaidFeesSql = "SELECT PaymentAmnt from PaymentResponse  JOIN StuAdmPaymentDetails  ON StuId = StuAdmPayStuId and PaymentId = StuAdmPayResId and EmId=StuAdmPayEmId  where Module='AF' and PaymentStat='1' and  SnNo='$sel_session' and EmId='$EmId' and StuId='$StuId' and StuAdmPayModule='AF' and StuAdmPaidStat='1' and StuAdmPayStat='1' and StuAdmPaySnNo='$sel_session' and StuAdmPayCoId='$sel_course'  and StuAdmPayEmId='$EmId' and StuAdmPayStuId='$StuId'";
						echo $StudPaidFees = get_val($StudPaidFeesSql,"PaymentAmnt");
						if ($StudPaidFees=="")
						{
							echo $StudPaidFees = "0";
						}
					?>
				</td>
				
				<?php 
					if (PARAM_CONFIG_MODE=='GU') 
    				{	?>
    					<td style="text-align:center; vertical-align:middle;">
							<a href="gondwanaUnivForm.php?A=<? echo base64_encode($StuUniqId); ?>&sel_session=<? echo $sel_session; ?>&DD=<?=base64_encode($StuId);?>" target="_blank" style="color:green; text-decoration:none;" title="View Form"><i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a>
						</td>
    				<?	}else{ ?>
    					<td style="text-align:center; vertical-align:middle;">
							<a href="BulkEnrollFormPdf.php?A=<? echo base64_encode($StuUniqId); ?>&sel_session=<? echo $sel_session; ?>&DD=<?=base64_encode($StuId);?>&FacId=<? echo $FacId; ?>&sel_level=<? echo $sel_level; ?>&sel_course=<? echo $sel_course; ?>&sel_branch=<? echo $sel_branch; ?>&EmId=<? echo $EmId; ?>&sel_college=<? echo $sel_college; ?>" target="_blank" style="color:red; text-decoration:none;" title=""><i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a>
						</td>
    				<? }
				?>
			
				<td style="text-align:center; vertical-align:middle;">
					<a style="color:green; text-decoration:none;" href="TabStudRegForm.php?A=<? echo base64_encode($StuUniqId); ?>&DD=<? echo base64_encode($StuId); ?>&Mode=DirectEnroll&sel_session=<? echo $sel_session; ?>&FacId=<? echo $FacId; ?>&sel_level=<? echo $sel_level; ?>&sel_course=<? echo $sel_course; ?>&sel_branch=<? echo $sel_branch; ?>&EmId=<? echo $EmId; ?>&sel_college=<? echo $sel_college; ?>" title="Edit Profile"><i class="fa fa-pencil" aria-hidden="true" style="color:green;font-size:18px;"></i></a> 
					<? if(in_array($EntryStat,$WrkFlw) or PARAM_CONFIG_MODE=='SSUHS')
					{
						$DelPara="|".$StuUniqId."|".$StuId."|";?>
						|<a href="#" onclick="return del_Stud('<? echo $DelPara ?>');"><i class="fa fa-trash-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a><?
					}
					
					if(PRN_DUAL_FORM!='3')
					{ ?>
						| 
						<!-- <a style="color:green; text-decoration:none;" href="TabStudRegForm.php?DPA=<? echo base64_encode("DUALFORM");?>&A=<? echo base64_encode($StuUniqId);?>&sel_session=<? echo $sel_session; ?>&FacId=<? echo $FacId; ?>&sel_level=<? echo $sel_level; ?>&sel_course=<? echo $sel_course; ?>&sel_branch=<? echo $sel_branch; ?>&EmId=<? echo $EmId; ?>&sel_college=<? echo $sel_college; ?>" title="For Dual Form Click Here">Dual Admission</a> -->

						<a style="color:green; text-decoration:none;" href="DirectStudentEnrollment.php?DPA=<? echo base64_encode("DUALFORM");?>&AA=<? echo base64_encode($StuUniqId);?>" target="_blank" title="For Dual Form Click Here">Dual Admission</a>
					<? } ?>
				</td>
			</tr>
			<input type="hidden" name="AllStudentUniqueId[]" id="AllStudentUniqueId[]" value="<? echo $StuUniqId; ?>" />

			<div id="ModalForRemark<? echo $StuId; ?>" class="modal fade" role="dialog">
				<div class="modal-dialog" style="left:auto !important; width:80% !important; height:70% !important; padding-top:0px;">
					<div class="modal-content">
						<div class="modal-header">
							<button type="button" class="close" data-dismiss="modal">&times;</button>
							<h4 class="modal-title"><p id="TitleEdu" style="margin-bottom:0px;"></p> Remark Details </h4>
						</div>
						<div class="modal-body" id="Remark<? echo $StuId; ?>">
							
						</div>
					</div>
				</div>
			</div>
    <?
        }
        if($Count==0)
        {
    ?>
            <tr>
                <td style="text-align:center;color:red; vertical-align:middle;" colspan="9">No Records Found...!</td>
                <script>$("#Entpdf").prop("disabled", true);$("#Entexcl").prop("disabled", true);</script>
            </tr>
    <?
        }
    ?>
    </tbody>
</table>
<?
	$TotalCount=get_val("select Intake from cocolleges where SnNo='$sel_session' and CfCgId='$sel_college' and CfCoId='$sel_course' and CfBrId='$sel_branch' and CfIntkLvl='2' order by id desc limit 1","Intake");
	if($TotalCount=='')
	{
		$TotalCount=get_val("select Intake from cocolleges where SnNo='$sel_session' and CfCgId='$sel_college' and CfCoId='$sel_course' and CfIntkLvl='1' order by id desc limit 1","Intake");
	}
	$VacantCount=$TotalCount-$Count;
?>
<script>$("#VacantSeat").val("<? echo $VacantCount; ?>"); ajax_combo3("DirectStudentEnrollmentSave.php","#DirectStudentEnrollment","#SaveMessage","",".body_overlay","CheckCutOff");</script>
<script>$("#TotalStudMsg").html("** Total Seat Count: <? echo $TotalCount; ?>");</script>
<script>$("#EnrollStudMsg").html("** Enrolled Seat Count: <? echo $Count; ?>");</script>
<script>$("#VacantStudMsg").html("** Vacant Seat Count: <? echo $VacantCount; ?>");</script>
