<?
    $SpclValue="TabStudAcadDetails";
    require("TabStudPrevNext.php");?>
   
<!-- Panel Start -->
<div class="panel-group submitresume" id="PanelAcadDets" style="display:none;">
    <div class="panel panel-default">
        <div class="panel-heading pull-left full_container mb10">
            <h4 class="panel-title pull-left">
                <a>Academic Details</a>
            </h4>
        </div>
        <div id="collapseOne">
            <!-- <form class="form-horizontal applyform" id="StudAcadDetailsF" name="StudAcadDetailsF" method="post" enctype="multipart/form-data"> -->
                <!-- Panel Body Start -->
                <div class="panel-body">
                    <!-- Line One Start -->
                    <div class="row" style="padding-top:6px; padding-bottom:6px;">
                        <div class="col-md-2 col-sm-12">
                            <label style="padding-left:0;" class="control-label" id="LabelStudyMode" 
                            for="textinput">Study Mode</label><span style="color:red"> *</span>
                            <div id="studymode">
                            <?  SelectCodes("","1","form-control input-sm","StuAdmType",'ajax_combo3("TabStudAcadDetailsSave.php","#FormTabMenu","#DivResponse","",".body_overlay","AdmType");',$compl,"","DAdmTyp");  ?>
                            </div>
                        </div><?
                        if (PARAM_CONFIG_MODE!='BATU') 
                        { ?>
                            <div class="col-md-2 col-sm-12">
                                <?  $SqlCondi='';
                                if (PARAM_CONFIG_MODE=='SRTMU') 
                                {
                                    $LevelCond=" and LevelId not in('-111','-112')";
                                    $SqlCondi=1;
                                }
                                select_level("","1","","","form-control input-sm",$disabled,"","StuAcadCoLvl","StuAcadCoLvl",'ajax_combo3("TabStudAcadDetailsSave.php","#FormTabMenu","#DivFaculty","",".body_overlay","Faculty");',$compl,"","","1","1","",$SqlCondi);?>
                            </div><?
                        }
                        else
                        {?>
                            <input type="hidden" name="StuAcadCoLvl" id="StuAcadCoLvl" >
                        <?
                        }?>
                        <div class="col-md-2 col-sm-12">
                            <label style="padding-left:0;" class="control-label" id="LabelStuType" 
                            for="textinput">Student Type</label><span style="color:red"> *</span>
                            <div id="StuTypeId">
                            <?  
                            $sql="select CdId,CdDesc from codes where CdType='StuType' order by CdSeq";
                            //sel_property("StuType",$sql,"CdId","CdDesc",$StuType,"1",$required,$size,"","form-control input-sm","disabled",'ajax_combo3("TabStudAcadDetailsSave.php","#FormTabMenu","#DivResponse","",".body_overlay","StuTypeVal");');
                             sel_property("StuType",$sql,"CdId","CdDesc",$StuType,"1",$required,$size,"form-control input-sm","disabled",'ajax_combo3("TabStudAcadDetailsSave.php","#FormTabMenu","#DivResponse","",".body_overlay","StuTypeVal");',$AllId,$AllLabel,$multicheckbox,$selectAllActive);
                           ?>
                             
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-12">
                            <label style="padding-left:0;" class="control-label" id="LabelFaculty" for="textinput">Faculty</label><span style="color:red"> *</span>
                            <div id="DivFaculty">
                            <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("TabStudAcadDetailsSave.php","#FormTabMenu","#DivCourse","",".body_overlay","Course1");',"","StuAcadFacId","StuAcadFacId",$compl,"1"); ?>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-12">
                            <div id="DivCourse">
                                <?php
                                $sel_faculty=$StuAcadFacId;
                                select_course("","1","","","form-control input-sm",$disabled,'ajax_combo3("TabStudAcadDetailsSave.php","#FormTabMenu","#DivBranch","",".body_overlay","Course");',"","StuAcadCoId","StuAcadCoId",'1',$IsAcad,$IsExam,$IsBoth,"1",$AllId,$AllLabel,"1","1",$selectAllActive); 
                                ?>
                            </div>
                        </div>
                        <?
                        if (PARAM_CONFIG_MODE=='RS'){
                        ?>
                        <!-- For RS -->
                        <div class="col-md-2 col-sm-12">
                            <div id="DivCourseCat">
                            </div>
                        </div>
                         <!-- For RS -->
                         <?}?>
                    </div>
                    <!-- Line One End -->

                    <!-- Line Two Start -->
                    <div class="row" style="padding-top:6px; padding-bottom:6px;">
                        <div class="col-md-3 col-sm-12" id="DivBranch">
                                <? select_branch("1","","","form-control input-sm",$disabled,"",'ajax_combo3("TabStudAcadDetailsSave.php","#FormTabMenu","#DivExam","",".body_overlay","Branch");',"",'1',"1","StuAcadBrId"); ?>
                        </div>

                        <div class="col-md-3 col-sm-12">
                            <label style="padding-left:0;" class="control-label" id="LabelExam" for="textinput">Exam</label><span style="color:red"> *</span>
                            <div id="DivExam">
                                <? 
                                    $EmLatEntry="Y";
                                    if($StuAdmType==1)
                                    {
                                        $EmLatEntry="N";
                                    }
                                    select_exam("1","","","form-control input-sm",$disabled," and EmId in (select EmId from Exams where EmLatEntry='$EmLatEntry' and CfCoId='$sel_course' and CfBrId='$sel_branch' and EntryStat='1')",'ajax_combo3("TabStudAcadDetailsSave.php","#FormTabMenu","#DivCollege","",".body_overlay","ShowCollege");',$label,"StuAcadEmId","1");
                                ?>
                            </div>
                        </div>
                        <? if($_SESSION['CgId']=='')
                        { ?>
                        <div class="col-md-6 col-sm-12">
                            <div id="DivCollege">
                                <?
                                    $SnNo=get_val("select SnNo from Sessions where SnStatus='O' limit 1 ","SnNo");
                                    $SnSrNo=GetSnSrNo($SnNo);
                                    $GetRecentSnNo=get_val("select SnNo from ". TABLE_COCOLLEGES ." where CfCoId='$StuAcadCoId' and SnSrNo<='$SnSrNo' order by id desc limit 1","SnNo");
                                    if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
                                    {
                                        $Condition=" where CfFcId='$sel_faculty' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$StuAcadCoId' and SnNo='$GetRecentSnNo')";
                                    }
                                    elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
                                    {
                                        $Condition=" where CfFcId like '%|$StuAcadFacId|%' and CgId in (select CfCgId from cocolleges where SnNo='$GetRecentSnNo' and CfIntkLvl='2' and CfCoId='$StuAcadCoId' and CfBrId='$StuAcadBrId' and CfLevelId='$StuAcadCoLvl')";
                                    }
                                    
                                    select_college("","","","form-control input-sm",$disabled,$Condition,"",$onclick,'1',$AllId,$AllLabel,$IncludeCgCode,"StuAcadCgId","");
                                    $Condition="";
                                   
                                ?>
                            </div>
                        </div>
                        <?  } 
                        else{?>
                        <div class="col-md-6 col-sm-12">
                            <div id="DivCollege">
                                <input type='hidden' name='StuAcadCgId' id='StuAcadCgId'>
                            </div>
                        </div>
                        <? } ?>
                    </div>
                    <!-- Line Two End -->
                    
                    <!-- Line Three Start -->
                    <? if(SHOW_SUB_IN_TAB_FORM=='True'){ ?>
                    <div class="row" style="padding-top:6px; padding-bottom:6px;">
                        <div class="col-md-12"  id="DivSubjects">
                        </div>
                    </div>
                    <? } ?>
                    <!-- Line Three End -->
                    <div class="col-md-12 col-sm-12" id="ShowMsg">
                         <span style="color:red;"> Note : Please Fill Valid Qualification Details</span>
                    </div>
                    <!-- Line Four Start -->
                    <div class="row" style="padding-top:6px; padding-bottom:6px;">
                        
                    </div>
                    <!-- Line Four End -->
                    
                    <!-- Line Five Start -->
                    <div class="row" style="padding-top:6px; padding-bottom:6px;">
                      
                        <div class="col-md-2 col-sm-12">
                            <input type="button" class="btn btn-primary btn-sm" name="BtnPrevious" id="BtnPrevious" onclick="return NavigateTab('<? echo $PreviousValue; ?>');" value="Previous" style="width:100%; margin-top:25px;" <? echo $PrevDisable; ?> />
                        </div>
                        
                        <div class="col-md-2 col-sm-12 col-md-offset-2">
                            <input type="button" class="ApprovDisable btn btn-primary btn-sm BtnAcadDetails" name="BtnAcadDetsSave" id="BtnAcadDetsSave" onclick='ajax_combo3("TabStudAcadDetailsSave.php","#FormTabMenu","#DivResponse","",".body_overlay","SaveAcademicDetails","0");' value="Save Academic Details" style="width:100%; margin-top:25px;" />
                        </div>

                        <div class="col-md-2 col-sm-12">
                            <input type="button" class="ApprovDisable btn btn-primary btn-sm BtnAcadDetails" name="BtnAcadDetsSaveC" id="BtnAcadDetsSaveC" onclick='ajax_combo3("TabStudAcadDetailsSave.php","#FormTabMenu","#DivResponse","",".body_overlay","SaveAcademicDetails","1");' value="Save & Continue" style="width:100%; margin-top:25px;" />
                        </div>

                        <div class="col-md-2 col-sm-12 col-md-offset-2" >
                            <input type="button" class="NextAcadTab btn btn-primary btn-sm" name="BtnNext" id="BtnNext" onclick="return NavigateTab('<? echo $NextValue; ?>');" value="Next" style="width:100%; margin-top:25px;" <? echo $NextDisable; ?> />
                        </div>
                    </div>    
                    <!-- Line Five End -->

                </div>
                <!-- Panel Body End -->
            <!-- </form> -->
        </div>
    </div>
    <input type="hidden" name="StuAcadId" id="StuAcadId" />
    <input type="hidden" name="NextTabAcadDets" id="NextTabAcadDets" value="<? echo $NextValue; ?>" />
</div>
<!-- Panel End -->