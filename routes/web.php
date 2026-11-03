<?php

use App\Http\Controllers\Admin\GuardianController;
use App\Http\Controllers\Auth\AuthController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\EventAttendanceExportController;
use App\Http\Controllers\Admin\QRBulkController;
use App\Http\Controllers\Admin\ChildImportController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ChildController;
use App\Http\Controllers\QRCodeController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\EventAttendanceController;
use App\Http\Controllers\Admin\FollowUpController;
use App\Http\Controllers\QuestionnaireResponseController;

use App\Http\Controllers\ChildOfficer\DashboardController;
use App\Http\Controllers\ChildOfficer\ChildController as ChildOfficerChildController;
use App\Http\Controllers\ChildOfficer\GuardianController as ChildOfficerGuardianController;

use App\Http\Controllers\ChildOfficer\QRCodeController as ChildOfficerQRCodeController;
use App\Http\Controllers\ChildOfficer\ChildInformationController as ChildOfficerChildInformationController;
use App\Http\Controllers\ChildOfficer\FollowUpController as ChildOfficerFollowUpController;
use App\Http\Controllers\ChildOfficer\ReportController as ChildOfficerReportController;
use App\Http\Controllers\FieldOfficer\DashboardController as FieldOfficerDashboardController;
use App\Http\Controllers\Admin\EnumeratorInviteController;
use App\Http\Controllers\Enumerator\DashboardController as EnumeratorDashboardController;
use App\Http\Controllers\Enumerator\InviteController;
use App\Http\Controllers\Enumerator\EventController as EnumeratorEventController;
use App\Http\Controllers\Admin\SubmissionController;
use App\Http\Controllers\Admin\QuestionnaireTemplateController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

// Home page
Route::get('/', function () {
    return view('home.index');
})->name('home');


// Login page
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');


// Process login
Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');


// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

Route::get('/enumerator/invite/{token}', [InviteController::class, 'show'])->name('enumerator.invite.show');
Route::post('/enumerator/invite/{token}', [InviteController::class, 'submit'])
    ->middleware('throttle:20,1')->name('enumerator.invite.submit');
Route::get('/enumerator/invite/{token}/thanks', [InviteController::class, 'thanks'])->name('enumerator.invite.thanks');

