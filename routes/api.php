<?php

use App\Http\Controllers\Api\V1\Admin\AnnouncementApiController;
use App\Http\Controllers\Api\V1\Admin\EmpTodoApiController;
use App\Http\Controllers\Api\V1\Admin\ApplyLeaveApiController;
use App\Http\Controllers\Api\V1\Admin\AssetApiController;
use App\Http\Controllers\Api\V1\Admin\AssetCategoriesApiController;
use App\Http\Controllers\Api\V1\Admin\AssetDetailsApicontroller;
use App\Http\Controllers\Api\V1\Admin\CandidateRecruitmentApiController;
use App\Http\Controllers\Api\V1\Admin\CandidateReminderApiController;
use App\Http\Controllers\Api\V1\Admin\ChangePasswordApiController;
use App\Http\Controllers\Api\V1\Admin\CompOffApiController;
use App\Http\Controllers\Api\V1\Admin\CountriesApiController;
use App\Http\Controllers\Api\V1\Admin\DashboardApiController;
use App\Http\Controllers\Api\V1\Admin\DigitalAssetApiController;
use App\Http\Controllers\Api\V1\Admin\EducationDetailsApiController;
use App\Http\Controllers\Api\V1\Admin\EmployeeBankApiController;
use App\Http\Controllers\Api\V1\Admin\EmployeeContactAndAddressDetails;
use App\Http\Controllers\Api\V1\Admin\EmployeeDesignationApiController;
use App\Http\Controllers\Api\V1\Admin\EmployeeEpfoAccountApiController;
use App\Http\Controllers\Api\V1\Admin\EmployeeEsicsApiController;
use App\Http\Controllers\Api\V1\Admin\EmployeeExitFormalitiesApiController;
use App\Http\Controllers\Api\V1\Admin\EmployeeLevelApiController;
use App\Http\Controllers\Api\V1\Admin\EmployeeNumberApiContoller;
use App\Http\Controllers\Api\V1\Admin\EmployeeProofApiController;
use App\Http\Controllers\Api\V1\Admin\EmployeeSkillsApiController;
use App\Http\Controllers\Api\V1\Admin\ExcelApiController;
use App\Http\Controllers\Api\V1\Admin\FileUploadApiController;
use App\Http\Controllers\Api\V1\Admin\FinancialYearApiController;
use App\Http\Controllers\Api\V1\Admin\FndOrgController;
use App\Http\Controllers\Api\V1\Admin\FndSiteController;
use App\Http\Controllers\Api\V1\Admin\HrEmployeeCreationApiController;
use App\Http\Controllers\Api\V1\Admin\HrEmployeeLanguagesApicontroller;
use App\Http\Controllers\Api\V1\Admin\HrEmployeeReferencesApicontroller;
use App\Http\Controllers\Api\V1\Admin\HrHolidayListController;
use App\Http\Controllers\Api\V1\Admin\JobHistoryApiController;
use App\Http\Controllers\Api\V1\Admin\LeadLogCallsApiController;
use App\Http\Controllers\Api\V1\Admin\LeadsApiController;
use App\Http\Controllers\Api\V1\Admin\LeadsFollowupApiController;
use App\Http\Controllers\Api\V1\Admin\LeadsMeetingApiController;
use App\Http\Controllers\Api\V1\Admin\LeadsTimelineApiController;
use App\Http\Controllers\Api\V1\Admin\LeaveCalculationApiController;
use App\Http\Controllers\Api\V1\Admin\LeaveMasterApiController;
use App\Http\Controllers\Api\V1\Admin\LookupsApiController;
use App\Http\Controllers\Api\V1\Admin\MenuApiController;
use App\Http\Controllers\Api\V1\Admin\MetricApiController;
use App\Http\Controllers\Api\V1\Admin\NotesApiController;
use App\Http\Controllers\Api\V1\Admin\NotificationApiController;
use App\Http\Controllers\Api\V1\Admin\PmoActivitiesApiController;
use App\Http\Controllers\Api\V1\Admin\PmoActivityCategoriesApiController;
use App\Http\Controllers\Api\V1\Admin\PmoProjectApiController;
use App\Http\Controllers\Api\V1\Admin\ProjectResourceAllocationApiController;
use App\Http\Controllers\Api\V1\Admin\RecruitmentJobsApiController;
use App\Http\Controllers\Api\V1\Admin\RolesApiController;
use App\Http\Controllers\Api\V1\Admin\ScheduleInterviewApiController;
use App\Http\Controllers\Api\V1\Admin\SystemParameterApiController;
use App\Http\Controllers\Api\V1\Admin\TimeSheetApiController;
use App\Http\Controllers\Api\V1\Admin\TraveldetailsApiController;
use App\Http\Controllers\Api\V1\Admin\UserApiController;
use App\Http\Controllers\Api\V1\Admin\VendorDetailsApiController;
use App\Http\Controllers\Api\V1\Auth\LoginApiController;
use App\Http\Controllers\Api\V1\Auth\RecoverPasswordApiController;
use App\Http\Controllers\Api\V1\Auth\UserRegistrationApiController;
use App\Http\Controllers\Api\V1\ExpenseTracker\TransactionApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
 */

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});

//Registration
//Route::post('register_user', [UserRegistrationApiController::class, 'sendRegistrationOtp']);
Route::post('register_user', [UserRegistrationApiController::class, 'userRegistration']);
Route::middleware('throttle:5,2')->post('registration_otp_validate', [UserRegistrationApiController::class, 'validateRegistrationOtp']);

//Login
// Route::middleware('throttle:5,2')->post('/login', [LoginApiController::class, 'login']);
Route::post('/login', [LoginApiController::class, 'login']);

//Password Reset and Resend Otp
Route::middleware('throttle:5,2')->post('/resetuserpassword', [ChangePasswordApiController::class, 'changePassword']);
Route::middleware('throttle:5,2')->post('reset_password', [RecoverPasswordApiController::class, 'sendPasswordReset']);
Route::middleware('throttle:5,2')->post('resend_otp_validate', [RecoverPasswordApiController::class, 'sendRegistrationOtp']);

// handle reset password form process
Route::middleware('throttle:5,2')->post('reset/password', [RecoverPasswordApiController::class, 'validateOtp']);

//appImage
Route::get('/fetch_image_url', [SystemParameterApiController::class, 'fetchImageUrl']);

