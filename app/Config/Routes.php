<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */


// =====================================================
// FRONTEND - PUBLIC
// =====================================================

$routes->get('/', 'Home::index');
$routes->get('leadership', 'Home::leadership');
$routes->get('mla', 'Home::mla');
$routes->get('mla_bkup', 'Home::mla_bkup');



$routes->group('api',  ['namespace' => 'App\Controllers\Api'],function ($routes) {

        
        $routes->get('master/state', 'Master::state');
        $routes->get('master/party', 'Master::party');
        $routes->get('master/district', 'Master::district');
        $routes->get('master/constituency', 'Master::constituency');
        $routes->get('master/survey-categories', 'Master::surveyCategories');

        // Public
        $routes->post('voter/login', 'AuthApi::voterlogin');
        $routes->post('voter/register', 'AuthApi::voterRegister');
        //$routes->get('test', 'AuthApi::test');
        // Protected
        $routes->get('voter/profile','AuthApi::voterprofile',['filter' => 'apiToken']);
        $routes->post('voter/profile-photo','AuthApi::voterProfilePhoto',['filter' => 'apiToken']);
        $routes->post('voter/logout','AuthApi::voterlogout',['filter' => 'apiToken']);
        $routes->get('voter/dashboard','Voter::dashboard',['filter' => 'apiToken']);
        $routes->get('voter/complaints','Voter::complaints',['filter' => 'apiToken']);
        // Public MLA   
        $routes->post('mla/login', 'AuthApi::login');
        $routes->get('profile', 'AuthApi::profile', ['filter' => 'mlaToken']);
        $routes->post('logout', 'AuthApi::logout', ['filter' => 'mlaToken']);

// =====================================================
// CHANGE PASSWORD APIs
// =====================================================

// Voter Change Password
$routes->post(
    'voter/change-password',
    'AuthApi::voterChangePassword',
    ['filter' => 'apiToken']
);

// MLA Change Password
$routes->post(
    'mla/change-password',
    'AuthApi::mlaChangePassword',
    ['filter' => 'mlaToken']
);

    }
);
// =====================================================
// ADMIN AUTH - PUBLIC
// =====================================================

$routes->group('admin',  ['namespace' => 'App\Controllers\Admin'],
   function ($routes) {

        // Login page
        $routes->get('login','Auth::login');
        // Login submit
        $routes->post('login','Auth::loginCheck' );
        // Logout
        $routes->get('logout','Auth::logout' );
    }
);


// =====================================================
// ADMIN AJAX - PUBLIC
// IMPORTANT
// Registration page uses these routes.
// No admin login required.
// =====================================================

$routes->group('admin', ['namespace' => 'App\Controllers\Admin' ],
    function ($routes) {

        // State -> District
        $routes->get(
            'get-districts/(:num)',
            'ConstituencyManagement::getDistricts/$1'
        );

        // District -> Constituency
        $routes->get(
            'get-constituencies/(:num)',
            'MLAManagement::getConstituencies/$1'
        );
    }
);


// =====================================================
// ADMIN - PROTECTED
// ADMIN LOGIN REQUIRED
// =====================================================