/*
|--------------------------------------------------------------------------
| Protected Admin Area
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/enumerator/dashboard', [EnumeratorDashboardController::class, 'index'])->name('enumerator.dashboard');
    Route::get('/enumerator/submissions', [EnumeratorDashboardController::class, 'submissions'])->name('enumerator.submissions');
    Route::get('/enumerator/events/{event}/attendance', [EnumeratorEventController::class, 'attendance'])->name('enumerator.events.attendance');
    Route::post('/enumerator/events/{event}/attendance/scan', [EnumeratorEventController::class, 'scan'])->name('enumerator.events.attendance.scan');
    Route::post('/enumerator/events/{event}/attendance/manual', [EnumeratorEventController::class, 'manualAttendance'])->name('enumerator.events.attendance.manual');
Route::post('/admin/events/{event}/questionnaires/with-template', [QuestionnaireTemplateController::class, 'store'])
    ->name('events.questionnaires.with-template');
    Route::get('/field-officer/dashboard', [FieldOfficerDashboardController::class, 'index'])
        ->name('field_officer.dashboard');
    Route::patch('/field-officer/follow-ups/{followUp}', [FieldOfficerDashboardController::class, 'updateFollowUp'])
        ->name('field_officer.follow-ups.update');

Route::get('/admin/submissions/export', [SubmissionController::class, 'export'])->name('admin.submissions.export');
    Route::get('/admin/submissions', [SubmissionController::class, 'index'])->name('admin.submissions.index');
Route::get('/admin/submissions/{submission}', [SubmissionController::class, 'show'])->name('admin.submissions.show');
Route::delete('/admin/submissions/{submission}', [SubmissionController::class, 'destroy'])->name('admin.submissions.destroy');
Route::get('/admin/submissions/{submission}/export', [SubmissionController::class, 'exportOne'])->name('admin.submissions.export-one');

Route::get('/admin/qr-codes/bulk', [QRBulkController::class, 'index'])->name('qr.bulk');
Route::post('/admin/qr-codes/bulk/run', [QRBulkController::class, 'run'])->name('qr.bulk.run');
Route::get('/admin/qr-codes/cards', [QRBulkController::class, 'cards'])->name('qr.cards');


    /*
    |--------------------------------------------------------------------------
    | Admin Dashboard
    |--------------------------------------------------------------------------
    */

    Route::get('/admin/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])
        ->name('admin.dashboard');

    /*
    |--------------------------------------------------------------------------
    | Admin Reports & Analytics
    |--------------------------------------------------------------------------
    */

    Route::get('/admin/reports', [\App\Http\Controllers\Admin\ReportController::class, 'index'])
        ->name('admin.reports.index');

    Route::get('/admin/reports/export/children', [\App\Http\Controllers\Admin\ReportController::class, 'exportChildrenCsv'])
        ->name('admin.reports.export.children');

    Route::get('/admin/reports/export/attendance', [\App\Http\Controllers\Admin\ReportController::class, 'exportAttendanceCsv'])
        ->name('admin.reports.export.attendance');

    Route::get('/admin/reports/export/follow-ups', [\App\Http\Controllers\Admin\ReportController::class, 'exportFollowUpsCsv'])
        ->name('admin.reports.export.followups');


    /*
    |--------------------------------------------------------------------------
    | Admin User Management
    |--------------------------------------------------------------------------
    */

    Route::resource('/admin/users', UserController::class);
    Route::get('/admin/enumerator-invites', [EnumeratorInviteController::class, 'index'])->name('admin.enumerator-invites.index');
    Route::post('/admin/enumerator-invites', [EnumeratorInviteController::class, 'store'])->name('admin.enumerator-invites.store');
    Route::delete('/admin/enumerator-invites/{invite}', [EnumeratorInviteController::class, 'destroy'])->name('admin.enumerator-invites.destroy');



    Route::get('/admin/children/import', [ChildImportController::class, 'create'])->name('children.import');
Route::get('/admin/children/import/template', [ChildImportController::class, 'template'])->name('children.import.template');
Route::post('/admin/children/import', [ChildImportController::class, 'upload'])->name('children.import.upload');
Route::get('/admin/children/import/{token}', [ChildImportController::class, 'preview'])->name('children.import.preview');
Route::get('/admin/children/import/{token}/errors', [ChildImportController::class, 'errors'])->name('children.import.errors');
Route::post('/admin/children/import/{token}', [ChildImportController::class, 'confirm'])->name('children.import.confirm');
    /*
    |--------------------------------------------------------------------------
    | Admin Child Management
    |--------------------------------------------------------------------------
    */
Route::get('/admin/children/export', [ChildController::class, 'export'])->name('children.export');
    Route::resource('/admin/children', ChildController::class);


    /*
    |--------------------------------------------------------------------------
    | Admin Guardian Management
    |--------------------------------------------------------------------------
    */

    Route::resource('/admin/guardians', GuardianController::class);


    /*
    |--------------------------------------------------------------------------
    | Admin Event Management
    |--------------------------------------------------------------------------
    */

    Route::resource('/admin/events', EventController::class);

    Route::get('/admin/follow-ups', [FollowUpController::class, 'index'])
        ->name('admin.follow-ups.index');

    Route::get('/admin/follow-ups/targets', [FollowUpController::class, 'targets'])
        ->name('admin.follow-ups.targets');

    Route::post('/admin/follow-ups', [FollowUpController::class, 'store'])
        ->name('admin.follow-ups.store');

    Route::patch('/admin/follow-ups/{followUp}', [FollowUpController::class, 'update'])
        ->name('admin.follow-ups.update');


    /*
    |--------------------------------------------------------------------------
    | Admin QR Code
    |--------------------------------------------------------------------------
    */

    Route::post(
        '/admin/children/{child}/qr/generate',
        [QRCodeController::class, 'generate']
    )->name('children.qr.generate');

    Route::get(
        '/admin/children/{child}/qr',
        [QRCodeController::class, 'show']
    )->name('children.qr.show');


    /*
    |--------------------------------------------------------------------------
    | Admin Event Attendance
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/admin/events/{event}/attendance',
        [EventAttendanceController::class, 'index']
    )->name('events.attendance.index');

    Route::post(
        '/admin/events/{event}/attendance/scan',
        [EventAttendanceController::class, 'scan']
    )->name('events.attendance.scan');

Route::get(
    '/admin/events/{event}/attendance/export',
    EventAttendanceExportController::class
)->name('events.attendance.export');
    /*
    |--------------------------------------------------------------------------
    | Admin Questionnaires
    |--------------------------------------------------------------------------
    */

    Route::resource(
        '/admin/events/{event}/questionnaires',
        \App\Http\Controllers\Admin\QuestionnaireController::class
    )->names('events.questionnaires');


    /*
    |--------------------------------------------------------------------------
    | Admin Questionnaire Questions
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/admin/events/{event}/questionnaires/{questionnaire}/questions/create',
        [\App\Http\Controllers\Admin\QuestionController::class, 'create']
    )->name('events.questionnaires.questions.create');

    Route::post(
        '/admin/events/{event}/questionnaires/{questionnaire}/questions',
        [\App\Http\Controllers\Admin\QuestionController::class, 'store']
    )->name('events.questionnaires.questions.store');

    Route::get(
        '/admin/events/{event}/questionnaires/{questionnaire}/questions/{question}/edit',
        [\App\Http\Controllers\Admin\QuestionController::class, 'edit']
    )->name('events.questionnaires.questions.edit');

    Route::put(
        '/admin/events/{event}/questionnaires/{questionnaire}/questions/{question}',
        [\App\Http\Controllers\Admin\QuestionController::class, 'update']
    )->name('events.questionnaires.questions.update');

    Route::delete(
        '/admin/events/{event}/questionnaires/{questionnaire}/questions/{question}',
        [\App\Http\Controllers\Admin\QuestionController::class, 'destroy']
    )->name('events.questionnaires.questions.destroy');
});


/*
|--------------------------------------------------------------------------
| Public QR Scan
|--------------------------------------------------------------------------
*/

Route::get(
    '/qr/scan/{token}',
    [QRCodeController::class, 'scan']
)->name('qr.scan');


/*
|--------------------------------------------------------------------------
| Questionnaire Response
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/questionnaires/{questionnaire}/children/{child}/respond', [QuestionnaireResponseController::class, 'create'])
        ->name('questionnaires.responses.create');
    Route::post('/questionnaires/{questionnaire}/children/{child}/respond', [QuestionnaireResponseController::class, 'store'])
        ->name('questionnaires.responses.store');
    Route::get('/questionnaires/{questionnaire}/children/{child}/success', [QuestionnaireResponseController::class, 'success'])
        ->name('questionnaires.responses.success');
});


/*
|--------------------------------------------------------------------------
| Child Officer Area
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Child Officer Dashboard
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/child-officer/dashboard',
        [DashboardController::class, 'index']
    )->name('child_officer.dashboard');

    Route::get('/child-officer/follow-ups', [ChildOfficerFollowUpController::class, 'index'])
        ->name('child_officer.follow-ups.index');
    Route::post('/child-officer/follow-ups', [ChildOfficerFollowUpController::class, 'store'])
        ->name('child_officer.follow-ups.store');
    Route::patch('/child-officer/follow-ups/{followUp}', [ChildOfficerFollowUpController::class, 'update'])
        ->name('child_officer.follow-ups.update');

    Route::get('/child-officer/reports/children/export', [ChildOfficerReportController::class, 'export'])
        ->name('child_officer.reports.export');
    Route::get('/child-officer/reports/children', [ChildOfficerReportController::class, 'index'])
        ->name('child_officer.reports.index');


    /*
    |--------------------------------------------------------------------------
    | Child Officer Children
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/child-officer/children',
        [ChildOfficerChildController::class, 'index']
    )->name('child_officer.children.index');

    Route::get(
        '/child-officer/children/create',
        [ChildOfficerChildController::class, 'create']
    )->name('child_officer.children.create');

    Route::post(
        '/child-officer/children',
        [ChildOfficerChildController::class, 'store']
    )->name('child_officer.children.store');

    Route::get(
        '/child-officer/children/{child}/edit',
        [ChildOfficerChildController::class, 'edit']
    )->name('child_officer.children.edit');

    Route::put(
        '/child-officer/children/{child}',
        [ChildOfficerChildController::class, 'update']
    )->name('child_officer.children.update');

    Route::get(
        '/child-officer/children/{child}',
        [ChildOfficerChildController::class, 'show']
    )->name('child_officer.children.show');


    /*
    |--------------------------------------------------------------------------
    | Child Officer Guardians
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/child-officer/guardians/create',
        [ChildOfficerGuardianController::class, 'create']
    )->name('child_officer.guardians.create');
    
    Route::get(
        '/child-officer/guardians/search-children',
        [ChildOfficerGuardianController::class, 'searchChildren']
    )->name('child_officer.guardians.search_children');
    
    Route::post(
        '/child-officer/guardians',
        [ChildOfficerGuardianController::class, 'store']
    )->name('child_officer.guardians.store');

    Route::get(
        '/child-officer/qr/scan',
        [ChildOfficerQRCodeController::class, 'scan']
    )->name('child_officer.qr.scan');

    Route::post(
        '/child-officer/qr/lookup',
        [ChildOfficerQRCodeController::class, 'lookup']
    )->name('child_officer.qr.lookup');

    Route::post('/child-officer/children/{child}/qr/generate', [ChildOfficerQRCodeController::class, 'generate'])
        ->name('child_officer.children.qr.generate');

    Route::get('/child-officer/children/{child}/qr', [ChildOfficerQRCodeController::class, 'show'])
        ->name('child_officer.children.qr.show');

    Route::delete(
        '/child-officer/children/{child}',
        [ChildOfficerChildController::class, 'destroy']
    )->name('child_officer.children.destroy');

    Route::get(
        '/child-officer/guardians/{guardian}/edit',
        [ChildOfficerGuardianController::class, 'edit']
    )->name('child_officer.guardians.edit');
    
    Route::put(
        '/child-officer/guardians/{guardian}',
        [ChildOfficerGuardianController::class, 'update']
    )->name('child_officer.guardians.update');
    
    Route::delete(
        '/child-officer/guardians/{guardian}',
        [ChildOfficerGuardianController::class, 'destroy']
    )->name('child_officer.guardians.destroy');

    Route::get(
        '/child-officer/children/{child}/information/create',
        [ChildOfficerChildInformationController::class, 'create']
    )->name('child_officer.child_information.create');
    
    Route::post(
        '/child-officer/children/{child}/information',
        [ChildOfficerChildInformationController::class, 'store']
    )->name('child_officer.child_information.store');




});
