var datareload = document.querySelectorAll("data-reload");
    var language = {
      en:{
		//personal tab
        FirstName: "First Name",
		MiddleName:"Middle / Husband / Guardian Name",
        LastName: "Last Name",
        MotherName: "Mother Name",
        FullName: "Full Name",
        Gender: "Gender",
        DOB: "Date of Birth",
        Age: "Age",
        BirthPlace: "Birth Place",
        MaritalStatus: "Marital Status",
        BloodGroup: "Blood Group",
        MotherTongue: "Mother Tongue",
        //RegNo: "Reg. No. / PR No.",
        MobileNo: "Mobile Number",
        EmailId: "Email Id",
		
		//contact tab
        Nationality: "Nationality",
        Domicile: "Domicile",
        Region: "Region",
        CAddress: "Correspondance Address",
        Country: "Country",
        State: "State",
        District: "District",
        Tehsil: "Tehsil",
        City: "City / Village",
        Pincode: "Pincode",
        PAddress: "Permanent Address",

		//Admission tab
        StudyMode: "Study Mode",
        Faculty: "Faculty",
        CourseLevel: "Course Level",
        Course: "Course",
        Branch: "Branch",
        Exam: "Exam",
        College: "College",

		//reservation tab
        Religion: "Religion",
        ConstitutionalCategory: "Constitutional Category",
        SubCategory: "Sub Category",
        Caste: "Caste",
        CasteCertificate: "Caste Certificate",
        CasteValidity: "Caste Validity Certificate",
        NoncreamyCartificate: "Non-creamy Layer Cartificate",
        NoncreamyValidity: "Non-creamy Layer Validity Date",
        AdmissionQuota: "Admission Quota",
        AnyMinority: "Do You Belongs To Any Minority",
        MinorityType: "Select Minority Type",
        Minority: "Minority",
        SpeciallyAbled: "Specially Abled?",
        SpeciallyAbledType: "Select Specially Abled Type",
        Orphan: "Are You Orphan?",
        OrphanType: "Orphan Type?",

		//additional tab
        VoterId: "Voter Id",
        AadhaarNumber: "Aadhaar Number",
        PANNumber: "PAN Number",
        PassportNumber: "Passport Number",
        PassportValidFrom: "Passport Valid From",
        PassportValidTill: "Passport Valid Till",
        DonateOrgan: "Donate Organ?",
        HostelAccommodation: "Hostel Accommodation?",
        DrivingLicenseNumber: "Driving License Number",
        FamilyIncome: "Family Income",

		//Qualification tab
        CourseName: "Course Name",
        SubjectName: "Subject Name",
        BoardUniversity: "Board / University",
        PassYear: "Pass Year",
        RegistrationNumber: "Registration Number",
        SeatNumber: "Seat Number",
        ObtainedMarks: "Obtained Marks",
        TotalMarks: "Total Marks",
        Percentage: "Percentage",
        Grade: "Grade",
        CGPI: "CGPI",
        Class: "Class",
        Place: "Place",
        AttachDocument: "Attach Board / Degree Document",

		//photo & docs tab
        ProfilePicture: "Profile Picture",
        SignaturePicture: "Signature Picture",
		
      },
      mr:{
		//personal tab
        FirstName: "पहिले नाव",
		MiddleName:"वडिलांचे / पतीचे / पालकाचे नाव",
        LastName: "आडनाव",
        MotherName: "आईचे नाव",
        FullName: "पूर्ण नाव",
        Gender: "लिंग",
        DOB: "जन्मतारीख",
        Age: "वय",
        BirthPlace: "जन्म स्थान",
        MaritalStatus: "वैवाहिक स्थिती",
        BloodGroup: "रक्त गट",
        MotherTongue: "मातृभाषा",
        //RegNo: "नोंदणी क्रमांक",
        MobileNo: "मोबाइल नंबर",
        EmailId: "ईमेल आईडी",
		
		//contact tab
        Nationality: "राष्ट्रीयत्व",
        Domicile: "अधिवास",
        Region: "प्रदेश",
        CAddress: "पत्रव्यवहाराचा पत्ता",
        Country: "देश",
        State: "राज्य",
        District: "जिल्हा",
        Tehsil: "तहसील",
        City: "शहर / गाव",
        Pincode: "पिन कोड",
        PAddress: "कायमचा पत्ता",

		//Admission tab
        StudyMode: "Study Mode",
        Faculty: "विद्याशाखा",
        CourseLevel: "कोर्स लेव्हल",
        Course: "कोर्स",
        Branch: "शाखा",
        Exam: "परीक्षा",
        College: "महाविद्यालय",

		//reservation tab
        Religion: "धर्म",
        ConstitutionalCategory: "घटनात्मक श्रेणी",
        SubCategory: "उप श्रेणी",
        Caste: "जाती",
        CasteCertificate: "जातीचे प्रमाणपत्र",
        CasteValidity: "जातीचे वैधता प्रमाणपत्र",
        NoncreamyCartificate: "नॉन-क्रीमीयर लेअर प्रमाणपत्र",
        NoncreamyValidity: "नॉन-क्रीमीयर लेअर वैधता तारीख",
        AdmissionQuota: "प्रवेश कोटा",
        AnyMinority: "आपण कोणत्याही अल्पसंख्यांकाशी संबंधित आहात",
        MinorityType: "अल्पसंख्याक प्रकार निवडा",
        Minority: "अल्पसंख्याक",
        SpeciallyAbled: "विशेष सक्षम?",
        SpeciallyAbledType: "विशेष सक्षम असलेले निवडा प्रकार",
        Orphan: "आपण अनाथ आहात?",
        OrphanType: "अनाथ प्रकार?",

		//additional tab
        VoterId: "मतदार ओळखपत्र",
        AadhaarNumber: "आधार क्रमांक",
        PANNumber: "पॅन क्रमांक",
        PassportNumber: "पासपोर्ट क्रमांक",
        PassportValidFrom: "पासपोर्ट वैध पासून",
        PassportValidTill: "पासपोर्ट वैध जोपर्यंत",
        DonateOrgan: "अवयवदान?",
        HostelAccommodation: "वसतिगृह निवास?",
        DrivingLicenseNumber: "वाहन चालविण्याचा परवाना क्रमांक",
        FamilyIncome: "कौटुंबिक उत्पन्न",

		//Qualification tab
        CourseName: "कोर्सचे नाव",
        SubjectName: "विषयाचे नाव",
        BoardUniversity: "बोर्ड / विद्यापीठ",
        PassYear: "वर्ष उत्तीर्ण",
        RegistrationNumber: "नोंदणी क्रमांक",
        SeatNumber: "आसन क्रमांक",
        ObtainedMarks: "गुण प्राप्त केले",
        TotalMarks: "एकूण गुण",
        Percentage: "टक्केवारी",
        Grade: "ग्रेड",
        CGPI: "सीजीपीआय",
        Class: "वर्ग",
        Place: "जागा",
        AttachDocument: "बोर्ड / पदवी दस्तऐवज जोडा",

		//photo & docs tab
        ProfilePicture: "परिचय चित्र",
        SignaturePicture: "स्वाक्षरी चित्र",
		
      }
    };
    function onloadMr(){
	  //personal tab
      LabelStuFirstNameEng.textContent = language.mr.FirstName;
      LabelStuMidNameEng.textContent = language.mr.MiddleName;
      LabelStuLastNameEng.textContent = language.mr.LastName;
      LabelStuMothNameEng.textContent = language.mr.MotherName;
      LabelStuFullNameEng.textContent = language.mr.FullName;
      LabelStuGender.textContent = language.mr.Gender;
      LabelStuBirthDate.textContent = language.mr.DOB;
      LabelStuAge.textContent = language.mr.Age;
      LabelStuBirthPlace.textContent = language.mr.BirthPlace;
      LabelStuMaritalStat.textContent = language.mr.MaritalStatus;
      LabelStuBloodGroup.textContent = language.mr.BloodGroup;
      LabelStuMotherTongue.textContent = language.mr.MotherTongue;
      //LabelStuRgNo.textContent = language.mr.RegNo;
      LabelChkStuMobNo.textContent = language.mr.MobileNo;
      LabelChkStuEmailId.textContent = language.mr.EmailId;
	  
	  //contact tab
      LabelNationality.textContent = language.mr.Nationality;
      LabelDomicile.textContent = language.mr.Domicile;
      LabelRegion.textContent = language.mr.Region;
      LabelCAddress.textContent = language.mr.CAddress;
      LabelCountry.textContent = language.mr.Country;
      LabelState.textContent = language.mr.State;
      LabelDistrict.textContent = language.mr.District;
      LabelTehsil.textContent = language.mr.Tehsil;
      LabelCity.textContent = language.mr.City;
      LabelPincode.textContent = language.mr.Pincode;
      LabelPAddress.textContent = language.mr.PAddress;
      LabelPCountry.textContent = language.mr.Country;
      LabelPState.textContent = language.mr.State;
      LabelPDistrict.textContent = language.mr.District;
      LabelPTehsil.textContent = language.mr.Tehsil;
      LabelPCity.textContent = language.mr.City;
      LabelPPincode.textContent = language.mr.Pincode;
	  
	  //admisson tab
      LabelStudyMode.textContent = language.mr.StudyMode;
      LabelFaculty.textContent = language.mr.Faculty;
      LabelCourseLevel.textContent = language.mr.CourseLevel;
      LabelCourse.textContent = language.mr.Course;
      LabelBranch.textContent = language.mr.Branch;
      LabelExam.textContent = language.mr.Exam;
      LabelCollege.textContent = language.mr.College;
	  
	  //reservation tab
      LabelReligion.textContent = language.mr.Religion;
      LabelConstitutionalCategory.textContent = language.mr.ConstitutionalCategory;
      LabelSubCategory.textContent = language.mr.SubCategory;
      LabelCaste.textContent = language.mr.Caste;
      LabelCasteCertificate.textContent = language.mr.CasteCertificate;
      LabelCasteValidity.textContent = language.mr.CasteValidity;
      LabelNoncreamyCartificate.textContent = language.mr.NoncreamyCartificate;
      LabelNoncreamyValidity.textContent = language.mr.NoncreamyValidity;
      LabelAdmissionQuota.textContent = language.mr.AdmissionQuota;
      LabelAnyMinority.textContent = language.mr.AnyMinority;
      LabelMinorityType.textContent = language.mr.MinorityType;
      LabelMinority.textContent = language.mr.Minority;
      LabelSpeciallyAbled.textContent = language.mr.SpeciallyAbled;
      LabelSpeciallyAbledType.textContent = language.mr.SpeciallyAbledType;
      LabelOrphan.textContent = language.mr.Orphan;
      LabelOrphanType.textContent = language.mr.OrphanType;
	  
	  //additional tab
      LabelVoterId.textContent = language.mr.VoterId;
      LabelAadhaarNumber.textContent = language.mr.AadhaarNumber;
      LabelPANNumber.textContent = language.mr.PANNumber;
      lblpassprt.textContent = language.mr.PassportNumber;
      lblFrmdt.textContent = language.mr.PassportValidFrom;
      lblTodt.textContent = language.mr.PassportValidTill;
      LabelDonateOrgan.textContent = language.mr.DonateOrgan;
      LabelHostelAccommodation.textContent = language.mr.HostelAccommodation;
      LabelDrivingLicenseNumber.textContent = language.mr.DrivingLicenseNumber;
      LabelFamilyIncome.textContent = language.mr.FamilyIncome;
	  
	  //qualification tab
      LabelQCourseLevel.textContent = language.mr.CourseLevel;
      LabelQFaculty.textContent = language.mr.Faculty;
      LabelCourseName.textContent = language.mr.CourseName;
      LabelSubjectName.textContent = language.mr.SubjectName;
      LabelBoardUniversity.textContent = language.mr.BoardUniversity;
      LabelPassYear.textContent = language.mr.PassYear;
      LabelRegistrationNumber.textContent = language.mr.RegistrationNumber;
      LabelSeatNumber.textContent = language.mr.SeatNumber;
      LabelObtainedMarks.textContent = language.mr.ObtainedMarks;
      LabelTotalMarks.textContent = language.mr.TotalMarks;
      LabelPercentage.textContent = language.mr.Percentage;
      LabelGrade.textContent = language.mr.Grade;
      LabelCGPI.textContent = language.mr.CGPI;
      LabelClass.textContent = language.mr.Class;
      LabelPlace.textContent = language.mr.Place;
      LabelAttachDocument.textContent = language.mr.AttachDocument;
	  
	  //photo & docs tab
      LabelProfilePicture.textContent = language.mr.ProfilePicture;
      LabelSignaturePicture.textContent = language.mr.SignaturePicture;
	  
    }
    
    function onloadEn(){
      LabelStuFirstNameEng.textContent = language.en.FirstName;
      LabelStuMidNameEng.textContent = language.en.MiddleName;
      LabelStuLastNameEng.textContent = language.en.LastName;
      LabelStuMothNameEng.textContent = language.en.MotherName;
      LabelStuFullNameEng.textContent = language.en.FullName;
      LabelStuGender.textContent = language.en.Gender;
      LabelStuBirthDate.textContent = language.en.DOB;
      LabelStuAge.textContent = language.en.Age;
      LabelStuBirthPlace.textContent = language.en.BirthPlace;
      LabelStuMaritalStat.textContent = language.en.MaritalStatus;
      LabelStuBloodGroup.textContent = language.en.BloodGroup;
      LabelStuMotherTongue.textContent = language.en.MotherTongue;
      //LabelStuRgNo.textContent = language.en.RegNo;
      LabelChkStuMobNo.textContent = language.en.MobileNo;
      LabelChkStuEmailId.textContent = language.en.EmailId;
	  
	  //contact tab
      LabelNationality.textContent = language.en.Nationality;
      LabelDomicile.textContent = language.en.Domicile;
      LabelRegion.textContent = language.en.Region;
      LabelCAddress.textContent = language.en.CAddress;
      LabelCountry.textContent = language.en.Country;
      LabelState.textContent = language.en.State;
      LabelDistrict.textContent = language.en.District;
      LabelTehsil.textContent = language.en.Tehsil;
      LabelCity.textContent = language.en.City;
      LabelPincode.textContent = language.en.Pincode;
      LabelPAddress.textContent = language.en.PAddress;
      LabelPCountry.textContent = language.en.Country;
      LabelPState.textContent = language.en.State;
      LabelPDistrict.textContent = language.en.District;
      LabelPTehsil.textContent = language.en.Tehsil;
      LabelPCity.textContent = language.en.City;
      LabelPPincode.textContent = language.en.Pincode;
	  
	  //admisson tab
      LabelStudyMode.textContent = language.en.StudyMode;
      LabelFaculty.textContent = language.en.Faculty;
      LabelCourseLevel.textContent = language.en.CourseLevel;
      LabelCourse.textContent = language.en.Course;
      LabelBranch.textContent = language.en.Branch;
      LabelExam.textContent = language.en.Exam;
      LabelCollege.textContent = language.en.College;
	  
	  //reservation tab
      LabelReligion.textContent = language.en.Religion;
      LabelConstitutionalCategory.textContent = language.en.ConstitutionalCategory;
      LabelSubCategory.textContent = language.en.SubCategory;
      LabelCaste.textContent = language.en.Caste;
      LabelCasteCertificate.textContent = language.en.CasteCertificate;
      LabelCasteValidity.textContent = language.en.CasteValidity;
      LabelNoncreamyCartificate.textContent = language.en.NoncreamyCartificate;
      LabelNoncreamyValidity.textContent = language.en.NoncreamyValidity;
      LabelAdmissionQuota.textContent = language.en.AdmissionQuota;
      LabelAnyMinority.textContent = language.en.AnyMinority;
      LabelMinorityType.textContent = language.en.MinorityType;
      LabelMinority.textContent = language.en.Minority;
      LabelSpeciallyAbled.textContent = language.en.SpeciallyAbled;
      LabelSpeciallyAbledType.textContent = language.en.SpeciallyAbledType;
      LabelOrphan.textContent = language.en.Orphan;
      LabelOrphanType.textContent = language.en.OrphanType;
	  
	  //additional tab
      LabelVoterId.textContent = language.en.VoterId;
      LabelAadhaarNumber.textContent = language.en.AadhaarNumber;
      LabelPANNumber.textContent = language.en.PANNumber;
      lblpassprt.textContent = language.en.PassportNumber;
      lblFrmdt.textContent = language.en.PassportValidFrom;
      lblTodt.textContent = language.en.PassportValidTill;
      LabelDonateOrgan.textContent = language.en.DonateOrgan;
      LabelHostelAccommodation.textContent = language.en.HostelAccommodation;
      LabelDrivingLicenseNumber.textContent = language.en.DrivingLicenseNumber;
      LabelFamilyIncome.textContent = language.en.FamilyIncome;
	  
	  //qualification tab
      LabelQCourseLevel.textContent = language.en.CourseLevel;
      LabelQFaculty.textContent = language.en.Faculty;
      LabelCourseName.textContent = language.en.CourseName;
      LabelSubjectName.textContent = language.en.SubjectName;
      LabelBoardUniversity.textContent = language.en.BoardUniversity;
      LabelPassYear.textContent = language.en.PassYear;
      LabelRegistrationNumber.textContent = language.en.RegistrationNumber;
      LabelSeatNumber.textContent = language.en.SeatNumber;
      LabelObtainedMarks.textContent = language.en.ObtainedMarks;
      LabelTotalMarks.textContent = language.en.TotalMarks;
      LabelPercentage.textContent = language.en.Percentage;
      LabelGrade.textContent = language.en.Grade;
      LabelCGPI.textContent = language.en.CGPI;
      LabelClass.textContent = language.en.Class;
      LabelPlace.textContent = language.en.Place;
      LabelAttachDocument.textContent = language.en.AttachDocument;
	  
	  //photo & docs tab
      LabelProfilePicture.textContent = language.en.ProfilePicture;
      LabelSignaturePicture.textContent = language.en.SignaturePicture;
    }