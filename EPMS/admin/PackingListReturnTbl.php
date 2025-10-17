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
$BundleSize="select * from codes where CdType='BundleSize' order by CdSeq";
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
            <th style="text-align: center">#</th>
            <th style="text-align: center">Used Paper</th>
            <th style="text-align: center">Unused Paper</th>
            <th style="text-align: center">From SrNo</th>
            <th style="text-align: center">To SrNo</th>
        </tr>
    </thead>
    <tbody>
    <?
        if (EXM_TIME_TBL_MODE=='Traditional') 
        {
            include("PackingListReturnTraditional.php"); 
        }
        else
        {
            include("PackingListReturnSrNo.php");
        }   
        ?>
    </tbody>
</table>
