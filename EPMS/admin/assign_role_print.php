<?
ob_start();
require_once("../shared/config.php");
require_once("../shared/shared_files.php");
require_once("../shared/funclib/func_chklogs.php");
require_once("../MPDF/mpdf.php");
//$mpdf=new mPDF('utf-8', array(34,22));
$mpdf=new mPDF('win-1252','A4','','',12,12,15,30,5,5);
date_default_timezone_set("Asia/Kolkata"); $date=date("d-m-y h:i:s A");
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];
require_once("form_post.php");
$RoleIdP=$_REQUEST['RoleId'];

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
table tr td{font-size:12px;}
</style>
</head>
<body>
	<table style="width: 100%;">
		<tr>
			<td width="10%">
				<img src="<? echo UNIVERSITY_LOGO;?>" height="75" width="100" class="img img-responsive">
			</td>
			<td align="left" colspan="0" width="90%">
				<div style="padding-bottom:05px !important;font-size:21px;font-family: mangal;">महाराष्ट्र आरोग्य विज्ञान विद्यापीठ, नाशिक</div>
				<div style="padding-bottom:05px !important;font-size:18x;"><? echo UNIVERSITY_NAME; ?></div>
				<div style="padding-bottom:05px !important;font-size:13px;font-family: mangal;">दिंडोरी रोड,म्हसरूळ, नाशिक ४२२००४</div>
				<div style="padding-top:05px !important;font-size:12px; align:left">Dindori Road, Mhasrul, Nashik - 422004 &nbsp;&nbsp;&nbsp;Tel: 0253-2539118/212/214/,6659118/212/214</div>
				<div style="padding-top:05px !important;font-size:12px;" align="right">Email : preexam@muhs.ac.in  &nbsp;&nbsp;&nbsp; Website:www.muhs.ac.in</div>
			</td>
		</tr>
	</table>
	<? include('../shared/pdf_header.php'); 
	$footer = '<table width="100%" style="border:0px !important;"><tr><td width="33.33%" align="left" style="font-size:11px !important; border:0px !important;">Print Date:'.$date.'</td><td width="33.33%"  style="font-size:11px !important; border:0px !important; text-align: center">Page {PAGENO} of {nb}</td><td width="33.33%" style="font-size:11px !important; border:0px !important;"></td></tr></table>';

	$mpdf->SetHTMLFooter($footer);
	?>

<p><b>All Theory Center Details</b></p>
<table style="width:100%">
 <tr>		
	<th>College Code</th> 
	<th>Center Name</th> 
	<th>Role</th>
	<th>Name Of Teacher</th>
	<th>Mobile</th>
	<th>Email</th>
	<th>Seminar Date</th>
	<th>From Date</th>
	<th>To Date</th>
</tr>
<?		$query="select * from ". TABLE_ASSIGN_ROLE ." where Centre_type='TH' and SnNo='$sel_session' and ExmId='$ExmId'  and Batch='1' and RoleId='$RoleIdP'";
		$res=fexecute($query);
		while ($data=farray_fetch($res)) 
		{
			$id=$data['id'];
			$TeId = $data['TeId'];
			$session=$data['SnNo'];
			$RoleId=$data['RoleId'];
			$role=get_val("select role_description from RoleMaster where role_type='EXSQUAD' and role_id='$RoleId' ","role_description");
			//$TeId=$data['TeId'];
			$TeacherProf="select FullName,MiddleName,LastName,Mobile,EmailID from " . TABLE_TPROFILE ." where TId='$TeId' and IsRelieved='0'";
			$ResTeach=fexecute($TeacherProf);
			$DataTeach=farray_fetch($ResTeach);
			extract($DataTeach);
			$CntId=$data['CntId'];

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
			$AcptStat=$data['AcptStat'];

?>
 <tr>
	<td align="center"><? echo $center_code;?></td>
	<td align="left"><?echo $center_name;?></td>
	<td align="left"><? echo $role;?></td>
	<td align="left"><? echo $FullName." ".$MiddleName." ".$LastName;?></td>
	<td align="center"><? echo $Mobile;?></td>
	<td align="center"><? echo $EmailID;?></td>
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