<!-- This page will be on local machinme -->
<?php
date_default_timezone_set('Asia/Kolkata');
$TimeStamp = date('Y-m-d h:i:sa');
require_once("./shared/config.php");
require_once("./shared/funclib/func_alert.php");
require_once("./shared/funclib/func_fetch.php");

$UploadedByIp=$_SERVER['REMOTE_ADDR']; 
$result = fexecute("SHOW DATABASES");
while ($row = mysqli_fetch_array($result)) 
{ 
	if ( strpos( $row[0], 'EDPS' ) !== false OR strpos( $row[0], 'iums' ) !== false OR strpos( $row[0], 'campusiu' ) !== false OR strpos( $row[0], 'EPMS' ) !== false)
	{
		$ArrOfPrjUrlsLocal[] = "local-".$row[0];
	}
}

$ArrOfPrjUrls=
array(
    'http://uom.campus-iums.com/MGM/',
    'http://uom.campus-iums.com/BEDPS/',
    'http://uom.campus-iums.com/SUK/',
    'http://uom.campus-iums.com/AEDPS/',
    'http://uom.campus-iums.com/SNEDPS/',
    'http://uom.campus-iums.com/GCEDPS/',
    'http://uom.campus-iums.com/kksu/',
    'http://uom.campus-iums.com/GEDPS/',
    'http://uom.campus-iums.com/HBSU/',
    'http://uom.campus-iums.com/REDPS/',
    'http://uom.campus-iums.com/SEDPS/',
    'http://uom.campus-iums.com/MUHS/',
    'http://uom.campus-iums.com/YCMOU/',
    'http://uom.campus-iums.com/KKH/',
    'http://uom.campus-iums.com/RS/',
    'http://43.240.65.233/~campusiums/DMIMS_EPMS/',
    // 'https://exams.mgmuhsonline.in/',
    'https://ssuhsonline.in/',
    'https://hbsu.campus-iums.com/',
    'https://ramtek.campus-iums.com/',
    'https://ramtek.campus-iums.com/ODL/',
    'https://mu.campus-iums.com/',
    'https://suk.campus-iums.com/',
    'https://campus-iums.com/EDPS/',
    'https://campus-iums.com/EDPS_UAT/',
    'https://campus-iums.com/SEDPS/',
    'https://campus-iums.com/GEDPS/',
    'https://campus-iums.com/PEDPS/',
    'https://campus-iums.com/AMEDPS/',
    'https://campus-iums.com/AEDPS/',
    'https://campus-iums.com/NMUEDPS/',
    'https://campus-iums.com/BEDPS/',
    'https://campus-iums.com/SNEDPS/',
    'https://emuhs.muhsresult.in/',
    'https://exams.kimskarad.in/',
);

if (!empty($ArrOfPrjUrlsLocal)) 
{
	$ArrOfPrjUrls = array_merge($ArrOfPrjUrls,$ArrOfPrjUrlsLocal);
}

