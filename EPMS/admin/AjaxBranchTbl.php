<!-- <div class="col-md-12" id="abc">
    <div class="col-md-12 col-md-offset-0 table-responsive" style="border:0px;"> -->
        <table id="myTable" class="table table-hover">
            <thead>
                <tr>
                    <th width="05%" style="text-align:center">Sr. No.</th>
                    <th width="10%" style="text-align:center">Core Branch</th>
                    <th width="10%" style="text-align:center">Branch Code</th>
                    <th width="25%">Branch Name</th>
                    <th width="10%" style="text-align:center">Pattern Code</th>
                    <th width="20%">Pattern Name</th>
                    <th width="10%" style="text-align:center">Admission Open</th>
                    <th width="10%" style="text-align:center">Action</th>
                </tr>
            </thead>
            <tbody>
            <?
                $SqlBranch="select CfBrId, PBrId, branch_code, branch_name, pattern_code, pattern_name, IsActive from branch where CfCoId='$sel_course' and EntryStat='1'"; 
                $ResBranch=fexecute($SqlBranch);
                $count=0;
                while($DataBranch=farray_fetch($ResBranch))
                {
                   extract($DataBranch);
                   
                   $IsCoreBranch='No';
                   if($PBrId=='0'){ $IsCoreBranch='Yes'; }

                   $AStat="No";
                   if($IsActive=="1"){
                       $AStat="Yes";
                   }
            ?>
                    <tr>
                        <td style="text-align:center"><?echo ++$count;?></td>
                        <td style="text-align:center"><?echo $IsCoreBranch;?></td>
                        <td style="text-align:center"><?echo $branch_code;?></td>
                        <td><?echo $branch_name;?></td>
                        <td style="text-align:center"><?echo $pattern_code;?></td>
                        <td><?echo $pattern_name;?></td>
                        <td style="text-align:center"><?echo $AStat;?></td>
                        <td style="text-align:center">
                            <a href="#" onclick='return ajax_combo3("AjaxSaveBranch.php","#branch_info","#response_div","",".body_overlay","edit_branch","<? echo $CfBrId; ?>");'><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:18px;"></i></a>
                            <? echo " <b>|</b> ";?>
                            <a href="#" onclick='return ajax_combo3("AjaxSaveBranch.php","#branch_info","#response_div","",".body_overlay","delete_branch","<? echo $CfBrId; ?>");'><i class="fa fa-trash-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a>
                        </td>
                    </tr>
            <?
                }
                if($count==0)
                {
            ?>
                    <tr>
                        <td style="text-align:center;color:red" colspan="5">No Records Found...!</td>
                    </tr>
            <?
                }
            ?>
            </tbody>
        </table>
 <!--    </div>
</div> -->