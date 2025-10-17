<?
    $ArrEsId=explode("|",$Extra1);
    $ArrEsId=array_filter($ArrEsId);
    $ElgCondArray=GetElgCondList($ExmId,$EmId,'3');
    $ElgIdS=GetInsStudCndElgParent('3', $SnNo, $ExmId, $EmId, '0');
    
    $SqlAllSub="select AdmEsId, AtndEsId, ExmEsId from CtAdmsnForm where AfId='$AfId' limit 1";
    $ResAllSub=fexecute($SqlAllSub);
    $DataAllSub=farray_fetch($ResAllSub);
    extract($DataAllSub);
    $ArrAtndEsId=array_filter(explode("|",$AtndEsId));
    $ArrExmEsId=array_filter(explode("|",$ExmEsId));

    foreach($ElgCondArray as $value)
    {
        $SingleCond=$value['CondId'];
        if($SingleCond=='2')
        {
            unset($EligibileSubjectsArray);
            $GetElgStat1=get_val("select Extra1 from CtStuCondElgEntry where ElgId='$ElgIdS' and CondId='$SingleCond' and ElgStat='1' and Afid='$AfId' order by Id desc limit 1","Extra1");
            $EligibileSubjectsArray=explode('|',$GetElgStat1);

            foreach($ArrAtndEsId as $SingleAttendSub)
            {
                if(!in_array($SingleAttendSub,$EligibileSubjectsArray))
                {
                    $ArrayOfAtndFaliSub[]=$SingleAttendSub;
                }
            }
        }
        elseif($SingleCond=='4')
        {
            unset($EligibileSubjectsArray);
            $GetElgStat2=get_val("select Extra1 from CtStuCondElgEntry where ElgId='$ElgIdS' and CondId='$SingleCond' and ElgStat='1' and Afid='$AfId' order by Id desc limit 1","Extra1");
            $EligibileSubjectsArray=explode('|',$GetElgStat2);

            foreach($ArrExmEsId as $SingleIaSub)
            {
                if(!in_array($SingleIaSub,$EligibileSubjectsArray))
                {
                    $ArrayOfIaFaliSub[]=$SingleIaSub;
                }
            }
        }
    }

    //Query to get attendance level of subject
    $RecentExmSrNo=get_val("select max(ExmSrNo) as RecentExmSrNo from CtAttendMaster where ExmSrNo<='$ExmSrNo' and EmId='$EmId' order by AtndId desc limit 1","RecentExmSrNo");
    $CriteriaLevel=get_val("select CritLevel from CtAttendMaster where ExmSrNo='$RecentExmSrNo' and EmId='$EmId' order by AtndId desc limit 1","CritLevel");
    if($CriteriaLevel=='3')
    {
        $ArrNameOfCrit=['Theory Attendnace (%)','Practical Attendance (%)'];
        $ArrCodeOfCrit=['TH','PR'];
    }
    elseif($CriteriaLevel=='2')
    {
        $ArrNameOfCrit=['Subject Attendnace'];
        $ArrCodeOfCrit=['SUB'];
    }
