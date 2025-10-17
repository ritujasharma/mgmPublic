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
<script>
function FuncSelectAll()
{
    var checkboxes = document.getElementsByName('ArrStuInvGenStat[]');
    var button = document.getElementById('SelectAll');

    if(button.value == 'Select All'){
    	$("#btn_generate_invoice").prop("disabled", false);
        button.value = 'Deselect All';
        for (var i in checkboxes){
            checkboxes[i].checked = 'FALSE';
        }
    }
    else{
        button.value = 'Select All';
        $("#btn_generate_invoice").prop("disabled", true);
        for (var i in checkboxes){
            checkboxes[i].checked = '';
        }
    }
}
</script>

<div class="col-md-12">
    <table id="abc" class="table table-hover" border="1" style="width:100%!important;">
    <thead>
        <tr>
            <th style="text-align:center;vertical-align: middle;">SrNo</th>
            <th style="text-align:center;vertical-align: middle;">Form No</th>
            <th style="text-align:left;vertical-align: middle;">Student Name</th>
            <th style="text-align:center;" colspan="2">Fees Paid By Student</th>
            <?php if ($FeeFormType=="1") //Admission Form 
            {
            	?>
            	<th style="text-align:center;" colspan="2">University Fees</th>
            	<th style="text-align:center;" colspan="2">College Fees</th>
            	<?
            }?>
            <th style="text-align:center;">
            	<input type="button" style="width:100px;" id="SelectAll" value="Select All" class="btn btn-primary btn-xs" onclick="FuncSelectAll()" />
            </th>
        </tr>
    </thead>
    <tbody>
        <?
        $Module=get_val("SELECT CdCode FROM `codes` WHERE `CdType`='FormType' and CdId='$FeeFormType' limit 1","CdCode");

       	if ($mode=='Add') 
        {
        	$SqlInvoiceMaster ="SELECT AdmFeesInvMId from AdmFeesInvoiceMaster where AdmFeesInvModule='$Module' and AdmFeesInvSnNo='$sel_session' and AdmFeesInvExmId='$ExmId' and  AdmFeesInvEmId='$EmId' and  AdmFeesInvStat='1' and EntryStat='E'";
        	$ResInvoiceMaster = fexecute($SqlInvoiceMaster);
	        while($GetInvoiceMaster = farray_fetch($ResInvoiceMaster))
	        {
	        	$ArrInvMasterId[] = $GetInvoiceMaster['AdmFeesInvMId'];
	        }
	        $ImplodeAdmFeesInvMId = implode(',', $ArrInvMasterId);
	        
	        if ($ImplodeAdmFeesInvMId!='') 
	        {
	        	$InvMasterIdCondition = " and `AdmFeesInvMId` IN($ImplodeAdmFeesInvMId)";

	        	$SqlInvoiceChild ="SELECT AdmFeesInvChStuId FROM `AdmFeesInvoiceChild` where AdmFeesInvChStat='1' and EntryStat='E' $InvMasterIdCondition";
		        $ResInvoiceChild = fexecute($SqlInvoiceChild);
		        while($GetInvoiceChild = farray_fetch($ResInvoiceChild))
		        {
		        	$ExplodeInvChStuId = array_filter(explode('|',$GetInvoiceChild['AdmFeesInvChStuId']));
		        	foreach($ExplodeInvChStuId as $SingleArray)
		        	{
				    	$AllArray[]=$SingleArray;
					}
		        }
		        $ImplodeAdmFeesInvChStuId = implode(',', $AllArray);
	        }
	       
	    	if($FeeFormType == "1")//Admission Form
	    	{
	    		if ($ImplodeAdmFeesInvChStuId!='') 
		        {
		        	$InvChCondition = " and `StuAdmFeesStuId` NOT IN($ImplodeAdmFeesInvChStuId)";
		        }
	            //$PaidFeesCondition = " and StuAdmFeesId IN (SELECT StuAdmFeesId from StuAdmPaymentDetails where StuAdmPayReconcileStat='1' and StuAdmPaidStat='1' and StuAdmPayStat='1')";

		        // get all the students whoes invoice is not generated
	            $SqlIcrStudDetails = "SELECT * from `TabStuPersonal` as pers join `TabStuAcademic` as acad  on pers.`StuId`= acad.`StuId` WHERE acad.`StuAcadFacId`='$sel_faculty' and acad.`StuAcadCoId`='$sel_course' and acad.`StuAcadEmId`='$EmId' and acad.`StuAcadCgId`='$sel_college' and pers.`StuId` IN (SELECT StuAdmFeesStuId from StuAdmFeesParent where StuAdmFeesEmId='$EmId' and StuAdmFeesCgId='$sel_college' and StuAdmFeesStat='1' and EntryStat='E' $PaidFeesCondition $InvChCondition)";
			    $ResIcrStudDetails = fexecute($SqlIcrStudDetails);
		    }
		    elseif ($FeeFormType == "2") //Examination Form
		    {
		    	if ($ImplodeAdmFeesInvChStuId!='') 
		        {
		        	$InvChCondition = " and `StuId` NOT IN($ImplodeAdmFeesInvChStuId)";
		        }

		    	$SqlIcrStudDetails = "SELECT * from `icrregnforms`  WHERE `CfFcId`='$sel_faculty' and `CfCoId`='$sel_course' and `EmId`='$EmId' and `CgId`='$sel_college' and `FormNo` IN (SELECT EfFormNo from ExamForms where ExmId='$ExmId' and EfEmId='$EmId' and EfCgId='$sel_college' and EfPayStat='S' ) $InvChCondition" ;
			    $ResIcrStudDetails = fexecute($SqlIcrStudDetails);
		    }
        }
        else
        {
        	$SqlInvoiceChild ="SELECT * FROM `AdmFeesInvoiceChild` WHERE `AdmFeesInvMId` = '$AdmFeesInvMId' and  AdmFeesInvChStat='1' and EntryStat='E'";
		    $ResInvoiceChild = fexecute($SqlInvoiceChild);
		    $GetInvoiceChild = farray_fetch($ResInvoiceChild);
		    $ExplodeAdmFeesInvChStuId = array_filter(explode('|', $GetInvoiceChild['AdmFeesInvChStuId']));
		    $ImplodeAdmFeesInvChStuId = implode(',', $ExplodeAdmFeesInvChStuId);


            if($FeeFormType == "1")//Admission Form
	    	{
	    		if ($ImplodeAdmFeesInvChStuId!='') 
	            {
	                $InvChCondition = " and `StuAdmFeesStuId` IN($ImplodeAdmFeesInvChStuId)";
	            }
	            //$PaidFeesCondition = " and StuAdmFeesId IN (SELECT StuAdmFeesId from StuAdmPaymentDetails where StuAdmPayReconcileStat='1' and StuAdmPaidStat='1' and StuAdmPayStat='1')";

	            $SqlIcrStudDetails = "SELECT * from `TabStuPersonal` as pers join `TabStuAcademic` as acad  on pers.`StuId`= acad.`StuId` WHERE acad.`StuAcadFacId`='$sel_faculty' and acad.`StuAcadCoId`='$sel_course' and acad.`StuAcadEmId`='$EmId' and acad.`StuAcadCgId`='$sel_college' and pers.`StuId` IN (SELECT StuAdmFeesStuId from StuAdmFeesParent where StuAdmFeesEmId='$EmId' and StuAdmFeesCgId='$sel_college' and StuAdmFeesStat='1' and EntryStat='E' $PaidFeesCondition $InvChCondition)";
			    $ResIcrStudDetails = fexecute($SqlIcrStudDetails);
			}
			elseif ($FeeFormType == "2") //Examination Form
		    {
		    	if ($ImplodeAdmFeesInvChStuId!='') 
	            {
	                $InvChCondition = " and `StuId` IN($ImplodeAdmFeesInvChStuId)";
	            }

		    	$SqlIcrStudDetails = "SELECT * from `icrregnforms`  WHERE `CfFcId`='$sel_faculty' and `CfCoId`='$sel_course' and `EmId`='$EmId' and `CgId`='$sel_college' and `FormNo` IN (SELECT EfFormNo from ExamForms where ExmId='$ExmId' and EfEmId='$EmId' and EfCgId='$sel_college' and EfPayStat='S' ) $InvChCondition" ;
			    $ResIcrStudDetails = fexecute($SqlIcrStudDetails);
		    }
        }
       
	  	$Count=0;
	  	if ($FeeFormType=="1") //Admission Form
        {
	        while($RowIcrStudDetails = farray_fetch($ResIcrStudDetails))
	        {
	            extract($RowIcrStudDetails);
	            $SnName=GetSnName($StuSnNo);
	            $EmName=GetEmName($StuAcadEmId);
	            $FullName = $StuFirstNameEng." ".$StuMidNameEng." ".$StuLastNameEng;

	            
	            $FeeParentSql = "SELECT * from StuAdmFeesParent where StuAdmFeesAppNo='$StuAppNo' and StuAdmFeesStuId='$StuId' and StuAdmFeesEmId='$EmId' and StuAdmFeesStat='1' and EntryStat='E' limit 1";
	            $ResFeeParent = fexecute($FeeParentSql);
	            $RowFeeParent = farray_fetch($ResFeeParent);

	            $StuAdmFeesId = $RowFeeParent['StuAdmFeesId'];

	            $StuAdmFeesTyp = $RowFeeParent['StuAdmFeesTyp'];
	            $ArrStuAdmFeesTyp=array_filter(explode('|',$StuAdmFeesTyp));

	            $StuAdmFeesTot = $RowFeeParent['StuAdmFeesTot'];
	            $ArrStuAdmFeesTot=array_filter(explode('|',$StuAdmFeesTot));

	            $StuAdmFeesPaid = $RowFeeParent['StuAdmFeesPaid'];
	            ////$ArrStuAdmFeesPaid=array_filter(explode('|',$StuAdmFeesPaid));

	            $AdmCurId = $RowFeeParent['StuAdmFeesCurr'];
	            $AdmCurrency = CurrencyType($AdmCurId);

	            $StuAdmFeesHeadPayType = get_val("SELECT StuAdmFeesHeadPayType from StuAdmFeesChild where StuAdmFeesId='$StuAdmFeesId' limit 1","StuAdmFeesHeadPayType");//(1=Online/2=Offline)

	            if ($StuAdmFeesHeadPayType=="1") 
	            {
	                $GetOnlnPaymentDetails = "SELECT * from PaymentResponse where Module='$Module' and StuId='$StuId' and PaymentStat='1' limit 1";
	                $ResOnlnPaymentDeatils = fexecute($GetOnlnPaymentDetails);
	                $RowOnlnPaymentDetails = farray_fetch($ResOnlnPaymentDeatils);
	                $StuAdmFeesPaid = $RowOnlnPaymentDetails['PaymentAmnt'];
	                $StuAdmPayCurncy = $RowOnlnPaymentDetails['PaymentCrncy'];
	                $AdmCurrency = CurrencyType($StuAdmPayCurncy);              // To add Symbol
	                $StuAdmPayReconcileStat = $RowOnlnPaymentDetails['PaymentReconcileStat'];
	                
	                if ($StuAdmPayReconcileStat=="1") 
	                {
	                	$ShowRecords="1";
	                } 
	            }
	            else
	            {
	                $GetPaymentDetails = "SELECT * from StuAdmPaymentDetails where  StuAdmPayModule='$Module' and StuAdmPayAppNo='$StuAppNo' and StuAdmPayEmId='$EmId' and StuAdmPaidStat='1' and StuAdmPayStat='1'";
	                $ResPaymentDeatils = fexecute($GetPaymentDetails);
	                unset($ArrFeesPayReconcileStat);
	                while($RowPaymentDetails = farray_fetch($ResPaymentDeatils))
	                {
	                    extract($RowPaymentDetails);
	                    $ArrFeesChId[]=$StuAdmFeesChId;
	                    $ArrFeesPayAmnt[]=$StuAdmPayAmnt;
	                    $ArrFeesPayReconcileStat[]=$StuAdmPayReconcileStat;
	                }
	                
	                if(in_array('0', $ArrFeesPayReconcileStat))
	                {
	                    $ShowRecords = '0';
	                }
	                elseif ($StuAdmFeesPaid>=$ArrStuAdmFeesTot[1]) 
	                {
	                    $ShowRecords = '1';
	                }
	                else
	                {
	                    $ShowRecords = '0';
	                }
	            }
	        	
	            
	            if ($ShowRecords=='1') 
	            {
	                $Count++;
	                ?>
	                <tr>
	                    <td align="center"><?echo $Count;?></td>
	                    <td align="center"><?echo $StuAppNo;?></td>
	                    <td align="left"><?echo $FullName;?></td>
	                    <td align="right" style="border-right: 0px!important;width:100px;"><?echo $AdmCurrency;?></td>
	                    <td align="left" style="border-left: 0px!important;"><?echo $StuAdmFeesPaid;?></td>
	                    <?  
	                        foreach ($ArrStuAdmFeesTyp as $key => $SingleStuAdmFeesTyp) 
	                        {
	                            ?>
	                                <td align="right" style="border-right: 0px!important;width:100px;"><?echo $AdmCurrency;?></td>
	                                <td align="left" style="border-left: 0px!important;">
	                                    <?echo $ArrStuAdmFeesTot[$key];?>
	                                    <input type="hidden" name="FeesType_<?echo $SingleStuAdmFeesTyp."_".$StuId;?>" value="<?echo $ArrStuAdmFeesTot[$key];?>">
	                                </td>
	                            <?
	                        }   
	                    ?>
	                    <td align="center">
	                    <?
	                        $GetInvMasterId = get_val("SELECT AdmFeesInvMId from AdmFeesInvoiceChild where AdmFeesInvChAppNo like'%|$StuId|%' and  AdmFeesInvChStat='1' limit 1","AdmFeesInvMId");

	                        $AdmFeesInvGenStat = get_val("SELECT AdmFeesInvGenStat FROM `AdmFeesInvoiceMaster` where AdmFeesInvMId='$GetInvMasterId' and AdmFeesInvStat='1' limit 1","AdmFeesInvGenStat");

	                        $AdmFeesInvPayStat = get_val("SELECT AdmFeesInvPayStat FROM `AdmFeesInvoiceMaster` where AdmFeesInvMId='$GetInvMasterId' and AdmFeesInvStat='1' limit 1","AdmFeesInvPayStat");
	                    
	                        if($AdmFeesInvPayStat==1)
	                        {
	                            $disabled = "disabled";
	                        }
	                        elseif($AdmFeesInvPayStat==0)
	                        {
	                            $disabled= "enabled" ;
	                        }
	                    ?>
	                        <input type="checkbox" name="ArrStuInvGenStat[]" id="ArrStuInvGenStat" value="<? echo $StuId; ?>" <? if($AdmFeesInvGenStat==1){?> Checked <?}?> <?echo $disabled;?>/>
	                        <input type="hidden" name="ArrAllStuAppNo[]" id="ArrAllStuAppNo[]" value="<?echo $StuAppNo;?>">
	                        <input type="hidden" name="ArrAllStuId[]" id="ArrAllStuId[]" value="<?echo $StuId;?>">
	                    </td>
	                </tr>
	                <?
	                $TotalAllStudUnivFeesAmnt = $ArrStuAdmFeesTot[1]+$TotalAllStudUnivFeesAmnt;
	            }
	            else
	            {
	                $Count==0;
	            }
			
	        }//while end
	        if ($TotalAllStudUnivFeesAmnt!='') 
	        {
	            ?>
	                <tr>
	                    <td colspan="3" align="right"><b>Total Amount :</b></td>
	                    <td colspan="3" align="right" style="border-right: 0px!important;width:100px;"><i class="fa fa-inr"></i></td>
	                    <td colspan="3" align="left" style="border-left: 0px!important;"><b><?echo $TotalAllStudUnivFeesAmnt;?></b></td>
	                    <td colspan="1"  align="center">
	                        <input class="btn btn-primary btn-sm" type="button" name="btn_generate_invoice" id="btn_generate_invoice" value="Generate Invoice" onclick='return ajax_combo3("AdmFeesOnlineStudListSave.php","#AdmFeesOnlineStudListForm","#SaveMessage","",".body_overlay","GenerateAdmFeesInvoice");'/>
	                    </td>
	                </tr>
	            <?
	        }
    	}
    	elseif ($FeeFormType=="2") //Examination Form
        {
        	while($RowIcrStudDetails = farray_fetch($ResIcrStudDetails))
	        {
	            extract($RowIcrStudDetails);
	            $SnName=GetSnName($StuSnNo);
	            $EmName=GetEmName($EmId);
	            $FullName = $Name." ".$Father." ".$CfLastName;
	            $StuAppNo = get_val("SELECT StuAppNo from TabStuPersonal where StuId='$StuId' limit 1","StuAppNo");

	            $StuExmPayType = get_val("SELECT PaymentType from PaymentResponse where Module='$Module' and StuId='$StuId' and PaymentStat='1' limit 1","PaymentType");//(1=Online/2=Offline)

	            if ($StuExmPayType=="1") 
	            {
	               	$GetOnlnPaymentDetails = "SELECT * from PaymentResponse where Module='$Module' and StuId='$StuId' and PaymentStat='1' limit 1";
	                $ResOnlnPaymentDeatils = fexecute($GetOnlnPaymentDetails);
	                $RowOnlnPaymentDetails = farray_fetch($ResOnlnPaymentDeatils);
	                $StuExmFeesPaid = $RowOnlnPaymentDetails['PaymentAmnt'];
	                $StuExmPayCurncy = $RowOnlnPaymentDetails['PaymentCrncy'];
	                $ExmCurrency = CurrencyType($StuExmPayCurncy);
	                $StuExmPayReconcileStat = $RowOnlnPaymentDetails['PaymentReconcileStat'];
	                
	                if ($StuExmPayReconcileStat=="1") 
	                {
	                	$ShowRecords="1";
	                } 
	            }
	            else
	            {
	                $GetOflnPaymentDetails = "SELECT * from StuAdmPaymentDetails where StuAdmPayModule='$Module' and StuAdmPayAppNo='$StuAppNo' and StuAdmPayStuId='$StuId' and StuAdmPayEmId='$EmId' and StuAdmPaidStat='1' and StuAdmPayStat='1'";
	                $ResOflnPaymentDeatils = fexecute($GetOflnPaymentDetails);
	                $RowOflnPaymentDetails = farray_fetch($ResOflnPaymentDeatils);
	                $StuExmFeesPaid = $RowOflnPaymentDetails['StuAdmPayAmnt'];
	                $StuExmPayCurncy = $RowOflnPaymentDetails['StuAdmPayCurncy'];
	                $ExmCurrency = CurrencyType($StuExmPayCurncy);
	                $StuExmPayReconcileStat = $RowOflnPaymentDetails['StuAdmPayReconcileStat'];
	                
	                if ($StuExmPayReconcileStat=="1") 
	                {
	                	$ShowRecords="1";
	                }    
	            }

	        	if ($ShowRecords=='1') 
	          	{
	                $Count++;
	                ?>
	                <tr>
	                    <td align="center"><?echo $Count;?></td>
	                    <td align="center"><?echo $StuAppNo;?></td>
	                    <td align="left"><?echo $FullName;?></td>
	                    <td align="right" style="border-right: 0px!important;width:100px;"><?echo $ExmCurrency;?></td>
	                    <td align="left" style="border-left: 0px!important;">
	                    	<?echo $StuExmFeesPaid;?>
	                    	<input type="hidden" name="ExamFees_<?php echo $StuId;?>" value="<?echo $StuExmFeesPaid;?>">	
	                    </td>
	                    <td align="center">
	                    <?
	                        $GetInvMasterId = get_val("SELECT AdmFeesInvMId from AdmFeesInvoiceChild where AdmFeesInvChAppNo like'%|$StuId|%' and  AdmFeesInvChStat='1' limit 1","AdmFeesInvMId");

	                        $AdmFeesInvGenStat = get_val("SELECT AdmFeesInvGenStat FROM `AdmFeesInvoiceMaster` where AdmFeesInvMId='$GetInvMasterId' and AdmFeesInvStat='1' limit 1","AdmFeesInvGenStat");

	                        $AdmFeesInvPayStat = get_val("SELECT AdmFeesInvPayStat FROM `AdmFeesInvoiceMaster` where AdmFeesInvMId='$GetInvMasterId' and AdmFeesInvStat='1' limit 1","AdmFeesInvPayStat");
	                    
	                        if($AdmFeesInvPayStat==1)
	                        {
	                            $disabled = "disabled";
	                        }
	                        elseif($AdmFeesInvPayStat==0)
	                        {
	                            $disabled= "enabled" ;
	                        }
	                    ?>
	                        <input type="checkbox" name="ArrStuInvGenStat[]" id="ArrStuInvGenStat" value="<? echo $StuId; ?>" <? if($AdmFeesInvGenStat==1){?> Checked <?}?> <?echo $disabled;?>/>
	                        <input type="hidden" name="ArrAllStuAppNo[]" id="ArrAllStuAppNo[]" value="<?echo $StuAppNo;?>">
	                        <input type="hidden" name="ArrAllStuId[]" id="ArrAllStuId[]" value="<?echo $StuId;?>">
	                    </td>
	                </tr>
	                <?
	                $TotalAllStudExmFeesAmnt = $StuExmFeesPaid+$TotalAllStudExmFeesAmnt;
	            }
	            else
	            {
	                $Count==0;
	            }
	        }// while end 
	        if ($TotalAllStudExmFeesAmnt!='') 
	        {
	            ?>
	                <tr>
	                    <td colspan="3" align="right"><b>Total Amount :</b></td>
	                    <td colspan="1" align="right" style="border-right: 0px!important;width:100px;"><i class="fa fa-inr"></i></td>
	                    <td colspan="1" align="left" style="border-left: 0px!important;"><b><?echo $TotalAllStudExmFeesAmnt;?></b></td>
	                    <td colspan="1"  align="center">
	                        <input class="btn btn-primary btn-sm" type="button" name="btn_generate_invoice" id="btn_generate_invoice" value="Generate Invoice" onclick='return ajax_combo3("AdmFeesOnlineStudListSave.php","#AdmFeesOnlineStudListForm","#SaveMessage","",".body_overlay","GenerateAdmFeesInvoice");'/>
	                    </td>
	                </tr>
	            <?
	        }  
        }
        
        if ($Count==0)
        {
        ?>
            <tr>
                <td style="text-align:center;color:red" colspan="10">No Records Found...!</td>
            </tr>
        <?
            }
        ?>
    </tbody>
    </table>
</div>
<script>
	// Function for Enabled Generate/Update Invoice Button
    $(function(){
	    var checkboxes = $("input[type='checkbox']"),
	    submitButt = $("#btn_generate_invoice");

		checkboxes.click(function() {
	    submitButt.attr("disabled", !checkboxes.is(":checked"));
		});
 	});
</script>
