<?
if($WrkFlwId=='2')
{
    ProEligibleStud($WrkFlwId,'1',$sel_session, $ExmId, $sel_course, $sel_branch, $EmId, $EmId, $sel_college, $ByPassRgNo);
    //KT Students for admission
	if(in_array('X',$ArrOfExamType)){
		GetKtStud($sel_session, $ExmId, $EmId, $WrkFlwId, $sel_college, $ByPassRgNo);
	}
}

if(in_array('RM',$ArrOfExamType)){
    GetRemedialCandidate($sel_session, $ExmId, $EmId, $WrkFlwId, $sel_college, $ByPassRgNo);
}

unset($ByPassRgNo);
$CondCgId="";
if($sel_college!='')
{
    $CondCgId=" and CgId='$sel_college'";
}

$SqlAlreadyElgRgNo="select distinct(RgNo) from CtStuWrkFlwElgMaster where WrkFlwId='$WrkFlwId' and ExmId='$ExmId' and EmId='$EmId' and ElgStat='1' $CondCgId";
$ResAlreadyElgRgNo=fexecute($SqlAlreadyElgRgNo);
while($GetAlreadyElgRgNo=farray_fetch($ResAlreadyElgRgNo))
{
    $ByPassRgNo[]=$GetAlreadyElgRgNo['RgNo'];
}

