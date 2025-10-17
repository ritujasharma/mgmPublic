<?
require_once("../shared/shared_files.php");
extract($_POST);
$login_id=$_SESSION['login_id'];
$SpclId=$_REQUEST['del_id'];
$SpclValue=$_REQUEST['spcl_value'];
$SnSrNo=GetSnSrNo($sel_session);
?><script>$("#Entpdf").prop("disabled", true);$("#Entexcl").prop("disabled", true);</script><?
if($_SESSION['CgId']!='')
{
    $sel_college=$_SESSION['CgId']; // For College Login...
}

$SqlCetCourse="select distinct(CfCoId),CfBrId from cocolleges where CfCoId in (select CfCoId from Courses where CfFcId='$sel_faculty' and CoAdmMode='2') and SnSrNo='$SnSrNo'";
$ResCourse=fexecute($SqlCetCourse);
while($GetCourset=farray_fetch($ResCourse))
{
    extract($GetCourset);
    $ArrCfCoId[]=$CfCoId;
    $ArrCfBrId[]=$CfBrId;
}
foreach($ArrCfCoId as $CfCoIdIndex => $SingleCourseId)
{
    $SingleBranchId=$ArrCfBrId[$CfCoIdIndex];
    $ArrOfCourseNames[]=get_val("select CoName from Courses where CfCoId='$SingleCourseId' limit 1","CoName");
    $ArrOfBranchNames[]=get_val("select branch_name from branch where CfBrId='$SingleBranchId' limit 1","branch_name");
    $ArrOfCourseBranch[]=$SingleCourseId."-".$SingleBranchId;
}
$ArrOfCoBrApplied=explode('-',$ApplyCourse);
$AppliedCourse=$ArrOfCoBrApplied[0];
$AppliedBranch=$ArrOfCoBrApplied[1];

