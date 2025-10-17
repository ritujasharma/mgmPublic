<script type="text/javascript">
    $(".chosen").chosen();
</script>
<?
require_once("../shared/shared_files.php");
extract($_POST);
$spcl_value=$_GET['spcl_value'];
$loginId=$_SESSION['login_id'];
$TimeStamp=date('Y-m-d h:i:sa');
$id=$_GET['del_id'];

if($spcl_value=="AcadFac")
{
    $ValidArray=['AcadCourse','sel_dept','AcadSubId','ExmSelFaculty','ExmSelCourse','sel_branch','EmId','Acadranch'];
    foreach($ValidArray as $key => $HtmlEle)
    {
        ?><script>$('#<? echo $HtmlEle;?>').val('').trigger('chosen:updated');</script><?
    }
    select_course("where  CfFcId='$AcadSelFaculty' and IsAcadDept='1' and CoStat='1'","1",$required,$size,"chosen form-control input-sm",$disabled,'ajax_combo3("AcadToExmSubMasterSave.php","#AcadSub","#TdDept","",".body_overlay","AcadCourse")',"Course",'AcadCourse',$value,$compl,'1',$IsExam,$IsBoth,$IsLevel,$AllId,$AllLabel,$NoDept,'1',$selectAllActive,$multicheckbox);?>
        <script type="text/javascript">ajax_combo3("AcadToExmSubMasterSave.php","#AcadSub","#AcadSubList","",".body_overlay","ShowTbl");</script><?
}

if($spcl_value=="AcadCourse")
{
    $ValidArray=['sel_dept','AcadSubId','ExmSelFaculty','ExmSelCourse','EmId'];
    foreach($ValidArray as $key => $HtmlEle)
    {
        ?><script>$('#<? echo $HtmlEle;?>').val('').trigger('chosen:updated');</script><?
    }
    if(PARAM_CONFIG_MODE!='MUHS')
    {
        ?><script>   ajax_combo3("AcadToExmSubMasterSave.php","#AcadSub","#TdBranch","",".body_overlay","FetchBranch"); </script><?
    }

    $condition="where DeptFac='$AcadSelFaculty' ";
    if(PARAM_CONFIG_MODE!='MUHS')
    {
        $GetUgPg=get_val("select CfLevelId from Courses where CfCoId='$AcadCourse' limit 1","CfLevelId");
        $condition="where DeptFac='$AcadSelFaculty' and DeptUgPg='$GetUgPg'";
    }

    
    select_dept($condition,"1","","","form-control input-sm chosen",$disabled,'ajax_combo3("AcadToExmSubMasterSave.php","#AcadSub","#AcSub","",".body_overlay","AcadDept")');?>
    <script type="text/javascript">ajax_combo3("AcadToExmSubMasterSave.php","#AcadSub","#AcadSubList","",".body_overlay","ShowTbl");</script><?
}


