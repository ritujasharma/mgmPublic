<?
$SqlAdmModePref="SELECT PrefAdmCgId, PrefAdmIntake FROM `AdmModePref` where  PrefSnNo='$sel_session' and PrefAdmMode='$AdmModeType' and PrefAdmModeId='$AdmModeId' and PrefAdmBrId='$sel_branch'  and PrefAdmCoId='$sel_course' and PrefAdmEmSrNo='$AdmEmSrNo' and PrefAdmStat='1'";
$ResAdmModePref=fexecute($SqlAdmModePref);
$NUmRows=mysqli_num_rows($ResAdmModePref);
if($NUmRows > 0)
{
    $mode='edit';
}
else 
{
    $mode='fresh';
}
$SlecClgIntake=array();
unset($SelectedCgId);
unset($ArrChkLog);
while($AdmData=farray_fetch($ResAdmModePref))
{
    extract($AdmData);
    $SelectedCgId[]=$PrefAdmCgId;
    $SlecClgIntake[$PrefAdmCgId]=$PrefAdmIntake;
    $ArrChkLog[$PrefAdmCgId]=get_val("SELECT StudPreStudId FROM `PreAdmStudPref` where StudPrefSnNo='$sel_session' and StudPrefAdmMode='$AdmModeType' and StudPrefAdmModeId='$AdmModeId' and StudPrefCoId='$sel_course' and StudPrefBrId='$sel_branch' and StudPrefCgId='$PrefAdmCgId' and  StudPrefStat='1' and EntryStat='E' limit 1 ","StudPreStudId");
}
$ImpSelectedCgId='"'.implode('","',$SelectedCgId).'"';


?>
<style type="text/css">
    table thead tr {
		background-color:#d8d6d4;
	}
	table thead th {
		font-size:10px;
		padding:3px !important;
		padding-left:05px !important;
	}
	table tbody td {
		font-size:11px;
		padding:2px !important;
		padding-left:05px !important;
	}
    </style>
<div class="container-fluid" id="abc">
<div class="row">
<table class="table table-bordered table-hover" >
    <thead>
        <tr>
            <th style="text-align:center">Sr No.</th>
            <th style="text-align:center">Action</th>
            <th style="text-align:center">Intake</th>
            <th style="text-align:center">Total Intake</th>
            <th>College Name</th>
        </tr>
    </thead>
    <tbody>
        <?$C=1;
        if(!empty($sel_branch) and !empty($AdmEmSrNo))
        {
            $SqlCoColleges="SELECT c.CgId,c.CgName,cc.Intake FROM `cocolleges` as cc join Colleges as c on c.CgId=cc.CfCgId where SnNo='$sel_session' and CfCoId='$sel_course' and CfBrId='$sel_branch' and CfLevelId='$AdmModeLevel' and cc.EntryStat='1' and c.EntryStat='1' and CfIntkLvl='2'";
            $ResCoCollege=fexecute($SqlCoColleges);
            $Count=mysqli_num_rows($ResCoCollege);
            if($Count > 0)
            {
                while($CocollegesData=farray_fetch($ResCoCollege))
                {
                    extract($CocollegesData);
                    $ChkLog=$ArrChkLog[$CgId];
                    $ClgIntake='';
                    $ClgIntake=$SlecClgIntake[$CgId];
                    ?>
                    <tr>
                        <td align="center" width='5%'><? echo $C++;?></td>
                        <td align="center" width='5%'>
                            <?if(empty($ChkLog))
                            {?>
                                <input type="checkbox" name="ActionChk[]" id="ActionChk_<?echo $CgId;?>" value="<? echo $CgId;?>" onclick="return checkthis('ActionChk_<?echo $CgId;?>', 'PrefAdmIntake_<?echo $CgId;?>')"  > 
                                
                                <input type="hidden" name="ArrCgId[]" id="ArrCgId" value="<? echo $CgId;?>">
                                <input type="hidden" name="ArrCgIntake[<? echo $CgId;?>]" id="ArrCgIntake" value="<? echo $Intake;?>"  >
                                <?
                            }?>
                        </td>
                        <td align="center" width="8%"> 
                            <input type="number" name="PrefAdmIntake[<? echo $CgId;?>]" id="PrefAdmIntake_<?echo $CgId;?>" >
                        </td>
                        <td align="center" width="8%" style="padding-left:15px;"><?echo $Intake;?></td>
                        <td align="left"><?echo $CgName;?></td>
                    </tr>

                    
                    <script>
                        $('#PrefAdmIntake_<?echo $CgId;?>').val('<?echo $ClgIntake;?>');
                        $('#ActionChk_<?echo $CgId;?>').val([<?echo $ImpSelectedCgId;?>]);
                    </script>
                    <?
                    if(!empty($ChkLog))
                    {?>
                        <script> $('#PrefAdmIntake_<?echo $CgId;?>').prop('disabled',true); </script><?
                    }
                    if(empty($ClgIntake))
                    {?>
                        <script> $('#PrefAdmIntake_<?echo $CgId;?>').prop('disabled',true); </script><?
                    }

                }
            }
            else 
            {
                echo "<tr><td colspan='5' align='center'><span style='color:red;' > No Records </span></td></tr>";
            }
        }?>
        <input type="hidden" name="mode" value="<? echo $mode;?>">
    </tbody>
</table>
</div>
</div>