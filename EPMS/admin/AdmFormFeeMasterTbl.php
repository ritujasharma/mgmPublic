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
//Student Category
$SqlCategory="select CatName, CatCode, CatId from CtCatMaster where IsActive='1' and IsStuCate='1' order by CatSeq";
$ResCategory=fexecute($SqlCategory);
while($GetCategory=farray_fetch($ResCategory))
{
    extract($GetCategory);
    $ArrOfCatName[]=$CatCode." - ".$CatName;
    $ArrOfCatId[]=$CatId;
}

$ArrOfCatName[]="PH-Specially Abled";
$ArrOfCatId[]="0";
?>
<!-- <div class="container" id="abc">
    <div class="row"> -->
        <table id="myTable" class="table table-hover abc">
            <thead>
                <tr>
                    <th width="10%" style="text-align:center">No.</th>
                    <th width="30%" style="text-align:left">Student Type / Category</th>
                    <th width="20%" style="text-align:center">Start Date</th>
                    <th width="20%" style="text-align:center">End Date</th>
                    <th width="20%" style="text-align:center">Fee / Amount (In Rupees)</th>
                </tr>
            </thead>
            <tbody>
                <?
                foreach($ArrOfCatId as $CateIndex => $SingleCatId)
                {
                    $SingleCatName=$ArrOfCatName[$CateIndex];
                    $MeritStartDate='';
                    $MeritEndDate='';
                    $MeritFeeAmount='';
                    $SqlCetFeesMaster="select MeritStartDate, MeritEndDate, MeritFeeAmount from CtMeritFeeMaster where SnNo='$sel_session' and CfCoId='$AppliedCourse' and CfBrId='$AppliedBranch' and CgStat like 
                    '%$PipeClgStat%' and MeritStuType='$SingleCatId' and MeritDtType='$CutOffDateType' and EntryStat='1' order by MeritFeesId desc limit 1";
                    $ResCetFeesMaster=fexecute($SqlCetFeesMaster);
                    $GetFeesMaster=farray_fetch($ResCetFeesMaster);
                    $CountData=fnum_rows($ResCetFeesMaster);
                    extract($GetFeesMaster);
 
                ?>
                <tr>
                    <td style="text-align:center"><? echo ++$Count; ?></td>
                    <td style="text-align:left"><? echo $SingleCatName; ?></td>
                    <td style="text-align:center"><input type='date' <? if($CountData=='0' and $CateIndex=='0'){?> onchange="date1(this.value);" <? }?> name='StartDate[]' id='StartDate[]' class="a" value='<? echo $MeritStartDate; ?>'></td>
                    <td style="text-align:center"><input type='date' name='EndDate[]' id='EndDate[]' <? if($CountData=='0' and $CateIndex=='0'){?> onchange="date2(this.value);" <? }?> class="b" value='<? echo $MeritEndDate; ?>'></td>
                    <td style="text-align:center"><input type='text' name='Amount[]' id='Amount[]' value='<? echo $MeritFeeAmount; ?>'></td>
                </tr>
                <input type='hidden' name='ArrCatId[]' id='ArrCatId[]' value='<? echo $SingleCatId; ?>'>
                <?
                }
                ?>
            </tbody>
        </table>
<!--     </div>
</div> -->