<?php
$ShowPagination=1;
require_once("../shared/shared_files.php");
extract($_POST);

if(isset($_SESSION['CgId'])){ $CgId=$_SESSION['CgId']; }
if(isset($_SESSION['CfFcId'])){ $CfFcId=$_SESSION['CfFcId']; }
if(isset($_SESSION['login_id'])){ $login_id=$_SESSION['login_id']; }

if($login_id=='')
{
    $login_id=$HidLoginId;
}

?><script>$("#rowcount").val('');</script><?
$ShowStudListFunc='ajax_combo3("ClgStudMarksSave.php","#StudMarks","#TdCollege","",".body_overlay","Course1")';
if($_SESSION['CgId']!="")
{
    $ShowStudListFunc='ajax_combo3("ClgStudMarksSave.php","#StudMarks","#TdBranch","",".body_overlay","Course2")';   
}

if ($TId!='' and $sel_faculty!='') 
{
    if ($EmId!='') 
    {
        $CondEexam=" and EmId='$EmId'";
    }
    else
    {
        $CondEexam="";
    }
    $CtAssignRole="select * from CtAssignRole where TeId='$TId' and Centre_type='PR' and AcptStat='Y' and SnNo='$sel_session' and ExmId='$ExmId' and FcId='$sel_faculty' and Batch='1' $CondEexam";
    $ResCtassign=fexecute($CtAssignRole);unset($ArrOfEsId);unset($ArrOfBrId);unset($ArrOfEmId);
    while($DataCtass=farray_fetch($ResCtassign))
    {
    	extract($DataCtass);
		$CondFcId="and CfFacId=$FcId";
		$cond=" and CfCoId=$CoId "; // 
		$ArrOfBrId[]=$BrId;
        $ArrOfEmId[]=$EmId;
		$CondEsThPr=" and EsThPr='EX' ";
		$CondHead=" and EsThPr IN ('PR','OR') ";
		$ArrOfEsId[]=$EsId;
	}
	$CondEsId=" and EsId in ( '" . implode($ArrOfEsId, "', '") . "' )";
	$CondCfBrId=" and CfBrId in ( '" . implode($ArrOfBrId, "', '") . "' )";
    $CondEmId=" and EmId in ( '" . implode($ArrOfEmId, "', '") . "' )";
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
    $ShowStudListFunc='ajax_combo3("ClgStudMarksSave.php","#StudMarks","#TdBranch","",".body_overlay","Course2")';
}
if($_REQUEST['spcl_value']=='Session')
{
    ?><script>
        $(".abc").hide();
        $("#btn_print").prop("disabled",true);
        $("#btn_print_blnk").prop("disabled",true);
        $('#blnk_list').prop("disabled",true);
        $("#btn_save").prop("disabled",true);
        $("#MarkExcel").prop("disabled",true);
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
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("ClgStudMarksSave.php","#StudMarks","#TdFaculty","",".body_overlay","ExamName")','','1');
    exit();
}

if($_REQUEST['spcl_value']=='ExamName')
{
    ?><script>
        $(".abc").hide();
        $("#btn_print").prop("disabled",true);
        $("#btn_print_blnk").prop("disabled",true);
        $('#blnk_list').prop("disabled",true);
        $("#btn_save").prop("disabled",true);
        $("#MarkExcel").prop("disabled",true);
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
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("ClgStudMarksSave.php","#StudMarks","#TdCourse","",".body_overlay","Faculty")','','','','1');
}

if($_REQUEST['spcl_value']=='Faculty')
{
    ?><script>
        $(".abc").hide();
        $("#btn_print").prop("disabled",true);
        $("#btn_print_blnk").prop("disabled",true);
        $('#blnk_list').prop("disabled",true);
        $("#btn_save").prop("disabled",true);
        $("#MarkExcel").prop("disabled",true);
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
    // select_course($cond,"1","0","","form-control input-sm",$disabled,$ShowStudListFunc,'','','','1');
    select_course($cond,"1","0","","form-control input-sm",$disabled,$ShowStudListFunc); // R77 30-07-2024
}

