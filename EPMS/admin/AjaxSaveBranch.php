<style>
table thead tr {
    background-color:#d8d6d4;
}
table thead th {
    font-size:12px;
    padding:3px !important;
    padding-left:05px !important;
}
table tbody td {
    font-size:12px;
    padding:2px !important;
    padding-left:05px !important;
}
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<?
require_once("../shared/shared_files.php");
extract($_POST);
$login_id=$_SESSION['login_id'];

if($_REQUEST['spcl_value']=='ShowCourse')
{
    $ValidArray=['sel_course','br_type','pattern_code','pattern_name','branch_code','branch_name','IsActive'];
	foreach($ValidArray as $HtmlEle)
	{
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }

    $ValidArray1=['branch_code'];
	foreach($ValidArray1 as $HtmlEle1)
	{
		?><script>$("#<? echo $HtmlEle1;?>").attr("disabled",false);</script><?
    }
    ?>
    <script>
    $("#abc").hide();
    $("#btn_save").val("Save");
	$('#btn_save').attr('onclick','return ajax_combo3("AjaxSaveBranch.php","#branch_info","#branch_display","",".body_overlay","SaveBranch");');
	</script><?

    select_course(" and is_branch='Y'","1","0","","form-control input-sm",$disabled,'ajax_combo3("AjaxSaveBranch.php","#branch_info","#branch_display","",".body_overlay","branch_display")');
}

if($_REQUEST['spcl_value']=='BranchCode')
{
	$CoCode=get_val("select CoCode from Courses where CfCoId='$sel_course' limit 1","CoCode");
	$CountBranch=get_val("select count(CfBrId) as Counter from branch where CfCoId='$sel_course'","Counter");
    
    if(AUTOCLGCODE=='True')
    {
        function GenerateBrCode($CoCode,$CountBranch)
        {
            $CountBranch++;
            $StrLen=strlen($BrCode);
            $Remainder=3-$StrLen;
            if($Remainder>0)
            {
                $AppendZero="";
                for($i=0;$i<$Remainder;$i++)
                {
                    $AppendZero=$AppendZero."0";
                }
                return $BrCode=$CoCode."".$AppendZero.$CountBranch;
            }
        }

        $IsDup='False';
        $k=1;
        for($i=0;$i<$k;$i++)
        {
            if($IsDup=='False')
            {
                $Count=get_val("select count(CfBrId) as Counter from branch where CfCoId='$sel_course'","Counter");
            }
            
            $BrCode1=GenerateBrCode($CoCode,$Count);
            $ChkDupBranch=get_val("select branch_code from branch where branch_code='$BrCode1' limit 1","branch_code");
            if($ChkDupBranch!='')
            {
                $Count=substr($ChkDupBranch,-3);
                $IsDup='True';
                $k=$k+1;
            }
        }?><script>$("#branch_code").val("<? echo $BrCode1; ?>"); $("#branch_code").prop("readonly",true); </script><?
    }
}

if($_REQUEST['spcl_value']=='BrComboHideShow')
{
    ?><script>$("#branch_code").prop("readonly",false);$("#branch_code").val("");</script><?
    if($br_type=='1')
    {
        ?><script>
            ajax_combo3("AjaxSaveBranch.php","#branch_info","#branch_code","",".body_overlay","BranchCode");
            $("#sel_branch").val('');
            $("#branch_code").val('');
            $("#branch_name").val('');
            $("#pattern_code").val('NA');
            $("#pattern_name").val('Not Applicable');
            $("#pattern_code").prop("readonly",true);
            $("#pattern_name").prop("readonly",true);
            $("#sel_branch").prop("disabled",true);
            $("#branch_code").prop("readonly",false);
            $("#branch_name").prop("readonly",false);
        </script><?
    }
    elseif($br_type=='2')
    {
        ?><script>
            $("#sel_branch").val('');
            $("#branch_code").val('');
            $("#branch_name").val('');
            $("#pattern_code").val('');
            $("#pattern_name").val('');
            $("#pattern_code").prop("readonly",false);
            $("#pattern_name").prop("readonly",false);
            $("#sel_branch").prop("disabled",false);
            $("#branch_code").prop("readonly",true);
            $("#branch_name").prop("readonly",true);
            ajax_combo3("AjaxSaveBranch.php","#branch_info","#td_branch","",".body_overlay","BranchCombo");
        </script><?
    }
}

