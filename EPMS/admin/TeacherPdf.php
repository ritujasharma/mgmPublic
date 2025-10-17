<?
session_start();
require_once("../shared/shared_files.php");
ob_start();
require_once("../MPDF/mpdf.php");
//$mpdf=new mPDF('win-1252','A4','','',8,8,15,30,5,5);
$mpdf=new mPDF('win-1252','LEGAL-L','','',15,1,10,15,5,6);
$mpdf->SetDisplayMode('fullpage');
date_default_timezone_set("Asia/Kolkata"); $date=date("d-m-y h:i:s A");
//$mpdf=new mPDF('utf-8', array(31,22));
//$mpdf->setFooter("|Page {PAGENO} of {nb}|Print Date: $date");
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];
$Tid=$_REQUEST['id'];
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/table_config.php");
require_once("form_post.php");
$TeacherId=base64_decode($_REQUEST['a']);
$Tid=base64_decode($_REQUEST['b']);
$Sql="select * from ". TABLE_TPROFILE . " where TId='$Tid'";
	$sql_res=fexecute($Sql);
	$data=farray_fetch($sql_res);
	extract($data);	
	$Dob=date("d-m-Y", strtotime($Dob));
	$Faculty=get_val("select FcDesc from Faculty where CfFacId='$CfFacId' limit 1","FcDesc");
	$deptid=get_val("select AppointDept from TeacherAcad where TeacherId='$TeacherId' limit 1","AppointDept");
	$DeptName=get_val("select DeptName from CtDeptMaster where DeptId='$deptid' limit 1","DeptName");
	$CurrAcadTeachSub=get_val("select CurrAcadTeachSub from TeacherAcad where TeacherId='$TeacherId' limit 1","CurrAcadTeachSub");
	$EsName=get_val("select EsName from CtAcadSub where Id='$CurrAcadTeachSub' limit 1","EsName");
	$IniName=get_val("select IniName from CtInitialMaster where IniId='$Initial' limit 1","IniName");
	$Gender=get_val("select CdDesc from codes where CdCode='$Gender' and CdType='SX' limit 1","CdDesc");
	$Category=get_val("select CatName from CtCatMaster where CatId='$Category' limit 1","CatName");
	$CgName=get_val("select CgName from Colleges where CgId='$CgId' limit 1","CgName");
	
?>
<html>
<head>
<style>
table, th, td {
    border: 1px solid black;
    border-collapse: collapse;
    padding: 5px;
}
table tr td{font-size:12px;}
table tr th{font-size:13px;}
.tb1 tr th, .tb1 tr td{

    border: 0px solid black;
    border-collapse: collapse;
    padding: 5px;

}
</style>
</head>
<body>
<? include('../shared/pdf_header.php'); 
	$footer = '<table width="100%" style="border:0px !important;"><tr><td width="33.33%" align="left" style="font-size:11px !important; border:0px !important;">Print Date:'.$date.'</td><td width="33.33%"  style="font-size:11px !important; border:0px !important; text-align: center">Page {PAGENO} of {nb}</td><td width="33.33%" style="font-size:11px !important; border:0px !important;"></td></tr></table>';
$mpdf->SetHTMLFooter($footer);
$mpdf->SetHTMLFooter($footerE,'E');
?>
<h4 align="">Personal Details </h4>

<table width="100%">
	<tr>
		<th>Initial </th>
		<th align="left">First Name</th>
		<th align="left">Middle Name</th>
		<th align="left">Last Name </th>
		<th align="center">Date of Birth </th>
		<th align="center">Mobile Number</th>
		<th align="center">Aadhaar Number </th>
		<th align="left">Gender  </th>
		<th align="left">Category </th>
		<th align="center">Pincode</th>
		<th align="left">Name Before Marriage: </th>
		<th align="left">Permanent Residential Address  </th>
		<th align="left">Current Working College</th>
	</tr>
	<tr>
		<td><? echo $IniName; ?></td>
		<td align="left"><? echo $FullName; ?></td>
		<td align="left"><? echo $MiddleName; ?></td>
		<td align="left"><? echo $LastName; ?> </td>
		<td align="center"><? echo $Dob=date("d-m-Y", strtotime($Dob)); ?></td>
		<td align="center"><? echo $Mobile; ?></td>
		<td align="center"><? echo $Aadhaar; ?></td>
		<td align="left"><? echo $Gender; ?> </td>
		<td align="left"><? echo $Category; ?></td>
		<td align="center"><? echo $Pincode; ?></td>
		<td align="left"><? echo $FullNameF.' '.$MiddleNameF.' '.$LastNameF; ?></td>
		<td align="left"><? echo $Address; ?> </td>
		<td align="left"><? echo $CgName; ?></td>
	</tr>
</table>
<h4 align="">Qualification Details </h4>
<table width="100%">
		<tr>
			<th style="text-align:center">No.</th>
			<th align="left">Faculty</th>
			<th align="left">Qualification</th>
			<th align="left">Type</th>
			<th align="center">Year</th>
			<th align="left">College</th>
			<th align="left">University</th>
			<th align="left">Country</th>
			<th align="center">Recognised (Central Council)</th>
		</tr>
	<?
		$sql_TeacherQual="select * from ". TABLE_TQUAL ." where TeacherId='$TeacherId'";
		$res_TeacherQual=fexecute($sql_TeacherQual);
		while($data_TeacherQual=farray_fetch($res_TeacherQual))
		{
			$Arr_QId[]=$data_TeacherQual['Id'];
			$Arr_QTeacherId[]=$data_TeacherQual['TeacherId'];
			$QFacId=$data_TeacherQual['CfFcId'];
			$Arr_QFac[]=get_val("select FcDesc from Faculty where CfFacId='$QFacId' limit 1","FcDesc");
			$QQual=$data_TeacherQual['Qual'];
			$Arr_QQual[]=get_course($QQual);
			$QQualType=$data_TeacherQual['QualType'];
			$QQualType=get_val("select LevelDesc from ". TABLE_COURSE_LEVEL ." where LevelId='$QQualType' limit 1","LevelDesc");
			$Arr_QQualType[]=$QQualType;
			$Arr_QQualPasYr[]=$data_TeacherQual['QualPasYr'];
			$Arr_QQualColg[]=$data_TeacherQual['QualColg'];
			//$Arr_QQualColg[]=get_college($QQualColg);
			$Arr_QQualUniv[]=$data_TeacherQual['QualUniv'];
			$QQualCntry=$data_TeacherQual['QualCntry'];
			$QQualCntry=get_val("select CountryName from ". TABLE_COUNTRYMASTER ." where CountryId='$QQualCntry' limit 1","CountryName");
			$Arr_QQualCntry[]=$QQualCntry;
			$QQualRecog=$data_TeacherQual['QualRecog'];
			if($QQualRecog=="1"){ $QQualRecog="Yes";}
			elseif($QQualRecog=="0"){ $QQualRecog="No";}
			$Arr_QQualRecog[]=$QQualRecog;
		}

		$m_cnt=0;
		foreach($Arr_QId as $qkey => $qvalue)
		{
	?>
		<tr>
			<td style="text-align:center"><?echo ++$m_cnt;?></td>
			<td align="left"><? echo $Arr_QFac[$qkey];?></td>
			<td align="left"><? echo $Arr_QQual[$qkey];?></td>
			<td align="left"><? echo $Arr_QQualType[$qkey];?></td>
			<td align="center"><? echo $Arr_QQualPasYr[$qkey];?></td>
			<td align="left"><? echo $Arr_QQualColg[$qkey];?></td>
			<td align="left"><? echo $Arr_QQualUniv[$qkey];?></td>
			<td align="left"><? echo $Arr_QQualCntry[$qkey];?></td>
			<td align="center"><? echo $Arr_QQualRecog[$qkey];?></td>
		</tr>
	<?
		}
	?>
