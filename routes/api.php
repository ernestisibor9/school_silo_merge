<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ApiController;
use App\Http\Controllers\Api\TechnologyFeeController;
use App\Http\Controllers\Api\SchoolBillController;
use App\Http\Controllers\Api\SchoolBillPaymentController;
use App\Http\Controllers\Api\SchoolSuspensionController;





Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/uploads/messages/{filename}', function ($filename) {

    $path = base_path('../public_html/uploads/messages/' . $filename);

    if (!file_exists($path)) {
        abort(404);
    }

    return response()->file($path);
});

// API Routes PREFIX = api

// -- OPEN ENDPOINTS

Route::post('registerSchool', [ApiController::class, 'registerSchool']);
Route::post('schoolLogin', [ApiController::class, 'schoolLogin']);
Route::post('sendPasswordResetEmail', [ApiController::class, 'sendPasswordResetEmail']);
Route::post('resetPassword', [ApiController::class, 'resetPassword']);
Route::post('partnerLogin', [ApiController::class, 'partnerLogin']);
Route::post('registerPartner', [ApiController::class, 'registerPartner']);
Route::post('registerStudent', [ApiController::class, 'registerStudent']);
Route::post('studentLoginByEmail', [ApiController::class, 'studentLoginByEmail']);
Route::post('studentLoginByID', [ApiController::class, 'studentLoginByID']);
Route::post('registerStaff', [ApiController::class, 'registerStaff']);
Route::post('staffLoginByEmail', [ApiController::class, 'staffLoginByEmail']);
Route::post('staffLoginByID', [ApiController::class, 'staffLoginByID']);
Route::post('adminLogin', [ApiController::class, 'adminLogin']);
Route::post('paystackConf', [ApiController::class, 'paystackConf']);
Route::post('resolveIDtoEmail', [ApiController::class, 'resolveIDtoEmail']);

Route::post('setSubject', [ApiController::class, 'setSubj']);
Route::post('setClass', [ApiController::class, 'setCls']);
Route::post('setAdminStaffRole', [ApiController::class, 'setAdminStaffRole']);
Route::post('setSchoolStaffRole', [ApiController::class, 'setSchoolStaffRole']);

Route::post('getSplitCode', [ApiController::class, 'getSplitCode']);
Route::get('payment/status', [ApiController::class, 'checkPaymentStatus']);

Route::post('/toggle-report-position', [ApiController::class, 'toggleReportPosition']);


// Route::post('promoteStudent', [ApiController::class, 'promoteStudent']);
// Route::post('repeatStudent', [ApiController::class, 'repeatStudent']);
// Route::post('rePromoteStudent', [ApiController::class, 'rePromoteStudent']);
// Route::post('resetPass', [ApiController::class, 'resetPass']);
// Route::post('rePostStaff', [ApiController::class, 'rePostStaff']);


Route::get('getAcctApp/{schid}', [ApiController::class, 'getAcctApp']);
Route::get('getSchoolStateLga/{schid}', [ApiController::class, 'getSchoolStateLga']);
Route::get('verifyEmail/{typ}/{code}/{schid}', [ApiController::class, 'verifyEmail']);
Route::get('getSchoolWebInfo/{uid}', [ApiController::class, 'getSchoolWebInfo']);
Route::get('getSchoolBySBD/{sbd}', [ApiController::class, 'getSchoolBySBD']);
Route::get('getSchoolWebInfoBySBD/{sbd}', [ApiController::class, 'getSchoolWebInfoBySBD']);
Route::get('getFile/{folder}/{filename}', [ApiController::class, 'getFile']);
Route::get('getSchool/{uid}', [ApiController::class, 'getSchool']);
Route::get('getSchoolLatestNews/{uid}', [ApiController::class, 'getSchoolLatestNews']);
Route::get('getAdminStaffRoles', [ApiController::class, 'getAdminStaffRoles']);
Route::get('getAdminStaffRoleStat', [ApiController::class, 'getAdminStaffRoleStat']);
Route::get('getAdminStaffRole/{rid}', [ApiController::class, 'getAdminStaffRole']);
Route::get('getSchoolStaffRoles/{schid}', [ApiController::class, 'getSchoolStaffRoles']);
Route::get('getSchoolStaffRole/{rid}', [ApiController::class, 'getSchoolStaffRole']);

Route::get('getSubjStaff/{schid}/{stid}/{sesn}/{trm}', [ApiController::class, 'getSubjStaff']);


//-B/c of result checking
Route::get('getSessions', [ApiController::class, 'getSesns']);
Route::get('getTerms', [ApiController::class, 'getTrms']);
Route::get('getClassMarks/{schid}/{clsid}/{ssn}/{trm}', [ApiController::class, 'getClassMarks']);
Route::get('getStudent', [ApiController::class, 'getStudent']);
Route::get('getClass/{cid}', [ApiController::class, 'getCls']);
Route::get('getClassGrades/{schid}/{clsid}/{ssn}/{trm}', [ApiController::class, 'getClassGrades']);
Route::get('getClassGradesAdmin/{clsid}/{ssn}/{trm}', [ApiController::class, 'getClassGradesAdmin']);
Route::get('getStudentPsy/{schid}/{ssn}/{trm}/{clsm}/{clsa}/{stid}', [ApiController::class, 'getStudentPsy']);
Route::get('getStudentRes/{schid}/{ssn}/{trm}/{clsm}/{clsa}/{stid}', [ApiController::class, 'getStudentRes']);
Route::get('getStudentResult/{schid}/{ssn}/{trm}/{clsm}/{clsa}/{stid}', [ApiController::class, 'getStudentResult']);
Route::get('getClassSubject/{schid}/{clsid}/{sbid}', [ApiController::class, 'getClassSubject']);

Route::get('getResultMeta/{schid}/{ssn}/{trm}', [ApiController::class, 'getResultMeta']);
Route::get('getClassSubjectsByStaff/{schid}/{clsid}/{stid}', [ApiController::class, 'getClassSubjectsByStaff']);
Route::get('getClassSubjects/{schid}/{clsid}/{sesn}/{trm}', [ApiController::class, 'getClassSubjects']);
Route::get('getASchoolClassArm/{cid}', [ApiController::class, 'getASchoolClassArm']);
Route::get('getStudentSubjPos/{schid}/{ssn}/{trm}/{clsm}/{clsa}/{stid}', [ApiController::class, 'getStudentSubjPos']);