if($_REQUEST['spcl_value']=='BranchCombo')
{
    select_branch("1","","","form-control input-sm",""," and PBrId='0'",'ajax_combo3("AjaxSaveBranch.php","#branch_info","#response_div","",".body_overlay","FetchBrName")','Branch','0','1',$name);
}

if($_REQUEST['spcl_value']=='FetchBrName')
{
    $SqlBrMaster="select branch_code, branch_name from branch where CfBrId='$sel_branch' limit 1";
    $ResBrMaster=fexecute($SqlBrMaster);
    $GetBrMaster=farray_fetch($ResBrMaster);
    extract($GetBrMaster);
    ?><script>
        $("#branch_code").val('<? echo $branch_code; ?>');
        $("#branch_name").val('<? echo $branch_name; ?>');
    </script><?
}

if($_REQUEST['spcl_value']=='branch_display')
{
    $ValidArray=['br_type','branch_code','branch_name','IsActive'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }

    $ValidArray1=['branch_code'];
	foreach($ValidArray1 as $HtmlEle1)
	{
		?><script>$("#<? echo $HtmlEle1;?>").attr("disabled",false);</script><?
    }
    ?>
    <script>$("#btn_save").val("Save");
	$('#btn_save').attr('onclick','return ajax_combo3("AjaxSaveBranch.php","#branch_info","#branch_display","",".body_overlay","SaveBranch");');
	</script><?
	include("AjaxBranchTbl.php");
	exit();
}

if($_REQUEST['spcl_value']=='SaveBranch')
{
    $branch_code=trim($branch_code);
    $branch_code = mysqli_real_escape_string($conn, $branch_code);
	$branch_name=trim($branch_name);
    $branch_name = mysqli_real_escape_string($conn, $branch_name);
    $pattern_code=trim($pattern_code);
    $pattern_code = mysqli_real_escape_string($conn, $pattern_code);
    $pattern_name=trim($pattern_name);
    $pattern_name = mysqli_real_escape_string($conn, $pattern_name);

    $ValidArray=['sel_faculty','sel_course','br_type','branch_code','branch_name','pattern_code','pattern_name','IsActive'];
	foreach($ValidArray as $HtmlEle)
	{
		if($$HtmlEle=='')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
			$SaveDetails="False";
			include("AjaxBranchTbl.php");
			exit();
		}
    }

    if($br_type=='1')
    {
        $CheckDuplicate=get_val("select CfBrId from branch where branch_code='$branch_code' and CfCoId='$sel_course' and EntryStat='1' limit 1","CfBrId");
        if($CheckDuplicate!='')
        {
            include("AjaxBranchTbl.php");
            new_alert('fa fa-warning', 'WARNING', 'Branch Code Already Exists...!', 'Red', 'close','','','',$HtmlEle);
            $SaveDetails="False";
            exit();
        }
    }

    if($br_type=='2')
    {
        $CheckDuplicate=get_val("select CfBrId from branch where pattern_code='$pattern_code' and CfCoId='$sel_course' and EntryStat='1' limit 1","CfBrId");
        if($CheckDuplicate!='')
        {
            include("AjaxBranchTbl.php");
            new_alert('fa fa-warning', 'WARNING', 'Pattern Code Already Exists...!', 'Red', 'close','','','',$HtmlEle);
            $SaveDetails="False";
            exit();
        }
    }

    $ChkAdmOpen=get_val("select CfBrId from branch where CfCoId='$sel_course' and (CfBrId='$sel_branch' or PBrId='$sel_branch') and IsActive='1' and EntryStat='1' limit 1","CfBrId");
    if($ChkAdmOpen!='' and $IsActive=='1' and $br_type=='2')
    {
        new_alert('fa fa-warning', 'WARNING', 'Admission Is Open For Another Branch / Pattern...!', 'Red', 'close','','','',$HtmlEle);
        $SaveDetails="False";
        include("AjaxBranchTbl.php");
        exit();
    }

    if($SaveDetails!="False")
    {
        $CoCode=get_val("select CoCode from Courses where CfCoId='$sel_course' and CfFcId='$sel_faculty' limit 1","CoCode");
        $SqlBranch="insert into branch (`CfBrId`, `branch_code`, `branch_name`, `course_code`, `CfCoId`, `IsActive`,`EntryBy`,`EntryTime`,`EntryStat`,`pattern_code`,`pattern_name`,`PBrId`) VALUES ('','$branch_code','$branch_name','$CoCode','$sel_course','$IsActive','$login_id','$CurrentTime','1','$pattern_code','$pattern_name','$sel_branch')";
        $ResBranch=fexecute($SqlBranch);
        $LastInsId = $conn->insert_id;
        
        ?><script>$("#abc").hide();</script><?
        $ValidArray=['br_type','sel_branch','branch_code','branch_name','pattern_code','pattern_name','IsActive'];
        foreach($ValidArray as $HtmlEle)
        {
            ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
            ?><script>$("#<? echo $HtmlEle;?>").prop("readonly",false);</script><?
            ?><script>$("#<? echo $HtmlEle;?>").prop("disabled",false);</script><?
        }

        if($ResBranch)
        {
            include("AjaxBranchTbl.php");
            new_alert('fa fa-success', 'Success', 'Branch - Pattern Details Saved Successfully...!', 'Green', 'close','','','','');
            exit();
        }
        else 
        {
            include("AjaxBranchTbl.php");
            new_alert('fa fa-warning', 'WARNING', 'Unable To Save Branch - Pattern Details...!', 'Red', 'close','','','','');
            exit();
        }
    }
}

