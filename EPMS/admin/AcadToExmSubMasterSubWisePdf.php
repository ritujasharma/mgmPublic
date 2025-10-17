<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
$date=date("d-m-y h:i:s A");
extract($_POST);



$ExmSubId=$_REQUEST['EsId'];

$sqlCtDeptMaster="SELECT distinct DeptId,DeptName FROM `CtDeptMaster` where DeptId in (SELECT DeptId FROM `CtAcadSub`)";
$ResCtDeptMaster=fexecute($sqlCtDeptMaster);
unset($ArrDeptId); unset($ArrDeptName);
while($CtDeptMaster=farray_fetch($ResCtDeptMaster))
{
    $ArrDeptId[]=$CtDeptMaster['DeptId'];
    $ArrDeptName[]=$CtDeptMaster['DeptName'];
}

$sqlCtCourses="SELECT distinct CfCoId,CoName FROM `Courses` where CfCoId in (SELECT CfCoId FROM `CtAcadSub`)";
$ResCourses=fexecute($sqlCtCourses);
unset($ArrCoId); unset($ArrCoName);
while($Courses=farray_fetch($ResCourses))
{
    $ArrCoId[]=$Courses['CfCoId'];
    $ArrCoName[]=$Courses['CoName'];
}

$sqlFaculty="SELECT CfFacId,FcDesc FROM `Faculty`";
$ResFaculty=fexecute($sqlFaculty);
unset($ArrFacId); unset($ArrFacName);
while($Faculty=farray_fetch($ResFaculty))
{
    $ArrFacId[]=$Faculty['CfFacId'];
    $ArrFacName[]=$Faculty['FcDesc'];
}




$SqlExamSub="SELECT EsEmId,EsStrId,EsName,EsType,EsPSubCode FROM `ExamSub` where EsId='$ExmSubId' limit 1";
$ResSqlExamSub=fexecute($SqlExamSub);
$ExamSub=farray_fetch($ResSqlExamSub);
extract($ExamSub);
if($EsType=='P')
{
    $PEsName=get_val("select EsName  from ExamSub where EsPSubCode='$EsPSubCode' limit 1","EsName");
}


$SqlExams="SELECT EmName,CfCoId FROM `Exams` where EmId='$EsEmId' limit 1 ";
$ResSqlExams=fexecute($SqlExams);
$Exams=farray_fetch($ResSqlExams);
extract($Exams);

$SqlCourses="select CoName,CfFcId from Courses where CfCoId='$CfCoId' limit 1";
$ResSqlCourses=fexecute($SqlCourses);
$Courses=farray_fetch($ResSqlCourses);
extract($Courses);

$faculty_name=get_val("select FcDesc from Faculty where CfFacId='$CfFcId' limit 1","FcDesc");
$branch_name=get_val("SELECT branch_name FROM `branch` where CfBrId='$EsStrId' limit 1","branch_name");




include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4-L','','',15,1,65,15,5,6);
$mpdf->SetDisplayMode('fullpage');
$br_name=get_val("select branch_name from branch where CfBrId='$sel_branch' limit 1", "branch_name");
$footer = '<table width="100%" style="border:0px !important;margin-top:15%;"><tr><td width="33.33%" align="left" style="font-size:11px !important; border:0px !important;">Print Date:'.$date.'</td><td width="33.33%"  style="font-size:11px !important; border:0px !important;">Page {PAGENO} of {nb}</td><td width="33.33%" style="font-size:11px !important; border:0px !important;"></td></tr></table>';
$header=file_get_contents("../shared/pdf_header.php");

$header=$header.'<table width="100%"  style="border:1px !important;" cellpadding=3 cellspacing=3>
        <tr>
            <td style="text-align:center;font-weight:bold;font-size:14px !important;" colspan="2"> Exam Subject Details List </td>
        </tr>
        <tr>
            <td style=" border:1px !important;font-weight:bold">Faculty: '.$faculty_name.'</td>
            <td style=" border:1px !important;font-weight:bold" > Course: '.$CoName.'</td>
        </tr>
        <tr>
            <td style=" border:1px !important;font-weight:bold;" > Exam: '.$EmName.'</td>
            <td style=" border:1px !important;font-weight:bold;" > Branch: '.$branch_name.'</td>
        </tr>
        <tr>
            <td style=" border:1px !important;font-weight:bold;" colspan="2"> Exam Subject: '.$PEsName.' '. $EsName. '</td>
        </tr>
       
    </table>  ';

$mpdf->SetHTMLHeader($header);
$mpdf->SetHTMLFooter($footer);
?>
<html>
    <head>
    </head>
    <body>
        <table  border="1" width="100%" style="border-collapse: collapse;">
            <thead>
            <tr>
                <td align="center"><b>Sr No.</b></td>
                <td><b>Academic Subject :</b></td>
                <td><b>Department</b></td>
                <td><b>Faculty</b></td>
                <td><b>Course</b></td>
            </tr>
            </thead>
        <?
        $sqlAcadExmSubAsgn="SELECT AcdSubId FROM `AcadExmSubAsgn` where ExmSubId='$ExmSubId' and AcadSubStat='1'";
        $ResAcadExmSubAsgn=fexecute($sqlAcadExmSubAsgn);
        $Counter='1';
        while($AcadExmSubAsgn=farray_fetch($ResAcadExmSubAsgn))
        {
            $AcdSubId=$AcadExmSubAsgn['AcdSubId'];
            $PEsName=get_val("select EsName  from ExamSub where EsPSubCode='$EsPSubCode' limit 1","EsName");
            //$SqlCtAcadSub="select Id,EsName from CtAcadSub where CfFacId='3' and CfCoId='253' and DeptId='1'";
            $SqlCtAcadSub="select CfFacId,EsName,CfCoId,DeptId from CtAcadSub where Id='$AcdSubId' limit 1";
            $ResCtAcadSub=fexecute($SqlCtAcadSub);
            $CtAcadSub=farray_fetch($ResCtAcadSub);
            extract($CtAcadSub);

            ?>
            <tr>
                <td align="center"><?echo $Counter++;?></td>
                <td><? echo $EsName?></td><? 
                if(in_array($DeptId, $ArrDeptId))
                {
                    $key= array_search($DeptId,$ArrDeptId);?>
                    <td><? echo $ArrDeptName[$key];?></td><?
                }
                if(in_array($CfFacId, $ArrFacId))
                {
                    $Fackey= array_search($CfFacId,$ArrFacId);?>
                    <td><? echo $ArrFacName[$Fackey];?></td><?
                }
                if(in_array($CfCoId, $ArrCoId))
                {
                    $Cokey= array_search($CfCoId,$ArrCoId);?>
                    <td><? echo $ArrCoName[$Cokey];?></td><?
                }

                ?>
            </tr>
            <?

        }
        ?>
        
            <tbody>
            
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