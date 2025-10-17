<?
ob_start();
require("../shared/shared_files.php");
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');

include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4-L','','',15,15,53,15,10,10);
$mpdf->SetDisplayMode('fullpage');
$mpdf->setFooter("|Page {PAGENO} of {nb}|Print Date: $TimeStamp");

$SnName=GetSnName($sel_session);
$MeetTypeVal="";
if($MeetType=='1'){ $MeetTypeVal="Board Of Studies"; }
elseif($MeetType=='2'){ $MeetTypeVal="Faculty"; }
$BosFacName=get_val("select BosFacName from BosFacChild where BosFacChId='$BosFacChId' limit 1","BosFacName");

$header='
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
            <td align="center" colspan="3"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3><br><h4>'.$MeetTypeVal.' Member List</h4></td>
        </tr>
        <tr>
            <td width="20%" style="padding-top:10px;padding-bottom:10px;padding-left:10px;"><b>Academic Year</b></td>
            <td width="40%" style="padding-top:10px;padding-bottom:10px;padding-left:10px;"><b>Meeting Type</b></td>
            <td width="40%" style="padding-top:10px;padding-bottom:10px;padding-left:10px;"><b>'.$MeetTypeVal.' Name</b></td>
        </tr>
        <tr>
            <td width="20%" style="padding-top:10px;padding-bottom:10px;padding-left:10px;">'.$SnName.'</td>
            <td width="40%" style="padding-top:10px;padding-bottom:10px;padding-left:10px;">'.$MeetTypeVal.'</td>
            <td width="40%" style="padding-top:10px;padding-bottom:10px;padding-left:10px;">'.$BosFacName.'</td>
        </tr>
    </tbody>
</table>
';
$mpdf->SetHTMLHeader($header);

unset($ArrCoLvl);
$SqlCtCourseLevel="select LevelId from CtCourseLevel where AlwCrntAcad='1' order by AlwCrntAcadOdr";
$ResCtCourseLevel=fexecute($SqlCtCourseLevel);
while($RowCtCourseLevel=farray_fetch($ResCtCourseLevel))
{
    $ArrCoLvl[]=$RowCtCourseLevel['LevelId'];
}
?>
<style type="text/css">
    table thead tr {
        background-color:#d8d6d4;
    }
    table thead th, tbody th {
        font-size:8px;
        padding:3px !important;
        /* padding-left:05px !important; */
    }
    table tbody td {
        font-size:10px;
        padding:2px !important;
        /* padding-left:05px !important; */
    }
</style>
<table border="1" width="100%" style="border-collapse: collapse;">
    <thead repeat_header="1">
        <tr>
            <th style="text-align:center;">No.</th>
            <th style="text-align:left;padding-left:05px !important;">Holding Position</th>
            <th style="text-align:left;padding-left:05px !important;">Member Name</th>
            <th style="text-align:left;padding-left:05px !important;">Subject</th>
            <th style="text-align:left;padding-left:05px !important;">Designation</th>
            <th style="text-align:left;padding-left:05px !important;">College</th>
            <th style="text-align:left;padding-left:05px !important;">Address</th>
            <th style="text-align:center;">Mobile No.</th>
            <th style="text-align:left;padding-left:05px !important;">Email Id</th>
        </tr>
    </thead>
    <tbody>
    <?
        $Query="select * from BosFacMember where BosFacChId='$BosFacChId' and BosFacMemStat='1' and EntryStat='E' order by BosFacPosId";
        $Result=fexecute($Query);
        $Count=0;
        while($Row1=farray_fetch($Result))
        {
            extract($Row1);
            $BosFacPosName=get_val("select CdDesc from codes where CdType='MEMB_TYP' and CdId='$BosFacPosId' limit 1","CdDesc");
            $SqlTeacherProfile="select TeacherId, FullName, MiddleName, LastName, CgId, Address, Mobile, EmailId from TeacherProfile where TId='$TId' limit 1";
            $ResTeacherProfile=fexecute($SqlTeacherProfile);
            $Row2=farray_fetch($ResTeacherProfile);
            extract($Row2);

            $SubjectName=get_val("select EsName from CtAcadSub where Id=(select CurrAcadTeachSub from TeacherAcad where TeacherId='$TeacherId' limit 1) limit 1","EsName");
            $CollegeName=get_val("select CgName from Colleges where CgId='$CgId' limit 1","CgName");

            $DesigId="";
            $DesignationName="";
            foreach($ArrCoLvl as $CoLvl)
            {
                if($DesigId=="")
                {
                    $DesigId=get_val("select DesigId from TeacherAcadDesig where TeacherId='$TeacherId' and CgId='$CgId' and LevelId='$CoLvl' order by Id desc limit 1","DesigId");
                    $DesignationName=get_val("select DesName from CtDesigMaster where DesId='$DesigId' limit 1","DesName");
                }
            }
                
        ?>
            <tr>
                <td style="text-align:center;"><? echo ++$Count; ?></td>
                <td style="padding-left:05px !important;"><? echo $BosFacPosName; ?></td>
                <td style="padding-left:05px !important;"><? echo $FullName." ".$MiddleName." ".$LastName; ?></td>
                <td style="padding-left:05px !important;"><? echo $SubjectName; ?></td>
                <td style="padding-left:05px !important;"><? echo $DesignationName; ?></td>
                <td style="padding-left:05px !important;"><? echo $CollegeName; ?></td>
                <td style="padding-left:05px !important;"><? echo $Address; ?></td>
                <td style="text-align:center;"><? echo $Mobile; ?></td>
                <td style="padding-left:05px !important;"><? echo $EmailId; ?></td>
            </tr>
        <?
        }
        if($Count==0)
        {
        ?>
            <tr>
                <td colspan="9" style="text-align:center; color:red;">No Records Found...!</td>
            </tr>
        <?
        }
    ?>
    </tbody>
</table>
<?
$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML(utf8_encode($html));
$mpdf->Output();
?>