if($_REQUEST['spcl_value']=='delete_branch')
{
    $del_id=$_REQUEST['del_id'];
    $CheckDependency[]=ReferentialIntegrity("Exams","EmId","CfBrId","$del_id","1"," and EntryStat='1'");
    $CheckDependency[]=ReferentialIntegrity("cocolleges","id","CfBrId","$del_id","1"," and EntryStat='1'");
    if(!in_array('True',$CheckDependency))
    {
        $DelBranch="update branch set EntryStat='0' where CfBrId='$del_id' limit 1";
        $ResDel=fexecute($DelBranch);
    }

    $ValidArray=['br_type','sel_branch','branch_code','branch_name','pattern_code','pattern_name','IsActive'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
        ?><script>$("#<? echo $HtmlEle;?>").prop("readonly",false);</script><?
        ?><script>$("#<? echo $HtmlEle;?>").prop("disabled",false);</script><?
    }

    ?>
    <script>
    $("#myTable").hide();
    $("#btn_save").val("Save");
	$('#btn_save').attr('onclick','return ajax_combo3("AjaxSaveBranch.php","#branch_info","#branch_display","",".body_overlay","SaveBranch");');
	</script><?

    if($ResDel)
    {
        $Master="Branch";
        $Data=array('Mode'=>'D', 'SmbId' =>$del_id);
        WebApi(WEB_API_MODE, $Master, $Data, $ApiArrOfMasterDetails);

        include("AjaxBranchTbl.php");
        new_alert('fa fa-success', 'Success', 'Branch Details Deleted Successfully...!', 'Green', 'close','','','','');
        exit();
    }
    elseif(in_array('True',$CheckDependency))
    {
        include("AjaxBranchTbl.php");
        new_alert('fa fa-warning', 'WARNING', 'Referential Integrity : Unable To Delete Branch - Pattern Master Record...!', 'Red', 'close');
        die();
    }
    else 
    {
        include("AjaxBranchTbl.php");
        new_alert('fa fa-warning', 'WARNING', 'Unable To Delete Branch Details...!', 'Red', 'close','','','','');
        exit();
    }
}

