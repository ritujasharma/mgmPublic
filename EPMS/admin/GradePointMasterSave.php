<?
require_once("../shared/shared_files.php");
extract($_POST);
session_start();
$login_id=$_SESSION['login_id'];

if($LevelMaster=='1')
{
    $DisableField=['sel_course','sel_branch','EmId'];
    $ChekEmpty=['sel_session','ExmId','sel_faculty','MarksFrom','MarksTo','GradePoints'];
}
elseif($LevelMaster=='2')
{
    $DisableField=['sel_branch','EmId'];
    $ChekEmpty=['sel_session','ExmId','sel_faculty','sel_course','MarksFrom','MarksTo','GradePoints'];
}
elseif($LevelMaster=='3')
{
    $DisableField=['EmId'];
    $ChekEmpty=['sel_session','ExmId','sel_faculty','sel_course','sel_branch','MarksFrom','MarksTo','GradePoints'];
}
elseif($LevelMaster=='4')
{
    $ChekEmpty=['sel_session','ExmId','sel_faculty','sel_course','sel_branch','EmId','MarksFrom','MarksTo','GradePoints'];
}
else 
{
    $ChekEmpty=['LevelMaster','sel_session','ExmId','sel_faculty','sel_course','sel_branch','EmId','MarksFrom','MarksTo','GradePoints','GradeName','GradeDesc'];
}

foreach($ArrayOfExamFeesLevel1 as $FeesTypeIndex => $FeesType)
{
    ?><script> $("#<? echo $FeesType; ?>").val('');</script><?
}

