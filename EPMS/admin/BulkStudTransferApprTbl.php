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
    $paginationlink = "BulkStudTransferApprTbl.php?page=";
    $formid='#BulkStudTrans';
    $responseid='#StudentAttendList';
    $loaderclass='.body_overlay';
    $page = 1;
    if(!empty($_REQUEST["page"])) {
        $page = $_REQUEST["page"];
    }
    $Sql="select * From StuClgTransfer where SrcCgId='$SelSourceCollege' and DstCgId='$SelDestinationCollege' and SnNo='$sel_session' and EntryStat='N'";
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
            $sqlIcregn="select FullName,Name,Father from icrregnforms where CgId='$SelSourceCollege' and CfFcId='$sel_faculty' and CfCoId='$sel_course'";
            $ResIcr=fexecute($sqlIcregn);
            $IcrData=farray_fetch($ResIcr);
            extract($IcrData);
            if ($FullName=="") 
            {
                $StuName=$Name." ".$Father;
            }
            else
            {
                $StuName=$FullName;
            }
            $CurrentEmName=get_val("select EmName from Exams where CfCoId='$sel_course' and CfBrId='$sel_branch' and EmId='$EmId' and EntryStat='1'","EmName");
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


