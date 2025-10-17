<?
$user = base64_decode($_REQUEST['U']);
$pwd = base64_decode($_REQUEST['P']);
$FT = base64_decode($_REQUEST['FT']);
if ($user == 'admin' && $pwd == 'admin@123') {
	$loginSession='admin';
}else{
	$loginSession='';
}

if ($FT == 'exl') {
	$JqueryInclude='1'; 
	header("Content-type: application/octet-stream");  
	header("Content-Disposition: attachment; filename=AdmReportExl.xls");  
	header("Pragma: no-cache");  
	header("Expires: 0"); 
}else{
	?>
	<link rel="stylesheet" href="../css/styles.css">
	<script src="../jquery_confirm/dist/jquery-confirm.min.js"></script>
	<script src="../js/choosen.js"></script>
	<?
}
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
	</style>
</head>
<body>
	<? if ($loginSession =='') { 
		require_once("../shared/funclib/func_chklogs.php");

	}
	
	require_once("../shared/config.php");
	require_once("../shared/funclib/func_fetch.php");
	// require_once("../shared/ParamConfig.php");
	// require_once("../shared/funclib/func_alert.php");
	// require_once("../shared/funclib/func_combobox.php");
	require_once("../shared/combo.php");
	require_once("../shared/table_config.php");
	require_once("../shared/CustomFunctions.php");
	// require_once("../shared/ResProFunctions.php");
	// require_once("../shared/BarcodeFunctions.php");
	// require_once("../shared/ApiFunctions.php");
	// require_once("../admin/form_post.php");
	// if($ShowHeader=='1')
	// {
	// 	require_once("../shared/header_menu2.php");
	// }

	// if($ShowPagination=='1')
	// {
	// 	require_once("../shared/pagination.class.php");
	// }

	$ArrOfPostVariables=$_POST;
	SqlInjectionChk($ArrOfPostVariables,$ArrOfPostAlerts,'2');


	?>
	<!-- <style type="text/css">
		.table-hover > tbody > tr:hover {
			background: #b9b0b0;
		}
	</style> -->
	<?
	if ($loginSession!='') {
		//$sel_session=$_GET['Session'];

		$SqlFaculty="select CfFacId,FcDesc from Faculty where EntryStat='1'";
		$ResFaculty=fexecute($SqlFaculty);
		$ArrFacMaster=array();
		while($GetFaculty=farray_fetch($ResFaculty))
		{
			extract($GetFaculty);
			$ArrFacMaster[$CfFacId]=$FcDesc;
		}

		$SqlBranch="select CfBrId,branch_name from branch where EntryStat='1'";
		$ResBranch=fexecute($SqlBranch);
		$ArrBrMaster=array();
		while($GetBranch=farray_fetch($ResBranch))
		{
			extract($GetBranch);
			$ArrBrMaster[$CfBrId]=$branch_name;
		}

		$SqlCourse="select CfCoId,CoName from Courses where EntryStat='1'";
		$ResCourse=fexecute($SqlCourse);
		$ArrCoMaster=array();
		while($GetCourse=farray_fetch($ResCourse))
		{
			extract($GetCourse);
			$ArrCoMaster[$CfCoId]=$CoName;
		}

		$SqlClg="select CgId,CgName,CfDsId,CfTnId,CgCode from Colleges where EntryStat='1'";
		$ResClg=fexecute($SqlClg);
		$ArrClgDsIdMaster=array();
		$ArrClgTnIdMaster=array();
		$ArrClgNameMaster=array();
		$ArrClgCodeMaster=array();
		while($GetClg=farray_fetch($ResClg))
		{
			extract($GetClg);
			$ArrClgNameMaster[$CgId]=$CgName;
			$ArrClgDsIdMaster[$CgId]=$CfDsId;
			$ArrClgTnIdMaster[$CgId]=$CfTnId;
			$ArrClgCodeMaster[$CgId]=$CgCode;
		}

		$SqlDistrict="select CfDsId,DsName,CfDivId from ".TABLE_DISTRICTS." ";
		$ResDistrict=fexecute($SqlDistrict);
		$ArrDsMaster=array();
		$ArrDsDivMaster=array();
		while($GetDistrict=farray_fetch($ResDistrict))
		{
			extract($GetDistrict);
			$ArrDsMaster[$CfDsId]=$DsName;
			$ArrDsDivMaster[$CfDsId]=$CfDivId;
		}

		$SqlTown="select CfTnId,TnName from ".TABLE_TOWNS." ";
		$ResTown=fexecute($SqlTown);
		$ArrTnMaster=array();
		while($GetTown=farray_fetch($ResTown))
		{
			extract($GetTown);
			$ArrTnMaster[$CfTnId]=$TnName;
		}

		$SqlState="select StateId,StateName from CtState ";
		$ResState=fexecute($SqlState);
		$ArrStMaster=array();
		while($GetState=farray_fetch($ResState))
		{
			extract($GetState);
			$ArrStMaster[$StateId]=$StateName;
		}

		$SqlMino="select MinorityId,MinorityName from MinorityMaster ";
		$ResMino=fexecute($SqlMino);
		$ArrMnMaster=array();
		while($GetMino=farray_fetch($ResMino))
		{
			extract($GetMino);
			$ArrMnMaster[$MinorityId]=$MinorityName;
		}

		$SqlPh="select PhyHandId,PhyHandName from PhyHandMaster ";
		$ResPh=fexecute($SqlPh);
		$ArrPhMaster=array();
		while($GetPh=farray_fetch($ResPh))
		{
			extract($GetPh);
			$ArrPhMaster[$PhyHandId]=$PhyHandName;
		}

		$SqlCaste="select CatId,CatCode from CtCatMaster ";
		$ResCaste=fexecute($SqlCaste);
		$ArrCtMaster=array();
		while($GetCaste=farray_fetch($ResCaste))
		{
			extract($GetCaste);
			$ArrCtMaster[$CatId]=$CatCode;
		}

		$ArrSem = array("1"=>"Semester I", "2"=>"Semester II", "3"=>"Semester III", "4"=>"Semester VI", "5"=>"Semester V", "6"=>"Semester VI");

		?>
		<table id="myTable" class="table table-hover" width="100%">
			<thead>
				<tr>
					<th style="text-align:center;">Sr. No</th>
					<th style="text-align: left;">PRN</th>
					<th style="text-align: left;">Registration ID</th>
					<th style="text-align: left;">Course Id</th>
					<th style="text-align: left;">Course Name</th>
					<th style="text-align: left;">Semester</th>
					<th style="text-align: left;">Student Name</th>
					<th style="text-align: left;">Faculty Id</th>
					<th style="text-align: left;">Faculty Name</th>
					<th style="text-align: left;">Branch Id</th>
					<th style="text-align: left;">Branch Name</th>
					<th style="text-align: left;">Gender</th>
					<th style="text-align: left;">Category</th>
					<th style="text-align: left;">Is Ph</th>
					<th style="text-align: left;">Is Ph Details</th>
					<th style="text-align: left;">District</th>
					<th style="text-align: left;">Taluka</th>
					<th style="text-align: left;">State</th>
					<th style="text-align: left;">Is Home University</th>
					<th style="text-align: left;">Registration Date</th>
					<th style="text-align: left;">Is Minority</th>
					<th style="text-align: left;">Is Minority Details</th>
					<th style="text-align: left;">College Id</th>
					<th style="text-align: left;">College Code</th>
					<th style="text-align: left;">College District</th>
					<th style="text-align: left;">College Taluka</th>
					<th style="text-align: left;">College State</th>
					<th style="text-align: left;">College Name</th>
					<th style="text-align: left;">Academic Year</th>			
				</tr>
			</thead>
			<tbody>
				<?php 
				$count=1;
				//$SqlChkStud="SELECT StuId, StuFirstNameEng, StuMidNameEng, StuLastNameEng, StuRgNo, StuSnNo, StuGender, StuAdmDate FROM `TabStuPersonal` where StuStat=1 and StuSnNo='2' UNION SELECT StuId, Name, Father, CfLastName, RgNo, BatchNo, Sex, CfAdmiDate FROM icrregnforms where CfApprovStat='H' and BatchNo='1' and RgNo != ''";
				//$SqlChkStud="SELECT DISTINCT(per.StuId), per.StuEnrollNo, per.StuAppNo, per.StuRgNo, per.StuEnrollNo, per.StuSnNo, per.StuFirstNameEng,per.StuMidNameEng, per.StuGender, per.StuAdmDate, per.StuLastNameEng, acd.StuAcadCoId, acd.StuAcadBrId, acd.StuAcadFacId, acd.StuAcadCgId, acd.StuAcadEmId, addr.StuDistrictC, addr.StuTehsilC, addr.StuStateC, res.StuPhyHand, res.StuConstiCate, res.StuMinority  from TabStuPersonal AS per INNER JOIN TabStuAcademic AS acd ON per.StuId=acd.StuId INNER JOIN TabStuAddress AS addr ON per.StuId=addr.StuId INNER JOIN TabStuReservation AS res ON per.StuId=res.StuId where per.StuStat=1 and (per.StuRgNo != '' and per.StuSnNo=1) or (per.StuSnNo=2) ";
				$SqlChkStud="SELECT DISTINCT(per.StuId),per.StuFirstNameEng,per.StuMidNameEng, per.StuLastNameEng, per.StuRgNo, per.StuSnNo, per.StuGender, per.StuAdmDate, acd.StuAcadCoId, acd.StuAcadBrId, acd.StuAcadFacId, acd.StuAcadCgId, acd.StuAcadEmId, addr.StuDistrictC, addr.StuTehsilC, addr.StuStateC, res.StuPhyHand, res.StuConstiCate from TabStuPersonal AS per INNER JOIN TabStuAcademic AS acd ON per.StuId=acd.StuId INNER JOIN TabStuAddress AS addr ON per.StuId=addr.StuId INNER JOIN TabStuReservation AS res ON per.StuId=res.StuId where per.StuStat=1 and per.StuSnNo=2 and per.EntryStat!= 'N'and per.EntryStat!= '6' and acd.StuAcadCoId !=0 and acd.StuAcadBrId !=0 and acd.StuAcadBrId !=0  and acd.StuAcadFacId !=0 and acd.StuAcadEmId !=0  UNION SELECT StuId, Name, Father, CfLastName, RgNo, BatchNo, Sex, CfAdmiDate, CfCoId, Branch, CfFcId, CgId, EmId,addr2,addr3,CfState,PhyHandTyp,Caste FROM icrregnforms where CfApprovStat='H' and BatchNo=1 and RgNo != '' order by StuSnNo";
				$ResChkStud = fexecute($SqlChkStud);
				while ($GetChkStud = farray_fetch($ResChkStud))
				{
					extract($GetChkStud);
					/*$SqlGetAdmStudents="SELECT StuId FROM `TabStuPersonal` where StuStat=1 and StuId= $StuId UNION SELECT StuId FROM icrregnforms where CfApprovStat='H' and StuId= $StuId ";
					//per.StuStat=1 AND acd.StuStat=1 AND addr.StuStat=1 AND res.StuStat=1 And
					$ResGetAdmStudents = fexecute($SqlGetAdmStudents);
					while ($GetGetAdmStudents = farray_fetch($ResGetAdmStudents))
					{*/
						//extract($GetGetAdmStudents);
						$SessionName = GetSnName($StuSnNo);
						$BranchName=$ArrBrMaster[$StuAcadBrId];
						$FacultyName=$ArrFacMaster[$StuAcadFacId];
						$CourseName=$ArrCoMaster[$StuAcadCoId];
						$StuDistrName=$ArrDsMaster[$StuDistrictC];
						$StuTalukaName=$ArrTnMaster[$StuTehsilC];
						$StuStateName=$ArrStMaster[$StuStateC];
						$PhyType=$ArrPhMaster[$StuPhyHand];
						$FullName = $StuFirstNameEng." ".$StuMidNameEng." ".$StuLastNameEng;
						$StuCaste=$ArrCtMaster[$StuConstiCate];
						$ClgName=$ArrClgNameMaster[$StuAcadCgId];
						$ClgDistrId=$ArrClgDsIdMaster[$StuAcadCgId];
						$ClgTalukaId=$ArrClgTnIdMaster[$StuAcadCgId];
						$ClgCode=$ArrClgCodeMaster[$StuAcadCgId];
						$ClgDistrName=$ArrDsMaster[$ClgDistrId];
						$ClgTalukaName=$ArrTnMaster[$ClgTalukaId];
						$StuSemId=get_val("select EmSrNo from Exams where EmId='$StuAcadEmId'","EmSrNo");
						$StuSem=$ArrSem[$StuSemId];
						
						$StuAppNo=get_val("select StuAppNo from TabStuPersonal where StuId='$StuId'","StuAppNo");
						
						$StuMinority=get_val("select StuMinority from TabStuReservation where StuId='$StuId'","StuMinority");

						if ($StuMinority == 0){ $Minority = 'No'; $MinorityType = '';}
						else
						{ 
							$Minority = 'Yes';
							$MinorityType=$ArrMnMaster[$StuMinority];
						}
						$CgDivId=$ArrDsDivMaster[$ClgDistrId];
						$CgStateId = get_val("SELECT StateId FROM CfDivision WHERE DivId='$CgDivId'","StateId");
						$CgState=$ArrStMaster[$CgStateId];
						$StudUnivId = get_val("SELECT StuQualUni FROM TabStuQualification WHERE StuId='$StuId'","StuQualUni");
						$UnivId = get_val("SELECT UnivBoardId FROM UnivBoardMaster WHERE UnivBoardIsHome='1' and UnivBoardCurrent='1'","UnivBoardId");
						if($StudUnivId == $UnivId){
							$IsHome = 'Yes';
						}else{
							$IsHome = 'No';
						}

						?>
						<tr>
							<td style="text-align: center;"><?php echo $StuId; ?></td>
							<!-- 14-10-2020 remove first 4 number form prn -->
							<? $prn = substr($StuRgNo, 4); ?>
							<td style="mso-number-format:'\@';"><?php echo $prn; ?></td> <!-- StuRgNo -->
							<!--  -->
							<td style="mso-number-format:'\@';"><?php echo $StuAppNo; ?></td>
							<td><?php echo $StuAcadCoId; ?></td>
							<td><?php echo $CourseName; ?></td>
							<td><?php echo $StuSem; ?></td>
							<td><?php echo $FullName; ?></td>
							<td><?php echo $StuAcadFacId; ?></td>
							<td><?php echo $FacultyName; ?></td>
							<td><?php echo $StuAcadBrId; ?></td>
							<td><?php echo $BranchName; ?></td>
							<td><?php echo $StuGender; ?></td>
							<td><?php echo $StuCaste; ?></td>
							<td><?php if($StuPhyHand == '-11' || $StuPhyHand == '0' ){echo "No";}else{echo "Yes";} ?></td>
							<td><?php if($PhyType != '' ){echo $PhyType;}else{echo "No Handicap";} ?></td>	
							<td><?php echo $StuDistrName; ?></td>
							<td><?php echo $StuTalukaName; ?></td>
							<td><?php echo $StuStateName; ?></td>
							<td><?php echo $IsHome; ?></td>
							<td><?php echo $StuAdmDate; ?></td>
							<td><?php echo $Minority; ?></td>
							<td><?php if($MinorityType != ''){echo $MinorityType;}else{echo '-';} ?></td>
							<td><?php echo $StuAcadCgId; ?></td>
							<td><?php echo $ClgCode; ?></td>
							<td><?php echo $ClgDistrName; ?></td>
							<td><?php echo $ClgTalukaName; ?></td>
							<td><?php echo $CgState; ?></td>
							<td><?php echo $ClgName; ?></td>
							<td><?php echo $SessionName; ?></td>		
						</tr>
						<?php
						$count++;
					//}
				}
				if ($count==1)
				{
					?>
					<tr><td colspan="12" style="text-align: center;color: red;">No Record Found...!</td></tr>
					<?php
				}
				?>
			</tbody>
		</table>

		<?
	}

	?>