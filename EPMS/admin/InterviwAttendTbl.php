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
<div id="abc">
    <table id="myTable" class="table table-hover">
        <thead>
            <tr>
                <th width="05%">Sr. No.</th>
                <th style="text-align:left;"  width="30%">Full Name</th>
                <th style="text-align:left;"  width="05%">Gender</th>
                <th style="text-align:Center;"  width="09%">Mob No.</th>
                <th style="text-align:left;"  width="17%">Email Id</th>
                <th style="text-align:Center" width="12%">Aadhar No.</th>
                <th style="text-align:center" width="12%">PAN No.</th>
                <th style="text-align:center" width="10%"><input type="button" style="width:100px;" id="toggle" value="Select All" class="btn btn-primary btn-xs" onClick="do_this()" /></th>
            </tr>
        </thead>
        <tbody>
        <?
            $RecId=get_val("select RecId from CtRecruitMaster where SnNo='$sel_session' and CgId='$CgId' and DeptId='$DeptId' and DesigId='$DesigId' and DeptLvlId='$DeptLvlId' and DeptId='$DeptId' and EsId='$EsId' and IntrvDt='$IntrvDt' limit 1","RecId");
            $SqlCand="select * from " . TABLE_INTRVW_CAND . " where RecId='$RecId'"; 
            $ResCand=fexecute($SqlCand);
            $count=0;
            while($DataCand=farray_fetch($ResCand))
            {
                extract($DataCand);
                ++$count;
                if($Gender=='M'){ $Gender='Male';}
                if($Gender=='F'){ $Gender='Female';}
                if($Gender=='T'){ $Gender='Transgender';}
        ?>
            <tr>
                <td style="text-align:left;" width="05%"><? echo $count;?></td>
                <td style="text-align:left;" width="30%"><? echo $FirstName." ".$MidName." ".$LastName." ".$MothName;?></td>
                <td style="text-align:left" width="05%"><? echo $Gender;?></td>
                <td style="text-align:Center;"  width="09%"><? echo $MobNo;?></td>
                <td style="text-align:left"  width="17%"><? echo $EmailId;?></td>
                <td style="text-align:Center;"  width="12%"><? echo $AdhaarNo;?></td>
                <td style="text-align:center" width="12%"><? echo $PanNo;?></td>
                <td style="text-align:center" width="10%">
            <input type="checkbox" name="AttendStat[]" id="AttendStat[]" value="<? echo $CandId; ?>" <? if($AttendStat=='Y'){ ?> checked <? } ?> >
                </td>
                <input type="hidden" name="AllCand[]" id="AllCand[]" value="<? echo $CandId; ?>">
            </tr>
        <?
            }?>
            </tbody>
    </table>
            <?if($count==0)
            {
        ?>
            <div style="text-align:center;color:red" colspan="4">No Records Found...!</div>
        <?
            }
        ?>
</div>

<? if($count!=0) { ?>
<div class="col-md-1 col-md-offset-5">
    <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" style="width:100%;" onclick='ajax_combo3("IntrviwAttendSave.php","#ApprovAdvt","#ApprovAdvtDisplay","",".body_overlay","SaveAttend")' />
</div>
<div class="col-md-1">
    <button style="width:100%;" class="btn btn-danger btn-sm" type="button" name="BtnBack" onclick="window.location.assign('ApprovAdvtList.php');">Back</button>
</div>
        <? } ?>
