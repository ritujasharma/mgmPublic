<?
$SqlExmDef="select SnNo, ExmSeason from CtDefExam where ExmId='$ExmId' limit 1";
$ResExmDef=fexecute($SqlExmDef);
while($GetExmDef=farray_fetch($ResExmDef))
{
    extract($GetExmDef);
    $GetWinSum=get_val("select CdSpFlag from Codes where CdType='SN' and CdCode='$ExmSeason' limit 1","CdSpFlag");
    $SnYear=GetSnName($SnNo);
    $CfAdmiDate=substr($SnYear,2,2);
    $BNoPrefix=$GetWinSum.$CfAdmiDate;
}

$SqlGetAllFaculty="select CfFacId from Faculty where CfFacId='$sel_faculty' and EntryStat='1'";
$ResGetAllFaculty=fexecute($SqlGetAllFaculty);
while($GetAllFaculty=farray_fetch($ResGetAllFaculty))
{
    extract($GetAllFaculty);
    $SqlCourse="select CfCoId from Courses where CfFcId='$CfFacId' and EntryStat='1'";
    $ResCourse=fexecute($SqlCourse);
    while($GetCourse=farray_fetch($ResCourse))
    {
        extract($GetCourse);
        $SqlBranch="select CfBrId from branch where CfCoId='$CfCoId' and EntryStat='1'";
        $ResBranch=fexecute($SqlBranch);
        while($GetBranch=farray_fetch($ResBranch))
        {
            extract($GetBranch);
            $SqlExams="select EmId from Exams where CfBrId='$CfBrId' and EntryStat='1'";
            $ResExams=fexecute($SqlExams);
            while($GetExmas=farray_fetch($ResExams))
            {
                extract($GetExmas);
                $SqlStudents="select EfId, EfCgId, EfAprEsId, EfRgId, EfCgId, EfCent, EfRollNo, ExamValue from ExamForms where ExmId='$ExmId' and EfEmId='$EmId' and EfRollNo!='' and EfPayStat='E' and EfAnsStat='0' order by EfCent, EfCgId asc";
                $ResStudents=fexecute($SqlStudents);
                while($GetStudents=farray_fetch($ResStudents))
                {
                    extract($GetStudents);
                    GenerateAnsData("Student", $sel_session, $ExmId, $FcId, $CourseId, $BranchId, $EmId, $EfCgId, $EfCent, $EfRgId, $EfId, $EfRollNo, $EfAprEsId, $ExamValue, $login_id, $CurrentTime, $BNoPrefix);
                }
            }
        }
    }
}

?><script>$("#sel_faculty").val("");</script><?
new_alert('fa fa-check', 'SUCCESS', 'Answersheet Data Generated Successfully...!', 'Green', 'close');
?>