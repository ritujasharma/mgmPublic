<?
require_once("../shared/shared_files.php");
extract($_POST);
$login_id=$_SESSION['login_id'];
$date=date('Y-m-d h:i:s');
$condiLevelId=" CfLevelId IN ( '" . implode($sel_level, "', '") . "' )";

if($_GET['spcl_value']=='faculty')
{
    ?><script>$('.abc').hide(); $("#sel_clgtype").val('');$("#sel_level").val('');</script><?
    select_faculty("and SFacId='$sel_sup_fact'","1","","","form-control input-sm","",'ajax_combo3("assign_quota_ajax_save.php","#assign_quota","#tdsel_level","",".body_overlay","ShoeColvl");');
}

if($_GET['spcl_value']=='ShoeColvl')
{
    ?><script>$('.abc').hide(); $("#sel_clgtype").val('')</script><?

    $onclick='ajax_combo3("assign_quota_ajax_save.php","#assign_quota","#show_quota","",".body_overlay","show_quota")';
    select_level($condition,"1","1",$size,'multiselect-ui form-control input-sm','0',"Course Level","","",$onclick,$compl,$AllId,"1",$IsLabel,$IsEduDets); ?>
    <script>ajax_combo3("assign_quota_ajax_save.php","#assign_quota","#show_quota","",".body_overlay","show_quota")</script><?
}

elseif($_GET['spcl_value']=='clg_type')
{
    ?><script>$('.abc').hide(); $("#sel_clgtype").val('');</script><?
    select_cgtype('1','','',"form-control input-sm",'','','ajax_combo3("assign_quota_ajax_save.php","#assign_quota","#show_quota","",".body_overlay","show_quota");');
    ?>
    <script>ajax_combo3("assign_quota_ajax_save.php","#assign_quota","#show_quota","",".body_overlay","show_quota")</script><?
}

elseif($_GET['spcl_value']=='add_quotanew')
{
    $validArr=array($sel_faculty,$sel_cgtype);
    $validArrMsg=array("Please Select Faculty","Please Select College Type");
    foreach ($validArr as $key => $val) 
    {
        $error=$validArrMsg[$key];
        if($val=='')
        {
            new_alert('fa fa-warning', 'WARNING', $error, 'Red', 'close'); exit();
        }
    }
    $chk_duplicate=get_val("select count(*) as cnt from ". TABLE_ASSIGN_QUOTA . " where CfFcId='$sel_faculty' and CTypeId='$sel_cgtype' and CfCoId in (select CfCoId from Courses where CfFcId='$sel_faculty' and $condiLevelId and IsExamDept='1') ","cnt");
    if($chk_duplicate!=0)
    {
        $m_query="delete from " . TABLE_ASSIGN_QUOTA . " where CfFcId='$sel_faculty' and CTypeId='$sel_cgtype' and CfCoId in (select CfCoId from Courses where CfFcId='$sel_faculty' and $condiLevelId and IsExamDept='1')"; 
        $res = fexecute($m_query);
    }
    foreach ($assignCourse as $key => $sel_course) 
    {
        foreach($_POST['assign'] as $assign) 
        {
            $quotaid = $assign;
            $query = "insert into " . TABLE_ASSIGN_QUOTA . " (CfFcId,FcCode,CfCoId,CoCode,CTypeId,QuotaId,SnNo,EntryUser,EntryTime) values ('$sel_faculty','$FcCode','$sel_course','$CoCode','$sel_cgtype','$quotaid','$m_sel_session','$login_id','$date')";
            $result = fexecute($query);
        } 
    }
   if($res and !$result)
    {
        new_alert('fa fa-check', 'SUCCESS', 'Quota Deallocations Done Successfully...!', 'Green', 'close');
    }
    elseif($result or $res)
    {
        new_alert('fa fa-check', 'SUCCESS', 'Quota Allocations Done Successfully...!', 'Green', 'close');
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'OOPS Something Went Wrong...!', 'Red', 'close');
    }
}

