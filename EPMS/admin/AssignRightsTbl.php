<table id="myTable" class="table table-hover">
    <thead>
        <tr>
            <th width="07%" style="text-align:center">Sr No.</th>
            <th width="86%">Menu Name</th>
            <th width="07%" style="text-align:center">
                <input type="button" style="width:100px;" id="toggle" value="Select All" class="btn btn-primary btn-xs" onClick="AssignRightsDoThis()" />
            </th>
        </tr>
    </thead>
    <tbody id="myTableBody">
        <?
            $UsrType=['R1','R2','R3','R4','R23','R24'];
            $Condition=" where UserRole='$user_type'";
            if(in_array($user_type,$UsrType))
            {
                $Condition=$Condition." and UserDept='$UsrDeptId'";
            }
            $SqlOld="select MenuId from CtAssignRight $Condition";
            $ResOld=fexecute($SqlOld);
            while($DataOld=farray_fetch($ResOld))
            {
                $ArrMenuIdOld[]=$DataOld['MenuId'];
            }
            $sql="select * from ". TABLE_MENU ." where is_heading!='0' order by menu_caption";
            $res=fexecute($sql);
            $count=0;
            while($data=farray_fetch($res))
            {
                extract($data);
                ?>
                <tr>
                    <td style="text-align:center"><?echo ++$count;?></td>
                    <td><?echo $menu_caption;?></td>
                    <td style="text-align:center">
                        <input type="checkbox" name="Menu[]" id="Menu[]" value="<?echo $menu_id;?>" <?if(in_array($menu_id,$ArrMenuIdOld)){ echo "checked"; }?> />
                    </td>
                </tr>
                <?
            }
            if($count==0)
            {
                ?>
                <tr>
                    <td style="text-align:center;color:red" colspan="3">No Records Found...!</td>
                </tr>
                <?
            }
        ?>
    </tbody>
</table>