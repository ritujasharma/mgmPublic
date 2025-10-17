<?
$JqueryInclude='1'; 
require_once("../shared/shared_files.php");
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
$SnName=get_val("select concat(SnName,' ',SnYear) as SnName from Sessions where SnNo='$sel_session' limit 1","SnName");
$faculty_name=get_val("select FcDesc from Faculty where CfFacId='$sel_faculty'","FcDesc");
//$colg_name=get_val("select CgName from Colleges where CgId='$sel_college' limit 1", "CgName");
$EntName=get_val("select EntName from `CtEntranceExm` where FacId='$sel_faculty'","EntName");
header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=SeatAllocationMatrix.xls");  
header("Pragma: no-cache");  
header("Expires: 0");  
?>
<table width="100%" border="1" style="border-collapse: collapse;">
<tr>
	<td  style="padding-top:10px;padding-bottom:10px;"><b>Academic Year :</b><?echo $SnName;?></td>
	<td  style="padding-top:10px;padding-bottom:10px;"><b>Faculty :</b><?echo $faculty_name;?></td>
	<td  style="padding-top:10px;padding-bottom:10px;"><b>Name Of Examination :</b><?echo $EntName;?></td>
</tr>
</table><br><br>
<table width="100%" border="1" style="border-collapse: collapse;">
    <thead>
        <tr>
            <th style="text-align:center">No.</th>
            <th style="text-align:left">Student Name</th>
            <th style="text-align:center">Seat No.</th>
            <th style="text-align:center">Gender</th>
            <th style="text-align:center">Specially Abled</th>
            <th style="text-align:center">Date of Birth</th>
            <th style="text-align:center">Marks Obtained</th>
            <th style="text-align:center">Tie 1</th>
            <th style="text-align:center">Tie 2</th>
            <th style="text-align:center">Tie 3</th>
            <th style="text-align:center">Merit No.</th>
            <th style="text-align:center">Category</th>
            <th style="text-align:center">Category Merit No.</th>
        </tr>
    </thead>
     <tbody>
        <?
        $SqlStudentList="select a.StuId, a.StuRollNo, a.StuUniqId,a.StuConstiCate, b.StuFirstNameEng, b.StuMidNameEng, b.StuLastNameEng, b.StuGender, b.StuBirthDate, a.MeritNo, a.Tie1, a.Tie2, a.Tie3 from CtCetStuMarksMaster as a inner join TabStuPersonal as b where b.StuSnNo='$sel_session' and a.EntId='$EntId' and a.StuId=b.StuId and a.EntryStat='1' order by a.MeritNo";
        $ResStudentList=fexecute($SqlStudentList);
        while($GetStudentList=farray_fetch($ResStudentList))
        {
            $GetMarks="NA";
            extract($GetStudentList);
            $StudentName=$StuFirstNameEng." ".$StuMidNameEng." ".$StuLastNameEng;
            $ArrOfStuConstiCate[]=$StuConstiCate;
            $GetMarks=get_val("select StuMarks from CtCetStuMarksMaster where SnNo='$sel_session' and EntId='$EntId' and StuId='$StuId' and StuRollNo='$StuRollNo' order by MarksId desc limit 1","StuMarks");
            $StuCaste=get_val("select CatCode from CtCatMaster where CatId in (select StuConstiCate from TabStuReservation where StuUniqId='$StuUniqId')","CatCode");
            $StuPhyHand=get_val("select PhyHandName from PhyHandMaster where PhyHandId in (select StuPhyHand from TabStuReservation where StuUniqId='$StuUniqId')","PhyHandName");
            if( $StuPhyHand==''){$StuPhyHand="NA";}
             $counts = 
             ($ArrOfStuConstiCate);
        ?>
        <tr>
            <td style="text-align:center"><? echo ++$Count; ?></td>
            <td style="text-align:left"><? echo $StudentName; ?></td>
            <td style="text-align:center"><? echo $StuRollNo; ?></td>
            <td style="text-align:center"><? echo $StuGender; ?></td>
            <td style="text-align:center"><?echo $StuPhyHand;?></td>
            <td style="text-align:center"><? echo date("d-m-Y", strtotime($StuBirthDate)); ?></td>
            <td style="text-align:center"><? echo $GetMarks; ?></td>
            <td style="text-align:center"><? echo $Tie1; ?></td>
            <td style="text-align:center"><? echo $Tie2; ?></td>
            <td style="text-align:center"><? echo $Tie3; ?></td>
            <td style="text-align:center"><? echo $MeritNo; ?></td>
            <td style="text-align:center"><?echo $StuCaste;?></td>
            <td style="text-align:center"><?echo $counts[$StuConstiCate];?></td>
            
        </tr>
        <?
        }
        ?>
    </tbody>
</table>