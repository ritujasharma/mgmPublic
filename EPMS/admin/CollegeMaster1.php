<?
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
$Mode=$_REQUEST['Mode'];
$BtnValue="Save";
$BtnOnClick='ajax_combo3("CollegeMasterSave.php","#CollegeMaster","#SaveMsg","",".body_overlay","SaveCollege")';
$BackPage="univ_home.php";
if($Mode=="Edit")
{
    $CgId=$_REQUEST['CgId'];
    $SqlColleges="select * from Colleges where CgId='$CgId' limit 1";
    $ResColleges=fexecute($SqlColleges);
    $DataColleges=farray_fetch($ResColleges);
    extract($DataColleges);
    $sel_sup_fact=get_val("select SFacId from Faculty where CfFacId='$CfFcId' limit 1","SFacId");
    $sel_division=get_val("select CfDivId from Districts where CfDsId='$CfDsId' limit 1","CfDivId");
    $sel_state=get_val("select StateId from CfDivision where DivId='$sel_division' limit 1","StateId");
    $BtnValue="Update";
    $BtnOnClick='ajax_combo3("CollegeMasterSave.php","#CollegeMaster","#SaveMsg","",".body_overlay","UpdateCollege")';
    $BackPage="CollegeMasterList.php";
	$sel_district=$CfDsId;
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
                    <div class="col-md-8" style="margin-left:0px; padding-top:1px;"><b>College Master</b></div>
                    <div class="form-group col-md-4" style="text-align:right; margin-bottom:0px; font-size:20px;">
                        <!-- <input type="submit" name="Excel" value="Excel" class="btn btn-primary btn-xs" style="float: right;"onclick="return PrintExcel();"> -->
                        <button class="Print" type="submit" onclick="return PrintExcel();"><i class="fa fa-file-excel-o"></i></button>
                    </div>
             </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="col-md-2">
                        <? select_Sfaculty("1","","","form-control input-sm",$disabled,'','ajax_combo3("CollegeMasterSave.php","#CollegeMaster","#TdFaculty","",".body_overlay","SFaculty")'); ?>
                    </div>
                    <div class="form-group col-md-2" id="TdFaculty">
                        <? select_faculty(" and SFacId='$sel_sup_fact'","1","","","form-control input-sm",$disabled,'ajax_combo3("CollegeMasterSave.php","#CollegeMaster","#TdCgCode","",".body_overlay","Faculty")'); ?>
                    </div>
                    <div class="form-group col-md-2" id="TdCgCode">
                        <label>College Code</label>
                        <input type="text" name="CgCode" id="CgCode" class="form-control input-sm" value="<?echo $CgCode;?>"  maxlength="20" readonly />
                    </div>
                    <div class="col-md-6 form-group">
						<label>College Name</label>
						<input type="text" name="CgName" id="CgName" class="form-control input-sm" value="<?echo $CgName;?>"  maxlength="200" />
					</div>
                <?
                    $ColgAddrClass="col-md-4";
                    if(MARATHIMASTER=='True'){
                ?>
                    <div class="col-md-6 form-group">
						<label>College Name (Marathi)</label>
						<input type="text" name="CgNameMrth" id="CgNameMrth" class="form-control input-sm" value="<?echo $CgNameMrth;?>" maxlength="200" />
					</div>
                <?
                    $ColgAddrClass="col-md-6";  
                    } 
                ?>
                    <div class="<?echo $ColgAddrClass;?> form-group">
						<label>College Address</label>
						<input type="text" name="CgAddress" id="CgAddress" class="form-control input-sm" value="<?echo $CgAddress;?>" maxlength="300" />
					</div>
                <?
                    if(MARATHIMASTER=='True'){
                ?>
                    <div class="<?echo $ColgAddrClass;?> form-group">
						<label>College Address (Marathi)</label>
						<input type="text" name="CgAddressMrth" id="CgAddressMrth" class="form-control input-sm" value="<?echo $CgAddressMrth;?>" maxlength="300"/>
					</div>
                <?
                    }
                ?>
                    <div class="col-md-2 form-group">
						<? select_state("1","","","form-control input-sm",$disabled,"",'ajax_combo3("CollegeMasterSave.php","#CollegeMaster","#TdDivision","",".body_overlay","State")'); ?>
					</div>
                    <div class="col-md-2 form-group" id="TdDivision">
						<? select_division("1","","","form-control input-sm",$disabled," where StateId='$sel_state'",'ajax_combo3("CollegeMasterSave.php","#CollegeMaster","#TdDistrict","",".body_overlay","Division")'); ?>
					</div>
                    <div class="col-md-2 form-group" id="TdDistrict">
						<? select_district("1","","","form-control input-sm",$disabled,"",'ajax_combo3("CollegeMasterSave.php","#CollegeMaster","#TdTown","",".body_overlay","District")'); ?>
					</div>
                    <div class="col-md-2 form-group" id="TdTown">
						<? select_town("","","","form-control input-sm",$disabled," where CfTnDsId='$sel_district'",""); ?>
					</div>
                    <div class="col-md-3 form-group">
						<label>Principal Name</label> <!-- <font style="color:red;">*</font> -->
						<input type="text" name="PrincipalName" id="PrincipalName" class="form-control input-sm" value="<?echo $PrincipalName;?>" maxlength="200"/>
					</div>	
                <?
                    if(MARATHIMASTER=='True'){
                ?>
                    <div class="col-md-4 form-group">
						<label>Principal Name (Marathi)</label> <!-- <font style="color:red;">*</font> -->
						<input type="text" name="PrincipalNameMrth" id="PrincipalNameMrth" class="form-control input-sm" value="<?echo $PrincipalNameMrth;?>" maxlength="200"/>
					</div>
                <?
                    }
                ?>
                    <div class="col-md-3 form-group">
						<label>Principal Landline / Mobile Number</label>
						<input type="text" name="PrincipalContact" id="PrincipalContact" class="form-control input-sm" onkeypress="javascript:return isNumber(event);" value="<?echo $PrincipalContact;?>" />
					</div>
                <?
                    if(MARATHIMASTER=='True'){
                ?>
                    <div class="col-md-4 form-group">
						<label>Principal Landline / Mobile Number (Marathi)</label> <!-- <font style="color:red;">*</font> -->
						<input type="text" name="PrincipalContactMrth" id="PrincipalContactMrth" class="form-control input-sm" value="<?echo $PrincipalContactMrth;?>" />
					</div>
                <?
                    }
                ?>
					<div class="col-md-3 form-group">
						<label>Principal Email ID</label>
						<input type="email" name="PrincipalEmail" id="PrincipalEmail" class="form-control input-sm" value="<?echo $PrincipalEmail;?>" maxlength="30"/>
					</div>

					<div class="col-md-3 form-group">
						<label>Website Address</label>
						<input name="WebAddress" id="WebAddress" type="text" class="form-control input-sm" value="<?echo $WebAddress;?>" maxlength="30"/>
					</div>
                    <div class="col-md-2 form-group">
						<label>College Type</label>
						<?php sel_property("sel_clg_type","select * from " . TABLE_COL_TYPE,'CTypeId','CoType',$sel_clg_type,'0','0','','form-control input-sm','');?>
					</div>
					<!--<div class="col-md-2 form-group">
						<label>Academic College Type</label>
						<?php // sel_property("acad_sel_clg_type","select * from " . TABLE_COL_TYPE,'CTypeId','CoType',$acad_sel_clg_type,'0','0','','form-control input-sm','');?>
					</div>-->
					<div class="col-md-2 form-group">
						<? select_affilation($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onchange);?>
					</div>
					<div class="col-md-2 form-group">
						<? select_affi_status($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onchange);?>
					</div>
                    <div class="form-group col-md-1" id="SaveBtn">
                        <div style="margin-top:24px;">  
                            <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="<?echo $BtnValue;?>" onclick='<?echo $BtnOnClick;?>' style="width:100%;"/>
                        </div>
                    </div>
                   <div class="col-md-1">
                     <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:24px; width:100%;" /></a>
                </div>
                </div>
            </div>
        </div>
        <div id="CollegeList" class="table_responsive abc">
            <? require("CollegeMasterTbl.php"); ?>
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
    $ArrHtml=['sel_sup_fact','sel_faculty','CgCode','CgName','CgAddress','sel_state','sel_division','sel_district','sel_town','PrincipalName','PrincipalContact','PrincipalEmail','WebAddress','sel_clg_type','acad_sel_clg_type','sel_affi_type','sel_affi_stat'];
    $ArrCol=['sel_sup_fact','CfFcId','CgCode','CgName','CfAdd1','sel_state','sel_division','CfDsId','CfTnId','CfCgPrinName','CfCgPrinContact','CfCgPrinEmail','CfCgWeb','CfCgType','CfCgTypeAcad','CfCgAffTo','CfCgAffStat'];

    foreach($ArrHtml as $HKey => $HValue)
    {
    ?>
        <script>
            $("#<?echo $HValue;?>").val("<?echo $$ArrCol[$HKey];?>");
        </script>    
    <?        
    }

    $ArrDisable=['sel_sup_fact', 'sel_faculty'];
    foreach($ArrDisable as $DValue)
    {
    ?>
        <script>
            $("#<?echo $DValue;?>").prop('disabled',true);
        </script>    
    <?
    }
}
?>