<?
require_once("../shared/shared_files.php");
extract($_POST);
$login_id=$_SESSION['login_id'];
$SpclId=$_REQUEST['del_id'];
$SpclValue=$_REQUEST['spcl_value'];
$TimeStamp=date('Y-m-d h:i:s');
if($_SESSION['CgId']!='')
{
    $sel_center=$_SESSION['CgId']; // For College Login...
}
elseif($SpclValue=="Td_Exam") 
{
    $ArrBlank=["FacId","sel_level", "sel_course", "sel_branch", "EmId","sel_subject","sel_center","ClubCenter"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exm_def("",$required,$size,"form-control input-sm",$disabled,$condition,'','','1');
    ?> 
        <script>$("#btn_printpdf").attr("disabled",true);$(".abc").hide();</script>
    <?
}
elseif($SpclValue=="Faculty")
{
    $ArrBlank=["sel_level", "sel_course", "sel_branch", "EmId","sel_subject","sel_center","ClubCenter"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    
    select_level("","1","","","form-control input-sm",$disabled,"","","",'ajax_combo3("PrTimeTableSave.php","#PrTimeTable","#DivCourse","",".body_overlay","CoLevel");',$compl,"","","1","1");
    ?> 
        <script>$("#btn_printpdf").attr("disabled",true);$(".abc").hide();</script>
    <?
}
elseif($SpclValue=="CoLevel")
{
    $ArrBlank=["sel_course", "sel_branch", "EmId","sel_subject","sel_center"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $condition="where CfLevelId='$sel_level' and CfFcId='$FacId'";
    select_course($condition,"1","","","form-control input-sm",$disabled,'ajax_combo3("PrTimeTableSave.php","#PrTimeTable","#DivBranch","",".body_overlay","Course");',"","","","1",$IsAcad,$IsExam,$IsBoth,"1",$AllId,$AllLabel,"1","1",$selectAllActive);
    $condition="";
    ?> 
        <script>$("#btn_printpdf").attr("disabled",true);$(".abc").hide();</script>
    <?
}
elseif($SpclValue=="Course")
{
    $ArrBlank=["sel_branch", "EmId","sel_subject","sel_center","ClubCenter"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_branch("1","","","form-control input-sm",$disabled," ",'ajax_combo3("PrTimeTableSave.php","#PrTimeTable","#DivExam","",".body_overlay","Branch");',"",$compl,"1","");
    ?> 
        <script>$("#btn_printpdf").attr("disabled",true);$(".abc").hide();</script>
    <?
}
elseif($SpclValue=="Branch")
{
    $ArrBlank=["EmId","sel_subject","sel_center","ClubCenter"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exam("1","","","form-control input-sm",$disabled," and EmId in (select EmId from Exams where CfCoId='$sel_course' and CfBrId='$sel_branch' and EntryStat='1')",'ajax_combo3("PrTimeTableSave.php","#PrTimeTable","#Sel_College","",".body_overlay","college");',$label,"","1");
    ?> 
        <script>$("#btn_printpdf").attr("disabled",true);$(".abc").hide();</script>
    <?
}
elseif ($SpclValue=='college') 
{
    $ArrBlank=["sel_center","ClubCenter"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?> 
        <script>$("#btn_printpdf").attr("disabled",false);$(".abc").hide();</script>
    <?
    /*unset($CfCgId);
    $sql_cg="select CfCgId from cocolleges where CfCoId='$m_sel_course' and SnNo='$sel_session' and CfLevelId='$sel_level'";
    $res_sql=fexecute($sql_cg);
    while ($row=farray_fetch($res_sql)) 
    {
        
        $CfCgId[]=$row['CfCgId'];
    }
    select_college("1","","","form-control input-sm chosen",$disabled," where CgId in ( '" . implode($CfCgId, "', '") . "' ) and CfFcId='$FacId' and CfCgAffStat='CA'","",'ajax_combo3("PrTimeTableSave.php","#PrTimeTable","#ShowTList","",".body_overlay","ShowTList")');*/
    select_center("1","0","","form-control input-sm chosen",""," where CgId IN(SELECT CgId from ". TABLE_ASSIGN_COLLEGE ." where Centre_type='PR' and SnNo='$sel_session' and FcId='$FacId' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and ExmId='$ExmId' and EntryStat='1')",'ajax_combo3("PrTimeTableSave.php","#PrTimeTable","#ClubCent","",".body_overlay","ClubCent")','1');
}
elseif($SpclValue=="ClubCent")
{
    if ($sel_center!='') 
    {
        $Count=get_val("select count(*) as cnt from PracticalTimeTable where SnNo='$sel_session' and FacId='$FacId' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and CgId='$sel_center' and EntryStat='1' and ExmId='$ExmId'","cnt");
        if ($Count > 0) 
        {
            $ClbCentIdOld=get_val("select distinct(ClbCentId) from PracticalTimeTable where SnNo='$sel_session' and FacId='$FacId' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and CgId='$sel_center' and EntryStat='1' and ExmId='$ExmId'","ClbCentId"); 
            $ClubCenter=array_filter(explode("|", $ClbCentIdOld));
            $ClbCentIdRemove="select distinct(ClbCentId),CgId from PracticalTimeTable where SnNo='$sel_session' and FacId='$FacId' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and CgId!='$sel_center' and EntryStat='1' and ExmId='$ExmId'";
            $ResRem=fexecute($ClbCentIdRemove);
            $RemData=farray_fetch($ResRem);
            extract($RemData);
            $ArrClubCenter=array_filter(explode("|", $ClbCentId));
            $CondCgId=$CgId; 
        }else
        {
            $ClubCenter=""; 
            //$ClbCentId=get_val("select distinct(ClbCentId) from PracticalTimeTable where SnNo='$sel_session' and FacId='$FacId' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and EntryStat='1' and ExmId='$ExmId'","ClbCentId"); 
             $ClbCentIdRemove="select distinct(ClbCentId),CgId from PracticalTimeTable where SnNo='$sel_session' and FacId='$FacId' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and EntryStat='1' and ExmId='$ExmId'";
            $ResRem=fexecute($ClbCentIdRemove);
            $RemData=farray_fetch($ResRem);
            extract($RemData); 
            $ArrClubCenter=array_filter(explode("|", $ClbCentId)); 
            $CondCgId=$CgId;
        }
        //array_unshift($ArrClubCenter,$sel_center,$CondCgId); // for center not in club center combo box
        array_unshift($ArrClubCenter,$CondCgId);

        select_clubcenter($ClubCenter,"",$required,$size,"form-control input-sm",$disabled," and CgId NOT IN ( '" . implode($ArrClubCenter, "', '") . "' ) ",'','1');
        ?>
         <script type="text/javascript">
            ajax_combo3("PrTimeTableSave.php","#PrTimeTable","#ShowTList","",".body_overlay","ShowTList");
        </script> 
        <?
    }
}

elseif($SpclValue=="ShowTList")
{
    //select_practicalsubject("1",$required,$size,"form-control input-sm",$disabled,$condition,'');
    if ($sel_center!='') 
    {
        ?> <script type="text/javascript">$(".abc").show();</script> <?
       require_once("PrTimeTableList.php");
    }elseif ($sel_center=='') 
    {
       ?> <script type="text/javascript">$(".abc").hide();</script> <?
    }
    
}
elseif ($SpclValue=='SaveData') 
{
    $ArrBlank=["sel_session","ExmId","FacId","sel_level", "sel_course", "sel_branch", "EmId","sel_center"];
    foreach($ArrBlank as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
            exit();
        }
    }
    $ImplodeClubCent="|".implode($ClubCenter, "|")."|";
	foreach ($HiddenEsId as $key => $PEsId) 
	{
		$Intake=$_REQUEST['Intake_'.$PEsId];
    	$FromDate=$_REQUEST['FromDate_'.$PEsId];
    	$ToDate=$_REQUEST['ToDate_'.$PEsId];
		if ($Intake=='' or $FromDate=='' or $ToDate=='')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Enter All Fields...!', 'Red', 'close');
			?><script>ajax_combo3("PrTimeTableSave.php","#PrTimeTable","#ShowTList","",".body_overlay","ShowTList");</script><?
        	exit();
		}
		$UpdaeSql="update PracticalTimeTable set EntryStat='0' where SnNo='$sel_session' and FacId='$FacId' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and CgId='$sel_center' and SubId='$PEsId' and EntryStat='1' and ExmId='$ExmId'";
		$ResUpdate=fexecute($UpdaeSql);
		if ($ResUpdate)
		{
			$Intake=$_REQUEST['Intake_'.$PEsId];
	    	$FromDate=$_REQUEST['FromDate_'.$PEsId];
	    	$ToDate=$_REQUEST['ToDate_'.$PEsId];
	    	$SqlInsert="INSERT INTO `PracticalTimeTable`(`PrId`, `SnNo`, `FacId`, `CoId`, `BrId`, `EmId`, `SubId`, `CgId`, `Intake`, `ToDate`, `FromDate`, `EntryStat`, `EntryFlag`, `EntryBy`,`EntryTime`,`ExmId`,`ClbCentId`)  VALUES ('','$sel_session','$FacId','$sel_course','$sel_branch','$EmId','$PEsId','$sel_center','$Intake','$ToDate','$FromDate','1','E','$login_id','$TimeStamp','$ExmId','$ImplodeClubCent')";
	    	$ResIns=fexecute($SqlInsert);
    	}
    }
    if($ResIns) 
    {
        new_alert('fa fa-check', 'SUCCESS', 'Data Save Successfully...!', 'Green', 'close');
        ?><script>ajax_combo3("PrTimeTableSave.php","#PrTimeTable","#ShowTList","",".body_overlay","ShowTList");</script><?
        exit(); 
    }else
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Save Data...!', 'Red', 'close');
        ?><script>ajax_combo3("PrTimeTableSave.php","#PrTimeTable","#ShowTList","",".body_overlay","ShowTList");</script><?
        exit();
    }
    
}
?>
<script type="text/javascript">
    $(".chosen").chosen();
</script>