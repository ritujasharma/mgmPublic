<style>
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
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<div class="col-md-12" id="abc">
    <div class="col-md-12 col-md-offset-0 table-responsive" style="border:0px;">
        <table id="myTable" class="table table-hover">
            <thead>
                <tr>
                    <th width="05%">Sr. No.</th>
                    <th style="text-align:left;"  width="30%">Full Name</th>
                    <th style="text-align:left;"  width="05%">Gender</th>
                    <th style="text-align:Center;"  width="09%">Mob No.</th>
                    <th style="text-align:left;"  width="17%">Email Id</th>
                    <th style="text-align:Center" width="12%">Aadhar No.</th>
                    <th style="text-align:center" width="12%">PAN No.</th>
                    <th style="text-align:center" width="10%">Action</th>
                </tr>
            </thead>
            <tbody>
            <?
                $SqlCand="select * from " . TABLE_INTRVW_CAND . " where RecId='$RecId'"; 
                $ResCand=fexecute($SqlCand);
                $count=0;
                while($DataCand=farray_fetch($ResCand))
                {
					extract($DataCand);
                    ++$count;
                    if($Gender=='M'){ $Gender='Male';}
                    if($Gender=='F'){ $Gender='Female';}
                    if($Gender=='T'){ $Gender='Transgender';}
            ?>
				<tr>
                    <td style="text-align:left;" width="05%"><? echo $count;?></td>
                    <td style="text-align:left;" width="30%"><? echo $FirstName." ".$MidName." ".$LastName." ".$MothName;?></td>
                    <td style="text-align:left" width="05%"><? echo $Gender;?></td>
                    <td style="text-align:Center;"  width="09%"><? echo $MobNo;?></td>
                    <td style="text-align:left"  width="17%"><? echo $EmailId;?></td>
                    <td style="text-align:Center;"  width="12%"><? echo $AdhaarNo;?></td>
                    <td style="text-align:center" width="12%"><? echo $PanNo;?></td>
					<td style="text-align:center" width="10%">
						<a onclick='return ajax_combo3("EnrollInrviwStudSave.php","#ApprovAdvt","#ShowCand","",".body_overlay","EditCand","<? echo $CandId; ?>");'><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:18px;"></i></a>
						<? echo " <b>|</b> ";?>
						<a onclick='return ajax_combo3("EnrollInrviwStudSave.php","#ApprovAdvt","#ShowCand","",".body_overlay","DeleteCand","<? echo $CandId; ?>");'><i class="fa fa-trash-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a>
					</td>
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