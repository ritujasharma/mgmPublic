<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$FeeSchmId=base64_decode($_REQUEST['A']);
$FeeStructureName=get_val("select FeeSchmName from AdmFeeSchmMaster where FeeSchmId='$FeeSchmId' limit 1","FeeSchmName");
if($_SESSION['CgId']!='')
{
    $DisabledPooja= "disabled";

}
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
    #breadcrumbs
    {
    margin-bottom: 40px;
    }
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<script type="text/javascript">
function ToPdf()
{
    // document.getElementById("DefMarksCapSchema").target = "_blank";
    // document.DefMarksCapSchema.action = "DefMarksCapSchemaPdf.php";
    // document.DefMarksCapSchema.submit();
}

</script>
</head>
<body>
<form method="post" name="AdmFeesMaster" id="AdmFeesMaster" autocomplete="off">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <!-- Start Define Schema Master -->
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Admission Fees Configuration [ <? echo $FeeStructureName; ?> ]</strong>
                <!-- <button name="Entpdf" id="Entpdf"  onclick='ToPdf();' style="float: right;background-color: #ececec; border: #ededed;" disabled><i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red; height: 15px; font-size: 18px; float: right;"></i></button> -->
            </div>
            <div class="panel-body" style="background-color:#eeeeee; font-size:14px !important;">
                <div class="row">
                    <div class="form-group col-md-2">
                        <? 
                        $condition="";
                        if($_SESSION['CgId']!='')
                        {
                            $condition=" and HeadType  NOT LIKE '|1|'";
                        }
                        SelectFeesHead($condition,'1',"form-control input-sm","AdmFeeHead",'ajax_combo3("AdmFeeMasterSave.php","#AdmFeesMaster","#SaveMessage","",".body_overlay","HeadType");',"1","Fees Head",$disabled,'|1|'); ?>
                    </div>

                    <div class="form-group col-md-2">
                        <label style="padding-left:0;" class="control-label" for="textinput">Currency</label><span style="color:red"><b>*</b></span>
                        <select class="form-control input-sm" name="AdmFeeCurType" id="AdmFeeCurType">
                            <option value="">Select</option>
                            <?
                            $SqlCur="select CdCode, CdDesc from codes where CdType='CUR' order by CdSeq";
                            $ResCur=fexecute($SqlCur);
                            while($GetCur=farray_fetch($ResCur))
                            {
                                extract($GetCur);
                                ?><option value="<? echo $CdCode; ?>"><? echo $CdDesc; ?></option><?
                            }
                            ?>
                        </select>
                    </div>
                    <div class="form-group col-md-2">
                        <label style="padding-left:0;" class="control-label" for="textinput">College Fee</label><span style="color:red"><b>*</b></span>
                        <input class="form-control input-sm" type="text" id="AdmClgFee" name="AdmClgFee" />
                    </div>

                    <div class="form-group col-md-2">
                        <label style="padding-left:0;" class="control-label" for="textinput">University Fee</label><span style="color:red"><b>*</b></span>
                        <input class="form-control input-sm" type="text" id="AdmUniFee" name="AdmUniFee" <?echo $DisabledPooja;?>/>
                    </div>

                    <div class="form-group col-md-2">
                        <label style="padding-left:0;" class="control-label" for="textinput">Student Type</label><span style="color:red"><b>*</b></span>
                        <select class="form-control input-sm" name="AdmStuType[]" id="AdmStuType" multiple>
                            <option value="MS">Maharashtra State</option>
                            <option value="OMS">Out of Maharashtra</option>
                            <option value="NRI">Non Residential of India</option>
                        </select>
                    </div>

                    <div class="form-group col-md-2">
                        <label style="padding-left:0;" class="control-label" for="textinput">Student Status</label><span style="color:red"><b>*</b></span>
                        <select class="form-control input-sm" name="AdmStuStat[]" id="AdmStuStat" multiple>
                            <?
                            $SqlStuStat="select CdId, CdDesc from codes where CdType='PRE_UNI' order by CdSeq";
                            $ResStuStat=fexecute($SqlStuStat);
                            while($GetStuStat=farray_fetch($ResStuStat))
                            {
                                extract($GetStuStat);
                                ?><option value="<? echo $CdId; ?>"><? echo $CdDesc; ?></option><?
                            }
                            ?>
                        </select>
                    </div>

                    <div class="form-group col-md-2">
                        <label style="padding-left:0;" class="control-label" for="textinput">Student Category</label><span style="color:red"><b>*</b></span>
                        <select class="form-control input-sm" name="AdmStuCate[]" id="AdmStuCate" multiple>
                            <?
                            $SqlCategory="select CatId, CatCode from CtCatMaster where PCatId='0' and IsActive='1'";
                            $ResCategory=fexecute($SqlCategory);
                            while($GetCategory=farray_fetch($ResCategory))
                            {
                                extract($GetCategory);
                                ?><option value="<? echo $CatId; ?>"><? echo $CatCode; ?></option><?
                            }
                            ?>
                        </select>
                    </div>

                    <div class="form-group col-md-2">
                        <label style="padding-left:0;" class="control-label" for="textinput">College Type</label><span style="color:red"><b>*</b></span>
                        <select class="form-control input-sm" name="AdmClgType[]" id="AdmClgType" multiple>
                            <?
                            $SqlClgType="select CTypeId, CoType from CtCoType where EntryStat='E' and CoTypeStat='1' order by CoSeq";
                            $ResClgType=fexecute($SqlClgType);
                            while($GetClgType=farray_fetch($ResClgType))
                            {
                                extract($GetClgType);
                                ?><option value="<? echo $CTypeId; ?>"><? echo $CoType; ?></option><?
                            }
                            ?>
                        </select>
                    </div>
            
                    <div class="form-group col-md-2">
                        <label style="padding-left:0;" class="control-label" for="textinput">Social Reservation</label><span style="color:red"><b>*</b></span>
                        <select class="form-control input-sm" name="AdmSocRes[]" id="AdmSocRes" multiple>
                            <?
                            $SqlSocRes="select SocialResvId, SocialResvName from SocialResvMaster where EntryStat='E' and SocialResvStat='1' order by SocialResvSequ";
                            $ResSocRes=fexecute($SqlSocRes);
                            while($GetSocRes=farray_fetch($ResSocRes))
                            {
                                extract($GetSocRes);
                                ?><option value="<? echo $SocialResvId; ?>"><? echo $SocialResvName; ?></option><?
                            }
                            ?>
                        </select>
                    </div>

                    <div class="form-group col-md-2">
                        <label style="padding-left:0;" class="control-label" for="textinput">Gender</label><span style="color:red"><b>*</b></span>
                        <select class="form-control input-sm" name="AdmStuSex[]" id="AdmStuSex" multiple>
                            <?
                            $SqlGender="select CdCode, CdDesc from codes where CdType='SX' order by CdSeq";
                            $ResGender=fexecute($SqlGender);
                            while($GetGender=farray_fetch($ResGender))
                            {
                                extract($GetGender);
                                ?><option value="<? echo $CdCode; ?>"><? echo $CdDesc; ?></option><?
                            }
                            ?>
                        </select>
                    </div>
                    
                    <div class="form-group col-md-2">
                        <label style="padding-left:0;" class="control-label" for="textinput">Is Handicap</label><span style="color:red"><b>*</b></span>
                        <!-- <? select_yesno("","AdmFeePhStat","AdmFeePhStat",$disabled,$onclick); ?> -->
                        <select class="form-control input-sm" name="AdmFeePhStat[]" id="AdmFeePhStat" multiple>
                            <?
                            $SqlYesNo="select * from codes where CdType='OTHER' ";
                            $ResYesNo=fexecute($SqlYesNo);
                            while($GetYesNo=farray_fetch($ResYesNo))
                            {
                                extract($GetYesNo);
                                ?><option value="<? echo $CdSeq; ?>"><? echo $CdDesc; ?></option><?
                            }
                            ?>
                        </select>
                    </div>

                    <div class="form-group col-md-2">
                        <label style="padding-left:0;" class="control-label" for="textinput">Admission Quota</label><span style="color:red"><b>*</b></span>
                        <select class="form-control input-sm" name="AdmStuQuota[]" id="AdmStuQuota" multiple>
                            <?
                            $SqlQuota="select QuotaId, QuotaName from CtQuotaType where QuotaStat='1' and EntryStat='E' order by QuotaSeq";
                            $ResQuota=fexecute($SqlQuota);
                            while($GetQuota=farray_fetch($ResQuota))
                            {
                                extract($GetQuota);
                                ?><option value="<? echo $QuotaId; ?>"><? echo $QuotaName; ?></option><?
                            }
                            ?>
                        </select>
                    </div>

                    <div class="form-group col-md-2">
                        <label style="padding-left:0;" class="control-label" for="textinput">Course Type</label><span style="color:red"><b>*</b></span>
                        <select class="form-control input-sm" name="AdmCoType[]" id="AdmCoType" multiple>
                            <?
                            $SqlCoType="select CdId, CdDesc from codes where CdType='CoType' order by CdSeq";
                            $ResCoType=fexecute($SqlCoType);
                            while($GetCoType=farray_fetch($ResCoType))
                            {
                                extract($GetCoType);
                                ?><option value="<? echo $CdId; ?>"><? echo $CdDesc; ?></option><?
                            }
                            ?>
                        </select>
                    </div>

                    <div class="form-group col-md-2">
                        <label style="padding-left:0;" class="control-label" for="textinput">Active Status</label><span style="color:red"><b>*</b></span>
                        <? select_yesno("","AdmFeeStat","AdmFeeStat",$disabled,$onclick); ?>
                    </div>
                    <!-- mamta -->
                    <div class="col-md-2 col-sm-12">
                        <label style="padding-left:0;" class="control-label" id="LabelAdmMode" 
                        for="textinput">Admission Mode</label><span style="color:red"> *</span>
                        <select class="form-control input-sm" name="StuAdmMode[]" id="StuAdmMode" multiple>
                            <?php
                            $SqlAdmType="select CdId, CdDesc from codes where CdType='DAdmTyp' order by CdId";
                            $ResAdmType=fexecute($SqlAdmType);
                            while($GetAdmType=farray_fetch($ResAdmType))
                            {
                                extract($GetAdmType);
                                ?><option value="<? echo $CdId; ?>"><? echo $CdDesc; ?></option><?
                            }
                            ?>
                        </select>
                    </div>

                    <div class="col-md-1">
                        <input type="button" class="btn btn-primary btn-sm" name="BtnSchemaSave" id="BtnSchemaSave" onclick='ajax_combo3("AdmFeeMasterSave.php","#AdmFeesMaster","#SaveMessage","",".body_overlay","SaveSchema");' value="Save" style="width:100%; margin-top:22px;" />
                    </div>

                    <div class="col-md-1">
                        <a href="AdmFeeConfigMaster.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Define Schema Master -->

        <div id="ShowSchemaList" class="table-responsive">
            <? require("AdmFeeMasterTbl.php"); ?>
        </div>
    </div>
    <div id="SaveMessage"></div>
    <input type="hidden" name="FeeSchmId" id="FeeSchmId" value="<? echo $FeeSchmId; ?>">
</form>
</body>
</html>