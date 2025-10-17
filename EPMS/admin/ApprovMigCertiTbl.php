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
            <!-- <th style="text-align:center">Specially Abled</th>
            <th style="text-align:left">Destination College</th> -->
            <th style="text-align:center;">Document</th>
            <th style="text-align:center">Action</th>
            <th style="text-align:center">Remark</th>
            <th style="text-align:center">Upload File</th>
            <th style="text-align:center">Generate</th>
        </tr>
    </thead>
    <tbody>
        <?
        $CollegeCondition="";
		if ($sel_college!='') 
		{
			$CollegeCondition=" and StuSrcCgId='$sel_college'";
		}
		$IsTcAppr = get_val("select count(*) as cnt from TcLcMaster where TcLcMode='1' and StuSnNo='$sel_session' and StuFacId='$sel_faculty' and StuCoId='$sel_course' and SrcCgVeriStat='1' and StuPayStat='3' and TcLcStat='1' and EntryStat='E'","cnt");
		if ($IsTcAppr==0) 
		{
			$ShowRecords = 0;
		}
		else
		{
			$ShowRecords = 1;
			$SqlStudentList = "SELECT * from TcLcMaster  where TcLcMode='$TcLc_Type' and StuSnNo='$sel_session' and StuFacId='$sel_faculty' and StuCoId='$sel_course' and SrcCgVeriStat='1' and StuPayStat='3' and TcLcStat='1' and EntryStat='E' $CollegeCondition";
	        $ResStudentList=fexecute($SqlStudentList);
	        $Count=0;
	        while($GetStudentList=farray_fetch($ResStudentList))
	        {
	        	
				extract($GetStudentList);
				$FileNameFinal="../uploads/MigCertiUnivUploads/".$StuUniqId."/";
		        $DestColgName = "Not Applicable";
		        ///if ($StuDestCgId!='0') 
		        if ($StuDestCgId >"0") 
		        {
		        	$DestColgName = get_val("SELECT CgName FROM `Colleges` where CgId='$StuDestCgId' limit 1","CgName");
		        }
		        else
		        {
		        	$DestColgName = "Not Applicable";
		        }
		        
		        $sqlIcr = "SELECT Name, Father, Mother,Mobile,EMail,Sex,Caste,PhyHand,BirthDate from icrregnforms where uniq_id ='$StuUniqId' and StuId='$StuId' limit 1";
		        $RessqlIcr=fexecute($sqlIcr);
		       	$GetsqlIcr=farray_fetch($RessqlIcr);
				extract($GetsqlIcr);
				$StudentName = $Name." ".$Father." ".$Mother;
				$StuCaste=get_val("select CatCode from CtCatMaster where CatId='$Caste' limit 1","CatCode");
	        	$StuPhyHand=get_val("select PhyHandName from PhyHandMaster where PhyHandId='$PhyHand' limit 1","PhyHandName");
	        	if($StuPhyHand==''){$StuPhyHand="NA";}
	        	$GetCdSpFlag = get_val("select CdSpFlag from codes where CdType='TcLc' and CdId='$TcLc_Type' limit 1","CdSpFlag");
	        	?>
		        <tr>
			        <td style="text-align:center; vertical-align:middle;"><? echo ++$Count; ?></td>
			        <td style="text-align:center; vertical-align:middle;"><? echo $TcLcReqNo; ?></td>
			        <td style="text-align:left; vertical-align:middle;"><? echo $StudentName; ?></td>
			        <td style="text-align:center; vertical-align:middle;"><? echo $Mobile; ?></td>
			        <td style="text-align:center; vertical-align:middle;"><? echo $EMail; ?></td>
			        <td style="text-align:center; vertical-align:middle;"><? echo $Sex; ?></td>
			        <td style="text-align:center; vertical-align:middle;"><? echo $StuCaste; ?></td>
			        <!-- <td style="text-align:center; vertical-align:middle;"><? //echo $StuPhyHand; ?></td>
			        <td style="text-align:left; vertical-align:middle;"><? //echo $DestColgName; ?></td> -->
			        <td style="text-align:left; vertical-align:middle;">
		        		<a href="#" class="open-AddBookDialog btn btn-sm view_data" id="<?php echo $TcLcId; ?>" ><i class="fa fa-file" aria-hidden="true" style="color:#ff8d00;font-size:15px;"></i> View Document</a>
		        	</td>
			        <td style="text-align:center; vertical-align:middle;">
						<?
							$disabled="";
							if ($UnivVeriStat==1) 
							{
								$disabled = "disabled";
							}
				        	$comboid="TcLcAppr_".$TcLcId;
				        	$OnchangeFuncRemk='TcLcRmk(this.value,'.$TcLcId.')';
				        	SelectCodes($condition,"1","",$comboid,$OnchangeFuncRemk,"","",'TCLC_APPRV',$disabled);
				        	
			        	?>
			        </td>
			        <td style="text-align:center; vertical-align:middle;">
			        	<input type="text" name="TcLcRemrk_<?echo $TcLcId;?>" id="TcLcRemrk_<?echo $TcLcId;?>"  <?echo $disabled;?> />
			        </td>
					<td style="text-align:center;vertical-align: middle;">
						<?if($UnivFile==''){?>
						<label style="color:blue; margin:0px !important; cursor:pointer;" id="Lbl<? echo $TcLcId; ?>">
							<span id="ImgName"></span>
							<input type="file" style="display: none;" name="Doc<? echo $TcLcId; ?>" id="Doc<? echo $TcLcId; ?>" onchange="return CheckUploaded(this,'Lbl<? echo $TcLcId; ?>','ImgName');" />Browse
						</label>
						<?}
						elseif($UnivFile!='')
						{
							?>
							<!-- <a href="#" class="ModalDocumentViewer" style="color:green; text-decoration:none;" data-toggle="modal" data-target="#ModalView" data-prod-id="Profile" data-id="<? echo $FileNameFinal.$UnivFile; ?>" title="View Document">View File</a> -->    
							<a target="_Blank" href="<? echo $FileNameFinal.$UnivFile; ?>" title="View Document">View File</a> 
							<?
						}
						?>
					</td>
					<td style="text-align:center; vertical-align:middle;">
						<?
							///$CheckTcGenStat = get_val("select TcLcGenStat from TcLcMaster where StuUniqId='$StuUniqId' and TcLcMode='1' and TcLcStat='1' limit 1","TcLcGenStat");
							$DestCgSql ="select * from TcLcMaster where StuUniqId='$StuUniqId' and StuId='$StuId' and TcLcMode='1' and TcLcStat='1'";
						    $ResDestCgSql = fexecute($DestCgSql);

						    while($RowDestCgSql=farray_fetch($ResDestCgSql))
						    {
						        $DestCollegeId[] = $RowDestCgSql['StuDestCgId'];
						        $TcReqId[] = $RowDestCgSql['TcLcId'];
						        $TcGenStat[] = $RowDestCgSql['TcLcGenStat'];
						    }
						    foreach ($TcReqId as $key => $value) 
						    {
						        $TempDestCgId = $DestCollegeId[$key];
						        $TempTcGenStat = $TcGenStat[$key];
						        if ($TempDestCgId=='-1' and $TempTcGenStat=='1') 
						        {
						            $FinalTcReqId[]=$value;
						        }
						    }
						    if(empty($FinalTcReqId))
				            ///if ($CheckTcGenStat==0)
				            {
				            	echo "NA";
				            	///new_alert('fa fa-warning', 'WARNING', 'Transfer Certificate not generated at college level...!', 'Red', 'close','','','');
				            }
	                		else
	                		{
	                	?>
								<input type="checkbox" name="TcLcGen_<?echo $TcLcId;?>" id="TcLcGen_<?echo $TcLcId;?>" value="1" onclick="TcLcGen('<?echo $TcLcId;?>')" <?echo $ChkDisabled;?>>
						<?
							}
						?>
					</td>
				<?
					if($UnivVeriStat>0)
					{
				?>
			        <script>
			        	$("#<? echo $comboid; ?>").val("<? echo $UnivVeriStat; ?>");
			        	$("#TcLcRemrk_<?echo $TcLcId;?>").val("<? echo $UnivVeriRmk; ?>");
			        	$("#<? echo $comboid; ?>").trigger('change');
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
		    <?
			}
		}
	    if($Count==0 or $ShowRecords==0){?>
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
		$("#TcLcAppr_"+TcLcId).prop("disabled", false);
	}
	
	//	alert(TcLcGenval);
}
</script>