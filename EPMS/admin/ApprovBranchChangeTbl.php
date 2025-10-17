<?
$ShowPagination=1;
require_once("../shared/shared_files.php");

if(COURSE_CAPTION!='' and COURSE_CAPTION!='COURSE_CAPTION')
{
    $CourseMasterCaption=COURSE_CAPTION;
}
else 
{
    $CourseMasterCaption="Course";
}

$UsrRoleId=$_SESSION['UsrRoleId'];
$UsrRoleAutoId=get_val("select id from RoleMaster where role_id='$UsrRoleId' and role_type='LOGIN' limit 1","id");

$SqlWrkFlwProcess="select WrkFlwPId, WrkFlwOrder, WrkFlwStatus, WrkFlwRole from CtWrkFlwProcess where WrkFlwId='7'";
$ResWrkFlwProcess=fexecute($SqlWrkFlwProcess);
while($GetWrkFlwProcess=farray_fetch($ResWrkFlwProcess))
{
    extract($GetWrkFlwProcess);
    $ArrOfWrkFlwPId[]=$WrkFlwPId;
    $ArrOfWrkFlwOrder[]=$WrkFlwOrder;
    $ArrOfWrkFlwStatus[]=$WrkFlwStatus;
    $ArrOfWrkFlwRole[]=$WrkFlwRole;
}

if(in_array($UsrRoleAutoId,$ArrOfWrkFlwRole))
{
    $IndexOfWrkFlwRole=array_search($UsrRoleAutoId,$ArrOfWrkFlwRole);
    $MyWrkFlwPId=$ArrOfWrkFlwPId[$IndexOfWrkFlwRole];
}

?>
    <script>
        $(".ApprovBtns").hide();
    </script>
<?

if($ApproveStat=='1')
{
    $ConditionForApprovStat=" and BcReqReject='N' and (a.EntryStat>'$MyWrkFlwPId' or a.EntryStat='A')";
}
elseif($ApproveStat=='2')
{
    ?>
    <script>
        $(".ApprovBtns").show();
    </script>
    <?
    $ConditionForApprovStat=" and BcReqReject='N' and (a.EntryStat='$MyWrkFlwPId')";
}
elseif($ApproveStat=='3')
{
    $ConditionForApprovStat=" and BcReqReject='Y'";
}
elseif($ApproveStat=='4')
{
    $ConditionForApprovStat=" and BcReqReject='N' and (a.EntryStat<'$MyWrkFlwPId')";
}
else 
{
    die();    
}
?>
<div id="abc">
    <table id="myTable" class="table table-hover">
        <thead>
            <tr>
                <th nowrap style="text-align:center;">No.</th>
                <th nowrap style="text-align:center;">PR No.</th>
                <th nowrap style="text-align:left;">Candidate Name</th>
                <!-- <th nowrap style="text-align:left;">Mother Name</th> -->
                <th nowrap style="text-align:left;">College Name</th>
                <th nowrap style="text-align:left;"><? echo $CourseMasterCaption; ?> Name</th>
                <th nowrap style="text-align:left;">Current Branch - Pattern</th>
                <th nowrap style="text-align:left;">Applied Branch - Pattern</th>
                <th class="ApprovBtns" nowrap style="text-align:center">Action</th>
            </tr>
        </thead>
        <tbody>
    
<?
    $SqlBranchChngReqData="select a.*, b.Name, b.Father, b.CfLastName, b.Mother from BranchChngRequest as a inner join icrregnforms as b on a.BcReqRgNo=b.RgNo where BcReqSnNo='$sel_session' and CfFcId='$sel_faculty' and BcReqStat='1' $ConditionForApprovStat order by a.BcReqRgNo";

    $perPage = new PerPage("20");
    $paginationlink = "ApprovBranchChangeTbl.php?page=";
    $formid='#ApprovBranchChange';
    $responseid='#StudentList';
    $loaderclass='.body_overlay';
    $page = 1;
    if(!empty($_REQUEST["page"])) {
        $page = $_REQUEST["page"];
    }
    $start = ($page-1)*$perPage->perpage;
    if($start < 0) { $start = 0; }
    $Query =  $SqlBranchChngReqData . " limit " . $start . "," . $perPage->perpage; 
    $Result  = mysqli_query($conn,$SqlBranchChngReqData);
    $rowcount=mysqli_num_rows($Result);
    
    ?><script>
        $("#rowcount").val('<? echo $rowcount; ?>');
    </script><?
    
    $perpageresult = $perPage->getAllPageLinks($rowcount,$paginationlink,$formid,$responseid,$loaderclass);

    $ResBranchChngReqData=fexecute($Query);
    while($GetBranchChngReqData=farray_fetch($ResBranchChngReqData))
    {
        extract($GetBranchChngReqData);
        $ArrOfCurrentMaster=array_filter(explode("|",$BcReqCrntMaster));
        $ArrOfAppliedMaster=array_filter(explode("|",$BcReqApldMaster));
        $CgId=$ArrOfCurrentMaster[4];
        $CfCoId=$ArrOfCurrentMaster[2];
        $BrId=$ArrOfCurrentMaster[3];
        $AppliedBrId=$ArrOfAppliedMaster[3];
        
        $CollegeName=GetMasterName("Colleges",$CgId);
        $CourseName=GetMasterName("Courses",$CfCoId);
        $BranchPatternName=get_val("select concat('Branch : ',branch_name,' - Pattern : ', pattern_name) as BrPatName from branch where CfBrId='$BrId'","BrPatName");
        $AppBranchPatternName=get_val("select concat('Branch : ',branch_name,' - Pattern : ', pattern_name) as BrPatName from branch where CfBrId='$AppliedBrId'","BrPatName");

        ?>
            <tr>
                <td nowrap style="text-align:center;"><? echo ++$SrNo; ?></td>
                <td nowrap style="text-align:center;"><? echo $BcReqRgNo; ?></td>
                <td nowrap style="text-align:left;"><? echo $Name." ".$Father." ".$CfLastName; ?></td>
                <!-- <td nowrap style="text-align:left;"><? //echo $Mother; ?></td> -->
                <td style="text-align:left;"><? echo $CollegeName; ?></td>
                <td style="text-align:left;"><? echo $CourseName; ?></td>
                <td style="text-align:left;"><? echo $BranchPatternName; ?></td>
                <td style="text-align:left;"><? echo $AppBranchPatternName; ?></td>
                <td nowrap style="text-align:center;">
                <input type='button' name='ApprovBranchChange' id="ApprovBranchChange" class="ApprovBtns btn btn-success btn-xs" value="Approve" onclick='ajax_combo3("ApprovBranchChangeSave.php","#ApprovBranchChange","#SaveMsg","",".body_overlay","ApprovProfile","<? echo $BcReqId."_".$BcReqRgNo."_".$BcReqFormNo."_".$BcReqApldMaster."_".$BcReqCrntMaster; ?>")'>
                <input type='button' name='RejectBranchChange' id="RejectBranchChange" class="ApprovBtns btn btn-danger btn-xs" value="Reject" onclick='ajax_combo3("ApprovBranchChangeSave.php","#ApprovBranchChange","#SaveMsg","",".body_overlay","RejectProfile","<? echo $BcReqId; ?>")'>
                </td>
            </tr>
        <?
    }
?>
        </tbody>
    </table>
</div>
<?
if(!empty($perpageresult))
{
    ?>
    <div id="pagination"><? echo $perpageresult; ?></div>
    <?
}
?>