<?
    $SpclValue="TabStudResDetails";
    require("TabStudPrevNext.php");
    if(PARAM_CONFIG_MODE=="KKH")
    {
        $HideDiv = "style='display:none;'";
    }
    if (PARAM_CONFIG_MODE == 'RS') 
    {
        $AdmQuotaTitle = "Type Of Admission";
    }
    else 
    {
        $AdmQuotaTitle = "Admission Quota";
    }
?>
<!-- Panel Start -->
<div class="panel-group submitresume" id="PanelResDets" style="display:none;">
    <div class="panel panel-default">
        <div class="panel-heading pull-left full_container mb10">
            <h4 class="panel-title pull-left">
                <a>Reservation Details</a>
            </h4>
        </div>
        <div id="collapseOne">
            <!-- <form class="form-horizontal applyform" id="StudResDetailsF" name="StudResDetailsF" method="post" enctype="multipart/form-data"> -->
                <!-- Panel Body Start -->
                <div class="panel-body">
                    <!-- Line One Start -->
                    <div class="row" style="padding-top:6px; padding-bottom:6px;">
                        
                        <div class="col-md-2 col-sm-12" <?php echo $HideDiv; ?> >
                            <label style="padding-left:0;"  class="control-label" id="LabelReligion" for="textinput">Religion</label>
                            <?php
                            if (PARAM_CONFIG_MODE == 'SRTMU') 
                            {
                                $onclick = 'ajax_combo3("TabStudResDetailsSave.php","#FormTabMenu","#ConCat","",".body_overlay","Religion")';
                                $FormSubmit = 1;
                            }
                            else{ $FormSubmit = ''; $onclick = ''; }

                                $SqlReligion="select ReligionId, ReligionName from ReligionMaster where ReligionStat='1' order by ReligionName";
                                sel_property("StuReligion",$SqlReligion,'ReligionId','ReligionName',$StuReligion,$FormSubmit,'0','','form-control input-sm','',$onclick);
                            ?>
                        </div>
                        
                        <div class="col-md-2 col-sm-12">
                            <label style="padding-left:0;" class="control-label" 
                            id="LabelConstitutionalCategory" for="textinput">
                            <?php 
                            if(PARAM_CONFIG_MODE=="KKH")
                            {
                                echo "Social Category";
                                $catCondition = "";
                            }
                            else
                            {
                                echo "Constitutional Category";
                                $catCondition = " AND CatCode NOT IN('BOAREA','REMOTAREA')";
                            }
                            ?>
                            </label><span style="color:red"> *</span>
                            <div id="ConCat">
                            <? 
                            SelectCategory($catCondition,"1","form-control input-sm",$disabled,'ajax_combo3("TabStudResDetailsSave.php","#FormTabMenu","#DivConstiSubCate","",".body_overlay","ConstiCate");',"StuConstiCate","","1","");
                            ?>
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-12">
                            <label style="padding-left:0;display:none;" class="control-label" id="LabelSubCategory" for="textinput">Sub Category</label><span id="SpanConstiSubCate" style="color:red; display:none;"> *</span>
                            <div id="DivConstiSubCate" style="display:none;">
                                <? SelectSubCategory($condition,"","form-control input-sm",$disabled,'',"StuConstiSubCate","","1","",$StuConstiCate); ?>
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-12" <?php echo $HideDiv; ?> >
                            <label style="padding-left:0;" class="control-label" id="LabelCaste" for="textinput">Caste</label><span id="" style="color:red; display:none;"> *</span>
                            <div id="DivCaste">
                                <?
                                SelectCaste(" and CategoryId='$StuConstiCate'","","form-control input-sm",$disabled,'',"StuCaste","","1","",$StuCaste); ?>
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-12" <?php echo $HideDiv; ?> >
                            <label style="padding-left:0;" class="control-label" id="LabelCasteCertificate" for="textinput">Caste Certificate</label><span style="color:red;">*</span>
                            <? select_yesno("","StuCasteCert","StuCasteCert",$disabled,$onclick); ?>
                        </div>

                        <div class="col-md-2 col-sm-12" <?php echo $HideDiv; ?> >
                            <label style="padding-left:0;" class="control-label" id="LabelCasteValidity" for="textinput">Caste Validity Certificate</label><span id="SpanStuCasteValCert" style="color:red; display:none;"> *</span>
                            <? select_yesno("","StuCasteValCert","StuCasteValCert",$disabled,$onclick); ?>
                        </div>
                    </div>
                    <!-- Line One End -->

                    <!-- Line Two Start -->
                    <div class="row" style="padding-top:6px; padding-bottom:6px;">
                        <div class="col-md-2 col-sm-12">
                            <?php
                                $NonCrmLyrOnclick="";
                                if(PARAM_CONFIG_MODE=="BATU")
                                {
                                    $NonCrmLyrOnclick = 'ajax_combo3("TabStudResDetailsSave.php","#FormTabMenu","#DivConstiSubCate","",".body_overlay","NonCrmCert")';
                                }
                            ?>
                            <label style="padding-left:0;" id="LabelNoncreamyCartificate" class="control-label" for="textinput">Non-creamy Layer Certificate</label><span id="SpanStuNonCrmCert" style="color:red; display:none;"> *</span>
                            <? select_yesno("","StuNonCrmCert","StuNonCrmCert",$disabled,$NonCrmLyrOnclick); ?>
                        </div>

                        <div class="col-md-2 col-sm-12">
                            <label style="padding-left:0;" id="LabelNoncreamyValidity" class="control-label" for="textinput">Non-creamy Layer Validity Date</label><span id="SpanStuNonCrmValDt" style="color:red; display:none;"> </span>
                            <input class="form-control input-sm" type="date" id="StuNonCrmValDt" name="StuNonCrmValDt" />
                        </div>

                        <div class="col-md-2 col-sm-12" <?php echo $HideDiv; ?> >
                        	<?
                            
                        	if (PARAM_CONFIG_MODE=='HBSU') 
                        	{
                        		select_yesno("Are You Applying For In House Quota?","StuInHouse",$value,$disabled,$onclick,$ymsg,$nmsg,'1',$refresh);
                            }
                            else
                            { ?>
                                <label style="padding-left:0;" id="LabelAdmissionQuota" class="control-label" for="textinput"><?php echo $AdmQuotaTitle; ?><span id="CompLabelAdmissionQuota" style="color:red;display:none;"> * </span></label>
                                <?php
                                if (PARAM_CONFIG_MODE=='RS') 
                                {
                                    $QuotaIn = " AND QuotaCode NOT IN ('ILQ','HU','OHU')";
                                }
                                else 
                                {
                                    $QuotaIn = " AND QuotaCode IN ('ILQ','HU','OHU','AI')";
                                }
                                    $SqlCtAdmsnQuota="SELECT `QuotaId`, `QuotaDscName` FROM `CtAdmsnQuota` WHERE `QuotaStat`='1' $QuotaIn ORDER BY `QuotaSrNo`";
                                    sel_property("StuAdmQuota",$SqlCtAdmsnQuota,"QuotaId","QuotaDscName",$StuAdmQuota,$refresh,$AdmQuotarequired,$size,"form-control input-sm",$disabled,$onclick);
                                    if(PARAM_CONFIG_MODE=='SRTMU')
                                    {
                                        ?> <script> $('#CompLabelAdmissionQuota').css('display','');</script> <?
                                    }
                            }
                            ?>
                        </div>
                        <?php
                        if (PARAM_CONFIG_MODE=='BATU' or PARAM_CONFIG_MODE=='DYPL') 
                        {
                            $NotApplicableCondi="";
                            if($StuNonCrmCert=="0")
                            {
                                $NotApplicableQuotaCode = "OTH";
                                $NotApplicableQuotaId =  get_val("SELECT QuotaId from CtQuotaType where QuotaCode='$NotApplicableQuotaCode' and QuotaStat='1' and EntryStat='E'","QuotaId");
                                $NotApplicableCondi = " and QuotaCode='$NotApplicableQuotaCode' and  QuotaId='$NotApplicableQuotaId'";
                            }
                        ?>
                            <div class="col-md-2 col-sm-12" id='DivAdmScheme'>
                            <label style="padding-left:0;" id="LabelAdmissionScheme" class="control-label" for="textinput">Admission Scheme <span id="CompLabelAdmissionScheme" style="color:red;display:none;"> * </span></label>
                            <?
                                $SqlAdmScheme="SELECT QuotaId, QuotaName from CtQuotaType where QuotaStat='1' and EntryStat='E'  $NotApplicableCondi order by QuotaSeq";
                                sel_property("StuAdmScheme",$SqlAdmScheme,"QuotaId","QuotaName",$StuAdmScheme,$refresh,$AdmSchemerequired,$size,"form-control input-sm",$disabled,$onclick);
                            ?>
                            </div>
                        <?php
                        }
                        ?>
                        <div class="col-md-3 col-sm-12">
                            <label style="padding-left:0;" id="LabelAnyMinority" class="control-label" for="textinput">Do You Belong To Any Minority</label>
                            <?
                            	select_yesno("","dblct",$value,$disabled,' ajax_combo3("TabStudResDetailsSave.php","#FormTabMenu","#MYesNo","",".body_overlay","MyYsNo")',$ymsg,$nmsg,$compl,"1");
                            ?>
                        </div>
                        <?php if(PARAM_CONFIG_MODE=="KKH"){?>
                            <div class="col-md-3 col-sm-12">
                                <label style="padding-left:0;" id="LabelBPLCategory" class="control-label" for="textinput">Do You Belong To BPL Category</label><span style="color:red"> *</span>
                                <?
                                   select_yesno("","StuBPLCate","StuBPLCate",$disabled,$BPLCategoryOnclick);
                                ?>
                            </div>
                        <?php } ?>
                    </div>
                    <!-- Line Two End -->
                    
                    <!-- Line Three Start -->
                    <div class="row" style="padding-top:6px; padding-bottom:6px;">
                        
                        <div class="col-md-2 col-sm-12" id="MYesNo" >
                            <label style="padding-left:0;" id="LabelMinorityType" class="control-label" for="textinput">Select Minority Type</label>
                            <?
                            SelectCodes($condition,"1","form-control input-sm","MinorityTypeId",'ajax_combo3("TabStudResDetailsSave.php","#FormTabMenu","#selectmino","",".body_overlay","SelectMino");','1',"","MIN_TYP",$disabled,$multicheckbox);
                            ?>
                        </div>
                        <div class="col-md-2 col-sm-12" id="selectmino" >
						    <label style="padding-left:0;" id="LabelMinority" class="control-label" for="textinput">Minority</label>
                            <span style="color:red;"> * </span>
						    <?
						    $SqlMinorityMaster="SELECT MinorityId, MinorityName FROM `MinorityMaster` WHERE MinorityStat='1' and MinorityTypeId='$MinorityTypeId' ";
						    sel_property("StuMinority",$SqlMinorityMaster,"MinorityId","MinorityName",$StuMinority,$refresh,$required,$size,"form-control input-sm",$disabled,$onclick);
							?>
                        </div>
                        <div class="col-md-2 col-sm-12">
                            <label style="padding-left:0;" id="LabelSpeciallyAbled" class="control-label" for="textinput">Specially Abled?</label>
                            <?
                            select_yesno("","SpAbled",$SpAbled,$disabled,'',$ymsg,$nmsg,$compl,""); 
                            ?>
                        </div>

                        <script type="text/javascript">
                            $('#SpAbled').change(function() {
                              if ($(this).val() == 1) {
                                $('#StuPhyHand').prop("disabled",false);
                              } else {
                                $('#StuPhyHand').val("");
                                $('#StuPhyHand').prop("disabled",true);
                              }
                            });
                        </script>
                        <div class="col-md-2 col-sm-12">
                            <label style="padding-left:0;" id="LabelSpeciallyAbledType" class="control-label" for="textinput">Select Specially Abled Type
                            </label><span style="color:red;"> * </span>
                            <?
                                $SqlPhyHandMaster="SELECT PhyHandId, PhyHandName FROM `PhyHandMaster` WHERE PhyHandStat='1'";
                                sel_property("StuPhyHand",$SqlPhyHandMaster,"PhyHandId","PhyHandName",$StuPhyHand,$refresh,$required,$size,"form-control input-sm","disabled",$onclick);
                               
                            ?>
                            <!-- <script>$("<option value='-11'>No, I am not!</option>").insertAfter("#StuPhyHand option:first");</script> -->
                        </div> 

                        <div class="col-md-2 col-sm-12" <?php echo $HideDiv; ?> >
                            <label style="padding-left:0;" id="LabelOrphan" class="control-label" for="textinput">Are You Orphan?</label>
                            <? SelectCodes("","","form-control input-sm","StuOrphan",$onclick,$compl,"","IsOrphan"); ?>
                        </div>

                        <script type="text/javascript">
                            $('#StuOrphan').change(function() {
                              if ($(this).val() == 13) {
                                $('#StuOrphanType').prop("disabled",false);
                              } else {
                                $('#StuOrphanType').val("");
                                $('#StuOrphanType').prop("disabled",true);
                              }
                            });
                        </script>
                        <div class="col-md-2 col-sm-12" id="Orphanty" <?php echo $HideDiv; ?> >
                            <label style="padding-left:0;" class="control-label" id="LabelOrphanType" for="textinput">Orphan Type?</label><span style="color:red"> *</span>
                            <? SelectCodes("","","form-control input-sm","StuOrphanType",$onclick,$compl,"","OrphanType","disabled"); ?>
                        </div>
                        

                    </div>
                    <!-- Line Three End -->

                    <!-- Line Four Start -->
                    <div class="row" style="padding-top:6px; padding-bottom:6px;">
                        <div class="col-md-12 col-sm-12">
                            <label style="padding-left:0;" class="control-label" for="textinput">Social Reservations</label>
                        </div>
                    <?
                        $SqlSocialResvMaster="select SocialResvId, SocialResvName from SocialResvMaster where SocialResvStat='1' order by SocialResvSequ";
                        $ResSocialResvMaster=fexecute($SqlSocialResvMaster);
                        while($RowSocialResvMaster=farray_fetch($ResSocialResvMaster))
                        {
                            extract($RowSocialResvMaster);
                    ?>
                            <div class="col-md-3 col-sm-12">
                                <input type="checkbox" name="SResv<? echo $SocialResvId; ?>" id="SResv<? echo $SocialResvId; ?>" value="1" />
                                &nbsp;&nbsp; <? echo $SocialResvName; ?>
                                <input type="hidden" name="ArrSocialResvId[]" id="ArrSocialResvId[]" value="<? echo $SocialResvId; ?>" />
                            </div>
                    <?
                        }
                    ?>
                    </div>
                    <!-- Line Four End -->

                    <!-- Line Five Start -->
                    <div class="row" style="padding-top:6px; padding-bottom:6px;">
                        <div class="col-md-2 col-sm-12">
                            <input type="button" class="btn btn-primary btn-sm" name="BtnPrevious" id="BtnPrevious" onclick="return NavigateTab('<? echo $PreviousValue; ?>');" value="Previous" style="width:100%; margin-top:25px;" <? echo $PrevDisable; ?> />
                        </div>
                        
                        <div class="col-md-2 col-sm-12 col-md-offset-2">
                            <input type="button" class="ApprovDisable btn btn-primary btn-sm BtnResDetails" name="BtnResDetsSave" id="BtnResDetsSave" onclick='ajax_combo3("TabStudResDetailsSave.php","#FormTabMenu","#DivResponse","",".body_overlay","SaveReservationDetails","0");' value="Save Reservation Details" style="width:100%; margin-top:25px;" />
                        </div>

                        <div class="col-md-2 col-sm-12">
                            <input type="button" class="ApprovDisable btn btn-primary btn-sm BtnResDetails" name="BtnResDetsSaveC" id="BtnResDetsSaveC" onclick='ajax_combo3("TabStudResDetailsSave.php","#FormTabMenu","#DivResponse","",".body_overlay","SaveReservationDetails","1");' value="Save & Continue" style="width:100%; margin-top:25px;" />
                        </div>

                        <div class="col-md-2 col-sm-12 col-md-offset-2">
                            <input type="button" class="NextResTab btn btn-primary btn-sm" name="BtnNext" id="BtnNext" onclick="return NavigateTab('<? echo $NextValue; ?>');" value="Next" style="width:100%; margin-top:25px;" <? echo $NextDisable; ?> />
                        </div>
                    </div>    
                    <!-- Line Five End -->

                </div>
                <!-- Panel Body End -->
            <!-- </form> -->
        </div>
    </div>
    <input type="hidden" name="StuResId" id="StuResId" />
    <input type="hidden" name="NextTabResDets" id="NextTabResDets" value="<? echo $NextValue; ?>" />
</div>
<!-- Panel End -->