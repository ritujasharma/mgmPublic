<?
require_once("../MPDF/mpdf.php");
$mpdf=new mPDF('win-1252','A4','','',5,5,60,15,5,5);
$mpdf->SetDisplayMode('fullpage');
ob_start();
require_once("../shared/shared_files.php");
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];

$m_sel_session=base64_decode($_REQUEST['C']);
$m_sel_course=base64_decode($_REQUEST['A']);
$sel_faculty=base64_decode($_REQUEST['B']);
$Session_SrNo=GetSnSrNo($m_sel_session);

$faculty_code=get_val("select FcCode from Faculty where CfFacId='$sel_faculty'","FcCode");
$faculty_name=get_val("select FcDesc from Faculty where CfFacId='$sel_faculty'","FcDesc");

$course_code=get_val("select CoCode from Courses where CfCoId='$m_sel_course'","CoCode");
$course_name=get_val("select CoName from Courses where CfCoId='$m_sel_course'","CoName");

$session_year=get_val("select SnYear from Sessions where SnNo='$m_sel_session'","SnYear");
$session_name=get_val("select SnName from Sessions where SnNo='$m_sel_session'","SnName");

date_default_timezone_set("Asia/Kolkata"); 
$date=date("d-m-y h:i:s A");

$header = '<table style="width: 100%;">
			<tr>
				<td width="10%">
						<img src="../shared/images/logo.png" height="75" width="100" class="img" class="img-responsive">
				</td>
				<td align="left" colspan="0" width="90%">
						<div style="padding-bottom:05px !important;font-size:21px;font-family: mangal;">महाराष्ट्र आरोग्य विज्ञान विद्यापीठ, नाशिक</div>
						<div style="padding-bottom:05px !important;font-size:18x;">MAHARASHTRA UNIVERSITY OF HEALTH SCIENCES, NASHIK</div>
						<div style="padding-bottom:05px !important;font-size:13px;font-family: mangal;">दिंडोरी रोड,म्हसरूळ, नाशिक ४२२००४</div>
						<div style="padding-top:05px !important;font-size:12px;">Dindori Road, Mhasrul, Nashik - 422004</div>
				</td>
			</tr>
		</table> <br>
		<table border="1" style=" border-collapse: collapse; width: 100%;">
		<tr>
			<td colspan="2" style="text-align: center;text-transform:uppercase;font-size:12px"><b>Coursewise Intake Capacity Report</b></td>
		</tr>
		<tr>
			<td style="font-size:12px;"><b>Session :</b>'. $session_name."-".$session_year .'</td>
			<td  style="font-size:12px;"><b>Faculty :</b>'. $faculty_code."-".$faculty_name .'</td>
		</tr> 
		<tr>
			<td colspan="2" style="font-size:12px;"><b>Course : </b>'. $course_code."-".$course_name .'</td>
		</tr>
</table>';

$footer = '<table width="100%" style="border:0px !important;"><tr><td width="33.33%" align="left" style="font-size:11px !important; border:0px;">Print Date:'.$date.'</td><td width="33.33%"  style="font-size:11px; border:0px !important; text-align:center;">Page {PAGENO} of {nb}</td><td width="33.33%" style="font-size:11px; border:0px !important;"></td></tr></table>';
$mpdf->SetHTMLHeader($header);
$mpdf->SetHTMLFooter($footer);
?>

<html>
<head>
<style>
table, th, td {
    border: 1px solid black;
    border-collapse: collapse;
    padding: 5px;
	
	
}
table,td
{
	font-size:12px;
}
.tbl
{
	text-align:center;
}

</style>
</head>
<body>
<table width="100%" class="tbl">
<thead>
 <tr>
 	<th>Total Colleges</th>
 	<th>Intake</th>
 	<th>Admitted Student</th>
 	<th>Boys Student</th>
 	<th>Girls Student</th>	
