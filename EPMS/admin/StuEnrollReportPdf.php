<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
extract($_POST);
if($_SESSION['CgId']!='') { $sel_college=$_SESSION['CgId']; } // For College Login...

$SessionName = GetSnName($sel_session);
$FacultyName = GetMasterName("Faculty",$FacId);
$CourseLevelName = GetMasterName("CtCourseLevel",$sel_level);
$CourseName = GetMasterName("Courses",$sel_course);
$BranchName = GetMasterName("branch",$sel_branch);
$ExamName = GetMasterName("Exams",$EmId);
$CollegeName = GetMasterName("Colleges",$sel_college);

include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4-L','','',10,10,50,20,5,5);
$mpdf->SetDisplayMode('fullpage');
$header='
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        
		<tr>
			<td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
			<td align="center" colspan="2"><h3 style="margin-bottom: 15px;">'.UNIVERSITY_NAME_HALLTICKET.'</h3>
			<h3>Student Enrollment Report</h3></td>
		</tr>
		<tr>
			<td><b>Academic Year: </b>'.$SessionName.'</td>
			<td><b>Faculty: </b>'.$FacultyName.'</td>
			<td><b>Course Level: </b>'.$CourseLevelName.'</td>
		</tr>
		<tr>
			<td><b>Course: </b>'.$CourseName.'</td>
			<td><b>Branch: </b>'.$BranchName.'</td>
			<td><b>Exam: </b>'.$ExamName.'</td>
		</tr>
       	<tr>
			<td colspan="3"><b>College Name: </b>'.$CollegeName.'</td>
		</tr>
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
$img_photo="height:120px; width:120px;";
$img_sign="height:100px; width:220px;";
?>

<!DOCTYPE html>
<html>
<head>
	<title></title>
	<style>
		table tr td{padding: 5px; font-size:12px;}
		table tr th{padding: 5px; font-size:14px;}
		.text-center{text-align: center;}
		.text-left{ text-align: left; }
	</style>
</head>
<body>
<table  border="1" style="border-collapse: collapse; width: 100%">
    <thead>
        <tr>
            <th class="text-center">Sr. No.</th>
            <th class="text-center">PR No.</th>
            <th class="text-center">Eligibility No.</th>
            <th class="text-left">Student Name</th>
            <th class="text-center">Mobile No.</th>
            <th class="text-left">Email Id</th>
            <th class="text-left">Category</th>
			<th class="text-center">Fees Paid</th>
        </tr>
	</thead>
    <tbody>
	    <?php
			$SqlStudentList="SELECT DISTINCT(a.StuId), a.StuUniqId, CONCAT(a.StuFirstNameEng,' ', a.StuMidNameEng,' ', a.StuLastNameEng) AS StudentName, a.StuGender, a.StuRgNo, a.StuEnrollNo, addr.StuMobNo, addr.StuEmailId, res.StuConstiCate FROM TabStuPersonal AS a INNER JOIN TabStuAcademic AS b INNER JOIN TabStuAddress AS addr INNER JOIN TabStuReservation AS res ON a.StuId=b.StuId AND a.StuId=addr.StuId AND a.StuId=res.StuId WHERE a.StuSnNo='$sel_session' AND b.StuAcadFacId='$FacId' AND b.StuAcadCoLvl='$sel_level' AND b.StuAcadCoId='$sel_course' AND b.StuAcadBrId='$sel_branch' AND b.StuAcadEmId='$EmId' AND b.StuAcadCgId='$sel_college' AND a.StuStat='1' AND b.StuStat='1' AND addr.StuStat='1'";
	        $ResStudentList=fexecute($SqlStudentList);
	        $Count=0;
	        while($GetStudentList=farray_fetch($ResStudentList))
	        {
	            extract($GetStudentList);
				$CfIsProv=get_val("SELECT CfIsProv FROM icrregnforms WHERE RgNo='$StuRgNo' AND CfCoId='$sel_course' LIMIT 1","CfIsProv");
				$PROV_PRN_IDENTIFIER='';
				if(SHOW_PROV_PRN_IDENTIFIER=='True' and $CfIsProv=='Y') { $PROV_PRN_IDENTIFIER=PROV_PRN_IDENTIFIER; }
				?>
				<tr>
					<td class="text-center"><? echo ++$Count; ?></td>
					<td class="text-center"><? echo $PROV_PRN_IDENTIFIER.$StuRgNo; ?></td>
					<td class="text-center"><? echo $PROV_PRN_IDENTIFIER.$StuEnrollNo; ?></td>
					<td><? echo $StudentName; ?></td>
					<td class="text-center"><? echo $StuMobNo; ?></td>
					<td><? echo $StuEmailId; ?></td>
					<td><? echo $ArrCatName[$StuConstiCate]; ?></td>
					<td class="text-center">
						<i class='fa fa-inr'></i>
						<?php
							$StudPaidFeesSql = "SELECT PaymentAmnt from PaymentResponse  JOIN StuAdmPaymentDetails  ON StuId = StuAdmPayStuId and PaymentId = StuAdmPayResId and EmId=StuAdmPayEmId  where Module='AF' and PaymentStat='1' and  SnNo='$sel_session' and EmId='$EmId' and StuId='$StuId' and StuAdmPayModule='AF' and StuAdmPaidStat='1' and StuAdmPayStat='1' and StuAdmPaySnNo='$sel_session' and StuAdmPayCoId='$sel_course'  and StuAdmPayEmId='$EmId' and StuAdmPayStuId='$StuId'";
							echo $StudPaidFees = get_val($StudPaidFeesSql,"PaymentAmnt");
							if ($StudPaidFees=="") { echo $StudPaidFees = "0"; }
						?>
					</td>
				</tr>
	    		<?php
	        }
	        if($Count==0)
	        { 
	        	?>
	            <tr>
	                <td style="text-align:center;color:red; vertical-align:middle;" colspan="9">No Records Found...!</td>
	                <script>$("#Entpdf").prop("disabled", true);</script>
	            </tr>
			<?php } 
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