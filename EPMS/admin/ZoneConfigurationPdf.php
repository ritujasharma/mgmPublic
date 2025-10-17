<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
extract($_POST);
$CgId=$_SESSION['CgId'];
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','',15,15,65,10,10,10);
$mpdf->SetDisplayMode('fullpage');
$SnName=GetSnName($sel_session);
$Faculty=GetMasterName('Faculty',$sel_faculty);
$Course = GetMasterName('Courses',$sel_course);
$Branch = GetMasterName('branch',$sel_branch);
$Examination = GetExmName($ExmId);
$Exam = GetMasterName('Exams',$EmId);
$CgName=GetMasterName('Colleges',$zone_id);
$CenterName=GetMasterName('Colleges',$center_id);
$header='
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
            <td align="center"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3></td>
        </tr>
        <tr>
            <td style="padding-top:10px;padding-bottom:10px;"><b>Academic Year :</b> '.$SnName.'</td>
            <td style="padding-top:10px;padding-bottom:10px;"><b>Faculty :</b> '.$Faculty.'</td>
        </tr>
        <tr>
            <td style="padding-top:10px;padding-bottom:10px;"><b>Program :</b> '.$Course.'</td>
            <td style="padding-top:10px;padding-bottom:10px;"><b>Branch - Pattern :</b> '.$Branch.'</td>
        </tr>
        <tr>
            <td style="padding-top:10px;padding-bottom:10px;"><b>Examination :</b> '.$Examination.'</td>
            <td style="padding-top:10px;padding-bottom:10px;"><b>Exam :</b> '.$Exam.'</td>
        </tr>
        <tr>
            <td style="padding-top:10px;padding-bottom:10px;"><b>Zone: </b>'.$CgName.'</td>
            <td style="padding-top:10px;padding-bottom:10px;"><b>Center :</b> '.$CenterName.'</td>
        </tr>
    </tbody>
</table>
';
$mpdf->SetHTMLHeader($header);

$footer='
<table width="100%" style="border:0px !important;">
    <tr>
        <td style="font-size:12px; border:0px !important; text-align:left;">&nbsp;&nbsp;Page {PAGENO} of {nb}</td>
	    <td style="font-size:12px; border:0px !important; text-align:right;"><b>Print Date :</b> '.$TimeStamp.'</td>
    </tr>
</table>
';
$mpdf->SetHTMLFooter($footer);
?>
<html>
<head>
<style type="text/css">
    table thead th {
        font-size:12px;
        padding:5px !important;
        padding-left:05px !important;
    }
    table tbody td {
        font-size:10px;
        padding:3px !important;
        padding-left:05px !important;
    }
</style>
</head>
<body>
    <table border="1" width="100%" style="border-collapse: collapse;">
       <thead repeat_header="1">
            <tr>
                <th style="text-align:center;">Sr No.</th>
                <th style="text-align:center;">Subject Code</th>
                <th style="text-align:left;">Subject Name</th>
                <th style="text-align:left;">Answering Medium</th>
            </tr>
        </thead>
      	<tbody>
      		<?
      		$SqlMediums="SELECT LangName, LangId from LanguageMaster where LangStat='1'";
			$ResMediums=fexecute($SqlMediums);
			while($GetMediums=farray_fetch($ResMediums))
			{
			    extract($GetMediums);
			    $ArrOfLangId[]=$LangId;
			    $ArrOfLangNm[]=$LangName;
			}
            $Counter = '';
            $Sql = "SELECT DISTINCT(es_id) from zone_center_subject_assign where sn_no='$sel_session' AND exm_id='$ExmId' and em_id='$EmId' and zone_id='$zone_id' and center_id='$center_id' and is_active='1' order by es_id";
            $Res=fexecute($Sql);
            while($row=farray_fetch($Res))
            {
                extract($row);
                $SqlSubCodeName = "SELECT EsCode,EsName from ". TABLE_EXAMSUB ." where EsEmId='$ExmId' AND EsStrId='$sel_branch' AND EsType='S' AND EsId='$es_id' AND EntryStat='1' limit 1";
                $ResSubCodeName=fexecute($SqlSubCodeName);
                $RowSubCodeName=farray_fetch($ResSubCodeName);
                $EsCode = $RowSubCodeName['EsCode'];
                $EsName = $RowSubCodeName['EsName'];
                ?>
                    <tr>
                        <td style="text-align:center;vertical-align:middle;" width="10%"><?php echo ++$Counter; ?></td>
                        <td style="text-align:center;vertical-align:middle;" width="20%"><?php echo $EsCode; ?></td>
                        <td style="text-align:left;vertical-align:middle;" width="30%"><?php echo $EsName; ?></td>
                        <td style="text-align:left" width="30%">
                            <?php 

                            $sub = "SELECT es_medium_id FROM zone_center_subject_assign where sn_no='$sel_session' AND exm_id='$ExmId' and em_id='$EmId' and zone_id='$zone_id' and center_id='$center_id' and es_id='$es_id' AND is_active='1' order by es_id";
                            $Res1=fexecute($sub);
                            while($row1=farray_fetch($Res1))
                            {
                                extract($row1);
                               echo $ArrOfLangNm[array_search($es_medium_id,$ArrOfLangId)].'<br>'; 
                            }
                            ?>
                        </td>
                    </tr>
                <?php
            }
      		if($Counter==0){?>
      			<tr>
	                <td style="text-align:center;color:red" colspan="4">No Records Found...!</td>
	           </tr>
	        <? } ?>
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