</table>
<h4>Other Qualification Details</h4>
<?
$sql_TeacherOthEdu="select * from ". TABLE_TOTHREDU ." where TeacherId='$TeacherId' limit 1";
$res_TeacherOthEdu=fexecute($sql_TeacherOthEdu);
$data_TeacherOthEdu=farray_fetch($res_TeacherOthEdu);
extract($data_TeacherOthEdu);
?>
<table width="100%">
	<tr>
		<th>Computer Knowledge</th>
		<th colspan="5">Council Registration Details</th>
	</tr>
	<tr>
		<th align="left">Computer Knowledge Basic</th>
		<th align="center">State Council Reg. No.</th>
		<th align="center">Registration Date</th>
		<th align="center">Renewal Date</th>
		<th align="center">Central Council Reg. No.</th>
		<th align="center">Date</th>
	</tr>
	<tr>
		<td align="left"><?if ($CompLitrate==1) { echo "Yes"; }elseif ($CompLitrate==0) {echo "No";} ?></td>
		<td align="center"><? echo $StCouncilRg; ?></td>
		<td align="center"><?if($StCouncilDate!="" and $StCouncilDate!="0000-00-00") {echo $StCouncilDate=date("d-m-Y", strtotime($StCouncilDate));}else{echo "";} ?>
		</td>
		<td align="center"><?if($StCouncilReDate!="" and $StCouncilReDate!="0000-00-00") {echo $StCouncilReDate=date("d-m-Y", strtotime($StCouncilReDate));}else{echo "";}?>
		</td>
		<td align="center"><?echo $CtCouncilRg;?></td>
		<td align="center"><? if ($CtCouncilDate!="" and $CtCouncilDate!="0000-00-00") {echo $CtCouncilDate=date("d-m-Y", strtotime($CtCouncilDate)); }else{echo "";}?>
		</td>
	</tr>
</table>
<h4>Current Academic Details</h4>
<table width="100%">
	<tr>
		<th style="text-align:left">Designation Heads</th>
		<th style="text-align:left">Designations</th>
		<th style="text-align:center">Date Of Joining</th>
		<th style="text-align:center">Current Experience</th>
	</tr>
