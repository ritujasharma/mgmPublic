<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
$sturoleid=$_SESSION['sturoleid'];
$StuUniqId=$uniq_id=$_SESSION['uniq_id'];
$RgNo=$_SESSION['RgNo'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4-L','','',15,15,60,10,10,5);
$mpdf->SetDisplayMode('fullpage');
$SnName=GetSnName($sel_session);
$SnSrNo=GetSnSrNo($sel_session);
$ExmSrNo=GetExmSrNo($ExmId);
$Examination = GetExmName($ExmId);
$Faculty = GetMasterName('Faculty',$sel_faculty);
$Course = GetMasterName('Courses',$sel_course);
$Branch = GetMasterName('branch',$sel_branch);
$Exam = GetMasterName('Exams',$EmId);

if(NAAC_CAPTION=='True')
{
   $NaacDesc= NaacCaption($sel_session); 
}
$header='
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
            <td align="center"><h2>'.UNIVERSITY_NAME_HALLTICKET.'</h2><h5>'.$NaacDesc.'</h5><br><h3>Consolidated student List</h3></td>
        </tr>
    </tbody>
</table>
<table border="1" width="100%" style="border-collapse: collapse;">
<tr>
    <td style="font-size:15px;"><b>Academic Year : </b>'.$SnName.'</td>
    <td style="font-size:15px;"><b>Name of Examination : </b>'.$Examination.'</td>
</tr>
<tr>
    <td style="font-size:15px;"><b>Faculty : </b>'.$Faculty.'</td>
    <td style="font-size:15px;"><b>Course : </b>'.$Course.'</td>
</tr>
<tr>
    <td style="font-size:15px;"><b>Branch : </b>'.$Branch.'</td>
    <td style="font-size:15px;"><b>Exam : </b>'.$Exam.'</td>
</tr>
</table>
';
$mpdf->SetHTMLHeader($header);

$footer = '<table width="100%" style="border:0px !important;margin-top:15%;">
<tr>
	<td  align="left" style="font-size:11px !important; border:0px !important;">Print Date:'.$TimeStamp.'</td>
	<td  align="center" style="font-size:11px !important; border:0px !important;">'.COPYRIGHT.'</td>
	<td  style="font-size:11px !important; border:0px !important;">Page {PAGENO} of {nb}</td>
</tr>
</table>';
$mpdf->SetHTMLFooter($footer);

?>
<html>
<head>
<style type="text/css">
table thead tr {
	
}
table thead th {
	font-size:14px;
	padding:3px !important;
	padding-left:05px !important;
}
table tbody td {
	font-size:12px;
	padding:2px !important;
	padding-left:05px !important;
}
</style>
</head>
<body>
    <table width="100%" style="margin-top:10px; margin-bottom:10px;border-collapse: collapse;" border="1" >
        <thead>
			<tr>
                <th align="center">Sr. No.</th>
                <th align="center">Seat Number</th>
                <th align="center">PRN</th>
                <th align="left">Name of Students</th>
                <th align="left">Mother Name</th>
                <th align="center">Category</th>
                <th align="center">Gender</th>
                <th align="left">College Name</th>
	        </tr>
        </thead>
        <tbody><?
        // AND ef.CfFcId='$sel_faculty' AND CfCoId='$sel_course'
            $SqlStud="SELECT c.CgCode,c.CgName, ef.EfRgId, ef.EfRollNo FROM ExamForms AS ef JOIN Colleges AS c ON ef.EfCgId=c.CgId WHERE ef.SnNo='$sel_session' AND ef.SnSrNo='$SnSrNo' AND ef.ExmId='$ExmId' AND ef.ExmSrNo='$ExmSrNo' AND ef.EfStrId='$sel_branch' AND ef.EfEmId='$EmId' ORDER BY CgName ASC, EfRgId";
            $ResStud=fexecute($SqlStud);
            $Count=0;
            if(mysqli_num_rows($ResStud)==0)
            {
                echo "</table><span style='color:red;'>No Record Found...!</span><br>";
            }
            else
            {
                while($GetRes=farray_fetch($ResStud))
                {
                    extract($GetRes);
                    $FullName= get_val("SELECT CONCAT(Name,' ', Father, ' ', CfLastName) AS Name FROM icrregnforms WHERE RgNo='$EfRgId'","Name");
                    $MotherName = get_val("SELECT Mother FROM icrregnforms WHERE RgNo='$EfRgId'","Mother");
                    // $GetSeatNo=get_val("SELECT RollNo FROM CtAssignBlock WHERE SnNo='$sel_session' AND ExmId='$ExmId' AND FcId='$sel_faculty' AND CoId='$sel_course' AND BrId='$sel_branch' AND EmId='$EmId' AND RgNo='$RgNo' limit 1","RollNo");
                    $GetCaste = get_val("SELECT Caste FROM icrregnforms WHERE RgNo='$EfRgId'","Caste");
                    $CasteName = get_val("SELECT CatCode FROM CtCatMaster WHERE CatId='$GetCaste' limit 1","CatCode");
                    $Sex = get_val("SELECT Sex FROM icrregnforms WHERE RgNo='$EfRgId'","Sex");
                    if($Sex=='F'){ $Sex="Female"; }else{ $Sex="Male"; }?>                 
                    <tr>
                        <td align="center"><?echo ++$Count;?></td>
                        <td align="center"><?echo $EfRollNo;?></td>
                        <td align="center"><?echo $EfRgId;?></td>
                        <td><?echo $FullName;?></td>
                        <td><?echo $MotherName;?></td>
                        <td align="center"><?echo $CasteName;?></td>
                        <td align="center"><?echo $Sex;?></td>
                        <td><?echo $CgCode.' - '.$CgName;?></td>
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
$html = ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output(); 
exit;
?>