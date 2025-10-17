<?
    $SpclValue="TabStudAddrDetails";
    require("TabStudPrevNext.php");
	if (PARAM_CONFIG_MODE=="BATU")
    { 
        $DomiLabel = 'Candidature Type';
        $DomicileList = "";
    }
    else
    { 
        $DomiLabel = 'Domicile';
        // Don't show this domicile in other university
        $DomicileList = " AND CdCode NOT IN('NRI','PIO','OCI','CIWGC','NEUT','JKSSS','JKLMC')";
    }
?>
<!-- Panel Start -->
<div class="panel-group submitresume" id="PanelAddrDets" style="display:none;">
    <div class="panel panel-default">
        <div class="panel-heading pull-left full_container mb10">
            <h4 class="panel-title pull-left">
                <a>Address Details</a>
            </h4>
        </div>
        <div id="collapseOne">
                <!-- Panel Body Start -->
                <div class="panel-body">
                
                    <!-- Line One Start -->
                    <div class="row" style="padding-top:6px; padding-bottom:6px;">
                        <div class="col-md-2 col-sm-12" style="display:none;">
                            <label style="padding-left:0;"  class="control-label" for="textinput">Mobile Number</label><span style="color:red"> *</span>
                            <input class="form-control input-sm" type="text" id="StuMobNo" name="StuMobNo" maxlength="10" readonly/>
                        </div>

                        <div class="col-md-4 col-sm-12"  style="display:none;">
                            <label style="padding-left:0;"  class="control-label" for="textinput">Email Id</label><!--<span style="color:red"> *</span>-->
                            <input class="form-control input-sm" type="email" id="StuEmailId" name="StuEmailId" readonly/>
                        </div>

                        <div class="col-md-4 col-sm-12">
                            <label style="padding-left:0;" id="LabelNationality" class="control-label" for="textinput">Nationality</label><span style="color:red"> *</span>
                            <? select_country("","1","","","form-control input-sm",$disabled,"",$compl,"StuNationality",'ajax_combo3("TabStudAddrDetailsSave.php","#FormTabMenu","#DivCountry","",".body_overlay","DisplayContry");');?>
                        </div>

                        <div class="col-md-4 col-sm-12">
                            <label style="padding-left:0;" id="LabelDomicile" class="control-label" for="textinput"><?php echo $DomiLabel; ?></label><span style="color:red"> *</span>
							<div id="divDom">
                            <? SelectCodes($DomicileList,"","form-control input-sm","StuDomicile",$onclick,$compl,"","DO"); ?>
							</div>
                        </div>

                        <div class="col-md-4 col-sm-12">
                            <label style="padding-left:0;" id="LabelRegion" class="control-label" for="textinput">Region</label>
                            <? SelectCodes("","","form-control input-sm","StuRegion",$onclick,$compl,"","REGN"); ?>
                        </div>
                    </div> 
                    <!-- Line One End -->

                    <!-- Line Two Start -->
                    <div class="row" style="padding-top:6px; padding-bottom:6px;">
                        <div class="col-md-12 col-sm-12">
                            <label style="padding-left:0;" id="LabelCAddress"  class="control-label" for="textinput">Correspondance Address</label><span style="color:red"> *</span>
                            <input class="form-control input-sm" type="text" id="StuAddrC" name="StuAddrC" />
                        </div>
                    </div>
                    <!-- Line Two End -->
                    
                    <!-- Line Three Start -->
                    <div class="row" style="padding-top:6px; padding-bottom:6px;">
                        <div class="col-md-2 col-sm-12" id="DivCountry">
                            <label style="padding-left:0;" id="LabelCountry" class="control-label" for="textinput">Country</label><span style="color:red"> *</span>
                            <? select_country("","1","","","form-control input-sm",$disabled,"",$compl,"StuCountryC",'ajax_combo3("TabStudAddrDetailsSave.php","#FormTabMenu","#DivStateC","",".body_overlay","CountryC");'); ?>
                        </div>

                        <div class="col-md-2 col-sm-12">
                            <label style="padding-left:0;" id="LabelState" class="control-label" for="textinput">State</label><span style="color:red"> *</span>
                            <div id="DivStateC">
                            <?
                                $condition=" where CountryId='$StuCountryC'";
                                select_state("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("TabStudAddrDetailsSave.php","#FormTabMenu","#DivDistrictC","",".body_overlay","StateC");',"StuStateC","0");
                                $condition="";
                            ?>
                            </div>
                        </div>

                        <div class="col-md-2 col-sm-12">
                            <label style="padding-left:0;" id="LabelDistrict" class="control-label" for="textinput">District</label><!--<span style="color:red"> *</span>-->
                            <div id="DivDistrictC">
                                <? 
                                select_district("1",$required,$size,"form-control input-sm",$disabled,"1",'ajax_combo3("TabStudAddrDetailsSave.php","#FormTabMenu","#DivTown","",".body_overlay","DistrictC");',"1","StuDistrictC","",$StuStateC,"0"); ?>
                            </div>
                        </div>
                        <?php if (PARAM_CONFIG_MODE!="KKH"){ ?>
                        <div class="col-md-2 col-sm-12">
                            <label style="padding-left:0;" id="LabelTehsil" class="control-label" for="textinput">Tehsil</label><!--<span style="color:red"> *</span>-->
                            <div id="DivTownC">
                            <?
                                $condition=" where CfTnDsId='$StuDistrictC'";
                                select_town("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("TabStudAddrDetailsSave.php","#FormTabMenu","#DivResponse","",".body_overlay","TownC");',"StuTehsilC","0");
                                $condition="";
                            ?>
                            </div>
                        </div>
                        <?php } ?>
                        <div class="col-md-2 col-sm-12 CityCDiv">
                            <?php 
                            if (PARAM_CONFIG_MODE=="HBSU")
                            {
                                $CityLabel = "City / Village / Area / Ward";
                            }
                            else
                            {
                                $CityLabel = "City / Village";
                            }
                            ?>
                            <label style="padding-left:0;" id="LabelCity"  class="control-label" for="textinput"><?php echo $CityLabel;?></label><span style="color:red"> *</span>
                            <input class="form-control input-sm" type="text" id="StuCityC" name="StuCityC" onkeyup="return UnChkAddress();" />
                        </div>

                        <div class="col-md-2 col-sm-12 PinCDiv">
                            <label style="padding-left:0;" id="LabelPincode" class="control-label" for="textinput">Pincode</label><span style="color:red"> *</span>
                            <input class="form-control input-sm" type="text" id="StuPinC" name="StuPinC" maxlength='6' onkeyup="return UnChkAddress();" pattern="[1-9][0-9]{5}" />
                        </div>
                    </div>
                    <!-- Line Three End -->
                    
                    <!-- Line Four Start -->
                    <div class="row" style="padding-top:6px; padding-bottom:6px;">
                        <div class="col-md-12 col-sm-12">
                            <label style="padding-left:0;" id="LabelPAddress" class="control-label" for="textinput">Permanent Address</label>
                            &nbsp;&nbsp;<input type="checkbox" name="StuSameAddr" id="StuSameAddr" value="1" onchange="ChkAddress();" /> Same as Correspondence
                            <input class="form-control input-sm" type="text" id="StuAddrP" name="StuAddrP" />
                        </div>
                    </div>
                    <!-- Line Four End -->
                   
                    <!-- Line Five Start -->
                    <div class="row" style="padding-top:6px; padding-bottom:6px;">
                        <div class="col-md-2 col-sm-12">
                            <label style="padding-left:0;" id="LabelPCountry" class="control-label" for="textinput">Country</label>
                            <? select_country("","1","","","form-control input-sm",$disabled,"",$compl,"StuCountryP",'ajax_combo3("TabStudAddrDetailsSave.php","#FormTabMenu","#DivStateP","",".body_overlay","CountryP");'); ?>
                        </div>

                        <div class="col-md-2 col-sm-12">
                            <label style="padding-left:0;" id="LabelPState" class="control-label" for="textinput">State</label>
                            <div id="DivStateP">
                            <?
                                $condition=" where CountryId='$StuCountryP'";
                                select_state("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("TabStudAddrDetailsSave.php","#FormTabMenu","#DivDistrictP","",".body_overlay","StateP");',"StuStateP","0");
                                $condition="";
                            ?>
                            </div>
                        </div>

                        <div class="col-md-2 col-sm-12">
                            <label style="padding-left:0;" id="LabelPDistrict" class="control-label" for="textinput">District</label>
                            <div id="DivDistrictP">
                                <? select_district("1",$required,$size,"form-control input-sm",$disabled,"1",'ajax_combo3("TabStudAddrDetailsSave.php","#FormTabMenu","#DivTownP","",".body_overlay","DistrictP");',"1","StuDistrictP","",$StuStateP,"0"); ?>
                            </div>
                        </div>

                        <div class="col-md-2 col-sm-12">
                            <label style="padding-left:0;" id="LabelPTehsil" class="control-label" for="textinput">Tehsil</label>
                            <div id="DivTownP">
                            <?
                                $condition=" where CfTnDsId='$StuDistrictP'";
                                select_town("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("TabStudAddrDetailsSave.php","#FormTabMenu","#DivResponse","",".body_overlay","TownP");',"StuTehsilP","0");
                                $condition="";
                            ?>
                            </div>
                        </div>

                        <div class="col-md-2 col-sm-12 CityPDiv">
                            <?php 
                            if (PARAM_CONFIG_MODE=="HBSU")
                            {
                                $PCityLabel = "City / Village / Area / Ward";
                            }
                            else
                            {
                                $PCityLabel = "City / Village";
                            }
                            ?>
                            <label style="padding-left:0;" id="LabelPCity" class="control-label" for="textinput"><?php echo $PCityLabel;?></label>
                            <input class="form-control input-sm" type="text" id="StuCityP" name="StuCityP" />
                        </div>

                        <div class="col-md-2 col-sm-12 PinPDiv">
                            <label style="padding-left:0;" id="LabelPPincode" class="control-label" for="textinput">Pincode</label>
                            <input class="form-control input-sm" type="text" id="StuPinP" name="StuPinP" maxlength="6" pattern="[1-9][0-9]{5}" />
                        </div>
                    </div>
                    <!-- Line Five End -->

                    <!-- Line Six Start -->
                    <div class="row" style="padding-top:6px; padding-bottom:6px;">
                        <div class="col-md-2 col-sm-12">
                            <input type="button" class="btn btn-primary btn-sm" name="BtnPrevious" id="BtnPrevious" onclick="return NavigateTab('<? echo $PreviousValue; ?>');" value="Previous" style="width:100%; margin-top:25px;" <? echo $PrevDisable; ?> />
                        </div>
                       
                        <div class="col-md-2 col-sm-12 col-md-offset-2">
                            <input type="button" class="ApprovDisable btn btn-primary btn-sm BtnAddrDetails" name="BtnAddrDetsSave" id="BtnAddrDetsSave" onclick='ajax_combo3("TabStudAddrDetailsSave.php","#FormTabMenu","#DivResponse","",".body_overlay","SaveAddressDetails","0");' value="Save Address Details" style="width:100%; margin-top:25px;" />
                        </div>

                        <div class="col-md-2 col-sm-12">
                            <input type="button" class="ApprovDisable btn btn-primary btn-sm BtnAddrDetails" name="BtnAddrDetsSaveC" id="BtnAddrDetsSaveC" onclick='ajax_combo3("TabStudAddrDetailsSave.php","#FormTabMenu","#DivResponse","",".body_overlay","SaveAddressDetails","1");' value="Save & Continue" style="width:100%; margin-top:25px;" />
                        </div>

                        <div class="col-md-2 col-sm-12 col-md-offset-2">
                            <input type="button" class="NextAddrTab btn btn-primary btn-sm" name="BtnNext" id="BtnNext" onclick="return NavigateTab('<? echo $NextValue; ?>');" value="Next" style="width:100%; margin-top:25px;" <? echo $NextDisable; ?> />
                        </div>
                    </div>    
                    <!-- Line Six End -->

                </div>
                <!-- Panel Body End -->
            <!-- </form> -->
        </div>
    </div>
    <input type="hidden" name="StuAddrId" id="StuAddrId" />
    <input type="hidden" name="NextTabAddrDets" id="NextTabAddrDets" value="<? echo $NextValue; ?>" />
    
</div>
<!-- Panel End -->
<?
if(PARAM_CONFIG_MODE=='SSUHS')
{
?>
<script>
    $(".CityCDiv").hide();
    $(".CityPDiv").hide();
    $(".PinCDiv").hide();
    $(".PinPDiv").hide();
</script>
<?
}
?>