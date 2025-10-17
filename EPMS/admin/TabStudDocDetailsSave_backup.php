<?
require_once("../shared/shared_files.php");
extract($_POST);
$login_id=$_SESSION['login_id'];
$SpclId=$_REQUEST['del_id'];
$SpclValue=$_REQUEST['spcl_value'];
if($StuSnNo=='')
{
	$StuSnNo=$sel_session;
}
if($SpclValue=='SaveDocDetails')
{
    // POST Arrays document id,name,compulsory or not
    foreach ($ArrAllDocId as $Dkey => $Dval) {
        
        if ($ArrDocComp[$Dkey] == 1) {
            $CompDoc[] = $Dval;
            $CompDocName[] = $ArrAllDocName[$Dkey];
        }
    }

    foreach($CompDoc as $DocKey => $DocId)
    {

        $ChkUploaded = get_val("SELECT StuFileName FROM TabStuDocument where StuId='$StuId' AND StuFileDocId='$DocId' AND StuUniqId='$StuUniqId' AND StuStat='1'","StuFileName");

        // if upload type is set to checkbox
        if ($UploadType == 2) {
            $Document1 = $_POST['Doc'.$DocId];
        }else{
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


    if ($UploadType == 1)
    {
        if($StuUniqId!='')
    	{
    		$path="../uploads/".$StuUniqId;
    		if(!file_exists($path))
    		{
    			mkdir($path,0777);
            }
            
            foreach($ArrAllDocId as $KDocId => $SingleDocId)
            {
               
                $Document=$_FILES['Doc'.$SingleDocId]['name'];
                if($Document!="")
                {
                    $Ext=pathinfo($Document, PATHINFO_EXTENSION);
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
                        $SqlDocumentDetails="INSERT INTO `TabStuDocument` (`StuUniqId`, `StuRgNo`, `StuFileDocId`, `StuFileName`, `StuDocRmk`, `StuDocRmkStat`, `StuDocRmkBy`, `StuStat`, `EntryStat`, `EntryBy`, `EntryTime`,`StuId`) VALUES ('$StuUniqId', '$StuRgNo', '$SingleDocId', '$StuFileName', '$StuDocRmk', '$StuDocRmkStat', '$StuDocRmkBy', '1', 'E', '$login_id', '$CurrentTime','$HidStuId')";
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
            else
            {
                ?><script>ajax_combo3("TabStudDocDetailsSave.php","#FormTabMenu","#DivDocTbl","",".body_overlay",'ShowDocTbl');</script><?
                ?><script>$('#BtnSubmitProf').hide();</script><?
                new_alert('fa fa-warning', 'Warning', 'Please Upload At Least One File...!', 'Red', 'close','','','','');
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
    else
    {
        // If DocUploadType is checkbox
        if($StuUniqId!='')
        {
            foreach($ArrAllDocId as $KDocId => $SingleDocId)
            {
                $Checked = $_POST['Doc'.$SingleDocId];

                  if (isset($Checked) && $Checked != '') {
                        $DocChecked = 1;
                    }else{
                       $DocChecked = 0; 
                    }


                    if(in_array($SingleDocId,$ArrStuFileDocIdUploaded))
                    {
                        $Position=array_search($SingleDocId,$ArrStuFileDocIdUploaded);
                        $StuDocId=$ArrStuDocIdUploaded[$Position];
                        $SqlDocumentDetails="UPDATE `TabStuDocument` SET `StuFileName`='$DocChecked', `StuStat`='1', `EntryStat`='E', `EntryBy`='$login_id', `EntryTime`='$CurrentTime' WHERE `StuDocId`='$StuDocId' and StuId='$HidStuId' LIMIT 1";
                        $ResDocumentDetails=fexecute($SqlDocumentDetails);
                        $SuccessMessage="Student Document Detail Saved Successfully...!";
                        $FailureMessage="Unable To Save Document Detail...!";
                    }

                    if (isset($Checked) && $Checked != '') {
                    
                        if(!in_array($SingleDocId,$ArrStuFileDocIdUploaded))
                        {
                            $SqlDocumentDetails="INSERT INTO `TabStuDocument` (`StuUniqId`, `StuRgNo`, `StuFileDocId`, `StuFileName`, `StuDocRmk`, `StuDocRmkStat`, `StuDocRmkBy`, `StuStat`, `EntryStat`, `EntryBy`, `EntryTime`,`StuId`) VALUES ('$StuUniqId', '$StuRgNo', '$SingleDocId', '$DocChecked', '$StuDocRmk', '$StuDocRmkStat', '$StuDocRmkBy', '1', 'E', '$login_id', '$CurrentTime','$HidStuId')";
                            $ResDocumentDetails=fexecute($SqlDocumentDetails);
                            $SuccessMessage="Student Document Detail Saved Successfully...!";
                            $FailureMessage="Unable To Save Document Detail...!";
                        }
                    }
            }


            if($ResDocumentDetails)
            {
                if($SpclId==1)
                {
                    ?><script>
                        ajax_combo3("TabStudDocDetailsSave.php","#FormTabMenu","#DivResponse","",".body_overlay",'<? echo $NextTabDocDets; ?>');
                    </script>
                <? }
                ?>
                <script>ajax_combo3("TabStudDocDetailsSave.php","#FormTabMenu","#DivDocTbl","",".body_overlay",'ShowDocTbl');</script><?
                new_alert('fa fa-check', 'Success', $SuccessMessage, 'Green', 'close','','','','');
                exit();
            }
            else
            {
                ?><script>ajax_combo3("TabStudDocDetailsSave.php","#FormTabMenu","#DivDocTbl","",".body_overlay",'ShowDocTbl');</script><?
                new_alert('fa fa-warning', 'Warning', 'Please Select Atleast One Checkbox...!', 'Red', 'close','','','','');
                exit();
            }
        } // stuid
        else
        {
            ?><script>ajax_combo3("TabStudDocDetailsSave.php","#FormTabMenu","#DivDocTbl","",".body_overlay",'ShowDocTbl');</script><?
            new_alert('fa fa-warning', 'Warning', 'OOPS! Something Went Wrong...!', 'Red', 'close','','','','');
            exit();
        }
    }
}
elseif($SpclValue=='ShowDocTbl')
{
    //require("TabStudDocDetailsTbl.php");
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
    ?><script>$("#ChkStuMobNo").prop("readonly",true);</script><?
    ?><script>$("#ChkStuEmailId").prop("readonly",true);</script><?
    if($_SESSION['uniq_id']=='')
    {
        foreach($ArrStuFileDocIdUploaded as $KFileDocId => $VFileDocId)
        {
            $StuDocId=$ArrStuDocIdUploaded[$KFileDocId];
            $UpdTabStuDocument="UPDATE `TabStuDocument` SET `StuDocRmk`='', `StuDocRmkStat`='0', `StuDocRmkBy`='', `EntryBy`='$login_id', `EntryTime`='$CurrentTime' WHERE `StuDocId`='$StuDocId' and StuId='$HidStuId' LIMIT 1";
            $ResUpdTabStuDocument=fexecute($UpdTabStuDocument);
        }
       	GenerateStuAppNo($StuSnNo,$StuAcadEmId,$StuAcadCgId,$StuUniqId,$HidStuId);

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
    elseif($_SESSION['uniq_id']!='')
    {
        $CheckQualDetails=get_val("select StuQualId from TabStuQualification where StuUniqId='$StuUniqId' and StuStat='1' and StuId='$HidStuId' limit 1","StuQualId");
        if($CheckQualDetails=='')
        {
            new_alert('fa fa-warning', 'Warning', 'Please Fill Educational / Qualification Details...!', 'Red', 'close','','','','');
            exit();
        }
        GenerateStuAppNo($StuSnNo,$StuAcadEmId,$StuAcadCgId,$StuUniqId,$HidStuId);
        $SuccessMessage="Student Profile Submitted Successfully...!";
        $ErrorMessage="Unable To Submit Student Profile...!";

        //Format Of Text Message...
        $TextMessage=rawurlencode("Dear Candidate, Your Personal Profile Is Submitted Successfully. From: ". MSG_SENDER .".");
        ?><script>$('.ApprovDisable').hide();</script><?
        ?><script>$('#BtnSubmitProf').hide();</script><?
        //Format Of Email Message...
		$Subject="Personal Profile Submission";
		$EmailMessage=
		"Dear Candidate,

		Greetings From ". UNIVERSITY_TITLE .".
		Your Personal Profile Is Submitted Successfully.

		From,
        ". EMAIL_SENDER .".";
        
        if(STU_INTIMATE_PROF_SUBMIT=='True')
        {
            TEXT_MSG($StuMobNo, $TextMessage);
            EMAIL_MSG($StuEmailId,$SenderEmail,$SenderName,$Subject,$EmailMessage,$Path,$FileName);
        }
    }

    if($_SESSION['uniq_id']=='')
    {
        $CWrkFlwPId=get_val("select WrkFlwPId from CtWrkFlwProcess where WrkFlwOrder='2' and WrkFlwId='$WrkFlwId' limit 1","WrkFlwPId");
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
            $RejectCondition=", RejectStat='N', EntryRemark=''";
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
    
    if($WrkFlwStatus=='E' and $ApprovMode=='Approval')
    {
        $WrkFlwPId='A';
        // Insert Record In ICR If Post Admission Approval... i.e., WrkFlwId=2
        if($WrkFlwId=='2')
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

            $SqlIcr="INSERT INTO `icrregnforms`(`BatchNo` $T_PRN, `CfSnSrNo`, `Cate`, `CgCode`, `CgId`, `CoCode`, `Branch`, `Name`, `Father`, `Mother`, `Sex`, `BirthDate`, `Caste`, `Nation`, `Country`, `CountryP`, `SameAddr`, `Addr1`, `Addr2`, `Addr3`, `Place`, `Pin`, `Addr1P`, `Addr2P`, `Addr3P`, `PlaceP`, `PinP`, `EmId`, `Mobile`, `EMail`, `Aadhar`, `PhyHand`, `PhyHandTyp`, `LangId`, `Marital`, `BldGrp`, `ProfImg`, `SignImg`, `stage1`, `stage2`, `stage3`, `stage4`, `uniq_id`, `app_date`, `CfVoterId`, `CfQuotaId`, `CfDomicile`, `CfState`, `CfAdmiDate`, `CfAdmiCate`, `CfLastName`, `CfFnameMar`, `CfMnameMar`, `CfLnameMar`, `CfMotherMar`,`CfFcId`, `CfCoId`, `CfApprovStat`, `CfIsProv`, `CfSpclRes`, `CfOrgDonate`, `CfCastCert`, `CfCastVal`, `CfCrmLayr`, `CfAdmForm`, `CfJoinDate`, `BirthPlace`, `CfCrmLayrDate`, `CfFirstAttempt`, `LastUpdate`,`StuId`) VALUES ('$StuSnNo' $V_PRN, '$CfSnSrNo', '$Cate', '$CgCode', '$StuAcadCgId', '$CoCode', '$BrCode', '$StuFirstNameEng', '$StuMidNameEng', '$StuMothNameEng', '$StuGender', '$StuBirthDate', '$StuConstiCate', '$StuNationality', '$StuCountryC', '$StuCountryP', '$StuSameAddr', '$StuAddrC', '$StuDistrictC', '$StuTehsilC', '$StuCityC', '$StuPinC', '$StuAddrP', '$StuDistrictP', '$StuTehsilP', '$StuCityP', '$StuPinP', '$StuAcadEmId', '$StuMobNo', '$StuEmailId', '$StuAadhaarNo', '$PhyHand', '$PhyHandTyp', '$StuMotherTongue', '$StuMaritalStat', '$StuBloodGroup', '$StuProfFile', '$StuSignFile', 'yes', 'yes', 'yes', 'yes', '$StuUniqId', '$CurrentTime', '$StuVoteId', '$AllotQuotaId', '$CfDomicile', '$StuStateC', '$CurrentDate', '$AllotQChildId', '$StuLastNameEng', '$StuFirstNameMar', '$StuMidNameMar', '$StuLastNameMar', '$StuMothNameMar', '$StuAcadFacId', '$StuAcadCoId', 'H', '', '$StuSocialRes', '$StuOrgDonate', '$StuCasteCert', '$StuCasteValCert', '$StuNonCrmCert', '0', '$CurrentDate', '$StuBirthPlace', '$StuNonCrmValDt', 'N', '$CurrentTime','$HidStuId')";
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

    if($ApprovMode!='Approval')
    {
        $WrkFlwPId=get_val("select WrkFlwPId from CtWrkFlwProcess where WrkFlwOrder='2' and WrkFlwId='$WrkFlwId' limit 1","WrkFlwPId");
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
            $UpdTabStuDocument="UPDATE `TabStuDocument` SET `StuFileName`='', `StuDocRmk`='$StuDocRmk', `StuDocRmkStat`='1', `StuDocRmkBy`='F', `StuStat`='0', `EntryStat`='E', `EntryBy`='$login_id', `EntryTime`='$CurrentTime' WHERE `StuDocId`='$StuDocId' and StuId='$HidStuId' LIMIT 1";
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
                // $("#DivSubAlert").removeClass("alert-info");
                // $("#DivSubAlert").addClass("alert-danger");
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