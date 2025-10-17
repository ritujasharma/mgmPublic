<?
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
$Mode=$_REQUEST['Mode'];
$BtnValue="Save";
$BtnOnClick='ajax_combo3("CollegeMasterSave.php","#CollegeMaster","#SaveMsg","",".body_overlay","SaveCollege2")';
$BackPage="univ_home.php";
if(PARAM_CONFIG_MODE=="KKH"){ $HideDiv = "style='display:none;'"; }

if($Mode=="Edit")
{
    $CgId=$_REQUEST['CgId'];
    $SqlColleges="select * from Colleges where CgId='$CgId' limit 1";
    $ResColleges=fexecute($SqlColleges);
    $DataColleges=farray_fetch($ResColleges);
    extract($DataColleges);
    $sel_division=get_val("select CfDivId from Districts where CfDsId='$CfDsId' limit 1","CfDivId");
    $sel_state=get_val("select StateId from CfDivision where DivId='$sel_division' limit 1","StateId");
    $BtnValue="Update";
    $BtnOnClick='ajax_combo3("CollegeMasterSave.php","#CollegeMaster","#SaveMsg","",".body_overlay","UpdateCollege2")';
    $BackPage="CollegeMasterList.php";
    $sel_district=$CfDsId;
    $FcId=array_filter(explode("|",$CfFcId));
    $ClgStat=array_filter(explode("|",$CfCgStat));
    $ClgCate=array_filter(explode("|",$CfCgCate));
    $ClgType=array_filter(explode("|",$CfCgType));
    if ($isSLM == 1) { $checkValue = "checked"; }else{ $checkValue = ""; }
}

if(COLLEGE_CAPTION!='' and COLLEGE_CAPTION!='COLLEGE_CAPTION')
{
    $CollegeMasterCaption=COLLEGE_CAPTION;
}
else {
    $CollegeMasterCaption="College";
}
?>
<html>
<head>
<script type="text/javascript" src="../js/jsapi.js"></script>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
<script type="text/javascript">
   
    function valAlphabetic(evt) {
        var charCode;
        var e = evt; 
        charCode = (e.which) ? e.which : event.keyCode;
        if (charCode >= 97 && charCode <= 122 || charCode >= 65 && charCode <= 90 || charCode == 8 || charCode == 32) {
            return true;
        }
        else {
            return false;
        }
    }
</script>
<script type="text/javascript">
    $(document).ready(function () {
        debugger;
        try {
            enableTyping(new Array('CgNameMrth','PrincipalNameMrth','PrincipalContactMrth','CgAddressMrth'), null, 'NAME', 'mr_in',false);
        }
        catch (err) { alert("CDN Error".err); }
    });
</script>
<style type="text/css">
    .Gist_Typing_Popup_CdacImgDiv{display: none;}
</style>
<style type="text/css">
    table thead tr {
        background-color:#d8d6d4;
    }
    table thead th {
        font-size:12px;
        padding:3px !important;
        padding-left:05px !important;
    }
    table tbody td {
        font-size:12px;
        padding:2px !important;
        padding-left:05px !important;
    }
    .Print{
    border: none;
    background-color: #f5f5f5;
    color: green;
}
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<script>

function DelCollege(Id)
{
    $.confirm({
        icon: 'fa fa-trash',
        title: 'Delete',
        content: 'Are You Sure?',
        type: 'red',
        typeAnimated: true,
        buttons: {
            yes: function () {
                ajax_combo3("CollegeMasterSave.php","#CollegeMaster","#SaveMsg","",".body_overlay","DeleteCollege",Id);
            },
            cancel: function () {
                
            }
        }
    }); 
}