?>
<table id="myTable" class="table table-hover">
    <thead>
        <tr>
            <th style="text-align:center">Sr No.</th>
            <th>Subject Name</th>
            <?
            foreach($ArrNameOfCrit as $SingleCritName)
            {
            ?>
            <th style="text-align:center"><? echo $SingleCritName; ?></th>
            <?
            }
            ?>
            <th style="text-align:center">Maximum Marks</th>
        </tr>
    </thead>
    <tbody>
        <?
            $sql="select EsId, EsName, EsMaxMarks from ". TABLE_EXAMSUB . " where EsId IN ( '" . implode($ArrEsId, "', '") . "' )";
            $res=fexecute($sql);
            $count=0;
            while($data=farray_fetch($res))
            {
                extract($data);
                unset($Threshold);
                unset($StudAttend);
                unset($StudAtndFlag);
                if($CriteriaLevel=='3')
                {
                    $Threshold[]=get_val("select AssesVal from CtAttendMaster where EsId='$EsId' and ExmSrNo='$RecentExmSrNo' and CritLevel='$CriteriaLevel' and AssesCrit='TH' limit 1","AssesVal");
                    $Threshold[]=get_val("select AssesVal from CtAttendMaster where EsId='$EsId' and ExmSrNo='$RecentExmSrNo' and CritLevel='$CriteriaLevel' and AssesCrit='PR' limit 1","AssesVal");
                    $StudAttend[]=get_val("select AtndPrcnt from CtStuAtendMaster where ExmSrNo<='$ExmSrNo' and EsId='$EsId' and EntryFlag='E' and RgNo='$RgNo' and EsThPr='TH' order by AtndId desc limit 1","AtndPrcnt");
                    $StudAttend[]=get_val("select AtndPrcnt from CtStuAtendMaster where ExmSrNo<='$ExmSrNo' and EsId='$EsId' and EntryFlag='E' and RgNo='$RgNo' and EsThPr='PR' order by AtndId desc limit 1","AtndPrcnt");
                    $StudAtndFlag[]=get_val("select AtndFlag from CtStuAtendMaster where ExmSrNo<='$ExmSrNo' and EsId='$EsId' and EntryFlag='E' and RgNo='$RgNo' and EsThPr='TH' order by AtndId desc limit 1","AtndFlag");
                    $StudAtndFlag[]=get_val("select AtndFlag from CtStuAtendMaster where ExmSrNo<='$ExmSrNo' and EsId='$EsId' and EntryFlag='E' and RgNo='$RgNo' and EsThPr='PR' order by AtndId desc limit 1","AtndFlag");
                }
                elseif($CriteriaLevel=='2')
                {
                    $Threshold[]=get_val("select AssesVal from CtAttendMaster where EsId='$EsId' and ExmSrNo='$RecentExmSrNo' and CritLevel='$CriteriaLevel' and AssesCrit='SUB' limit 1","AssesVal");
                    $StudAttend[]=get_val("select AtndPrcnt from CtStuAtendMaster where ExmSrNo<='$ExmSrNo' and EsId='$EsId' and EntryFlag='E' and RgNo='$RgNo' and EsThPr='SUB' order by AtndId desc limit 1","AtndPrcnt");
                    $StudAtndFlag[]=get_val("select AtndFlag from CtStuAtendMaster where ExmSrNo<='$ExmSrNo' and EsId='$EsId' and EntryFlag='E' and RgNo='$RgNo' and EsThPr='SUB' order by AtndId desc limit 1","AtndFlag");
                }

        ?>
                <tr>
                    <td style="text-align:center"><?echo ++$count;?></td>
                    <td><?echo $EsName;?></td>
                    <?
                    foreach($ArrCodeOfCrit as $CritIndex => $SingleCritCode)
                    {
                        if($StudAtndFlag[$CritIndex]=='0'){ $Color="color:red;"; }
                        if($StudAtndFlag[$CritIndex]=='1'){ $Color="color:green;"; }
                    ?>
                    <td style="text-align:center;<? echo $Color;?>"><? echo $StudAttend[$CritIndex]." / ".$Threshold[$CritIndex]; ?></td>
                    <?
                    }
                    ?>
                    <td style="text-align:center"><?echo $EsMaxMarks;?></td>
                    <input type="hidden" name="ArrElgEsId[]" id="ArrElgEsId[]" value="<?echo $EsId;?>" />
                </tr>
        <?
            }
            if($count==0)
            {
        ?>
                <tr>
                    <td style="text-align:center;color:red" colspan="5">No Records Found...!</td>
                </tr>
        <?
            }
        ?>
    </tbody>
</table>
<?
foreach($ArrayOfAtndFaliSub as $SingleSub1){ $SubName1[]=get_val("select EsName from ExamSub where EsId='$SingleSub1' limit 1","EsName"); }
foreach($ArrayOfIaFaliSub as $SingleSub2){ $SubName2[]=get_val("select EsName from ExamSub where EsId='$SingleSub2' limit 1","EsName"); }

if(sizeof($SubName1)>0)
{
    echo "<br><font color='red'>Shortage of Attendance For: </font>". implode(" | ",$SubName1)."";
}
if(sizeof($SubName2)>0)
{
    echo "<br><font color='red'>Shortage of Internal Assesment For: </font>". implode(" | ",$SubName2)."";
}
if(empty($ArrEsId))
{
    echo "<br><br><font color='red'>Dear Candidate, You Are Not Eligible To Fill The Exam Form. Kindly Contact To College For Futher Information...!</font>";
}
?>