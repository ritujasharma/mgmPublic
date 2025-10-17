<?
    // Fetch Data For Personal Details Tab...
    $ArrStuPersonalFields=['StuRgNo', 'StuTitleEng', 'StuTitleMar', 'StuFirstNameEng', 'StuFirstNameMar', 'StuMidNameEng', 'StuMidNameMar', 'StuLastNameEng', 'StuLastNameMar', 'StuMothNameEng', 'StuMothNameMar', 'StuFullNameEng', 'StuFullNameMar', 'StuGender', 'StuBirthDate', 'StuBirthPlace', 'StuMaritalStat', 'StuBloodGroup', 'StuMotherTongue', 'StuReligion','StuAge','StuSnNo','DteNo','StuUnivRegYear'];
    // Fetch Data For Address Details Tab...
    $ArrStuAddressFields=[ 'StuMobNo', 'StuLandNo', 'StuEmailId', 'StuNationality', 'StuDomicile', 'StuRegion', 'StuAddrC', 'StuCountryC', 'StuStateC', 'StuDistrictC', 'StuTehsilC', 'StuCityC', 'StuPinC', 'StuSameAddr', 'StuAddrP', 'StuCountryP', 'StuStateP', 'StuDistrictP', 'StuTehsilP', 'StuCityP', 'StuPinP'];
    // Fetch Data For Reservation Details Tab...
    $ArrStuReservationFields=['StuConstiCate', 'StuConstiSubCate', 'StuCaste', 'StuCasteCert', 'StuCasteValCert', 'StuNonCrmCert', 'StuNonCrmValDt', 'StuAdmQuota', 'StuMinority', 'StuPhyHand', 'StuOrphan', 'StuSocialRes','StuOrphanType','StuInHouse','StuAdmScheme','StuBPLCate'];
    
    // Fetch Data For Additional Details Tab...
    $ArrStuExtraInfoFields=['StuExtraId', 'StuOrgDonate', 'StuVoteId', 'StuAadhaarNo', 'StuPanNo','StuPassPort','StuFromDate','StuToDate', 'StuHostelAccod','StuAvailScholarship','StuDriLiceNo','StuFmlyInc','StuVisa','StuVisaFromDate','StuVisaToDate','SLM'];

    // Fetch Data For Photo & Signature Details Tab...
    $ArrStuProfSignFields=[ 'StuProfFile', 'StuSignFile'];

    if($DualMode=='DUALFORM' and !empty($StuUniqId) and $ReqStuId=='')
    {
        $ConditionStuId="";
    }
    else 
    {
        $ConditionStuId="and StuId='$ReqStuId'";
        array_push($ArrStuPersonalFields,'StuId');
        array_push($ArrStuAddressFields,'StuAddrId');
        array_push($ArrStuReservationFields,'StuResId');
        array_push($ArrStuExtraInfoFields,'StuExtraId');
        array_push($ArrStuProfSignFields,'StuProfId');
    }
    
    $SqlTabStuPersonal="SELECT `" . implode($ArrStuPersonalFields, "`, `") . "` , `StuSnNo`, StuFullNameEng as CheckStuFullNameEng FROM `TabStuPersonal` WHERE `StuUniqId`='$StuUniqId' $ConditionStuId  AND StuStat='1' LIMIT 1";
    $ResSqlTabStuPersonal=fexecute($SqlTabStuPersonal);
    $StuPersonalNumRows=mysqli_num_rows($ResSqlTabStuPersonal);
    $RowSqlTabStuPersonal=farray_fetch($ResSqlTabStuPersonal);
    
    extract($RowSqlTabStuPersonal);
    
    if(is_null($StuMaritalStat)){ $StuMaritalStat='2';}

    if(is_null($StuMotherTongue) or $StuMotherTongue=='0' or $StuMotherTongue=='')
    {
        $StuMotherTongue=get_val("SELECT LangId FROM `LanguageMaster` where LangHome='1' and LangStat='1' order by LangId desc limit 1","LangId");
    }

    foreach($ArrStuPersonalFields as $SingleField)
    {
        ?><script>$("#<? echo $SingleField; ?>").val("<? echo $$SingleField; ?>");</script><?
    }

    if($_SESSION['uniq_id'])
    {
        ?><script>$("#sel_session").val("<? echo $StuSnNo; ?>");</script><?
    }

    
    
    if($StuId=='')
    {
        ?><script>setTimeout(function(){ $("#StuMaritalStat").val('2'); }, 2000);</script><?
        ?><script>setTimeout(function(){ $("#StuMotherTongue").val('<? echo $StuMotherTongue; ?>'); }, 2000);</script><?
        ?><script>setTimeout(function(){ $("#StuReligion").val('1'); }, 2000);</script><?
        ?><script>setTimeout(function(){ $("#StuNationality").val('77'); }, 2000);</script><?
        ?><script>setTimeout(function(){ $("#StuDomicile").val('1'); }, 2000);</script><?
        ?><script>setTimeout(function(){ $("#StuCountryC").val('77'); }, 2000);</script><?
        ?><script>setTimeout(function(){ $("#StuCountryP").val('77'); }, 2000);</script><?
        ?><script>setTimeout(function(){ $("#StuStateC").val('27'); }, 2000);</script><?
        ?><script>setTimeout(function(){ $("#StuStateP").val('27'); }, 2000);</script><?
        ?><script>setTimeout(function(){ $("#StuAdmQuota").val('2'); }, 2000);</script><?
        ?><script>setTimeout(function(){ $("#StuOrgDonate").val('1'); }, 2000);</script><?
        ?><script>setTimeout(function(){ $("#StuHostelAccod").val('1'); }, 2000);</script><?
    }

    $SqlTabStuAddress="SELECT `" . implode($ArrStuAddressFields, "`, `") . "` , StuNationality as CheckNationality FROM `TabStuAddress` WHERE `StuUniqId`='$StuUniqId' AND StuStat='1' $ConditionStuId LIMIT 1";
    $ResSqlTabStuAddress=fexecute($SqlTabStuAddress);
    $RowSqlTabStuAddress=farray_fetch($ResSqlTabStuAddress);
    extract($RowSqlTabStuAddress);
    if ($StuReligion=='' or $StuReligion=='0') 
    {
        $StuReligion='1';
    }
    else
    {
        if (PARAM_CONFIG_MODE == 'SRTMU') 
        {
        ?>
        <script type="text/javascript">
            ajax_combo3("TabStudResDetailsSave.php","#FormTabMenu","#ConCat","",".body_overlay","Religion","<?php echo $StuReligion; ?>")
        </script>
        <?php
        }
    }
    ?><script>setTimeout(function(){ $("#StuReligion").val('<? echo $StuReligion;?>'); }, 2000);</script><?

   
    if($StuDomicile=='' or $StuDomicile=='0'){ $StuDomicile='1'; }
    // 28-09-2020
    if (PARAM_CONFIG_MODE=="BATU")
    {
        // Combo Based on Domicile if A-E Show All category otherwise only OPEN
        $GetDomicile = "SELECT CdId FROM `codes` WHERE `CdType` = 'DO' AND CdCode IN('NRI','PIO','OCI','CIWGC','NEUT','JKSSS','JKLMC')";
        $ResGetDom = fexecute($GetDomicile);
        while ($RowDomicile = farray_fetch($ResGetDom))
        {
            extract($RowDomicile);
            $ArrDomiId[] = $CdId; // Domicile for which category should be open
        }
        if (in_array($StuDomicile, $ArrDomiId))
        {?>
            <script>
                ajax_combo3("TabStudResDetailsSave.php","#FormTabMenu","#ConCat","",".body_overlay",'ConCat','OTM');$('#dblct').prop('disabled',true); 
            </script><?php
        }
        else
        {
            ?> 
            <script>
                ajax_combo3("TabStudResDetailsSave.php","#FormTabMenu","#ConCat","",".body_overlay",'ConCat');$('#dblct').prop('disabled',false); 
            </script> <?php
        }
    }
    else
    {
        $GetDomicile = get_val("SELECT CdId FROM `codes` WHERE `CdType` = 'DO' AND CdCode='OMS'","CdId");
        if ($GetDomicile == $StuDomicile)
        {
            ?>
            <script>
                ajax_combo3("TabStudResDetailsSave.php","#FormTabMenu","#ConCat","",".body_overlay",'ConCat','OTM');
            </script>
            <?
        }
    }
    $HomeCountry=get_val("SELECT CountryId FROM `CtCountryMaster` where CountryHome='1' and CountryStat='1' and EntryStat='E' order by CountryId desc limit 1","CountryId");
    if($StuCountryC=='' or $StuCountryC=='0') {  $StuCountryC=$HomeCountry; }
    if($StuCountryP=='' or $StuCountryP=='0') {  $StuCountryP=$HomeCountry; }
    if($StuNationality=='' or $StuNationality=='0') {  $StuNationality=$HomeCountry;  }
    
    if($StuStateC=='' or $StuStateC=='0')
    { 
        $StuStateC=get_val("SELECT StateId FROM `CtState` where CountryId='$StuCountryC' and StateStat='1' and StateHome='1' order by StateId desc limit 1 ","StateId"); 
    }
    if($StuStateP=='' or $StuStateP=='0')
    { 
        $StuStateP=$StuStateC;
    }
    $ArrOfNotDepend=['StuAddrId','StuNationality','StuDomicile','StuRegion','StuCountryC','StuCountryP','StuAddrC','StuAddrP','StuCityC','StuCityP','StuPinC','StuPinP'];
    foreach($ArrOfNotDepend as $SingleOfNotDepend)
    {
        ?><script>setTimeout(function(){ $("#<? echo $SingleOfNotDepend; ?>").val("<? echo $$SingleOfNotDepend; ?>"); }, 0);</script><?
    }
    
    ?>
    <script>
    setTimeout(function(){ ajax_combo3("TabStudAddrDetailsSave.php","#FormTabMenu","#DivStateC","","","CountryCE","<? echo $StuCountryC; ?>"); }, 0);
    setTimeout(function(){ ajax_combo3("TabStudAddrDetailsSave.php","#FormTabMenu","#DivStateP","","","CountryPE","<? echo $StuCountryP; ?>"); }, 0);
    setTimeout(function(){ ajax_combo3("TabStudAddrDetailsSave.php","#FormTabMenu","#DivDistrictC","","","StateCE","<? echo $StuStateC; ?>"); }, 0);
    setTimeout(function(){ ajax_combo3("TabStudAddrDetailsSave.php","#FormTabMenu","#DivDistrictP","","","StatePE","<? echo $StuStateP; ?>"); }, 0);
    setTimeout(function(){ ajax_combo3("TabStudAddrDetailsSave.php","#FormTabMenu","#DivTownC","","","DistrictCE","<? echo $StuDistrictC; ?>"); }, 0);
    setTimeout(function(){ ajax_combo3("TabStudAddrDetailsSave.php","#FormTabMenu","#DivTownP","","","DistrictPE","<? echo $StuDistrictP; ?>"); }, 0);
    setTimeout(function(){
    $("#StuStateP").val("<? echo $StuStateP; ?>");
    $("#StuStateC").val("<? echo $StuStateC; ?>");
    $("#StuDistrictP").val("<? echo $StuDistrictP; ?>");
    $("#StuDistrictC").val("<? echo $StuDistrictC; ?>");
    $("#StuTehsilP").val("<? echo $StuTehsilP; ?>");
    $("#StuTehsilC").val("<? echo $StuTehsilC; ?>");
    }, 8000);
    </script>
    <?

    if($StuNationality!=$HomeCountry and $StuNationality!='' and $StuNationality!='0')
    {
        ?><script>
        ajax_combo3("TabStudAddrDetailsSave.php","#FormTabMenu","#divDom","",".body_overlay","divDom");
        setTimeout(function(){
            $("#StuStateC").prop('disabled',true);
            $("#StuDistrictC").prop('disabled',true);
            $("#StuTehsilC").prop('disabled',true);
            $("#StuTehsilC").prop('disabled',true);
            $("#StuDomicile").val('<? echo $StuDomicile; ?>');
        }, 10000);
        </script><?
    }

    if($StuSameAddr==1)
    {
        ?><script>$("#StuSameAddr").prop("checked", true);</script><?
    }
    ?><script>$("#ChkStuMobNo").val("<? echo $StuMobNo; ?>");</script><?
    ?><script>$("#StuMobNo").val("<? echo $StuMobNo; ?>");</script><?
    ?><script>$("#ChkStuEmailId").val("<? echo $StuEmailId; ?>");</script><?
    ?><script>$("#StuEmailId").val("<? echo $StuEmailId; ?>");</script><?

    if($StuMobNo!='')
    {
        ?><script>$("#ChkStuMobNo").prop("readonly",true);</script><?
    }
    
    if($StuEmailId!='')
    {
        ?><script>$("#ChkStuEmailId").prop("readonly",true);</script><?
    }
