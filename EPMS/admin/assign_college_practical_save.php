<?php 
require_once("../shared/shared_files.php");
extract($_POST);
$login_id=$_SESSION['login_id'];
$SpclId=$_REQUEST['del_id'];
$SpclValue=$_REQUEST['spcl_value'];
$TimeStamp=date('Y-m-d h:i:s');
$sel_faculty=$FacId;
if ($SpclValue=='Td_Exam') 
{
	$ArrBlank=['ExmId','sel_sup_fact','FacId','sel_course','sel_branch','EmId','sel_pracsubject'];
	foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?> <script type="text/javascript">
    	$("#ShowList").hide();
    </script> <?
	select_exm_def("","","","form-control input-sm",$disabled,"where ExmStat='1' and SnNo='$sel_session'",$onclick,'','1','');
}
elseif ($SpclValue=='Td_Fac') 
{
	$ArrBlank=['FacId','sel_course','sel_branch','EmId','sel_pracsubject'];
	foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?> <script type="text/javascript">
    	$("#ShowList").hide();
    </script> <?
	select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("assign_college_practical_save.php","#assign_center","#td_course","",".body_overlay","Td_Course")',"","FacId","FacId","1");
}
elseif ($SpclValue=='Td_Course') 
{

	$ArrBlank=['sel_course','sel_branch','EmId','sel_pracsubject'];
	foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?> <script type="text/javascript">
    	$("#ShowList").hide();
    </script> <?

	//$condition="where CfFcId='$FacId'";

    select_course($condition,"1","","","form-control input-sm",$disabled,'ajax_combo3("assign_college_practical_save.php","#assign_center","#td_branch","",".body_overlay","Td_Branch");','','','','1','','','','','','','','1');
    $condition="";
    
}
elseif ($SpclValue=='Td_Branch') 
{
	$ArrBlank=['sel_branch','EmId','sel_pracsubject'];
	foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?> <script type="text/javascript">
    	$("#ShowList").hide();
    </script> <?
	select_branch("1","","","form-control input-sm",$disabled,"",'ajax_combo3("assign_college_practical_save.php","#assign_center","#DivExam","",".body_overlay","Exam");','','1');
}
elseif ($SpclValue=='Exam') 
{
	$ArrBlank=['EmId','sel_pracsubject'];
	foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?> <script type="text/javascript">
    	$("#ShowList").hide();
    </script> <?
	?><label style="padding-left:0;" class="control-label" for="textinput">Exam</label><span style="color:red"> *</span> <?
	select_exam("1","","","form-control input-sm",$disabled," and EmId in (select EmId from Exams where CfCoId='$sel_course' and CfBrId='$sel_branch' and EntryStat='1')",'ajax_combo3("assign_college_practical_save.php","#assign_center","#Td_Subject","",".body_overlay","Subject");',$label,"","1");
}
elseif ($SpclValue=='Subject') 
{
	?> <script type="text/javascript">
    	$("#ShowList").hide();
    </script> <?
	select_practicalsubject("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("assign_college_practical_save.php","#assign_center","#ShowList","",".body_overlay","ShowCollegeList");','1');
}
elseif ($SpclValue=='ShowCollegeList') 
{?>
<script type="text/javascript">
    	$("#ShowList").show();
</script>
<div class="col-md-8 col-md-offset-2">
	<div class="row">
			<? 
			$ImplodeSubFetch=implode($sel_pracsubject, "|");
			$m_query="select * from ". TABLE_ASSIGN_COLLEGE ." where SnNo='$sel_session' and ExmId='$ExmId' and FcId='$FacId' and CoId='$m_sel_course' and BrId='$sel_branch' and EmId='$EmId' and Sub_id like '%|$ImplodeSubFetch|%' and Centre_type='PR' and EntryStat='1'"; 
			$res = fexecute($m_query);
			while($info=farray_fetch($res))
			{
				 $old_co_id[]=$oldcgid=$info['CgId'];
				?>
				<input type="hidden" name="old_cg_id[]" value="<? echo $oldcgid;?>">
				
				<?
				
			}  ?>
		<div class="wrap">
			<table class="table mytable table-hover table-bordered table-inverse" style="margin-bottom:0px;">
				<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
					<th width="07%" style="padding-left:10px;">No.</th>
					<th width="77%" style="padding-left:10px;">Name of College</th>
					<th width="16%" style="text-align:center;">Assign<br>
					<input type="button" id="toggle" value="Select All" style="color:Black;" onClick="do_this()" /></th>
				</tr>
			</table>
			<div class="inner_table">
				<table class="table mytable table-hover table-bordered table-inverse">
				<?php
				if (PARAM_CONFIG_MODE=='MGM') 
				{
					$query = "select * from Colleges where CfFcId='$sel_faculty' and CgId IN(select distinct(CgId) from ". TABLE_COCOLLEGES ." where CfCoId ='$m_sel_course' and SnNo='$m_sel_session' )";
				}else{
					$query = "select distinct(CfCgId) from " . TABLE_COCOLLEGES ." where `CfCoId`='$m_sel_course' and SnNo='$m_sel_session'"; 
				}
					 
				$result = fexecute($query);
				$fnum_rows=fnum_rows($result);
				$m_count=0;
				while($rows=farray_fetch($result))
				{
					if (PARAM_CONFIG_MODE=='MGM') 
					{
						$m_id = $rows['CgId'];
						$m_name=$rows['CgName'];
					}
					else
					{
						$m_id = $rows['CfCgId'];
						$m_name = get_val("select CgName from " . TABLE_COLLEGE . " where CgId='$m_id' limit 1","CgName");
					}
					$m_count++; 
					//$count=get_val("select count(*) as cnt from ". TABLE_ASSIGN_ROLE ." where FcId='$sel_faculty' and CoId='$m_sel_course' and BrId='$sel_branch' and EmId='$EmId' and EsId='$sel_subject' and CgId='$m_id' and Centre_type='PR'","cnt"); 
				//	$disabled="";
				//	if ($count>0)
				//	{
					//	$disabled="disabled";
					?>
			<!--		<input type="hidden" name="disabled_arr[]" value="<?php //echo $m_id;?>"> -->
					<?
				//	} 
					?>
					<tr>
						<td width="07%" style="padding-left:10px;"><?php echo $m_count; ?></td>
						<td width="77%" style="padding-left:10px;"><?php echo $m_name; ?></td>
						<td width="16%" style="text-align:center;">
							<input type="checkbox" name="assign[]" id="assign" value="<?php echo $m_id;?>"<?php if (in_array ($m_id,$old_co_id)){ echo "checked"; }?>/>
						</td>
					</tr>
				<?php } 
				if ($fnum_rows==0) 
					{
						?><tr><td colspan="4" align="center"><p style="color: red;">Please Assign Course To College..!</p></td></tr><?
					} ?>
				
				</table>
			</div>
		</div>
	</div>
</div><br><br><br>
<?
}elseif ($SpclValue=='SaveCollege') 
{
	$ArrBlank=['sel_session','ExmId','sel_sup_fact','FacId','sel_course','sel_branch','EmId','sel_pracsubject'];
	foreach($ArrBlank as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
            exit();
        }
    }
    $CountCheck=sizeof($assign);
    if (empty($assign) or $CountCheck=='0') 
    {
    	new_alert('fa fa-warning', 'WARNING', 'Please Select Atleast One College...!', 'Red', 'close','','','',$Element);
            exit();
    }
    $ImplodeSubFetch=implode($sel_pracsubject, "|");
    $chk_duplicate=get_val("select count(*) as cnt from ". TABLE_ASSIGN_COLLEGE ." where SnNo='$sel_session' and ExmId='$ExmId' and FcId='$FacId' and CoId='$m_sel_course' and BrId='$sel_branch' and EmId='$EmId' and Sub_id like '%|$ImplodeSubFetch|%' and Centre_type='PR' and EntryStat='1'","cnt"); 
	if($chk_duplicate!=0)
	{	
		$del_query="update ". TABLE_ASSIGN_COLLEGE ." set EntryStat='0' where SnNo='$sel_session' and ExmId='$ExmId' and FcId='$FacId' and CoId='$m_sel_course' and BrId='$sel_branch' and EmId='$EmId' and Sub_id like '%|$ImplodeSubFetch|%' and Centre_type='PR'"; 
		/* if ($dis>0) 
			{
			$disabled_arr=implode(",",$disabled_arr);
			$del_query=$del_query." and CgId NOT IN($disabled_arr)";
			} */
			$del_res=fexecute($del_query);			
	}
    foreach($assign as $colg_id)
	{
		$ImplodeSub="|".implode($sel_pracsubject, "|")."|";
	 	$sql_insert="insert into ". TABLE_ASSIGN_COLLEGE ." (`Div_id`, `Dis_id`, `SnNo`,`ExmId`,`FcId`, `CoId`, `BrId`, `EmId`,`Sub_id`, `CgId`, `Centre_type`,`EntryUser`,`EntryTime`,`EntryStat`) values ('-1','-1','$sel_session','$ExmId','$FacId','$sel_course','$sel_branch','$EmId','$ImplodeSub','$colg_id','PR','$login_id','$TimeStamp','1')";
		$res_insert=fexecute($sql_insert);
	}
	if($res_insert) 
    {
        new_alert('fa fa-check', 'SUCCESS', 'College Assigned Successfully...!', 'Green', 'close');
        ?><script>ajax_combo3("assign_college_practical_save.php","#assign_center","#ShowList","",".body_overlay","ShowCollegeList");</script><?
        exit(); 
    }else
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Assigned College...!', 'Red', 'close');
        ?><script>ajax_combo3("assign_college_practical_save.php","#assign_center","#ShowList","",".body_overlay","ShowCollegeList");</script><?
        exit();
    }

}
mysqli_close($conn);
?>