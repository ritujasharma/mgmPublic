<script>
function UploadTcLc(TcLcGen_TcLcId){
   $.ajax({
	    url: "ApplyTcLcVerifySave.php?spcl_value=ApprvTcLc&TcLcId="+TcLcGen_TcLcId,
        type: "POST",
        data:  new FormData(TcLcApprvFrom),
        contentType: false,
        processData:false,
        beforeSend: function() {
			$(".body_overlay").show();
		},
		success: function(response) {
			$("#SaveMsg").html(response);
			$(".body_overlay").hide();
		}	        
    });
}
</script>
<table id="myTable" class="table table-hover" width="100%">
    <thead>
        <tr>
            <th style="text-align:center">No.</th>
            <!-- <th style="text-align:center">Request Code</th> -->
            <th style="text-align:center">PRN No.</th>
            <th style="text-align:left">Student Name</th>
            <th style="text-align:center">Mobile No.</th>
            <!-- <th style="text-align:center">Email Id</th> -->
            <th style="text-align:center">Branch</th>
            <th style="text-align:center">Gender</th>
            <th style="text-align:center">Category</th>
            <th style="text-align:center">Specially Abled</th>
            <th style="text-align:left">Destination College</th>
            <th style="text-align:center">Documents</th>
            <th style="text-align:center">Action</th>
            <th style="text-align:center">Remark (If Reject) </th>
            <th style="text-align:center">Generate</th>
        </tr>
    </thead>
    <tbody>
        <?
       $DocCountSql ="SELECT distinct(TcLcId) from TcLcDocs where  TcLcDocStat='1' and EntryStat='E'";
        $ResDocCount = fexecute($DocCountSql);
        while($GetDocCount=farray_fetch($ResDocCount))
        {
        	$ArrTcLcId[]=$GetDocCount['TcLcId'];
        }
		//print_r($ArrTcLcId);
        $ImplodeTcLcId = "'".implode("','", $ArrTcLcId)."'";
        if ($ImplodeTcLcId!='') 
        {
        	$TcLcDocCondi = " and TcLcId IN($ImplodeTcLcId)";
        }
        
        // $CollegeCondition="";
		// if ($sel_college!='') 
		// {
		// 	$CollegeCondition=" and StuSrcCgId='$sel_college'";
		// }

       // echo $SqlStudentList = "SELECT * from TcLcMaster  where TcLcMode='$TcLc_Type' and StuSnNo='$sel_session' and StuFacId='$sel_faculty' and StuCoId='$sel_course' and TcLcStat='1' and EntryStat='E' $CollegeCondition $TcLcDocCondi";
        //$SqlStudentList = "SELECT * from TcLcMaster  where TcLcMode='$TcLc_Type' and StuSnNo='$sel_session' and StuFacId='$sel_faculty' and StuCoId='$sel_course' and TcLcStat='1' and EntryStat='E' $TcLcDocCondi";
        $SqlStudentList = "SELECT * from TcLcMaster  where TcLcMode='$TcLc_Type'  and StuFacId='$sel_faculty' and StuCoId='$sel_course' and TcLcStat='1' and EntryStat='E' $TcLcDocCondi";
        $ResStudentList=fexecute($SqlStudentList);
        $Count=0;
        while($GetStudentList=farray_fetch($ResStudentList))
        {
	        extract($GetStudentList);
	        $DestColgName = "Not Applicable";
	        ///if ($StuDestCgId!='0') 
	        if ($StuDestCgId >"0") 
	        {
	        	$DestColgName = get_val("SELECT CgName FROM `Colleges` where CgId='$StuDestCgId' limit 1","CgName");
	        }
	        else
	        {
	        	$DestColgName = $TcLcOtherUniv;
	        }
	        
	       	$sqlIcr = "SELECT Batch,Name, Father, Mother,Mobile,EMail,Sex,Caste,PhyHand,BirthDate from icrregnforms where uniq_id ='$StuUniqId' and StuId='$StuId' limit 1";
	        $RessqlIcr=fexecute($sqlIcr);
	       	$GetsqlIcr=farray_fetch($RessqlIcr);
			extract($GetsqlIcr);

			$StudentName = $Name." ".$Father." ".$Mother;
			$StuCaste=get_val("select CatCode from CtCatMaster where CatId='$Caste' limit 1","CatCode");
        	$StuPhyHand=get_val("select PhyHandName from PhyHandMaster where PhyHandId='$PhyHand' limit 1","PhyHandName");
        	if($StuPhyHand==''){$StuPhyHand="NA";}
        	$GetCdSpFlag = get_val("select CdSpFlag from codes where CdType='TcLc' and CdId='$TcLc_Type' limit 1","CdSpFlag");
			$CfBrId=GetMasterId(branch,$StuEmId);
			$BrName=GetMasterName(branch,$CfBrId);
			if($Batch=="BR_CHG"){$sign="*";}else{$sign="";}
        	?>
	        <tr>
		        <td style="text-align:center; vertical-align:middle;"><? echo ++$Count; ?></td>
		        <!-- <td style="text-align:center; vertical-align:middle;"><? echo $TcLcReqNo; ?></td> -->
		        <td style="text-align:center; vertical-align:middle;"><? echo $sign.$StuRgNo; ?></td>
		        <td style="text-align:left; vertical-align:middle;"><? echo $StudentName; ?></td>
		        <td style="text-align:center; vertical-align:middle;"><? echo $Mobile; ?></td>
		        <!-- <td style="text-align:center; vertical-align:middle;"><? echo $EMail; ?></td> -->
		        <td style="text-align:center; vertical-align:middle;"><? echo $BrName; ?></td>
		        <td style="text-align:center; vertical-align:middle;"><? echo $Sex; ?></td>
		        <td style="text-align:center; vertical-align:middle;"><? echo $StuCaste; ?></td>
		        <td style="text-align:center; vertical-align:middle;"><? echo $StuPhyHand; ?></td>
		        <td style="text-align:left; vertical-align:middle;"><? echo $DestColgName; ?></td>
		        <td style="text-align:left; vertical-align:middle;">
		        	<!-- <a href="UploadMultipleDoc.php?A=<?echo base64_encode($TcLcId);?>&B=<?echo base64_encode('TCLC')?>">
						<i class="fa fa-file-text-o" aria-hidden="true" style="color:#ff8d00;font-size:15px;font-weight: bold;"></i> View All Documents
					</a> -->
					<a href="#" class="open-AddBookDialog btn btn-sm view_data" id="<?php echo $TcLcId; ?>" ><i class="fa fa-file" aria-hidden="true" style="color:#ff8d00;font-size:15px;"></i> View Document</a>
		        </td>
		        <td style="text-align:center; vertical-align:middle;">
		        	<?
		        		$DisableCombo="";
		        		if ($StuPayStat == 3) //After payment confirmation disable TcLcApproval
		        		{
		        			//$DisableCombo = "disabled";
		        		}
			        	$comboid="TcLcAppr_".$TcLcId;
			        	$OnchangeFuncRemk='TcLcRmk(this.value,'.$TcLcId.')';
			        	SelectCodes($condition,"1","",$comboid,$OnchangeFuncRemk,"","",'TCLC_APPRV',$DisableCombo);
			        	$disabled="";
			        	if ($SrcCgVeriStat==1) 
			        	{
			        		$disabled = "disabled";
			        	}
		        	?>
		        </td>
		        <td style="text-align:center; vertical-align:middle;">
		        	<input type="text" name="TcLcRemrk_<?echo $TcLcId;?>" id="TcLcRemrk_<?echo $TcLcId;?>"  <?echo $disabled;?> />
		        </td>
		        <td style="text-align:center; vertical-align:middle;">

					<?
					///$ArrDupDocs=array(5,6);
					$ArrDupDocs=array(3);//Migration
		        	//if ($SrcCgVeriStat==1 and $StuPayStat == 3)
		        	{
		        		if($SrcCgVeriStat==0 || $SrcCgVeriStat==2)
						{
							$ChkDisabled = "disabled";
							$style="display:none";
						}
						elseif($SrcCgVeriStat==1 && $TcLcGenStat==0)
						{
							$ChkDisabled = "";
							$style="";
							$ChkLable="";
						}
		        		elseif($TcLcGenStat==1 )
						{
							$ChkDisabled = "disabled";
							$style="display:none";
							$ChkLable ="<span style='color:green;'>Generated";
						}
						elseif($TcLcGenStat==0 )
						{
							$ChkDisabled= "enabled" ;
							$ChkLable="";
						}
						// if(in_array($TcLcMode,$ArrDupDocs))
						// {
						// 	if($GetCdSpFlag=='|N|' and $UnivVeriStat==1)
						// 	{
							
						// 	}
						// }
						// elseif(!in_array($TcLcMode,$ArrDupDocs))
						{
							//if(($GetCdSpFlag=='|Y|' and $DestCgVeriStat==1) or ($GetCdSpFlag=='|N|'))
							if(($GetCdSpFlag=='|Y|' ) or ($GetCdSpFlag=='|N|'))
							{
							?>
								<!-- <input type="checkbox" name="TcLcGen_<?echo $TcLcId;?>" id="TcLcGen_<?echo $TcLcId;?>" value="1" onclick="TcLcGen('<?echo $TcLcId;?>')" <?echo $ChkDisabled;?>> <?echo $ChkLable;?> -->
								<!-- <input type="button" name="TcLcGen_<?echo $TcLcId;?>" id="TcLcGen_<?echo $TcLcId;?>" value="Final Submit" class="btn  btn-sm"  onclick='return UploadTcLc("TcLcGen_<?echo $TcLcId;?>");' <?echo $ChkDisabled;?>> <?echo $ChkLable;?>  -->

								<!-- <input type="button" style="<?echo $style;?>" name="TcLcGen_<?echo $TcLcId;?>" id="TcLcGen_<?echo $TcLcId;?>" value="Final Submit" class="btn  btn-sm"  onclick='ajax_combo3("ApplyTcLcVerifySave.php","#TcLcApprvFrom","#ShowStudList","",".body_overlay","ApprvTcLc","<?echo $TcLcId; ?>")' <?echo $ChkDisabled;?>> <?echo $ChkLable;?>  -->
								<input type="button" style="<?echo $style;?>" name="TcLcGen_<?echo $TcLcId;?>" id="TcLcGen_<?echo $TcLcId;?>" value="Final Submit" class="btn  btn-sm"  onclick='ajax_combo3("ApplyTcLcVerifySave.php","#TcLcApprvFrom","#ShowStudList","",".body_overlay","ApprvTcLcGen","<?echo $TcLcId;?>")' <?echo $ChkDisabled;?>> <?echo $ChkLable;?> 
							<?	
							}
						}
		        		
	        		}
	        		?>
		        </td>
			<?
				if($SrcCgVeriStat>0)
				{
			?>
		        <script>
		        	$("#<? echo $comboid; ?>").val("<? echo $SrcCgVeriStat; ?>");
		        	$("#TcLcRemrk_<?echo $TcLcId;?>").val("<? echo $SrcCgVeriRmk; ?>");
		    	</script>
			<?
				}
				if($TcLcGenStat==1)
				{
			?>
					<script>
			        	$("#<? echo $comboid; ?>").prop("disabled", true);
			        	$("#TcLcGen_<?echo $TcLcId;?>").prop("checked", true);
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
        $("#TcLcGen_"+TcLcId).hide();
    }
    else if(TcLcRmkval=='1')
    {
		$("#TcLcGen_"+TcLcId).show();
		$("#TcLcRemrk_"+TcLcId).attr('disabled',true);
        $("#TcLcRemrk_"+TcLcId).val('');
    }
    else
    {
        $("#TcLcRemrk_"+TcLcId).attr('disabled',true);
        $("#TcLcRemrk_"+TcLcId).val('');
        $("#TcLcGen_"+TcLcId).hide();
    }
}

function TcLcGen(TcLcId)
{
	var Checked=$("#TcLcGen_"+TcLcId).prop("checked");
	if(Checked == true)
	{
		$("#TcLcAppr_"+TcLcId).prop("disabled", true);
	}
	else
	{
		//$("#TcLcAppr_"+TcLcId).prop("disabled", false);
	}
	
	//	alert(TcLcGenval);
}
</script>