if($_REQUEST['spcl_value']=='edit_branch')
{
    $del_id=$_REQUEST['del_id'];
    $SqlEdit="select CfBrId, PBrId, branch_code, branch_name, pattern_code, pattern_name, IsActive from branch where CfBrId='$del_id' limit 1";
	$ResEdit=fexecute($SqlEdit);
	$DataEdit=farray_fetch($ResEdit);
    extract($DataEdit);
    $HidPBrId=$PBrId;

    if($PBrId=='0')
    {
        $HidPBrId=$CfBrId;
    }

    ?><script>ajax_combo3("AjaxSaveBranch.php","#branch_info","#td_branch","",".body_overlay","BranchCombo");</script><?
    $ValidArray=['branch_code','pattern_code','pattern_name','branch_name','IsActive','HidPBrId'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("<? echo $$HtmlEle; ?>");</script><?
    }

    
    ?><script>$('#br_type').prop('disabled',true);</script><?
    ?><script>$('#branch_code').prop('readonly',true);</script><?
    ?><script>$('#pattern_code').prop('readonly',true);</script><?
    ?><script>$('#pattern_name').prop('readonly',false);</script><?
    
    ?><script>$('#br_type').val('2');</script><?
    ?><script> setTimeout(function(){ $('#sel_branch').val('<? echo $PBrId; ?>'); }, 1000);</script><?
    ?><script>$('#branch_name').prop('readonly',true);</script><?
    if($PBrId=='0')
    {
        ?><script>$('#br_type').val('1');</script><?
        ?><script>$('#sel_branch').val('0');</script><?
        ?><script>$('#branch_name').prop('readonly',false);</script><?
        ?><script>$('#pattern_name').prop('readonly',true);</script><?
    }
	?>
	<script>
    setTimeout(function(){ $('#sel_branch').prop('disabled',true); }, 2000);
	$('#btn_save').attr('onclick','return ajax_combo3("AjaxSaveBranch.php","#branch_info","#branch_display","",".body_overlay","update_branch","<? echo $CfBrId; ?>");');
	</script><?
    exit();
}

if($_REQUEST['spcl_value']=='update_branch')
{
   
	$branch_name=trim($branch_name);
    $branch_name = mysqli_real_escape_string($conn, $branch_name);
    $pattern_name=trim($pattern_name);
    $pattern_name = mysqli_real_escape_string($conn, $pattern_name);

    $ValidArray=['sel_faculty','sel_course','branch_name','IsActive'];
	foreach($ValidArray as $HtmlEle)
	{
		if($$HtmlEle=='')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
			$SaveDetails="False";
			include("AjaxBranchTbl.php");
			exit();
		}
    }
    
    $del_id=$_REQUEST['del_id'];
    $ChkAdmOpen=get_val("select CfBrId from branch where CfCoId='$sel_course' and (CfBrId='$HidPBrId' or PBrId='$HidPBrId') and CfBrId!='$del_id' and IsActive='1' and EntryStat='1' limit 1","CfBrId");
    if($ChkAdmOpen!='' and $IsActive=='1' and $ChkAdmOpen!='')
    {
        new_alert('fa fa-warning', 'WARNING', 'Admission Is Already Open For Another Branch / Pattern...!', 'Red', 'close','','','',$HtmlEle);
        $SaveDetails="False";
        include("AjaxBranchTbl.php");
        exit();
    }

    $SqlUpdate="update branch set branch_name='$branch_name', pattern_name='$pattern_name', IsActive='$IsActive' where CfBrId='$del_id' limit 1";
    $ResUpdate=fexecute($SqlUpdate);

    $SqlUpdateBrName="update branch set branch_name='$branch_name' where PBrId='$del_id'";
    $ResUpdateBrName=fexecute($SqlUpdateBrName);

    $ValidArray=['br_type','sel_branch','branch_code','branch_name','pattern_code','pattern_name','IsActive'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
        ?><script>$("#<? echo $HtmlEle;?>").prop("readonly",false);</script><?
        ?><script>$("#<? echo $HtmlEle;?>").prop("disabled",false);</script><?
    }
    ?>
    <script>$("#btn_save").val("Save");
	$('#btn_save').attr('onclick','return ajax_combo3("AjaxSaveBranch.php","#branch_info","#branch_display","",".body_overlay","SaveBranch");');
	</script><?

    if($ResUpdate)
    {
        include("AjaxBranchTbl.php");
        new_alert('fa fa-success', 'Success', 'Branch - Pattern Details Updated Successfully...!', 'Green', 'close','','','','');
        exit();
    }
    else {
        include("AjaxBranchTbl.php");
        new_alert('fa fa-warning', 'WARNING', 'Unable To Branch - Pattern Branch Details...!', 'Red', 'close','','','','');
        exit();
    }
}
?>