function PrintExcel()
{
    document.CollegeMaster.action="CollageMasterListXls.php";
    return true;
}
</script>
</head>
<body>
<form method="post" name="CollegeMaster" id="CollegeMaster" autocomplete="off" class="form-group">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading col-md-12" style="padding: 5px 0px 5px 0px;">
                    <div class="col-md-8" style="margin-left:0px; padding-top:10px;"><b><? echo $CollegeMasterCaption; ?> Master</b></div>
             </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-2">
                        <label>Faculty</label>
                        <select name="FacId[]" id="FacId" class="form-control input-sm" multiple="multiple">
                        <? 
                        $sql="select CfFacId, FcDesc from Faculty where CfFacId!='' and EntryStat='1'";
                        $result1 = $conn->query($sql);
                        while($orow1 = $result1->fetch_assoc())
                        {
                            $a1 = $orow1['CfFacId'];
                            $a2 = $orow1['FcDesc']; ?>
                            <option <? if(in_array($a1,$FcId)){?> selected <?}?> value="<?=$a1;?>"><?=$a2;?></option>
                        <? } 
                        ?>
                        <select>
                    </div>
                    <div class="form-group col-md-2">
                        <label><? echo $CollegeMasterCaption; ?> Status</label>
                        <select name="ClgStat[]" id="ClgStat" class="form-control input-sm" multiple="multiple">
                        <? 
                        $sql="select CdId, CdDesc from codes where CdType='ClgStat'";
                        $result1 = $conn->query($sql);
                        while($orow1 = $result1->fetch_assoc())
                        {
                            $a1 = $orow1['CdId'];
                            $a2 = $orow1['CdDesc']; ?>
                            <option <? if(in_array($a1,$ClgStat)){?> selected <?}?> value="<?=$a1;?>"><?=$a2;?></option>
                        <? } 
                        ?>
                        <select>
                    </div>
                    <div class="form-group col-md-2">
                        <label><? echo $CollegeMasterCaption; ?> Category</label>
                        <select name="ClgCate[]" id="ClgCate" class="form-control input-sm" multiple="multiple">
                        <? 
                        $sql1="select CdId, CdDesc from codes where CdType='ClgCate'";
                        $result11 = $conn->query($sql1);
                        while($orow1 = $result11->fetch_assoc())
                        {
                            $a1 = $orow1['CdId'];
                            $a2 = $orow1['CdDesc']; ?>
                            <option <? if(in_array($a1,$ClgCate)){?> selected <?}?> value="<?=$a1;?>"><?=$a2;?></option>
                        <? } 
                        ?>
                        <select>
                    </div>
                    <div class="form-group col-md-2">
                        <label><? echo $CollegeMasterCaption; ?> Type</label>
                        <select name="ClgType[]" id="ClgType" class="form-control input-sm" multiple="multiple">
                        <? 
                        $sql1="select CTypeId, CoType from CtCoType";
                        $result11 = $conn->query($sql1);
                        while($orow1 = $result11->fetch_assoc())
                        {
                            $a1 = $orow1['CTypeId'];
                            $a2 = $orow1['CoType']; ?>
                            <option <? if(in_array($a1,$ClgType)){?> selected <?}?> value="<?=$a1;?>"><?=$a2;?></option>
                        <? } 
                        ?>
                        <select>
                    </div>
					<div class="form-group col-md-2" id="TdCgCode">
                        <label><? echo $CollegeMasterCaption; ?> Minority Type</label>
                        <?
							$SqlMinorityMaster="SELECT MinorityId, MinorityName FROM `MinorityMaster` WHERE MinorityStat='1'";
							sel_property("CfCgMin",$SqlMinorityMaster,"MinorityId","MinorityName",$CfCgMin,$refresh,$required,$size,"form-control input-sm",$disabled,$onclick);
						?>
						<script>$("<option value='0' selected>Not Applicable</option>").insertAfter("#CfCgMin option:first");</script>
                    </div>
                    <div class="col-md-2 form-group">
						<? 
                        if (PARAM_CONFIG_MODE == 'KKH') 
                        { 
                            $NextDivId = "#TdDistrict";
                            $AjaxCombo =  'ajax_combo3("CollegeMasterSave.php","#CollegeMaster","#TdDistrict","",".body_overlay","Division")';
                        }
                        else
                        { 
                            $NextDivId = "#TdDivision";
                            $AjaxCombo = 'ajax_combo3("CollegeMasterSave.php","#CollegeMaster","#TdDivision","",".body_overlay","State")';
                        }
                        select_state("1","","","form-control input-sm",$disabled,"",$AjaxCombo); ?>
					</div>
                </div>
                
                <div class="row">
                    <div class="col-md-2 form-group" id="TdDivision" <?php echo $HideDiv; ?> >
						<? select_division("1","","","form-control input-sm",$disabled," where StateId='$sel_state'",'ajax_combo3("CollegeMasterSave.php","#CollegeMaster","#TdDistrict","",".body_overlay","Division")'); ?>
					</div>
                    <div class="col-md-2 form-group" id="TdDistrict">
						<? select_district("1","","","form-control input-sm",$disabled,"",'ajax_combo3("CollegeMasterSave.php","#CollegeMaster","#TdTown","",".body_overlay","District")'); ?>
					</div>
                    <div class="col-md-2 form-group" id="TdTown">
						<? select_town("","","","form-control input-sm",$disabled," where CfTnDsId='$sel_district'",""); ?>
					</div>
                    <div class="col-md-2 form-group">
						<? select_affilation($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onchange);?>
					</div>
					<div class="col-md-2 form-group">
						<? select_affi_status($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onchange);?>
					</div>
                    <div class="form-group col-md-2" id="TdCgCode">
                        <label><? echo $CollegeMasterCaption; ?> Code</label>
                        <input type="text" name="CgCode" id="CgCode" class="form-control input-sm" value="<?echo $CgCode;?>" maxlength="20"/>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 form-group">
						<label><? echo $CollegeMasterCaption; ?> Name</label>
						<input type="text" name="CgName" id="CgName" class="form-control input-sm" value="<?echo $CgName;?>" maxlength="200"/>
					</div>
                    <div class="col-md-6 form-group">
						<label><? echo $CollegeMasterCaption; ?> Address</label>
						<input type="text" name="CgAddress" id="CgAddress" class="form-control input-sm" value="<?echo $CgAddress;?>" maxlength="200"/>
					</div>
                </div>
                <div class="row">
                    <div class="col-md-3 form-group">
						<label>Principal Name</label> <!-- <font style="color:red;">*</font> -->
						<input type="text" name="PrincipalName" id="PrincipalName" class="form-control input-sm" value="<?echo $PrincipalName;?>" maxlength="20" />
					</div>	
					<div class="col-md-3 form-group">
						<label>Principal Email ID</label>
						<input type="email" name="PrincipalEmail" id="PrincipalEmail" class="form-control input-sm" value="<?echo $PrincipalEmail;?>" maxlength="30"/>
					</div>
                    <div class="col-md-2 form-group">
						<label>Principal Contact No.</label>
						<input type="text" name="PrincipalContact" id="PrincipalContact" class="form-control input-sm" onkeypress="javascript:return isNumber(event);" value="<?echo $PrincipalContact;?>" />
					</div>
					<div class="col-md-4 form-group">
						<label>Website Address</label>
						<input name="WebAddress" id="WebAddress" type="text" class="form-control input-sm" value="<?echo $WebAddress;?>" maxlength="300"/>
					</div>
                    <?php if(PARAM_CONFIG_MODE=="KKH"){?>
                        <div class="col-md-3 form-group">
                            <label>Co-ordinator Name</label> <!-- <font style="color:red;">*</font> -->
                            <input type="text" name="CoordiName" id="CoordiName" class="form-control input-sm" value="<?echo $CoordiName;?>" maxlength="20" />
                        </div>  
                        <div class="col-md-3 form-group">
                            <label>Co-ordinator Email ID</label>
                            <input type="email" name="CoordiEmail" id="CoordiEmail" class="form-control input-sm" value="<?echo $CoordiEmail;?>" maxlength="30"/>
                        </div>
                        <div class="col-md-2 form-group">
                            <label>Co-ordinator Contact No.</label>
                            <input type="text" name="CoordiContact" id="CoordiContact" class="form-control input-sm" onkeypress="javascript:return isNumber(event);" value="<?echo $CoordiContact;?>" />
                        </div>
                        <div class="col-md-1 form-group">
                            <label>Is SLM?</label>
                            <input type="checkbox" name="isSLM" id="isSLM" value="1" <?php echo $checkValue; ?> >
                        </div>
                    <?php } ?>
                </div>
                <?php if(PARAM_CONFIG_MODE!="KKH"){?>
                <div class="row">
                    <div class="col-md-6 form-group">
						<label><? echo $CollegeMasterCaption; ?> Name (Marathi)</label>
						<input type="text" name="CgNameMrth" id="CgNameMrth" class="form-control input-sm" value="<?echo $CgNameMrth;?>" maxlength="20" onkeypress="return valAlphabetic(event);"/>
					</div>
                    <div class="col-md-6 form-group">
						<label><? echo $CollegeMasterCaption; ?> Address (Marathi)</label>
						<input type="text" name="CgAddressMrth" id="CgAddressMrth" class="form-control input-sm" value="<?echo $CgAddressMrth;?>" maxlength="300" onkeypress="return valAlphabetic(event);"/>
					</div>
                </div>
                <?php }?>
                <div class='row'>
                    <?php if(PARAM_CONFIG_MODE!="KKH"){?>
                    <div class="col-md-3 form-group">
						<label>Principal Name (Marathi)</label> <!-- <font style="color:red;">*</font> -->
						<input type="text" name="PrincipalNameMrth" id="PrincipalNameMrth" class="form-control input-sm" value="<?echo $PrincipalNameMrth;?>" maxlength="30" onkeypress="return valAlphabetic(event);"/>
					</div>
                    <div class="col-md-3 form-group">
						<label>Principal Contact No. (Marathi)</label> <!-- <font style="color:red;">*</font> -->
						<input type="text" name="PrincipalContactMrth" id="PrincipalContactMrth" class="form-control input-sm" value="<?echo $PrincipalContactMrth;?>" onkeypress="return valAlphabetic(event);"/>
					</div>
                    <?php }?>
                    <div class="form-group col-md-1" id="SaveBtn">
                        <div style="margin-top:24px;">  
                            <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="<? echo $BtnValue; ?>" onclick='<? echo $BtnOnClick; ?>' style="width:100%;"/>
                        </div>
                    </div>
                    <div class="col-md-1">
                         <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="BtnBack" value="Back" style="margin-top:24px; width:100%;" /></a>
                    </div>
                </div>
            </div>
        </div>
        <div id="SaveMsg"></div>
    </div>
    <input type="hidden" name="CgId" id="CgId" value="<?echo $CgId;?>" />
</form>
</body>
</html>
<?
if($Mode=="Edit")
{
    $ArrHtml=['CgCode','CgName','CgAddress','sel_state','sel_division','sel_district','sel_town','PrincipalName','PrincipalContact','PrincipalEmail','WebAddress','sel_affi_type','sel_affi_stat','CfCgMin'];
    $ArrCol=['CgCode','CgName','CfAdd1','sel_state','sel_division','CfDsId','CfTnId','CfCgPrinName','CfCgPrinContact','CfCgPrinEmail','CfCgWeb','CfCgAffTo','CfCgAffStat','CfCgMin'];
    foreach($ArrHtml as $HKey => $HValue)
    {
    ?>
        <script>
            $("#<?echo $HValue;?>").val("<?echo $$ArrCol[$HKey];?>");
        </script>    
    <?        
    }

    ?><script>$('#CgCode').prop('readonly',true)</script><?
}
?>