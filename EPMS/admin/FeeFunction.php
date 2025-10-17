<?php
function GetSchemeWiseFee1 ($SnSrNo,$FcId,$CfCoId,$CfBrId,$EmId,$Gender,$StudentCategory,$IsHandicap,$CollegeType,$SocialReservation,$ClgType,$StuAppNo,$StudentNationality,$DispalyBtn,$isTotal)
{
// mamta
// if ($isTotal == 1)
// {
// $GetSchemeId=get_val("SELECT FeeSchmId FROM `AdmFeeSchmMaster` WHERE `FeeSchmDesc` LIKE 'niversity Fees Admission fees' AND `FeeSchmStat`='1' AND `EntryStat`='E'","FeeSchmId");
// }
// else
// {
$GetSchemeId=get_val("SELECT FeeSchmId FROM `AdmFeeMaster` WHERE `SnSrNo`>='$SnSrNo' AND `FcId`=$FcId AND `CfCoId`='$CfCoId' AND `CfBrId`='$CfBrId' AND `EmId`='$EmId' AND `AdmFeeStat`='1' AND `EntryStat`='1'","FeeSchmId");
// }

// mamta
//Get scheme id
$GetSchemeName=get_val("select FeeSchmName from AdmFeeSchmMaster where FeeSchmId='$GetSchemeId' limit 1","FeeSchmName");
if ($IsHandicap<=0)
{
$HandiValue = "2";//NO
}
else
{
$HandiValue = "1";//YES
}

if ($StudentNationality=="77" OR $StudentNationality=="") 
    {
        $StuTypeCondi = "  AND `AdmStuType` NOT LIKE '%|NRI|%'";
    }
    else
    {
        $StuTypeCondi = "  AND `AdmStuType`='|NRI|'";   
    }
//mamta 
if ($isTotal == 1) { ?>
<table width="100%" border="1">
<? }else{ ?>
<table class="table" border="1">
<? } ?>
<!-- mamta -->
<?php if ($isTotal == 1) { ?>
<tr>
<td colspan="8" class="heading text-uppercase">
<center>
<span>FEES DETAILS</span>
</center>
</td>
</tr>
<? }else{ ?>
<thead>
<tr>
<th colspan="6"><label>Scheme Name : <?echo $GetSchemeName;?></label></th>
</tr>
<tr>
<th style="text-align: center;" width="6%">SrNo.</th>
<th style="text-align: left;">Fees Head</th>
<th style="text-align: center;" colspan="2">University Fees</th>
<th style="text-align: center;" colspan="2">College Fees</th>
</tr>
</thead>
<? } ?>
<!-- mamta -->
<tbody>
<?


$SqlHeadTyp="select CdId,CdDesc from codes where CdType='HeadType'";
$ResHeadTyp=fexecute($SqlHeadTyp);
unset($ArrHeadId); unset($ArrCdDesc);
while($GetHeadTyp=farray_fetch($ResHeadTyp))
{
extract($GetHeadTyp);
$ArrHeadId[]=$CdId;
$ArrCdDesc[]=$CdDesc;
}

// mamta
// if ($isTotal == 1) {
// $SqlFeeHeadMaster="SELECT CdId,CdDesc FROM `codes` WHERE `CdType` LIKE '%FormType%' AND `CdCode`='AF'"; 
// }else{
$SqlFeeHeadMaster="SELECT CdId,CdDesc FROM `codes` WHERE `CdType` LIKE '%FormType%'";
// } 

$ResFeeHeadMaster=fexecute($SqlFeeHeadMaster);
unset($ArrHeadMId); 
unset($ArrHeadMDesc);
while($GetFeeHeadMaster=farray_fetch($ResFeeHeadMaster))
{
extract($GetFeeHeadMaster);
$ArrHeadMId[]=$CdId;
$ArrHeadMDesc[]=$CdDesc;
}
$initialHead = "";
foreach ($ArrHeadMId as $key => $FeeMId)
{
$HeadFormType = "";
if($key == 0)
{
$initialHead = "|".$FeeMId."|";
$HeadFormType = $initialHead;
}
else
{
$HeadFormType = $initialHead.$FeeMId."|";
}
?>
<!-- mamta -->
<?php if ($isTotal == 1) {
}else{ ?>
<tr>
<td colspan="6"><b><?php echo $ArrHeadMDesc[$key];?></b></td>
</tr>
<? } 

$SqlExamFeeHead = "SELECT * FROM `ExamFeesHead` where HeadFormType='$HeadFormType' and HeadStat='1' and EntryStat='E'";
$ResExamFeeHead=fexecute($SqlExamFeeHead);
$NumRows = mysqli_num_rows($ResExamFeeHead);
if ($NumRows>0)
{
$ShowRecords = "1";
}else{ 
//mamta
$ShowRecords = "0";
}

if ($ShowRecords=="1")
{
// mamta
unset($ArrLabelFess);
// mamta
while($GetExamFeeHead=farray_fetch($ResExamFeeHead))
{
$ExamFeeHeadId = $GetExamFeeHead['HeadId'];
$ExamFeeHeadName = $GetExamFeeHead['HeadName'];

if ($isTotal == 1) {
$SqlFeehead = "SELECT * FROM `AdmFeeStructure` WHERE `FeeSchmId`='$GetSchemeId' AND `AdmStuSex` like '%|$Gender|%' and `AdmStuCate` like '%|$StudentCategory|%' AND `AdmFeePhStat` like'%|$HandiValue|%' AND (`AdmSocRes` like '%$SocialReservation%') AND `AdmClgType` like '%$ClgType%' AND `AdmFeeHead`='$ExamFeeHeadId' AND `AdmFeeStat`='1' AND `EntryStat`='E' ORDER BY `AdmFeeId`";
}else{
$SqlFeehead = "SELECT * FROM `AdmFeeStructure` WHERE `FeeSchmId` = '$GetSchemeId' AND `AdmStuSex` like'%|$Gender|%' and `AdmStuCate` like'%|$StudentCategory|%' AND `AdmFeePhStat`like'%|$HandiValue|%' AND `AdmSocRes` like '%$SocialReservation%' AND `AdmClgType` like'%$ClgType%' AND `AdmFeeHead`='$ExamFeeHeadId' AND `AdmFeeStat`='1' AND `EntryStat` = 'E' $StuTypeCondi";
}
$ResFeeHead=fexecute($SqlFeehead);
$RowFeeHead=farray_fetch($ResFeeHead);

$AdmFeeId = $RowFeeHead['AdmFeeId'];
$AdmFeeHeadId = $RowFeeHead['AdmFeeHead'];

$AdmFeeHeadType = $RowFeeHead['AdmFeeHeadType'];
$ArrAdmFeeHeadType = array_filter(explode('|', $AdmFeeHeadType));

$AdmFeeAmount = $RowFeeHead['AdmFeeAmount'];
///$ArrAdmFeeAmount = array_filter(explode('|', $AdmFeeAmount));
$ArrAdmFeeAmount = explode('|', $AdmFeeAmount);

$AdmCurId = $RowFeeHead['AdmFeeCurType'];
$AdmCurrency = CurrencyType($AdmCurId);
///$AdmCurrency = get_val("SELECT CdDesc FROM `codes` WHERE CdType='CUR' and CdCode='$AdmCurId' limit 1","CdDesc");

$FeeLabel = get_val("select HeadName from ExamFeesHead where HeadId='$AdmFeeHeadId' and HeadStat='1' limit 1","HeadName");
/*$AdmFeeHeadType = get_val("select HeadType from ExamFeesHead where HeadId='$AdmFeeHeadId' and HeadStat='1' limit 1","HeadType");*/
// mamta
if ($isTotal != 1) {

if ($AdmFeeId!='')
{
?>
<tr>
<td align="center"><?echo ++$SrNo;?></td>
<td align="left"><?echo $FeeLabel;?></td>
<?php
foreach ($ArrAdmFeeHeadType as $key => $SingleAdmFeeHeadType)
{
?>
<td align="right" style="border-right: 0px!important;width:100px;"><?echo $AdmCurrency;?></td>
<td align="left" style="border-left: 0px!important;"><?echo $ArrAdmFeeAmount[$key];?></td>
<?
}
?>
</tr>
<input type="hidden" name="ArrAdmFeeId[]" value="<?echo $AdmFeeId;?>">
<input type="hidden" name="ArrAdmFeesHeadId[]" value="<?echo $AdmFeeHeadId;?>">
<input type="hidden" name="ArrAdmFeesHeadType[]" value="<?echo $AdmFeeHeadType;?>">
<input type="hidden" name="ArrAdmFeeAmount[]" value="<?echo $AdmFeeAmount;?>">
<input type="hidden" name="AdmCurId" value="<?echo $AdmCurId;?>">
<?
$TotalUnivFees = $ArrAdmFeeAmount[1]+$TotalUnivFees;
$TotalColgFees = $ArrAdmFeeAmount[2]+$TotalColgFees;
}

} // if isTotal end 
else{
$TotAmt = $ArrAdmFeeAmount[1]+$ArrAdmFeeAmount[2];
$ArrLabelFess[] = [$FeeLabel,$TotAmt,$AdmCurrency]; 
}
} //End While
// echo "<pre>";
// print_r($ArrLabelFess);
if ($isTotal == 1)
{ ?>
<tr> <? $TotalAmt=''; $i=0;

foreach ($ArrLabelFess as $key => $value){ 
// while ($ShowRecords[$key]) {
?>
<td class="text-uppercase"> <b><?=$ArrLabelFess[$key][0];?></b></td>
<td style="width: 5%;text-align: center;">
<?=$ArrLabelFess[$key][2].' '.$ArrLabelFess[$key][1]; ?>
</td>

<?php 
$i++;
if ($i >= 4) {
$i = 0; ?>
</tr>
<tr>
<? }
$TotalAmt += $ArrLabelFess[$key][1];
} 
// echo "<pre>";
// print_r($ArrLabelFess);
?>
<tr>
<td colspan="8" style="border-bottom: 0px;">
<b>Total Fees : </b> <?=$AdmCurrency.' '.$TotalAmt;?>
</td>
</tr>
<? }
// }//while 
}
}// End Foreach
// echo "string".$AdmCurId;
$TotalAdmFees = $TotalUnivFees+$TotalColgFees;

//Mamta 
if ($isTotal != 1) { ?>

<tr>
<td colspan="2"></td>
<td align="right" style="border-right: 0px!important;width:100px;"><?echo $AdmCurrency;?></td>
<td align="left" style="border-left: 0px!important;">
<?echo $TotalUnivFees;?>
<input type="hidden" name="StuAdmFeesTotUnivAmnt" value="<?echo $TotalUnivFees;?>"/>
</td>
<td align="right" style="border-right: 0px!important;width:100px;"><?echo $AdmCurrency;?></td>
<td align="left" style="border-left: 0px!important;">
<?echo $TotalColgFees;?>
<input type="hidden" name="StuAdmFeesTotColgAmnt" value="<?echo $TotalColgFees;?>"/>
</td>
</tr>
<tr>
<td colspan="2"><b>Total</b></td>
<td colspan="2" align="right" style="border-right: 0px!important;width:100px;"><?echo $AdmCurrency;?></td>
<td colspan="2" align="left" style="border-left: 0px!important;">
<b><?echo $TotalAdmFees;?></b>
<input type="hidden" name="StuAdmFeesTotAmnt" value="<?echo $TotalAdmFees;?>"/>
</td>
</tr>
<?

if ($DispalyBtn=='1')
{
if($_SESSION['uniq_id']!='' and $TotalAdmFees!='0' and $StuAppNo!='')
{
?>
<tr>
<td colspan="6" align="center">
<input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Pay Online" onclick='return ajax_combo3("PayAdmFeeOnlineDetailsSave.php","#PayAdmFeeOnlineDetailForm","#SaveMsg","",".body_overlay","SaveAdmFees");'/>
<input class="btn btn-primary btn-sm" type="button" name="btn_save1" id="btn_save1" value="Pay Offline" onclick='return ajax_combo3("PayAdmFeeOnlineDetailsSave.php","#PayAdmFeeOnlineDetailForm","#SaveMsg","",".body_overlay","SaveAdmFeesOffline");'/>
</td>
</tr>
<?
}
}

} // mamta
?>
</tbody>
</table>
<?
}