<?
$sql_TeacherAcadDesig="select * from TeacherAcadDesig where TeacherId='$TeacherId' and CgId='$CgId'";
$res_TeacherAcadDesig=fexecute($sql_TeacherAcadDesig);
unset($ArrLevelId);
while($data_TeacherAcadDesig=farray_fetch($res_TeacherAcadDesig))
{
	extract($data_TeacherAcadDesig);
	$ArrLevelId[]=$LevelId;
	$ArrDesigId[]=$DesigId;
	$ArrDtOfJoin[]=$DtOfJoin;
}
foreach($ArrLevelId as $Lkey => $Lvalue)
{ 
?> 
	<tr>
		<td align="left"><? echo $LevelDesc=get_val("select LevelDesc from CtCourseLevel where LevelId='$Lvalue' limit 1","LevelDesc");?>	
		</td>
		<td align="left"><? echo $DesName=get_val("select DesName from CtDesigMaster where DesId='$ArrDesigId[$Lkey]' limit 1","DesName");?>
		</td>
		<td align="center"><? 
			if($ArrDtOfJoin[$Lkey]!="" and $ArrDtOfJoin[$Lkey]!="0000-00-00")
			{
				echo $ArrDtOfJoin[$Lkey]=date("d-m-Y", strtotime($ArrDtOfJoin[$Lkey]));
			}else{$ArrDtOfJoin[$Lkey]="";}?>	
		</td>
		<td align="center">
		<? 
		if($ArrDtOfJoin[$Lkey]!="")
		{
			$CurrDate=date("Y-m-d");
			$date1=date_create($ArrDtOfJoin[$Lkey]);
			$date2=date_create($CurrDate);
			$diff=date_diff($date1,$date2);
			$CYears = $diff->format("%y");
			$CMonths = $diff->format("%m");
			$CDays = $diff->format("%d");
		}
		echo $CYears." Years - ".$CMonths." Months - ".$CDays." Days ";
		?></td>
	</tr>
<? } ?>
</table><br>
<table width="100%">
	<tr>
		<th>Additional Post Held</th>
		<th>MUHS Approved UG Teacher</th>
		<th>MUHS Recognised PG Teacher</th>
		<th>MUHS PG Guide</th>
		<th>MUHS PHD Guide</th>
		<th>PHD Guide For Total Student</th>
		<th>Course </th>
		<th>Course Level</th>
		<th>Department </th>
		<th>Subject </th>
		<th>University Approval Status</th>
		<th>Type Of Appointment</th>
		<th>Approval Till Date</th>
		<th>Central Council Teacher Id (For Ayurved & Unani Only)</th>
		<th>If Debarred, Specify</th>
		<th>Debarred Letter Ref. No.</th>
		<th>Debarred From</th>
		<th>Debarred Till</th>
		<th>Attended Date In MUHS Research Methodology Workshop</th>
		<th>Latest MUHS UG Approval Letter No.</th>
		<th>Latest MUHS UG Approval Letter Date</th>
		<th>Latest MUHS PG Recognition Letter No.</th>
		<th>Latest MUHS PG Recognition Letter Date</th>
		<th>Latest MUHS PHD Approval Letter No.</th>
		<th>Latest MUHS PHD Approval Letter Date</th>
	</tr>
	<?
		$sqlTeacherAcad="select * from TeacherAcad where TeacherId='$TeacherId'";
		$resTeacherAcad=fexecute($sqlTeacherAcad);
		$dataTeacherAcad=farray_fetch($resTeacherAcad);
		extract($dataTeacherAcad);
	?>
	<tr>
		<td><? echo $CrntPost=get_val("select PostName from CtPostMaster where PostId='$CrntPost' limit 1","PostName"); ?>
		</td>
		<td>
			<? if($UgApprov==1){echo "Yes";}elseif($UgApprov==0){echo "No";} ?>
		</td>
		<td>
			<? if($PgApprov==1){echo "Yes";}elseif($PgApprov==0){echo "No";} ?>
		</td>
		<td>
			<? if($PgGuide==1){echo "Yes";}elseif($PgGuide==0){echo "No";} ?>
		</td>
		<td>
			<? if($PhdGuide==1){echo "Yes";}elseif($PhdGuide==0){echo "No";} ?>
		</td>
		<td><? echo $PhdStud; ?></td>
		<td><? echo $AcadCourse=get_val("select CoName from Courses where CfCoId='$AcadCourse' limit 1","CoName");?></td>
		<td><? echo $AcadDeptLvl=get_val("select LevelDesc from CtCourseLevel where LevelId='$AcadDeptLvl' limit 1","LevelDesc");?></td>
		<td><? echo $AppointDept=get_val("select DeptName from CtDeptMaster where DeptId='$AppointDept' limit 1","DeptName");?></td>
		<td><? echo $CurrAcadTeachSub=get_val("select EsName from CtAcadSub where Id='$CurrAcadTeachSub' limit 1","EsName");?></td>
		<td><? 
			if($ApprovStat==1){ echo"MUHS Approved"; }elseif($ApprovStat==3) {echo "Deemed / University";}
			elseif($ApprovStat==2){echo "NON MUHS";}elseif($ApprovStat==4){echo "Experience Validated";}
			elseif($ApprovStat==0) {echo"NOT Approved";}
		?></td>
		<td><? echo $AppointStat=get_val("select AptName from CtAppointMaster where AptId='$AppointStat' limit 1","AptName");?></td>
		<td><?if($ApprovTill!="" and $ApprovTill!="0000-00-00") {echo $ApprovTill=date("d-m-Y", strtotime($ApprovTill));}else{echo "";} ?>
		</td>
		<td><? $TchrCode; ?></td>
		<td><? if($DebarResn==1){echo "Yes";}elseif($DebarResn==0){echo "No";}?></td>
		<td><? echo $DebarLetr; ?></td>
		<td><?if($DebarFrm!="" and $DebarFrm!="0000-00-00") {echo $DebarFrm=date("d-m-Y", strtotime($DebarFrm));}else{echo "";} ?>
		</td>
		<td><?if($DebarTill!="" and $DebarTill!="0000-00-00") {echo $DebarTill=date("d-m-Y", strtotime($DebarTill));}else{echo "";} ?>
		</td>
		<td><?if($WrkshopDate!="" and $WrkshopDate!="0000-00-00") {echo $WrkshopDate=date("d-m-Y", strtotime($WrkshopDate));}else{echo "";} ?>
		</td>
		<td><? echo $ApprovLetr; ?></td>
		<td><? echo $RecogLetr; ?></td>
		<td><?if($ApprovDate!="" and $ApprovDate!="0000-00-00") {echo $ApprovDate=date("d-m-Y", strtotime($ApprovDate));}else{echo "";} ?>
		</td>
		<td><?if($RecogDate!="" and $RecogDate!="0000-00-00") {echo $RecogDate=date("d-m-Y", strtotime($RecogDate));}else{echo "";} ?>
		</td>
		<td><? echo $PHDApprovLetr; ?></td>
		<td><?if($PHDApprovDate!="" and $PHDApprovDate!="0000-00-00") {echo $PHDApprovDate=date("d-m-Y", strtotime($PHDApprovDate));}else{echo "";} ?>
		</td>
	</tr>
</table>
<h4>Transfer Details</h4>
<table width="100%">
	<tr>
		<th align="left">Mode of Transfer</th>
		<th align="left">Type of Transfer </th>
		<th align="left">Course Level</th>
		<th align="left">Transfer Date</th>
	</tr>
	<?	
	$sql_TeacherTransfer="select * from TeacherTransfer where TeacherId='$TeacherId'";
	$res_TeacherTransfer=fexecute($sql_TeacherTransfer);
	unset($ArrTrnLevelId);
	while ($data_trans=farray_fetch($res_TeacherTransfer)) 
	{
		extract($data_trans);
		if($TrnMode==1){$TrnMode="Relieve";}elseif($TrnMode==2) {$TrnMode="Promotion";}
		if($TrnType==1){$TrnType="Inter-College";}elseif($TrnType==2) {$TrnType="Intra-College";}
		$ArrTrnLevelId[]=$TrnLevelId;
	}
	?>
	<tr>
		<td align="left" style="vertical-align: top;"><? echo $TrnMode; ?></td>
		<td align="left" style="vertical-align: top;"><? echo $TrnType; ?></td>
		<td align="left"><? foreach ($ArrTrnLevelId as $key => $value) 
			{
				$LevelDesc=get_val("select LevelDesc from CtCourseLevel where LevelId='$value'","LevelDesc");
				echo $LevelDesc."<br>";
			} ?></td>
		<td align="left" style="vertical-align: top;"><? if($TrnDate!="" and $TrnDate!="0000-00-00"){echo $TrnDate=date("d-m-Y", strtotime($TrnDate));}else{echo "";} ?></td>
	</tr>
