<?
session_start();
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
$ShowPagination=1;
require_once("../shared/shared_files.php");
extract($_POST);
if($login_id=='')
{
    $login_id=$HidLoginId;
}

?><script>$("#rowcount").val('');</script><?
$ShowStudListFunc='ajax_combo3("StudMarksEntryLogSave.php","#StudMarksEntryLog","#TdCollege","",".body_overlay","Course1")';
if($_SESSION['CgId']!="")
{
    $ShowStudListFunc='ajax_combo3("StudMarksEntryLogSave.php","#StudMarksEntryLog","#TdBranch","",".body_overlay","Course2")';   
}

if ($TId!='' and $sel_faculty!='') 
{
    $CtAssignRole="select * from CtAssignRole where TeId='$TId' and Centre_type='PR' and AcptStat='Y' and SnNo='$sel_session' and ExmId='$ExmId' and FcId='$sel_faculty' and Batch='1' limit 1";
    $ResCtassign=fexecute($CtAssignRole);
    $DataCtass=farray_fetch($ResCtassign);
    extract($DataCtass);
    $CondFcId="and CfFacId=$FcId";
    $cond=" and CfCoId=$CoId "; // 
    $CondCfBrId=" and CfBrId=$BrId";
    $CondEmId=" and EmId=$EmId";
    $CondEsId=" and EsId=$EsId";
    $CondEsThPr=" and EsThPr='EX' ";
    $CondHead=" and EsThPr='PR' ";
}
else
{
	$CondFcId="";
    $cond="";
    $CondCfBrId="";
    $CondEmId="";
    $CondEsId="";
    $CondEsThPr="";
    $CondHead="";
}
?>
    <script type="text/javascript">
        $("#CentId").val("<? echo $CntId; ?>");
    </script>
<?
if ($CntId!="") 
{
    $ShowStudListFunc='ajax_combo3("StudMarksEntryLogSave.php","#StudMarksEntryLog","#TdBranch","",".body_overlay","Course2")';
}
if($_REQUEST['spcl_value']=='Session')
{
    ?><script>
        $(".abc").hide();
        $("#btn_print").prop("disabled",true);
        $("#btn_print_blnk").prop("disabled",true);
        $("#btn_save").prop("disabled",true);
        $("#btn_prcprint").prop("disabled",true);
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
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("StudMarksEntryLogSave.php","#StudMarksEntryLog","#TdFaculty","",".body_overlay","ExamName")','','1');
    exit();
}

if($_REQUEST['spcl_value']=='ExamName')
{
    ?><script>
        $(".abc").hide();
        $("#btn_print").prop("disabled",true);
        $("#btn_print_blnk").prop("disabled",true);
        $("#btn_save").prop("disabled",true);
        $("#btn_prcprint").prop("disabled",true);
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
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("StudMarksEntryLogSave.php","#StudMarksEntryLog","#TdCourse","",".body_overlay","Faculty")','','','','1');
}

if($_REQUEST['spcl_value']=='Faculty')
{
    ?><script>
        $(".abc").hide();
        $("#btn_print").prop("disabled",true);
        $("#btn_print_blnk").prop("disabled",true);
        $("#btn_save").prop("disabled",true);
        $("#btn_prcprint").prop("disabled",true);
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
        $("#btn_print").prop("disabled",true);
        $("#btn_print_blnk").prop("disabled",true);
        $("#btn_save").prop("disabled",true);
        $("#btn_prcprint").prop("disabled",true);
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
    if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
    {
        $condition=" where CfFcId='$sel_faculty' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course' and SnNo='$GetRecentSnNo')";
    }
    elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
    {
        $condition=" where CfFcId like '%|$sel_faculty|%' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course' and SnNo='$GetRecentSnNo')";
    }
    select_college("1","","","form-control input-sm chosen",$disabled," $condition ","",'ajax_combo3("StudMarksEntryLogSave.php","#StudMarksEntryLog","#TdBranch","",".body_overlay","Course2")','1');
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
    select_branch("1","0","","form-control input-sm",$disabled,$CondCfBrId,'ajax_combo3("StudMarksEntryLogSave.php","#StudMarksEntryLog","#TdExam","",".body_overlay","Branch")','','1');
}

