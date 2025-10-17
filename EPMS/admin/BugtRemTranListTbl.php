<? require_once("../shared/shared_files.php");?>
<style type="text/css">
    tr td{font-size: 13px !important;}
</style>
<div class="tbl">
    <div class="table-responsive">
        <table id="myTable" class="table table-hover">
            <thead>
                <tr>
                    <th style="text-align:center;">Sr.No.</th>
                    <th style="">Academic Year</th>
                    <th style="">Remuneration For</th>
                    <th style="">Name of Examination</th>
                    <th style="">Center</th>
                    <th style="text-align:center;">Amount(Rs.) </th>
                    <th style="text-align:center;">Action </th>
                </tr>
            </thead>
            <tbody>
                <?
            		$Query="SELECT distinct SnNo,CgId  FROM `BudgetTrans` where EntryStat='1' and SnNo='$sel_session' and ExmId='$ExmId' and CenterType='$RenumTyp' ";
        			$ResQuery=fexecute($Query);
        			$SrNo=0;
        			$TotalAmt=get_val("SELECT SUM(TotalAmt) AS TotalIAmt FROM BudgetTrans where EntryStat='1' and SnNo='$sel_session' and ExmId='$ExmId' and CenterType='$RenumTyp' ","TotalIAmt");
            		while ($ChildData=farray_fetch($ResQuery)) 
            		{
            			extract($ChildData);
            			$CEnterName=get_val("select CgName from Colleges where CgId='$CgId' limit 1","CgName");
            			$ExmName=get_val("select ExmFullName from " . TABLE_DEFINE_EXM . " where SnNo='$SnNo' limit 1 ","ExmFullName");
            			$SnYear=get_val("select SnYear from Sessions where SnNo='$SnNo' limit 1 ","SnYear");
                		$Remfor=get_val("select CdDesc from codes where CdType='BUDG' and CdId='$RenumTyp' limit 1","CdDesc");	
                ?>
                    <tr>   
                        <td align="center"><? echo ++$SrNo;?></td>
                        <td align=""><? echo $SnYear;?></td>
                        <td align=""><? echo $Remfor;?></td>
                        <td align=""><? echo $ExmName;?></td>
                        <td align=""><? echo $CEnterName;?></td>
                        <td align="center"><? echo  $TotalAmt;?> Rs.</td>
                        <td align="center"><a href="BugtRemTranPdf.php" target="_BLANK">View</a></td>
                        
                    </tr>
                <? 	 } ?>
            </tbody>
        </table>
    </div>
</div>