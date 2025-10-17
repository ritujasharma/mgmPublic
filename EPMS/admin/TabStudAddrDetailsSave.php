<?
require_once("../shared/shared_files.php");
extract($_POST);
$login_id=$_SESSION['login_id'];
$SpclId=$_REQUEST['del_id'];
$SpclValue=$_REQUEST['spcl_value'];
$ArrForSInjection=[$StuNationality,$StuDomicile,$StuRegion,$StuAddrC,$StuCountryC,$StuStateC,$StuDistrictC,$StuTehsilC,$StuCityC,$StuPinC,$StuAddrP,$StuCountryP,$StuStateP,$StuDistrictP,$StuTehsilP,$StuCityP,$StuPinP,$StuAddrId];

$ArrForSInjectionMsg=['Nationality','Domicile','Region','Correspondance Address','Country','State','District','Tehsil','City / Village','Pincode','Permanent Address','Country','State','District','Tehsil','City / Village','Pincode','Hidden Element'];

SqlInjectionChk($ArrForSInjection,$ArrForSInjectionMsg);
if($SpclValue=="CountryC")
{
    $ArrBlank=["StuStateC","StuDistrictC", "StuTehsilC", "StuCityC", "StuPinC"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    $condition=" where CountryId='$StuCountryC' or  CountryId='$StuNationality'";
    select_state("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("TabStudAddrDetailsSave.php","#FormTabMenu","#DivDistrictC","",".body_overlay","StateC");',"StuStateC","0");
    $condition="";
	
    $HomeCountry=get_val("SELECT CountryId FROM `CtCountryMaster` where CountryHome='1' and CountryStat='1' and EntryStat='E' order by CountryId desc limit 1","CountryId");
	$Arrdisable=["StuStateC","StuDistrictC", "StuTehsilC"];
    foreach($Arrdisable as $ElementD)
    {
        if($StuCountryC!=$HomeCountry)
        {
        ?><script type="text/javascript">$("#<?echo $ElementD;?>").prop("disabled",true);</script><?
        }
        else
        {
            ?><script type="text/javascript">$("#<?echo $ElementD;?>").prop("disabled",false);</script><?
        }
    }
    ?><script>UnChkAddress();</script><?
}

elseif($SpclValue=="CountryP")
{
    $ArrBlank=["StuStateP","StuDistrictP", "StuTehsilP", "StuCityP", "StuPinP"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    $condition=" where CountryId='$StuCountryP'";
    select_state("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("TabStudAddrDetailsSave.php","#FormTabMenu","#DivDistrictP","",".body_overlay","StateP");',"StuStateP","0");
    $condition="";
}
elseif($SpclValue=="DisplayContry")
{
    ?><script>$("#StuStateC").val("27");</script><?
    $Arrdisable=["StuStateC","StuDistrictC", "StuTehsilC"];
    
    foreach($Arrdisable as $ElementD)
    {
        
        $HomeCountry=get_val("SELECT CountryId FROM `CtCountryMaster` where CountryHome='1' and CountryStat='1' and EntryStat='E' order by CountryId desc limit 1","CountryId");//if($StuNationality!='77')
        if($StuNationality!=$HomeCountry)
        {
        ?><script type="text/javascript">$("#<?echo $ElementD;?>").prop("disabled",true);</script><?
        }
        else
        {
            ?><script type="text/javascript">$("#<?echo $ElementD;?>").prop("disabled",false);</script><?
        }
    }

	if ($StuNationality!='') 
	{
		?><script type="text/javascript">ajax_combo3("TabStudAddrDetailsSave.php","#FormTabMenu","#divDom","",".body_overlay","divDom");</script>
		<?
    }
    
	$StuCountryC=$StuNationality;
	$ValidArray=['StuCountryC'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("<? echo $$HtmlEle; ?>");</script><?
    }
    ?> <label style="padding-left:0;"  class="control-label" for="textinput">Country</label><span style="color:red"> *</span><?
    select_country("","1","","","form-control input-sm",$disabled,"",$compl,"StuCountryC",'ajax_combo3("TabStudAddrDetailsSave.php","#FormTabMenu","#DivStateC","",".body_overlay","CountryC");');
    ?><script type="text/javascript">ajax_combo3("TabStudAddrDetailsSave.php","#FormTabMenu","#DivStateC","",".body_overlay","CountryC");</script><?
    
}
elseif($SpclValue=="divDom")
{
    // mamta
    $HomeCountry=get_val("SELECT CountryId FROM `CtCountryMaster` where CountryHome='1' and CountryStat='1' and EntryStat='E' order by CountryId desc limit 1","CountryId");
	if($StuNationality == $HomeCountry)
	{
		$CondDom="DO";
	}
	else{$CondDom="FC";}
	SelectCodes("","","form-control input-sm","StuDomicile",$onclick,$compl,"",$CondDom);
}
elseif($SpclValue=="CountryS")
{
    $condition=" where CountryId='$StuCountryC'";
    select_state("","","","form-control input-sm","",$condition,'',"StuStateP","0");
    $condition="";
    ?><script>
        $("#StuStateP").val($("#StuStateC").val());
        $("#StuStateP").prop("disabled",true);
    </script><?
}
elseif($SpclValue=="CountryCE")
{
    $condition=" where CountryId='$StuCountryC'";
    select_state("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("TabStudAddrDetailsSave.php","#FormTabMenu","#DivDistrictC","",".body_overlay","StateC");',"StuStateC","0");
    $condition="";
    ?><script>
        $("#StuStateC").val("<? echo $SpclId; ?>");
    </script><?
}
elseif($SpclValue=="CountryPE")
{
    $condition=" where CountryId='$StuCountryP'";
    select_state("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("TabStudAddrDetailsSave.php","#FormTabMenu","#DivDistrictP","",".body_overlay","StateP");',"StuStateP","0");
    $condition="";
    ?><script>
        $("#StuStateP").val("<? echo $SpclId; ?>");
    </script><?
}
elseif($SpclValue=="StateC")
{
    $ArrBlank=["StuDistrictC", "StuTehsilC", "StuCityC", "StuPinC"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_district("1",$required,$size,"form-control input-sm",$disabled,"1",'ajax_combo3("TabStudAddrDetailsSave.php","#FormTabMenu","#DivTownC","",".body_overlay","DistrictC");',"1","StuDistrictC","",$StuStateC,"0");
    ?><script>UnChkAddress();</script><?
}
elseif($SpclValue=="StateP")
{
    $ArrBlank=["StuDistrictP", "StuTehsilP", "StuCityP", "StuPinP"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_district("1",$required,$size,"form-control input-sm",$disabled,"1",'ajax_combo3("TabStudAddrDetailsSave.php","#FormTabMenu","#DivTownP","",".body_overlay","DistrictP");',"1","StuDistrictP","",$StuStateP,"0");
}
elseif($SpclValue=="StateS")
{
    select_district("",$required,$size,"form-control input-sm","1","1",'',"1","StuDistrictP","",$StuStateC,"0");
    ?><script>
        $("#StuDistrictP").val($("#StuDistrictC").val());
        $("#StuDistrictP").prop("disabled",true);
    </script><?
}
elseif($SpclValue=="StateCE")
{
    $StuStateC=$_REQUEST['del_id'];
    select_district("1",$required,$size,"form-control input-sm",$disabled,"1",'ajax_combo3("TabStudAddrDetailsSave.php","#FormTabMenu","#DivTownC","",".body_overlay","DistrictC");',"1","StuDistrictC","",$StuStateC,"0");
}
elseif($SpclValue=="StatePE")
{
    $StuStateP=$_REQUEST['del_id'];
    select_district("1",$required,$size,"form-control input-sm",$disabled,"1",'ajax_combo3("TabStudAddrDetailsSave.php","#FormTabMenu","#DivTownP","",".body_overlay","DistrictP");',"1","StuDistrictP","",$StuStateP,"0");
}
elseif($SpclValue=="DistrictC")
{
    $ArrBlank=["StuTehsilC", "StuCityC", "StuPinC"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    
    $condition=" where CfTnDsId='$StuDistrictC'";
    select_town("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("TabStudAddrDetailsSave.php","#FormTabMenu","#DivResponse","",".body_overlay","TownC");',"StuTehsilC","0");
    $condition="";
    ?><script>UnChkAddress();</script><?
}
elseif($SpclValue=="DistrictP")
{
    $ArrBlank=["StuTehsilP", "StuCityP", "StuPinP"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    
    $condition=" where CfTnDsId='$StuDistrictP'";
    select_town("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("TabStudAddrDetailsSave.php","#FormTabMenu","#DivResponse","",".body_overlay","TownP");',"StuTehsilP","0");
    $condition="";
}
elseif($SpclValue=="DistrictS")
{
    $condition=" where CfTnDsId='$StuDistrictC'";
    select_town("",$required,$size,"form-control input-sm",$disabled,$condition,'',"StuTehsilP","0");
    $condition="";
    ?><script>
        $("#StuTehsilP").val($("#StuTehsilC").val());
        $("#StuTehsilP").prop("disabled",true);
    </script><?
}
elseif($SpclValue=="DistrictCE")
{
    $StuDistrictC=$_REQUEST['del_id'];
    $condition=" where CfTnDsId='$StuDistrictC'";
    select_town("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("TabStudAddrDetailsSave.php","#FormTabMenu","#DivResponse","",".body_overlay","TownC");',"StuTehsilC","0");
    $condition="";
    ?><script>
        $("#StuTehsilC").val("<? echo $SpclId; ?>");
    </script><?
}
elseif($SpclValue=="DistrictPE")
{
    $StuDistrictP=$_REQUEST['del_id'];
    $condition=" where CfTnDsId='$StuDistrictP'";
    select_town("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("TabStudAddrDetailsSave.php","#FormTabMenu","#DivResponse","",".body_overlay","TownP");',"StuTehsilP","0");
    $condition="";
    ?><script>
        $("#StuTehsilP").val("<? echo $SpclId; ?>");
    </script><?
    if($StuSameAddr=="1")
    {
    ?>
        <script>
            $("#StuAddrP").prop("disabled",true);
            $("#StuCountryP").prop("disabled",true);
            $("#StuStateP").prop("disabled",true);
            $("#StuDistrictP").prop("disabled",true);
            $("#StuTehsilP").prop("disabled",true);
            $("#StuCityP").prop("disabled",true);
            $("#StuPinP").prop("disabled",true);
        </script>
    <?
    }
}
elseif($SpclValue=="TownC")
{
    $ArrBlank=["StuCityC", "StuPinC"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script>UnChkAddress();</script><?
}
elseif($SpclValue=="TownP")
{
    $ArrBlank=["StuCityP", "StuPinP"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
}
elseif($SpclValue=="SaveAddressDetails")
{
    // Validation Starts...
    $HomeCountry=get_val("SELECT CountryId FROM `CtCountryMaster` where CountryHome='1' and CountryStat='1' and EntryStat='E' order by CountryId desc limit 1","CountryId");
	if($StuCountryC==$HomeCountry)
	{
		$ValidArray=['StuNationality','StuDomicile','StuAddrC','StuCountryC','StuStateC','StuCityC','StuPinC'];
		//'StuMobNo',
	}
	else
	{
		$ValidArray=['StuNationality','StuDomicile','StuAddrC','StuCountryC']; // 'StuEmailId' 'StuDistrictC','StuTehsilC','StuMobNo',
	}
    
    if(PARAM_CONFIG_MODE=='SSUHS')
    {
        $ValidArray=['StuNationality','StuDomicile','StuAddrC','StuCountryC','StuStateC'];
    }
    
    foreach($ValidArray as $HtmlEle)
    {
        if(trim($$HtmlEle)=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
            exit();
        }
    }

    $PinCValid=pincode_validation($StuPinC);
    if($PinCValid=="False" and !empty($StuPinC))
    {
        new_alert('fa fa-warning', 'Warning', 'Please Enter Valid Pincode...!', 'Red', 'close','','','','StuPinC','StuPinC');
        exit();
    }

    if($StuSameAddr!="1")
    {
        $PinPValid=pincode_validation($StuPinP);
        if($StuPinP!='' and $PinPValid=="False")
        {
            new_alert('fa fa-warning', 'Warning', 'Please Enter Valid Pincode...!', 'Red', 'close','','','','StuPinP','StuPinP');
            exit();
        }
    }

    // Validation Ends...
    if($StuSameAddr=="1")
    {
        $StuAddrP=$StuAddrC;
        $StuCountryP=$StuCountryC;
        $StuStateP=$StuStateC;
        $StuDistrictP=$StuDistrictC;
        $StuTehsilP=$StuTehsilC;
        $StuCityP=$StuCityC;
        $StuPinP=$StuPinC;
    }
    else
    {
        $StuSameAddr="0";
    }
 
    if($StuAddrId=="")
    {
        $StuAddrC = mysqli_real_escape_string($conn, $StuAddrC);
        $StuAddrP = mysqli_real_escape_string($conn, $StuAddrP);
        if($StuAddrC=='')
        {
            $StuAddrC=$_POST['StuAddrC'];
        }

        if($StuAddrP=='')
        {
            $StuAddrP=$_POST['StuAddrP'];
        }

        $ChkDupliForAdd=get_val("select StuId from TabStuAddress where StuId='$HidStuId' limit 1","StuId");
		if(empty($ChkDupliForAdd))
		{
            $SqlAddressDetails="INSERT INTO `TabStuAddress`(`StuUniqId`, `StuRgNo`, `StuMobNo`, `StuLandNo`, `StuEmailId`, `StuNationality`, `StuDomicile`, `StuRegion`, `StuAddrC`, `StuCountryC`, `StuStateC`, `StuDistrictC`, `StuTehsilC`, `StuCityC`, `StuPinC`, `StuSameAddr`, `StuAddrP`, `StuCountryP`, `StuStateP`, `StuDistrictP`, `StuTehsilP`, `StuCityP`, `StuPinP`, `StuStat`, `EntryRemark`, `EntryStat`, `EntryBy`, `EntryTime`,`StuId`) VALUES ('$StuUniqId', '$StuRgNo', '$StuMobNo', '$StuLandNo', '$StuEmailId', '$StuNationality', '$StuDomicile', '$StuRegion', '$StuAddrC', '$StuCountryC', '$StuStateC', '$StuDistrictC', '$StuTehsilC', '$StuCityC', '$StuPinC', '$StuSameAddr', '$StuAddrP', '$StuCountryP', '$StuStateP', '$StuDistrictP', '$StuTehsilP', '$StuCityP', '$StuPinP', '1', '$EntryRemark', 'E', '$login_id', '$CurrentTime','$HidStuId')";
            $ResAddressDetails=fexecute($SqlAddressDetails);
            $LastInsId=$conn->insert_id;
        }
        else
        {
            $LastInsId=$ChkDupliForAdd;
        }
        ?><script>$("#StuAddrId").val("<? echo $LastInsId; ?>"); $('.NextAddrTab').show();</script><?
		
        $SuccessMessage="Student Contact Details Saved Successfully...!";
        $FailureMessage="Unable To Save Student Contact Details...!";
    }
    else
    {
        if(PARAM_CONFIG_MODE!='SSUHS')
        {
            $CheckDupMob=get_val("select StuUniqId from TabStuAddress where StuUniqId!='$StuUniqId' and StuStat='1' and StuMobNo='$StuMobNo' limit 1","StuUniqId");
            if($CheckDupMob!='')
            {
                new_alert('fa fa-warning', 'Warning', 'Mobile No. Already In Use...!', 'Red', 'close','','','','');
                exit();
            }
            $CheckDupEmail=get_val("select StuUniqId from TabStuAddress where StuUniqId!='$StuUniqId' and StuStat='1' and StuEmailId='$StuEmailId' limit 1","StuUniqId");
            if($CheckDupEmail!='' and $StuEmailId!='')
            {
                new_alert('fa fa-warning', 'Warning', 'Email Address Already In Use...!', 'Red', 'close','','','','');
                exit();
            }
        }
        
        $StuAddrC = mysqli_real_escape_string($conn, $StuAddrC);
        $StuAddrP = mysqli_real_escape_string($conn, $StuAddrP);

        if($StuAddrC=='')
        {
            $StuAddrC=$_POST['StuAddrC'];
        }

        if($StuAddrP=='')
        {
            $StuAddrP=$_POST['StuAddrP'];
        }
        
        $SqlAddressDetails="UPDATE `TabStuAddress` SET `StuMobNo`='$StuMobNo', `StuLandNo`='$StuLandNo', `StuEmailId`='$StuEmailId', `StuNationality`='$StuNationality', `StuDomicile`='$StuDomicile', `StuRegion`='$StuRegion', `StuAddrC`='$StuAddrC', `StuCountryC`='$StuCountryC', `StuStateC`='$StuStateC', `StuDistrictC`='$StuDistrictC', `StuTehsilC`='$StuTehsilC', `StuCityC`='$StuCityC', `StuPinC`='$StuPinC', `StuSameAddr`='$StuSameAddr', `StuAddrP`='$StuAddrP', `StuCountryP`='$StuCountryP', `StuStateP`='$StuStateP', `StuDistrictP`='$StuDistrictP', `StuTehsilP`='$StuTehsilP', `StuCityP`='$StuCityP', `StuPinP`='$StuPinP', `StuStat`='1', `EntryBy`='$login_id', `EntryTime`='$CurrentTime' WHERE StuAddrId='$StuAddrId' LIMIT 1";

        $ResAddressDetails=fexecute($SqlAddressDetails);
        $SuccessMessage="Student Contact Details Updated Successfully...!";
        $FailureMessage="Unable To Update Student Contact Details...!";
        ?><script> $('.NextAddrTab').show();</script><?
    }

    if($ResAddressDetails)
    {
       
        if($SpclId==1)
        {
            ?>
            <script>
                ajax_combo3("TabStudRegFormSave.php","#FormTabMenu","#DivResponse","",".body_overlay",'<? echo $NextTabAddrDets; ?>');
            </script>
            <?
        }
        ?>
         <!-- Mamta -->
         <script type="text/javascript">
            //get category combo
            ajax_combo3("TabStudResDetailsSave.php","#FormTabMenu","#ConCat","",".body_overlay",'ConCat','<?=$StuNationality;?>');
            // get studymode
            ajax_combo3("TabStudAcadDetailsSave.php","#FormTabMenu","#studymode","",".body_overlay",'Studymode','<?=$StuNationality;?>');
        </script>
         <!-- Mamta -->
        <?
        $HomeCountry=get_val("SELECT CountryId FROM `CtCountryMaster` where CountryHome='1' and CountryStat='1' and EntryStat='E' order by CountryId desc limit 1","CountryId");
        $GetNationality=get_val("select StuNationality from TabStuAddress where StuUniqId='$StuUniqId' and StuStat='1' and StuId='$HidStuId'","StuNationality");
		if($GetNationality == $HomeCountry)
		{
			?><script>$("#lblpassprt").html("Passport Number");</script><?
			?><script>$("#lblFrmdt").html("Passport Valid From");</script><?
			?><script>$("#lblTodt").html("Passport Valid Till");</script><?
		}
		else
		{
			 ?><script>$("#lblpassprt").html("Passport Number<font color='red'>*</font>");</script><?
			 ?><script>$("#lblFrmdt").html("Passport Valid From<font color='red'>*</font>");</script><?
			 ?><script>$("#lblTodt").html("Passport Valid Till<font color='red'>*</font>");</script><?

             // mamta
             // change course label
             ?><script>ajax_combo3("TabStudAcadDetailsSave.php","#FormTabMenu","#CoLabel","",".body_overlay",'CoLabel','<?=$StuNationality;?>');</script><?
             // mamta
            
		}
        new_alert('fa fa-check', 'Success', $SuccessMessage, 'Green', 'close','','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'Warning', $FailureMessage, 'Red', 'close','','','','');
        exit();
    }
}
?>