<div class="col-md-12" id="abc">
    <div class="col-md-12 col-md-offset-0 table-responsive" style="border:0px;">
        <table id="myTable" class="table table-hover">
            <thead>
                <tr>
                    <th width="05%">Sr. No.</th>
                    <th style="text-align:left;"  width="85%">Course Name</th>
                    <th style="text-align:center;"  width="10%"><input type="button" style="width:100px;" id="toggle" value="Select All" class="btn btn-primary btn-xs" onClick="do_this()" /></th>
				</tr>
            </thead>
            <tbody>
            <?
                $SqlAlready="select CfCoId from OeEvalCrit where SnNo='$sel_session' and ExmId='$ExmId' and EvalCrit='$EvalCrit' and Variance='$Variance'";
                $ResAlready=fexecute($SqlAlready);
                while($DataAlready=farray_fetch($ResAlready))
                {
                    extract($DataAlready);
                    $AlreadyCfCoId[]=$CfCoId;
                }
				

                $SqlEvalCrit="select CfCoId, CoName from Courses where CfFcId='$sel_faculty' and CfCoId Not In (select CfCoId from OeEvalCrit where SnNo='$sel_session' and ExmId='$ExmId' and (EvalCrit!='$EvalCrit' or Variance!='$Variance'))";
                $ResEvalCrit=fexecute($SqlEvalCrit);
                $count=0;
                while($DataEvalCrit=farray_fetch($ResEvalCrit))
                {
					extract($DataEvalCrit);
                    ++$count;
            ?>
				<tr>
                    <td style="text-align:left;" width="05%"><? echo $count;?></td>
                    <td style="text-align:left;" width="85%"><? echo $CoName;?></td>
					<td style="text-align:center" width="10%"><input type='checkbox' name='ChkCoId[]' id='ChkCoId[]' value='<? echo $CfCoId;?>' <? if(in_array($CfCoId,$AlreadyCfCoId)){?> checked <?}?> ></td>
				</tr>
            <?
                }?>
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
</div>