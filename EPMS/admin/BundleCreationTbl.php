<style type="text/css">
    table thead tr {
        background-color:#d8d6d4;
    }
    table  th {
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
<?
$SqlGetAllFaculty="select CfFacId from Faculty where CfFacId='$sel_faculty' and EntryStat='1'";
$ResGetAllFaculty=fexecute($SqlGetAllFaculty);
while($GetAllFaculty=farray_fetch($ResGetAllFaculty))
{
    extract($GetAllFaculty);
    $SqlCourse="select CfCoId, CoName from Courses where CfFcId='$CfFacId' and EntryStat='1'";
    $ResCourse=fexecute($SqlCourse);
    while($GetCourse=farray_fetch($ResCourse))
    {
        extract($GetCourse);
        $SqlBranch="select CfBrId, branch_name from branch where CfCoId='$CfCoId' and EntryStat='1'";
        $ResBranch=fexecute($SqlBranch);
        while($GetBranch=farray_fetch($ResBranch))
        {
            extract($GetBranch);
            $SqlExams="select EmId, EmName from Exams where CfBrId='$CfBrId' and EntryStat='1'";
            $ResExams=fexecute($SqlExams);
            while($GetExmas=farray_fetch($ResExams))
            {
                extract($GetExmas);
                $SqlAnsSub="select EsId, EsPSubId from ExamSub where EsEmId='$EmId' and CfIsAns='1' and EntryStat='1'";
                $ResAnsSub=fexecute($SqlAnsSub);
                while($GetAnsSub=farray_fetch($ResAnsSub))
                {
                    extract($GetAnsSub);
                    $ArrOfSubName[]=get_val("select EsName from ExamSub where EsId='$EsPSubId' and EntryStat='1' limit 1","EsName");
                    $ArrOfAnsCoName[]=$CoName;
                    $ArrOfAnsBrName[]=$branch_name;
                    $ArrOfAnsEmId[]=$EmId;
                    $ArrOfAnsEmName[]=$EmName;
                    $ArrOfAnsEsId[]=$EsId;
                    $ArrOfAnsChldEsId[]=GetChildEsId($EsId);
                }
            }
        }
    }
}
?>
<table id="myTable" width="100%" class="table mytable table-hover table-bordered">
<tr style="font-weight:bold;">
    <th style="text-align:center;">Sr. No.</th>
    <th style="text-align:left;">Course Name</th>
    <th style="text-align:left;">Branch Name</th>
    <th style="text-align:left;">Exam Name</th>
    <th style="text-align:left;">Subject Name</th>
    <th style="text-align:left;">Paper Name</th>
    <th style="text-align:left;">Section Name</th>
    <th style="text-align:center;">Total Count</th>
    <th style="text-align:center;">No. of Bundles</th>
    <th style="text-align:center;">Bundle No.</th>
    <th style="text-align:center;">Bundle Size</th>
</tr>
<?
$i=1;
foreach($ArrOfAnsEmId as $EmIdIndex => $SingleEmId)
{
    $BundleCount=0;
    $StandardBundleSize=40;
    unset($ArrBundleSize);
    $ThresholdSize=$StandardBundleSize/2;

    $SingleEsId=$ArrOfAnsEsId[$EmIdIndex];
    $SingleChildEsId=$ArrOfAnsChldEsId[$EmIdIndex];
    $SingleEmName=$ArrOfAnsEmName[$EmIdIndex];
    $SingleCoName=$ArrOfAnsCoName[$EmIdIndex];
    $SingleBrName=$ArrOfAnsBrName[$EmIdIndex];
    $SingleEsName=$ArrOfSubName[$EmIdIndex];
    $ArrOfChildEsId=GetHeaderName($SingleChildEsId,'','1');
    $PaperName=$ArrOfChildEsId[2];
    $SectionName=$ArrOfChildEsId[3];
    if($PaperName==''){ $PaperName="-"; }
    if($SectionName==''){ $SectionName="-"; }

    //Query To Get Count of Total Answersheets
    $TotCountAns[]=$CountAns=get_val("select count(AnsId) as TotAnsCount from AnsExmPrintMaster where ExmId='$ExmId' and EmId='$SingleEmId' and ChildEsId='$SingleChildEsId' and AnsStat='1' and EntryStat='1'","TotAnsCount");

    unset($ArrOfBundleNo);
    unset($ArrOfBundleSize);

    $SqlBundleMaster="select BundleNo, BundleSize from BundleMaster where ExmId='$ExmId' and EmId='$SingleEmId' and ChildEsId='$SingleChildEsId' and BundleStat='1' and EntryStat='1'";
    $ResBundleMaster=fexecute($SqlBundleMaster);
    while($GetBundleMaster=farray_fetch($ResBundleMaster))
    {
        extract($GetBundleMaster);
        $ArrOfBundleNo[]=$BundleNo;
        $ArrOfBundleSize[]=$BundleSize;
    }
    $BundleCount=sizeof($ArrOfBundleNo);
    ?>
    <tr>
    <td style="text-align:center;"><? echo ++$SrNo; ?></td>
    <td style="text-align:left;"><? echo $SingleCoName; ?></td>
    <td style="text-align:left;"><? echo $SingleBrName; ?></td>
    <td style="text-align:left;"><? echo $SingleEmName; ?></td>
    <td style="text-align:left;"><? echo $SingleEsName; ?></td>
    <td style="text-align:left;"><? echo $PaperName; ?></td>
    <td style="text-align:left;"><? echo $SectionName; ?></td>
    <td style="text-align:center;"><? echo $CountAns; ?></td>
    <td style="text-align:center;"><? echo $BundleCount; ?></td>
    <td style="text-align:center;"><? foreach($ArrOfBundleNo as $SingleBundleNo){ echo $SingleBundleNo."<br>"; } ?></td>
    <td style="text-align:center;"><? foreach($ArrOfBundleSize as $SingleBundleSize){ echo $SingleBundleSize."<br>"; } ?></td>
    </tr>
    <?
}
?>
</table>