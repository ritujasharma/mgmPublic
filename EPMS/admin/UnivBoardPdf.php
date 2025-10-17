<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
$sturoleid=$_SESSION['sturoleid'];
$StuUniqId=$uniq_id=$_SESSION['uniq_id'];
$RgNo=$_SESSION['RgNo'];
define("COPYRIGHT", "Powered by Talisma, a wholly owner subsidiary of Campus Management.", true);
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
extract($_POST);
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4-L','','',15,15,40,10,10,1);
$mpdf->SetDisplayMode('fullpage');
$header='
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
            <td align="center"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3><br><h4>University / Board Master</h4></td>
        </tr>
    </tbody>
</table>
';
$mpdf->SetHTMLHeader($header);

/* $footer='
<table width="100%" style="border:0px !important;">
    <tr>
        <td style="font-size:12px; border:0px !important; text-align:center; padding-top:15px;">&nbsp;&nbsp;Page {PAGENO} of {nb}</td>
        <td style="font-size:12px; border:0px !important; text-align:center; padding-top:15px;">&nbsp;&nbsp;Print Date '.$TimeStamp.'</td>
        </tr>
    </tr>
</table>
'; */
$footer = '<table width="100%" style="border:0px !important;margin-top:15%;">
<tr>
<td width="90%" align="left" style="font-size:11px !important; border:0px !important;">Print Date:'.$TimeStamp.'</td>
<td  style="font-size:11px !important; border:0px !important;">Page {PAGENO} of {nb}</td>

</tr>
</table>';
$mpdf->SetHTMLFooter($footer);
?>
<html>
    <head>
    <style type="text/css">
    table thead tr {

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
    </style>
    </head>
    <body>
    <table width="100%" style="margin-top:10px; margin-bottom:10px;border-collapse: collapse;" border="1" >
    <thead>
        <tr>
            <th width="4%" style="text-align:center">No.</th>
            <th>Type</th>
            <th style="text-align: center;">Code</th>
            <th align="left"><?if($UnivBoardType==2){echo "Board";}else{echo "University";}?> Name</th>
            <th align="left"> Category</th>
            <th>Country</th>
            <th>State</th>
            <th>District</th>
        </tr>
    </thead>
    <tbody>
        <?
        $Condition="";
        if($sel_cntry!='')
        {
             $Condition=$Condition." and UnivBoardCountry='$sel_cntry'";
            if($sel_state!='')
            {
                 $Condition=$Condition." and UnivBoardState='$sel_state'";
                if($sel_district!='')
                {
                     $Condition=$Condition." and UnivBoardDist='$sel_district'";
                }
            }
        }
        $count=0;
        $SqlFetch="select * from UnivBoardMaster where UnivBoardType='$UnivBoardType' and UnivBoardStat='1' $Condition limit 70";
        $ResFetch=fexecute($SqlFetch);
        while($GetFetch=farray_fetch($ResFetch))
        {
            extract($GetFetch);
            $GetUnivBoard=get_val("select CdDesc from codes where CdId='$UnivBoardType' and CdType='UnivBoard' limit 1","CdDesc");
            $GetCate=get_val("select CdDesc from codes where CdId='$UnivBoardCate' and CdType='UBCate' limit 1","CdDesc");
            $GetCntry=get_val("select CountryName from CtCountryMaster where CountryId='$UnivBoardCountry'","CountryName");
            $GetState=get_val("select StateName from CtState where StateId='$UnivBoardState'","StateName");
            $GetDis=get_val("select DsName from Districts where CfDsId='$UnivBoardDist'","DsName");
?>
            <tr>
                <td style="text-align: center;"><?echo ++$count;?></td>
                <td><?echo $GetUnivBoard;?></td>
                <td align="center"><?echo $UnivBoardCode;?></td>
                <td><?echo $UnivBoardName;?></td>
                <td align="left"><?echo $GetCate;?></td>
                <td align="center"><?echo $GetCntry;?></td>
                <td align="center"><?echo $GetState;?></td>
                <td align="center"><?echo $GetDis;?></td>
            </tr>
<?
        }
        ?>
    </tbody>
    </table>
    </body>
</html>
<?
$html = ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output(); 
exit;
?>