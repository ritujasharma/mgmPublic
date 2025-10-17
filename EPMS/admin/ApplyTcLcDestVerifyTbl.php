<table id="myTable" class="table table-hover" width="100%">
    <thead>
        <tr>
            <th style="text-align:center">No.</th>
            <th style="text-align:center">Request Code</th>
            <th style="text-align:left">Student Name</th>
            <th style="text-align:center">Mobile No.</th>
            <th style="text-align:center">Email Id</th>
            <th style="text-align:center">Gender</th>
            <th style="text-align:center">Category</th>
            <th style="text-align:center">Specially Abled</th>
            <th style="text-align:left">Source College</th>
            <th style="text-align:center">Documents</th>
            <th style="text-align:center">Action</th>
            <th style="text-align:center">Remark (If Reject) </th>
        </tr>
    </thead>
    <tbody>
        <?
        $CollegeCondition="";
		if ($sel_college!='') 
		{
			$CollegeCondition=" and StuDestCgId='$sel_college'";
		}
       echo  $SqlStudentList = "SELECT * from TcLcMaster  where TcLcMode='$TcLc_Type' and StuSnNo='$sel_session' and StuFacId='$sel_faculty' and StuCoId='$sel_course' and TcLcStat='1' and EntryStat='E' and SrcCgVeriStat='1' and TcLcMode!='2' $CollegeCondition";
        $ResStudentList=fexecute($SqlStudentList);
        $Count=0;
        while($GetStudentList=farray_fetch($ResStudentList))
        {
	        extract($GetStudentList);
	        $SourceColgName = "Not Applicable";
	        if ($StuSrcCgId!='0') 
	        {
	        	$SourceColgName = get_val("SELECT CgName FROM `Colleges` where CgId='$StuSrcCgId' limit 1","CgName");
	        }
	        
	        $sqlIcr = "SELECT Name, Father, Mother,Mobile,EMail,Sex,Caste,PhyHand,BirthDate from icrregnforms where uniq_id ='$StuUniqId' and StuId='$StuId' limit 1";
	        $RessqlIcr=fexecute($sqlIcr);
	       	$GetsqlIcr=farray_fetch($RessqlIcr);
			extract($GetsqlIcr);
			$StudentName = $Name." ".$Father." ".$Mother;
			$StuCaste=get_val("select CatCode from CtCatMaster where CatId='$Caste' limit 1","CatCode");
        	$StuPhyHand=get_val("select PhyHandName from PhyHandMaster where PhyHandId='$PhyHand' limit 1","PhyHandName");
        	if($StuPhyHand==''){$StuPhyHand="NA";}
        	?>
	        <tr>
		        <td style="text-align:center; vertical-align:middle;"><? echo ++$Count; ?></td>
		        <td style="text-align:center; vertical-align:middle;"><? echo $TcLcReqNo; ?></td>
		        <td style="text-align:left; vertical-align:middle;"><? echo $StudentName; ?></td>
		        <td style="text-align:center; vertical-align:middle;"><? echo $Mobile; ?></td>
		        <td style="text-align:center; vertical-align:middle;"><? echo $EMail; ?></td>
		        <td style="text-align:center; vertical-align:middle;"><? echo $Sex; ?></td>
		        <td style="text-align:center; vertical-align:middle;"><? echo $StuCaste; ?></td>
		        <td style="text-align:center; vertical-align:middle;"><? echo $StuPhyHand; ?></td>
		        <td style="text-align:left; vertical-align:middle;"><? echo $SourceColgName; ?></td>
		        <td style="text-align:left; vertical-align:middle;">
					<!-- <button type="button" class="open-AddBookDialog btn btn-sm view_data" id="<?php echo $TcLcId; ?>" ><i class="fa fa-file" aria-hidden="true" style="color:#ff8d00;font-size:15px;"></i> View Document</button> -->
					<a href="#" class="open-AddBookDialog btn btn-sm view_data" id="<?php echo $TcLcId; ?>" ><i class="fa fa-file" aria-hidden="true" style="color:#ff8d00;font-size:15px;"></i> View Document</a>
		        </td>
		        <td style="text-align:center; vertical-align:middle;">
		        	<?
		        		$DisableCombo="";
		        		if ($StuPayStat == 3) //After payment confirmation disable TcLcApproval
		        		{
		        			$DisableCombo = "disabled";
		        		}
			        	$comboid="TcLcAppr_".$TcLcId;
			        	$OnchangeFuncRemk='TcLcRmk(this.value,'.$TcLcId.')';
			        	SelectCodes($condition,"1","",$comboid,$OnchangeFuncRemk,"","",'TCLC_APPRV',$DisableCombo);
			        	$disabled="";
			        	if ($DestCgVeriStat==1) 
			        	{
			        		$disabled = "disabled";
			        	}
		        	?>
		        </td>
		        <td style="text-align:center; vertical-align:middle;"><input type="text" name="TcLcRemrk_<?echo $TcLcId;?>" id="TcLcRemrk_<?echo $TcLcId;?>"  <?echo $disabled;?> /></td>
			<?
				if($DestCgVeriStat>0)
				{
			?>
		        <script>
		        	$("#<? echo $comboid; ?>").val("<? echo $DestCgVeriStat; ?>");
		        	$("#TcLcRemrk_<?echo $TcLcId;?>").val("<? echo $DestCgVeriRmk; ?>");
		    	</script>
			<?
				}
			?> 
		    </tr>
		    <input type="hidden" name="AllStudentList[]" id="AllStudentList[]" value="<? echo $TcLcId; ?>" />
            <input type="hidden" name="AllStudentUniqueId[]" id="AllStudentUniqueId[]" value="<? echo $StuUniqId; ?>" />
	    <?}
	    if($Count==0){?>
        <tr>
            <td style="text-align:center;color:red; vertical-align:middle;" colspan="10">No Records Found...!</td>
            <script>$("#Entpdf").prop("disabled", true);$("#Entexcl").prop("disabled", true);</script>
        </tr>
    	<?}?>
    </tbody>
</table>
<div id="dataModal" class="modal fade container">  
	<div class="modal-dialog col-md-12" style="width:100%!important;">  
		<div class="modal-content">  
			<div class="modal-header">  
				<h4 class="modal-title">Document Details</h4>  
				<button type="button" class="close" data-dismiss="modal">&times;</button>  
			</div>  
			<div class="modal-body" id="document_detail" style="display: inline-block!important;width:100%!important;height: 300px!important"></div>  
			<div class="modal-footer">  
				<button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>  
			</div>  
		</div>  
	</div>  
</div>
<script>
	$(document).on('click', '.view_data', function() 
	{
		var TcLcId = $(this).attr("id");
		if (TcLcId != '') 
		{
			$.ajax({
			url: "UploadMultipleDocTbl.php",
			method: "POST",
			data: {
			TcLcId: TcLcId
			},
			success: function(data) 
			{
				$('#document_detail').html(data);
				$('#dataModal').modal('show');
			}
			});
		}
	});
</script>
<script type="text/javascript">

function TcLcRmk(TcLcRmkval,TcLcId)
{
	if(TcLcRmkval=='2')
    {
        $("#TcLcRemrk_"+TcLcId).attr('disabled',false);
    }
    else
    {
        $("#TcLcRemrk_"+TcLcId).attr('disabled',true);$("#TcLcRemrk_"+TcLcId).val('');
    }
}
</script>