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
$Session=$_REQUEST['SnNo'];
$ExmId=$_REQUEST['ExmId'];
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

<p><b>All CAP Center Details</b></p>
<table style="width:100%">
 <tr>		
	<th>CAP Center No</th> 
	<th>College Code</th> 
	<th>CAP Center Name</th>
	<th>Role</th>
	<th>Name Of Teacher</th>
	<th>Mobile</th>
	<th>Email</th>
	<th>Seminar Date</th>
	<th>From Date</th>
	<th>To Date</th>
</tr>
<?		$query="select * from ". TABLE_ASSIGN_ROLE ." where Centre_type='CAP' and Batch='1'";
		$res=fexecute($query);
		while ($data=farray_fetch($res)) 
		{
			$id=$data['id'];
			$TeId = $data['TeId'];
			$session=$data['SnNo'];
			$Centre_type=$data['Centre_type'];
			$RoleId=$data['RoleId'];
			$role=get_val("select role_description from RoleMaster where role_type='CAP' and role_id='$RoleId' ","role_description");
			$TeId=$data['TeId'];
			$SqlTech="select FullName,MiddleName,LastName,Mobile,EmailId from TeacherProfile WHERE TId='$TeId' AND IsRelieved='0'";
			$ResTech=fexecute($SqlTech);
			$TechData=farray_fetch($ResTech);
			extract($TechData);
			$t_name=$FullName." ".$MiddleName." ".$LastName;
			$t_mono=$Mobile;
			$t_email=$EmailId;
			$CntId=$data['CntId'];
			$cap_sr_no=get_val("select cap_sr_no from CtAssiColgThEx where CgId='$CntId'","cap_sr_no");
			$center_code=get_val("select CgCode from ". TABLE_COLLEGE ." where CgId='$CntId'","CgCode");
			$center_name=get_val("select CgName from ". TABLE_COLLEGE ." where CgId='$CntId'","CgName");
			//$count=get_val("select count(*) as num from ". TABLE_ASSIGN_STU ." where CenterId='$sel_center'","num");
			$stu_count=$data['No_of_students'];
			$sem_d=$data['sem_date'];
			$sem_date = date("d/m/Y", strtotime($sem_d));
			$from_d=$data['from_date'];
			$from_date = date("d/m/Y", strtotime($from_d));
			$to_d=$data['to_date'];
			$to_date = date("d/m/Y", strtotime($to_d));

?>
 <tr>
	<td align="center"><? echo $cap_sr_no;?></td>
	<td align="center"><?echo $center_code;?></td>
	<td align="center"><? echo $center_name;?></td>
	<td align="center"><? echo $role;?></td>
	<td align="center"><? echo $t_name;?></td>
	<td align="center"><? echo $t_mono;?></td>
	<td align="center"><? echo $t_email;?></td>
	<td align="center"><? echo $sem_date;?></td>
	<td align="center"><? echo $from_date;?></td>
	<td align="center"><? echo $to_date;?></td>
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