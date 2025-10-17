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

$header='
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
            <td align="center" colspan="2"><h2>'.UNIVERSITY_NAME_HALLTICKET.'</h2><h5>'.$NaacDesc.'</h5><h4>'.$colg_name.'</h4><h4>Semester Wise Subject List</h4></td>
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
    $B= $sel_course;
    $A=  explode("|",$B);
    $Count=0;
    $SqlCoName="select  distinct(CfCoId) ,CoName from Courses where  CfCoId in ('" . implode($A, "', '") . "') and IsExamDept='1' and CoStat='1'";
    $ResCoName=fexecute($SqlCoName);
    unset($ArrCfCoId); unset($ArrCoName);  unset($AllArrEsName); 
    while($GetCoName=farray_fetch($ResCoName))
    {
        extract($GetCoName);
        $ArrCfCoId[]=$CfCoId;
        $ArrCoName[]=$CoName;

        $SemSql="select EmId,EmName from Exams where CfCoId='$CfCoId' and EntryStat='1' order by EmSrNo";
        $ResSem=fexecute($SemSql);
        unset($ArrEmId); unset($ArrEmName); unset($ArrEsIdval); unset($ArrEsNameVal); 
        while($GetSem=farray_fetch($ResSem))
        {
            extract($GetSem);
            $ArrEmId[]=$EmId;
            $ArrEmName[]=$EmName;
        }
        $AllArrEmId[]=$ArrEmId;
        $AllArrEmName[]=$ArrEmName;
    }

    foreach($ArrCfCoId as $Index => $SingleCourse)
    {
        $CourseName=$ArrCoName[$Index];
        ?>
        <table border="1" width="100%" style="border-collapse: collapse;">
        <thead>
            <tr>
                <td width="4%"><b>Sr No</b></td>
                <td width="15%" style="text-align: left"><b>Course Name</b></td>
                <? 
                foreach($AllArrEmName[$Index] as $Index2 => $SingleEmName)
                {
                        ?><td style="text-align: left"><b><?echo $SingleEmName;?></b></td>
                         <td style="text-align: left"><b>Part</b></td>
                         <td style="text-align: left"><b>Head</b></td>
                        <?
                }
                ?>
            </tr>
        </thead>
        <tbody>
        <tr>
                    <td align="center"><? echo ++$Count; ?></td>
                    <td align="left"><? echo $CourseName; ?></td>
                <?
                    foreach($AllArrEmId[$Index] as $Index3 => $SingleEmId)
                    {
                        ?>
                        <td>
                        <?
                            $SqlExamSub="select EsId, EsName,EsEmId from ExamSub where EsEmId='$SingleEmId' and EsType='S' and EntryStat='1'";
                            $ResExamSub=fexecute($SqlExamSub);
                            unset($AllEsNmPart); unset($AllEsNmHead);  
                            while($GetExamSub=farray_fetch($ResExamSub))
                            {
                                extract($GetExamSub);
                                echo $EsName."<br><br><br><br>";
                                //echo "______________________________________________________<br>";
                                echo "<br>";
                                $SqlPart= "select EsName, EsId from ExamSub where EsEmId='$SingleEmId' and  EsParent='$EsId' and EsType='E' and EntryStat='1'";
                                $ResPart=fexecute($SqlPart);
                                unset($ArrEsNamePart); unset($ArrEsNameHead);
                                while($GetPart=farray_fetch($ResPart))
                                {
                                    extract($GetPart);
                                    //echo "<br>".$EsName;
                                    $ArrEsNamePart[]=$EsName;
                                    $sqlHead="select EsName from ExamSub where EsType='H' and EsParent='$EsId' and EntryStat='1' ORDER BY EsId";
                                    $ResHead=fexecute($sqlHead);
                                    unset($AEsNameHead); 
                                    while($GetHead=farray_fetch($ResHead))
                                    {
                                        extract($GetHead);
                                      // echo "<br>".$EsName;
                                      $AEsNameHead[]=$EsName;

                                    }
                                    $ArrEsNameHead[]=$AEsNameHead;
                                }
                                $AllEsNmPart[]=$ArrEsNamePart;
                                $AllEsNmHead[]=$ArrEsNameHead;
                            }
                            //print_r($AllEsNmHead);
                            ?>
                        </td>
                        <td >
                        <?
                        //print_r($A);
                        
                            foreach($AllEsNmPart as $Key => $ArrSinglePart)
                            {
                                $PartCnt= count($ArrSinglePart);
                               //print_r($ArrSinglePart);
                               foreach($ArrSinglePart as $Key2 => $SinglePart)
                               {
                                    if($PartCnt!=2)
                                    {
                                    echo $SinglePart. "<br><br><br>";
                                    }
                                    else
                                    {
                                    echo $SinglePart. "<br><br>";
                                    }
                                    
                               }
                               echo "<br>";
                               //echo "<br>";
                               
                            }
                        ?>
                        </td>

                        <td> 
                        <?
                        foreach($AllEsNmHead as $KeyHead => $ArrSingleHead)
                        {
                            $HeadCnt= count($ArrSingleHead);
                            foreach($ArrSingleHead as $KeyHead2 => $SingleHead)
                            {
                                foreach($SingleHead as $KeyHead3 => $SingleHead2)
                                {
                                    if($HeadCnt!= 2)
                                    {
                                        echo $SingleHead2; echo "<br><br>";
                                    }
                                    else
                                    {
                                        echo $SingleHead2; echo "<br>";
                                    }
                                }
                                echo "<br>";
                            }
                          //  echo "_______";
                            echo "<br>";
                        }
                        ?>
                        </td>
                        <?
                    }
                ?>
                </tr>
        </tbody>
        </table>
        <br>
        <?

    }


    ?>
</body>
</html>
<?
$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML(utf8_encode($html)); 
$mpdf->Output();
?>