Route::get('getEveryStudentCumulativeResult', [ApiController::class, 'getEveryStudentCumulativeResult']);

Route::get('getCumulativeResult', [ApiController::class, 'getCumulativeResult']);
Route::get('getAllStudentCumulativeResult', [ApiController::class, 'getAllStudentCumulativeResult']);

Route::get('getYearlyAssessmentAverage', [ApiController::class, 'getYearlyAssessmentAverage']);
Route::get('getAllStudentsYearlyAssessmentAverages', [ApiController::class, 'getAllStudentsYearlyAssessmentAverages']);

Route::get('getTotalStudentCumulativeResult', [ApiController::class, 'getTotalStudentCumulativeResult']);

Route::get('getLoggedInUserDetails', [ApiController::class, 'getLoggedInUserDetails']);
Route::get('getCummulativeBroadsheet/{schid}/{ssn}/{clsm}/{clsa}', [ApiController::class, 'getCummulativeBroadsheet']);
Route::get('/getComment/{stid}/{schid}/{clsm}/{sesn}', [ApiController::class, 'getComment']);
Route::get('/getAllComment/{schid}/{clsm}/{clsa}/{ssn}', [ApiController::class, 'getAllComment']);

Route::get('getOldStudent/{schid}/{ssn}/{stid}', [ApiController::class, 'getOldStudent']);



//--- Only for mess handling
Route::get('mgetSchools', [ApiController::class, 'mgetSchools']);
Route::get('mgetSchoolClasses/{schid}', [ApiController::class, 'mgetSchoolClasses']);
Route::get('mgetStudentSubjects/{stid}', [ApiController::class, 'mgetStudentSubjects']);
Route::get('mgetStudentInSchoolAndClass/{schid}/{cls}', [ApiController::class, 'mgetStudentInSchoolAndClass']);


// - PROTECTED ENDPOINTS
Route::post('setStudentSubject', [ApiController::class, 'setStudentSubject']);
Route::post('setStudentSubjectBulk', [ApiController::class, 'setStudentSubjectBulk']);
Route::post('setClassSubject', [ApiController::class, 'setClassSubject']);
Route::get('getSubjects', [ApiController::class, 'getSubjs']);

Route::get('getStudentSubjectBulk', [ApiController::class, 'getStudentSubjectBulk']);

Route::post('initializePayment', [ApiController::class, 'initializePayment']);

Route::get('/payment/callback', [ApiController::class, 'handleCallback']);


Route::get('getStudentsId/{schid}/{ssn}/{trm}/{clsm}/{clsa}', [ApiController::class, 'getStudentsId']);
Route::get('getStaffId/{schid}/{ssn}/{trm}', [ApiController::class, 'getStaffId']);

Route::get('verifyStudent', [ApiController::class, 'verifyStudent']);
Route::get('verifyStaff', [ApiController::class, 'verifyStaff']);

Route::get('getStudentDetails', [ApiController::class, 'getStudentDetails']);
Route::get('getSchoolAppFee/{uid}', [ApiController::class, 'getSchoolAppFee']);
Route::get('getAdmissionInfo/{schid}', [ApiController::class, 'getAdmissionInfo']);

Route::get('getClasses', [ApiController::class, 'getClss']);

Route::post('uploadFile', [ApiController::class, 'uploadFile']);
Route::get('getSchoolClasses/{schid}', [ApiController::class, 'getSchoolClasses']);
Route::get('getRegFeePayments/{schid}/{rfee}', [ApiController::class, 'getRegFeePayments']);
Route::post('setAppFeePaid', [ApiController::class, 'setAppFeePaid']);
Route::post('/submitVisitorRequest', [ApiController::class, 'submitVisitorRequest']);


Route::post('/billing/paystack/webhook',[SchoolBillPaymentController::class, 'webhook']);
// Technology Billing - Paystack Callback
Route::get('/billing/school-bill-payments/callback', [SchoolBillPaymentController::class,'handleBillingCallback'])->name('billing.school-bill-payments.callback');


