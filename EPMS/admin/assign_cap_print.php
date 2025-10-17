<?
ob_start();
require_once("../shared/config.php");
require_once("../shared/funclib/func_chklogs.php");
require_once("../MPDF/mpdf.php");
//$mpdf=new mPDF('utf-8', array(34,22));
$mpdf=new mPDF('win-1252','A4','','',12,12,15,30,5,5);
date_default_timezone_set("Asia/Kolkata"); $date=date("d-m-y h:i:s A");
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_alert.php");
require_once("../shared/table_config.php");
require_once("../shared/combo.php");
require_once("form_post.php");

?>
<html>
<head>
<style>
table, th, td {
    border: 1px solid black;
    border-collapse: collapse;
    font-size: 13px;
    padding: 5px;
}

</style>
</head>
<body>
<? include '../shared/pdf_header.php'; 
	$footer = '<table width="100%" style="border:0px !important;"><tr><td width="33.33%" align="left" style="font-size:11px !important; border:0px !important;">Print Date:'.$date.'</td><td width="33.33%"  style="font-size:11px !important; border:0px !important; text-align: center">Page {PAGENO} of {nb}</td><td width="33.33%" style="font-size:11px !important; border:0px !important;"></td></tr></table>';

	$mpdf->SetHTMLFooter($footer);
	?>
<p><b>All Cap Center Details</b></p>
<table style="width:100%">
 <tr>		
	<th>Cap Center No</th> 
	<th>Cap Center Code</th> 
	<th>Cap Center</th>
</tr>
<?		$query="select * from ". TABLE_ASSIGN_COLLEGE ." where Centre_type='CAP' and SnNo='$sel_session' and ExmId='$ExmId' and cap_sr_no!='' order by cap_sr_no";
		$res=fexecute($query);
		while ($data=farray_fetch($res)) 
		{
			$cap_sr_no=$data['cap_sr_no'];
			$CgId=$data['CgId'];
			$center_code=get_val("select CgCode from ". TABLE_COLLEGE ." where CgId='$CgId'","CgCode");
			$center_name=get_val("select CgName from ". TABLE_COLLEGE ." where CgId='$CgId'","CgName");

?>
 <tr>
	<td align="center"><? echo $cap_sr_no;?></td>
	<td align="center"><?echo $center_code;?></td>
	<td align="left"><? echo $center_name;?></td>
 </tr>
<? } ?>
</table><br>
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