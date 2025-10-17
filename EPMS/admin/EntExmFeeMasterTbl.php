<?
if($ActionTyp=='2')
{
    $UpdCondi=" and FeeConfCoId='$sel_course' " ;
}
else{
    $UpdCondi=" and FeeConfCoId='0' " ;
}
$mode='fresh';
$SqlPreAdmFeeConfig="SELECT FeeConfDtType,FeeConfFor,FeeConfAmount1,FeeConfAmount2 FROM `PreAdmFeeConfig` where FeeConfAdmModeId='$AdmModeId' and  FeeConfStat='1'  and FeeConfSnNo='$sel_session' $UpdCondi";
$ResSqlPreAdmFeeConfig=fexecute($SqlPreAdmFeeConfig);
$FeeRows=mysqli_num_rows($ResSqlPreAdmFeeConfig);
if($FeeRows > 0){ $mode='edit';} else{ $mode='fresh';}
unset($PreAdmFeeConfigData);
while($FeeConfigData=farray_fetch($ResSqlPreAdmFeeConfig))
{
    extract($FeeConfigData);
   $PreAdmFeeConfigData[]="*".$FeeConfFor."*".$FeeConfDtType."*".$FeeConfAmount1."*".$FeeConfAmount2."*";
}




$Sqlcodes="SELECT CdDesc,CdId FROM `codes` WHERE `CdType`='FFD' order by CdSeq";
$ResSqlcodes=fexecute($Sqlcodes);
unset($ArrCdDesc);  unset($ArrCdId);
while($DataCodes=farray_fetch($ResSqlcodes))
{
    extract($DataCodes);
    $ArrCdDesc[]=$CdDesc;
    $ArrCdId[]=$CdId;
    ?><input type="hidden" name="ArrCdId[]" id="ArrCdId[]" value="<? echo $CdId;?>"> <?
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
<table id="myTable" class="table table-hover">
    <thead>
        <tr>
            <th nowarap style="text-align:center" rowspan="2">Sr No.</th>
            <th nowarap style="text-align:left;padding-left:15px !important ;" rowspan="2">Category Name</th>
            <?foreach($ArrCdDesc as $Desc)
            {
                ?><th nowarap style="text-align:center" colspan="2"> <? echo $Desc;?> </th><?
            }?>
        </tr>
        <tr>
            <?foreach($ArrCdDesc as $Desc)
            {
                ?>
                <th nowarap style="text-align:center">First Time Amount</th>
                <th nowarap style="text-align:center">After First Time Amount</th>
                <?
            }?>
        </tr>
    </thead>
    <tbody>
    <?
        $C=1;
        $SqlPreAdmSnCalMaster="SELECT CatId, CatCode, CatName FROM `CtCatMaster` where IsAdmCate='1' and PCatId='0' order by CatSeq";
        $ResPreAdmSnCalMaster=fexecute($SqlPreAdmSnCalMaster);
        while($DataAdmsnSnCal=farray_fetch($ResPreAdmSnCalMaster))
        {
            extract($DataAdmsnSnCal); ?>
            <tr>
                <td align="center"> <? echo $C++;?></td>
                <td style="padding-left:15px !important ;"> <?echo $CatCode." - ".$CatName;?></td>
                
                <?foreach($ArrCdId as $CdId)
                {
                    $Amount1='';
                    $Amount2='';
                    foreach($PreAdmFeeConfigData as $FeeConfig )
                    {
                        $ArrFeeConfig=array_filter(explode('*',$FeeConfig));
                        if($ArrFeeConfig[1]==$CatId and $ArrFeeConfig[2]==$CdId)
                        {
                            $Amount1=$ArrFeeConfig[3];
                            $Amount2=$ArrFeeConfig[4];
                        }
                    }
                    ?>
                    <td align="center">
                        <input type='number' name='AMT1_<? echo $CatId."_".$CdId?>' id='AMT1_<? echo $CatId."_".$CdId?>' value="<? echo $Amount1;?>" > 
                        <input type='hidden' name='HidAMT1_<? echo $CatId."_".$CdId?>' id='HidAMT1_<? echo $CatId."_".$CdId?>' value="<? echo $Amount1;?>" > 
                    </td>
                    <td align="center">
                        <input type='number' name='AMT2_<? echo $CatId."_".$CdId?>' id='AMT2_<? echo $CatId."_".$CdId?>' value="<? echo $Amount2;?>"> 
                        <input type='hidden' name='HidAMT2_<? echo $CatId."_".$CdId?>' id='HidAMT2_<? echo $CatId."_".$CdId?>' value="<? echo $Amount2;?>"> 
                    </td>
                    <?
                }?>
            </tr>
            <input type="hidden" name="ArrCatId[]" id="ArrCatId[]" value="<? echo $CatId;?>">
            <?
        }?>
        <tr>
            <td align="center"> <? echo $C++;?></td>
            <td style="padding-left:15px !important ;"> PWD- Physical Handicap</td>
            <?foreach($ArrCdId as $CdId)
            {
                $Amount1='';
                $Amount2='';
                foreach($PreAdmFeeConfigData as $FeeConfig )
                {
                    $ArrFeeConfig=array_filter(explode('*',$FeeConfig));
                    if($ArrFeeConfig[1]=='-11' and $ArrFeeConfig[2]==$CdId)
                    {
                        $Amount1=$ArrFeeConfig[3];
                        $Amount2=$ArrFeeConfig[4];
                    }
                }
                ?>
                <td align="center">
                    <input type='number' name='AMT1_<? echo "-11_".$CdId?>' id='AMT1_<? echo "-11_".$CdId?>' value="<? echo $Amount1;?>" > 
                    <input type='hidden' name='HidAMT1_<? echo "-11_".$CdId?>' id='HidAMT1_<? echo "_".$CdId?>' value="<? echo $Amount1;?>" > 
                </td>
                <td align="center">
                    <input type='number' name='AMT2_<? echo "-11_".$CdId?>' id='AMT2_<? echo "-11_".$CdId?>' value="<? echo $Amount2;?>"> 
                    <input type='hidden' name='HidAMT2_<? echo "-11_".$CdId?>' id='HidAMT2_<? echo "-11_".$CdId?>' value="<? echo $Amount2;?>"> 
                </td>
                <?
            }?>
        </tr>
        <input type="hidden" name="ArrCatId[]" id="ArrCatId[]" value="-11">
         <input type="hidden" name="mode" id="mode" value="<? echo $mode;?>">
            
    </tbody>
</table>