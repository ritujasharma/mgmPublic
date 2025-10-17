<?
require_once("../MPDF/mpdf.php");
$mpdf=new mPDF('win-1252','A4','','',8,8,30,60,5,5);
$mpdf->SetDisplayMode('fullpage');
//$mpdf->setFooter("|Page {PAGENO} of {nb}|Print Date: $date");
ob_start();
require_once("../shared/config.php");
require_once("../shared/funclib/func_chklogs.php");
date_default_timezone_set("Asia/Kolkata"); $date=date("d-m-y h:i:s A");

//$mpdf=new mPDF('utf-8', array(31,22));
//$mpdf=new mPDF('win-1252','A4','','',8,8,5,10,10,10);//A4 page in portrait for landscape add -L.
//$mpdf=new mPDF('C','A4-L');//A4 page in portrait for landscape add -L.

//For Page Footer....( Page No. and Date)
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];

require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_alert.php");
require_once("../shared/table_config.php");
require_once("../shared/combo.php");
require_once("form_post.php");

include('../shared/pdf_header.php');
$header=ob_get_contents();
		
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
table tr td {font-size:12px;}
</style>
</head>
<body><br>
	<h4>THEORY EXAM CENTER LIST</h4>
<table style="width:100%">
 <tr>
    <th align="center">Center No.</th>
	<th align="center">Center Code</th>
    <th>Center Name</th> 
    <th>Remark</th>
</tr>
<?
	$sql="select CgId, th_sr_no from CtAssiColgThEx where ExmId='$ExmId' and SnNo='$sel_session' and Centre_type='TH' and EntryStat='1' order by th_sr_no asc";
	$res=fexecute($sql);
	while ($data=farray_fetch($res)) 
	{
		
		$CgId=$data['CgId'];
		$CgName=get_val("SELECT CgName FROM ".TABLE_COLLEGE." where CgId='$CgId'","CgName");
		$center_code=get_val("SELECT CgCode FROM ".TABLE_COLLEGE." where CgId='$CgId'","CgCode");
		$th_sr_no=$data['th_sr_no'];
	
?>
<tr>
	<td align="center"><? echo $th_sr_no;?></td>
	<td align="center"><? echo $center_code;?></td>
	<td><? echo $CgName;?></td>
	<td></td>
</tr>
<? } ?>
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