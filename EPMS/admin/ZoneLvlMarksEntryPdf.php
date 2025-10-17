<?
session_start();
ob_start();
require_once("../shared/shared_files.php");
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','',15,15,65,10,10,10);
$mpdf->SetDisplayMode('fullpage');

$login_id=$_SESSION['login_id'];
$ZoneId=$_SESSION['ZoneId'];
$SnNo =base64_decode($_REQUEST['Acadyear']);
$EndOfSeq=base64_decode($_REQUEST['EndOfSeq']);
$ExmId=base64_decode($_REQUEST['ExmId']);
$CenterId=base64_decode($_REQUEST['Center']);
$SubId=base64_decode($_REQUEST['sub']);
$MediumId=base64_decode($_REQUEST['medium']);
$ChildEsId=GetChildEsId($EndOfSeq);
$ExpChildEsId = array_filter(explode('|', $ChildEsId));
$Total = count($ExpChildEsId);
foreach ($ExpChildEsId as $key => $value)
{
	$GetName = get_val("SELECT EsName from ExamSub where EsId='$value' limit 1","EsName");
	if ($Total == $key) {$Pipe = '';}
	else{$Pipe = '|';}
	$SubjectName .= $GetName.$Pipe;
}

$SqlFetchAllData="SELECT * FROM zone_center_subject_assign WHERE sn_no='$SnNo' AND exm_id='$ExmId' AND zone_id='$ZoneId' AND center_id='$CenterId' AND es_id='$SubId' AND es_medium_id='$MediumId' AND is_active='1' limit 1";
$ResFetchAllData=fexecute($SqlFetchAllData);
$GetFetchAllData=farray_fetch($ResFetchAllData);
extract($GetFetchAllData);

$BranchId=GetMasterId('branch',$em_id);
$CourseId=GetMasterId('Courses',$BranchId);
$FacultyId=GetMasterId('Faculty',$CourseId);

$SnName = GetSnName($sn_no);
$Examination = GetExmName($exm_id);
$Faculty = GetMasterName('Faculty',$FacultyId);
$Course = GetMasterName('Courses',$CourseId);
$Branch = GetMasterName('branch',$BranchId);
$Exam = GetMasterName('Exams',$em_id);
$Subjext = GetMasterName('ExamSub',$es_id);
$AnsMedium = GetMasterName('LanguageMaster',$es_medium_id);
$CenterName = GetMasterName('Colleges',$center_id);

$header='
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
            <td align="center" colspan="2"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3></td>
        </tr>
        <tr>
            <td style="padding-top:10px;padding-bottom:10px;"><b>Academic Year :</b> '.$SnName.'</td>
            <td style="padding-top:10px;padding-bottom:10px;"><b>Examination :</b> '.$Examination.'</td>
            <td style="padding-top:10px;padding-bottom:10px;"><b>Faculty :</b> '.$Faculty.'</td>
        </tr>
        <tr>
            <td style="padding-top:10px;padding-bottom:10px;"><b>Program :</b> '.$Course.'</td>
            <td style="padding-top:10px;padding-bottom:10px;"><b>Branch - Pattern :</b> '.$Branch.'</td>
            <td style="padding-top:10px;padding-bottom:10px;"><b>Exam :</b> '.$Exam.'</td>
        </tr>
        <tr>
            <td style="padding-top:10px;padding-bottom:10px;"><b>Subject Name: </b>'.$SubjectName.'</td>
            <td style="padding-top:10px;padding-bottom:10px;"><b>Answering Medium: </b>'.$AnsMedium.'</td>
            <td style="padding-top:10px;padding-bottom:10px;"><b>Center Name:</b> '.$CenterName.'</td>
        </tr>
    </tbody>
</table>
';
$mpdf->SetHTMLHeader($header);

$footer='
<table width="100%" style="border:0px !important;">
    <tr>
        <td style="font-size:12px; border:0px !important; text-align:left;">&nbsp;&nbsp;Page {PAGENO} of {nb}</td>
	    <td style="font-size:12px; border:0px !important; text-align:right;"><b>Print Date :</b> '.$TimeStamp.'</td>
    </tr>
</table>
';
$mpdf->SetHTMLFooter($footer);
?>
<html>
<head>
<style type="text/css">
    table thead th {
        font-size:12px;
        padding:5px !important;
        padding-left:05px !important;
    }
    table tbody td {
        font-size:10px;
        padding:3px !important;
        padding-left:05px !important;
    }
    .text-center{
    	text-align: center;
    }
</style>
</head>
<body>
    <table border="1" width="100%" style="border-collapse: collapse;">
       <thead repeat_header="1">
            <tr>
                <?php 
                	$ArrHeading = ['Sr No.','Rg No.','Roll No.','Total Marks','Passing Marks','Marks Obtained'];
                	foreach ($ArrHeading as $key => $value) {
                		echo "<th>$value</th>";
                	}
                	$Colspan = count($ArrHeading);
                ?>
            </tr>
        </thead>
      	<tbody>
      		<?php  
      		$ClgOtherCode = get_val("SELECT CfCgOtherCode from Colleges where CgId='$CenterId' AND EntryStat='1'","CfCgOtherCode");
	        // $ChildEsId=GetChildEsId($EndOfSeq);

      		$SchoolId = "SELECT CgId from Colleges where CfBhiseCode='$ClgOtherCode' AND EntryStat='1'";
      		$ResSchoolId=fexecute($SchoolId);
	        while($GetSchoolId=farray_fetch($ResSchoolId))
	        {
	        	extract($GetSchoolId);
      			$SqlAllMarks = "SELECT RgNo,EfId,MaxMarks,PassMarks,ObtMarks FROM CtStuMarksMaster WHERE CgId='$CgId' AND ChildEsId LIKE '%$ChildEsId%' AND SnNo='$SnNo' AND ExmId='$ExmId' AND EsId='$SubId'";
	      		$ResAllMarks=fexecute($SqlAllMarks);
	      		$Count=1;
		        while($GetAllMarks=farray_fetch($ResAllMarks))
		        {
	      			extract($GetAllMarks);
	      			if($ObtMarks=="-11.11")
					{
						$Marks="AB";
	                }
					elseif($ObtMarks=="-12")
	                {
	                    $Marks="NA";
	                }
					elseif($ObtMarks=="-13")
	                {
	                    $Marks="UF";
	                }
	                else
	                {
	                	$Marks=$ObtMarks;
	                }

	                if(SHOW_MARKS_MODE=='INTEGER' and $Marks!='AB' and $Marks!='NA' and $Marks!='UF')
	                {
	                    $Marks=intval($Marks);
	                }
	      			?>
	      			<tr>
	      				<td class="text-center"><?php echo $Count++;?></td>
	      				<td class="text-center"><?php echo $RgNo;?></td>
	      				<td class="text-center"><?php echo $EfRollNo = get_val("SELECT EfRollNo from ExamForms where EfId='$EfId'","EfRollNo");?></td>
	      				<td class="text-center"><?php echo $MaxMarks;?></td>
	      				<td class="text-center"><?php echo $PassMarks;?></td>
	      				<td class="text-center"><?php echo $Marks;?></td>
	      			</tr>
	      			<?php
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
$mpdf->WriteHTML(utf8_encode($html));
$mpdf->Output();
?>