$routes->group(
    'admin',
    [
        'namespace' => 'App\Controllers\Admin',
        'filter'    => 'adminAuth'
    ],
    function ($routes) {


        // =================================================
        // DASHBOARD
        // =================================================

        $routes->get(
            'dashboard',
            'Dashboard::index'
        );
// =================================================
// FEEDBACK CATEGORY MANAGEMENT
// =================================================

$routes->post(
    'feedback-categories/store',
    'FeedbackCategories::store'
);

$routes->post(
    'feedback-categories/update/(:num)',
    'FeedbackCategories::update/$1'
);

$routes->post(
    'feedback-categories/status/(:num)',
    'FeedbackCategories::changeStatus/$1'
);
$routes->post
('feedback-categories/delete/(:num)', 
'FeedbackCategories::delete/$1');

        // =================================================
// SURVEY MANAGEMENT ROUTES
// =================================================

$routes->get('survey-management', 'SurveyManagement::index');
$routes->get('survey-management/data', 'SurveyManagement::dashboardData');
$routes->get('survey-management/get/(:num)', 'SurveyManagement::getSurvey/$1');
$routes->post('survey-management/create', 'SurveyManagement::create');
$routes->post('survey-management/update/(:num)', 'SurveyManagement::update/$1');
$routes->post('survey-management/delete/(:num)', 'SurveyManagement::delete/$1');
$routes->get('survey-management/get-mlas', 'SurveyManagement::getMlas');
$routes->get('survey-management/get-question-types', 'SurveyManagement::getQuestionTypes');
$routes->post('survey-management/add-question', 'SurveyManagement::addQuestion');
$routes->post('survey-management/update-question/(:num)', 'SurveyManagement::updateQuestion/$1');
$routes->post('survey-management/delete-question/(:num)', 'SurveyManagement::deleteQuestion/$1');

        // =================================================
        // MANAGEMENT ROUTES
        // =================================================

        $routes->get(
            'mla-management',
            'MLAManagement::index'
        );

        $routes->get(
            'party-management',
            'PartyManagement::index'
        );

        $routes->get(
            'constituency-management',
            'ConstituencyManagement::index'
        );

        $routes->get(
            'complaint-management',
            'ComplaintManagement::index'
        );

        $routes->post(
            'complaint/save',
            'Complaint::save'
        );

        $routes->get(
            'survey-management',
            'SurveyManagement::index'
        );

        $routes->get(
            'survey-management/data',
            'SurveyManagement::dashboardData'
        );

        $routes->get(
            'media-library',
            'MediaLibrary::index'
        );

        $routes->get(
            'feedback-dashboard',
            'FeedbackDashboard::index'
        );

        $routes->get(
            'activity-logs',
            'ActivityLogs::index'
        );

        $routes->get(
            'voter-management',
            'VoterManagement::index'
        );

        $routes->get(
            'notification-center',
            'NotificationCenter::index'
        );
        //=================================================
        //MLA WORK REPORT
        //=================================================

        $routes->get('mla-work-report', 'MlaWorkReport::index');

        // =================================================
        // RATING QUESTION ROUTES
        // =================================================

        $routes->get(
            'ratingquestion',
            'RatingQuestionController::index'
        );
        

        $routes->get(
            'ratingquestion/create',
            'RatingQuestionController::create'
        );

        $routes->post(
            'ratingquestion/store',
            'RatingQuestionController::store'
        );

        $routes->get(
            'ratingquestion/edit/(:num)',
            'RatingQuestionController::edit/$1'
        );

        $routes->post(
            'ratingquestion/update/(:num)',
            'RatingQuestionController::update/$1'
        );

        $routes->get(
            'ratingquestion/delete/(:num)',
            'RatingQuestionController::delete/$1'
        );

        $routes->get(
            'ratingquestion/view/(:num)',
            'RatingQuestionController::view/$1'
        );

        $routes->get(
            'ratingquestion/toggle-status/(:num)',
            'RatingQuestionController::toggleStatus/$1'
        );

        $routes->post(
            'ratingquestion/update-order',
            'RatingQuestionController::updateOrder'
        );

        $routes->get(
            'ratingquestion/get-questions',
            'RatingQuestionController::getQuestions'
        );

        $routes->post(
            'ratingquestion/clear-cache',
            'RatingQuestionController::clearCache'
        );


        // =================================================
        // MANAGERATINGQUESTION ALIAS
        // =================================================

        $routes->get(
            'manageratingquestion',
            'RatingQuestionController::index'
        );

        $routes->get(
            'manageratingquestion/create',
            'RatingQuestionController::create'
        );

        $routes->post(
            'manageratingquestion/store',
            'RatingQuestionController::store'
        );

        $routes->get(
            'manageratingquestion/edit/(:num)',
            'RatingQuestionController::edit/$1'
        );

        $routes->post(
            'manageratingquestion/update/(:num)',
            'RatingQuestionController::update/$1'
        );

        $routes->get(
            'manageratingquestion/delete/(:num)',
            'RatingQuestionController::delete/$1'
        );

        $routes->get(
            'manageratingquestion/view/(:num)',
            'RatingQuestionController::view/$1'
        );

        $routes->get(
            'manageratingquestion/toggle-status/(:num)',
            'RatingQuestionController::toggleStatus/$1'
        );

        $routes->post(
            'manageratingquestion/update-order',
            'RatingQuestionController::updateOrder'
        );


        // =================================================
        // SEARCH
        // =================================================

        $routes->get(
            'search',
            'Search::index'
        );


        // =================================================
        // CONSTITUENCY MANAGEMENT
        // =================================================

        // NOTE:
        // get-districts is public above.
        // Do NOT add it again here.

        $routes->post(
            'constituency/save',
            'ConstituencyManagement::save'
        );

        $routes->get(
            'constituency/get/(:num)',
            'ConstituencyManagement::getConstituency/$1'
        );

        $routes->post(
            'constituency/update',
            'ConstituencyManagement::update'
        );

        $routes->post(
            'constituency/delete/(:num)',
            'ConstituencyManagement::delete/$1'
        );


        // =================================================
        // MLA MANAGEMENT
        // =================================================

        // NOTE:
        // get-constituencies is public above.
        // Do NOT add it again here.

        $routes->post(
            'mla/save',
            'MLAManagement::save'
        );

        $routes->get(
            'mla/get/(:num)',
            'MLAManagement::get/$1'
        );

        $routes->post(
            'mla/update',
            'MLAManagement::update'
        );

        $routes->get(
            'mla/delete/(:num)',
            'MLAManagement::delete/$1'
        );


        // =================================================
        // PARTY MANAGEMENT
        // =================================================

        $routes->post(
            'party/save',
            'PartyManagement::save'
        );

        $routes->get(
            'party/get/(:num)',
            'PartyManagement::getParty/$1'
        );

        $routes->post(
            'party/update',
            'PartyManagement::update'
        );

        $routes->get(
            'party/delete/(:num)',
            'PartyManagement::delete/$1'
        );
    }
);