if($_GET['spcl_value']=='show_quota' or $_GET['spcl_value']=='add_quota' or $_GET['spcl_value']=='add_quotanew')
{
    ?>
    <div class="col-md-7 abc"> <?php 
        $m_query="select * from " . TABLE_ASSIGN_QUOTA . " where CfFcId='$sel_faculty' and CTypeId='$sel_cgtype' and CfCoId in (select CfCoId from Courses where CfFcId='$sel_faculty' and $condiLevelId and IsExamDept='1')";
        $res = fexecute($m_query);
        unset($quota_id);
        unset($CfCoId);
        while($info=farray_fetch($res))
        {
            $quota_id[]=$info['QuotaId'];
            $CfCoIdArr[]=$info['CfCoId'];
        } 
       
	    $SqlCourses="select CfCoId, CoCode, CoName from Courses where CfFcId='$sel_faculty' and $condiLevelId  and IsExamDept='1' ";
	    $ResSqlCourses = fexecute($SqlCourses); 
	    $CountSqlCourses = mysqli_num_rows($ResSqlCourses);  ?>
    
    	<table class="table mytable table-hover table-bordered table-inverse" >
	        <tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
	            <th width="07%" style="padding-left:10px;">No.</th>
	            <th width="68%" style="padding-left:10px;">Course Name</th>
	            <th width="20%" style="text-align:center;">Assign<br>
	            <input type="button" id="toggle1" value="Select All" style="color:Black;" onClick="do_this('assignCourse[]','toggle1')" /></th>
	        </tr> <?
	        $m_count1='1';unset($assignCourse);
	        while($DataSqlCourses=farray_fetch($ResSqlCourses))
	        {
	            $CfCoId=$DataSqlCourses['CfCoId'];
	            $CoName=$DataSqlCourses['CoName'];?>
	            <tr>
	                <td width="07%" style="padding-left:10px;"><?php echo $m_count1++; ?></td>
	                <td width="68%" style="padding-left:10px;"><?php echo $CoName; ?></td>
	                <td width="20%" style="text-align:center;">
	                    <input type="checkbox" name="assignCourse[]" value="<?php echo $CfCoId;?>"<?php if (in_array ($CfCoId,$CfCoIdArr)){ echo "checked"; }?>/>
	                </td>
	            </tr><?
        	} ?>
    	</table>
    </div>

    <div class="col-md-4 abc">
        <table class="table mytable table-hover table-bordered table-inverse">
            <tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
                <th width="07%" style="padding-left:10px;">No.</th>
                <th width="68%" style="padding-left:10px;">Quota Name</th>
                <th width="20%" style="text-align:center;">Assign<br>
                <input type="button" id="toggle" value="Select All" style="color:Black;" onClick="do_this('assign[]','toggle')" /></th>
            </tr><?php
                
            if($CountSqlCourses > 0)
            {
                $query = "select * from " . TABLE_QUOTA;
                $result = fexecute($query);
                $m_count=0;unset($assign);
                while($rows=farray_fetch($result))
                {
                    $m_id=$rows['QuotaId'];
                    $m_quota=$rows['QuotaName'];
                    $m_count++;  ?>
                    <tr>
                        <td width="07%" style="padding-left:10px;"><?php echo $m_count; ?></td>
                        <td width="68%" style="padding-left:10px;"><?php echo $m_quota; ?></td>
                        <td width="20%" style="text-align:center;">
                            <input type="checkbox" name="assign[]" value="<?php echo $m_id;?>"<?php if (in_array ($m_id,$quota_id)){ echo "checked"; }?>/>
                        </td>
                    </tr><?  
                } 
            } ?>    
        </table>
    </div><br><br> <?
}
?>
<script type="text/javascript">
	$(".chosen").chosen();
	$(function() {
    $('.multiselect-ui').multiselect({
        includeSelectAllOption: true
    });
});
</script>