if(!in_array('RM',$ArrOfExamType)){
    foreach($ElgCondArray as $index => $value)
    {
        $CondId=$value['CondId'];
        $EmId=$value['EmId'];
        $EmSrNo=$value['EmSrNo'];
        
        $CondValue=$value['CondValue'];
        $CondCriteria=$value['CondCriteria'];
        unset($Data);
        
        unset($ArrOfCondEmId);
        unset($ArrOfCondEmSrNo);
        if($CondId=='11' or $CondId=='13' or $CondId=='14')
        {
            $PipeCondEmId=$value['CondEmId'];
            $PipeCondEmSrNo=$value['CondEmSrNo'];
    
            $ArrOfCondEmId=array_filter(explode("|",$CondEmId));
            $ArrOfCondEmSrNo=array_filter(explode("|",$CondEmSrNo));
    
            $CondEmSrNo=max($ArrOfCondEmSrNo);
            $IndexOfMaxEmSrNo=array_search($CondEmSrNo,$ArrOfCondEmSrNo);
            $CondEmId=$ArrOfCondEmId[$IndexOfMaxEmSrNo];
        }
        else 
        {
            $CondEmId=$value['CondEmId'];
            $CondEmSrNo=$value['CondEmSrNo'];
        }
        
        //to fetch the students at different workflows
        if($WrkFlwId=='2' and in_array('R',$ArrOfExamType))
        {
            $Data=StudForAdmsn($sel_session,$ExmId,$ExmSrNo,$CondEmId,$sel_college,$ByPassRgNo,$EmId);
        }
        elseif($WrkFlwId=='3')
        {
            $Data=AdmsnElgStud($sel_session,$EmId,'',$ExmId,$sel_college,$WrkFlwId,$ByPassRgNo);
        }
        elseif($WrkFlwId=='5')
        {
            $Data=AdmsnElgStud($sel_session,$EmId,'',$ExmId,$sel_college,$WrkFlwId,$ByPassRgNo);
        }
        //to bypass the previous examination conditions of lateral students...
        foreach($Data as $SingleValue)
        {
            $CgId=$SingleValue['CgId'];
            $FormNo=$SingleValue['FormNo'];
            $LatRgNo=$SingleValue['RgNo'];
            $AfId=$SingleValue['AfId'];
            $AdmEsId=$SingleValue['AdmEsId'];
            $CountOfData=$SingleValue['Count'];
            $AdmEsIdArray=array_filter(explode("|",$AdmEsId));
    
            $LatEmId=get_val("select EmId from icrregnforms where RgNo='$LatRgNo' and Cate='L' limit 1","EmId");
            $LatEmSrNo=GetEmSrNo($LatEmId);
            if($LatEmSrNo > $CondEmSrNo)
            {
                $ElgStat='1';
                $SaveSub=get_val("select AdmEsId from CtAdmsnForm where RgNo='$LatRgNo' and EmId='$EmId' limit 1","AdmEsId");
                $ElgId=GetInsStudCndElgParent($WrkFlwId, $sel_session, $ExmId, $EmId, '0');
                InsStudCndElgChild($ElgId, $CondId, $CgId, $AfId, $EfId, $LatRgNo, $ElgStat,$SaveSub);
            }
        }
    
        // eligible students
        if($CondId=='1')
        {
            //ProEligibleStud($WrkFlwId,'1',$sel_session, $ExmId, $sel_course, $sel_branch, $EmId, $EmId, $sel_college);
        }
        //Attendance Criteria
        elseif($CondId=='2')
        {
            $NotAllowedRgNo1=AttendElgbleStud($sel_session,$EmId,$Data,$WrkFlwId,$ExmId,$CondEmId,$EmSrNo,$CondEmSrNo);
        }
        //ATKT Criteria
        elseif($CondId=='3')
        {
            AtktElgStud($WrkFlwId,$CondId,$sel_session, $ExmId, $sel_course, $sel_branch, $EmId, $CondEmId, $CondCriteria, $CondValue, $Data, $CondEmSrNo);
        }
        //Internal Assesment
        elseif($CondId=='4')
        {
            $NotAllowedRgNo2=IAElgStud($sel_session,$EmId,$Data,$WrkFlwId,$ExmId,$CondEmId,$EmSrNo,$CondEmSrNo);
        }
        //Hallticket Approval
        elseif($CondId=='7')
        {
            AllowForHalTktElg($sel_session,$EmId,$Data,$WrkFlwId,$ExmId,$CondEmId);
        }
        //Tution Fees Approval
        elseif($CondId=='8')
        {
            TutionFeesApproval($sel_session,$EmId,$Data,$WrkFlwId,$ExmId,$CondEmId);
        }
        //Thesis Approval
        elseif($CondId=='9')
        {
            ThesisApproval($sel_session,$EmId,$Data,$WrkFlwId,$ExmId,$CondEmId);
        }
        //Eligibility on the basis of passing duration of previous examination
        elseif($CondId=='10')
        {
            PassExmDuration($WrkFlwId,$CondId,$sel_session, $ExmId, $sel_course, $sel_branch, $EmId, $CondEmId, $CondCriteria, $CondValue,$Data);
        }
        //Multiple exam based ATKT criteria
        elseif($CondId=='11')
        {
            MultiExmAtktElgStud($WrkFlwId, $CondId, $sel_session, $ExmId, $ExmSrNo, $EmId, $PipeCondEmId, $CondCriteria, $CondValue, $Data, $PipeCondEmSrNo);
        }
        //Eligibility on the basis of exam form generation approval
        elseif($CondId=='12')
        {
            PreExamFormApproval($sel_session,$EmId,$Data,$WrkFlwId,$ExmId,$CondEmId);
        }
        //Head level ATKT criteria
        elseif($CondId=='13')
        {
            HeadLvlAtktElgStud($WrkFlwId, $CondId, $sel_session, $ExmId, $ExmSrNo, $EmId, $PipeCondEmId, $CondCriteria, $CondValue, $Data, $PipeCondEmSrNo);
        }
        //Combined Credit Criteria
        elseif($CondId=='14')
        {
            // echo '<br> Workflw id -> '.$WrkFlwId.'<br> Condi Id -> '.$CondId.'<br> session -> '.$sel_session.'<br> Examination -> '.$ExmId.'<br> Examination Sr -> '.$ExmSrNo.'<br> Exam Id -> '.$EmId.'<br> pipe em ids -> '.$PipeCondEmId.'<br> condi criteria -> '.$CondCriteria.'<br> condi val -> '.$CondValue.'<br> Data -> '.$Data.'<br> Pipe em sr no->'.$PipeCondEmSrNo;
            // echo "<pre>"; print_r($Data);
            // exit;
            CombinedCreditCriteria($WrkFlwId, $CondId, $sel_session, $ExmId, $ExmSrNo, $EmId, $PipeCondEmId, $CondCriteria, $CondValue, $Data, $PipeCondEmSrNo);
        }
    }
    
    if(sizeof($ElgCondArray)==0 and $WrkFlwId=='2'){ $Data=GetIcrRegnForms($sel_session,$EmId,'0',$sel_college,$ByPassRgNo); } //bring students from icrregnforms for EmSrNo=1 and lateral students
    if(sizeof($ElgCondArray)==0 and $WrkFlwId=='3'){ $Data=AdmsnElgStud($sel_session,$EmId,'',$ExmId,$sel_college,$ByPassRgNo); } 
    elseif(sizeof($ElgCondArray)==0 and $WrkFlwId=='5'){ $Data=ExmFormElgStud($sel_session,$ExmId,$EmId,$sel_college,$ByPassRgNo); } //bring data from examforms table 
    
    FinalElgStud($WrkFlwId, $sel_session, $ExmId, $EmId, $Data);
}
?>
