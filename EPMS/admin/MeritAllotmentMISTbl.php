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
</style>
<div class="">
    <table id="abc2" class="table table-hover" border="1" style="width:100%!important;">
    <thead>
        <tr>
        	<th style="text-align: center">SrNo.</th>
        	<th style="text-align: center">Merit List No</th>
        	<th style="text-align: center">Alloted Category</th>
        	<th style="text-align: center">Allotment</th>
        	<th style="text-align: center">Paid</th>
        	<th style="text-align: center">Vacant</th>
        </tr>
    </thead>
    <tbody>
    	<?php
    	$GetEmId = get_val("SELECT EmId From Exams where CfCoId='$sel_course' and CfBrId ='$sel_branch' and EntryStat='1' limit 1","EmId");
    	if ($MeritListNo!="") 
    	{
    		$MeritListCondi = " and MeritListNo='$MeritListNo'";
    	}
    	$MeritAllomentSql = "SELECT distinct(AllotmentCategory) as  AllotmentCategory from TempAllotMaster where CoId='$sel_course' and BrId='$sel_branch' and CgId='$sel_college' $MeritListCondi";
    	$ResMeritAlloment=fexecute($MeritAllomentSql);
    	$StuCount=mysqli_num_rows($ResMeritAlloment);
    	if ($StuCount>0) 
        {
            unset($ArrOfPaidStud);unset($ArrOfMeritListWiseStud);
        	while($GetResMeritAlloment = farray_fetch($ResMeritAlloment))
            {
            	extract($GetResMeritAlloment);
            	$GetCateWiseCount = get_val("SELECT count(*) as Cnt from TempAllotMaster where CoId='$sel_course' and BrId='$sel_branch' and CgId='$sel_college' and AllotmentCategory='$AllotmentCategory' $MeritListCondi","Cnt");
            
                /*$PaymentSql = "SELECT StuId from PaymentResponse join StuAdmPaymentDetails on StuId=StuAdmPayStuId and PaymentId=StuAdmPayResId where Module='AF' and EmId='$GetEmId' and PaymentStat='1' and StuAdmPayModule='AF' and StuAdmPayCoId='$sel_course' and StuAdmPayEmId='$GetEmId' and StuAdmPayCgId='$sel_college' and StuAdmPaidStat='1' and StuAdmPayStat='1'";
                $ResPayment = fexecute($PaymentSql);
                while($RowPayment = farray_fetch($ResPayment))
                {
                    $ArrOfPaidStud[] = $RowPayment['StuId'];
                }
                $ImplodeArrOfPaidStud = "'".implode("','", $ArrOfPaidStud)."'";
                if ($ImplodeArrOfPaidStud!="") 
                {
                    $PaidCondi = " and StuId IN($ImplodeArrOfPaidStud)";
                }

                if ($MeritListNo=="1") 
                {
                    $OtherMeritListNo = "MeritListNo IN ('2','3')";
                }
                elseif ($MeritListNo=="2") 
                {
                    $OtherMeritListNo = "MeritListNo IN ('3')";
                }
                elseif ($MeritListNo=="3") 
                {
                    $OtherMertiListStud = "";
                }

                $MeritListWiseStudSql = "SELECT StuId from TempAllotMaster where $OtherMeritListNo and CoId='$sel_course' and BrId='$sel_branch' and CgId='$sel_college'  and AllotmentCategory='$AllotmentCategory'";
                $ResMeritListWiseStud = fexecute($MeritListWiseStudSql);
                while($RowMeritListWiseStud = farray_fetch($ResMeritListWiseStud))
                {
                    $ArrOfMeritListWiseStud[] = $RowMeritListWiseStud['StuId'];
                }

                $OtherMertiListStud = "'".implode("','", $ArrOfMeritListWiseStud)."'";
                if($OtherMertiListStud!="")
                {
                    $OtherMertiListCondi = " and StuId NOT IN ($OtherMertiListStud)";
                }

                $GetCateWisePaidCount = get_val("SELECT count(*) as PaidCnt from TempAllotMaster  where CoId='$sel_course' and BrId='$sel_branch' and CgId='$sel_college'  and AllotmentCategory='$AllotmentCategory' $MeritListCondi  $PaidCondi $OtherMertiListCondi","PaidCnt");*/

                if ($MeritListNo=="1") 
                {
                    $OtherMeritListCondi = " and TempAllot.StuId not in ( SELECT StuId from TempAllotMaster where  MeritListNo in ('3','2') and CgId='$sel_college' and CoId='$sel_course' and BrId='$sel_branch')";
                }
                elseif ($MeritListNo=="2") 
                {
                    $OtherMeritListCondi = " and TempAllot.StuId not in ( SELECT StuId from TempAllotMaster where  MeritListNo in ('3') and CgId='$sel_college' and CoId='$sel_course' and BrId='$sel_branch')";
                }
                elseif ($MeritListNo=="3") 
                {
                    $OtherMeritListCondi = "";
                }

                $GetCateWisePaidCount = get_val("SELECT count(*) as PaidCnt from TempAllotMaster as TempAllot join PaymentResponse as PayRes ON TempAllot.StuId=PayRes.StuId  join StuAdmPaymentDetails as PayDet ON TempAllot.StuId=PayDet.StuAdmPayStuId and TempAllot.CoId=PayDet.StuAdmPayCoId and TempAllot.CgId=PayDet.StuAdmPayCgId and PayRes.PaymentId=PayDet.StuAdmPayResId where CoId='$sel_course' and BrId='$sel_branch' and CgId='$sel_college'  and Module='AF' and PaymentStat='1' and StuAdmPayModule='AF' and StuAdmPaySnNo='$sel_session' and StuAdmPayCoId='$sel_course' and StuAdmPayEmId='$GetEmId' and StuAdmPayCgId='$sel_college' and StuAdmPaidStat='1' and StuAdmPayStat='1' $MeritListCondi $OtherMeritListCondi and AllotmentCategory='$AllotmentCategory' ","PaidCnt");

                /*$GetCateWisePaidCount = get_val("SELECT count(*) as PaidCnt from TempAllotMaster as TempAllot join PaymentResponse as PayRes ON TempAllot.StuId=PayRes.StuId  join StuAdmPaymentDetails as PayDet ON TempAllot.StuId=PayDet.StuAdmPayStuId where CoId='$sel_course' and BrId='$sel_branch' and CgId='$sel_college'  and AllotmentCategory='$AllotmentCategory' and Module='AF' and PaymentStat='1' and StuAdmPayModule='AF' and StuAdmPaySnNo='$sel_session' and StuAdmPayCoId='$sel_course' and StuAdmPayEmId='$GetEmId' and StuAdmPayCgId='$sel_college' and StuAdmPaidStat='1' and StuAdmPayStat='1' $MeritListCondi","PaidCnt");*/
            	$VacantCount = $GetCateWiseCount-$GetCateWisePaidCount;

        	?>
        		<tr>
        			<td align="center"><?php echo ++$RowCnt;?></td>
        			<td align="center">
        				<?php 
        				if ($MeritListNo!="") 
        				{
        					echo $MeritListNo;
        				}
        				else
        				{
        					echo"-";
        				}
        				?>	
        			</td>
        			<td align="center"><?php echo $AllotmentCategory;?></td>
        			<td align="center"><?php echo $GetCateWiseCount;?></td>
        			<td align="center"><?php echo $GetCateWisePaidCount;?></td>
        			<td align="center"><?php echo $VacantCount;?></td>
        		</tr>
        	<?php
        		$TotalCateWiseCount = $TotalCateWiseCount + $GetCateWiseCount;
        		$TotalCateWisePaidCount = $TotalCateWisePaidCount + $GetCateWisePaidCount;
        		$TotalVacantCount = $TotalVacantCount + $VacantCount;
        	}
        	?>
        	<tr>
        		<td colspan="3" align="left"><b>Total</b></td>
        		<td align="center"><b><?php echo $TotalCateWiseCount;?></b></td>
        		<td align="center"><b><?php echo $TotalCateWisePaidCount;?></b></td>
        		<td align="center"><b><?php echo $TotalVacantCount;?></b></td>
        	</tr>
        	<?php
        }
    	if ($StuCount==0) 
            {
        ?>
                <script>
                    $(".abc").show();
                    $("#EntPdf").prop("disabled", true);
                    $("#EntExcl").prop("disabled", true);
                </script>

                <tr>
                    <td style="text-align:center;color:red" colspan="14">No Records Found...!</td>
                </tr>
        <?
            }
        ?>
        <input type="hidden" name="EmId" value="<?php echo $EmId;?>">
    </tbody>
    </table>
</div>