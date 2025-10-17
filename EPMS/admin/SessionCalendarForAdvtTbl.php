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

$SqlFfd="select CdId, CdDesc from codes where CdType='CET_ADVT' order by CdSeq";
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
$SqlCount=get_val("select count(*) as cnt from CtCetAdvtCalendar where SnNo='$sel_session' and FacId='$sel_faculty' and CoId='$sel_course' and EntryStat='1'","cnt");
if ($SqlCount > 0 and $_GET['del_id']!='Edit') 
{ 
    ?>
    <script type="text/javascript">$("#BtnSave").attr("disabled",true);$("#BtnEdit").attr("disabled",false);$("#EditRemark").val("");$("#EditRemark").attr("disabled",true);</script>
    <?    
}
else{
    ?>
    <script type="text/javascript">$("#BtnSave").attr("disabled",false);$("#BtnEdit").attr("disabled",true);</script>
    <?
}
$IsApprove=get_val("select IsApprove from CtCetAdvtCalendar where SnNo='$sel_session' and FacId='$sel_faculty' and CoId='$sel_course' and EntryStat='1' limit 1","IsApprove");
if ($IsApprove=='Y') 
{
    ?> <script type="text/javascript"> $("#Print").attr("disabled",false);$("#BtnEdit").attr("disabled",true); </script> <?
}
elseif ($IsApprove=='N')
{
    ?> <script type="text/javascript"> $("#Print").attr("disabled",true); </script> <?
}
?>
<div id="abc">
    <div class="col-md-12 col-md-offset-0">
        <div class='fluid-container'>
            <b>
            <div class='row' style='padding-bottom:10px;'>
                <div class='col-md-6'>Session Calendar </div>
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
                        <? 
                        $GetStartDate=get_val("select StartDate from CtCetAdvtCalendar where SnNo='$sel_session' and FacId='$sel_faculty' and CoId='$sel_course' and AdvtType='$CdId' and EntryStat='1' order by Id desc limit 1","StartDate");
                        $GetEndDate=get_val("select EndDate from CtCetAdvtCalendar where SnNo='$sel_session' and FacId='$sel_faculty' and CoId='$sel_course' and AdvtType='$CdId' and EntryStat='1' order by Id desc limit 1","EndDate");
                        if ($GetStartDate!="" and $_GET['del_id']!='Edit' and $GetStartDate!='0000-00-00') 
                        {
                            ?> <script type="text/javascript">$("#SD_<? echo $CdId; ?>").attr("disabled",true);</script><?
                        }
                        else
                        {
                            ?> <script type="text/javascript">$("#SD_<? echo $CdId; ?>").attr("disabled",false);</script><?
                        }
                        if ($GetEndDate!="" and $_GET['del_id']!='Edit' and $GetEndDate!='0000-00-00') 
                        {
                            ?> <script type="text/javascript">$("#ED_<? echo $CdId; ?>").attr("disabled",true);</script><?
                        }
                        else
                        {
                            ?> <script type="text/javascript">$("#ED_<? echo $CdId; ?>").attr("disabled",false);</script><?
                        }      
                        ?>
                        <td style="text-align:left"><input type='Date' name="<? echo "SD_".$CdId; ?>" id="<? echo "SD_".$CdId; ?>" value="<? echo $GetStartDate;?>">
                        </td>
                        <td style="text-align:left"><input type='Date' name="<? echo "ED_".$CdId; ?>" id="<? echo "ED_".$CdId; ?>" value="<? echo $GetEndDate;?>">
                        </td>
                    </tr>
                    <?
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

