<?php
require_once("../shared/shared_files.php");
extract($_POST);

if(isset($_SESSION['CgId'])){ $CgId=$_SESSION['CgId']; }
if(isset($_SESSION['CfFcId'])){ $CfFcId=$_SESSION['CfFcId']; }
if(isset($_SESSION['login_id'])){ $login_id=$_SESSION['login_id']; }

$ShowStudListFunc='ajax_combo3("BundleMasterSave.php","#BundleMaster","#TdCollege","",".body_overlay","Course1")';

$ArrOfHtml=['BundleNo','BundleSize'];
foreach($ArrOfHtml as $SingleHtml)
{
    ?><script>$("#<? echo $SingleHtml; ?>").attr("disabled",true);</script><?
}

if($_REQUEST['spcl_value']=='Session')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);$("#btn_print_blnk").prop("disabled",true);$("#btn_save").prop("disabled",true);</script><?
    $ArrBlank=["ExmId","sel_faculty","sel_course","sel_center","sel_branch","EmId","sel_subject","SelPart","SelHead","SelPaper","SelSection","SelSubSection"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $ArrHide=["TdPart","TdHead","TdPaper","TdSection","TdSubSection"];
    foreach($ArrHide as $Element)
    {
        ?><script>$("#<?echo $Element;?>").hide();</script><?
    }
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("BundleMasterSave.php","#BundleMaster","#TdFaculty","",".body_overlay","ExamName")','','1');
    exit();
}

if($_REQUEST['spcl_value']=='ExamName')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);$("#btn_print_blnk").prop("disabled",true);$("#btn_save").prop("disabled",true);</script><?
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
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("BundleMasterSave.php","#BundleMaster","#TdCourse","",".body_overlay","Faculty")','','','','1');
}

if($_REQUEST['spcl_value']=='Faculty')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);$("#btn_print_blnk").prop("disabled",true);$("#btn_save").prop("disabled",true);</script><?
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
    select_course("","1","0","","form-control input-sm",$disabled,$ShowStudListFunc,'','','','1');
}

if($_REQUEST['spcl_value']=='Course1')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);$("#btn_print_blnk").prop("disabled",true);$("#btn_save").prop("disabled",true);</script><?
    $ArrBlank=["sel_center","sel_branch","EmId","sel_subject","SelPart","SelHead","SelPaper","SelSection","SelSubSection"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $ArrHide=["TdPart","TdHead","TdPaper","TdSection","TdSubSection"];
    foreach($ArrHide as $Element)
    {
        ?><script>$("#<?echo $Element;?>").hide();</script><?
    }
	
    select_center("1","","","form-control input-sm chosen",$disabled,$condition,'ajax_combo3("BundleMasterSave.php","#BundleMaster","#TdBranch","",".body_overlay","Course2")','1',$multicheckbox,'1');
    ?>
		<script type="text/javascript">
			$(".chosen").chosen();
		</script>
	<?
}

if($_REQUEST['spcl_value']=='Course2')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);$("#btn_print_blnk").prop("disabled",true);$("#btn_save").prop("disabled",true);</script><?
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
    select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("BundleMasterSave.php","#BundleMaster","#TdExam","",".body_overlay","Branch")','','1');
}

if($_REQUEST['spcl_value']=='Branch')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);$("#btn_print_blnk").prop("disabled",true);$("#btn_save").prop("disabled",true);</script><?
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
    select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("BundleMasterSave.php","#BundleMaster","#TdSubject","",".body_overlay","Exam")','','','','1');
}

if($_REQUEST['spcl_value']=='Exam')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);$("#btn_print_blnk").prop("disabled",true);$("#btn_save").prop("disabled",true);</script><?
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
    select_subject("1","","","form-control input-sm",$disabled,"",'ajax_combo3("BundleMasterSave.php","#BundleMaster","#TdPart","",".body_overlay","Subject")');
}