// ==========================================
// OPPOSITION MLA MANAGEMENT ROUTES
// ==========================================

$routes->get(
    'admin/opposition-management',
    'Admin\OppositionManagement::index'
);

$routes->post(
    'admin/opposition-management/save',
    'Admin\OppositionManagement::save'
);

$routes->get(
    'admin/opposition-management/get/(:num)',
    'Admin\OppositionManagement::get/$1'
);

$routes->post(
    'admin/opposition-management/update',
    'Admin\OppositionManagement::update'
);

$routes->get(
    'admin/opposition-management/delete/(:num)',
    'Admin\OppositionManagement::delete/$1'
);

$routes->post(
    'admin/opposition-management/delete/(:num)',
    'Admin\OppositionManagement::delete/$1'
);

$routes->get(
    'admin/opposition-management/constituencies/(:num)',
    'Admin\OppositionManagement::getConstituencies/$1'
);

// =====================================================
// USER AUTH / REGISTRATION - PUBLIC
// =====================================================

$routes->group(
    'user',
    [
        'namespace' => 'App\Controllers\User'
    ],
    function ($routes) {


        // =================================================
        // LOGIN
        // =================================================

        $routes->get(
            'login',
            'Auth::index'
        );

        $routes->post(
            'login',
            'Auth::login'
        );

        $routes->get(
            'google-login',
            'Auth::googleLogin'
        );

        $routes->get(
            'google-callback',
            'Auth::googleCallback'
        );

        $routes->post(
            'login/check',
            'Auth::loginCheck'
        );


        // =================================================
        // REGISTRATION
        // =================================================

        $routes->post(
            'register',
            'Auth::register'
        );


        // =================================================
        // LOGOUT
        // =================================================

        $routes->get(
            'logout',
            'Auth::logout'
        );


        // =================================================
        // FORGOT PASSWORD
        // =================================================
        /*$routes->get(
            'forgot-password',
            'Auth::forgotPassword'
        );

        $routes->post(
            'forgot-password',
            'Auth::sendResetLink'
        );

        $routes->get(
            'reset-password/(:any)',
            'Auth::resetPassword/$1'
        );

        $routes->post(
            'reset-password',
            'Auth::updatePassword'
        );*/
        // Sam hack
        // Open Forgot Password page
        $routes->get('forgot-password', 'Auth::forgotPassword');
        // Send OTP to registered email
        $routes->post('send-reset-otp', 'Auth::sendResetOtp');
        // Verify OTP
        $routes->post('verify-reset-otp', 'Auth::verifyResetOtp');
        // Reset Password
        $routes->post('reset-password', 'Auth::resetPassword');


        // =================================================
        // REGISTRATION AJAX - PUBLIC
        // =================================================

        $routes->post(
            'check-voter-id',
            'Auth::checkVoterId'
        );

        $routes->get(
            'get-mla/(:num)',
            'Auth::getMla/$1'
        );
    }
);


