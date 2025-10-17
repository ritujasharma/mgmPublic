<!doctype html>
<html>
    <head>
        <meta charset="utf-8">
        <title>Normal Transaction</title>
        <style>
            body{
            font-family:Verdana, sans-serif	;
            font-size::12px;
            }
            .wrapper{
            width:980px;
            margin:0 auto;	
            }
            table{

            }
            tr{
                padding:5px
            }
            td{
            padding:5px;	
            }
            input{
            padding:5px;	
            }
        </style>
    </head>
    <body>
        <?php $PayUrl = "paymentStatusTestPay.php";?>
        <div class="wrapper">
            <form  action='<? echo $PayUrl; ?>' method="post" name="TrnReqFrm" id="TrnReqFrm">
            <table>
                <tr>
                    <td><input type="text" value="108" id="mid" name="mid" ></td> 
                    <td><input type="text" value="19179029" id="paymentId" name="paymentId" ></td> 
                    <td><input type="text" value="" id="referenceNo" name="referenceNo"  ></td>
                    <td><input type="text" value="" id="status" name="status"  ></td>
                    <td><input type="text" value="Getepay.merchant61062@icici" id="terminalId" name="terminalId"  ></td>
                </tr>
            </table>
            <input type="submit" name="" id="" value="pay now">
        </form>
        </div>
    </body>
</html>