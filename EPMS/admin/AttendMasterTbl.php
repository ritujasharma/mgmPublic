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
<!-- <div class="col-md-12" id="abc">
    <div class="col-md-10 col-md-offset-1"> -->
        <table id="myTable" class="table table-hover abc">
            <thead>
                <tr>
                    <th width="05%" style="text-align:center">No.</th>
                    <th width="35%" >Subject Name</th>
                    <?
                    if($AtndLevel=='2'){?>
                        <th  style="text-align:center">Subject Attendance (%)</th>
                        <th  style="text-align:center">IA Aggregate (%)</th>
                    <?}
                    elseif($AtndLevel=='3')
                    {?>
                        <th  style="text-align:center">Theory Attendance (%)</th>
                        <th  style="text-align:center">Practical Attendance (%)</th>
                        <th  style="text-align:center">IA Aggregate (%)</th>
                    <?}
                    elseif($AtndLevel=='4')
                    {?>
                        <th  style="text-align:center">Theory Attendance (%)</th>
                        <th  style="text-align:center">Practical Attendance (%)</th>
                        <th  style="text-align:center">Theory IA (%)</th>
                        <th  style="text-align:center">Practical IA (%)</th>
                    <?}
                    elseif($AtndLevel=='5'){?>
                        <th  style="text-align:center">Subject Attendance (%)</th>
                        <th  style="text-align:center">Theory IA (%)</th>
                        <th  style="text-align:center">Practical IA (%)</th>
                    <?}
                    elseif($AtndLevel=='6'){?>
                        <th  style="text-align:center">Subject Attendance (%)</th>
                        <th  style="text-align:center">Theory IA (%)</th>
                        <th  style="text-align:center">Practical IA (%)</th>
                        <th  style="text-align:center">IA Aggregate (%)</th>
                    <?}
                    elseif($AtndLevel=='7'){?>
                        <th  style="text-align:center">Theory Attendance (%)</th>
                        <th  style="text-align:center">Practical Attendance (%)</th>
                        <th  style="text-align:center">Theory IA (%)</th>
                        <th  style="text-align:center">Practical IA (%)</th>
                        <th  style="text-align:center">IA Aggregate (%)</th>
                    <?}
                    ?>
                </tr>
            </thead>
            <tbody>
            <?
                $SqlHeads="select EsId, EsName from ExamSub where EsEmId='$EmId' and EsType='S' and EntryStat='1'"; // and CfCoreSub='N'
                $ResHeads=fexecute($SqlHeads);
                while($DataHeads=farray_fetch($ResHeads))
                {
                    extract($DataHeads);
                    if($AtndLevel=='2'){
                        $SubAttend=get_val("select AssesVal from CtAttendMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$EsId' and AssesCrit='SUB' and CritLevel='$AtndLevel' limit 1","AssesVal");
                        $IntAsses=get_val("select AssesVal from CtAttendMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$EsId' and AssesCrit='IA' and CritLevel='$AtndLevel' limit 1","AssesVal");
                    }
                    elseif($AtndLevel=='3')
                    {
                        $ThAttend=get_val("select AssesVal from CtAttendMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$EsId' and AssesCrit='TH' and CritLevel='$AtndLevel' limit 1","AssesVal");
                        $PrAttend=get_val("select AssesVal from CtAttendMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$EsId' and AssesCrit='PR' and CritLevel='$AtndLevel' limit 1","AssesVal");
                        $IntAsses=get_val("select AssesVal from CtAttendMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$EsId' and AssesCrit='IA' and CritLevel='$AtndLevel' limit 1","AssesVal");
                    }
                    if($AtndLevel=='4')
                    {
                        $ThAttend=get_val("select AssesVal from CtAttendMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$EsId' and AssesCrit='TH' and CritLevel='$AtndLevel' limit 1","AssesVal");
                        $PrAttend=get_val("select AssesVal from CtAttendMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$EsId' and AssesCrit='PR' and CritLevel='$AtndLevel' limit 1","AssesVal");
                        $IntAssesTh=get_val("select AssesVal from CtAttendMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$EsId' and AssesCrit='IA-TH' and CritLevel='$AtndLevel' limit 1","AssesVal");
                        $IntAssesPr=get_val("select AssesVal from CtAttendMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$EsId' and AssesCrit='IA-PR' and CritLevel='$AtndLevel' limit 1","AssesVal");
                    }
                    elseif($AtndLevel=='5')
                    {
                        $SubAttend=get_val("select AssesVal from CtAttendMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$EsId' and AssesCrit='SUB' and CritLevel='$AtndLevel' limit 1","AssesVal");
                        $IntAssesTh=get_val("select AssesVal from CtAttendMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$EsId' and AssesCrit='IA-TH' and CritLevel='$AtndLevel' limit 1","AssesVal");
                        $IntAssesPr=get_val("select AssesVal from CtAttendMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$EsId' and AssesCrit='IA-PR' and CritLevel='$AtndLevel' limit 1","AssesVal");
                    }
                    elseif($AtndLevel=='6')
                    {
                        $SubAttend=get_val("select AssesVal from CtAttendMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$EsId' and AssesCrit='SUB' and CritLevel='$AtndLevel' limit 1","AssesVal");
                        $IntAssesTh=get_val("select AssesVal from CtAttendMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$EsId' and AssesCrit='IA-TH' and CritLevel='$AtndLevel' limit 1","AssesVal");
                        $IntAssesPr=get_val("select AssesVal from CtAttendMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$EsId' and AssesCrit='IA-PR' and CritLevel='$AtndLevel' limit 1","AssesVal");
                        $IntAsses=get_val("select AssesVal from CtAttendMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$EsId' and AssesCrit='IA' and CritLevel='$AtndLevel' limit 1","AssesVal");
                    }
                    if($AtndLevel=='7')
                    {
                        $ThAttend=get_val("select AssesVal from CtAttendMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$EsId' and AssesCrit='TH' and CritLevel='$AtndLevel' limit 1","AssesVal");
                        $PrAttend=get_val("select AssesVal from CtAttendMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$EsId' and AssesCrit='PR' and CritLevel='$AtndLevel' limit 1","AssesVal");
                        $IntAssesTh=get_val("select AssesVal from CtAttendMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$EsId' and AssesCrit='IA-TH' and CritLevel='$AtndLevel' limit 1","AssesVal");
                        $IntAssesPr=get_val("select AssesVal from CtAttendMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$EsId' and AssesCrit='IA-PR' and CritLevel='$AtndLevel' limit 1","AssesVal");
                        $IntAsses=get_val("select AssesVal from CtAttendMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$EsId' and AssesCrit='IA' and CritLevel='$AtndLevel' limit 1","AssesVal");
                    }
                    ?>
                    <tr>
                        <td style="text-align:center"><? echo ++$count;?></td>
                        <td><? echo $EsName;?></td>
                        <? if($AtndLevel=='2')
                        {?>
                        <td style="text-align:center"><input type="number" size="10" name="SUB_<? echo $EsId;?>" id="SUB_<? echo $EsId;?>" value="<? echo $SubAttend; ?>" ></td>
                        <td style="text-align:center"><input type="number" size="10" name="IA_<? echo $EsId;?>" id="IA_<? echo $EsId;?>" value="<? echo $IntAsses; ?>" ></td>
                        <? }
                        elseif($AtndLevel=='3')
                        { ?>
                        <td style="text-align:center"><input type="number" size="10" name="TH_<? echo $EsId;?>" id="TH_<? echo $EsId;?>" value="<? echo $ThAttend; ?>" ></td>
                        <td style="text-align:center"><input type="number" size="10" name="PR_<? echo $EsId;?>" id="PR_<? echo $EsId;?>" value="<? echo $PrAttend; ?>" ></td>
                        <td style="text-align:center"><input type="number" size="10" name="IA_<? echo $EsId;?>" id="IA_<? echo $EsId;?>" value="<? echo $IntAsses; ?>" ></td>
                        <? }
                        elseif($AtndLevel=='4')
                        {?>
                        <td style="text-align:center"><input type="number" size="10" name="TH_<? echo $EsId;?>" id="TH_<? echo $EsId;?>" value="<? echo $ThAttend; ?>" ></td>
                        <td style="text-align:center"><input type="number" size="10" name="PR_<? echo $EsId;?>" id="PR_<? echo $EsId;?>" value="<? echo $PrAttend; ?>" ></td>
                        <td style="text-align:center"><input type="number" size="10" name="IA_TH_<? echo $EsId;?>" id="IA_TH_<? echo $EsId;?>" value="<? echo $IntAssesTh; ?>" ></td>
                        <td style="text-align:center"><input type="number" size="10" name="IA_PR_<? echo $EsId;?>" id="IA_PR_<? echo $EsId;?>" value="<? echo $IntAssesPr; ?>" ></td>    
                        <?}
                        elseif($AtndLevel=='5')
                        {?>
                        <td style="text-align:center"><input type="number" size="10" name="SUB_<? echo $EsId;?>" id="SUB_<? echo $EsId;?>" value="<? echo $SubAttend; ?>" ></td>
                        <td style="text-align:center"><input type="number" size="10" name="IA_TH_<? echo $EsId;?>" id="IA_TH_<? echo $EsId;?>" value="<? echo $IntAssesTh; ?>" ></td>
                        <td style="text-align:center"><input type="number" size="10" name="IA_PR_<? echo $EsId;?>" id="IA_PR_<? echo $EsId;?>" value="<? echo $IntAssesPr; ?>" ></td>
                        <?}
                        elseif($AtndLevel=='6')
                        {?>
                        <td style="text-align:center"><input type="number" size="10" name="SUB_<? echo $EsId;?>" id="SUB_<? echo $EsId;?>" value="<? echo $SubAttend; ?>" ></td>
                        <td style="text-align:center"><input type="number" size="10" name="IA_TH_<? echo $EsId;?>" id="IA_TH_<? echo $EsId;?>" value="<? echo $IntAssesTh; ?>" ></td>
                        <td style="text-align:center"><input type="number" size="10" name="IA_PR_<? echo $EsId;?>" id="IA_PR_<? echo $EsId;?>" value="<? echo $IntAssesPr; ?>" ></td>
                        <td style="text-align:center"><input type="number" size="10" name="IA_<? echo $EsId;?>" id="IA_<? echo $EsId;?>" value="<? echo $IntAsses; ?>" ></td>
                        <?}
                        elseif($AtndLevel=='7')
                        {?>
                        <td style="text-align:center"><input type="number" size="10" name="TH_<? echo $EsId;?>" id="TH_<? echo $EsId;?>" value="<? echo $ThAttend; ?>" ></td>
                        <td style="text-align:center"><input type="number" size="10" name="PR_<? echo $EsId;?>" id="PR_<? echo $EsId;?>" value="<? echo $PrAttend; ?>" ></td>
                        <td style="text-align:center"><input type="number" size="10" name="IA_TH_<? echo $EsId;?>" id="IA_TH_<? echo $EsId;?>" value="<? echo $IntAssesTh; ?>" ></td>
                        <td style="text-align:center"><input type="number" size="10" name="IA_PR_<? echo $EsId;?>" id="IA_PR_<? echo $EsId;?>" value="<? echo $IntAssesPr; ?>" ></td>
                        <td style="text-align:center"><input type="number" size="10" name="IA_<? echo $EsId;?>" id="IA_<? echo $EsId;?>" value="<? echo $IntAsses; ?>" ></td>
                        <?}?>
                        <input type="hidden" name="HidEsId[]" id="HidEsId[]" value="<? echo $EsId;?>">
                    </tr>
                    <?
                }
            ?>
            </tbody>
        </table>