if($_REQUEST['spcl_value']=='Branch')
{
    ?><script>
        $(".abc").hide();
        $("#btn_print").prop("disabled",true);
        $("#btn_print_blnk").prop("disabled",true);
        $("#btn_save").prop("disabled",true);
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
    select_exam("1","0","","form-control input-sm",$disabled,$CondEmId,'ajax_combo3("StudMarksEntryLogSave.php","#StudMarksEntryLog","#TdSubject","",".body_overlay","Exam")','','','','1');
}

if($_REQUEST['spcl_value']=='Exam')
{
    ?><script>
        $(".abc").hide();
        $("#btn_print").prop("disabled",true);
        $("#btn_print_blnk").prop("disabled",true);
        $("#btn_save").prop("disabled",true);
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
    select_subject("1","","","form-control input-sm",$disabled,$CondEsId,'ajax_combo3("StudMarksEntryLogSave.php","#StudMarksEntryLog","#TdPart","",".body_overlay","Subject")');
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
            $("#btn_prcprint").prop("disabled",true);
            $("#TdPart").hide();
            <?if($CfEndOfSub=='Y' and $sel_subject!=""){?>
                $("#EndOfSeq").val("<?echo $sel_subject;?>");
                ajax_combo3("StudMarksEntryLogSave.php","#StudMarksEntryLog","#StudentMarksList","",".body_overlay","ShowStudList");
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
        </script><?
        SelectPart("1","","","form-control input-sm",$disabled,$CondEsThPr,'ajax_combo3("StudMarksEntryLogSave.php","#StudMarksEntryLog","#TdHead","",".body_overlay","Part")','1');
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
            $("#btn_prcprint").prop("disabled",true);
            <?if($CfEndOfSub=='Y' and $SelPart!=""){?>
                $("#EndOfSeq").val("<?echo $SelPart;?>");
                ajax_combo3("StudMarksEntryLogSave.php","#StudMarksEntryLog","#StudentMarksList","",".body_overlay","ShowStudList");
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
            $("#btn_prcprint").prop("disabled",true);
            $("#TdHead").show();
        </script><?
        SelectHead("1","","","form-control input-sm",$disabled,$CondHead,'ajax_combo3("StudMarksEntryLogSave.php","#StudMarksEntryLog","#TdPaper","",".body_overlay","Head")','1');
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
                <?if($CfEndOfSub=='Y' and $SelHead!=""){?>
                    $("#EndOfSeq").val("<?echo $SelHead;?>");
                    ajax_combo3("StudMarksEntryLogSave.php","#StudMarksEntryLog","#StudentMarksList","",".body_overlay","ShowStudList");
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
                $("#TdPaper").show();
            </script><?
            SelectPaper("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("StudMarksEntryLogSave.php","#StudMarksEntryLog","#TdSection","",".body_overlay","Paper")','1');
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
            <?if($CfEndOfSub=='Y' and $SelPaper!=""){?>
                $("#EndOfSeq").val("<?echo $SelPaper;?>");
                ajax_combo3("StudMarksEntryLogSave.php","#StudMarksEntryLog","#StudentMarksList","",".body_overlay","ShowStudList");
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
            $("#TdSection").show();
        </script><?
        SelectSection("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("StudMarksEntryLogSave.php","#StudMarksEntryLog","#TdSubSection","",".body_overlay","Section")','1');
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
            <?if($CfEndOfSub=='Y' and $SelSection!=""){?>
                $("#EndOfSeq").val("<?echo $SelSection;?>");
                ajax_combo3("StudMarksEntryLogSave.php","#StudMarksEntryLog","#StudentMarksList","",".body_overlay","ShowStudList");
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
            $("#TdSubSection").show();
        </script><?
        SelectSubSection("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("StudMarksEntryLogSave.php","#StudMarksEntryLog","#StudentMarksList","",".body_overlay","ShowStudList")','1');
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
    </script><?
    if($sel_subject!=""){
        ?><script>
            $(".abc").show();
            $("#btn_print").prop("disabled",false);
            $("#btn_print_blnk").prop("disabled",false);
            $("#btn_save").prop("disabled",false);
        </script><?
    }

    require("StudMarksEntryLogTbl.php");
}
?>
<script>
$(document).ajaxComplete(function(){
	$(".body_overlay").css("display", "none");
});
</script>