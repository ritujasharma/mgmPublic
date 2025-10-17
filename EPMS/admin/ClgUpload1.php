<?php 
    $ArrCompulsory = ['0','1','2','3','4','5','6','7','8','9','10','11','12','13','14','15'];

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
        $CgCode = $column[2];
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
            $SUPERFACULTY = $column[0];

            if(!in_array($SUPERFACULTY, $ArrSuperFaculty))
            {
                $ShowError = 1;
                $Message .= "Invalid Super Faculty, ";
            }
            else
            {
            	$CfSupFcId = $SUPERFACULTY;
            }

            $FACULTY = $column[1];
            //reusable array 
            if (!in_array($FACULTY, $ArrCfFaculty))
            {
                $GetCfFac = get_val("SELECT CfFacId FROM faculty WHERE EntryStat='1' AND SFacId='$CfSupFcId' AND CfFacId='$FACULTY' limit 1","CfFacId");
                if (empty($GetCfFac))
                {
                    $ShowError = 1;
                    $Message .= "Invalid Faculty, ";
                }
                else
                {
                    $ArrCfFaculty[]=$GetCfFac;
                }
            }
            $IndexCfFacId=array_search($FACULTY,$ArrCfFaculty);
            $CfFacId=$ArrCfFaculty[$IndexCfFacId];

    	    // College Name
    	    $CgName = $column[3];

    	    // College Add
    	    $CgAddress = $column[4];
    	    $CgAddress=str_replace("'","`",$CgAddress);

    		// state
            if (!in_array($column[5], $ArrState))
            {
                $ShowError = 1;
                $Message .= "Invalid State, ";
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

        	// Principal Name
    	    $CfCgPrinName = $column[9];

    	    // Principal Email ID
    	    $PrincipalEmail = $column[10];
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
    	    $PrincipalContact = $column[11];
    	    if (strlen($PrincipalContact) > 10 || strlen($PrincipalContact) < 10 || !is_numeric($PrincipalContact))
    	    {
                $ShowError = 1;
                $Message .= "Invalid Contact, ";
    	    }
    	    else
    	    {
    	    	$CfCgPrinContact = $PrincipalContact;
    	    }

    	    $WebAddress = $column[12];

    	    if(web_validation($WebAddress)=='False')
    	    {
                $ShowError = 1;
                $Message .= "Invalid Web Address, ";
    	    }
    	    else
    	    {
    	    	$CfCgWeb = $WebAddress;
    	    }

            // College Type
           	
            $CollegeType = $column[13];

            if(!in_array($CollegeType, $ArrCollegeType))
            {
                $ShowError = 1;
                $Message .= "Invalid College Type, ";
            }
            else
            {
                $CfCgType = $column[13];
            }

        	// Affilated To
        	$ClgAffi = $column[14];
        	if (!in_array($ClgAffi, $ArrClgAffi))
        	{
                $ShowError = 1;
                $Message .= "Invalid Affilated To, ";
        	}
        	else
        	{
        		$CfCgAffTo = $ClgAffi;
        	}

        	$AffStatus = $column[15];
        	if (!in_array($AffStatus, $ArrCfCgAffStat))
        	{
                $ShowError = 1;
                $Message .= "Invalid Affilated Status, ";
        	}
        	else
        	{
        		$CfCgAffStat = strtoupper($AffStatus);
        	}

    	    // To Export In Excel Arrays
    	    if ($ShowError != '' && $TempDisable=='True')
            {

    			$ArrSuperFac[] = $column[0]; // Faculty
    			$ArrFac[] = $column[1]; // Faculty
    			$ArrCgCode[] = $column[2]; // Faculty
    			$ArrCgName[] = $column[3]; // Name
    			$ArrCgAddress[] = $column[4]; // Address
    			$ArrCfState[] = $column[5]; // State
    			$ArrDivision[] = $column[6]; // Division
    			$ArrCfDsId[] = $column[7]; // District
    			$ArrCfTnId[] = $column[8]; // Taluka
    			$ArrCfCgPrinName[] = $column[9]; // Prici. Name
    			$ArrCfCgPrinEmail[] = $column[10]; // Princi. email
    			$ArrCfCgPrinContact[] = $column[11]; // Contact
    			$ArrCfCgWeb[] = $column[12]; // Web Addr
    			$ArrCfCgType[] = $column[13]; // Cg Type
    			$ArrCfCgAffTo[] = $column[14]; // Affiliated to
    			$ArrAffStat[] = $column[15]; // Aff state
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
                $SqlColleges="INSERT into " . TABLE_COLLEGE . " (`CgUnivId`, `CgCode`, `CgName`, `CgShName`, `CgOnlyCent`, `CfTnId`, `TnCode`, `TnName`, `CfDsId`, `DsCode`, `DsName`, `CfAdd1`, `CfAdd2`, `CfPinCod`, `CfDivision`, `CfFcId`, `CfCgType`, `CfCgTypeAcad`, `CfCgAffilationNo`, `CfCgPrinName`, `CfCgPrinContact`, `CfCgPrinEmail`, `CfCgWeb`, `CfCgOtherCode`, `CfBhiseCode`, `CfCgFax`, `CfCgAffTo`, `CfCgAffStat`, `CfCgStat`, `CfCgCate`, `CfCgMin`, `CfCgEst`, `CfCgActiveStat`, `CgNameMrth`, `CgAddressMrth`, `PrincipalNameMrth`, `PrincipalContactMrth`, `EntryBy`, `EntryStat`, `EntryTime`) VALUES ('','$CgCode','$CgName','','','$CfTnId','$TnCode','$TnName','$CfDsId','$DsCode','$DsName','$CgAddress','','','$CfDivision','$CfFcId','$CfCgType','$CfCgType','','$CfCgPrinName','$CfCgPrinContact','$CfCgPrinEmail','$CfCgWeb','','','','$CfCgAffTo','$CfCgAffStat','$CfCgStat','$CfCgCate','$CfCgMin','','1','','','','','$login_id','1','$TimeStamp')";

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
        } // Dup CgCode Else
    }// All require else




 ?>