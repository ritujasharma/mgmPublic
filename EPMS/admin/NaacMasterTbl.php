<style>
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
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<table id="myTable" class="table table-hover">
 <thead>
	<tr>
		<th  style="text-align:center">Sr No.</th>
		<th>Academic Year</th>
		<th>NAAC Code</th>
		<th>NAAC Description</th>
		<th style="text-align:center">Action</th>
	</tr>
</thead>
<tbody>
    <?
    $Cond="";
    if($sel_session!='')
    {
        $Cond=" and NMSnNo='$sel_session'";
    }
   
    $SqlNaacMaster="select * from NaacMaster where NMStat='1' $Cond";
    $Result=fexecute($SqlNaacMaster);
    while($GetResult=farray_fetch($Result))
    {
        extract($GetResult);
        $SnName=GetSnName($NMSnNo);
        ?>
        <tr>
            <td align="center"><?echo ++$Count;?></td>
            <td><?echo $SnName;?></td>
            <td><?echo $NMCode;?></td>
            <td><?echo $NMDesc;?></td>
            <td style="text-align:center">
                <a href="#" onclick='return ajax_combo3("NaacMasterSave.php","#NaacFrm","#ShowTbl","",".body_overlay","EditNaac","<? echo $NMId; ?>")'><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:18px;"></i></a>
                <b>|</b>
                <a href="#" onclick='return ajax_combo3("NaacMasterSave.php","#NaacFrm","#ShowTbl","",".body_overlay","DltNaac","<? echo $NMId; ?>")'><i class="fa fa-trash-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a>
            </td>
        </tr>
        <?
    }
    ?>
</tbody>
</table>