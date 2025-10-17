<table id="myTable" class="table table-hover" width="100%">
    <thead>
        <tr>
            <th style="text-align:center">No.</th>
            <th style="text-align:left">Student Name</th>
            <th style="text-align:center">Mobile No.</th>
            <th style="text-align:center">Email Id</th>
            <th style="text-align:center">Gender</th>
            <th style="text-align:center">Category</th>
            <th style="text-align:center">Specially Abled</th>
            <th style="text-align:center">Action</th>
            <th style="text-align:center">Remark</th>
            <th style="text-align:center">Upload File</th>
            <th style="text-align:center">Generate</th>
        </tr>
    </thead>
    <tbody>
        <?
      
        $SqlStudentList = "SELECT * from TcLcMaster  where TcLcMode='$Req_Type' and StuSnNo='$sel_session' and StuFacId='$sel_faculty' and StuCoId='$sel_course' and TcLcStat='1' and EntryStat='E'";
        $ResStudentList=fexecute($SqlStudentList);
        $Count=0;
        while($GetStudentList=farray_fetch($ResStudentList))
        {
	        extract($GetStudentList);
            $FileNameFinal="../uploads/DupCertiUploads/".$StuUniqId."/";
	        $sqlIcr = "SELECT Name, Father, Mother,Mobile,EMail,Sex,Caste,PhyHand,BirthDate from icrregnforms where uniq_id ='$StuUniqId' limit 1";
	        $RessqlIcr=fexecute($sqlIcr);
	       	$GetsqlIcr=farray_fetch($RessqlIcr);
			extract($GetsqlIcr);
			$StudentName = $Name." ".$Father." ".$Mother;
			$StuCaste=get_val("select CatCode from CtCatMaster where CatId='$Caste' limit 1","CatCode");
        	$StuPhyHand=get_val("select PhyHandName from PhyHandMaster where PhyHandId='$PhyHand' limit 1","PhyHandName");
        	if($StuPhyHand==''){$StuPhyHand="NA";}
        	//$GetCdSpFlag = get_val("select CdSpFlag from codes where CdType='TcLc' and CdId='$TcLc_Type' limit 1","CdSpFlag");
        	?>
	        <tr>
		        <td style="text-align:center; vertical-align:middle;"><? echo ++$Count; ?></td>
		        <td style="text-align:left; vertical-align:middle;"><? echo $StudentName; ?></td>
		        <td style="text-align:center; vertical-align:middle;"><? echo $Mobile; ?></td>
		        <td style="text-align:center; vertical-align:middle;"><? echo $EMail; ?></td>
		        <td style="text-align:center; vertical-align:middle;"><? echo $Sex; ?></td>
		        <td style="text-align:center; vertical-align:middle;"><? echo $StuCaste; ?></td>
		        <td style="text-align:center; vertical-align:middle;"><? echo $StuPhyHand; ?></td>
		        <td style="text-align:center; vertical-align:middle;">
		        	<?
			        	$comboid="TcLcAppr_".$TcLcId;
			        	$OnchangeFuncRemk='TcLcRmk(this.value,'.$TcLcId.')';
			        	SelectCodes($condition,"1","",$comboid,$OnchangeFuncRemk,"","",'TCLC_APPRV');
			        	$disabled="";
			        	if ($UnivVeriStat==1) 
			        	{
			        		$disabled = "disabled";
			        	}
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
					//$ArrDupDocs=array(5,6);
		        	if ($UnivVeriStat==1 and $StuPayStat == 3)
		        	{
		        		if($TcLcGenStat==1)
						{
							$ChkDisabled = "disabled";
						}
						elseif($TcLcGenStat==0)
						{
							$ChkDisabled= "enabled" ;
						}
						/* if(in_array($TcLcMode,$ArrDupDocs))
						{ */
							if($UnivVeriStat==1)
							{
								?>
								<input type="checkbox" name="TcLcGen_<?echo $TcLcId;?>" id="TcLcGen_<?echo $TcLcId;?>" value="1" onclick="TcLcGen('<?echo $TcLcId;?>')" <?echo $ChkDisabled;?>>
								<?
							}
						//}
						/* elseif(!in_array($TcLcMode,$ArrDupDocs))
						{ */
							/* if(($GetCdSpFlag=='|Y|' and $DestCgVeriStat==1) or ($GetCdSpFlag=='|N|'))
							{
							?>
								<input type="checkbox" name="TcLcGen_<?echo $TcLcId;?>" id="TcLcGen_<?echo $TcLcId;?>" value="1" onclick="TcLcGen('<?echo $TcLcId;?>')" <?echo $ChkDisabled;?>>
							<?	
							} */
						//}
		        		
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