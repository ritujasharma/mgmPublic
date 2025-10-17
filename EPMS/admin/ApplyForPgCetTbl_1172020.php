<table id="myTable1" class="table table-hover">
    <thead>
        <tr>
            <th style="text-align:center;">Sr. No.</th>
            <th style="text-align:left;">Entrance Exam Name</th>
            <th style="text-align:center;">Exempt From Cet Exam</th>
            <th style="text-align:left;">Exemption On The Basis</th>
            <th style="text-align:center;">Entrance Exam Location</th>
            <th style="text-align:center;">Subject Name</th>
            <th style="text-align:center;">Faculty Name</th>
            <th style="text-align:center;">Entrance Exam Fees</th>
            <th style="text-align:center;">Payment Status</th>
            <th style="text-align:center;">Action</th>
        </tr>
    </thead>
    <tbody>
    <script>$("#btn_save").show();</script>
        <?
       $SqlCetDetails="select * from CtCetStuRequest where StuId='$StuId' and StuUniqId='$StuUniqId' and StuStat='1'";
        $ResCetDetails=fexecute($SqlCetDetails);
        while($GetCetDetails=farray_fetch($ResCetDetails))
        {
            extract($GetCetDetails);
            $EntranceExamName=get_val("select EntName from CtEntranceExm where EntId='$EntId' limit 1","EntName");
            $EntranceExamLoc=get_val("select DsName from Districts where CfDsId='$StuPrefLocation' limit 1","DsName");
            $ArrOfStuExemptOnBasis=array_unique(array_filter(explode("|",$StuExemptOnBasis)));

            unset($ArrOfExemption);
            $SqlExemption="select CdDesc from codes where CdType='ExmptCet' and CdId IN ( '" . implode($ArrOfStuExemptOnBasis, "', '") . "' )
            order by CdSeq";
            $ResExemption=fexecute($SqlExemption);
            while($GetExemption=farray_fetch($ResExemption))
            {
                extract($GetExemption);
                $ArrOfExemption=$ArrOfExemption.$CdDesc."<br>";
            }

            if($StuExemptCetExm=='1'){ $ExemptFromCetExam='Yes';}elseif($StuExemptCetExm=='0'){ $ExemptFromCetExam='No'; }
            if($StuPayStat=='N'){ $PaymentStatus='<font color="red">Pending [ <a target="_blank" href="../'.PAYMENT_KIT_PATH_1.'/dataFrom_old.php?A='.base64_encode($StuCetId).'&B='.base64_encode($StuUniqId).'&C='.base64_encode($StuId).'">Pay Online </a> | <a href="ApplyForPgCetPayment.php?StuCetId='.$StuCetId.'">Pay Offline </a> ]</font>'; }
            //| <a href="ApplyForPgCetPayment.php?StuCetId='.$StuCetId.'">Pay Offline </a> 
            if($StuPayStat=='S'){ $PaymentStatus='<font color="green">Paid</font>'; }
            if($StuPayStat=='E'){ $PaymentStatus='<font color="green">Paid & Approved</font>'; }
            $ArrOfExtraInfo=array_filter(explode("|",$StuExtraInfo));
            $IdOfBranch=$ArrOfExtraInfo[1];
            $IdOfFacIds=$ArrOfExtraInfo[2];
        ?>
        <tr>
            <td style="text-align:center;"><? echo ++$SrCounter; ?></td>
            <td style="text-align:left;"><? echo $EntranceExamName; ?></td>
            <td style="text-align:center;"><? echo $ExemptFromCetExam; ?></td>
            <td style="text-align:left;"><? echo $ArrOfExemption; ?></td>
            <td style="text-align:center;"><? echo $EntranceExamLoc; ?></td>
            <td style="text-align:center;"><? echo GetMasterName("branch",$IdOfBranch); ?></td>
            <td style="text-align:center;"><? echo GetMasterName("Faculty",$IdOfFacIds); ?></td>
            <td style="text-align:center;"><? echo $StuPayAmount; ?></td>
            <td style="text-align:center;"><? echo $PaymentStatus; ?></td>
            <td style="text-align:center;"><? if($StuPayStat=='N'){ ?><a href="#" onclick='ajax_combo3("ApplyForPgCetSave.php","#ApplyForPgCet","#SaveMsg","",".body_overlay","DeleteRecord",<? echo $StuCetId; ?>);'><i class="fa fa-trash-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a><? } ?></td>
        </tr>
        <?
        }
        ?>
    </tbody>
</table>
