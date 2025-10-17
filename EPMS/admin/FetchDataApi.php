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
<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");

session_start();
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');

$ApiStat=$ApiArrOfCoCollegesDetails[0];
if($ApiStat=='1')
{
	$ApiUrl=$ApiArrOfCoCollegesDetails[1];
	$ApiPwd=$ApiArrOfCoCollegesDetails[2];

	$GetData=curl_init();
	curl_setopt($GetData, CURLOPT_URL, $ApiUrl);
	curl_setopt($GetData, CURLOPT_HTTPHEADER, array('Authorization: Basic '.$ApiPwd, 'Content-Type: application/json'));
	curl_setopt($GetData, CURLOPT_SSL_VERIFYPEER, false);
	curl_setopt($GetData, CURLOPT_RETURNTRANSFER, true);
	$HttpCode=curl_getinfo($GetData, CURLINFO_HTTP_CODE);
	$CurlError=curl_error($GetData);
	$JsonDataString=curl_exec($GetData);
	$ArrayData=json_decode($JsonDataString, true);
	curl_close($GetData);
	
	foreach($ArrayData as $SingleArray)
	{
		unset($ArrCollegeDetails);
		unset($ArrCourseAssignDetails);
		foreach($SingleArray as $Key => $Element)
		{
			if($Key=="CourseDetails" or $Key=="Faculties" or $Key=="CollegeStatus" or $Key=="CollegeCategory" or $Key=="CollegeTypeId")
			{
				if(!empty($Element))
				{
					if($Key=="Faculties" or $Key=="CollegeStatus" or $Key=="CollegeCategory" or $Key=="CollegeTypeId")
					{
						unset($ArrPipeSep);
						foreach($Element as $SubKey => $SubElement)
						{
							$ArrPipeSep[]=$SubElement;
						}
						$ArrCollegeDetails[]='|'.implode('|', $ArrPipeSep).'|';
					}
					elseif($Key=="CourseDetails")
					{
						foreach($Element as $SubKey => $SubElement)
						{
							if(!empty($SubElement))
							{
								unset($ArrSingleCourseAssign);
								foreach($SubElement as $SubSubKey => $SubSubElement)
								{
									$ArrSingleCourseAssign[]=$SubSubElement;
								}
								$ArrCourseAssignDetails[]=$ArrSingleCourseAssign;
							}
						}
					}
				}
			}
			elseif($Key!="APIId" and $Key!="SourceSystemId" and $Key!="ProjectId")
			{
				$ArrCollegeDetails[]=$Element;
			}
		}	
		
		$CgUnivId=$ArrCollegeDetails[0];
		$CgId=$ArrCollegeDetails[1];
		$CgCode=$ArrCollegeDetails[2];
		$CgName=$ArrCollegeDetails[3];
		$CgName = mysqli_real_escape_string($conn, $CgName);
		$CgNameMrth=$ArrCollegeDetails[4];
		$CgNameMrth = mysqli_real_escape_string($conn, $CgNameMrth);
		$CfCgStat=$ArrCollegeDetails[5];
		$CfCgCate=$ArrCollegeDetails[6];
		$CfCgTypeAcad=$CfCgType=$ArrCollegeDetails[7];
		$CfAdd1=$ArrCollegeDetails[8];
		$CgAddressMrth=$ArrCollegeDetails[9];
		$CfTnId=$ArrCollegeDetails[10];
		$CfDsId=$ArrCollegeDetails[12];
		$CfDivision=get_val("select CfDivId from Districts where CfDsId='$CfDsId' limit 1","CfDivId");
		$CfCgAffTo=1;
		$CfCgAffStat=$ArrCollegeDetails[19];
		$CfCgPrinName=$ArrCollegeDetails[20];
		$PrincipalNameMrth=$ArrCollegeDetails[21];
		$CfCgPrinEmail=$ArrCollegeDetails[22];
		$CfCgPrinContact=$ArrCollegeDetails[23];
		$PrincipalContactMrth=$ArrCollegeDetails[24];
		$CfCgWeb=$ArrCollegeDetails[25];
		$CfCgMin=$ArrCollegeDetails[26];
		$CfFcId=$ArrCollegeDetails[27];
		
		$ChkCgId=get_val("select CgId from Colleges where CgId='$CgId' and EntryStat='1' limit 1","CgId");
		if($ChkCgId=='')
		{
			$InsColleges="insert into Colleges (`CgId`, `CgUnivId`, `CgCode`, `CgName`, `CgNameMrth`, `CfCgStat`, `CfCgCate`, `CfCgType`, `CfCgTypeAcad`, `CfAdd1`, `CgAddressMrth`, `CfTnId`, `CfDsId`, `CfDivision`, `CfCgAffTo`, `CfCgAffStat`, `CfCgPrinName`, `PrincipalNameMrth`, `CfCgPrinEmail`, `CfCgPrinContact`, `PrincipalContactMrth`, `CfCgWeb`, `CfCgMin`, `CfFcId`, `EntryBy`, `EntryStat`, `EntryTime`) values ('$CgId', '$CgUnivId', '$CgCode', '$CgName', '$CgNameMrth', '$CfCgStat', '$CfCgCate', '$CfCgType', '$CfCgTypeAcad', '$CfAdd1', '$CgAddressMrth', '$CfTnId', '$CfDsId', '$CfDivision', '$CfCgAffTo', '$CfCgAffStat', '$CfCgPrinName', '$PrincipalNameMrth', '$CfCgPrinEmail', '$CfCgPrinContact', '$PrincipalContactMrth', '$CfCgWeb', '$CfCgMin', '$CfFcId', '$login_id', '1', '$TimeStamp')";
			$ResInsColleges=fexecute($InsColleges);
		}
		else
		{
			$UpdColleges="update Colleges set CgCode='$CgCode', CgUnivId='$CgUnivId', CgName='$CgName', CgNameMrth='$CgNameMrth', CfCgStat='$CfCgStat', CfCgCate='$CfCgCate', CfCgType='$CfCgType', CfCgTypeAcad='$CfCgTypeAcad', CfAdd1='$CfAdd1', CgAddressMrth='$CgAddressMrth', CfTnId='$CfTnId', CfDsId='$CfDsId', CfDivision='$CfDivision', CfCgAffTo='$CfCgAffTo', CfCgAffStat='$CfCgAffStat', CfCgPrinName='$CfCgPrinName', PrincipalNameMrth='$PrincipalNameMrth', CfCgPrinEmail='$CfCgPrinEmail', CfCgPrinContact='$CfCgPrinContact', PrincipalContactMrth='$PrincipalContactMrth', CfCgWeb='$CfCgWeb', CfCgMin='$CfCgMin', CfFcId='$CfFcId' where CgId='$ChkCgId limit 1'";
			$ResUpdColleges=fexecute($UpdColleges);
		}

		
		foreach($ArrCourseAssignDetails as $SingleCourseAssign)
		{
			$SnNo=$SingleCourseAssign[8];
			$SnSrNo=GetSnSrNo($SnNo);
			$CCgCode=$CgCode;
			$CfCgId=$CgId;
			$CfIntkLvl='2';
			$CfCoId=$SingleCourseAssign[2];
			$CCoCode=get_val("select CoCode from Courses where CfCoId='$CfCoId' limit 1","CoCode");
			$CoName=get_val("select CoName from Courses where CfCoId='$CfCoId' limit 1","CoName");
			$CfBrIdAffi=$SingleCourseAssign[4];
			$Intake=$SingleCourseAssign[7];
			$CfLevelId=get_val("select CfLevelId from Courses where CfCoId='$CfCoId' limit 1","CfLevelId");
			$RecIntake='0';
			$PermIntake='0';
			$YearOfEst='0';

			$SqlFetchAllBrPattern="select CfBrId, branch_name, branch_code from branch where (CfBrId='$CfBrIdAffi' or PBrId='$CfBrIdAffi') and EntryStat='1'";
			$ResFetchAllBrPattern=fexecute($SqlFetchAllBrPattern);
			while($GetFetchAllBrPattern=farray_fetch($ResFetchAllBrPattern))
			{
				extract($GetFetchAllBrPattern);
				$CgCoBrKey=$CfCgId.$CfCoId.$CfBrId;
				$ChkCoCgId=get_val("select id from cocolleges where SnNo='$SnNo' and CfCgId='$CfCgId' and CfCoId='$CfCoId' and CfBrId='$CfBrId' limit 1","id");
				if($SnSrNo!='')
				{
					if($ChkCoCgId=='')
					{
						$InsCoColleges="insert into cocolleges (`SnNo`, `SnSrNo`, `CgCoBrKey`, `CCgCode`, `CfCgId`, `CfIntkLvl`, `CCoCode`, `CfCoId`, `CfBrId`, `Intake`, `CfLevelId`, `RecIntake`, `PermIntake`, `YearOfEst`, `EntryStat`, `EntryTime`) values ('$SnNo', '$SnSrNo', '$CgCoBrKey', '$CCgCode', '$CfCgId', '$CfIntkLvl', '$CCoCode', '$CfCoId', '$CfBrId', '$Intake', '$CfLevelId', '$RecIntake', '$PermIntake', '$YearOfEst', '1', '$TimeStamp')";
						$ResInsCoColleges=fexecute($InsCoColleges);
					}
					else
					{
						$UpdCoColleges="update cocolleges set Intake='$Intake' where id='$ChkCoCgId' limit 1";
						$ResUpdCoColleges=fexecute($UpdCoColleges);
					}
				}
				elseif($SnSrNo1=='')
				{
					echo "<br> Institute API :- Invalid Academic Year Id : ".$SnNo." Found...!";
				}
			}

			$ArrOfYrAcad[]=GetSnName($SnNo);
			$ArrOfCgCode[]=$CCgCode;
			$ArrOfCgName[]=$CgName;
			$ArrOfCoCode[]=$CCoCode;
			$ArrOfCoName[]=$CoName;
			$ArrOfBrCode[]=$branch_code;
			$ArrOfBrName[]=$branch_name;
			$ArrOfIntake[]=$Intake;
		}
	}
	?>
	<br>
	<br>
	<br>
	<h3 style="color:green; text-align:center;">College To Program / <?php echo $CourseCaption; ?> Assignment ---> Affiliation Data Synchronized Successfully...!</h3>
	<br>
	<br>
	<br>
	<table id="myTable" class="table table-hover">
	<thead>
		<tr>
			<th style="text-align:center;">No.</th>
			<th style="text-align:center;">Academic Year</th>
			<th>College Name</th>
			<th><?php echo $CourseCaption; ?> Name</th>
			<th>Branch Name</th>
			<th style="text-align:center;">Intake</th>
		</tr>
	</thead>
	<tbody>
	<?php
	foreach($ArrOfCgCode as $ApiIndex1 => $SingleCgCode)
	{
		?>
		<tr>
			<td style="text-align:center;"><?php echo ++$Cntr; ?></td>
			<td style="text-align:center;"><?php echo $ArrOfYrAcad[$ApiIndex1]; ?></td>
			<td><?php echo $ArrOfCgName[$ApiIndex1]; ?></td>
			<td><?php echo $ArrOfCoName[$ApiIndex1]; ?></td>
			<td><?php echo $ArrOfBrName[$ApiIndex1]; ?></td>
			<td style="text-align:center;"><?php echo $ArrOfIntake[$ApiIndex1]; ?></td>
		</tr>
		<?php
	}
	?>
	</tbody>
	</table>
	<?
}

