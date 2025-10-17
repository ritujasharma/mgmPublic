<table id="myTable" class="table table-hover" width="100%">
    <thead>
        <tr>
            <th style="text-align:center">No.</th>
            <th style="text-align:left">Fee Type</th>
            <th style="text-align:left">College Fee</th>
            <th style="text-align:left">University Fee</th>
            <th style="text-align:left">Student Type</th>
            <th style="text-align:left">Admission Mode</th>
            <th style="text-align:left">Student Status</th>
            <th style="text-align:left">Student Category</th>
            <th style="text-align:left">College Type</th>
            <th style="text-align:left">Social Reservation</th>
            <th style="text-align:left">Gender</th>
            <th style="text-align:left">Quota</th>
            <th style="text-align:left">Course Type</th>
            <th style="text-align:center">Action</th>
        </tr>
    </thead>
    <tbody>
<?
$SqlFeeStructure="select * from AdmFeeStructure where FeeSchmId='$FeeSchmId' and AdmFeeStat='1' and EntryStat='E'";
$ResFeeStructure=fexecute($SqlFeeStructure);
while($GetFeeStructure=farray_fetch($ResFeeStructure))
{
    extract($GetFeeStructure);
    $ArrAdmStuType=array_filter(explode("|",$AdmStuType));
    $ArrAdmStuStat=array_filter(explode("|",$AdmStuStat));
    $ArrAdmStuCate=array_filter(explode("|",$AdmStuCate));
    $ArrAdmClgType=array_filter(explode("|",$AdmClgType));
    $ArrAdmSocRes=array_filter(explode("|",$AdmSocRes));
    $ArrAdmStuSex=array_filter(explode("|",$AdmStuSex));
    $ArrAdmStuQuota=array_filter(explode("|",$AdmStuQuota));
    $ArrAdmCoType=array_filter(explode("|",$AdmCoType));
    $ArrStuAdmMode=array_filter(explode("|",$StuAdmMode));

    $ArrAdmFeeAmount=array_filter(explode("|",$AdmFeeAmount));
    $AdmClgFee=$ArrAdmFeeAmount[2];
    $AdmUniFee=$ArrAdmFeeAmount[1];
    
    $SqlAdmMode="select CdId, CdDesc from codes where CdType='DAdmTyp' order by CdId";
    $ResAdmMode=fexecute($SqlAdmMode);
    while($GetAdmMode=farray_fetch($ResAdmMode))
    {
        extract($GetAdmMode);
        $ArrStuAdmModeMast[$CdId]=$CdDesc;
    }

    $SqlStuStat="select CdDesc from codes where CdType='PRE_UNI' and CdId IN ( '" . implode($ArrAdmStuStat, "', '") . "' ) order by CdSeq";
    $ResStuStat=fexecute($SqlStuStat);
    unset($ArrStuStatName);
    while($GetStuStat=farray_fetch($ResStuStat))
    {
        extract($GetStuStat);
        $ArrStuStatName[]=$CdDesc;
    }

    $SqlCategory="select CatCode from CtCatMaster where PCatId='0' and IsActive='1' and CatId IN ( '" . implode($ArrAdmStuCate, "', '") . "' )";
    $ResCategory=fexecute($SqlCategory);
    unset( $ArrCateCode);
    while($GetCategory=farray_fetch($ResCategory))
    {
        extract($GetCategory);
        $ArrCateCode[]=$CatCode;
    }

    $SqlClgType="select CoType from CtCoType where EntryStat='E' and CoTypeStat='1' and CTypeId IN ( '" . implode($ArrAdmClgType, "', '") . "' ) order by CoSeq";
    $ResClgType=fexecute($SqlClgType);
    unset( $ArrCoTypeName);
    while($GetClgType=farray_fetch($ResClgType))
    {
        extract($GetClgType);
        $ArrCoTypeName[]=$CoType;
    }

    $SqlSocRes="select SocialResvName from SocialResvMaster where EntryStat='E' and SocialResvStat='1' and SocialResvId  IN ( '" . implode($ArrAdmSocRes, "', '") . "' ) order by SocialResvSequ";
    $ResSocRes=fexecute($SqlSocRes);
    unset($ArrSocialResvName);
    while($GetSocRes=farray_fetch($ResSocRes))
    {
        extract($GetSocRes);
        $ArrSocialResvName[]=$SocialResvName;
    }

    $SqlGender="select CdDesc from codes where CdType='SX' and CdCode IN ( '" . implode($ArrAdmStuSex, "', '") . "' ) order by CdSeq";
    $ResGender=fexecute($SqlGender);
    unset($ArrStuSex);
    while($GetGender=farray_fetch($ResGender))
    {
        extract($GetGender);
        $ArrStuSex[]=$CdDesc;
    }

    $SqlQuota="select QuotaName from CtQuotaType where QuotaStat='1' and EntryStat='E' and QuotaId IN ( '" . implode($ArrAdmStuQuota, "', '") . "' ) order by QuotaSeq";
    $ResQuota=fexecute($SqlQuota);
    unset($ArrQuotaName);
    while($GetQuota=farray_fetch($ResQuota))
    {
        extract($GetQuota);
        $ArrQuotaName[]=$QuotaName;
    }

    $SqlCoType="select CdDesc from codes where CdType='CoType' and CdId IN ( '" . implode($ArrAdmStuQuota, "', '") . "' ) order by CdSeq";
    $ResCoType=fexecute($SqlCoType);
    unset($ArrCoType);
    while($GetCoType=farray_fetch($ResCoType))
    {
        extract($GetCoType);
        $ArrCoType[]=$CdDesc;
    }
    ?>
        <tr>
            <td style="text-align:center"><? echo ++$Counter; ?></td>
            <td style="text-align:left"><? echo $AdmFeeHead ."---".get_val("select HeadName from ExamFeesHead where HeadId='$AdmFeeHead' limit 1","HeadName"); ?></td>
            <td style="text-align:left"><? echo $AdmClgFee; ?></td>
            <td style="text-align:left"><? echo $AdmUniFee; ?></td>
            <td style="text-align:left"><? echo $AdmStuType; ?></td>
            <td style="text-align:left"><? foreach($ArrStuAdmMode as $SingleStuMode){ echo $ArrStuAdmModeMast[$SingleStuMode]."<br>"; }; ?></td>
            <td style="text-align:left"><? foreach($ArrStuStatName as $SingleStuStat){ echo $SingleStuStat."<br>"; }; ?></td>
            <td style="text-align:left"><? foreach($ArrCateCode as $SingleCatCode){ echo $SingleCatCode."<br>"; }; ?></td>
            <td style="text-align:left"><? foreach($ArrCoTypeName as $SingleCoType){ echo $SingleCoType."<br>"; }; ?></td>
            <td style="text-align:left"><? foreach($ArrSocialResvName as $SingleSocialResvName){ echo $SingleSocialResvName."<br>"; }; ?></td>
            <td style="text-align:left"><? foreach($ArrStuSex as $SingleStuSex ){ echo $SingleStuSex."<br>"; }; ?></td>
            <td style="text-align:left"><? foreach($ArrQuotaName as $SingleQuotaName ){ echo $SingleQuotaName."<br>"; }; ?></td>
            <td style="text-align:left"><? foreach($ArrCoType as $SingleCoType ){ echo $SingleCoType."<br>"; }; ?></td>
            <td style="text-align:center">
            <a href="#" data-toggle="tooltip" title="Edit" data-placement="left" onclick='ajax_combo3("AdmFeeMasterSave.php","#AdmFeesMaster","#SaveMessage","",".body_overlay","EditSchema","<?echo $AdmFeeId;?>");'><i class="fa fa-pencil" aria-hidden="true" style="color:green;font-size:15px;"></i></a>
            </td>
        </tr>
    <?
}
?>
    </tbody>
</table>