</tr>
</thead>
	<tr>
		<td><? echo $tot_col=get_val("select count(*) as num from cocolleges where SnNo='$m_sel_session' And CfCoId='$m_sel_course'","num");?></td>
		<td><? echo $tot_col=get_val("select sum(Intake) as Intake from cocolleges where SnNo='$m_sel_session' And CfCoId='$m_sel_course'","Intake"); ?></td>
		<td><? echo $Admitd_stud=get_val("select count(*) As num from icrregnforms where BatchNo='$m_sel_session' AND CfSnSrNo='$Session_SrNo' AND CfFcId='$sel_faculty' AND CfCoId='$m_sel_course' AND CfApprovStat='H'","num"); ?></td>
		<td><? echo $tot_boys=get_val("select count(*) As num from icrregnforms where BatchNo='$m_sel_session' AND CfSnSrNo='$Session_SrNo' AND CfFcId='$sel_faculty' AND CfCoId='$m_sel_course' AND CfApprovStat='H' AND Sex='M'","num"); ?></td>
		<td><? echo $tot_girls=get_val("select count(*) As num from icrregnforms where BatchNo='$m_sel_session' AND CfSnSrNo='$Session_SrNo' AND CfFcId='$sel_faculty' AND CfCoId='$m_sel_course' AND CfApprovStat='H' AND Sex='F'","num"); ?></td>
	</tr>
</table>
<br><br>
<table width="100%" class="tbl">
<thead>
<tr>
 	<th align="left">College Type</th>
 	<th>Total Colleges</th>
 	<th>Intake</th>
 	<th>Admitted Student</th>
 	<th>Boys Student</th>
 	<th>Girls Student</th>	
</tr>
</thead>

<?	$sql="select CfCgId from cocolleges where SnNo='$m_sel_session' AND SnSrNo='$Session_SrNo' AND CfCoId='$m_sel_course'"; //2 1
					$result=fexecute($sql);
					while ($rows=farray_fetch($result)) 
					{
						
						extract($rows);
						$CfCgId;//echo "<br>";
						$query="select CfCgType from Colleges where CgId='$CfCgId' AND CfFcId='$sel_faculty'"; 
						$resultColg=fexecute($query);
						$data=farray_fetch($resultColg);
						$CfCgType=$data['CfCgType'];
						
						 $col_type=get_val("select CoType from CtCoType where CTypeId='$CfCgType'","CoType"); //echo "<BR>";
					
						 $tot_clgtype=get_val("select count(*) as num from cocolleges where SnNo='$m_sel_session' And CfCoId='$m_sel_course' and CfCgId in (select CgId from Colleges where CfCgType='$CfCgType' And CfFcId='$sel_faculty')","num");
						
						$Admtd_student=get_val("select count(*) As num from icrregnforms where BatchNo='$m_sel_session' AND CfSnSrNo='$Session_SrNo' AND CfFcId='$sel_faculty' AND CfCoId='$m_sel_course' AND CfApprovStat='H' and CgId in (select CgId from Colleges where CfCgType='$CfCgType' And CfFcId='$sel_faculty')","num");
						$Admtd_student=get_val("select count(*) As num from icrregnforms where BatchNo='$m_sel_session' AND CfSnSrNo='$Session_SrNo' AND CfFcId='$sel_faculty' AND CfCoId='$m_sel_course' AND CfApprovStat='H' and CgId in (select CgId from Colleges where CfCgType='$CfCgType' And CfFcId='$sel_faculty')","num");
						
						$totl_boys=get_val("select count(*) As num from icrregnforms where BatchNo='$m_sel_session' AND CfSnSrNo='$Session_SrNo' AND CfFcId='$sel_faculty' AND CfCoId='$m_sel_course' AND CfApprovStat='H' AND Sex='M' and CgId in(select CgId from Colleges where CfCgType='$CfCgType' And CfFcId='$sel_faculty')","num");
						
						$totl_gls=get_val("select count(*) As num from icrregnforms where BatchNo='$m_sel_session' AND CfSnSrNo='$Session_SrNo' AND CfFcId='$sel_faculty' AND CfCoId='$m_sel_course' AND CfApprovStat='H' AND Sex='F' AND CgId in(select 	CgId from Colleges where CfCgType='$CfCgType' And CfFcId='$sel_faculty')","num");
						 ?>
						 <tr>
						 <th align="left"> <? echo $col_type;?></th>
						 <td> <? echo $tot_clgtype;?></td>
						 <td> <? echo $tot_intake=get_val("select sum(Intake) as Intake from cocolleges where SnNo='$m_sel_session' And CfCoId='$m_sel_course' and CfCgId='$CfCgId' ","Intake");?></td>
						 <td> <?echo  $Admtd_student;?></td>
						 <td><?echo $totl_boys;?></td>
						  <td><?echo $totl_gls;?></td>
						 </tr>
						 <?
					}?>
