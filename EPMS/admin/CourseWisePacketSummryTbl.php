<style type="text/css">
table tr tr {
background-color:#d8d6d4;
}
table tr th {
font-size:12px;
padding:3px !important;
padding-left:05px !important;
}
table tbody td {
font-size:12px;
padding:2px !important;
padding-left:05px !important;
vertical-align: middle!important;
}
.th-subhead{
    background: #21315e !important;
    color: #fff;
    height: 10px;
}
.th-subhead:hover{
   background: #21315e !important;
}
input[type=text],input[type=text]:focus
{
	border:0px;text-align: center;
}
</style>
<script type="text/javascript">
function CalBuffVal(StudentCount,BffStuCountId,Bffval)
{
    if (StudentCount!= 0)
    {
        //var Extcnt = Math.round((Bffval/100)*StudentCount);
        var Extcnt =  parseInt((Bffval/100)*StudentCount);
        var Actcnt =  parseInt(StudentCount) +  parseInt(Extcnt);
        document.getElementById(BffStuCountId).innerHTML  = Actcnt;
    }
}
</script>
<?
$BundleSize="select * from codes where CdType='BundleSize' order by CdSeq DESC";//array([0]=>30,[1]=>15 )
$ResBunsize=fexecute($BundleSize);
unset($ArrCdId); unset($ArrCdDesc);
while($GetSize=farray_fetch($ResBunsize))
{
    extract($GetSize);
    $ArrCdId[]=$CdId;
    //krsort($ArrCdId);
    $ArrCdDesc[]=$CdDesc;
}
?>
<div class="col-md-12">
    <table class="table table-hover" border="1" style="width:100%!important;">
    <thead>
        <tr>
            <th style="text-align:center;vertical-align: middle;">SrNo</th>
            <th style="text-align:left;vertical-align: middle;">Course  Name</th>
            <th style="text-align:center;">Student</th>
            <th style="text-align:center;">10%</th>
            <?
            foreach($ArrCdId as $Key=>$SingleVal)
                {
                    $Size=$ArrCdDesc[$Key];
            ?>
                    <th style="text-align: center">Pkt-<?echo $Size;?></th>
            <?
                }
            ?>
        </tr>
    </thead>
    <tbody>
        <?
        if ($sel_branch!="") 
        {
            $BranchCondi = " and CfBrId='$sel_branch'";
        }
        if ($EmId!="") 
        {
            $EmIdCondi = " and EmId='$EmId'";
        }
            $CourseSql = "SELECT * from Courses where CfFcId='$sel_faculty' and CfLevelId='$sel_level' and CfCoId='$sel_course' and EntryStat='1'";
            $ResCourseSql = fexecute($CourseSql);
            while($GetCourseSql = farray_fetch($ResCourseSql))
            {
                extract($GetCourseSql);

                $ExamSql ="SELECT * FROM `Exams` WHERE `CfCoId` = '$CfCoId' and EntryStat='1'  $BranchCondi $EmIdCondi";
                $ResExamSql = fexecute($ExamSql);
                unset($GetEmIdWiseStudCount);
                $TotPkt30 = "0";
                $TotPkt15 = "0";
                $EmId ="";
                while($GetExamSql = farray_fetch($ResExamSql))
                {
                    $EmId = $GetExamSql['EmId'];

                    ///$StudCountSql = "SELECT count(*) as StudCount FROM `ExamForms` where `SnNo`='$sel_session'  and `ExmId`='$ExmId' and `EfEmId`='$EmId' and EntryFlag='E'";

                    /*To Get CenterWise Students Count Based On Registration*/
                    $StudCountSql = "SELECT sum(No_of_students) as  StudCount FROM `CtAssign_student_th` WHERE SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EntryStat ='1'";
                   
                    $GetEmIdWiseStudCount[] = get_val($StudCountSql,"StudCount");

                    $QpAnsBundSql="select distinct(QpAnsBundCount) as QpAnsBundCount from ExmQpAnsChild where  SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and QpAnsType='$QpAnsMType' and QpAnsStat='1' and EntryStat='E'";

                    $ResQpAnsBundSql = fexecute($QpAnsBundSql);
                    unset($ArrQpAnsCount);
                    while($GetQpAnsBund = farray_fetch($ResQpAnsBundSql))
                    {
                        extract($GetQpAnsBund);
                        $ArrQpAnsCount[]= $QpAnsBundCount;
                    }
                   
                    unset($ArrQpAnsCount30);
                    unset($ArrQpAnsCount15);
                    foreach ($ArrQpAnsCount as $key => $QpAnsCount) 
                    {
                        $ExpQpAnsCount = explode("|", $QpAnsCount); //Count Value Of BunddleSize

                        $ArrQpAnsCount30[] = $ExpQpAnsCount[1];
                        $ArrQpAnsCount15[] = $ExpQpAnsCount[2];
                    }
                    $Pkt30 = array_sum($ArrQpAnsCount30);
                    $Pkt15 = array_sum($ArrQpAnsCount15);

                    $TotPkt30 = $TotPkt30 + $Pkt30;
                    $TotPkt15 = $TotPkt15 + $Pkt15;
                }
                $TotStudentCount = array_sum($GetEmIdWiseStudCount);
                if($TotStudentCount=="")
                {
                    $TotStudentCount = "0";
                }
        ?>
                <tr>
                    <td style="text-align: center"><?echo ++$Count; ?></td>      
                    <td style="text-align: left"><?echo $CoName;?></td>
                    <td style="text-align: center"><?echo $TotStudentCount?></td>
                    <td style="text-align: center" id="BffStudentCount_<?echo $CfCoId;?>"><? echo $TotStudentCount; ?></td>
                    <script type="text/javascript">
                        CalBuffVal('<?echo $TotStudentCount;?>','BffStudentCount_<?echo $CfCoId;?>','10');
                    </script>
                    <td style="text-align: center"><?echo $TotPkt30?></td>
                    <td style="text-align: center"><?echo $TotPkt15?></td>
                </tr>
        <?  } ?>
        <?            
        if ($Count==0)
        {
        ?>
            <tr>
                <td style="text-align:center;color:red" colspan="6">No Records Found...!</td>
            </tr>
            <script type="text/javascript">$("#Entpdf").prop("disabled", true);</script>
        <?
            }
        ?>
    </tbody>
    </table>
</div>
