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
<?
if($sel_faculty==''){ exit(); }

$SqlFfd="select CdId, CdDesc from codes where CdType='CET_CAL_ME' order by CdSeq";
$ResFfd=fexecute($SqlFfd);
while($DataFfd=farray_fetch($ResFfd))
{
    extract($DataFfd);
    $ArrayCdDesc[]=$CdDesc;
    $ArrayCdId[]=$CdId;
    ?>
    <input type="hidden" name="HidArrayOfCdId[]" id="HidArrayOfCdId[]" value="<? echo $CdId; ?>">
    <?
}

$SqlCourse="SELECT CfCoId,CoName FROM `Courses` where CfFcId='$sel_faculty' and CoAdmMode='2'";
$ResCoures=fexecute($SqlCourse);
while($GetCourse=farray_fetch($ResCoures))
{
    $CfCoId=$GetCourse['CfCoId'];
    $CoName=$GetCourse['CoName'];
    $CfBrId=get_val("select CfBrId from branch where CfCoId='$CfCoId' limit 1","CfBrId");
    $branch_name=get_val("select branch_name from branch where CfCoId='$CfCoId' limit 1","branch_name");
?>
<input type="hidden" name="HidArrayCdId[]" id="HidArrayCdId[]" value="<? echo $CfCoId; ?>">
<div id="abc">
        <div class="col-md-12 col-md-offset-0">
        <div class='fluid-container'>
        <b>
        <div class='row' style='padding-bottom:10px;'>
            <div class='col-md-6'>Session Calendar For : <? echo $CoName."  ".$branch_name; ?> </div>
        </div>
        </b>

        <table id="myTable" class="table table-hover">
            <thead>
            <tr>
                    <th style="text-align:center">Sr. No</th>
                    <th style="text-align:left">Session Calendar Type</th>
                    <th style="text-align:left">Start Date</th>
                    <th style="text-align:left">End Date</th>
            </tr>
            </thead>
            <tbody>
                <?
                $Counters=0;
                foreach($ArrayCdId as $key => $CdId)
                {
                ?>
                <tr>
                    <td style="text-align:center"><? echo ++$Counters; ?></td>
                    <td style="text-align:left"><? echo $ArrayCdDesc[$key]; ?></td>
                    <? //foreach($ArrayCdId as $CdId){
                    $GetStartDate=get_val("select StartDate from CtMeritSessionCalendar where SnDtType='$CdId' and CfCoId='$CfCoId' and CfBrId='$CfBrId' order by Id desc limit 1","StartDate");
                    $GetEndDate=get_val("select EndDate from CtMeritSessionCalendar where SnDtType='$CdId' and CfCoId='$CfCoId' and CfBrId='$CfBrId' order by Id desc limit 1","EndDate");    
                    ?>
                    <td style="text-align:left"><input type='Date' name="<? echo "SD_".$CdId."_".$CfCoId; ?>" id="<? echo "SD_".$CdId."_".$CfCoId; ?>" value="<? echo $GetStartDate;?>">
                    </td>
                    <td style="text-align:left"><input type='Date' name="<? echo "ED_".$CdId."_".$CfCoId; ?>" id="<? echo "ED_".$CdId."_".$CfCoId; ?>" value="<? echo $GetEndDate;?>">
                    </td>
                </tr>
                <?
                }
                ?>
            </tbody>
        </table>
    </div>
</div>
<? 
} 
?>
