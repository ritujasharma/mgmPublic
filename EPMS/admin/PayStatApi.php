<?php
function PgStatusApiCall($StuId=0,$Module=X,$CurrentTime,$StuEmId)
{    
    global $conn;
    $PendingPayReqSql = "SELECT PaymentAmnt,PaymentTxnNo,InitiateTime FROM `PaymentResponse` WHERE `StuId` = '$StuId' and Module='$Module' and EmId = '$StuEmId' and `PaymentStat` = '0' and Msg IS NULL  order by InitiateTime DESC";
    $PendingPayReqRes = fexecute($PendingPayReqSql);
    $PendingPayReqCount = mysqli_num_rows($PendingPayReqRes);

    if($PendingPayReqCount>0)
    {
        $cnt=0;
        while($PendingPayReqRw = farray_fetch($PendingPayReqRes))
        {
            $Amt = $PendingPayReqRw['PaymentAmnt'];
            $AppTranID = $PendingPayReqRw['PaymentTxnNo'];
            $TxnDate = $PendingPayReqRw['InitiateTime'];
            $TDate = date("Y-m-d", strtotime($TxnDate));

            ///$ApiUrl = 'https://testpg.mahaonlinegov.in/PGWAY/TranPortalXmlRequest.aspx';//TestKit
            $ApiUrl = 'https://molpg.mahaonline.gov.in/PGWAY/TranPortalXmlRequest.aspx'; //LiveKit
            ///$SID = '3681';
            $SID = PAYMENT_SERVICE_ID;
            $ID = 'IUMS@2006047302';
            ///$Password = 'd5HqSxp8eNeJw7P';//TestKit
            $Password = 'sK3H2nqOzTdKtbx'; //LiveKit

            /*$ApiUrl = PAYMENT_PAY_URL_1;
            $SID = PAYMENT_SERVICE_ID;
            $ID = PAYMENT_MERCHANT_ID;
            $Password = PAYMENT_MERCHANT_KEY;*/

            $GetData=curl_init();
            curl_setopt($GetData, CURLOPT_URL, $ApiUrl);
            curl_setopt($GetData, CURLOPT_POST, 1);
            $POST_DATA = 'SID='.$SID.'&ID='.$ID.'&Password='.$Password.'&AppTranID='.$AppTranID.'&Amt='.$Amt.'&TDate='.$TDate;
            curl_setopt($GetData, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($GetData, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($GetData, CURLOPT_POSTFIELDS, $POST_DATA);
            $HttpCode=curl_getinfo($GetData, CURLINFO_HTTP_CODE);
            $CurlError=curl_error($GetData);
            $XmlDataString=curl_exec($GetData);
            $xml=simplexml_load_string($XmlDataString);
            /*echo "<pre>";print_r($xml);*/
            curl_close($GetData);

            $AppTranID = $xml->Transaction->AppTranID;
            /*$Status = $xml->Transaction->Status;*/
            $TransactionID = $xml->Transaction->TransactionID;
            $BankTransactionNo = $xml->Transaction->BankTransactionNo;
            $BankRefNo = $xml->Transaction->BankRefNo;
            $BankID = $xml->Transaction->BankID;
            $TransactionDate = $xml->Transaction->TransactionDate;
            $Amount = $xml->Transaction->Amount;
            $PortalFee = $xml->Transaction->PortalFee;
            $TotalAmount = $xml->Transaction->TotalAmount;
            $Mobile = $xml->Transaction->Mobile;
            $Email = $xml->Transaction->Email;
            $Name = $xml->Transaction->Name;
            $ud1 = $xml->Transaction->ud1;
            $ud2 = $xml->Transaction->ud2;
            $ud3 = $xml->Transaction->ud3;
            $ud4 = $xml->Transaction->ud4;
            $ud5 = $xml->Transaction->ud5;
            $TransErrorMsg = $xml->Transaction->TransErrorMsg;
            $TxnUniqueNo='';
            $Api_Status = $xml->Transaction->Status;
            ////if ($Api_Status=="Success") {echo "Flag->".$m_paid_flag=TRUE;} //SSL - 09/04/21
            
            $msg = $Api_Status.'|'.$AppTranID.'|'.$BankTransactionNo.'|'.$BankRefNo.'|'.$BankID.'|'.$Amount.'|'.$ud1.'|'.$ud2.'|'.$ud3.'|'.$ud4.'|'.$ud5.'|'.$TransactionID.'|'.$Name.'|'.$TotalAmount.'|'.$PortalFee.'|'.$TransErrorMsg.'|'.$TxnUniqueNo;
            if($Api_Status!="")
            {
                //[$DonotRedirect = 1 : dont show alert of success/failure , $UpdApiPayTyp = 4:Payment Status updatation through student login]
                $DonotRedirect = 1; 
                echo "AAAA".$UpdApiPayTyp = 4; 
                include("../".PAYMENT_RESP_URL_1);
                $cnt++;
                $ArrOfApiStatus[] = $Api_Status;
                ?>
                <script>
                    /*window.setTimeout('location.reload()', 3000);*/
                    $(document).ready(function(){
                    location.reload(true);
                    });
                </script>
                <?php
            }  
        }
    }

    $ApiStatusCount = SizeOf($ArrOfApiStatus);
    if($PendingPayReqCount==$ApiStatusCount)
    {
        $IsPendingPayReq = "False";
    }
    else
    {
        $IsPendingPayReq = "True";
    }
    return $IsPendingPayReq;
}