?>
    <script type="text/javascript">
        function ChkAddress()
        {
            if($("#StuSameAddr").prop("checked") == true)
            {
                var StuAddrC=$("#StuAddrC").val();
                var StuCountryC=$("#StuCountryC").val();
                var StuStateC=$("#StuStateC").val();
                var StuDistrictC=$("#StuDistrictC").val();
                var StuTehsilC=$("#StuTehsilC").val();
                var StuCityC=$("#StuCityC").val();
                var StuPinC=$("#StuPinC").val();
                $("#StuAddrP").val(StuAddrC);
                $("#StuCountryP").val(StuCountryC);
                ajax_combo3("TabStudAddrDetailsSave.php","#FormTabMenu","#DivStateP","",".body_overlay","CountryS");
                ajax_combo3("TabStudAddrDetailsSave.php","#FormTabMenu","#DivDistrictP","",".body_overlay","StateS");
                ajax_combo3("TabStudAddrDetailsSave.php","#FormTabMenu","#DivTownP","",".body_overlay","DistrictS");
                $("#StuCityP").val(StuCityC);
                $("#StuPinP").val(StuPinC);
                $("#StuAddrP").prop("disabled",true);
                $("#StuCountryP").prop("disabled",true);
                $("#StuCityP").prop("disabled",true);
                $("#StuPinP").prop("disabled",true);
            }
            else
            {
                $("#StuAddrP").val("");
                $("#StuCountryP").val("");
                $("#StuStateP").val("");
                $("#StuDistrictP").val("");
                $("#StuTehsilP").val("");
                $("#StuCityP").val("");
                $("#StuPinP").val("");

                $("#StuAddrP").prop("disabled",false);
                $("#StuCountryP").prop("disabled",false);
                $("#StuStateP").prop("disabled",false);
                $("#StuDistrictP").prop("disabled",false);
                $("#StuTehsilP").prop("disabled",false);
                $("#StuCityP").prop("disabled",false);
                $("#StuPinP").prop("disabled",false);
            }
        }
        
        function UnChkAddress()
        {
            if($("#StuSameAddr").prop("checked") == true)
            {
                $("#StuSameAddr").prop("checked", false);
                $("#StuAddrP").val("");
                $("#StuCountryP").val("");
                $("#StuStateP").val("");
                $("#StuDistrictP").val("");
                $("#StuTehsilP").val("");
                $("#StuCityP").val("");
                $("#StuPinP").val("");

                $("#StuAddrP").prop("disabled",false);
                $("#StuCountryP").prop("disabled",false);
                $("#StuStateP").prop("disabled",false);
                $("#StuDistrictP").prop("disabled",false);
                $("#StuTehsilP").prop("disabled",false);
                $("#StuCityP").prop("disabled",false);
                $("#StuPinP").prop("disabled",false);
            }
        }
    </script>
