<?
$JqueryInclude='1'; 
require_once("../shared/shared_files.php");
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');

header("Content-type: application/octet-stream");  
if($_GET['status'] == 'En'){
header("Content-Disposition: attachment; filename=StudentRegFormEn.xls");
}else if($_GET['status'] == 'Adm'){
header("Content-Disposition: attachment; filename=StudentRegFormAdm.xls");
}else if($_GET['status'] == 'Ex'){
header("Content-Disposition: attachment; filename=StudentRegFormEx.xls");
}
header("Pragma: no-cache");  
header("Expires: 0");
$SnName=GetSnName($sel_session); 
$faculty_name=get_val("select FcDesc from Faculty where CfFacId='$sel_faculty'","FcDesc");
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

//enrollment count student details (title array)
if($_GET['status'] == 'En'){
  $SqlGetStudents="select distinct(a.StuUniqId), a.StuId, a.StuFirstNameEng, a.StuMidNameEng, a.StuLastNameEng, a.StuGender, a.StuBirthDate, a.EntryStat, a.RejectStat, a.StuWrkFlwMode from TabStuPersonal as a inner join TabStuAcademic as b on a.StuId=b.StuId and a.StuUniqId=b.StuUniqId and a.StuStat=b.StuStat and a.StuSnNo='$sel_session' and a.StuStat='1' and b.StuAcadFacId='$FacId' and b.StuAcadCoLvl='$sel_level' and b.StuAcadCoId='$sel_course' and b.StuAcadBrId='$sel_branch' and b.StuAcadEmId='$EmId' and b.StuAcadCgId='$sel_college' and a.StuStat='1' and b.StuStat='1' ";
  $TitleArray= ['Student Id', 'Student Name', 'Student First Name', 'Student Last Name', 'Student Middle Name', 'Student Mothers Name', 'Gender', 'DOB', 'ReligionDescription', 'PRN NO', 'Category', 'Mobile No.', 'Physiacal Disabilty', 'City', 'District', 'Tahsil', 'State', 'College Name', 'College Code', 'Course Name', 'Course Code', 'Course Level'];

}
//admission count student details (title array)
else if($_GET['status'] == 'Adm'){
  $SqlGetStudents="select distinct(a.StuUniqId), a.StuId, a.StuFirstNameEng, a.StuMidNameEng, a.StuLastNameEng, a.StuGender, a.StuBirthDate, a.EntryStat, a.RejectStat, a.StuWrkFlwMode from TabStuPersonal as a inner join TabStuAcademic as b on  a.StuId=b.StuId and a.StuUniqId=b.StuUniqId and a.StuStat=b.StuStat and a.StuSnNo='$sel_session' and a.StuStat='1' and b.StuAcadFacId='$FacId' and b.StuAcadCoLvl='$sel_level' and b.StuAcadCoId='$sel_course' and b.StuAcadBrId='$sel_branch' and b.StuAcadEmId='$EmId' and b.StuAcadCgId='$sel_college' and a.StuStat='1' and b.StuStat='1' inner join icrregnforms as c on a.StuUniqId=c.uniq_id where CfApprovStat='H'";
  $TitleArray= ['Student Id', 'Student Name', 'Student First Name', 'Student Last Name', 'Student Middle Name', 'Student Mothers Name', 'Gender', 'DOB', 'ReligionDescription', 'PRN NO', 'Category', 'Mobile No.', 'Physiacal Disabilty', 'City', 'District', 'Tahsil', 'State', 'College Name', 'College Code', 'Course Name', 'Course Code', 'Course Level'];
  //$TitleArray= ['Student Id', 'Student Name', 'Student First Name', 'Student Last Name', 'Student Middle Name', 'Student Mothers Name', 'Gender', 'DOB', 'ReligionDescription', 'PRN NO', 'Category', 'Mobile No.', 'Physiacal Disabilty', 'City', 'District', 'Tahsil', 'State', 'College Name', 'College Code', 'Course Name', 'Course Code', 'Course Level'];

}
//exam count student details (title array) 
else if($_GET['status'] == 'Ex'){
  $SqlGetStudents="select distinct(a.StuUniqId), a.StuId, a.StuFirstNameEng, a.StuMidNameEng, a.StuLastNameEng, a.StuGender, a.StuBirthDate, a.EntryStat, a.RejectStat, a.StuWrkFlwMode, a.StuRgNo from TabStuPersonal as a inner join TabStuAcademic as b on a.StuId=b.StuId and a.StuUniqId=b.StuUniqId and a.StuStat=b.StuStat and a.StuSnNo='$sel_session' and a.StuStat='1' and b.StuAcadFacId='$FacId' and b.StuAcadCoLvl='$sel_level' and b.StuAcadCoId='$sel_course' and b.StuAcadBrId='$sel_branch' and b.StuAcadEmId='$EmId' and b.StuAcadCgId='$sel_college' and a.StuStat='1' and b.StuStat='1' inner join ExamForms as c on a.StuRgNo=c.EfRgId where c.EfEmId='$EmId'";
   $TitleArray= ['No.','Roll No.', 'Student Name', 'PRN NO', 'Mobile No.', 'College Name', 'College Code', 'Course Name', 'Course Code', 'Course Level','Category','Result','Percentage'];
}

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
<table border="1" style="border-collapse: collapse;">
<thead>
    <tr>
    <?php foreach($TitleArray as $Index => $value) { ?>
        <th> <?php echo $value; ?></th>
    <?php } ?>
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
            $sqlExFms="select * from ExamForms where EfRgId='$StuRgNo' and EfEmId='$EmId'";
            $ResExFms=fexecute($sqlExFms);
            $GetExFms=farray_fetch($ResExFms);
            extract($GetExFms);

            //enrollment count student details (field array)
            if($_GET['status'] == 'En'){
              $FieldArray= [$CandidateFullName,$StuFirstNameEng,$StuLastNameEng,$StuMidNameEng,$StuMothNameEng,$StuGenderVal,$date,$StuReligion,$StuRgNo,$StuCaste,$StuMobNo,$StuPhyHand,$StuCityC,$StuDistrictC,$StuTehsilC,$StuStateC,$CgName,$CgCode,$CoName,$CoCode,$Colvl];

            }
            //admission count student details (field array)
            else if($_GET['status'] == 'Adm'){
              $FieldArray= [$CandidateFullName,$StuFirstNameEng,$StuLastNameEng,$StuMidNameEng,$StuMothNameEng,$StuGenderVal,$date,$StuReligion,$StuRgNo,$StuCaste,$StuMobNo,$StuPhyHand,$StuCityC,$StuDistrictC,$StuTehsilC,$StuStateC,$CgName,$CgCode,$CoName,$CoCode,$Colvl];

            }
            //exam count student details (field array)
            else if($_GET['status'] == 'Ex'){
              $FieldArray= [$EfRollNo,$CandidateFullName,$StuRgNo,$StuMobNo,$CgName,$CgCode,$CoName,$CoCode,$Colvl,$EfCate,$EfResult,$EfPC];
            }
            ?>
            <tr>
                <td><?echo ++$Count;?></td>
                <?php foreach($FieldArray as $Indexs => $values) { ?>
                    <td style="mso-number-format:'\@';"> <?php echo $values; ?></td>
                <?php } ?>
            </tr>
            <?
        }
    }
?>
</tbody>
</table>
</body>
</html>