</table>
<h4>Previous Experience Details (Approved / Unapproved)</h4>
<table id="myTable" class="table table-hover" width="100%">
	<thead>
		<tr>
			<th style="text-align:center">No.</th>
			<th align="left">Exp. Level</th>
			<th align="left">Faculty</th>
			<th align="left">College</th>
			<th align="left">University</th>
			<th align="left">Designation</th>
			<th align="left">Subject</th>
			<th>Appt. Type</th>
			<th>Exp. From</th>
			<th>Exp. Till</th>
			<th>Exp. Total</th>
			<th align="center">Approved Exp.</th>
			<th align="center">Exp. Letter No. & Date</th>
		</tr>
	</thead>
	<tbody>
	<?
		$sql_TeacherExp="select * from ". TABLE_TEXP ." where TeacherId='$TeacherId'";
		$res_TeacherExp=fexecute($sql_TeacherExp);
		unset($Arr_EId);unset($Arr_ETeacherId);unset($Arr_EExpSub);unset($Arr_EExpColg);unset($Arr_EExpUniv);unset($Arr_EExpDesig);unset($Arr_EExpAppoint);unset($Arr_EExpFrom);unset($Arr_EExpTill);unset($Arr_EExpApprovLetr);unset($Arr_EExpApprovDate);

		while($data_TeacherExp=farray_fetch($res_TeacherExp))
		{
			$Arr_EId[]=$data_TeacherExp['Id'];
			$Arr_ETeacherId[]=$data_TeacherExp['TeacherId'];

			$ELvlId=$data_TeacherExp['ExpLvl'];
			$Arr_ELvl[]=get_val("select LevelDesc from CtCourseLevel where LevelId='$ELvlId' limit 1","LevelDesc");
			$EFacId=$data_TeacherExp['CfFcId'];
			$Arr_EFac[]=get_val("select FcDesc from Faculty where CfFacId='$EFacId' limit 1","FcDesc");

			$EExpColg=$data_TeacherExp['ExpColg'];
			$Arr_EExpColg[]=get_college($EExpColg);
			$Arr_EExpUniv[]=$data_TeacherExp['ExpUniv'];
			
			$EExpSub=$data_TeacherExp['ExpSub'];
			$EExpSub1=get_acadsub($EExpSub);
			if($EExpSub1=="")
			{
				$EExpSub1="Not Applicable";
			}
			$Arr_EExpSub[]=$EExpSub1;

			$EExpDesigId=$data_TeacherExp['ExpDesig'];
			$Arr_EExpDesig[]=get_desig($EExpDesigId);

			$EExpAppoint=$data_TeacherExp['ExpAppoint'];
			$Arr_EExpAppoint[]=get_appoint($EExpAppoint);

			$EExpFrom=$data_TeacherExp['ExpFrom'];
			$EExpFrom=strtotime($EExpFrom);
			if($EExpFrom!=""){$EExpFrom=date("d-m-Y", $EExpFrom);}
			else{$EExpFrom="Not Applicable";}
			$Arr_EExpFrom[]=$EExpFrom;
			$EExpTill=$data_TeacherExp['ExpTill'];
			$EExpTill=strtotime($EExpTill);
			if($EExpTill!=""){$EExpTill=date("d-m-Y", $EExpTill);}
			else{$EExpTill="Not Applicable";}
			$Arr_EExpTill[]=$EExpTill;
			unset($Arr_ExpTot); unset($ArrYrs); unset($ArrMnt); unset($ArrDay);
			$EExpTot=$data_TeacherExp['ExpTot'];
			$EExpTot=str_replace("^","",$EExpTot);
			$EExpTot=str_replace("-","|",$EExpTot);
			$Arr_ExpTot=(explode("|",$EExpTot));
			$ArrYrs[]=$Arr_ExpTot[0];
			$ArrMnt[]=$Arr_ExpTot[1];
			$ArrDay[]=$Arr_ExpTot[2];
			
			$TotYr=array_sum($ArrYrs);
			$TotMnt=array_sum($ArrMnt);
			$TotDay=array_sum($ArrDay);

			$Days=$TotDay%30;
			$RemDays=$TotDay-$Days;
			$ExtMnt=$RemDays/30;
			$TotMnt=$TotMnt+$ExtMnt;

			$Mnt=$TotMnt%12;
			$RemMnt=$TotMnt-$Mnt;
			$ExtYr=$RemMnt/12;
			$TotYr=$TotYr+$ExtYr;
			
			if($TotYr<10){ $TotYr="0".$TotYr; }
			if($Mnt<10){ $Mnt="0".$Mnt; }
			if($Days<10){ $Days="0".$Days; }
			
			$EExpTot=$TotYr." Y - ".$Mnt." M - ".$Days." D";
			$Arr_EExpTot[]=$EExpTot;

			$EExpIsAppr=$data_TeacherExp['ExpIsAppr'];
			if($EExpIsAppr=="0" or $EExpIsAppr=="2"){$EExpIsAppr="No";}
			elseif($EExpIsAppr=="1" or $EExpIsAppr=="3" or $EExpIsAppr=="4"){$EExpIsAppr="Yes";}
			$Arr_EExpIsAppr[]=$EExpIsAppr;

			$Arr_EExpApprovLetr[]=$data_TeacherExp['ExpApprovLetr'];
			$EExpApprovDate=$data_TeacherExp['ExpApprovDate'];
			$EExpApprovDate=strtotime($EExpApprovDate);
			if($EExpApprovDate!=""){$EExpApprovDate=date("d-m-Y", $EExpApprovDate);}
			else{$EExpApprovDate="Not Applicable";}
			$Arr_EExpApprovDate[]=$EExpApprovDate;
		}
		
		$m_cnt=0;
		foreach($Arr_EId as $ekey => $evalue){
	?>
		<tr>
			<td style="text-align:center"><?echo ++$m_cnt;?></td>
			<td align="left"><? echo $Arr_ELvl[$ekey];?></td>
			<td align="left"><? echo $Arr_EFac[$ekey];?></td>
			<td align="left"><? echo $Arr_EExpColg[$ekey];?></td>
			<td align="left"><? echo $Arr_EExpUniv[$ekey];?></td>
			<td align="left"><? echo $Arr_EExpDesig[$ekey];?></td>
			<td align="left"><? echo $Arr_EExpSub[$ekey];?></td>
			<td><? echo $Arr_EExpAppoint[$ekey];?></td>
			<td><? echo $Arr_EExpFrom[$ekey];?></td>
			<td><? echo $Arr_EExpTill[$ekey];?></td>
			<td><? echo $Arr_EExpTot[$ekey];?></td>
			<td align="center"><? echo $Arr_EExpIsAppr[$ekey];?></td>
			<td align="center"><?echo $Arr_EExpApprovLetr[$ekey]." ";if($Arr_EExpApprovDate[$ekey]=="0000-00-00" or $Arr_EExpApprovDate[$ekey]==""){echo "";}else{ echo $Arr_EExpApprovDate[$ekey];}?></td>
		</tr>
	<?
		}
	?>
	</tbody>
</table>
<h4>Total Experience Summary (Previous Experience + Current Experience)</h4>
<? 
$CgId=get_val("select CgId from TeacherProfile where TeacherId='$TeacherId' limit 1","CgId");
$ApprovStatE=get_val("select ApprovStat from TeacherAcad where TeacherId='$TeacherId' limit 1","ApprovStat");
unset($ArrExpDesig);
unset($ArrExpLvl);
$SqlExpDesig="select distinct(ExpDesig) from TeacherExp where TeacherId='$TeacherId' order by ExpDesig";
$ResExpDesig=fexecute($SqlExpDesig);
while($DataExpDesig=farray_fetch($ResExpDesig)){
	$ArrExpDesig[]=$DataExpDesig['ExpDesig'];
}


