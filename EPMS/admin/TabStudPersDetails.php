<?
    header('Access-Control-Allow-Origin: *');
    $SpclValue="TabStudPersDetails";
    require("TabStudPrevNext.php");
?>
<script type="text/javascript">
   
    function valAlphabetic(evt) {
        var charCode;
        var e = evt; 
        charCode = (e.which) ? e.which : event.keyCode;
        if (charCode >= 97 && charCode <= 122 || charCode >= 65 && charCode <= 90 || charCode == 8 || charCode == 32||  charCode == 45) {
            return true;
        }
        else {
            return false;
        }
        // ||  charCode == 47 ||  charCode == 92
    }
</script>
<script type="text/javascript">
    $(document).ready(function () {
        //debugger;
        try 
        {
            enableTyping(new Array('StuFirstNameMar','StuMidNameMar','StuLastNameMar','StuMothNameMar','StuFullNameMar'), null, 'NAME', 'mr_in',false);
        }
        catch (err) { alert("CDN Error".err); }
    });
</script>
<style type="text/css">
    .Gist_Typing_Popup_CdacImgDiv{display: none;}
</style>
<!-- Panel Start -->
<div class="panel-group submitresume" id="PanelPersDets" style="display:none;">
    <div class="panel panel-default">
        <div class="panel-heading pull-left full_container mb10">
            <div class="row">
                <div class="col-md-10">
                    <h4 class="panel-title pull-left">
                        <a>Personal Details</a> 
                    </h4>
                </div>

                <div class="col-md-2">
                 
                    <h4 class="panel-title pull-right">
                        <div id="Printpdf">
                        <?php 
                        if (PARAM_CONFIG_MODE == "GU") 
                        { 
                            ?>
                            <a style="color:green; text-decoration:none;" href="gondwanaUnivForm.php?A=<? echo base64_encode($StuUniqId); ?>&DD=<? echo base64_encode($StuId);?>" id="RegFormHTML" target="_blank"> Print </a>&nbsp;&nbsp;&nbsp; 
                            <a style="color:green; text-decoration:none;" href="gondwanaUnivPdf.php?A=<? echo base64_encode($StuUniqId); ?>&DD=<? echo base64_encode($StuId);?>" id="RegFormPdf" target="_blank">View Pdf</a>
                            <?php 
                        }
                        else if (PARAM_CONFIG_MODE == "HBSU" || PARAM_CONFIG_MODE == "PAHSU") {}
                        else
                        { 
                            if (PARAM_CONFIG_MODE == 'SSUHS') 
                            {
                                $PrintNAme = "Print";
                            }
                            else 
                            {
                                $PrintNAme = "View Pdf";
                            }
                            if (PARAM_CONFIG_MODE!='SRTMU' AND PARAM_CONFIG_MODE != 'SSUHS') 
                            {
                                ?>
                                <a style="color:green; text-decoration:none;" 
                                 href="RegFormHTML.php?A=<? echo base64_encode($StuUniqId); ?>&DD=<? echo base64_encode($StuId);?>" id="RegFormHTML" target="_blank">
                                    Print
                                </a>
                                <?php 
                            } 
                            ?>
                            &nbsp;&nbsp;&nbsp;
                       
                            <a style="color:green; text-decoration:none;" href="TabStudRegFormPdf.php?A=<? echo base64_encode($StuUniqId); ?>&DD=<? echo base64_encode($StuId);?>" id="RegFormPdf" target="_blank"><?php echo $PrintNAme; ?></a>
                            <?php
                        }
                        ?>
                        </div>
                    </h4>
                </div>
            </div>
        </div>
        <div id="collapseOne">
            <!-- <form class="form-horizontal applyform" id="StudPersDetailsF" name="StudPersDetailsF" method="post" enctype="multipart/form-data"> -->
                <!-- Panel Body Start -->
                <div class="panel-body">
                    <?
                    $FirstNameClass="col-md-3 col-sm-12";
                    if(PARAM_CONFIG_MODE=="SSUHS") 
                    {
                        $FirstNameClass="col-md-6 col-sm-12";
                        $MiddNameClass="col-md-6 col-sm-12";
                    }
                    else 
                    {
                        $MiddNameClass="col-md-3 col-sm-12";
                    }
                    ?>
                    <!-- Line One Start -->
                    <div class="row" style="padding-top:6px; padding-bottom:6px;">
                        <div class="<? echo $FirstNameClass; ?>">
                            <label style="padding-left:0;"  class="control-label" id="LabelStuFirstNameEng" for="textinput">First Name</label><span style="color:red"> *</span>
                            <input class="form-control input-sm FullNameSSUHS" type="text" id="StuFirstNameEng" name="StuFirstNameEng" onkeyup="this.value = this.value.toUpperCase();" oncopy="return false" onkeypress="return valAlphabetic(event);" onpaste="return false" />
                        </div>

                        <div class="<?php echo $MiddNameClass; ?> DivMiddleName">
                            <?
                            if (PARAM_CONFIG_MODE=='HBSU' OR PARAM_CONFIG_MODE == 'KKH') 
                            {
                                $LabelMiddleName = "Middle Name";
                            }
                            elseif (PARAM_CONFIG_MODE=='SSUHS') 
                            {
                                $LabelMiddleName = "Father Name <span style='color:red'> *</span>";
                            }
                            else
                            {
                                $LabelMiddleName = "Middle / Husband / Guardian Name";
                            }
                            ?>
                            <label style="padding-left:0;"  class="control-label" for="textinput" id="LabelStuMidNameEng"><?php echo $LabelMiddleName;?></label>
                            <input class="form-control input-sm" type="text" id="StuMidNameEng" name="StuMidNameEng" onkeyup="this.value = this.value.toUpperCase();" oncopy="return false" onkeypress="return valAlphabetic(event);" onpaste="return false" />
                        </div>

                        <div class="col-md-3 col-sm-12 DivLastName">
                            <label style="padding-left:0;"  class="control-label" for="textinput" id="LabelStuLastNameEng">Last Name</label><span style="color:red"> *</span>
                            <input class="form-control input-sm" type="text" id="StuLastNameEng" name="StuLastNameEng" onkeyup="this.value = this.value.toUpperCase();" oncopy="return false" onkeypress="return valAlphabetic(event);" onpaste="return false" />
                        </div>
                        <? if(PARAM_CONFIG_MODE!='SSUHS'){ ?>
                        <div class="<? echo $FirstNameClass; ?>">
                            <label style="padding-left:0;"  class="control-label" for="textinput" id="LabelStuMothNameEng">Mother Name</label><span style="color:red"> *</span>
                            <input class="form-control input-sm" type="text" id="StuMothNameEng" name="StuMothNameEng" onkeyup="this.value = this.value.toUpperCase();" oncopy="return false" onkeypress="return valAlphabetic(event);" onpaste="return false" />
                        </div> 
                        <? } ?>
                        <? if(PARAM_CONFIG_MODE=='SSUHS'){ ?>
                        <!-- <div class="col-md-6 col-sm-12" id="DivFullName">
                            <label style="padding-left:0;" class="control-label" for="textinput" id="LabelStuFullNameEng">Full Name </label><span style="color:red"> *</span>
                            <input class="form-control input-sm" type="text" id="StuFullNameEng" name="StuFullNameEng" onkeyup="this.value = this.value.toUpperCase();" oncopy="return false" onkeypress="return valAlphabetic(event);" onpaste="return false"/>
                        </div> -->
                        <? } ?>
                    </div>
                    <!-- Line One End -->

                    <!-- Line Two Start -->
                    <?php if(PARAM_CONFIG_MODE!='KKH'){ ?>
                    <div class="row DivMarathiName" style="padding-top:6px; padding-bottom:6px;">
                        <div class="col-md-3 col-sm-12">
                            <label style="padding-left:0;"  class="control-label" for="textinput">पहिले नाव</label><!--<span style="color:red"> *</span>-->
                            <input class="form-control input-sm" type="text" id="StuFirstNameMar" name="StuFirstNameMar" oncopy="return false" onkeypress="return valAlphabetic(event);" onpaste="return false" />
                        </div>

                        <div class="col-md-3 col-sm-12">
                        	<?if (PARAM_CONFIG_MODE=='HBSU') 
                            {
                                $MLabelMiddleName = "वडिलांचे नाव";
                            }
                            else
                            {
                                $MLabelMiddleName = "वडिलांचे / पतीचे / पालकाचे नाव";
                            }
                            ?>
                            <label style="padding-left:0;"  class="control-label" for="textinput"><?echo $MLabelMiddleName;?></label>
                            <input class="form-control input-sm" type="text" id="StuMidNameMar" name="StuMidNameMar" oncopy="return false" onkeypress="return valAlphabetic(event);" onpaste="return false" />
                        </div>
                        
                        <div class="col-md-3 col-sm-12">
                            <label style="padding-left:0;"  class="control-label" for="textinput">आडनाव</label><!--<span style="color:red"> *</span>-->
                            <input class="form-control input-sm" type="text" id="StuLastNameMar" name="StuLastNameMar" oncopy="return false" onkeypress="return valAlphabetic(event);" onpaste="return false" />
                        </div>

                        <div class="col-md-3 col-sm-12">
                            <label style="padding-left:0;" class="control-label" for="textinput">आईचे नाव</label><!--<span style="color:red"> *</span>-->
                            <input class="form-control input-sm" type="text" id="StuMothNameMar" name="StuMothNameMar" oncopy="return false" onkeypress="return valAlphabetic(event);" onpaste="return false" />
                        </div>
                    </div>
                    <!-- Line Two End -->
                    <?}?>
                    
                    <!-- Line Three Start -->
                    <div class="row" style="padding-top:6px; padding-bottom:6px;">
                        <?if (PARAM_CONFIG_MODE=='HBSU') 
                            {
                                $LabelFullName = "Full Name ( As Per 12th Marksheet )";
                            }
                            elseif (PARAM_CONFIG_MODE=='SRTMU') 
                            {
                                $LabelFullName = "Full Name <span style='font-size:10px;'>( As Per Previous Marks Memo )</span>";
                            }
                            elseif (PARAM_CONFIG_MODE=='BATU') 
                            {
                                $LabelFullName = "Full Name <span style='font-size:10px;'>( As Per 10<sup>th</sup> Marksheet )</span>";
                            }
                            else
                            {
                                $LabelFullName = "Full Name";
                            }
                        ?>
                        <? if(PARAM_CONFIG_MODE!='SSUHS'){ ?>
                        <div class="col-md-6 col-sm-12">
                            <label style="padding-left:0;" class="control-label" for="textinput" id="LabelStuFullNameEng"><?php echo $LabelFullName?></label><span style="color:red"> *</span>
                            <input class="form-control input-sm" type="text" id="StuFullNameEng" name="StuFullNameEng" onkeyup="this.value = this.value.toUpperCase();" oncopy="return false"  onpaste="return false" onkeypress="return valAlphabetic(event);"/>
                        </div>
                        <? } ?>
                        <? if(PARAM_CONFIG_MODE=='SSUHS'){ ?>
                        <div class="<? echo $FirstNameClass; ?>">
                            <label style="padding-left:0;"  class="control-label" for="textinput" id="LabelStuMothNameEng">Mother Name</label><span style="color:red"> *</span>
                            <input class="form-control input-sm" type="text" id="StuMothNameEng" name="StuMothNameEng" onkeyup="this.value = this.value.toUpperCase();" oncopy="return false" onkeypress="return valAlphabetic(event);" onpaste="return false" />
                        </div>
                        <? } ?>
                        <?php if(PARAM_CONFIG_MODE!='KKH'){ ?>
                        <div class="col-md-6 col-sm-12 DivMarathiName">
                            <label style="padding-left:0;" class="control-label" for="textinput">पूर्ण नाव</label>
                            <input class="form-control input-sm" type="text" id="StuFullNameMar" name="StuFullNameMar" oncopy="return false" onkeypress="return valAlphabetic(event);" onpaste="return false" />
                        </div>
                        <?}?>
                    </div>
                    <!-- Line Three End -->

                    <!-- Line Four Start -->
                    <div class="row" style="padding-top:6px; padding-bottom:6px;">
                        <div class="col-md-2 col-sm-12">
                            <label style="padding-left:0;" class="control-label" for="textinput" id="LabelStuGender">Gender</label><span style="color:red"> *</span>
                            <? select_gender('','',0,"StuGender"); ?>
                        </div>

                        <div class="col-md-2 col-sm-12">
                            <label style="padding-left:0;" class="control-label" for="textinput" id="LabelStuBirthDate">Date of Birth</label><span style="color:red"> *</span>
                            <input class="form-control input-sm" type="date" min="1950-01-01" id="StuBirthDate" name="StuBirthDate" class="xx" />
                        </div>
                        <div class="col-md-2 col-sm-12">
                            <label style="padding-left:0;" class="control-label" for="textinput" id="LabelStuAge">Age</label>
                            <input class="form-control input-sm" type="text" id="StuAge" name="StuAge" readonly/>
                        </div>
                        <script type="text/javascript">
                            
                            $(document).ready(function () {
                                var today = new Date();
                                var birthDate = new Date($('#StuBirthDate').val());
                                var age = today.getFullYear() - birthDate.getFullYear();
                                var m = today.getMonth() - birthDate.getMonth();
                                if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) {
                                    age--;
                                }
                               return $('#StuAge').val(age);
                               return $("#StuAge").attr("value",age);
                            }); /////
                                
                            $("#StuBirthDate").change(function(){
                                var today = new Date();
                                var birthDate = new Date($('#StuBirthDate').val());
                                var age = today.getFullYear() - birthDate.getFullYear();
                                var m = today.getMonth() - birthDate.getMonth();
                                if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) {
                                    age--;
                                }
                                if(age < 14)
                                {
                                    alert("Dear Student , You Are Not Eligible For Admission...!");
                                    return $('#StuAge').val('');
                                    return $("#StuAge").attr("value",'');
                                }
                                else{
                                    return $('#StuAge').val(age);
                                    return $("#StuAge").attr("value",age);
                                }
                               
                            });
                        </script>
                        
                        <div class="col-md-2 col-sm-12">
                            <label style="padding-left:0;" class="control-label" for="textinput" id="LabelStuBirthPlace">Birth Place</label><!--<span style="color:red"> *</span>-->
                            <input class="form-control input-sm" type="text" id="StuBirthPlace" name="StuBirthPlace" onkeyup="this.value = this.value.toUpperCase();" />
                        </div>
                        <?php if (PARAM_CONFIG_MODE != 'KKH') { ?>
                        <div class="col-md-2 col-sm-12">
                            <label style="padding-left:0;"  class="control-label" for="textinput" id="LabelStuMaritalStat">Marital Status</label>
                            <span id="LabelCompStuMaritalStat"></span>
                            <? SelectCodes("","","form-control input-sm","StuMaritalStat",$onclick,$compl,"","RL"); ?>
                        </div>
                        <?php } ?>
                        <div class="col-md-2 col-sm-12">
                            <label style="padding-left:0;"  class="control-label" for="textinput" id="LabelStuBloodGroup">Blood Group</label><!--<span style="color:red"> *</span>-->
                            <? SelectCodes("","","form-control input-sm","StuBloodGroup",$onclick,$compl,"","BLD_GRP"); ?>
                        </div>
                        
                    </div>
                    <!-- Line Four End -->

                    <!-- Line Five Start -->
                    <div class="row" style="padding-top:6px; padding-bottom:6px;">
                        <?php if(PARAM_CONFIG_MODE!='KKH'){ ?>
                        <div class="col-md-2 col-sm-12">
                            <label style="padding-left:0;"  class="control-label" for="textinput" id="LabelStuMotherTongue">Mother Tongue</label>
                            <label id="LabelCompStuMotherTongue"></label>
                            <?
                                $SqlLang="select LangId, LangName from LanguageMaster where LangStat='1' order by LangSeq";
                                sel_property("StuMotherTongue",$SqlLang,'LangId','LangName',$StuMotherTongue,'0','0','','form-control input-sm','');
                            ?>
                        </div>
                    <?php }?>
                    <?
                        if(PRN_TEXTBOX=="True" or CAPTURE_UNIVERSITY_REG_YEAR==true)
                        {
                            ?>
                            <div class="col-md-2 col-sm-12">
                                <label style="padding-left:0;" class="control-label" for="textinput" id="LabelStuRgNo">Reg. No. / PR No.</label><!--<span style="color:red"> *</span>-->
                                <input class="form-control input-sm" type="text" id="StuRgNo" name="StuRgNo" maxlength="20" />
                            </div>
                            <?php
                        }

                        if(CAPTURE_UNIVERSITY_REG_YEAR==true)
                        {
                            ?>
                            <div class="col-md-2 col-sm-12" title="Please select Registration Year if you have already registered with university for different or same course">
                                <?php
                                select_year('Registration Year <i class="fa fa-info-circle" aria-hidden="true"></i>','StuUnivRegYear',$StuUnivRegYear,$disabled=0,'0','1',$ArrSpclId[0],$required,'0', '',"2010","form-control input-sm"); 
                                ?>
                            </div>
                            <?php
                        }

                        if ($Mode=="DirectEnroll" and $_SESSION['CgId']!='') 
                        {
                        	$disabledPersTab="";
                        }
                        elseif($_SESSION['CgId']=='')
                        {
                        	$disabledPersTab="readonly";
                        }
                    ?>
                        <div class="col-md-2 col-sm-12 DivMobEmail">
                            <label style="padding-left:0;"  class="control-label" for="textinput" id="LabelChkStuMobNo">Mobile Number</label><span style="color:red"> *</span>
                            <input class="form-control input-sm" type="text" id="ChkStuMobNo" name="ChkStuMobNo" onblur='ajax_combo3("TabStudPersDetailsSave.php","#FormTabMenu","#DivResponse","",".body_overlay","MobNoValidation","0");'/>
                        </div>
                        <?php if(PARAM_CONFIG_MODE=='KKH'){ ?>
                            <div class="col-md-2 col-sm-12 DivWhtAppMobEmail">
                                <label style="padding-left:0;"  class="control-label" for="textinput" id="LabelChkStuWhtAppMobNo">Whatsapp Mobile Number</label><span style="color:red"> *</span>
                                <input class="form-control input-sm" type="text" id="ChkStuWhtAppMobNo" name="ChkStuWhtAppMobNo" onblur='ajax_combo3("TabStudPersDetailsSave.php","#FormTabMenu","#DivResponse","",".body_overlay","W_MobNoValidation","0");'/>
                            </div>
                        <?}?>
                        <div class="col-md-4 col-sm-12 DivMobEmail">
                            <label style="padding-left:0;"  class="control-label" for="textinput" id="LabelChkStuEmailId">Email Id</label><span style="color:red"> *</span>
                            <input class="form-control input-sm" type="email" id="ChkStuEmailId" name="ChkStuEmailId" onblur='ajax_combo3("TabStudPersDetailsSave.php","#FormTabMenu","#DivResponse","",".body_overlay","EmailValidation","0");'>
                        </div>
                        <?php if(PARAM_CONFIG_MODE == 'RS'){ ?>
                        <div class="col-md-4 col-sm-12 DivDteNo">
                            <label style="padding-left:0;"  class="control-label" for="textinput" id="LabelDteNo">Enter DTE/Competent Authority Application Number</label><span style="color:red"> *</span>
                            <input class="form-control input-sm" type="text" id="DteNo" name="DteNo">
                        </div>
                        <?php } ?>
                    </div>
                    <!-- Line Five End -->

                    <!-- Line Six Start -->
                    <div class="row" style="padding-top:6px; padding-bottom:6px;">
                        
                        <div class="col-md-2 col-sm-12">
                            <input type="button" class="PrevPersTab btn btn-primary btn-sm" name="BtnPrevious" id="BtnPrevious" onclick="return NavigateTab('<? echo $PreviousValue; ?>');" value="Previous" style="width:100%; margin-top:25px;" <? echo $PrevDisable; ?> />
                        </div>
                        
                        <div class="col-md-2 col-sm-12 col-md-offset-2" >
                            <input type="button" class="ApprovDisable btn btn-primary btn-sm BtnPersDetails" name="BtnPersDetsSave" id="BtnPersDetsSave" onclick='ajax_combo3("TabStudPersDetailsSave.php","#FormTabMenu","#DivResponse","",".body_overlay","SavePersonalDetails","0");' value="Save Personal Details" style="width:100%; margin-top:25px;" />
                        </div>

                        <div class="col-md-2 col-sm-12" >
                            <input type="button" class="ApprovDisable btn btn-primary btn-sm BtnPersDetails" name="BtnPersDetsSaveC" id="BtnPersDetsSaveC" onclick='ajax_combo3("TabStudPersDetailsSave.php","#FormTabMenu","#DivResponse","",".body_overlay","SavePersonalDetails","1");' value="Save & Continue" style="width:100%; margin-top:25px;" />
                        </div>

                        <div class="col-md-2 col-sm-12 col-md-offset-2" >
                            <input type="button" class="NextPersTab btn btn-primary btn-sm" name="BtnNext" id="BtnNext" onclick="return NavigateTab('<? echo $NextValue; ?>');" value="Next" style="width:100%; margin-top:25px;" <? echo $NextDisable; ?> />
                        </div>
                    </div>    
                    <!-- Line Six End -->

                </div>
                <!-- Panel Body End -->
            <!-- </form> -->
        </div>
    </div>
    <? if($sel_session==''){ $sel_session=$StuSnNo; }?>
    <input type="hidden" name="sel_session" id="sel_session" value="<? echo $sel_session; ?>"/>
    <input type="hidden" name="StuId" id="StuId" />
    <input type="hidden" name="StuAdmMode" id="StuAdmMode" />
    <input type="hidden" name="NextTabPersDets" id="NextTabPersDets" value="<? echo $NextValue; ?>" />
</div>
<!-- Panel End -->
<?
if(PARAM_CONFIG_MODE=='SSUHS')
{
?>
<script>
    $(".DivMarathiName").hide();
    $(".DivMobEmail").hide();
    $(".DivLastName").hide();
    $("#DivFullName").hide();
    // $(".DivMiddleName").hide();
    $("#LabelStuFirstNameEng").html('Full Name  ( As Per Certificate )');
    $("#LabelStuFullNameEng").html('Father Name');
    $(".FullNameSSUHS").attr('id','StuFullNameEng');
    $(".FullNameSSUHS").attr('name','StuFullNameEng');
</script>
<?
}
if($StuAdmMode!=7)
{ 
    ?>
    <script>
        $('#LabelCompStuMaritalStat').html("<span style='color:red'> * </span>");
        $('#LabelCompStuMotherTongue').html("<span style='color:red'> * </span>");
    </script><?
}
?>

