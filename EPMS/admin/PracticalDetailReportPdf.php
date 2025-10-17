<?
require_once("../shared/shared_files.php");
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
extract($_POST);
$GetSnYear = GetSnName($sel_session);
$Examination = GetExmName($ExmId);
$CenterName = GetMasterName('Colleges',$sel_center);
ob_start();
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4-L','','',15,15,60,30,15,15);
$mpdf->SetDisplayMode('fullpage');
if ($sel_center!='All'){ $HEAD = '<tr><td colspan="3"><b>Center: </b>'.$CenterName.'</td></tr>';}
$header='
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
		<tr>
			<td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
			<td align="center" colspan="2"><h2>'.UNIVERSITY_NAME_HALLTICKET.'</h2><br>
			<h3>Practical Center Detail Report</h3></td>
		</tr>
		<tr>
			<td><b>Academic Year: </b>'.$GetSnYear.'</td>
			<td colspan="2"><b>Name of Examination: </b>'.$Examination.'</td>
		</tr>
		'.$HEAD.';
    </tbody>
</table>
';
$mpdf->SetHTMLHeader($header);

$footer='
<table width="100%" style="border:0px !important;">
    <tr>
		<td width="33.33%" align="left" style="font-size:12px !important; border:0px;"></td>
        <td width="33.33%"  style="font-size:12px; border:0px !important; text-align:center;">&nbsp;&nbsp;Page {PAGENO} of {nb}</td>
		<td width="33.33%" align="right" style="font-size:12px !important; border:0px;">Print Date:'.$TimeStamp.'</td>
    </tr>
</table>
';
$mpdf->SetHTMLFooter($footer);

// Role Master Array
$SqlRoleMaster="SELECT role_id, role_description FROM RoleMaster";
$ResRoleMaster = fexecute($SqlRoleMaster);
while ($GetRoleMaster = farray_fetch($ResRoleMaster))
{
	extract($GetRoleMaster);
	$ArrRoleId[] = $role_id;
	$ArrRoleDes[] = $role_description;
}
// echo "<pre>";
// print_r($ArrRoleId);
// print_r($ArrRoleDes);
?>

<!DOCTYPE html>
<html>
<head>
	<style>
		table tr td{padding: 5px; font-size:12px;}
		table tr th{padding: 5px; font-size:14px;}
		.text-left{ text-align: left; }
		.text-center{ text-align: center; }
		.border{ border: none; }
	</style>
</head>
<body>

<table border="1" style="border-collapse: collapse;width: 100%">
    <tbody>
		<?php 
		if ($sel_center=='All'){ $condi = " CntId IN(SELECT CgId from ". TABLE_ASSIGN_COLLEGE ." where Centre_type='PR' AND SnNo='$sel_session' AND ExmId='$ExmId')"; }
		else{ $condi = " CntId='$sel_center'"; }

		$Sql = "SELECT DISTINCT(from_date),to_date,EsId,CntId,CoId FROM CtAssignRole WHERE Batch='1' AND Centre_type='PR' AND SnNo='$sel_session' AND ExmId='$ExmId' AND $condi ORDER BY from_date";
		$Res = fexecute($Sql);
		while ($GetData = farray_fetch($Res))
		{
			extract($GetData);
			if ($sel_center=='All'){$CenterName = GetMasterName('Colleges',$CntId);}
			$Subject = GetMasterName('ExamSub',$EsId);
			$Course = GetMasterName('Courses',$CoId);
			// Change date formate
			$fromdate=date_create($from_date); $From = date_format($fromdate,"d-M-Y");
			$todate=date_create($to_date); $To = date_format($todate,"d-M-Y");
			// Change date formate
			?>
	    	<tr class="border"><td colspan="5"></td></tr>
	    	<?php if ($sel_center=='All'){ ?><tr class="border"><td colspan="5"><b>Center Name: </b><?php echo $CenterName; ?></td></tr> <?php } ?>
	    	<tr class="border"><td colspan="5"><b>Course Name: </b><?php echo $Course; ?></td></tr>
	    	<tr class="border"><td colspan="5"><b>Subject Name: </b><?php echo $Subject; ?></td></tr>
	    	<tr class="border">
	        	<td colspan="5"><b>Date of Practical Exams: </b><?php echo $From.' to '.$To;?></td>
	    	</tr>
	    	<tr class="border"><td colspan="5"></td></tr>
	        <tr>
	            <th class="text-left">Role</th>
	            <th class="text-left">Teacher Name</th>
	            <th class="text-center">Mobile Number</th>
	            <th class="text-left">Email</th>
	            <th class="text-left">College</th>
	        </tr>
			<?
			$SqlPracDetail = "SELECT Batch, SnNo, ExmId, CntId, TeId, TeachId, RoleId FROM CtAssignRole WHERE Batch='1' AND Centre_type='PR' AND SnNo='$sel_session' AND ExmId='$ExmId' AND from_date='$from_date' AND to_date='$to_date' AND EsId='$EsId'";
			$ResPracDetail = fexecute($SqlPracDetail);
			while ($GetPracDetail = farray_fetch($ResPracDetail))
			{
				extract($GetPracDetail);
				// Teacher Data
				$TeacherDetail = "SELECT FullName,MiddleName,LastName, Mobile, EmailId, CgId FROM TeacherProfile WHERE TId='$TeId'";
				$ResTeacherDetail = fexecute($TeacherDetail);
				$GetTeacherDetail = farray_fetch($ResTeacherDetail);
				extract($GetTeacherDetail);
				$CollegeName = GetMasterName('Colleges',$CgId);
				$Role = $ArrRoleDes[array_search($RoleId,$ArrRoleId)];
				?>
			        <tr>
			        	<td class="text-left"><?php echo $Role; ?></td>
			        	<td class="text-left"><?php echo $FullName.' '.$MiddleName.' '.$LastName; ?></td>
			        	<td class="text-center"><?php echo $Mobile; ?></td>
			        	<td class="text-left"><?php echo $EmailId; ?></td>
			        	<td class="text-left"><?php echo $CollegeName; ?></td>
			        </tr>
				<?
			}
		}
		?>
	</tbody>
</table>
</body>
</html>
<?
$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output();
?>