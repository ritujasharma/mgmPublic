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
$sel_teacher_type=$_REQUEST['sel_teacher_type'];
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_alert.php");
require_once("../shared/table_config.php");
require_once("../shared/combo.php");
require_once("form_post.php");
$CgId=$_REQUEST['CgId']; 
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
<h4>College Coordinator (Active) List</h4>
<table border="1" width="100%" style="border-collapse: collapse;">
    <thead repeat_header="1">
    <tr>
 	<th style="text-align:center;">Sr No.</th>
 	<th>College Code</th>
	<th>College Name</th>
	<th>User Name</th>
	<th>Full Name</th>
	<th>Mobile No.</th>
	<th>Email ID</th>
 	
 	</tr></thead>
 	<tbody>
<?
	$sql="select CgId from Colleges where CfFcId='$sel_faculty'";
		$sql_res=fexecute($sql);
		unset($CgId_arr);
		while ($data=farray_fetch($sql_res)) {
			extract($data);
			$CgId_arr[]=$CgId;
		}
		if ($sel_faculty!="") 
		{
			$sql_role="select * from CtUserInfo where CgId in ( '" . implode($CgId_arr, "', '") . "' ) and IsActive='1'";
		}
		$res_role=fexecute($sql_role);
	$no=1;
	while($data_role=farray_fetch($res_role))
	{
		extract($data_role);	
		$college_name=get_val("Select CgName from Colleges where CgId='$CgId' limit 1","CgName");
		$CgCode=get_val("Select CgCode from Colleges where CgId='$CgId' limit 1","CgCode");
?>
<tr>
	<td><? echo $no++;?></td>
	<td><? echo $CgCode;?></td>
	<td><? echo $college_name;?></td>
	<td><? echo $UsrName;?></td>
	<td><? echo $Fname." ".$Mname." ".$Lname;?></td>
	<td><? echo $MobNo;?></td>
	<td><? echo $EmailId;?></td>
	
</tr>
<? 		
    } ?>
    </tbody>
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