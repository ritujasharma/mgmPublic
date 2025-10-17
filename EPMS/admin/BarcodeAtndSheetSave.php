<?php
require_once("../shared/shared_files.php");
extract($_POST);

if(isset($_SESSION['CgId'])){ $CgId=$_SESSION['CgId']; }
if(isset($_SESSION['CfFcId'])){ $CfFcId=$_SESSION['CfFcId']; }
if(isset($_SESSION['login_id'])){ $login_id=$_SESSION['login_id']; }

$ShowStudListFunc='ajax_combo3("BarcodeAtndSheetSave.php","#BarcodeAttend","#TdCollege","",".body_overlay","Course1")';
if($_SESSION['CgId']!="")
{
    $ShowStudListFunc='ajax_combo3("BarcodeAtndSheetSave.php","#BarcodeAttend","#TdBranch","",".body_overlay","Course2")';
}

if($_REQUEST['spcl_value']=='Session')
{
    ?><script>$(".abc").hide();$("#btn_print_atnd").prop("disabled",true);$("#btn_print_exm").prop("disabled",true);$("#btn_print_barkey").prop("disabled",true);</script><?
    $ArrBlank=["ExmId","sel_faculty","sel_course","sel_college","sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $ArrHide=["TdPart","TdHead","TdPaper","TdSection","TdSubSection"];
    foreach($ArrHide as $Element)
    {
        ?><script>$("#<?echo $Element;?>").hide();</script><?
    }
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("BarcodeAtndSheetSave.php","#BarcodeAttend","#TdFaculty","",".body_overlay","ExamName")');
    exit();
}

if($_REQUEST['spcl_value']=='ExamName')
{
    ?><script>$(".abc").hide();$("#btn_print_atnd").prop("disabled",true);$("#btn_print_exm").prop("disabled",true);$("#btn_print_barkey").prop("disabled",true);</script><?
    $ArrBlank=["sel_faculty","sel_course","sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $ArrHide=["TdPart","TdHead","TdPaper","TdSection","TdSubSection"];
    foreach($ArrHide as $Element)
    {
        ?><script>$("#<?echo $Element;?>").hide();</script><?
    }
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("BarcodeAtndSheetSave.php","#BarcodeAttend","#TdCourse","",".body_overlay","Faculty")');
}

if($_REQUEST['spcl_value']=='Faculty')
{
    ?><script>$(".abc").hide();$("#btn_print_atnd").prop("disabled",true);$("#btn_print_exm").prop("disabled",true);$("#btn_print_barkey").prop("disabled",true);</script><?
    $ArrBlank=["sel_course","sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $ArrHide=["TdPart","TdHead","TdPaper","TdSection","TdSubSection"];
    foreach($ArrHide as $Element)
    {
        ?><script>$("#<?echo $Element;?>").hide();</script><?
    }
    select_course("","1","0","","form-control input-sm",$disabled,$ShowStudListFunc);
}

if($_REQUEST['spcl_value']=='Course1')
{
    ?><script>$(".abc").hide();$("#btn_print_atnd").prop("disabled",true);$("#btn_print_exm").prop("disabled",true);$("#btn_print_barkey").prop("disabled",true);</script><?
    $ArrBlank=["sel_college","sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $ArrHide=["TdPart","TdHead","TdPaper","TdSection","TdSubSection"];
    foreach($ArrHide as $Element)
    {
        ?><script>$("#<?echo $Element;?>").hide();</script><?
    }
    
    if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
    {
        $condition=" where CfFcId='$sel_faculty' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course')";
    }
    elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
    {
        $condition=" where CfFcId like '%|$sel_faculty|%' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course')";
    }
    select_college("1","","","form-control input-sm chosen",$disabled," $condition ","",'ajax_combo3("BarcodeAtndSheetSave.php","#BarcodeAttend","#TdBranch","",".body_overlay","Course2")');
    ?>
		<script type="text/javascript">
			$(".chosen").chosen();
		</script>
	<?
}

if($_REQUEST['spcl_value']=='Course2')
{
    ?><script>$(".abc").hide();$("#btn_print_atnd").prop("disabled",true);$("#btn_print_exm").prop("disabled",true);$("#btn_print_barkey").prop("disabled",true);</script><?
    $ArrBlank=["sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $ArrHide=["TdPart","TdHead","TdPaper","TdSection","TdSubSection"];
    foreach($ArrHide as $Element)
    {
        ?><script>$("#<?echo $Element;?>").hide();</script><?
    }
    select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("BarcodeAtndSheetSave.php","#BarcodeAttend","#TdExam","",".body_overlay","Branch")');
}

if($_REQUEST['spcl_value']=='Branch')
{
    ?><script>$(".abc").hide();$("#btn_print_atnd").prop("disabled",true);$("#btn_print_exm").prop("disabled",true);$("#btn_print_barkey").prop("disabled",true);</script><?
    $ArrBlank=["EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $ArrHide=["TdPart","TdHead","TdPaper","TdSection","TdSubSection"];
    foreach($ArrHide as $Element)
    {
        ?><script>$("#<?echo $Element;?>").hide();</script><?
    }
    select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("BarcodeAtndSheetSave.php","#BarcodeAttend","#TdSubject","",".body_overlay","Exam")');
}

if($_REQUEST['spcl_value']=='Exam')
{
    ?><script>$(".abc").hide();$("#btn_print_atnd").prop("disabled",true);$("#btn_print_exm").prop("disabled",true);$("#btn_print_barkey").prop("disabled",true);</script><?
    $ArrBlank=["sel_subject","SelPart"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $ArrHide=["TdPart","TdHead","TdPaper","TdSection","TdSubSection"];
    foreach($ArrHide as $Element)
    {
        ?><script>$("#<?echo $Element;?>").hide();</script><?
    }
    select_subject("1","","","form-control input-sm",$disabled,"",'ajax_combo3("BarcodeAtndSheetSave.php","#BarcodeAttend","#TdPart","",".body_overlay","Subject")');
}

if($_REQUEST['spcl_value']=='Subject')
{
    $CfEndOfSub=get_val("select CfEndOfSub from ExamSub where EsId='$sel_subject' limit 1","CfEndOfSub");
    if($CfEndOfSub=='Y' || $sel_subject=="")
    {
        ?><script>
            $(".abc").hide();
            $("#btn_print_atnd").prop("disabled",true);
            $("#btn_print_exm").prop("disabled",true);
            $("#btn_print_barkey").prop("disabled",true);

            $("#TdPart").hide();
            <?if($CfEndOfSub=='Y' and $sel_subject!=""){?>
                $("#EndOfSeq").val("<?echo $sel_subject;?>");
                ajax_combo3("BarcodeAtndSheetSave.php","#BarcodeAttend","#StudentMarksList","",".body_overlay","ShowStudList");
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
        ?><script>$(".abc").hide();$("#btn_print_atnd").prop("disabled",true);$("#btn_print_exm").prop("disabled",true);$("#TdPart").show();$("#btn_print_barkey").prop("disabled",true);</script><?
        SelectPart("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("BarcodeAtndSheetSave.php","#BarcodeAttend","#TdHead","",".body_overlay","Part")');
    }
}

if($_REQUEST['spcl_value']=='Part')
{
    $CfEndOfSub=get_val("select CfEndOfSub from ExamSub where EsId='$SelPart' limit 1","CfEndOfSub");
    if($CfEndOfSub=='Y' || $SelPart=="")
    {
        ?><script>
            $(".abc").hide();
            $("#btn_print_atnd").prop("disabled",true);
            $("#btn_print_exm").prop("disabled",true);
            $("#btn_print_barkey").prop("disabled",true);
            <?if($CfEndOfSub=='Y' and $SelPart!=""){?>
                $("#EndOfSeq").val("<?echo $SelPart;?>");
                ajax_combo3("BarcodeAtndSheetSave.php","#BarcodeAttend","#StudentMarksList","",".body_overlay","ShowStudList");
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
        ?><script>$(".abc").hide();$("#btn_print_atnd").prop("disabled",true);$("#btn_print_exm").prop("disabled",true);$("#TdHead").show();$("#btn_print_barkey").prop("disabled",true);</script><?
        SelectHead("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("BarcodeAtndSheetSave.php","#BarcodeAttend","#TdPaper","",".body_overlay","Head")');
    }
}

if($_REQUEST['spcl_value']=='Head')
{
    $CfEndOfSub=get_val("select CfEndOfSub from ExamSub where EsId='$SelHead' limit 1","CfEndOfSub");
    if($CfEndOfSub=='Y' || $SelHead=="")
    {
        ?><script>
            $(".abc").hide();
            $("#btn_print_atnd").prop("disabled",true);
            $("#btn_print_exm").prop("disabled",true);
            $("#btn_print_barkey").prop("disabled",true);
            <?if($CfEndOfSub=='Y' and $SelHead!=""){?>
                $("#EndOfSeq").val("<?echo $SelHead;?>");
                ajax_combo3("BarcodeAtndSheetSave.php","#BarcodeAttend","#StudentMarksList","",".body_overlay","ShowStudList");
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
        ?><script>$(".abc").hide();$("#btn_print_atnd").prop("disabled",true);$("#btn_print_exm").prop("disabled",true);$("#TdPaper").show();$("#btn_print_barkey").prop("disabled",true);</script><?
        SelectPaper("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("BarcodeAtndSheetSave.php","#BarcodeAttend","#TdSection","",".body_overlay","Paper")');
    }
}

if($_REQUEST['spcl_value']=='Paper')
{
    $CfEndOfSub=get_val("select CfEndOfSub from ExamSub where EsId='$SelPaper' limit 1","CfEndOfSub");
    if($CfEndOfSub=='Y' || $SelPaper=="")
    {
        ?><script>
            $(".abc").hide();
            $("#btn_print_atnd").prop("disabled",true);
            $("#btn_print_exm").prop("disabled",true);
            $("#btn_print_barkey").prop("disabled",true);
            <?if($CfEndOfSub=='Y' and $SelPaper!=""){?>
                $("#EndOfSeq").val("<?echo $SelPaper;?>");
                ajax_combo3("BarcodeAtndSheetSave.php","#BarcodeAttend","#StudentMarksList","",".body_overlay","ShowStudList");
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
        ?><script>$(".abc").hide();$("#btn_print_atnd").prop("disabled",true);$("#btn_print_exm").prop("disabled",true);$("#TdSection").show();$("#btn_print_barkey").prop("disabled",true);</script><?
        SelectSection("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("BarcodeAtndSheetSave.php","#BarcodeAttend","#TdSubSection","",".body_overlay","Section")');
    }
}

if($_REQUEST['spcl_value']=='Section')
{
    $CfEndOfSub=get_val("select CfEndOfSub from ExamSub where EsId='$SelSection' limit 1","CfEndOfSub");
    if($CfEndOfSub=='Y' || $SelSection=="")
    {
        ?><script>
            $(".abc").hide();
            $("#btn_print_atnd").prop("disabled",true);
            $("#btn_print_exm").prop("disabled",true);
            $("#btn_print_barkey").prop("disabled",true);
            <?if($CfEndOfSub=='Y' and $SelSection!=""){?>
                $("#EndOfSeq").val("<?echo $SelSection;?>");
                ajax_combo3("BarcodeAtndSheetSave.php","#BarcodeAttend","#StudentMarksList","",".body_overlay","ShowStudList");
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
        ?><script>$(".abc").hide();$("#btn_print_atnd").prop("disabled",true);$("#btn_print_exm").prop("disabled",true);$("#TdSubSection").show();$("#btn_print_barkey").prop("disabled",true);</script><?
        SelectSubSection("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("BarcodeAtndSheetSave.php","#BarcodeAttend","#StudentMarksList","",".body_overlay","ShowStudList")');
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
    ?><script>$(".abc").hide();$("#btn_print_atnd").prop("disabled",true);$("#btn_print_exm").prop("disabled",true);$("#btn_print_barkey").prop("disabled",true);</script><?
    if($sel_subject!=""){
        ?><script>$(".abc").show();$("#btn_print_atnd").prop("disabled",false);$("#btn_print_exm").prop("disabled",false);$("#btn_print_barkey").prop("disabled",false);</script><?
    }
    require("BarcodeAtndSheetTbl.php");
}
?>