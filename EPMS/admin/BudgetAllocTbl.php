<? require_once("../shared/shared_files.php");?>
<div class="table-responsive">
    <table id="myTable" class="table table-hover">
        <thead>
            <tr>
                <th style="text-align:center;">No.</th>
                <th style="text-align:left;">Session</th>
                <th style="text-align:left;">Authorization Criteria </th>
                <th style="text-align:left;">Examination Period Type</th>
                <th style="text-align:center;">No.Of Extra Days</th>
                <th style="text-align:center;">Exam Rate</th>
                <th style="text-align:center;">Non Exam Rate</th>
                <th style="text-align:center;">Student Count</th>
                <th style="text-align:center;">Action</th>
            </tr>
        </thead>
        <tbody>
            <?
             $GetCountOfBudgetTran=get_val("SELECT count(id) as num FROM `BudgetTrans` where SnNo='$sel_session' and Role_id='$sel_role' ","num");
            $GetBAId=get_val("select BAId from BudgAlloc where SnNo='$sel_session' and SnSrNo='$GetSnSrNo' and BATyp='$RenumTyp' and role_id='$sel_role' and EntryStat='1' order by BAId desc limit 1","BAId");

            $SqlQuerychild="SELECT * FROM `BudgAllocChild` where BAId='$GetBAId' and EntryStat='1'";
            $ResQueryChild=fexecute($SqlQuerychild);
            $c=1;
            while($Row=farray_fetch($ResQueryChild))
            {
                extract($Row);
                $SessionFor= GetCodeTblVal("SessionTyp",$BAChSnId);
                $AuthCriteria= GetCodeTblVal("AUTHOCRT",$BAChAuthCriteria);
                $ExmPeriod= GetCodeTblVal("EXMPERIODS",$BAChExmPeriod);
                ?>
                <tr>
                   <td align="center"><? echo $c++;?></td>
                   <td><? echo $SessionFor;?></td>
                   <td><? echo $AuthCriteria;?></td>
                   <td><? echo $ExmPeriod;?></td>
                   <td align="center"><? echo $BAChExDays;?></td>
                   <td align="center"><? echo $BAChExmRate;?></td>
                   <td align="center"><? echo $BAChNonExmRate;?></td>
                   <td align="center"><? echo $BAChStuCount;?></td>
                   <td align="center"> <?
                    if( $GetCountOfBudgetTran=='0')
                    {?>
                        <a href="#" onclick='return ajax_combo3("BudgetAllocSave.php","#BudgAlloc","#ResBudgAlloc","",".body_overlay","DeleteBudge","<? echo $BAChId; ?>");'  data-toggle="tooltip" title="Delete Record">
                        <i class="fa fa-trash" aria-hidden="true" style="color:#DC143C;font-size:15px;"></i></a><?
                    }
                    ?>
                   



                    </td>
                </tr>
                <?
            }   
            /*if($Count==0)
            {
            ?>
                <tr>
                    <td colspan="4" style="text-align:center; color:red;">No Records Found...!</td>
                </tr>
            <?
            }*/
            ?>
        </tbody>
    </table>
</div>