<?
    // Fetch Data For Academic Details Tab...
   
    //if($StuWrkFlwMode==2)
    {
        $ArrStuAcademicFields=['StuAcadId','StuType', 'StuAdmType', 'StuAcadFacId', 'StuAcadCoLvl', 'StuAcadCoId', 'StuAcadBrId', 'StuAcadEmId', 'StuAcadCgId', 'StuAcadEsId', 'StuAcadOpCode'];
        $SqlTabStuAcademic="SELECT `" . implode($ArrStuAcademicFields, "`, `") . "` FROM `TabStuAcademic` WHERE `StuUniqId`='$StuUniqId' AND StuStat='1' and  StuId='$ReqStuId' LIMIT 1";
        $ResSqlTabStuAcademic=fexecute($SqlTabStuAcademic);
        $RowSqlTabStuAcademic=farray_fetch($ResSqlTabStuAcademic);
        extract($RowSqlTabStuAcademic);
		if(($StuAcadId=="" and $Mode=="DirectEnroll" or ($StuAcadId=="" and $DualMode=='DUALFORM') ) )//
		{
            $StuAdmType=1; // For Direct Admission - Admission Type Will Always Be Regular i.e., 1
            $EmLatEntry=get_val("SELECT EmLatEntry  FROM `Exams` where EntryStat='1' and EmId='$EmId' limit 1","EmLatEntry");
            if($EmLatEntry=='Y')
            {
                $StuAdmType=2;
            }
			$StuAcadFacId=$FacId;
			$StuAcadCoLvl=$sel_level;
			$StuAcadCoId=$sel_course;
			$StuAcadBrId=$sel_branch;
			$StuAcadEmId=$EmId;
			$StuAcadCgId=$sel_college;
        }
        foreach($ArrStuAcademicFields as $SingleField)
        {
            ?><script>$("#<? echo $SingleField; ?>").val("<? echo $$SingleField; ?>");</script><?
        }
        if($StuAcadEsId!='')
        {
            $MyString=$StuAcadEsId."*".$StuAcadOpCode;
        }?>
        <script>
              
            ajax_combo3("TabStudAcadDetailsSave.php","#FormTabMenu","#DivCourse","","","Course1","<? echo "|".$StuAcadFacId."|"; ?>","#StuAcadCoId","<? echo $StuAcadCoId?>");
            ajax_combo3("TabStudAcadDetailsSave.php","#FormTabMenu","#DivBranch","","","Course","<? echo $StuAcadBrId; ?>","#StuAcadBrId","<? echo $StuAcadBrId; ?>");
            ajax_combo3("TabStudAcadDetailsSave.php","#FormTabMenu","#DivExam","","","Branch","<? echo "|".$StuAcadCoId."|".$StuAcadBrId."|"; ?>","#StuAcadEmId","<? echo $StuAcadEmId; ?>");
            ajax_combo3("TabStudAcadDetailsSave.php","#FormTabMenu","#DivCollege","","","ShowCollege","<? echo "|".$StuAcadFacId."|".$StuAcadCoId."|".$StuAcadBrId."|".$StuAcadCoLvl."|"; ?>","#StuAcadCgId","<? echo $StuAcadCgId; ?>");   

        </script><?
       
    }
    if (PARAM_CONFIG_MODE=='BATU') 
    {
        if ($StuType!=0) 
        {
            ?><script type="text/javascript">$("#StuType").attr("disabled",false); </script>  <?
        }
    }
    $ArrCasteCerti=['2','10','11'];
    $ArrCasteValCerti=['2','10','11'];
    $ArrNonCreamyCerti=['2','10','11','3','4'];
    $ArrNonCreamyValDt=['2','10','11','3','4'];
    $SqlTabStuReservation="SELECT `" . implode($ArrStuReservationFields, "`, `") . "` FROM `TabStuReservation` WHERE `StuUniqId`='$StuUniqId' AND StuStat='1' $ConditionStuId LIMIT 1";
    $ResSqlTabStuReservation=fexecute($SqlTabStuReservation);
    $RowSqlTabStuReservation=farray_fetch($ResSqlTabStuReservation);
    extract($RowSqlTabStuReservation);
   
    if ($StuPhyHand==0 or $StuPhyHand=='' or $StuPhyHand=='-11') 
    {
        $StuPhyHand='';
        ?><script>$("#SpAbled").val("0");$("#SpAbled").prop("disabled",false); </script><?
    }
    elseif($StuPhyHand!=0)
    {
        ?><script>$("#SpAbled").val("1");</script><?
        
    }
    
    if ($StuOrphan=='0' or $StuOrphan=='') 
    {
    	$StuOrphanType='';  
        $StuOrphan=0;
    }
    
    if ($StuMinority!=0) 
    {
        ?><script>$("#dblct").val("1");</script><?
        $GetMinorityType=get_val("SELECT MinorityTypeId FROM `MinorityMaster` WHERE MinorityStat='1' and MinorityId='$StuMinority' limit 1","MinorityTypeId"); ?>
		<script>$("#MinorityTypeId").val('<? echo $GetMinorityType;?>');
		ajax_combo3("TabStudResDetailsSave.php","#FormTabMenu","#selectmino","",".body_overlay","SelectMino",'<? echo "|".$GetMinorityType."|".$StuMinority."|"; ?>'); </script><?
    }
    elseif($StuMinority==0)
    {
    	$StuMinority='';
        ?><script>$("#dblct").val("0");$("#MinorityTypeId").prop("disabled",true);</script><?
    }
    // mamta
    if (IS_INTERNATIONAL_STUD == 'true' && $StuNationality != 77) 
    {
    }
    else
    {
    ?><script type="text/javascript">
        ajax_combo3("TabStudResDetailsSave.php","#FormTabMenu","#DivConstiSubCate","",".body_overlay","ConstiCate",'<? echo "|".$StuConstiCate."|".$StuConstiSubCate."|".$StuCaste."|";?>');
    </script><?
   	}
   	// mamta
    $ArrDisableFields=['StuPhyHand','StuOrphanType','StuMinority'];
    foreach($ArrStuReservationFields as $SingleField)
    {
        $ReomoveArr=['StuSocialRes'];
        if (!in_array($SingleField, $ReomoveArr)) 
        {
            ?><script>$("#<? echo $SingleField; ?>").val("<? echo $$SingleField; ?>");</script><?
            if ($$SingleField=='' and in_array($SingleField, $ArrDisableFields)) 
            {
            	?><script type="text/javascript"> $('#<? echo $SingleField; ?>').prop("disabled",true);</script> <?
            }
            else
            {
            	?><script type="text/javascript"> $('#<? echo $SingleField; ?>').prop("disabled",false);</script> <?
            } 
        }
    }

    ?><script>setTimeout(function(){ $("#StuConstiCate").val('<? echo $StuConstiCate; ?>'); }, 1000);</script><?

    if(in_array($StuConstiCate,$ArrCasteCerti)){ ?><script>$("#StuCasteCert").val("");$("#StuCasteCert").prop("disabled",true);</script><? }
    else{ ?><script>$("#SpanStuCasteCert").show();</script><? }
    if(in_array($StuConstiCate,$ArrCasteValCerti)){ ?><script>$("#StuCasteValCert").val("");$("#StuCasteValCert").prop("disabled",true);</script><? }
    else{ ?><script>$("#SpanStuCasteValCert").show();</script><? }
    if(in_array($StuConstiCate,$ArrNonCreamyCerti)){ ?><script>$("#StuNonCrmCert").val("");$("#StuNonCrmCert").prop("disabled",true);</script><? }
    else{ ?><script>$("#SpanStuNonCrmCert").show();</script><? }
    if(in_array($StuConstiCate,$ArrNonCreamyValDt)){ ?><script>$("#StuNonCrmValDt").val("");$("#StuNonCrmValDt").prop("disabled",true);</script><? }
    else{ ?><script>$("#SpanStuNonCrmValDt").show();</script><? }

    $ArrStuSocialRes=array_filter(explode("|",$StuSocialRes));
    foreach($ArrStuSocialRes as $SingleSocialRes)
    {
        ?><script>$("#SResv<? echo $SingleSocialRes; ?>").prop("checked", true);</script><?
    }

    // Fetch Data For Additional Details Tab...
    $SqlTabStuExtraInfo="SELECT `" . implode($ArrStuExtraInfoFields, "`, `") . "` FROM `TabStuExtraInfo` WHERE `StuUniqId`='$StuUniqId' AND StuStat='1'  $ConditionStuId LIMIT 1";
    $ResSqlTabStuExtraInfo=fexecute($SqlTabStuExtraInfo);
    $RowSqlTabStuExtraInfo=farray_fetch($ResSqlTabStuExtraInfo);
    extract($RowSqlTabStuExtraInfo);
    foreach($ArrStuExtraInfoFields as $SingleField)
    {
        ?><script>$("#<? echo $SingleField; ?>").val("<? echo $$SingleField; ?>");</script><?
    }
    // mamta
    // if international student then
    if (IS_INTERNATIONAL_STUD == 'true') {
        if ($StuNationality != 77 && $StuNationality != '' && $StuNationality != 0) {
           ?>
           <script type="text/javascript">
            ajax_combo3("TabStudResDetailsSave.php","#FormTabMenu","#ConCat","",".body_overlay",'ConCat','<?=$StuNationality;?>');
            ajax_combo3("TabStudAcadDetailsSave.php","#FormTabMenu","#studymode","",".body_overlay",'Studymode','<?=$StuNationality;?>');
            ajax_combo3("TabStudAcadDetailsSave.php","#FormTabMenu","#CoLabel","",".body_overlay",'CoLabel','<?=$StuNationality;?>');
                $('#StuConstiSubCate').val("");
                $('#StuConstiSubCate').prop("disabled",true);
                $('#StuCaste').val("");
                $('#StuCaste').prop("disabled",true);
                $('#StuCasteCert').val("");
                $('#StuCasteCert').prop("disabled",true);
                $('#StuCasteValCert').val("");
                $('#StuCasteValCert').prop("disabled",true);
                $('#StuNonCrmCert').val("");
                $('#StuNonCrmCert').prop("disabled",true);
                $('#StuNonCrmValDt').val("");
                $('#StuNonCrmValDt').prop("disabled",true);
                $('#dblct').val("");
                $('#dblct').prop("disabled",true);
                $('#StuOrphan').val("");
                $('#StuOrphan').prop("disabled",true);
                $('#StuOrphanType').val("");
                $('#StuOrphanType').prop("disabled",true);
                $('#StuOrgDonate').val("");
                $('#StuOrgDonate').prop("disabled",true);
                $('#PassIssueCountry').show();
                $('#visanumber').show();
                $('#visafromdate').show();
                $('#visatodate').show();
                $('.extra-space').css("padding-top", "15px");
                $("#lblpassprt").html("Passport Number<font color='red'>*</font>");
                $("#lblFrmdt").html("Passport Valid From<font color='red'>*</font>");
                $("#lblTodt").html("Passport Valid Till<font color='red'>*</font>");
           </script>
           <?
        }
    }// mamta
    // Fetch Data For Bank Details Tab...
    $ArrStuBankDtlsFields=['StuBankId','StuBankAcntNo','StuBankIfsc','StuBankAcntType','StuBankName','StuBankAddr','StuBankBrName','StuBankMIcr','StuBankPanNo','StuBankAcntHoldName','StuBankPassBookFile','StuBankCheqBookFile'];
    $SqlTabBnkDtls="SELECT `" . implode($ArrStuBankDtlsFields, "`, `") . "` FROM `TabStuBank` WHERE `StuUniqId`='$StuUniqId' AND StuStat='1' and  StuId='$ReqStuId' LIMIT 1";
    $ResTabBnkDtls=fexecute($SqlTabBnkDtls);
    $RowSqlBnkDtls=farray_fetch($ResTabBnkDtls);
    extract($RowSqlBnkDtls);
    foreach($ArrStuBankDtlsFields as $SingleField)
    {
        ?><script>$("#<? echo $SingleField; ?>").val("<? echo $$SingleField; ?>");</script><?
    }
    if($StuBankPassBookFile!='')
    {
        $PhotoPath="../uploads/".$StuUniqId."/".$StuBankPassBookFile;
        if(!file_exists($PhotoPath))
        {
            $PhotoPath="../resources/img/camera_icon.png";
        }
        $time = date("H:i:s");
    }
    else
    {
        $PhotoPath="../resources/img/camera_icon.png";
    }
    ?><script>$("#TStuBankPassBookFile").html('<img alt="Picture"  width="150px" height="135px" id="ImgStuBankPassBookFile" src="<? echo $PhotoPath; ?>?time=<?=$time;?>" />');</script><? 

    if($StuBankCheqBookFile!='')
    {
        $PhotoPath="../uploads/".$StuUniqId."/".$StuBankCheqBookFile;
        if(!file_exists($PhotoPath))
        {
            $PhotoPath="../resources/img/camera_icon.png";
        }
        $time = date("H:i:s");
    }
    else
    {
        $PhotoPath="../resources/img/camera_icon.png";
    }
    ?><script>$("#TStuBankCheqBookFile").html('<img alt="Picture"  width="150px" height="135px" id="ImgStuBankCheqBookFile" src="<? echo $PhotoPath; ?>?time=<?=$time;?>" />');</script><? 

    
    $SqlTabStuProfSign="SELECT `" . implode($ArrStuProfSignFields, "`, `") . "` FROM `TabStuProfSign` WHERE `StuUniqId`='$StuUniqId' AND StuStat='1'    $ConditionStuId LIMIT 1";
    $ResSqlTabStuProfSign=fexecute($SqlTabStuProfSign);
    $RowSqlTabStuProfSign=farray_fetch($ResSqlTabStuProfSign);
    extract($RowSqlTabStuProfSign);
    ?>
    <script>
        $("#HidStuProfFile").val("<? echo $StuProfFile; ?>");
        $("#HidStuSignFile").val("<? echo $StuSignFile; ?>");
    </script><?
    foreach($ArrStuProfSignFields as $SingleField)
    {
        if($SingleField=="StuProfId")
        {
            ?><script>$("#<? echo $SingleField; ?>").val("<? echo $$SingleField; ?>");</script><?
        }
        else
        {
            if($$SingleField!='')
            {
                $PhotoPath="../uploads/".$StuUniqId."/".$$SingleField;
                if(!file_exists($PhotoPath))
                {
                    $PhotoPath="../resources/img/camera_icon.png";
                }
                $time = date("H:i:s");
            }
            else
            {
                $PhotoPath="../resources/img/camera_icon.png";
            }
            ?><script>$("#T<? echo $SingleField; ?>").html('<img alt="Picture"  width="150px" height="135px" id="Img<? echo $SingleField; ?>" src="<? echo $PhotoPath; ?>?time=<?=$time;?>" />');</script><?
        }
    }

    // Fetch Data For Insurance And Guardian Details Tab...
    $ArrStuInsuGuaFields=['StuGuardId','StuNomineeName', 'StuNomineeDOB', 'StuNomineeRelation', 'StuGuardName', 'StuGuardOccupation','StuGuardMob','StuGuardRelation','StuFamilyJson'];
    $SqlTabStuInsuGuaInfo="SELECT `" . implode($ArrStuInsuGuaFields, "`, `") . "` FROM `TabStuGuardInfo` WHERE `StuUniqId`='$StuUniqId' AND StuGuardStat='1' AND StuNomineeStat='1' and  StuId='$ReqStuId' LIMIT 1";
    $ResSqlTabStuInsuGuaInfo=fexecute($SqlTabStuInsuGuaInfo);
    $RowSqlTabStuInsuGuaInfo=farray_fetch($ResSqlTabStuInsuGuaInfo);
    extract($RowSqlTabStuInsuGuaInfo);
    if (!empty($StuFamilyJson)) 
    {
        $DecodeFamilyInfo = json_decode($StuFamilyJson,true);
        foreach ($DecodeFamilyInfo as $IndexFI => $SingleInfoOf) 
        {
            foreach ($SingleInfoOf as $InfoIndex => $ParentInfo) 
            {
                ?><script>$("#<?php echo $InfoIndex; ?>").val("<?php echo $ParentInfo; ?>");</script><?
            }
        }
    }

    foreach($ArrStuInsuGuaFields as $SingleField)
    {
        if($SingleField != 'StuFamilyJson')
        {
            ?><script>$("#<? echo $SingleField; ?>").val("<? echo $$SingleField; ?>");</script><?
        }
    }
    // Fetch Data For Experience Details
    $ArrStuExperienceFields=['StuExpId','StuExpType', 'StuExpOrgName', 'StuExpDesignation', 'StuExpFromDate', 'StuExpToDate','StuExpTot','StuExpSubject','StuExpFile'];
    $SqlTabStuExpDetails="SELECT `" . implode($ArrStuExperienceFields, "`, `") . "` FROM `TabStuExpDetails` WHERE `StuUniqId`='$StuUniqId' AND `StuExpStat`='1' AND `EntryStat`='1' and  StuId='$ReqStuId'";
    $ResTabStuExp=fexecute($SqlTabStuExpDetails);
    $RowSqlTabStuExp=farray_fetch($ResTabStuExp);
    extract($RowSqlTabStuExp);
    if ($StuExpId=='') 
    {   ?>
        <script> 
            $("#StuExpCountry").val('77');
            $("#StuExpState").val('27');
        </script>
        <?
    }
    
    // Disable Edit Mode Before / After Form Submission...
	if($EntryStat=='A')
	{
		unset($ArrWrkFlwDisEdit);
		$DisStatus=CheckStatus_3($WrkFlwId,$UsrRoleAutoId,$EntryStat);
		if($DisStatus==1 and !empty($ArrWrkFlwDisEditAS))
		{
			$ArrWrkFlwDisEdit=$ArrWrkFlwDisEditAS;
		}
		elseif($DisStatus==2 and !empty($ArrWrkFlwDisEditBS))
		{
			$ArrWrkFlwDisEdit=$ArrWrkFlwDisEditBS;
		}

		foreach($ArrWrkFlwDisEdit as $Key => $SingleWrkFlwDisEdit)
		{
			$Position=array_search($SingleWrkFlwDisEdit, $ArrTabOrder);
			$BtnClass=$ArrSaveBtnClass[$Position];
			?>
				<script>
					$(".<? echo $BtnClass; ?>").hide();
					$(".<? echo $BtnClass; ?>").attr("onclick","");
				</script>
			<?
		}
	}

$ArrOfTabPrimKeys=['StuId','StuAcadId','StuAddrId','StuExtraId','StuGuardId','StuProfId','StuResId'];
$ArrOfTabNextBtns=['NextPersTab','NextAcadTab','NextAddrTab','NextExtraTab','NextGuardTab','NextPhotoTab','NextResTab'];
foreach($ArrOfTabPrimKeys as $MyTabBtnIndex => $SingleTabPrimKeys)
{
    $SingleTabNextBtns=$ArrOfTabNextBtns[$MyTabBtnIndex];
    if($$SingleTabPrimKeys=='')
    {
        ?><script>$('.<? echo $SingleTabNextBtns; ?>').hide();</script><?
    }
    elseif($$SingleTabPrimKeys!='')
    {
        ?><script>$('.<? echo $SingleTabNextBtns; ?>').show();</script><?
    }
}
?>