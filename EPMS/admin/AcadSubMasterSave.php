<?
require_once("../shared/shared_files.php");
extract($_POST);
$spcl_value=$_GET['spcl_value'];
$loginId=$_SESSION['login_id'];
$id=$_GET['del_id'];
if (PARAM_CONFIG_MODE=="KIMS_KARAD") 
{
    $CondFunc='ajax_combo3("AcadSubMasterSave.php","#AcadSub","#TdExam","",".body_overlay","Exam")';
}
else
{
    $CondFunc='ajax_combo3("AcadSubMasterSave.php","#AcadSub","#AcadSubList","",".body_overlay","AcadDept")';
}
if($spcl_value=="AcadFac")
{
    ?><script>$("#printBtn").prop("disabled",true);</script><?
    if($sel_faculty!="")
    {?><script>$("#printBtn").prop("disabled",true);</script><?}
    $ValidArray=['sel_course','sel_branch','sel_dept','EmId','AcadSubName'];
    foreach($ValidArray as $key => $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }

    ?><script>
        $('#BtnSave').attr('onclick','return ajax_combo3("AcadSubMasterSave.php","#AcadSub","#SaveMsg","",".body_overlay","AcadSave")');
        $('#BtnSave').val("Save");
    </script><?
    ?><script>$("#IsAprov").prop("checked",false); ajax_combo3("AcadSubMasterSave.php","#AcadSub","#AcadSubList","",".body_overlay","AcadDept");</script><?
    select_course(" and CfLevelId='$sel_level' ","1","0","","form-control input-sm",$disabled,'ajax_combo3("AcadSubMasterSave.php","#AcadSub","#TdDeptLevel","",".body_overlay","AcadCourse")','','','','','1');
}
if($spcl_value=="AcadCourse")
{
    ?><script>$("#printBtn").prop("disabled",true);</script><?
    $ValidArray=['sel_branch','sel_dept','EmId','AcadSubName'];
    foreach($ValidArray as $key => $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    
    if(PARAM_CONFIG_MODE!='MUHS')
    {
        ?><script>
        ajax_combo3("AcadSubMasterSave.php","#AcadSub","#TdBranch","",".body_overlay","FetchBranch");
        ajax_combo3("AcadSubMasterSave.php","#AcadSub","#AcadSubList","",".body_overlay","AcadDept");
        ajax_combo3("AcadSubMasterSave.php","#AcadSub","#TdDept","",".body_overlay","AcadDeptLvl")
        </script><?
    }
    ?>
    <script>
        $('#BtnSave').attr('onclick','return ajax_combo3("AcadSubMasterSave.php","#AcadSub","#SaveMsg","",".body_overlay","AcadSave")');
        $('#BtnSave').val("Save");
    </script><?
    ?><script>$("#IsAprov").prop("checked",false);ajax_combo3("AcadSubMasterSave.php","#AcadSub","#AcadSubList","",".body_overlay","AcadDept");</script><?
    select_level($condition,"1","","","form-control input-sm",$disabled,"Course Level","","",'ajax_combo3("AcadSubMasterSave.php","#AcadSub","#TdCourse","",".body_overlay","AcadFac")');
}
if($spcl_value=="AcadDeptLvl")
{
    $ValidArray=['sel_branch','sel_dept','EmId','AcadSubName'];
    foreach($ValidArray as $key => $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }

    ?><script>
        ajax_combo3("AcadSubMasterSave.php","#AcadSub","#AcadSubList","",".body_overlay","AcadDept");
        $('#BtnSave').attr('onclick','return ajax_combo3("AcadSubMasterSave.php","#AcadSub","#SaveMsg","",".body_overlay","AcadSave")');
        $('#BtnSave').val("Save");
    </script><?
    ?><script>$("#IsAprov").prop("checked",false);</script><?
    $condition="where DeptFac='$sel_faculty' and DeptUgPg='$sel_level'";
    if(PARAM_CONFIG_MODE!='MUHS')
    {
        $GetUgPg=get_val("select CfLevelId from Courses where CfCoId='$sel_course' limit 1","CfLevelId");
        $condition="where DeptFac='$sel_faculty' and DeptUgPg='$GetUgPg'";
    }

    select_dept($condition,"1","","","form-control input-sm",$disabled,$CondFunc);
    $condition="";
}
if ($spcl_value=="Exam") 
{
    $ValidArray=['EmId','AcadSubName'];
    foreach($ValidArray as $key => $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    select_exam("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("AcadSubMasterSave.php","#AcadSub","#AcadSubList","",".body_overlay","AcadDept")',$label,$value,$IsLabel,$compl,$multicheckbox,$CustomComboVal);
}
if($spcl_value=="FetchBranch")
{
    $ValidArray=['sel_branch','EmId','sel_dept','AcadSubName'];
    foreach($ValidArray as $key => $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    ?><script>$("#printBtn").prop("disabled",true);</script><?
    select_branch("1","","","form-control input-sm",""," and CfCoId='$sel_course' and PBrId='0'",'ajax_combo3("AcadSubMasterSave.php","#AcadSub","#SaveMsg","",".body_overlay","ShowExams")',$label,'',$IsLabel,$name);
}
if($spcl_value=="ShowExams")
{
    $ValidArray=['sel_dept','EmId','AcadSubName'];
    foreach($ValidArray as $key => $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    ?><script>
        ajax_combo3("AcadSubMasterSave.php","#AcadSub","#AcadSubList","",".body_overlay","AcadDept");
        $('#BtnSave').attr('onclick','return ajax_combo3("AcadSubMasterSave.php","#AcadSub","#SaveMsg","",".body_overlay","AcadSave")');
        $('#BtnSave').val("Save");
    </script><?
}
if($spcl_value=="AcadDept")
{
    if ($sel_faculty!='' and $sel_course!='' and $sel_branch!='' and $sel_dept!='') 
    {
        ?><script>$("#printBtn").prop("disabled",false);</script><?
    }else{?><script>$("#printBtn").prop("disabled",true);</script><?}
    
    $EDIT=$_REQUEST['del_id'];
    if($EDIT!="EDIT")
    {
        $ValidArray=['AcadSubName'];
        foreach($ValidArray as $key => $HtmlEle)
        {
            ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
        }
        ?><script>$("#IsAprov").prop("checked",false);</script><?
        ?><script>
            $('#BtnSave').attr('onclick','return ajax_combo3("AcadSubMasterSave.php","#AcadSub","#SaveMsg","",".body_overlay","AcadSave")');
            $('#BtnSave').val("Save");
        </script><?
    }

    require("AcadSubMasterTbl.php");
}
if($spcl_value=="AcadSave")
{
    $ValidArray=['sel_faculty','sel_level','sel_course','sel_branch','sel_dept','EmId','AcadSubName'];
    if(PARAM_CONFIG_MODE!='MUHS' and PARAM_CONFIG_MODE!='KIMS_KARAD'){ $sel_level='-11'; 
    $ValidArray=['sel_faculty','sel_course','sel_branch','sel_dept','EmId','AcadSubName'];}

    $DisplayArray=['Select Faculty','Select Course Level','Select Course','Select Branch','Select Department','Select Exam','Enter Subject Name'];
	foreach($ValidArray as $key => $HtmlEle)
	{
		if($$HtmlEle=='')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please '.$DisplayArray[$key].'...!', 'Red', 'close','','','',$HtmlEle);
			exit();
		}
    }

    $ChkSubCode=get_val("select EsCode from CtAcadSub where EsCode='$AcadSubCode' limit 1","EsCode");
    if($ChkSubCode!=""){
        ?><script>$("#AcadSubCode").val("");</script><?
        new_alert('fa fa-warning', 'WARNING', 'Subject Code Already Exists...!', 'Red', 'close','','','','AcadSubCode');
        exit();
    }

    $SFacId=get_val("select SFacId from Faculty where CfFacId='$sel_faculty' limit 1","SFacId");
    $SFacCode=get_val("select SFacCode from CtSuperFaculty where SFacId='$SFacId' limit 1","SFacCode");
    $FcCode=get_val("select FcCode from Faculty where CfFacId='$sel_faculty' limit 1","FcCode");
    $CoCode=get_val("select CoCode from Courses where CfCoId='$sel_course' limit 1","CoCode");
    if($IsAprov!="0"){$IsAprov="1";}
    $ins_CtAcadSub="insert into CtAcadSub (`SFacId`, `SFacCode`, `CfFacId`, `FcCode`, `CfCoId`, `CoCode`, `DeptLvl`, `DeptId`, `EsName`, `IsAprov`, `IsActive`,`EmId`, `EntryBy`, `EntryStat`, `EntryTime`, `CfBrId`) values ('$SFacId','$SFacCode','$sel_faculty','$FcCode','$sel_course','$CoCode','$sel_level','$sel_dept','$AcadSubName','$IsAprov','1','$EmId','$loginId','1','$CurrentTime','$sel_branch')";
    $res_CtAcadSub=fexecute($ins_CtAcadSub);

    if($res_CtAcadSub)
    {
        $ValidArray=['AcadSubCode','AcadSubName'];
        foreach($ValidArray as $key => $HtmlEle)
        {
            ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
        }
        ?><script>
            ajax_combo3("AcadSubMasterSave.php","#AcadSub","#AcadSubList","",".body_overlay","AcadDept");
        </script><?
        ?><script>$("#IsAprov").prop("checked",false);</script><?
        new_alert('fa fa-check', 'SUCCESS', 'Subject Details Added Successfully...!', 'Green', 'close','','','');
        exit();
    }
    else
    {
        $ValidArray=['AcadSubCode','AcadSubName'];
        foreach($ValidArray as $key => $HtmlEle)
        {
            ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
        }
        ?><script>
            ajax_combo3("AcadSubMasterSave.php","#AcadSub","#AcadSubList","",".body_overlay","AcadDept");
        </script><?
        ?><script>$("#IsAprov").prop("checked",false);</script><?
        new_alert('fa fa-warning', 'WARNING', 'Something Went Wrong, Please Try Again...!', 'Red', 'close','','','');
        exit();
    }
}
if($spcl_value=="AcadEdit")
{
    $del_id=$_REQUEST['del_id'];
	$SqlEdit="select * from CtAcadSub where Id='$del_id' limit 1";
	$ResEdit=fexecute($SqlEdit);
	$DataEdit=farray_fetch($ResEdit);
	extract($DataEdit);
	if(PARAM_CONFIG_MODE=='MUHS')
	{
		$ValidArray=['sel_faculty','sel_course','sel_level','sel_dept','AcadSubCode','AcadSubName'];
		$ValidArrayR=['CfFacId','CfCoId','DeptLvl','DeptId','EsCode','EsName'];
		
		?><script>$("#IsAprov").prop("checked",false);</script><?
		if($IsAprov=="0")
		{
			?><script>$("#IsAprov").prop("checked",true)</script><?
		}
	
	}
	else
	{
		$ValidArray=['EmId','AcadSubCode','AcadSubName'];
		$ValidArrayR=['EmId','EsCode','EsName'];
	}
	foreach($ValidArray as $key => $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("<? echo $$ValidArrayR[$key]; ?>");</script><?
    }
	?>
	<script>$("#BtnSave").val("Update");
	    $('#BtnSave').attr('onclick','return ajax_combo3("AcadSubMasterSave.php","#AcadSub","#SaveMsg","",".body_overlay","AcadUpd","<? echo $del_id;?>")');
        ajax_combo3("AcadSubMasterSave.php","#AcadSub","#AcadSubList","",".body_overlay","AcadDept","EDIT");
	</script><?
}
if($spcl_value=="AcadUpd")
{
    $del_id=$_REQUEST['del_id'];
    if($IsAprov!="0"){$IsAprov="1";}
    $SqlUpd="update CtAcadSub set EsName='$AcadSubName', IsAprov='$IsAprov' where Id='$del_id' limit 1";
    $ResUpd=fexecute($SqlUpd);
    
    if($ResUpd)
    {
        ?><script>
            ajax_combo3("AcadSubMasterSave.php","#AcadSub","#AcadSubList","",".body_overlay","AcadDept");
            $('#BtnSave').attr('onclick','return ajax_combo3("AcadSubMasterSave.php","#AcadSub","#SaveMsg","",".body_overlay","AcadSave")');
            $('#BtnSave').val("Save");
        </script><?

        $ValidArray=['AcadSubName'];
        foreach($ValidArray as $key => $HtmlEle)
        {
            ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
        }
        ?><script>$("#IsAprov").prop("checked",false);</script><?

        new_alert('fa fa-check', 'SUCCESS', 'Subject Details Updated Successfully...!', 'Green', 'close','','','');
        exit();
    }
    else
    {
        ?><script>
            ajax_combo3("AcadSubMasterSave.php","#AcadSub","#AcadSubList","",".body_overlay","AcadDept");
            $('#BtnSave').attr('onclick','return ajax_combo3("AcadSubMasterSave.php","#AcadSub","#SaveMsg","",".body_overlay","AcadSave")');
            $('#BtnSave').val("Save");
        </script><?

        $ValidArray=['AcadSubName'];
        foreach($ValidArray as $key => $HtmlEle)
        {
            ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
        }

        ?><script>$("#IsAprov").prop("checked",false);</script><?

        new_alert('fa fa-warning', 'WARNING', 'Something Went Wrong, Please Try Again...!', 'Red', 'close','','','');
        exit();
    }
}
if($spcl_value=="AcadDel")
{
    $del_id=$_REQUEST['del_id'];
    $ChkForAssignment=get_val("SELECT AcdSubId FROM `AcadExmSubAsgn` where AcdSubId='$del_id' and AcadSubStat='1' and EntryStat='E' limit 1","AcdSubId");
    if(!empty($ChkForAssignment))
    {
        ?><script>
            ajax_combo3("AcadSubMasterSave.php","#AcadSub","#AcadSubList","",".body_overlay","AcadDept");
            $('#BtnSave').attr('onclick','return ajax_combo3("AcadSubMasterSave.php","#AcadSub","#SaveMsg","",".body_overlay","AcadSave")');
            $('#BtnSave').val("Save");
        </script><?
        new_alert('fa fa-warning', 'WARNING', 'Unable to Delete the Mentioned Subject Because The Selected Subject is Assigned to another Exam...!', 'Red', 'close','','','');
        exit();
    }
    else
    {
        //$SqlDel="delete from CtAcadSub where Id='$del_id' limit 1";
        $SqlDel="update " . CtAcadSub . " set EntryStat='0' where Id='$del_id' limit 1";
        $ResDel=fexecute($SqlDel);

        if($ResDel)
        {
            ?><script>
                ajax_combo3("AcadSubMasterSave.php","#AcadSub","#AcadSubList","",".body_overlay","AcadDept");
                $('#BtnSave').attr('onclick','return ajax_combo3("AcadSubMasterSave.php","#AcadSub","#SaveMsg","",".body_overlay","AcadSave")');
                $('#BtnSave').val("Save");
            </script><?

            $ValidArray=['AcadSubName'];
            foreach($ValidArray as $key => $HtmlEle)
            {
                ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
            }

            ?><script>$("#IsAprov").prop("checked",false);</script><?

            new_alert('fa fa-check', 'SUCCESS', 'Subject Details Deleted Successfully...!', 'Green', 'close','','','');
            exit();
        }
        else
        {
            ?><script>
                ajax_combo3("AcadSubMasterSave.php","#AcadSub","#AcadSubList","",".body_overlay","AcadDept");
                $('#BtnSave').attr('onclick','return ajax_combo3("AcadSubMasterSave.php","#AcadSub","#SaveMsg","",".body_overlay","AcadSave")');
                $('#BtnSave').val("Save");
            </script><?

            $ValidArray=['AcadSubCode','AcadSubName'];
            foreach($ValidArray as $key => $HtmlEle)
            {
                ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
            }
            $ValidArray1=['AcadSubCode'];
            foreach($ValidArray1 as $HtmlEle1)
            {
                ?><script>$("#<? echo $HtmlEle1;?>").attr("disabled",false);</script><?
            }
            ?><script>$("#IsAprov").prop("checked",false);</script><?

            new_alert('fa fa-warning', 'WARNING', 'Something Went Wrong, Please Try Again...!', 'Red', 'close','','','');
            exit();
        }
    }     
}
?>