<?
session_start();
$CenterId=$_SESSION['CenterId'];
$CfFcId=$_SESSION['CfFcId'];
$login_id=$_SESSION['login_id'];
$ShowPagination=1;
require_once("../shared/shared_files.php");
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
extract($_POST);

if($login_id=='')
{
    $login_id=$HidLoginId;
}

?><script>$("#rowcount").val('');</script><?
$ShowStudListFunc='ajax_combo3("ClgStudAbsentExpelEntrySave.php","#StudAbsentExpell","#TdCollege","",".body_overlay","Course1")';


if($_REQUEST['spcl_value']=='Session')
{
    ?><script>
        $(".abc").hide();
        $("#btn_save").prop("disabled",true);
    </script><?
    $ArrBlank=["ExmId","sel_faculty","sel_course","sel_college","sel_branch","EmId","sel_subject","SelPart","SelHead","SelPaper","SelSection","SelSubSection"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $ArrHide=["TdPart","TdHead","TdPaper","TdSection","TdSubSection"];
    foreach($ArrHide as $Element)
    {
        ?><script>$("#<?echo $Element;?>").hide();</script><?
    }
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("ClgStudAbsentExpelEntrySave.php","#StudAbsentExpell","#TdFaculty","",".body_overlay","ExamName")','','1');
    exit();
}

if($_REQUEST['spcl_value']=='ExamName')
{
    ?><script>
        $(".abc").hide();
        $("#btn_save").prop("disabled",true);
    </script><?
    $ArrBlank=["sel_faculty","sel_course","sel_branch","EmId","sel_subject","SelPart","SelHead","SelPaper","SelSection","SelSubSection"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $ArrHide=["TdPart","TdHead","TdPaper","TdSection","TdSubSection"];
    foreach($ArrHide as $Element)
    {
        ?><script>$("#<?echo $Element;?>").hide();</script><?
    }
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("ClgStudAbsentExpelEntrySave.php","#StudAbsentExpell","#TdCourse","",".body_overlay","Faculty")','','','','1');
}

if($_REQUEST['spcl_value']=='Faculty')
{
    ?><script>
        $(".abc").hide();
        $("#btn_save").prop("disabled",true);
    </script><?
    $ArrBlank=["sel_course","sel_branch","EmId","sel_subject","SelPart","SelHead","SelPaper","SelSection","SelSubSection"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $ArrHide=["TdPart","TdHead","TdPaper","TdSection","TdSubSection"];
    foreach($ArrHide as $Element)
    {
        ?><script>$("#<?echo $Element;?>").hide();</script><?
    }
    select_course($cond,"1","0","","form-control input-sm",$disabled,$ShowStudListFunc,'','','','1');
}

if($_REQUEST['spcl_value']=='Course1')
{
    ?><script>
        $(".abc").hide();
        $("#btn_save").prop("disabled",true);
    </script><?
    $ArrBlank=["sel_college","sel_branch","EmId","sel_subject","SelPart","SelHead","SelPaper","SelSection","SelSubSection"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $ArrHide=["TdPart","TdHead","TdPaper","TdSection","TdSubSection"];
    foreach($ArrHide as $Element)
    {
        ?><script>$("#<?echo $Element;?>").hide();</script><?
    }
	
	$SnSrNo=GetSnSrNo($sel_session);
    $GetRecentSnNo=get_val("select SnNo from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course' and SnSrNo<='$SnSrNo' order by id desc limit 1","SnNo");

    //Start --> for SEBA --> only bring such colleges which are assigned under this center
    $SqlCollegeUnderCenter="select CgId as CollegeId from Colleges where CfBhiseCode IN (select CfCgOtherCode from Colleges where CgId='$CenterId')";
    $ResCollegeUnderCenter=fexecute($SqlCollegeUnderCenter);
    while($GetCollegeUnderCenter=farray_fetch($ResCollegeUnderCenter))
    {
        extract($GetCollegeUnderCenter);
        $ArrOfCgUnderCenter[]=$CollegeId;
    }
    //End
    
    if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
    {
        $condition=" where CfFcId='$sel_faculty' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course' and SnNo='$GetRecentSnNo')";
    }
    elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
    {
        $condition=" where CfFcId like '%|$sel_faculty|%' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course' and SnNo='$GetRecentSnNo')";
    }
    $condition=$condition." and CgId IN ( '" . implode($ArrOfCgUnderCenter, "', '") . "' )";
    select_college("1","","","form-control input-sm chosen",$disabled," $condition ","",'ajax_combo3("ClgStudAbsentExpelEntrySave.php","#StudAbsentExpell","#TdBranch","",".body_overlay","Course2")','1');
    ?>
		<script type="text/javascript">
			$(".chosen").chosen();
		</script>
	<?
}

if($_REQUEST['spcl_value']=='Course2')
{
    ?><script>
        $(".abc").hide();
        $("#btn_print").prop("disabled",true);
        $("#btn_print_blnk").prop("disabled",true);
        $("#btn_save").prop("disabled",true);
        $("#MarkExcel").prop("disabled",true);
        $("#btn_prcprint").prop("disabled",true);
    </script><?
    $ArrBlank=["sel_branch","EmId","sel_subject","SelPart","SelHead","SelPaper","SelSection","SelSubSection"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $ArrHide=["TdPart","TdHead","TdPaper","TdSection","TdSubSection"];
    foreach($ArrHide as $Element)
    {
        ?><script>$("#<?echo $Element;?>").hide();</script><?
    }
    select_branch("1","0","","form-control input-sm",$disabled,$CondCfBrId,'ajax_combo3("ClgStudAbsentExpelEntrySave.php","#StudAbsentExpell","#TdExam","",".body_overlay","Branch")','','1');
}

if($_REQUEST['spcl_value']=='Branch')
{
    ?><script>
        $(".abc").hide();
        $("#btn_print").prop("disabled",true);
        $("#btn_print_blnk").prop("disabled",true);
        $("#btn_save").prop("disabled",true);
        $("#MarkExcel").prop("disabled",true);
        $("#btn_prcprint").prop("disabled",true);
    </script><?
    $ArrBlank=["EmId","sel_subject","SelPart","SelHead","SelPaper","SelSection","SelSubSection"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $ArrHide=["TdPart","TdHead","TdPaper","TdSection","TdSubSection"];
    foreach($ArrHide as $Element)
    {
        ?><script>$("#<?echo $Element;?>").hide();</script><?
    }

    if($RevalMode=='Reval')
    {
        $CondEmId = " and CfIsReval='1'";
    }
    select_exam("1","0","","form-control input-sm",$disabled,$CondEmId,'ajax_combo3("ClgStudAbsentExpelEntrySave.php","#StudAbsentExpell","#TdSubject","",".body_overlay","Exam")','','','','1');
}

if($_REQUEST['spcl_value']=='Exam')
{
    ?><script>
        $(".abc").hide();
        $("#btn_print").prop("disabled",true);
        $("#btn_print_blnk").prop("disabled",true);
        $("#btn_save").prop("disabled",true);
        $("#MarkExcel").prop("disabled",true);
        $("#btn_prcprint").prop("disabled",true);
    </script><?
    $ArrBlank=["sel_subject","SelPart","SelHead","SelPaper","SelSection","SelSubSection"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $ArrHide=["TdPart","TdHead","TdPaper","TdSection","TdSubSection"];
    foreach($ArrHide as $Element)
    {
        ?><script>$("#<?echo $Element;?>").hide();</script><?
    }
    select_subject("1","","","form-control input-sm",$disabled,$CondEsId,'ajax_combo3("ClgStudAbsentExpelEntrySave.php","#StudAbsentExpell","#TdPart","",".body_overlay","Subject")');
}

if($_REQUEST['spcl_value']=='Subject')
{
	$ArrBlank=["SelPart","SelHead","SelPaper","SelSection","SelSubSection"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $CfEndOfSub=get_val("select CfEndOfSub from ExamSub where EsId='$sel_subject' limit 1","CfEndOfSub");
    if($CfEndOfSub=='Y' || $sel_subject=="")
    {
        ?><script>
            $(".abc").hide();
            $("#btn_print").prop("disabled",true);
			$("#btn_print_blnk").prop("disabled",true);
			$("#btn_save").prop("disabled",true);
			$("#MarkExcel").prop("disabled",true);
            $("#btn_prcprint").prop("disabled",true);
            $("#TdPart").hide();
            <?if($CfEndOfSub=='Y' and $sel_subject!=""){?>
                $("#EndOfSeq").val("<?echo $sel_subject;?>");
                ajax_combo3("ClgStudAbsentExpelEntrySave.php","#StudAbsentExpell","#StudentMarksList","",".body_overlay","ShowStudList");
            <?}?>
        </script><?
        $ArrHide=["TdPart","TdHead","TdPaper","TdSection","TdSubSection"];
        foreach($ArrHide as $Element)
        {
            ?><script>$("#<?echo $Element;?>").hide();</script><?
        }
    }
    else
    {
        $ArrHide=["TdHead","TdPaper","TdSection","TdSubSection"];
        foreach($ArrHide as $Element)
        {
            ?><script>$("#<?echo $Element;?>").hide();</script><?
        }
        ?><script>
            $(".abc").hide();
            $("#btn_print").prop("disabled",true);
            $("#btn_print_blnk").prop("disabled",true);
            $("#btn_save").prop("disabled",true);
            $("#btn_prcprint").prop("disabled",true);
            $("#TdPart").show();
            $("#MarkExcel").show();
        </script><?
        SelectPart("1","","","form-control input-sm",$disabled," and EsThPr='EX'",'ajax_combo3("ClgStudAbsentExpelEntrySave.php","#StudAbsentExpell","#TdHead","",".body_overlay","Part")','1');
    }
}

if($_REQUEST['spcl_value']=='Part')
{
	$ArrBlank=["SelHead","SelPaper","SelSection","SelSubSection"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $CfEndOfSub=get_val("select CfEndOfSub from ExamSub where EsId='$SelPart' limit 1","CfEndOfSub");
    if($CfEndOfSub=='Y' || $SelPart=="")
    {
        ?><script>
            $(".abc").hide();
            $("#btn_print").prop("disabled",true);
			$("#btn_print_blnk").prop("disabled",true);
			$("#btn_save").prop("disabled",true);
			$("#MarkExcel").prop("disabled",true);
            $("#btn_prcprint").prop("disabled",true);
            <?if($CfEndOfSub=='Y' and $SelPart!=""){?>
                $("#EndOfSeq").val("<?echo $SelPart;?>");
                ajax_combo3("ClgStudAbsentExpelEntrySave.php","#StudAbsentExpell","#StudentMarksList","",".body_overlay","ShowStudList");
            <?}?>
        </script><?
        $ArrHide=["TdHead","TdPaper","TdSection","TdSubSection"];
        foreach($ArrHide as $Element)
        {
            ?><script>$("#<?echo $Element;?>").hide();</script><?
        }
    }
    else
    {
        $ArrHide=["TdPaper","TdSection","TdSubSection"];
        foreach($ArrHide as $Element)
        {
            ?><script>$("#<?echo $Element;?>").hide();</script><?
        }
        ?><script>
            $(".abc").hide();
            $("#btn_print").prop("disabled",true);
            $("#btn_print_blnk").prop("disabled",true);
            $("#btn_save").prop("disabled",true);
            $("#MarkExcel").prop("disabled",true);
            $("#btn_prcprint").prop("disabled",true);
            $("#TdHead").show();
        </script><?
        SelectHead("1","","","form-control input-sm",$disabled,$CondHead,'ajax_combo3("ClgStudAbsentExpelEntrySave.php","#StudAbsentExpell","#TdPaper","",".body_overlay","Head")','1');
    }
}

if($_REQUEST['spcl_value']=='Head')
{
	$ArrBlank=["SelPaper","SelSection","SelSubSection"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    $Flag="1";
    $PartEsThPr=get_val("select EsThPr from ExamSub where EsId='$SelPart' limit 1","EsThPr");
    $HeadEsThPr=get_val("select EsThPr from ExamSub where EsId='$SelHead' limit 1","EsThPr");
    
    if($Flag=="1")
    {
        $CfEndOfSub=get_val("select CfEndOfSub from ExamSub where EsId='$SelHead' limit 1","CfEndOfSub");
    
        if($CfEndOfSub=='Y' || $SelHead=="")
        {
            ?><script>
                $(".abc").hide();
                $("#btn_print").prop("disabled",true);
				$("#btn_print_blnk").prop("disabled",true);
                $("#btn_save").prop("disabled",true);
                $("#MarkExcel").prop("disabled",true);
                <?if($CfEndOfSub=='Y' and $SelHead!=""){?>
                    $("#EndOfSeq").val("<?echo $SelHead;?>");
                    ajax_combo3("ClgStudAbsentExpelEntrySave.php","#StudAbsentExpell","#StudentMarksList","",".body_overlay","ShowStudList");
                <?}?>
            </script><?
            $ArrHide=["TdPaper","TdSection","TdSubSection"];
            foreach($ArrHide as $Element)
            {
                ?><script>$("#<?echo $Element;?>").hide();</script><?
            }
        }
        else
        {
            $ArrHide=["TdSection","TdSubSection"];
            foreach($ArrHide as $Element)
            {
                ?><script>$("#<?echo $Element;?>").hide();</script><?
            }
            ?><script>
                $(".abc").hide();
                $("#btn_print").prop("disabled",true);
                $("#btn_print_blnk").prop("disabled",true);
                $("#btn_save").prop("disabled",true);
                $("#MarkExcel").prop("disabled",true);
                $("#TdPaper").show();
            </script><?
            SelectPaper("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("ClgStudAbsentExpelEntrySave.php","#StudAbsentExpell","#TdSection","",".body_overlay","Paper")','1');
        }
    }
    else
    {
        $ArrHide=["TdPaper","TdSection","TdSubSection"];
        foreach($ArrHide as $Element)
        {
            ?><script>$("#<?echo $Element;?>").hide();</script><?
        }
        ?><script>
            $(".abc").hide();
            $("#btn_print").prop("disabled",true);
            $("#btn_print_blnk").prop("disabled",true);
            $("#btn_save").prop("disabled",true);
            $("#MarkExcel").prop("disabled",true);
        </script><?
    }
}

if($_REQUEST['spcl_value']=='Paper')
{
	$ArrBlank=["SelSection","SelSubSection"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $CfEndOfSub=get_val("select CfEndOfSub from ExamSub where EsId='$SelPaper' limit 1","CfEndOfSub");
    if($CfEndOfSub=='Y' || $SelPaper=="")
    {
        ?><script>
            $(".abc").hide();
            $("#btn_print").prop("disabled",true);
			$("#btn_print_blnk").prop("disabled",true);
			$("#btn_save").prop("disabled",true);
			$("#MarkExcel").prop("disabled",true);
            <?if($CfEndOfSub=='Y' and $SelPaper!=""){?>
                $("#EndOfSeq").val("<?echo $SelPaper;?>");
                ajax_combo3("ClgStudAbsentExpelEntrySave.php","#StudAbsentExpell","#StudentMarksList","",".body_overlay","ShowStudList");
            <?}?>
        </script><?
        $ArrHide=["TdSection","TdSubSection"];
        foreach($ArrHide as $Element)
        {
            ?><script>$("#<?echo $Element;?>").hide();</script><?
        }
    }
    else
    {
        $ArrHide=["TdSubSection"];
        foreach($ArrHide as $Element)
        {
            ?><script>$("#<?echo $Element;?>").hide();</script><?
        }
        ?><script>
            $(".abc").hide();
            $("#btn_print").prop("disabled",true);
            $("#btn_print_blnk").prop("disabled",true);
            $("#btn_save").prop("disabled",true);
            $("#MarkExcel").prop("disabled",true);
            $("#TdSection").show();
        </script><?
        SelectSection("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("ClgStudAbsentExpelEntrySave.php","#StudAbsentExpell","#TdSubSection","",".body_overlay","Section")','1');
    }
}

if ($sel_subject!='' and $SelHead!='') 
{
	$SqlPaper="select EsName as EsPaperName, EsId as EsPaperId from ExamSub where EsParent='$SelHead' and EsPSubId='$sel_subject' and EntryStat='1'";
	$ResPaper=fexecute($SqlPaper);
	while($GetPaper=farray_fetch($ResPaper))
	{
		extract($GetPaper);
		$SqlSection="select EsName as EsSectionName, EsId as EsSectionId, EsMaxMarks as EsSectionMaxMarks, EsPassMarks as EsSectionPassMarks from ExamSub where EsParent='$EsPaperId' and EsPSubId='$sel_subject' and EntryStat='1'";
		$ResSection=fexecute($SqlSection);
		while($GetSection=farray_fetch($ResSection))
		{
			extract($GetSection);
			$ArrOfSectionId[]=$EsSectionId;
		}
		
	}
	if(!empty($ArrOfSectionId))
	{
		?>
		<script type="text/javascript">
			$("#btn_prcprint").prop("disabled",false);
		</script>
		<?
	}
	else{
		?>
		<script type="text/javascript">
			$("#btn_prcprint").prop("disabled",true);
		</script>
		<?
	}
}

if($_REQUEST['spcl_value']=='Section')
{
	$ArrBlank=["SelSubSection"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $CfEndOfSub=get_val("select CfEndOfSub from ExamSub where EsId='$SelSection' limit 1","CfEndOfSub");
    if($CfEndOfSub=='Y' || $SelSection=="")
    {
        ?><script>
            $(".abc").hide();
            $("#btn_print").prop("disabled",true);
			$("#btn_print_blnk").prop("disabled",true);
			$("#btn_save").prop("disabled",true);
			$("#MarkExcel").prop("disabled",true);
            <?if($CfEndOfSub=='Y' and $SelSection!=""){?>
                $("#EndOfSeq").val("<?echo $SelSection;?>");
                ajax_combo3("ClgStudAbsentExpelEntrySave.php","#StudAbsentExpell","#StudentMarksList","",".body_overlay","ShowStudList");
            <?}?>
        </script><?
        $ArrHide=["TdSubSection"];
        foreach($ArrHide as $Element)
        {
            ?><script>$("#<?echo $Element;?>").hide();</script><?
        }
    }
    else
    {
        ?><script>
            $(".abc").hide();
            $("#btn_print").prop("disabled",true);
            $("#btn_print_blnk").prop("disabled",true);
            $("#btn_save").prop("disabled",true);
            $("#MarkExcel").prop("disabled",true);
            $("#TdSubSection").show();
        </script><?
        SelectSubSection("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("ClgStudAbsentExpelEntrySave.php","#StudAbsentExpell","#StudentMarksList","",".body_overlay","ShowStudList")','1');
    }
}

if($_REQUEST['spcl_value']=='ShowStudList')
{
    $CfEndOfSub=get_val("select CfEndOfSub from ExamSub where EsId='$SelSubSection' limit 1","CfEndOfSub");
    if($CfEndOfSub=='Y' || $SelSubSection!="")
    {
        ?><script>
            $("#EndOfSeq").val("<?echo $SelSubSection;?>");
        </script><?
    }
    ?><script>
        $(".abc").hide();
        $("#btn_print").prop("disabled",true);
        $("#btn_print_blnk").prop("disabled",true);
        $("#btn_save").prop("disabled",true);
        $("#MarkExcel").prop("disabled",true);
    </script><?
    if($sel_subject!=""){
        ?><script>
            $(".abc").show();
            $("#btn_print").prop("disabled",false);
            $("#btn_print_blnk").prop("disabled",false);
            $("#btn_save").prop("disabled",false);
            $("#MarkExcel").prop("disabled",false);
        </script><?
    }
    require("ClgStudAbsentExpelEntryTbl.php");
}
if($_REQUEST['spcl_value']=='SaveStatus')
{
    $SqlChildEsIdInfo="select EsMaxMarks, EsPassMarks from ExamSub where EsId='$EndOfSeq' limit 1";
    $ResChildEsIdInfo=fexecute($SqlChildEsIdInfo);
    $GetChildEsIdInfo=farray_fetch($ResChildEsIdInfo);
    extract($GetChildEsIdInfo);

    $SnSrNo=GetSnSrNo($sel_session);
    $ExmSrNo=GetExmSrNo($ExmId);
    $ChildEsId=GetChildEsId($EndOfSeq);
    foreach($HidArrOfRgNo as $Index1 => $SingleRgNo)
    {
        $StudStatus=$_POST['StudStat_'.$SingleRgNo];
        $AfId=$HidArrOfAfId[$Index1];
        $EfId=$HidArrOfEfId[$Index1];

        if(!in_array($SingleRgNo,$EarlierArrOfStatusRgNo))
        {
            $SqlInsert="insert into stu_exam_attendance (`id`, `sn_no`, `exm_id`, `em_id`, `rg_no`, `es_id`, `child_es_id`, `status`, `remark`, `is_active`, `created_at`, `updated_at`, `user_id`) VALUES ('','$sel_session','$ExmId','$EmId','$SingleRgNo','$sel_subject','$ChildEsId','$StudStatus','','1','$TimeStamp','','$login_id')";
            $ResInsert=fexecute($SqlInsert);
        }
        elseif(in_array($SingleRgNo,$EarlierArrOfStatusRgNo) and $EarlierArrOfStatusValu[array_search($SingleRgNo,$EarlierArrOfStatusRgNo)]!=$StudStatus)
        {
            $AutoId=$EarlierArrOfStatusAuto[array_search($SingleRgNo,$EarlierArrOfStatusRgNo)];
            $SqlUpdate="update stu_exam_attendance set status='$StudStatus', updated_at='$TimeStamp', user_id='$login_id' where id='$AutoId' limit 1";
            $ResInsert=fexecute($SqlUpdate);
        }

        if($StudStatus==1){ $MarksObt=0; }
        elseif($StudStatus==2){ $MarksObt=-11.11; }
        elseif($StudStatus==3){ $MarksObt=-13; }
        $PassFailStat="0";
        $IpsAddress=$_SESSION['IpsAddress'];

        $ResInsCtStuMarkEntry=InsertMarks($sel_session, $SnSrNo, $ExmId, $ExmSrNo, $EmId, $sel_subject, $ChildEsId, $ChildSeq, $sel_college, $SingleRgNo, $AfId, $EfId, $MarksObt, $EsPassMarks, $EsMaxMarks, $Grace, $PassFailStat, $login_id, $TimeStamp, $ThfMarks, $IsReval, 'Y', 'N', $IpsAddress, $MacAddress);
        //$GroupMasters=GroupDetails($sel_session,$ExmId,$ExmSrNo,$EmId);
        $ArrayOfSubIntExtId=SubjectIntExtId($EmId,'E');
        MarksCalculation($sel_session,$SnSrNo,$ExmId,$ExmSrNo,$EmId,$sel_subject,$EndOfSeq,$ChildEsId,$SingleRgNo,$AfId,$EfId,$sel_college,$TimeStamp,'',$GroupMasters,'I',$ArrayOfSubIntExtId);
    }

    ?><script>
    var complex = <?php echo ($page_href); ?>;
    getresult('ClgStudAbsentExpelEntryTbl.php?page='+complex,'#StudAbsentExpell','#StudentMarksList','.body_overlay');
    </script><?
    if($ResInsert)
    {
        new_alert('fa fa-check', 'SUCCESS', 'Candidate Exam Status Saved Successfully...!', 'Green', 'close');
		exit();
    }
    else 
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Save Candidate Exam Status...!', 'Red', 'close');
		exit();
    }
}
?>
