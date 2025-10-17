<script>
function FuncSelectAll()
{
	var checkboxes = document.getElementsByName('StudentList[]');
	var button = document.getElementById('SelectAll');

	if(button.value == 'Select All'){
		button.value = 'Deselect All';
		for (var i in checkboxes){
			checkboxes[i].checked = 'FALSE';
		}
	}
	else{
		button.value = 'Select All';
		for (var i in checkboxes){
			checkboxes[i].checked = '';
		}
	}
}
</script>
<? 
$SqlHeadTyp="select CdId,CdDesc from codes where CdType='HeadType'";
$ResHeadTyp=fexecute($SqlHeadTyp);
unset($ArrHeadId); unset($ArrCdDesc);
while($GetHeadTyp=farray_fetch($ResHeadTyp))
{
    extract($GetHeadTyp);
    $ArrHeadId[$CdId]=$CdId;
    $ArrCdDesc[]=$CdDesc;
}
if(PARAM_CONFIG_MODE=="SSUHS")
{
    $ArrTblHead=array("Sr. No","PR No.","Student Name","Remark");
    $ArrTblHAlign=array("center","center","left","left");
    if($ApproveStat=='1')
    {
        array_push($ArrTblHead,"Certificate","Action",'<input type="button" style="width:100px;" id="SelectAll" value="Select All" class="btn btn-primary btn-xs" onclick="FuncSelectAll()" />');
        array_push($ArrTblHAlign,"center","center","center");
    }
    else
    {
        array_push($ArrTblHead,"Action",'<input type="button" style="width:100px;" id="SelectAll" value="Select All" class="btn btn-primary btn-xs" onclick="FuncSelectAll()" />');
        array_push($ArrTblHAlign,"center","center");
    }
}
else
{
    if(PARAM_CONFIG_MODE=="KKH"){ $EnrollNoTitle = "Enrollment No."; }
    else{ $EnrollNoTitle = "Eligibility No."; }
    $ArrTblHead=array("Sr. No","Form No.","PR No.",$EnrollNoTitle,"Student Name","Mobile No.","Email Id","Specially Abled","Fees","Action",'<input type="button" style="width:100px;" id="SelectAll" value="Select All" class="btn btn-primary btn-xs" onclick="FuncSelectAll()" />');
    $ArrTblHAlign=array("center","left","center","center","left","center","left","center","center","center","center");
}
$WrkFlwId='2';
$UsrRoleId=$_SESSION['UsrRoleId'];
$UsrRoleAutoId=get_val("select id from RoleMaster where role_id='$UsrRoleId' and role_type='LOGIN' limit 1","id");
$LogInWrkFlwPid=get_val("select WrkFlwPId from CtWrkFlwProcess where WrkFlwId='$WrkFlwId' and WrkFlwRole='$UsrRoleAutoId' limit 1","WrkFlwPId");
$SnSrNo=GetSnSrNo($sel_session);
if(!empty($LogInWrkFlwPid))
{?>
    <table id="myTable" class="table table-hover" width="100%">
        <thead>
            <tr> <?
                foreach($ArrTblHead as $HeadKey => $TblHead)
                {
                    ?><th style="text-align:<? echo $ArrTblHAlign[$HeadKey];?>"> <?echo $TblHead;?></th> <? 
                }?>
            </tr>
        </thead>
        <tbody><?
            $WrkOrdRole=get_val("select WrkFlwOrder from CtWrkFlwProcess where WrkFlwId='$WrkFlwId' and WrkFlwPId='$LogInWrkFlwPid' limit 1","WrkFlwOrder");
            $IsProviPrnWrkflw=get_val("SELECT WrkFlwPId FROM `CtWrkFlwProcess` WHERE `WrkFlwId` ='$WrkFlwId' and WrkFlwOrder < '$WrkOrdRole' and WrkFlwStatus='P' limit 1","WrkFlwPId");

            if(!empty($IsProviPrnWrkflw))
            {
                $IsProviPrnWrkflwCondi= "  and a.StuRgNo !='' ";
            }
            //if subject selection is pending from college login in tab based form, then dont show student record here
            $SubSelectionCond='';
            if(SHOW_SUB_IN_TAB_FORM=='True')
            {
                $SubSelectionCond=" and b.StuAcadEsId IS NOT NULL and b.StuAcadEsId!='' and b.StuAcadOpCode IS NOT NULL and b.StuAcadOpCode!=''";
            }

            //if admission fees payment module is active & candodate not paid admission fees then dont show his record here
            $AdmFeeCond='';
            
            if(BYPASS_ADM_FEE_MODULE!='True')
            {
                $AdmFeeCond="and a.StuId IN (select StuId from PaymentResponse where Module='AF' and SnNo='$sel_session' and EmId='$EmId' and PaymentStat='1')";
            }

            //in faculty login, if payment of candidate from college to university is completed then only show his record here
            $StudentIdCond='';
            if(CHK_ADMFEE_CLG_TO_UNIV_IN_UNIV_LOGIN=='True' and $_SESSION['CgId']=='')
            {
                $SqlMandate="select AdmFeesMandateInvId from AdmFeesMandate where AdmFeesMandateSnNo='$sel_session' and AdmFeesMandateCgId='$sel_college' and AdmFeesMandateReconcileStat='1' and AdmFeesMandateStat='1'";
                $ResMandate=fexecute($SqlMandate);
                while($GetMandate=farray_fetch($ResMandate))
                {
                    extract($GetMandate);
                    $ArrAdmFeesMandateInvId[]=$AdmFeesMandateInvId;
                }

                $ImplodeAdmFeeMandateInvId=implode("|",$ArrAdmFeesMandateInvId);
                $ArrOfAllInvoiceId=array_filter(explode("|",$ImplodeAdmFeeMandateInvId));
				
                $SqlInvoiceId="select b.AdmFeesInvChStuId from AdmFeesInvoiceMaster as a inner join AdmFeesInvoiceChild as b on a.AdmFeesInvMId=b.AdmFeesInvMId where a.AdmFeesInvModule='AF' and a.AdmFeesInvSnNo='$sel_session' and a.AdmFeesInvEmId='$EmId' and a.AdmFeesInvCgId='$sel_college' and a.AdmFeesInvPayStat='1' and a.AdmFeesInvStat='1' and b.AdmFeesInvChStat='1' and a.EntryStat='E' and b.EntryStat='E' and a.AdmFeesInvMId IN  ( '" . implode($ArrOfAllInvoiceId, "', '") . "' )";
                $ResInvoiceId=fexecute($SqlInvoiceId);
                while($GetInvoiceId=farray_fetch($ResInvoiceId))
                {
                    extract($GetInvoiceId);
                    $ArrOfAdmFeesInvChStuId[]=$AdmFeesInvChStuId;
                }

                $ImplodeAdmFeesInvChStuId=implode("|",$ArrOfAdmFeesInvChStuId);
                $ArrOfAllStuId=array_filter(explode("|",$ImplodeAdmFeesInvChStuId));
				
                $StudentIdCond=" and a.StuId IN ( '" . implode($ArrOfAllStuId, "', '") . "' )";
            }

            $CfCgType=get_val("SELECT CfCgType FROM `Colleges` where CgId='$sel_college' limit 1","CfCgType");
            $StuClgStat = get_val("select CfCgStat from Colleges where CgId='$sel_college' limit 1","CfCgStat");
            $ShowStudRecord=0;
            $SqlStudentList="select distinct(a.StuUniqId), a.StuId, a.StuAppNo, a.StuRgNo, a.StuFirstNameEng, a.StuMidNameEng, a.StuLastNameEng, a.StuFullNameEng, a.StuGender, a.StuBirthDate, a.EntryStat, a.RejectStat, a.StuWrkFlwMode , a.StuEnrollNo,a.EntryRemark from TabStuPersonal as a inner join TabStuAcademic as b on a.StuId=b.StuId and a.StuUniqId=b.StuUniqId and a.StuStat=b.StuStat and a.StuSnNo='$sel_session' and a.StuStat='1' and b.StuAcadFacId='$sel_faculty' and b.StuAcadCoLvl='$sel_level' and b.StuAcadCoId='$sel_course' and b.StuAcadBrId='$sel_branch' and b.StuAcadEmId='$EmId' and b.StuAcadCgId='$sel_college' and a.StuStat='1' and b.StuStat='1'  $AdmFeeCond $SubSelectionCond $StudentIdCond $IsProviPrnWrkflwCondi";
            $ResStudentList=fexecute($SqlStudentList);
            $Count=0;
            while($GetStudentList=farray_fetch($ResStudentList))
            {
                extract($GetStudentList);
                $ShowStudRecord=0;
                
                $CfIsProv=get_val("select CfIsProv from icrregnforms where RgNo='$StuRgNo' and CfCoId='$sel_course' limit 1","CfIsProv");
                $PROV_PRN_IDENTIFIER='';
                
                if(SHOW_PROV_PRN_IDENTIFIER=='True' and $CfIsProv=='Y')
                {
                    $PROV_PRN_IDENTIFIER=PROV_PRN_IDENTIFIER;
                }
                $CWrkOrdPid=get_val("select WrkFlwOrder from CtWrkFlwProcess where WrkFlwId='$WrkFlwId' and WrkFlwPId='$EntryStat' limit 1","WrkFlwOrder");
                $RWrkOrdPid=get_val("select WrkFlwOrder from CtWrkFlwProcess where WrkFlwId='$WrkFlwId' and WrkFlwPId='$RejectStat' limit 1","WrkFlwOrder");

                if($ApproveStat==1)
                { 
                    if($CWrkOrdPid>$WrkOrdRole or $EntryStat=='A')
                    {
                        $ShowStudRecord=1;
                    }
                }
                elseif($ApproveStat==2)
                {
                
                    if($CWrkOrdPid==$WrkOrdRole AND $RWrkOrdPid!=$WrkOrdRole )
                    {
                        $ShowStudRecord=1;
                    }
                }
                elseif($ApproveStat==3)
                {
                    if($RWrkOrdPid==$CWrkOrdPid AND $CWrkOrdPid<=$WrkOrdRole and $EntryStat!='A'and $RWrkOrdPid==$WrkOrdRole)
                    {
                        $ShowStudRecord=1;
                    }
                }
                elseif($ApproveStat==4)
                {
                    
                    if($CWrkOrdPid<$WrkOrdRole and $EntryStat!='A')
                    { 
                        $ShowStudRecord=1;
                    }
                }

                if($ShowStudRecord==1)
                {
                    // $StudentName=$StuFirstNameEng." ".$StuMidNameEng." ".$StuLastNameEng;
                    $StudentName=$StuFullNameEng;
                    if(PARAM_CONFIG_MODE=='SSUHS'){
                        $StudentName=$StuFullNameEng;
                    }
                    $Counter=++$Count;
                    if(PARAM_CONFIG_MODE=="SSUHS")
                    {
                        $ArrTblHead=array("Sr. No","PR No.","Student Name");
                        $ArrTblHeadValue=array($Counter,$PROV_PRN_IDENTIFIER.$StuRgNo,$StudentName,$EntryRemark);
                        $ArrTblHVAlign=array("center","center","left","left");
                        if($ApproveStat=='1')
                        {
                            array_push($ArrTblHeadValue,
                            '<a href="StudentApprovalRegistrationCerti.php?A='.base64_encode($StuUniqId).'&sel_session='.$sel_session.'&DD='.base64_encode($StuId).'&sel_faculty='.$sel_faculty.'&sel_course='.$sel_course.'&sel_branch='.$sel_branch.'&EmId='.$EmId.'&sel_college='. $sel_college.'" target="_blank" style="color:red; text-decoration:none;" ><i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a>');
                            array_push($ArrTblHVAlign,"center");
                        }

                        array_push($ArrTblHeadValue,'<a style="color:green; text-decoration:none;" href="TabStudRegForm.php?Z='.base64_encode("Approval").'&A='.base64_encode($StuUniqId).'&DD='.base64_encode($StuId).'" title="View Profile">View Profile</a>',
                        
                        '<input type="checkbox" name="StudentList[]" id="StudentList[]" value="'.$StuId.'" />');
                        array_push($ArrTblHVAlign,"center","center");
                    }
                    else
                    {
                        $StuMobNo='NA';
                        $StuEmailId='NA';
                        $SqlTabStuAddress="select StuMobNo, StuEmailId,StuNationality from TabStuAddress where StuUniqId='$StuUniqId' and StuId='$StuId' limit 1";
                        $ResSqlTabStuAddress=fexecute($SqlTabStuAddress);
                        $RowSqlTabStuAddress=farray_fetch($ResSqlTabStuAddress);
                        extract($RowSqlTabStuAddress);

                        $SqlTabStuReservation="select StuConstiCate,StuPhyHand as IsHandicap,StuSocialRes,StuAdmScheme,StuNonCrmCert from TabStuReservation where StuUniqId='$StuUniqId' and StuId='$StuId' limit 1";
                        $ResTabStuReservation=fexecute($SqlTabStuReservation);
                        $DataTabStuReservation=farray_fetch($ResTabStuReservation);
                        extract($DataTabStuReservation);


                        $StuPhyHand=get_val("select PhyHandName from PhyHandMaster where PhyHandId=(select StuPhyHand from TabStuReservation where StuUniqId='$StuUniqId' limit 1) limit 1","PhyHandName");
                        if($StuPhyHand==''){$StuPhyHand="NA";}

                        $StuQualLvl = get_val("SELECT MAX(StuQualLvl) as StuQualLvl from TabStuQualification where StuId='$StuId' and StuUniqId='$StuUniqId' and StuStat='1' limit 1","StuQualLvl");
                        $StuQualUni = get_val("SELECT StuQualUni from TabStuQualification where StuId='$StuId' and StuUniqId='$StuUniqId' and StuQualLvl='$StuQualLvl' and StuStat='1' limit 1","StuQualUni");

                        if ($StuQualLvl=="" AND PARAM_CONFIG_MODE=="HBSU" AND $PrevStuSnNo=="1") 
                        {
                            $StuQualUni = get_val("SELECT UnivBoardId FROM `UnivBoardMaster` WHERE `UnivBoardIsHome` = '1' AND `UnivBoardCurrent` = '1' AND `UnivBoardStat`= '1' and `EntryStat`='E' limit 1","UnivBoardId");
                        }

                        $UnivBoardSql = "SELECT UnivBoardIsHome,UnivBoardState,UnivBoardDist from UnivBoardMaster where UnivBoardId='$StuQualUni' and UnivBoardStat='1' and EntryStat='E' limit 1";
                        $ResUnivBoard = fexecute($UnivBoardSql);
                        $RowUnivBoard = farray_fetch($ResUnivBoard);
                        $IsHomeUniv = $RowUnivBoard['UnivBoardIsHome'];
                        $IsHomeState = $RowUnivBoard['UnivBoardState'];
                        $UnivDist = $RowUnivBoard['UnivBoardDist'];

                        $IsHomeDist=get_val("SELECT DsHome FROM `Districts` WHERE `CfDsId` = '$UnivDist' and DsStat='1' and EntryStat='E' limit 1","DsHome");
                        unset($SubAmnt);unset($All_HeadAmount);unset($ArrEachHeadAmnt);unset($ExplodeHeadAmount);unset($HeadAmountArray);

                        // Mamta
                        $RegStuCdId = get_val("SELECT CdId FROM `codes` WHERE `CdType` = 'DAdmTyp' AND CdCode = 'REG' LIMIT 1","CdId");
                        $LateStuCdId = get_val("SELECT CdId FROM `codes` WHERE `CdType` = 'DAdmTyp' AND CdCode = 'LAT' LIMIT 1","CdId");
                        $IsStuLateralOrRegular = get_val("SELECT StuAcadEmId AS AdmissionExamId from TabStuAcademic where StuStat='1' and StuId='$StuId' AND StuAcadEmId = $EmId AND StuAdmType = $LateStuCdId LIMIT 1","AdmissionExamId");

                        if ($IsStuLateralOrRegular) 
                        {
                            $StudentAdmissionMode = $LateStuCdId; // Late Entry Student
                        }
                        else
                        {
                            $StudentAdmissionMode = $RegStuCdId; // Fresh/Regular Students
                        }
                        // echo "<br>Reg / Rep -- > ".$StudentAdmissionMode;
                        // Mamta

                        $ArrOfData = GetSchemeWiseFeeDetails($SnSrNo,$sel_faculty,$sel_course,$sel_branch,$EmId,$StuGender,$StuConstiCate,$IsHandicap,$StuClgStat,$StuSocialRes,$CfCgType,$StuAppNo,$StuNationality,$IsHomeUniv,$IsHomeState,$IsHomeDist,$StuAdmScheme,$StuNonCrmCert,$StudentAdmissionMode);//,$StuNonCrmCert
                       
                        $HeadAmountArray = $ArrOfData['ArrFeeHeadAmount'];
                        
                        foreach ($HeadAmountArray as $key => $EachHeadAmountArray) 
                        {
                            foreach ($EachHeadAmountArray as $key1 => $HeadAmount) 
                            { 
                                $ExplodeHeadAmount = explode("|", $HeadAmount);
                                $ArrEachHeadAmnt[]=array_filter($ExplodeHeadAmount);
                                $All_HeadAmount[] = implode("*", $ExplodeHeadAmount);
                            }
                        }
                       
                        foreach ($ArrHeadId as $Headkey => $HId) 
                        {
                            $SubAmnt[] = array_sum(array_column($ArrEachHeadAmnt,$Headkey));
                        }
                        $AllAdmFeesTot=array_sum($SubAmnt);
                        $ArrTblHeadValue=array($Counter,$StuAppNo,$PROV_PRN_IDENTIFIER.$StuRgNo,$PROV_PRN_IDENTIFIER.$StuEnrollNo,$StudentName,$StuMobNo,$StuEmailId,$StuPhyHand,$AllAdmFeesTot,
                        
                        '<a style="color:green; text-decoration:none;" href="TabStudRegForm.php?Z='.base64_encode("Approval").'&A='.base64_encode($StuUniqId).'&DD='.base64_encode($StuId).'" title="View Profile">View Profile</a>',
                        
                        '<input type="checkbox" name="StudentList[]" id="StudentList[]" value="'.$StuId.'" />');
                        $ArrTblHVAlign=array("center","left","center","center","left","center","left","center","center","center","center");
                    } ?>
                    <tr><?
                        foreach($ArrTblHeadValue as $HeadKey => $TblHVal)
                        {
                            ?><td style="text-align:<? echo $ArrTblHVAlign[$HeadKey];?>"> <?echo $TblHVal;?></td> <? 
                        }?>
                    </tr>
                    <input type="hidden" name="AllStudentUniqueId[]" id="AllStudentUniqueId[]" value="<? echo $StuUniqId; ?>" /> <?
                } 
            }
            if($Count==0)
            { ?>
                <tr>
                    <td style="text-align:center;color:red; vertical-align:middle;" colspan="11">No Records Found...!</td>
                    <script>$("#Entpdf").prop("disabled", true);$("#Entexcl").prop("disabled", true);$("#PrintPdf1").prop("disabled", true);$("#Excel1").prop("disabled", true);</script>
                </tr><?
            }?>
        </tbody>
    </table> <?
}
else
{
    ?><div class="col-md-6 col-md-offset-4"><span style="color:red; vertical-align:middle;" >Dear User You Are Not An Authorized Person For Profille Approval.
    </span></div> <?
}
       