// 'https://13.233.35.90/'
function LogRecords($JsonArray,$FileName)
{
	$LogString=json_encode($JsonArray, JSON_UNESCAPED_SLASHES);
    $mode = (!file_exists($FileName)) ? 'w':'a';
    $logfile = fopen($FileName, $mode);
    fwrite($logfile, "\r\n ". $LogString);
    fclose($logfile);
}
if (isset($_POST['submit'])) 
{
	extract($_POST);
	$TotalIntanceUploaded = 0;
	if ($_FILES['uploadfile'] != '' && $_POST['DirName'] != '' && $_POST['instance'] != '')
	{
		// echo "<pre>"; print_r($_POST); print_r($_FILES); exit;
		// To which directory file is to be uploaded
		$Directoty = $_POST['DirName'];
		foreach($instance as $indexUrl => $PrjUrl)
		{
			$total = count($_FILES['uploadfile']['name']);
			for($i=0; $i<$total; $i++)
			{
				$name  = $_FILES['uploadfile']['name'][$i];
				$filename  = $_FILES['uploadfile']['tmp_name'][$i];
				$handle    = fopen($filename, "r");
				$data      = fread($handle, filesize($filename));
				$POST_DATA = array(
				  'uploadedFileData' => base64_encode($data), // File content
				  'uploadfile' => $name, // File name
				  'uploadDirName' => $Directoty // To which directory file is to be uploaded
				);

				$curl = curl_init();
				curl_setopt($curl, CURLOPT_URL, $PrjUrl.'PageCopy.php');
				curl_setopt($curl, CURLOPT_TIMEOUT, 30);
				curl_setopt($curl, CURLOPT_POST, 1);
				curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
				curl_setopt($curl, CURLOPT_POSTFIELDS, $POST_DATA);
				curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0); // skip sslc veri
				curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0); // skip sslc veri
				curl_setopt($curl, CURLOPT_FOLLOWLOCATION, 0); // skip sslc veri
				$response = curl_exec($curl);
				curl_close ($curl);

				$LogString=array($type,array("Instance"=>$instance[$indexUrl],"Directory" =>$DirName, "FileName" =>$name ,"TimeStamp"=>$TimeStamp,"Ip"=>$UploadedByIp));
				LogRecords($LogString,"CustomLogs/UploadPageLog.txt");
			}
			$TotalIntanceUploaded++;
		}
		if ($TotalIntanceUploaded != 0) 
		{
			?>
			<script type="text/javascript">alert("Pages Uploaded On <?php echo $TotalIntanceUploaded; ?> Instance...!!");</script>
			<?
		}
	}
	if ($_POST['query'] != '')
	{
		// echo "<pre>"; print_r($_POST); exit;
		$Query=$_POST['query'];
		$QueryReplaced=str_replace(" ","Peter",$Query);
		$QueryEncoded=base64_encode($QueryReplaced);
		foreach($instance as $indexUrl => $PrjUrl)
		{
			if ( strpos( $PrjUrl, 'local' ) !== false )
			{
				// To update local database
				$LocalDbName = explode('-',$PrjUrl);
				$DatabaseName = $LocalDbName[1];
				
				$PrjUrl = "http://192.168.1.188:81/Dev/EPMS/";
				?>
				<script>
				window.open('<? echo $PrjUrl;?>DbMainQuery.php?local=yes&DatabaseName=<?echo $DatabaseName;?>&Query=<?echo $QueryEncoded;?>');
				</script>
				<?php
			}
			else
			{
				?>
				<script>
				window.open('<? echo $PrjUrl;?>DbMainQuery.php?Query=<?echo $QueryEncoded;?>');
				</script>
				<?php
			}
		    $LogString=array($type,array("Instance"=>$PrjUrl, "DbQuery" =>$Query ,"TimeStamp"=>$TimeStamp));
			LogRecords($LogString,"CustomLogs/UploadQueryLog.txt");
		}
	}
	?><script>window.location = "PageUpload.php";</script><?php
}
?>

