<?
ob_start();
ini_set('max_execution_time', 99999990);
require_once("../shared/shared_files.php");
require_once("../shared/BarcodeFunctions.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
extract($_POST);
$CgId=$_SESSION['CgId'];
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','',3,3,31,5,5,5);
$mpdf->SetDisplayMode('fullpage');
$mpdf->useSubstitutions = false; 
$mpdf->simpleTables = true;
$SnName=GetSnName($sel_session);
$SnSrNo=GetSnSrNo($sel_session);
$ExmSrNo=GetExmSrNo($ExmId);
$ExmName=GetExmName($ExmId);
$EmName=GetEmName($EmId);
$CoName=GetMasterName("Courses",$sel_course);
$BrName=GetMasterName("branch",$sel_branch);
$ShId=GetShId($sel_session,$ExmId,$EmId);
if($_SESSION['CgId']==""){
    $CgId=$sel_college;
}
$CgName=get_val("select CgName from Colleges where CgId='$CgId' limit 1","CgName");
$SubjectName="";
if($sel_subject!="")
{
    $EsName=get_val("select EsName from ExamSub where EsId='$sel_subject' limit 1","EsName");
    $SubjectName=$EsName;
    if($SelPart!="")
    {
        $EsThPr=get_val("select EsThPr from ExamSub where EsId='$SelPart' limit 1","EsThPr");
        $EsName=get_val("select CdDesc from codes where CdType='part' and CdCode='$EsThPr' limit 1","CdDesc");
        $SubjectName=$SubjectName." | ".$EsName;
        if($SelHead!="")
        {
            $EsThPr=get_val("select EsThPr from ExamSub where EsId='$SelHead' limit 1","EsThPr");
            $EsName=get_val("select CdDesc from codes where CdType='EHIH' and CdCode='$EsThPr' limit 1","CdDesc");
            $SubjectName=$SubjectName." | ".$EsName;
            if($SelPaper!="")
            {
                $EsName=get_val("select EsName from ExamSub where EsId='$SelPaper' limit 1","EsName");
                $SubjectName=$SubjectName." | ".$EsName;
                if($SelSection!="")
                {
                    $EsName=get_val("select EsName from ExamSub where EsId='$SelSection' limit 1","EsName");
                    $SubjectName=$SubjectName." | ".$EsName;
                    if($SelSubSection!="")
                    {
                        $EsName=get_val("select EsName from ExamSub where EsId='$SelSubSection' limit 1","EsName");
                        $SubjectName=$SubjectName." | ".$EsName;
                    }
                }
            }
        }
    }
}

$header='
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <!-- <td><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td> -->
            <td colspan="2" width="100%"><h4>' . UNIVERSITY_NAME_HALLTICKET . ' ( ' . $CgName . ' )</h4></td>
        </tr>
        <!--<tr>
            <td width="20%" style="padding-top:10px;padding-bottom:10px;"><b>Academic Year</b></td>
            <td width="30%" style="padding-top:10px;padding-bottom:10px;"><b>Name Of Examination</b></td>
            <td width="40%" style="padding-top:10px;padding-bottom:10px;"><b>Course</b></td>
            <td width="10%" style="padding-top:10px;padding-bottom:10px;"><b>Branch</b></td>
        </tr>-->
        <tr>
            <td colspan="2" width="100%" style="padding-top:10px;padding-bottom:10px;">'.$SnName.' | '.$ExmName.' | '.$CoName.' | '.$BrName.' | '.$EmName.'</td>
            <!--<td width="30%" style="padding-top:10px;padding-bottom:10px;">'.$ExmName.'</td>
            <td width="40%" style="padding-top:10px;padding-bottom:10px;">'.$CoName.'</td>
            <td width="10%" style="padding-top:10px;padding-bottom:10px;">'.$BrName.'</td>-->
        </tr>
        <tr>
            <td width="70%" style="padding-top:10px;padding-bottom:10px;"><b>Subject : </b>'.$SubjectName.'</td>
            <td width="30%" style="padding-top:10px;padding-bottom:10px;"><b>Supervisor Signature : </b></td>
        </tr>
    </tbody>
</table>
';
$mpdf->SetHTMLHeader($header);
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
        font-size:10px;
        padding:2px !important;
        padding-left:05px !important;
    }