if($_REQUEST['spcl_value']=='Course1')
{
    ?><script>
        $(".abc").hide();
        $("#btn_print").prop("disabled",true);
        $("#btn_print_blnk").prop("disabled",true);
        $('#blnk_list').prop("disabled",true);
        $("#btn_save").prop("disabled",true);
        $("#MarkExcel").prop("disabled",true);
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
    // ShowClgCode defined in shared_files.php 
    select_college("1","","","form-control input-sm chosen",$disabled," $condition ","",'ajax_combo3("ClgStudMarksSave.php","#StudMarks","#TdBranch","",".body_overlay","Course2")','1','','',$ShowClgCode1);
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
        $('#blnk_list').prop("disabled",true);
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
    // BranchCondition defined in shared_files.php
    $CondCfBrId .= $BranchCondition;

    select_branch("1","0","","form-control input-sm",$disabled,$CondCfBrId,'ajax_combo3("ClgStudMarksSave.php","#StudMarks","#TdExam","",".body_overlay","Branch")','','1');
}

if($_REQUEST['spcl_value']=='Branch')
{
    ?><script>
        $(".abc").hide();
        $("#btn_print").prop("disabled",true);
        $("#btn_print_blnk").prop("disabled",true);
        $('#blnk_list').prop("disabled",true);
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
    select_exam("1","0","","form-control input-sm",$disabled,$CondEmId,'ajax_combo3("ClgStudMarksSave.php","#StudMarks","#TdSubject","",".body_overlay","Exam")','','','','1');
}

