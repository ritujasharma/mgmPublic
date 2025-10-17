<table id="myTable" class="table table-hover" width="100%">
<thead>
    <tr>
        <th style="text-align:center">No.</th>
       <!--  <th style="text-align:left">Moderation Criteria Name</th> -->
        <th style="text-align:left">From </th>
        <th style="text-align:left">To </th>
        <th style="text-align:center">Action</th>
    </tr>
</thead>
<tbody>
    <?
    $Sql="select * from ModCriteriaChild where ModCriId='$ModCriId' and ModChildStat='1' order by ModFromValue ASC";
    $Res=fexecute($Sql);
    $Count=0;
    while($GetRes=farray_fetch($Res))
    {
        extract($GetRes);
        ?>
        <tr>
            <td style="text-align:center; vertical-align:middle;"><? echo ++$Count; ?></td>
          <!--   <td style="text-align:left; vertical-align:middle;"><? echo $ModCriId; ?></td> -->
            <td style="text-align:left; vertical-align:middle;"><? echo $ModFromValue; ?></td>
            <td style="text-align:left; vertical-align:middle;"><? echo $ModToValue; ?></td>
            <td style="text-align:center; vertical-align:middle;">
                <a href="#" data-toggle="tooltip" title="Edit" data-placement="left" onclick='return ajax_combo3("ConfModCriteriaSave.php","#Configmod","#SaveMessage","",".body_overlay","EditCriteria","<? echo $ModChildId; ?>")'><i class="fa fa-pencil" aria-hidden="true" style="color:green;font-size:15px;"></i></a>
                <b> | </b>
                <a href="#" onclick="return del_ModCriChId(<?echo $ModChildId; ?>);"><i class="fa fa-trash-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a>
            </td>
        </tr>
        <?
    }
    ?>
</tbody>
</table>