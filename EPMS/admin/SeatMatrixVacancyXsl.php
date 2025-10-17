<?
$JqueryInclude='1'; 
require_once("../shared/shared_files.php");
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
 $SnName=get_val("select concat(SnName,' ',SnYear) as SnName from Sessions where SnNo='$sel_session' limit 1","SnName");
 $faculty_name=get_val("select FcDesc from Faculty where CfFacId='$sel_faculty'","FcDesc");
 $colg_name=get_val("select CgName from Colleges where CgId='$sel_college' limit 1", "CgName");
header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=SeatAllocationMatrix.xls");  
header("Pragma: no-cache");  
header("Expires: 0");  

?>
<table width="100%" border="1" style="border-collapse: collapse;">
<tr>
    <td  style="padding-top:10px;padding-bottom:10px;"><b>Academic Year :</b><?echo $SnName;?></td>
    <td  style="padding-top:10px;padding-bottom:10px;"><b>Faculty :</b><?echo $faculty_name;?></td>
    <td  style="padding-top:10px;padding-bottom:10px;"><b>College Name :</b><?echo $colg_name;?></td>
</tr>
</table><br><br>
<?
$ChkMinority=get_val("select CgId from Colleges where CgId='$sel_college' and CfCgType like '%|6|%' limit 1","CgId");
$SqlQuotaDetails="select QuotaName, QuotaId, QuotaCode, QuotaPercent from CtAdmsnQuota where QuotaClgType='6'";
 $ResQuotaDetails=fexecute($SqlQuotaDetails);
while($GetQuotaDetails=farray_fetch($ResQuotaDetails))
{
    extract($GetQuotaDetails);
    $ArrQuotaName[]=$QuotaName;
    $ArrQuotaIdss[]=$QuotaId;
    $ArrQuotaCode[]=$QuotaCode;
    $ArrQuotaPerc[]=$QuotaPercent;

    unset($ArrayOfQChildIdsssssss);
    unset($ArrayOfQChildPercentag);
    unset($ArrayOfCandidateCateNm);
    unset($ArrayOfQChildOverAbove);
    unset($ArrayOfCandidateCateId);
    unset($ArrayOfQAllocateSeqnce);

   $SqlQChildDetails="select QChildId, QChildPercent, CandidateCateId, CandidateCateName, QChildOvrAbove, QAllocSeq from CtAdmsnQuotaChild where EntryStat='1' and QuotaId='$QuotaId' order by QChildSrNo";
    $ResQChildDetails=fexecute($SqlQChildDetails);
   while($GetQChildDetails=farray_fetch($ResQChildDetails))
    {
        extract($GetQChildDetails);
        $ArrayOfQChildIdsssssss[]=$QChildId;
        $ArrayOfQChildPercentag[]=$QChildPercent;
        $ArrayOfQChildOverAbove[]=$QChildOvrAbove;
        $ArrayOfQAllocateSeqnce[]=$QAllocSeq;
        $ArrayOfCandidateCateId[]=$CandidateCateId;
        $ArrayOfCandidateCateNm[]=$CandidateCateName;
    }

    $ArrQuotaChildIdssssssss[]=implode('|',$ArrayOfQChildIdsssssss);
    $ArrQuotaChildPercentage[]=implode('|',$ArrayOfQChildPercentag);
    $ArrQuotaChildOverNAbove[]=implode('|',$ArrayOfQChildOverAbove);
    $ArrQuotaChildAllocSeque[]=implode('|',$ArrayOfQAllocateSeqnce);
    $ArrQuotaChildCandCateId[]=implode('|',$ArrayOfCandidateCateId);
    $ArrQuotaChildCandCateNm[]=implode('|',$ArrayOfCandidateCateNm);
}

$SqlQChildMaster="select distinct(CandidateCateId), CandidateCateName from CtAdmsnQuotaChild where EntryStat='1' and QuotaId IN ( '" . implode($ArrQuotaIdss, "', '") . "' ) order by QChildSrNo";
$ResQChildMaster=fexecute($SqlQChildMaster);
while($GetQChildMaster=farray_fetch($ResQChildMaster))
{
    extract($GetQChildMaster);
    $ArrOfCandidateCateIdss[]=$CandidateCateId;
    $ArrOfCandidateCateName[]=$CandidateCateName;
}
$SqlCoColleges="select CgCoBrKey, CfCoId, CfBrId, CfIntkLvl, Intake, CfLevelId from cocolleges where SnNo='$sel_session' and CfCgId='$sel_college' and CfCoId IN (select CfCoId from Courses where CfFCId='$sel_faculty')";
$ResCoColleges=fexecute($SqlCoColleges);
while($GetCoColleges=farray_fetch($ResCoColleges))
{
    extract($GetCoColleges);
    $CourseName=get_val("select CoName from Courses where CfCoId='$CfCoId' limit 1","CoName");
    $BranchName=get_val("select branch_name from branch where CfBrId='$CfBrId' limit 1","branch_name");
    $IntakeForMinority=$Intake;
    ?>
    <table width="100%">
        <tr>
            <td><b>Course Name: <? echo $CourseName."  ".$BranchName; ?></b></td>
            <td ><b>CAP Intake: </b><? echo $Intake; ?></td>
            <td ><b>Institute Level Intake: </b>0</td>
        </tr>
    </table>
    <table width="100%" border="1" style="margin-top:10px; margin-bottom:10px;border-collapse: collapse;">
        <thead>
        <tr>
            <th style="text-align: left">Quota Name</th>
            <?
            foreach($ArrOfCandidateCateName as $SingleCandidateCateName)
            {
            ?>
            <th ><? echo $SingleCandidateCateName; ?></th>
            <?
            }
            ?>
        </tr>
    </thead>
     <tbody>
    <?
         foreach($ArrQuotaName as $QuotaIndex => $SingleQuotaName)
            {
                $QuotaAutoIds=$ArrQuotaIdss[$QuotaIndex];
                ?>
                <tr>
                    <td><? echo $SingleQuotaName; ?></td>
                    <?
                    foreach($ArrOfCandidateCateIdss as $ChildQuotaIndex => $SingleCandidateCateIdss)
                    {
                       $SqlIntake="select ApprvIntake, VacIntake from CtAdmsnSeatMaster where SnNo='$sel_session' and CgId='$sel_college' and CfCoId='$CfCoId' and CfBrId='$CfBrId' and QuotaId='$QuotaAutoIds' and QChildId='$SingleCandidateCateIdss' limit 1";
                        $ResIntake=fexecute($SqlIntake);
                        $GetIntake=farray_fetch($ResIntake);
                        extract($GetIntake);
                        if($VacIntake=='0'){$VacIntake="0";}
                    ?>
                    <td style="text-align:center;">
                        <?echo "<span  style='color:green'>".$ApprvIntake."</span>&nbsp;|<span style='color:red'>"."&nbsp;".$VacIntake."</span>";?>
                    </td>
                    <?
                    }
                    ?>
                </tr>
                <?
            }
            ?>
    </tbody>
    </table><br>
    <?
}