if($_REQUEST['spcl_value']=='Exam')
{
    ?><script>
        $(".abc").hide();
        $("#btn_print").prop("disabled",true);
        $("#btn_print_blnk").prop("disabled",true);
        $('#blnk_list').prop("disabled",true);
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
    
    select_subject("1","","","form-control input-sm",$disabled,$CondEsId,'ajax_combo3("ClgStudMarksSave.php","#StudMarks","#TdPart","",".body_overlay","Subject")');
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
            $('#blnk_list').prop("disabled",true);
			$("#btn_save").prop("disabled",true);
			$("#MarkExcel").prop("disabled",true);
            $("#btn_prcprint").prop("disabled",false);
            $("#TdPart").hide();
            <?if($CfEndOfSub=='Y' and $sel_subject!=""){?>
                $("#EndOfSeq").val("<?echo $sel_subject;?>");
                ajax_combo3("ClgStudMarksSave.php","#StudMarks","#StudentMarksList","",".body_overlay","ShowStudList");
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
            $('#blnk_list').prop("disabled",true);
            $("#btn_save").prop("disabled",true);
            $("#btn_prcprint").prop("disabled",false);
            $("#TdPart").show();
            $("#MarkExcel").show();
        </script><?
        SelectPart("1","","","form-control input-sm",$disabled,$CondEsThPr,'ajax_combo3("ClgStudMarksSave.php","#StudMarks","#TdHead","",".body_overlay","Part")','1');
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
            $('#blnk_list').prop("disabled",true);
			$("#btn_save").prop("disabled",true);
			$("#MarkExcel").prop("disabled",true);
            $("#btn_prcprint").prop("disabled",false);
            <?if($CfEndOfSub=='Y' and $SelPart!=""){?>
                $("#EndOfSeq").val("<?echo $SelPart;?>");
                ajax_combo3("ClgStudMarksSave.php","#StudMarks","#StudentMarksList","",".body_overlay","ShowStudList");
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
            $('#blnk_list').prop("disabled",true);
            $("#btn_save").prop("disabled",true);
            $("#MarkExcel").prop("disabled",true);
            $("#btn_prcprint").prop("disabled",false);
            $("#TdHead").show();
        </script><?
        SelectHead("1","","","form-control input-sm",$disabled,$CondHead,'ajax_combo3("ClgStudMarksSave.php","#StudMarks","#TdPaper","",".body_overlay","Head")','1');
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

    // if($_SESSION['CgId']!='' and CLG_EXTH_DISABLE=='True' and $PartEsThPr=='EX' and $HeadEsThPr=='TH' and PARAM_CONFIG_MODE!='MUHS')
    if($_SESSION['UsrRoleId'] != 'R77' and $_SESSION['CgId']!='' and CLG_EXTH_DISABLE=='True' and $PartEsThPr=='EX' and $HeadEsThPr=='TH' and PARAM_CONFIG_MODE!='MUHS') // added first condition for R77 01-08-2024
    {
        $Flag="0";
    }
    
    if($Flag=="1")
    {
        $CfEndOfSub=get_val("select CfEndOfSub from ExamSub where EsId='$SelHead' limit 1","CfEndOfSub");
    
        if($CfEndOfSub=='Y' || $SelHead=="")
        {
            ?><script>
                $(".abc").hide();
                $("#btn_print").prop("disabled",true);
				$("#btn_print_blnk").prop("disabled",true);
                $('#blnk_list').prop("disabled",true);
                $("#btn_save").prop("disabled",true);
                $("#MarkExcel").prop("disabled",true);
                <?if($CfEndOfSub=='Y' and $SelHead!=""){?>
                    $("#EndOfSeq").val("<?echo $SelHead;?>");
                    ajax_combo3("ClgStudMarksSave.php","#StudMarks","#StudentMarksList","",".body_overlay","ShowStudList");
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
                $('#blnk_list').prop("disabled",true);
                $("#btn_save").prop("disabled",true);
                $("#MarkExcel").prop("disabled",true);
                $("#TdPaper").show();
            </script><?
            SelectPaper("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("ClgStudMarksSave.php","#StudMarks","#TdSection","",".body_overlay","Paper")','1');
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
            $('#blnk_list').prop("disabled",true);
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
            $('#blnk_list').prop("disabled",true);
			$("#btn_save").prop("disabled",true);
			$("#MarkExcel").prop("disabled",true);
            <?if($CfEndOfSub=='Y' and $SelPaper!=""){?>
                $("#EndOfSeq").val("<?echo $SelPaper;?>");
                ajax_combo3("ClgStudMarksSave.php","#StudMarks","#StudentMarksList","",".body_overlay","ShowStudList");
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
            $('#blnk_list').prop("disabled",true);
            $("#btn_save").prop("disabled",true);
            $("#MarkExcel").prop("disabled",true);
            $("#TdSection").show();
        </script><?
        SelectSection("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("ClgStudMarksSave.php","#StudMarks","#TdSubSection","",".body_overlay","Section")','1');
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
			$("#btn_prcprint").prop("disabled",false);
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
            $('#blnk_list').prop("disabled",true);
			$("#btn_save").prop("disabled",true);
			$("#MarkExcel").prop("disabled",true);
            <?if($CfEndOfSub=='Y' and $SelSection!=""){?>
                $("#EndOfSeq").val("<?echo $SelSection;?>");
                ajax_combo3("ClgStudMarksSave.php","#StudMarks","#StudentMarksList","",".body_overlay","ShowStudList");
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
            $('#blnk_list').prop("disabled",true);
            $("#btn_save").prop("disabled",true);
            $("#MarkExcel").prop("disabled",true);
            $("#TdSubSection").show();
        </script><?
        SelectSubSection("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("ClgStudMarksSave.php","#StudMarks","#StudentMarksList","",".body_overlay","ShowStudList")','1');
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
        $('#blnk_list').prop("disabled",true);
        //$("#btn_save").prop("disabled",true);
        $("#MarkExcel").prop("disabled",true);
    </script><?
    if($sel_subject!=""){
        ?><script>
            $(".abc").show();
            $("#btn_print").prop("disabled",false);
            $("#btn_print_blnk").prop("disabled",false);
            $('#blnk_list').prop("disabled",false);
            //$("#btn_save").prop("disabled",false);
            $("#MarkExcel").prop("disabled",false);
        </script><?
    }

    require("ClgStudMarksTbl.php");
}

if($_REQUEST['spcl_value']=='SaveMarks')
{
    $IpsAddress=$_SESSION['IpsAddress'];
    $MacAddress=$_SESSION['MacAddress'];

    if($RevalMode=='Reval' and $_SESSION['CgId']=='')
    {
        $UsrRoleId=$_SESSION['UsrRoleId'];
        $UsrRoleAutoId=get_val("select id from RoleMaster where role_id='$UsrRoleId' and role_type='LOGIN' limit 1","id");
        $SqlWrkFlwId="select WrkFlwPId, WrkFlwOrder, WrkFlwRole, WrkFlwStatus from CtWrkFlwProcess where WrkFlwId='6'";
        $ResWrkFlwId=fexecute($SqlWrkFlwId);
        while($GetWrkFlwId=farray_fetch($ResWrkFlwId))
        {
            extract($GetWrkFlwId);
            $ArrOfWrkFlwPId[]=$WrkFlwPId;
            $ArrOfWrkFlwOrder[]=$WrkFlwOrder;
            $ArrOfWrkFlwStatus[]=$WrkFlwStatus;
            $ArrOfWrkFlwRole[]=$WrkFlwRole;
        }

        if(in_array($UsrRoleAutoId,$ArrOfWrkFlwRole))
        {
            $IndexOfRoleId=array_search($UsrRoleAutoId,$ArrOfWrkFlwRole);
            $GetOrderOfThisRole=$ArrOfWrkFlwOrder[$IndexOfRoleId];
            $GetWrkFlwStatOfThisRole=$ArrOfWrkFlwStatus[$IndexOfRoleId];
            $GetWrkFlwPId=$ArrOfWrkFlwPId[$IndexOfRoleId];

            if($GetWrkFlwStatOfThisRole=='F')
            {
                $LookForNextOrder=$GetOrderOfThisRole+1;
                $ApprovalFlag=$ArrOfWrkFlwPId[array_search($LookForNextOrder,$ArrOfWrkFlwOrder)];
            }
            elseif($GetWrkFlwStatOfThisRole=='E')
            {
                $ApprovalFlag=$GetWrkFlwStatOfThisRole;
            }
        }

        //query to get revaluation threshold
        $SqlExams="select RevalThreshold from Exams where EmId='$EmId' and EntryStat='1' limit 1";
        $ResExams=fexecute($SqlExams);
        $GetExams=farray_fetch($ResExams);
        $RevalThreshold=$GetExams['RevalThreshold'];
    }

    if($RevalMode=='Reval')
    {
        $IsReval='1';
    }
    
    $ValidArray=['sel_session','ExmId','sel_faculty','sel_course','sel_branch','EmId','sel_subject'];
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-check', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
		    exit();
        }
    }
	
	$CheckPartType=get_val("select EsThPr from ExamSub where EsId='$SelPart' limit 1","EsThPr");
	if($CheckPartType=='IN')
    {
		if(SESSION_CALENDAR=="True" and $RevalMode!='Reval')
		{
			$SnDtType=DataEntryStat($ExmId, $EmId, "6", $CurrentDate, $ExtraParam, "1", "Internal Marks Entry Date Is Closed...!");
			if($SnDtType=="")
			{
				new_alert('fa fa-warning', 'WARNING', 'Internal Marks Entry Date Is Closed...!', 'Red', 'close');
				exit();
			}
		}
	}
	elseif($CheckPartType!='IN' and $CheckPartType!="")
    {
		if(SESSION_CALENDAR=="True" and $RevalMode!='Reval')
		{
			$SnDtType=DataEntryStat($ExmId, $EmId, "7", $CurrentDate, $ExtraParam, "1", "External Marks Entry Date Is Closed...!");
			if($SnDtType=="")
			{
				new_alert('fa fa-warning', 'WARNING', 'External Marks Entry Date Is Closed...!', 'Red', 'close');
				exit();
			}
		}
	}
	
	if(empty($HidAfId))
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Save Mark Details...!', 'Red', 'close');
		exit();
    }
    $ChildEsId=GetChildEsId($EndOfSeq);

    $SqlExamSub="select EsPassMarks, EsMaxMarks, EsConfig from ExamSub where EsId='$EndOfSeq' limit 1";
    $ResExamSub=fexecute($SqlExamSub);
    $GetExamSub=farray_fetch($ResExamSub);
    extract($GetExamSub);
    $DecodedEsConfig=json_decode($EsConfig);
    $DontMarkFailIfAbsent=$DecodedEsConfig[0]->DontMarkFailIfAbsent;

  
    foreach($HidAfId as $ThresholdIndex => $AfId)
    {
        $ThresholdRgNo=$HidRgNo[$ThresholdIndex];
        $Marks=$_POST['M_'.$AfId];
        
		if($Marks!='' and $RevalMode!='Reval')
		{
			if((!is_numeric($Marks) and $Marks!="AB" and $Marks!="NA" and $Marks!="UF") or $Marks<0)
			{
				new_alert('fa fa-check', 'WARNING', 'Invalid Marks Format...!', 'Red', 'close','','','','M_'.$AfId.'','M_'.$AfId.'');
				exit();
			}
			elseif($Marks>$EsMaxMarks and $Marks!="AB" and $Marks!="NA" and $Marks!="UF")
			{
				new_alert('fa fa-check', 'WARNING', 'Marks Should Not Be Greater Than '. $EsMaxMarks .'...!', 'Red', 'close','','','','M_'.$AfId.'','M_'.$AfId.'');
				exit();
			}
        }
        elseif($Marks!='' and $RevalMode=='Reval')
        {
            $SqlOldMarks="select ObtMarks as MarksBeforeReval from CtStuMarksMasterPreReval where ExmId='$ExmId' and EmId='$EmId' and EsId='$sel_subject' and ChildEsId='$ChildEsId' and RgNo='$ThresholdRgNo' order by MarksId desc";
            $ResOldMarks=fexecute($SqlOldMarks);
            $GetOldMarks=farray_fetch($ResOldMarks);
            $MarksBeforeReval=$GetOldMarks['MarksBeforeReval'];
            $ThresholdInMarksAllowed=($RevalThreshold*$EsMaxMarks)/100;
            $CurrentMarksChange=abs($MarksBeforeReval-$Marks);

            if(!is_numeric($Marks) or $Marks<0)
			{
				new_alert('fa fa-check', 'WARNING', 'Invalid Marks Format...!', 'Red', 'close','','','','M_'.$AfId.'','M_'.$AfId.'');
				exit();
			}
			elseif($Marks>$EsMaxMarks)
			{
				new_alert('fa fa-check', 'WARNING', 'Marks Should Not Be Greater Than '. $EsMaxMarks .'...!', 'Red', 'close','','','','M_'.$AfId.'','M_'.$AfId.'');
				exit();
            }
            elseif($CurrentMarksChange>$ThresholdInMarksAllowed and $RevalThreshold!='0' and $RevalThreshold!='')
            {
                new_alert('fa fa-check', 'WARNING', 'Revaluation Marks Change Should Be Less Than Threshold '.$RevalThreshold.'% ...!', 'Red', 'close','','','','M_'.$AfId.'','M_'.$AfId.'');
				exit();
            }
        }
    }

    $SnSrNo=GetSnSrNo($sel_session);
    $ExmSrNo=GetExmSrNo($ExmId);
    if($_SESSION['CgId']==""){
        $CgId=$sel_college;
    }

    $CondId1=$CondId2='4'; // Condition Id For IA of Student...
    $WrkFlwId1='7'; //Workflow Id for result processing
    $WrkFlwId2=GetWrkFlwId($ExmSrNo,$EmId,$CondId2); // To Get Workflow Id Where Approve Tution Fees Condition Is Assigned...
    $GetWrkFlwStatus1=CheckWrkFlwStat($ExmId,$EmId,$WrkFlwId1);
    $GetWrkFlwStatus2=CheckWrkFlwStat($ExmId,$EmId,$WrkFlwId2);
    $GroupMasters=GroupDetails($SnNo,$ExmId,$ExmSrNo,$EmId);
    $ArrayOfSubIntExtId=SubjectIntExtId($EmId,'E');
    foreach($HidAfId as $HKey => $AfId)
    {
        $RgNo=$HidRgNo[$HKey];

        if(in_array($RgNo,$HidRevalRgNo))
        {
            $MarksIdToApprov=$HidRevalMkId[array_search($RgNo,$HidRevalRgNo)];
            $EntryFgToApprov=$HidEntryFlag[array_search($RgNo,$HidRevalRgNo)];
        }
        
        $EfId=$HidEfId[$HKey];
        $Marks=$_POST['M_'.$AfId];
        $OldMarks=$_POST['OM_'.$AfId];

        if(($Marks!=$OldMarks and $Marks!='') or (in_array($RgNo,$HidPrevRgNo)) or (in_array($RgNo,$ApprovRevalMarks) and $Marks!='' and $EntryFgToApprov!='E' and $EntryFgToApprov==$GetWrkFlwPId))
        {
            if($DontMarkFailIfAbsent==1 and $Marks=='AB'){ $Marks="0"; }
			if($Marks=="AB")
			{
				$Marks="-11.11";
            }

            if($Marks=="NA")
			{
				$Marks="-12";
            }

            if($Marks=="UF")
			{
				$Marks="-13";
            }
            
            $PassFailStat="0";

            if(PARAM_CONFIG_MODE=='MUHS' and $EsPassMarks>0)
            {
                $Marks=round($Marks);
            }
            
            if($Marks>=$EsPassMarks)
            {
                $PassFailStat="1";
            }

            if($RevalMode=='Reval' and sizeof($ApprovRevalMarks)=='0' and $GetOrderOfThisRole=='1')
            {
                //Function To Insert Student Marks...
                $ResInsCtStuMarkEntry=InsertMarksReval($sel_session, $SnSrNo, $ExmId, $ExmSrNo, $EmId, $sel_subject, $ChildEsId, $ChildSeq, $CgId, $RgNo, $AfId, $EfId, $Marks, $EsPassMarks, $EsMaxMarks, $Grace, $PassFailStat, $login_id, $CurrentTime, $ThfMarks, $IsReval, 'Y', 'N', $IpsAddress, $MacAddress, $ApprovalFlag);
            }
            elseif($RevalMode=='Reval' and sizeof($ApprovRevalMarks>0) and in_array($RgNo,$ApprovRevalMarks))
            {
                $SqlApprovMarks="update CtStuMarksMasterPostReval set EntryFlag='$ApprovalFlag' where MarksId='$MarksIdToApprov' limit 1";
                $ResApprovMarks=fexecute($SqlApprovMarks);
            }

            if($RevalMode!='Reval' or ($ApprovalFlag=='E' and in_array($RgNo,$ApprovRevalMarks)))
            {
                //code to delete hallticket record if internal marks are changed after generation of hallticket and internal assessment is an criteria for hallticket generation
                if($CheckPartType=='IN' and $OldMarks!='')
                {
                    //4 is condition id of internal assessment
                    $WrkFlwId=CheckCondWrkFLwId($ExmSrNo,$EmId,'4','1');
                    if($WrkFlwId=='5' or $WrkFlwId=='3')
                    {
                        //function to delete hallticket if internal assessemnt marks changed.
                        RemoveWrkFlwRecord($WrkFlwId,$ExmId,$EmId,$RgNo,'|IA');
                    }
                }

                //Function To Insert Student Marks...
                $ResInsCtStuMarkEntry=InsertMarks($sel_session, $SnSrNo, $ExmId, $ExmSrNo, $EmId, $sel_subject, $ChildEsId, $ChildSeq, $CgId, $RgNo, $AfId, $EfId, $Marks, $EsPassMarks, $EsMaxMarks, $Grace, $PassFailStat, $login_id, $CurrentTime, $ThfMarks, $IsReval, 'Y', 'N', $IpsAddress, $MacAddress);
                
                MarksCalculation($sel_session,$SnSrNo,$ExmId,$ExmSrNo,$EmId,$sel_subject,$EndOfSeq,$ChildEsId,$RgNo,$AfId,$EfId,$CgId,$CurrentTime,'',$GroupMasters,'I',$ArrayOfSubIntExtId);
                 //code to update Nursing Marks (new scenario 28-10-24)
                if($sel_faculty == 11){
                    $testingQuery = "SELECT Id FROM `CtGroupMaster` WHERE `EmId` = '$EmId' AND EsId='$sel_subject'";
                    $ResTesting=fexecute($testingQuery);
                    while($Datatesting=farray_fetch($ResTesting))
                    {
                        $testing[] = $Datatesting['Id'];
                    }
                    if(!empty($testing)){
                        $CustomSubjectTotal = "SELECT ObtMarks FROM `CtStuMarksMaster` WHERE  ChildEsId='G' AND ChildSeq IN  ( '" . implode($testing, "', '") . "' ) AND `RgNo`=$RgNo";
                        $ResSubjectTotal = fexecute($CustomSubjectTotal);
                        unset($getgroupedArray);
                        while($marksArray=farray_fetch($ResSubjectTotal))
                        {
                            $getgroupedArray[] = $marksArray['ObtMarks'];
                        }
                        $customTotMark = (array_sum($getgroupedArray));
                        $SqlUpdateMarks="update CtStuMarksMaster set ObtMarks='$customTotMark', PObtMarks='$customTotMark'  where ChildEsId='|$sel_subject|' and RgNo='$RgNo' limit 1";
                        $ResUpdtTotlMarks=fexecute($SqlUpdateMarks);
                    }
                }
            }
        }
    }
    ?><script>
        var complex = <?php echo ($page_href); ?>;
        getresult('ClgStudMarksTbl.php?page='+complex,'#StudMarks','#StudentMarksList','.body_overlay');
    </script><?

    if($ResInsCtStuMarkEntry)
    {
        new_alert('fa fa-check', 'SUCCESS', 'Mark Details Saved Successfully...!', 'Green', 'close');
		exit();
    }
    elseif($ResApprovMarks and $RevalMode=='Reval')
    {
        new_alert('fa fa-check', 'SUCCESS', 'Revaluation Marks Approval Done Successfully...!', 'Green', 'close');
		exit();
    }
    else {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Save Mark Details...!', 'Red', 'close');
		exit();
    }
}
?>
<script>
$(document).ajaxComplete(function(){
	$(".body_overlay").css("display", "none");
});
</script>