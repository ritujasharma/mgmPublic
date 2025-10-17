<?
require_once("../shared/shared_files.php");
extract($_POST);
if($sel_subject_mast!='N' and $sel_subject_mast!='')
{
?>
<style>
.mytable>tbody>tr>td, .mytable>tbody>tr>th, .mytable>thead>tr>td, .mytable>thead>tr>th {
    padding: 2px;
	font-size:12px!important;
}
.wrap table {
}
table tr td {
	border-collapse:collapse !important;
    border: 1px solid #c5bfbf !important; 
	font-size:12px!important;
}
table.head tr td {
    background: #eee;
}
.inner_table {
}
.block
{
	display: block;
}
</style>
<div class="wrap" style="margin-top:10px;">
	<table class="table mytable table-hover table-bordered table-inverse" style="margin-bottom:0px;">
		<tr style="background-color: #d8d6d4;">
			<th width="15%" style="padding-left:05px;">Subject Name</th>
			<th width="85%" style="padding-left:05px;">
				<span style="padding-left:005px;">Part</span>
				<span style="padding-left:180px;">Head</span>
				<span style="padding-left:180px;">Paper</span>
				<span style="padding-left:180px;">Section</span>
				<span style="padding-left:160px;">Sub Section</span>
			</th>
		</tr>
	</table>
	<div class="inner_table">
		<table id="myTable" class="table mytable table-hover table-bordered table-inverse">
		<?
		$roman_array_name=array("I","II","III","IV","V","VI","VII","VIII","IX","X");
		$roman_array_code=array("1","2","3","4","5","6","7","8","9","10");
		$sql="select * from ExamSub where  EsType='S' and EsThPr='S' and EsEmId='$EmId' and EsStrId='$sel_branch' AND EsId='$sel_subject_mast' and EntryStat='1' ORDER BY EsId limit 1";
		$res=fexecute($sql);
		$i=0;
		while($data=farray_fetch($res))
		{
			$EsId=$data['EsId'];
			$EsCode=$data['EsCode'];
			$EsName=$data['EsName'];
			$EsMaxMarks=$data['EsMaxMarks'];
			$EsPassMarks=$data['EsPassMarks'];
		?>
		<tr>
			<td width="15%" style="padding-left:05px;vertical-align:middle;"><? echo $EsCode." - ".$EsName;?>
				<span style="margin-left:05px; color:red;"><?echo $EsPassMarks." / ".$EsMaxMarks;?></span>
				<a onclick='return ajax_combo3("edit_subject.php","#subject","#edit_msg","",".body_overlay","EditSubjectMaster","<? echo $EsId; ?>");'><i class="fa fa-pencil-square fa-lg" aria-hidden="true"></i></a>
				<b>|</b>
				<a onclick='ajax_combo3("delete_subject.php","#subject","#show_subject","",".body_overlay","<? echo $EsId; ?>");'><i class="fa fa-trash fa-lg" aria-hidden="true"></i></a>
			</td>
			<td width="85%" style="padding-left:05px;padding-top:0px;">
		<?	
			$sql1="select * from ExamSub where EsType='E' and EsParent='$EsId' and EntryStat='1' ORDER BY EsId";
			$res1=fexecute($sql1);
			$ecnt=0;
			while($data1=farray_fetch($res1))
			{
				$Ebordertop="";
				if($ecnt>0){$Ebordertop="border-top:1px solid #c5bfbf;";} $ecnt++;
				$EEsThPr=$data1['EsThPr']; 
				$EEsThPr=get_val("select CdDesc from ". TABLE_CODES ." where CdType='part' and CdCode='$EEsThPr' limit 1","CdDesc");
				$EEsId=$data1['EsId'];
				$EEsMaxMarks=$data1['EsMaxMarks'];
				$EEsPassMarks=$data1['EsPassMarks'];
				?>
					<span class="block" style="<?echo $Ebordertop;?>">
						<span class="block" style="width:16%;margin:0px; padding:3px 0px 3px 05px;"><?echo $EEsThPr;?>
							<span style="float:right; color:red;"><?echo $EEsPassMarks." / ".$EEsMaxMarks;?>
								<a onclick='return ajax_combo3("edit_subject.php","#subject","#edit_msg","",".body_overlay","EditSubjectMaster","<? echo $EEsId; ?>");'><i class="fa fa-pencil-square fa-lg" aria-hidden="true"></i></a>
								<b>|</b>
								<a onclick='ajax_combo3("delete_subject.php","#subject","#show_subject","",".body_overlay","<? echo $EEsId; ?>");'><i class="fa fa-trash fa-lg" aria-hidden="true"></i></a>
							</span>
						</span>
					</span>
				<?
				
				$sql2="select * from ExamSub where EsType='H' and EsParent='$EEsId' and EntryStat='1' ORDER BY EsId";
				$res2=fexecute($sql2);
				$hcnt=0;
				while($data2=farray_fetch($res2))
				{
					$Hbordertop="";
					if($hcnt>0){$Hbordertop="border-top:1px solid #c5bfbf;";} $hcnt++;
					$HEsThPr=$data2['EsThPr'];
					$HEsThPr=get_val("select CdDesc from ". TABLE_CODES ." where CdType='EHIH' and CdCode='$HEsThPr' limit 1","CdDesc");
					$HEsId=$data2['EsId'];
					$HEsMaxMarks=$data2['EsMaxMarks'];
					$HEsPassMarks=$data2['EsPassMarks'];
				?>
					<span class="block" style="<?echo $Hbordertop;?> margin:0px 0px 0px 210px;">
						<span class="block" style="width:22%; padding:3px 0px 3px 0px;"><? echo $HEsThPr;?>
							<span style="float:right; color:red;"><?echo $HEsPassMarks." / ".$HEsMaxMarks;?>
								<a onclick='return ajax_combo3("edit_subject.php","#subject","#edit_msg","",".body_overlay","EditSubjectMaster","<? echo $HEsId; ?>");'><i class="fa fa-pencil-square fa-lg" aria-hidden="true"></i></a>
								<b>|</b>
								<a onclick='ajax_combo3("delete_subject.php","#subject","#show_subject","",".body_overlay","<? echo $HEsId; ?>");'> <i class="fa fa-trash fa-lg" aria-hidden="true"></i></a>
							</span>
						</span>
					</span>
				<?
				
					$sql3="select * from ExamSub where EsType='P' and EsParent='$HEsId' and EntryStat='1' ORDER BY EsThPr, EsId";
					$res3=fexecute($sql3);
					$pcnt=0;
					while($data3=farray_fetch($res3))
					{
						$Pbordertop="";
						if($pcnt>0){$Pbordertop="border-top:1px solid #c5bfbf;";} $pcnt++;
						$PEsThPr=$data3['EsThPr'];
						$PEsThPr=str_replace("P","Paper - ",$PEsThPr);
						$PEsThPr=str_replace("NA","Not Applicable",$PEsThPr);
						$PEsId=$data3['EsId'];
						$PEsMaxMarks=$data3['EsMaxMarks'];
						$PEsPassMarks=$data3['EsPassMarks'];
					?>
						<span class="block" style="<?echo $Pbordertop;?> margin:0px 0px 0px 420px;">
							<span class="block" style="width:25%; padding:3px 0px 3px 0px;"><? echo $PEsThPr;?>
								<span style="float:right; color:red;"><?echo $PEsPassMarks." / ".$PEsMaxMarks;?>
									<a onclick='return ajax_combo3("edit_subject.php","#subject","#edit_msg","",".body_overlay","EditSubjectMaster","<? echo $PEsId; ?>");'><i class="fa fa-pencil-square fa-lg" aria-hidden="true"></i></a>
									<b>|</b>
									<a onclick='ajax_combo3("delete_subject.php","#subject","#show_subject","",".body_overlay","<? echo $PEsId; ?>");'> <i class="fa fa-trash fa-lg" aria-hidden="true"></i></a>
								</span>
							</span>
						</span>
					<?
					
						$sql4="select * from ExamSub where EsType='Sx' and EsParent='$PEsId' and EntryStat='1' ORDER BY EsThPr, EsId";
						$res4=fexecute($sql4);
						$scnt=0;
						while($data4=farray_fetch($res4))
						{
							$Sbordertop="";
							if($scnt>0){$Sbordertop="border-top:1px solid #c5bfbf;";} $scnt++;
							$SEsThPr=$data4['EsThPr']; 
							if($SEsThPr=="NA")
							{
								$SEsThPr=str_replace("NA","Not Applicable",$SEsThPr);
							}
							else
							{
								$SEsThPr="Section - ".$SEsThPr;
							}
							$SEsId=$data4['EsId'];
							$SEsMaxMarks=$data4['EsMaxMarks'];
							$SEsPassMarks=$data4['EsPassMarks'];
						?>
							<span class="block" style="<?echo $Sbordertop;?> margin:0px 0px 0px 640px;">
								<span class="block" style="width:36%; padding:3px 0px 3px 0px;"><? echo $SEsThPr;?>
									<span style="float:right; color:red;"><?echo $SEsPassMarks." / ".$SEsMaxMarks;?>
										<a onclick='return ajax_combo3("edit_subject.php","#subject","#edit_msg","","","EditSubjectMaster","<? echo $SEsId; ?>");'><i class="fa fa-pencil-square fa-lg" aria-hidden="true"></i></a>
										<b>|</b>
										<a onclick='ajax_combo3("delete_subject.php","#subject","#show_subject","",".body_overlay","<? echo $SEsId; ?>");'><i class="fa fa-trash fa-lg" aria-hidden="true"></i></a>
									</span>
								</span>
							</span>
						<?
								
							$sql5="select * from ExamSub where EsType='Sbx' and EsParent='$SEsId' and EntryStat='1' ORDER BY EsThPr, EsId";
							$res5=fexecute($sql5);
							$sbcnt=0;
							while($data5=farray_fetch($res5))
							{
								$Sbbordertop="";
								if($sbcnt>0){$Sbbordertop="border-top:1px solid #c5bfbf;";} $sbcnt++;
							$SbEsThPr=$data5['EsThPr'];
							if($SbEsThPr=="NA")
							{
								$SbEsThPr=str_replace("NA","Not Applicable",$SbEsThPr);
							}else
							{
								$position=array_search($SbEsThPr,$roman_array_code);
								$SbEsThPr="Sub Section - ".$roman_array_name[$position];
							}
							$SbEsId=$data5['EsId'];
							$SbEsMaxMarks=$data5['EsMaxMarks'];
							$SbEsPassMarks=$data5['EsPassMarks'];
							?>
								<span class="block" style="<?echo $Sbbordertop;?> margin:0px 0px 0px 850px;">
									<span class="block" style="width:80%; padding:3px 0px 3px 0px;"><? echo $SbEsThPr;?>
										<span style="float:right; color:red;"><?echo $SbEsPassMarks." / ".$SbEsMaxMarks;?>
											<a onclick='return ajax_combo3("edit_subject.php","#subject","#edit_msg","","","EditSubjectMaster","<? echo $SbEsId; ?>");'><i class="fa fa-pencil-square fa-lg" aria-hidden="true"></i></a>
											<b>|</b>
											<a onclick='ajax_combo3("delete_subject.php","#subject","#show_subject","",".body_overlay","<? echo $SbEsId; ?>");'> <i class="fa fa-trash fa-lg" aria-hidden="true"></i></a>
										</span>
									</span>
								</span>
							<?
							}
						}
					}
				}
			}
			?>
			</td>
			<?
		}
		?>
			</tr>
		</table>
	</div>
</div>
<? }
elseif($sel_subject_mast=='N' and AUTOCLGCODE=='True')
{
	$SubCount=1;
	//$SFacCode=get_val("select SFacCode from Faculty where CfFacId='$sel_faculty' limit 1","SFacCode");
	//$FcCode=get_val("select FcCode from Faculty where CfFacId='$sel_faculty' limit 1","FcCode");
	//$CoCode=get_val("select CoCode from Courses where CfCoId='$sel_course' limit 1","CoCode");
	//$branch_code=get_val("select branch_code from branch where CfBrId='$sel_branch' limit 1","branch_code");
	$EmCode=get_val("select EmCode from Exams where EmId='$EmId' limit 1","EmCode");
	
	//Count Of Available Subject For Selected Exam...
	$ExamSubCnt=get_val("select count(EsId) as cnt from ExamSub where EsEmId='$EmId' and EsStrId='$sel_branch' and EsType='S' and EsThPr='S' and EntryStat='1'","cnt");
	
	$ExamMaxCnt=get_val("select max(RIGHT(EsCode,2)) as MaxEmCode from ExamSub where EsEmId='$EmId' and EsStrId='$sel_branch' and EsType='S' and EsThPr='S' and EntryStat='1'","MaxEmCode");

	if($ExamSubCnt<$ExamMaxCnt)
	{
		$sql1="select RIGHT(EsCode,2) as MaxEmCode from ExamSub where EsEmId='$EmId' and EsStrId='$sel_branch' and EsType='S' and EsThPr='S' and EntryStat='1'";
		$res1=fexecute($sql1);
		unset($Arr_MaxEmCode);
		while($data1=farray_fetch($res1))
		{
			$Arr_MaxEmCode[]=$data1['MaxEmCode'];
		}
		
		foreach($Arr_MaxEmCode as $key => $value)
		{
			if($SubCount<10){
				$SubCount='0'.$SubCount;
			}
			if(!in_array($SubCount,$Arr_MaxEmCode) and $Check=="")
			{
				$EsCode=$EmCode.$SubCount;
				$Check="Y";
			}
			$SubCount++;
		}
	}
	else
	{
		$SubCount=$SubCount+$ExamSubCnt;
	
		if($SubCount<10){
			$SubCount='0'.$SubCount;
		}
		
		$SubCount="2".$SubCount;
		
		//Auto Generated Subject Code...
		$EsCode=$EmCode.$SubCount;
	}
	
	
?>
	<script>
		$(document).ready(function(){
			$("#subject_code").val('<?echo $EsCode;?>');
			//$("#EsOmrCode").val('<?echo $EsCode;?>');
			$("#subject_code").prop("readonly", true);
			//$("#EsOmrCode").prop("readonly", true);
		});
	</script>
<?
}
?>
