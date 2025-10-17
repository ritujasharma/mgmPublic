<?
if($_SESSION['CgId']!="")
{
    $CgId=$_SESSION['CgId'];
}
else
{
	$CgId=$sel_college;
}

$SqlRevalTypes="select CdDesc, CdId from codes where CdType='REVAL' order by CdSeq";
$ResRevalTypes=fexecute($SqlRevalTypes);
while($GetRevalTypes=farray_fetch($ResRevalTypes))
{
    extract($GetRevalTypes);
    $ArrOfCdDesc[]=$CdDesc;
    $ArrOfCdId[]=$CdId;
}
?>
<table id="myTable" class="table table-hover abc">
    <thead>
        <tr>
            <th nowrap style="text-align:center" rowspan='2'>Sr. No.</th>
            <th nowrap style="text-align:center" rowspan='2'>Subject Code</th>
            <th nowrap style="text-align:left" rowspan='2'>Subject Name</th>
            <th nowrap style="text-align:left" rowspan='2'>Head Name</th>
            <th nowrap style="text-align:center" rowspan='2'>PR No.</th>
            <th nowrap style="text-align:center" rowspan='2'>Seat No.</th>
            <th nowrap style="text-align:left" rowspan='2'>Student Name</th>
            <th nowrap style="text-align:center" colspan='4'>After Revaluation</th>
            <th nowrap style="text-align:center" colspan='4'>Before Revaluation</th>
        </tr>
        <tr>
            <th nowrap style="text-align:center">Marks Obt.</th>
            <th nowrap style="text-align:center">Entry By</th>
            <th nowrap style="text-align:center">Entry Date</th>
            <th nowrap style="text-align:center">IP Address</th>
            <th nowrap style="text-align:center">Marks Obt.</th>
            <th nowrap style="text-align:center">Entry By</th>
            <th nowrap style="text-align:center">Entry Date</th>
            <th nowrap style="text-align:center">IP Address</th>
        </tr>
    </thead>
    <tbody>
    <?
        $SqlRevalStud="select a.RgNo, b.EsId, b.ChildEsId from CtStuRevalRequest as a inner join CtStuRevalReqChild as b on a.RevalId=b.RevalId where a.ExmId='$ExmId' and a.EmId='$EmId' and a.CgId='$CgId' and b.EntryStat='1' and b.EntryFlag='E' and a.EntryStat='1' and a.EntryFlag='E' and b.ReqFor='3' order by b.ChildEsId";
        $ResRevalStud=fexecute($SqlRevalStud);
        while($GetRevalStud=farray_fetch($ResRevalStud))
        {
            extract($GetRevalStud);
            if(!in_array($RgNo,$ArrOfRgNo))
            {
                $Queryicrregnforms="select concat(Name,' ',Father,' ',CfLastName) as FullName, CfIsProv from icrregnforms where RgNo='$RgNo' and CfCoId='$sel_course' limit 1";
                $ResQueryicrregnforms=fexecute($Queryicrregnforms);
                $DataQueryicrregnforms=farray_fetch($ResQueryicrregnforms);
                $StudName=$DataQueryicrregnforms['FullName'];
                $CfIsProv=$DataQueryicrregnforms['CfIsProv'];
                $PROV_PRN_IDENTIFIER='';
                
                if(SHOW_PROV_PRN_IDENTIFIER=='True' and $CfIsProv=='Y')
                {
                    $PROV_PRN_IDENTIFIER=PROV_PRN_IDENTIFIER;
                }

                $ArrOfRgNo[]=$RgNo;
                $ArrOfRgName[]=$StudName;
            }
            elseif(in_array($RgNo,$ArrOfRgNo))
            {
                $StudName=$ArrOfRgName[array_search($RgNo,$ArrOfRgNo)];
            }

            if(!in_array($EsId,$ArrOfEsId))
            {
                $SqlExamSub="select EsName, EsCode from ExamSub where EsId='$EsId' and EntryStat='1' limit 1";
                $ResExamSub=fexecute($SqlExamSub);
                $GetExamSub=farray_fetch($ResExamSub);
                extract($GetExamSub);
                $ArrOfEsId[]=$EsId;
                $ArrOfEsName[]=$EsName;
                $ArrOfEsCode[]=$EsCode;
            }
            elseif(in_array($EsId,$ArrOfEsId))
            {
                $EsName=$ArrOfEsName[array_search($EsId,$ArrOfEsId)];
                $EsCode=$ArrOfEsCode[array_search($EsId,$ArrOfEsId)];
            }

            if(!in_array($RgNo,$ArrOfEfRgId))
            {
                $EfRollNo=get_val("select EfRollNo from ExamForms where EfRgId='$RgNo' and ExmId='$ExmId' and EfEmId='$EmId' limit 1","EfRollNo");
                $ArrOfEfRollNo[]=$EfRollNo;
                $ArrOfEfRgId[]=$RgNo;
            }
            elseif(in_array($RgNo,$ArrOfEfRgId))
            {
                $EfRollNo=$ArrOfEfRollNo[array_search($RgNo,$ArrOfEfRgId)];
            }

            if(!in_array($ChildEsId,$ArrOfChildEsId))
            {
                $ChildEsName=GetHeaderName($ChildEsId,$Var,'1');
                $ArrOfChildEsId[]=$ChildEsId;
                $ArrOfChildEsName[]=$ChildEsName;
            }
            elseif(in_array($ChildEsId,$ArrOfChildEsId))
            {
                $ChildEsName=$ArrOfChildEsName[array_search($ChildEsId,$ArrOfChildEsId)];
            }

            $SqlMarksBeforeReval="select ObtMarks, PassMarks, MaxMarks, EntryUser, EntryTime, IpAddress, MacAddress from CtStuMarksMaster where RgNo='$RgNo' and ExmId='$ExmId' and EmId='$EmId' and EsId='$EsId' and ChildEsId='$ChildEsId' and IsReval='1' order by MarksId desc limit 1";
            $ResMarksBeforeReval=fexecute($SqlMarksBeforeReval);
            $GetMarksBeforeReval=farray_fetch($ResMarksBeforeReval);
            extract($GetMarksBeforeReval);

            $SqlMarksAfterReval="select ObtMarks as RevObtMarks, EntryUser as RevEntryUser, EntryTime as RevEntryTime, IpAddress as RevIpAddress, MacAddress as RevMacAddress from CtStuMarksMasterPreReval where RgNo='$RgNo' and ExmId='$ExmId' and EmId='$EmId' and EsId='$EsId' and ChildEsId='$ChildEsId' order by MarksId desc limit 1";
            $ResMarksAfterReval=fexecute($SqlMarksAfterReval);
            $GetMarksAfterReval=farray_fetch($ResMarksAfterReval);
            extract($GetMarksAfterReval);

            if(!in_array($EntryUser,$ArrOfUserId))
            {
                $UserName1=get_val("select uname from CtLogin where login_id='$EntryUser' limit 1","uname");
                $ArrOfUserName[]=$UserName1;
                $ArrOfUserId[]=$EntryUser;
            }
            elseif(in_array($EntryUser,$ArrOfUserId))
            {
                $UserName1=$ArrOfUserName[array_search($EntryUser,$ArrOfUserId)];
            }

            if(!in_array($RevEntryUser,$ArrOfUserId))
            {
                $UserName2=get_val("select uname from CtLogin where login_id='$RevEntryUser' limit 1","uname");
                $ArrOfUserName[]=$UserName2;
                $ArrOfUserId[]=$RevEntryUser;
            }
            elseif(in_array($RevEntryUser,$ArrOfUserId))
            {
                $UserName2=$ArrOfUserName[array_search($RevEntryUser,$ArrOfUserId)];
            }
            ?>
            <tr>
                <td nowrap style="text-align:center"><? echo ++$Counter; ?></td>
                <td nowrap style="text-align:center"><? echo $EsCode; ?></td>
                <td nowrap style="text-align:left"><? echo $EsName; ?></td>
                <td nowrap style="text-align:left"><? echo implode(" ",$ChildEsName); ?></td>
                <td nowrap style="text-align:center"><? echo $PROV_PRN_IDENTIFIER.$RgNo; ?></td>
                <td nowrap style="text-align:center"><? echo $EfRollNo; ?></td>
                <td nowrap style="text-align:left"><? echo $StudName; ?></td>
                <td nowrap style="text-align:center"><? echo $ObtMarks; ?></td>
                <td nowrap style="text-align:center"><? echo $UserName1; ?></td>
                <td nowrap style="text-align:center"><? echo $EntryTime; ?></td>
                <td nowrap style="text-align:center"><? echo $IpAddress; ?></td>
                <td nowrap style="text-align:center"><? echo $RevObtMarks; ?></td>
                <td nowrap style="text-align:center"><? echo $UserName2; ?></td>
                <td nowrap style="text-align:center"><? echo $RevEntryTime; ?></td>
                <td nowrap style="text-align:center"><? echo $RevIpAddress; ?></td>
            </tr>
            <?
        }
    ?>
    </tbody>
</table>