$ApiStat=$ApiArrOfEsCollegesDetails[0];
if($ApiStat=='1')
{
	$ApiUrl1=$ApiArrOfEsCollegesDetails[1];
	$ApiPwd1=$ApiArrOfEsCollegesDetails[2];

	$GetData=curl_init();
	curl_setopt($GetData, CURLOPT_URL, $ApiUrl1);
	curl_setopt($GetData, CURLOPT_HTTPHEADER, array('Authorization: Basic '.$ApiPwd1, 'Content-Type: application/json'));
	curl_setopt($GetData, CURLOPT_SSL_VERIFYPEER, false);
	curl_setopt($GetData, CURLOPT_RETURNTRANSFER, true);
	$HttpCode=curl_getinfo($GetData, CURLINFO_HTTP_CODE);
	$CurlError=curl_error($GetData);
	$JsonDataString1=curl_exec($GetData);
	$ArrayData1=json_decode($JsonDataString1, true);
	curl_close($GetData);

	foreach($ArrayData1 as $Key1 => $SingleArray1)
	{
		$CgId=$SingleArray1['CollegeAutoId'];
		$ArrOfSubjects=$SingleArray1['SubjectDetails'];
		unset($ArrOfComb1);
		unset($ArrOfComb2);
		unset($ArrOfFacultyId);
		unset($ArrOfCourseId);
		unset($ArrOfBranchId);
		unset($ArrOfSnNo);

		foreach($ArrOfSubjects as $Key2 => $SingleEle2)
		{
			$AcadSubAssignmentFor=$SingleEle2['FacultyId']."|".$SingleEle2['ProgramId']."|".$SingleEle2['CourseId'];
			$AcadSubEsId=$SingleEle2['SubjectId'];
			$ArrOfComb1[]=$AcadSubAssignmentFor;
			$ArrOfComb2[]=$AcadSubEsId;
			$ArrOfFacultyId[]=$SingleEle2['FacultyId'];
			$ArrOfCourseId[]=$SingleEle2['ProgramId'];
			$ArrOfBranchId[]=$SingleEle2['CourseId'];
			$ArrOfSnNo[]=$SingleEle2['AcademicYearId'];
		}

		$ArrOfUniqueCombination=array_unique($ArrOfComb1);
		foreach($ArrOfUniqueCombination as $UniqueIndex => $SingleUniqueCombination)
		{
			unset($ArrAssignedAcadEsId);
			foreach($ArrOfComb1 as $Key3 => $SingleComb1)
			{
				if($SingleComb1==$SingleUniqueCombination)
				{
					$ArrAssignedAcadEsId[]=$ArrOfComb2[$Key3];
				}
			}

			$FcId=$ArrOfFacultyId[$UniqueIndex];
			$CfCoId=$ArrOfCourseId[$UniqueIndex];
			$CfBrId=$ArrOfBranchId[$UniqueIndex];
			$SnNo1=$ArrOfSnNo[$UniqueIndex];
			$SnSrNo1=GetSnSrNo($SnNo1);

			$PipeAcadEsId="|".implode("|",$ArrAssignedAcadEsId)."|";

			$SqlBranchPattern="select CfBrId as MyBranchId from branch where (CfBrId='$CfBrId' or PBrId='$CfBrId') and IsActive='1' and EntryStat='1' and CfCoId='$CfCoId'";
			$ResBranchPattern=fexecute($SqlBranchPattern);
			while($GetBranchPattern=farray_fetch($ResBranchPattern))
			{
				$MyBranchId=$GetBranchPattern['MyBranchId'];
				$CheckDuplicate=get_val("select AcadEsId from EsColleges where SnNo='$SnNo1' and CfCoId='$CfCoId' and CfBrId='$MyBranchId' and CgId='$CgId' and EntryStat='1' limit 1","AcadEsId");

				if($CheckDuplicate!=$PipeAcadEsId and $SnSrNo1!='')
				{
					$SqlUpdateOldEntry="update EsColleges set EntryStat='0' where SnNo='$SnNo1' and CfCoId='$CfCoId' and CfBrId='$MyBranchId' and CgId='$CgId' and EntryStat='1' limit 1";
					$ResUpdateOldEntry=fexecute($SqlUpdateOldEntry);

					$SqlInsert="insert into EsColleges (`EsCgId`, `SnNo`, `SnSrNo`, `CfCoId`, `CfBrId`, `AcadEsId`, `CgId`, `EntryBy`, `EntryStat`, `EntryTime`) values ('','$SnNo1','$SnSrNo1','$CfCoId','$MyBranchId','$PipeAcadEsId','$CgId','$login_id','1','$TimeStamp')";
					$ResInsert=fexecute($SqlInsert);
				}
				elseif($SnSrNo1=='')
				{
					echo "<br> Subject API :- Invalid Academic Year Id : ".$SnNo1." Found...!";
				}

				$ArrOfAcadSnNo[]=GetSnName($SnNo1);
				$ArrOfAcadCgId[]=$CgId;
				$ArrOfAcadCoId[]=$CfCoId;
				$ArrOfAcadBrId[]=$MyBranchId;
				$ArrOfAcadEsId[]=$PipeAcadEsId;
			}
		}
	}
	?>
	<br>
	<br>
	<br>
	<h3 style="color:green; text-align:center;">College To Academic Subject Assignment ---> Affiliation Data Synchronized Successfully...!</h3>
	<br><br><br><br>
	<table id="myTable" class="table table-hover">
	<thead>
		<tr>
			<th style="text-align:center;">No.</th>
			<th style="text-align:center;">Academic Year</th>
			<th>College Name</th>
			<th><?php echo $CourseCaption; ?> Name</th>
			<th>Branch Name</th>
			<th style="text-align:center;">Academic Subject</th>
		</tr>
	</thead>
	<tbody>
	<?php
	foreach($ArrOfAcadSnNo as $ApiIndex2 => $SingleSnYear)
	{
		?>
		<tr>
			<td style="text-align:center;"><?php echo ++$Cntr1; ?></td>
			<td style="text-align:center;"><?php echo $ArrOfAcadSnNo[$ApiIndex2]; ?></td>
			<td><?php echo GetMasterName("Colleges",$ArrOfAcadCgId[$ApiIndex2]); ?></td>
			<td><?php echo GetMasterName("Courses",$ArrOfAcadCoId[$ApiIndex2]); ?></td>
			<td><?php echo GetMasterName("branch",$ArrOfAcadBrId[$ApiIndex2]); ?></td>
			<td style="text-align:center;"><?php //echo $ArrOfAcadEsId[$ApiIndex2]; ?> <font color='red'>Coming Soon...</font></td>
		</tr>
		<?php
	}
	?>
	</tbody>
	</table>
	<?
}
?>