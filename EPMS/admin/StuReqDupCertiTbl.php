<?
$ShowPagination='1';
require("../shared/shared_files.php");
?>
<div class="col-md-12 abc" style="padding:0px;">
	<div class="table-responsive">
    <table id="myTable" class="table table-hover">
    <thead>
				<tr>
					<th style="text-align:center;">No.</th>
					<th style="text-align:center;">Source Status</th>
					<th style="text-align:center;">View</th>
					<th style="text-align:center;">Payment Status</th>
					<th style="text-align:center;">Status</th>
					<th style="text-align:center;">Action</th>
				</tr>
			</thead>
            <tbody>
                <?
                $FileName_Final="../uploads/".$UniqId."/";
				$perPage = new PerPage("5");
				$paginationlink = "TcLcTbl.php?page=";
				$formid='#DupReqForm';
				$responseid='#ShowList';
				$loaderclass='.body_overlay';
				$page = 1;
				if(!empty($_REQUEST["page"]))
				{
					$page = $_REQUEST["page"];
				}
				$start = ($page-1)*$perPage->perpage;
				if($start < 0) { $start = 0; }
				$Sql="select * from ".TABLE_TCLCMASTER." where TcLcMode='$Req_Type' and  StuFacId='$sel_faculty' and StuCoId ='$sel_course' and StuBrId='$sel_branch' and StuEmId='$EmId' and TcLcStat='1' and StuUniqId='$UniqId'"; 
				$Query =  $Sql . " limit " . $start . "," . $perPage->perpage; 
				$Result=fexecute($Query);
                $Count=$start;
                while($Row=farray_fetch($Result))
                {
                    extract($Row);
                    $FacultyName = get_val("SELECT FcDesc FROM `Faculty` where CfFacId='$StuFacId' limit 1","FcDesc");
					$CourseName = get_val("SELECT CoName FROM `Courses` where CfCoId='$StuCoId' limit 1","CoName");
					$BranchName = get_val("SELECT branch_name FROM `branch` where CfBrId='$StuBrId' limit 1","branch_name");
                    $ExamName = get_val("SELECT EmName FROM `Exams` where EmId='$StuEmId' limit 1","EmName");
                    if ($UnivVeriStat==0) 
                    {
                        $UniversityVeriStat ="Pending";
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
                    $TcLcGenStatval="";
                    $TcLcGenHref="";
                    if($TcLcGenStat=='1')
					{
                        $FileNameFinal="../uploads/DupCertiUploads/".$StuUniqId."/";
                        $TcLcGenHref=$FileNameFinal.$UnivFile;
                        
                        $TcLcGenStatval = "<a target='_blank' style='color:green;text-decoration:none;' href='".$TcLcGenHref."'>View Certificate</a>";
                    }

                    $HrefLabel="Offline Payment";
					$Color="red";
					if($StuPayStat>1)
					{
						$HrefLabel="View Payment Details";
						$Color="green";
					}
                    ?>
                    <tr>
                    <td style="text-align:center;"><? echo ++$Count; ?></td>
                    <td style="text-align:center;"><?echo $UniversityVeriStat . $UnivVeriRmkVal;?></td>
                    <td style="text-align:center;"><span style="color:green;"><?
						 if($TcLcFile!='')
						 {
							?><a href="#" class="ModalDocumentViewer" style="color:green; text-decoration:none;" data-toggle="modal" data-target="#ModalView" data-prod-id="Profile" data-id="<? echo $FileName_Final.$TcLcFile; ?>" title="View Document">
                            View File
                        	</a><?
						 }
                        ?></span></td>
                        <td style="text-align:center;">
							<a href="DupCertiPayment.php?A=<?echo base64_encode($TcLcId);?>" style="color:<? echo $Color; ?>; text-decoration:none;" target="_BLANK"><? echo $HrefLabel; ?></a>
                        </td>
                        <td style="text-align:center;">
							<? echo $TcLcGenStatval; ?>
                        </td>
                        <td style="text-align:center;">
							<?
							$HideDel="";
							if($SrcCgVeriStat>0 or $StuPayStat>1)
							{
								$HideDel = "pointer-events:none";
							}
							?>
							<a href="#" onclick="return DeleteEntry(<?echo $TcLcId;?>);" style="<?echo $HideDel;?>">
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