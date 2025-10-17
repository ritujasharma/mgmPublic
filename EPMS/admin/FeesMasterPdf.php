<?
/*require_once("../MPDF/mpdf.php");
$mpdf=new mPDF('win-1252','A4','','',8,8,30,60,5,5);
ob_start();*/
require_once("../shared/config.php");
require_once("../shared/funclib/func_chklogs.php");
date_default_timezone_set("Asia/Kolkata"); $date=date("d-m-y h:i:s A");

$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];

require_once("../shared/funclib/func_fetch.php");
require_once("../shared/table_config.php");
require_once("form_post.php");
$sel_center=$_REQUEST['sel_center'];
$sel_affi_stat=$_REQUEST['sel_affi_stat'];
$m_sel_faulty=$_REQUEST['sel_faculty'];
extract($_POST);
include('../shared/pdf_header.php');   // execute the file
$header = ob_get_contents();
//$header = require_once("../shared/pdf_header.php");
		
$footer = '<table width="100%" style="border:0px !important;"><tr><td width="33.33%" align="left" style="font-size:11px !important; border:0px !important;">Print Date:'.$date.'</td><td width="33.33%"  style="font-size:11px !important; border:0px !important; text-align: center">Page {PAGENO} of {nb}</td><td width="33.33%" style="font-size:11px !important; border:0px !important;"></td></tr></table>';
/*$mpdf->SetHTMLHeader($header);
$mpdf->SetHTMLHeader($header,'E');
$mpdf->SetHTMLFooter($footer);
$mpdf->SetHTMLFooter($footerE,'E');*/
$FacName=get_val("select FcDesc from ". TABLE_FACULTY ." where CfFacId='$sel_faculty' limit 1","FcDesc");
$CourseLevelName=get_val("select LevelDesc from ". TABLE_COURSE_LEVEL ." where LevelId='$sel_level' limit 1","LevelDesc");
$CoName=get_val("select CoName from Courses where CfCoId='$sel_course'  limit 1","CoName");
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
</style>
</head>
<body>
<br>
	<p>
		<b>Faculty : </b><? echo $FacName; ?> &nbsp;
		<?if(!empty($sel_level)){?><b>Course Level :</b> <? echo $CourseLevelName; }?>
		<?if($FeesLevel=='2' and !empty($sel_course)){?> &nbsp;<b>Course  :</b> <? echo $CoName; ?> <? }?>
	</p>
	
<table width="100%">
 <tr>
 	<th align="center">Sr. No.</th>
	<? if($FeesLevel=='2' and empty($sel_course))
	{?>
		<th align="left">Course</th><?
	}
	if(empty($sel_level))
	{?>
		<th align="left">Course Level</th><?
	}?>

	<th align="left">Quota</th>
	<th align="left">College Type</th>
	<th align="left">Student Type</th>
	<th align="left">Fee Type</th>
 	<th align="left">Fees </th>
  
</tr>
<?
/*if(empty($sel_quota)){$sel_quota=0;}
if(!empty($sel_cgtype)){ $condi=$condi." and ClgTypId='$sel_cgtype'";}
if(!empty($sel_stutype)){ $condi=$condi." and StudTypId='$sel_stutype'";}
if($FeesLevel=='2'){ $condi=$condi." and CfCoId!=''";}
				else{ $condi=$condi." and CfCoId ='0'"; }
 $query="SELECT * FROM ". TABLE_FEES ." where LevelId='$sel_level' and FcId='$sel_faculty' and QuotaId='$sel_quota' and EntryStat='1' $condi";*/

if(empty($sel_quota) and !empty($sel_level)){$sel_quota=0;}
if(!empty($sel_level)){ $condi=$condi." and LevelId='$sel_level' ";}
if(!empty($sel_quota)){  $condi=$condi." and QuotaId='$sel_quota'";}

if(!empty($sel_cgtype)){ $condi=$condi." and ClgTypId='$sel_cgtype'";}

if(!empty($sel_stutype)){ $condi=$condi." and StudTypId='$sel_stutype'";}
if(!empty($sel_course)){ $condi=$condi." and CfCoId='$sel_course'";}
if($FeesLevel=='2'){ $condi=$condi." and CfCoId!=''";}
else{ $condi=$condi." and CfCoId='0'"; }

$query="SELECT * FROM ". TABLE_FEES ." where   FcId='$sel_faculty'  and EntryStat='1' $condi";
$result =fexecute($query);
$m_cnt=0;
while($data=farray_fetch($result))
{	
	$Id=$data['Id'];
	$LevelId=$data['LevelId'];
	$FcId=$data['FcId'];
	$QuotaId=$data['QuotaId'];
	$ClgTypId=$data['ClgTypId'];
	$StudTypId=$data['StudTypId'];
	$FeeType=$data['FeeType'];
	$Fees=$data['Fees'];
	$Currency=$data['Currency'];
	$CfCoId=$data['CfCoId'];
	$LevelName=get_val("select LevelDesc from ". TABLE_COURSE_LEVEL ." where LevelId='$LevelId' limit 1","LevelDesc");
	$FacName=get_val("select FcDesc from ". TABLE_FACULTY ." where CfFacId='$FcId' limit 1","FcDesc");
	$QuotaName=get_val("select QuotaName from ". TABLE_QUOTA ." where QuotaId='$QuotaId' limit 1","QuotaName");
	$ClgTypName=get_val("select CoType from ". TABLE_COL_TYPE ." where CTypeId='$ClgTypId' limit 1","CoType");
	$FeeTypName=get_val("select CdDesc from ". TABLE_CODES ." where CdType='FEES' and CdCode='$FeeType' limit 1","CdDesc");
	$CrncyName=get_val("select CdDesc from ". TABLE_CODES ." where CdType='CUR' and CdCode='$Currency' limit 1","CdDesc");
	$StuTypName=get_val("select CdDesc from ". TABLE_CODES ." where CdType='STYPE' and CdCode='$StudTypId' limit 1","CdDesc");
?>
<tr>
	<!-- <td width="05%" class="tdclass"><? echo ++$k;?></td>
	<td width="10%" class="tdclass"><? echo $LevelName;?></td>
	<td width="15%" class="tdclass" ><? echo $FacName;?></td>
	 -->
	<td width="7%" align="center"><? echo ++$m_cnt; ?></td>
	<? if($FeesLevel=='2' and empty($sel_course))
	{?>
		<td class="tdclass"><? echo $CoName=get_val("select CoName from Courses where CfCoId='$CfCoId' limit 1","CoName");?></td><?
	}
	if(empty($sel_level))
	{?>
		<td class="tdclass"><? echo $CourseLevelName=get_val("select LevelDesc from ". TABLE_COURSE_LEVEL ." where LevelId='$LevelId' limit 1","LevelDesc");?></td><?
	}?>
	<td class="tdclass"><? echo $QuotaName;?></td>
	<td width="" class="tdclass"><? echo $ClgTypName;?></td>
	<td width="" class="tdclass"><? echo $StuTypName;?></td>
	<td width="" class="tdclass"><? echo $FeeTypName;?></td>
	<td width="" class="tdclass"><? echo $Fees ." ". $CrncyName;?></td>
	
</tr>
<?}?>
</table>
</body>
</html>
<?
/*$html = ob_get_contents();
ob_end_clean(); 
$mpdf->WriteHTML($html);
$mpdf->SetDisplayMode('fullpage');
$mpdf->Output();  
exit;*/
?>