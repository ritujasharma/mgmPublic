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
                <th style="text-align:center">Enroll Candidate</th>
            </tr>
        </thead>
        <tbody>
        <script>$("#btn_save").prop('disabled',true);</script>
        <?
            if($DesigId!='')
            {
                $Condition=" and DesigId='$DesigId'";
            }
            if($DeptId!='')
            {
                $Condition=$Condition." and DeptId='$DeptId'";
            }
            if($EsId!='')
            {
                $Condition=$Condition." and EsId='$EsId'";
            }
            if($IntrvDt!='')
            {
                $Condition=$Condition." and IntrvDt='$IntrvDt'";
                ?>
                <script>$("#btn_save").prop('disabled',false);</script>
                <?
            }
            $sql="select * from ". TABLE_RECRUIT ." where SnNo='$sel_session' and CgId='$CgId' and AdvtId='$AdvtId' $Condition";
            $res=fexecute($sql);
            $count=0;
            while($data=farray_fetch($res))
            {
                extract($data);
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
                $Action="EnrollIntrviwStud.php?RecId=$RecId";
                $ActionMarks="IntrviwMrkChart.php?AdvtId=$AdvtId&RecId=$RecId";
                if($AprovStat!="Y"){$Status="Pending"; $Action="#";$ActionMarks="#";}
                $ChkCand=get_val("select CandId from CtIntrviwCand where RecId='$RecId' and AttendStat='Y' limit 1","CandId");
                if($ChkCand==""){$ActionMarks="#";}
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
                        <a href="<? echo $Action;?>"><i class="fa fa-plus" aria-hidden="true" style="color:green;font-size:18px;"></i></a>
                        <b> | </b>
                        <a href="<? echo $ActionMarks;?>" style="color:red;">Add Marks</a>
                    </td>
                </tr>
            <? } ?>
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