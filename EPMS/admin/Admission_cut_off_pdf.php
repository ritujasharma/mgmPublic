<?
$pdf = 1;
require_once("../shared/shared_files.php");
extract($_POST);
error_reporting(1);
if(isset($_REQUEST['print']))
{ob_start();
	require_once("../MPDF/mpdf.php");
	$mpdf=new mPDF('win-1252','A4-L','','',3,3,10,15,5,5);
	$mpdf->SetDisplayMode('fullpage');
	
	
	$fact_login=$_SESSION['froleid'];
	$scrut_login=$_SESSION['scroleid'];
	$hod_login=$_SESSION['hroleid'];
	$SnSrNo=GetSnSrNo($sel_session);
	$mode='pdf';
	if($_SESSION['CgCode'])
	{
		$CgCode=$_SESSION['CgCode'];
		$sel_college=$_SESSION['CgId'];
		$Arrsel_college[]=$sel_college;
	}
	else
	{
		$sel_college=$_REQUEST['sel_college'];
		$Arrsel_college=array_filter(explode('|',$sel_college));
	}
	$m_sel_course =$_REQUEST['sel_course'];
	$sel_level =$_REQUEST['sel_level'];
	$sel_session=$_REQUEST['sel_session'];
	$CfLevelIdCondition="CfLevelId IN ( '" . implode($sel_level, "', '") . "' )";

	$SnName=get_val("select concat(SnYear,' - ',SnName) as SnName from Sessions where SnNo='$sel_session' limit 1","SnName");
	$college_name=get_val("select CgName from Colleges where CgId='$sel_college' limit 1","CgName");
	$course=get_val("select CoName from " . TABLE_COURSES ." where CfCoId='$m_sel_course' limit 1","CoName");
	

	date_default_timezone_set("Asia/Kolkata"); 
	$date=date("d-m-y h:i:s A");
	$footer = '<table width="100%"  style="border:0px !important;">
	    <tr>
	    	<td width="33%" style="border:0px !important;"></td>
	        <td width="33%" style="text-align: center; border:0px !important;">Page {PAGENO}/{nbpg}</td>
	        <td width="33%" style="text-align: right; border:0px !important;">Print Date:'.$date.'</td>
	    </tr>
	</table>';
	$mpdf->SetHTMLFooter($footer);
	?>
	<html>
	<head>
	<style>
	table, th, td {
	    border: 1px solid black;
	    border-collapse: collapse;
	    padding: 5px;
	    font-size: 12px;
	}
	table thead, tr,th {
		  font-size: 12px;
	}
	</style>
	</head>
	<body>
	<? include '../shared/pdf_header.php';?>
	<table width="100%">
		<tr><th colspan=""  style="text-transform: uppercase;">Cut-Off-Date Report of Admission</th></tr>
		<tr><td ><b>Session :</b><? echo $SnName;?></td><!--<td><b>Faculty : </b>'.$faculty_name.'</td>--></tr>
		<? if($m_sel_session!="" and $sel_level!=""  and $sel_college != "") {?>
		<tr><td colspan=""><b>College : </b><? echo $college_name;?></td></tr>
	<? } ?>
	</table><br>
	<?
	unset($OverAllSumIntake);
	unset($Overcount_stud);
	unset($Overseats);
	
	if($m_sel_session!="" and $sel_level!="" and $sel_college != "")
	{
		$branch_name=get_val("select branch_name from ". TABLE_BRANCH ." where CfBrId='$sel_branch' and CfCoId='$m_sel_course' limit 1","branch_name");	
		foreach ($Arrsel_college as $keyCg => $CgId) 
		{
			
			$sql_Colleges="select CgCode,CgName from Colleges where CgId='$CgId' limit 1";
			$ResCollege=fexecute($sql_Colleges);
			$DataClg=farray_fetch($ResCollege);
			$CgCode=$DataClg['CgCode'];
			$CgName=$DataClg['CgName'];
			?>
			<div style="margin-top: 16px;"><h4><? echo $CgCode.'-'.$CgName;?></h4></div><?
			 $SqlCourse="select distinct CfCoId from cocolleges where SnNo='$sel_session' and CfCgId='$CgId' and EntryStat='1' and $CfLevelIdCondition ";
			$ResCourse=fexecute($SqlCourse);
			while($DataCourse=farray_fetch($ResCourse))
			{
				$m_sel_course=$DataCourse['CfCoId'];
				include 'Admission_cut_off_report_tbl.php';echo "<br>";
			}echo "<br>";?>
			<?
		}?>
		<div>
			<? $SumOverAllSumIntake=array_sum($OverAllSumIntake);
			$SumOvercount_stud=array_sum($Overcount_stud);
			$SumOverseats=array_sum($Overseats);
			echo "<b><font color='".$color ."' size='". $FontSize ."' > &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Total seats =  ". $SumOverAllSumIntake ."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Admitted Seats =  ". $SumOvercount_stud ."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;    Vacaunt Seats =  ".$SumOverseats."</font></B>";?>
			</div><br><?
	}
	?>
</body>
</html>
<?
$html = ob_get_contents();
ob_end_clean(); 
$mpdf->WriteHTML($html);
$mpdf->SetDisplayMode('fullpage');
$mpdf->Output();  
exit; 

}
else
{
alert_fail("Admission_cut_off_report.php?sel_session=$sel_session&sel_faculty=$sel_faculty&sel_level=$sel_level&sel_course=$sel_course", "Something Went Wrong,Please Try Again");
}



?>