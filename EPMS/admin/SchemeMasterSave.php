<?
require_once("../shared/shared_files.php");
extract($_POST);

if($_GET['spcl_value']=='ShowCourse')
{
    include("SchemeMasterTbl.php");
    exit();
}

if($_GET['spcl_value']=='DeleteScheme')
{
    $del_id=$_REQUEST['del_id'];
    $SqlDel="delete from scheme_master where scheme_id='$del_id' limit 1";
    $ResDel=fexecute($SqlDel);
	
	$SqlSchmDel="delete from scheme_definition where scheme_id='$del_id'";
	$ResSchmDel=fexecute($SqlSchmDel);
	
    $ValidArray=['scheme_name','total_marks'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }

    ?>
    <script>$("#btn_save").val("Save");
	$('#btn_save').attr('onclick','return ajax_combo3("SchemeMasterSave.php","#SchemeMaster","#ShowScheme","",".body_overlay","SaveScheme");');
	</script><?

    if($ResDel)
    {
        new_alert('fa fa-success', 'Success', 'Scheme Details Deleted Succsessfully...!', 'Green', 'close','','','','');
        include("SchemeMasterTbl.php");
        exit();
    }
    else 
    {
        new_alert('fa fa-warning', 'WARNING', 'Unable To Delete Scheme Details...!', 'Red', 'close','','','',$HtmlEle);
        include("SchemeMasterTbl.php");
        exit();
    }
}

if($_GET['spcl_value']=='EditScheme')
{
    $del_id=$_REQUEST['del_id'];
    $SqlFetch="select scheme_name, total_marks,total_hrs from scheme_master where scheme_id='$del_id' limit 1";
    $ResFetch=fexecute($SqlFetch);
    $DataFetch=farray_fetch($ResFetch);
    extract($DataFetch);

    $ValidArray=['scheme_name','total_marks','total_hrs'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("<? echo $$HtmlEle; ?>");</script><?
    }
    ?>
	<script>$("#btn_save").val("Update");$("#scheme_name").attr("disabled",true);$("#total_marks").attr("disabled",true);
	$('#btn_save').attr('onclick','return ajax_combo3("SchemeMasterSave.php","#SchemeMaster","#ShowScheme","",".body_overlay","UpdateScheme","<? echo $del_id; ?>");');
	</script><?
    include("SchemeMasterTbl.php");
    exit();
}

if($_GET['spcl_value']=='UpdateScheme')
{
    $del_id=$_REQUEST['del_id'];
   // $HtmlArray=['scheme_name','total_marks','total_hrs']; for update total hrs 
    $HtmlArray=['total_hrs'];
    foreach($HtmlArray as $HtmlEle)
	{
		if($$HtmlEle=='')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
			$SaveDetails="False";
			include("SchemeMasterTbl.php");
			exit();
		}
    }

    if($SaveDetails!="False")
    {
        //$UpdScheme="update scheme_master set scheme_name='$scheme_name', total_marks='$total_marks',total_hrs='$total_hrs' where scheme_id='$del_id' limit 1"; orignal query
        $UpdScheme="update scheme_master set total_hrs='$total_hrs' where scheme_id='$del_id' limit 1";
        $ResScheme=fexecute($UpdScheme);
    }

    $ValidArray=['scheme_name','total_marks','total_hrs'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    ?>
    <script>$("#btn_save").val("Save");
    $("#scheme_name").attr("disabled",false);$("#total_marks").attr("disabled",false); // yogeeraj for update total hrs
	$('#btn_save').attr('onclick','return ajax_combo3("SchemeMasterSave.php","#SchemeMaster","#ShowScheme","",".body_overlay","SaveScheme");');
	</script><?

    if($ResScheme)
    {
        include("SchemeMasterTbl.php");
        new_alert('fa fa-success', 'Success', 'Scheme Details Updated Succsessfully...!', 'Green', 'close','','','','');
        exit();
    }
    else {
        include("SchemeMasterTbl.php");
        new_alert('fa fa-warning', 'WARNING', 'Unable To Update Scheme Details...!', 'Red', 'close','','','','');
        exit();
    }
}

if($_GET['spcl_value']=='SaveScheme')
{
    $HtmlArray=['scheme_name','total_marks','total_hrs'];
    foreach($HtmlArray as $HtmlEle)
	{
		if($$HtmlEle=='')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
			$SaveDetails="False";
			include("SchemeMasterTbl.php");
			exit();
		}
    }

    if($SaveDetails!="False")
    {
        $SqlInsert="insert into scheme_master (scheme_id,scheme_name,total_marks,total_hrs) values('','$scheme_name','$total_marks','$total_hrs')";
        $ResInsert=fexecute($SqlInsert);

        $ValidArray=['scheme_name','total_marks','total_hrs'];
        foreach($ValidArray as $HtmlEle)
        {
            ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
        }

        if($ResInsert)
        {
            new_alert('fa fa-success', 'Success', 'Scheme Details Saved Succsessfully...!', 'Green', 'close','','','','');
            include("SchemeMasterTbl.php");
            exit();
        }
        else 
        {
            new_alert('fa fa-warning', 'WARNING', 'Unable To Save Scheme Details...!', 'Red', 'close','','','',$HtmlEle);
            include("SchemeMasterTbl.php");
            exit();
        }
    }
}
?>