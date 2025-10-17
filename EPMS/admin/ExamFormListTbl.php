<?
if(PARAM_CONFIG_MODE=="HBSU" or PARAM_CONFIG_MODE=="BATU")
{
    $ExamForHref="ExamFormViewHBSU.php";
}
else 
{
    $ExamForHref="ExamFormView.php";
}
$NotAllowedOfflinePayment=array("HBSU","BATU","MGM");
?>
<table id="myTable" class="table table-hover">
    <thead>
        <tr>
            <th style="text-align:center">Sr No.</th>
            <th style="text-align:center">PR No.</th>
            <th style="text-align:center">Academic Year</th>
            <th>Name Of Examination</th>
            <th><?php echo $CourseCaption; ?></th>
            <th>Banch</th>
            <th>Exam</th>
            <th style="text-align:center">Exam Form No.</th>
            <th style="text-align:center">Action</th>
        </tr>
    </thead>
    <tbody>
        <?
            $sql="select * from ". TABLE_STUWRKFLWELGMASTER ." where WrkFlwId='$EfWrkFlwId' and RgNo IN ( '" . implode($ArrOfStuRgNo, "', '") . "' ) order by ElgId desc";
            $res=fexecute($sql);
            $count=0;
            while($data=farray_fetch($res))
            {
                extract($data);
                $SnName=GetSnName($SnNo);
                $ExmName=GetExmName($ExmId);
                $EmName=GetEmName($EmId);

                //if(!in_array($ExmId,$ArrExmId) or !in_array($EmId,$ArrEmId))
                {
                    $ArrExmId[]=$ExmId;
                    $ArrEmId[]=$EmId;

                    $WrkFlwElgStud=GetWrkFlwElgStud($ElgId, "1");
                    foreach($WrkFlwElgStud as $Index => $Value)
                    {
                        $SnNo=$Value['SnNo'];
                        $ExmId=$Value['ExmId'];
                        $EmId=$Value['EmId'];
                        $CgId=$Value['CgId'];
                        $AfId=$Value['AfId'];
                        $RgNo=$Value['RgNo'];
                        $Extra1=$Value['Extra1'];
                    }

                    $SqlAdmForms="select CfCoId as MyCoId, CfBrId as MyBrId from CtAdmsnForm where RgNo='$RgNo' and EmId='$EmId' limit 1";
                    $ResAdmForms=fexecute($SqlAdmForms);
                    $GetAdmForms=farray_fetch($ResAdmForms);
                    extract($GetAdmForms);
                    $CoName=GetMasterName('Courses',$MyCoId);
                    $BrName=GetMasterName('branch',$MyBrId);

                    $EfId=GetInsExamForm($SnNo, $ExmId, $EmId, $CgId, $RgNo, $AfId, '1', $Extra1);
					
					// Condition To Disable Form Filling Of All Previous Examination ExamForm Of Same EmId...
					if(!in_array($EmId,$ArrEmIdDisable))
					{
						$ArrEmIdDisable[]=$EmId;
						// If ExamForm Is Filled...
						$BtnVal="View Form";
						$BtnColor="green";
						$Href=$ExamForHref."?A=".base64_encode($ElgId);
						// To Fill ExamForm...
						if($EfId=="")
						{
							$BtnVal="Fill Form";
							$BtnColor="red";
							$Href=$ExamForHref."?A=".base64_encode($ElgId);
							if(SESSION_CALENDAR=="True")
							{
								$SnDtType=DataEntryStat($ExmId, $EmId, "2", $CurrentDate, $ExtraParam, "1", "Exam Form Filling Date Is Closed...!");
								if($SnDtType=='')
								{
									$BtnVal="Date Closed";
									$BtnColor="red";
									$Href="#";
								}
							}
						}
					}
					else
					{
						// If ExamForm Is Filled...
						$BtnVal="View Form";
						$BtnColor="green";
						$Href=$ExamForHref."?A=".base64_encode($ElgId);
						// If Form Is Not Filled But ExamForm For Next Examination Is Generated Then To Disable Filling Of Previous Examination ExamForm...
						if($EfId=="")
						{
							$BtnVal="Not Applicable";
							$BtnColor="red";
							$Href="#";
							if(SESSION_CALENDAR=="True")
							{
								$SnDtType=DataEntryStat($ExmId, $EmId, "2", $CurrentDate, $ExtraParam, "1", "Exam Form Filling Date Is Closed...!");
								if($SnDtType=='')
								{
									$BtnVal="Date Closed";
									$BtnColor="red";
									$Href="#";
								}
							}
						}
					}
					
                    $ShId=GetShId($SnNo,$ExmId,$EmId);

					 $SqlPaymentResponse="select PaymentId, PaymentMode, PaymentType from PaymentResponse where RgNo='$RgNo' and ShId='$ShId' and PaymentStat='1' and `EfId` ='$EfId' limit 1";
					$ResPaymentResponse=fexecute($SqlPaymentResponse);
					$DataPaymentResponse=farray_fetch($ResPaymentResponse);
					$PaymentId=$DataPaymentResponse['PaymentId'];
                    $PaymentMode=$DataPaymentResponse['PaymentMode'];
                    $PaymentType=$DataPaymentResponse['PaymentType'];
					
                    $BtnValP="View Payment Details";
                    $BtnValPOnl="View Payment Details";
                    $BtnColorP="green";
                    $BtnColorPOnl="green";
                    if($PaymentId=="")
                    {
                        $BtnValP="Offline Payment";
                        $BtnValPOnl="Online Payment";
                        $BtnColorP="red";
                        $BtnColorPOnl="red";
                    }
                ?>
                    <tr>
                        <td style="text-align:center"><?echo ++$count;?></td>
                        <td style="text-align:center"><?echo $RgNo;?></td>
                        <td style="text-align:center"><?echo $SnName;?></td>
                        <td><?echo $ExmName;?></td>
                        <td><?echo $CoName;?></td>
                        <td><?echo $BrName;?></td>
                        <td><?echo $EmName;?></td>
                        <td style="text-align:center"><b><?echo $EfId;?></b></td>
                        <td style="text-align:center">
                            <!-- Href Of Fill Exam Form -->
                            <a href="<?echo $Href;?>" style="color:<?echo $BtnColor;?>"><?echo $BtnVal;?></a>
                        <?
                            if($EfId!=""){
                                if($PaymentId=="" or ($PaymentId!="" ))//and $PaymentType=='3'
                                { 
									$OHref="ExamFormReceipt.php?A=".base64_encode($ElgId);
									if($PaymentId=="")
									{
										$OHref=$ExamForHref."?A=".base64_encode($ElgId);
									}
                        ?>			
                                    <!-- Href Of Online Payment -->
                                    <b><?echo "|";?></b>
                                    <a href="<?echo $OHref;?>" style="color:<?echo $BtnColorPOnl;?>"><?echo $BtnValPOnl;?></a>
                        <?
                                }

                                if(($PaymentId=="" or ($PaymentId!="" and $PaymentType=='2')) and !in_array(PARAM_CONFIG_MODE,$NotAllowedOfflinePayment))
                                { ?>
                                    <b><?echo "|";?></b><!-- Href Of Offline Payment -->
                                    <a href="ExamFormPayment.php?A=<?echo base64_encode($ElgId);?>" style="color:<?echo $BtnColorP;?>"><?echo $BtnValP;?></a> <?
                                }
                            }
                            if($EfId=="")
                            {
                                ?><script type="text/javascript">$("#btn_print").attr("disabled",true); </script><?
                            }
                            else
                            {
                                ?><script type="text/javascript">$("#btn_print").attr("disabled",false); </script><?
                            }
                        ?>
                        </td>
						<!-- <td style="text-align:center">
                            <a <? if($EfId==""){?> disabled <?}else{?>href="ExamFormViewPdf.php?A=<?echo base64_encode($ElgId);?>"<?}?>  target="_BLANK"><i class="fa fa-print" aria-hidden="true" style="font-size: 18px;"></i></a>
                        </td> -->
                    </tr>
                <?
                }
            }
            if($count==0)
            {
        ?>
                <tr>
                    <td style="text-align:center;color:red" colspan="7">No Records Found...!</td>
                </tr>
        <?
            }
        ?>
    </tbody>
</table>