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
$ExmId=$_REQUEST['ExmId'];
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
	<h4>Centerwise Coursewise Theory Exam Center Contact List </h4>
<table width="100%">
 <tr>
 	<th>Center No</th>
 	 <th>Center Name</th>
 	<th>Telephone </th>
    <th>Fax</th>
    
</tr>
<?
	$sql="select CenterId from ".TABLE_ASSIGN_STU." where SnNo='$m_sel_session' and ExmId='$ExmId' and FacId='$m_sel_faulty' and CoId='$m_sel_course' "; 
	$res=fexecute($sql);
	while ($data=farray_fetch($res)) 
	{	unset($CenterId);
		$CenterId[]=$data['CenterId'];
			
		foreach ($CenterId as $value) 
		{
			$sql_get="select CgName,CfCgPrinContact,CfCgFax from Colleges where CgId='$value'"; 
			$res_get=fexecute($sql_get);
			$data_get=farray_fetch($res_get);
			extract($data_get);
			$center_no=get_val("select th_sr_no from CtAssiColgThEx where CgId='$value' and Centre_type='TH' limit 1","th_sr_no");
		
?>
<tr>
	<td><? echo $center_no;?></td>
	<td><? echo $CgName;?></td>
	<td ><? echo $CfCgPrinContact;?></td>
	<td><? echo $CfCgFax;?></td>
	
</tr>
<? 		} 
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