</table>
<br><br>
<table width="100%" class="tbl">
	<thead>
	<tr>
	<th align="left">Parameter</th>
	<th>Total Colleges</th>
	<th>Admitted Student</th>
	</tr>
	</thead>
	
	<tr>
	<th align="left">Other than Maharashtra Student(OMS)</th>
	<td><? echo $tot_oms=get_val("select count(*) as num from cocolleges where SnNo='$m_sel_session' And CfCoId='$m_sel_course' and CfCgId in (select CgId from icrregnforms where BatchNo='$m_sel_session' and CfCoId='$m_sel_course' and CfDomicile='OMS')","num"); ?></td>
	
	<td><?echo $Admtd_studentOms=get_val("select count(*) As num from icrregnforms where BatchNo='$m_sel_session' AND CfSnSrNo='$Session_SrNo' AND CfFcId='$sel_faculty' AND CfCoId='$m_sel_course' AND CfDomicile='OMS'","num"); ?></td>
	</tr>
	
	<tr>
	<th align="left">Non-Resident of Indian Student(NRI)</th>
	<td><? echo $tot_oms=get_val("select count(*) as num from cocolleges where SnNo='$m_sel_session' And CfCoId='$m_sel_course' and CfCgId in (select CgId from icrregnforms where BatchNo='$m_sel_session' and CfCoId='$m_sel_course' and Nation='O')","num");  ?></td>
	<td><?echo $Admtd_studentOms=get_val("select count(*) As num from icrregnforms where BatchNo='$m_sel_session' AND CfSnSrNo='$Session_SrNo' AND CfFcId='$sel_faculty' AND CfCoId='$m_sel_course' AND Nation='O'","num"); ?></td>
	</tr>
</table>
<br><br>
<table width="100%" class="tbl">
	<tr>
	<th align="left">Category</th>
	<th>Total</th>
	<th>Girls</th>
	<th>PWD Total</th>
	<th>PWD Girls</th>
	</tr>
	
	<?
		$sql2="select DISTINCT Caste from icrregnforms where BatchNo='$m_sel_session' and CfSnSrNo='$Session_SrNo' and CfFcId='$sel_faculty' and CfCoId='$m_sel_course'";
		$result2=fexecute($sql2);
		while ($rows=farray_fetch($result2)) 
		{
			extract($rows);
			echo $Caste;
		
			$categoty=get_val("select CatName from CtCatMaster where CatId='$Caste' and PCatId='0' and IsActive='1'","CatName");
			
			$tot_caste=get_val("select count(*) as num from icrregnforms where BatchNo='$m_sel_session' and CfFcId='$sel_faculty' and CfCoId='$m_sel_course' and Caste='$Caste'","num");
			
			$tot_girls=get_val("select count(Sex) as num from icrregnforms where BatchNo='$m_sel_session' and CfFcId='$sel_faculty' and CfCoId='$m_sel_course'and Sex='F' and Caste='$Caste'","num");
			
			$tot_pwd=get_val("select count(PhyHand) as num from icrregnforms where BatchNo='$m_sel_session' and CfFcId='$sel_faculty' and CfCoId='$m_sel_course' and PhyHand='y'","num");
			
			$tot_pwdgls=get_val("select count(*) as num from icrregnforms where BatchNo='$m_sel_session' and CfFcId='$sel_faculty' and CfCoId='$m_sel_course' and PhyHand='y' and Sex='F'","num");
		
		//echo "select count(*) as num from icrregnforms where BatchNo='$m_sel_session' and CfSnSrNo='$Session_SrNo' and CfFcId='$sel_faculty' and CfCoId='$m_sel_course' and PhyHand='y' and Sex='F'";
		?>
		
		<tr>
		<th align="left"><?echo $categoty;?></th>
		<td><?echo $tot_caste;?></td>
		<td><?echo $tot_girls;?></td>
		<td><?echo $tot_pwd;?></td>
		<td><?echo $tot_pwdgls;?></td>
		</tr>
		<?}?>
</table>
</body>
</html>
<?
 $html = ob_get_contents();
ob_end_clean(); 
$mpdf->WriteHTML($html);
$mpdf->SetDisplayMode('fullpage');
$mpdf->Output();  
exit; 
?>