<?
require_once("../MPDF/mpdf.php");
$mpdf=new mPDF('win-1252','A4','','',8,8,30,60,5,5);
ob_start();
require_once("../shared/config.php");
require_once("../shared/funclib/func_chklogs.php");
date_default_timezone_set("Asia/Kolkata"); $date=date("d-m-y h:i:s A");
//$mpdf=new mPDF('utf-8', array(31,22));
//$mpdf->setFooter("|Page {PAGENO} of {nb}|Print Date: $date");
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];

require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_alert.php");
require_once("../shared/table_config.php");
require_once("../shared/combo.php");
require_once("form_post.php");
$sel_center=$_REQUEST['sel_center'];
$sel_affi_stat=$_REQUEST['sel_affi_stat'];
$m_sel_faulty=$_REQUEST['sel_faculty'];
//$center_name=get_val("select CgName from ".TABLE_COLLEGE." where CgId='$sel_center'","CgName");

include('../shared/pdf_header.php');   // execute the file
$header = ob_get_contents();
//$header = require_once("../shared/pdf_header.php");
		
$footer = '<table width="100%" style="border:0px !important;"><tr><td width="33.33%" align="left" style="font-size:11px !important; border:0px !important;">Print Date:'.$date.'</td><td width="33.33%"  style="font-size:11px !important; border:0px !important; text-align: center">Page {PAGENO} of {nb}</td><td width="33.33%" style="font-size:11px !important; border:0px !important;"></td></tr></table>';
$mpdf->SetHTMLHeader($header);
$mpdf->SetHTMLHeader($header,'E');
$mpdf->SetHTMLFooter($footer);
$mpdf->SetHTMLFooter($footerE,'E');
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
	<h4>College List</h4>
<table width="100%">
 <tr>
 	<th>Sr No</th>
 	 <th align="left">College Code</th>
 	 <th align="left">College Name</th>
 	 <th align="left">Intake Capacity</th>
 	<th>Affilliation Status </th>
  
</tr>
<?
	$query="SELECT CfCgId FROM `cocolleges` where CfCoId='$m_sel_course' and SnNo='$sel_session' and CfLevelId='$sel_level'";
	$result = fexecute($query);
	while ($coll_arr=farray_fetch($result)) {
		
		$CfCgId[]=$coll_arr['CfCgId'];
	}
	$Sql="select CgId,CgCode,CgName,CfCgAffStat from Colleges where CfFcId='$sel_faculty' and CfCgAffStat='$sel_affi_stat' and CgId in ( '" . implode($CfCgId, "', '") . "' ) and CfCgAffTo='1'";
	$sql_res=fexecute($Sql);
	$no=1;
	while ($data=farray_fetch($sql_res)) 
		{
			extract($data);	
			if($CfCgAffStat=='CA') { $CfCgAffStat="Currently Affiliated";}
			if($CfCgAffStat=='PA') { $CfCgAffStat="Previously Affiliated";}
			if($CfCgAffStat=='NA') { $CfCgAffStat="De-Affiliated";}
			if($CfCgAffStat=='DU') {$CfCgAffStat="Deemed University";}	
			$intake=get_val("select Intake from cocolleges where CfCgId='$CgId' and CfCoId='$m_sel_course' and SnNo='$sel_session' and CfLevelId='$sel_level' limit 1","Intake");
?>
<tr>
	<td><? echo $no++;?></td>
	<td><? echo $CgCode;?></td>
	<td><? echo $CgName;?></td>
	<td><? echo $intake;?></td>
	<td ><? echo $CfCgAffStat;?></td>
	
</tr>
<? 		
    } ?>
</table>
</body>
</html>
<?
$html = ob_get_contents();
ob_end_clean(); 

//$mpdf=new mPDF('utf-8', array(220,312));
$mpdf->WriteHTML($html);
$mpdf->SetDisplayMode('fullpage');
$mpdf->Output();  
exit;
?>