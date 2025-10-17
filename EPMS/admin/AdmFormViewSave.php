<?
session_start();
$login_id=$_SESSION['login_id'];
$sturoleid=$_SESSION['sturoleid'];
require_once("../shared/shared_files.php");
extract($_POST);
$WrkFlwId="2";

if($_REQUEST['spcl_value']=='SaveAdmForm')
{
    $WrkFlwElgStud=GetWrkFlwElgStud($ElgId, "1");
    foreach($WrkFlwElgStud as $Index => $Value)
    {
        $SnNo=$Value['SnNo'];
        $ExmId=$Value['ExmId'];
        $EmId=$Value['EmId'];
        $CgId=$Value['CgId'];
        $RgNo=$Value['RgNo'];
    }
	
	if(SESSION_CALENDAR=="True")
	{
		$SnDtType=DataEntryStat($ExmId, $EmId, "1", $CurrentDate, $ExtraParam, "1", "Admission Form Filling Date Is Closed...!");
		if($SnDtType=="")
		{
			new_alert('fa fa-warning', 'WARNING', 'Admission Form Filling Date Is Closed...!', 'Red', 'close', 'AdmFormList.php');
			exit();
		}
	}
    
    $CfCmpGrpCnt=get_val("select CfCmpGrpCnt from Exams where EmId='$EmId' and EntryStat='1' limit 1","CfCmpGrpCnt");
    
    $SqlEditMode="select EsIdIf, EsIdMust, EsIdCant from ExamSubOffer where EmIdIf='$EmId' and EmIdThen='$EmId' and IsActive='1'";
    $ResEditMode=fexecute($SqlEditMode);
    while($GetEditMode=farray_fetch($ResEditMode))
    {
        extract($GetEditMode);
        $ArrExamSubOfferEsIdAuto[]=$EsIdIf;
        $ArrExamSubOfferEsIdMust[]=$EsIdMust;
        $ArrExamSubOfferEsIdCant[]=$EsIdCant;
    }

    unset($ArrFinalEsIdSave);
    unset($ArrOpCodeSelected);
    unset($FinArrOfOpCode);
    foreach($ArrOpCode as $SingleIndex => $SingleOpCode)
    {
        $SingleOpCode;
        $SingleOpCodeMin=$ArrOpMin[$SingleIndex];
        $SingleOpCodeMax=$ArrOpMax[$SingleIndex];
        $ArrEsId="Arr".$SingleOpCode."EsId";
        
        unset($ArrFinalEsId);
        foreach($$ArrEsId as $EsKey => $EsId)
        {
            $CbEsIdVal="CB_".$SingleOpCode."_".$EsId;
            if($$CbEsIdVal=="Y")
            {
                $ArrOpCodeSelected[]=$SingleOpCode;
                $ArrFinalEsIdSave[]=$EsId;
                $ArrFinalEsId[]=$EsId;
            }
        }
    }

    if(sizeof(array_unique($ArrOpCodeSelected))>$CfCmpGrpCnt)
    {
        new_alert('fa fa-warning', 'WARNING', 'Only '.$CfCmpGrpCnt.' Groups Are Compulsory For Selection...!', 'Red', 'close');
        exit();
    }
    elseif(sizeof(array_unique($ArrOpCodeSelected))<$CfCmpGrpCnt)
    {
        new_alert('fa fa-warning', 'WARNING', 'Please Select Atleast '.$CfCmpGrpCnt.' Groups...!', 'Red', 'close');
        exit();
    }
    elseif(sizeof($ArrFinalEsIdSave)!=sizeof(array_unique($ArrFinalEsIdSave)))
    {
        new_alert('fa fa-warning', 'WARNING', 'Please Select Distinct Subjects Only', 'Red', 'close');
        exit();
    }

    $FinArrOfOpCode=array_unique($ArrOpCodeSelected);

    unset($ArrFinalEsIdSave);
    unset($ArrOpCodeSelected);
    unset($ArrFinalMustCantChooseComb);
    foreach($ArrOpCode as $SingleIndex => $SingleOpCode)
    {
        if(in_array($SingleOpCode,$FinArrOfOpCode))
        {
            $SingleOpCode;
            $SingleOpCodeMin=$ArrOpMin[$SingleIndex];
            $SingleOpCodeMax=$ArrOpMax[$SingleIndex];
            $ArrEsId="Arr".$SingleOpCode."EsId";
            
            unset($ArrFinalEsId);
            foreach($$ArrEsId as $EsKey => $EsId)
            {
                $CbEsIdVal="CB_".$SingleOpCode."_".$EsId;
                if($$CbEsIdVal=="Y")
                {
                    $ArrOpCodeSelected[]=$SingleOpCode;
                    $ArrFinalEsIdSave[]=$EsId;
                    $ArrFinalEsId[]=$EsId;
                    $ArrFinalMustCantChooseComb[]=$SingleOpCode."-".$EsId;
                }
            }

            if(sizeof($ArrFinalEsId)!=$SingleOpCodeMin)
            {
                new_alert('fa fa-warning', 'WARNING', 'Please Select Exact '.$SingleOpCodeMin.' Subjects For Elective Group - '.$ArrOpGrpCode[$SingleIndex].'...!', 'Red', 'close');
                exit();
            }
        }
    }

    //this code is written to validate must and cant choose subject selection
    if(sizeof($ArrExamSubOfferEsIdAuto)>0)
    {
        foreach($ArrFinalEsIdSave as $OfferIndex => $OfferSingleEsIdSave)
        {
            $OfferSingleOpCodeSave=$ArrOpCodeSelected[$OfferIndex]; //option code of selected subject
            $LookUpFor=$OfferSingleOpCodeSave."-".$OfferSingleEsIdSave; //lookup combination 
            if(in_array($LookUpFor,$ArrExamSubOfferEsIdAuto))
            {
                unset($ArrOfMustSelectSubjects);
                unset($ArrOfCantSelectSubjects);
                $IndexOfLookUpFor=array_search($LookUpFor,$ArrExamSubOfferEsIdAuto); //index of selected subject in must & cant enter data master to fetch the data
                $ArrOfMustSelectSubjects=array_filter(explode("|",$ArrExamSubOfferEsIdMust[$IndexOfLookUpFor])); //array of must choose subjects for selected subject
                $ArrOfCantSelectSubjects=array_filter(explode("|",$ArrExamSubOfferEsIdCant[$IndexOfLookUpFor])); //array of cant choose subjects for selected subject
                
                //code to check whether student have selected must subjects or not?
                foreach($ArrOfMustSelectSubjects as $SingleMustSubject)
                {
                    $ArrOfMustChooseComb=explode('-',$SingleMustSubject);
                    $MustSelectOpCode=$ArrOfMustChooseComb[0];
                    $MustSelectEsId=$ArrOfMustChooseComb[1];
                    if(!in_array($SingleMustSubject,$ArrFinalMustCantChooseComb) and in_array($MustSelectOpCode,$ArrOpCodeSelected))
                    {
                        $SelectedSubjectName=$SubMasterEsNm[array_search($OfferSingleEsIdSave,$SubMasterEsId)];
                        $MustSelectSubjectName=$SubMasterEsNm[array_search($MustSelectEsId,$SubMasterEsId)];

                        new_alert('fa fa-warning', 'WARNING', 'Dear User, <br>Selection of <font color="red"><u>'.$MustSelectSubjectName.'</u></font> subject is compulosry with <font color="red"><u>'.$SelectedSubjectName.'</u></font> subject...!', 'Red', 'close');
                        exit();
                    }
                }
                
                //code to check whether student have selected cant choose subject or not?
                foreach($ArrOfCantSelectSubjects as $SingleCantSubject)
                {
                    $ArrOfCantChooseComb=explode('-',$SingleCantSubject);
                    $CantSelectOpCode=$ArrOfCantChooseComb[0];
                    $CantSelectEsId=$ArrOfCantChooseComb[1];
                    if(in_array($SingleCantSubject,$ArrFinalMustCantChooseComb) and in_array($CantSelectOpCode,$ArrOpCodeSelected))
                    {
                        $SelectedSubjectName=$SubMasterEsNm[array_search($OfferSingleEsIdSave,$SubMasterEsId)];
                        $MustSelectSubjectName=$SubMasterEsNm[array_search($CantSelectEsId,$SubMasterEsId)];

                        new_alert('fa fa-warning', 'WARNING', 'Dear User, <br>Selection of <font color="red"><u>'.$MustSelectSubjectName.'</u></font> subject is not allowed  with <font color="red"><u>'.$SelectedSubjectName.'</u></font> subject...!', 'Red', 'close');
                        exit();
                    }
                }
            }
        }
    }
    
    foreach($CompGroupCode as $CompIndex => $SingleComp)
    {
        if(in_array($SingleComp,$FinArrOfOpCode))
        {
            $ArrCompEsId[]=$CompGroupEsId[$CompIndex];
            $ArrCompOpCode[]=$SingleComp;
        }
    }

    if(!empty($ArrFinalEsIdSave) and !empty($ArrElgEsId))
    {
        $ArrElgEsId=array_merge($ArrElgEsId,$ArrFinalEsIdSave);
        $ArrElgEsIdOp=array_merge($ArrElgEsIdOp,$ArrOpCodeSelected);
    }
    elseif(!empty($ArrFinalEsIdSave) and empty($ArrElgEsId)){
        $ArrElgEsId=$ArrFinalEsIdSave;
        $ArrElgEsIdOp=$ArrOpCodeSelected;
    }

    if(!empty($ArrCompEsId))
    {
        $ArrElgEsId=array_merge($ArrElgEsId,$ArrCompEsId);
        $ArrElgEsIdOp=array_merge($ArrElgEsIdOp,$ArrCompOpCode);
    }
    
    $AdmEsId="|";
    $AtndEsId="|";
    $ExmEsId="|";
    $StuAcadOpCode="|";
    foreach($ArrElgEsId as $Index => $EsId)
    {
        $AdmEsId=$AdmEsId."".$EsId."|";
        $AtndEsId=$AtndEsId."".$EsId."|";
        $ExmEsId=$ExmEsId."".$EsId."|";
        $StuAcadOpCode=$StuAcadOpCode."".$ArrElgEsIdOp[$Index]."|";
    }
    
    $CheckTitle=get_val("select EsTitleId from ExamSubTitle where EsEmId='$EmId' and EsTitleStat='1' limit 1","EsTitleId");
    $EntryFlag="E";
    
    $CtAdmsnForm=InsertAdmsnForm($SnNo, $ExmId, $CgId, $EmId, $RgNo, $AdmEsId, $AtndEsId, $ExmEsId, $EntryFlag, $CurrentTime, $login_id, $StuAcadOpCode);
    
    if($CtAdmsnForm=="Duplicate")
    {
        new_alert('fa fa-warning', 'WARNING', 'You Have Already Filled Your Admission Form Details...!', 'Red', 'close', 'AdmFormList.php');
        exit();
    }
    elseif($CtAdmsnForm=="True" and $CheckTitle=='')
    {
        new_alert('fa fa-check', 'SUCCESS', 'Admission Form Details Saved Successfully...!', 'Green', 'close', 'AdmFormList.php');
        exit();
    }
    elseif($CtAdmsnForm=="True" and $CheckTitle!='')
    {
        $AHref1="AdmFormTitleList.php?A=".base64_encode($ElgId)."";
        new_alert('fa fa-check', 'SUCCESS', 'Admission Form Details Saved Successfully. Please Select Title / Syllabus To Proceed Ahead...!', 'Green', 'close', $AHref1);
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Save Admission Form Details...!', 'Red', 'close', 'AdmFormList.php');
        exit();
    }
}
?>