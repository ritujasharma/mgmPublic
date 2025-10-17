<?php
$ShowPagination=1;
require_once("../shared/shared_files.php");
extract($_POST);

if(isset($_SESSION['CgId'])){ $CgId=$_SESSION['CgId']; }
if(isset($_SESSION['CfFcId'])){ $CfFcId=$_SESSION['CfFcId']; }
if(isset($_SESSION['login_id'])){ $login_id=$_SESSION['login_id']; }

$ShowStudListFunc='ajax_combo3("ClgStudAttendSave.php","#StudAttend","#TdCollege","",".body_overlay","Course1")';
if($_SESSION['CgId']!="")
{
    $ShowStudListFunc='ajax_combo3("ClgStudAttendSave.php","#StudAttend","#TdBranch","",".body_overlay","Course2")';
}

if($_REQUEST['spcl_value']=='Session')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);$("#btn_xl").prop("disabled",true);</script><?
    $ArrBlank=["ExmId","sel_faculty","sel_course","sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("ClgStudAttendSave.php","#StudAttend","#TdFaculty","",".body_overlay","ExamName")');
    exit();
}

if($_REQUEST['spcl_value']=='ExamName')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);$("#btn_xl").prop("disabled",true);</script><?
    $ArrBlank=["sel_faculty","sel_course","sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("ClgStudAttendSave.php","#StudAttend","#TdCourse","",".body_overlay","Faculty")');
}

if($_REQUEST['spcl_value']=='Faculty')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);$("#btn_xl").prop("disabled",true);</script><?
    $ArrBlank=["sel_course","sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_course("","1","0","","form-control input-sm",$disabled,$ShowStudListFunc);
}

if($_REQUEST['spcl_value']=='Course1')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);$("#btn_xl").prop("disabled",true);</script><?
    $ArrBlank=["sel_college","sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
	$SnSrNo=GetSnSrNo($sel_session);
	$GetRecentSnNo=get_val("select SnNo from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course' and SnSrNo<='$SnSrNo' order by id desc limit 1","SnNo");
    $condition=" where CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course' and SnNo='$GetRecentSnNo')";
    select_college("1","","","form-control input-sm chosen",$disabled," $condition ","",'ajax_combo3("ClgStudAttendSave.php","#StudAttend","#TdBranch","",".body_overlay","Course2")');
    ?>
		<script type="text/javascript">
			$(".chosen").chosen();
		</script>
	<?
}

if($_REQUEST['spcl_value']=='Course2')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);$("#btn_xl").prop("disabled",true);</script><?
    $ArrBlank=["sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("ClgStudAttendSave.php","#StudAttend","#TdExam","",".body_overlay","Branch")');
}

if($_REQUEST['spcl_value']=='Branch')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);$("#btn_xl").prop("disabled",true);</script><?
    $ArrBlank=["EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("ClgStudAttendSave.php","#StudAttend","#TdSubject","",".body_overlay","Exam")');
}

if($_REQUEST['spcl_value']=='Exam')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);$("#btn_xl").prop("disabled",true);</script><?
    $ArrBlank=["sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_subject("1","","","form-control input-sm",$disabled,"",'ajax_combo3("ClgStudAttendSave.php","#StudAttend","#StudentAttendList","",".body_overlay","ShowStudList")');
}

if($_REQUEST['spcl_value']=='Subject')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);$("#btn_xl").prop("disabled",true);</script><?
    $ArrBlank=["sel_college"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
	$SnSrNo=GetSnSrNo($sel_session);
	$GetRecentSnNo=get_val("select SnNo from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course' and SnSrNo<='$SnSrNo' order by id desc limit 1","SnNo");
    $condition=" where CfFcId='$sel_faculty' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course' and SnNo='$GetRecentSnNo')";
    select_college("1","","","form-control input-sm chosen",$disabled," $condition ","",'ajax_combo3("ClgStudAttendSave.php","#StudAttend","#StudentAttendList","",".body_overlay","ShowStudList")');
    ?>
		<script type="text/javascript">
			$(".chosen").chosen();
		</script>
	<?
}

if($_REQUEST['spcl_value']=='ShowStudList')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);$("#btn_xl").prop("disabled",true);</script><?
    if($sel_subject!=""){
        ?><script>$(".abc").show();$("#btn_print").prop("disabled",false);$("#btn_xl").prop("disabled",false);</script><?
    }
    require("ClgStudAttendTbl.php");
}

