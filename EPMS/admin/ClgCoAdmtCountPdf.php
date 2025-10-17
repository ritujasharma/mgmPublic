<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
extract($_POST);
$CgId=$_SESSION['CgId'];
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4-L','','',15,15,50,10,10,5);
$mpdf->SetDisplayMode('fullpage');
$mode= $_REQUEST['mode'];
$SnName=GetSnName($sel_session);
$ExmName=GetExmName($ExmId);
if(NAAC_CAPTION=='True')
{
   $NaacDesc= NaacCaption($sel_session); 
}

$header='
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
            <td align="center" colspan="2"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3><h5>'.$NaacDesc.'</h5><br><h4>'.$colg_name.'</h4><br><h4>Admitted Student Intake Report</h4></td>
        </tr>
        <tr>
            <td  style="padding-top:10px;padding-bottom:10px;"><b>Academic Year :</b> '.$SnName.'</td>
            <td  style="padding-top:10px;padding-bottom:10px;"><b>Name of Examination :</b> '.$ExmName.'</td>
            <td style="padding-top:10px;padding-bottom:10px;"><b>Print Date :</b> '.$TimeStamp.'</td>
        </tr>
    </tbody>
</table>
';
$mpdf->SetHTMLHeader($header);

$footer='
<table width="100%" style="border:0px !important;">
    <tr>
        <td width="13.33%"  style="font-size:12px; border:0px !important; text-align:center;">&nbsp;&nbsp;Page {PAGENO} of {nb}</td>
    </tr>
</table>
';
$mpdf->SetHTMLFooter($footer);

?>

<html>
<head>
    <style type="text/css">
    table thead td {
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
    $condition=" where LevelId in ( '" . implode($sel_level, "', '") . "' )";
    $sql="select LevelId, LevelName from ". TABLE_COURSE_LEVEL ." ".$condition. " ORDER BY LevelSeq ";
    $Result=fexecute($sql);
    unset($ArrLevelId); unset($ArrLevelDesc);
    while($GetResult=farray_fetch($Result))
    {
        extract($GetResult);
        $ArrLevelId[]=$LevelId;
        $ArrLevelName[]=$LevelName;
    }
    $colspan = count($ArrLevelId);    
    ?>
    <table border="1" width="100%" style="border-collapse: collapse;">
    <thead repeat_header="1">
        <tr>
            <td style="text-align: center; vertical-align:middle;" rowspan="2"><b>Sr No</b></td>
            <td style="text-align: left; vertical-align:middle;" rowspan="2"><b>College Name</b></td>
            <td style="text-align: center; " colspan="<?echo $colspan;?>"><b>Students</b></td>
        </tr>
        <tr>
        
            <?
            foreach($ArrLevelId as $Index=>$SingleId)
            {
                $CoLvl=$ArrLevelName[$Index];
                ?><td style="text-align: center;"><?echo $CoLvl;?></td><?
            }
            ?>
    </tr>
    </thead>
    <tbody>
        <?
        $CocollegesSql="SELECT * FROM `Colleges` where CfFcId='$sel_faculty' and CgId in (select distinct CfCgId from cocolleges where SnNo='$sel_session' and CfLevelId in ( '" . implode($sel_level, "', '") . "' ))"; 
        $Rescocolleges=fexecute($CocollegesSql);
        $sr_no=1;
        while($GetRes=farray_fetch($Rescocolleges))
        {
            extract($GetRes);
            ?>
            <tr>
                <td><? echo $sr_no++; ?></td>
                <td><? echo $CgName; ?></td>
                <?
                foreach($ArrLevelId as $Index=>$SingleId)
                {
                    $GetStuCnt=get_val("select count(FormNo) as FormNo from icrregnforms where BatchNo='$sel_session' and CgId='$CgId' and RgNo!='' and  CfCoId in (select CfCoId from Courses where CfFcId='$sel_faculty' and CfLevelId='$SingleId' and EntryStat='1')","FormNo");

                    ?><td style="text-align: center; "><?echo $GetStuCnt;?></td><?

                }
                ?>
            </tr>
            <?
        }
        ?>
    </tbody>
    </table>
</body>
</html>
<?
$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML(utf8_encode($html)); 
$mpdf->Output();
?>