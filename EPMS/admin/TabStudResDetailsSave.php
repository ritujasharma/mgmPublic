<?
require_once("../shared/shared_files.php");
extract($_POST);
$login_id=$_SESSION['login_id'];
$SpclId=$_REQUEST['del_id'];
$SpclValue=$_REQUEST['spcl_value'];
$ArrCasteCerti=['2','10','11'];
$ArrCasteValCerti=['2','10','11'];
$ArrNonCreamyCerti=['2','10','11','3','4'];
$ArrNonCreamyValDt=['2','10','11','3','4'];

// Mamta
// Show category combo based on nationality
if($SpclValue=='ConCat')
{
    if (PARAM_CONFIG_MODE=="BATU")
    {
        // Combo Based on Domicile if A-E Show All category otherwise only OPEN
        $GetDomicile = "SELECT CdId FROM `codes` WHERE `CdType` = 'DO' AND CdCode IN('NRI','PIO','OCI','CIWGC','NEUT','JKLMC','AIND','JKPM')";
        $ResGetDom = fexecute($GetDomicile);
        while ($RowDomicile = farray_fetch($ResGetDom))
        {
            extract($RowDomicile);
            $ArrDomiId[] = $CdId; // Domicile for which category should be open
        }
    }
    else
    {
         // Combo Based on Domicile, maharashtra or non maharashtra
        $GetDomicile = get_val("SELECT CdId FROM `codes` WHERE `CdType` = 'DO' AND CdCode='OMS'","CdId");
    }
    if (IS_INTERNATIONAL_STUD == 'true')
    {
        $HomeCountry=get_val("SELECT CountryId FROM `CtCountryMaster` where CountryHome='1' and CountryStat='1' and EntryStat='E' order by CountryId desc limit 1","CountryId");
        if ($SpclId != $HomeCountry AND $SpclId != 'undefined' AND $SpclId != 'OTM')
        {
            $ForeignCat = "select CatId, CatName from CtCatMaster where CatType='1' and CatCode = 'OPEN' and IsActive='1'"; 
            sel_property("StuConstiCate",$ForeignCat,"CatId","CatName",$StuConstiCate,"","","","form-control input-sm","");

                ?>
                <script type="text/javascript">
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
                </script>
                <?
        }
        else
        {
            if (PARAM_CONFIG_MODE=="BATU")
            {
                if (in_array($StuDomicile, $ArrDomiId)  or  $_REQUEST['del_id']=='OTM')
                {
                     $condition = " AND CatCode='OPEN'";
                    SelectCategory($condition,"1","form-control input-sm",$disabled,'ajax_combo3("TabStudResDetailsSave.php","#FormTabMenu","#DivConstiSubCate","",".body_overlay","ConstiCate");',"StuConstiCate","","1","");
                    ?>
                    <script> 
                        $('#dblct').val(""); $('#MinorityTypeId').val(""); $('#StuMinority').val(""); 
                        $('#dblct').prop('disabled',true); $('#MinorityTypeId').prop('disabled',true);$('#StuMinority').prop('disabled',true);$("#StuConstiCate").val('');
                    </script> 
                    <?php
                }
                else
                {
                     SelectCategory($condition,"1","form-control input-sm",$disabled,'ajax_combo3("TabStudResDetailsSave.php","#FormTabMenu","#DivConstiSubCate","",".body_overlay","ConstiCate");',"StuConstiCate","","1","");
                     ?> <script> $('#dblct').prop('disabled',false);$("#StuConstiCate").val(''); </script> <?php
                }
            }
            else
            {
                if ($StuDomicile==$GetDomicile or  $_REQUEST['del_id']=='OTM')
                {
                    $condition = " AND CatCode='OPEN'";
                    SelectCategory($condition,"1","form-control input-sm",$disabled,'ajax_combo3("TabStudResDetailsSave.php","#FormTabMenu","#DivConstiSubCate","",".body_overlay","ConstiCate");',"StuConstiCate","","1","");
                    ?>
                    <script>
                        $('#dblct').val(""); $('#MinorityTypeId').val("");$('#StuMinority').val("");
                        $('#dblct').prop('disabled',true); $('#MinorityTypeId').prop('disabled',true);$('#StuMinority').prop('disabled',true);$("#StuConstiCate").val('');
                    </script> <?php
                }
                else
                {
                    if(PARAM_CONFIG_MODE=="KKH"){ $condition = ""; }
                    else { $condition = " AND CatCode NOT IN('BOAREA','REMOTAREA')"; }
                    SelectCategory($condition,"1","form-control input-sm",$disabled,'ajax_combo3("TabStudResDetailsSave.php","#FormTabMenu","#DivConstiSubCate","",".body_overlay","ConstiCate");',"StuConstiCate","","1","");
                    ?> <script> $('#dblct').prop('disabled',false);$("#StuConstiCate").val(''); </script> <?php
                } 
            }
            ?>
            <script type="text/javascript">
                $('#PassIssueCountry').hide();
                $('#visanumber').hide();
                $('#visafromdate').hide();
                $('#visatodate').hide();
            </script>
            <?
        }
    }
    else
    {
        if (PARAM_CONFIG_MODE=="BATU")
        {
            if (in_array($StuDomicile, $ArrDomiId)  or  $_REQUEST['del_id']=='OTM')
            {
                 $condition = " AND CatCode='OPEN'";
                SelectCategory($condition,"1","form-control input-sm",$disabled,'ajax_combo3("TabStudResDetailsSave.php","#FormTabMenu","#DivConstiSubCate","",".body_overlay","ConstiCate");',"StuConstiCate","","1","");
                ?> <script> $('#dblct').prop('disabled',true);$("#StuConstiCate").val(''); </script> <?php
            }
            else
            {
                 SelectCategory($condition,"1","form-control input-sm",$disabled,'ajax_combo3("TabStudResDetailsSave.php","#FormTabMenu","#DivConstiSubCate","",".body_overlay","ConstiCate");',"StuConstiCate","","1","");
                 ?> <script> $('#dblct').prop('disabled',false);$("#StuConstiCate").val(''); </script> <?php
            }
        }
        else
        {
            if ($StuDomicile==$GetDomicile or  $_REQUEST['del_id']=='OTM')
            {
                $condition = " AND CatCode='OPEN'";
                SelectCategory($condition,"1","form-control input-sm",$disabled,'ajax_combo3("TabStudResDetailsSave.php","#FormTabMenu","#DivConstiSubCate","",".body_overlay","ConstiCate");',"StuConstiCate","","1","");
                ?> <script> $('#dblct').prop('disabled',true);$("#StuConstiCate").val(''); </script> <?php
            }
            else
            {
                if(PARAM_CONFIG_MODE=="KKH"){ $condition = ""; }
                else { $condition = " AND CatCode NOT IN('BOAREA','REMOTAREA')"; }
                SelectCategory($condition,"1","form-control input-sm",$disabled,'ajax_combo3("TabStudResDetailsSave.php","#FormTabMenu","#DivConstiSubCate","",".body_overlay","ConstiCate");',"StuConstiCate","","1","");
                ?> <script> $('#dblct').prop('disabled',false);$("#StuConstiCate").val(''); </script> <?php
            } 
        }
        ?>
        <script type="text/javascript">
            $('#PassIssueCountry').hide();
            $('#visanumber').hide();
            $('#visafromdate').hide();
            $('#visatodate').hide();
        </script>
        <?
    }
}
if($SpclValue=='Religion')
{
    if (PARAM_CONFIG_MODE == 'SRTMU') 
    {
        // when fetching data
        if ($del_id != '') { $StuReligion = $del_id; }
        $GetCatFromReli = get_val("SELECT Category FROM ReligionMaster WHERE ReligionId='$StuReligion' AND ReligionStat = '1' AND EntryStat = 'E' LIMIT 1","Category");
        if ($GetCatFromReli != '') 
        {
            $ExpCat = array_filter(explode('|', $GetCatFromReli));
            $catCondition = " AND CatId IN ( '" . implode($ExpCat, "', '") . "' )";
        }
        SelectCategory($catCondition,"1","form-control input-sm",$disabled,'ajax_combo3("TabStudResDetailsSave.php","#FormTabMenu","#DivConstiSubCate","",".body_overlay","ConstiCate");',"StuConstiCate","","1","");
    }
}
// Mamta
if($SpclValue=='ConstiCate')
{
    if($SpclId!='undefined')
    {
        unset($ArrSpclId);
        $ArrSpclId=explode("|",$SpclId);
        $StuConstiCate=$ArrSpclId[1]; 
        $StuConstiSubCate=$ArrSpclId[2]; 
        $StuCaste=$ArrSpclId[3]; 
        ?><script type="text/javascript">
        ajax_combo3("TabStudResDetailsSave.php","#FormTabMenu","#DivCaste","",".body_overlay","CasteCate",'<? echo "|".$StuConstiCate."|".$StuCaste."|";?>');</script>
    <?
    }
    else
    {
        ?><script type="text/javascript">ajax_combo3("TabStudResDetailsSave.php","#FormTabMenu","#DivCaste","",".body_overlay","CasteCate");</script><?
    }
    ?><script>
        $("#StuCasteCert").prop("disabled",false);
        $("#StuCasteValCert").prop("disabled",false);
        $("#StuNonCrmCert").prop("disabled",false);
        <?php if(PARAM_CONFIG_MODE=="BATU"){?>
        $("#StuNonCrmCert").attr("onchange",'ajax_combo3("TabStudResDetailsSave.php","#FormTabMenu","#DivAdmScheme","",".body_overlay","NonCrmCert")');
        <?}?>
        $("#StuNonCrmValDt").prop("disabled",false);
        $("#SpanStuCasteCert").hide();
        $("#SpanStuCasteValCert").hide();
        $("#SpanStuNonCrmCert").hide();
        $("#SpanStuNonCrmValDt").hide();
    </script><?
    if(in_array($StuConstiCate,$ArrCasteCerti)){ ?><script>$("#StuCasteCert").val("");$("#StuCasteCert").prop("disabled",true);</script><? }
    else{ ?><script>$("#SpanStuCasteCert").show();</script><? }
    if(in_array($StuConstiCate,$ArrCasteValCerti)){ ?><script>$("#StuCasteValCert").val("");$("#StuCasteValCert").prop("disabled",true);</script><? }
    else{ ?><script>$("#SpanStuCasteValCert").show();</script><? }
    if(in_array($StuConstiCate,$ArrNonCreamyCerti)){ ?><script>$("#StuNonCrmCert").val("");$("#StuNonCrmCert").prop("disabled",true);</script><? }
    else{ ?><script>$("#SpanStuNonCrmCert").show();</script><? }
    if(in_array($StuConstiCate,$ArrNonCreamyValDt)){ ?><script>$("#StuNonCrmValDt").val("");$("#StuNonCrmValDt").prop("disabled",true);</script><? }
    else{ ?><script>$("#SpanStuNonCrmValDt").show();</script><? }

    SelectSubCategory($condition,"","form-control input-sm",$disabled,'',"StuConstiSubCate","","1","",$StuConstiCate);
    
}
elseif($SpclValue=='CasteCate')
{
    if($SpclId!='undefined')
    {
        unset($ArrSpclId);
        $ArrSpclId=explode("|",$SpclId);
        $StuConstiCate=$ArrSpclId[1]; 
        $StuCaste=$ArrSpclId[2]; 
    }
    ?><script>
        $("#StuCasteCert").prop("disabled",false);
        $("#StuCasteValCert").prop("disabled",false);
        $("#StuNonCrmCert").prop("disabled",false);
         <?php if(PARAM_CONFIG_MODE=="BATU"){?>
        $("#StuNonCrmCert").attr("onchange",'ajax_combo3("TabStudResDetailsSave.php","#FormTabMenu","#DivAdmScheme","",".body_overlay","NonCrmCert")');
        <?}?>
        $("#StuNonCrmValDt").prop("disabled",false);
        $("#SpanStuCasteCert").hide();
        $("#SpanStuCasteValCert").hide();
        $("#SpanStuNonCrmCert").hide();
        $("#SpanStuNonCrmValDt").hide();
    </script><?
    if(in_array($StuConstiCate,$ArrCasteCerti)){ ?><script>$("#StuCasteCert").val("");$("#StuCasteCert").prop("disabled",true);</script><? }
    else{ ?><script>$("#SpanStuCasteCert").show();</script><? }
    if(in_array($StuConstiCate,$ArrCasteValCerti)){ ?><script>$("#StuCasteValCert").val("");$("#StuCasteValCert").prop("disabled",true);</script><? }
    else{ ?><script>$("#SpanStuCasteValCert").show();</script><? }
    if(in_array($StuConstiCate,$ArrNonCreamyCerti)){ ?><script>$("#StuNonCrmCert").val("");$("#StuNonCrmCert").prop("disabled",true);</script><? }
    else{ ?><script>$("#SpanStuNonCrmCert").show();</script><? }
    if(in_array($StuConstiCate,$ArrNonCreamyValDt)){ ?><script>$("#StuNonCrmValDt").val("");$("#StuNonCrmValDt").prop("disabled",true);</script><? }
    else{ ?><script>$("#SpanStuNonCrmValDt").show();</script><? }
    //echo " and CategoryId='$StuConstiCate'";
    SelectCaste(" and CategoryId like '%|$StuConstiCate|%'","","form-control input-sm",$disabled,'',"StuCaste","","1","",$StuCaste);
  
    if(empty($StuCaste))
    {
        $DefaultVal=get_val("select CasteId from CasteMaster where CasteStat='1' and CategoryIdDefault like '%|$StuConstiCate|%'","CasteId");
        ?><script> $('#StuCaste').val('<? echo $DefaultVal;?>');</script><?
    }
    

}
elseif($SpclValue=='NonCrmCert')
{
    if (PARAM_CONFIG_MODE=="BATU") 
    {
        $NotApplicableCondi="";
        if($StuNonCrmCert=="0")
        {
            $NotApplicableQuotaCode = "OTH";
            $NotApplicableQuotaId =  get_val("SELECT QuotaId from CtQuotaType where QuotaCode='$NotApplicableQuotaCode' and QuotaStat='1' and EntryStat='E'","QuotaId");
            $NotApplicableCondi = " and QuotaCode='$NotApplicableQuotaCode' and  QuotaId='$NotApplicableQuotaId'";
        }
        ?>
        <label style="padding-left:0;" id="LabelAdmissionScheme" class="control-label" for="textinput">Admission Scheme <span id="CompLabelAdmissionScheme" style="color:red;display:none;"> * </span></label>
        <?
        $SqlAdmScheme="SELECT QuotaId, QuotaName from CtQuotaType where QuotaStat='1' and EntryStat='E' $NotApplicableCondi order by QuotaSeq";
        sel_property("StuAdmScheme",$SqlAdmScheme,"QuotaId","QuotaName",$StuAdmScheme,$refresh,$AdmSchemerequired,$size,"form-control input-sm",$disabled,$onclick);
       
    }
}
elseif($SpclValue=='SaveReservationDetails')
{
    // Validation Starts...
    $ValidArray=['StuConstiCate'];
    if(!in_array($StuConstiCate,$ArrCasteCerti))
    {
        array_push($ValidArray,"StuCasteCert");
    }
    if(!in_array($StuConstiCate,$ArrCasteValCerti))
    {
        if(PARAM_CONFIG_MODE!='SRTMU')
        {
            array_push($ValidArray,"StuCasteValCert");
        }
    }   
    if(!in_array($StuConstiCate,$ArrNonCreamyCerti))
    {
        array_push($ValidArray,"StuNonCrmCert");
    }
    // if(!in_array($StuConstiCate,$ArrNonCreamyValDt))
    // {
    //     array_push($ValidArray,"StuNonCrmValDt");
    // }
    if (PARAM_CONFIG_MODE=='SRTMU' and $StuAdmMode!='7') 
    {
       // mamta
        if ($StuNationality == 77) {
            array_unshift($ValidArray, 'StuReligion','StuOrphan');
            $StuConstiSubCate="";
        }
        // mamta
    }
    if ($dblct=='1') 
    {
        array_unshift($ValidArray,"MinorityTypeId","StuMinority");
    }
    if ($SpAbled=='1') 
    {
        array_push($ValidArray,"StuPhyHand");
    }
    if ($StuOrphan=='13') 
    {
        array_unshift($ValidArray, 'StuOrphanType');
    }
    
    if(PARAM_CONFIG_MODE=='SRTMU')
    {
        array_push($ValidArray,'StuAdmQuota');
    }

    if(PARAM_CONFIG_MODE=='BATU')
    {
        array_push($ValidArray,'StuAdmScheme');
    }

    if(PARAM_CONFIG_MODE=='KKH')
    {
        array_push($ValidArray,'StuBPLCate');
        $RemoveEle = array("StuReligion","StuCaste","StuAdmQuota","StuOrphan");
        $ValidArray = array_diff($ValidArray, $RemoveEle);
    }

    foreach($ValidArray as $HtmlEle)
    {
        if($$HtmlEle=='')
        {
            echo $HtmlEle;
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
            exit();
        }
    }
    // Validation Ends...

    foreach($ArrSocialResvId as $SingleSocialResvId)
    {
        $ValueSocialResvId=$_REQUEST['SResv'.$SingleSocialResvId];
        if($ValueSocialResvId=="1")
        {
            $ValidSocialResvIdArray[]=$SingleSocialResvId;
        }
    }

    if(sizeof($ValidSocialResvIdArray)>0)
    {
        $StuSocialRes="|" . implode("|",$ValidSocialResvIdArray) . "|";
    }
    
    if ($SpAbled==0) 
    {
        $StuPhyHand="-11";
    }
    if(!empty($StuNonCrmValDt))
    {
        $GetSnSrNo=GetSnSrNo($sel_session);
        GetValidityDate($sel_session,$GetSnSrNo,'','24','0','0',$StuNonCrmValDt,"Non Creamy Layer Validity",'StuNonCrmValDt');
    }
    if($StuResId=='')
    {
        $SqlReservationDetails="INSERT INTO `TabStuReservation`(`StuUniqId`, `StuRgNo`, `StuConstiCate`, `StuConstiSubCate`,`StuCaste`,`StuSubCaste`,`StuInHouse`, `StuCasteCert`, `StuCasteValCert`, `StuNonCrmCert`, `StuNonCrmValDt`, `StuAdmQuota`, `StuMinority`, `StuPhyHand`, `StuOrphan`, `StuSocialRes`, `StuStat`, `EntryRemark`, `EntryStat`, `EntryBy`, `EntryTime`,`StuOrphanType`,`StuId`,`StuAdmScheme`,`StuBplCate`) VALUES ('$StuUniqId', '$StuRgNo', '$StuConstiCate', '$StuConstiSubCate', '$StuCaste', '$StuSubCaste' ,'$StuInHouse', '$StuCasteCert', '$StuCasteValCert', '$StuNonCrmCert', '$StuNonCrmValDt', '$StuAdmQuota', '$StuMinority', '$StuPhyHand', '$StuOrphan', '$StuSocialRes', '1', '$EntryRemark', 'E', '$login_id', '$CurrentTime', '$StuOrphanType','$HidStuId','$StuAdmScheme','$StuBPLCate')";
        $ResReservationDetails=fexecute($SqlReservationDetails);
        $LastInsId=$conn->insert_id; ?>
        <script>$("#StuResId").val("<? echo $LastInsId; ?>"); $('.NextResTab').show();</script><?
        $SuccessMessage="Student Reservation Details Saved Successfully...!";
        $FailureMessage="Unable To Save Student Reservation Details...!";
    }
    else
    {
        $GetStuInHouse=get_val("select StuInHouse from TabStuReservation where StuResId='$StuResId' and StuStat='1' and StuId='$ReqStuId' and StuUniqId='$StuUniqId' limit 1","StuInHouse");
        $GetStuAcadId=get_val("select StuQualId from TabStuQualification where StuId='$ReqStuId' and StuStat='1' and StuUniqId='$StuUniqId' limit 1","StuQualId");
        if ($GetStuInHouse!=$StuInHouse and $GetStuAcadId!='' and PARAM_CONFIG_MODE=='HBSU') 
        {
            new_alert('fa fa-warning', 'Warning', 'You Can Not Update In House Quota. If You Want To Update In House Quota Then Delete Qualification Details..!', 'Red', 'close','','','','');
            exit();
        }
        $SqlReservationDetails="UPDATE `TabStuReservation` SET `StuConstiCate`='$StuConstiCate', `StuConstiSubCate`='$StuConstiSubCate',  `StuCaste`='$StuCaste', `StuSubCaste`='$StuSubCaste', `StuCasteCert`='$StuCasteCert', `StuCasteValCert`='$StuCasteValCert', `StuNonCrmCert`='$StuNonCrmCert', `StuNonCrmValDt`='$StuNonCrmValDt', `StuAdmQuota`='$StuAdmQuota', `StuMinority`='$StuMinority', `StuPhyHand`='$StuPhyHand', `StuOrphan`='$StuOrphan', `StuSocialRes`='$StuSocialRes', `StuStat`='1', `EntryRemark`='$EntryRemark', `EntryStat`='E', `EntryBy`='$login_id', `EntryTime`='$CurrentTime', `StuOrphanType`='$StuOrphanType',`StuInHouse`='$StuInHouse' ,`StuAdmScheme` ='$StuAdmScheme' ,`StuBplCate`='$StuBPLCate' WHERE `StuResId`='$StuResId' LIMIT 1";
        $ResReservationDetails=fexecute($SqlReservationDetails);
        $SuccessMessage="Student Reservation Details Updated Successfully...!";
        $FailureMessage="Unable To Update Student Reservation Details...!";
    }

    
    if($ResReservationDetails)
    {
        
        $SqlPersonalDetails="UPDATE `TabStuPersonal` SET `StuReligion`='$StuReligion' where `StuUniqId`='$StuUniqId' and StuId='$HidStuId' LIMIT 1";
        $ResPersonalDetails=fexecute($SqlPersonalDetails);
        if($SpclId==1)
        {
            ?><script>
                ajax_combo3("TabStudRegFormSave.php","#FormTabMenu","#DivResponse","",".body_overlay",'<? echo $NextTabResDets; ?>');
            </script><?
        }
        $PhyHandTyp=$StuPhyHand; 
        if($StuPhyHand=='-11'){$StuPhyHand='n'; $PhyHandTyp='0';}else{$StuPhyHand='y';} 
        $UpdateIcr="update icrregnforms set `Caste`='$StuConstiCate', CfAdmiCate='$StuConstiCate', PhyHand='$StuPhyHand' , PhyHandTyp='$PhyHandTyp'  where uniq_id='$StuUniqId' and StuId='$HidStuId' LIMIT 1";  
        $ResUpdate=fexecute($UpdateIcr);

        new_alert('fa fa-check', 'Success', $SuccessMessage, 'Green', 'close','','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'Warning', $FailureMessage, 'Red', 'close','','','','');
        exit();
    }
}
if($SpclValue=='MyYsNo')
{
    if($dblct=='1')
    {
        $ValidArray=['MinorityTypeId','StuMinority'];
        foreach($ValidArray as $HtmlEle)
        {
            ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
        } 
        SelectCodes($condition,"1","form-control input-sm","MinorityTypeId",'ajax_combo3("TabStudResDetailsSave.php","#FormTabMenu","#selectmino","",".body_overlay","SelectMino");','1',"Select Minority Type","MIN_TYP",$disabled,$multicheckbox);
   
    }
    else{
        $ValidArray=['MinorityTypeId','StuMinority'];
        foreach($ValidArray as $HtmlEle)
        {
            ?><script>$("#<? echo $HtmlEle;?>").val("");$("#<? echo $HtmlEle;?>").prop("disabled",true);</script><?
        }
        SelectCodes($condition,"1","form-control input-sm","MinorityTypeId",'ajax_combo3("TabStudResDetailsSave.php","#FormTabMenu","#selectmino","",".body_overlay","SelectMino");',$compl,"Select Minority Type","",$disabled,$multicheckbox);
        ?> <!-- <script type="text/javascript">$("#selectmino").hide();$("#MYesNo").hide(); </script> --> <?
    }
}
if ($SpclValue=='SelectMino') 
{
    if($SpclId!='undefined')
    {
        unset($ArrSpclId);
        $ArrSpclId=explode("|",$SpclId);
        $MinorityTypeId=$ArrSpclId[1]; 
        $StuMinority=$ArrSpclId[2]; 
    }
    ?><label style="padding-left:0;"  class="control-label" for="textinput">Minority</label> <span style="color:red;"> * </span> <?
    $SqlMinorityMaster="SELECT MinorityId, MinorityName FROM `MinorityMaster` WHERE MinorityStat='1' and MinorityTypeId='$MinorityTypeId' ";
    sel_property("StuMinority",$SqlMinorityMaster,"MinorityId","MinorityName",$StuMinority,$refresh,$required,$size,"form-control input-sm",$disabled,$onclick);
    
}
?>