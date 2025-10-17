<?
$SqlStudType="select CdId, CdDesc from codes where CdType='StudType'";
$ResStudType=fexecute($SqlStudType);
while($GetStudType=farray_fetch($ResStudType))
{
    extract($GetStudType);
    $StudTypeDscArr[]=$CdDesc;
    $StudTypeIdsArr[]=$CdId;
}

$SqlBranch="select CfBrId, branch_name from branch where CfCoId='$sel_course' and EntryStat='1'";
$ResBranch=fexecute($SqlBranch);
while($GetBranch=farray_fetch($ResBranch))
{
    extract($GetBranch);
    $SqlExams="select EmId, EmName from Exams where CfCoId='$sel_course' and CfBrId='$CfBrId' and EntryStat='1'";
    $ResExams=fexecute($SqlExams);
    while($GetExams=farray_fetch($ResExams))
    {
        extract($GetExams);
        $ArrayOfBrId[]=$CfBrId;
        $ArrayOfBrName[]=$branch_name;
        $ArrayOfEmId[]=$EmId;
        $ArrayOfEmName[]=$EmName;
        ?>
        <input type="hidden" name="HidArrayOfEmId[]" id="HidArrayOfEmId[]" value="<? echo $EmId; ?>">
        <?
    }
}
?>
<style type="text/css">
    table thead tr {
		background-color:#d8d6d4;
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
<div class="container-fluid" id="abc">
    <div class="row">
    <table class="table responsive">
        <thead>
            <tr>
                <th>Sr No.</th>
                <th>Branch</th>
                <th>Exam</th>
                <th style="text-align:center"><input type="button" style="width:100px;" id="toggle" value="Select All" class="btn btn-primary btn-xs" onClick="AssignRightsDoThis()" /></th>
            </tr>
        </thead>
        <tbody>
                <?
                foreach($ArrayOfEmId as $Index1 => $SingleEmId)
                {
                    $GetOthMarkSheet='';
                    $GetMarkSheetName='';
                    $GetCheckValue=get_val("select Id from AssignHallticket where EmId='$SingleEmId' and ExmId='$ExmId' and HallticketId='$HallticketId' and EntryStat='1' limit 1","Id");
                    if($GetCheckValue=='')
                    {
                        $GetOthMarkSheet=get_val("select HallticketId from AssignHallticket where EmId='$SingleEmId' and ExmId='$ExmId' and HallticketId!='$HallticketId' and EntryStat='1' limit 1","HallticketId");
                        if($GetOthMarkSheet!='')
                        {
                            $GetMarkSheetName=get_val("select HallticketName from HallticketMaster where HallticketId='$GetOthMarkSheet' limit 1","HallticketName");
                        }
                    }
                    ?>
                    <tr>
                        <td><? echo ++$Count; ?></td>
                        <td><? echo $ArrayOfBrName[$Index1]; ?></td>
                        <td><? echo $ArrayOfEmName[$Index1]; ?></td>
                        <td style="text-align:center">
                        <? if($GetMarkSheetName==''){?>
                            <input type="checkbox" name="ChkEmId[]" id="ChkEmId[]" value="<? echo $SingleEmId; ?>" <? if($GetCheckValue!=''){?> checked <?}?> >
                        <? } else { echo $GetMarkSheetName; }?>
                        </td>
                    </tr>
                    <?
                }
                ?>
        </tbody>
    </table>
    </div>
</div>