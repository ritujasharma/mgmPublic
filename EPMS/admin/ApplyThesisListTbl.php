<table id="myTable" class="table table-hover">
    <thead>
        <tr>
            <th style="text-align:center">Sr No.</th>
            <th style="text-align:center">PR No.</th>
            <th>Academic Year</th>
            <th>Name Of Examination</th>
            <th><?php echo $CourseCaption; ?></th>
            <th>Banch</th>
            <th>Exam</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?
            //$sql="select * from ExamForms   where EfRgId IN ( '" . implode($ArrOfStuRgNo, "', '") . "' )  and EfRollNo!='' and EfPayStat='E' ";
            $sql="select * from CtAdmsnForm   where RgNo IN ( '" . implode($ArrOfStuRgNo, "', '") . "' )  ";
            $res=fexecute($sql);
            $count=0;
            while($data=farray_fetch($res))
            {
                extract($data);
                $EfEmId=$EmId;
                $SnName=GetSnName($SnNo);
                $ExmName=GetExmName($ExmId);
                $EmName=GetMasterName(Exams,$EfEmId);
                $CfBrId=GetMasterId(branch,$EfEmId);
                $CfCoId=GetMasterId(Courses,$CfBrId);
                $BrName=GetMasterName(branch,$CfBrId);
                $CoName=GetMasterName(Courses,$CfCoId);
                $ArrEfEmId[]=$EfEmId;
                $EmConfig=get_val("select EmConfig from Exams where EmId IN ( '" . implode($ArrEfEmId, "', '") . "' )limit 1","EmConfig");
                unset($ArrEfEmId);
                
                


                // $SqlPaymentResponse="select PaymentId, PaymentMode, PaymentType from PaymentResponse where RgNo='$RgNo' and ShId='$ShId' and PaymentStat='1' and `EfId` ='$EfId' limit 1";
                // $ResPaymentResponse=fexecute($SqlPaymentResponse);
                // $DataPaymentResponse=farray_fetch($ResPaymentResponse);
                // $PaymentId=$DataPaymentResponse['PaymentId'];
                // $PaymentMode=$DataPaymentResponse['PaymentMode'];
                // $PaymentType=$DataPaymentResponse['PaymentType'];
                
                // $BtnValP="View Payment Details";
                // $BtnValPOnl="View Payment Details";
                // $BtnColorP="green";
                // $BtnColorPOnl="green";
                // if($PaymentId=="")
                // {
                //     $BtnValP="Offline Payment";
                //     $BtnValPOnl="Online Payment";
                //     $BtnColorP="red";
                //     $BtnColorPOnl="red";
                // }


                $DecodeJsonEmConfig = json_decode($EmConfig);
                $SetIsThesis= $DecodeJsonEmConfig[0]->IsThesisFlag;
                if($SetIsThesis==1)
                {
                    //To check whether student have save thesis details or not//
                   $ChkAfId=get_val("select count(*) as cnt from ".TABLE_THESIS." where AfId='$AfId'","cnt");
                    $ThHref="ApplyThesisForm.php";
                    if($ChkAfId=="0")
                    {
                        $BtnVal="Fill Form";
                        $BtnColor="red";
                        $Href=$ThHref."?A=".base64_encode($AfId);
                    }
                    else
                    {
                        $BtnVal="View Form";
                        $BtnColor="Green";
                        $Href=$ThHref."?A=".base64_encode($AfId);
                    
                    }
                 ?>
                <tr>
                    <td style="text-align:center"><?echo ++$count;?></td>
                    <td style="text-align:center"><?echo $RgNo;?></td>
                    <td><?echo $SnName;?></td>
                    <td><?echo $ExmName;?></td>
                    <td><?echo $CoName;?></td>
                    <td><?echo $BrName;?></td>
                    <td><?echo $EmName;?></td>
                    <td>
                       
                       <a href="<?echo $Href;?>" style="color:<?echo $BtnColor;?>"><?echo $BtnVal;?></a>
                       <!-- <?
                            if($AfId!=""){
                                if($PaymentId=="" or ($PaymentId!="" ))//and $PaymentType=='3'
                                { 
									$OHref="ExamFormReceipt.php?A=".base64_encode($ElgId);
									if($PaymentId=="")
									{
										$OHref=$ExamForHref."?A=".base64_encode($ElgId);
									}
                        ?>			 -->
                                    <!-- Href Of Online Payment -->
                                    <!-- <b><?echo "|";?></b>
                                    <a href="<?echo $OHref;?>" style="color:<?echo $BtnColorPOnl;?>"><?echo $BtnValPOnl;?></a>
                        <?
                                }

                                if(($PaymentId=="" or ($PaymentId!="" and $PaymentType=='2')) and !in_array(PARAM_CONFIG_MODE,$NotAllowedOfflinePayment))
                                { ?>
                                    <b><?echo "|";?></b> -->
                                    <!-- Href Of Offline Payment -->
                                    <!-- <a href="THFormPayment.php?A=<?echo base64_encode($ElgId);?>" style="color:<?echo $BtnColorP;?>"><?echo $BtnValP;?></a> <?
                                }
                            }
                            if($AfId=="")
                            {
                                ?><script type="text/javascript">$("#btn_print").attr("disabled",true); </script><?
                            }
                            else
                            {
                                ?><script type="text/javascript">$("#btn_print").attr("disabled",false); </script><?
                            }
                        ?> -->
                    </td>
                </tr>
                <?
                }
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
<style>
.blinking
{
	animation:blinkingText 1.2s infinite;
}
@keyframes blinkingText
{
	0%{	color: red; }
	49%{ color: transparent; }
	50%{ color: transparent; }
	99%{ color:transparent; }
	100%{ color: red; }
}
</style>