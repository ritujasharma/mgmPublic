<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=RollList.xls");  
header("Pragma: no-cache");  
header("Expires: 0");  
extract($_POST);

$SnName=GetSnName($sel_session);
$SnSrNo=GetSnSrNo($sel_session);
$ExmSrNo=GetExmSrNo($ExmId);
$Examination = GetExmName($ExmId);
$Faculty = GetMasterName('Faculty',$sel_faculty);
$Course = GetMasterName('Courses',$sel_course);
$Branch = GetMasterName('branch',$sel_branch);
$Exam = GetMasterName('Exams',$EmId);

?>
<html>
<head>
<style type="text/css">
table thead th {
	font-size:12px;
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
    <table border="1" width="100%">
        <tr>
            <td style="font-size:15px;" colspan="4"><b>Academic Year : </b><?php echo $SnName; ?></td>
            <td style="font-size:15px;" colspan="4"><b>Name of Examination : </b><?php echo $Examination; ?></td>
        </tr>
        <tr>
            <td style="font-size:15px;" colspan="4"><b>Faculty : </b><?php echo $Faculty; ?></td>
            <td style="font-size:15px;" colspan="4"><b>Course : </b><?php echo $Course; ?></td>
        </tr>
        <tr>
            <td style="font-size:15px;" colspan="4"><b>Branch : </b><?php echo $Branch; ?></td>
            <td style="font-size:15px;" colspan="4"><b>Exam : </b><?php echo $Exam; ?></td>
        </tr>
    </table>
    <table width="100%" border="1" >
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
                        <td align="center" style="mso-number-format:'\@';"><?echo $EfRgId;?></td>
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