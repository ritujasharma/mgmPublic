<?
require("../shared/shared_files.php");
?>
<div class="table-responsive">
    <table id="myTable" class="table table-hover">
        <thead>
            <tr>
                <th style="text-align:center;">No.</th>
                <th style="text-align:left;">Branch</th>
                <th style="text-align:center;">Preference No.</th>
                <th style="text-align:center;">Action</th>
            </tr>
        </thead>
        <tbody>
            <?
            $PrefId=get_val("select PrefId from `UnivDeptPrefMaster` where ModuleId='1' and StuUniqId='$uniq_id' and SnNo='$StuSnNo' and FcId='$StuFacId' and CfCoId='$StuCoId' and CgId='$StuCgId' and PrefStat='1' and EntryStat='E' limit 1","PrefId");
            $Sql="select CfBrId, branch_name from Branch where CfCoId='$StuCoId' and EntryStat='1'"; 
            $Result=fexecute($Sql);
            $Count=0;
            $SnSrNo=GetSnSrNo($StuSnNo);
            while($Row=farray_fetch($Result))
            {
                extract($Row);
                //Assigned Mark Capturing Scheme Id... 
                $MCaptSchmId=get_val("select MCaptSchmId from MarkCaptSchmAssign where SnSrNo<='$SnSrNo' and FcId='$StuFacId' and CfCoId='$StuCoId' and CfBrId='$CfBrId' and AsgnSchmStat='1' and EntryStat='E' order by AsgnSchmId desc limit 1","MCaptSchmId");

                $ChildPrefNo=get_val("select ChildPrefNo from UnivDeptPrefChild where PrefId='$PrefId' and CfBrId='$CfBrId' and MCaptSchmId='$MCaptSchmId' and EntryStat='E' limit 1","ChildPrefNo");
            ?>
                <tr>
                    <td style="text-align:center;"><? echo ++$Count; ?></td>
                    <td style="text-align:left;"><? echo $branch_name; ?></td>
                    <td style="text-align:center;">
                        <input type="text" name="Pref_<? echo $CfBrId; ?>"  id="Pref_<? echo $CfBrId; ?>" value="<? echo $ChildPrefNo; ?>" />
                        <input type="hidden" name="ArrBranchId[]"  id="ArrBranchId[]" value="<? echo $CfBrId; ?>" />
                        <input type="hidden" name="ArrMCaptSchmId[]"  id="ArrMCaptSchmId[]" value="<? echo $MCaptSchmId; ?>" />
                    </td>
                    <td style="text-align:center;">
                    <?
                        if($ChildPrefNo>0)
                        {
                    ?>
                            <a href="ApplyUnivDeptFillEdu.php?A=<? echo base64_encode($MCaptSchmId); ?>&B=<? echo base64_encode($StuCoId); ?>&C=<? echo base64_encode($StuCgId); ?>" style="color:red;text-decoration:none;">Fill Education Details</a>
                    <?
                        }
                        else
                        {
                            echo "<b>-</b>";
                        }
                    ?>
                    </td>
                </tr>
            <?
            }
            if($Count==0)
            {
            ?>
                <tr>
                    <td colspan="4" style="text-align:center; color:red;">No Records Found...!</td>
                </tr>
            <?
            }
            ?>
        </tbody>
    </table>
</div>

<div class="row">
    
</div>