// =====================================================
// USER - PROTECTED
// USER LOGIN REQUIRED
// =====================================================

$routes->group(
    'user',
    [
        'namespace' => 'App\Controllers\User',
        'filter'    => 'auth'
    ],
    function ($routes) {


        // =================================================
        // USER DASHBOARD
        // =================================================

        $routes->get(
            'dashboard',
            'Dashboard::index'
        );

        $routes->get(
            'assigned-mla',
            'AssignedMLA::index'
        );


        // =================================================
        // COMPLAINT
        // =================================================

        $routes->get(
            'complaint',
            'Complaint::index'
        );

        $routes->post(
            'complaint/save',
            'Complaint::save'
        );

        $routes->get(
            'complaint/getComplaintData/(:num)',
            'Complaint::getComplaintData/$1'
        );

        $routes->post(
            'complaint/update',
            'Complaint::update'
        );

        $routes->post(
            'complaint/delete/(:num)',
            'Complaint::delete/$1'
        );


        // =================================================
        // FEEDBACK
        // =================================================

        $routes->get(
            'feedback',
            'Feedback::index'
        );

        $routes->post(
            'feedback/save',
            'Feedback::save'
        );

        $routes->get(
            'feedback/getFeedbackData/(:num)',
            'Feedback::getFeedbackData/$1'
        );

        $routes->post(
            'feedback/update',
            'Feedback::update'
        );

        $routes->post(
            'feedback/delete/(:num)',
            'Feedback::delete/$1'
        );


        // =================================================
        // MLA RATING
        // =================================================

        $routes->get(
            'mla-rating',
            'MlaRating::index'
        );

        $routes->get(
            'mla-rating/get-questions',
            'MlaRating::getQuestions'
        );

        $routes->post(
            'mla-rating/save',
            'MlaRating::save'
        );

        $routes->get(
            'mla-rating/list',
            'MlaRating::list'
        );

        $routes->get(
            'mla-rating/view/(:num)',
            'MlaRating::view/$1'
        );

        $routes->get(
            'mla-rating/statistics',
            'MlaRating::statistics'
        );


        // =================================================
        // MLA WORKS
        // =================================================

        $routes->get(
            'mla-works',
            'MLAWorks::index'
        );


        // =================================================
        // MY PROFILE
        // =================================================

        $routes->get(
            'my-profile',
            'Profile::index'
        );

        $routes->post(
            'profile/update',
            'Profile::update'
        );


        // =================================================
        // NOTIFICATION
        // =================================================

        $routes->get(
            'notification',
            'Notification::index'
        );


        // =================================================
        // SURVEY
        // =================================================

        $routes->get(
            'survey',
            'Survey::index'
        );

        $routes->post(
            'survey/save',
            'Survey::save'
        );

        $routes->post(
            'survey/view',
            'Survey::view'
        );

        $routes->post(
            'survey/update',
            'Survey::update'
        );

        $routes->post(
            'survey/delete',
            'Survey::delete'
        );

        $routes->get(
            'survey/history',
            'Survey::history'
        );
    }
);

// =====================================================
// MLA API'S
// =====================================================

$routes->get('api/mla/dashboard', 'Api\MLA\Dashboard::index');
$routes->get('api/mla/development-work-list', 'Api\MLA\DevelopmentWorks::developmentWorkList');
$routes->get('api/mla/complaint-list', 'Api\MLA\Complaints::complaintList');


// =====================================================
// VOTER COMPLAINT API'S
// =====================================================

$routes->post('user/complaint/update/(:num)', 'User\Complaint::update/$1');
$routes->post(
    'user/complaint/remove-image/(:num)',
    'User\Complaint::removeImage/$1'
);

