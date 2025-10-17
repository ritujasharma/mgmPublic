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
                    <th width="10%" style="text-align:center">No.</th>
                    <th width="40%">Department Name</th>
                    <th width="10%" style="text-align:center">Action</th>
                </tr>
            </thead>
            <tbody>
            <?
                $SqlDept="select DeptId, DeptName from CtDeptMaster where DeptFac='$sel_faculty' and DeptUgPg='$DeptUgPg' and EntryStat='1'"; 
                $ResDept=fexecute($SqlDept);
                $count=0;
                while($DataDept=farray_fetch($ResDept))
                {
                   extract($DataDept);
                   $GetDeptId=get_val("select Id from CtAcadSub where DeptId='$DeptId' limit 1","Id");
                   $OnClickDel='return ajax_combo3("DeptMasterAjaxSave.php","#DeptMast","#ShowDeptMaster","",".body_overlay","delete_dept","'.$DeptId.'");';
                   if($GetDeptId!="")
                   {
                       $OnClickDel="";
                   }
            ?>
                    <tr>
                        <td style="text-align:center"><?echo ++$count;?></td>
                        <td><?echo $DeptName;?></td>
                        <td style="text-align:center">
                            <a href="#" onclick='return ajax_combo3("DeptMasterAjaxSave.php","#DeptMast","#ShowDeptMaster","",".body_overlay","edit_dept","<? echo $DeptId; ?>");'><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:18px;"></i></a>
                            
                            <? echo " <b>|</b> ";?>
							<a href="#" onclick='return ajax_combo3("DeptMasterAjaxSave.php","#DeptMast","#ShowDeptMaster","",".body_overlay","delete_dept","<? echo $DeptId; ?>");'><i class="fa fa-trash-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a>
                            <!--<a href="#" onclick='<?echo $OnClickDel;?>'><i class="fa fa-trash-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a>-->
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
