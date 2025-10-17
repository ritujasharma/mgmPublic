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
$CgId=$_REQUEST['CgId']; // FOR COLLEGE LOGIN
//$center_name=get_val("select CgName from ".TABLE_COLLEGE." where CgId='$sel_center'","CgName");
include('../shared/pdf_header.php');   // execute the file
$header = ob_get_contents();
//$header = require_once("../shared/pdf_header.php");
		
$footer = '<table width="100%" style="border:0px !important;"><tr><td width="33.33%" align="left" style="font-size:11px !important; border:0px !important;">Print Date:'.$date.'</td><td width="33.33%"  style="font-size:11px !important; border:0px !important; text-align: center">Page {PAGENO} of {nb}</td><td width="33.33%" style="font-size:11px !important; border:0px !important;"></td></tr></table>';
$mpdf->SetHTMLHeader($header);
$mpdf->SetHTMLHeader($header,'E');
$mpdf->SetHTMLFooter($footer);
$mpdf->SetHTMLFooter($footerE,'E');
if ($sel_teacher_type=='N' or $sel_teacher_type=='O') {
	$condition=" TeacherTyp='$sel_teacher_type'";
}elseif ($sel_teacher_type=='NRT') {
	$condition=" TeacherTyp='N' and ProfileStat=''";
}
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
<h4>Teacher List</h4>
<table border="1" width="100%" style="border-collapse: collapse;">
    <thead repeat_header="1">
    <tr>
 	<th>Sr No</th>
 	<th align="left">Teacher Name</th>
 	<th align="left">Mobile No</th>
 	<th align="left">Email Id</th>
 	<th align="left">Aadhar No</th>
 	<th align="left">DOB</th>
 	
 	</tr></thead>
 	<tbody>
<?
	if ($CgId) 
	{
		$Sql="select TId,FullName,MiddleName,LastName,Dob,Mobile,EmailId,Aadhaar from ". TABLE_TPROFILE . " where CgId='$CgId' and $condition";
	}
	else{
		$Sql="select TId,FullName,MiddleName,LastName,Dob,Mobile,EmailId,Aadhaar from ". TABLE_TPROFILE . " where CgId='$sel_college' and $condition";
	}
	$sql_res=fexecute($Sql);
	$no=1;
	while ($data=farray_fetch($sql_res)) 
	{
		extract($data);	
		$Dob=date("d-m-Y", strtotime($Dob));
?>
<tr>
	<td><? echo $no++;?></td>
	<td><? echo $FullName." ". $MiddleName." ". $LastName;?></td>
	<td><? echo $Mobile;?></td>
	<td><? echo $EmailId;?></td>
	<td><? echo $Aadhaar;?></td>
	<td><? echo $Dob;?></td>
	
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