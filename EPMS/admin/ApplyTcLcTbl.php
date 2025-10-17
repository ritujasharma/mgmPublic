<?
$ShowPagination='1';
require("../shared/shared_files.php");
$ArrEleCaption=['No.','Destination College','Source Status','Destination Status','View','Payment Status','Status','Action'];
$GetCdSpFlag = get_val("select CdSpFlag from codes where CdType='TcLc' and CdId='$TcLc_Type' limit 1","CdSpFlag");
$GetCdCode = get_val("select CdCode from codes where CdType='TcLc' and CdId='$TcLc_Type' limit 1","CdCode");
?>
<div class="col-md-12 abc" style="padding:0px;">
	<div class="table-responsive">
		<table id="myTable" class="table table-hover">
			<thead>
				<tr>
					<th style="text-align:center;">No.</th>
					<th style="text-align:center;">PRN No.</th>
					<!--<th style="text-align:center;">Request Code</th>
					<th style="text-align:center;">PRN No.</th>
					<th>Faculty</th>
					<th>Course</th>
					<th>Branch</th>
					<th>Exam</th> -->
					<?if($GetCdSpFlag=='|Y|'){ ?>
						<th>Destination College</th>
					<? } ?>
					<th style="text-align:center;">Source Status</th>
					<!-- <th>Source Remark</th> -->
					<?if($GetCdSpFlag=='|Y|'){ ?>
						<!-- <th style="text-align:center;">Destination Status</th> -->
					<? } ?>
					<!-- <th>Destination Remark</th> -->
					<?if($GetCdCode=="MC"){?>
					<th style="text-align:center;">Payment Status</th>
					<?}?>
					<th style="text-align:center;">Certificate Status</th>
					<th style="text-align:center;">Upload Docs</th>
					<th style="text-align:center;">Action</th>
				</tr>
			</thead>
			<tbody>
				<?
				$FileName_Final="../uploads/TcLcUploads/".$UniqId."/";
				///$ArrDupDocs=array(5,6);
				$ArrDupDocs=array(3);
				$CollegeCondition="";
				if ($sel_college!='') 
				{
					$CollegeCondition=" and StuDestCgId='$sel_college'";
				}
		
				$perPage = new PerPage("5");
				$paginationlink = "TcLcTbl.php?page=";
				$formid='#TcLcForm';
				$responseid='#TcLcList';
				$loaderclass='.body_overlay';
				$page = 1;
				if(!empty($_REQUEST["page"]))
				{
					$page = $_REQUEST["page"];
				}
				$start = ($page-1)*$perPage->perpage;
				if($start < 0) { $start = 0; }
				$Sql="select * from ".TABLE_TCLCMASTER." where TcLcMode='$TcLc_Type' and  StuFacId='$sel_faculty' and StuCoId ='$sel_course' and StuBrId='$sel_branch' and StuEmId='$EmId' and TcLcStat='1' and StuUniqId='$UniqId' $CollegeCondition"; 
				$Query =  $Sql . " limit " . $start . "," . $perPage->perpage; 
				$Result=fexecute($Query);
				$Count=$start;
				while($Row=farray_fetch($Result))
				{
					extract($Row);
					$TcLcDocumentCount = get_val("select count(*) as DocCount from TcLcDocs where TcLcId='$TcLcId' and TcLcDocStat='1'","DocCount");

					$FacultyName = get_val("SELECT FcDesc FROM `Faculty` where CfFacId='$StuFacId' limit 1","FcDesc");
					$CourseName = get_val("SELECT CoName FROM `Courses` where CfCoId='$StuCoId' limit 1","CoName");
					$BranchName = get_val("SELECT branch_name FROM `branch` where CfBrId='$StuBrId' limit 1","branch_name");
					$ExamName = get_val("SELECT EmName FROM `Exams` where EmId='$StuEmId' limit 1","EmName");
					$DestColgName = "Not Applicable";

					$PaymentType = get_val("select PaymentType from PaymentResponse where UniqId='$StuUniqId' and Module='$GetCdCode' and ShId='$StuDestCgId' limit 1","PaymentType");
					
					if($StuDestCgId>'0') 
					{
						$DestColgName = get_val("SELECT CgName FROM `Colleges` where CgId='$StuDestCgId' limit 1","CgName");
						$DestiVeriStat = get_val("SELECT CdDesc FROM `codes` where CdId='$DestCgVeriStat' and CdType='TCLC_APPRV' limit 1","CdDesc");
					}
					if($StuDestCgId=='-1')
					{
						$DestColgName = $TcLcOtherUniv;
						$DestiVeriStat = "-";
					}

					if ($DestiVeriStat=='2' and $DestCgVeriRmk=='') {$DestCgVeriRmk="";}

					if(in_array($TcLcMode,$ArrDupDocs)  and $SrcCgVeriStat == 1)///comment
					{
						if ($UnivVeriStat==0) 
						{
							$UniversityVeriStat ="<span>Pending</span>";
						}
						else
						{
							$UniversityVeriStat = get_val("SELECT CdDesc FROM `codes` where CdId='$UnivVeriStat' and CdType='TCLC_APPRV' limit 1","CdDesc");
						}
						$UnivVeriRmkVal="";
						if ($UnivVeriStat=='2' and $UnivVeriRmk!='') 
						{
							 $UnivVeriRmkVal=" | " .$UnivVeriRmk;
						}
					}
					else///comment
					{ 
						if ($SrcCgVeriStat==0) 
						{
							$SourceVeriStat ="<span>Pending</span>";
						}
						else
						{
							$SourceVeriStat = get_val("SELECT CdDesc FROM `codes` where CdId='$SrcCgVeriStat' and CdType='TCLC_APPRV' limit 1","CdDesc");
						}
						$SrcCgVeriRmkVal="";
						////if ($SourceVeriStat=='2' and $SrcCgVeriRmk!='') 
						if ($SrcCgVeriStat=='2' and $SrcCgVeriRmk!='') 
						{
							$SrcCgVeriRmkVal=" | " .$SrcCgVeriRmk;
						}
					} 
					
					$TcLcGenStatval="";
					$TcLcGenHref="";
					if($TcLcGenStat=='1')
					{
						
						if(in_array($TcLcMode,$ArrDupDocs))
						{
							$FileNameFinal="../uploads/MigCertiUnivUploads/".$StuUniqId."/";
							$TcLcGenHref=$FileNameFinal.$UnivFile;
						}
						else
						{
							$TcLcGenHref="ApplyTcLcCerti.php?uniq_id=$UniqId&TcLc_Type=$TcLc_Type";
						}
						//$TcLcGenStatval = "<a target='_blank' style='color:green;text-decoration:none;' href='".$TcLcGenHref."'>View Certificate</a>";
						$TcLcGenStatval="Certificate Generated";
					}
					
					$HrefLabel="Offline Payment";
					$PayOnlnHrefLabel="Online Payment";
					$Color="red";

					if($StuPayStat>1)
					{
						$HrefLabel="View Payment Details";
						$PayOnlnHrefLabel="View Payment Details";
						$Color="green";
					}
				?>
					<tr>
						<td style="text-align:center;"><? echo ++$Count; ?></td>
						<td style="text-align:center;"><? echo $StuRgNo; ?></td>
						<!-- <td style="text-align:center;"><? echo $TcLcReqNo; ?></td> -->
						<?if($GetCdSpFlag=='|Y|'){ ?>
							<td><? echo $DestColgName; ?></td>
						<? } ?>
						<td style="text-align:center;">
							<?
							if(in_array($TcLcMode,$ArrDupDocs) and $SrcCgVeriStat == 1)///comment
							{
								echo "<span>".$UniversityVeriStat . $UnivVeriRmkVal."</span>";
							}
							else///comment
							{ 
								echo "<span>".$SourceVeriStat . $SrcCgVeriRmkVal."</span>";
							}
							?>
						</td>
						<?if($GetCdSpFlag=='|Y|'){ ?>
							<!-- <td style="text-align:center;"><? echo $DestiVeriStat;?></td> -->
						<? } ?>
						
						<!-- <td style="text-align:center;">
							<span style="color:green;">
							<?
							/*if($TcLcFile!='')
							{*/
								?>
									<a href="#" class="ModalDocumentViewer" style="color:green; text-decoration:none;" data-toggle="modal" data-target="#ModalView" data-prod-id="Profile" data-id="<? ///echo $FileName_Final.$TcLcFile; ?>" title="View Document">
		                            View File
		                        	</a>
	                        	<?
							/*}*/
							?>
							</span>
						</td> -->
						<?if($GetCdCode=="MC")
						{?>
							<td style="text-align:center;">
								<?
								if ($StuPayStat==1 OR ($StuPayStat>1 and $PaymentType==2)) 
								{
									?>
									<a href="TcLcPayment.php?A=<?echo base64_encode($TcLcId);?>" style="color:<? echo $Color; ?>; text-decoration:none;" target="_BLANK"><? echo $HrefLabel; ?></a>
									<?
								}
								if ($StuPayStat==1) 
								{
									echo " | ";
								}
								if ($StuPayStat==1 OR ($StuPayStat>1 and $PaymentType==1))
								{
									?>
									<a href="AdmFeesPayOnline.php?A=<? echo base64_encode($TcLcId)?>&B=<?echo base64_encode('TCLC');?>" style="color:<? echo $Color; ?>; text-decoration:none;" target="_BLANK"><? echo $PayOnlnHrefLabel; ?></a>
									<?
								}
								?>
							</td>
						<?}?>
						<td style="text-align:center;">
							<? echo $TcLcGenStatval; ?>
						</td>
						<td align="center">
							<?
								if($TcLcDocumentCount>0)
								{
									$ViewDoc ='<span><i class="fa fa-file" aria-hidden="true" style="color:#ff8d00;font-size:15px;"></i> View Document</span>';
								}
								else
								{
									$ViewDoc ='<span><i class="fa fa-upload" aria-hidden="true" style="color:#21315e;font-size:15px;"></i> Upload Document</span>';
								}
							?>
							<a href="#"class="open-AddBookDialog btn btn-sm view_data" id="<?php echo $TcLcId; ?>" ><?echo $ViewDoc;?></a>
						</td>
						<td style="text-align:center;">
							<!-- <a href="#" onclick="return EditTcLc(<?echo $TcLcId;?>);">
								<i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:15px;"></i>
							</a> -->
							<?if ($SrcCgVeriStat==1 and $DestCgVeriStat==1){?>
								<!-- <b> | </b>
								<a href="#" onclick="return PayTcLc(<?//echo $TcLcId;?>);">
									<i class="fa fa-money" aria-hidden="true" style="color:black;font-size:15px;"></i>
								</a> -->	
							<?}?>
							<!-- <b> | </b> -->
							<?
							$HideDel="";
							if($StuPayStat>1)
							{
								$HideDel = "pointer-events:none";
							}
							?>
							<a href="#" onclick="return DeleteTcLc(<?echo $TcLcId;?>);" style="<?echo $HideDel;?>">
								<i class="fa fa-trash" aria-hidden="true" style="color:red;font-size:15px;"></i>
							</a>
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
</div>
<div class="col-md-12 abc">
<?
if(!empty($perpageresult))
{
    ?> <div id="pagination"><? echo $perpageresult; ?></div> <?
}
?>
</div>
<?

//echo "select PaymentType from PaymentResponse where UniqId='$StuUniqId' and Module='$GetCdCode' and ShId='$StuDestCgId' limit 1";
if($StuPayStat==1 and $PaymentType==1)
{
	$PBtnValue="Pay Fees Online";
	$PBtnOnclick='ajax_combo3("ExamFormViewSave.php","#ExamForm","#SaveMsg","",".body_overlay","PayExamForm")';
	$PBtnClass="btn-primary";
	if($PaymentId!='')
	{
		$PBtnValue="View Payment Details";
		$PBtnOnclick='window.location.href="ExamFormReceipt.php?A='.base64_encode($ElgId).'"';
		$PBtnClass="btn-success";
	}

	if($PaymentId=="" or ($PaymentId!="" and $PaymentMode=='ONLINE') )
	{?>
		<div class="form-group col-md-2" id="PayBtn">
			<div style="margin-top:25px;">  
				<input class="btn <? echo $PBtnClass; ?> btn-sm" type="button" name="btn_pay" id="btn_pay" value="<? echo $PBtnValue; ?>" onclick='<? echo $PBtnOnclick; ?>' style="width:100%;"/>
			</div>
		</div> <?
	}
} ?>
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