$SqlExpLvl="select distinct(ExpLvl) from TeacherExp where TeacherId='$TeacherId' order by ExpLvl";
$ResExpLvl=fexecute($SqlExpLvl);
while($DataExpLvl=farray_fetch($ResExpLvl)){
	$ArrExpLvl[]=$DataExpLvl['ExpLvl'];
}
$SqlLevelId="select distinct(LevelId) from TeacherAcadDesig where TeacherId='$TeacherId' and CgId='$CgId' order by LevelId";
$ResLevelId=fexecute($SqlLevelId);
while($DataLevelId=farray_fetch($ResLevelId)){
	$LevelId=$DataLevelId['LevelId'];
	if(!in_array($LevelId,$ArrExpLvl))
	{
		$ArrExpLvl[]=$LevelId;
	}
}

$SqlCtCourseLevel="select LevelId from CtCourseLevel where AlwCrntAcad='1' order by AlwCrntAcadOdr";
$ResCtCourseLevel=fexecute($SqlCtCourseLevel);
while($DataCtCourseLevel=farray_fetch($ResCtCourseLevel))
{
	$ArrLevelIdM[]=$DataCtCourseLevel['LevelId'];
}

if(empty($ArrExpLvl))
{
	$ArrExpLvl=$ArrLevelIdM;
}

