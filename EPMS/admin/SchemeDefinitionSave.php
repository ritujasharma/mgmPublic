<?
require_once("../shared/shared_files.php");
extract($_POST);
if($_GET['spcl_value']=='OrQuestion')
{
    $ValidArray=['que_display', 'description', 'parent_id', 'or_with', 'marks', 'attempt_que', 'total_que'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val(""); $("#<? echo $HtmlEle;?>").prop( "disabled", false );  $("#marks").prop( "readonly", false );</script><?
    }
    ?>
    <label>Question Or With</label>
    <?
    $sql1="select concat(que_display,' - ',description) as question, id from scheme_definition where scheme_id='$scheme_id' and que_level='1' and or_with='0'";
    sel_property("or_with",$sql1,"id","question",$or_with,"1","1","","form-control input-sm","",'ajax_combo3("SchemeDefinitionSave.php","#SchemeDefine","#ShowScheme","",".body_overlay","OrMarks");');
    if($que_level=='1')
    {
        ?>
        <script>
        $("#or_with" ).prop( "disabled", false );
        $("#parent_id" ).prop( "disabled", true );
        $("#attempt_que" ).prop( "disabled", false );
        $("#total_que" ).prop( "disabled", false );
        </script><?
    }
    else if($que_level=='2')
    {
        ?>
        <script>
        ajax_combo3("SchemeDefinitionSave.php","#SchemeDefine","#ParentQue","",".body_overlay","ParentQuestion");
        $("#parent_id" ).prop( "disabled", false );
        $("#attempt_que" ).prop( "disabled", true );
        $("#total_que" ).prop( "disabled", true );
        $("#or_with" ).prop( "disabled", true );
        </script>
        <?
    }
}

if($_GET['spcl_value']=='ParentQuestion')
{
    ?>
    <label>Parent Question</label>
    <?
        $sql1="select concat(que_display,' - ',description) as question, id from scheme_definition where scheme_id='$scheme_id' and que_level='1' and or_with='0' and attempt_que!='0' and total_que!='0'";
        sel_property("parent_id",$sql1,"id","question",$parent_id,"1","1","","form-control input-sm","",'ajax_combo3("SchemeDefinitionSave.php","#SchemeDefine","#ShowScheme","",".body_overlay","ChildMarks");');
}

if($_GET['spcl_value']=='EditScheme')
{
    $del_id=$_REQUEST['del_id'];
    $SqlSchm="select que_level, que_display, description, parent_id, or_with, marks, attempt_que, total_que from scheme_definition where scheme_id='$scheme_id' and id='$del_id'";
    $ResSchm=fexecute($SqlSchm);
    $RowSchm=farray_fetch($ResSchm);
    extract($RowSchm);
    $PhpVal=['que_level','que_display', 'description', 'parent_id', 'or_with', 'marks', 'attempt_que', 'total_que'];
    foreach($PhpVal as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("<? echo $$HtmlEle;?>");</script><?
    }

    $Disable=['que_level', 'parent_id', 'or_with', 'marks', 'attempt_que', 'total_que'];
    foreach($Disable as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").prop( "disabled", true );</script><?
    }
    ?>
    <script>
    $("#btn_save").val("Update");
    $("#btn_reset").val("Delete");
	$('#btn_save').attr('onclick','return ajax_combo3("SchemeDefinitionSave.php","#SchemeDefine","#ShowScheme","",".body_overlay","UpdateScheme","<? echo $del_id; ?>");');
    $('#btn_reset').attr('onclick','return ajax_combo3("SchemeDefinitionSave.php","#SchemeDefine","#ShowScheme","",".body_overlay","DeleteScheme","<? echo $del_id; ?>");');
    </script><?
    include("SchemeDefinitionTbl.php");
    exit();
}

if($_GET['spcl_value']=='UpdateScheme')
{
    $del_id=$_REQUEST['del_id'];
    $UpdScheme="update scheme_definition set que_display='$que_display', description='$description' where id='$del_id' limit 1";
    $ResScheme=fexecute($UpdScheme);

    $ValidArray=['que_level', 'que_display', 'description', 'parent_id', 'or_with', 'marks', 'attempt_que', 'total_que'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val(""); $("#<? echo $HtmlEle;?>").prop( "readonly", false); $("#<? echo $HtmlEle;?>").prop( "disabled", false);</script><?
    }

    if($ResScheme)
    {
        new_alert('fa fa-success', 'Success', 'Scheme Details Updated Succsessfully...!', 'Green', 'close','','','','');
    }
    else 
    {
        new_alert('fa fa-warning', 'WARNING', 'Unable To Update Scheme Details...!', 'Red', 'close','','','','');
    }?>
    <script>
    $("#btn_save").val("Save");
    $("#btn_reset").val("Reset");
	$('#btn_save').attr('onclick','return ajax_combo3("SchemeDefinitionSave.php","#SchemeDefine","#ShowScheme","",".body_overlay","SaveScheme","<? echo $del_id; ?>");');
	$('#btn_reset').attr('onclick','form.reset();');
	</script><?
    include("SchemeDefinitionTbl.php");
    exit();
}

