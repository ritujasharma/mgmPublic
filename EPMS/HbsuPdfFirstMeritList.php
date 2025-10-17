<?php
require_once ("shared/config.php");
require_once ("shared/ParamConfig.php");
require_once ("shared/header_index.php");
$AM=$_REQUEST['AM'];
?>
<html>
<hr style="margin-top:0px; margin-bottom:20px; border:0; border-top:10px solid #b71515;">
<head>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
<style type="text/css">
    table thead tr {
		background-color:#d8d6d4;
	}
	table thead th {
		font-size:12px;
		padding:3px !important;
		padding-left:05px !important;
	}
	table tbody td {
		font-size:12px;
		padding:2px !important;
		padding-left:05px !important;
	}
    .body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: absolute;left: 0;top: 0;width: 100%;height: 100%;display: none;}
    .body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<script type="text/javascript">
	function EnableDisable()
    {
		if($("#AcceptChkBox").prop("checked") == true)
        {
            $("#BtnProceed").prop("disabled",false);
        }
        else
        {
            $("#BtnProceed").prop("disabled",true);
        }
	}
</script>
</head>
<body>
<div class="container-fluid" style="width: 95%;">
<form method="post" name="ApplyPgCet" id="ApplyPgCet" autocomplete="off" class="form-group">
    <div style="margin-top:50px;">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-6" style="margin-bottom:0px;">
                        <h4><b>First Merit List</b></h4>
                    </div>
                    <div class="col-md-6">
                       <!--  <input class="btn btn-primary" type="button" name="Entpdf" id="Entpdf" onclick='ToPdf();' value="Download PDF" style="margin-top:3px; float: right;" /> -->
                       <?php if(PARAM_CONFIG_MODE=='SRTMU' && $_GET['AM'] == 'Nw=='){ ?>
                       <a href="ApplyPgCetPDF.php" style="margin-top:3px; float: right;" class="btn btn-primary" target="_blank">Download PDF</a>
                       <?php } ?>
                    </div>
                </div>
            </div>
        
			<div class="panel-body" style="background-color:#eeeeee;">
                <table id="myTable" class="table table-hover">
                    <thead>
                        <tr>
                            <th style="text-align:center;">Sr No.</th>
                            <th style="text-align:left;">College Name</th>
                            <th style="text-align:left;">Course Name</th>
                            <th style="text-align:center;">View Merit List</th>
                        </tr>
                    </thead>
                    <?
                    $ArrOfCollegeName=['Elphinstone College','Elphinstone College','Elphinstone College','Elphinstone College','SYDENHAM COLLEGE OF COMMERCE AND ECONOMICS','SYDENHAM COLLEGE OF COMMERCE AND ECONOMICS','SYDENHAM COLLEGE OF COMMERCE AND ECONOMICS','Elphinstone College','SYDENHAM COLLEGE OF COMMERCE AND ECONOMICS','SYDENHAM COLLEGE OF COMMERCE AND ECONOMICS'];
                    $ArrOfCourseName=['Bachelor Of Science','Bachelor of Science - Biotechnology','Bachelor of Science - Information Technology','Bachelor of Arts','Bachelor of Commerce ( Banking & Insurance )','Bachelor of Commerce','Bachelor of Management Studies Science','Bachelor of Commerce','Bachelor of Management Studies MCVC','Bachelor of Management Studies Commerce'];
                    $ArrOfFilePath=['Notification\FIRST_Elph_B.Sc.pdf','Notification\FIRST_Elph_B.Sc_Bio.pdf','Notification\FIRST_Elph_B.Sc_IT.pdf','Notification\FIRST_Elph_BA.pdf','Notification\FIRST_SYD_BBI.pdf','Notification\FIRST_SYD_BCOM.pdf','Notification\FIRST_SYD_BMS_Science.pdf','Notification\FIRST_Elph_B.Comm.pdf','Notification\FIRST_SYD_BMS_MCVC.pdf','Notification\FIRST_SYD_BMS_commerce.pdf'];
                   
                    ?>
                    <tbody>
                        <?
                        foreach($ArrOfCollegeName as $Index1 => $SingleClgName)
                        {
                        ?>
                        <tr>
                            <td style="text-align:center;"><? echo ++$Counters; ?></td>
                            <td style="text-align:left;"><? echo $SingleClgName; ?></td>
                            <td style="text-align:left;"><? echo $ArrOfCourseName[$Index1]; ?></td>
                            <td style="text-align:center;"><a target="_blank" href="<? echo $ArrOfFilePath[$Index1]; ?>">View Merit List</a></td>
                        </tr>
                        <?
                        }
                        ?>
                    </tbody>
                </table>
			</div>
		</div>
    </div>
</form>
</div>
<?php require_once("./shared/footer.php"); ?>
</html>