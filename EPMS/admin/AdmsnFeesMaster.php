<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$CfFcId=$_SESSION['CfFcId'];
?>
<html>
<head>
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
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
    .cat
    {
        line-height: 30px;
    }
</style>
<script type="text/javascript">
function AssignRightsDoThis(HtmlEleName,ToggleId)
{
	var checkboxes = document.getElementsByName(HtmlEleName+'[]');
	var button = document.getElementById(ToggleId);
	if(button.value == 'Select All'){
		button.value = 'Deselect All';
		for (var i in checkboxes){
			checkboxes[i].checked = 'FALSE';
            console.log(checkboxes);
		}
	}
	else{
		button.value = 'Select All';
		for (var i in checkboxes){
			checkboxes[i].checked = '';
		}
	}
}

</script>
</head>
<body>
<form method="post" name="AdmsnFeesMaster" id="AdmsnFeesMaster" autocomplete="off" class="form-group">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Admission Fees Master</strong></div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-2">
                        <? select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("AdmsnFeesMasterSave.php","#AdmsnFeesMaster","#TdFaculty","",".body_overlay","ExamName")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdFaculty">
                        <?php
                        if (ADM_FEES_BASED_ON_CLG_STATUS=="True") 
                        {
                            $FacOnClick = 'ajax_combo3("AdmsnFeesMasterSave.php","#AdmsnFeesMaster","#TdClgStatus","",".body_overlay","Faculty")';
                        }
                        else
                        {
                            $FacOnClick = 'ajax_combo3("AdmsnFeesMasterSave.php","#AdmsnFeesMaster","#TdCourse","",".body_overlay","Faculty")';
                        }
                        select_faculty("","1","","","form-control input-sm",$disabled,$FacOnClick); ?>
                    </div>

                    <?php
                        if (ADM_FEES_BASED_ON_CLG_STATUS=="True") 
                        {
                            ?>
                            <div class="form-group col-md-2" id="TdClgStatus">
                                <?php
                                SelectCodes($Codecondition,"1","form-control input-sm","ClgStat",'ajax_combo3("AdmsnFeesMasterSave.php","#AdmsnFeesMaster", "#TdCourse", "", ".body_overlay", "ClgStat")',"1","College Status","ClgStat","");
                                $Codecondition="";
                                ?>
                            </div>
                            <?php
                        }
                    ?>

                    <div class="form-group col-md-2" id="TdCourse">
                        <? select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("AdmsnFeesMasterSave.php","#AdmsnFeesMaster","#TdBranch","",".body_overlay","Course")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdBranch">
                        <? select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("AdmsnFeesMasterSave.php","#AdmsnFeesMaster","#TdExam","",".body_overlay","Branch")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdExam">
                        <? select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("AdmsnFeesMasterSave.php","#AdmsnFeesMaster","#SubjectList","",".body_overlay","ShowSubjectList")'); ?>
                    </div>
                    
                    <div class="form-group col-md-2" id="TdHeadType">
						<?$SqlHeadTyp="select CdId,CdDesc from codes where CdType='HeadType'";?>
						<label>Head Type</label>
						<select name="HeadType[]" id="HeadType" class="form-control input-sm" multiple="multiple" required="">
							<?
							$ResHeadTyp=fexecute($SqlHeadTyp);
							while($GetHeadTyp=farray_fetch($ResHeadTyp))
							{
								//extract($GetHeadTyp);
								$aa1 = $GetHeadTyp['CdId'];
								$aa2 = $GetHeadTyp['CdDesc'];
								?><option <? if(in_array($aa1,$CdId)){?> selected <?}?> value="<?=$aa1;?>"><?=$aa2;?></option><?
							}
							?>
						</select>
					</div>
                        
                    <div class="form-group col-md-2">
                        <label style="padding-left:0;" class="control-label" for="textinput">Student Category</label><span style="color:red"><b>*</b></span>
                        <input type="button" id="CatToggle" width="100px" class="btn btn-primary btn-xs" value="Select All" onClick="AssignRightsDoThis('AdmCategory','CatToggle')" />
                        <br>
                        <?php
                        $SqlCategory="SELECT CatId, CatCode from CtCatMaster where PCatId='0' and IsActive='1'";
                        $ResCategory=fexecute($SqlCategory);
                        while($GetCategory=farray_fetch($ResCategory))
                        {
                            extract($GetCategory);
                            $ArrCat[] = $CatId;
                            $ArrCatCode[] = $CatCode;
                            ?>
                            <div class="cat">
                                <input type="checkbox" name="AdmCategory[]" id="AdmCategory_<?php echo $CatId; ?>" value="<?echo $CatId;?>"> <?echo $CatCode;?>
                                <input type="hidden" name="HidAdmCategory[]" id="HidAdmCategory_<?php echo $CatId; ?>" value="<?echo $CatId;?>"> 
                            </div>
                            <?php
                        }
                        ?>
                    </div>

					<div class="form-group col-md-2" id="TdInstPerc">
						<label style="margin-bottom: 22px;">Mini Installment (0-100%)<span style="color:red">*</span></label>
                        <?php 
                        foreach($ArrCat AS $IndexCat => $CatIdSingle)
                        {
                            $InsFor = $ArrCatCode[$IndexCat];
                            ?>
                            <input type="number" name="AdmFeeMinInst[]" id="AdmFeeMinInst_<?php echo $CatIdSingle; ?>" value="<?echo $AdmFeeMinInst;?>" class="form-control input-sm" min="0" max="100" placeholder="Installment For <?php echo $InsFor; ?>">
                            <?php
                        }
                        ?>
                    </div>

                    <div class="form-group col-md-1" id="SaveBtn">
                        <div style="margin-top:25px;">  
                            <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" onclick='ajax_combo3("AdmsnFeesMasterSave.php","#AdmsnFeesMaster","#SaveMsg","",".body_overlay","SaveFees")' style="width:100%;"/>
                        </div>
                    </div>
                     <div class="col-md-1">
                         <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:25px; width:100%;" /></a>
                     </div>
                </div>
            </div>
        </div>
        <div id="SubjectList" class="table_responsive abc"></div>
        <div id="SaveMsg"></div>
    </div>
</form>
</body>
</html>