if($_REQUEST['spcl_value']=='Subject')
{
	$ArrBlank=["SelPart","SelHead","SelPaper","SelSection","SelSubSection"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $CfIsAns=get_val("select CfIsAns from ExamSub where EsId='$sel_subject' limit 1","CfIsAns");
    if($CfIsAns=='1' || $sel_subject=="")
    {
        ?><script>
            $(".abc").hide();
            $("#btn_print").prop("disabled",true);
			$("#btn_print_blnk").prop("disabled",true);
			$("#btn_save").prop("disabled",true);
            $("#TdPart").hide();
            <?if($CfIsAns=='1' and $sel_subject!=""){?>
                $("#CfIsAns").val("<?echo $sel_subject;?>");
                ajax_combo3("BundleMasterSave.php","#BundleMaster","#StudentMarksList","",".body_overlay","ShowStudList");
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
        ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);$("#btn_print_blnk").prop("disabled",true);$("#btn_save").prop("disabled",true);$("#TdPart").show();</script><?
        SelectPart("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("BundleMasterSave.php","#BundleMaster","#TdHead","",".body_overlay","Part")','1');
    }
}

if($_REQUEST['spcl_value']=='Part')
{
	$ArrBlank=["SelHead","SelPaper","SelSection","SelSubSection"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $CfIsAns=get_val("select CfIsAns from ExamSub where EsId='$SelPart' limit 1","CfIsAns");
    if($CfIsAns=='1' || $SelPart=="")
    {
        ?><script>
            $(".abc").hide();
            $("#btn_print").prop("disabled",true);
			$("#btn_print_blnk").prop("disabled",true);
			$("#btn_save").prop("disabled",true);
            <?if($CfIsAns=='1' and $SelPart!=""){?>
                $("#CfIsAns").val("<?echo $SelPart;?>");
                ajax_combo3("BundleMasterSave.php","#BundleMaster","#StudentMarksList","",".body_overlay","ShowStudList");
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
        ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);$("#btn_print_blnk").prop("disabled",true);$("#btn_save").prop("disabled",true);$("#TdHead").show();</script><?
        SelectHead("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("BundleMasterSave.php","#BundleMaster","#TdPaper","",".body_overlay","Head")','1');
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
    if($_SESSION['CgId']!='' and CLG_EXTH_DISABLE=='True' and $PartEsThPr=='EX' and $HeadEsThPr=='TH')
    {
        $Flag="0";
    }

    if($Flag=="1")
    {
        $CfIsAns=get_val("select CfIsAns from ExamSub where EsId='$SelHead' limit 1","CfIsAns");
    
        if($CfIsAns=='1' || $SelHead=="")
        {
            ?><script>
                $(".abc").hide();
                $("#btn_print").prop("disabled",true);
				$("#btn_print_blnk").prop("disabled",true);
                $("#btn_save").prop("disabled",true);
                <?if($CfIsAns=='1' and $SelHead!=""){?>
                    $("#CfIsAns").val("<?echo $SelHead;?>");
                    ajax_combo3("BundleMasterSave.php","#BundleMaster","#StudentMarksList","",".body_overlay","ShowStudList");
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
            ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);$("#btn_print_blnk").prop("disabled",true);$("#btn_save").prop("disabled",true);$("#TdPaper").show();</script><?
            SelectPaper("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("BundleMasterSave.php","#BundleMaster","#TdSection","",".body_overlay","Paper")','1');
        }
    }
    else
    {
        $ArrHide=["TdPaper","TdSection","TdSubSection"];
        foreach($ArrHide as $Element)
        {
            ?><script>$("#<?echo $Element;?>").hide();</script><?
        }
        ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);$("#btn_print_blnk").prop("disabled",true);$("#btn_save").prop("disabled",true);</script><?
    }
}

if($_REQUEST['spcl_value']=='Paper')
{
	$ArrBlank=["SelSection","SelSubSection"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $CfIsAns=get_val("select CfIsAns from ExamSub where EsId='$SelPaper' limit 1","CfIsAns");
    if($CfIsAns=='1' || $SelPaper=="")
    {
        ?><script>
            $(".abc").hide();
            $("#btn_print").prop("disabled",true);
			$("#btn_print_blnk").prop("disabled",true);
			$("#btn_save").prop("disabled",true);
            <?if($CfIsAns=='1' and $SelPaper!=""){?>
                $("#CfIsAns").val("<?echo $SelPaper;?>");
                ajax_combo3("BundleMasterSave.php","#BundleMaster","#StudentMarksList","",".body_overlay","ShowStudList");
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
        ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);$("#btn_print_blnk").prop("disabled",true);$("#btn_save").prop("disabled",true);$("#TdSection").show();</script><?
        SelectSection("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("BundleMasterSave.php","#BundleMaster","#TdSubSection","",".body_overlay","Section")','1');
    }
}

if($_REQUEST['spcl_value']=='Section')
{
	$ArrBlank=["SelSubSection"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $CfIsAns=get_val("select CfIsAns from ExamSub where EsId='$SelSection' limit 1","CfIsAns");
    if($CfIsAns=='1' || $SelSection=="")
    {
        ?><script>
            $(".abc").hide();
            $("#btn_print").prop("disabled",true);
			$("#btn_print_blnk").prop("disabled",true);
			$("#btn_save").prop("disabled",true);
            <?if($CfIsAns=='1' and $SelSection!=""){?>
                $("#CfIsAns").val("<?echo $SelSection;?>");
                ajax_combo3("BundleMasterSave.php","#BundleMaster","#StudentMarksList","",".body_overlay","ShowStudList");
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
        ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);$("#btn_print_blnk").prop("disabled",true);$("#btn_save").prop("disabled",true);$("#TdSubSection").show();</script><?
        SelectSubSection("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("BundleMasterSave.php","#BundleMaster","#StudentMarksList","",".body_overlay","ShowStudList")','1');
    }
}

if($_REQUEST['spcl_value']=='ShowStudList')
{

    $ArrOfHtml=['BundleNo','BundleSize'];
    foreach($ArrOfHtml as $SingleHtml)
    {
        ?><script>$("#<? echo $SingleHtml; ?>").attr("disabled",false);</script><?
    }

    $CfIsAns=get_val("select CfIsAns from ExamSub where EsId='$SelSubSection' limit 1","CfIsAns");
    if($CfIsAns=='1' || $SelSubSection!="")
    {
        ?><script>
            $("#CfIsAns").val("<?echo $SelSubSection;?>");
        </script><?
    }
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);$("#btn_print_blnk").prop("disabled",true);$("#btn_save").prop("disabled",true);</script><?
    if($sel_subject!=""){
        ?><script>$(".abc").show();$("#btn_print").prop("disabled",false);$("#btn_print_blnk").prop("disabled",false);$("#btn_save").prop("disabled",false);</script><?
    }

    include("BundleMasterTbl.php");
}

if($_REQUEST['spcl_value']=='SaveBundle' and $BundleId=='' and $FormMode!='Edit')
{
    $ChildEsId = GetChildEsId($CfIsAns);
    $CheckDuplicate=get_val("select BundleId from BundleMaster where ExmId='$ExmId' and EmId='$EmId' and EsId='$sel_subject' and ChildEsId='$ChildEsId' and BundleNo='$BundleNo' and BundleStat='1' and EntryStat='1' limit 1","BundleId");
    if($CheckDuplicate=='')
    {
        $Status=InsertBundleData('I', $sel_session, $ExmId, $EmId, $sel_subject, $ChildEsId, $BundleNo, $BundleSize, $sel_center, $login_id, $CurrentTime);
    }
    ?><script>ajax_combo3("BundleMasterSave.php","#BundleMaster","#StudentMarksList","",".body_overlay","ShowStudList");</script><?

    $ValidArray=['BundleNo','BundleSize'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    
    if($Status=='True')
    {
        new_alert('fa fa-success', 'Success', 'Bundle Details Saved Succsessfully...!', 'Green', 'close','','','','');
		exit();
    }
    else 
    {
		new_alert('fa fa-warning', 'WARNING', 'Unable To Save Bundle Details...!', 'Red', 'close','','','',$HtmlEle);
		exit();
	}
}

if($_REQUEST['spcl_value']=='EditBundle')
{
    $BundleId=$_REQUEST['del_id'];
    $SqlEditBundle="select BundleNo, BundleSize from BundleMaster where BundleId='$BundleId' limit 1";
    $ResEditBundle=fexecute($SqlEditBundle);
    $GetEditBundle=farray_fetch($ResEditBundle);
    extract($GetEditBundle);
    $ArrOfHtml=['BundleNo','BundleSize'];

    foreach($ArrOfHtml as $SingleHtml)
    {
        ?><script>$("#<? echo $SingleHtml; ?>").attr("disabled",false);</script><?
    }

    foreach($ArrOfHtml as $SingleHtml)
    {
        ?><script>$("#<? echo $SingleHtml; ?>").val("<? echo $$SingleHtml; ?>");</script><?
    }

    ?><script>$("#FormMode").val("Edit");</script><?
    ?><script>$("#BundleId").val("<? echo $BundleId; ?>");</script><?
}

if($_REQUEST['spcl_value']=='SaveBundle' and $BundleId!='' and $FormMode=='Edit')
{
    $ChildEsId = GetChildEsId($CfIsAns);
    $Status=InsertBundleData('U', $sel_session, $ExmId, $EmId, $sel_subject, $ChildEsId, $BundleNo, $BundleSize, $sel_center, $login_id, $CurrentTime, $BundleId);
    ?><script>ajax_combo3("BundleMasterSave.php","#BundleMaster","#StudentMarksList","",".body_overlay","ShowStudList");</script><?

    $ValidArray=['BundleNo','BundleSize','FormMode','BundleId'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    
    if($Status=='True')
    {
        new_alert('fa fa-success', 'Success', 'Bundle Details Updated Succsessfully...!', 'Green', 'close','','','','');
		exit();
    }
    else 
    {
		new_alert('fa fa-warning', 'WARNING', 'Unable To Update Bundle Details...!', 'Red', 'close','','','',$HtmlEle);
		exit();
	}
}

if($_REQUEST['spcl_value']=='DeleteBundle')
{
    $BundleId=$_REQUEST['del_id'];
    $SqlEditBundle="update BundleMaster set BundleStat='0' where BundleId='$BundleId' limit 1";
    $ResEditBundle=fexecute($SqlEditBundle);
    
    $ArrOfHtml=['BundleNo','BundleSize'];
    foreach($ArrOfHtml as $SingleHtml)
    {
        ?><script>$("#<? echo $SingleHtml; ?>").attr("disabled",false);</script><?
    }

    $ValidArray=['BundleNo','BundleSize','FormMode','BundleId'];
    foreach($ValidArray as $SingleHtml)
    {
        ?><script>$("#<? echo $SingleHtml; ?>").val("");</script><?
    }

    ?><script>ajax_combo3("BundleMasterSave.php","#BundleMaster","#StudentMarksList","",".body_overlay","ShowStudList");</script><?
    if($ResEditBundle)
    {
        new_alert('fa fa-success', 'Success', 'Bundle Details Deleted Succsessfully...!', 'Green', 'close','','','','');
		exit();
    }
    else 
    {
		new_alert('fa fa-warning', 'WARNING', 'Unable To Delete Bundle Details...!', 'Red', 'close','','','',$HtmlEle);
		exit();
	}
}
?>