$routes->post('api/addComplaints', 'Api\Complaints::addComplaint');
$routes->get('api/voter/complaint-list', 'Api\Complaints::complaintList');
$routes->post(
    'api/complaints/(:segment)/(:segment)/(:segment)/images',
    'Api\Complaints::uploadComplaintImage/$1/$2/$3'
);


$routes->get('api/master/constituencyMLA', 'Api\Master::constituencyMLA');
$routes->get('api/master/departments', 'Api\Master::departments');
$routes->get('api/master/categories', 'Api\Master::categories');
$routes->get('api/master/sub-categories', 'Api\Master::subCategories');
$routes->get('api/master/work-statuses', 'Api\Master::workStatuses');

$routes->post('api/mla/complaints/(:segment)/reply', 'Api\MLA\Complaints::reply/$1');

$routes->post('api/mla/register', 'Api\AuthApi::mlaRegister');

$routes->put(
    'api/mla/complaints/(:segment)/(:segment)/(:segment)/update-status',
    'Api\MLA\Complaints::updateStatus/$1/$2/$3'
);

// =====================================================
// MLA DEVELOPMENT WORK
// =====================================================

$routes->post('api/mla/development-work/add', 'Api\MLA\DevelopmentWorks::addDevelopmentWork');

$routes->post(
    'api/mla/development-work/upload-images',
    'Api\MLA\DevelopmentWorks::uploadImages'
);

$routes->put('api/mla/development-work/(:num)', 'Api\MLA\DevelopmentWorks::updateDevelopmentWork/$1');

$routes->get(
    'api/voter/development-work-list',
    'Api\DevelopmentWorks::developmentWorkList'
);
//update voter profile
$routes->put(
    'api/voter/update_profile',
    'Api\AuthApi::updateProfile',
    ['filter' => 'apiToken']
);

//update mla profile
$routes->put(
    'api/mla/update_profile',
    'Api\AuthApi::updateMlaProfile',
    ['filter' => 'mlaToken']
);

//MLA Profile Photo Upload API
$routes->post(
    'api/mla/profile-photo',
    'Api\AuthApi::mlaProfilePhoto',
    ['filter' => 'mlaToken']
);


//survey list api
$routes->get('api/survey-list','Api\Survey::surveyList',['filter' => 'apiToken']);

//survey wise question and option api
$routes->get('api/survey-questions','Api\Survey::surveyQuestions',['filter' => 'apiToken']);

$routes->post('api/voter/submit-survey','Api\Survey::submitSurvey',['filter' =>'apiToken']);

// =====================================================
// VOTER FEEDBACK API
// =====================================================

// $routes->group(
//     'api',
//     ['namespace' => 'App\Controllers\Api'],
//     function ($routes) {

//         $routes->post('feedback/add', 'FeedbackApi::add');

//         $routes->get('feedback/list', 'FeedbackApi::listing');

//         $routes->put('feedback/update/(:num)', 'FeedbackApi::update/$1');

//         $routes->delete('feedback/delete/(:num)', 'FeedbackApi::delete/$1');

//         $routes->get('feedback/categories', 'FeedbackApi::categories');

//            $routes->get('voter/feedback/list', 'FeedbackApi::listing');
// // MLA Feedback List
// $routes->get('mla/feedback/list','FeedbackApi::mlaListing',['filter' => 'mlaToken']);
//     }
// );   

$routes->group('api', ['namespace' => 'App\Controllers\Api'], function ($routes) {

    
   // Voter Feedback APIs
$routes->post('feedback/add', 'FeedbackApi::add');

// Existing route
$routes->get('feedback/list', 'FeedbackApi::listing');

// New route - Voter Feedback Listing
$routes->get(
    'voter/feedback/listing',
    'FeedbackApi::listing'
);

$routes->put('feedback/update/(:num)', 'FeedbackApi::update/$1');
$routes->delete('feedback/delete/(:num)', 'FeedbackApi::delete/$1');
$routes->get('feedback/categories', 'FeedbackApi::categories');

    // MLA Feedback API
    $routes->get(
        'mla/feedback/list',
        'FeedbackApi::mlaListing',
        ['filter' => 'mlaToken']
    );
    // MLA Update Feedback Status
$routes->put(
    'mla/feedback/status/(:num)',
    'FeedbackApi::mlaUpdateStatus/$1',
    ['filter' => 'mlaToken']
);

});

