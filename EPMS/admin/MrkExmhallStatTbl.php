<?

$ConditionCgId="";
if($_SESSION['CgId']!=""){
    $CgId=$_SESSION['CgId'];
	$ConditionCgId=" and CgId='$CgId'";
}
else
{
	$CgId=$sel_college;
	if($CgId!="")
	{
		$ConditionCgId=" and CgId='$CgId'";
	}
}

if($sel_course!='' and PARAM_CONFIG_MODE=="MGM")
{
    $Condition=" and EmId IN (select EmId from Exams where CfCoId='$sel_course')";
}
if($EmId!='')
{
    $Condition=" and EmId='$EmId'";
}

if($sel_workflow_type=='3')
{
    $Lable1="Exam Form Generated ";
    $Lable2="Exam Form Filled ";
    $Lable3="Fees Paid ";
}
elseif($sel_workflow_type=='5')
{
    $Lable1="HallTicket Generated";
    $Lable2="Downloaded HallTicket";
}
elseif($sel_workflow_type=='2')
{
    $Lable1="Admission Form Generated ";
    $Lable2="Admission Form Fill ";
}
elseif($sel_workflow_type=='6')
{
    $Lable1="Marksheet Generated ";
    $Lable2="Marksheet Downloaded ";
}
?>
<table id="myTable" class="table table-hover abc">
    <thead>
        <tr>
            <th style="text-align:center"><?echo $Lable1;?></th>
            <th style="text-align:center"><?echo $Lable2;?></th>
            <th style="text-align:center"><?echo $Lable3;?></th>
        </tr>
    </thead>
    <tbody>
        <?
        $HallticktGen=get_val("select Count(*) as HCount from CtStuWrkFlwElgMaster where SnNo='$m_sel_session' and ExmId='$ExmId' and WrkFlwId='5' and ElgStat='1' $ConditionCgId $Condition ","HCount");
       
          
        $HallticktDownLd=get_val("select Count(*) as Num from CtStuWrkFlwElgMaster where SnNo='$m_sel_session' and ExmId='$ExmId' and WrkFlwId='5' and ElgStat='1'and FormStat='1' $ConditionCgId $Condition ","Num");

        $ExmFormGen=get_val("select Count(EfId) as ExmCnt from CtStuWrkFlwElgMaster where SnNo='$m_sel_session' and ExmId='$ExmId' and WrkFlwId='3' and ElgStat='1'and FormStat='1' $ConditionCgId $Condition","ExmCnt");

       $ExmFormFilled=get_val("select count(EfId) as EfId from ExamForms where SnNo='$m_sel_session' and ExmId='$ExmId' and EfEmId='$EmId' and EfCgId='$CgId' limit 1","EfId");

       $FeesPaid=get_val("select count(EfId) as Fees from ExamForms where SnNo='$m_sel_session' and ExmId='$ExmId' and EfEmId='$EmId' and EfCgId='$CgId' and EfPayStat='S' limit 1","Fees");

       $AdmsFrmFill=get_val("select count(AfId) as num2 from CtAdmsnForm where SnNo='$m_sel_session' and ExmId='$ExmId' and CfCoId='$sel_course' and CgId='$CgId' and EmId='$EmId' limit 1 ","num2");

       $AdmsFrmGen=get_val("select count(AfId) as AfId from CtStuWrkFlwElgMaster where SnNo='$m_sel_session' and ExmId='$ExmId' and WrkFlwId='2' and ElgStat='1'and FormStat='1' $ConditionCgId $Condition","AfId");

       $MarkSheetGen=get_val("select count(EfId) as Num3  from ExamForms where SnNo='$m_sel_session' and ExmId='$ExmId' and EfEmId='$EmId' and EfCgId='$CgId' and ResProStat='1' limit 1","Num3");

       $MarkSheetApprv=get_val("select count(EfId) as Num4 from ExamForms where SnNo='$m_sel_session' and ExmId='$ExmId' and EfEmId='$EmId' and EfCgId='$CgId' and EfSemeResult='P' limit 1","Num4");

        if($sel_workflow_type=='5')
        {
           ?>
           <tr>
               <td align="center"><?echo $HallticktGen;?></td>
               <td align="center"><?echo $HallticktDownLd;?></td>
           </tr>
           <?
        }
        elseif($sel_workflow_type=='3')
        {
            ?>
           <tr>
               <td align="center"><?echo $ExmFormGen;?></td>
               <td align="center"><?echo $ExmFormFilled;?></td>
               <td align="center"><?echo $FeesPaid;?></td>
           </tr>
           <?
        }
        elseif($sel_workflow_type=='2')
        {
            ?>
            <tr>
                <td align="center"><?echo $AdmsFrmGen;?></td>
                <td align="center"><?echo $AdmsFrmFill;?></td>
            </tr>
            <?
        }
        elseif($sel_workflow_type=='6')
        {
            ?>
            <tr>
                <td align="center"><?echo $MarkSheetGen;?></td>
                <td align="center"><?echo $MarkSheetApprv;?></td>
            </tr>
            <?
        }
        ?>
    </tbody>
</table>