</style>
</head>
<body>
<?
$ChildEsId=GetChildEsId($EndOfSeq);
$GetInsStuMarksParentId=GetInsStuMarksParentId($sel_session, $ExmId, $EmId, $sel_subject, $ChildEsId, $ChildSeq, $Mode, $EsMaxMarks);
//$GetPlTemplate=get_val("select ChkAppId from ChkAppMarksHead where EsIdComb='$ChildEsId' and EmId='$EmId' limit 1","ChkAppId");
$SqlBarcodeSheet="select b.EfRgId, b.EfRollNo, b.EfFormNo from CtStuWrkFlwElgMaster as a inner join ExamForms as b on a.ExmId=b.ExmId and a.EmId=b.EfEmId where  a.ElgStat=1 and a.ExmId='$ExmId' and b.ExmId='$ExmId' and b.EfCgId='$sel_college' and a.WrkFlwId='5' and b.EfAprEsId like '%|$sel_subject|%' and a.AfId=b.AfId order by b.EfRollNo";
$ResBarcodeSheet=fexecute($SqlBarcodeSheet);

if(PARAM_CONFIG_MODE=='MUHS' or PARAM_CONFIG_MODE=='SSUHS')
{
    $NameColumns="FullName";
}
elseif(PARAM_CONFIG_MODE=='MGM')
{
    $NameColumns="Name";
}
else
{
    $NameColumns="concat(Name,' ',Father,' ',CfLastName)";
}
?>
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <?
        while($DataBarcodeSheet=farray_fetch($ResBarcodeSheet))
        {
            extract($DataBarcodeSheet);
            $Queryicrregnforms="select $NameColumns as FullName, CfIsProv, ProfImg, uniq_id from icrregnforms where RgNo='$EfRgId' and CfCoId='$sel_course' limit 1";
            $ResQueryicrregnforms=fexecute($Queryicrregnforms);
            $DataQueryicrregnforms=farray_fetch($ResQueryicrregnforms);
            $StudName=$DataQueryicrregnforms['FullName'];
            $CfIsProv=$DataQueryicrregnforms['CfIsProv'];
            $FileName=$DataQueryicrregnforms['ProfImg'];
            $UniqueId=$DataQueryicrregnforms['uniq_id'];
            $PROV_PRN_IDENTIFIER='';
            
            if(SHOW_PROV_PRN_IDENTIFIER=='True' and $CfIsProv=='Y')
            {
                $PROV_PRN_IDENTIFIER=PROV_PRN_IDENTIFIER;
            }
			
            if($FileName!='' and PARAM_CONFIG_MODE=='MGM')
            {
                $ProfPic="../uploads/".$UniqueId."/".$FileName;
            }
            elseif($FileName!='')
            {
                $ProfPic="../uploads/".$UniqueId."/".$FileName;
            }
            
            $Key=encode('0', $GetInsStuMarksParentId, $EfFormNo, '1');
            $SqlInsert="insert into Temp values ('$Key','22')";
            $ResInsert=fexecute($SqlInsert);
            //done by swapnil dalvi 28-10-2022 for mgm issue 
            // old
			// $Source="https://barcode.pariksha.live/v1/".$Key.".png";
            // new
			// $Source="https://barcode.tec-it.com/barcode.ashx?data=".$Key."&code=Code128&multiplebarcodes=true&translate-esc=true";
			// $Source="https://bwipjs-api.metafloor.com/?bcid=code128&text=".$Key."&scale=3&rotate=&includetext.png"; // 23-08-2023 rituja 
            $Source1="https://bwipjs-api.metafloor.com/?bcid=code128&text=".$Key."&scale=3&rotate=&includetext.png"; // 12-10-2023 rituja 
			$Source2="https://bwipjs-api.metafloor.com/?bcid=code128&text=".$Key."&scale=3&rotate=&includetext.png"; // 12-10-2023 rituja 
        ?>
        <tr style="margin-top:10;margin-bottom:10;">
            <td width="10%" height="111px;">
            <img src="<? echo $ProfPic; ?>" height="109" width="100">
            </td>
            <td width="20%"><? echo "Name : ".$StudName; ?><br>
                <? echo "PR NO : ".$PROV_PRN_IDENTIFIER.$EfRgId;?><br>
                <? echo "Seat NO : ".$EfRollNo;?><br><br>
                <? echo "Signature : ";?><br>
            </td>
            <!-- <td style="text-align:center" width="35%"><img src="<? echo $Source; ?>" height="60" width="210"></td>
            <td style="text-align:center" width="35%"><img src="<? echo $Source; ?>" height="60" width="210"></td> -->
            <td style="text-align:center" width="35%"><img src="<? echo $Source1; ?>" height="30" width="210"></td>
            <td style="text-align:center" width="35%"><b><? echo "Sub-code:</b>".$sel_subject;if($SelSection != ""){echo " <b>Section:</b>".$EsName;}
            ?><br><br><img src="<? echo $Source2; ?>" height="30" width="210"><br><b><? echo $EfRollNo; ?></b></td>
        </tr>
        <? } ?>
    </tbody>
</table>
</body>
</html>
<?
$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output();
?>