<?
session_start();
require_once("../shared/shared_files.php");
ob_start();
require_once("../MPDF/mpdf.php");
//$mpdf=new mPDF('win-1252','A4','','',8,8,15,30,5,5);
$mpdf=new mPDF('win-1252','LEGAL-L','','',15,1,40,15,5,6);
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
<?
	$header='
	<table border="1" width="100%" style="border-collapse: collapse;">
		<tbody>
			<tr>
				<td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
				<td align="center" colspan="4"><h1>'.UNIVERSITY_NAME_HALLTICKET.'</h1><br><h2>Teacher Profile</h2></td>
			</tr>
		</tbody>
	</table>
	';
	$mpdf->SetHTMLHeader($header);
?>
</head>
<body>
<? //include('../shared/pdf_header.php'); 

$footer = '<table width="100%" style="border:0px !important;"><tr><td width="33.33%" align="left" style="font-size:11px !important; border:0px !important;">Print Date:'.$date.'</td><td width="33.33%"  style="font-size:11px !important; border:0px !important; text-align: center">Page {PAGENO} of {nb}</td><td width="33.33%" style="font-size:11px !important; border:0px !important;"></td></tr></table>';
$mpdf->SetHTMLFooter($footer);
//$mpdf->SetHTMLFooter($footerE,'E');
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
		<th align="left">Gender </th>
		<th align="left">Category </th>
		<th align="center">Pincode</th>
		<?if($Gender=="Female")
		{
			?><th align="left">Name Before Marriage: </th><?
		}?>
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
		<?if($Gender=="Female"){
			?><td align="left"><? echo $FullNameF.' '.$MiddleNameF.' '.$LastNameF; ?></td><?
		}?>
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
		</tr>
	<?
		}
		if($m_cnt==0)
		{
		?>
			<tr><td colspan="5" align="center" style="color:red; font-size:15px !important;">No Records Found...!</td></tr>
		<?	
		}
	?>
</table>

<h4>Current Academic Details</h4>
<table width="100%">
	<tr>
		<th>MUHS PG Guide</th>
		<th>MUHS PHD Guide</th>
		<th>PHD Guide For Total Student</th>
		<th>Course </th>
		<th>Course Level</th>
		<th>Department </th>
		<th>Subject </th>
		<th>If Debarred, Specify</th>
		<th>Debarred Letter Ref. No.</th>
		<th>Debarred From</th>
		<th>Debarred Till</th>
		
	</tr>
	<?
		$sqlTeacherAcad="select * from TeacherAcad where TeacherId='$TeacherId'";
		$resTeacherAcad=fexecute($sqlTeacherAcad);
		$dataTeacherAcad=farray_fetch($resTeacherAcad);
		extract($dataTeacherAcad);
	?>
	<tr>
		<td style="text-align:center">
			<? if($PgGuide==1){echo "Yes";}elseif($PgGuide==0){echo "No";} ?>
		</td>
		<td style="text-align:center">
			<? if($PhdGuide==1){echo "Yes";}elseif($PhdGuide==0){echo "No";} ?>
		</td>
		<td style="text-align:center"><? echo $PhdStud; ?></td>
		<td><? echo $AcadCourse=get_val("select CoName from Courses where CfCoId='$AcadCourse' limit 1","CoName");?></td>
		<td><? echo $AcadDeptLvl=get_val("select LevelDesc from CtCourseLevel where LevelId='$AcadDeptLvl' limit 1","LevelDesc");?></td>
		<td><? echo $AppointDept=get_val("select DeptName from CtDeptMaster where DeptId='$AppointDept' limit 1","DeptName");?></td>
		<td><? echo $CurrAcadTeachSub=get_val("select EsName from CtAcadSub where Id='$CurrAcadTeachSub' limit 1","EsName");?></td>
		<td style="text-align:center"><? if($DebarResn==1){echo "Yes";}elseif($DebarResn==0){echo "No";}?></td>
		<td><? echo $DebarLetr; ?></td>
		<td><?if($DebarFrm!="" and $DebarFrm!="0000-00-00") {echo $DebarFrm=date("d-m-Y", strtotime($DebarFrm));}else{echo "";} ?>
		</td>
		<td><?if($DebarTill!="" and $DebarTill!="0000-00-00") {echo $DebarTill=date("d-m-Y", strtotime($DebarTill));}else{echo "";} ?>
		</td>
	</tr>
</table>

<h4>Previous Experience Details (Approved / Unapproved)</h4>
<table id="myTable" class="table table-hover" width="100%">
	<thead>
		<tr>
			<th style="text-align:center">No.</th>
            <th align="left">Faculty</th>
			<th align="left">Experience Level</th>
			<th align="left">Designation</th>
			<th align="left">Exp. Total</th>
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

			/* $EExpColg=$data_TeacherExp['ExpColg'];
			$Arr_EExpColg[]=get_college($EExpColg);
			$Arr_EExpUniv[]=$data_TeacherExp['ExpUniv']; */
			
			$EExpSub=$data_TeacherExp['ExpSub'];
			$EExpSub1=get_acadsub($EExpSub);
			if($EExpSub1=="")
			{
				$EExpSub1="Not Applicable";
			}
			$Arr_EExpSub[]=$EExpSub1;

			$EExpDesigId=$data_TeacherExp['ExpDesig'];
			$Arr_EExpDesig[]=get_desig($EExpDesigId);

			/* $EExpAppoint=$data_TeacherExp['ExpAppoint'];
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
			$Arr_EExpTill[]=$EExpTill; */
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

			/* $EExpIsAppr=$data_TeacherExp['ExpIsAppr'];
			if($EExpIsAppr=="0" or $EExpIsAppr=="2"){$EExpIsAppr="No";}
			elseif($EExpIsAppr=="1" or $EExpIsAppr=="3" or $EExpIsAppr=="4"){$EExpIsAppr="Yes";}
			$Arr_EExpIsAppr[]=$EExpIsAppr; */

			/* $Arr_EExpApprovLetr[]=$data_TeacherExp['ExpApprovLetr'];
			$EExpApprovDate=$data_TeacherExp['ExpApprovDate'];
			$EExpApprovDate=strtotime($EExpApprovDate);
			if($EExpApprovDate!=""){$EExpApprovDate=date("d-m-Y", $EExpApprovDate);}
			else{$EExpApprovDate="Not Applicable";}
			$Arr_EExpApprovDate[]=$EExpApprovDate; */
		}
		
		$m_cnt=0;
		foreach($Arr_EId as $ekey => $evalue){
	?>
		<tr>
			<td style="text-align:center"><?echo ++$m_cnt;?></td>
            <td align="left"><? echo $Arr_EFac[$ekey];?></td>
			<td align="left"><? echo $Arr_ELvl[$ekey];?></td>
			<td align="left"><? echo $Arr_EExpDesig[$ekey];?></td>
			<td><? echo $Arr_EExpTot[$ekey];?></td>
		</tr>
	<?
		}
		if($m_cnt==0)
		{
		?>
			<tr><td colspan="5" align="center" style="color:red; font-size:15px !important;">No Records Found...!</td></tr>
		<?	
		}
	?>
	</tbody>
</table>


<page_break>
<h4>Publication Details</h4>
<table id="myTable" class="table table-hover" width="100%">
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
		if($m_cnt==0)
		{
		?>
			<tr><td colspan="13" align="center" style="color:red; font-size:15px !important;">No Records Found...!</td></tr>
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
		if($m_cnt==0)
		{
		?>
			<tr><td colspan="9" align="center" style="color:red; font-size:15px !important;">No Records Found...!</td></tr>
		<?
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