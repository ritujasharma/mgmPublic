<?
require_once("../shared/shared_files.php");
extract($_POST);
$login_id=$_SESSION['login_id'];
$UsrRoleId=$_SESSION['UsrRoleId'];
$ApprovMode=$_SESSION['ApprovMode'];
$CgId=$_SESSION['CgId'];
$StuWrkFlwMode=$_SESSION['StuWrkFlwMode'];
$AdmModeId=$_SESSION['AdmModeId'];
$SpclId=$_REQUEST['del_id'];
$SpclValue=$_REQUEST['spcl_value'];

if($StuAcadCgId=='')
{
    $StuAcadCgId=$_SESSION['CgId'];
}

$ArrForSInjection=[$EntryRemark];
$ArrForSInjectionMsg=['Remark'];
SqlInjectionChk($ArrForSInjection,$ArrForSInjectionMsg);
if($StuSnNo=='')
{
    $StuSnNo=$sel_session;
}
if($SpclValue=='SaveDocDetails')
{
    // POST Arrays document id,name,compulsory or not
    foreach ($ArrAllDocId as $Dkey => $Dval) {
        
        if ($ArrDocComp[$Dkey] == 1) {
            $CompDoc[$Dval] = $Dval;
            $CompDocName[$Dval] = $ArrAllDocName[$Dkey];
        }
    }
    // echo "<pre>"; print_r($CompDocName);print_r($ArrAllDocId); exit;
    // Check if all compulsory doc is uploaded
    foreach($CompDoc as $DocKey => $DocId)
    {

        $ChkUploaded = get_val("SELECT StuFileName FROM TabStuDocument where StuId='$StuId' AND StuFileDocId='$DocId' AND StuUniqId='$StuUniqId' AND StuStat='1'","StuFileName");

        // if upload type is set to checkbox
        if ($UploadType == 2) 
        {
            $Document1 = $_POST['Doc'.$DocId];
        }
        else
        {
            $Document1=$_FILES['Doc'.$DocId]['name'];
        }
        // if(empty($Document1))
        if(empty($ChkUploaded) && ($Document1 == ''))
        {
            if ($UploadType == 2) 
            {
                new_alert('fa fa-WARNING', 'Warning','Please Select '.$CompDocName[$DocKey].'', 'red', 'close','','','','');
                exit();
            }
            else
            {
                new_alert('fa fa-WARNING', 'Warning','Please Upload '.$CompDocName[$DocKey].'', 'red', 'close','','','','');
                exit();
            }
        }
    }
    // Check if all compulsory doc is uploaded

    if($StuUniqId!='')
    {
        if ($UploadType == 1)
        {
            $path="../uploads/".$StuUniqId;
            if(!file_exists($path))
            {
                mkdir($path,0777);
            }
        }
        
        $ArrImgExt = ['PNG','png','JPG','jpg','JPEG','jpeg','PDF','pdf'];
        $ArrAllowedFile = array("image/jpg","image/JPG","image/jpeg","image/png","image/JPEG","image/PNG","application/pdf","application/PDF");
        foreach($ArrAllDocId as $KDocId => $SingleDocId)
        {
            if ($UploadType == 1)
            {
                $LimitDocSize = 512000; // 500 kb
                $Document=$_FILES['Doc'.$SingleDocId]['name'];

                $DocumentSize = $_FILES['Doc'.$SingleDocId]["size"];
                if ($DocumentSize > $LimitDocSize) 
                {
                    new_alert('fa fa-WARNING', 'Warning','Please Upload '.$CompDocName[$SingleDocId].' Document Less Than 500 KB...!', 'red', 'close','','','','');
                    exit();
                }
            }
            else
            {
                $Document = $_POST['Doc'.$SingleDocId];
            }

            if($Document!="")
            {
                if ($UploadType == 1)
                {
                    $Ext=pathinfo($Document, PATHINFO_EXTENSION);
                    $AllowedFiles=implode(',', $ArrImgExt);
                    // if (!in_array($Ext, $ArrImgExt))
                    // {
                    //     new_alert('fa fa-warning', 'WARNING', 'Please Upload Only '.$AllowedFiles.' file...!', 'Red', 'close','','','','');
                    //     exit();
                    // }
                    
                    $DocumentTempLoc = $_FILES['Doc'.$SingleDocId]['tmp_name'];
                    $MimeTypeDoc = ChkFileExt($DocumentTempLoc,$ArrAllowedFile);
                    if ($MimeTypeDoc != '1' OR !in_array($Ext, $ArrImgExt))
                    {
                        $AlertAllowedImages=implode(',', $ArrImgExt);
                        new_alert('fa fa-warning', 'WARNING', 'Invalid File, Only '.$AlertAllowedImages.' File Formats Are Allowed...!', 'Red', 'close','','','','');
                        exit();
                    }

                    // 12-9-2020
                    if($Ext!='')
                    {
                        $FileName=$SingleDocId."_".$StuUniqId.".".$Ext;
                    }
                    else
                    {
                        $FileName='';
                    }
                    $FileNameFinal="../uploads/".$StuUniqId."/".$FileName;
                    move_uploaded_file($_FILES['Doc'.$SingleDocId]['tmp_name'], $FileNameFinal);

                    $StuFileName=$FileName;
                }
                else
                {
                    if (isset($Document) && $Document != '') 
                    {
                        $StuFileName = 1;
                    }
                    else
                    {
                        $StuFileName = 0; 
                    }
                }
                

                if(in_array($SingleDocId,$ArrStuFileDocIdUploaded))
                {
                    $Position=array_search($SingleDocId,$ArrStuFileDocIdUploaded);
                    $StuDocId=$ArrStuDocIdUploaded[$Position];
                    $SqlDocumentDetails="UPDATE `TabStuDocument` SET `StuFileName`='$StuFileName', `StuStat`='1', `EntryStat`='E', `EntryBy`='$login_id', `EntryTime`='$CurrentTime' WHERE `StuDocId`='$StuDocId' and StuId='$HidStuId' LIMIT 1";
                    $ResDocumentDetails=fexecute($SqlDocumentDetails);
                    $SuccessMessage="Student Document Uploaded Successfully...!";
                    $FailureMessage="Unable To Upload Student Document...!";
                }
                elseif(!in_array($SingleDocId,$ArrStuFileDocIdUploaded))
                {
                    $StuDocRmkH=$_REQUEST['HRmkTxt'.$SingleDocId];
                    $StuDocRmkBy=$_REQUEST['StuDocRmkBy'.$SingleDocId];
                    $ArrForSInjection=[$StuDocRmkH];
                    $ArrForSInjectionMsg=['Document Remark'];
                    SqlInjectionChk($ArrForSInjection,$ArrForSInjectionMsg);
                    $SqlDocumentDetails="INSERT INTO `TabStuDocument` (`StuUniqId`, `StuRgNo`, `StuFileDocId`, `StuFileName`, `StuDocRmk`, `StuDocRmkStat`, `StuDocRmkBy`, `StuStat`, `EntryStat`, `EntryBy`, `EntryTime`,`StuId`) VALUES ('$StuUniqId', '$StuRgNo', '$SingleDocId', '$StuFileName', '$StuDocRmkH', '$StuDocRmkStat', '$StuDocRmkBy', '1', 'E', '$login_id', '$CurrentTime','$HidStuId')";
                    $ResDocumentDetails=fexecute($SqlDocumentDetails);
                    $SuccessMessage="Student Document Uploaded Successfully...!";
                    $FailureMessage="Unable To Upload Student Document...!";
                }
            } 
        }
        if($ResDocumentDetails)
        {
            if($SpclId==1)
            {
                ?><script>
                    ajax_combo3("TabStudDocDetailsSave.php","#FormTabMenu","#DivResponse","",".body_overlay",'<? echo $NextTabDocDets; ?>');
                </script><?
            }
            ?><script>ajax_combo3("TabStudDocDetailsSave.php","#FormTabMenu","#DivDocTbl","",".body_overlay",'ShowDocTbl');</script><?
            ?><script>$('#BtnSubmitProf').show();</script><?
            new_alert('fa fa-check', 'Success', $SuccessMessage, 'Green', 'close','','','','');
            exit();
        }
    } //studid end
    else
    {
        ?><script>ajax_combo3("TabStudDocDetailsSave.php","#FormTabMenu","#DivDocTbl","",".body_overlay",'ShowDocTbl');</script><?
        new_alert('fa fa-warning', 'Warning', 'OOPS! Something Went Wrong...!', 'Red', 'close','','','','');
        exit();
    }
    ?><script>$('#BtnSubmitProf').show();</script><?
}
elseif($SpclValue=='ShowDocTbl')
{
    include("TabStudDocDetailsTbl.php");
}
elseif($SpclValue=='DelDoc')
{
    $StuFileName=get_val("select StuFileName from `TabStuDocument` where StuDocId='$SpclId' and StuId='$HidStuId' limit 1","StuFileName");
    $FileNameFinal="../uploads/".$StuUniqId."/".$StuFileName;
    $UpdTabStuDocument="UPDATE `TabStuDocument` SET `StuFileName`='', `StuStat`='0', `EntryStat`='E', `EntryBy`='$login_id', `EntryTime`='$CurrentTime' WHERE `StuDocId`='$SpclId' and StuId='$HidStuId' LIMIT 1";
    $ResUpdTabStuDocument=fexecute($UpdTabStuDocument);
    if($ResUpdTabStuDocument)
    {
        unlink($FileNameFinal);
        ?><script>ajax_combo3("TabStudDocDetailsSave.php","#FormTabMenu","#DivDocTbl","",".body_overlay",'ShowDocTbl');</script><?
        new_alert('fa fa-check', 'Success', 'Student Document Details Deleted Successfully...!', 'Green', 'close','','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'Warning', 'Unable To Delete Student Document Details...!', 'Red', 'close','','','','');
        exit();
    }
}

elseif($SpclValue=='SubmitProfile')
{
    $StuAcadEmSrNo=GetEmSrNo($StuAcadEmId);
    $ConditionCouElg="ElgCoSnNo='$sel_session' and AdmCoId='$StuAcadCoId' and AdmBrId='$StuAcadBrId' and AdmEmSrNo='$StuAcadEmSrNo' and ElgCoStat='1' and EntryStat='E' and ElgCoAdmMode like '%|$StuAdmMode|%' ";
    $SqlCoursesElg="select ElgCoGrpCode,ElgCoPId from `CoursesElg` where $ConditionCouElg  ";
    $ResCoursesElg=fexecute($SqlCoursesElg);
    $NumRowsCoursesElg=mysqli_num_rows($ResCoursesElg);
    if($NumRowsCoursesElg > 0 and SHOW_COURSE_FORMAT=='COMBO' and $StuWrkFlwMode=='2')
    {
        $StuQualName=get_val("select group_concat(StuQualName) as StuQualName  from TabStuQualification where StuUniqId='$StuUniqId' and StuStat='1' and StuId='$HidStuId'","StuQualName");
        $StuQualName=explode(',',$StuQualName);
        unset($ArrGrpCode); unset($ArrGrpWiseCOId);
        while($GetCoursesElg=farray_fetch($ResCoursesElg))
        {
            extract($GetCoursesElg);
            $ElgCoGrpCode=array_filter(explode('|',$ElgCoGrpCode));
            foreach($ElgCoGrpCode as $GrpCode)
            {
                $ArrGrpCode[]=$GrpCode;
                $ArrGrpWiseCOId[]=$ElgCoPId;
            }
        }
        foreach($StuQualName as $Qual)
        {
            if(!in_array($Qual,$ArrGrpWiseCOId))
            {
                new_alert('fa fa-warning', 'Warning', 'Please Enter Valid Qualification Details', 'Red', 'close',$Location,'','',''); exit();
            }
        }
        $UniqGroups=array_unique($ArrGrpCode);
        $QualificationFlag='';
        foreach($UniqGroups as $UniqG)
        {
            $ElgCoId='';
            foreach($ArrGrpCode as $Index =>$GrpCode)
            {
                if($UniqG==$GrpCode)
                {
                    $ElgCoId[]=$ArrGrpWiseCOId[$Index];
                }
            }
            $result=array_intersect($ElgCoId,$StuQualName);
            
            if(!empty($result))
            {
               if(count($ElgCoId)==count($result))
               {
                    $QualificationFlag=true;
               }
            }
        }
        if($QualificationFlag!=true)
        {
            new_alert('fa fa-warning', 'Warning', 'Please Enter all Qualification Details', 'Red', 'close',$Location,'','',''); exit();
        }
    }
   
   
    ?><script>$("#ChkStuMobNo").prop("readonly",true);</script><?
    ?><script>$("#ChkStuEmailId").prop("readonly",true);</script><?
    
    if($_SESSION['uniq_id']=='' AND $ApprovMode=='Approval')
    {
       
        foreach($ArrStuFileDocIdUploaded as $KFileDocId => $VFileDocId)
        {
            $StuDocId=$ArrStuDocIdUploaded[$KFileDocId];
            $UpdTabStuDocument="UPDATE `TabStuDocument` SET `StuDocRmk`='', `StuDocRmkStat`='0', `StuDocRmkBy`='', `EntryBy`='$login_id', `EntryTime`='$CurrentTime' WHERE `StuDocId`='$StuDocId' and StuId='$HidStuId' LIMIT 1";
            $ResUpdTabStuDocument=fexecute($UpdTabStuDocument);
        }
           GenerateStuAppNo($StuSnNo,$StuAcadEmId,$StuAcadCgId,$StuUniqId,$HidStuId);
           
            if($_SESSION['CgId']!=='')
            {
                $SnYear=GetSnName($StuSnNo);
                $GetUniCode=get_val("select UnivBoardCode from UnivBoardMaster where UnivBoardIsHome='1' limit 1","UnivBoardCode");
                $GetUniId=get_val("select UnivBoardDisId from UnivBoardMaster where UnivBoardIsHome='1' limit 1","UnivBoardDisId");
                $GetCoCode=get_val("select CoCode from Courses where CfCoId='$StuAcadCoId' limit 1","CoCode"); 
                
                GenerateEnrollNo($StuSnNo,$StuAcadEmId,$StuAcadCgId,$HidStuId,$StuUniqId,$StuAcadFacId,$GetCoCode,$StuAcadEmSrNo,$SnYear,$GetUniCode,$GetUniId);
               // GenerateEnrollNo($StuSnNo,$StuAcadEmId,$StuAcadCgId,$HidStuId); 
            }

        $SuccessMessage="Student Profile Approved Successfully...!";
        $ErrorMessage="Unable To Approve Student Profile...!";
        
        $RoleName=get_val("select role_description from RoleMaster where id='$UsrRoleAutoId' limit 1","role_description");
        //Format Of Text Message...
        $TextMessage=rawurlencode("Dear Candidate, Your Personal Profile Is Verified Successfully By ". $RoleName .". From: ". MSG_SENDER .".");
        
        //Format Of Email Message...
        $Subject="Personal Profile Verification";
        $EmailMessage=
        "Dear Candidate,

        Greetings From ". UNIVERSITY_TITLE .".
        Your Personal Profile Is Verified Successfully By ". $RoleName .".

        From,
        ". EMAIL_SENDER .".";
        
        if(STU_INTIMATE_PROF_STAT=='True')
        {
            TEXT_MSG($StuMobNo, $TextMessage);
            EMAIL_MSG($StuEmailId,$SenderEmail,$SenderName,$Subject,$EmailMessage,$Path,$FileName);
        }
    }
    elseif($_SESSION['uniq_id']!='' or $ApprovMode!='Approval')
    {
        $CheckQualDetails=get_val("select StuQualId from TabStuQualification where StuUniqId='$StuUniqId' and StuStat='1' and StuId='$HidStuId' limit 1","StuQualId");
        if($CheckQualDetails=='' and PARAM_CONFIG_MODE!='SEBA')
        {
            new_alert('fa fa-warning', 'Warning', 'Please Fill Educational / Qualification Details...!', 'Red', 'close','','','','');
            exit();
        }
        GenerateStuAppNo($StuSnNo,$StuAcadEmId,$StuAcadCgId,$StuUniqId,$HidStuId);
        
        if (PARAM_CONFIG_MODE=='KKH') 
        {
            // mamta generate enroll no for KKH when student submits his/her profile.
            $SnYear=GetSnName($StuSnNo);
            $GetCoCode=get_val("select CoCode from Courses where CfCoId='$StuAcadCoId' limit 1","CoCode");
            GenerateEnrollNo($StuSnNo,'','',$HidStuId,$StuUniqId,'',$GetCoCode,'',$SnYear,'','');
        }

        if(PARAM_CONFIG_MODE=='HBSU' AND $_SESSION['uniq_id']!='' AND $StuAdmMode=='2' AND $StuWrkFlwMode=='3')
        {
            $SuccessMessage="Thank you for your submitting your application, although your course selection and registration fee payment is still pending. Kindly revisit site on 28th July,2020 to select course and make payment. Only after fees payment, your application will be taken into consideration by University";
        }
        else
        {
            $SuccessMessage="Student Profile Submitted Successfully...!";
        }
        
        $ErrorMessage="Unable To Submit Student Profile...!";

        //Format Of Text Message...
        $TextMessage=rawurlencode("Dear Candidate, Your Personal Profile Is Submitted Successfully. From: ". MSG_SENDER .".");
        ?><script>$('.ApprovDisable').hide();</script><?
        ?><script>$('#BtnSubmitProf').hide();</script><?
        //if(PARAM_CONFIG_MODE=='HBSU' AND $_SESSION['uniq_id']!='' AND $StuAdmMode=='2' AND $StuWrkFlwMode=='3')
        //if($_SESSION['uniq_id']!='' AND $StuWrkFlwMode=='3' AND ($StuAdmMode=='2' OR $StuAdmMode=='3'))
        if($_SESSION['uniq_id']!='' AND $StuWrkFlwMode=='3')
        {
            $StuProfFilledStat = get_val("select EntryStat from TabStuPersonal where StuUniqId='$StuUniqId' and StuStat='1' limit 1","EntryStat");
    
            
            ?><script>$('#BtnProceed').attr('disabled',false);</script><?
           
        }
        //Format Of Email Message...
        $Subject="Personal Profile Submission";
        $EmailMessage=
        "Dear Candidate,

        Greetings From ". UNIVERSITY_TITLE .".
        Your Personal Profile Is Submitted Successfully.

        From,
        ". EMAIL_SENDER .".";
        
        if(STU_INTIMATE_PROF_SUBMIT=='True' AND PARAM_CONFIG_MODE!='HBSU')
        {
            TEXT_MSG($StuMobNo, $TextMessage);
            EMAIL_MSG($StuEmailId,$SenderEmail,$SenderName,$Subject,$EmailMessage,$Path,$FileName);
        }
    }

    if($_SESSION['uniq_id']=='')
    {
      // $CWrkFlwPId=get_val("select WrkFlwPId from CtWrkFlwProcess where WrkFlwOrder='2' and WrkFlwId='$WrkFlwId' limit 1","WrkFlwPId");]
       $CWrkFlwPId=get_val("select WrkFlwPId from CtWrkFlwProcess where WrkFlwRole='$UsrRoleAutoId' and WrkFlwId='$WrkFlwId' limit 1","WrkFlwPId");
    }
    else 
    {
        $CWrkFlwPId=get_val("select WrkFlwPId from CtWrkFlwProcess where WrkFlwRole='$UsrRoleAutoId' and WrkFlwId='$WrkFlwId' limit 1","WrkFlwPId");
    }

    $RejectCondition="";
    if($RejectStat!='N')
    {
        if($CWrkFlwPId==$RejectStat)
        {
            if($ApprovMode=='Approval')
            {
                $RejectCondition=", RejectStat='N', EntryRemark=''";
            }
            
           
            $CWrkFlwPId=$RejectStat;
        ?>
            <script>
                $("#EntryRemark").val("");
                $("#EntryRemark").prop("disabled", true);
            </script>
        <?
        } 
    }
    
    $SqlCtWrkFlwProcess="select WrkFlwOrder, WrkFlwStatus, WrkFlwPId from CtWrkFlwProcess where WrkFlwPId='$CWrkFlwPId' and WrkFlwId='$WrkFlwId' limit 1";
    $ResCtWrkFlwProcess=fexecute($SqlCtWrkFlwProcess);
    $RowCtWrkFlwProcess=farray_fetch($ResCtWrkFlwProcess);
    $WrkFlwOrder=$RowCtWrkFlwProcess['WrkFlwOrder'];
    $WrkFlwStatus=$RowCtWrkFlwProcess['WrkFlwStatus'];
    $WrkFlwPIdX=$RowCtWrkFlwProcess['WrkFlwPId'];
    
    if( ( $WrkFlwStatus=='E' or $WrkFlwStatus=='P' ) and $ApprovMode=='Approval')
    {
       
        if($WrkFlwStatus=='E')
        {
            $WrkFlwPId='A';
        }
        elseif($WrkFlwStatus=='P')
        {
            $MoveToWrkFlwOrder=$WrkFlwOrder+1;
            $WrkFlwPId=get_val("select WrkFlwPId from CtWrkFlwProcess where WrkFlwId='2' and WrkFlwOrder='$MoveToWrkFlwOrder' limit 1","WrkFlwPId");
        }
        
       
        // Insert Record In ICR If Post Admission Approval... i.e., WrkFlwId=2
        if($WrkFlwId=='2' )
        {
            if($AdmMode==2)
            {
                $MeritPrefId=get_val("select MeritPrefId from CtMeritPrefMaster where StuId='$StuId' and StuUniqId='$StuUniqId' and AllotIcr='2' limit 1","MeritPrefId");
                $MeritId=get_val("select MeritId from UnivDeptMeritMaster where SnNo='$StuSnNo' and StuUniqId='$StuUniqId' and AllotIcr='2' limit 1","MeritId");
                $AllotQuotaId='1';
                $AllotQChildId='1';
            }
            elseif($AdmMode==3)
            {
                $Sql="select AllotId, AllotQuotaId, AllotQChildId from CtCetAllotMaster where StuId='$StuId' and StuUniqId='$StuUniqId' and AllotIcr='2' limit 1";
                $Res=fexecute($Sql);
                $Row=farray_fetch($Res);
                $AllotId=$Row['AllotId'];
                $AllotQuotaId=$Row['AllotQuotaId'];
                $AllotQChildId=$Row['AllotQChildId'];
            }

            // Flush Variables For All Queries...
            $ArrFlush=['StuSnNo', 'StuFirstNameEng', 'StuMidNameEng', 'StuLastNameEng', 'StuMothNameEng', 'StuGender', 'StuBirthDate', 'StuMotherTongue', 'StuMaritalStat', 'StuBloodGroup', 'StuFirstNameMar', 'StuMidNameMar', 'StuLastNameMar', 'StuMothNameMar', 'StuBirthPlace', 'StuMobNo', 'StuLandNo', 'StuEmailId', 'StuNationality', 'StuDomicile', 'StuRegion', 'StuAddrC', 'StuCountryC', 'StuStateC', 'StuDistrictC', 'StuTehsilC', 'StuCityC', 'StuPinC', 'StuSameAddr', 'StuAddrP', 'StuCountryP', 'StuStateP', 'StuDistrictP', 'StuTehsilP', 'StuCityP', 'StuPinP', 'StuConstiCate', 'StuPhyHand','StuCasteCert','StuCasteValCert','StuNonCrmCert','StuNonCrmValDt','StuSocialRes','StuAadhaarNo','StuVoteId','StuOrgDonate','StuProfFile','StuSignFile', 'StuAdmType', 'StuAcadCoId', 'StuAcadBrId', 'StuAcadEmId', 'StuAcadCgId'];
            foreach($ArrFlush as $SingleElement)
            {
                $$SingleElement='';
            }

            $SqlPersDet="select StuSnNo, StuRgNo, StuFirstNameEng, StuMidNameEng, StuLastNameEng, StuMothNameEng, StuGender, StuBirthDate, StuMotherTongue, StuMaritalStat, StuBloodGroup, StuFirstNameMar, StuMidNameMar, StuLastNameMar, StuMothNameMar, StuBirthPlace  from TabStuPersonal where StuUniqId='$StuUniqId' and StuId='$HidStuId' limit 1";
            $ResPersDet=fexecute($SqlPersDet);
            $GetPersDet=farray_fetch($ResPersDet);
            extract($GetPersDet);
            $CfSnSrNo=GetSnSrNo($StuSnNo);

            $SqlAcadDet="select StuAdmType, StuAcadFacId, StuAcadCoId, StuAcadBrId, StuAcadEmId, StuAcadCgId from TabStuAcademic where StuUniqId='$StuUniqId' and StuId='$HidStuId' limit 1";
            $ResAcadDet=fexecute($SqlAcadDet);
            $GetAcadDet=farray_fetch($ResAcadDet);
            extract($GetAcadDet);
            if($StuAdmType==1){ $Cate='R'; }
            elseif($StuAdmType==2){ $Cate='L'; }

            $SqlContactDet="select * from TabStuAddress where StuUniqId='$StuUniqId'  and StuId='$HidStuId' limit 1";
            $ResContactDet=fexecute($SqlContactDet);
            $GetContactDet=farray_fetch($ResContactDet);
            extract($GetContactDet);
            $CfDomicile=get_val("select CdCode from codes where CdType='DO' and CdId='$StuDomicile' limit 1","CdCode");

            $SqlResvDet="select StuConstiCate, StuPhyHand, StuCasteCert, StuCasteValCert, StuNonCrmCert, StuNonCrmValDt, StuSocialRes from TabStuReservation where StuUniqId='$StuUniqId' and StuId='$HidStuId' limit 1";
            $ResResvDet=fexecute($SqlResvDet);
            $GetResvDet=farray_fetch($ResResvDet);
            extract($GetResvDet);
            if($StuPhyHand=='-11')
            {
                $PhyHand='n';
                $PhyHandTyp='';
            }
            elseif($StuPhyHand!='')
            {
                $PhyHand='y';
                $PhyHandTyp=$StuPhyHand;
            }

            $SqlExtraDet="select StuAadhaarNo, StuVoteId, StuOrgDonate from TabStuExtraInfo where StuUniqId='$StuUniqId' and StuId='$HidStuId' limit 1";
            $ResExtraDet=fexecute($SqlExtraDet);
            $GetExtraDet=farray_fetch($ResExtraDet);
            extract($GetExtraDet);

            $SqlProfDet="select StuProfFile, StuSignFile from TabStuProfSign where StuUniqId='$StuUniqId' and StuId='$HidStuId' limit 1";
            $ResProfDet=fexecute($SqlProfDet);
            $GetProfDet=farray_fetch($ResProfDet);
            extract($GetProfDet);

            $CgCode=get_val("select CgCode from Colleges where CgId='$StuAcadCgId' limit 1","CgCode");
            $CoCode=get_val("select CoCode from Courses where CfCoId='$StuAcadCoId' limit 1","CoCode");
            $BrCode=get_val("select branch_code from branch where CfBrId='$StuAcadBrId' limit 1","branch_code");
            
            $T_PRN=""; $V_PRN="";
            if(PRN_TEXTBOX=="True")
            {
                $T_PRN=", `RgNo`";
                $V_PRN=", '$StuRgNo'";
            }
            $ChkForIcrEntry=get_val("SELECT StuId FROM `icrregnforms` WHERE `StuId` ='$HidStuId' limit 1","StuId");
            if(empty($ChkForIcrEntry))
            {
                $SqlIcr="INSERT INTO `icrregnforms`(`BatchNo` $T_PRN, `CfSnSrNo`, `Cate`, `CgCode`, `CgId`, `CoCode`, `Branch`, `Name`, `Father`, `Mother`, `Sex`, `BirthDate`, `Caste`, `Nation`, `Country`, `CountryP`, `SameAddr`, `Addr1`, `Addr2`, `Addr3`, `Place`, `Pin`, `Addr1P`, `Addr2P`, `Addr3P`, `PlaceP`, `PinP`, `EmId`, `Mobile`, `EMail`, `Aadhar`, `PhyHand`, `PhyHandTyp`, `LangId`, `Marital`, `BldGrp`, `ProfImg`, `SignImg`, `stage1`, `stage2`, `stage3`, `stage4`, `uniq_id`, `app_date`, `CfVoterId`, `CfQuotaId`, `CfDomicile`, `CfState`, `CfAdmiDate`, `CfAdmiCate`, `CfLastName`, `CfFnameMar`, `CfMnameMar`, `CfLnameMar`, `CfMotherMar`,`CfFcId`, `CfCoId`, `CfApprovStat`, `CfIsProv`, `CfSpclRes`, `CfOrgDonate`, `CfCastCert`, `CfCastVal`, `CfCrmLayr`, `CfAdmForm`, `CfJoinDate`, `BirthPlace`, `CfCrmLayrDate`, `CfFirstAttempt`, `LastUpdate`,`StuId`) VALUES ('$StuSnNo' $V_PRN, '$CfSnSrNo', '$Cate', '$CgCode', '$StuAcadCgId', '$CoCode', '$BrCode', '$StuFirstNameEng', '$StuMidNameEng', '$StuMothNameEng', '$StuGender', '$StuBirthDate', '$StuConstiCate', '$StuNationality', '$StuCountryC', '$StuCountryP', '$StuSameAddr', '$StuAddrC', '$StuDistrictC', '$StuTehsilC', '$StuCityC', '$StuPinC', '$StuAddrP', '$StuDistrictP', '$StuTehsilP', '$StuCityP', '$StuPinP', '$StuAcadEmId', '$StuMobNo', '$StuEmailId', '$StuAadhaarNo', '$PhyHand', '$PhyHandTyp', '$StuMotherTongue', '$StuMaritalStat', '$StuBloodGroup', '$StuProfFile', '$StuSignFile', 'yes', 'yes', 'yes', 'yes', '$StuUniqId', '$CurrentTime', '$StuVoteId', '$AllotQuotaId', '$CfDomicile', '$StuStateC', '$CurrentDate', '$AllotQChildId', '$StuLastNameEng', '$StuFirstNameMar', '$StuMidNameMar', '$StuLastNameMar', '$StuMothNameMar', '$StuAcadFacId', '$StuAcadCoId', 'H', '', '$StuSocialRes', '$StuOrgDonate', '$StuCasteCert', '$StuCasteValCert', '$StuNonCrmCert', '0', '$CurrentDate', '$StuBirthPlace', '$StuNonCrmValDt', 'N', '$CurrentTime','$HidStuId')";
            }
            else
            {
                $SqlIcr="update icrregnforms set Cate='$Cate',CgCode='$CgCode', CgId='$StuAcadCgId',CoCode='$CoCode', Branch='$BrCode',  Name='$StuFirstNameEng', Father='$StuMidNameEng', CfLastName='$StuLastNameEng' ,CfFnameMar='$StuFirstNameMar', CfMnameMar='$StuMidNameMar', CfLnameMar='$StuLastNameMar', CfMotherMar='$StuMothNameMar', Mother='$StuMothNameEng', Sex='$StuGender', BirthDate='$StuBirthDate', BirthPlace='$StuBirthPlace', Marital='$StuMaritalStat', BldGrp='$StuBloodGroup', LangId='$StuMotherTongue', Reli='$StuReligion',Caste='$StuConstiCate' ,Nation='$StuNationality' , `Country`='$StuCountryC', `CountryP`='$StuCountryP', `SameAddr`='$StuSameAddr', `Addr1`='$StuDistrictC', `Addr2`='$StuTehsilC', `Addr3`='$StuTehsilC', `Place`='$StuCityC', `Pin`='$StuPinC', `Addr1P`='$StuAddrP', `Addr2P`='$StuDistrictP', `Addr3P`='$StuTehsilP', `PlaceP`='$StuCityP', `PinP`='$StuPinP', `EmId`='$StuAcadEmId', `Mobile`='$StuMobNo', `EMail`='$StuEmailId', `Aadhar`='$StuAadhaarNo', `PhyHand`='$PhyHand', `PhyHandTyp`='$PhyHandTyp', `LangId`='$StuMotherTongue', `Marital`='$StuMaritalStat', `BldGrp`='$StuBloodGroup', `ProfImg`='$StuProfFile', `SignImg`='$StuSignFile', `CfVoterId`='$StuVoteId', `CfQuotaId`='$AllotQuotaId', `CfDomicile`='$CfDomicile', `CfState`='$StuStateC', `CfAdmiCate`='$AllotQChildId',`CfFcId`='$StuAcadFacId', `CfCoId`='$StuAcadCoId', `CfSpclRes`='$StuSocialRes', `CfOrgDonate`='$StuOrgDonate', `CfCastCert`='$StuCasteCert', `CfCastVal`='$StuCasteValCert', `CfCrmLayr`='$StuNonCrmCert', `CfCrmLayrDate`='$StuNonCrmValDt'  where uniq_id='$StuUniqId' and `StuId`='$HidStuId' LIMIT 1"; 
            }
           
            $ResIcr=fexecute($SqlIcr);

            if($ResIcr)
            {
                if($AdmMode==2)
                {
                    $Upd="update CtMeritPrefMaster set AllotIcr='1' where MeritPrefId='$MeritPrefId' limit 1";
                    $Upd1="update UnivDeptMeritMaster set AllotIcr='1' where MeritId='$MeritId' limit 1";
                    $ResUpd1=fexecute($Upd1);
                }
                elseif($AdmMode==3)
                {
                    $Upd="update CtCetAllotMaster set AllotIcr='1' where AllotId='$AllotId' limit 1";
                }
                $ResUpd=fexecute($Upd);
            }
        }
    }
    elseif($WrkFlwStatus!='E')
    {
        if($RejectStat!='N')
        {
            if($CWrkFlwPId==$RejectStat)
            {
                $IncreaseOrder=$WrkFlwOrder+1;
                $WrkFlwPId=get_val("select WrkFlwPId from CtWrkFlwProcess where WrkFlwOrder='$IncreaseOrder' and WrkFlwId='$WrkFlwId' limit 1","WrkFlwPId");
            }
            else
            {
                $WrkFlwPId=$RejectStat;
            }
        }
        elseif($RejectStat=='N')
        {
            $IncreaseOrder=$WrkFlwOrder+1;
            $WrkFlwPId=get_val("select WrkFlwPId from CtWrkFlwProcess where WrkFlwOrder='$IncreaseOrder' and WrkFlwId='$WrkFlwId' limit 1","WrkFlwPId");
        }
    }

    if($ApprovMode!='Approval' )
    {
       $WrkFlwPId=get_val("select WrkFlwPId from CtWrkFlwProcess where WrkFlwOrder='2' and WrkFlwId='$WrkFlwId' limit 1","WrkFlwPId");
       if(PARAM_CONFIG_MODE=="SSUHS"){$RejectCondition=$RejectCondition.", EntryRemark='$EntryRemark'";}
    }
    elseif($ApprovMode!='Approval' and  $RejectStat!='N')
    {
        foreach($ArrStuFileDocIdUploaded as $KFileDocId => $VFileDocId)
        {
            $StuDocId=$ArrStuDocIdUploaded[$KFileDocId];
            $UpdTabStuDocument="UPDATE `TabStuDocument` SET `StuDocRmk`='', `StuDocRmkStat`='0', `StuDocRmkBy`='', `EntryBy`='$login_id', `EntryTime`='$CurrentTime' WHERE `StuDocId`='$StuDocId' and StuId='$HidStuId' LIMIT 1";
            $ResUpdTabStuDocument=fexecute($UpdTabStuDocument);
        }  
    }

    if($WrkFlwId=='3')
    {
         $UpdPreAdmStudRequest="UPDATE `PreAdmStudRequest` SET `EntryStat` = '$WrkFlwPId' $RejectCondition WHERE `StudReqUniqId` = '$StuUniqId'  and StudReqStuId='$HidStuId'  and `StudReqPayStat`='1' and `StudReqStat`='1' and `StudReqAdmModeId`='$AdmModeId' LIMIT 1";echo "<br><br>";
        $ResPreAdmStudRequest=fexecute($UpdPreAdmStudRequest); 
    }
    
    $UpdTabStuPersonal="UPDATE `TabStuPersonal` SET `EntryStat` = '$WrkFlwPId' $RejectCondition WHERE `StuUniqId` = '$StuUniqId' and StuId='$HidStuId' LIMIT 1";
    $ResTabStuPersonal=fexecute($UpdTabStuPersonal);
    
    if($ResTabStuPersonal)
    {
        $SqlContact="select StuMobNo, StuEmailId from TabStuAddress where StuUniqId='$StuUniqId' and StuStat='1' and StuId='$HidStuId' limit 1";
        $ResContact=fexecute($SqlContact);
        $RowContact=farray_fetch($ResContact);
        $StuMobNo=$RowContact['StuMobNo'];
        $StuEmailId=$RowContact['StuEmailId'];
        require("TabStudSetForm.php");
        
        ?>
            <script>
                $("#DivAlert").show();
                $("#SpanAlert1").show();
                $("#SpanAlert2").hide();
                $("#SpanAlert1").html("<? echo $SubmitMessageA; ?>");

                $("#AcceptChkBox").prop("disabled", true);
                $("#BtnSubmitProf").prop("disabled", true);
                $("#BtnRejectProf").prop("disabled", true);
                ajax_combo3("TabStudDocDetailsSave.php","#FormTabMenu","#DivDocTbl","",".body_overlay",'ShowDocTbl');
                $(".PrintApp").show();
            </script>
        <?
        
        new_alert('fa fa-check', 'Success', $SuccessMessage, 'Green', 'close',$Location,'','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'Warning', $ErrorMessage, 'Red', 'close',$Location,'','','');
        exit();
    }
}
elseif($SpclValue=='RejectProfile')
{
    foreach($ArrStuFileDocIdUploaded as $KFileDocId => $VFileDocId)
    {
        $StuDocId=$ArrStuDocIdUploaded[$KFileDocId];
        $StuDocRmk=$_REQUEST['RmkTxt'.$VFileDocId];
        $StuDocRmkH=$_REQUEST['HRmkTxt'.$VFileDocId];
        if($StuDocRmk!='')
        {
            $StuFileName=get_val("select StuFileName from `TabStuDocument` where StuDocId='$StuDocId' and StuId='$HidStuId' limit 1","StuFileName");
            $FileNameFinal="../uploads/".$StuUniqId."/".$StuFileName;
            $UpdTabStuDocument="UPDATE `TabStuDocument` SET `StuFileName`='', `StuDocRmk`='$StuDocRmk', `StuDocRmkStat`='1', `StuDocRmkBy`='$UsrRoleId', `StuStat`='0', `EntryStat`='E', `EntryBy`='$login_id', `EntryTime`='$CurrentTime' WHERE `StuDocId`='$StuDocId' and StuId='$HidStuId' LIMIT 1";
            $ResUpdTabStuDocument=fexecute($UpdTabStuDocument);
            if($ResUpdTabStuDocument)
            {
                unlink($FileNameFinal);
            }
        }
        elseif($StuDocRmk=='' and $StuDocRmkH!='')
        {
            $UpdTabStuDocument="UPDATE `TabStuDocument` SET `StuDocRmk`='', `StuDocRmkStat`='0', `StuDocRmkBy`='', `EntryBy`='$login_id', `EntryTime`='$CurrentTime' WHERE `StuDocId`='$StuDocId' and StuId='$HidStuId' LIMIT 1";
            $ResUpdTabStuDocument=fexecute($UpdTabStuDocument);
        }
    }

    $CWrkFlwPId=get_val("select WrkFlwPId from CtWrkFlwProcess where WrkFlwRole='$UsrRoleAutoId' and WrkFlwId='$WrkFlwId' limit 1","WrkFlwPId");
    $UWrkFlwPId=get_val("select WrkFlwPId from CtWrkFlwProcess where WrkFlwId='$WrkFlwId' and WrkFlwOrder='1' limit 1","WrkFlwPId");
    
    if($EntryRemark=='' and $HidEntryRemark!='')
    {
        $EntryRemark=$HidEntryRemark;
    }

    if($WrkFlwId=='3')
    {
        $UpdPreAdmStudRequest="UPDATE `PreAdmStudRequest` SET `EntryStat` = '$UWrkFlwPId', `RejectStat` = '$CWrkFlwPId', `EntryRemark` = '$EntryRemark' WHERE `StudReqUniqId` = '$StuUniqId'  and StudReqStuId='$HidStuId'  and `StudReqPayStat`='1' and `StudReqStat`='1' and `StudReqAdmModeId`='$AdmModeId' LIMIT 1";echo "<br><br>";
        $ResPreAdmStudRequest=fexecute($UpdPreAdmStudRequest); 
    }
   
    $UpdTabStuPersonal="UPDATE `TabStuPersonal` SET `EntryStat` = '$UWrkFlwPId', `RejectStat` = '$CWrkFlwPId', `EntryRemark` = '$EntryRemark' WHERE `StuUniqId` = '$StuUniqId'  and StuId='$HidStuId' LIMIT 1";
    $ResTabStuPersonal=fexecute($UpdTabStuPersonal);            

    $SuccessMessage="Student Profile Rejected Successfully...!";
    $ErrorMessage="Unable To Reject Student Profile...!";
    
    $RoleName=get_val("select role_description from RoleMaster where id='$UsrRoleAutoId' limit 1","role_description");
    //Format Of Text Message...
    $TextMessage=rawurlencode("Dear Candidate, Your Personal Profile Is Rejected By ". $RoleName .". From: ". MSG_SENDER .".");
    
    //Format Of Email Message...
    $Subject="Personal Profile Verification";
    $EmailMessage=
    "Dear Candidate,

    Greetings From ". UNIVERSITY_TITLE .".
    Your Personal Profile Is Rejected By ". $RoleName .".

    From,
    ". EMAIL_SENDER .".";

    if($ResTabStuPersonal)
    {
        $SqlContact="select StuMobNo, StuEmailId from TabStuAddress where StuUniqId='$StuUniqId' and StuStat='1' and StuId='$HidStuId' limit 1";
        $ResContact=fexecute($SqlContact);
        $RowContact=farray_fetch($ResContact);
        $StuMobNo=$RowContact['StuMobNo'];
        $StuEmailId=$RowContact['StuEmailId'];

        if(STU_INTIMATE_PROF_STAT=='True')
        {
            TEXT_MSG($StuMobNo, $TextMessage);
            EMAIL_MSG($StuEmailId,$SenderEmail,$SenderName,$Subject,$EmailMessage,$Path,$FileName);
        }
        
        require("TabStudSetForm.php");
        ?>
            <script>
                $("#DivAlert").show();
                $("#SpanAlert1").hide();
                $("#SpanAlert2").show();
                $("#SpanAlert2").html("<? echo $RejectMessageA; ?>");
                $("#AcceptChkBox").prop("disabled", true);
                $("#BtnSubmitProf").prop("disabled", true);
                $("#BtnRejectProf").prop("disabled", true);
                $("#EntryRemark").prop("disabled", true);
                $(".DRmkBtn").hide();
                $(".DRmkText").css("width", "100%");
                $(".DRmkText").prop("disabled", true);
            </script>
        <?
        
        new_alert('fa fa-check', 'Success', $SuccessMessage, 'Green', 'close',$Location,'','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'Warning', $ErrorMessage, 'Red', 'close',$Location,'','','');
        exit();
    }
}