if($spcl_value=="AcadDept")
{
    $ValidArray=['AcadSubId','ExmSelFaculty','ExmSelCourse','EmId','sel_branch'];
    foreach($ValidArray as $key => $HtmlEle)
    {
        ?><script>$('#<? echo $HtmlEle;?>').val('').trigger('chosen:updated');</script><?
    }
    //if(PARAM_CONFIG_MODE=='MUHS'){ $Acadranch='0';} //and CfBrId='$Acadranch'
    
   acad_sub('1',$required,$size,"form-control input-sm chosen",$disabled,"where CfFacId='$AcadSelFaculty' and CfCoId='$AcadCourse' and DeptId='$sel_dept' and EntryStat='1' ",'ajax_combo3("AcadToExmSubMasterSave.php","#AcadSub","#SaveMsg","",".body_overlay","AcadSub")',"Academic Subject","AcadSubId",$value,$compl);?>
   <script type="text/javascript">ajax_combo3("AcadToExmSubMasterSave.php","#AcadSub","#AcadSubList","",".body_overlay","ShowTbl");</script><?
}
if($spcl_value=="AcadSub")
{
    $ValidArray=['ExmSelFaculty','ExmSelCourse','EmId','sel_branch'];
    foreach($ValidArray as $key => $HtmlEle)
    {
        ?><script>$('#<? echo $HtmlEle;?>').val('').trigger('chosen:updated');</script><?
    }?>
    <script type="text/javascript">ajax_combo3("AcadToExmSubMasterSave.php","#AcadSub","#AcadSubList","",".body_overlay","ShowTbl");</script><?
}
if($spcl_value=="ExmFac")
{
    $ValidArray=['ExmSelCourse','sel_branch','EmId'];
    foreach($ValidArray as $key => $HtmlEle)
    {
        ?><script>$('#<? echo $HtmlEle;?>').val('').trigger('chosen:updated');</script><?
    }
    select_course("where  CfFcId='$ExmSelFaculty' and CoStat='1'","1",$required,$size,"form-control input-sm chosen",$disabled,'ajax_combo3("AcadToExmSubMasterSave.php","#AcadSub","#DivExmSelBranch","",".body_overlay","ExmCourse")',"",'ExmSelCourse',$value,$compl,'',$IsExam,$IsBoth,$IsLevel,$AllId,$AllLabel,$NoDept,'1',$selectAllActive,$multicheckbox);?>
    <script type="text/javascript">ajax_combo3("AcadToExmSubMasterSave.php","#AcadSub","#AcadSubList","",".body_overlay","ShowTbl");</script><?
}
if($spcl_value=="FetchBranch")
{
    $ValidArray=['AcadSubId','sel_dept','ExmSelFaculty','ExmSelCourse','sel_branch','EmId'];
    foreach($ValidArray as $key => $HtmlEle)
    {
        ?><script>$('#<? echo $HtmlEle;?>').val('').trigger('chosen:updated');</script><?
    }
    select_branch("1","","","form-control input-sm",""," and CfCoId='$AcadCourse' and PBrId='0'",'ajax_combo3("AcadToExmSubMasterSave.php","#AcadSub","#SaveMsg","",".body_overlay","EmptyField")',$label,'',$IsLabel,"Acadranch");   
}
if($spcl_value=="EmptyField")
{
    $ValidArray=['AcadSubId','sel_dept','ExmSelFaculty','ExmSelCourse','sel_branch','EmId'];
    foreach($ValidArray as $key => $HtmlEle)
    {
        ?><script>$('#<? echo $HtmlEle;?>').val('').trigger('chosen:updated');</script><?
    }?><script type="text/javascript">ajax_combo3("AcadToExmSubMasterSave.php","#AcadSub","#AcadSubList","",".body_overlay","ShowTbl");</script><?
}
if($spcl_value=="ExmCourse")
{
    $ValidArray=['sel_branch','EmId'];
    foreach($ValidArray as $key => $HtmlEle)
    {
        ?><script>$('#<? echo $HtmlEle;?>').val('').trigger('chosen:updated');</script><?
    }
    select_branch("1","0","","form-control input-sm",$disabled,"and CfCoId='$ExmSelCourse' ",'ajax_combo3("AcadToExmSubMasterSave.php","#AcadSub","#DivExmExam","",".body_overlay","Exmbranch")','','','');?>
    <script type="text/javascript">ajax_combo3("AcadToExmSubMasterSave.php","#AcadSub","#AcadSubList","",".body_overlay","ShowTbl");</script><? 
}

if($spcl_value=="Exmbranch")
{
    $ValidArray=['EmId'];
    foreach($ValidArray as $key => $HtmlEle)
    {
        ?><script>$('#<? echo $HtmlEle;?>').val('').trigger('chosen:updated');</script><?
    }
    select_exam("1","0","","form-control input-sm",$disabled,"and CfCoId='$ExmSelCourse' ",'ajax_combo3("AcadToExmSubMasterSave.php","#AcadSub","#AcadSubList","",".body_overlay","ShowTbl")');?>
    <script type="text/javascript">ajax_combo3("AcadToExmSubMasterSave.php","#AcadSub","#AcadSubList","",".body_overlay","ShowTbl");</script><?
}

if($spcl_value=="ShowTbl")
{
    require("AcadToExmSubMasterTbl.php");
}
if($spcl_value=="AcadSave")
{
    foreach ($ArrEsId as $key => $EsId) 
    {
    	$SqlUpd="update AcadExmSubAsgn set AcadSubStat='0' where AcdSubId='$AcadSubId' and ExmSubId='$EsId' and AcadSubStat='1' "; 
    	$Allresupd=fexecute($SqlUpd);
    	if(in_array($EsId, $CkhArr))
        {
        	$sql="INSERT INTO `AcadExmSubAsgn`(`AcdSubId`, `ExmSubId`, `AcadSubStat`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$AcadSubId','$EsId','1','E','$loginId','$TimeStamp')";
        	$res=fexecute($sql);
        }
        else
        {
        	$SqlUpd="update AcadExmSubAsgn set AcadSubStat='0' where AcdSubId='$AcadSubId' and ExmSubId='$EsId' and AcadSubStat='1' "; 
    		$Updres=fexecute($SqlUpd);
        }
    }
    if($res and ($Updres or $Allresupd))
    {
        new_alert('fa fa-check', 'SUCCESS',"Academic Subject Assigned to Exam Subject Successfully...!!", 'Green', 'close');exit();  
    }
    elseif($Updres and !$res)
    {
    	 new_alert('fa fa-check', 'SUCCESS',"Removed the Academic Subject Assignment to Exam Subject Successfully...!!", 'Green', 'close');exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'OOPS Something Went Wrong...!', 'Red', 'close'); exit();
    }
}?>
