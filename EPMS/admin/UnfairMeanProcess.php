<?
$ShowHeader='1';
$ShowFooter='1';
session_start();

require_once("../shared/shared_files.php");
$TeacherId=$_SESSION['TeacherId'];
$TId=$_SESSION['TId'];
// entry user
$loginId = $_SESSION['login_id'];
$FacId=get_val("select CfFacId from TeacherProfile where TId='$TId' and TeacherId='$TeacherId' limit 1","CfFacId");

// copy cases
$PRN = $_GET['PRN'];

$getMeanDes = "SELECT * from CtStuExamAttend where RgNo='$PRN' AND Remark!=''";
$ResgetMeanDes = fexecute($getMeanDes);
$FetchDes = farray_fetch($ResgetMeanDes);
extract($FetchDes);

$getDesc = get_val("SELECT UnfairType from CtUnfairTypeMaster where Ut_Id='$Remark'","UnfairType");

// student description 
$UnfairCase = "SELECT * from CopyCaseUnFair where RgNo='$PRN' AND EntryStat ='1'";
$ResUnfairCase = fexecute($UnfairCase);
$FetchCase = farray_fetch($ResUnfairCase);
extract($FetchCase);


$MemberPosition = get_val("SELECT BosFacPosId from BosFacMember where TId='$TId'","BosFacPosId");

?>
<html>
<head>

<style>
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
    .panel {
        width: 70%;
        margin: auto;
    }
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: absolute;left: 0;top: 0;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
</head>
<body>
<form method="post" name="CopyCase" id="CopyCase" autocomplete="off" class="form-group" >
    <div class="body_overlay">
        <div>
            <img src="../images/loading11.gif" width="80px" height="80px"/>
        </div>
    </div>
    <div class="container">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-12" style="margin-bottom:0px;">
                        <strong>Copy Case / Unfair Means Process </strong>
                    </div>
                    
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    
                    <div class="form-group col-md-12">
                        <div class="form-group col-md-2"></div>

                        <div class="form-group col-md-8">
                        <label>Unfair Mean</label>
                        <textarea class="form-control" rows="1" cols="4" id="unfair_type" name="unfair_type" readonly><?=$getDesc;?></textarea> 
                        <input type="hidden" name="ut_id" 
                        value="<?=$Remark;?>">
                        </div>

                        <div class="form-group col-md-2"></div>
                    </div>  

                    <div class="form-group col-md-12">
                        <div class="form-group col-md-2"></div>

                        <div class="form-group col-md-8">
                        <label>Student Remarks</label>
                        <textarea class="form-control" rows="1" cols="4" id="stuRemark" name="stuRemark" readonly><?=$CQuery;?>
                        </textarea> 
                        </div>

                        <div class="form-group col-md-2"></div>
                    </div> 

                     <div class="form-group col-md-12">
                        <div class="form-group col-md-2"></div>

                        <div class="form-group col-md-8">
                        <label>Punishment</label>
                    <?php

                    $UfPunish = "SELECT * from CtUnfairPunish"; 
                    // to show selected value 
                    $seltedVal = get_val("SELECT punish_Id from CtPunishProcess where PRN='$RgNo' and Tid='$TId'","punish_Id");

                        sel_property("punish",$UfPunish,"pid","punishment",$seltedVal,"","","","form-control ");
                     ?> 
                     </div>

                     <div class="form-group col-md-2"></div>
                    </div> 
                    

                    <div class="form-group col-md-12">
                        <div class="form-group col-md-2"></div>

                        <div class="form-group col-md-8">
                            <?php 

                        $tremark = get_val("SELECT teach_remark from CtPunishProcess where PRN='$RgNo' and Tid='$TId' and punish_Id='$seltedVal'","teach_remark");

                           if ($tremark) {
                              $readonly = 'readonly';
                           }
                             ?>
                            <label>Teacher Remark</label>
                            <textarea name="teach_remark" id="teach_remark"
                            rows="3" maxlength="100" class="form-control" <?=$readonly;?>><?=$tremark;?></textarea>
                        </div>

                        <div class="form-group col-md-2"></div>
                    </div>
                </div>
                <div class="row">
                     <div class="form-group col-md-2">
                     </div>

                     <?php 

                    $punishment = "SELECT * from CtPunishProcess where PRN='$RgNo' and Tid='$TId' and punish_Id='$seltedVal'";
                    $res = fexecute($punishment);
                    $row = fnum_rows($res);
                    if ($row>0) {
                       $disable ='disabled';
                    }
                      ?>
                    <div class="form-group col-md-2" id="SaveBtn">
                        <div style="margin-top:25px;">  
                            <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" onclick='ajax_combo3("UnfairMeanProcessSave.php","#CopyCase","#SaveMsg","",".body_overlay","SaveDetails","<?=$PRN;?>")' <?= $disable;?> style="width:100%;"/>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:25px; width:100%;" /></a>
                    </div>
                </div>
                </div>
            </div>
        </div>
        <div id="ShowGlist" class="table_responsive abc">
            <? //require("GgrievanceTbl.php"); ?>
        </div>
        <div id="SaveMsg"></div>
        <input type="hidden" name="EndOfSeq" id="EndOfSeq" value="" /> 
    </div>
</form>

</body>
<?php require_once("../shared/footer.php"); ?>
</html>