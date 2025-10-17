<?
$SqlPreAdmSnCalChild="SELECT SnCalForId,SnCalAdmEndDt,SnCalAdmFrmDt,SnCalDtType FROM `PreAdmSnCalChild` where SnCalAdmModeId='$AdmModeId' and  SnCalAdmStat='1'  and SnCalSnNo='$sel_session'";
$ResSqlPreAdmSnCalChild=fexecute($SqlPreAdmSnCalChild);
$CalRows=mysqli_num_rows($ResSqlPreAdmSnCalChild);
if($CalRows > 0){ $mode='edit';} else{ $mode='fresh';}
unset($PreAdmSnCalChildData);
while($SnCalChild=farray_fetch($ResSqlPreAdmSnCalChild))
{
    extract($SnCalChild);
   $PreAdmSnCalChildData[]="*".$SnCalForId."*".$SnCalDtType."*".$SnCalAdmFrmDt."*".$SnCalAdmEndDt."*";
}

$Sqlcodes="SELECT CdDesc,CdId FROM `codes` WHERE `CdType`='FFD' order by CdSeq";
$ResSqlcodes=fexecute($Sqlcodes);
unset($ArrCdDesc);  unset($ArrCdId);
while($DataCodes=farray_fetch($ResSqlcodes))
{
    extract($DataCodes);
    $ArrCdDesc[]=$CdDesc;
    $ArrCdId[]=$CdId;
    ?><input type="hidden" name="ArrCdId[]" id="ArrCdId" value="<? echo $CdId;?>"> <?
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
            <th style="text-align:center" rowspan="2">Sr No. </th>
            <th style="text-align:left;padding-left:15px !important ;" rowspan="2">Session Calendar Type</th>
            <?foreach($ArrCdDesc as $Desc)
            {
                ?><th style="text-align:center" colspan="2"> <? echo $Desc;?> </th><?
            }?>
        </tr>
        <tr>
            <?foreach($ArrCdDesc as $Desc)
            {
                ?>
                <th style="text-align:center">Start Date</th>
                <th style="text-align:center">End Date</th>
                <?
            }?>
        </tr>
    </thead>
    <tbody>
    <?
        $C=1;
        $SqlPreAdmSnCalMaster="SELECT PreAdmSnCalId,PreAdmSnCalName FROM `PreAdmSnCalMaster` where PreAdmSnCalFor like '%|$AdmModeType|%' order by PreAdmSnCalSeq";
        $ResPreAdmSnCalMaster=fexecute($SqlPreAdmSnCalMaster);
        while($DataAdmsnSnCal=farray_fetch($ResPreAdmSnCalMaster))
        {
            extract($DataAdmsnSnCal); ?>
            <tr>
                <td align="center"> <? echo $C++;?></td>
                <td style="padding-left:15px !important ;"> <?echo $PreAdmSnCalName;?></td>
                
                <?foreach($ArrCdId as $CdId)
                {
                    $StartDate='';
                    $EndDate='';
                    foreach($PreAdmSnCalChildData as $AdmSnCalChildData )
                    {
                        $ArrAdmSnCalChildData=array_filter(explode('*',$AdmSnCalChildData));
                        if($ArrAdmSnCalChildData[1]==$PreAdmSnCalId and $ArrAdmSnCalChildData[2]==$CdId)
                        {
                            $StartDate=$ArrAdmSnCalChildData[3];
                            $EndDate=$ArrAdmSnCalChildData[4];
                        }
                    }
                    ?>
                    <td align="center">
                        <input type='date' name='StrtDt<? echo $PreAdmSnCalId."_".$CdId?>'  value='<? echo $StartDate; ?>' > 
                        <input type="hidden" name="HidStrtDt<? echo $PreAdmSnCalId."_".$CdId?>" value="<? echo $StartDate;?>">

                    </td>
                    <td align="center">
                        <input type='date' name='EndDt<? echo $PreAdmSnCalId."_".$CdId?>'  value='<? echo $EndDate; ?>' > 
                        <input type="hidden" name="HiddEndDt<? echo $PreAdmSnCalId."_".$CdId?>" value="<? echo $EndDate;?>">

                    </td>
                    <?
                }?>
            </tr>
            <input type="hidden" name="ArrPreAdmSnCalId[]" id="ArrPreAdmSnCalId" value="<? echo $PreAdmSnCalId;?>">
               
            <?
        }?>
         <input type="hidden" name="mode" id="mode" value="<? echo $mode;?>">
            
    </tbody>
</table>