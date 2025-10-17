<?
$ShowPagination='1';
require("../shared/shared_files.php");
?>
<style type="text/css">
table tr tr {
background-color:#d8d6d4;
}
table tr th {
font-size:12px;
padding:3px !important;
padding-left:05px !important;
}
table tbody td {
font-size:12px;
padding:2px !important;
padding-left:05px !important;
height: 10px;
}
.th-subhead{
    background: #21315e !important;
    color: #fff;
    height: 10px;
}
.th-subhead:hover{
   background: #21315e !important;
}
</style>

<div class="col-md-12">
    <table id="abc" class="table table-hover" style="width:100%!important;">
    <thead>
        <tr>
            <th width="2%">SrNo.</th>
            <th width="2%">Order</th>
            <th>Particulars</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?
        $perPage = new PerPage("5");
        $paginationlink = "FeedBackMasterTbl.php?page=";
        $formid='#FeedBackForm';
        $responseid='#FeedBackMaster_List';
        $loaderclass='.body_overlay';
        $page = 1;
        if(!empty($_REQUEST["page"]))
        {
            $page = $_REQUEST["page"];
        }
        $start = ($page-1)*$perPage->perpage;
        if($start < 0) { $start = 0; }
        $Sql = "select * from CtFeedbackHeads where ParticularsStat='1'";
        $Query =  $Sql . " limit " . $start . "," . $perPage->perpage; 
        $ResSql = fexecute($Query);
        $Count=$start;
        while($RowSql=farray_fetch($ResSql))
        {
            extract($RowSql);
            $IsAssignCount = get_val("SELECT count(FhId) as Cnt from CtAssignFeedbackHeads where AssFhStat='1' and FhId='$FhId'","Cnt");
            ?>
            <tr>
                <td><?echo ++$Count;?></td>
                <td><?echo $RowSql['FhId'];;?></td>
                <td><?echo $RowSql['Particulars'];?></td>
                <td>
                    <a href="#" onclick='return ajax_combo3("FeedBackMasterSave.php","#FeedBackForm","#SaveMsg","",".body_overlay","EditFeedBackMaster","<? echo $FhId; ?>")'><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:18px;"></i></a>
                    <?
                    if ($IsAssignCount==0) 
                    {
                    ?>
                        <b>|</b>
                        <a href="#" onclick="return DelFeedBackMaster(<?echo $FhId; ?>);"><i class="fa fa-trash-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a>
                    <?
                    }
                    ?>
                </td>
            </tr>
            <?
        }
        if(empty($rowcount))
        {
            $Result=fexecute($Sql);
            $rowcount=mysqli_num_rows($Result);
        }
        $perpageresult = $perPage->getAllPageLinks($rowcount,$paginationlink,$formid,$responseid,$loaderclass);
        ?>
        <script>
            $("#rowcount").val('<? echo $rowcount; ?>');
        </script>

    </tbody>
    </table>
</div>
<div class="col-md-12">
<?
if(!empty($perpageresult))
{
    ?> <div id="pagination"><? echo $perpageresult; ?></div> <?
}
?>
</div>