<!DOCTYPE html>
<html>
<head>
	<title>Page Upload</title>
	<style type="text/css">
		table thead tr {
			background-color:#131d38;
			color: #fff;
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
		.text-center{ text-align: center; }
		.main-div { margin-top: 2%; }
		#PhpPageUploadDiv { display: none; }
		#QueryDiv { display: none; }
		.UATClr{ color:red;font-weight: bold; }
		.LOCALClr{ color:blue;font-weight: bold; }
		.LIVEClr{ color:green;font-weight: bold; }
	</style>
	<link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
	<script src="js/jquery.min.js"></script>
	<script src="bootstrap/js/bootstrap.min.js"></script>
</head>
<body>
	<?php 
	$ArrTyp = ['Upload Page','Add Query'];
	$ArrTypOption = ['upload','query'];
	$ArrDir = ["Main","admin","shared","shared/funclib","js","test"];
	?>
<form enctype="multipart/form-data" encoding="multipart/form-data" method="post" id="UploadAdd" name="UploadAdd" action="PageUpload.php">
<div class="container main-div">
	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Upload Pages</strong></div>
		<div class="panel-body" style="background-color:#EEEEEE;">
			<div class="row">
				<div class="col-md-3">
					<label>Page/Query</label>
					<select name="type" id="type" class="form-control" required="required">
						<option value="">Select</option>
						<?php 
							foreach ($ArrTyp as $Index => $TypName)
							{
								?>
								<option value="<?php echo $ArrTypOption[$Index]; ?>"><?php echo $TypName; ?></option>
								<?php
							}
						?>
					</select>
				</div>
			</div>
			<br>
			<!-- Div Upload Pages -->
			<div class="row" id="PhpPageUploadDiv">
				<div class="col-md-3">
					<label>Php Pages</label>
					<input type="file" name="uploadfile[]" id="uploadfile" class="form-control" multiple="multiple">
				</div>
				<div class="col-md-3">
					<label>Directory</label>
					<select name="DirName" id="DirName" class="form-control">
						<option value="">Select</option>
						<?php 
							foreach ($ArrDir as $Index => $DirName)
							{
								if ($DirName == 'Main') { $OptionVal = '.'; }else{ $OptionVal = $DirName; }
								?>
								<option value="<?php echo $OptionVal; ?>"><?php echo $DirName; ?></option>
								<?php
							}
						?>
					</select>
				</div>
			</div>
			<!-- Div Upload Pages -->

			<!-- Div Query -->
			<div class="row" id="QueryDiv">
				<div class="col-md-12">
					<label>Enter Query</label>
					<!-- <input type="text" name="query" id="query" class="form-control" placeholder="Enter Query"> -->
					<textarea type="text" name="query" id="query" class="form-control" rows="3"></textarea>
				</div>
			</div>
			<!-- Div Query -->

			<br>
			<!-- Div Instance -->
			<div class="row" id="DivInstance">
				<div class="col-md-12 table-responsive">
					<table class="table table-hover">
						<thead>
							<th class="text-center">Sr. No.</th>
							<th>Instance Name</th>
							<th class="text-center">
								<input type="button" style="width:100px;" id="SelectAll" value="Select All" class="btn btn-primary btn-xs" onclick="SelectAllInstance()" />
								<br><br>
								<input type="button" style="width:100px;" id="UatAll" value="UAT" class="btn btn-primary btn-xs" onclick="SelectAllUAT()" />
								<input type="button" style="width:100px;" id="LiveAll" value="LIVE" class="btn btn-primary btn-xs" onclick="SelectAllLive()" />
								<input type="button" style="width:100px;" id="LocalAll" value="LOCAL" class="btn btn-primary btn-xs" onclick="SelectAllLocal()" />
							</th>
						</thead>
						<tbody>
						<?php 
						$i = 0;
						foreach($ArrOfPrjUrls as $PrjUrl)
						{
							if ( strpos( $PrjUrl, 'uom' ) !== false )
							{
								$Class = "UAT";
							}
							elseif ( strpos( $PrjUrl, 'local' ) !== false )
							{
								$Class = "LOCAL";
							}
							else
							{
								$Class = "LIVE";
							}
							if ($Class == 'UAT'){ $UrlClr = "UATClr"; }
							elseif ($Class == 'LOCAL'){ $UrlClr = "LOCALClr"; }
							elseif ($Class == 'LIVE'){ $UrlClr = "LIVEClr"; }
							?>
							<tr>
								<td class="text-center <?php echo $UrlClr; ?>"><?php echo ++$i; ?></td>
								<td class="<?php echo $UrlClr; ?>"><?php echo $PrjUrl; ?></td>
								<td class="text-center">
									<input type="checkbox" name="instance[]" 
									value="<?php echo $PrjUrl; ?>" class="<?php echo $Class; ?>">
								</td>
							</tr>
							<?php
						}
						?>
						</tbody>
					</table>
				</div>
			</div>
			<!-- Div Instance -->
			<div class="row" id="SubmitDiv">
				<div class="col-md-3" style="margin-top: 25px;">
					<input type="submit" name="submit" value="Upload" class="btn btn-info" onclick="return chekData()">
				</div>
			</div>
		</div>
	</div>
</div>
</form>

<script type="text/javascript">
	$( "#type" ).change(function()
	{
	  	var type = $(this).val();
	  	// alert(type);
	  	if (type == 'upload') 
	  	{ 
	  		$("#PhpPageUploadDiv").show(); 
	  		$("#QueryDiv").hide();
	  		$("#query").val("");
	  	 	$("input[name='submit']").val('Upload Pages'); 
	  	}
	  	else if (type == 'query')
	  	{
	  		$("#QueryDiv").show(); 
	  		$("#PhpPageUploadDiv").hide();
			$('#uploadfile').val("");
			$('#DirName').val("");
	  		$("input[name='submit']").val('Add Query'); 
	  	}
	  	else
	  	{
	  		$("#QueryDiv").hide();
	  		$("#PhpPageUploadDiv").hide(); 
	  	}
	});

	function chekData()
	{
		var type = $('#type').val();

		var checkboxes = document.getElementsByName('instance[]');
		var checked = checkboxes.length;
		var getChecked = 0;
		var i;
		for (i = 0; i < checked; i++) 
		{ 
			// console.log(checkboxes[i].value);
			if (checkboxes[i].checked) { getChecked = getChecked+1; }
		}
		if (getChecked == 0) { alert("Please Select Instance...!"); } 
		
		if (type == 'upload')
		{
			// var pages $("#uploadfile").val();
			
		    if($('#uploadfile')[0].files.length === 0) { alert("Attachment Required...!"); return false; }
			var dirname = $("#DirName").val();
			if (dirname =='') { alert("Select Upload Directory...!"); return false; } 
		}
	  	else if (type == 'query')
	  	{ 
	  		var userQry = $("#query").val();
	  		if (userQry =='') { alert("Please Enter Query...!"); return false; } 
	  	}
	  	else
	  	{
			return true;
	  	}
	}

	function SelectAllInstance()
	{
		var checkboxes = document.getElementsByName('instance[]');
		var button = document.getElementById('SelectAll');

		if(button.value == 'Select All'){
			button.value = 'Remove All';
			for (var i in checkboxes){
				checkboxes[i].checked = 'FALSE';
			}
		}
		else{
			button.value = 'Select All';
			for (var i in checkboxes){
				checkboxes[i].checked = '';
			}
		}
	}
	function SelectAllLocal() 
	{
		var checkboxes = document.getElementsByClassName('LOCAL');
		var button = document.getElementById('LocalAll');

		if(button.value == 'LOCAL'){
			button.value = 'Remove';
			for (var i in checkboxes){
				checkboxes[i].checked = 'FALSE';
			}
		}
		else{
			button.value = 'LOCAL';
			for (var i in checkboxes){
				checkboxes[i].checked = '';
			}
		}
	}
	function SelectAllUAT() 
	{
		var checkboxes = document.getElementsByClassName('UAT');
		var button = document.getElementById('UatAll');

		if(button.value == 'UAT'){
			button.value = 'Remove';
			for (var i in checkboxes){
				checkboxes[i].checked = 'FALSE';
			}
		}
		else{
			button.value = 'UAT';
			for (var i in checkboxes){
				checkboxes[i].checked = '';
			}
		}
	}
	function SelectAllLive() 
	{
		var checkboxes = document.getElementsByClassName('LIVE');
		var button = document.getElementById('LiveAll');

		if(button.value == 'LIVE'){
			button.value = 'Remove';
			for (var i in checkboxes){
				checkboxes[i].checked = 'FALSE';
			}
		}
		else{
			button.value = 'LIVE';
			for (var i in checkboxes){
				checkboxes[i].checked = '';
			}
		}
	}
</script>
</body>
</html>