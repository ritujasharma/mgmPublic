<?php
DEFINE('ELG_LIMIT_VALUE','500000');
require_once("../shared/shared_files.php");
extract($_POST);
if($_GET['mode']=='Cron')
{
    extract($_GET);
    $ChkEmId[]=$EmId;
}
session_start();
$login_id=$_SESSION['login_id'];
?><script>$("#abc").hide();</script><?

if($_GET['spcl_value']=='cts_session')
{
    $ValidArray=['ExmId','sel_faculty','sel_course','WrkFlwId','sel_college','ExamType','ThfMarks','ThfEsCount'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script>$("#abc").hide();</script><?
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("ExaminationSessionSave.php","#ExamSession","#td_faculty","",".body_overlay","cts_esession")');
}
elseif($_GET['spcl_value']=='cts_esession')
{
    $ValidArray=['sel_faculty','sel_course','WrkFlwId','sel_college','ExamType','ThfMarks','ThfEsCount'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    $CheckRemedialExm=get_val("select ExmId from CtDefExam where ExmId=$ExmId and ExmType like '%<br>RM<br>%' limit 1","ExmId");
    if($CheckRemedialExm==$ExmId)
    {
        new_alert('fa fa-check', 'Information', "Dear User, Please remember that you are working on <b>Remedial Examination</b>…!", 'Green', 'close','','','');
    }

    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("ExaminationSessionSave.php","#ExamSession","#td_course","",".body_overlay","cts_faculty")');
    ?><script>ajax_combo3("ExaminationSessionSave.php","#ExamSession","#ExmType","",".body_overlay","ExamType");</script><?
}
elseif($_GET['spcl_value']=='cts_faculty')
{
    $ValidArray=['sel_course','WrkFlwId','sel_college','ExamType','ThfMarks','ThfEsCount'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val(""); </script><?
    }
    
    select_course("","1","0","","form-control input-sm chosen",$disabled,'ajax_combo3("ExaminationSessionSave.php","#ExamSession","#WrkFlwStage","",".body_overlay","cts_course")');
}
elseif($_GET['spcl_value']=='cts_course')
{
    $ValidArray=['WrkFlwId','sel_college','ExamType','ThfMarks','ThfEsCount'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val(""); </script><?
    }
    ?><script> ajax_combo3("ExaminationSessionSave.php","#ExamSession","#TdCollege","",".body_overlay","TdCollege");</script><?

    $ChkScalingStat=get_val("select IsScaleDown from Courses where CfCoId='$sel_course' limit 1","IsScaleDown");
    if($ChkScalingStat=='0')
    {
        $condition=" and WrkFlwId!='9'";
    }
    select_wrkflw_stage('1',$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("ExaminationSessionSave.php","#ExamSession","#ShowList","",".body_overlay","ShowList")');
}
elseif($_GET['spcl_value']=='TdCollege')
{
    $ValidArray=['sel_college','ExamType','ThfMarks','ThfEsCount'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val(""); </script><?
    }
    $SnSrNo=GetSnSrNo($sel_session);
	$GetRecentSnNo=get_val("select SnNo from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course' and SnSrNo<='$SnSrNo' order by id desc limit 1","SnNo");
    $ValidArray=['sel_college','ExamType'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    
    if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
    {
        $condition=" where CfFcId='$sel_faculty' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course')";
    }
    elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
    {
        $condition=" where CfFcId like '%|$sel_faculty|%' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course')";
    }
    select_college("","","","form-control input-sm chosen",$disabled,$condition,"",'',"","","","1");
}
elseif($_GET['spcl_value']=='RunWrkFlw')
{
    if(sizeof($ChkEmId)>1)
    {
        new_alert('fa fa-warning', 'WARNING', 'Please Select One Examination At A Time...!', 'Red', 'close','','','');
        ?><script>ajax_combo3("ExaminationSessionSave.php","#ExamSession","#ShowList","",".body_overlay","ShowList");</script><?
        exit();
    }
    
    $CounterOfExmSession=0;
    foreach($ChkEmId as $IndexExmSn => $EmId)
    { 
        $DeclareDtReq="DeclareDt_".$EmId;
        $DeclareDt=$_REQUEST[$DeclareDtReq];
        $SnSrNo=GetSnSrNo($sel_session).'<br>'; //23
        $ExmSrNo=GetExmSrNo($ExmId);
        //$sel_session; //24
        $SqlCurrentExams="select EmSrNo as CurrentEmSrNo, CfBrId, CfIsReval, EmLatEntry as CurrentLatEntry from Exams where EmId='$EmId' and EntryStat='1' limit 1";  //2 EmLatEntry-Y
        $ResCurrentExams=fexecute($SqlCurrentExams);
        while($GetCurrentExams=farray_fetch($ResCurrentExams))
        {
            extract($GetCurrentExams);
            $sel_branch=$CfBrId; //774
            $CfIsReval=$CfIsReval; //0
        }

        $SqlWrkFlwMaster="select WrkFlwPage, WrkFlwAlert from CtExmWrkFlwMaster where WrkFlwId='$WrkFlwId' limit 1";
        // select WrkFlwPage, WrkFlwAlert from CtExmWrkFlwMaster where WrkFlwId='7' limit 1
        // SessionRsp.php	Result Processed Successfully...!

        $ResWrkFlwMaster=fexecute($SqlWrkFlwMaster);
        while($GetWrkFlwMaster=farray_fetch($ResWrkFlwMaster))
        {
            extract($GetWrkFlwMaster);
            $GetPhpFile=$WrkFlwPage;
            $GetAlert=$WrkFlwAlert;
        }

        $GetRecentExmSrNo=get_val("select ExmSrNo from CtExmElgMaster where ExmSrNo<='$ExmSrNo' and EmId='$EmId' and WrkFlwId='$WrkFlwId'  and EntryStat='1' order by Id desc limit 1","ExmSrNo");
        unset($ElgCondArray);
        $SqlElgCond="select CondId, EmId, EmSrNo, CondEmId, CondEmSrNo, CondCriteria, CondValue from CtExmElgMaster where ExmSrNo='$GetRecentExmSrNo' and EmId='$EmId' and WrkFlwId='$WrkFlwId' and EntryStat='1' order by CondId";
        $ResElgCond=fexecute($SqlElgCond);
        while($DataElgCond=farray_fetch($ResElgCond))
        {
            extract($DataElgCond);
            $SetOfData=array("CondId"=>$CondId, "EmId"=>$EmId,"EmSrNo"=>$EmSrNo, "CondEmId"=>$CondEmId, "CondEmSrNo"=>$CondEmSrNo, "CondCriteria"=>$CondCriteria, "CondValue"=>$CondValue);
            $ElgCondArray[]=$SetOfData;
        }
      
        if($WrkFlwId=='1')
        {
            $ChkHighExmSession=get_val("select ShExmId from Schedules where ExmSrNo>'$ExmSrNo' and ShEmId='$EmId' and ShStatus!='8' order by ShId desc limit 1","ShExmId");
			$ExmName=GetExmName($ChkHighExmSession);
            if($ChkHighExmSession!='')
            {	
                new_alert('fa fa-warning', 'WARNING', 'Higher Examination Session Is Already Open For Same Exam : '.$ExmName, 'Red', 'close','','','');
                ?><script>ajax_combo3("ExaminationSessionSave.php","#ExamSession","#ShowList","",".body_overlay","ShowList");</script><?
                exit();
            }
            
            $ChkLowExmSession=get_val("select ShExmId from Schedules where ExmSrNo<'$ExmSrNo' and ShEmId='$EmId' and ShExmId>0 and ShStatus!='8' order by ShId desc limit 1","ShExmId");
			$ExmName=GetExmName($ChkLowExmSession);
            if($ChkLowExmSession!='')
            {	
                new_alert('fa fa-warning', 'WARNING', 'Please Close Previous Examination For Same Exam : '.$ExmName, 'Red', 'close','','','');
                ?><script>ajax_combo3("ExaminationSessionSave.php","#ExamSession","#ShowList","",".body_overlay","ShowList");</script><?
                exit();
            }
        }

        if($WrkFlwId=='10' and $CfIsReval=='0')
        {
            new_alert('fa fa-warning', 'WARNING', 'Revaluation Is Not Applicable For This Examination...!', 'Red', 'close','','','');
            ?><script>ajax_combo3("ExaminationSessionSave.php","#ExamSession","#ShowList","",".body_overlay","ShowList");</script><?
            exit();
        }

        // if($WrkFlwId=='5'){
        //     $SqlCtExmTimeMaster="select ExmTimeId from CtExmTimeMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' limit 1";
        //     $ResCtExmTimeMaster=fexecute($SqlCtExmTimeMaster);
        //     $DataCtExmTimeMaster=farray_fetch($ResCtExmTimeMaster);
        //     extract($DataCtExmTimeMaster);
        //     if($ExmTimeId==''){
        //         new_alert('fa fa-warning', 'WARNING', 'Exam Time Table Not Available...!', 'Red', 'close','','','');
        //         ?><script>ajax_combo3("ExaminationSessionSave.php","#ExamSession","#ShowList","",".body_overlay","ShowList");</script><?
        //         exit();
        //     }
        // }

        $ExamType=get_val("select ExmType from CtDefExam where ExmId='$ExmId' limit 1","ExmType");
		$ArrOfExamType=explode("|",$ExamType);
        include($GetPhpFile);
        $Result=ExamSession($sel_session,$ExmId,$EmId,$WrkFlwId,$ExmSrNo,$ExamType);
        $DeclareDtReq="DeclareDt_".$EmId;
        $DeclareDt=$_REQUEST[$DeclareDtReq];
        $Result1=ExmWrkFlwTrack($ExmId, $EmId, $WrkFlwId, $login_id, $CurrentTime,$DeclareDt);
        $CounterOfExmSession++;
    }

    ?><script>ajax_combo3("ExaminationSessionSave.php","#ExamSession","#ShowList","",".body_overlay","ShowList");</script><?

    if($CounterOfExmSession!='0')
    {
        new_alert('fa fa-check', 'SUCCESS', $AlertText." ".$GetAlert, 'Green', 'close','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Update Exam Session...!', 'Red', 'close','','','');
        exit();
    }
}

elseif($_GET['spcl_value']=='ExamType')
{
    $GetExmaType=get_val("select ExmType from CtDefExam where ExmId='$ExmId' limit 1","ExmType");
    $ArrExmType=array_filter(explode("<br>",$GetExmaType));
    $SqlExmType="select CdDesc, CdCode from codes where CdType='ExmType' and CdCode In ( '" . implode($ArrExmType, "', '") . "' ) order by CdSeq limit 3";
    $ResExmType=fexecute($SqlExmType);
    while($GetExmType=farray_fetch($ResExmType))
    {
        extract($GetExmType);
        ?>
        <input type="checkbox" name="ArrExmType[]" id="<? echo $CdCode; ?>" value="<? echo $CdCode; ?>"> <? echo $CdDesc; ?></br>
        <?
    }
}

elseif($_GET['spcl_value']=='ShowList')
{
    $ValidArray=['ThfMarks','ThfEsCount'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val(""); </script><?
    }

    ?><script>$("#abc").show();</script><?
    include("ExaminationSessionTbl.php");
}

elseif($_GET['spcl_value']=='ShowOrdinance'){
    ?><script>$("#abc").show();</script><?
    $Data=json_decode(base64_decode($_REQUEST['del_id']));

    $Counter=0;
    foreach($Data as $OrdIndex => $SingleOrdinance){
        $OrdinanceCode[++$Counter]= $Counter.". ".$SingleOrdinance->OrdName." : ".$SingleOrdinance->OrdinanceShortDesc;
    }

    new_alert('fa fa-check', 'Information', "Ordinance Assigned => <br> ".implode(' <br> ',$OrdinanceCode), 'Green', 'close','','','');
    exit();
}

elseif($_GET['spcl_value']=='AdditionalInfo'){
    ?><script>$("#abc").show();</script><?
    $EmId=base64_decode($_REQUEST['del_id']);
    $ExmSrNo=GetExmSrNo($ExmId);

    $SqlMarksDashboard="select ExmId as GetRecentExmId from CtMarksDashSeq where ExmSrNo<='$ExmSrNo' and EmId='$EmId' order by Id desc limit 1";
    $ResMarksDashboard=fexecute($SqlMarksDashboard);
    $GetMarksDashboard=farray_fetch($ResMarksDashboard);
    if($GetMarksDashboard){
        extract($GetMarksDashboard);
        $MarksDashboardConfiguredAt=GetSnName(GetSnNoFromExmId($GetRecentExmId))." - ".GetExmName($GetRecentExmId);
    }else{
        $MarksDashboardConfiguredAt="NA";
    }

    $SqlGroupMaster="select ExmId as GetRecentExmId from CtGroupMaster where ExmSrNo<='$ExmSrNo' and EmId='$EmId' and EntryStat=1 order by Id desc limit 1";
    $ResGroupMaster=fexecute($SqlGroupMaster);
    $GetGroupMaster=farray_fetch($ResGroupMaster);
    if($GetGroupMaster){
        extract($GetGroupMaster);
        $GroupMasterConfig=GetSnName(GetSnNoFromExmId($GetRecentExmId))." - ".GetExmName($GetRecentExmId);
    }else{
        $GroupMasterConfig="NA";
    }

    $GetCoLvl=get_val("select CfLevelId from Courses where CfCoId='$sel_course' limit 1","CfLevelId");
    $sel_branch=get_val("select CfBrId from Exams where EmId='$EmId' limit 1","CfBrId");
    $SelOrdinanceMaster="select ExmId as OrdinanceExmId from OrdinanceAssign where ExmSrNo<='$ExmSrNo' and MasterId='|$sel_faculty|$GetCoLvl|$sel_course|$sel_branch|$EmId|' and OrAsStat='1' and EntryStat='E' order by OrAsId desc limit 1";
    $ResOrdinanceMaster=fexecute($SelOrdinanceMaster);
    $GetOrdinanceMaster=farray_fetch($ResOrdinanceMaster);
    if($GetOrdinanceMaster){
        extract($GetOrdinanceMaster);
        $OrdinanceMasterConfig=GetSnName(GetSnNoFromExmId($OrdinanceExmId))." - ".GetExmName($OrdinanceExmId);
    }else{
        $OrdinanceMasterConfig="NA";
    }

    $SqlGroupMaster="select SnNo as MarkSheetSnNo, ExmId as MarkSheetSnSrNo from AssignMarkSheet where ExmSrNo<='$ExmSrNo' and EmId='$EmId' and EntryStat=1 order by Id desc limit 1";
    $ResGroupMaster=fexecute($SqlGroupMaster);
    $GetGroupMaster=farray_fetch($ResGroupMaster);
    if($GetGroupMaster){
        extract($GetGroupMaster);
        $MarksStateMasterConfig=GetSnName($MarkSheetSnNo)." - ".GetExmName($MarkSheetSnSrNo);
    }else{
        $MarksStateMasterConfig="NA";
    }

    $SqlElgRule="select SnNo as ElgRuleSnNo, ExmId as ElgRuleExmId from CtExmElgMaster where ExmSrNo<='$ExmSrNo' and EmId='$EmId' and WrkFlwId='$WrkFlwId'  and EntryStat='1' order by Id desc limit 1";
    $ResElgRule=fexecute($SqlElgRule);
    $GetElgRule=farray_fetch($ResElgRule);
    if($GetElgRule){
        extract($GetElgRule);
        $ElgRuleMasterConfig=GetSnName($ElgRuleSnNo)." - ".GetExmName($ElgRuleExmId);
    }else{
        $ElgRuleMasterConfig="NA";
    }

    $ArrOfGradePointMaster=GradePointMaster($sel_faculty,$sel_course,$sel_branch,$EmId);
    $RecentGradeExmId=$ArrOfGradePointMaster[0]['ExmId'];
    $RecentGradeSnNo=$ArrOfGradePointMaster[0]['SnNo'];
    $GradeConfiguredAt=GetSnName($RecentGradeSnNo)." - ".GetExmName($RecentGradeExmId);

    $ActivityDetails="<b>Marks Dashboard :</b> ".$MarksDashboardConfiguredAt."<br><br>";
    $ActivityDetails=$ActivityDetails."<b>Eligibility Rule Master :</b> ".$ElgRuleMasterConfig."<br><br>";
    $ActivityDetails=$ActivityDetails."<b>Group Master :</b> ".$GroupMasterConfig."<br><br>";
    $ActivityDetails=$ActivityDetails."<b>Grace Master :</b> ".$OrdinanceMasterConfig."<br><br>";
    $ActivityDetails=$ActivityDetails."<b>Mark Statement :</b> ".$MarksStateMasterConfig."<br><br>";;
    $ActivityDetails=$ActivityDetails."<b>Grade Point Master :</b> ".$GradeConfiguredAt;
    

    new_alert('fa fa-check', 'Information', $ActivityDetails, 'Green', 'close','','','');
    exit();
}

elseif($_GET['spcl_value']=='PendingActivity'){
    ?><script>$("#abc").show();</script><?
    $EmId=base64_decode($_REQUEST['del_id']);
    $ExmSrNo=GetExmSrNo($ExmId);
    $CountOfTotalAdmForm=0;
    $CountOfAdmFormFilled=0;
    $CountOfAdmFormNotFilled=0;
    $SqlAdmsnForm="Select RgNo, FormStat from CtStuWrkFlwElgMaster where ExmId=$ExmId and EmId=$EmId and WrkFlwId=2 and ElgStat=1";
    $ResAdmsnForm=fexecute($SqlAdmsnForm);
    while($GetAdmsnForm=farray_fetch($ResAdmsnForm)){
        extract($GetAdmsnForm);

        $CountOfTotalAdmForm++;
        if($FormStat==1){
            $CountOfAdmFormFilled++;
        }

        if($FormStat==0){
            $CountOfAdmFormNotFilled++;
        }

        $ArrOfRgNo[]=$RgNo;
    }

    $SqlExaminationMaster="select ExmId as AExmId, ExmSrNo as AExmSrNo from CtDefExam where ExmSrNo<=$ExmSrNo";
    $ResExaminationMaster=fexecute($SqlExaminationMaster);
    while($GetExaminationMaster=farray_fetch($ResExaminationMaster)){
        extract($GetExaminationMaster);
        $ArrOfExmId[$AExmSrNo]=$AExmId;
    }
    
    $CountOfExamFormApproved=0;
    $SqlCtAdmsnForm="select EfApprovStat from CtAdmsnForm where RgNo IN ( '" . implode($ArrOfRgNo, "', '") . "' ) and EmId=$EmId and ExmSrNo<=$ExmSrNo";
    $ResCtAdmsnForm=fexecute($SqlCtAdmsnForm);
    while($GetCtAdmsnForm=farray_fetch($ResCtAdmsnForm)){
        extract($GetCtAdmsnForm);

        $InsideCounter=0;
        for($Counter=$ExmSrNo; $Counter>0; $Counter--){
            $MyExmId=$ArrOfExmId[$Counter];
            $MatchVal="|".$MyExmId."=>1|";
            if(strpos($EfApprovStat,$MatchVal) !== false and $InsideCounter==0){
                $CountOfExamFormApproved++;
                $InsideCounter=1;
            }
        }
    }

    $CountOfTotalExamForm=0;
    $CountOfExmFormFilled=0;
    $CountOfExmFormNotFilled=0;
    $SqlExmForm="Select FormStat from CtStuWrkFlwElgMaster where ExmId=$ExmId and EmId=$EmId and WrkFlwId=3 and ElgStat=1";
    $ResExmForm=fexecute($SqlExmForm);
    while($GetExmForm=farray_fetch($ResExmForm)){
        extract($GetExmForm);

        $CountOfTotalExamForm++;
        if($FormStat==1){
            $CountOfExmFormFilled++;
        }

        if($FormStat==0){
            $CountOfExmFormNotFilled++;
        }
    }

    $CountOfTotalAdmitCard=0;
    $CountOfAdmitCardFilled=0;
    $CountOfAdmitCardNotFilled=0;
    $SqlAdmitCard="Select FormStat from CtStuWrkFlwElgMaster where ExmId=$ExmId and EmId=$EmId and WrkFlwId=5 and ElgStat=1";
    $ResAdmitCard=fexecute($SqlAdmitCard);
    while($GetAdmitCard=farray_fetch($ResAdmitCard)){
        extract($GetAdmitCard);

        $CountOfTotalAdmitCard++;
        if($FormStat==1){
            $CountOfAdmitCardFilled++;
        }

        if($FormStat==0){
            $CountOfAdmitCardNotFilled++;
        }
    }

    $CountOfRollNoPending=0;
    $CountOfPaymentPending=0;
    $CountOfPaymentDone=0;
    $CountOfPaymentApproved=0;
    $CountOfHallticketApprovalPending=0;
    $CountOfHallticketNotApproved=0;
    $CountOfHallticketApproved=0;
    $CountOfResProPending=0;
    $CountOfResProDone=0;

    $SqlExamFormFees="select EfRollNo, EfHallTkt, EfPayStat, ResProStat from ExamForms where ExmId=$ExmId and EfEmId=$EmId";
    $ResExamFormFees=fexecute($SqlExamFormFees);
    while($GetExamFormFees=farray_fetch($ResExamFormFees)){
        extract($GetExamFormFees);
        
        if($EfRollNo==''){
            $CountOfRollNoPending++;
        }

        if($EfPayStat=='N'){
            $CountOfPaymentPending++;
        }

        if($EfPayStat=='S' or $EfPayStat=='E'){
            $CountOfPaymentDone++;
        }

        if($EfPayStat=='E'){
            $CountOfPaymentApproved++;
        }

        if($EfHallTkt==0){
            $CountOfHallticketNotApproved++;
        }

        if($EfHallTkt==-1){
            $CountOfHallticketApprovalPending++;
        }

        if($EfHallTkt==1){
            $CountOfHallticketApproved++;
        }

        if($ResProStat==0 and $EfPayStat=='E'){
            $CountOfResProPending++;
        }

        if($ResProStat==1 and $EfPayStat=='E'){
            $CountOfResProDone++;
        }
    }

    $ActivityDetails="Admission Forms Generated : <b>".$CountOfTotalAdmForm."</b><br> Admission Forms Filled : <b>".$CountOfAdmFormFilled."</b><br> Admission Forms Filling Pending : <b>".$CountOfAdmFormNotFilled."</b><br> Exam Form Generation Approved : <b>".$CountOfExamFormApproved."</b><br><br>Exam Forms Generated : <b>".$CountOfTotalExamForm."</b><br> Exam Forms Filled : <b>".$CountOfExmFormFilled."</b><br> Exam Forms Filling Pending : <b>".$CountOfExmFormNotFilled."</b><br><br> Payment Pending : <b>".$CountOfPaymentPending."</b><br> Payment Completed : <b>".$CountOfPaymentDone."</b><br>Payment Approved : <b>".$CountOfPaymentApproved."</b><br><br>Hallticket Approved : <b>".$CountOfHallticketApproved."</b><br>Hallticket Approval Rejected : <b>".$CountOfHallticketNotApproved."</b><br>Hallticket Approval Pending : <b>".$CountOfHallticketApprovalPending."</b><br> Roll No Generation Pending : <b>".$CountOfRollNoPending."</b><br><br> Hall Tickets Generated : <b>".$CountOfTotalAdmitCard."</b><br> Hall Tickets Downloaded : <b>".$CountOfAdmitCardFilled."</b><br> Hall Tickets Download Pending : <b>".$CountOfAdmitCardNotFilled."</b><br><br> Result Processed : <b>".$CountOfResProDone."</b><br> Result Processing Pending : <b>".$CountOfResProPending."</b>";

    new_alert('fa fa-check', 'Information', $ActivityDetails, 'Green', 'close','','','');
    exit();
}
?>
<script type="text/javascript">
    $(".chosen").chosen();
</script>