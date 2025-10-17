<?

$JqueryInclude='1'; 
require_once("../shared/shared_files.php");
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');

header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=StudentRegForm.xls");  
header("Pragma: no-cache");  
header("Expires: 0");
$SnName=GetSnName($sel_session); 
$faculty_name=get_val("select FcDesc from Faculty where CfFacId='$sel_faculty' limit 1","FcDesc");
//CourseAddRptExcel.php
//To Fetch All Students...
unset($ArrAllStud);

if($_SESSION['CgId']!='')
{
    $sel_college=$_SESSION['CgId']; // For College Login...
}

$Condition="";
if($FacId!='')
{
    $Condition=$Condition." WHERE StuAcadFacId='$FacId'";
    if($sel_course!='')
    {
        $Condition=$Condition." AND StuAcadCoId='$sel_course'";
        if($sel_branch!='')
        {
            $Condition=$Condition." AND StuAcadBrId='$sel_branch'";
            if($sel_college!='')
            {
                $Condition=$Condition." AND StuAcadCgId='$sel_college'";
            }
        }
    }
}

//$SqlGetStudents="SELECT StuUniqId FROM TabStuPersonal WHERE StuStat='1' AND StuSnNo='$sel_session' AND StuUniqId IN (SELECT StuUniqId FROM `TabStuAcademic` $Condition)";
$SqlGetStudents="select distinct(a.StuUniqId), a.StuId, a.StuFirstNameEng, a.StuMidNameEng, a.StuLastNameEng, a.StuGender, a.StuBirthDate, a.EntryStat, a.RejectStat, a.StuWrkFlwMode from TabStuPersonal as a inner join TabStuAcademic as b on a.StuId=b.StuId and a.StuUniqId=b.StuUniqId and a.StuStat=b.StuStat and a.StuSnNo='$sel_session' and a.StuStat='1' and b.StuAcadFacId='$FacId' and b.StuAcadCoLvl='$sel_level' and b.StuAcadCoId='$sel_course' and b.StuAcadBrId='$sel_branch' and b.StuAcadEmId='$EmId' and b.StuAcadCgId='$sel_college' and a.StuStat='1' and b.StuStat='1'";
$ResGetStudents=fexecute($SqlGetStudents);
$Count=0;
while($Row=farray_fetch($ResGetStudents))
{
    $ArrAllStud[]=$Row['StuId'];
}
?>
<!DOCTYPE html>
<html>
<head>
	<style type="text/css">
    table thead tr {
        
    }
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
    <?php 
    
    if(PARAM_CONFIG_MODE=='SSUHS')
    {
        include 'TabStudRegFormBulkXml_NORTH.php';
    }
    else
    {?>
        <table border="1" style="border-collapse: collapse;">
            <thead>
                <tr>
                    <th style="text-align:center;">Student Id</th>
                    <th>Student Name</th>
                    <th>Student First Name</th>
                    <th>Student Last Name</th>
                    <th>Student Middle Name</th>
                    <th>Student Mothers Name</th>
                    <th>Gender</th>
                    <th>DOB</th>
                    <th>ReligionDescription</th>
                    <th>PRN NO</th>
                    <th>Category</th>
                    <th>Mobile No.</th>
                    <th>Physiacal Disabilty</th>
                    <th>City</th>
                    <th>District</th>
                    <th>Tahsil</th>
                    <th>State</th>
                    <th>College Name</th>
                    <th>College Code</th>
                    <th>Course Name</th>
                    <th>Course Code</th>
                    <th>Course Level</th>
                </tr>
            </thead>
            <tbody>
            <?
                foreach($ArrAllStud as $Index => $StuId)
                {
                    $sqlStuPersonal="select * from TabStuPersonal where StuId='$StuId' and StuStat='1'";
                    $RessqlStuPersonal=fexecute($sqlStuPersonal);
                
                    while($GetData=farray_fetch($RessqlStuPersonal))
                    {
                        extract($GetData);
                        $CandidateFullName= $StudentName=$StuFirstNameEng." ".$StuMidNameEng." ".$StuLastNameEng;
                        $date=date("d-m-Y", strtotime($StuBirthDate));
                        $StuReligion=get_val("select ReligionName from  ReligionMaster where ReligionId='$StuReligion' limit 1","ReligionName");
                        if($StuGender=="M"){ $StuGenderVal="Male"; }
                        elseif($StuGender=="F"){ $StuGenderVal="Female"; }

                        $SqlTabStuAddress="select * from TabStuAddress where StuUniqId='$StuUniqId' limit 1";
                        $ResSqlTabStuAddress=fexecute($SqlTabStuAddress);
                        $RowSqlTabStuAddress=farray_fetch($ResSqlTabStuAddress);
                        extract($RowSqlTabStuAddress);
                        $StuCaste=get_val("select CatCode from CtCatMaster where CatId=(select StuConstiCate from TabStuReservation where StuUniqId='$StuUniqId' limit 1) limit 1","CatCode");
                
                        $StuPhyHand=get_val("select PhyHandName from PhyHandMaster where PhyHandId=(select StuPhyHand from TabStuReservation where StuUniqId='$StuUniqId' limit 1) limit 1","PhyHandName");
                        if($StuPhyHand==''){$StuPhyHand="NA";}

                        $StuDistrictC=get_val("select DsName from  Districts where CfDsId='$StuDistrictC' limit 1","DsName");
                        $StuTehsilC=get_val("select TnName from  Towns where CfTnId='$StuTehsilC' limit 1","TnName");
                        $StuStateC=get_val("select StateName from  CtState where StateId='$StuStateC' limit 1","StateName");

                        $sqlAcademic="select * from TabStuAcademic where StuUniqId='$StuUniqId' and StuStat='1' limit 1";
                        $ResAcademic=fexecute($sqlAcademic);
                        $GetAcademic=farray_fetch($ResAcademic);
                        extract($GetAcademic);
                        $CgName=GetMasterName("Colleges",$StuAcadCgId);
                        $CgCode=get_val("select CgCode from Colleges where CgId='$StuAcadCgId' limit 1","CgCode");
                        $CoName=GetMasterName("Courses",$StuAcadCoId);
                        $Colvl=GetMasterName("CtCourseLevel",$StuAcadCoLvl);
                        $CoCode=get_val("SELECT  CoCode FROM `Courses` where CfCoId='$StuAcadCoId' limit 1","CoCode");
                        ?>
                        <tr>
                            <td><?echo ++$Count;?></td>
                            <td><?echo $CandidateFullName;?></td>
                            <td><?echo $StuFirstNameEng;?></td>
                            <td><?echo $StuLastNameEng;?></td>
                            <td><?echo $StuMidNameEng;?></td>
                            <td><?echo $StuMothNameEng;?></td>
                            <td><?echo $StuGenderVal;?></td>
                            <td><?echo $date;?></td>
                            <td><?echo $StuReligion;?></td>
                            <td ><?echo $StuRgNo;?></td>
                            <td><?echo $StuCaste;?></td>
                            <td><?echo $StuMobNo;?></td>
                            <td><?echo $StuPhyHand;?></td>
                            <td><?echo $StuCityC;?></td>
                            <td><?echo $StuDistrictC;?></td>
                            <td><?echo $StuTehsilC;?></td>
                            <td><?echo $StuStateC;?></td>
                            <td><?echo $CgName;?></td>
                            <td><?echo $CgCode;?></td>
                            <td><?echo $CoName;?></td>
                            <td><?echo $CoCode;?></td>
                            <td><?echo $Colvl;?></td>
                        </tr>
                        <?
                    }
                
                }
            ?>
            </tbody>
        </table>
        <?php
    }
    ?>

</body>
</html>