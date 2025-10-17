
<?
	include("ParamConfig.php");
	if(PARAM_CONFIG_MODE=='MUHS')
	{
		$header = '
		<table style="width: 100%;">
			<tr>
				<td width="10%">
						<img src="../shared/images/logo.png" height="75" width="100" class="img" class="img-responsive">
				</td>
				<td align="left" colspan="0" width="90%">
						<div style="padding-bottom:05px !important;font-size:21px;font-family: mangal;">महाराष्ट्र आरोग्य विज्ञान विद्यापीठ, नाशिक</div>
						<div style="padding-bottom:05px !important;font-size:18x;">MAHARASHTRA UNIVERSITY OF HEALTH SCIENCES, NASHIK</div>
						<div style="padding-bottom:05px !important;font-size:13px;font-family: mangal;">दिंडोरी रोड,म्हसरूळ, नाशिक ४२२००४</div>
						<div style="padding-top:05px !important;font-size:12px;">Dindori Road, Mhasrul, Nashik - 422004</div>
				</td>
			</tr>
		</table>';

		$footer = '	<table width="100%" style="border:0px !important;">
						<tr>
							<td width="33.33%" align="left" style="font-size:11px !important; border:0px;">Print Date:'.$date.'</td>
							<td width="33.33%"  style="font-size:11px; border:0px !important; text-align:center;">Page {PAGENO} of {nb}</td>
							<td width="33.33%" style="font-size:11px; border:0px !important;"></td>
						</tr>
					</table>';
	}
	else 
	{?>
		<table style="width: 100%;">
			<tr>
				<td width="10%">
					<img src="../../<? echo UNIVERSITY_LOGO_FRONT;?>" height="75" width="100" class="img img-responsive">
				</td>
				<td align="left" colspan="0" width="90%">
					<div style="padding-bottom:05px !important;font-size:18x;"><? echo UNIVERSITY_NAME; ?></div>
				</td>
			</tr>
		</table><?
	}
	

	