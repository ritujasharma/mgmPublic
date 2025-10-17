<?
require_once("../shared/shared_files.php");
extract($_POST);
$login_id=$_SESSION['login_id'];
$SpclValue=$_REQUEST['spcl_value'];
date_default_timezone_set('Asia/Kolkata');
$DelId=$_REQUEST['del_id'];
$date=date('Y-m-d h:i:s');
$TimeStamp=date('Y-m-d h:i:sa');
$sel_subject=$_REQUEST['sel_pracsubject'];
if ($SpclValue=='Td_Exam') 
{
	$ArrBlank=['ExmId','FacId','sel_course','sel_branch','EmId','sel_pracsubject','sel_center','batch_size'];
	foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
	?> <script type="text/javascript">
    	$("#ShowList").hide();
    </script> <?
	select_exm_def("",0,"","form-control input-sm",$disabled,"where ExmStat='1' and SnNo='$sel_session'",$onclick,'','1');
}
elseif ($SpclValue=='Td_Course') 
{
	$ArrBlank=['sel_course','sel_branch','EmId','sel_pracsubject','sel_center','batch_size'];
	foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
	?> <script type="text/javascript">
    	$("#ShowList").hide();
    </script> <?
	$condition="where CfFcId='$FacId'";
    select_course($condition,"1","","","form-control input-sm",$disabled,'ajax_combo3("batch_comb_save.php","#batch_master","#td_branch","",".body_overlay","Td_Branch");','','','','1','','','','','','','','1');
    $condition="";
}
elseif ($SpclValue=='Td_Branch') 
{
	$ArrBlank=['sel_branch','EmId','sel_pracsubject','sel_center','batch_size'];
	foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
	?> <script type="text/javascript">
    	$("#ShowList").hide();
    </script> <?
	select_branch("1","","","form-control input-sm",$disabled,"",'ajax_combo3("batch_comb_save.php","#batch_master","#DivExam","",".body_overlay","Exam");','','1');
}
elseif ($SpclValue=='Exam') 
{
	$ArrBlank=['EmId','sel_pracsubject','sel_center','batch_size'];
	foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
	?> <script type="text/javascript">
    	$("#ShowList").hide();
    </script> <?
	select_exam("1","","","form-control input-sm",$disabled," and EmId in (select EmId from Exams where CfCoId='$sel_course' and CfBrId='$sel_branch' and EntryStat='1')",'ajax_combo3("batch_comb_save.php","#batch_master","#Td_Subject","",".body_overlay","Subject");',"","","","1");
}
elseif ($SpclValue=='Subject') 
{
	$ArrBlank=['sel_pracsubject','sel_center','batch_size'];
	foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
	?> <script type="text/javascript">
    	$("#ShowList").hide();
    </script> <?
	select_practicalsubject("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("batch_comb_save.php","#batch_master","#Td_Center","",".body_overlay","Center");','');
}
elseif ($SpclValue=='Center') 
{
	$ArrBlank=['sel_center','batch_size'];
	foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
	?> <script type="text/javascript">
    	$("#ShowList").hide();
    </script> <?
    if (PRAM_CONFIG_MODE=='MGM') 
	{
		$FacCond="CfFcId='$sel_faculty' and";
	}
	select_center("1",$required,$size,"form-control input-sm",$disabled,"  where $FacCond CgId IN(SELECT CgId from ". TABLE_ASSIGN_COLLEGE ." where FcId='$FacId' and CoId='$m_sel_course'and BrId='$sel_branch' and EmId='$EmId' and Sub_id like '%|$sel_subject|%' and Centre_type='PR' and ExmId='$ExmId' and EntryStat='1')",'ajax_combo3("batch_comb_save.php","#batch_master","#ShowList","",".body_overlay","CollegeList");','1');
}
elseif ($SpclValue=='CollegeList') 
{
	?><script>$("#batch_size").val("");</script><?
	$cnt=get_val("select count(*) as num from ". TABLE_BATCH_MASTER ." where SnNo='$sel_session' and ExmId='$ExmId' and FacId='$FacId' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and EsId='$sel_subject' and Centre_id='$sel_center' and EntryStat='1'","num");

	if($cnt>='1')
	{
		$batch_size=get_val("select distinct(Batch_size) as b_size from ". TABLE_BATCH_MASTER ." where SnNo='$sel_session' and ExmId='$ExmId' and FacId='$FacId' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and EsId='$sel_subject' and Centre_id='$sel_center' and EntryStat='1'","b_size");
		?><script type="text/javascript">$("#ShowList").show();</script><?
	}
	if( $cnt >'0' ){ ?><script type="text/javascript">$("#create_batch").attr("disabled",true); </script> <? }
	else{?><script type="text/javascript">$("#create_batch").attr("disabled",false); </script> <?}

	if($cnt>='1'){
	?>	
	<table class="table mytable table-hover table-bordered table-inverse" style="margin-bottom:0px;">
						<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
							<th width="10%" style="text-align:center;">Name of Batch</th>
							<th width="10%" style="text-align:center;">From Date</th>
							<th width="10%" style="text-align:center;">To Date</th>
							<th width="10%" style="text-align:center;">From Time</th>
							<th width="10%" style="text-align:center;">To Time</th>
						</tr>
	<?	
	$sql1="select * from ". TABLE_BATCH_MASTER ." where SnNo='$sel_session' and ExmId='$ExmId' and FacId='$FacId' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and EsId='$sel_subject' and Centre_id='$sel_center' and EntryStat='1'";
					$res1=fexecute($sql1);
					while($row=farray_fetch($res1))
					{
						$btch_naame=$row['Batch_name'];
						$frm_dt=$row['From_date'];
						$to_dt=$row['To_date'];
						$Fromtime=$row['Time'];
						$ToTime=$row['ToTime'];
						$AutoId=$row['id'];
						$STime="FrmTime_".$AutoId;
				        $ETime="ToTime_".$AutoId;
				?>		
					<tr>
						<td width="10%" style="text-align: center;">
							<input type="text" name="batch_assign[]" maxlength="5" value="<?echo $btch_naame;?>">
							<input type="hidden" name="ArrAutoId[]" value="<?echo $AutoId;?>">
						</td>
						
						<td width="10%" style="text-align: center;">
							<input type="date" name="from_date[]" value="<?echo $frm_dt;?>" required="">
						</td>
						
						<td width="10%" style="text-align: center;">
							<input type="date" name="to_date[]" value="<?echo $to_dt;?>" required="">
						</td>
						
						<!-- <td width="10%" style="text-align: center;">
							<input type="text" name="start_time[]" value="<? echo $tme;?>" class="form-control input-sm">

						</td>
						<td width="10%" style="text-align: center;">
							<input type="text" name="start_time[]" value="<? echo $ToTime;?>" class="form-control input-sm">

						</td> -->
						<td width="10%" style="text-align: center;">
										
							<?
							SelectTime("1","","form-control input-sm","",$disabled,$condition,"return ChkTime(FrmTime_".$AutoId.", ToTime_".$AutoId.")","",$STime,$Fromtime);
							?>
						</td>
						<td width="10%" style="text-align: center;">
							<?
							SelectTime("1","","form-control input-sm","",$disabled,$condition,"return ChkTime(FrmTime_".$AutoId.", ToTime_".$AutoId.")","",$ETime,$ToTime);
							?>
						</td>
	               </tr>
	               <script type="text/javascript">
	               	$("#FrmTime_<?echo $AutoId;?>").val("<?echo $Fromtime;?>");
	               	$("#ToTime_<?echo $AutoId;?>").val("<?echo $ToTime;?>");
	               </script>								
				<?    } ?>	
	</table>
	<div class="col-md-12">	 
		<div style="margin-top:21px; text-align:center">
	      <button type="button" name="btn_update" onclick='return ajax_combo3("batch_comb_save.php","#batch_master","#Msg","",".body_overlay","UpdateBatch");'  class="btn btn-primary btn-sm" id="btn_update">Update Batch</button>
	      <button type="button" name="btn_delete" onclick='return ajax_combo3("batch_comb_save.php","#batch_master","#Msg","",".body_overlay","DeleteBatch");'  class="btn btn-danger btn-sm" id="btn_delete">Delete Batch</button><span style="color: red;">Before Delete Batch please check Marks Entry is Complete Or Not.</span>						  
		</div>		
	</div>
	<input type="hidden" name="mode" value="<?echo $mode; ?>">
	<?
	}

}
elseif ($SpclValue=='CreateBatch') 
{
	$ValidArray=['sel_session','ExmId','FacId','sel_course','sel_branch','EmId','sel_pracsubject','sel_center','batch_size'];
	foreach($ValidArray as $HtmlEle)
    {
        if($$HtmlEle=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
            exit();
        }
    }
	$cnt=get_val("select count(*) as num from ". TABLE_BATCH_MASTER ." where SnNo='$sel_session' and ExmId='$ExmId' and FacId='$FacId' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and EsId='$sel_subject' and Centre_id='$sel_center' and EntryStat='1'","num");
	if($cnt=='0'){?>
	<script type="text/javascript">$("#ShowList").show();</script>
	<div class="container-fluid">
	<div class="col-md-12">
	  
	  	<div class="row">
				<div class="table-responsive">
					<table class="table mytable table-hover table-bordered table-inverse" style="margin-bottom:0px;">
						<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
							<th width="10%" style="text-align:center;">Name of Batch</th>
							<th width="10%" style="text-align:center;">From Date</th>
							<th width="10%" style="text-align:center;">To Date</th>
							<th width="10%" style="text-align:center;">From Time</th>
							<th width="10%" style="text-align:center;">To Time</th>
						</tr>
						<?	 					
						$sql="select * from ". TABLE_ASSIGN_STUDENT ." where SnNo='$sel_session' and ExmId='$ExmId' and FacId='$FacId' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and EsId='$sel_subject' and CenterId='$sel_center'";
							$res=fexecute($sql);unset($stu_cnt);
							while($row=farray_fetch($res))
							{
								$stu_cnt[]=$row['Stu_count'];
							}
							if (sizeof($stu_cnt)==0) 
							{
								$SaveDis="disabled";
								?>
								<tr>
									<td colspan="4"><p style="font-size: 13px;color: red;text-align: center;">First Assign Student For Selected Center..!</p> </td>
								</tr>
								<?
							}
								$total_stu=array_sum($stu_cnt);
								$k=0;
								$alphabet = range('A', 'Z'); 
								$No_of_batches=($total_stu/$batch_size); 
									for($x=0; $x < $No_of_batches; $x++)
									{
										 $batch_name[]=str_repeat($alphabet[$x],2);?>
										 
										 <input type="hidden" name="abc[]" value="<? echo $alphabet[$x];?>">
										 <?
									}
						         
										$timepicker=0;  
										foreach($batch_name  as $key => $btch_name)
										{
											$STime="FrmTime_".$key;
									        $$STime=$ExmFrmTime;
									        $ETime="ToTime_".$key;
									        $$ETime=$ExmToTime;											
										?>
						
								<tr>
									<td width="10%" style="text-align: center;">
										<!--<input type="text" name="batch_assign_<?echo $key;?>[]" value="<?echo $btch_name;?>">-->
										<input type="text" name="batch_assign[]" maxlength="5" value="<?echo $btch_name;?>">
									</td>
									<?	
										$PracTime="select FromDate,ToDate from PracticalTimeTable where SnNo='$sel_session' and FacId='$FacId' and CoId='$sel_course' and EmId='$EmId' and SubId='$sel_subject' and CgId='$sel_center' and EntryStat='1'";
										$ReaPrac=fexecute($PracTime);
										$PracData=farray_fetch($ReaPrac);
										extract($PracData);
									?>
									<td width="10%" style="text-align: center;">
										<input type="date" name="from_date[]" value="<?echo $FromDate;?>" data-date-format="DD MMMM YYYY" required="" >
									</td>

									<td width="10%" style="text-align: center;">
										<input type="date" name="to_date[]" value="<?echo $ToDate;?>" required="">
									</td>
									
									<td width="10%" style="text-align: center;">
										
										<?
										SelectTime("1","","form-control input-sm","",$disabled,$condition,"return ChkTime(FrmTime_".$key.", ToTime_".$key.")","",$STime,$STime);
										 ?>
									</td>
									<td width="10%" style="text-align: center;">
										<?
										SelectTime("1","","form-control input-sm","",$disabled,$condition,"return ChkTime(FrmTime_".$key.", ToTime_".$key.")","",$ETime,$ETime);
										 ?>
									</td>
								</tr> 

										 <?}?> 						 
					</table>
				</div>
			</div>			
			<div class="col-md-12">	 
		
				<div style="margin-top:21px; text-align:center">
	              <button type="button" name="btn_save" id="btn_save" onclick='return ajax_combo3("batch_comb_save.php","#batch_master","#Msg","",".body_overlay","SaveBatch");' <? echo $SaveDis; ?> class="btn btn-primary btn-sm" id="btn_save">Save</button>						  
				</div>		
			</div>		
	  </div>
	</div>	
	<?}
}
elseif ($SpclValue=='SaveBatch') 
{
	$ValidArray=['sel_session','ExmId','FacId','sel_course','sel_branch','EmId','sel_pracsubject','sel_center','batch_size'];
	foreach($ValidArray as $HtmlEle)
    {
        if($$HtmlEle=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
            exit();
        }
    }
	if (sizeof($batch_assign)==0) 
	{
		new_alert('fa fa-warning', 'WARNING', 'Batch Name Should Not Be Empty...!', 'Red', 'close','','','',$HtmlEle);
            exit();
	}
	foreach($batch_assign as $key => $value)
	{
		
		$batch_assign1='FrmTime_'.$key; 
		$start_time=$_REQUEST[$batch_assign1];
		$ToTime=$_REQUEST["ToTime_".$key];
		if (PARAM_CONFIG_MODE=='MUHS') 
		{
			$FromDate=get_val("select FromDate from PracticalTimeTable where SnNo='$sel_session' and FacId='$FacId' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and SubId='$sel_subject' and CgId='$sel_center' and EntryStat='1' limit 1","FromDate");
			$ToDate=get_val("select ToDate from PracticalTimeTable where SnNo='$sel_session' and FacId='$FacId' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and SubId='$sel_subject' and CgId='$sel_center' and EntryStat='1' limit 1","ToDate");
			if ($from_date[$key] >= $FromDate and $to_date[$key] <= $ToDate) 
			{
				$sql="INSERT INTO ". TABLE_BATCH_MASTER ." (`SnNo`, `ExmId`, `FacId`, `CoId`, `BrId`, `EmId`, `EsId`, `Batch_size`, `Centre_id`, `Batch_name`, `From_date`, `To_date`, `Time`,`EntryStat`,`EnteryBy`,`EntryTime`,`ToTime`) VALUES ('$m_sel_session','$ExmId','$FacId','$m_sel_course','$sel_branch','$EmId','$sel_subject','$batch_size','$sel_center','$batch_assign[$key]','$from_date[$key]','$to_date[$key]','$start_time','1','$login_id','$TimeStamp','$ToTime')"; 

				$res=fexecute($sql);
			}
			else
			{
				new_alert('fa fa-warning', 'WARNING', 'Please Enter Date Which is Define in Practical Time Table...!', 'Red', 'close','','','',$HtmlEle);
	            exit();
			}
		}
		else
		{
			$sql="INSERT INTO ". TABLE_BATCH_MASTER ." (`SnNo`, `ExmId`, `FacId`, `CoId`, `BrId`, `EmId`, `EsId`, `Batch_size`, `Centre_id`, `Batch_name`, `From_date`, `To_date`, `Time`,`EntryStat`,`EnteryBy`,`EntryTime`,`ToTime`) VALUES ('$m_sel_session','$ExmId','$FacId','$m_sel_course','$sel_branch','$EmId','$sel_subject','$batch_size','$sel_center','$batch_assign[$key]','$from_date[$key]','$to_date[$key]','$start_time','1','$login_id','$TimeStamp','$ToTime')"; 

			$res=fexecute($sql);	
		}
	}
	if($res)
	{
		new_alert('fa fa-check', 'Success', 'Batches Created Successfully...!', 'Green', 'close','','','','');
		?>
		<script type="text/javascript">
			ajax_combo3("batch_comb_save.php","#batch_master","#ShowList","",".body_overlay","CollegeList");
		</script>
		<?
        exit();
    }
    else
    {
    	new_alert('fa fa-warning', 'WARNING', 'Failed To Create Batch...!', 'Red', 'close','','','',$HtmlEle);
        exit();
    }
}
elseif ($SpclValue=='UpdateBatch') 
{
	foreach($ArrAutoId as $key => $value)
	{
		
		$FromTime=$_REQUEST["FrmTime_".$value];
		$ToTime=$_REQUEST["ToTime_".$value];
		if (PARAM_CONFIG_MODE=='MUHS') 
		{
			$FromDate=get_val("select FromDate from PracticalTimeTable where SnNo='$sel_session' and FacId='$FacId' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and SubId='$sel_subject' and CgId='$sel_center' and EntryStat='1' limit 1","FromDate");
			$ToDate=get_val("select ToDate from PracticalTimeTable where SnNo='$sel_session' and FacId='$FacId' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and SubId='$sel_subject' and CgId='$sel_center' and EntryStat='1' limit 1","ToDate");
			if ($from_date[$key] >= $FromDate && $to_date[$key] <= $ToDate) 
			{
				$sql_up="UPDATE ". TABLE_BATCH_MASTER ." SET From_date='$from_date[$key]',To_date='$to_date[$key]',Time='$FromTime',ToTime='$ToTime' where SnNo='$sel_session' and  ExmId='$ExmId' and FacId='$FacId' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and EsId='$sel_subject' and Centre_id='$sel_center' and id='$value' "; //and Batch_name='$value'
				$res=fexecute($sql_up);
			}
			else
			{
				new_alert('fa fa-warning', 'WARNING', 'Please Enter Date Which is Define in Practical Time Table...!', 'Red', 'close','','','',$HtmlEle);
	            exit();
			}
		}
		else
		{
			$sql_up="UPDATE ". TABLE_BATCH_MASTER ." SET From_date='$from_date[$key]',To_date='$to_date[$key]',Time='$FromTime',ToTime='$ToTime' where SnNo='$sel_session' and  ExmId='$ExmId' and FacId='$FacId' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and EsId='$sel_subject' and Centre_id='$sel_center' and id='$value' and EntryStat='1' "; //and Batch_name='$value'
			$res=fexecute($sql_up);
		}
	}
	if($res)
	{
		new_alert('fa fa-check', 'Success', 'Batches Updated Successfully...!', 'Green', 'close','','','','');
		?>
		<script type="text/javascript">
			ajax_combo3("batch_comb_save.php","#batch_master","#ShowList","",".body_overlay","CollegeList");
		</script>
		<?
        exit();
    }
    else
    {
    	new_alert('fa fa-warning', 'WARNING', 'Failed To Update Batch...!', 'Red', 'close','','','',$HtmlEle);
        exit();
    }
}
elseif($SpclValue=='DeleteBatch')
{
	$sqldel_ctasss="delete FROM `CtAssignBatch` where SnNo='$sel_session' and ExmId='$ExmId' and FcId='$FacId' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and EsId='$sel_subject' and CentreId='$sel_center' ";
	$resctassign=fexecute($sqldel_ctasss);
	$fnum_rows1=fnum_rows($resctassign);
	
	$sqldelte="update `BatchMaster` set EntryStat='0',EnteryBy='$login_id' where SnNo='$sel_session' and ExmId='$ExmId' and FacId='$FacId' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and EsId='$sel_subject' and Centre_id='$sel_center'";
	$ResCt=fexecute($sqldelte);
	
	if ($ResCt or $resctassign) 
	{
		new_alert('fa fa-warning', 'WARNING', 'Batch Deleted Successfully...!', 'Red', 'close','','','',$HtmlEle);
		?>
		<script type="text/javascript">
			ajax_combo3("batch_comb_save.php","#batch_master","#ShowList","",".body_overlay","CollegeList");
		</script>
		<?
        exit();
	}
	
}

?>
<link rel="stylesheet" href="../css/jquery.timepicker.min.css">
<script src="../js/jquery.timepicker.min.js"></script>
<script type="text/javascript">

 function isNumber(evt) {   
    var iKeyCode = (evt.which) ? evt.which : evt.keyCode
    if (iKeyCode != 46 && iKeyCode > 31 && (iKeyCode < 48 || iKeyCode > 57)){
                    alert("Please enter numbers only");
        return false;
                    }
            return true;
        }  

</script>