if($_GET['spcl_value']=='GrdPntType')
{
    $ValidArray=['LevelMaster','sel_session','ExmId','sel_faculty','sel_course','sel_branch','EmId','MarksFrom','MarksTo','GradePoints','GradeName','GradeDesc'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script>
        $("#LevelMaster").find('[value="1"]').remove();
        $("#LevelMaster").find('[value="2"]').remove();
        $("#LevelMaster").find('[value="3"]').remove();
        $("#LevelMaster").find('[value="4"]').remove();

        $("#ShowGrades").show();
        $("#LevelMaster").append(new Option("Faculty Level", "1"));
        $("#LevelMaster").append(new Option("Course Level", "2"));
        $("#LevelMaster").append(new Option("Branch Level", "3"));
        $("#LevelMaster").append(new Option("Exam Level", "4"));
        $("#LevelMaster").find('[value="5"]').remove();

        $("#DMarksFrom").show();
        $("#DMarksTo").show();
        $("#DGradePoints").show();
        $("#DGradeName").show();
        $("#DGradeDesc").show();
        $("#SaveBtn").show();
        $("#HMAMLW").hide();
        $("#div_relative_grading").hide();
        $('#div_rg_delete').hide();
        $('#div_excel_download').hide();
    </script><?php
    if($GrdPnt_Type==3){
    ?><script>
        $("#LevelMaster").find('[value="1"]').remove();
        $("#LevelMaster").find('[value="2"]').remove();
        $("#LevelMaster").find('[value="3"]').remove();
        $("#LevelMaster").find('[value="4"]').remove();
        $("#LevelMaster").append(new Option("Subject Level", "5"));

        $("#DMarksFrom").hide();
        $("#DMarksTo").hide();
        $("#DGradePoints").hide();
        $("#DGradeName").hide();
        $("#DGradeDesc").hide();
        $("#SaveBtn").hide();
        $("#HMAMLW").show();
        $("#div_relative_grading").show();
    </script><?php
    }
}

if($_GET['spcl_value']=='FlushAll')
{
    $ValidArray=['sel_session','ExmId','sel_faculty','sel_course','sel_branch','EmId','MarksFrom','MarksTo','GradePoints','GradeName','GradeDesc'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script>$("#ShowGrades").show();</script><? 
}

$ValidArray1=['sel_session','ExmId','sel_faculty','sel_course','sel_branch','EmId','MarksFrom','MarksTo','GradePoints'];
foreach($ValidArray1 as $Element)
{
    ?><script>$("#<?echo $Element;?>").prop("disabled",false);</script><?
}
?><script>$("#ShowGrades").show();</script><?

foreach($DisableField as $Element)
{
    ?><script>$("#<?echo $Element;?>").prop("disabled",true);</script><?
}
    
if($_GET['spcl_value']=='cts_session')
{
    $ValidArray=['ExmId','sel_faculty','sel_course','sel_branch','EmId','MarksFrom','MarksTo','GradePoints','GradeName','GradeDesc'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,"  where SnNo='$sel_session' and ExmStat='1' and ExmType like '%|R|%'",'ajax_combo3("GradePointMasterSave.php","#GradePointMaster","#td_faculty","",".body_overlay","cts_esession")','','1');
}

if($_GET['spcl_value']=='cts_esession')
{
    $ValidArray=['sel_faculty','sel_course','sel_branch','EmId','MarksFrom','MarksTo','GradePoints','GradeName','GradeDesc'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("GradePointMasterSave.php","#GradePointMaster","#td_course","",".body_overlay","cts_faculty")','','','','1');
}

if($_GET['spcl_value']=='cts_faculty')
{
    $ValidArray=['sel_course','sel_branch','EmId','MarksFrom','MarksTo','GradePoints','GradeName','GradeDesc'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val(""); </script><?
    }
    select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("GradePointMasterSave.php","#GradePointMaster","#td_branch","",".body_overlay","cts_course")','','','','1');
    ?><script>ajax_combo3("GradePointMasterSave.php","#GradePointMaster","#ShowGrades","",".body_overlay","ShowTbl");</script><?
}

if($_GET['spcl_value']=='cts_course')
{
    $ValidArray=['sel_branch','EmId','MarksFrom','MarksTo','GradePoints','GradeName','GradeDesc'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    
    select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("GradePointMasterSave.php","#GradePointMaster","#td_exam","",".body_overlay","cts_branch")','','1');
    ?><script>ajax_combo3("GradePointMasterSave.php","#GradePointMaster","#ShowGrades","",".body_overlay","ShowTbl");</script><?
}

if($_GET['spcl_value']=='cts_branch')
{
    $ValidArray=['EmId','MarksFrom','MarksTo','GradePoints','GradeName','GradeDesc'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    
    select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("GradePointMasterSave.php","#GradePointMaster","#td_examlvl","",".body_overlay","ShowTable")','','','','1');
}

if($_GET['spcl_value']=='ShowGrades')
{
    //$ChekEmpty=['LevelMaster','sel_session','ExmId','sel_faculty','sel_course','sel_branch','MarksFrom','MarksTo','GradePoints'];
    foreach($ChekEmpty as $Elements)
    {
        if($$Elements=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Elements);
            ?><script>ajax_combo3("GradePointMasterSave.php","#GradePointMaster","#ShowGrades","",".body_overlay","ShowTbl");</script><?
            exit();
        }
    }

    if($MarksFrom>$MarksTo)
    {
        new_alert('fa fa-warning', 'WARNING', '"<b>From Marks</b>" Must Be Less Than "To Marks"...!', 'Red', 'close','','','',$Elements);
        ?><script>ajax_combo3("GradePointMasterSave.php","#GradePointMaster","#ShowGrades","",".body_overlay","ShowTbl");</script><?
        exit();
    }

    $CheckOverlapping=get_val("select GradeId from GradePointMaster where ExmId='$ExmId' and FcId='$sel_faculty' and CrId='$sel_course' and BrId='$sel_branch' and GradeType=$GrdPnt_Type and EmId='$EmId' and LevelMaster='$LevelMaster' and MarksFrom='$MarksFrom' and MarksTo='$MarksTo' and EntryStat=1 limit 1","GradeId");
    if($CheckOverlapping!='')
    {
        $ValidArray=['MarksFrom','MarksTo','GradePoints','GradeName','GradeDesc'];
        foreach($ValidArray as $Element)
        {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
        }
        new_alert('fa fa-warning', 'WARNING', 'Duplicate Grade Marks Entry...!', 'Red', 'close','','','');
        ?><script>ajax_combo3("GradePointMasterSave.php","#GradePointMaster","#ShowGrades","",".body_overlay","ShowTbl");</script><?
        exit();
    }

    $ExmSrNo=GetExmSrNo($ExmId);
    $SqlInsertGrade="insert into `GradePointMaster` (`SnNo`, `LevelMaster`,`GradeType`, `ExmId`, `ExmSrNo`, `FcId`, `CrId`, `BrId`, `EmId`, `MarksFrom`, `MarksTo`, `GradePoints`, `GradeName`, `GradeDesc`, `EntryBy`, `EntryTime`, `EntryStat`) values ('$sel_session', '$LevelMaster','$GrdPnt_Type', '$ExmId', '$ExmSrNo', '$sel_faculty', '$sel_course', '$sel_branch', '$EmId', '$MarksFrom', '$MarksTo', '$GradePoints', '$GradeName', '$GradeDesc', '$login_id', '$CurrentTime', '1')"; 
    $ResInsertGrade=fexecute($SqlInsertGrade);

    $ValidArray=['MarksFrom','MarksTo','GradePoints','GradeName','GradeDesc'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script>ajax_combo3("GradePointMasterSave.php","#GradePointMaster","#ShowGrades","",".body_overlay","ShowTbl");</script><?
    if($ResInsertGrade)
    {
        new_alert('fa fa-Check', 'SUCCESS', 'Grade Details Saved Successfully...!', 'Green', 'close','','','',$Elements);
        exit();
    }
    else 
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Save Grade Details...!', 'Red', 'close','','','',$Elements);
        exit();
    }
}

if($_GET['spcl_value']=='ShowTbl' and $GrdPnt_Type!=3)
{
    include("GradePointMasterTbl.php");
}

if($_GET['spcl_value']=='HMAMLW' and $GrdPnt_Type==3)
{
    if($EmId==''){
        new_alert('fa fa-warning', 'WARNING', 'Select All Compulosry Fields...!', 'Red', 'close','','','',$Elements);
        exit();
    }

    $SqlGradePoint="select GradeId from GradePointMaster where LevelMaster=$LevelMaster and GradeType=$GrdPnt_Type and ExmId=$ExmId and EmId=$EmId and EntryStat=1 limit 1";
    $ResGradePoint=fexecute($SqlGradePoint);
    while($GetGradePoint=farray_fetch($ResGradePoint)){
        extract($GetGradePoint);
        if($GradeId!=''){
            new_alert('fa fa-warning', 'WARNING', 'Relative Grade Point Calculation Already Done. Click on Excel Button To View...!', 'Red', 'close','','','',$Elements);
            ?><script>$('#div_rg_delete').show();</script><?php
            ?><script>$('#div_excel_download').show();</script><?php
            die();
        }
    }
    ?><script>$('#div_rg_delete').hide();</script><?php
    ?><script>$('#div_excel_download').hide();</script><?php
    include("GradePointMasterRelativeTbl.php");
}

if($_GET['spcl_value']=='DeleteGrades')
{
    $DeleteId=$_REQUEST['del_id'];
    $SqlDelete="delete from GradePointMaster where GradeId='$DeleteId' limit 1";
    $ResDelete=fexecute($SqlDelete);

    $ValidArray=['MarksFrom','MarksTo','GradePoints','GradeName','GradeDesc'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script>$("#btn_save").val("Save");
	$('#btn_save').attr('onclick','return ajax_combo3("GradePointMasterSave.php","#GradePointMaster","#ShowGrades","",".body_overlay","ShowGrades");');
    </script><?	
    ?><script>ajax_combo3("GradePointMasterSave.php","#GradePointMaster","#ShowGrades","",".body_overlay","ShowTbl");</script><?
    if($ResDelete)
    {
        new_alert('fa fa-Check', 'SUCCESS', 'Grade Details Deleted Successfully...!', 'Green', 'close','','','',$Elements);
        exit();
    }
    else 
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Delete Grade Details...!', 'Red', 'close','','','',$Elements);
        exit();
    }
}

if($_GET['spcl_value']=='EditGrdPnt')
{
    $DeleteId=$_REQUEST['del_id'];
    $SqlEdit="select * from GradePointMaster where GradeId='$DeleteId' limit 1";
    $ResEdit=fexecute($SqlEdit);
	$DataEdit=farray_fetch($ResEdit);
    extract($DataEdit);
    $ValidArray=['MarksFrom','MarksTo','GradePoints','GradeName','GradeDesc'];
	foreach($ValidArray as $HtmlEle)
	{
    ?><script>$("#btn_save").val("Update");
	    $('#btn_save').attr('onclick','return ajax_combo3("GradePointMasterSave.php","#GradePointMaster","#ShowGrades","",".body_overlay","updateGrdPnt","<? echo $GradeId; ?>");');
	</script>
    <script>$("#<? echo $HtmlEle;?>").val("<? echo $$HtmlEle; ?>");</script><?
    }
    ?><script>ajax_combo3("GradePointMasterSave.php","#GradePointMaster","#ShowGrades","",".body_overlay","ShowTbl");</script><?
    exit();
}

if($_GET['spcl_value']=='updateGrdPnt')
{
    $DeleteId=$_REQUEST['del_id'];
    $ValidArray=['MarksFrom','MarksTo','GradePoints','GradeName','GradeDesc'];
    foreach($ValidArray as $HtmlEle)
	{
		if($$HtmlEle=='')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
			$SaveDetails="False";
			?><script>ajax_combo3("GradePointMasterSave.php","#GradePointMaster","#ShowGrades","",".body_overlay","ShowTbl");</script><?
			exit();
		}
    }
    
    $chkDup=get_val("select GradeId from GradePointMaster where ExmId='$ExmId' and FcId='$sel_faculty' and CrId='$sel_course' and BrId='$sel_branch' and GradeType=$GrdPnt_Type and EmId='$EmId' and LevelMaster='$LevelMaster' and  GradeId!='$DeleteId' and  MarksFrom='$MarksFrom' and MarksTo='$MarksTo' and EntryStat=1 limit 1","GradeId");
    if($chkDup!='')
    {
        $ValidArray=['MarksFrom','MarksTo','GradePoints','GradeName','GradeDesc'];
        foreach($ValidArray as $Element)
        {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
        }
        new_alert('fa fa-warning', 'WARNING', 'Duplicate Grade Marks Entry...!', 'Red', 'close','','','');
        ?><script>ajax_combo3("GradePointMasterSave.php","#GradePointMaster","#ShowGrades","",".body_overlay","ShowTbl");</script>
        <script>$("#btn_save").val("Save");
	    $('#btn_save').attr('onclick','return ajax_combo3("GradePointMasterSave.php","#GradePointMaster","#ShowGrades","",".body_overlay","ShowGrades");');
    </script>
        <?
        exit();
    }

    if($MarksFrom>$MarksTo)
    {
        $ValidArray=['MarksFrom'];
        foreach($ValidArray as $Element)
        {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
        }
        new_alert('fa fa-warning', 'WARNING', '"<b>From Marks</b>" Must Be Less Than "To Marks"...!', 'Red', 'close','','','',$Elements);
        ?><script>ajax_combo3("GradePointMasterSave.php","#GradePointMaster","#ShowGrades","",".body_overlay","ShowTbl");</script><?
        exit();
    }
    
    $SqlUpdate="update GradePointMaster set MarksFrom='$MarksFrom', MarksTo='$MarksTo', GradePoints='$GradePoints' , GradeName='$GradeName' , GradeDesc='$GradeDesc', EntryBy='$login_id' , EntryTime='$CurrentTime' where GradeId='$DeleteId' limit 1";
   $ResUpdate=fexecute($SqlUpdate);
   $ValidArray=['MarksFrom','MarksTo','GradePoints','GradeName','GradeDesc'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    ?><script>$("#btn_save").val("Save");
	$('#btn_save').attr('onclick','return ajax_combo3("GradePointMasterSave.php","#GradePointMaster","#ShowGrades","",".body_overlay","ShowGrades");');
    </script><?	
    
    if($ResUpdate)
    {
        ?><script>ajax_combo3("GradePointMasterSave.php","#GradePointMaster","#ShowGrades","",".body_overlay","ShowTbl");</script><?
        new_alert('fa fa-success', 'Success', 'Grade Details Updated Successfully...!', 'Green', 'close','','','','');
        exit();
    }
    else {
        ?><script>ajax_combo3("GradePointMasterSave.php","#GradePointMaster","#ShowGrades","",".body_overlay","ShowTbl");</script><?
        new_alert('fa fa-warning', 'WARNING', 'Unable To Update Grade Details...!', 'Red', 'close','','','','');
        exit();
    }
}

if($_GET['spcl_value']=='SaveRelativeGrading')
{
    if($EmId==''){
        new_alert('fa fa-warning', 'WARNING', 'Select All Compulosry Fields...!', 'Red', 'close','','','',$Elements);
        exit();
    }
    $ExmSrNo=GetExmSrNo($ExmId);
    foreach($HiddenEsDetailsArr as $Index1 => $SingleEsDetailsArr){
        $EsId=$HiddenEsIdDetailsArr[$Index1];
        change_log($login_id,$SingleEsDetailsArr,$ExmId,'RG_'.$EmId.'_'.$EsId);
    }
    
    foreach($HidEsIdArr as $Index => $DEsId){
        $MarksFrom=$HidMarksFromArr[$Index];
        $MarksTo=$HidMarksToArr[$Index];
        $SingleGrade=$HidGradeArr[$Index];
        $SingleGradePoints=$HidGradePointArr[$Index];
        $SqlInsertGrade="insert into `GradePointMaster` (`SnNo`, `LevelMaster`,`GradeType`, `ExmId`, `ExmSrNo`, `FcId`, `CrId`, `BrId`, `EmId`, `EsId`, `MarksFrom`, `MarksTo`, `GradePoints`, `GradeName`, `GradeDesc`, `EntryBy`, `EntryTime`, `EntryStat`) values ('$sel_session', '$LevelMaster','$GrdPnt_Type', '$ExmId', '$ExmSrNo', '$sel_faculty', '$sel_course', '$sel_branch', '$EmId', '$DEsId', '$MarksFrom', '$MarksTo', '$SingleGradePoints', '$SingleGrade', '$SingleGrade', '$login_id', '$CurrentTime', '1')"; 
        $ResInsertGrade=fexecute($SqlInsertGrade);
    }

    if($ResInsertGrade)
    {
        ?><script>$("#EmId").val('');</script><?php
        new_alert('fa fa-success', 'Success', 'Relative Grade Details Saved Successfully...!', 'Green', 'close','','','','');
        exit();
    }
}

if($_GET['spcl_value']=='DeleteRelativeGrading')
{
    $SqlUpdateGradePointMaster="update GradePointMaster set EntryStat=0 where LevelMaster=$LevelMaster and GradeType=$GrdPnt_Type and ExmId=$ExmId and EmId=$EmId and EntryStat=1";
    $ResUpdateGradePointMaster=fexecute($SqlUpdateGradePointMaster);

    $SqlUpdateGradePointMaster="update CtChangeLog set activity_for=0 where activity_for like '$Variable%' and activity_id=$ExmId";
    $ResUpdateGradePointMaster=fexecute($SqlUpdateGradePointMaster);
    ?>
    <script>
        $("#EmId").val('');
        $('#div_rg_delete').hide();
        $('#div_excel_download').hide();
    </script>
    <?php
    new_alert('fa fa-success', 'Warning', 'Relative Grade Details Deleted Successfully...!', 'Red', 'close','','','','');
    exit();
}
?>