Route::group(['as' => 'api.', 'middleware' => ['auth:api']], function () {

    // RolesApiControllerfetchactiveprojects
    Route::resource('roles', 'App\Http\Controllers\Api\V1\Admin\RolesApiController');
    Route::get('/fetchrole', [RolesApiController::class, 'fetchRole']);
    Route::get('/fetch_all_roles', [RolesApiController::class, 'fetchAllRole']);

    //MenuApiController
    Route::resource('menu', 'App\Http\Controllers\Api\V1\Admin\MenuApiController');
    Route::get('parentmenus', [MenuApiController::class, 'parentMenus']);
    Route::get('rolemenu', [MenuApiController::class, 'rolemenu']);
    Route::get('menutree', [MenuApiController::class, 'menutree']);
    Route::get('getmenuaccess/{roleid}', [MenuApiController::class, 'getmenuaccess']);
    Route::post('storemenuaccess', [MenuApiController::class, 'storemenuaccess']);

    //LookupsApiController
    Route::get('lookupdata/{type}', [LookupsApiController::class, 'lookupdata']);
    Route::resource('lookups', 'App\Http\Controllers\Api\V1\Admin\LookupsApiController');
    Route::get('/fetchlookup', [LookupsApiController::class, 'fetchLookup']);
    Route::post('/createlookupsdropdown', [LookupsApiController::class, 'createLookupDropdown']);

    // Email Templates
    Route::resource('emailtemplates', 'App\Http\Controllers\Api\V1\Admin\EmailTemplateApiController');

    //UserApiController
    Route::get('/fetchuser', [UserApiController::class, 'fetchuser']);
    Route::get('/fetch_all_active_user', [UserApiController::class, 'fetchAllActiveUser']);
    Route::get('/fetchactiveuser', [UserApiController::class, 'fetchActiveUser']);
    Route::get('/fetchinactiveuser', [UserApiController::class, 'fetchInActiveUser']);
    Route::post('/saveuser', [UserApiController::class, 'saveuser']);
    Route::post('/updateuserstatus', [UserApiController::class, 'updateUserStatus']);
    Route::get('/fetchuserbyslug', [UserApiController::class, 'fetchUserBySlug']);
    Route::post('/send_credentials', [UserApiController::class, 'sendCredentials']);
    Route::get('/fetchuserallreportingmanagers/{emp_id}', [UserApiController::class, 'FetchUserallManagers']);
    Route::get('fetchallmanagersfromempid/{emp_id}', [UserApiController::class, 'fetchManagersFromOrganisation']);
    Route::post('/createreportingmanagerforanemployee', [UserApiController::class, 'createReportingManager']);
    Route::post('/sendcredential', [UserApiController::class, 'sendCredentials']);
    Route::get('/fetchuserbyidinempexit/{id}', [UserApiController::class, 'fetchUserbyIdinEmpexit']);
    // System Parameters
    Route::get('/getsystem_params', [SystemParameterApiController::class, 'index']);
    Route::post('/save_system_params', [SystemParameterApiController::class, 'store']);
    Route::get('/edit_system_params/{slug}', [SystemParameterApiController::class, 'editSystemParameter']);
    Route::post('/delete_system_params/{id}', [SystemParameterApiController::class, 'deleteSystemParameter']);
    Route::get('/fetch_system_params', [SystemParameterApiController::class, 'fetchsystemparameter']);
    Route::post('/update_system_param_status', [SystemParameterApiController::class, 'updateSystemParamStatus']);
    Route::get('/max_work_hours/{value}', [SystemParameterApiController::class, 'fetchMaxworkHours']); //for timesheet

    //user api controller to fetch orgnisation name
    Route::get('/fetch_org_name', [UserApiController::class, 'fetch_org_name']);
    Route::get('/getorganisationofhr/{orgid}', [UserApiController::class, 'getOrganisationOfHr']);

    // CountriesApiController
    Route::get('/fetch_countries', [CountriesApiController::class, 'index']);
    Route::post('/save_countries', [CountriesApiController::class, 'saveCountries']);
    Route::get('/edit_countries/{slug}', [CountriesApiController::class, 'getCountriesBySlug']);
    Route::get('/fetch_edit_countries/{id}', [CountriesApiController::class, 'getCountriesById']);
    Route::post('/delete_countries/{id}', [CountriesApiController::class, 'deleteCountries']);

    Route::get('/fetch_states', [CountriesApiController::class, 'fetchStates']);
    Route::get('/fetch_states_name/{name}', [CountriesApiController::class, 'fetchStatesName']);
    Route::post('/save_states', [CountriesApiController::class, 'saveStates']);
    Route::get('/edit_states/{slug}', [CountriesApiController::class, 'getStatesBySlug']);
    Route::get('/fetch_edit_states/{id}', [CountriesApiController::class, 'getStatesById']);
    Route::post('/delete_states/{id}', [CountriesApiController::class, 'deleteStates']);

    Route::get('/fetch_cities', [CountriesApiController::class, 'fetchCities']);
    Route::get('/fetch_cities_name/{name}', [CountriesApiController::class, 'fetchCitiesName']);
    Route::post('/save_cities', [CountriesApiController::class, 'saveCities']);
    Route::get('/edit_cities/{slug}', [CountriesApiController::class, 'getCitiesBySlug']);
    Route::post('/delete_cities/{id}', [CountriesApiController::class, 'deleteCities']);

    //File Upload Method
    Route::post('/imageupload', [FileUploadApiController::class, 'imageUpload']);

    Route::post('/multiple_image_upload', [FileUploadApiController::class, 'multipleImageUpload']);
    Route::post('/mulitiple_imageupload', [FileUploadApiController::class, 'multipleImageUpload']);
    Route::post('/imageUrlBase64', [FileUploadApiController::class, 'imageUrlBase64']);
    // Route::post('/invoiceupload', [FileUploadApiController::class, 'invoiceUpload']);
    Route::post('/upload', [FileUploadApiController::class, 'upload']);
    Route::post('/townImages', [DigitalAssetApiController::class, 'townImages']);
    Route::post('/uploadedImages', [DigitalAssetApiController::class, 'uploadedImages']);
    Route::post('/sharedImages', [DigitalAssetApiController::class, 'sharedImages']);

    Route::post('/uploadcountry', [ExcelApiController::class, 'importCountryData']);
    Route::post('/uploadholidaylist', [ExcelApiController::class, 'importHolidayListData']);
    Route::post('/uploadcandidateprofile', [ExcelApiController::class, 'importCandidateProfile']);

    //FndSiteController
    Route::post('/createsite', [FndSiteController::class, 'createSite']);
    Route::get('/getsite', [FndSiteController::class, 'getSite']);
    Route::get('getsiteholiday/{org_id}', [FndSiteController::class, 'getSiteHoliday']);
    Route::get('/getallorgforholiday', [FndSiteController::class, 'getOrganisation']);
    Route::get('/getactivesite', [FndSiteController::class, 'getActiveSite']);
    Route::delete('/deletesite/{id}', [FndSiteController::class, 'deleteSite']);
    Route::post('/updatesitestatus', [FndSiteController::class, 'updateSiteStatus']);
    Route::get('/fetchlocation', [FndSiteController::class, 'fetchLocationBySlug']);

    //FndOrgController
    Route::post('/createorganisation', [FndOrgController::class, 'CreateOrganisation']);
    Route::get('/getorganisation', [FndOrgController::class, 'getAllOrganisation']);
    Route::delete('/deleteorganisation/{id}', [FndOrgController::class, 'deleteOrganisation']);
    Route::get('/fetchorg/{id}', [FndOrgController::class, 'fetchOrg']);
    Route::post('/updateorganisationstatus', [FndOrgController::class, 'updateOrganisationStatus']);
    Route::get('/fetchorgbyslug', [FndOrgController::class, 'fetchOrgBySlug']);

    // AssetApiController
    Route::post('/create_categories', [AssetApiController::class, 'createCategories']);
    Route::post('/getasset', [AssetApiController::class, 'getAsset']);
    Route::get('/get_all_categories', [AssetApiController::class, 'getAllCategories']);
    Route::delete('/deleteasset/{id}', [AssetApiController::class, 'deleteAsset']);
    // Route::delete('/deleteassetbyslug', [AssetApiController::class, 'deleteAssetBySlug']);
    Route::post('/updateassetstatus', [AssetApiController::class, 'updateAssetStatus']);
    Route::get('/fetch_category_by_slug', [AssetApiController::class, 'fetchCategoryBySlug']);
    Route::post('/updateasset', [AssetApiController::class, 'updateAsset']);
    Route::get('/fetch_all_categories_employee', [AssetApiController::class, 'fetchAllCategoriesEmployee']);

    //HrHolidayMasterListController
    Route::post('/saveholiday', [HrHolidayListController::class, 'saveHoliday']);
    Route::post('/getholidayfilter', [HrHolidayListController::class, 'getHolidayFilter']);
    Route::get('getholidaysandleaves/{user_id}', [HrHolidayListController::class, 'getHolidaysAndLeaves']);
    Route::get('getemployeeweekoffandholidays/{user_id}', [HrHolidayListController::class, 'getEmpWeekoffAndHolidays']);
    Route::delete('/deleteholiday/{id}', [HrHolidayListController::class, 'deleteHoliday']);
    Route::post('/fetchholiday', [HrHolidayListController::class, 'fetchHoliday']);
    Route::post('/deleteholiday', [HrHolidayListController::class, 'deleteHolidayBySlug']);
    Route::post('/addholidayslookupsvalues', [HrHolidayListController::class, 'AddHolidaysLookups']);
    Route::get('/fetch_upcoming_holidays', [HrHolidayListController::class, 'fetchUpcomingHoliday']);

    //PmoProjectApiController
    Route::resource('projectdetails', 'App\Http\Controllers\Api\V1\Admin\PmoProjectApiController');
    Route::get('fetchprojectbyslug', [PmoProjectApiController::class, 'fetchProjectBySlug']);
    Route::get('fetchactiveprojects', [PmoProjectApiController::class, 'fetchActiveProjects']);
    Route::get('fetchpmoprojects', [PmoProjectApiController::class, 'fetchPmoProjects']);
    Route::get('fetchinactiveprojects', [PmoProjectApiController::class, 'fetchInactiveProjects']);
    Route::post('/delete_project/{id}', [PmoProjectApiController::class, 'deleteHrProject']);
    Route::post('/update_project_status', [PmoProjectApiController::class, 'updateProjectStatus']);
    Route::get('/getmanagerlist', [PmoProjectApiController::class, 'getManagerList']);
    Route::get('/fetchprojectmanagernamefromid/{slug}', [PmoProjectApiController::class, 'fetchpProjectDetails']);
    Route::get('/getcurrentprojectworkingon/{emp_id}', [PmoProjectApiController::class, 'fetchCurrentProjectWorking']);

    //ProjectResourceAllocation
    Route::post('/createresource', [ProjectResourceAllocationApiController::class, 'createResource']);
    Route::get('/getempid', [ProjectResourceAllocationApiController::class, 'getempid']);
    Route::get('/getprojectid', [ProjectResourceAllocationApiController::class, 'getprojectid']);
    Route::get('/getresourcehistory', [ProjectResourceAllocationApiController::class, 'getresourcehistory']);
    Route::get('/getallresourcebyslugforproject/{slug}', [ProjectResourceAllocationApiController::class, 'getallResource']);
    Route::delete('/deleteresource/{id}', [ProjectResourceAllocationApiController::class, 'deleteResource']);
    Route::get('/edit_resource/{id}', [ProjectResourceAllocationApiController::class, 'editResource']);
    Route::get('/getprojectsWorked', [ProjectResourceAllocationApiController::class, 'getprojectsWorked']);
    Route::get('/getallresource', [ProjectResourceAllocationApiController::class, 'getallResource']);

    //PmoActivityCategoriesApiController
    Route::post('/createcategory', [PmoActivityCategoriesApiController::class, 'createCategory']);
    Route::get('/getcategories', [PmoActivityCategoriesApiController::class, 'getCategories']);
    Route::get('/getcategorybyslug', [PmoActivityCategoriesApiController::class, 'getcategorybyslug']);
    Route::delete('/deletecategory/{id}', [PmoActivityCategoriesApiController::class, 'deleteCategory']);

    ////PmoActivitiesApiController
    Route::post('/createactivity', [PmoActivitiesApiController::class, 'createActivity']);
    Route::get('/getactivities', [PmoActivitiesApiController::class, 'getActivities']);
    Route::get('/fetchactivitybyslug', [PmoActivitiesApiController::class, 'fetchactivitybyslug']);
    Route::delete('/deleteactivity/{id}', [PmoActivitiesApiController::class, 'deleteActivity']);
    Route::get('/edit_activity/{id}', [PmoActivitiesApiController::class, 'editActivity']);

    Route::post('/createcategory', [PmoActivityCategoriesApiController::class, 'createCategory']);
    Route::get('/getcategories', [PmoActivityCategoriesApiController::class, 'getCategories']);
    Route::get('/getcategorybyslug', [PmoActivityCategoriesApiController::class, 'getcategorybyslug']);
    Route::delete('/deletecategory/{id}', [PmoActivityCategoriesApiController::class, 'deleteCategory']);

    // EducationDetailsApiController
    Route::post('/createeducationdetail', [EducationDetailsApiController::class, 'createEducationDetails']);
    Route::delete('/deleteeducation/{id}', [EducationDetailsApiController::class, 'deleteEducationDetails']);
    Route::get('/fetcheducationdetails/{id}', [EducationDetailsApiController::class, 'fetchEducation']);
    Route::get('/fetcheducationedit', [EducationDetailsApiController::class, 'fetchEditEducation']);
    Route::post('/courseexistencecheck', [EducationDetailsApiController::class, 'courseExistenceCheck']);

    //JobHistoryApiController
    Route::post('/createjobhistorydetail', [JobHistoryApiController::class, 'createJobHistory']);
    Route::delete('/deletejobhistory/{id}', [JobHistoryApiController::class, 'deleteJobHistory']);
    Route::get('/fetchjobhistory/{id}', [JobHistoryApiController::class, 'fetchJobHistory']);
    Route::get('/fetchjobhistoryedit', [JobHistoryApiController::class, 'fetchEditJobHistory']);
    Route::get('/previous_designation_details/{emp_id}', [JobHistoryApiController::class, 'previousJobHistory']);

    //EmployeeSkillsApiController
    Route::post('/createemployeeskill', [EmployeeSkillsApiController::class, 'createEmployeeSkills']);
    Route::delete('/deleteemployeeskill/{id}', [EmployeeSkillsApiController::class, 'deleteEmployeeSkills']);
    Route::get('/fetchemployeeskills/{id}', [EmployeeSkillsApiController::class, 'fetchEmployeeSkills']);
    Route::get('/fetchemployeeskillsedit/{id}', [EmployeeSkillsApiController::class, 'fetchEditEmployeeSkills']);
    Route::post('/addempskillscategorieslookup', [EmployeeSkillsApiController::class, 'AddEmpSkills']);

    //EmployeeContactAndAddressDetails
    Route::post('/createcontactandaddressdetails', [EmployeeContactAndAddressDetails::class, 'createEmployeeContactAndAddressDetails']);
    Route::delete('/deletecontactaddressdetails', [EmployeeContactAndAddressDetails::class, 'deleteContactAndAddressDetails']);
    Route::get('/fetchcontactandaddressdetails/{id}', [EmployeeContactAndAddressDetails::class, 'ContactAndAddressDetails']);
    Route::get('/fetchcontactandaddressdetailsbyid/{id}', [EmployeeContactAndAddressDetails::class, 'ContactAndAddressDetailsByID']);
    Route::post('/createcontact', [EmployeeContactAndAddressDetails::class, 'createEmployeeContact']);
    Route::get('/fetchcontactdetailsbyid/{id}', [EmployeeContactAndAddressDetails::class, 'ContactDetailsByID']);
    Route::post('/updateaddressstatus', [EmployeeContactAndAddressDetails::class, 'updateAddresAstatus']);

    //HrEmpoyeeCreation
    Route::get('/generate_employee_no', [HrEmployeeCreationApiController::class, 'generateEmployeeNo']);
    Route::post('/update_employee_profile_pic', [HrEmployeeCreationApiController::class, 'updateEmployeeProfilePic']);
    Route::post('/save_employee_details', [HrEmployeeCreationApiController::class, 'saveEmployeeDetails']);
    Route::get('/fetch_employee_by_slug', [HrEmployeeCreationApiController::class, 'fetchEmployeeBySlug']);
    Route::get('/fetch_all_organisation', [FndOrgController::class, 'fetchAllOrganisation']);
    Route::get('/fetch_org_site', [FndOrgController::class, 'fetchOrgSite']);
    Route::post('/check_email_exist', [HrEmployeeCreationApiController::class, 'checkEmail']);
    Route::post('/update_user_roles', [HrEmployeeCreationApiController::class, 'updateUserRoles']);
    Route::get('/fetch_employee_roles_by_user_id/{id}', [HrEmployeeCreationApiController::class, 'fetchEmployeeRolesByUserID']);
    Route::get('/fetch_employee_details', [HrEmployeeCreationApiController::class, 'fetchEmployeeDetails']);
    Route::get('/fetch_all_employee/{org_id}', [HrEmployeeCreationApiController::class, 'fetchAllEmployee']);
    Route::get('/fetch_all_employee_site_based', [HrEmployeeCreationApiController::class, 'fetchAllEmployeeSiteBased']);
    Route::get('/fetch_all_employee_details', [HrEmployeeCreationApiController::class, 'fetchAllEmployeeDetails']);
    Route::post('/updateempdesignation', [HrEmployeeCreationApiController::class, 'updateDesignation']);
    Route::post('/updateempstatus', [HrEmployeeCreationApiController::class, 'updateEmpStatus']);
    //Route::get('/fetch_emp_current_month_birthday', [HrEmployeeCreationApiController::class, 'fetchEmpCurrentMonthBirthday']);
    Route::post('/delete_draft_user/{id}', [HrEmployeeCreationApiController::class, 'deleteDraftUser']);
    Route::post('/add_device_token', [HrEmployeeCreationApiController::class, 'deviceToken']);

    //EmployeeContactAndAddressDetails for family details
    Route::resource('family_details', 'App\Http\Controllers\Api\V1\Admin\EmployeeContactAndAddressDetails');
    Route::get('/edit_family_details/{id}', [EmployeeContactAndAddressDetails::class, 'editFamilyDetails']);
    Route::post('/delete_family_details/{id}', [EmployeeContactAndAddressDetails::class, 'deleteFamilyDetails']);
    Route::get('/get_family_details', [EmployeeContactAndAddressDetails::class, 'getFamilyDetails']);
    Route::post('/relationexistencecheck', [EmployeeContactAndAddressDetails::class, 'relationExistenceCheck']);

    // Designation
    Route::get('leveldata/{level_id}', [EmployeeDesignationApiController::class, 'levelData']);
    Route::get('designation_edit/{level_id}', [EmployeeDesignationApiController::class, 'levelData']);
    Route::resource('designation', 'App\Http\Controllers\Api\V1\Admin\EmployeeDesignationApiController');
    Route::get('/fetchlevel', [EmployeeDesignationApiController::class, 'fetchLevel']);
    Route::get('/fetch_designation_level_data', [EmployeeDesignationApiController::class, 'fetchDesignationLevelData']);
    Route::get('/fetch_level_details', [EmployeeDesignationApiController::class, 'fetchLevelDetails']);
    Route::get('/designation_data', [EmployeeDesignationApiController::class, 'DesignationData']);
    Route::get('/fetch_emp_deignation', [EmployeeDesignationApiController::class, 'employeeDesignation']);

    //Level

    Route::resource('level', 'App\Http\Controllers\Api\V1\Admin\EmployeeLevelApiController');
    Route::get('fetchorgsitedesignation', [EmployeeLevelApiController::class, 'fetchAllDesignation']);
    Route::post('/update_level_status', [EmployeeLevelApiController::class, 'UpdateStatus']);

    // TimeSheetApiController
    Route::post('/createtimesheet', [TimeSheetApiController::class, 'createTimesheet']);
    Route::post('/timesheetsubmitforapproval', [TimeSheetApiController::class, 'submitApprovalTimesheet']);
    Route::get('fetchemployeealltimesheettask/{emp_id}', [TimeSheetApiController::class, 'fetchEmpAllTimesheet']);
    Route::get('/getspecifictimesheet/{slug}', [TimeSheetApiController::class, 'getspecificTimesheet']);
    Route::post('/deletetimesheet', [TimeSheetApiController::class, 'deleteTimesheet']);
    Route::post('/gettimesheet', [TimeSheetApiController::class, 'getTimesheet']);
    Route::get('/fetch_assigned_project/{id}', [TimeSheetApiController::class, 'fetchAssignedProjectById']);
    Route::get('/fetch_assigned_all_project/{id}', [TimeSheetApiController::class, 'fetchAssignedAllProjectById']);
    Route::post('/checktodayslefthours', [TimeSheetApiController::class, 'TodayseffortTimeleftCheck']);
    Route::post('/checktimeavailabilitybydate', [TimeSheetApiController::class, 'CheckTimeAvailability']);
    Route::post('/check_time_sheet_exist', [TimeSheetApiController::class, 'checkTimesheetExist']);
    Route::post('/downloadtimesheet', [TimeSheetApiController::class, 'DownloadTimesheet']);
    Route::post('/downloademployeetimesheet', [TimeSheetApiController::class, 'DownloadEmployeeTimesheet']);
    Route::get('fetchmanagersprojects/{user_id}', [TimeSheetApiController::class, 'fetchManagerProjects']);
    Route::get('fetchallresourcesfromprojectid/{project_id}', [TimeSheetApiController::class, 'fetchProjectsResources']);
    Route::post('fetchalltimesheetsforapproval', [TimeSheetApiController::class, 'fetchTimesheetApproval']);
    Route::post('timesheetactivitystatusupdate', [TimeSheetApiController::class, 'UpdateTimesheetStatus']);
    Route::post('timesheetactivitystatusupdate', [TimeSheetApiController::class, 'UpdateTimesheetStatus']);
    Route::post('groupstatuschangetimesheet', [TimeSheetApiController::class, 'UpdateTimesheetGroupStatus']);
    Route::get('gettimesheetwithuniquecompoffid/{unique_id}', [TimeSheetApiController::class, 'GetTimesheetUniqueId']);
    Route::get('emp_timesheet_pending', [TimeSheetApiController::class, 'fetchEmpPendingTimesheet']);
    Route::get('fetchtimesheetprojectmanagername/{slug}', [TimeSheetApiController::class, 'fetchProjectManagername']);

    //VendorDetailsApiController
    Route::post('/createVendordetails', [VendorDetailsApiController::class, 'createVendordetails']);
    Route::get('/getvendordetails', [VendorDetailsApiController::class, 'getVendordetails']);
    Route::post('/updateVendorstatus', [VendorDetailsApiController::class, 'updateVendorstatus']);
    Route::get('/fetchvendorbyslug', [VendorDetailsApiController::class, 'fetchVendorBySlug']);

    //MetricApiController
    Route::get('/getallmetric', [MetricApiController::class, 'GetallMetric']);
    Route::post('/createmetric', [MetricApiController::class, 'createMetric']);
    Route::post('/updateMetricStatus', [MetricApiController::class, 'updateMetricStatus']);
    Route::post('/createmetricvalues', [MetricApiController::class, 'createMetricValue']);
    Route::post('/deletemetricvalues', [MetricApiController::class, 'createMetricValueDelete']);
    Route::get('/getmetricbyslug/{slug}', [MetricApiController::class, 'getMetricbyslug']);
    Route::get('/getmetricvaluesbyid/{id}', [MetricApiController::class, 'getMetricvalues']);
    Route::get('/get_metric_values_longname/{longname}', [MetricApiController::class, 'getMetricValuesByLongname']);
    Route::delete('/deletemetricparent/{id}', [MetricApiController::class, 'deleteMetricParent']);

    //Employee Bank Details
    Route::post('/create_emp_bank_details', [EmployeeBankApiController::class, 'createBankDetails']);
    Route::post('/delete_emp_bank_details/{id}', [EmployeeBankApiController::class, 'deleteBankDetails']);
    Route::get('/fetch_bank_details', [EmployeeBankApiController::class, 'fetchBankDetails']);
    Route::get('/fetch_bank_details_by_id', [EmployeeBankApiController::class, 'fetchEmpBankDetailsById']);

    //AssetDetailsApicontroller
    Route::post('/createAssetdetails', [AssetDetailsApicontroller::class, 'createAssetdetails']);
    Route::get('/getAssetdetails', [AssetDetailsApicontroller::class, 'getAssetdetails']);
    Route::post('/updatedetailedAssetstatus', [AssetDetailsApicontroller::class, 'updatedetailedAssetstatus']);
    Route::get('/fetchdetailedAssetbyslug', [AssetDetailsApicontroller::class, 'fetchdetailedAssetBySlug']);
    Route::get('/fetch_assset_cat_details', [AssetDetailsApicontroller::class, 'fetchAssetCatDetails']);
    Route::post('/delete_assets_details/{id}', [AssetDetailsApicontroller::class, 'deleteAssetDetails']);

    //Employee Proof Details
    Route::post('/create_emp_proof_details', [EmployeeProofApiController::class, 'createEmployeeProofDetails']);
    Route::post('/delete_emp_proof_details/{id}', [EmployeeProofApiController::class, 'deleteProofDetails']);
    Route::get('/fetch_emp_proof_details', [EmployeeProofApiController::class, 'fetchEmpProofDetails']);
    Route::get('/fetch_emp_proof_details_by_id', [EmployeeProofApiController::class, 'fetchEmpProofDetailsById']);

    // AssetcategoriesApiController
    Route::get('/getallassetcategories', [AssetCategoriesApiController::class, 'getAllassetCategories']);
    Route::get('/fetch_childcategories/{slug}', [AssetCategoriesApiController::class, 'fetchChildCategories']);
    Route::post('/updateassetcategoriesstatus', [AssetCategoriesApiController::class, 'AssetCategoriesStatus']);
    Route::post('createassetcategories/', [AssetCategoriesApiController::class, 'createAssetCategories']);
    Route::get('/getcategoriesbyslug/{slug}', [AssetCategoriesApiController::class, 'getCategoriesbyslug']);
    Route::get('/getparentmetricvalues', [AssetCategoriesApiController::class, 'getParentmetricValues']);
    Route::get('/getchildmetricvalues/{id}', [AssetCategoriesApiController::class, 'getChildmetricValues']);
    Route::delete('/deleteassetcategories/{id}', [AssetCategoriesApiController::class, 'DeleteAssetcategories']);
    Route::get('/fetchassetcategoriesparenttagid/{id}', [AssetCategoriesApiController::class, 'fetchAssetTagId']);

    //EmployeeEPFOAccount
    Route::post('/create_emp_epfo_details', [EmployeeEpfoAccountApiController::class, 'createEpfoAccountDetails']);
    Route::post('/delete_emp_epfo_details/{id}', [EmployeeEpfoAccountApiController::class, 'deleteEpfoAcoountDetails']);
    Route::get('/fetch_emp_epfo_details_by_id', [EmployeeEpfoAccountApiController::class, 'fetchEmpEpfoDetailsById']);
    Route::get('/fetch_all_emp_epfo_details', [EmployeeEpfoAccountApiController::class, 'fetchAllEmpEpfoDetails']);

    // HrEmployeeReferencesApicontroller
    Route::post('/createreference', [HrEmployeeReferencesApicontroller::class, 'createReference']);
    Route::get('/getallreference/{id}', [HrEmployeeReferencesApicontroller::class, 'getallreference']);
    Route::delete('/deletereference/{id}', [HrEmployeeReferencesApicontroller::class, 'deleteReference']);
    Route::get('/fetchreference/{id}', [HrEmployeeReferencesApicontroller::class, 'fetchreference']);

    // HrEmployeeLanguagesApicontroller
    Route::post('/createlanguages', [HrEmployeeLanguagesApicontroller::class, 'createlanguages']);
    Route::post('/checklanguageexist', [HrEmployeeLanguagesApicontroller::class, 'checkLanguageExist']);
    Route::get('/getlanguagesKnown/{id}', [HrEmployeeLanguagesApicontroller::class, 'getlanguagesKnown']);
    Route::delete('/deletelanguagesKnown/{id}', [HrEmployeeLanguagesApicontroller::class, 'deletelanguagesKnown']);
    Route::get('/fetchlanguagesknown/{id}', [HrEmployeeLanguagesApicontroller::class, 'fetchlanguagesknown']);

    //Employee  Number
    Route::post('/create_emp_no', [EmployeeNumberApiContoller::class, 'createEmployeeNumber']);
    Route::post('/delete_emp_no/{id}', [EmployeeNumberApiContoller::class, 'deleteEmployeeNumber']);
    Route::get('/fetch_emp_no_by_id', [EmployeeNumberApiContoller::class, 'editEmployeeNumber']);
    Route::get('/fetch_all_emp_no_details', [EmployeeNumberApiContoller::class, 'index']);
    Route::get('/fetch_emp_no_details', [EmployeeNumberApiContoller::class, 'allEmployeeNumber']);
    Route::post('/update_employee_number_status', [EmployeeNumberApiContoller::class, 'updateEmployeeNumberStatus']);

    //Leave Master
    Route::post('/create_leave_rules', [LeaveMasterApiController::class, 'storeLeaveRules']);
    Route::post('/delete_leave_rules/{id}', [LeaveMasterApiController::class, 'deleteLeaveRule']);
    Route::get('/edit_leave_rules_by_slug', [LeaveMasterApiController::class, 'editLeaveRules']);
    Route::get('/fetch_all_leave_rules_details', [LeaveMasterApiController::class, 'index']);
    Route::post('/update_leave_status', [LeaveMasterApiController::class, 'updateLeaveMasterStatus']);

    //Leave Calculation
    Route::post('/create_leave_calculation', [LeaveCalculationApiController::class, 'storeLeaveRules']);
    Route::post('/delete_leave_cal/{id}', [LeaveCalculationApiController::class, 'deleteLeaveRule']);
    Route::get('/edit_leave_cal_by_slug', [LeaveCalculationApiController::class, 'editLeaveCalculation']);
    Route::get('/fetch_all_leave_cal_details', [LeaveCalculationApiController::class, 'index']);
    Route::post('/update_leave_cal_status/{id}', [LeaveCalculationApiController::class, 'updateLeaveCalculationStatus']);

    // //Apply Leave Api controller
    // Route::get('/fetchleavetypesfromleavemaster/{empID}', [ApplyLeaveApiController::class, 'fetchLeaveTypes']);
    // Route::post('/applyemployeeleave', [ApplyLeaveApiController::class, 'applyLeave']);

    //Get Financial Year
    Route::get('/fetch_active_financial_year', [LeaveCalculationApiController::class, 'fetchFinacialYear']);

    //Apply Leave Api controller
    Route::get('/fetchleavetypesfromleavemaster/{empID}', [ApplyLeaveApiController::class, 'fetchLeaveTypes']);
    Route::post('/applyemployeeleave', [ApplyLeaveApiController::class, 'applyLeave']);
    Route::get('/fetchemployeependingleaves/{emp_id}', [ApplyLeaveApiController::class, 'EmpPendingLeaves']);
    Route::get('/fetchemployeeleaveshistory/{emp_id}', [ApplyLeaveApiController::class, 'EmpLeaveHistory']);
    Route::post('/fetchemployeeleavesdeatils', [ApplyLeaveApiController::class, 'EmpLeaveDetails']);
    Route::get('/fetchempleavebyemployeeid/{id}', [ApplyLeaveApiController::class, 'FetchEmpLeaveByID']);
    Route::get('/fetchemployeeapprovalleaves/{emp_id}', [ApplyLeaveApiController::class, 'FetchApprovalLeaves']);
    Route::post('/fetchleavescountbyuserid', [ApplyLeaveApiController::class, 'CountEmpAppliedLeavesByEmpID']);
    Route::get('/fetchemployeeleaveforapproval/{id}', [ApplyLeaveApiController::class, 'FetchEmpLeaveForApproval']);
    Route::post('/cancelappliedleavebyemp', [ApplyLeaveApiController::class, 'empCancelLeave']);
    Route::post('/empcancelleaveafterstartdate', [ApplyLeaveApiController::class, 'empCancelLeaveAfterStartDate']);
    Route::post('/empleavestatusapproving', [ApplyLeaveApiController::class, 'ApprovingRejectingStatus']);
    Route::get('/fetchleavedashboarddetails/{emp_id}', [ApplyLeaveApiController::class, 'fetchLeaveDashboard']);
    Route::get('/fetchleavebalanacedetailscount/{emp_id}', [ApplyLeaveApiController::class, 'fetchLeaveBalane']);
    Route::get('/fetchallleavebalanacedetails/{emp_id}', [ApplyLeaveApiController::class, 'fetchAllLeaveBalaneCount']);
    Route::get('/fetchleavebreakup', [ApplyLeaveApiController::class, 'fetchLeaveBreakup']);
    Route::get('/fetchleavehistory/{leave_application_id}', [ApplyLeaveApiController::class, 'fetchLeaveHistory']);
    Route::get('fetchleavesandfinancialyear', [ApplyLeaveApiController::class, 'fetchLeavesandFinancialyear']);
    Route::get('/fetch_emp_applied_leave', [ApplyLeaveApiController::class, 'fetchEmpApplieLeavesDetails']);
    // Route::get('/fetch_team_applied_leave', [ApplyLeaveApiController::class, 'fetchTeamApplieLeavesDetails']);
    Route::get('/fetch_emp_pending_leave', [ApplyLeaveApiController::class, 'fetchEmpPendingAppliedLeave']);

    //travelldetailsController
    Route::post('/changetraveldetailinuser', [TraveldetailsApiController::class, 'ChangeTravelDetails']);
    Route::get('/gettravelstatus/{emp_id}', [TraveldetailsApiController::class, 'getTravelStatus']);
    Route::post('/createpassportdetails', [TraveldetailsApiController::class, 'CreatePassportDetails']);
    Route::post('/createvisadetails', [TraveldetailsApiController::class, 'CreateVisaDetails']);
    Route::post('/createtraveldetails', [TraveldetailsApiController::class, 'CreateTravelDetails']);
    Route::get('/fetchpassportdetailslov/{emp_id}', [TraveldetailsApiController::class, 'fetchPassportDetails']);
    Route::get('/fetchvisadetailslov/{emp_id}', [TraveldetailsApiController::class, 'fetchVisaDetails']);
    Route::get('/fetchpassportdetailsdatas/{emp_id}', [TraveldetailsApiController::class, 'fetchPassportDetailsDatas']);
    Route::get('/fetchvisadetailsdatas/{emp_id}', [TraveldetailsApiController::class, 'fetchVisaDetailsDatas']);
    Route::get('/fetchtraveldetailsdatas/{emp_id}', [TraveldetailsApiController::class, 'fetchTravelDetailsDatas']);
    Route::get('/fetchtraveldetailsdatasforedit/{id}', [TraveldetailsApiController::class, 'fetchTravelDetailsDatasForeEdit']);
    Route::get('/fetchvisadetailsdatasforedit', [TraveldetailsApiController::class, 'fetchVisaDetailsDatasForeEdit']);
    Route::get('/fetchpassportdetailsdatasforedit', [TraveldetailsApiController::class, 'fetchPassportDetailsDatasForeEdit']);
    Route::post('/deletepassportdetails', [TraveldetailsApiController::class, 'deletePassportDetails']);
    Route::post('/deletevisadetails', [TraveldetailsApiController::class, 'deleteVisaDetails']);
    Route::post('/deletetravelhistorydetails', [TraveldetailsApiController::class, 'deleteTravelDetails']);

    // EmployeeExitFormalitiesApiController
    Route::get('/fetchemployeeseperateprocess/{emp_id}', [EmployeeExitFormalitiesApiController::class, 'fetchEmployeeSeperateProcess']);
    Route::get('/fetchprimarymanagerbyid/{emp_id}', [EmployeeExitFormalitiesApiController::class, 'fetchPrimaryManagerbyID']);
    Route::post('/saveemployeeseperationprocess', [EmployeeExitFormalitiesApiController::class, 'saveEmployeeSeperateProcess']);
    Route::post('/approveonbehalf', [EmployeeExitFormalitiesApiController::class, 'ApproveOnbehalf']);
    Route::post('/saveemployeeseperationfromexitinterview', [EmployeeExitFormalitiesApiController::class, 'saveEmployeeSeperationFromExitInterview']);
    Route::get('/fetchallquestions/{emp_id}', [EmployeeExitFormalitiesApiController::class, 'fetchAllQuestions']);
    Route::post('/createamendquestions', [EmployeeExitFormalitiesApiController::class, 'CreateAmendQuestions']);
    Route::post('/updatequestionstatus', [EmployeeExitFormalitiesApiController::class, 'updateQuestionStatus']);
    Route::post('/updatesectionstatus', [EmployeeExitFormalitiesApiController::class, 'updateSectionStatus']);
    Route::post('/deletequestions', [EmployeeExitFormalitiesApiController::class, 'deleteQuestion']);
    Route::post('/deletesections', [EmployeeExitFormalitiesApiController::class, 'deleteSections']);
    Route::get('/fetchalluserroles', [EmployeeExitFormalitiesApiController::class, 'fetchAlluserRoles']);
    Route::get('/fetchalllookupparentsvalues', [EmployeeExitFormalitiesApiController::class, 'fetchAlllookupParent']);
    Route::get('/fetchquestionbyid/{question_id}', [EmployeeExitFormalitiesApiController::class, 'FetchQuestionByID']);
    Route::post('/saveemployeeanswerfromhr', [EmployeeExitFormalitiesApiController::class, 'SaveHrAnswersforemp']);
    Route::post('/saveemployeeanswerfrommanager', [EmployeeExitFormalitiesApiController::class, 'SaveManagerAnswersforemp']);
    Route::get('/fetchhrquestionsforexitemployee/{emp_id}', [EmployeeExitFormalitiesApiController::class, 'FetchHRQuestions']);
    Route::get('/fetchmanagerquestionsforexitemployee/{emp_id}', [EmployeeExitFormalitiesApiController::class, 'FetchManagerQuestions']);
    Route::post('/finishemployeeanswerfromhr', [EmployeeExitFormalitiesApiController::class, 'FinishHrAnswersforemp']);
    Route::post('/finishemployeeanswerfrommanager', [EmployeeExitFormalitiesApiController::class, 'FinishManagerAnswersforemp']);
    Route::post('/makempinactivefromexitinterview', [EmployeeExitFormalitiesApiController::class, 'MakeEmpInactive']);
    Route::get('/fetchemployeeleavedetailscount/{emp_id}', [EmployeeExitFormalitiesApiController::class, 'FetchEmpAllLeaveDetails']);
    Route::get('/fetchallsections/{emp_id}', [EmployeeExitFormalitiesApiController::class, 'fetchAllSections']);
    Route::post('/savesectionarray', [EmployeeExitFormalitiesApiController::class, 'SaveSections']);
    Route::get('/fetchsectionbyidforedit/{id}', [EmployeeExitFormalitiesApiController::class, 'fetchsectionbyidforedit']);
    Route::get('/fetchsectionnamefromheader/{id}', [EmployeeExitFormalitiesApiController::class, 'fetchSectionNameFromHeader']);
    Route::get('/fetchrolenamefromsection/{id}', [EmployeeExitFormalitiesApiController::class, 'fetchRolenamefromSection']);
    Route::get('/get_manager_noc', [EmployeeExitFormalitiesApiController::class, 'fetchManagerNoc']);
    Route::get('fetchemployeeSectionsforexitinterview', [EmployeeExitFormalitiesApiController::class, 'fetchEmployeeSectionsforExit']);
    Route::post('fetchemployeequestionsfromsectionid', [EmployeeExitFormalitiesApiController::class, 'fetchEmpQuestionsfromSectionid']);
    Route::post('/saveemployeequestionanswer', [EmployeeExitFormalitiesApiController::class, 'saveEmployeeQuestionAnswer']);
    Route::get('/submitemployeequestions/{emp_id}', [EmployeeExitFormalitiesApiController::class, 'SubmitEmpQuestions']);
    Route::post('/saveempnewdetails', [EmployeeExitFormalitiesApiController::class, 'saveEmpNewDetails']);
    Route::get('/fetchempnewdetails/{emp_id}', [EmployeeExitFormalitiesApiController::class, 'fetchEmpnewDetails']);
    Route::get('/checkifmanager/{emp_id}', [EmployeeExitFormalitiesApiController::class, 'checkIfManager']);
    Route::get('fetchmanagers/{emp_id}', [EmployeeExitFormalitiesApiController::class, 'fetchManagersFromOrganisation']);
    Route::post('createreportingmanager', [EmployeeExitFormalitiesApiController::class, 'CreateReportingManager']);
    Route::get('/fetch_manager_project', [EmployeeExitFormalitiesApiController::class, 'fetchManagerProjectDetails']);
    Route::post('/cancel_emp_seperation_process', [EmployeeExitFormalitiesApiController::class, 'cancelEmpSeperation']);

    //Full and final settlement
    Route::get('/fetchempfullfinalsettlementedit/{slug}', [EmployeeExitFormalitiesApiController::class, 'fetchEmpFullFinalSettlementEdit']);
    Route::get('/fetchempfullfinalsettlement/{emp_id}', [EmployeeExitFormalitiesApiController::class, 'fetchEmpFullFinalSettlement']);
    Route::post('/saveempfullfinalsettlement', [EmployeeExitFormalitiesApiController::class, 'saveEmpFullFinalSettlement']);

    Route::post('/saveexitinterviewempdetails', [EmployeeExitFormalitiesApiController::class, 'saveExitInterviewEmpDetails']);
    Route::get('/fetchexitinterviewempedit/{slug}', [EmployeeExitFormalitiesApiController::class, 'fetchExitInterviewEmpEdit']);
    Route::get('/fetchexitinterviewempdetails/{empid}', [EmployeeExitFormalitiesApiController::class, 'fetchExitInterviewEmpDetails']);

    //HremployeeCompOffApiController
    Route::get('/fetchappliedcompoffdetails', [CompOffApiController::class, 'FetchAppliedCompoff']);
    Route::post('/compoffstatuschange', [CompOffApiController::class, 'CompOffstatusChange']);

    //All employee Leave Applied Details with Status
    Route::get('/fetch_all_emp_applied_leave', [ApplyLeaveApiController::class, 'fetchAllEmployeeLeaveAppliedDetails']);

    //Leave Calculation To get only SICK,EARNED,CASUAL
    Route::get('/fetch_leave_type_calculation', [LeaveMasterApiController::class, 'leaveTypesCalculation']);

    //Financial Year Api
    Route::get('/fetch_financial_year', [FinancialYearApiController::class, 'index']);

    //Employee Esic Number
    Route::post('/create_emp_esic_details', [EmployeeEsicsApiController::class, 'createEmpEsicDetails']);
    Route::post('/delete_emp_esic_details/{id}', [EmployeeEsicsApiController::class, 'deleteEmpEsicDetails']);
    Route::get('/fetch_emp_eisc_details', [EmployeeEsicsApiController::class, 'fetchEmpEsicDetails']);
    Route::get('/fetch_emp_esic_details_by_id', [EmployeeEsicsApiController::class, 'fetchEmpEsicDetailsById']);

    //Announcement Crud
    Route::post('/create_announcement', [AnnouncementApiController::class, 'createAnnouncements']);
    Route::post('/delete_announcement/{id}', [AnnouncementApiController::class, 'deleteAnnouncements']);
    Route::get('/fetch_announcement', [AnnouncementApiController::class, 'editAnnouncements']);
    Route::get('/fetch_all_announcement', [AnnouncementApiController::class, 'index']);
    Route::get('/fetch_current_day_announcement', [AnnouncementApiController::class, 'fetchCurrentDayAnnouncememt']);
    // Route::get('/fetch_emp_no_details', [EmployeeNumberApiContoller::class, 'allEmployeeNumber']);
    Route::post('/update_announcement', [AnnouncementApiController::class, 'updateAnnouncements']);
    Route::post('/update_announcement_status', [AnnouncementApiController::class, 'updateAnnouncementsStatus']);

    //Dashoard
    Route::get('/fetch_team_applied_leave', [DashboardApiController::class, 'fetchTeamApplieLeavesDetails']);
    Route::get('emp_timesheet_pending', [DashboardApiController::class, 'fetchEmpPendingTimesheet']);
    Route::get('/fetch_emp_applied_leave', [ApplyLeaveApiController::class, 'fetchEmpApplieLeavesDetails']);
    Route::get('/fetch_emp_pending_leave', [DashboardApiController::class, 'fetchEmpPendingAppliedLeave']);
    Route::get('/fetch_upcoming_holidays', [DashboardApiController::class, 'fetchUpcomingHoliday']);
    Route::get('/fetch_current_day_announcement', [DashboardApiController::class, 'fetchCurrentDayAnnouncememt']);
    Route::get('/fetch_emp_current_month_birthday', [DashboardApiController::class, 'fetchEmpCurrentMonthBirthday']);
    Route::get('/fecth_emp_leave_details', [DashboardApiController::class, 'fetchEmpLeaveDetails']);

//SysytemadminNOC
    Route::get('/get_system_admin_noc', [EmployeeExitFormalitiesApiController::class, 'fetchSystemAdminNoc']);
    Route::get('/fetchsystemadmins/{emp_id}', [EmployeeExitFormalitiesApiController::class, 'fetchSystemAdmins']);
    Route::get('/fetchsystemadminquestionsforexitemployee/{emp_id}', [EmployeeExitFormalitiesApiController::class, 'FetchSystemAdminQuestions']);
    Route::post('/saveemployeeanswerfromsystemadmin', [EmployeeExitFormalitiesApiController::class, 'SaveSystemAdminAnswersforemp']);
    Route::post('/finishsystemadminanswer', [EmployeeExitFormalitiesApiController::class, 'FinishSystemAdminAnswersforemp']);

//Notifications
    Route::get('fetchnotifications', [NotificationApiController::class, 'index']);
    Route::post('/update_notifications_status', [NotificationApiController::class, 'updateNotificationsStatus']);

    //Expense Tracker - Transaction details
    Route::post('create_transaction', [TransactionApiController::class, 'createTransaction']);
    Route::get('/fetch_transaction_data', [TransactionApiController::class, 'fetchTransactionData']);
    Route::get('/fetch_transaction_slug', [TransactionApiController::class, 'fetchTransactionBySlug']);
    Route::post('/delete_transaction', [TransactionApiController::class, 'deleteTransaction']);
    Route::get('/transaction_excel_data', [TransactionApiController::class, 'transactionExcelData']);

//Recruitment APIs
    Route::get('/fetch_all_candidate_data', [CandidateRecruitmentApiController::class, 'index']);
    Route::get('/fetch_candidate_details', [CandidateRecruitmentApiController::class, 'fetchCandidateDetails']);
    Route::post('/assign_candidate_job', [CandidateRecruitmentApiController::class, 'assignCandidateJob']);
    Route::post('create_candidate_details', [CandidateRecruitmentApiController::class, 'createRecruitmentCandidates']);
    Route::get('/fetch_candidate_slug', [CandidateRecruitmentApiController::class, 'fetchCandidateBySlug']);
    Route::delete('/delete_candiate_details/{id}', [CandidateRecruitmentApiController::class, 'deleteCandidateDetails']);
    Route::get('/view_candidate_details', [CandidateRecruitmentApiController::class, 'viewCandidateDetails']);
    Route::get('/fetch_candidate_timeline', [CandidateRecruitmentApiController::class, 'fetchCandidateTimeline']);
    Route::post('/update_recruitment_candidates_status', [CandidateRecruitmentApiController::class, 'updateRecruitmentCandidateStatus']);
    Route::get('/fetch_recruitment_contacts/{parent_id}', [CandidateRecruitmentApiController::class, 'fetchRecruitmentContacts']);
    Route::get('/fetch_recruitment_contacts_by_id/{id}', [CandidateRecruitmentApiController::class, 'fetchRecruitmentContactById']);
    Route::delete('/delete_recruitment_contacts_by_id/{id}', [CandidateRecruitmentApiController::class, 'deleteRecruitmentContactById']);
    Route::post('/save_recruitment_contact', [CandidateRecruitmentApiController::class, 'SaveRecruitmentContact']);
    Route::get('/fetchcandidaterecruitmentdocuments', [CandidateRecruitmentApiController::class, 'FetchCandidateDoc']);
    Route::post('/create_candidate_doc', [CandidateRecruitmentApiController::class, 'CreateCandidateDoc']);
    Route::delete('/delete_candidate_document/{id}', [CandidateRecruitmentApiController::class, 'DeletecandidateDoc']);
    Route::get('/change_candidate_status/{id}', [CandidateRecruitmentApiController::class, 'ChangestatuscandidateDoc']);
    Route::post('/create_recruitment_connect', [CandidateRecruitmentApiController::class, 'createConnect']);
    Route::get('/fetch_recruitment_connect', [CandidateRecruitmentApiController::class, 'fetchConnect']);
    Route::get('/edit_recruitment_connect/{id}', [CandidateRecruitmentApiController::class, 'EditConnect']);
    Route::delete('/delete_recruitment_connect/{id}', [CandidateRecruitmentApiController::class, 'deleteConnect']);
    Route::post('/createamendserviceinviewpage', [CandidateRecruitmentApiController::class, 'CreateService']);
    Route::post('/updateconnectdetailsinviewpage', [CandidateRecruitmentApiController::class, 'updateCompanyview']);
    Route::get('/change_recruitment_primary_contact/{id}', [CandidateRecruitmentApiController::class, 'UpdateContactPrimary']);
    Route::post('/editcandidateskillsandcertificatebyid', [CandidateRecruitmentApiController::class, 'EditrecruitmentSkillsbyID']);
    Route::post('/savecandidateskillsandcertificate', [CandidateRecruitmentApiController::class, 'SavecandidateSkillsandCertificate']);
    Route::post('/delete_candidate_details_by_type', [CandidateRecruitmentApiController::class, 'DeleteCandidateBytype']);
    Route::get('/getconnectdocuments', [CandidateRecruitmentApiController::class, 'getConnectDocuments']);
    Route::get('/edit_connect_document/{id}', [CandidateRecruitmentApiController::class, 'editConnectDocument']);
    Route::post('/create_connect_document', [CandidateRecruitmentApiController::class, 'createConnectDocument']);
    Route::delete('/delete_connect_document/{id}', [CandidateRecruitmentApiController::class, 'deleteConnectDocument']);
    Route::post('/update_connect_doc_status', [CandidateRecruitmentApiController::class, 'updateConnectDocStatus']);

    Route::post('/create_connect_notes', [CandidateRecruitmentApiController::class, 'createConnectNotes']);
    Route::get('/fetch_connect_notes', [CandidateRecruitmentApiController::class, 'fetchConnectNotes']);
    Route::get('/fetch_latest_connect_notes', [CandidateRecruitmentApiController::class, 'fetchConnectLatestNotes']);

    //Recruitment  Jobs
    Route::post('/create_recruitment_job', [RecruitmentJobsApiController::class, 'createRecruitmentJobs']);
    Route::post('/delete_recruitment_job/{slug}', [RecruitmentJobsApiController::class, 'deleteRecruitmentJobs']);
    Route::get('/fetch_recruitment_job', [RecruitmentJobsApiController::class, 'editRecruitmentJobs']);
    Route::get('/fetch_all_recruitment_job', [RecruitmentJobsApiController::class, 'index']);
    Route::get('/fetch_all_active_job', [RecruitmentJobsApiController::class, 'activeJobs']);
    Route::post('/update_recruitment_job_status', [RecruitmentJobsApiController::class, 'updateRecruitmentJobs']);
    Route::get('/fetch_candidate_job_details', [RecruitmentJobsApiController::class, 'fetchCandidateJobDetails']);
    Route::get('/fetch_candidates_activity', [RecruitmentJobsApiController::class, 'fetchCandidateActivity']);

    //Schedule Interviews

    Route::post('/create_schedule_interview', [ScheduleInterviewApiController::class, 'createScheduleInterview']);
    Route::get('/fetch_all_schedule_interview', [ScheduleInterviewApiController::class, 'index']);
    Route::get('/fetch_schedule_intervew_slug', [ScheduleInterviewApiController::class, 'fetchIntervieslug']);
    // Route::get('/fetch_all_active_job', [RecruitmentJobsApiController::class, 'activeJobs']);
    Route::post('/update_interview_status', [ScheduleInterviewApiController::class, 'updateInterviewStatus']);
    Route::post('/update_candidate_job_status', [ScheduleInterviewApiController::class, 'UpdateCandidateJobStatus']);
    Route::get('/fetch_candidate_applied_job', [ScheduleInterviewApiController::class, 'fetchCandidateAppliedjob']);
    Route::post('/delete_interview_schedule/{id}', [ScheduleInterviewApiController::class, 'deleteScheduleInterview']);

    //Notes
    Route::get('/fetch_notes', [NotesApiController::class, 'index']);
    Route::get('/fetchsavednotes', [NotesApiController::class, 'fetchSavedNotes']);
    Route::get('/fetch_saved_notes_candidate_id', [NotesApiController::class, 'fetchNotesCandidateId']);
    Route::post('/create_notes', [NotesApiController::class, 'createNotes']);
    Route::post('/delete_notes', [NotesApiController::class, 'deleteNotes']);

    //Remainder Crud
    Route::post('/create_reminder', [CandidateReminderApiController::class, 'storeReminderDetails']);
    Route::get('/fetch_all_reminder', [CandidateReminderApiController::class, 'index']);
    Route::get('/fetch_reminder_slug', [CandidateReminderApiController::class, 'fetchReminderBySlug']);

    //Leads Crud
    Route::resource('leads', 'App\Http\Controllers\Api\V1\Admin\LeadsApiController');
    Route::get('/leads_list', [LeadsApiController::class, 'getLeadsList']);
    Route::get('/getcontactlead/{id}', [LeadsApiController::class, 'getContactLead']);
    Route::post('/create_contact_lead', [LeadsApiController::class, 'createContactLeadDetails']);
    Route::post('/updatestatusleadcontact', [LeadsApiController::class, 'updateLeadContactStatus']);
    Route::post('/updateleaddocumentstatus', [LeadsApiController::class, 'updateLeadDocumentStatus']);
    Route::get('/fetch_contact_lead/{id}', [LeadsApiController::class, 'fetchContactLeadEdit']);
    Route::get('/fetch_lead_document_by_id/{id}', [LeadsApiController::class, 'fetchleadDocEdit']);
    Route::delete('/delete_contact_lead/{id}', [LeadsApiController::class, 'deletecontactLead']);
    Route::delete('/delete_contact_lead_document/{id}', [LeadsApiController::class, 'deleteLeadDocument']);
    Route::get('/fetchleadcontacts', [LeadsApiController::class, 'fetchLeadContacts']);
    Route::get('/getleaddocuments/{id}', [LeadsApiController::class, 'fetchLeadDocument']);
    Route::post('/create_lead_document', [LeadsApiController::class, 'SaveLeadDocument']);
    Route::post('/update_leads_status', [LeadsApiController::class, 'updateLeadStatus']);
    Route::post('/update_leads_favourite', [LeadsApiController::class, 'updateLeadFavourite']);
    Route::get('/fetchleadownersbyrole', [LeadsApiController::class, 'fetchLeadownersbyrole']);

    Route::get('/fetch_upcoming_tasks', [LeadsTimelineApiController::class, 'fetchUpcomingTasks']);
    //Leads Followup
    Route::resource('leadsfollowup', 'App\Http\Controllers\Api\V1\Admin\LeadsFollowupApiController');
    Route::post('/update_followup_status', [LeadsFollowupApiController::class, 'updateFollowupStatus']);
    Route::post('/mark_followup_complete', [LeadsFollowupApiController::class, 'markFollowupComplete']);

    // Lead notes
    Route::post('/create_lead_notes', [LeadsApiController::class, 'createLeadNotes']);
    Route::get('/get_lead_notes', [LeadsApiController::class, 'getLeadNotes']);
    Route::post('/update_lead_notes', [LeadsApiController::class, 'updateLeadNotes']);
    Route::delete('/delete_lead_note/{id}', [LeadsApiController::class, 'deleteLeadNote']);
    Route::post('/update_lead_type_status', [LeadsApiController::class, 'updateLeadTypeStatus']);

    Route::get('/fetch_lead_timeline', [LeadsTimelineApiController::class, 'fetchTimeline']);

    Route::post('/update_lead_logo', [LeadsApiController::class, 'updateLeadLogo']);
    Route::post('/update_lead_category', [LeadsApiController::class, 'updateLeadCategory']);
    Route::get('/fetch_lead_count', [LeadsApiController::class, 'fetchLeadCount']);
    Route::get('/fetch_lead_chart', [LeadsApiController::class, 'fetchLeadChart']);

    Route::get('/change_lead_primary_contact', [LeadsApiController::class, 'updatePrimaryContact']);
    Route::get('/fetch_lead_count_details', [LeadsApiController::class, 'fetchLeadCountDetails']);

    // Lead Meetings start
    Route::resource('lead_meeting', 'App\Http\Controllers\Api\V1\Admin\LeadsMeetingApiController');
    Route::get('/upcoming_lead_meetings', [LeadsMeetingApiController::class, 'upcomingLeadMeetings']);
    Route::post('/mark_meeting_complete', [LeadsMeetingApiController::class, 'markMeetingComplete']);

    // Lead Meetings end

    //EmployeeTODO 
    Route::post('/fetch_employee_todo', [EmpTodoApiController::class, 'fetchEmployeeTodo']);
    Route::post('/edit_todo_task', [EmpTodoApiController::class, 'EditToDoTask']);
    Route::post('/update_todo_favourite', [EmpTodoApiController::class, 'updateToDoFavourite']);
    Route::post('/update_todo_status', [EmpTodoApiController::class, 'updateToDostatus']);
    Route::post('/save_employee_to_do', [EmpTodoApiController::class, 'SaveToDo']);

    //Lead cal logs start
    Route::resource('lead_call_log', 'App\Http\Controllers\Api\V1\Admin\LeadLogCallsApiController');
    Route::get('/upcoming_call_logs', [LeadLogCallsApiController::class, 'upcomingCallLogs']);
    //Lead cal logs end

    Route::get('/fetch_leads_export', [LeadsApiController::class, 'fetchLeadsExport']);
});