foreach($ArrLevelIdM as $ExpLvlM)
{
	$SqlTeacherAcadDesig1="select DesigId from TeacherAcadDesig where TeacherId='$TeacherId' and CgId='$CgId' and LevelId='$ExpLvlM' order by Id desc limit 1";
	$ResTeacherAcadDesig1=fexecute($SqlTeacherAcadDesig1);
	while($DataTeacherAcadDesig1=farray_fetch($ResTeacherAcadDesig1))
	{
		$TDesigId=$DataTeacherAcadDesig1['DesigId'];
		if(!in_array($TDesigId,$ArrExpDesig))
		{
			$ArrExpDesig[]=$TDesigId;
		}
	}
}
$SizeArrExpDesig=sizeof($ArrExpDesig);
?>
<table id="myTable" class="table table-bordered table-hover" style="border-color:black;" width="100%">
	<thead>
		<tr>
			<th width="04%" rowspan="2" style="vertical-align:middle; border-color:black; text-align:center;">Sr No.</th>
			<th width="10%" rowspan="2" style="vertical-align:middle; border-color:black;">Course Level</th>
			<th width="07%" rowspan="2" style="vertical-align:middle; text-align:center; border-color:black;">Experience Type</th>
			<th width="70%" colspan="<?echo $SizeArrExpDesig;?>" style="text-align:center; border-color:black;">Designations</th>
			<th width="09%" rowspan="2" style="vertical-align:middle; text-align:center; border-color:black;">GRAND TOTAL</th>
		</tr>
		<tr>
			<?
				$Width=70/$SizeArrExpDesig;
				foreach($ArrExpDesig as $SingleExpDesig)
				{
					$DesName=get_val("select DesName from CtDesigMaster where DesId='$SingleExpDesig' limit 1","DesName");
				?>
					<th width="<?echo $Width;?>%" style="vertical-align:middle; text-align:center; border-color:black;"><?echo $DesName;?></th>
				<?
				}
			?>
		</tr>
	</thead>
	<tbody style="background-color:white;">
	<?
		$Count=0;
		foreach($ArrExpLvl as $SingleExpLvl)
		{
			unset($ArrExpLvlF);
			$LevelDesc=get_val("select LevelDesc from CtCourseLevel where LevelId='$SingleExpLvl' limit 1","LevelDesc");
			$ArrExpLvlF[]=$SingleExpLvl;
	?>
		<tr>
			<td class="FExpT" rowspan="3" style="vertical-align:middle; text-align:center"><?echo ++$Count;?></td>
			<td class="FExpT" rowspan="3" style="vertical-align:middle;"><?echo $LevelDesc;?></td>
			<td class="FExpT">Approved</td>
			<?
				//Id Of Approved Experience To Be Calculated...
				$ArrApprovedId=['1','3','4'];
				unset($ArrCurrDesigId); unset($ArrCurrDtOfJoin);
				unset($ArrCurrDesigIdFF); unset($ArrCurrDtOfJoinFF);
				if(in_array($ApprovStatE,$ArrApprovedId))
				{
					$SqlTeacherAcadDesig="select DesigId, DtOfJoin from TeacherAcadDesig where TeacherId='$TeacherId' and CgId='$CgId' and LevelId='$SingleExpLvl' order by Id desc limit 1";
					$ResTeacherAcadDesig=fexecute($SqlTeacherAcadDesig);
					while($DataTeacherAcadDesig=farray_fetch($ResTeacherAcadDesig))
					{
						$ArrCurrDesigId[]=$DataTeacherAcadDesig['DesigId'];
						$ArrCurrDtOfJoin[]=$DataTeacherAcadDesig['DtOfJoin'];
					}
				}
				
				foreach($ArrExpDesig as $SingleExpDesig)
				{
					unset($ArrExpDesigF);
					$ArrExpDesigF[]=$SingleExpDesig;
					unset($ArrCurrDesigIdF); unset($ArrCurrDtOfJoinF);
					if(in_array($SingleExpDesig,$ArrCurrDesigId))
					{
						$Position=array_search($SingleExpDesig,$ArrCurrDesigId);
						$ArrCurrDesigIdFF[]=$ArrCurrDesigIdF[]=$ArrCurrDesigId[$Position];
						$ArrCurrDtOfJoinFF[]=$ArrCurrDtOfJoinF[]=$ArrCurrDtOfJoin[$Position];
					}
					$TotExp=CalculateExperience($TeacherId,$ArrExpLvlF,$ArrExpDesigF,$ArrApprovedId,$ArrCurrDesigIdF,$ArrCurrDtOfJoinF);
					?><td class="FExpT" style="text-align:center;"><? echo $TotExp; ?></td><?
				}
				$TotExp=CalculateExperience($TeacherId,$ArrExpLvlF,$ArrExpDesig,$ArrApprovedId,$ArrCurrDesigIdFF,$ArrCurrDtOfJoinFF);
				?><td class="FExpT" style="text-align:center;"><? echo $TotExp; ?></td><?
			?>
		</tr>
		<tr>
			<td class="FExpT">Not Approved</td>
			<?
				//Id Of Not Approved Experience To Be Calculated...
				$ArrNotApprovedId=['0','2'];
				unset($ArrCurrDesigId); unset($ArrCurrDtOfJoin);
				unset($ArrCurrDesigIdFF); unset($ArrCurrDtOfJoinFF);
				if(in_array($ApprovStatE,$ArrNotApprovedId))
				{
					$SqlTeacherAcadDesig="select DesigId, DtOfJoin from TeacherAcadDesig where TeacherId='$TeacherId' and CgId='$CgId' and LevelId='$SingleExpLvl' order by Id desc limit 1";
					$ResTeacherAcadDesig=fexecute($SqlTeacherAcadDesig);
					while($DataTeacherAcadDesig=farray_fetch($ResTeacherAcadDesig))
					{
						$ArrCurrDesigId[]=$DataTeacherAcadDesig['DesigId'];
						$ArrCurrDtOfJoin[]=$DataTeacherAcadDesig['DtOfJoin'];
					}
				}
				
				
				foreach($ArrExpDesig as $SingleExpDesig)
				{
					unset($ArrExpDesigF);
					$ArrExpDesigF[]=$SingleExpDesig;
					unset($ArrCurrDesigIdF); unset($ArrCurrDtOfJoinF);
					if(in_array($SingleExpDesig,$ArrCurrDesigId))
					{
						$Position=array_search($SingleExpDesig,$ArrCurrDesigId);
						$ArrCurrDesigIdFF[]=$ArrCurrDesigIdF[]=$ArrCurrDesigId[$Position];
						$ArrCurrDtOfJoinFF[]=$ArrCurrDtOfJoinF[]=$ArrCurrDtOfJoin[$Position];
					}
					$TotExp=CalculateExperience($TeacherId,$ArrExpLvlF,$ArrExpDesigF,$ArrNotApprovedId,$ArrCurrDesigIdF,$ArrCurrDtOfJoinF);
					?><td class="FExpT" style="text-align:center;"><? echo $TotExp; ?></td><?
				}
				
				$TotExp=CalculateExperience($TeacherId,$ArrExpLvlF,$ArrExpDesig,$ArrNotApprovedId,$ArrCurrDesigIdFF,$ArrCurrDtOfJoinFF);
				?><td class="FExpT" style="text-align:center;"><? echo $TotExp; ?></td><?
			?>
		</tr>
		<tr>
			<td class="FExpT"><b>Total</b></td>
			<?
				unset($ArrCurrDesigId); unset($ArrCurrDtOfJoin);
				unset($ArrCurrDesigIdFF); unset($ArrCurrDtOfJoinFF);
				$SqlTeacherAcadDesig="select DesigId, DtOfJoin from TeacherAcadDesig where TeacherId='$TeacherId' and CgId='$CgId' and LevelId='$SingleExpLvl' order by Id desc limit 1";
				$ResTeacherAcadDesig=fexecute($SqlTeacherAcadDesig);
				while($DataTeacherAcadDesig=farray_fetch($ResTeacherAcadDesig))
				{
					$ArrCurrDesigId[]=$DataTeacherAcadDesig['DesigId'];
					$ArrCurrDtOfJoin[]=$DataTeacherAcadDesig['DtOfJoin'];
				}
				//Id Of Approved & Not Approved Experience To Be Calculated... (Total)
				$ArrCombinedId=['0','1','2','3','4'];
				foreach($ArrExpDesig as $SingleExpDesig)
				{
					unset($ArrExpDesigF);
					$ArrExpDesigF[]=$SingleExpDesig;
					unset($ArrCurrDesigIdF); unset($ArrCurrDtOfJoinF);
					if(in_array($SingleExpDesig,$ArrCurrDesigId))
					{
						$Position=array_search($SingleExpDesig,$ArrCurrDesigId);
						$ArrCurrDesigIdFF[]=$ArrCurrDesigIdF[]=$ArrCurrDesigId[$Position];
						$ArrCurrDtOfJoinFF[]=$ArrCurrDtOfJoinF[]=$ArrCurrDtOfJoin[$Position];
					}
					$TotExp=CalculateExperience($TeacherId,$ArrExpLvlF,$ArrExpDesigF,$ArrCombinedId,$ArrCurrDesigIdF,$ArrCurrDtOfJoinF);
					?><td class="FExpT" style="color:red; text-align:center;"><b><? echo $TotExp; ?></b></td><?
				}
				
				$TotExp=CalculateExperience($TeacherId,$ArrExpLvlF,$ArrExpDesig,$ArrCombinedId,$ArrCurrDesigIdFF,$ArrCurrDtOfJoinFF);
				?><td class="FExpT" style="color:green; text-align:center;"><b><? echo $TotExp; ?></b></td><?
			?>
		</tr>
	<?
		}
	?>
		<tr>
			<td class="FExpT" colspan="3" style="text-align:center; background-color:#d8d6d4;"><b>GRAND TOTAL</b></td>
		<?
			unset($ArrCurrDesigIdFF); unset($ArrCurrDtOfJoinFF);
			//Id Of Approved & Not Approved Experience To Be Calculated... (Total)
			$ArrCombinedId=['0','1','2','3','4'];
			foreach($ArrExpDesig as $SingleExpDesig)
			{
				unset($ArrExpDesigF); unset($ArrCurrDesigId); unset($ArrCurrDtOfJoin);
				$ArrExpDesigF[]=$SingleExpDesig;
				
				foreach($ArrExpLvl as $SingleExpLvl)
				{
					$SqlTeacherAcadDesig="select DesigId, DtOfJoin from TeacherAcadDesig where TeacherId='$TeacherId' and CgId='$CgId' and LevelId='$SingleExpLvl' and DesigId='$SingleExpDesig' order by Id desc limit 1";
					$ResTeacherAcadDesig=fexecute($SqlTeacherAcadDesig);
					while($DataTeacherAcadDesig=farray_fetch($ResTeacherAcadDesig))
					{
						$ChkDesigId=get_val("select DesigId from TeacherAcadDesig where TeacherId='$TeacherId' and CgId='$CgId' and LevelId='$SingleExpLvl' order by Id desc limit 1","DesigId");
						$DesigIdA=$DataTeacherAcadDesig['DesigId'];
						if($DesigIdA==$ChkDesigId)
						{
							$ArrCurrDesigIdFF[]=$ArrCurrDesigId[]=$DesigIdA;
							$ArrCurrDtOfJoinFF[]=$ArrCurrDtOfJoin[]=$DataTeacherAcadDesig['DtOfJoin'];
						}
					}
				}
				
				$TotExp=CalculateExperience($TeacherId,$ArrExpLvl,$ArrExpDesigF,$ArrCombinedId,$ArrCurrDesigId,$ArrCurrDtOfJoin);
				?><td class="FExpT" style="color:green; text-align:center;"><b><? echo $TotExp; ?></b></td><?
			}
			
			$TotExp=CalculateExperience($TeacherId,$ArrExpLvl,$ArrExpDesig,$ArrCombinedId,$ArrCurrDesigIdFF,$ArrCurrDtOfJoinFF);
			?><td class="FExpT" style="color:green; text-align:center;"><b><? echo $TotExp; ?></b></td><?
		?>
		</tr>
	</tbody>