$StudCount=get_val("select count(distinct(a.StuUniqId)) as StudNum, a.StuId, a.StuRgNo, a.StuFirstNameEng, a.StuMidNameEng, a.StuLastNameEng, a.StuGender, a.StuBirthDate, a.EntryStat, a.RejectStat, a.StuWrkFlwMode , a.StuEnrollNo from TabStuPersonal as a inner join TabStuAcademic as b on a.StuUniqId=b.StuUniqId and a.StuStat=b.StuStat and a.StuSnNo='$sel_session' and a.StuStat='1' and b.StuAcadFacId='$sel_faculty' and b.StuAcadCoLvl='$sel_level' and b.StuAcadCoId='$sel_course' and b.StuAcadBrId='$sel_branch' and b.StuAcadEmId='$EmId' and b.StuAcadCgId='$sel_college' and a.StuStat='1' and b.StuStat='1'","StudNum"); 

$TotalCount=get_val("select Intake from cocolleges where SnNo='$sel_session' and CfCgId='$sel_college' and CfCoId='$sel_course' and CfIntkLvl='2' and CfBrId='$sel_branch' order by id desc limit 1","Intake");
if($TotalCount=='')
{
    $TotalCount=get_val("select Intake from cocolleges where SnNo='$sel_session' and CfCgId='$sel_college' and CfCoId='$sel_course'  and CfIntkLvl='3' order by id desc limit 1","Intake");
}
$VacantCount=$TotalCount-$StudCount;
if($ApproveStat=='4')
{
    ?><script>$("#btn_pdf").prop("disabled", true); </script><?
}
else{
    ?><script>$("#btn_pdf").prop("disabled", false); </script><?
}
?>
<script>
    $("#VacantSeat").val("<? echo $VacantCount; ?>"); ajax_combo3("StudentApprovalListSave.php","#StudentApprovalList","#SaveMessage","",".body_overlay","CheckCutOff");
    $("#TotalStudMsg").html("** Total Seat Count: <? echo $TotalCount; ?>");
    $("#EnrollStudMsg").html("** Enrolled Seat Count: <? echo $StudCount; ?>");
    $("#VacantStudMsg").html("** Vacant Seat Count: <? echo $VacantCount; ?>");
</script>