if($_GET['spcl_value']=='DeleteScheme')
{
    $del_id=$_REQUEST['del_id'];
    $ChkDelpendency=get_val("select id from scheme_definition where parent_id='$del_id' or or_with='$del_id' limit 1","id");
    if($ChkDelpendency!='')
    {
        new_alert('fa fa-warning', 'WARNING', 'Please Delete Dependent Questions First...!', 'Red', 'close','','','','');
        $ValidArray=['que_level', 'que_display', 'description', 'parent_id', 'or_with', 'marks', 'attempt_que', 'total_que'];
        foreach($ValidArray as $HtmlEle)
        {
            ?><script>$("#<? echo $HtmlEle;?>").val(""); $("#<? echo $HtmlEle;?>").prop( "readonly", false); $("#<? echo $HtmlEle;?>").prop( "disabled", false);</script><?
        }?>
        <script>
        $("#btn_save").val("Save");
        $("#btn_reset").val("Reset");
        $('#btn_save').attr('onclick','return ajax_combo3("SchemeDefinitionSave.php","#SchemeDefine","#ShowScheme","",".body_overlay","SaveScheme","<? echo $del_id; ?>");');
        $('#btn_reset').attr('onclick','form.reset();');
        </script><?
        include("SchemeDefinitionTbl.php");
        exit();
    }
    $DelScheme="delete from scheme_definition where id='$del_id' limit 1";
    $DelScheme=fexecute($DelScheme);
    $ValidArray=['que_level', 'que_display', 'description', 'parent_id', 'or_with', 'marks', 'attempt_que', 'total_que'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val(""); $("#<? echo $HtmlEle;?>").prop( "readonly", false); $("#<? echo $HtmlEle;?>").prop( "disabled", false);</script><?
    }

    if($DelScheme)
    {
        new_alert('fa fa-success', 'Success', 'Scheme Details Deleted Succsessfully...!', 'Green', 'close','','','','');
    }
    else 
    {
        new_alert('fa fa-warning', 'WARNING', 'Unable To Delete Scheme Details...!', 'Red', 'close','','','','');
    }?>
    <script>
    $("#btn_save").val("Save");
    $("#btn_reset").val("Reset");
	$('#btn_save').attr('onclick','return ajax_combo3("SchemeDefinitionSave.php","#SchemeDefine","#ShowScheme","",".body_overlay","SaveScheme","<? echo $del_id; ?>");');
	$('#btn_reset').attr('onclick','form.reset();');
	</script><?
    include("SchemeDefinitionTbl.php");
    exit();
}

if($_GET['spcl_value']=='OrMarks')
{
    ?><script>$("#marks").val(""); $("#marks").prop( "readonly", false );</script><?
    if($or_with!='')
    {
        $SqlParentDetails="select marks from scheme_definition where id='$or_with' limit 1";
        $ResParentDetails=fexecute($SqlParentDetails);
        $RowParentDetails=farray_fetch($ResParentDetails);
        extract($RowParentDetails);
        ?><script>$("#marks").val("<? echo $marks;?>"); $("#marks").prop( "readonly", true );</script><?
    }
    include("SchemeDefinitionTbl.php");
    exit();
}

if($_GET['spcl_value']=='ChildMarks')
{
    $GetChilds=get_val("select count(id) as ChildQue from scheme_definition where parent_id='$parent_id'","ChildQue");
    $SqlParentDetails="select marks, attempt_que, total_que from scheme_definition where id='$parent_id' limit 1";
    $ResParentDetails=fexecute($SqlParentDetails);
    $RowParentDetails=farray_fetch($ResParentDetails);
    extract($RowParentDetails);
    if($GetChilds>=$total_que and $parent_id!='')
    {
        $msg="Only ".$total_que." Question Allowed Under This Question...!";
        $ValidArray=['que_level', 'que_display', 'description', 'parent_id', 'or_with', 'marks', 'attempt_que', 'total_que'];
        foreach($ValidArray as $HtmlEle)
        {
            ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
        }
        new_alert('fa fa-warning', 'WARNING', $msg, 'Red', 'close','','','','');
        include("SchemeDefinitionTbl.php");
        exit();
    }

    $Marks=$marks/$attempt_que;
    ?><script>$("#marks").val("<? echo $Marks;?>"); $("#marks").prop( "readonly", true );</script><?
    include("SchemeDefinitionTbl.php");
    exit();
}

if($_GET['spcl_value']=='ShowScheme')
{
    include("SchemeDefinitionTbl.php");
    exit();
}

if($_GET['spcl_value']=='SaveScheme')
{
    if($que_level=='1' or $que_level=='')
    {
        $ValidArray=['que_level', 'que_display', 'description', 'marks', 'attempt_que', 'total_que'];
    }
    elseif($que_level=='2')
    {
        $ValidArray=['parent_id', 'que_level', 'que_display', 'description', 'marks'];
    }
	foreach($ValidArray as $HtmlEle)
	{
		if($$HtmlEle=='')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
			$SaveDetails="False";
			include("SchemeDefinitionTbl.php");
			exit();
		}
    }
    
    if($SaveDetails!="False")
    {
        $get_sr_no=get_val("select max(que_sr_no) as sr_no from `scheme_definition` where scheme_id='$scheme_id'","sr_no"); 
	    $sr_no=$get_sr_no+1;
        $scheme_insert="insert into scheme_definition (`id`, `que_sr_no`, `que_level`, `que_display`, `description`, `parent_id`, `or_with`, `marks`, `attempt_que`, `total_que`, `scheme_id`) values('','$sr_no','$que_level','$que_display','$description','$parent_id','$or_with','$marks','$attempt_que','$total_que','$scheme_id')";
	    $result_insert=fexecute($scheme_insert);
    }

    $ValidArray=['que_level', 'que_display', 'description', 'parent_id', 'or_with', 'marks', 'attempt_que', 'total_que'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }

    if($result_insert)
    {
        include("SchemeDefinitionTbl.php");
        new_alert('fa fa-success', 'Success', 'Scheme Details Saved Succsessfully...!', 'Green', 'close','','','','');
        exit();
    }
    else {
        include("SchemeDefinitionTbl.php");
        new_alert('fa fa-warning', 'WARNING', 'Unable To Save Scheme Details...!', 'Red', 'close','','','','');
        exit();
    }
}
?>