</table>
<h4>Publication Details</h4>
<table id="myTable" class="table table-hover">
	<thead>
		<tr>
			<th style="text-align:center">No.</th>
			<th align="left">Article / Book Type</th>
			<th align="left">Title Of Article / Book</th>
			<th align="left">Article Type</th>
			<th align="left">Name Of Authors</th>
			<th align="left">Name Of Journal</th>
			<th align="center">Volume No.</th>
			<th align="center">Issue No.</th>
			<th align="center">Page No.</th>
			<th align="left">Name Of Publication</th>
			<th align="center">Year Of Publication</th>
			<th align="center">Publication Number (ISSN No. / ISB No.)</th>
			<th align="left">Designation At Publication</th>
		</tr>
	</thead>
	<tbody>
	<?
		$sql_TeacherRsrch="select * from ". TABLE_TRSRCH ." where TeacherId='$TeacherId'";
		$res_TeacherRsrch=fexecute($sql_TeacherRsrch);
		while($data_TeacherRsrch=farray_fetch($res_TeacherRsrch))
		{
			$Arr_RId[]=$data_TeacherRsrch['Id'];
			$Arr_RTeacherId[]=$data_TeacherRsrch['TeacherId'];

			$RResPubType=$data_TeacherRsrch['ResPubType'];
			if($RResPubType=="I"){ $RResPubType="International"; }
			elseif($RResPubType=="N"){ $RResPubType="National"; }
			$Arr_RResPubType[]=$RResPubType;

			$Arr_RResPubYear[]=$data_TeacherRsrch['ResPubYear'];
			$Arr_RResPubNo[]=$data_TeacherRsrch['ResPubNo'];
			
			//$Arr_RResPubDate[]=$data_TeacherRsrch['ResPubDate'];
			$RResPubDate=$data_TeacherRsrch['ResPubDate'];
			$RResPubDate=strtotime($RResPubDate);
			if($RResPubDate!=""){$RResPubDate=date("d-m-Y", $RResPubDate);}
			else{$RResPubDate="Not Applicable";}
			$Arr_RResPubDate[]=$RResPubDate;
			
			$Arr_RResPubTitle[]=$data_TeacherRsrch['ResPubTitle'];
			$Arr_RResPubDetail[]=$data_TeacherRsrch['ResPubDetail'];
			$Arr_RResPubAddr[]=$data_TeacherRsrch['ResPubAddr'];

			$AthTyp=explode(",",$data_TeacherRsrch['ResAuthTyp']);
			$AthName=explode(",",$data_TeacherRsrch['ResAutbor']);
			$Ath="";
			foreach($AthTyp as $AKey => $AValue)
			{
				$Comma=", ";
				if(sizeof($AthTyp)==$AKey+1)
				{
					$Comma="";
				}
				$Ath=$Ath."".$AValue." : ".$AthName[$AKey].$Comma;
			}

			$Arr_RResAuthor[]=$Ath;
			
			$RResPubDesig=$data_TeacherRsrch['ResPubDesig'];
			$Arr_RResPubDesig[]=get_desig($RResPubDesig);
			$Arr_RResArticleType[]=$data_TeacherRsrch['ResArticleType'];
			$Arr_RResPubJrName[]=$data_TeacherRsrch['ResPubJrName'];
			$Arr_RResPubVolNo[]=$data_TeacherRsrch['ResPubVolNo'];
			$Arr_RResPubIssueNo[]=$data_TeacherRsrch['ResPubIssueNo'];
			$Arr_RResPubPgFrom[]=$data_TeacherRsrch['ResPubPgFrom'];
			$Arr_RResPubPgTo[]=$data_TeacherRsrch['ResPubPgTo'];
			$Arr_RResPubNamePub[]=$data_TeacherRsrch['ResPubNamePub'];
		}
		$m_cnt=0;
		foreach($Arr_RId as $rkey => $rvalue){
	?>
		<tr>
			<td style="text-align:center"><?echo ++$m_cnt;?></td>
			<td align="left"><? echo $Arr_RResArticleType[$rkey];?></td>
			<td align="left"><? echo $Arr_RResPubTitle[$rkey];?></td>
			<td align="left"><? echo $Arr_RResPubType[$rkey];?></td>
			<td align="left"><? echo $Arr_RResAuthor[$rkey];?></td>
			<td align="left"><? echo $Arr_RResPubJrName[$rkey];?></td>
			<td align="center"><? echo $Arr_RResPubVolNo[$rkey];?></td>
			<td align="center"><? echo $Arr_RResPubIssueNo[$rkey];?></td>
			<td align="center"><? echo $Arr_RResPubPgFrom[$rkey]." - ".$Arr_RResPubPgTo[$rkey];?></td>
			<td align="left"><? echo $Arr_RResPubNamePub[$rkey];?></td>
			<td align="center"><? echo $Arr_RResPubYear[$rkey];?></td>
			<td align="center"><? echo $Arr_RResPubNo[$rkey];?></td>
			<td align="left"><? echo $Arr_RResPubDesig[$rkey];?></td>
		</tr>
	<?
		}
	?>
	</tbody>
</table>
<h4>Conference Details</h4>
<table id="myTable" class="table table-hover" width="100%">
	<thead>
		<tr>
			<th style="text-align:center">No.</th>
			<th align="left">Name</th>
			<th align="left">Level</th>
			<th align="center">Date</th>
			<th align="left">Venue</th>
			<th align="center">Registration No.</th>
			<th align="left">Participated As</th>
		</tr>
	</thead>
	<tbody>
	<?
		$sql_TeacherConf="select * from ". TABLE_TCONF ." where TeacherId='$TeacherId'";
		$res_TeacherConf=fexecute($sql_TeacherConf);
		while($data_TeacherConf=farray_fetch($res_TeacherConf))
		{
			$Arr_CId[]=$data_TeacherConf['Id'];
			$Arr_CTeacherId[]=$data_TeacherConf['TeacherId'];
			$CConfLvl=$data_TeacherConf['ConfLvl'];
			if($CConfLvl=="I"){ $CConfLvl="International"; }
			elseif($CConfLvl=="N"){ $CConfLvl="National"; }
			$Arr_CConfLvl[]=$CConfLvl;
			$Arr_CConfName[]=$data_TeacherConf['ConfName'];
			$CConfDate=$data_TeacherConf['ConfDate'];
			$CConfDate=strtotime($CConfDate);
			if($CConfDate!=""){$CConfDate=date("d-m-Y", $CConfDate);}
			else{$CConfDate="Not Applicable";}
			$Arr_CConfDate[]=$CConfDate;
			$Arr_CConfVenue[]=$data_TeacherConf['ConfVenue'];
			$Arr_CConfRgNo[]=$data_TeacherConf['ConfRgNo'];
			$CConfRole=$data_TeacherConf['ConfRole'];
			$CConfRole=get_val("select CrName from CtConfRoleMaster where CrId='$CConfRole' limit 1","CrName");
			$Arr_CConfRole[]=$CConfRole;
		}
		$m_cnt=0;
		foreach($Arr_CId as $ckey => $cvalue){
	?>
		<tr>
			<td style="text-align:center"><?echo ++$m_cnt;?></td>
			<td align="left"><? echo $Arr_CConfName[$ckey];?></td>
			<td align="left"><? echo $Arr_CConfLvl[$ckey];?></td>
			<td align="center"><? echo $Arr_CConfDate[$ckey];?></td>
			<td align="left"><? echo $Arr_CConfVenue[$ckey];?></td>
			<td align="center"><? echo $Arr_CConfRgNo[$ckey];?></td>
			<td align="left"><? echo $Arr_CConfRole[$ckey];?></td>
		</tr>
	<?
		}
	?>
	</tbody>