Route::group([
    'middleware' => ['auth:api'],
], function () {

    Route::get('/getDomainAdmin', [ApiController::class, 'getDomainAdmin']);
    Route::get('/getDomainSupportAdmin', [ApiController::class, 'getDomainSupportAdmin']);
    Route::post('setAdmissionInfo', [ApiController::class, 'setAdmissionInfo']);
    Route::post('/resetSupportAdminPassword', [ApiController::class, 'resetSupportAdminPassword']);
    Route::get('/getSupportAdmins', [ApiController::class, 'getSupportAdmins']);

    Route::get('/getVisitorRequests', [ApiController::class, 'getVisitorRequests']);

    // Technology Billing - Domain Admin
    Route::post('/billing/technology-fees', [TechnologyFeeController::class, 'store']);
    Route::put('/billing/technology-fees/{id}', [TechnologyFeeController::class, 'update']);
    Route::post('/billing/technology-fees/{id}/publish',[TechnologyFeeController::class, 'publish']);
    Route::post('/billing/schools/{schoolId}/suspend',[SchoolSuspensionController::class, 'suspend']);
    Route::post('/billing/schools/{schoolId}/reactivate',[SchoolSuspensionController::class, 'reactivate']);
    Route::get('/billing/school-status', [SchoolSuspensionController::class, 'schoolStatus']);
    Route::get('/billing/technology-fees/{id}/schools',[TechnologyFeeController::class, 'schools']);
    Route::get('/billing/schools',[TechnologyFeeController::class, 'allSchools']);
    Route::get('/billing/technology-fees', [TechnologyFeeController::class, 'index']);
    Route::get('/billing/suspended-schools',[SchoolSuspensionController::class, 'suspendedSchools']);


        // Technology Billing - School Admin.
    Route::get('/billing/school-bills/{schid}', [SchoolBillController::class, 'index']);
    Route::post('/billing/school-bills/{billId}/payments/initialize',[SchoolBillPaymentController::class, 'initialize']);
    Route::post('/billing/school-bill-payments/{reference}/verify',[SchoolBillPaymentController::class, 'verify']);
    Route::get('/billing/school-bill-payments/{reference}/receipt',[SchoolBillPaymentController::class, 'receipt']);
    Route::get('/billing/school-bill-payments/receipt',[SchoolBillPaymentController::class, 'receipt']);
    Route::get('/billing/school-bills/{billId}/payments/reference',[SchoolBillPaymentController::class, 'getPaymentReference']
);


    Route::post('sendEmailVerificationLink', [ApiController::class, 'sendEmailVerificationLink']);
    Route::post('setSchool', [ApiController::class, 'setSchool']);
    Route::post('setPartner', [ApiController::class, 'setPartner']);
    Route::post('setSchoolWebData', [ApiController::class, 'setSchoolWebData']);
    Route::post('setSchoolClassArm', [ApiController::class, 'setSchoolClassArm']);
    Route::post('setSchoolClass', [ApiController::class, 'setSchoolClass']);
    Route::post('setSession', [ApiController::class, 'setSesn']);
    Route::post('setSchoolSession', [ApiController::class, 'setSchSesn']);
    Route::post('setTerm', [ApiController::class, 'setTrm']);
    Route::post('setSchoolTerm', [ApiController::class, 'setSchTrm']);
    Route::post('admitStudent', [ApiController::class, 'admitStudent']);
    // Route::post('setAppFeePaid', [ApiController::class, 'setAppFeePaid']);
    Route::post('setStudentBasicInfo', [ApiController::class, 'setStudentBasicInfo']);
    Route::post('setStudentMedicalInfo', [ApiController::class, 'setStudentMedicalInfo']);
    Route::post('setStudentParentInfo', [ApiController::class, 'setStudentParentInfo']);
    Route::post('setStudentAcademicInfo', [ApiController::class, 'setStudentAcademicInfo']);
    Route::post('setStudentAcademicInfoBulk', [ApiController::class, 'setStudentAcademicInfoBulk']);
    Route::post('setStaffBasicInfo', [ApiController::class, 'setStaffBasicInfo']);
    Route::post('setStaffProfInfo', [ApiController::class, 'setStaffProfInfo']);
    Route::post('setSchoolGradeInfo', [ApiController::class, 'setSchoolGradeInfo']);
    Route::post('setAcctPref', [ApiController::class, 'setAcctPref']);
    Route::post('setAccount', [ApiController::class, 'setAcct']);
    Route::post('setAFee', [ApiController::class, 'setAFee']);
    Route::post('setPayHead', [ApiController::class, 'setPayHead']);
    Route::post('setClassPay', [ApiController::class, 'setClassPay']);
    Route::post('setPaymentInstruction', [ApiController::class, 'setPaymentInstruction']);
    Route::post('setSchoolAppFee', [ApiController::class, 'setSchoolAppFee']);
    Route::post('setStudentAtOnce', [ApiController::class, 'setStudentAtOnce']);
    Route::post('setStudentAtOnceBulk', [ApiController::class, 'setStudentAtOnceBulk']);
    Route::post('setVendor', [ApiController::class, 'setVendor']);
    Route::post('setExpense', [ApiController::class, 'setExpense']);
    Route::post('setExternalExpenditure', [ApiController::class, 'setExternalExpenditure']);
    Route::post('setInternalExpenditure', [ApiController::class, 'setInternalExpenditure']);
    Route::post('setSchoolLatestNews', [ApiController::class, 'setSchoolLatestNews']);
    Route::post('setOldStudentInfo', [ApiController::class, 'setOldStudentInfo']);
    Route::post('admitStaff', [ApiController::class, 'admitStaff']);
    Route::post('setStaffSubject', [ApiController::class, 'setStaffSubject']);
    Route::post('setStaffClass', [ApiController::class, 'setStaffClass']);
    Route::post('setSubjStaff', [ApiController::class, 'setSubjStaff']);

    Route::post('assignSubjectStaff', [ApiController::class, 'assignSubjectStaff']);
    Route::post('setRepostStaff', [ApiController::class, 'setRepostStaff']);
    Route::get('getStudentResultsByArm/{schid}/{clsid}/{ssn}/{trm}/{arm}', [ApiController::class, 'getStudentResultsByArm']);
    Route::post('updateLocation/{schid}', [ApiController::class, 'updateLocation']);

    // LGA Admin
    Route::post('/setLgaAdmin', [ApiController::class, 'setLgaAdmin']);
    Route::get('/getLgaAdmins', [ApiController::class, 'getLgaAdmins']);
    Route::post('/resetLgaAdminPassword', [ApiController::class, 'resetLgaAdminPassword']);
    Route::post('/changeLgaAdminPassword', [ApiController::class, 'changeLgaAdminPassword']);
    Route::get('/getLgaAdmin/{id}', [ApiController::class, 'getLgaAdmin']);
    Route::get('/getLgaAdminSchools', [ApiController::class, 'getLgaAdminSchools']);
    Route::get('/getLgaAdminStudents', [ApiController::class, 'getLgaAdminStudents']);
    Route::get('/getLgaAdminStaff', [ApiController::class, 'getLgaAdminStaff']);
    Route::get('/billing/suspended-schools-lga',[ApiController::class, 'suspendedSchoolsLga']);
    Route::get('/billing/schools-lga',[ApiController::class, 'allSchoolsLga']);

    // School Admin
    Route::post('/school/send-message', [ApiController::class, 'schoolSendMessage']);
    Route::get('/school/inbox', [ApiController::class, 'schoolInbox']);
    Route::post('/school/reply/{messageId}', [ApiController::class, 'schoolReply']);

    Route::post('/messages/{messageId}/reply', [ApiController::class, 'reply']);
    Route::get('/inbox', [ApiController::class, 'inbox']);
    Route::get('/sent-messages', [ApiController::class, 'sent']);
    Route::post('/staff/send-message', [ApiController::class, 'staffSendMessage']);
    Route::post('/student/send-message', [ApiController::class, 'studentSendMessage']);

    // Domain Admin
    Route::post('/domain/send-message', [ApiController::class, 'domainSendMessage']);
    Route::get('/domain/inbox', [ApiController::class, 'domainInbox']);
    Route::post('/domain/reply/{messageId}', [ApiController::class, 'domainReply']);
    Route::post('/class-subjects/assign', [ApiController::class, 'assignClassSubjectsDomainAdmin']);
    Route::get('/get-assigned-class-subjects', [ApiController::class, 'getAssignedClassSubjectsDomainAdmin']);

    Route::post('toggleResultStatus', [ApiController::class, 'toggleResultStatus']);
    Route::post('toggleResultStat', [ApiController::class, 'toggleResultStat']);
    Route::post('assignClassSubject', [ApiController::class, 'assignClassSubject']);

    Route::post('setStaffClassArm', [ApiController::class, 'setStaffClassArm']);
    Route::post('setOldStaffInfo', [ApiController::class, 'setOldStaffInfo']);
    Route::post('setClassGrade', [ApiController::class, 'setClassGrade']);
    Route::post('setClassGradeAdmin', [ApiController::class, 'setClassGradeAdmin']);
    Route::post('setClassMark', [ApiController::class, 'setClassMark']);
    Route::post('setStudentScore', [ApiController::class, 'setStudentScore']);
    Route::post('setArmResultConf', [ApiController::class, 'setArmResultConf']);
    Route::post('setStudentPsy', [ApiController::class, 'setStudentPsy']);
    Route::post('setStudentRes', [ApiController::class, 'setStudentRes']);
    Route::post('setResultMeta', [ApiController::class, 'setResultMeta']);
    Route::post('setStudentSubjPos', [ApiController::class, 'setStudentSubjPos']);
    Route::post('addAdmissionInfo', [ApiController::class, 'addAdmissionInfo']);
    Route::put('approveAdmission', [ApiController::class, 'approveAdmission']);
    Route::post('setCummulativeResultStatus', [ApiController::class, 'setCummulativeResultStatus']);


    Route::post('setAcceptanceAcct', [ApiController::class, 'setAcceptanceAcct']);
    Route::post('setApplicationAcct', [ApiController::class, 'setApplicationAcct']);
    Route::post('setChangePassword', [ApiController::class, 'setChangePassword']);
    Route::post('setChangePasswordAdmin', [ApiController::class, 'setChangePasswordAdmin']);
    Route::post('exitStudent/{schid}/{stid}/{clsm}/{clsa}', [ApiController::class, 'exitStudent']);
    Route::post('exitStaff/{schid}/{stid}', [ApiController::class, 'exitStaff']);
    Route::post('restoreStudent/{schid}/{stid}', [ApiController::class, 'restoreStudent']);
    Route::post('restoreStaff/{schid}/{stid}', [ApiController::class, 'restoreStaff']);

    Route::post('setAttendanceMark', [ApiController::class, 'setAttendanceMark']);
    Route::post('submitAttendance', [ApiController::class, 'submitAttendance']);
    Route::post('setCurriculum', [ApiController::class, 'setCurriculum']);
    Route::put('updateCurriculum', [ApiController::class, 'updateCurriculum']);
    Route::post('setLessonPlan', [ApiController::class, 'setLessonPlan']);
    Route::put('updateLessonPlan', [ApiController::class, 'updateLessonPlan']);
    Route::post('setLessonNote', [ApiController::class, 'setLessonNote']);
    Route::put('updateLessonNote', [ApiController::class, 'updateLessonNote']);
    Route::post('/storeComment', [ApiController::class, 'storeComment']);
    Route::post('/autoCommentTemplate', [ApiController::class, 'autoCommentTemplate']);
    Route::get('/autoCommentTemplate', [ApiController::class, 'getAutoCommentTemplate']);

    Route::post('setLessonPlanOption', [ApiController::class, 'setLessonPlanOption']);
    Route::post('updateLessonPlanOption', [ApiController::class, 'updateLessonPlanOption']);

    Route::post('setLessonPlanOption2', [ApiController::class, 'setLessonPlanOption2']);
    Route::post('updateLessonPlanOption2', [ApiController::class, 'updateLessonPlanOption2']);

    Route::post('/allStudentResultsComment', [ApiController::class, 'allStudentResultsComment']);
    Route::get('getAllSubjects', [ApiController::class, 'getAllSubjects']);

    Route::post('promoteStudent', [ApiController::class, 'promoteStudent']);
    Route::post('BulkPromoteStudent', [ApiController::class, 'BulkPromoteStudent']);
    Route::post('repeatStudent', [ApiController::class, 'repeatStudent']);
    Route::post('rePromoteStudent', [ApiController::class, 'rePromoteStudent']);
    Route::post('resetPass', [ApiController::class, 'resetPass']);
    Route::post('rePostStaff', [ApiController::class, 'rePostStaff']);

    Route::post('/students/maintain-previous', [ApiController::class, 'maintainPreviousStudents']);
    Route::post('/staff/maintain-previous', [ApiController::class, 'maintainPreviousStaff']);

    Route::put('/learners/{userId}/dob', [ApiController::class, 'updateDob']);
    Route::put('/staff/update-dob/{userId}', [ApiController::class, 'updateDobForStaff']);
    Route::put('/staff/{userId}/dob', [ApiController::class, 'updateStaffDob']);


    Route::get('/getSubAccount/{acctid}', [ApiController::class, 'getSubAccount']);
    Route::get('getSchoolBasicInfo/{uid}', [ApiController::class, 'getSchoolBasicInfo']);
    Route::get('getSchoolGeneralInfo/{uid}', [ApiController::class, 'getSchoolGeneralInfo']);
    Route::get('getSchoolPropInfo/{uid}', [ApiController::class, 'getSchoolPropInfo']);
    Route::get('getPartnerByCode/{pcd}', [ApiController::class, 'getPartnerByCode']);
    Route::get('getPartnerBasicInfo/{uid}', [ApiController::class, 'getPartnerBasicInfo']);
    Route::get('getPartnerGeneralInfo/{uid}', [ApiController::class, 'getPartnerGeneralInfo']);
    Route::get('getPartnerFinancialInfo/{uid}', [ApiController::class, 'getPartnerFinancialInfo']);
    Route::get('getAnnouncements', [ApiController::class, 'getAnnouncements']);
    Route::get('getPaysByReceiver/{rid}', [ApiController::class, 'getPaysByReceiver']);
    Route::get('getPaysBySender/{sid}', [ApiController::class, 'getPaysBySender']);
    Route::get('getPaysBySenderAndReceiver/{sid}/{rid}', [ApiController::class, 'getPaysBySenderAndReceiver']);
    // Route::get('getClasses', [ApiController::class, 'getClss']);
    Route::get('getClassesStat', [ApiController::class, 'getClssStat']);
    Route::get('getPaymentStat/{schid}/{clsid}/{ssnid}/{trmid}', [ApiController::class, 'getPaymentStat']);
    Route::get('getPayments/{schid}/{clsid}/{ssnid}/{trmid}', [ApiController::class, 'getPayments']);
    Route::get('confirmPayment/{schid}/{clsid}/{ssnid}/{trmid}/{stid}', [ApiController::class, 'confirmPayment']);
    Route::get('getStudentPayments/{stid}', [ApiController::class, 'getStudentPayments']);
    Route::get('getStudentPaymentStat/{stid}', [ApiController::class, 'getStudentPaymentStat']);
    Route::get('getAcceptancePaymentStat/{schid}/{clsid}', [ApiController::class, 'getAcceptancePaymentStat']);
    Route::get('getAcceptancePayments/{schid}/{clsid}', [ApiController::class, 'getAcceptancePayments']);
    Route::get('confirmAcceptancePayment/{schid}/{clsid}/{stid}/{ssn}/{trm}', [ApiController::class, 'confirmAcceptancePayment']);
    Route::get('getRegFeePaymentStat/{schid}/{rfee}', [ApiController::class, 'getRegFeePaymentStat']);
    // Route::get('getRegFeePayments/{schid}/{rfee}', [ApiController::class, 'getRegFeePayments']);
    Route::get('getAcctPref/{schid}/{ssn}/{trm}', [ApiController::class, 'getAcctPref']);
    Route::get('getAccountStat/{schid}/{ssn}/{trm}', [ApiController::class, 'getAccountStat']);
    Route::get('getAccountsBySchool/{schid}/{ssn}/{trm}', [ApiController::class, 'getAccountsBySchool']);
    Route::get('getAccountsBySchoolAndClass/{schid}/{clsid}', [ApiController::class, 'getAccountsBySchoolAndClass']);
    Route::get('deleteAccount/{schid}/{clsid}', [ApiController::class, 'deleteAcct']);
    Route::get('getAFeeStat/{schid}', [ApiController::class, 'getAFeeStat']);
    Route::get('getAFeeBySchool/{schid}', [ApiController::class, 'getAFeeBySchool']);
    Route::get('getAFee/{schid}/{clsid}', [ApiController::class, 'getAFee']);
    Route::get('deleteAFee/{schid}/{clsid}', [ApiController::class, 'deleteAFee']);
    Route::get('getPayHeadStat/{schid}', [ApiController::class, 'getPayHeadStat']);
    Route::get('getPayHeadsBySchool/{schid}', [ApiController::class, 'getPayHeadsBySchool']);
    Route::get('deletePayHead/{uid}', [ApiController::class, 'deletePayHead']);
    Route::get('getClassPays/{schid}/{clsid}/{sesid}/{trmid}', [ApiController::class, 'getClassPays']);
    Route::get('deleteClassPay/{uid}', [ApiController::class, 'deleteClassPay']);
    Route::get('getSchoolArms/{schid}', [ApiController::class, 'getSchoolArms']);
    Route::get('getSchoolClassArms/{schid}/{clsid}', [ApiController::class, 'getSchoolClassArms']);
    Route::get('getStaffByClassArmAndSubject/{schid}/{clsid}/{sbid}', [ApiController::class, 'getStaffByClassArmAndSubject']);
    Route::get('getSchoolArmsStat/{schid}/{clsid}', [ApiController::class, 'getSchoolArmsStat']);
    // Route::get('getSchoolClasses/{schid}', [ApiController::class, 'getSchoolClasses']);
    Route::get('getSubjectsStat', [ApiController::class, 'getSubjsStat']);
    Route::get('getSubject/{sbid}', [ApiController::class, 'getSubj']);
    Route::get('getTerm/{trmid}', [ApiController::class, 'getTrm']);
    Route::get('getStudentsByStatus/{stat}/{schid}', [ApiController::class, 'getStudentsByStatus']);
    Route::get('getStudentBasicInfo/{uid}', [ApiController::class, 'getStudentBasicInfo']);
    Route::get('getStudentMedicalInfo/{uid}', [ApiController::class, 'getStudentMedicalInfo']);
    Route::get('getStudentParentInfo/{uid}', [ApiController::class, 'getStudentParentInfo']);
    Route::get('getStudentAcademicInfo/{uid}', [ApiController::class, 'getStudentAcademicInfo']);
    Route::get('getStaffBasicInfo/{uid}', [ApiController::class, 'getStaffBasicInfo']);
    Route::get('getStaffProfInfo/{uid}', [ApiController::class, 'getStaffProfInfo']);
    Route::get('getSchoolGradeInfo/{uid}', [ApiController::class, 'getSchoolGradeInfo']);
    Route::get('getStudentSubjects/{stid}', [ApiController::class, 'getStudentSubjects']);
    Route::delete('deleteStudentSubject/{uid}/{sbj}/{ssn}/{trm}', [ApiController::class, 'deleteStudentSubject']);
    // Route::delete('deleteStudentSubject/{uid}/{sbj}/{term}', [ApiController::class, 'deleteStudentSubject']);
    Route::get('getStaffSubjects/{stid}/{sesn}/{trm}', [ApiController::class, 'getStaffSubjects']);
    Route::get('deleteStaffSubject/{uid}', [ApiController::class, 'deleteStaffSubject']);
    Route::get('getStaffClasses/{stid}', [ApiController::class, 'getStaffClasses']);
    Route::get('getStaffClassArms/{stid}/{cls}', [ApiController::class, 'getStaffClassArms']);
    Route::get('getStaffByClassArms/{schid}/{arm}', [ApiController::class, 'getStaffByClassArms']);
    Route::get('deleteStaffClass/{uid}', [ApiController::class, 'deleteStaffClass']);
    Route::get('deleteStaffClassArm/{uid}', [ApiController::class, 'deleteStaffClassArm']);
    Route::get('deleteClassSubject/{uid}', [ApiController::class, 'deleteClassSubject']);
    // Route::get('getSchoolAppFee/{uid}', [ApiController::class, 'getSchoolAppFee']);
    Route::get('searchStudents', [ApiController::class, 'searchStudents']);
    Route::get('searchOldStudents', [ApiController::class, 'searchOldStudents']);
    Route::get('searchStaff', [ApiController::class, 'searchStaff']);
    Route::get('searchAdminClasses', [ApiController::class, 'searchAdminClasses']);
    Route::get('searchAdminSubjects', [ApiController::class, 'searchAdminSubjects']);
    Route::get('searchAdminStaffRole', [ApiController::class, 'searchAdminStaffRole']);
    Route::get('getSchoolHighlights/{schid}/{ssnid}/{trmid}', [ApiController::class, 'getSchoolHighlights']);
    Route::get('getVendorStat/{schid}', [ApiController::class, 'getVendorStat']);
    Route::get('getVendorsBySchool/{schid}', [ApiController::class, 'getVendorsBySchool']);
    Route::get('deleteVendor/{vid}', [ApiController::class, 'deleteVendor']);
    Route::get('getVendor/{vid}', [ApiController::class, 'getVendor']);
    Route::get('getExpenseStat/{schid}', [ApiController::class, 'getExpenseStat']);
    Route::get('getExpensesBySchool/{schid}', [ApiController::class, 'getExpensesBySchool']);
    Route::get('deleteExpense/{eid}', [ApiController::class, 'deleteExpense']);
    Route::get('getExpense/{eid}', [ApiController::class, 'getExpense']);
    Route::get('getExternalExpenditureStat/{schid}/{ssn}/{trm}', [ApiController::class, 'getExternalExpenditureStat']);
    Route::get('getExternalExpenditures/{schid}/{ssn}/{trm}', [ApiController::class, 'getExternalExpenditures']);
    Route::get('getExternalExpendituresByFilter/{schid}/{ssn}/{trm}', [ApiController::class, 'getExternalExpendituresByFilter']);
    Route::get('deleteExternalExpenditure/{eid}', [ApiController::class, 'deleteExternalExpenditure']);
    Route::get('getExternalExpenditure/{eid}', [ApiController::class, 'getExternalExpenditure']);
    Route::get('getInternalExpenditureStat/{schid}/{ssn}/{trm}', [ApiController::class, 'getInternalExpenditureStat']);
    Route::get('getInternalExpendituresByFilter/{schid}/{ssn}/{trm}', [ApiController::class, 'getInternalExpendituresByFilter']);
    Route::get('getInternalExpenditures/{schid}/{ssn}/{trm}', [ApiController::class, 'getInternalExpenditures']);
    Route::get('deleteInternalExpenditure/{eid}', [ApiController::class, 'deleteInternalExpenditure']);
    Route::get('getInternalExpenditure/{eid}', [ApiController::class, 'getInternalExpenditure']);
    Route::get('getOldStudentInfo/{uid}', [ApiController::class, 'getOldStudentInfo']);
    Route::get('getOldStudentsStat/{schid}/{ssn}/{trm?}/{clsm?}/{clsa?}', [ApiController::class, 'getOldStudentsStat']);

    // Route::get('getOldStudent/{schid}/{ssn}/{stid}', [ApiController::class, 'getOldStudent']);
    Route::get('getOldStudents/{schid}/{ssn}/{trm}/{clsm}/{clsa}', [ApiController::class, 'getOldStudents']);

    // Route::get('getStudentsId/{schid}/{ssn}/{trm}/{clsm}/{clsa}', [ApiController::class, 'getStudentsId']);
    // Route::get('getStaffId/{schid}/{ssn}/{trm}', [ApiController::class, 'getStaffId']);

    // Route::get('verifyStudent', [ApiController::class, 'verifyStudent']);
    // Route::get('verifyStaff', [ApiController::class, 'verifyStaff']);

    Route::post('updateAccountsBySchoolAndClass', [ApiController::class, 'updateAccountsBySchoolAndClass']);

    Route::get('/getClassArms/{schid}/{cls_id}', [ApiController::class, 'getClassArms']);

    Route::get('getExternalExpendituresByAdmin/{ssn}/{trm}', [ApiController::class, 'getExternalExpendituresByAdmin']);

    Route::get('getInternalExpendituresByAdmin/{ssn}/{trm}', [ApiController::class, 'getInternalExpendituresByAdmin']);

    Route::get('getVendorsByAdmin', [ApiController::class, 'getVendorsByAdmin']);

    Route::get('getExpensesByAdmin', [ApiController::class, 'getExpensesByAdmin']);

    Route::get('getAllSchoolsAdmin', [ApiController::class, 'getAllSchoolsAdmin']);

    Route::get('getExternalExpendituresByFilterByAdmin/{ssn}/{trm}', [ApiController::class, 'getExternalExpendituresByFilterByAdmin']);

    Route::get('getAllClasses', [ApiController::class, 'getAllClasses']);

    Route::get('getClassesBySchool/{schid}', [ApiController::class, 'getClassesBySchool']);


    Route::get('getExternalExpenditureStatByAdmin/{ssn}/{trm}', [ApiController::class, 'getExternalExpenditureStatByAdmin']);

    Route::get('getInternalExpenditureStatByAdmin/{ssn}/{trm}', [ApiController::class, 'getInternalExpenditureStatByAdmin']);

    Route::get('getOldStaffInfo/{uid}', [ApiController::class, 'getOldStaffInfo']);
    Route::get('getOldStaffStat/{schid}/{ssn}/{trm}/{clsm}/{role}', [ApiController::class, 'getOldStaffStat']);
    Route::get('getOldStaff/{schid}/{ssn}/{trm}/{clsm}/{role}', [ApiController::class, 'getOldStaff']);
    Route::get('getStaffRoleByClass/{stid}/{schid}/{clsid}/{ssn}', [ApiController::class, 'getStaffRoleByClass']);
    Route::get('getOldStudentsAndSubject/{schid}/{ssn}/{trm}/{clsm}/{clsa}/{stf}', [ApiController::class, 'getOldStudentsAndSubject']);
    Route::get('getOldStudentsAndSubjectScoreSheet/{schid}/{ssn}/{trm}/{clsm}/{clsa}/{stf}', [ApiController::class, 'getOldStudentsAndSubjectScoreSheet']);
    Route::get('getOldStudentsAndSubjectHistory/{schid}/{ssn}/{trm}/{clsm}/{clsa}/{stf}', [ApiController::class, 'getOldStudentsAndSubjectHistory']);
    Route::get('getOldStudentsAndSubjectWithoutScore/{schid}/{ssn}/{trm}/{clsm}/{clsa}/{stf}', [ApiController::class, 'getOldStudentsAndSubjectWithoutScore']);
    Route::get('getClassArmsByStaffClass/{stid}/{cls}', [ApiController::class, 'getClassArmsByStaffClass']);
    Route::get('studentHasExamRecord/{schid}/{clsid}/{ssn}/{trm}/{stid}', [ApiController::class, 'studentHasExamRecord']);
    Route::get('getArmResultConf/{schid}/{clsid}/{sbid}/{ssn}/{trm}/{arm}', [ApiController::class, 'getArmResultConf']);
    // Route::get('getAcctApp/{schid}', [ApiController::class, 'getAcctApp']);
    Route::get('getAcctAccept/{schid}', [ApiController::class, 'getAcctAccept']);
    Route::get('getAlumni/{schid}', [ApiController::class, 'getAlumni']);
    Route::get('getExStaff/{schid}', [ApiController::class, 'getExStaff']);
    Route::get('getPaymentInstruction/{schid}/{clsid}/{sesid}/{trmid}', [ApiController::class, 'getPaymentInstruction']);
    Route::delete('deletePaymentInstruction/{schid}/{clsid}/{sesid}/{trmid}', [ApiController::class, 'deletePaymentInstruction']);

    Route::get('getOldStudentsAndSubjects/{schid}/{ssn}/{trm}/{clsm}/{clsa}/{stf}', [ApiController::class, 'getOldStudentsAndSubjects']);

    Route::get('getAttendance/{week}/{schid}/{trm}/{ssn}/{clsm}/{clsa}', [ApiController::class, 'getAttendance']);
    Route::get('getAttendanceByWeek/{week}/{schid}', [ApiController::class, 'getAttendanceByWeek']);

    Route::get('calculateAttendanceForClass/{schid}/{ssn}/{clsm}/{clsa}', [ApiController::class, 'calculateAttendanceForClass']);
    Route::get('getFilteredAttendanceSummary/{schid}/{ssn}/{trm}/{clsm}/{clsa}', [ApiController::class, 'getFilteredAttendanceSummary']);

    Route::get('getCurriculum/{schid}/{ssn}/{trm}/{clsm}', [ApiController::class, 'getCurriculum']);
    Route::get('getcurriculumByStudent/{schid}/{ssn}/{trm}/{clsm}/{sbj}/{sid}', [ApiController::class, 'getcurriculumByStudent']);
    Route::get('getCurriculumBySubject/{schid}/{ssn}/{trm}/{clsm}/{sbj}', [ApiController::class, 'getCurriculumBySubject']);

    Route::get('getLessonPlan/{schid}/{ssn}/{trm}/{clsm}', [ApiController::class, 'getLessonPlan']);
    Route::get('getLessonPlanBySubject/{schid}/{ssn}/{trm}/{clsm}/{sbj}', [ApiController::class, 'getLessonPlanBySubject']);

    Route::get('getAllSubjectPositions/{schid}/{ssn}/{trm}/{clsm}/{clsa}', [ApiController::class, 'getAllSubjectPositions']);
    Route::get('getStudentSubjectPositions/{schid}/{ssn}/{trm}/{clsm}/{clsa}/{stid}', [ApiController::class, 'getStudentSubjectPositions']);

    Route::get('getSingleLessonPlan/{schid}/{ssn}/{trm}/{clsm}/{sbj}/{id}', [ApiController::class, 'getSingleLessonPlan']);
    Route::get('/lesson-plan/weekly/{schid}/{ssn}/{trm}/{clsm}', [ApiController::class, 'getWeeklyLessonPlan']);

    Route::get('lesson-plans/weekly/{schid}/{ssn}/{trm}/{week}', [ApiController::class, 'getLessonPlansByWeekFilter']);

    Route::get('lesson-plans/termly/{schid}/{ssn}/{trm}/{sbj}', [ApiController::class, 'getLessonPlansByTerm']);
    Route::get('lesson-plans/{schid}/{ssn}/{trm}/{clsm}/{sbj}', [ApiController::class, 'getLessonPlanBySubj']);

    Route::get('getLessonPlanOption2/{schid}/{ssn}/{trm}/{clsm}', [ApiController::class, 'getLessonPlanOption2']);
    Route::get('getSingleLessonPlanOption2/{schid}/{ssn}/{trm}/{clsm}/{sbj}/{id}', [ApiController::class, 'getSingleLessonPlanOption2']);
    Route::get('/lesson-plan-option2/weekly/{schid}/{ssn}/{trm}/{clsm}', [ApiController::class, 'getWeeklyLessonPlanOption2']);
    Route::get('lesson-plans-option2/termly/{schid}/{ssn}/{trm}/{sbj}', [ApiController::class, 'getLessonPlansByTermOption2']);
    Route::get('lesson-plans-option2/weekly/{schid}/{ssn}/{trm}/{week}', [ApiController::class, 'getLessonPlansByWeekFilterOption2']);

    Route::get('getLessonPlanOption/{schid}/{ssn}/{trm}/{clsm}', [ApiController::class, 'getLessonPlanOption']);
    Route::get('getSingleLessonPlanOption/{schid}/{ssn}/{trm}/{clsm}/{sbj}/{id}', [ApiController::class, 'getSingleLessonPlanOption']);
    Route::get('/lesson-plan-option/weekly/{schid}/{ssn}/{trm}/{clsm}', [ApiController::class, 'getWeeklyLessonPlanOption']);
    Route::get('lesson-plans-option/termly/{schid}/{ssn}/{trm}/{sbj}', [ApiController::class, 'getLessonPlansByTermOption']);
    Route::get('lesson-plans-option/weekly/{schid}/{ssn}/{trm}/{week}', [ApiController::class, 'getLessonPlansByWeekFilterOption']);
    Route::get('lesson-plans-option/{schid}/{ssn}/{trm}/{clsm}/{sbj}', [ApiController::class, 'getLessonPlanBySubjOption']);

    Route::get('getLessonNote/{sch_id}/{session}/{term}/{class}/{week}', [ApiController::class, 'getLessonNote']);
    Route::get('getSingleLessonNote/{sch_id}/{session}/{term}/{class}/{week}/{lessonNoteId}', [ApiController::class, 'getSingleLessonNote']);
    Route::get('getLessonNoteBySubject/{sch_id}/{session}/{term}/{class}/{subject}/{week}', [ApiController::class, 'getLessonNoteBySubject']);

    Route::get('getOverallBestStudents/{schid}/{ssn}/{trm}/{clsm}', [ApiController::class, 'getOverallBestStudents']);
    Route::get('getBestStudentsInSubject/{schid}/{ssn}/{trm}/{clsm}/{sbj}', [ApiController::class, 'getBestStudentsInSubject']);
    Route::get('getAllSubjectsPerformance/{schid}/{ssn}/{trm}/{clsm}', [ApiController::class, 'getAllSubjectsPerformance']);

    Route::get('/getStudentScoreSummary', [ApiController::class, 'getStudentScoreSummary']);
    Route::get('/filterCommentByRole', [ApiController::class, 'filterCommentByRole']);

    Route::get('getSubjectsByClass/{classId}', [ApiController::class, 'getSubjectsByClass']);







    //--ADMIN
    Route::post('setAdmin', [ApiController::class, 'setAdmin']);
    Route::post('setAnnouncements', [ApiController::class, 'setAnnouncements']);
    Route::post('sendMail', [ApiController::class, 'sendMail']);
    Route::post('resetDefaultPassword', [ApiController::class, 'resetDefaultPassword']);
    Route::post('resetDefaultPasswordAdmin', [ApiController::class, 'resetDefaultPasswordAdmin']);

    Route::get('getSchoolsByPartner/{pid}', [ApiController::class, 'getSchoolsByPartner']);
    Route::get('searchSchools', [ApiController::class, 'searchSchools']);
    Route::get('searchPartners', [ApiController::class, 'searchPartners']);
    Route::get('getSchoolsByPay/{pid}', [ApiController::class, 'getSchoolsByPay']);
    Route::get('getSchoolsByStat/{stat}', [ApiController::class, 'getSchoolsByStat']);
    Route::get('getSchools', [ApiController::class, 'getSchools']);
    Route::get('getAllSchoolsInfo', [ApiController::class, 'getAllSchoolsInfo']);
    Route::get('getAllSchoolsInfoRecord', [ApiController::class, 'getAllSchoolsInfoRecord']);
    Route::get('getLearnersEnrollmentInfo', [ApiController::class, 'getLearnersEnrollmentInfo']);
    Route::get('getLearnersEnrollmentInfoGender', [ApiController::class, 'getLearnersEnrollmentInfoGender']);
    Route::get('getStaffsEnrollmentInfo', [ApiController::class, 'getStaffsEnrollmentInfo']);
    Route::get('getStaffsEnrollmentInfoGender', [ApiController::class, 'getStaffsEnrollmentInfoGender']);
    Route::get('getAllSchoolsInfoByStateLga', [ApiController::class, 'getAllSchoolsInfoByStateLga']);
    Route::get('getAllSchoolsInfoByState', [ApiController::class, 'getAllSchoolsInfoByState']);
    Route::get('getSchoolsStat', [ApiController::class, 'getSchoolsStat']);
    Route::get('getStudentsBySchool/{schid}/{stat}', [ApiController::class, 'getStudentsBySchool']);
    Route::get('getStudentsStatBySchool', [ApiController::class, 'getStudentsStatBySchool']);

    Route::get('getLearnersStaffRatioInfo', [ApiController::class, 'getLearnersStaffRatioInfo']);
    Route::post('getLearnersStaffDetails', [ApiController::class, 'getLearnersStaffDetails']);

    Route::get('getStudentGenderDetails', [ApiController::class, 'getStudentGenderDetails']);
    Route::get('getStaffGenderDetails', [ApiController::class, 'getStaffGenderDetails']);


    Route::get('getStaffBySchool/{schid}/{stat}/{cls?}', [ApiController::class, 'getStaffBySchool']);
    Route::get('getStaffStatBySchool/{schid}/{stat}/{cls?}', [ApiController::class, 'getStaffStatBySchool']);
    Route::get('getStudents', [ApiController::class, 'getStudents']);
    Route::get('getStaff', [ApiController::class, 'getStaff']);

    Route::get('getSchoolCounts', [ApiController::class, 'getSchoolCounts']);
    Route::get('getActiveLearnersByGender', [ApiController::class, 'getActiveLearnersByGender']);
    Route::get('getAlumniByGender', [ApiController::class, 'getAlumniByGender']);
    Route::get('getActiveStaffByGender', [ApiController::class, 'getActiveStaffByGender']);

    //--PAYMENT
    Route::post('setPayRecord', [ApiController::class, 'setPayRecord']);
    Route::post('setAFeeRecord', [ApiController::class, 'setAFeeRecord']);


    Route::get('getPaysByReceiver/{rid}', [ApiController::class, 'getPaysByReceiver']);
    Route::get('getPaysBySender/{sid}', [ApiController::class, 'getPaysBySender']);
    Route::get('getPaysBySenderAndReceiver/{sid}/{rid}', [ApiController::class, 'getPaysBySenderAndReceiver']);
    Route::get('resolveAccountNumber/{anum}/{bnk}', [ApiController::class, 'resolveAccountNumber']);


    //--MSG
    Route::post('createMsgThread', [ApiController::class, 'createMsgThread']);
    Route::post('sendMsg', [ApiController::class, 'sendMsg']);

    Route::get('searchMsgThread', [ApiController::class, 'searchMsgThread']);
    Route::get('getMyMessagesStat/{uid}', [ApiController::class, 'getMyMessagesStat']);
    Route::get('getMyMessages/{uid}', [ApiController::class, 'getMyMessages']);
    Route::get('getMessageThread/{tid}', [ApiController::class, 'getMessageThread']);

    //--FILE
    // Route::post('uploadFile', [ApiController::class, 'uploadFile']);

    Route::get('getFiles/{uid}', [ApiController::class, 'getFiles']);
    Route::get('fileExists/{folder}/{filename}', [ApiController::class, 'fileExists']);



    //--GENERAL

    Route::get('logout', [ApiController::class, 'logout']);
    Route::get('checkTokenValidity', [ApiController::class, 'checkTokenValidity']);
});
