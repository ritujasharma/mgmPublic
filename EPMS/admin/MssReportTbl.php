<style type="text/css">
table tr tr {
background-color:#d8d6d4;
}
table tr th {
background: #b7b8bb!important;
font-size:12px;
padding:3px !important;
padding-left:05px !important;
}
table tbody td {
font-size:12px;
padding:2px !important;
padding-left:05px !important;
height: 40px;
}
.th-subhead{
    background: #21315e !important;
    color: #fff;
    height: 10px;
}
.th-subhead:hover{
   background: #21315e !important;
}
</style>
<?
$SubjectSql = "select EsId,EsCode,EsName from ExamSub where EsStrId='$sel_branch' and EsEmId='$EmId' and EsParent='0' and EsThPr='S' and EntryStat='1' order by EsId ASC";
$SubjectRes=fexecute($SubjectSql);
$ChildSubCount = 0;
while($SubjectRow=farray_fetch($SubjectRes))
{
    $Subject = $SubjectRow['EsId'];
    $SubjectCode = $SubjectRow['EsCode'];
    $SubjectName = $SubjectRow['EsName'];
    /*$SubjectCode = get_val("select EsCode from ExamSub where EsId='$Subject'  and EntryStat='1' limit 1","EsCode");
    $SubjectName = get_val("select EsName from ExamSub where EsId='$Subject'  and EntryStat='1' limit 1","EsName");*/

    $ChildSubjectSql = "select ChildEsId from CtExmTimeMaster where ExmId='$ExmId' and EmId='$EmId' and SnNo='$sel_session' and EsId='$Subject' order by EsId ASC";
    $ChildSubjectRes = fexecute($ChildSubjectSql);
    while($ChildSubjectRow=farray_fetch($ChildSubjectRes))
    {
        $ChildSubCount++;
        $ChildSubject = $ChildSubjectRow['ChildEsId'];
        $ArrChildSub = array_filter(explode("|", $ChildSubject));
        $ArrCnt = count($ArrChildSub);
        $ChildSubId = $ArrChildSub[$ArrCnt];
        $ChildSubjectName = get_val("select EsName from ExamSub where EsId='$ChildSubId'  and EntryStat='1' limit 1","EsName");

        /*$DateSql ="SELECT Date_sr_no FROM `CtTimeTable` WHERE `SnNo` ='$sel_session' and `ExmId` = '$ExmId' and `BrId` = '$sel_branch' and `EmId` = '$EmId' and `EsId`='$Subject'  limit 1";
        $DateSrNo = get_val($DateSql,"Date_sr_no");
        $T_DateSql = "select date_of_exam from CtDateMaster where sr_no='$DateSrNo' limit 1";
        $Date = get_val($T_DateSql,"date_of_exam");

        $TimeSql ="SELECT Time_sr_no FROM `CtTimeTable` WHERE `SnNo` ='$sel_session' and `ExmId` = '$ExmId' and `BrId` = '$sel_branch' and `EmId` = '$EmId' and `EsId`='$Subject'  limit 1";
        $TimeSrNo = get_val($TimeSql,"Time_sr_no");
        $T_TimeSql = "select concat(Stime,'-',Etime) as time_of_exam from CtTimeMaster where SrNo='$TimeSrNo' limit 1";
        $Time = get_val($T_TimeSql,"time_of_exam");*/
        ?>
        <table id="abc" class="table table-hover" width="100%" border="1">
        <thead>
            <tr>
                <th colspan="3" align="left" style="border:0px!important;">
                    <font>Subject : <?echo $SubjectCode;?> - <?echo $SubjectName;?> <?if($ChildSubjectName!=""){echo "(".$ChildSubjectName.")";}?>
                </th>
            </tr>
            <tr>
                <?
                    $SqlCtExmTimeMaster="select ExmDate,ExmFrmTime,ExmToTime from CtExmTimeMaster where ExmId='$ExmId' and EmId='$EmId' and SnNo='$sel_session' and EsId='$Subject' and ChildEsId='$ChildSubject' order by EsId ASC ";
                    $ResCtExmTimeMaster=fexecute($SqlCtExmTimeMaster);
                    while($DateTimeData=farray_fetch($ResCtExmTimeMaster))
                    {
                        extract($DateTimeData);
                        ///echo "Date :".$ExmDate."<p style='float:right;'> Time : ".$ExmFrmTime."-".$ExmToTime."</p>";
                        ?>
                        <th style="border:0px!important;text-align: left;">Date : <?echo $ExmDate;?></th>
                        <th colspan="2" style="border:0px!important;text-align: center;">Time : <?echo $ExmFrmTime."-".$ExmToTime;?></th>
                        <?
                    }
                ?>
            </tr>
            <tr>
                <th rowspan="2" style="text-align:left;vertical-align: middle;"  width="70%">Name of Venue</th> 
                <th colspan="2" style="text-align:center">No. of Total Candidates</th>
            </tr>
            <tr>
                <th style="text-align: center;padding: 0px;">Exempted</th>
                <th style="text-align: center;padding: 0px;">To Appear</th>
            </tr>
        </thead>
        <tbody>
        <?
            $CenterSql ="SELECT distinct(EfCent) as EfCent FROM `ExamForms` WHERE `SnNo` ='$sel_session' and `ExmId` ='$ExmId' and `EfStrId`='$sel_branch'and `EfEmId`='$EmId' and `EfAprEsId` LIKE "."'%|".$Subject."|%' and `EfCent`!='0'";
            $CenterRes=fexecute($CenterSql);
            $Count=0;
            while($CenterRow=farray_fetch($CenterRes))
            {
                $Count++;
                $CenterId = $CenterRow['EfCent'];
                $CenterName = get_val("SELECT CgName FROM `Colleges` where CgId='$CenterId' limit 1","CgName");

                $TotalStudentSql ="SELECT count(EfRgId) as cnt FROM `ExamForms` WHERE `SnNo` ='$sel_session' and `ExmId` ='$ExmId' and `EfStrId`='$sel_branch'and `EfEmId`='$EmId' and `EfCent`='$CenterId'";
                $TotalStudentCount = get_val($TotalStudentSql,"cnt");

                $StudentSql ="SELECT count(EfRgId) as cnt FROM `ExamForms` WHERE `SnNo` ='$sel_session' and `ExmId` ='$ExmId' and `EfStrId`='$sel_branch'and `EfEmId`='$EmId' and `EfAprEsId` LIKE '%|".$Subject."|%' and `EfCent`='$CenterId'";
                $StudentCount = get_val($StudentSql,"cnt");

                $ExStudentCount = $TotalStudentCount-$StudentCount;
        ?>
                <tr>
                    <td align="left" width="70%"><?echo $CenterId."-".$CenterName;?></td>
                    <td align="center"><?echo $ExStudentCount;?></td>
                    <td align="center"><?echo $StudentCount;?></td>
                </tr>
        <?
            }
            if($Count==0)
            {
        ?>
                <tr>
                    <td style="text-align:center;color:red; vertical-align:middle;" colspan="3">No Records Found...!</td>
                    <script>$("#Entpdf").prop("disabled", false);</script>
                </tr>
        <?
            }
        ?>
        </tbody>      
        </table>
    <?
    } 
}
if($ChildSubCount==0)
{
?>
    <p style="text-align:center;color:red; vertical-align:middle;" colspan="3">No Records Found...!</p>
    <script>$("#Entpdf").prop("disabled", false);</script>
<?
}  
?>