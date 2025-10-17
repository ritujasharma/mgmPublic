<?
require_once("../shared/shared_files.php");
//$ShowPagination='1';
require_once("../shared/pagination.class.php");
extract($_POST);
if ($CgId!='') 
{
    $sel_college=$CgId;
}elseif ($CgId=='') 
{
    $sel_college;
}
?>
<style>
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<?
$SqlExamMaster="select EmId,EmName from Exams where CfCoId='$sel_course' and CfBrId='$sel_branch' and EntryStat='1'";
$ResExamMaster=fexecute($SqlExamMaster);
while ($GetExamMaster=farray_fetch($ResExamMaster)) 
{
    extract($GetExamMaster);
    $ArrOfEmId[]=$EmId;
    $ArrOfEmName[]=$EmName;
    ?>
    <input type="hidden" name="ArrEmId[]" value="<? echo $EmId; ?>" id="ArrEmId">
    <?
}

if ($sel_session!='') 
{
    $perPage = new PerPage("20");
    $paginationlink = "BulkStudTransferTbl.php?page=";
    $formid='#BulkStudTrans';
    $responseid='#StudentAttendList';
    $loaderclass='.body_overlay';
    $page = 1;
    if(!empty($_REQUEST["page"])) {
        $page = $_REQUEST["page"];
    }
    $GetTransferStudentRgNo="select RgNo from StuClgTransfer where SnNo='$sel_session' and SrcCgId='$SelSourceCollege' and EntryStat='N'";
    $ResGetStuTrans=fexecute($GetTransferStudentRgNo);unset($ArrOfStuTransferRgNo);
    while ($StuTransferData=farray_fetch($ResGetStuTrans)) 
    {
        $ArrOfStuTransferRgNo[]=$StuTransferData['RgNo'];
    }
    $Sql="select EmId,FormNo,RgNo,Name,Father,Mother,FullName From icrregnforms where CgId='$SelSourceCollege' and CfFcId='$sel_faculty' and CfCoId='$sel_course' and RgNo not in ( '" . implode($ArrOfStuTransferRgNo, "', '") . "' )";
    $start = ($page-1)*$perPage->perpage;
    $Query =  $Sql . " limit " . $start . "," . $perPage->perpage;
    $ResFinalSql=fexecute($Query);
    //if(empty($rowcount)) 
    {
        $Result  = mysqli_query($conn,$Sql);
        $rowcount=mysqli_num_rows($Result);
    }
    ?><script>
        $("#rowcount").val('<? echo $rowcount; ?>');
    </script>
<?
    $perpageresult = $perPage->getAllPageLinks($rowcount,$paginationlink,$formid,$responseid,$loaderclass);
    $ShowTable="True";
}
else
{
    $ShowTable="False";
}
if($ShowTable=="True")
{
?>
<table id="myTable" class="table table-hover abc">
    <thead>
        <tr>
            <th style="text-align:center">No.</th>
            <th>PR No.</th>
            <th>Candidate Name</th>
            <th>Current Exam</th>
			<th class="text-center"> 
				<input type="button" style="width:100px;" id="toggle" value="Select All" class="btn btn-primary btn-xs" onClick="AssignRightsDoThis()" />
			</th>
        </tr>
    </thead>
    <tbody>
        <?
        $SrNo=$start;
        while($Data=farray_fetch($ResFinalSql))
        {
            extract($Data);
            if ($FullName=="") 
            {
                $StuName=$Name." ".$Father;
            }
            else
            {
                $StuName=$FullName;
            }

            $CurrentEmId=get_val("select EmId from CtAdmsnForm where CfCoId='$sel_course' and CfBrId='$sel_branch' and CgId='$SelSourceCollege' and RgNo='$RgNo' and EmId in (select EmId from Exams where CfCoId='$sel_course' and CfBrId='$sel_branch' and EntryStat='1') limit 1 order by AfId DESC","EmId");
            $CurrentEmName=$ArrOfEmName[array_search($CurrentEmId, $ArrOfEmId)];
        ?>
        <tr>
            <td style="text-align:center"><?echo ++$SrNo;?></td>
            <td><? echo $RgNo; ?></td>
            <td><? echo $StuName; ?></td>
            <td><? echo $CurrentEmName; ?></td>
			<td align="center">
				 <input type="checkbox" name="RgNos[]" id="RgNo" value="<? echo $RgNo;?>" class="RgNo" />
                 <input type="hidden" name="FormNo_<? echo $RgNo; ?>" id="FormNo" value="<? echo $FormNo;?>" class="FormNo" />
                 <input type="hidden" name="EmId_<? echo $RgNo; ?>" id="EmId" value="<? echo $EmId;?>" class="EmId" />
			</td>	 
        </tr>
    <?  }
        if ($SrNo==0) 
        {
            ?>
            <tr>
                <td align="center" colspan="5"><p style="color: red;" >No Records Found..!</p></td>
            </tr>
            <?
        }
        ?>
    </tbody>
</table>
<div class="col-md-12" style="margin-top:1%;">
    <?
    if ($SrNo!=0) 
    {
        if(!empty($perpageresult))
        {
            ?> <div id="pagination"><? echo $perpageresult; ?></div> <?
        }
    }
}
?>
</div>
<?
    $SqlStudentList="select distinct(a.StuUniqId) from TabStuPersonal as a inner join TabStuAcademic as b on a.StuUniqId=b.StuUniqId and a.StuStat=b.StuStat and a.StuSnNo='$sel_session' and a.StuStat='1' and b.StuAcadFacId='$sel_faculty' and b.StuAcadCoId='$sel_course' and b.StuAcadBrId='$sel_branch' and b.StuAcadCgId='$SelDestinationCollege' and a.StuStat='1' and b.StuStat='1'";
    $ResStudentList=fexecute($SqlStudentList);
    $Count=fnum_rows($ResStudentList);
    $TotalCount=get_val("select Intake from cocolleges where SnNo='$sel_session' and CfCgId='$SelDestinationCollege' and CfCoId='$sel_course' and CfBrId='$sel_branch' order by id desc limit 1","Intake");
    if($TotalCount=='')
    {
        $TotalCount=get_val("select Intake from cocolleges where SnNo='$sel_session' and CfCgId='$SelDestinationCollege' and CfCoId='$sel_course' order by id desc limit 1","Intake");
    }
    $VacantCount=$TotalCount-$Count;
    $CgName=get_val("select CgName from Colleges where CgId='$SelDestinationCollege' limit 1","CgName");
?>
<script>$("#VacantSeat").val("<? echo $VacantCount; ?>"); </script>
<script>$("#TotalStudMsg").html("** Total Seat Count Of  <? echo $CgName; ?>: <? echo $TotalCount; ?>");</script>
<!-- <script>$("#EnrollStudMsg").html("** Enrolled Seat Count: <? //echo $Count; ?>");</script> -->
<script>$("#VacantStudMsg").html("** Vacant Seat Count Of <? echo $CgName; ?>: <? echo $VacantCount; ?>");</script>