if($_REQUEST['spcl_value']=='SaveAttendance')
{
    $ValidArray=['sel_session','ExmId','sel_faculty','sel_course','sel_branch','EmId','sel_subject'];
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-check', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
		    exit();
        }
    }
	
	if(SESSION_CALENDAR=="True")
	{
		$SnDtType=DataEntryStat($ExmId, $EmId, "8", $CurrentDate, $ExtraParam, "1", "Attendance Entry Date Is Closed...!");
		if($SnDtType=="")
		{
			new_alert('fa fa-warning', 'WARNING', 'Attendance Entry Date Is Closed...!', 'Red', 'close');
			exit();
		}
	}

    $HidAfId=$_POST['HidAfId'];
    if(empty($HidAfId))
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Save Attendance Details...!', 'Red', 'close');
		exit();
    }

    foreach($HidAfId as $AfId)
    {
		
        if($CritLevel=="2" or $CritLevel=="5" or $CritLevel=="6")
        {
            $SubAttend=$_POST['SUB_'.$AfId];
            if($SubAttend > 100) // or $SubAttend == ""
            {
                new_alert('fa fa-check', 'WARNING', 'Subject Attenndance Should Not Be Greater Than 100%...!', 'Red', 'close','','','','SUB_'.$AfId.'','SUB_'.$AfId.'');
                exit();
            }
        }
        elseif($CritLevel=="3" or $CritLevel=="4" or $CritLevel=="7")
        {
            $ThAttend=$_POST['TH_'.$AfId];
            $PrAttend=$_POST['PR_'.$AfId];
            if($ThAttend > 100) // or $ThAttend == ""
            {
                new_alert('fa fa-check', 'WARNING', 'Theory Attenndance Should Not Be Greater Than 100%...!', 'Red', 'close','','','','TH_'.$AfId.'','TH_'.$AfId.'');
                exit();
            }
            if($PrAttend > 100) // or $PrAttend == ""
            {
                new_alert('fa fa-check', 'WARNING', 'Practical Attenndance Should Not Be Greater Than 100%...!', 'Red', 'close','','','','PR_'.$AfId.'','PR_'.$AfId.'');
                exit();
            }
        }
    }
    if($CritLevel=="")
	{
		$ArrEsThPr=['TH','PR'];
		//return $Array;
	}
	elseif($CritLevel=="2" or $CritLevel=="5" or $CritLevel=="6")
	{
		$ArrEsThPr=['SUB'];
		//return $Array;
	}
    elseif($CritLevel=="3" or $CritLevel=="4" or $CritLevel=="7")
	{
		$ArrEsThPr=['TH','PR'];
		//return $Array;
	}
    //$ArrEsThPr=GetThPrArray($CritLevel);
    $SnSrNo=GetSnSrNo($sel_session);
    $ExmSrNo=GetExmSrNo($ExmId);
    if($_SESSION['CgId']==""){
        $CgId=$sel_college;
    }
    //array_unshift($ArrEsThPr,"SUB");

    foreach($ArrEsThPr as $EsThPr)
    {
        //echo "select AssesVal from CtAttendMaster where SnSrNo<='$SnSrNo' and ExmSrNo<='$ExmSrNo' and EsId='$sel_subject' and AssesCrit='$EsThPr' order by ExmSrNo desc limit 1";
        $GetAssesVal=get_val("select AssesVal from CtAttendMaster where SnSrNo<='$SnSrNo' and ExmSrNo<='$ExmSrNo' and EsId='$sel_subject' and AssesCrit='$EsThPr' order by ExmSrNo desc limit 1","AssesVal");
        $GetAtndId=GetInsStuAtndParentId($sel_session, $ExmId, $EmId, $sel_subject, $EsThPr);
       
        foreach($HidAfId as $HKey => $AfId)
        {
            $RgNo=$HidRgNo[$HKey];
            $AtndPrcnt=$_POST[$EsThPr.'_'.$AfId];
            $OldAtndPrcnt=$_POST['Old'.$EsThPr.'_'.$AfId];
            if($AtndPrcnt!=$OldAtndPrcnt and $AtndPrcnt!="")
            {
                $AtndFlag="1";
                if($AtndPrcnt<$GetAssesVal and $AtndPrcnt!=$GetAssesVal)
                {
                    $AtndFlag="0";
                }
                if($AtndPrcnt>=$GetAssesVal)
                {
                    $AtndFlag="1";
                }
                
                //code to delete hallticket record if attendnace changed after generation of hallticket and attendance is an criteria for hallticket generation
                if($OldAtndPrcnt!='')
                {
                    //2 is condition id of attendance
                    $WrkFlwId=CheckCondWrkFLwId($ExmSrNo,$EmId,'2','1');
                    if($WrkFlwId=='5' or $WrkFlwId=='3')
                    {
                        //function to delete hallticket if attendance changed.
                        RemoveWrkFlwRecord($WrkFlwId,$ExmId,$EmId,$RgNo,'|ATND');
                    }
                }

                $EntryFlag="E";
                $ResAtndIns=AttendanceEntry($sel_session, $SnSrNo, $ExmId, $ExmSrNo, $EmId, $sel_subject, $EsThPr, $CgId, $RgNo, $AfId, $AtndPrcnt, $AtndFlag, $EntryFlag, $login_id, $CurrentTime);
            }
			elseif($OldAtndPrcnt!="" and $AtndPrcnt=="")
			{
				$SqlAtndDel="delete from `CtStuAtendMaster` where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$sel_subject' and EsThPr='$EsThPr' and RgNo='$RgNo'";
				$ResAtndDel=fexecute($SqlAtndDel);
			}
        }
    }

    ?><script>
        var complex = <?php echo ($page_href); ?>;
        getresult('ClgStudAttendTbl.php?page='+complex,'#StudAttend','#StudentAttendList','.body_overlay');
    </script><?

    if($ResAtndIns or $ResAtndDel)
    {
        new_alert('fa fa-check', 'SUCCESS', 'Attendance Details Saved Successfully...!', 'Green', 'close');
		exit();
    }
    else {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Save Attendance Details...!', 'Red', 'close');
		exit();
    }
}
?>