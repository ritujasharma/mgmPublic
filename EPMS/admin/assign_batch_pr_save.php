<?php
require_once("../shared/shared_files.php");
extract($_POST);
$login_id=$_SESSION['login_id'];
$SpclValue=$_REQUEST['spcl_value'];
$DelId=$_REQUEST['del_id'];
$TId=$_SESSION['TId'];
$GetRolesql="select RoleId,CntId from CtAssignRole where TeId='$TId' and Centre_type='PR' and Batch='1' order by id desc";//and AcptStat='Y'
$GetRoleRes=fexecute($GetRolesql);
$DataRole=farray_fetch($GetRoleRes);
$GetRole=$DataRole['RoleId'];
$CntId=$DataRole['CntId'];
if ($GetRole=='R10') 
{
	$Centcond="and CgId='$CntId' ";
}
else
{
	$Centcond="";
}
$sel_subject=$_REQUEST['sel_pracsubject'];
if ($SpclValue=='Td_Exam') 
{
	$ArrBlank=['ExmId','sel_faculty','sel_course','sel_branch','EmId','sel_pracsubject','sel_center'];
	foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
	?> <script type="text/javascript">
    	$("#Td_List").hide();$("#btn_print").attr('disabled',true);
    </script> <?
	select_exm_def("1",0,"","form-control input-sm",$disabled,"where ExmStat='1' and SnNo='$sel_session'",'ajax_combo3("assign_batch_pr_save.php","#assign_batch","#td_fac","",".body_overlay","Td_Fac")','','1');
}
elseif ($SpclValue=='Td_Fac') 
{
	$ArrBlank=['sel_course','sel_branch','EmId','sel_pracsubject','sel_center'];
	foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
	?> <script type="text/javascript">
    	$("#Td_List").hide();$("#btn_print").attr('disabled',true);
    </script> <?
	select_faculty("","1","","","form-control input-sm","",'ajax_combo3("assign_batch_pr_save.php","#assign_batch","#td_course","",".body_overlay","Td_Course")','','','','1');
	
}
elseif ($SpclValue=='Td_Course') 
{
	$ArrBlank=['sel_branch','EmId','sel_pracsubject','sel_center'];
	foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
	?> <script type="text/javascript">
    	$("#Td_List").hide();$("#btn_print").attr('disabled',true);
    </script> <?
    select_course($condition,"1","","","form-control input-sm",$disabled,'ajax_combo3("assign_batch_pr_save.php","#assign_batch","#td_branch","",".body_overlay","Td_Branch");','','','','1','','','','','','','','1');
    $condition="";
}
elseif ($SpclValue=='Td_Branch') 
{
	$ArrBlank=['EmId','sel_pracsubject','sel_center'];
	foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
	?> <script type="text/javascript">
    	$("#Td_List").hide();$("#btn_print").attr('disabled',true);
    </script> <?
	select_branch("1","","","form-control input-sm",$disabled,"",'ajax_combo3("assign_batch_pr_save.php","#assign_batch","#td_semister","",".body_overlay","Td_Semister");','','1');
}
elseif ($SpclValue=='Td_Semister') 
{
	$ArrBlank=['sel_pracsubject','sel_center'];
	foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
	?> <script type="text/javascript">
    	$("#Td_List").hide();$("#btn_print").attr('disabled',true);
    </script> <?
	select_exam("1","","","form-control input-sm",$disabled," and EmId in (select EmId from Exams where CfCoId='$sel_course' and CfBrId='$sel_branch' and EntryStat='1')",'ajax_combo3("assign_batch_pr_save.php","#assign_batch","#td_subject","",".body_overlay","Subject");',$label,"","1");
}
elseif ($SpclValue=='Subject') 
{
	$ArrBlank=['sel_center'];
	foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
	?> <script type="text/javascript">
    	$("#Td_List").hide();$("#btn_print").attr('disabled',true);
    </script> <?
	select_practicalsubject("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("assign_batch_pr_save.php","#assign_batch","#Td_Center","",".body_overlay","Center");','');
}
elseif ($SpclValue=='Center') 
{
	$ArrBlank=['sel_center'];
	foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
	?> <script type="text/javascript">
    	$("#Td_List").hide();$("#btn_print").attr('disabled',true);
    </script> <?
    if (PARAM_CONFIG_MODE=='MGM') 
	{
	 	$FacCond="CfFcId='$sel_faculty' and";
	}
	select_center("1","0","","form-control input-sm","","  where $FacCond CgId IN(SELECT CgId from ". TABLE_ASSIGN_COLLEGE ." where FcId='$sel_faculty' and CoId='$m_sel_course'and BrId='$sel_branch' and EmId='$EmId' and Sub_id like '%|$sel_subject|%' and Centre_type='PR' and ExmId='$ExmId' and EntryStat='1') $Centcond",'ajax_combo3("assign_batch_pr_save.php","#assign_batch","#Td_List","",".body_overlay","StuList");',"1");
}
elseif ($SpclValue=='StuList') 
{
	?> <script type="text/javascript">
    	$("#Td_List").show();$("#btn_print").attr('disabled',false);
    </script> <?
	if($DelId=='1')
	{
		$ValidArray=['sel_session','ExmId','sel_faculty','sel_course','sel_branch','EmId','sel_pracsubject','sel_center'];
		foreach($ValidArray as $HtmlEle)
		{
		    if($$HtmlEle=='')
		    {
		        new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
		        exit();
		    }
		}
	}	
	$batch_input=get_val("select distinct(Batch_size) as btc_size from ". TABLE_BATCH_MASTER ." where Centre_id='$sel_center' and SnNo='$sel_session' and ExmId='$ExmId' and FacId='$sel_faculty' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and EsId='$sel_subject' and EntryStat='1'","btc_size");
?>
	<div class="col-md-12">
	<div class="row">
		<div class="tableFixHead">
			<table class="table" style="margin-bottom:0px; width: 100%;">
				<thead>
					<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
						<th width="05%" style="padding-left:10px;">No.</th>
						<th width="30%" style="padding-left:10px;">College Name</th>
						<th width="22%" style="padding-left:10px;">Name of Student</th>					
						<th width="20%" style="padding-left:10px;">PRN NO</th>					
						<th width="13%" style="padding-left:10px;text-align: left;">SEAT NO</th>					
						<th width="10%" style="padding-left:10px;">Batch Name</th>
					</tr>
				</thead>
			<tbody>
			<?php 
			$sql="select CgId FROM ". TABLE_ASSIGN_STUDENT ." where CenterId='$sel_center' and SnNo='$sel_session' and ExmId='$ExmId' and FacId='$sel_faculty' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and EsId='$sel_subject'";
			$res=fexecute($sql);unset($coll_list);
			while($row=farray_fetch($res))
			{
				$coll_list[]=$row['CgId'];
				//$coll_code_list[]=get_val("select CgCode from ". TABLE_COLLEGE ." where CgId='$coll_list'","CgCode");
			}

			$std_cnt=get_val("select SUM(Stu_count) as Stu_count from CtAssign_student_pr where CenterId='$sel_center' and SnNo='$sel_session' and ExmId='$ExmId' and FacId='$sel_faculty' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and EsId='$sel_subject' limit 1 ","Stu_count");
			 	

				if($DelId=='1')
				{
				 
					$sql="select Batch_name from ". TABLE_BATCH_MASTER ." where  Centre_id='$sel_center' and SnNo='$sel_session' and ExmId='$ExmId' and FacId='$sel_faculty' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and EsId='$sel_subject' and EntryStat='1' order by Batch_name asc";
					$res=fexecute($sql);unset($Batch_name);
					while($row=farray_fetch($res))
					{
						$Batch_name[]=$row['Batch_name'];
						?>
							<input type="hidden" name="HidBatchArr[]" value="<? echo $row['Batch_name']; ?>">
						<?
					}					
					if (sizeof($Batch_name)==0) 
					{
						?>
					<tr>
						<td colspan="6" align="center"><span style="color: red;text-align: center;">First Create Batch For Selected Combination..!</span></td>
					</tr>
						<?
					}
						$No_of_batches=($std_cnt/$batch_input);
						unset($stud_batch);
						for($x=0; $x < $No_of_batches; $x++)
						{
							$bch_name=$Batch_name[$x];
							for($xx=0; $xx < $batch_input; $xx++)
							{
								if (!empty($bch_name)) 
								{
									$stud_batch[]=$bch_name;
								}
							}
						}
				}
				elseif($DelId!='1')
				{
					$sql="select Batch_name from ". TABLE_BATCH_MASTER ." where  Centre_id='$sel_center' and SnNo='$sel_session' and ExmId='$ExmId' and FacId='$sel_faculty' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and EsId='$sel_subject' and EntryStat='1'";
					$res=fexecute($sql);unset($Batch_name);
					
					while($row=farray_fetch($res))
					{
						//$Batch_name[]=$row['Batch_name'];
						?>
							<input type="hidden" name="HidBatchArr[]" value="<? echo $row['Batch_name']; ?>">
						<?
					}
				}
						
				$query="select c.RgNo,e.EfCgId,e.EfRollNo from CtStuWrkFlwElgMaster as c inner join ExamForms as e on c.RgNo=e.EfRgId where c.SnNo='$m_sel_session' and c.ExmId='$ExmId' and c.WrkFlwId='5' and c.EmId='$EmId' and c.ElgStat='1' and c.Extra1 like '%|$sel_subject|%' and c.CgId in ( '" . implode($coll_list, "', '") . "') and c.SnNo=e.SnNo and c.ExmId=e.ExmId and c.EmId=e.EfEmId and c.CgId=e.EfCgId and e.EfRollNo!='' and e.EfPayStat in('E','S') order by e.EfRollNo ";
					//$query="select EfRgId as RgNo,EfRollNo,EfCgId from ExamForms where ExmId='$ExmId' and EfCgId in ( '" . implode($coll_list, "', '") . "') and EfEmId='$EmId' and EfRollNo!='' and EfPayStat='E' order by EfRollNo";
				
					$result = fexecute($query);
					$m_count=0;
					$k=0;
					
					while($rows=farray_fetch($result))
					{
						$m_reg_no = $rows['RgNo'];
						$EfCgId = $rows['EfCgId'];
						$EfRollNo = $rows['EfRollNo'];
						$CgName=get_val("select CgName from Colleges where CgId='$EfCgId' limit 1","CgName");
						$StudName=get_val("select concat(Name,' ',Father,' ',CfLastName) as FullName from icrregnforms where RgNo='$m_reg_no' limit 1","FullName");
						
           				$AllreadyBatchName=get_val("select Batch from CtAssignBatch where  CentreId='$sel_center' and SnNo='$sel_session' and ExmId='$ExmId' and FcId='$sel_faculty' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and EsId='$sel_subject' and Studid='$m_reg_no' limit 1","Batch");
						
						$m_count++;  
						?>
						<input type="hidden" name="roll_no[]" value="<?echo $m_reg_no;?>">
						<tr>
							<td  width="05%" style="padding-left:10px;"><?php echo $m_count; ?></td>
							<td  width="30%" style="padding-left:10px;"><?php echo $CgName; ?></td>
							<td  width="22%" style="padding-left:10px;"><?php echo $StudName; ?></td>
							<td  width="20%" style="padding-left:10px;"><? echo $m_reg_no; ?></td>
							<td  width="13%" style="padding-left:10px;"><? echo $EfRollNo; ?></td>
							<td  width="10%" style="padding-left:10px;">
							<? if($DelId=='1'){ ?>
								<input type="text" name="batch_assign[]" maxlength="5" value="<? echo $stud_batch[$k++];?>">
							<?}else{?>
								<input type="text" name="batch_assign[]" maxlength="5" value="<? echo $AllreadyBatchName;?>">
							<?} ?>
							<!--$stud_batch[$k++]	<input type="text" name="hidden_batch_assign[]" value="<?// echo $stud_batch[$k++];?>"> -->
							</td>
							
						</tr>
						
			  <?php } ?>
					</tbody>
				</table><br><br><br>	
			</div>
			
		</div>
	</div><?
}
elseif ($SpclValue=='AssignBatch') 
{
	$ValidArray=['sel_session','ExmId','sel_faculty','sel_course','sel_branch','EmId','sel_pracsubject','sel_center'];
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
	$uniqbatchArr=array_unique($batch_assign);
	if(sizeof($HidBatchArr)!=sizeof($uniqbatchArr))
	{
		new_alert('fa fa-warning', 'WARNING', 'Please Enter Batch Name Which is Defined in Batch Master...!', 'Red', 'close','','','',$HtmlEle);
	    exit();
	}
	$DelCtAssignBatch="delete from CtAssignBatch where SnNo='$sel_session' and ExmId='$ExmId' and FcId='$sel_faculty' and CoId='$m_sel_course' and BrId='$sel_branch' and EmId='$EmId' and EsId='$sel_subject' and CentreId='$sel_center'";
	$ResDel=fexecute($DelCtAssignBatch);
	
	foreach($roll_no as $key=>$r_no)
	{ 
	
		$sql_ins="INSERT INTO ". TABLE_ASSIGN_BATCH ." (`SnNo`, `ExmId`, `FcId`, `CoId`, `BrId`, `EmId`, `EsId`, `CentreId`, `Studid`, `Batch`) VALUES ('$sel_session','$ExmId','$sel_faculty','$m_sel_course','$sel_branch','$EmId','$sel_subject','$sel_center','$r_no','$batch_assign[$key]')";
	
		$res_ins = fexecute($sql_ins);
	}
	if ($res_ins) 
	{
		new_alert('fa fa-check', 'Success', 'Batches Assigned To Student Successfully...!', 'green', 'close','','','',$HtmlEle);
	    exit();
	}
	else
	{
		new_alert('fa fa-warning', 'WARNING', 'Failed To Assign Batches To Student...!', 'Red', 'close','','','',$HtmlEle);
	    exit();
	}
}
mysqli_close($conn);
?>