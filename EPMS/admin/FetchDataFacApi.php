<?
require_once("../shared/shared_files.php");
print_r($ApiArrOfHrmsDetails);

$ApiStat=$ApiArrOfHrmsDetails[0];
if($ApiStat=='1')
{
	$ApiUrl=$ApiArrOfHrmsDetails[1];
	$ApiPwd=$ApiArrOfHrmsDetails[2];

	$GetData=curl_init();
	curl_setopt($GetData, CURLOPT_URL, $ApiUrl);
	curl_setopt($GetData, CURLOPT_HTTPHEADER, array('Api-Id: API_HRM_001','Token:'.$ApiPwd,'Transaction-Id: 20193005_HVM_GHM_ACS','Requester-Identity: c33c9833-d99d-4280-abce-5c8e94a2b58c','Requested-Datetime: 1552626751','Last-Receive-Data-Datetime: 1552626720','Request-Id: 1559559828_HRM002','Requesting-Source-System-Id: 24', 'Content-Type: application/json'));
	curl_setopt($GetData, CURLOPT_SSL_VERIFYPEER, false);
	curl_setopt($GetData, CURLOPT_RETURNTRANSFER, true);
	$HttpCode=curl_getinfo($GetData, CURLINFO_HTTP_CODE);
	$CurlError=curl_error($GetData);
	$JsonDataString=curl_exec($GetData);
	$ArrayData=json_decode($JsonDataString, true);
	curl_close($GetData);
	//print_r($ArrayData);
	
	foreach($ArrayData as $Key => $SingleArray)
	{
		if ($Key=='hrm_staff_members') 
		{
			foreach ($SingleArray as $SignleKey => $Singlevalue) 
			{
				unset($ArrayTeacharValue);
				unset($ArrayTeacharKey);
				foreach ($Singlevalue as $Skey => $Svalue) 
				{
					
					if ($Skey=='address') 
					{
						foreach ($Svalue as $Addresskey => $Addressvalue) 
						{
							//echo "<br>".$Addresskey.":->".$Addressvalue;
							$ArrayTeacharValue[]=$Addressvalue;
							$ArrayTeacharKey[]=$Addresskey;
						}
					}
					else
					{
						//echo "<br>".$Skey.":->".$Svalue;
							$ArrayTeacharValue[]=$Svalue;
							$ArrayTeacharKey[]=$Skey;
					}
				}

				/*print_r($ArrayTeacharValue);echo "<br>";*/
				//print_r($ArrayTeacharKey);echo "<br>";
				$ArrTeacherProfileCol=['TId', 'TeacherId', 'TeacherNo', 'OldCgCode', 'Initial', 'FullName', 'MiddleName', 'LastName', 'FullNameF', 'MiddleNameF', 'LastNameF', 'Dob', 'Mobile', 'EmailId', 'PhotoPath', 'Category', 'Gender', 'Address', 'Pincode', 'Aadhaar', 'CfFacId', 'CgCode', 'CgId', 'LoginId', 'ProfileStat', 'IsColgAppr', 'IsRelieved', 'LoginOtp', 'TeacherTyp'];
				$ArrApiTblTchProf=['0','TeacherId','2','3','FullName','MiddleName','LastName','7','Address','9','Gender','Mobile','EmailId','13','14','CgId','16','17','18','Dob','20','21','22','23','24','25','26','27','28','CfFacId','30','31','32','33','34','35','36','37','38','39','40','41','42','43','44','45','46','47'];
				foreach ($ArrTeacherProfileCol as $Teacherkey => $Teachervalue) 
				{
					//$SqlIns="INSERT INTO `TeacherProfile`(`TId`, `TeacherId`, `TeacherNo`, `OldCgCode`, `Initial`, `FullName`, `MiddleName`, `LastName`, `FullNameF`, `MiddleNameF`, `LastNameF`, `Dob`, `Mobile`, `EmailId`, `PhotoPath`, `Category`, `Gender`, `Address`, `Pincode`, `Aadhaar`, `CfFacId`, `CgCode`, `CgId`, `LoginId`, `ProfileStat`, `IsColgAppr`, `IsRelieved`, `LoginOtp`, `TeacherTyp`) VALUES ('',)";
					
					$Position=array_search($Teachervalue, $ArrApiTblTchProf);
					if ($Position!="") 
					{
						$$Teachervalue=$ArrayTeacharValue[$Position];
					}
					
				}
				$CheckDup=get_val("select TeacherId from TeacherProfile where TeacherId='$TeacherId' limit 1","TeacherId");
				if ($CheckDup=="") 
				{	
					$Insert++;
					$SqlIns="INSERT INTO `TeacherProfile`(`TId`, `TeacherId`, `TeacherNo`, `OldCgCode`, `Initial`, `FullName`, `MiddleName`, `LastName`, `FullNameF`, `MiddleNameF`, `LastNameF`, `Dob`, `Mobile`, `EmailId`, `PhotoPath`, `Category`, `Gender`, `Address`, `Pincode`, `Aadhaar`, `CfFacId`, `CgCode`, `CgId`, `LoginId`, `ProfileStat`, `IsColgAppr`, `IsRelieved`, `LoginOtp`, `TeacherTyp`) VALUES 
							('', '$TeacherId', '$TeacherNo', '$OldCgCode', '$Initial', '$FullName', '$MiddleName', '$LastName', '$FullNameF', '$MiddleNameF', '$LastNameF', '$Dob', '$Mobile', '$EmailId', '$PhotoPath', 
							'$Category', '$Gender', '$Address', '$Pincode', '$Aadhaar', '$CfFacId', '$CgCode', '$CgId', 
							'$LoginId', '$ProfileStat', '$IsColgAppr', '$IsRelieved', '$LoginOtp', '$TeacherTyp')";
					$Res=fexecute($SqlIns);
				}
				else{
					$Duplicate++;
				}
			}
		}
	}

	?>
	<h3 style="color:green; text-align:center;"><? echo $Insert; ?> Teaher Data Synchronized Successfully...!</h3>
	<h3 style="color:green; text-align:center;"><? echo $Duplicate; ?> Duplicate Teaher Data Found...!</h3>
<?
}
?>