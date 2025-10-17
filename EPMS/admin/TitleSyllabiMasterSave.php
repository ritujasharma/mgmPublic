<?
require_once("../shared/shared_files.php");
extract($_POST);
$loginId=$_SESSION['login_id'];

if($_GET['spcl_value']=='cts_session')
{
    $ValidArray=['ExmId','sel_faculty','sel_course','sel_branch','EmId','sel_subject','EsTitleName'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script>$("#abc").hide();</script><?
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("TitleSyllabiMasterSave.php","#TitleSyllabiMaster","#td_faculty","",".body_overlay","cts_esession")');
}

if($_GET['spcl_value']=='cts_esession')
{
    $ValidArray=['sel_faculty','sel_course','sel_branch','EmId','sel_subject','EsTitleName'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script>$("#abc").hide();</script><?
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("TitleSyllabiMasterSave.php","#TitleSyllabiMaster","#td_course","",".body_overlay","cts_faculty")','','','','1');
}

if($_GET['spcl_value']=='cts_faculty')
{
    $ValidArray=['sel_course','sel_branch','EmId','sel_subject','EsTitleName'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script>$("#abc").hide();</script><?
    select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("TitleSyllabiMasterSave.php","#TitleSyllabiMaster","#td_branch","",".body_overlay","cts_course")','','','','1');
}

if($_GET['spcl_value']=='cts_course')
{
    $ValidArray=['sel_branch','EmId','sel_subject','EsTitleName'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script>$("#abc").hide();</script><?
    select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("TitleSyllabiMasterSave.php","#TitleSyllabiMaster","#td_exam","",".body_overlay","cts_branch")','','1');
}

if($_GET['spcl_value']=='cts_branch')
{
    $ValidArray=['EmId','sel_subject','EsTitleName'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script>$("#abc")hide();</script><?
    select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("TitleSyllabiMasterSave.php","#TitleSyllabiMaster","#td_sub","",".body_overlay","cts_exams")','','','','1');
}

if($_GET['spcl_value']=='cts_exams')
{
    $ValidArray=['sel_subject','EsTitleName'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script>$("#abc").hide();</script><?
    select_subject("1","0",$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("TitleSyllabiMasterSave.php","#TitleSyllabiMaster","#ShowTbl","",".body_overlay","ShowTbl")');
}

if($_GET['spcl_value']=='ShowTbl')
{
    include("TitleSyllabiMasterTbl.php");
}

if($_GET['spcl_value']=='SaveTitle')
{
    $ValidArray=['sel_faculty','sel_course','sel_branch','EmId','sel_subject','EsTitleName'];
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-check', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
		    exit();
        }
    }

    $SqlEsTitle="INSERT INTO `ExamSubTitle`(`EsTitleId`, `EsEmId`, `EsId`, `EsTitleName`, `EsTitleStat`, `EntryBy`, `EntryTime`) VALUES ('','$EmId','$sel_subject','$EsTitleName','1','$loginId','$CurrentTime')";
    $ResEsTitle=fexecute($SqlEsTitle);

    $ValidArray=['EsTitleName'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script>ajax_combo3("TitleSyllabiMasterSave.php","#TitleSyllabiMaster","#ShowTbl","",".body_overlay","ShowTbl");</script><?
    if($ResEsTitle)
    {
        new_alert('fa fa-success', 'SUCCESS', 'Subject Title / Syllabus Successfully...!', 'Green', 'close');
		exit();
    }
    else {
        new_alert('fa fa-check', 'WARNING', 'Failed To Create Subject Title / Syllabus...!', 'Red', 'close');
		exit();
    }
}

if($_GET['spcl_value']=='DeleteTitle')
{
    $DeleteId=$_GET['del_id'];
    $SqlDelete="update ExamSubTitle set EsTitleStat='0' where EsTitleId='$DeleteId' limit 1";
    $ResDelete=fexecute($SqlDelete);

    ?><script>$("#BtnSave").val("Save");
	$('#BtnSave').attr('onclick','return ajax_combo3("TitleSyllabiMasterSave.php","#TitleSyllabiMaster","#ShowTbl","",".body_overlay","SaveTitle");');</script><?
    ?><script>ajax_combo3("TitleSyllabiMasterSave.php","#TitleSyllabiMaster","#ShowTbl","",".body_overlay","ShowTbl");</script><?
    
    $ValidArray=['EsTitleName'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    
    if($ResDelete)
    {
        new_alert('fa fa-success', 'SUCCESS', 'Subject Title / Syllabus Details Deleted Successfully...!', 'Green', 'close');
		exit();
    }
    else {
        new_alert('fa fa-check', 'WARNING', 'Failed To Delete Subject Title / Syllabus...!', 'Red', 'close');
		exit();
    }
}

if($_GET['spcl_value']=='EditTitle')
{
    $EditId=$_GET['del_id'];
    $SqlEdit="select * from ExamSubTitle where EsTitleId='$EditId'";
    $ResEdit=fexecute($SqlEdit);
    $GetResult=farray_fetch($ResEdit);
    extract($GetResult);
    $ValidArray=['ExmId','sel_faculty','sel_course','sel_branch','EmId','sel_subject','EsTitleName'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("<? echo $$HtmlEle; ?>");</script><?
    }
    ?><script>$("#BtnSave").val("Update");
	$('#BtnSave').attr('onclick','return ajax_combo3("TitleSyllabiMasterSave.php","#TitleSyllabiMaster","#ShowTbl","",".body_overlay","UpdateTitle","<? echo $EsTitleId; ?>");');
    </script><?
}

if($_GET['spcl_value']=='UpdateTitle')
{
    $ValidArray=['sel_faculty','sel_course','sel_branch','EmId','sel_subject','EsTitleName'];
	 foreach($ValidArray as $HtmlEle)
	{
		if($$HtmlEle=='')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
			$SaveDetails="False";
            ?><script>ajax_combo3("TitleSyllabiMasterSave.php","#TitleSyllabiMaster","#ShowTbl","",".body_overlay","ShowTbl");</script><?
			exit();
		}
    }

    $UpdateId=$_GET['del_id'];
    $SqlUpdate="update ExamSubTitle set EsEmId='$EmId', EsId='$sel_subject' , EsTitleName='$EsTitleName', EntryBy='$loginId', EntryTime='$CurrentTime' where EsTitleId='$UpdateId' limit 1";
    $ResUpdate=fexecute($SqlUpdate);
    $ValidArray=['EsTitleName'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    
    ?><script>$("#BtnSave").val("Save");
	$('#BtnSave').attr('onclick','return ajax_combo3("TitleSyllabiMasterSave.php","#TitleSyllabiMaster","#ShowTbl","",".body_overlay","SaveTitle");');
    </script><?
    ?><script>ajax_combo3("TitleSyllabiMasterSave.php","#TitleSyllabiMaster","#ShowTbl","",".body_overlay","ShowTbl");</script><?

    if($ResUpdate)
    {
        new_alert('fa fa-success', 'Success', 'Subject Title / Syllabus Details Updated Successfully...!', 'Green', 'close','','','','');
        exit();
    }
    else 
    {
       new_alert('fa fa-warning', 'WARNING', 'Unable To Update Subject Title / Syllabus Details...!', 'Red', 'close','','','','');
        exit();
    }
}
?>