$routes->get(
    'api/rating-questions',
    'Api\RatingQuestionApi::index'
);

$routes->post(
    'api/mla-rating',
    'Api\MlaRatingApi::store',
    ['filter' => 'apiToken']
);

$routes->put(
    'api/mla-rating/(:num)',
    'Api\MlaRatingApi::update/$1',
    ['filter' => 'apiToken']
);


//notification mla api 
$routes->get('api/mla/notifications', 'Api\MLA\Notification::index');
$routes->get('api/mla/notifications/unread-count', 'Api\MLA\Notification::unreadCount');
$routes->put('api/mla/notifications/(:num)/read', 'Api\MLA\Notification::markAsRead/$1');
$routes->put('api/mla/notifications/read-all', 'Api\MLA\Notification::markAllAsRead');

//notification voter api
$routes->get('api/voter/notifications', 'Api\Notification::index');
$routes->get('api/voter/notifications/unread-count', 'Api\Notification::unreadCount');
$routes->put('api/voter/notifications/(:num)/read', 'Api\Notification::markAsRead/$1');
$routes->put('api/voter/notifications/read-all', 'Api\Notification::markAllAsRead');

//firebase integration
$routes->get('firebase-test', 'TestController::firebaseTest');
$routes->get('firebase-send-test', 'TestController::sendTestNotification');

//firebase integration fcm token
$routes->post('api/voter/update-fcm-token', 'Api\Voter::updateFcmToken');
$routes->post('api/mla/update-fcm-token', 'Api\AuthApi::updateFcmToken');

//mla rating submission api
$routes->get(
    'api/mla-rating-submission/(:num)',
    'Api\MlaRatingSubmissionApi::getRatingSubmission/$1'
);

$routes->post(
    'api/mla-rating-submission',
    'Api\MlaRatingSubmissionApi::saveRatingSubmission'
);

//=====================================================
// oppoation leaders api
// =====================================================
$routes->post(
    'api/opposition-leader/register',
    'Api\OppositionLeader\Auth::oppositionLeaderRegister'
);

$routes->post(
    'api/opposition-leader/login',
    'Api\OppositionLeader\Auth::login'
);

$routes->group('api/opposition-leader', ['filter' => 'oppToken'], function ($routes) {

    $routes->put('update_profile', 'Api\OppositionLeader\Auth::updateProfile');
    
    $routes->post('profile-photo', 'Api\OppositionLeader\Auth::leaderProfilePhoto');

    $routes->post('change-password','Api\OppositionLeader\Auth::changePassword');

    $routes->post('update-fcm-token','Api\OppositionLeader\Auth::updateFcmToken');

    $routes->post('development-work/add', 'Api\OppositionLeader\DevelopmentWorks::addDevelopmentWork');

    $routes->get('development-work-list', 'Api\OppositionLeader\DevelopmentWorks::developmentWorkList');

    $routes->put(
    'development-work/update/(:num)',
    'Api\OppositionLeader\DevelopmentWorks::updateDevelopmentWork/$1');

    $routes->post(
    'development-work/upload-images',
    'Api\OppositionLeader\DevelopmentWorks::uploadImages');

    $routes->post(
    'complaints/add',
    'Api\OppositionLeader\Complaints::addComplaint');

    $routes->get(
    'complaints/list',
    'Api\OppositionLeader\Complaints::complaintList');

    $routes->post(
    'complaints/upload-image/(:segment)/(:segment)/(:segment)',
    'Api\OppositionLeader\Complaints::uploadComplaintImage/$1/$2/$3');

});

// =====================================================
// 404 OVERRIDE
// =====================================================
$routes->post(
    'mla-rating-submit',
    'MlaRatingSubmission::store'
);
// Shared Rating Form - Unique Database ID
$routes->get(
    'app/form/(:num)',
    'MlaRatingSubmission::show/$1'
);
// =====================================================
// PUBLIC SHARED COMPLAINT REPORT
// =====================================================

$routes->get(
    'complaint/share/(:num)',
    '\App\Controllers\User\Complaint::share/$1'
);
$routes->set404Override(function () {
    return view('errors/html/error_404');
});