<?
require_once("../MPDF/mpdf.php");
$mpdf=new mPDF('win-1252','A4','','',8,8,30,60,5,5);
$mpdf->SetDisplayMode('fullpage');
//$mpdf->setFooter("|Page {PAGENO} of {nb}|Print Date: $date");
ob_start();
require_once("../shared/config.php");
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
require_once("../shared/CustomFunctions.php");
require_once("form_post.php");
/*$sel_center=$_REQUEST['sel_center'];*/
$ExmId=$_REQUEST['ExmId'];
$m_sel_session=$_REQUEST['sel_session'];
$sel_faculty=$_REQUEST['FcId'];
$m_sel_course=$_REQUEST['CoId'];
$sel_branch=$_REQUEST['BrId'];
$EmId=$_REQUEST['EmId'];
$center_name=get_val("select CgName from ".TABLE_COLLEGE." where CgId='$sel_center'","CgName");
$Exam_name=get_val("select ExmFullName from CtDefExam where ExmId='$ExmId' and ExmStat='1'","ExmFullName");
$Exam_name1=get_val("select EmName from Exams where EmId='$EmId' limit 1","EmName");

$header = '<table style="width: 100%;">
		<tr>
			<td width="10%">
				<img src="../shared/images/logo.png" height="75" width="100" class="img img-responsive">
			</td>
			<td align="left" colspan="0" width="90%">
				<div style="padding-bottom:05px !important;font-size:21px;font-family: mangal;">महाराष्ट्र आरोग्य विज्ञान विद्यापीठ, नाशिक</div>
				<div style="padding-bottom:05px !important;font-size:18x;">MAHARASHTRA UNIVERSITY OF HEALTH SCIENCES, NASHIK</div>
				<div style="padding-bottom:05px !important;font-size:13px;font-family: mangal;">दिंडोरी रोड,म्हसरूळ, नाशिक ४२२००४</div>
				<div style="padding-top:05px !important;font-size:12px; align:left">Dindori Road, Mhasrul, Nashik - 422004 &nbsp;&nbsp;&nbsp;Tel: 0253-2539118/212/214/,6659118/212/214</div>
				<div style="padding-top:05px !important;font-size:12px;" align="right">Email : preexam@muhs.ac.in&nbsp;&nbsp;&nbsp; Website:www.muhs.ac.in</div>
			</td>
		</tr>
	</table>';
		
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
	<h4>THEORY TIME TABLE OF <? echo strtoupper($Exam_name); ?> </h4>
<table style="width:100%">
 <tr>
    <th align="center">Day </th>
	<th align="center">Date</th>
    <th>Time</th> 
    <th>Course</th>
    <?if($EmId==''){ ?>
    <th>Exam</th>
	<? }?>
    <th>Subject</th>
    <th>SubJect Code</th>
    <th>Remark</th>
</tr>
<tr>
	<td colspan="6"><b><? echo $Exam_name1; ?></b></td>
</tr>
<?	
if ($m_sel_session!="" and $ExmId!="" and !$sel_faculty and !$m_sel_course and !$sel_branch and !$EmId) 
{
	$query="select * from ". TABLE_TIME_TABLE ." where SnNo='$m_sel_session' and ExmId='$ExmId' and Verified ='FS' and delete_stat!='delete' order by CoId,EmId,Sr_No";
	$m_sel_course="";
}
else
{
	$query="select * from ". TABLE_TIME_TABLE ." where SnNo='$m_sel_session' and ExmId='$ExmId' and FcId='$sel_faculty' and CoId='$m_sel_course' and BrId='$sel_branch' and EmId='$EmId' and Verified ='FS' and delete_stat!='delete' order by Sr_No";
}					
	$result = fexecute($query);
	$m_count=0; 
	while($rows=farray_fetch($result))
	{   
        $auto_id=$rows['id'];
		$date_sr_no=$rows['Date_sr_no'];
		$Remark=$rows['Remark'];
	    $date_value=get_val("select date_of_exam from ". TABLE_DATE_MASTER ." where sr_no='$date_sr_no' and SnNo='$m_sel_session' and ExmId='$ExmId'","date_of_exam"); 
	    if($date_value=='')
		{
			$day='';
		}
		else
		{
         $day=date('l', strtotime($date_value));
		}
		$newDate = date("d-m-Y", strtotime($date_value));
		$Time_sr_no=$rows['Time_sr_no'];
		
		$Stime=get_val("select Stime from ". TABLE_TIME_MASTER ." where SrNo='$Time_sr_no' and SnNo='$m_sel_session' and ExmId='$ExmId'","Stime"); 
		$Etime=get_val("select Etime from ". TABLE_TIME_MASTER ." where SrNo='$Time_sr_no' and SnNo='$m_sel_session' and ExmId='$ExmId'","Etime"); 
		$EsId=$rows['EsId'];		
		$sub_name=get_val("select EsName from ". TABLE_EXAMSUB ." where EsId='$EsId'","EsName");
	    $paper_id=$rows['Paper'];
		$paper_name=get_val("select EsName from ". TABLE_EXAMSUB ." where EsId='$paper_id'","EsName");
		$paper_code=get_val("select EsThPr from ". TABLE_EXAMSUB ." where EsId='$paper_id'","EsThPr");
		if ($paper_name=='Not Applicable' or $paper_name=='NA' or $paper_name=='') 
		{
			$paper_name="";
		}else{$paper_name='-'.$paper_name;}
		if ($paper_code=='Not Applicable' or $paper_code=='NA' or $paper_code=='') 
		{
			$paper_code="";
		}else{$paper_code='-'.$paper_code;}
		if ($m_sel_course!='') 
		{
			$course=get_val("select CoName from Courses where CfCoId='$m_sel_course' limit 1","CoName");
		}
		else
		{
			$CoId=$rows['CoId'];
			$course=get_val("select CoName from Courses where CfCoId='$CoId' limit 1","CoName");
		}
		$sub_code=get_val("select EsCode from ". TABLE_EXAMSUB ." where EsId='$EsId'","EsCode");
		$EmId1=$rows['EmId'];
		if ($EmId=='') 
		{
			$EmName=GetEmName($EmId1);
		}
		
							
?>

<tr>
	<td ><?php echo $day; ?></td>					
	<td><?php echo $newDate; ?></td>					
	<td><?php echo $Stime.' to '.$Etime; ?></td>
	<td><?echo $course?></td>
	<?if ($EmId=='') {?>
	<td><? echo $EmName; ?></td>
	<? } ?>
	<td ><?php echo $sub_name.$paper_name; ?></td>
	<td><?php echo $sub_code.$paper_code; ?></td>
	<td><?php echo $Remark; ?></td>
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

