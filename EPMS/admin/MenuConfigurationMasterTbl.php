<style type="text/css">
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
</style>
<div class="col-md-12" id="abc" style="overflow-x: auto;">
   
        <table class="table table-hover">
            <thead>
                <tr>
                    <th style="text-align:center">Sr No</th>
                    <th >Menu Name</th>
                    <th >Menu Action</th>
                    <th >Related Pages</th>
                    <th >Menu Order</th>
                    <th >Menu Icon</th>
                    <th >Menu Color</th>
                    <th  style="text-align:center">Action</th>
                </tr>
            </thead>
            <tbody>
            <?
				$SqlPart="select * from menu  where is_heading='$MenuId' and menu_stat='1' order by menu_order";
				$ResPart=fexecute($SqlPart);
				 
                while($DataPart=farray_fetch($ResPart))
                {
                    extract($DataPart);
				 ?>
                    <tr>
                        <td  style="text-align:center"><? echo ++$count;?></td>
                        <td  ><? echo $menu_caption;?></td>
                        <td ><? echo $menu_action;?></td>
                        <td style="word-break: break-all;" ><? echo $related_pages;?></td>
                        <td ><? echo $menu_order;?></td>
                        <td ><? echo $menu_icon;?></td>
                        <td ><? echo $menu_color;?></td>
						<td style="text-align:center">
							<a href="#" onclick='return ajax_combo3("MenuConfigurationMasterSave.php","#MenuConfigurationMaster","#State_display","",".body_overlay","edit_state","<? echo $menu_id; ?>");'><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:18px;"></i></a>
						</td>
                    </tr>
                    <?
                }
				
			if($count==0)
        {
    ?>
            <tr>
                <td style="text-align:center;color:red; vertical-align:middle;" colspan="11">No Records Found...!</td>
               
            </tr>
    <?
        }
    ?>
           
            </tbody>
        </table>
   
</div>