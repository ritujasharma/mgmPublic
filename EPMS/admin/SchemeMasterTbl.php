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
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<div class="col-md-12" id="abc"> 
    <div class="col-md-12 col-md-offset-0 table-responsive" style="border:0px;">
        <table id="myTable" class="table table-hover">
            <thead>
                <tr>
                    <th width="05%" style="text-align:center">Sr No.</th>
                    <th width="15%">Scheme Name</th>
                    <th width="10%">Scheme Marks</th>
                    <th width="10%">Total Hours</th>
                    <th width="10%" style="text-align:center">Action</th>
                </tr>
            </thead>
            <tbody>
            <?php
                $SqlScheme="select scheme_id, scheme_name, total_marks,total_hrs from `scheme_master`"; 
                $ResScheme=fexecute($SqlScheme);
                $count=0;
                while($DataScheme=farray_fetch($ResScheme))
                {
                    extract($DataScheme);
                    $get_assign_stat=get_val("select count(*) as cnt2 from OeAsgnSchm where SchemeId='$scheme_id' limit 1","cnt2");
                    if($get_assign_stat>0)
                    {
                        $disabled='class="disabled" style="color:black"';
                        $Onclick="Disable";
                    }
                    else
                    {
                        $disabled='style="color:green"';
                        $Onclick="UnDisable";
                    }
                    if ($total_hrs=='') // yogeeraj for update total hrs
                    {
                       $DisTotHrs="";
                       $OnclickToHrs="UnDisable";
                    }
                    elseif($total_hrs!='') 
                    {
                       $DisTotHrs='class="disabled" style="color:black"';
                       $OnclickToHrs="Disable";
                    } // end
                    ?>
                    <tr>
                        <td style="text-align:center"><?echo ++$count;?></td>
                        <td><?echo $scheme_name;?></td>
                        <td><?echo $total_marks;?></td>
                        <td><?echo $total_hrs;?></td>
                        <td style="text-align:center"><b>
                        <a href="#" <? echo $DisTotHrs; //$disabled;?> <?if($OnclickToHrs!='Disable'){?> onclick='return ajax_combo3("SchemeMasterSave.php","#SchemeMaster","#ShowScheme","",".body_overlay","EditScheme","<? echo $scheme_id; ?>");' <? } ?> >Edit</a> <!-- above comment for update total hrs after update total hrs remove comment -->
                            <? echo " <b>|</b> ";?>
                            <a href="#" <? echo $disabled;?> <?if($Onclick!='Disable'){?> onclick='return ajax_combo3("SchemeMasterSave.php","#SchemeMaster","#ShowScheme","",".body_overlay","DeleteScheme","<? echo $scheme_id; ?>");' <? } ?>  >Delete</a>
                            <? echo " <b>|</b> ";?>
                            <a <?php if($Onclick!='Disable'){ ?> href="SchemeDefinition.php?SchemeId=<?php echo base64_encode($scheme_id);?>" <? } ?> <? echo $disabled;?> >Configure</a>
                            <? echo " <b>|</b> ";?>
                            <a href="print_scheme.php?schm_id=<?php echo base64_encode($scheme_id);?>" target="_blank" style="color:green">Print</a></b>
                        </td>
                    </tr>
                    <?
                }
                if($count==0)
                {
                    ?>
                    <tr>
                        <td style="text-align:center;color:red" colspan="4">No Records Found...!</td>
                    </tr>
                    <?php
                }
            ?>
            </tbody>
        </table>
    </div>
</div>
