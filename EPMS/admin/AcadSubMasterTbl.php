<script>
    $(".abc").show();
</script>
<table id="myTable" class="table table-hover">
    <thead>
        <tr>
            <th width="10%" style="text-align:center">Sr No.</th>
            <th width="50%">Subject Name</th>
            <th width="20%" style="text-align:center">Approved</th>
            <th width="20%" style="text-align:center">Action</th>
        </tr>
    </thead>
    <tbody>
    <?
        $SFacId=get_val("select SFacId from Faculty where CfFacId='$sel_faculty' limit 1","SFacId");
        $condition="";
        if($sel_faculty!="")
        {
            $condition=" and CfFacId='$sel_faculty'";
            if($sel_course!="")
            {
                $condition=$condition." and CfCoId='$sel_course'";
                if($sel_level!="")
                {
                    $condition=$condition." and DeptLvl='$sel_level'";
                    if($sel_dept!="")
                    {
                        $condition=$condition." and DeptId='$sel_dept'";
                    }
                }
                elseif($sel_branch!="")
                {
                    $condition=$condition." and CfBrId='$sel_branch'";
                    if($sel_dept!="")
                    {
                        $condition=$condition." and DeptId='$sel_dept'";
                    }
                }
                if ($EmId!="") 
                {
                   $condition=$condition." and EmId='$EmId'";
                }
            }
            if($sel_dept!="")
            {
                $condition=$condition." and DeptId='$sel_dept'";
            }
        }

		if(PARAM_CONFIG_MODE!='MUHS' and $sel_dept=='')
		{
			die();
		}
		
        $sql="select Id, EsName, IsAprov from CtAcadSub where IsActive='1' $condition and EntryStat='1'";
        $res=fexecute($sql);
        $count=0;
        while($data=farray_fetch($res))
        {
            extract($data);
            $Status="Yes";
            if($IsAprov=="0"){
                $Status="No";
            }
            ?>
            <tr>
                <td style="text-align:center"><?echo ++$count;?></td>
                <td><?echo $EsName;?></td>
                <td style="text-align:center"><?echo $Status;?></td>
                <td style="text-align:center">
                    <a href="#" onclick="AcadSubEdit(<?echo $Id;?>);"><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:18px;"></i></a>
                    <? echo " <b>|</b> ";?>
                    <a href="#" onclick="AcadSubDel(<?echo $Id;?>);"><i class="fa fa-trash-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a>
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