<!--</div>
</div> -->
<?
$CondEmId=$EmId;
unset($HeadsType);
$SnSrNo=GetSnSrNo($SnNo);
$AllEsId=GetEsId($CondEmId,$Format);
$ExmSrNo=GetExmSrNo($ExmId);
foreach($AllEsId as $key => $value)
{
    //bringing heads for which attendance is entered
    $RecentExmId=get_val("select ExmId from CtAttendMaster where EmId='$CondEmId' and ExmSrNo<='$ExmSrNo' order by AtndId desc limit 1","ExmId");
    $SqlAttendHead="select AssesCrit, AssesVal from CtAttendMaster where ExmId<='$RecentExmId' and EmId='$CondEmId' and EsId='$value' and AssesCrit IN ('IA','IA-TH','IA-PR')";
    $ResAttendHead=fexecute($SqlAttendHead);
    while($DataAttendHead=farray_fetch($ResAttendHead))
    {
        extract($DataAttendHead);
        $HeadsType[]=$AssesCrit;
        $HeadEsIds[]=$value;
        $HeadAssesVal[]=$AssesVal;
    }
}

$GetCrit=get_val("select AtndId from CtAttendMaster where ExmSrNo>='$ExmSrNo' and EmId='$CondEmId' and AssesCrit IN ('IA','IA-TH','IA-PR') limit 1","AtndId");
if($GetCrit!='')
{
    ?><script>//$("#BtnSave").hide();</script><?php
}
?>