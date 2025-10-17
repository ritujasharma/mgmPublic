<?php 

    $ArrCompulsory = ['0','1','2','3','4','5','6','7','8','9','10','11','12','13','14','15','16','17'];

    foreach ($ArrCompulsory as $key => $value)
    {
        if ($column[$value] === '') { $EmptyVal = '1'; }
    }
    // all required fields array
    if ($EmptyVal == 1)
    {
        $ShowError = 1;
        $Message = "Please Enter All Column Data";
        $ArrError[] = array($counter,"-","-",$Message);
        $DisplayMessage ='True';
        $EmptyVal = '';
        $Message = '';
        $ShowError = '';
        ?><script type="text/javascript">$('#MasterUpload').val('');</script><?
    }
    else
    {
    	// College Code
    	$CgCode = $column[11];
    	$DupliCgId=get_val("SELECT CgId FROM " . TABLE_COLLEGE . " where EntryStat='1' AND CgCode='$CgCode' limit 1","CgId");
		if($DupliCgId!="")
	    {
            $ShowError = 1;
            $Message = "Duplicate College Code";
            $ArrError[] = array($counter,$CgCode,"-",$Message);
            $DisplayMessage ='True';
            $EmptyVal = '';
            $Message = '';
            $ShowError = '';
            ?><script type="text/javascript">$('#MasterUpload').val('');</script><?
	    }
	    else
		{
        	// Faculty code
           	unset($CfFcId);
           	if (preg_match('/[\'^£$%&*()}{@#~?.><>|=_+¬-]/', $column[0]))
			{
                $ShowError = 1;
                $Message .= "Only Comma is Allowed In Faculty, ";
			}
			else
			{
                $ExpFaculty = explode(',', $column[0]);
                // To Remove Empty Ele In array
                $FACULTY = array_filter($ExpFaculty);
                $result=array_diff($FACULTY,$ArrFaculty);
                if(!empty($result))
                {
                    $ShowError = 1;
                    $Message .= "Invalid Faculty, ";
                }
                else
                {
                    foreach ($FACULTY as $key => $value)
                    {   
                        if ($key == 0) {
                            $CfFcId = '|'.$value.'|'; 
                        }else{
                            $CfFcId .= $value.'|'; 
                        }
                    }
                }
            }

            // College Status
           	unset($CfCgStat);
           	if (preg_match('/[\'^£$%&*()}{@#~?.><>|=_+¬-]/', $column[1]))
			{
                $ShowError = 1;
                $Message .= "Only Comma Is Allowed In College Status, ";
			}
			else
			{
                $ExpCollegeStat = explode(',', $column[1]);
                // To Remove Empty Ele In array
                $CollegeStat = array_filter($ExpCollegeStat);
                $result=array_diff($CollegeStat,$ArrClgStat);
                if(!empty($result))
                {
                    $ShowError = 1;
                    $Message .= "Invalid College Status, ";
                }
                else
                {
                    foreach ($CollegeStat as $key => $value)
                    {   
                        if ($key == 0) {
                            $CfCgStat = '|'.$value.'|'; 
                        }else{
                            $CfCgStat .= $value.'|'; 
                        }
                    }
                }
			}
             // College Category
           	unset($CfCgCate);
           	if (preg_match('/[\'^£$%&*()}{@#~?.><>|=_+¬-]/', $column[2]))
			{
			    $ArrError[] = array($counter,' ('.$column[2].')');
                $ShowError = 1;
                $Message .= "Only Comma Is allowed In College Category, ";
			}
			else
			{
                $ExpCollegeCategory = explode(',', $column[2]);
                // To Remove Empty Ele In array
                $CollegeCategory = array_filter($ExpCollegeCategory);
                $result=array_diff($CollegeCategory,$ArrCollegeCate);
                if(!empty($result))
                {
                    $ArrError[] = array($counter,'Invalid College Category ('.$column[2].')');
                    $ShowError = 1;
                    $Message .= "Invalid College Category, ";
                }
                else
                {
                    foreach ($CollegeCategory as $key => $value)
                    {   
                        if ($key == 0) {
                            $CfCgCate = '|'.$value.'|'; 
                        }else{
                            $CfCgCate .= $value.'|'; 
                        }
                    }
                }
        	}
             // College Type
           	unset($CfCgType);
           	if (preg_match('/[\'^£$%&*()}{@#~?.><>|=_+¬-]/', $column[3]))
			{
                $ShowError = 1;
                $Message .= "Only Comma Is allowed In College Type, ";
			}
			else
			{
                $ExpCollegeType = explode(',', $column[3]);
                // To Remove Empty Ele In array
                $CollegeType = array_filter($ExpCollegeType);
                $result=array_diff($CollegeType,$ArrCollegeType);
                if(!empty($result))
                {
                    $ShowError = 1;
                    $Message .= "Invalid College Type, ";
                }
                else
                {
                    foreach ($CollegeType as $key => $value)
                    {   
                        if ($key == 0) {
                            $CfCgType = '|'.$value.'|'; 
                        }else{
                            $CfCgType .= $value.'|'; 
                        }
                    }
                }
            }

            // Minority
            if ($column['4'] == 'na' || $column['4'] == 'NA')
            {
                $CfCgMin = 0;
            }
            elseif (!in_array($column[4], $ArrClgMinority))
            {
                $ShowError = 1;
                $Message .= "Invalid College Minority Type, ";
            }
            else
            {
            	$CfCgMin = $column[4];
            }

            // state
            
            if (!in_array($column[5], $ArrState))
            {
                $ShowError = 1;
                $Message .= "Invalid State, ";
                $State = '';
            }
            else
            {
            	$State = $column[5];
            }
           	
           	if (!empty($State)) 
           	{
           		// Division
               	$Division = $column[6];
                //reusable array 
                if (!in_array($Division, $ArrCfDivision))
                {
                    $GetCfDivision = get_val("SELECT DivId from ". TABLE_DIVISION ." WHERE StateId='$State' AND DivId='$Division' limit 1","DivId");
                    if (empty($GetCfDivision))
                    {
                        $ShowError = 1;
                        $Message .= "Invalid Division, ";
                        $CfDivision = '';
                    }
                    else
                    {
                        $ArrCfDivision[]=$GetCfDivision;
                    }
                    
                }
                $IndexCfDivision=array_search($Division,$ArrCfDivision);
                $CfDivision=$ArrCfDivision[$IndexCfDivision];

                if (!empty($CfDivision))
                {
                    // District
                    $District = $column[7];
                    //reusable array 
                    if (!in_array($District, $ArrDistrict))
                    {
                        $cond="where CfDivId='$CfDivision'";

                        $GetDistrict = get_val("SELECT CfDsId from ". TABLE_DISTRICT . " $cond and DsStat='1' AND CfDsId='$District' limit 1","CfDsId");
                        
                        if (empty($GetDistrict))
                        {
                            $ShowError = 1;
                            $Message .= "Invalid District, ";
                            $CfDsId = '';
                        }
                        else
                        {
                            $ArrDistrict[]=$GetDistrict;
                        }
                        
                    }
                    $IndexDistrict=array_search($District,$ArrDistrict);
                    $CfDsId=$ArrDistrict[$IndexDistrict];

                    if (!empty($CfDsId))
                    {
                        // Taluka
                        $Taluka = $column[8];
                        //reusable array 
                        if (!in_array($Taluka, $ArrTaluka))
                        {
                            $cond=" WHERE CfTnDsId='$CfDsId'";

                            $GetTaluka = get_val("SELECT CfTnId from ". TABLE_TOWNS . " $cond and TnStat='1' AND CfTnId='$Taluka' limit 1","CfTnId");
                            
                            if (empty($GetTaluka))
                            {
                                $ShowError = 1;
                                $Message .= "Invalid Taluka, ";
                            }
                            else
                            {
                                $ArrTaluka[]=$GetTaluka;
                            }
                            
                        }
                        $IndexTaluka=array_search($Taluka,$ArrTaluka);
                        $CfTnId=$ArrTaluka[$IndexTaluka];
                    }
                    
                }
                
                
                $DsCode=get_val("Select DsCode from " . TABLE_DISTRICTS . " where CfDsId='$CfDsId'","DsCode");
                $DsName=get_val("select DsName from " . TABLE_DISTRICTS . " where CfDsId='$CfDsId'","DsName");
                $TnCode=get_val("select TnCode from " . TABLE_TOWNS . " where CfTnId='$CfTnId'","TnCode");
                $TnName=get_val("select TnName from " . TABLE_TOWNS . " where CfTnId='$CfTnId'","TnName");
                
        	}

        	// Affilated To
        	$ClgAffi = $column[9];
        	if (!in_array($ClgAffi, $ArrClgAffi))
        	{
                $ShowError = 1;
                $Message .= "Invalid Affilated To, ";
        	}
        	else
        	{
        		$CfCgAffTo = $ClgAffi;
        	}

        	$AffStatus = $column[10];
        	if (!in_array($AffStatus, $ArrCfCgAffStat))
        	{
                $ShowError = 1;
                $Message .= "Invalid Affiliation Status, ";
        	}
        	else
        	{
        		$CfCgAffStat = strtoupper($AffStatus);
        	}

		    // College Name
		    $CgName = $column[12];

		    // College Add
		    $CgAddress = $column[13];
		    $CgAddress=str_replace("'","`",$CgAddress);

		    // Principal Name
		    $CfCgPrinName = $column[14];

		    // Principal Email ID
		    $PrincipalEmail = $column[15];
		    if(email_validation($PrincipalEmail)=='False')
		    {
                $ShowError = 1;
                $Message .= "Invalid Email, ";
		    }
		    else
		    {
		    	$CfCgPrinEmail = $PrincipalEmail;
		    }

		    // Principal Contact No.
		    $PrincipalContact = $column[16];
		    if (strlen($PrincipalContact) > 10 || strlen($PrincipalContact) < 10 || !is_numeric($PrincipalContact))
		    {
                $ShowError = 1;
                $Message .= "Invalid Contact, ";
		    }
		    else
		    {
		    	$CfCgPrinContact = $PrincipalContact;
		    }

		    $WebAddress = $column[17];

		    if(web_validation($WebAddress)=='False')
		    {
                $ShowError = 1;
                $Message .= "Invalid Web Address , ";
		    }
		    else
		    {
		    	$CfCgWeb = $WebAddress;
		    }

            // To Export In Excel Arrays
            if ($ShowError != '' && $TempDisable=='True')
            {

                $ArrCfFcId[] = $column[0]; // Faculty
                $ArrCfCgStat[] = $column[1]; // Cg State
                $ArrCfCgCate[] = $column[2]; // Cg Cat
                $ArrCfCgType[] = $column[3]; // Cg Type
                $ArrCfCgMin[] = $column[4]; // Minority
                $ArrCfState[] = $column[5]; // State
                $ArrDivision[] = $column[6]; // Division
                $ArrCfDsId[] = $column[7]; // District
                $ArrCfTnId[] = $column[8]; // Taluka
                $ArrCfCgAffTo[] = $column[9]; // Affiliated to
                $ArrAffStat[] = $column[10]; // Aff state
                $ArrCgCode[] = $column[11]; // College Code
                $ArrCgName[] = $column[12]; // Name
                $ArrCgAddress[] = $column[13]; // Address
                $ArrCfCgPrinName[] = $column[14]; // Prici. Name
                $ArrCfCgPrinEmail[] = $column[15]; // Princi. email
                $ArrCfCgPrinContact[] = $column[16]; // Contact
                $ArrCfCgWeb[] = $column[17]; // Web Addr

            }


            if($ShowError!='')
            {
                $DisplayMessage = 'True';
                $ArrError[] = array($counter,$CgCode,$CgName,$Message); 
                $Message = '';
                $ShowError = '';
                ?><script type="text/javascript">$('#MasterUpload').val('');</script><?                           
            }
            else
            {
                $SqlColleges="INSERT into " . TABLE_COLLEGE . " (`CgUnivId`, `CgCode`, `CgName`, `CgShName`, `CgOnlyCent`, `CfTnId`, `TnCode`, `TnName`, `CfDsId`, `DsCode`, `DsName`, `CfAdd1`, `CfAdd2`, `CfPinCod`, `CfDivision`, `CfFcId`, `CfCgType`, `CfCgTypeAcad`, `CfCgAffilationNo`, `CfCgPrinName`, `CfCgPrinContact`, `CfCgPrinEmail`, `CfCgWeb`, `CfCgOtherCode`, `CfBhiseCode`, `CfCgFax`, `CfCgAffTo`, `CfCgAffStat`, `CfCgStat`, `CfCgCate`, `CfCgMin`, `CfCgEst`, `CfCgActiveStat`, `CgNameMrth`, `CgAddressMrth`, `PrincipalNameMrth`, `PrincipalContactMrth`, `EntryBy`, `EntryStat`, `EntryTime`) VALUES (NULL,'$CgCode','$CgName','','','$CfTnId','$TnCode','$TnName','$CfDsId','$DsCode','$DsName','$CgAddress','','','$CfDivision','$CfFcId','$CfCgType','$CfCgType','','$CfCgPrinName','$CfCgPrinContact','$CfCgPrinEmail','$CfCgWeb','','',NULL,'$CfCgAffTo','$CfCgAffStat','$CfCgStat','$CfCgCate','$CfCgMin',NULL,'1','','','','','$login_id','1','$TimeStamp')";
                $ResColleges=fexecute($SqlColleges);
                if ($ResColleges)
                {
                    $Insert++;
                    $Message = "<span style='color:green;'>Record Inserted Successfully</span>";
                    $ArrError[] = array($counter,$CgCode,$CgName,$Message); 
                    $DisplayMessage = 'True';
                    $Message = '';
                    $ShowError = '';
                }
            }
		}// Dup CgCode Else
    }// All require else




 ?>