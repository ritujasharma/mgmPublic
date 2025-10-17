<?
$JqueryInclude='1'; 
require_once("../shared/shared_files.php");
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
$SnSrNo=GetSnSrNo($sel_session);
$SnName=get_val("select concat(SnName,' ',SnYear) as SnName from Sessions where SnNo='$sel_session' limit 1","SnName");
$faculty_name=get_val("select FcDesc from Faculty where CfFacId='$sel_faculty'","FcDesc");
$colg_name=get_val("select CgName from Colleges where CgId='$sel_college' limit 1", "CgName");
$EntName=get_val("select EntName from `CtEntranceExm` where FacId='$sel_faculty'","EntName");
header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=MeritBasedAdmissionApproval.xls");  
header("Pragma: no-cache");  
header("Expires: 0");
if($_SESSION['CgId']!='')
{
    $sel_college=$_SESSION['CgId']; // For College Login...
}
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
<table width="100%" border="1" style="border-collapse: collapse;">
<tr>
	<td  style="padding-top:10px;padding-bottom:10px;"><b>Academic Year :</b><?echo $SnName;?></td>
	<td  style="padding-top:10px;padding-bottom:10px;"><b>Faculty :</b><?echo $faculty_name;?></td>
	<td  style="padding-top:10px;padding-bottom:10px;"><b>College Name :</b><?echo $colg_name;?></td>
</tr>
</table><br><br>
<table border="1" width="100%" style="border-collapse: collapse;">
<thead>
	<tr>
		<td width="3%" style="text-align:center"><b>No</b></td>
		<td><b>Student Name</b></td>
		<td style="text-align:center"><b>Mobile No.</b></td>
		<td><b>Email Id</b></td>
		<td style="text-align:center"><b>Gender</b></td>
		<td><b>Category</b></td>
		<td><b>Specially Abled</b></td>
		<td style="text-align:center"><b>Date of Birth</b></td>
		<td style="text-align:center"><b>Merit No.</b></td>
		<?
		if($PrefApprStat=='V')
        {
			?><td style="text-align:center"><b>Status</b></td><?
		}
		?>
	</tr>
</thead>
<tbody>
<?
	if($PrefApprStat=='N'){ $ArrValidApprStat=['N']; }
	elseif($PrefApprStat=='A'){ $ArrValidApprStat=['A','S','V']; }
	elseif($PrefApprStat=='S'){ $ArrValidApprStat=['S','V']; }
	elseif($PrefApprStat=='V'){ $ArrValidApprStat=['V']; }
	 $SqlStudentList="select a.MeritPrefId, a.StuId, a.StuUniqId, a.PrefApprStat as OldPrefApprStat, a.JoinStat, b.StuFirstNameEng, b.StuMidNameEng, b.StuLastNameEng, b.StuGender, b.StuBirthDate, a.MeritNo, a.Tie1, a.Tie2, a.Tie3 from CtMeritPrefMaster as a inner join TabStuPersonal as b where a.SnNo='$sel_session' and a.CfCoId='$AppliedCourse' and a.CfBrId='$AppliedBranch' and a.CgId='$sel_college' and a.StuId=b.StuId and a.SnNo=b.StuSnNo and a.PrefStat='1' and b.StuStat='1' and a.PrefApprStat in ( '" . implode($ArrValidApprStat, "', '") . "' ) order by a.MeritNo";
	$ResStudentList=fexecute($SqlStudentList);
	 $Count=0;
	 while($GetStudentList=farray_fetch($ResStudentList))
        {
            extract($GetStudentList);
            $StudentName=$StuFirstNameEng." ".$StuMidNameEng." ".$StuLastNameEng;
            $SqlTabStuAddress="select StuMobNo, StuEmailId from TabStuAddress where StuUniqId='$StuUniqId' limit 1";
            $ResSqlTabStuAddress=fexecute($SqlTabStuAddress);
            $RowSqlTabStuAddress=farray_fetch($ResSqlTabStuAddress);
            extract($RowSqlTabStuAddress);
            $StuCaste=get_val("select CatCode from CtCatMaster where CatId=(select StuConstiCate from TabStuReservation where StuUniqId='$StuUniqId' limit 1) limit 1","CatCode");
            $StuPhyHand=get_val("select PhyHandName from PhyHandMaster where PhyHandId=(select StuPhyHand from TabStuReservation where StuUniqId='$StuUniqId' limit 1) limit 1","PhyHandName");
            if($StuPhyHand==''){$StuPhyHand="NA";}
			?>
			 <tr>
                <td style="text-align:center"><? echo ++$Count; ?></td>
                <td style="text-align:left"><? echo $StudentName; ?></td>
                <td style="text-align:center"><? echo $StuMobNo; ?></td>
                <td style="text-align:left"><? echo $StuEmailId; ?></td>
                <td style="text-align:center"><? echo $StuGender; ?></td>
                <td style="text-align:left"><? echo $StuCaste; ?></td>
                <td style="text-align:left"><? echo $StuPhyHand; ?></td>
                <td style="text-align:center"><? echo date("d-m-Y", strtotime($StuBirthDate)); ?></td>
                <td style="text-align:center"><? echo $MeritNo; ?></td>
            <?
                if($PrefApprStat=='V')
                {
                    // To Check Whether Student Has Joined Another College Or Not...?
                    $ChkAdmsn=get_val("select MeritPrefId from CtMeritPrefMaster where SnNo='$sel_session' and StuUniqId='$StuUniqId' and CfCoId='$AppliedCourse' and CfBrId='$AppliedBranch' and CgId!='$sel_college' and MeritNo!='0' and PrefApprStat='V' and JoinStat in ('1','2') and PrefStat='1' order by MeritPrefId desc limit 1","MeritPrefId");
					$JoinStatDis=get_val("SELECT CdDesc FROM `codes` WHERE `CdType` = 'JOINSTAT' and CdId='$JoinStat' limit 1","CdDesc");
                    if($ChkAdmsn=='')
                    {
                        $Disabled='';
                        if($OldPrefApprStat!='V')
                        {
                            $Disabled='disabled';
                            $JoinStat='';
                        }
                ?>
                        <td style="text-align:center">
                           <?echo $JoinStatDis;?>
                        </td>
                <?
                        if($JoinStat>0)
                        {
                ?>
                        <script>$("#<? echo $MeritPrefId."_JoinStat"; ?>").val("<? echo $JoinStat; ?>")</script>
                <?
                        }
                        $Disabled='';
                    }
                    else
                    {
                ?>
                        <td style="text-align:center">
                            Joined Another College
                        </td>
                <?        
                    }
                }
            ?>
            </tr>
			<?
		}	
?>
</tbody>
<table>