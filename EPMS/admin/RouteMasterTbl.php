<?
$ShowPagination='1';
require("../shared/shared_files.php");
?>
    <div class="table-responsive abc">
        <table id="myTable" class="table table-hover">
            <thead>
                <tr>
                    <th style="text-align:center;">Sr No.</th>
                    <th>Route Name</th>
                    <th>Incharge Name</th>
                    <th>Vehicle No.</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?
                $perPage = new PerPage("5");
				$paginationlink = "RouteMasterTbl.php?page=";
				$formid='#RouteForm';
				$responseid='#Route_List';
				$loaderclass='.body_overlay';
				$page = 1;
				if(!empty($_REQUEST["page"]))
				{
					$page = $_REQUEST["page"];
				}
				$start = ($page-1)*$perPage->perpage;
				if($start < 0) { $start = 0; }
                $SqlRoute="select * from RouteMaster where RouteStat='1'";
                $Query =  $SqlRoute . " limit " . $start . "," . $perPage->perpage; 
                $ResRoute=fexecute($Query);
                $Count=$start;
                while($GetRoute=farray_fetch($ResRoute))
                {
                    extract($GetRoute);
?>
                    <tr>
                        <td style="text-align:center;"><? echo ++$Count; ?></td>
                        <td><?echo $RouteName;?></td>
                        <td><?echo $RouteIncName;?></td>
                        <td><?echo $RouteVehNo;?></td>
                        <td>
                            <a href="#" onclick='return ajax_combo3("RouteMasterSave.php","#RouteForm","#SaveMsg","",".body_overlay","edit_route","<? echo $RouteId; ?>")'><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:18px;"></i></a>
                            <?
                            $HideDelBtn="";
                            if ($RouteCgId!='') //Is this Route Assigned to particular college 
                            {
                                $HideDelBtn = "pointer-event:none";                              
                            }
                            else
                            {
                            ?>
                                <b>|</b>
                                <a href="#" onclick="return DtlRoute(<?echo $RouteId; ?>);" style="<?echo $HideDelBtn;?>"><i class="fa fa-trash-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a> 
                            <?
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
						<td colspan="6" style="text-align:center; color:red;">No Records Found...!</td>
					</tr>
				<?
                }
                if(empty($rowcount))
				{
					$ResRoute=fexecute($SqlRoute);
					$rowcount=mysqli_num_rows($ResRoute);
                }
                $perpageresult = $perPage->getAllPageLinks($rowcount,$paginationlink,$formid,$responseid,$loaderclass);
                ?>
                <script>
					$("#rowcount").val('<? echo $rowcount; ?>');
				</script>
            </tbody>
        </table>
    </div>

<div class="col-md-12 abc">
<?
if(!empty($perpageresult))
{
    ?> <div id="pagination"><? echo $perpageresult; ?></div> <?
}
?>
</div>