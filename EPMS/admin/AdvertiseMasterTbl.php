<?if($sel_session!=''){?>
    <script>
        $(".abc").show();
    </script>
    <table id="myTable" class="table table-hover">
        <thead>
            <tr>
                <th style="text-align:center">Sr No.</th>
                <th>College Name</th>
                <th>College Type</th>
                <th style="text-align:center">Interview Date</th>
                <th>Status</th>
                <th style="text-align:center">Action</th>
            </tr>
        </thead>
        <tbody>
            <?
                $condition="";
                if($sel_college!=""){$condition=$condition." and CgId='$sel_college'";}
                if($IntrvDt!=""){$condition=$condition." and IntrvDt='$IntrvDt'";}
                $sql="select * from ". TABLE_ADVERTISE ." where SnNo='$sel_session' $condition";
                $res=fexecute($sql);
                $count=0;
                while($data=farray_fetch($res))
                {
                    extract($data);
                    $CgName=get_val("select CgName from Colleges where CgId='$CgId' limit 1","CgName");
                    $CoType=get_val("select CoType from CtCoType where CTypeId='$CgTypId' limit 1","CoType");
                    $Status="Approved";
                    if($AprovStat!="Y"){$Status="Pending";}
                    $OnChangeEdit="";
                    $OnChangeDel="";
                    $StyleD=$StyleE="cursor: not-allowed";
                    if($AprovStat!="Y")
                    {
                        $StyleE="cursor: pointer";
                        $OnChangeEdit="AdvertiseMstrEdit(".$AdvtId.");";
                    }

                    $ChkChld=get_val("select RecId from ". TABLE_RECRUIT ." where AdvtId='$AdvtId' limit 1","RecId");
                    if($ChkChld=="" and $AprovStat!="Y")
                    {
                        $StyleD="cursor: pointer";
                        $OnChangeDel="AdvertiseMstrDel(".$AdvtId.");";
                    }
                    ?>
                    <tr>
                        <td style="text-align:center"><?echo ++$count;?></td>
                        <td><?echo $CgName;?></td>
                        <td><?echo $CoType;?></td>
                        <td style="text-align:center"><? if($IntrvDt!="" and $IntrvDt!="0000-00-00"){ echo date('d-m-Y', strtotime($IntrvDt)); } ?></td>
                        <td><?echo $Status;?></td>


                        <td style="text-align:center">
                            <a  href="RecruitmentMaster.php?AdvtId=<?echo $AdvtId;?>" title="View Advertise"><i class="fa fa-eye" aria-hidden="true" style="color:black;font-size:18px;"></i></a>
                            <? echo " <b>|</b> ";?>
                            <!-- <a style="<?//echo $StyleE;?>" href="#" onclick="<?//echo $OnChangeEdit;?>" title="Edit"><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:18px;"></i></a>
                            <? //echo " <b>|</b> ";?> -->
                            <a style="<?echo $StyleD;?>" href="#" onclick="<?echo $OnChangeDel;?>" title="Delete"><i class="fa fa-trash-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a>
                        </td>
                    </tr>
            <?
                }
                if($count==0)
                {
            ?>
                    <tr>
                        <td style="text-align:center;color:red" colspan="6">No Records Found...!</td>
                    </tr>
            <?
                }
            ?>
        </tbody>
    </table>
<?}?>