</table>
<h4>Bank Details</h4>
<table id="myTable" class="table table-hover" width="100%">
	<thead>
		<tr>
			<th style="text-align:center">No.</th>
			<th align="left">Bank Name</th>
			<th align="left">Branch Name</th>
			<th align="center">Account No.</th>
			<th align="left">Type</th>
			<th align="center">IFSC Code</th>
			<th align="center">MICR Code</th>
			<th align="center">PAN No.</th>
			<th align="left">Account Holder Name</th>
		</tr>
	</thead>
	<tbody>
	<?
		$sql_TeacherBank="select * from ". TABLE_TBANK ." where TeacherId='$TeacherId'";
		$res_TeacherBank=fexecute($sql_TeacherBank);
		while($data_TeacherBank=farray_fetch($res_TeacherBank))
		{
			$Arr_BId[]=$data_TeacherBank['Id'];
			$Arr_BTeacherId[]=$data_TeacherBank['TeacherId'];
			$Arr_BnkAcntTyp[]=$data_TeacherBank['BnkAcntTyp'];
			$Arr_BnkAcntNo[]=$data_TeacherBank['BnkAcntNo'];
			$Arr_BnkName[]=$data_TeacherBank['BnkName'];
			$Arr_BnkBrName[]=$data_TeacherBank['BnkBrName'];
			$Arr_BnkBrIfsc[]=$data_TeacherBank['BnkBrIfsc'];
			$Arr_BnkMicr[]=$data_TeacherBank['BnkMicr'];
			$Arr_PanNo[]=$data_TeacherBank['PanNo'];
			$Arr_AcntHoldName[]=$data_TeacherBank['AcntHoldName'];
		}
		$m_cnt=0;
		foreach($Arr_BId as $bkey => $bvalue){
	?>
		<tr>
			<td style="text-align:center"><?echo ++$m_cnt;?></td>
			<td align="left"><? echo $Arr_BnkName[$bkey];?></td>
			<td align="left"><? echo $Arr_BnkBrName[$bkey];?></td>
			<td align="center"><? echo $Arr_BnkAcntNo[$bkey];?></td>
			<td align="left"><? echo $Arr_BnkAcntTyp[$bkey];?></td>
			<td align="center"><? echo $Arr_BnkBrIfsc[$bkey];?></td>
			<td align="center"><? echo $Arr_BnkMicr[$bkey];?></td>
			<td align="center"><? echo $Arr_PanNo[$bkey];?></td>
			<td align="left"><? echo $Arr_AcntHoldName[$bkey];?></td>
		</tr>
	<?
		}
	?>
	</tbody>
</table>
<h4>Document Upload</h4>
<table id="myTable" class="table table-hover" width="100%">
	<thead>
		<tr>
			<th style="text-align:center">No.</th>
			<th align="left">Document Name</th>
			<th align="left">Issued By</th>
			<th align="center">Issue Date</th>
			<!-- <th colspan="3">Status</th> -->
		</tr>
	</thead>
	<tbody>
	<?
		$sql_CtTeacherDoc="select * from ". TABLE_TDOC ." where TeacherId='$TeacherId'";
		$res_CtTeacherDoc=fexecute($sql_CtTeacherDoc);
		$row_cnt=fnum_rows($res_CtTeacherDoc);
		if($row_cnt==0)
		{
		?>
			<tr><td colspan="6" align="center" style="color:red; font-size:15px !important;">No Documents Found...!</td></tr>
		<?
		}else
		{
			$m_cnt=0;
			while($data_CtTeacherDoc=farray_fetch($res_CtTeacherDoc))
			{
				$Id=$data_CtTeacherDoc['Id'];
				$DocType=$data_CtTeacherDoc['DocType'];
				$DocShName=get_val("select DocShName from ". TABLE_TEACHER_DOC ." where DocId='$DocType' limit 1","DocShName");
				$DocName=get_val("select DocName from ". TABLE_TEACHER_DOC ." where DocId='$DocType' limit 1","DocName");
				$DocDelAlw=get_val("select DocDelAlw from ". TABLE_TEACHER_DOC ." where DocId='$DocType' limit 1","DocDelAlw");
				$DocIssuedBy=$data_CtTeacherDoc['DocIssuedBy'];
				$DocIssueDate=$data_CtTeacherDoc['DocIssueDate'];
				//$DocIssueDate=date("d-m-Y", strtotime($DocIssueDate));
				
				if($DocIssueDate=="0000-00-00" or $DocIssueDate=="")
				{
					$DocIssueDate="Not Applicable";
				}
				else
				{
					$DocIssueDate=date("d-m-Y", strtotime($DocIssueDate));
				}
				$DocStatus=$data_CtTeacherDoc['DocStatus'];
				$DocFilePath=$data_CtTeacherDoc['DocFilePath'];
				$final_path="../TeacherDoc/".$DocFilePath;
	?>
				<tr>
					<td style="text-align:center"><?echo ++$m_cnt;?></td>
					<td align="left"><?echo $DocName;?></td>
					<td align="left"><?echo $DocIssuedBy;?></td>
					<td align="center"><?echo $DocIssueDate;?></td>
					<!-- <td><?echo $DocStatus;?></td> -->
				</tr>
	<?
			}
		}
	?>
	</tbody>
</table>
<?
$html = ob_get_contents();
ob_end_clean(); 
$mpdf->WriteHTML($html);
$mpdf->SetDisplayMode('fullpage');
$mpdf->Output();  
exit;
?>