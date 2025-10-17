<?php
session_start();
$login_id=$_SESSION['login_id'];
$SpclValue=$_REQUEST['spcl_value'];
require_once("../shared/shared_files.php");
extract($_POST); 
$WrkFlwId=get_val("SELECT WrkFlwId from CtWrkFlwMaster WHERE WrkFlwName='Approval For Profile Correction' limit 1","WrkFlwId");
if($SpclValue=="CountryC")
{
    $ArrBlank=["NewStuStateC","NewStuDistrictC", "NewStuTehsilC", "NewStuCityC", "NewStuPinC"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    $condition=" where CountryId='$NewStuCountryC'";
    select_state("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("StuAddrChangeSave.php","#StuAddrChangeForm","#DivDistrictC","",".body_overlay","StateC");',"NewStuStateC","0");
    $condition="";
	
	$Arrdisable=["NewStuStateC","NewStuDistrictC", "NewStuTehsilC"];
    foreach($Arrdisable as $ElementD)
    {
        if($NewStuCountryC!='77')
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
    $ArrBlank=["NewStuStateP","NewStuDistrictP", "NewStuTehsilP", "NewStuCityP", "NewStuPinP"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    $condition=" where CountryId='$NewStuCountryP'";
    select_state("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("StuAddrChangeSave.php","#StuAddrChangeForm","#DivDistrictP","",".body_overlay","StateP");',"NewStuStateP","0");
    $condition="";
}
elseif($SpclValue=="DisplayContry")
{
    ?><script>$("#NewStuStateC").val("27");</script><?
    $Arrdisable=["NewStuStateC","NewStuDistrictC", "NewStuTehsilC"];
    
    foreach($Arrdisable as $ElementD)
    {
        if($StuNationality!='77')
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
		?><script type="text/javascript">ajax_combo3("StuAddrChangeSave.php","#StuAddrChangeForm","#divDom","",".body_overlay","divDom");</script>
		<?
	}
	$StuCountryC=$NewStuNationality;
	$ValidArray=['NewStuCountryC'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("<? echo $$HtmlEle; ?>");</script><?
    }
    ?> <label style="padding-left:0;"  class="control-label" for="textinput">Country</label><span style="color:red"> *</span><?
    select_country("","1","","","form-control input-sm",$disabled,"",$compl,"NewStuCountryC",'ajax_combo3("StuAddrChangeSave.php","#StuAddrChangeForm","#DivStateC","",".body_overlay","CountryC");');
    ?><script type="text/javascript">ajax_combo3("StuAddrChangeSave.php","#StuAddrChangeForm","#DivStateC","",".body_overlay","CountryC");</script><?
}
elseif($SpclValue=="divDom")
{
	if($StuNationality==77)
	{
		$CondDom="DO";
	}
	else{$CondDom="FC";}
	SelectCodes("","","form-control input-sm","NewStuDomicile",$onclick,$compl,"",$CondDom);
}
elseif($SpclValue=="CountryS")
{
    $condition=" where CountryId='$NewStuCountryC'";
    select_state("","","","form-control input-sm","",$condition,'',"NewStuStateP","0");
    $condition="";
    ?><script>
        $("#NewStuStateP").val($("#NewStuStateC").val());
        $("#NewStuStateP").prop("disabled",true);
    </script><?
}
elseif($SpclValue=="CountryCE")
{
    $condition=" where CountryId='$NewStuCountryC'";
    select_state("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("StuAddrChangeSave.php","#StuAddrChangeForm","#DivDistrictC","",".body_overlay","StateC");',"NewStuStateC","0");
    $condition="";
    ?><script>
        $("#NewStuStateC").val("<? echo $SpclId; ?>");
    </script><?
}
elseif($SpclValue=="CountryPE")
{
    $condition=" where CountryId='$NewStuCountryP'";
    select_state("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("StuAddrChangeSave.php","#StuAddrChangeForm","#DivDistrictP","",".body_overlay","StateP");',"NewStuStateP","0");
    $condition="";
    ?><script>
        $("#StuStateP").val("<? echo $SpclId; ?>");
    </script><?
}
elseif($SpclValue=="StateC")
{
    $ArrBlank=["NewStuDistrictC", "NewStuTehsilC", "NewStuCityC", "NewStuPinC"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_district("1",$required,$size,"form-control input-sm",$disabled,"1",'ajax_combo3("StuAddrChangeSave.php","#StuAddrChangeForm","#DivTownC","",".body_overlay","DistrictC");',"1","NewStuDistrictC","",$NewStuStateC,"0");
    ?><script>UnChkAddress();</script><?
}
elseif($SpclValue=="StateP")
{
    $ArrBlank=["NewStuDistrictP", "NewStuTehsilP", "NewStuCityP", "NewStuPinP"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_district("1",$required,$size,"form-control input-sm",$disabled,"1",'ajax_combo3("StuAddrChangeSave.php","#StuAddrChangeForm","#DivTownP","",".body_overlay","DistrictP");',"1","NewStuDistrictP","",$NewStuStateP,"0");
}
elseif($SpclValue=="StateS")
{
    select_district("",$required,$size,"form-control input-sm","1","1",'',"1","NewStuDistrictP","",$NewStuStateC,"0");
    ?><script>
        $("#NewStuDistrictP").val($("#NewStuDistrictC").val());
        $("#NewStuDistrictP").prop("disabled",true);
    </script><?
}
elseif($SpclValue=="StateCE")
{
    $StuStateC=$_REQUEST['del_id'];
    select_district("1",$required,$size,"form-control input-sm",$disabled,"1",'ajax_combo3("StuAddrChangeSave.php","#StuAddrChangeForm","#DivTownC","",".body_overlay","DistrictC");',"1","NewStuDistrictC","",$NewStuStateC,"0");
}
elseif($SpclValue=="StatePE")
{
    $StuStateP=$_REQUEST['del_id'];
    select_district("1",$required,$size,"form-control input-sm",$disabled,"1",'ajax_combo3("StuAddrChangeSave.php","#StuAddrChangeForm","#DivTownP","",".body_overlay","DistrictP");',"1","NewStuDistrictP","",$NewStuStateP,"0");
}
elseif($SpclValue=="DistrictC")
{
    $ArrBlank=["NewStuTehsilC", "NewStuCityC", "NewStuPinC"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    
    $condition=" where CfTnDsId='$NewStuDistrictC'";
    select_town("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("StuAddrChangeSave.php","#StuAddrChangeForm","#ShowList","",".body_overlay","TownC");',"NewStuTehsilC","0");
    $condition="";
    ?><script>UnChkAddress();</script><?
}
elseif($SpclValue=="DistrictP")
{
    $ArrBlank=["NewStuTehsilP", "NewStuCityP", "NewStuPinP"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    
    $condition=" where CfTnDsId='$NewStuDistrictP'";
    select_town("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("StuAddrChangeSave.php","#StuAddrChangeForm","#ShowList","",".body_overlay","TownP");',"NewStuTehsilP","0");
    $condition="";
}
elseif($SpclValue=="DistrictS")
{
    $condition=" where CfTnDsId='$NewStuDistrictC'";
    select_town("",$required,$size,"form-control input-sm",$disabled,$condition,'',"NewStuTehsilP","0");
    $condition="";
    ?><script>
        $("#NewStuTehsilP").val($("#NewStuTehsilC").val());
        $("#NewStuTehsilP").prop("disabled",true);
    </script><?
}
elseif($SpclValue=="DistrictCE")
{
    $StuDistrictC=$_REQUEST['del_id'];
    $condition=" where CfTnDsId='$NewStuDistrictC'";
    select_town("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("StuAddrChangeSave.php","#StuAddrChangeForm","#ShowList","",".body_overlay","TownC");',"NewStuTehsilC","0");
    $condition="";
    ?><script>
        $("#NewStuTehsilC").val("<? echo $SpclId; ?>");
    </script><?
}
elseif($SpclValue=="DistrictPE")
{
    $StuDistrictP=$_REQUEST['del_id'];
    $condition=" where CfTnDsId='$NewStuDistrictP'";
    select_town("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("StuAddrChangeSave.php","#StuAddrChangeForm","#ShowList","",".body_overlay","TownP");',"NewStuTehsilP","0");
    $condition="";
    ?><script>
        $("#NewStuTehsilP").val("<? echo $SpclId; ?>");
    </script><?
    if($StuSameAddr=="1")
    {
    ?>
        <script>
            $("#NewStuAddrP").prop("disabled",true);
            $("#NewStuCountryP").prop("disabled",true);
            $("#NewStuStateP").prop("disabled",true);
            $("#NewStuDistrictP").prop("disabled",true);
            $("#NewStuTehsilP").prop("disabled",true);
            $("#NewStuCityP").prop("disabled",true);
            $("#NewStuPinP").prop("disabled",true);
        </script>
    <?
    }
}
elseif($SpclValue=="TownC")
{
    $ArrBlank=["NewStuCityC", "NewStuPinC"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script>UnChkAddress();</script><?
}
elseif($SpclValue=="TownP")
{
    $ArrBlank=["NewStuCityP", "NewStuPinP"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
}

if($_SESSION['uniq_id']==""){
    $ReqMode='1';
}else{
    $ReqMode='2';
}



if($_REQUEST['spcl_value']=='SaveRequest')
{
    //check without any chaneg if user save data 
    $ValidOldArray=['OldAddress','OldCountry','OldState','OldDistrict','OldTehsil','OldCity','OldPincode','OldAddressP','OldCountryP','OldStateP','OldDistrictP','OldTehsilP','OldCityP','OldPincodeP'];

    $ValidNewArray=['NewStuAddrC','NewStuCountryC','NewStuStateC','NewStuDistrictC','NewStuTehsilC','NewStuCityC','NewStuPinC','NewStuAddrP','NewStuCountryP','NewStuStateP','NewStuDistrictP',' NewStuTehsilP','NewStuCityP','NewStuPinP'];

    foreach($ValidOldArray as $OldElement)
    {
        $OldDataArr[]=$$OldElement;
    }
    foreach($ValidNewArray as $NewElement)
    {
        $NewDataArr[]=$$NewElement;
    }

    $result=array_diff($OldDataArr,$NewDataArr);
    if(!$result){
        new_alert('fa fa-warning', 'WARNING', 'Changes Not Found...!', 'Red', 'close','','','',$Element);
        exit();
    }
    //check empty fields
    if($StuSameAddr!="1"){
        $ValidArray=['NewStuAddrC','NewStuCountryC','NewStuStateC','NewStuDistrictC','NewStuTehsilC','NewStuCityC','NewStuPinC','NewStuAddrP','NewStuCountryP','NewStuStateP','NewStuDistrictP','NewStuTehsilP','NewStuCityP','NewStuPinP','ReasonForCorr'];
    }
    else{
        $ValidArray=['NewStuAddrC','NewStuCountryC','NewStuStateC','NewStuDistrictC','NewStuTehsilC','NewStuCityC','NewStuPinC','ReasonForCorr'];
    }
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
            exit();
        }
    }

    if($StuSameAddr!="1")
    {
        $PinPValid=pincode_validation($NewStuPinP);
        if($NewStuPinP!='' and $PinPValid=="False")
        {
            new_alert('fa fa-warning', 'Warning', 'Please Enter Valid Pincode...!', 'Red', 'close','','','','NewStuPinP','NewStuPinP');
            exit();
        }
    }

    //check duplicate 
    $ChkDup=get_val("SELECT ReqId from CorrectionRequest WHERE StuId='$StuId' and ReqType='2' and ApproveStat!='A' limit 1","ReqId");
    if ($ChkDup != '')
    {
        new_alert('fa fa-warning', 'Warning', 'Correction Request Already In Process...!', 'red', 'close','','','','');
        exit();
    }

    if($StuSameAddr=="1")
    {
        $NewStuAddrP=$NewStuAddrC;
        $NewStuCountryP=$NewStuCountryC;
        $NewStuStateP=$NewStuStateC;
        $NewStuDistrictP=$NewStuDistrictC;
        $NewStuTehsilP=$NewStuTehsilC;
        $NewStuCityP=$NewStuCityC;
        $NewStuPinP=$NewStuPinC;
    }

    //validate document
    $path="../uploads/RequestProfileChange/".$StuId;
    if(!file_exists($path))
    {
        mkdir($path,0777);
    }
    $DocStuQualFile=$_FILES['ReqChangeDoc']['name'];
    if(!empty($DocStuQualFile))
    {
        $file_extension = pathinfo($_FILES["ReqChangeDoc"]["name"], PATHINFO_EXTENSION);
        if (($_FILES["ReqChangeDoc"]["size"] > 104857600)) 
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Upload Softcopy  Less Than 100 MB...!', 'Red', 'close','','','','');
            exit();
        }
        $Rand=rand(10,100);
        $FileName="IdendityProof_".$StuId."_".$Rand.".".$file_extension;
        $FileName_Final="../uploads/RequestProfileChange/".$StuId."/".$FileName;
        move_uploaded_file($_FILES['ReqChangeDoc']['tmp_name'], $FileName_Final);
        $FinalReqChangeDoc=$FileName;
    }
    elseif(empty($DocStuQualFile))
    {
        new_alert('fa fa-warning', 'WARNING', 'Please Upload Idendity Document...!', 'Red', 'close','','','',''); exit();
    }

    //
    $GetPRN=get_val("select StuRgNo from TabStuPersonal where StuId='$StuId' limit 1","StuRgNo");
    $GetEnroll=get_val("select StuEnrollNo from TabStuPersonal where StuId='$StuId' limit 1","StuEnrollNo");
    $GetCoId=get_val("select StuAcadCoId from TabStuAcademic where StuId='$StuId' limit 1","StuAcadCoId");
    $GetBrId=get_val("select StuAcadBrId from TabStuAcademic where StuId='$StuId' limit 1","StuAcadBrId");
    $GetEmId=get_val("select StuAcadEmId from TabStuAcademic where StuId='$StuId' limit 1","StuAcadEmId");

    $NewData = $NewStuAddrC."|".$NewStuCountryC."|".$NewStuStateC."|".$NewStuDistrictC."|".$NewStuTehsilC."|".$NewStuCityC."|".$NewStuPinC."|".$NewStuAddrP."|".$NewStuCountryP."|".$NewStuStateP."|".$NewStuDistrictP."|".$NewStuTehsilP."|".$NewStuCityP."|".$NewStuPinP;
   
    $OldData = $OldAddress."|".$OldCountry."|".$OldState."|".$OldDistrict."|".$OldTehsil."|".$OldCity."|".$OldPincode."|".$OldAddressP."|".$OldCountryP."|".$OldStateP."|".$OldDistrictP."|".$OldTehsilP."|".$OldCityP."|".$OldPincodeP;
    
    $GetWrkFlwId=get_val("Select WrkFlwPId from CtWrkFlwProcess where WrkFlwId='$WrkFlwId' and WrkFlwOrder='2' limit 1","WrkFlwPId");//WrkFlwOrder='1' if payment method is there
    $SqlRequest="INSERT INTO CorrectionRequest (StuSnNo, ReqMode, StuId, StuPRN, StuEnrollNo, ReqType, EsCoId, EsEmId, EsBrId, OldData, NewData, ReqChangeDoc, ReasonForCorr,  PayStatus, EntryStat, EntryBy, EntryTime, ApproveStat)
        VALUES('$SnNo', '$ReqMode', '$StuId', '$GetPRN', '$GetEnroll', '2', '$GetCoId', '$GetBrId', '$GetEmId', '$OldData', '$NewData', '$FinalReqChangeDoc', '$ReasonForCorr', 'Y', 'E', '$login_id', '$CurrentTime', '$GetWrkFlwId')"; //PayStatus='N'  if payment method is there

    $ResRequest=fexecute($SqlRequest);
    $StuLoginId = $conn->insert_id;
    if($ResRequest)
    {
        new_alert('fa fa-check', 'Success', 'Address Correction Request Saved Successfully...!', 'Green', 'close','','','','');
        $BtnReqMode = 'UpdateRequest';
        ?>
        <script>
            $("#PatBtn").removeAttr("disabled");
            $("#BtnSaveReq").val("Update");
            $("#ReqId").val("<?= $StuLoginId ;?>");
        </script>
        <?
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'Warning', 'Unable To Save Request ....!', 'Red', 'close','','','','');
        exit();
    }
}

if($_REQUEST['spcl_value']=='UpdateRequest')
{
    //$ReqId=$_REQUEST['del_id'];
    //check empty fields
    if($StuSameAddr!="1"){
        $ValidArray=['NewStuAddrC','NewStuCountryC','NewStuStateC','NewStuDistrictC','NewStuTehsilC','NewStuCityC','NewStuPinC','NewStuAddrP','NewStuCountryP','NewStuStateP','NewStuDistrictP','NewStuTehsilP','NewStuCityP','NewStuPinP','ReasonForCorr'];
    }
    else{
        $ValidArray=['NewStuAddrC','NewStuCountryC','NewStuStateC','NewStuDistrictC','NewStuTehsilC','NewStuCityC','NewStuPinC','ReasonForCorr'];
    }
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
            exit();
        }
    }
    
    //validate document
    $path="../uploads/RequestProfileChange/".$StuId;
    if(!file_exists($path))
    {
        mkdir($path,0777);
    }
    $DocStuQualFile=$_FILES['ReqChangeDoc']['name'];
    if(!empty($DocStuQualFile))
    {
        $file_extension = pathinfo($_FILES["ReqChangeDoc"]["name"], PATHINFO_EXTENSION);
        if (($_FILES["ReqChangeDoc"]["size"] > 104857600)) 
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Upload Softcopy  Less Than 100 MB...!', 'Red', 'close','','','','');
            exit();
        }
        $Rand=rand(10,100);
        $FileName="IdendityProof_".$StuId."_".$Rand.".".$file_extension;
        $FileName_Final="../uploads/RequestProfileChange/".$StuId."/".$FileName;
        move_uploaded_file($_FILES['ReqChangeDoc']['tmp_name'], $FileName_Final);
        $FinalReqChangeDoc=$FileName;
    }
    
    if(empty($DocStuQualFile))
    {
        $Condition = '';
    }else{
        $Condition = ", ReqChangeDoc='$FinalReqChangeDoc'";
    }

    $NewData = $NewStuAddrC."|".$NewStuCountryC."|".$NewStuStateC."|".$NewStuDistrictC."|".$NewStuTehsilC."|".$NewStuCityC."|".$NewStuPinC."|".$NewStuAddrP."|".$NewStuCountryP."|".$NewStuStateP."|".$NewStuDistrictP."|".$NewStuTehsilP."|".$NewStuCityP."|".$NewStuPinP;

    $GetReqId=get_val("select ReqId from CorrectionRequest where StuId='$StuId' and ReqType='2' and RejectRemark!='-11' and PayStatus='Y' limit 1","ReqId");

    if ($GetReqId == '') {
        $SqlRequest="UPDATE CorrectionRequest SET EntryTime='$CurrentTime', NewData='$NewData', ReasonForCorr='$ReasonForCorr' $Condition WHERE ReqId='$ReqId' and ReqType='2' limit 1";
    }else{
        $GetWrkFlwId=get_val("Select WrkFlwPId from CtWrkFlwProcess where WrkFlwId='$WrkFlwId' and WrkFlwOrder='2' limit 1","WrkFlwPId");
        $SqlRequest="UPDATE CorrectionRequest SET EntryTime='$CurrentTime', NewData='$NewData', ReasonForCorr='$ReasonForCorr' $Condition, RejectRemark='-11', `ApproveStat`='$GetWrkFlwId' WHERE ReqId='$ReqId' and ReqType='2' and RejectRemark!='-11' and PayStatus='Y' limit 1";
    }
    $ResRequest=fexecute($SqlRequest);
    if($ResRequest)
    {
        new_alert('fa fa-check', 'Success', 'Name Correction Request Updated Successfully...!', 'Green', 'close','','','','');
        if ($GetReqId == '') {
        ?>
        <script type="text/javascript">
            $("#BtnSaveReq").attr("disabled","disabled");
        </script>
        <?
        }
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'Warning', 'Unable To Update Request ....!', 'Red', 'close','','','','');
        exit();
    }
}

if($_REQUEST['spcl_value']=='PayNow')
{
    //$StuId=$_REQUEST['del_id'];
    $GetWrkFlwId=get_val("Select WrkFlwPId from CtWrkFlwProcess where WrkFlwId='$WrkFlwId' and WrkFlwOrder='2' limit 1","WrkFlwPId");
    $SqlRequest="UPDATE CorrectionRequest SET PayStatus='Y', `ApproveStat`='$GetWrkFlwId', `ApproveBy`='$login_id' WHERE ReqId='$ReqId' and ReqType='2' and PayStatus='N' limit 1";
    $ResRequest=fexecute($SqlRequest);
    if($ResRequest)
    {
        new_alert('fa fa-check', 'Success', 'Payment Save Successfully...!', 'Green', 'close','','','','');
        ?>
        <script type="text/javascript">
            $("#PatBtn").attr("disabled","disabled");
            $("#BtnSaveReq").attr("disabled","disabled");
        </script>
        <?
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'Warning', 'Unable To Save Payment ....!', 'Red', 'close','','','','');
        exit();
    }
}

if($_REQUEST['spcl_value']=='ApproveRequest')
{
    //$ReqId = $_REQUEST['del_id'];
    $SqlWrkFlwData="SELECT WrkFlwPId,WrkFlwOrder,WrkFlwStatus,WrkFlwRole From CtWrkFlwProcess where WrkFlwId='$WrkFlwId'";
    $ResWrkFlwData=fexecute($SqlWrkFlwData);
    while ($DataWrkFlwData=farray_fetch($ResWrkFlwData))
    {
        extract($DataWrkFlwData);
        $ArrWrkFlwPId[]=$WrkFlwPId;
        $ArrWrkFlwStatus[]=$WrkFlwStatus;
        $ArrWrkFlwRole[]=$WrkFlwRole;
    }
    $UsrRoleId=$_SESSION['UsrRoleId'];
    $UsrRoleAutoId=get_val("select id from RoleMaster where role_id='$UsrRoleId' and role_type='LOGIN' limit 1","id");
    foreach ($ArrWrkFlwRole as $key => $value) {
        if ($value == $UsrRoleAutoId) {
            if ($ArrWrkFlwStatus[$key] !='E') {
                $NewApproveStat = $ArrWrkFlwPId[$key]+1;
                $SqlApprRequest="UPDATE CorrectionRequest SET `ApproveStat`='$NewApproveStat', `ApproveBy`='$login_id', `ApproveTime`='$CurrentTime', RejectRemark='-11' WHERE ReqId='$ReqId' and ReqType='2' and ApproveStat!='A' order by `EntryTime` DESC limit 1";
            }
            else{
                $SqlApprRequest="UPDATE CorrectionRequest SET `ApproveStat`='A', `ApproveBy`='$login_id', `ApproveTime`='$CurrentTime', RejectRemark='-11' WHERE ReqId='$ReqId' and ReqType='2' and ApproveStat!='A' order by `EntryTime` DESC limit 1";
                //final approval
                $SqlFetchPRN="SELECT * FROM CorrectionRequest WHERE ReqId='$ReqId' and ReqType='2' limit 1";
                $ResFetchPRN=fexecute($SqlFetchPRN);
                while ($DataFetchPRN=farray_fetch($ResFetchPRN))
                {
                    extract($DataFetchPRN);
                    unset($PipeArrayEsId);
                    $PipeArrayEsId= array_filter(explode("|", $NewData));
                    $SqlFinalRequest="UPDATE `TabStuAddress` SET `StuAddrC`='$PipeArrayEsId[0]', `StuCountryC`='$PipeArrayEsId[1]', `StuStateC`='$PipeArrayEsId[2]', `StuDistrictC`='$PipeArrayEsId[3]', `StuTehsilC`='$PipeArrayEsId[4]', `StuCityC`='$PipeArrayEsId[5]', `StuPinC`='$PipeArrayEsId[6]',`StuAddrP`='$PipeArrayEsId[7]', `StuCountryP`='$PipeArrayEsId[8]', `StuStateP`='$PipeArrayEsId[9]', `StuDistrictP`='$PipeArrayEsId[10]', `StuTehsilP`='$PipeArrayEsId[11]', `StuCityP`='$PipeArrayEsId[12]', `StuPinP`='$PipeArrayEsId[13]' WHERE StuId='$StuId'";
                    $ResFinalRequest=fexecute($SqlFinalRequest);
                    $SqlFinalRequest2="UPDATE `icrregnforms` SET `Addr1`='$PipeArrayEsId[0]', `Addr2`='$PipeArrayEsId[3]', `Addr3`='$PipeArrayEsId[4]', `Place`='$PipeArrayEsId[5]', `Pin`='$PipeArrayEsId[6]', `Addr1P`='$PipeArrayEsId[7]', `Addr2P`='$PipeArrayEsId[10]', `Addr3P`='$PipeArrayEsId[11]', `PlaceP`='$PipeArrayEsId[12]', `PinP`='$PipeArrayEsId[13]' WHERE StuId='$StuId'";
                    $ResFinalRequest2=fexecute($SqlFinalRequest2);
                }
            }
        }
    }
    $ResApprRequest=fexecute($SqlApprRequest);
    if($ResApprRequest)
    {
        new_alert('fa fa-check', 'Success', 'Request Approved Successfully...!', 'Green', 'close','','','','');
        ?>
        <script type="text/javascript">
            $("#BtnApproveReq").attr("disabled","disabled");
        </script>
        <?
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'Warning', 'Unable To Approve Request Payment ....!', 'Red', 'close','','','','');
        exit();
    }
}

if($_REQUEST['spcl_value']=='RejectRequest')
{
    //$ReqId=$_REQUEST['del_id'];

    //check empty fields
    $ValidArray=['RejectRemark'];
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
            exit();
        }
    }

    $GetWrkFlwId=get_val("Select WrkFlwPId from CtWrkFlwProcess where WrkFlwId='$WrkFlwId' and WrkFlwOrder='1' limit 1","WrkFlwPId");
    $SqlRequest="UPDATE CorrectionRequest SET RejectRemark='$RejectRemark', ApproveStat='$GetWrkFlwId' WHERE ReqId='$ReqId' and ApproveStat !='A' limit 1";
    $ResRequest=fexecute($SqlRequest);
    if($ResRequest)
    {
        new_alert('fa fa-check', 'Success', 'Request Rejeceted Successfully...!', 'Green', 'close','','','','');
        ?>
        <script type="text/javascript">
            $("#PatBtn").attr("disabled","disabled");
            $("#BtnSaveReq").attr("disabled","disabled");
        </script>
        <?
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'Warning', 'Unable To Save  ....!', 'Red', 'close','','','','');
        exit();
    }
}