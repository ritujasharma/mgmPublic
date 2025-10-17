<style type="text/css">
table tr tr {
background-color:#d8d6d4;
}
table tr th {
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
<script type="text/javascript">
    $(function()
    {
        $('input[class^="TxtInp"]').change(function() 
        {
            var $current = $(this);
            //var $current2 = $('input[class^="TxtToInp"]');
            
            $('input[class^="TxtInp"]').each(function() 
            {   
                if ($current.val()!='') 
                {
                    if (isNaN($current.val())) 
                    {
                        $current.val('');
                        //$current.attr('style','border-color:red;');
                        alert('Please Enter Number...!');
                        return false;
                    }
                    
                    if ($(this).val() == $current.val() && $(this).attr('id') != $current.attr('id'))
                    ///if ($(this).val() >= $current.val() && $(this).val()<= $current2.val())
                    {
                        $current.val('');
                        $current.css('outline','red');
                        alert('Duplicate serial no found!');
                        return false;
                    }
                }
            });
        });
    });
    function CalToSrNo(id,val,res_id) 
    {
        var BffStuCnt = document.getElementById(id).value;
        if(val=='')
        {
            document.getElementById(res_id).value ='';
        }
        else if(BffStuCnt!='' && val!='')
        {
            var result = parseInt(BffStuCnt) + parseInt(val);
            if (!isNaN(result)) 
            {
                document.getElementById(res_id).value = result;
            }
        }
        else
        {}
    }
</script>
<?
$BundleSize="select * from codes where CdType='BundleSize' order by CdSeq DESC";
$ResBunsize=fexecute($BundleSize);
unset($ArrCdId); unset($ArrCdDesc);
while($GetSize=farray_fetch($ResBunsize))
{
    extract($GetSize);
    $ArrCdId[]=$CdId;
    $ArrCdDesc[]=$CdDesc;
?>
    <input type="hidden" name="ArrCdId[]" value="<? echo $CdId; ?>" />
    <input type="hidden" name="ArrCdDesc[]" value="<? echo $CdDesc; ?>" />
<?
}
function CalBuffVal($QpAnsMBuffer,$StudentCount)
{
    $Actcnt=$StudentCount;
    if ($QpAnsMBuffer>0) 
    {
        $Extcnt = round(($QpAnsMBuffer/100)*$StudentCount);
        $Actcnt = $StudentCount + $Extcnt;
    }
    return $Actcnt;
}
function CalculateBunddle($StudentCount,$ArrBunddleSize,$EsId,$Paper)
{
    //$StudentCount = $StudentCount+(int)($StudentCount*(10)/100);

    $MinBunddleSize = end($ArrBunddleSize);

    foreach ($ArrBunddleSize as $key => $BunddleSize) 
    {
        if ($StudentCount>0) 
        {
            if ($key==0) 
            {
                $Quotient = (int)($StudentCount/$BunddleSize);

                $CalVal = $Quotient * $BunddleSize;
                $StudentCount  = $StudentCount - $CalVal;
            }
            else
            {
                $Quotient = (int)($StudentCount/$BunddleSize);

                $CalVal = $Quotient * $BunddleSize;
                $StudentCount  = $StudentCount - $CalVal;

                if ($MinBunddleSize==$BunddleSize) 
                {
                    if ($StudentCount!=0 and $StudentCount<=$MinBunddleSize) 
                    {
                        $Quotient =$Quotient +1;
                    }
                }
                
            }
            $ArrQuotient[$BunddleSize]=$Quotient;
        }
    }
    //print_r($ArrQuotient);

    foreach($ArrBunddleSize as $K => $V)
    {
        if ($ArrQuotient[$V]=="") 
        {
            $ArrQuotient[$V] = 0;
        }
        $ArrQuotient[$V];
    }

    foreach ($ArrQuotient as $Key => $Value) 
    {
    	$BundlWiseCount[] = $Key*$Value;

        $Size=$Key;
        $EsPprId = $EsId."_".$Paper;
        $InpBunddleSize = "B_".$Size."_".$EsId."_".$Paper;
        $OldInpBunddleSize = "OldB_".$Size."_".$EsId."_".$Paper;
        ?>
        <td style="text-align: center">
            <?// echo $Value; ?>
            <input type="text" class="BunddleInput" name="<?echo $InpBunddleSize;?>" value="<? echo $Value; ?>" <?//echo $disabled;?> />
        </td>
        <input type="hidden" name="<?echo $OldInpBunddleSize;?>" value="<? echo $Value; ?>" />
        <?
    }
    $BundlWiseBufferCount = array_sum($BundlWiseCount);
    ?>
    	<input type="hidden" class="BunddleSzInput" id="BunddleBffStudentCount_<?echo $EsPprId;?>" name="BunddleBffStudentCount_<?echo $EsPprId;?>" value="<? echo $BundlWiseBufferCount; ?>" readonly/>
    <?php
}
?>
<table id="myTable" class="table table-hover" width="100%">
    <thead>
        <tr>
            <th  style="text-align: center">Sr No</th>
            <th>Date</th>
            <th style="text-align: center">Time</th>
            <th>Session</th>
            <th>Subject Name</th>
            <th>Paper Name</th>
            <th style="text-align: center">Student Count</th>
            <th style="text-align: center">Buffered Student Count</th>
        <?
            foreach($ArrCdId as $Key=>$SingleVal)
            {
                $Size=$ArrCdDesc[$Key];
        ?>
                <th style="text-align: center"><?echo $Size;?></th>
        <?
            }
        ?>
            <th style="text-align: center">From SrNo</th>
            <th style="text-align: center">To SrNo</th>
        </tr>
    </thead>
    <tbody>
    <?
        if (EXM_TIME_TBL_MODE=='Traditional') 
        {
            include("PackingListTraditional.php"); 
        }
        else
        {
            include("PackingListSrNo.php"); 
        }
    ?>
    </tbody>
</table>