if($SpclValue=="Session")
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_faculty", "ApplyCourse", "PrefApprStat"];
    if($_SESSION['CgId']=='')
    {
        array_push($ArrBlank,"sel_college");
    }
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("MeritProfileApprovalSave.php","#MeritProfileApproval","#DivCourse","",".body_overlay","Faculty")');
}
elseif($SpclValue=="Faculty")
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["ApplyCourse", "PrefApprStat"];
    if($_SESSION['CgId']=='')
    {
        array_push($ArrBlank,"sel_college");
    }
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?>
        <label>Course</label>
        <select id="ApplyCourse" name="ApplyCourse" class="form-control input-sm" onchange='ajax_combo3("MeritProfileApprovalSave.php","#MeritProfileApproval","#SaveMessage","","","Course");'>
            <option value="">Select</Option>
    <?
            foreach($ArrOfCourseBranch as $CoBrIndex => $CoBrId)
            {
    ?>
                <option value="<? echo $CoBrId; ?>"><? echo $ArrOfCourseNames[$CoBrIndex].' '.$ArrOfBranchNames[$CoBrIndex]; ?></Option>
    <?
            }
    ?>
        </select>
    <?
}
elseif($SpclValue=="Course")
{
    if($_SESSION['CgId']!='')
    {
        ?><script>ajax_combo3("MeritProfileApprovalSave.php","#MeritProfileApproval","#SaveMessage","",".body_overlay","ProfileStat");</script><?
    }
    else
    {
        ?><script>ajax_combo3("MeritProfileApprovalSave.php","#MeritProfileApproval","#DivCollege","",".body_overlay","ShowCollege");</script><?
    }
}
elseif($SpclValue=="ShowCollege")
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_college", "PrefApprStat"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_college("1","","","form-control input-sm",$disabled," where CgId in (select CfCgId from cocolleges where CfCoId='$AppliedCourse') ","",'ajax_combo3("MeritProfileApprovalSave.php","#MeritProfileApproval","#SaveMessage","",".body_overlay","ProfileStat");');
}
elseif($SpclValue=="ProfileStat")
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["PrefApprStat"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
}
elseif($SpclValue=="ShowStudList")
{
    ?><script>$(".abc").hide();$("#Entpdf").prop("disabled", false);$("#Entexcl").prop("disabled", false);</script><?
    if($sel_session!='' and $sel_faculty!='' and $ApplyCourse!='' and $sel_college!='' and $PrefApprStat!='')
    {
        ?><script>$(".abc").show();$("#Entpdf").prop("disabled", false);$("#Entexcl").prop("disabled", false);</script><?
        require("MeritProfileApprovalTbl.php");
    }
    $Condition='';
}
elseif($SpclValue=="Save")
{
    $CgName=get_val("select CgName from Colleges where CgId='$sel_college' limit 1","CgName");
    foreach($AllStudentList as $Key => $SingleStud)
    {
        $StuUniqId=$AllStudentUniqueId[$Key];
        $OldValue=$AllStudentOldValue[$Key];
        if($PrefApprStat=='N'){ $PrevPrefApprStat="N"; }
        elseif($PrefApprStat=='A'){ $PrevPrefApprStat="N"; $ArrOldValue=['A','S','V']; }
        elseif($PrefApprStat=='S'){ $PrevPrefApprStat="A"; $ArrOldValue=['S','V']; }
        elseif($PrefApprStat=='V'){ $PrevPrefApprStat="S"; $ArrOldValue=['V']; }
		if(in_array($SingleStud,$StudentList)) 
		{
            $UpdCondition='';
            if($PrefApprStat=='A')
            {
                if($OldValue=="N")
                {
                    $StuMobNo=get_val("select StuMobNo from TabStuAddress where StuUniqId='$StuUniqId' and StuStat='1' limit 1","StuMobNo");
                    $StuEmailId=get_val("select StuEmailId from TabStuAddress where StuUniqId='$StuUniqId' and StuStat='1' limit 1","StuEmailId");
    
                    //Format Of Text Message...
                    $TextMessage=rawurlencode("Dear Candidate, You Are Alloted To Take Admission In ".$CgName." College. From: ". MSG_SENDER .".");
                    // $TextMessage=rawurlencode("Dear Candidate, Your Joining Status Of Preference Allotment Is Successfully Updated By ".$CgName." College. From: ". MSG_SENDER .".");
    
                    //Format Of Email Message...
                    $Subject="Merit Based Admission";
                    $EmailMessage=
                    "Dear Candidate,
    
                    Greetings From ". UNIVERSITY_TITLE .".
                    You Are Alloted To Take Admission In ".$CgName." College.
    
                    From,
                    ". EMAIL_SENDER .".";
    
                    TEXT_MSG($StuMobNo, $TextMessage);
                    //EMAIL_MSG($StuEmailId,$SenderEmail,$SenderName,$Subject,$EmailMessage,$Path,$FileName);
                }
            }
            elseif($PrefApprStat=='S')
            {
                if($OldValue=="A")
                {
                    $StuMobNo=get_val("select StuMobNo from TabStuAddress where StuUniqId='$StuUniqId' and StuStat='1' limit 1","StuMobNo");
                    $StuEmailId=get_val("select StuEmailId from TabStuAddress where StuUniqId='$StuUniqId' and StuStat='1' limit 1","StuEmailId");
    
                    //Format Of Text Message...
                    $TextMessage=rawurlencode("Dear Candidate, You Have Successfully Submitted Your Documents In ".$CgName." College For Verification. From: ". MSG_SENDER .".");
                    // $TextMessage=rawurlencode("Dear Candidate, Your Joining Status Of Preference Allotment Is Successfully Updated By ".$CgName." College. From: ". MSG_SENDER .".");
    
                    //Format Of Email Message...
                    $Subject="Merit Based Admission";
                    $EmailMessage=
                    "Dear Candidate,
    
                    Greetings From ". UNIVERSITY_TITLE .".
                    You Have Successfully Submitted Your Documents In ".$CgName." College For Verification.
    
                    From,
                    ". EMAIL_SENDER .".";
    
                    TEXT_MSG($StuMobNo, $TextMessage);
                    //EMAIL_MSG($StuEmailId,$SenderEmail,$SenderName,$Subject,$EmailMessage,$Path,$FileName);
                }
            }
            elseif($PrefApprStat=='V')
            {
                $StuMobNo=get_val("select StuMobNo from TabStuAddress where StuUniqId='$StuUniqId' and StuStat='1' limit 1","StuMobNo");
                $StuEmailId=get_val("select StuEmailId from TabStuAddress where StuUniqId='$StuUniqId' and StuStat='1' limit 1","StuEmailId");
                $JoinStat=$_REQUEST[$SingleStud.'_JoinStat'];
                if($JoinStat>0)
                {
                    // To Check Whether Student Has Joined Another College Or Not...?
                    $ChkAdmsn=get_val("select MeritPrefId from CtMeritPrefMaster where SnNo='$sel_session' and StuUniqId='$StuUniqId' and CfCoId='$AppliedCourse' and CfBrId='$AppliedBranch' and CgId!='$sel_college' and MeritNo!='0' and PrefApprStat='V' and JoinStat in ('1','2') and PrefStat='1' order by MeritPrefId desc limit 1","MeritPrefId");
                                    
                    if($ChkAdmsn=='')
                    {
                        $UpdCondition="JoinStat='$JoinStat'";
                        
                        //Format Of Text Message...
                        $TextMessage=rawurlencode("Dear Candidate, Your Joining Status Of Preference Allotment Is Successfully Updated By ".$CgName." College. From: ". MSG_SENDER .".");

                        //Format Of Email Message...
                        $Subject="Merit Based Admission";
                        $EmailMessage=
                        "Dear Candidate,
        
                        Greetings From ". UNIVERSITY_TITLE .".
                        Your Joining Status Of Preference Allotment Is Successfully Updated By ".$CgName." College.
        
                        From,
                        ". EMAIL_SENDER .".";
        
                        
                    }
                    elseif($ChkAdmsn!='' and $JoinStat=="3")
                    {
                        $UpdCondition="JoinStat='$JoinStat'";
                    }
                    elseif($ChkAdmsn!='' and ($JoinStat=="1" or $JoinStat=="2"))
                    {
                    ?>
                        <script>
                            ajax_combo3("MeritProfileApprovalSave.php","#MeritProfileApproval","#ShowStudList","",".body_overlay","ShowStudList");
                        </script>
                    <?
                        new_alert('fa fa-warning', 'WARNING', 'Student Have Already Joined Another College...!', 'Red', 'close','','','');
                        exit();
                    }
                    
                    $SqlCtMeritPrefMaster12="update CtMeritPrefMaster set $UpdCondition where MeritPrefId='$SingleStud' limit 1";
                    $ResCtMeritPrefMaster12=fexecute($SqlCtMeritPrefMaster12);
                }

                if($OldValue=="S")
                {
                    //Format Of Text Message...
                    $TextMessage=rawurlencode("Dear Candidate, Your Documents Are Successfully Verified By ".$CgName." College. From: ". MSG_SENDER .".");
    
                    //Format Of Email Message...
                    $Subject="Merit Based Admission";
                    $EmailMessage=
                    "Dear Candidate,
    
                    Greetings From ". UNIVERSITY_TITLE .".
                    Your Documents Are Successfully Verified By ".$CgName." College.
    
                    From,
                    ". EMAIL_SENDER .".";
    
                    TEXT_MSG($StuMobNo, $TextMessage);
                    //EMAIL_MSG($StuEmailId,$SenderEmail,$SenderName,$Subject,$EmailMessage,$Path,$FileName);
                }
            }

            if(!in_array($OldValue,$ArrOldValue))
            {
                $SqlCtMeritPrefMaster1="update CtMeritPrefMaster set PrefApprStat='$PrefApprStat' where MeritPrefId='$SingleStud' limit 1";
                $ResCtMeritPrefMaster1=fexecute($SqlCtMeritPrefMaster1);
            }
		}
        elseif(!in_array($SingleStud,$StudentList))
        {
            $UpdCondition='';
            if($PrefApprStat=='V')
            {
                $UpdCondition=", JoinStat='0'";
            }
            $SqlCtMeritPrefMaster2="update CtMeritPrefMaster set PrefApprStat='$PrevPrefApprStat' $UpdCondition where MeritPrefId='$SingleStud' limit 1";
            $ResCtMeritPrefMaster2=fexecute($SqlCtMeritPrefMaster2);
        }
    }

    if($ResCtMeritPrefMaster1 or $ResCtMeritPrefMaster2 or $ResCtMeritPrefMaster12)
    {
	?>
		<script>
			ajax_combo3("MeritProfileApprovalSave.php","#MeritProfileApproval","#ShowStudList","",".body_overlay","ShowStudList");
		</script>
	<?
        new_alert('fa fa-check', 'SUCCESS', 'Student Profile Status Updated Successfully...!', 'Green', 'close','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Update Student Profile Status...!', 'Red', 'close','','','');
        exit();
    }
}
?>