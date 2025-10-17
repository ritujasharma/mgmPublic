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
<!-- <div class="col-md-12" id="abc">
    <div class="col-md-12 col-md-offset-0 table-responsive" style="border:0px;"> -->
        <table id="myTable" class="table table-hover">
            <thead>
                <tr>
                    <th  style="text-align:center">Sr No.</th>
                    <th>Quota Name</th>
                    <th style="text-align:center">Quota Code</th>
                    <th style="text-align:center">Sequence</th>
                    <th style="text-align:center">Action</th>
                </tr>
            </thead>
            <tbody>
            <?
                $Sql="SELECT * FROM `CtQuotaType` where QuotaStat='1'  ORDER BY `QuotaSeq` ASC";
                $Res=fexecute($Sql);
                $count=0;
                while($Data=farray_fetch($Res))
                {
                   extract($Data);
            ?>
                    <tr>
                        <td style="text-align:center"><?echo ++$count;?></td>
                        <td><?echo $QuotaName;?></td>
                        <td style="text-align:center"><?echo $QuotaCode;?></td>
                        <td style="text-align:center"><?echo $QuotaSeq;?></td>
                        <td style="text-align:center">
                            <a href="#" onclick='return ajax_combo3("QuotaSave.php","#Quota","#QuotaList","",".body_overlay","edit_quota","<? echo $QuotaId; ?>");'><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:18px;"></i></a>
                             <b>|</b>
                             <a href="#" onclick='return ajax_combo3("QuotaSave.php","#Quota","#QuotaList","",".body_overlay","delete_subcate","<? echo $QuotaId; ?>");'><i class="fa fa-trash-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a>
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
            <?
                }
            ?>
            </tbody>
        </table>
<!--     </div>
</div> -->