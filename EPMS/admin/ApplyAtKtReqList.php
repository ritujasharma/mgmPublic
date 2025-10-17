<?
$ShowPagination='1';
require("../shared/shared_files.php");
?>
<style type="text/css">
    .center{text-align: center;}
</style>
<div class="col-md-12 abc2" style="padding:0px;">
<div class="table-responsive">
    <table id="myTable" class="table table-hover">
        <thead>
            <tr>
                <th class="center">Sr No</th>
                <th class="center">Request Date</th>
                <th>Exam Name</th>
                <th>Subject</th>
                <th>Request</th>
                <th>Status</th>
                <th class="center">Action</th>
            </tr>
        </thead>
        <tbody>
        <? 
        $GetReqSql = "select * from CtStuAtKtReq where RgNo='$RgNo' and EmId='$EmId' and AtKtReqStat='1' and EntryStat='E'";
        $ResReqSql = fexecute($GetReqSql);
        $Count=0;
        while($RowReqSql = farray_fetch($ResReqSql))
            {
            extract($RowReqSql); 
            $EmName=GetEmName($EmId);
            $HideLink = '';
            $StuReqStatus= '';
            if($AtKtVeriStat==0) 
            {
                $HideLink = '';
                $StuReqStatus ='Pending'; 
            }
            elseif ($AtKtVeriStat > 0 and $WrkFlwPId!='A') 
            {
                if ($AtKtVeriStat==2) 
                {
                    $StuReqStatus = $AtKtVeriRmk;
                }
                else
                {
                    $StuReqStatus ='In Progress';
                }
                $HideLink = 'pointer-events: none;cursor: default;';
            }
            elseif (($AtKtVeriStat > 0 and $WrkFlwPId=='A')) 
            {
                $HideLink = 'pointer-events: none;cursor: default;';
                $StuReqStatus = $AtKtVeriRmk;
            }
            $ArrExmEsId = array_filter(explode('|',$ExmEsId));
            $HrefLabel="Apply";
			$Color="blue";  
        ?> 
            <tr>
                <td class="center"><?echo ++$Count;?></td>
                <td class="center"><?echo date("d-m-Y", strtotime($AtKtReqDt));?></td>
                <td><?echo $EmName;?></td>
                <td>
                    <?
                    foreach ($ArrExmEsId as $key => $SingleExmEsId) 
                    {
                        echo $EsName = get_val("select EsName from ExamSub where EsId='$SingleExmEsId'","EsName")."|";
                    }
                    ?>
                </td>
                <td><?echo $AtKtReqReason;?></td>
                <td>
                    <?$SqlChild = "select AtKtVeriChRmk from `CtStuAtKtReqChild` where ";?>
                    <?echo $StuReqStatus;?>
                </td>
                <td class="center">
                    <a href="#" onclick="return DelReq(<?echo $AtKtReqId;?>);" style="<?echo $HideLink;?>"><i class="fa fa-trash" aria-hidden="true" style="color:red;font-size:15px;"></i></a>
                </td>
            </tr>
        <? 
            } 
	        if($Count==0)
			{
				?>
					<tr>
						<td colspan="13" style="text-align:center; color:red;">No Records Found...!</td>
					</tr>
				<?
			}
		?>
        </tbody>
    </table>
</div>
</div>
<div class="col-md-12 abc">
<?
if(!empty($perpageresult))
{
    ?> <div id="pagination"><? echo $perpageresult; ?></div> <?
}
?>
</div>
