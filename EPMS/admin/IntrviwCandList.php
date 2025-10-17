<?php
ob_start();
ini_set('display_errors','0');
require_once("../shared/shared_files.php");
if(!$_SESSION['CgId'])
{
	header("Location: ../index.php");
	echo "<script type='text/javascript'>window.location.href = '../index.php';</script>";
	exit();
}
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
date_default_timezone_set("Asia/Kolkata"); $date=date("d-m-y h:i:s A");
extract($_POST);
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','','10','10','60','40','10','10');
$mpdf->SetDisplayMode('fullpage');
$CgName=get_val("select CgName from Colleges where CgId='$CgId' limit 1","CgName");
$SessionName=get_val("select concat(SnYear,' - ',SnName) as SessionName from Sessions where SnNo='$sel_session' limit 1","SessionName");
$DesName=get_val("select DesName from CtDesigMaster where DesId='$DesigId' limit 1","DesName");
$DeptName=get_val("select DeptName from CtDeptMaster where DeptId='$DeptId' limit 1","DeptName");
$EsName=get_val("select EsName from CtAcadSub where Id='$EsId' limit 1","EsName");

$header = '
<h2 align="center">'.$CgName.'</h2>
<h3 align="center">List Of Candidates For Interview</h3>
<table style="font-size:12px;" width="100%">
    <tr>
        <td><b>Academic Year: </b>'.$SessionName.'</td>
        <td><b>Designation: </b>'.$DesName.'</td>
    </tr>
    <tr>
        <td><b>Department: </b>'.$DeptName.'</td>
        <td><b>Subject: </b>'.$EsName.'</td>
	</tr>
	<tr>
        <td><b>Interview Date: </b>'.date('d-m-Y', strtotime($IntrvDt)).'</td>
	</tr>
</table>';

$footer = '
<table style="font-size:12px;" width="100%" border="0" >
    <tr>
        <td align="left"></td>
        <td align="center"></td>
    	<td align="right">---------------------------------------------------------------------</td>
    </tr>
    <tr>
        <td align="left"><b>Print Date & Time: </b>'.$date.'</td>
        <td align="center"><b>Page {PAGENO} of {nb}</b></td>
    	<td align="right"><b>Name & Signature Of Principal</b></td>
    </tr>
</table>';
$mpdf->SetHTMLHeader($header);
$mpdf->SetHTMLFooter($footer);
?>
<html>
<body>
<div>
    <table border='1' style="border-collapse:collapse;font-size:12px;" width="100%">
		<thead>
			<tr>
				<td style="text-align:center;" width="05%"><b>No.</b></td>
				<td style="padding-left:5px;" width="45%"><b>Name of Candidate</b></td>
				<td style="text-align:center;" width="15%"><b>Mobile No.</b></td>
				<td style="padding-left:10px;" width="15%"><b>Category</b></td>
				<td style="text-align:center" width="20%"><b>Signature</b></td>
			</tr>
		</thead>
		<tbody>
	<?
		$SqlCand="select * from CtIntrviwCand where RecId In (select RecId from CtRecruitMaster where SnNo='$sel_session' and CgId='$CgId' and DesigId='$DesigId' and EsId='$EsId' and DeptId='$DeptId' and IntrvDt='$IntrvDt')";
		$ResCand=fexecute($SqlCand);
		while($DataCand=farray_fetch($ResCand))
		{
			extract($DataCand);
			$CasteId=get_val("select CastId from CtRecruitMaster where RecId='$RecId' limit 1","CastId");
			$CastName=get_val("select CdDesc from codes where CdType='CS' and CdId='$CasteId' limit 1","CdDesc");
			
	?>
			<tr>
				<td style="text-align:center;" width="05%"><? echo ++$count; ?></td>
				<td style="padding-left:5px;" width="45%"><? echo $FirstName." ".$MidName." ".$LastName." ".$MothName; ?></td>
				<td style="text-align:center;" width="15%"><? echo $MobNo; ?></td>
				<td style="padding-left:10px;" width="15%"><? echo $CastName; ?></td>
				<td style="text-align:center" width="20%"></td>
			</tr>
	<?
		}
	?>
		</tbody>
    </table>
</div>
</body>
</html>
<? 
	$html = ob_get_contents();
	ob_end_clean();
	$mpdf->WriteHTML($html);
	$mpdf->Output();
?>