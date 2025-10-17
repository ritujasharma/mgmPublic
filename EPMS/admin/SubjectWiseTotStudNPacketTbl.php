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
        document.getElementById(BffStuCountId).innerHTML = Actcnt;
    }
}
</script>
<?
$BundleSize="select * from codes where CdType='BundleSize' order by CdSeq DESC";
$ResBunsize=fexecute($BundleSize);
unset($ArrCdId); unset($ArrCdDesc);
while($GetSize=farray_fetch($ResBunsize))
{
    extract($GetSize);
    $ArrCdId[]=$CdId;
    $ArrCdDesc[]=$CdDesc;
}
?>
<div class="col-md-12">
    <table class="table table-hover" border="1" style="width:100%!important;">
    <thead>
        <tr>
            <th style="text-align:center;vertical-align: middle;">SrNo</th>
            <th style="text-align:left;vertical-align: middle;">Course  Name</th>
            <th style="text-align:left;vertical-align: middle;">Subject Name</th>
            <th style="text-align:center;">Exam Date</th>
            <th style="text-align:center;">Time</th>
            <th style="text-align:center;">Code</th>
            <th style="text-align:center;">Ver-I</th>
            <th style="text-align:center;">Ver-II</th>
            <th style="text-align:center;">Ver-III</th>
            <th style="text-align:center;">Ver-IV</th>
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
            <th style="text-align:center;">CAP-30</th>
            <th style="text-align:center;">CAP-15</th>
            <th style="text-align:center;">Total Print MCQ (A)</th>
            <th style="text-align:center;">Total Print SAQ LAQ (B+C)</th>
        </tr>
    </thead>
    <tbody>
        <?
            $CourseSql = "SELECT * from Courses where CfFcId='$sel_faculty' and CfLevelId='$sel_level' and EntryStat='1'";
            $ResCourseSql = fexecute($CourseSql);
            while($GetCourseSql = farray_fetch($ResCourseSql))
            {
                extract($GetCourseSql);
                $ArrCoId[] = $CfCoId;
            }
            $ImplodeCoId = implode(",", $ArrCoId);
            $CourseIdCondi = " and CoId IN($ImplodeCoId)";

            $TimeTblSql ="SELECT * from CtTimeTable  where SnNo='$m_sel_session' and ExmId='$ExmId' and FcId='$sel_faculty' and  Verified ='FS' and delete_stat!='delete' $CourseIdCondi order by CoId ";
            $ResTimeTbl = fexecute($TimeTblSql);
            $Count=0; 
            while($rows=farray_fetch($ResTimeTbl))
            {   
                $auto_id=$rows['id'];
                $date_sr_no=$rows['Date_sr_no'];
                $Ver1=$rows['Ver1'];
                $Ver2=$rows['Ver2'];
                $Ver3=$rows['Ver3'];
                $Ver4=$rows['Ver4'];
                $CAP_30=$rows['CAP_30'];
                $CAP_15=$rows['CAP_15'];
                $Remark=$rows['Remark'];
                $EmId=$rows['EmId'];

                $date_value=get_val("select date_of_exam from ". TABLE_DATE_MASTER ." where sr_no='$date_sr_no' and SnNo='$m_sel_session' and ExmId='$ExmId'","date_of_exam"); 
                if($date_value=='')
                {
                    $day='';
                }
                else
                {
                    $day=date('l', strtotime($date_value));
                }

                $newDate = date("d-m-Y", strtotime($date_value));
                $Time_sr_no=$rows['Time_sr_no'];
                
                $Stime=get_val("select Stime from ". TABLE_TIME_MASTER ." where SrNo='$Time_sr_no' and SnNo='$m_sel_session' and ExmId='$ExmId'","Stime"); 
                $Etime=get_val("select Etime from ". TABLE_TIME_MASTER ." where SrNo='$Time_sr_no' and SnNo='$m_sel_session' and ExmId='$ExmId'","Etime"); 

                $EsId=$rows['EsId'];        
                $sub_name=get_val("select EsName from ". TABLE_EXAMSUB ." where EsId='$EsId'","EsName");

                $paper_id=$rows['Paper'];
                $paper_name=get_val("select EsName from ". TABLE_EXAMSUB ." where EsId='$paper_id'","EsName");
                $paper_code=get_val("select EsThPr from ". TABLE_EXAMSUB ." where EsId='$paper_id'","EsThPr");

                if ($paper_name=='Not Applicable' or $paper_name=='NA' or $paper_name=='') 
                {
                    $paper_name="";
                }
                else
                {
                    $paper_name='-'.$paper_name;
                }

                if ($paper_code=='Not Applicable' or $paper_code=='NA' or $paper_code=='') 
                {
                    $paper_code="";
                }
                else
                {   
                    $paper_code='-'.$paper_code;
                }

                if ($m_sel_course!='') 
                {
                    $course=get_val("select CoName from Courses where CfCoId='$m_sel_course' limit 1","CoName");
                }
                else
                {
                    $CoId=$rows['CoId'];
                    $course=get_val("select CoName from Courses where CfCoId='$CoId' limit 1","CoName");
                }

                $sub_code=get_val("select EsCode from ". TABLE_EXAMSUB ." where EsId='$EsId'","EsCode");
                $EmId1=$rows['EmId'];
                if ($EmId=='') 
                {
                    $EmName=GetEmName($EmId1);
                }

                $EsPprId = $EsId."_".$paper_id;
                
                $StudentCount=get_val("select count(*) as No_of_students from ExamForms where SnNo='$sel_session'  and ExmId='$ExmId' and EfAprEsId like '%$EsId%'","No_of_students");

                $QpAnsBundSql = "select QpAnsBundType,QpAnsBundCount from ExmQpAnsChild where  SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$EsId' and QpAnsStat='1' and EntryStat='E'";
                $ResQpAnsBundSql = fexecute($QpAnsBundSql);
                unset($ArrQpAnsCount30);
                unset($ArrQpAnsCount15);
                while($GetQpAnsBund = farray_fetch($ResQpAnsBundSql))
                {
                    extract($GetQpAnsBund);
                    $ExpQpAnsCount = explode("|", $QpAnsBundCount);

                    $ArrQpAnsCount30[] = $ExpQpAnsCount[1];
                    $ArrQpAnsCount15[] = $ExpQpAnsCount[2];
                }
                $Pkt30 = array_sum($ArrQpAnsCount30);
                $Pkt15 = array_sum($ArrQpAnsCount15);

                $TotMCQ = 30*$Pkt30 + 15*$Pkt15;
                $TotSLAQ = $TotMCQ + 30*$CAP_30;
        ?>
                <tr>
                    <td><?echo ++$Count; ?></td>      
                    <td><?echo $course?></td> 
                    <td><?echo $sub_name.$paper_name; ?></td>                             
                    <td><?echo $newDate. " (". $day .")"; ?></td>                    
                    <td><?echo $Stime.' to '.$Etime; ?></td>
                    <td><?echo $sub_code.$paper_code; ?></td>
                    <td><?echo $Ver1?></td>
                    <td><?echo $Ver2?></td>
                    <td><?echo $Ver3?></td>
                    <td><?echo $Ver4?></td>
                    <td><?echo $StudentCount?></td>
                    <td style="text-align: center" id="BffStudentCount_<?echo $EsPprId;?>">
                        <? echo $StudentCount;?>
                    </td>
                    <script type="text/javascript">
                        CalBuffVal('<?echo $StudentCount;?>','BffStudentCount_<?echo $EsPprId;?>','10');
                    </script>
                    <td><?echo $Pkt30?></td>
                    <td><?echo $Pkt15?></td>
                    <td><?echo $CAP_30?></td>
                    <td><?echo $CAP_15?></td>
                    <td><?echo $TotMCQ?></td>
                    <td><?echo $TotSLAQ?></td>
                </tr>
        <?  } ?>
        <?            
        if ($Count==0)
        {
        ?>
            <tr>
                <td style="text-align:center;color:red" colspan="19">No Records Found...!</td>
            </tr>
            <script>
                $("#Entpdf").prop("disabled", true);
            </script>
        <?
            }
        ?>
    </tbody>
    </table>
</div>
