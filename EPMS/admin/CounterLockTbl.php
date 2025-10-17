<table id="myTable" width="100%" class="table mytable table-hover table-bordered">
<thead>
    <tr>
        <th width="1%" >Sr No</th>
        <th width="4%" style="text-align: left">Counter For</th>
        <th width="4%" >Counter</th>
        <th width="4%"> Counter Lock</th>
    </tr>
</thead>
<tbody>
    <?
    $SqlCounterFor="select CId,CounterFor, Counter, CounterLock from counter where CounterFor in ('StuAppSrNo','EnrollSrNo') and CSnNo!=0";
    $Result=fexecute($SqlCounterFor);
    $Cnt=1;
    unset($ArrCounterfor);
    while($GetResult=farray_fetch($Result))
    {
        extract($GetResult);
        $ArrCounterfor[]=$CounterFor;

        if($CounterLock!=0)
        {
            $A="ReleasLock.php";
           $B="Release";
        }
        ?><tr>
            <td style="text-align: center;"><?echo $Cnt++;?></td>
            <td><?echo $CounterFor;?></td>
            <td style="text-align: center;"><?echo $Counter;?></td>
            <td style="text-align: center;"><?echo $CounterLock;?>
            <?if($CounterLock!=0){?> &nbsp;&nbsp;&nbsp;
            <a href="#" onclick='return ajax_combo3("ReleasLock.php","#myform","#CounterLock","",".body_overlay","Update","<? echo $CId; ?>")'><i class="fa fa-refresh" aria-hidden="true" style="color:black;font-size:18px;"></i></a> Releas the lock
            <? } ?>
            </td>
        </tr>
        <?
    }
    ?>
</tbody>
</table>
<?

?>