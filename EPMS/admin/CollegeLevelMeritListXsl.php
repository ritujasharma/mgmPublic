<?
$JqueryInclude='1'; 
require_once("../shared/shared_files.php");
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
$SnName=get_val("select concat(SnName,' ',SnYear) as SnName from Sessions where SnNo='$sel_session' limit 1","SnName");
$faculty_name=get_val("select FcDesc from Faculty where CfFacId='$sel_faculty'","FcDesc");
$colg_name=get_val("select CgName from Colleges where CgId='$sel_college' limit 1", "CgName");
$co_name=get_val("select CoName from Courses where CfCoId='$ApplyCourse' limit 1", "CoName");
if($_SESSION['CgId']!='')
{
    $sel_college=$_SESSION['CgId']; // For College Login...
    $colg_name=get_val("select CgName from Colleges where CgId='$sel_college' limit 1", "CgName");
}
header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=CollegeLevelMeritList.xls");  
header("Pragma: no-cache");  
header("Expires: 0"); 
?>
<table width="100%" border="1" style="border-collapse: collapse;">
<tr>
	<td  style="padding-top:10px;padding-bottom:10px;"><b>Academic Year :</b><?echo $SnName;?></td>
	<td  style="padding-top:10px;padding-bottom:10px;"><b>Faculty :</b><?echo $faculty_name;?></td>
	<td  style="padding-top:10px;padding-bottom:10px;"><b>Course Name :</b><?echo $co_name;?></td>
</tr>
</table><br><br>
<?
$SqlCetCourse="select distinct(CfCoId),CfBrId from cocolleges where CfCoId in (select CfCoId from Courses where CfFcId='$sel_faculty' and CoAdmMode='2') and SnSrNo='$SnSrNo'";
$ResCourse=fexecute($SqlCetCourse);
while($GetCourset=farray_fetch($ResCourse))
{
    extract($GetCourset);
    $ArrCfCoId[]=$CfCoId;
    $ArrCfBrId[]=$CfBrId;
}
foreach($ArrCfCoId as $CfCoIdIndex => $SingleCourseId)
{
    $SingleBranchId=$ArrCfBrId[$CfCoIdIndex];
    $ArrOfCourseNames[]=get_val("select CoName from Courses where CfCoId='$SingleCourseId' limit 1","CoName");
    $ArrOfBranchNames[]=get_val("select branch_name from branch where CfBrId='$SingleBranchId' limit 1","branch_name");
    $ArrOfCourseBranch[]=$SingleCourseId."-".$SingleBranchId;
}
$ArrOfCoBrApplied=explode('-',$ApplyCourse);
$AppliedCourse=$ArrOfCoBrApplied[0];
$AppliedBranch=$ArrOfCoBrApplied[1];
?>

<font><b>College Name : </b><?echo $colg_name;?></font>
<table width="100%" border="1" style="border-collapse: collapse;">
    <thead>
        <tr>
            <th style="text-align:center">No.</th>
            <th style="text-align:left">Student Name</th>
            <th style="text-align:center">Gender</th>
            <th style="text-align:center">Category</th>
            <th style="text-align:center">Specially Abled</th>
            <th style="text-align:center">Date of Birth</th>
            <th style="text-align:center">Tie 1</th>
            <th style="text-align:center">Tie 2</th>
            <th style="text-align:center">Tie 3</th>
            <th style="text-align:center">Merit No.</th>
        </tr>
    </thead>
    <tbody>
    	<?
    		$SqlStudentList="select a.StuId, a.StuUniqId, b.StuFirstNameEng, b.StuMidNameEng, b.StuLastNameEng, b.StuGender, b.StuBirthDate, a.MeritNo, a.Tie1, a.Tie2, a.Tie3 from CtMeritPrefMaster as a inner join TabStuPersonal as b where a.SnNo='$sel_session' and a.CfCoId='$AppliedCourse' and a.CfBrId='$AppliedBranch' and a.CgId='$sel_college' and a.StuId=b.StuId and a.SnNo=b.StuSnNo and a.PrefStat='1' and b.StuStat='1' order by a.MeritNo";
                $ResStudentList=fexecute($SqlStudentList);
                $Count=0;
                while($GetStudentList=farray_fetch($ResStudentList))
                {
                    extract($GetStudentList);
                    $StudentName=$StuFirstNameEng." ".$StuMidNameEng." ".$StuLastNameEng;
                    $StuCaste=get_val("select CatCode from CtCatMaster where CatId=(select StuConstiCate from TabStuReservation where StuUniqId='$StuUniqId' limit 1) limit 1","CatCode");
                    $StuPhyHand=get_val("select PhyHandName from PhyHandMaster where PhyHandId=(select StuPhyHand from TabStuReservation where StuUniqId='$StuUniqId' limit 1) limit 1","PhyHandName");
                    if( $StuPhyHand==''){$StuPhyHand="NA";}
            ?>
                    <tr>
                        <td style="text-align:center"><? echo ++$Count; ?></td>
                        <td style="text-align:left"><? echo $StudentName; ?></td>
                        <td style="text-align:center"><? echo $StuGender; ?></td>
                        <td style="text-align:center"><?echo $StuCaste;?></td>
                        <td style="text-align:center"><?echo $StuPhyHand;?></td>
                        <td style="text-align:center"><? echo date("d-m-Y", strtotime($StuBirthDate)); ?></td>
                        <td style="text-align:center"><? echo $Tie1; ?></td>
                        <td style="text-align:center"><? echo $Tie2; ?></td>
                        <td style="text-align:center"><? echo $Tie3; ?></td>
                        <td style="text-align:center"><? echo $MeritNo; ?></td>
                        
                    </tr>
            <?
                }
                if($Count==0)
                {
            ?>
                    <tr>
                        <td style="text-align:center;color:red" colspan="11">No Records Found...!</td>
                    </tr>
            <?
                }
    	?>
    </tbody>
</table>