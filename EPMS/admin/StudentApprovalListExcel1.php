<?php
require_once("../shared/shared_files.php");
header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=StudentApproveList".rand().".xls");  
header("Pragma: no-cache");  
header("Expires: 0");
$AcadSesName=GetSnName($sel_session);
$ExmName=GetExmName($ExmId);
$FacName=GetMasterName('Faculty',$sel_faculty);
$HeaderColspan=8;
?>
<table border='1'>
    <tr><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center;color:green;">Academic Session : <? echo $AcadSesName; ?></th></tr>
    <tr><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center;color:green;">Faculty : <? echo $FacName; ?></th></tr>
    <tr><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center;color:green;">Student Registration List</th></tr>
</table>
<br>
<br>
<?$ArrGender=array("M"=>"Male","F"=>"Female","T"=>"TransGender");
if(!empty($sel_faculty))
{
    $FacultyCondi=" and CfFcId='$sel_faculty' ";
}
$ArrCollege=array();
if(!empty($_SESSION['CgId']))
{
    $sel_college=$_SESSION['CgId'];
    $CgName=$_SESSION['CgName'];
    $ArrCollege[$sel_college]=$CgName;
}
else 
{
   $SqlCollege="SELECT distinct CgId,CgName FROM `cocolleges` as co join Colleges as c on co.CfCgId=c.CgId where SnNo='$sel_session' and CfCoId in (select CfCoId from Courses where EntryStat='1' $FacultyCondi)";
   $ResSqlCollege=fexecute($SqlCollege); unset($ArrCgId);
    while($GetCollege=farray_fetch($ResSqlCollege))
    {
        extract($GetCollege);
        $ArrCollege[$CgId]=$CgName;
        $ArrCgId[]=$CgId;
    }
}
if(empty($sel_college)){  $ImplodeCgId="'".implode("','",$ArrCgId)."'";  $ClgCondi=" and b.StuAcadCgId in ($ImplodeCgId) ";  }else{ $ClgCondi=" and StuAcadCgId='$sel_college' ";}
if(!empty($sel_course)){    $CourseCondi=" and CfCoId='$sel_course' ";  }
if(!empty($sel_branch)){    $BranchCondi=" and CfBrId='$sel_branch' ";  }
if(!empty($EmId)){    $EmIdCondi=" and EmId='$EmId' ";  }

$SqlCourseMaster="select CfCoId,CfFcId from Courses where EntryStat='1' $FacultyCondi $CourseCondi";
$ResCourseMaster=fexecute($SqlCourseMaster);
while($GetCourseMaster=farray_fetch($ResCourseMaster))
{
    extract($GetCourseMaster);
    $SqlBranchMaster="select CfBrId from branch where CfCoId='$CfCoId' and EntryStat='1' $BranchCondi";
    $ResBranchMaster=fexecute($SqlBranchMaster);
    while($GetBranchMaster=farray_fetch($ResBranchMaster))
    {
        extract($GetBranchMaster);
        $SqlExamMaster="select EmId from Exams where CfBrId='$CfBrId' and EntryStat='1' $EmIdCondi";
        $ResExamMaster=fexecute($SqlExamMaster);
        while($GetExamMaster=farray_fetch($ResExamMaster))
        {
            extract($GetExamMaster);
            $CoName=GetMasterName('Courses',$CfCoId);
            $BrName=get_val("select concat('Branch Name : ', branch_name ,' - Pattern Name : ', pattern_name) as BranchName from branch where CfBrId='$CfBrId' and EntryStat='1' limit 1","BranchName");
            $EmName=GetMasterName('Exams',$EmId);

            ?>
            <table border='1' width="100%">
                <tr>
                    <td style="text-align:Center;">Sr. No.</td>
                    <td>Candidate Name</td>
                    <td style="text-align:Center;">Gender</td>
                    <td style="text-align:Center;">Date of Birth</td>
                    <td>College</td>
                    <td>Course</td>
                    <td>Branch - Pattern</td>
                    <td>Exam</td>
                </tr>
            <?
            $ShowStudRecord=0;
           $SqlStudentList="select distinct(a.StuUniqId), a.StuId, a.StuAppNo, a.StuRgNo, a.StuFirstNameEng, a.StuMidNameEng, a.StuLastNameEng, a.StuFullNameEng, a.StuGender, a.StuBirthDate, a.EntryStat, a.RejectStat, a.StuWrkFlwMode , a.StuEnrollNo, b.StuAcadCgId from TabStuPersonal as a inner join TabStuAcademic as b on a.StuId=b.StuId and a.StuUniqId=b.StuUniqId and a.StuStat=b.StuStat and a.StuSnNo='$sel_session' and a.StuStat='1' and b.StuAcadFacId='$CfFcId' and b.StuAcadCoId='$CfCoId' and b.StuAcadBrId='$CfBrId' and b.StuAcadEmId='$EmId' $ClgCondi and a.StuStat='1' and b.StuStat='1' and a.StuRgNo=b.StuRgNo and a.EntryStat='A' order by b.StuAcadCgId";
            $ResStudentList=fexecute($SqlStudentList);
            $MyCustomCounter=0;
            while($GetStudentList=farray_fetch($ResStudentList))
            {
                extract($GetStudentList);
                $StudentName=$StuFirstNameEng." ".$StuMidNameEng." ".$StuLastNameEng;
                if(PARAM_CONFIG_MODE=='SSUHS'){
                    $StudentName=$StuFullNameEng;
                }
                $MyCustomCounter++;
                ?>
                <tr>
                    <td style="text-align:Center;"><? echo ++$SrNo;?></td>
                    <td><? echo $StudentName;?></td>
                    <td style="text-align:Center;"><? echo $ArrGender[$StuGender]; ?></td>
                    <td style="text-align:Center;"><? echo date("d-m-Y", strtotime($StuBirthDate) ); ?></td>
                    <td><? echo $ArrCollege[$StuAcadCgId]; ?></td>
                    <td><? echo $CoName; ?></td>
                    <td><? echo $BrName; ?></td>
                    <td><? echo $EmName; ?></td>
                </tr>
                <?
            }
            if($MyCustomCounter==0)
            {
                ?>
                <table border='1' width="100%">
                <tr><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center;color:red;">No Records Found For <?ECHO $CoName ." ( ".$BrName. "  Exam : ". $EmName." )";?> Combination...!</th></tr>
                </table> <?
            }?>
            </table>
            <br>
            <br>
            <?
        }
    }
}
?>