<?
$SqlCtAdvtMaster="select * from ". TABLE_ADVERTISE ." where AdvtId='$AdvtId' limit 1";
$ResCtAdvtMaster=fexecute($SqlCtAdvtMaster);
$DataCtAdvtMaster=farray_fetch($ResCtAdvtMaster);
extract($DataCtAdvtMaster);
$sel_college=$CgId;
if($sel_college!=''){
    
?>
    <script>
        $(".abc").show();
    </script>
    <table id="myTable" class="table table-hover">
        <thead>
            <tr>
                <th style="text-align:center">Sr No.</th>
                <th>Designation</th>
                <th>Category</th>
                <th style="text-align:center">No. Of Posts</th>
                <th>Type Of Post</th>
                <th>Department Level</th>
                <th>Department</th>
                <th>Subject</th>
                <th style="text-align:center">Interview Date</th>
                <th>Status</th>
                <th style="text-align:center">Action</th>
            </tr>
        </thead>
        <tbody>
            <?
                $condition="";
                if($DesigId!=""){$condition=" and DesigId='$DesigId'";}
                if($CastId!=""){$condition=$condition." and CastId='$CastId'";}
                if($PostId!=""){$condition=$condition." and PostId='$PostId'";}
                if($DeptLvlId!=""){$condition=$condition." and DeptLvlId='$DeptLvlId'";}
                if($DeptId!=""){$condition=$condition." and DeptId='$DeptId'";}
                if($EsId!=""){$condition=$condition." and EsId='$EsId'";}
                $sql="select * from ". TABLE_RECRUIT ." where AdvtId='$AdvtId' and SnNo='$SnNo' and CgId='$sel_college' $condition";
                $res=fexecute($sql);
                $count=0;
                while($data=farray_fetch($res))
                {
                    extract($data);
                    // $CgName=get_val("select CgName from Colleges where CgId='$sel_college' limit 1","CgName");
                    // $CoType=get_val("select CoType from CtCoType where CTypeId='$CgTypId' limit 1","CoType");
                    $DesName=get_val("select DesName from CtDesigMaster where DesId='$DesigId' limit 1","DesName");
                    $CasteName=get_val("select CdDesc from codes where CdType='CS' and CdId='$CastId' limit 1","CdDesc");
                    if($CasteName==""){$CasteName="-";}
                    $PostName=get_val("select AptName from CtAppointMaster where AptId='$PostId' limit 1","AptName");
                    $DeptLevel=get_val("select LevelDesc from CtCourseLevel where LevelId='$DeptLvlId' limit 1","LevelDesc");
                    if($DeptLevel==""){$DeptLevel="-";}
                    $DeptName=get_val("select DeptName from CtDeptMaster where DeptId='$DeptId' limit 1","DeptName");
                    if($DeptName==""){$DeptName="-";}
                    $EsName=get_val("select EsName from CtAcadSub where Id='$EsId' limit 1","EsName");
                    if($EsName==""){$EsName="-";}
                    $Status="Approved";
                    if($AprovStat!="Y"){$Status="Pending";}
                    $OnChangeEdit="";
                    $OnChangeDel="";
                    $Style="cursor: not-allowed";
                    if($AprovStat!="Y")
                    {
                        $Style="cursor: pointer";
                        $OnChangeEdit="RecruitMstrEdit(".$RecId.");";
                        $OnChangeDel="RecruitMstrDel(".$RecId.");";
                    }
                    ?>
                    <tr>
                        <td style="text-align:center"><?echo ++$count;?></td>
                        <td><?echo $DesName;?></td>
                        <td><?echo $CasteName;?></td>
                        <td style="text-align:center"><?echo $PostCount;?></td>
                        <td><?echo $PostName;?></td>
                        <td><?echo $DeptLevel;?></td>
                        <td><?echo $DeptName;?></td>
                        <td><?echo $EsName;?></td>
                        <td style="text-align:center"><?if($IntrvDt!="" and $IntrvDt!="0000-00-00"){ echo date('d-m-Y', strtotime($IntrvDt)); }?></td>
                        <td><?echo $Status;?></td>


                        <td style="text-align:center">
                            <a style="<?echo $Style;?>" href="#" onclick="<?echo $OnChangeEdit;?>"><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:18px;"></i></a>
                            <? echo " <b>|</b> ";?>
                            <a style="<?echo $Style;?>" href="#" onclick="<?echo $OnChangeDel;?>"><i class="fa fa-trash-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a>
                        </td>
                    </tr>
            <?
                }
                if($count==0)
                {
            ?>
                    <tr>
                        <td style="text-align:center;color:red" colspan="13">No Records Found...!</td>
                    </tr>
            <?
                }
            ?>
        </tbody>
    </table>
<?}?>