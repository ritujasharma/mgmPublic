<?
require_once("../shared/shared_files.php");
extract($_POST);
$login_id=$_SESSION['login_id'];
$SpclId=$_REQUEST['del_id'];
$SpclValue=$_REQUEST['spcl_value'];
if($_SESSION['CgId']!='')
{
    $sel_college=$_SESSION['CgId']; // For College Login...
}

?><script>$("#Entpdf").hide(); $(".Print").hide();</script><?
if($sel_session!='' and PARAM_CONFIG_MODE!='SSUHS')
{ 
    ?><script>$("#Entpdf").show(); $(".Print").show();</script><? 
}
elseif($sel_session!='' and PARAM_CONFIG_MODE=='SSUHS')
{
    ?><script> $("#Print").show();$("#PendingSubmisiion").show();</script><? 
}

if($SpclValue=="Session")
{
    ?><script>$(".abc").hide(); $("#BtnEnrollStud").prop("disabled",true);</script><?
    $ArrBlank=["FacId", "sel_level", "sel_course", "sel_branch", "EmId"];
    if($_SESSION['CgId']=='')
    {
        array_push($ArrBlank,"sel_college");
    }
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
}
elseif($SpclValue=="Faculty")
{
    ?><script>$(".abc").hide(); $("#BtnEnrollStud").prop("disabled",true);</script><?
    $ArrBlank=["sel_level", "sel_course", "sel_branch", "EmId"];
    if($_SESSION['CgId']=='')
    {
        array_push($ArrBlank,"sel_college");
    }
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
}
elseif($SpclValue=="CoLevel")
{
    ?><script>$(".abc").hide(); $("#BtnEnrollStud").prop("disabled",true);</script><?
    $ArrBlank=["sel_course", "sel_branch", "EmId"];
    if($_SESSION['CgId']=='')
    {
        array_push($ArrBlank,"sel_college");
    }
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    if(!empty($SpclId) and  $SpclId!='undefined')
    { 
        unset($ArrSplId);
        $ArrSplId=explode('|',$SpclId);
        $FacId=$ArrSplId[1];
        $sel_level=$ArrSplId[2];
        $sel_session=$ArrSplId[3];
        $sel_college=$ArrSplId[4];
    }
    $condition="where CfLevelId='$sel_level' and CfFcId='$FacId'";
    if($_SESSION['CgId']!='')
    {
        $condition=$condition." and CfCoId in (select CfCoId from cocolleges where SnNo='$sel_session' and CfIntkLvl='2' and CfCgId='$sel_college' and EntryStat='1')";
    }
   
    select_course($condition,"1","","","form-control input-sm",$disabled,'ajax_combo3("DirectStudentEnrollmentSave.php","#DirectStudentEnrollment","#DivBranch","",".body_overlay","Course");',"","","","1",$IsAcad,$IsExam,$IsBoth,"1",$AllId,$AllLabel,"1","1",$selectAllActive);
    $condition="";
}
elseif($SpclValue=="Course")
{
    ?><script>$(".abc").hide(); $("#BtnEnrollStud").prop("disabled",true);</script><?
    $ArrBlank=["sel_branch", "EmId"];
    if($_SESSION['CgId']=='')
    {
        array_push($ArrBlank,"sel_college");
    }
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    if(!empty($SpclId) and  $SpclId!='undefined')
    { 
        $ArrSpclId=array_filter(explode('|',$SpclId));
        $Condition="and CfCoId='$ArrSpclId[0]' "; 
        $sel_course=$ArrSpclId[0];
        $sel_session=$ArrSpclId[1];
    }
    if($_SESSION['CgId']!='')
    {
        $Condition=$Condition." and CfBrId in (select CfBrId from cocolleges where SnNo='$sel_session' and CfIntkLvl='2' and CfCgId='$sel_college' and CfCoId='$sel_course' and EntryStat='1' )";
    }

    select_branch("1","","","form-control input-sm",$disabled,$Condition,'ajax_combo3("DirectStudentEnrollmentSave.php","#DirectStudentEnrollment","#DivExam","",".body_overlay","Branch");',"",'1',"1","");
}
elseif($SpclValue=="Branch")
{
    ?><script>$(".abc").hide(); $("#BtnEnrollStud").prop("disabled",true);</script><?
    $ArrBlank=["EmId"];
    if($_SESSION['CgId']=='')
    {
        array_push($ArrBlank,"sel_college");
    }
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    if(!empty($SpclId) and  $SpclId!='undefined'){ $Condition="and CfBrId='$SpclId'"; }
    $Condition=$Condition." and (EmSrNo='1' or EmLatEntry='Y')";
    select_exam("1","","","form-control input-sm",$disabled,$Condition,'ajax_combo3("DirectStudentEnrollmentSave.php","#DirectStudentEnrollment","#SaveMessage","",".body_overlay","Exam");',$label,"","0","1");
}
elseif($SpclValue=="Exam")
{
    if($_SESSION['CgId']=='')
    {
        ?><script>ajax_combo3("DirectStudentEnrollmentSave.php","#DirectStudentEnrollment","#DivCollege","",".body_overlay","ShowCollege");</script><?
    }
    elseif($_SESSION['CgId']!='')
    {
        ?><script>ajax_combo3("DirectStudentEnrollmentSave.php","#DirectStudentEnrollment","#ShowStudList","",".body_overlay","ShowStudList");</script><?
    }
}
elseif($SpclValue=="ShowCollege")
{
    ?><script>$(".abc").hide(); $("#BtnEnrollStud").prop("disabled",true);</script><?
    $ArrBlank=["sel_college"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    unset($ArrSplId);
    if(!empty($SpclId) and  $SpclId!='undefined')
    { 
       $ArrSpclId=explode('|',$SpclId);
       $sel_session=$ArrSpclId[1];
       $sel_course=$ArrSpclId[2];
       $sel_branch=$ArrSpclId[3];
       $FacId=$ArrSpclId[4];
       $sel_level=$ArrSpclId[5];
    }
    $SnSrNo=GetSnSrNo($sel_session);
	$GetRecentSnNo=get_val("select SnNo from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course' and SnSrNo<='$SnSrNo' and EntryStat='1' order by id desc limit 1","SnNo");
    if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
    {
        $Condition=" where CfFcId='$FacId' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course' and SnNo='$GetRecentSnNo' and EntryStat='1')";
    }
    elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
    {
        $Condition=" where CfFcId like '%|$FacId|%' and CgId in (select CfCgId from cocolleges where SnNo='$GetRecentSnNo' and CfIntkLvl='2' and CfCoId='$sel_course' and CfBrId='$sel_branch' and CfLevelId='$sel_level' and EntryStat='1')";
    }
    select_college("1","","","form-control input-sm",$disabled,$Condition,"",'ajax_combo3("DirectStudentEnrollmentSave.php","#DirectStudentEnrollment","#ShowStudList","",".body_overlay","ShowStudList");','1',$AllId,$AllLabel,$ShowClgCode,"","");
    $Condition="";
}
elseif($SpclValue=="ShowStudList")
{
    ?><script>
        $(".abc").hide();
        $("#BtnEnrollStud").show();
        $("#BtnEnrollStud").prop("disabled",true);
        $("#CutoffErrMsg").html("");
        $("#TotalStudMsg").html("");
        $("#EnrollStudMsg").html("");
        $("#VacantStudMsg").html("");
    </script><?
    if($sel_session!='' and $FacId!='' and $sel_level!='' and $sel_course!='' and $sel_branch!='' and $EmId!='' and $sel_college!='')
    {
        $GetEmSrNo=GetEmSrNo($EmId);
       
        $ChkForQualiConfig=get_val("select ElgCoId from CoursesElg Where ElgCoSnNo='$sel_session' and AdmCoId='$sel_course' and AdmBrId='$sel_branch' and AdmEmSrNo='$GetEmSrNo' and ElgCoAdmMode like '%|1|%' and ElgCoStat='1' limit 1","ElgCoId");
        if(empty($ChkForQualiConfig))
        {
            new_alert('fa fa-warning', 'WARNING', 'Qualfication Configuration Is Pending For This Enrollment...!', 'Red', 'close','','','',$Element);
            ?><script>$("#BtnEnrollStud").hide();</script><?
        }
        $GetAdmStat=get_val("select SnAdmStat from Sessions where SnNo='$sel_session' limit 1","SnAdmStat");
        if($GetAdmStat!='1')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Open Admission Status To Enroll New Students...!', 'Red', 'close','','','',$Element);
            ?><script>$("#BtnEnrollStud").hide();</script><?
        }

        ?><script>setTimeout(function(){ ajax_combo3("DirectStudentEnrollmentSave.php","#DirectStudentEnrollment","#SaveMessage","",".body_overlay","CheckCutOff"); }, 1000);</script><?
        ?><script>$(".abc").show();</script><?
        require("DirectStudentEnrollmentTbl.php");
    }
}
elseif($SpclValue=="CheckCutOff")
{
    
    $EnrollMode='DirectEnroll';
    $DualMode=base64_decode($_REQUEST['DPA']);
    if($DualMode=='DUALFORM')
    {
        $EnrollMode='';
    }
    ?>
    <script>
            $("#BtnEnrollStud").prop("disabled",false);
            $("#Mode").val('<? echo $EnrollMode;?>');
    </script>
    <?
    // Check Cutoff Date For Course...
    $CoCutoffDate=get_val("select CutoffDate from CtCutoffDate where SnNo='$sel_session' and CoId='$sel_course' order by Id desc limit 1","CutoffDate");
    if($VacantSeat<1)
	{
?>
		<script>
            $("#CutoffErrMsg").html("** Intake Capacity Full For This Course...!");
            $("#CutoffErrMsg").css("color","red");
            $("#BtnEnrollStud").prop("disabled",true);
        </script>
<?
	}
    if($CoCutoffDate<$CurrentDate and $VacantSeat>0)
    {
        // Check Cutoff Date For College Type...
        ?><script>$("#BtnEnrollStud").show();</script><?
        $CTypeId=get_val("select CfCgType from Colleges where CgId='$sel_college' limit 1","CfCgType");
        $ArrCgType=array_filter(explode("|",$CTypeId));
        $CgTypeCutoffDate=get_val("select CutoffDate from CtCutoffDate where SnNo='$sel_session' and CTypeId in ( '" . implode($ArrCgType, "', '") . "' ) order by Id desc limit 1","CutoffDate");
        if($CgTypeCutoffDate<$CurrentDate)
        {
            // Check Cutoff Date For College...
            $CgCutoffDate=get_val("select CutoffDate from CtCutoffDate where SnNo='$sel_session' and CfCgId='$sel_college' order by Id desc limit 1","CutoffDate");
            if($CgCutoffDate<$CurrentDate)
            {
                // Cutoff Date Is Closed...
                ?><script>$("#BtnEnrollStud").hide();</script><?
                ?><script>$("#CutoffErrMsg").html("** Cutoff Date Is Closed...!"); $("#CutoffErrMsg").css("color","red");</script><?
            }
            elseif($CgCutoffDate>$CurrentDate)
            {
                ?><script>$("#CutoffErrMsg").html("** Cutoff Date Is <? echo date("d-m-Y", strtotime($CgCutoffDate)); ?>."); $("#CutoffErrMsg").css("color","green");</script><?
                ?><script>$("#BtnEnrollStud").prop("disabled",false);</script><?
            }
        }
        elseif($CgTypeCutoffDate>$CurrentDate)
        {
            ?><script>$("#CutoffErrMsg").html("** Cutoff Date Is <? echo date("d-m-Y", strtotime($CgTypeCutoffDate)); ?>."); $("#CutoffErrMsg").css("color","green");</script><?
            ?><script>$("#BtnEnrollStud").prop("disabled",false);</script><?
        }
    }
    if($CoCutoffDate>$CurrentDate and $VacantSeat>0)
    {
        ?><script>$("#CutoffErrMsg").html("** Cutoff Date Is <? echo date("d-m-Y", strtotime($CoCutoffDate)); ?>."); $("#CutoffErrMsg").css("color","green");</script><?
        ?><script>$("#BtnEnrollStud").prop("disabled",false);</script><?
    }

    $SqlChkAdmOpen=get_val("select IsActive from branch where CfBrId='$sel_branch' limit 1","IsActive");
    if($SqlChkAdmOpen!='1')
    {
        ?><script>$("#BtnEnrollStud").hide();</script><?
    }
}
elseif($SpclValue=="DeleteStud")
{
    $SpclId=explode('|',$_REQUEST['del_id']);
    $StuUniqId=$SpclId[1];
    $StuId=$SpclId[2]; 
    
    $TabBasedTbl=array('TabStuPersonal','TabStuAcademic','TabStuAddress','TabStuDocument','TabStuExtraInfo','TabStuProfSign','TabStuQualification','TabStuReservation','TabStuBank','TabStuExpDetails','TabStuGuardInfo','TabStuPubDetails');
    $TabBasedTblCol=array('StuStat','StuStat','StuStat','StuStat','StuStat','StuStat','StuStat','StuStat','StuStat','StuExpStat','StuGuardStat','StuPubStat');
    foreach($TabBasedTbl as $KeyTbl =>$Tbl)
    {
       $SqlDeleteStu="update ".$Tbl." set ".$TabBasedTblCol[$KeyTbl]."='0' where StuUniqId='$StuUniqId' and StuId='$StuId'";echo "<br>";
       $ResStu=fexecute($SqlDeleteStu);
    }
    $IsActiveUser=get_val("SELECT StuId FROM `TabStuPersonal` where  StuUniqId='$StuUniqId' and StuStat='1' limit 1","StuId");
    if(empty($IsActiveUser))
    {
        $StuMobNo="S".get_val("SELECT StuMobNo FROM `TabStuAddress` where  StuUniqId='$StuUniqId' AND StuId='$StuId' limit 1","StuMobNo");
        $Del="Delete FROM `CtLogin` WHERE uname='$StuMobNo' limit 1";
        $ResDel=fexecute($Del);
    }
    if($ResStu)
    {
        new_alert('fa fa-warning', 'WARNING', 'Record Deleted Successfully...!', 'Red', 'close','','','');
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Unable to Delete Record...!', 'Red', 'close','','','');
    }
    ?><script>ajax_combo3("DirectStudentEnrollmentSave.php","#DirectStudentEnrollment","#ShowStudList","",".body_overlay","ShowStudList");</script><?
    
}
elseif($SpclValue=="ShowRemarkPopUp")
{
    $SpclId=explode('|',$_REQUEST['del_id']);
    $StuId=$SpclId[0];
    $EntryRemark=get_val("SELECT EntryRemark FROM `TabStuPersonal` where `StuId`='$StuId' and StuStat='1' and EntryRemark!='' limit 1","EntryRemark");
    $QueryRoleMaster="SELECT role_description,role_id FROM `RoleMaster` WHERE `id` in (SELECT WrkFlwRole FROM `CtWrkFlwProcess` WHERE `WrkFlwId` = 2 and WrkFlwPId='$SpclId[1]') limit 1";
    $ResQueryRoleMaster=farray_fetch(fexecute($QueryRoleMaster));
    extract($ResQueryRoleMaster);
    $RoleId=$role_description;
    ?>
     <b>Remark By : </b><? echo $RoleId;?> <br>
    <table width="100%" border="1" class="table table-bordered">
        <thead>
            <tr> 
                <th> Sr No</th>
                <th> Document Name</th>
                <th> Document Remark</th>
            </tr>
        </thead>
        <tbody>
            <? 
           $sqlTabStuDocument="SELECT StuFileDocId,StuDocRmk FROM `TabStuDocument` WHERE `StuId`='$StuId' and StuDocRmk!='' and StuDocRmkBy='$role_id'";
            $ResTabStuDocument=fexecute($sqlTabStuDocument);$C=1;
            while ($DataDoc=farray_fetch($ResTabStuDocument)) 
            {
                extract($DataDoc);
                $DocName=get_val("SELECT DocName FROM `CtListDoc` WHERE `DocId` ='$StuFileDocId' limit 1","DocName");?>
                <tr> 
                    <td><? echo $C++; ?></td>
                    <td><? echo $DocName; ?></td>
                    <td><? echo $StuDocRmk; ?></td>
                </tr><?
            }
            ?>
            <tr> <td colspan="3"> <b>Overall Remark : </b> <? echo $EntryRemark;?> </p></td></tr>
        </tbody>
    </table><?
}
?>