<?php

use App\Http\Controllers\AccreditationStatusController;
use App\Http\Controllers\AccreditedSchoolController;
use App\Http\Controllers\AffiliatedBodyController;
use App\Http\Controllers\AgentController;
use App\Http\Controllers\AgentsGalleryController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\ArenaController;
use App\Http\Controllers\AuditController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\BachelorsDegreeResultsController;
use App\Http\Controllers\BillingPackageController;
use App\Http\Controllers\CampusController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EducationLevelController;
use App\Http\Controllers\FacultyController;
use App\Http\Controllers\FacultyDepartmentController;
use App\Http\Controllers\FinanceSettingController;
use App\Http\Controllers\HighSchoolBioController;
use App\Http\Controllers\HighSchoolController;
use App\Http\Controllers\InviteController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\UniversityController;
use App\Http\Controllers\LogController;
use App\Http\Controllers\MastersDegreeResultsController;
use App\Http\Controllers\ModeOfStudyController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\PhdResultsController;
use App\Http\Controllers\PolicyController;
use App\Http\Controllers\PostGraduateResultsController;
use App\Http\Controllers\PrimarySevenResultsController;
use App\Http\Controllers\ReligiousAffiliationController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\ScholarshipApplicationController;
use App\Http\Controllers\ScholarshipController;
use App\Http\Controllers\ScholarshipEligibilityCreteriaController;
use App\Http\Controllers\ScholarshipOrganizationController;
use App\Http\Controllers\ScholarshipTypeController;
use App\Http\Controllers\SchoolGenderController;
use App\Http\Controllers\SchoolLevelController;
use App\Http\Controllers\SchoolRankController;
use App\Http\Controllers\SchoolsGalleryController;
use App\Http\Controllers\SchoolSpecialityController;
use App\Http\Controllers\SchoolTypeController;
use App\Http\Controllers\SeniorFourResultsController;
use App\Http\Controllers\SeniorSixResultsController;
use App\Http\Controllers\StudentBioController;
use App\Http\Controllers\StudentCareerChoiceController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\SystemSettingController;
use App\Http\Controllers\UniversitiesGalleryController;
use App\Http\Controllers\UniversityBioController;
use App\Http\Controllers\UniversityCodeController;
use App\Http\Controllers\UniversityRankController;
use App\Http\Controllers\UniversityApplicationController;
use App\Http\Controllers\UniversityApplicationRequirementController;
use App\Http\Controllers\UserController;
use App\Http\Resources\BillingPackageResource;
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

// passport is used login route - /oauth/token
Route::prefix('auth')->group(function () {
    Route::post('login', [AuthController::class, 'login'])->name('auth.login');
    Route::post('register', [UserController::class, 'register'])->name('auth.register');

    Route::prefix('forgot-password')->group(function () {
        Route::post('send-code', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('forgot.password.send.code');
        Route::post('reset', [ResetPasswordController::class, 'reset'])->name('forgot.password.reset');
    });
});

// public routes
Route::prefix('universities')->group(function () {
    Route::get('', [UniversityController::class, 'index'])->name('university.index');
    Route::get('/{university}', [UniversityController::class, 'show'])->name('university.show');
});

Route::prefix('high-schools')->group(function () {
    Route::get('', [HighSchoolController::class, 'index'])->name('high.school.index');
    Route::get('/{highSchool}', [HighSchoolController::class, 'show'])->name('high.school.show');
});

Route::prefix('agents')->group(function () {
    Route::get('', [AgentController::class, 'index'])->name('agents.index');
    Route::get('/{agent}', [AgentController::class, 'show'])->name('agents.show');
});

Route::prefix('scholarships')->group(function () {
    Route::get('', [ScholarshipController::class, 'index'])->name('scholarships.index');
    Route::get('/{scholarship}', [ScholarshipController::class, 'show'])->name('scholarships.show');
});

Route::prefix('addresses')->group(function () {
    Route::get('', [LocationController::class, 'addresses'])->name('location.index');
    Route::get('/{id}', [LocationController::class, 'showAddress'])->name('address.show');
});

Route::prefix('policies')->group(function () {
    Route::get('', [PolicyController::class, 'index'])->name('policy.index');
    Route::get('/{policy}', [PolicyController::class, 'show'])->name('policy.show');
});

Route::group(
    ['middleware' =>  ['auth:api', 'two_factor']],
    function () {
        Route::post('/notifications/{id}/mark-as-read', [NotificationController::class, 'markAsRead']);

        // authentication routes
        Route::get('auth/me', [AuthController::class, 'profile'])->name('user.profile')->withoutMiddleware('two_factor');
        Route::post('refresh/token', [AuthController::class, 'refreshToken'])->name('token.refresh');
        Route::post('get-two-factor', [AuthController::class, 'getTwoFactor'])->name('get.two.factor')->withoutMiddleware('two_factor');
        Route::post('verify-two-factor', [AuthController::class, 'verifyTwoFactor'])->name('verify.two.factor')->withoutMiddleware('two_factor');
        // Route::post('logout', [AuthController::class, 'logout'])->name('logout');
        Route::patch('/change-password', [AuthController::class, 'changePassword'])->name('user.change.password');

        // audit and logs
        Route::prefix('audits')->group(function () {
            Route::get('', [AuditController::class, 'index'])->name('audits.index');
            Route::get('/{id}', [AuditController::class, 'show'])->name('audits.show');
        });

        Route::prefix('logs')->group(function () {
            Route::get('', [LogController::class, 'index'])->name('logs.index');
            Route::get('/{id}', [LogController::class, 'show'])->name('logs.show');
        });

        // roles
        Route::prefix('roles')->group(function () {
            Route::get('', [RoleController::class, 'index'])->name('roles.index');
            Route::get('/{id}', [RoleController::class, 'show'])->name('roles.show');
            Route::post('/create', [RoleController::class, 'store'])->name('roles.create')->middleware('permission:create role');
            Route::patch('/{id}/update', [RoleController::class, 'update'])->name('roles.update')->middleware('permission:update role');
            Route::delete('/{id}/delete', [RoleController::class, 'delete'])->name('roles.delete')->middleware('permission:delete role');
            Route::patch('/{id}/assign-permission', [RoleController::class, 'assignPermission'])->name('roles.permission.assign');
            Route::patch('/{id}/detach-permission', [RoleController::class, 'detachPermission'])->name('roles.permission.detach');
        });

        // permissions
        Route::prefix('permissions')->group(function () {
            Route::get('', [PermissionController::class, 'index'])->name('permissions.index');
            Route::get('/{id}', [PermissionController::class, 'show'])->name('permissions.show');
        });

        // users
        Route::prefix('users')->group(function () {
            Route::get('', [UserController::class, 'index'])->name('user.index');
            Route::get('/{id}', [UserController::class, 'show'])->name('user.show');
            Route::patch('/{id}/update', [UserController::class, 'update'])->name('user.update')->middleware(['permission:update user']);
            Route::patch('/{id}/deactivate', [UserController::class, 'deactivate'])->name('user.deactivate')->middleware(['permission:deactivate user']);
            Route::patch('/{id}/activate', [UserController::class, 'activate'])->name('user.activate')->middleware(['permission:activate user']);
            Route::post('/{id}/photo', [UserController::class, 'changeProfilePicture'])->name('user.update.photo')->middleware(['permission:update user']);
            Route::patch('/{id}/suspend', [UserController::class, 'suspend'])->name('user.suspend');
            Route::patch('/{id}/approve', [UserController::class, 'approve'])->name('user.approve');
            Route::patch('/{id}/assign-role', [UserController::class, 'assignRole'])->name('user.role.assign');
            Route::patch('/{id}/detach-role', [UserController::class, 'detachRole'])->name('user.role.detach');
            Route::patch('/{id}/assign-permission', [UserController::class, 'assignPermission'])->name('user.permission.assign');
            Route::patch('/{id}/detach-permission', [UserController::class, 'detachPermission'])->name('user.permission.detach');
            Route::post('/{id}/change-wallpaper', [UserController::class, 'changeWallpaper'])->name('user.change.wallpaper')->middleware('permission:update user');
            Route::get('/{user}/application-summary', [UserController::class, 'applicationSummary'])->name('user.application.summary');
        });

        // universities
        Route::prefix('universities')->group(function () {
            // Route::post('/create', [UniversityController::class, 'store'])->name('university.store')->middleware('permission:create university');
            Route::patch('/{university}/update', [UniversityController::class, 'update'])->name('university.update')->middleware('permission:update university');
            Route::delete('/{university}/delete', [UniversityController::class, 'destroy'])->name('university.destroy')->middleware('permission:delete university');
            Route::post('/{university}/change-wallpaper', [UniversityController::class, 'changeWallpaper'])->name('university.change.wallpaper')->middleware('permission:update university');

            Route::prefix('applications')->group(function () {
                Route::get('all', [UniversityApplicationController::class, 'index'])->name('universities.applications.index');
                Route::get('/{application}', [UniversityApplicationController::class, 'show'])->name('universities.applications.show');
                Route::post('/create', [UniversityApplicationController::class, 'store'])->name('universities.applications.store');
                Route::patch('/{application}/update', [UniversityApplicationController::class, 'update'])->name('universities.applications.update');
                Route::delete('/{application}/delete', [UniversityApplicationController::class, 'destroy'])->name('universities.applications.destroy');

                Route::patch('/{application}/approve', [UniversityApplicationController::class, 'approve'])->name('universities.applications.approve')->middleware('permission:approve university application');
                Route::patch('/{application}/reject', [UniversityApplicationController::class, 'reject'])->name('universities.applications.reject')->middleware('permission:reject university application');
                Route::patch('/{application}/admit', [UniversityApplicationController::class, 'admit'])->name('universities.applications.admit')->middleware('permission:admit university application');
            });
        });

        // university bio
        Route::prefix('university-bio')->group(function () {
            Route::post('/{university}/create', [UniversityBioController::class, 'store'])->name('university.bio.store')->middleware('permission:create university');
            Route::patch('/{bio}/update', [UniversityBioController::class, 'update'])->name('university.bio.update')->middleware('permission:update university');
            Route::get('/{university}', [UniversityBioController::class, 'show'])->name('university.bio.show');
        });

        // communication messaging,chats
        Route::prefix('message')->group(function () {
            Route::post('/create', [MessageController::class, 'store'])->name('message.store');
            Route::patch('/reply', [MessageController::class, 'reply'])->name('message.reply');
            Route::patch('/{message}', [MessageController::class, 'update'])->name('message.update');
            Route::patch('/{message}/mark-as-read', [MessageController::class, 'markAsRead'])->name('message.mark.as.read');
            Route::get('', [MessageController::class, 'index'])->name('message.index');
            Route::get('/{message}', [MessageController::class, 'show'])->name('message.show');
            Route::delete('/{message}', [MessageController::class, 'destroy'])->name('message.destroy');
        });

        Route::prefix('chats')->group(function () {
            Route::get('', [ChatController::class, 'index'])->name('chats.index');
            Route::get('/{chat}', [ChatController::class, 'show'])->name('chats.show');
        });

        // Others
        Route::get('/countries', [LocationController::class, 'countries'])->name('countries.index');

        //campuses
        Route::prefix('campuses')->group(function () {
            Route::post('/create', [CampusController::class, 'store'])->name('campus.store')->middleware('permission:create campus');
            Route::get('', [CampusController::class, 'index'])->name('campus.index');
            Route::get('/{campus}', [CampusController::class, 'show'])->name('campus.show');
            Route::patch('/{campus}/update', [CampusController::class, 'update'])->name('campus.update')->middleware('permission:update campus');
            Route::delete('/{campus}/delete', [CampusController::class, 'destroy'])->name('campus.destroy')->middleware('permission:delete campus');
        });

        // notifications
        Route::prefix('notifications')->group(function () {
            Route::get('', [NotificationController::class, 'index'])->name('notifications.index');
        });

        // faculties
        Route::prefix('faculties')->group(function () {
            Route::get('', [FacultyController::class, 'index'])->name('faculty.index');
            Route::get('/{faculty}', [FacultyController::class, 'show'])->name('faculty.show');
            Route::post('/create', [FacultyController::class, 'store'])->name('faculty.store')->middleware('permission:create faculty');
            Route::patch('/{faculty}/update', [FacultyController::class, 'update'])->name('faculty.update')->middleware('permission:update faculty');
            Route::delete('/{faculty}/delete', [FacultyController::class, 'destroy'])->name('faculty.destroy')->middleware('permission:delete faculty');
        });

        // faculty departments
        Route::prefix('faculty-departments')->group(function () {
            Route::get('', [FacultyDepartmentController::class, 'index'])->name('department.index');
            Route::get('/{department}', [FacultyDepartmentController::class, 'show'])->name('department.show');
            Route::post('/create', [FacultyDepartmentController::class, 'store'])->name('department.store')->middleware('permission:create department');
            Route::patch('/{department}/update', [FacultyDepartmentController::class, 'update'])->name('department.update')->middleware('permission:update department');
        });

        // courses
        Route::prefix('courses')->group(function () {
            Route::get('', [CourseController::class, 'index'])->name('course.index');
            Route::get('/{course}', [CourseController::class, 'show'])->name('course.show');
            Route::post('/create', [CourseController::class, 'store'])->name('course.store')->middleware('permission:create course');
            Route::patch('/{course}/update', [CourseController::class, 'update'])->name('course.update')->middleware('permission:update course');
            Route::delete('/{course}/delete', [CourseController::class, 'destroy'])->name('course.destroy')->middleware('permission:delete course');
        });

        // others
        Route::get('accreditation-statuses', [AccreditationStatusController::class, 'index'])->name('accreditation.statuses');
        Route::get('accredited-schools', [AccreditedSchoolController::class, 'index'])->name('accredited.schools');
        Route::get('affiliated-bodies', [AffiliatedBodyController::class, 'index'])->name('affiliated.bodies');
        Route::get('mode-of-study', [ModeOfStudyController::class, 'index'])->name('mode.of.study');
        Route::get('school-specialities', [SchoolSpecialityController::class, 'index'])->name('school.specialities');
        Route::get('school-types', [SchoolTypeController::class, 'index'])->name('school.types');
        Route::get('school-ranks', [SchoolRankController::class, 'index'])->name('school.ranks');
        Route::get('religious-affiliations', [ReligiousAffiliationController::class, 'index'])->name('religious.affiliations');
        Route::get('school-genders', [SchoolGenderController::class, 'index'])->name('school.genders');
        Route::get('school-levels', [SchoolLevelController::class, 'index'])->name('school.levels');
        Route::get('scholarship-types', [ScholarshipTypeController::class, 'index'])->name('scholarship.types');

        // university galleries
        Route::prefix('university-galleries')->group(function () {
            Route::get('', [UniversitiesGalleryController::class, 'index'])->name('universities.galleries.index');
            Route::get('/{gallery}', [UniversitiesGalleryController::class, 'show'])->name('universities.galleries.show');
            Route::post('/create', [UniversitiesGalleryController::class, 'store'])->name('universities.galleries.store')->middleware('permission:create university gallery');
            Route::patch('/{gallery}/update', [UniversitiesGalleryController::class, 'update'])->name('universities.galleries.update')->middleware('permission:update university gallery');
            Route::delete('/{gallery}/delete', [UniversitiesGalleryController::class, 'destroy'])->name('universities.galleries.destroy')->middleware('permission:delete university gallery');
        });

        // high schools
        Route::prefix('high-schools')->group(function () {
            // Route::post('/create', [HighSchoolController::class, 'store'])->name('high.school.store')->middleware('permission:create high school');
            Route::patch('/{highSchool}/update', [HighSchoolController::class, 'update'])->name('high.school.update')->middleware('permission:update high school');
            Route::delete('/{highSchool}/delete', [HighSchoolController::class, 'destroy'])->name('high.school.destroy')->middleware('permission:delete high school');
            Route::post('/{highSchool}/change-wallpaper', [HighSchoolController::class, 'changeWallpaper'])->name('high.school.change.wallpaper')->middleware('permission:update high school');
        });

        // high school bio
        Route::prefix('high-school-bio')->group(function () {
            Route::post('{school}/create', [HighSchoolBioController::class, 'store'])->name('high.school.bio.store')->middleware('permission:create high school');
            Route::patch('/{bio}/update', [HighSchoolBioController::class, 'update'])->name('high.school.bio.update')->middleware('permission:update high school');
            Route::get('/{school}', [HighSchoolBioController::class, 'show'])->name('high.school.bio.show');
        });

        // high school galleries
        Route::prefix('school-galleries')->group(function () {
            Route::get('', [SchoolsGalleryController::class, 'index'])->name('school.galleries.index');
            Route::get('/{gallery}', [SchoolsGalleryController::class, 'show'])->name('school.galleries.show');
            Route::post('/create', [SchoolsGalleryController::class, 'store'])->name('school.galleries.store')->middleware('permission:create school gallery');
            Route::patch('/{gallery}/update', [SchoolsGalleryController::class, 'update'])->name('school.galleries.update')->middleware('permission:update school gallery');
            Route::delete('/{gallery}/delete', [SchoolsGalleryController::class, 'destroy'])->name('school.galleries.destroy')->middleware('permission:delete school gallery');
        });

        // agents
        Route::prefix('agents')->group(function () {
            Route::patch('/{agent}/update', [AgentController::class, 'update'])->name('agents.update')->middleware('permission:update agent');
            Route::delete('/{agent}/delete', [AgentController::class, 'destroy'])->name('agents.destroy')->middleware('permission:delete agent');
            Route::post('/{agent}/change-wallpaper', [AgentController::class, 'changeWallpaper'])->name('agent.change.wallpaper')->middleware('permission:update agent');
        });

        // students
        Route::prefix('students')->group(function () {
            Route::get('', [StudentController::class, 'index'])->name('student.index');
            Route::get('/{student}', [StudentController::class, 'show'])->name('student.show');
            Route::patch('/{student}/update', [StudentController::class, 'update'])->name('students.update')->middleware('permission:update student');
            Route::delete('/{student}/delete', [StudentController::class, 'destroy'])->name('students.destroy')->middleware('permission:delete student');
            Route::post('/{student}/change-wallpaper', [StudentController::class, 'changeWallpaper'])->name('student.change.wallpaper')->middleware('permission:update student');
        });

        // student bios
        Route::prefix('student-bios')->group(function () {
            Route::post('{student}/create', [StudentBioController::class, 'store'])->name('student.bio.store')->middleware('permission:create student');
            Route::patch('/{bio}/update', [StudentBioController::class, 'update'])->name('student.bio.update')->middleware('permission:update student');
            Route::get('/{student}', [StudentBioController::class, 'show'])->name('student.bio.show');
        });

        // primary seven results
        Route::prefix('primary-seven-results')->group(function () {
            Route::get('', [PrimarySevenResultsController::class, 'index'])->name('primary.seven.results.index');
            Route::get('/{result}', [PrimarySevenResultsController::class, 'show'])->name('primary.seven.results.show');
            Route::post('/create', [PrimarySevenResultsController::class, 'store'])->name('primary.seven.results.store')->middleware('permission:create result');
            Route::patch('/{result}/update', [PrimarySevenResultsController::class, 'update'])->name('primary.seven.results.update')->middleware('permission:update result');
            Route::delete('/{result}/delete', [PrimarySevenResultsController::class, 'destroy'])->name('primary.seven.results.destroy')->middleware('permission:delete result');
        });

        // senior four results
        Route::prefix('senior-four-results')->group(function () {
            Route::get('', [SeniorFourResultsController::class, 'index'])->name('senior.four.results.index');
            Route::get('/{result}', [SeniorFourResultsController::class, 'show'])->name('senior.four.results.show');
            Route::post('/create', [SeniorFourResultsController::class, 'store'])->name('senior.four.results.store')->middleware('permission:create result');
            Route::patch('/{result}/update', [SeniorFourResultsController::class, 'update'])->name('senior.four.results.update')->middleware('permission:update result');
            Route::delete('/{result}/delete', [SeniorFourResultsController::class, 'destroy'])->name('senior.four.results.destroy')->middleware('permission:delete result');
        });

        // senior six results
        Route::prefix('senior-six-results')->group(function () {
            Route::get('', [SeniorSixResultsController::class, 'index'])->name('senior.six.results.index');
            Route::get('/{result}', [SeniorSixResultsController::class, 'show'])->name('senior.six.results.show');
            Route::post('/create', [SeniorSixResultsController::class, 'store'])->name('senior.six.results.store')->middleware('permission:create result');
            Route::patch('/{result}/update', [SeniorSixResultsController::class, 'update'])->name('senior.six.results.update')->middleware('permission:update result');
            Route::delete('/{result}/delete', [SeniorSixResultsController::class, 'destroy'])->name('senior.six.results.destroy')->middleware('permission:delete result');
        });

        // scholarships
        Route::prefix('scholarships')->group(function () {
            Route::post('/create', [ScholarshipController::class, 'store'])->name('scholarships.store')->middleware('permission:create scholarship');
            Route::patch('/{scholarship}/update', [ScholarshipController::class, 'update'])->name('scholarships.update')->middleware('permission:update scholarship');
            Route::delete('/{scholarship}/delete', [ScholarshipController::class, 'destroy'])->name('scholarships.destroy')->middleware('permission:delete scholarship');
        });

        // scholarship organizations
        Route::prefix('scholarship-organizations')->group(function () {
            Route::get('', [ScholarshipOrganizationController::class, 'index'])->name('scholarship.organizations.index');
            Route::get('/{organization}', [ScholarshipOrganizationController::class, 'show'])->name('scholarship.organizations.show');
            Route::post('/create', [ScholarshipOrganizationController::class, 'store'])->name('scholarship.organizations.store')->middleware('permission:create scholarship organization');
            Route::patch('/{organization}/update', [ScholarshipOrganizationController::class, 'update'])->name('scholarship.organizations.update')->middleware('permission:update scholarship organization');
            Route::delete('/{organization}/delete', [ScholarshipOrganizationController::class, 'destroy'])->name('scholarship.organizations.destroy')->middleware('permission:delete scholarship organization');
            Route::delete('/{organization}/suspend', [ScholarshipOrganizationController::class, 'suspend'])->name('scholarship.organizations.suspend');
            Route::delete('/{organization}/activate', [ScholarshipOrganizationController::class, 'activate'])->name('scholarship.organizations.activate');
        });

        // scholarship eligibility creteria
        Route::prefix('scholarship-eligibility-creterias')->group(function () {
            Route::get('', [ScholarshipEligibilityCreteriaController::class, 'index'])->name('scholarship.eligibility.creterias.index');
            Route::get('/{creteria}', [ScholarshipEligibilityCreteriaController::class, 'show'])->name('scholarship.eligibility.creterias.show');
            Route::post('/create', [ScholarshipEligibilityCreteriaController::class, 'store'])->name('scholarship.eligibility.creterias.store')->middleware('permission:create scholarship eligibility');
            Route::patch('/{creteria}/update', [ScholarshipEligibilityCreteriaController::class, 'update'])->name('scholarship.eligibility.creterias.update')->middleware('permission:update scholarship eligibility');
            Route::delete('/{creteria}/delete', [ScholarshipEligibilityCreteriaController::class, 'destroy'])->name('scholarship.eligibility.creterias.destroy')->middleware('permission:delete scholarship eligibility');
        });

        // arena
        Route::prefix('arena')->group(function () {
            Route::get('', [ArenaController::class, 'index'])->name('arena.index');
            Route::get('/{arena}', [ArenaController::class, 'show'])->name('arena.show');
            Route::post('/create', [ArenaController::class, 'store'])->name('arena.store');
            Route::patch('/{arena}/update', [ArenaController::class, 'update'])->name('arena.update');
            Route::patch('/{arena}/complete', [ArenaController::class, 'complete'])->name('arena.complete');
            Route::patch('/{arena}/save-draft', [ArenaController::class, 'saveAsDraft'])->name('arena.draft');
            Route::delete('/{arena}/delete', [ArenaController::class, 'destroy'])->name('arena.destroy');
            Route::patch('/item/{type}/add', [ArenaController::class, 'addItem'])->name('arena.item.add');
            Route::patch('/item/{type}/remove', [ArenaController::class, 'removeItem'])->name('arena.item.remove');
        });

        // university ranks
        Route::prefix('university-rank')->group(function () {
            Route::get('', [UniversityRankController::class, 'index'])->name('university.rank.index');
            Route::get('/{rank}', [UniversityRankController::class, 'show'])->name('university.rank.show');
            Route::post('/create', [UniversityRankController::class, 'store'])->name('university.rank.store');
            Route::patch('/{rank}/update', [UniversityRankController::class, 'update'])->name('university.rank.update');
            Route::delete('/{rank}/delete', [UniversityRankController::class, 'destroy'])->name('university.rank.destroy');
        });

        // university codes
        Route::prefix('university-code')->group(function () {
            Route::get('', [UniversityCodeController::class, 'index'])->name('university.code.index');
            Route::get('/{code}', [UniversityCodeController::class, 'show'])->name('university.code.show');
            Route::post('/create', [UniversityCodeController::class, 'store'])->name('university.code.store');
            Route::patch('/{code}/update', [UniversityCodeController::class, 'update'])->name('university.code.update');
            Route::delete('/{code}/delete', [UniversityCodeController::class, 'destroy'])->name('university.code.destroy');
        });

        // Scholarship galleries and pass scholarship id and callback
        Route::get('/scholarship-galleries', function (Request $request) {
            return [];
        });

         // student careers
         Route::prefix('student-career-choice')->group(function () {
            Route::post('/create', [StudentCareerChoiceController::class, 'store'])->name('student.choice.store');
            Route::patch('/{studentCareerChoice}/update', [StudentCareerChoiceController::class, 'update'])->name('student.choice.update');
            Route::get('/{student}', [StudentCareerChoiceController::class, 'show'])->name('student.choice.show');
            Route::delete('/{studentCareerChoice}/delete', [StudentCareerChoiceController::class, 'destroy'])->name('student.choice.destroy');
        });

         // student ai tools
         Route::prefix('student/match')->group(function () {
            Route::post('{student}/{university}', [StudentController::class, 'match'])->name('student.match');
        });

        // university application requirements
        Route::prefix('university')->group(function () {
            Route::get('', [UniversityApplicationRequirementController::class, 'index'])->name('university.app.requirement.index');
            Route::get('/{university}/app/requirement', [UniversityApplicationRequirementController::class, 'show'])->name('university.app.requirement.show');
            Route::post('/app/requirement/create', [UniversityApplicationRequirementController::class, 'store'])->name('university.app.requirement.store');
            Route::patch('/{requirement}/update', [UniversityApplicationRequirementController::class, 'update'])->name('university.app.requirement.update');
            Route::delete('/{requirement}/delete', [UniversityApplicationRequirementController::class, 'destroy'])->name('university.app.requirement.destroy');
        });

        // match similar records
        Route::prefix('university')->group(function () {
            Route::get('/{university}/similar', [UniversityController::class, 'similar'])->name('university.similar');
            Route::get('/compare', [UniversityController::class, 'compare'])->name('university.compare');

        });

        // match similar records
        Route::prefix('course')->group(function () {
            Route::get('/{course}/similar', [CourseController::class, 'similar'])->name('course.similar');
        });

        // finance settings
        Route::prefix('user/{user}')->group(function () {
            Route::get('/settings/finance', [FinanceSettingController::class, 'show'])->name('user.finance.setting.show');
            Route::post('/settings/finance/create', [FinanceSettingController::class, 'store'])->name('user.finance.setting.store');
            Route::patch('/settings/finance/update', [FinanceSettingController::class, 'update'])->name('user.finance.setting.update');
            //Route::delete('/settings/finance/delete', [FinanceSettingController::class, 'destroy'])->name('user.finance.setting.destroy');
        });

        // payments
        Route::prefix('user/{user}')->group(function () {
            Route::get('/payment', [PaymentController::class, 'index'])->name('user.payment.index');
            Route::post('/payment/add', [PaymentController::class, 'store'])->name('user.payment.store');
        });

        Route::prefix('payment')->group(function () {
            Route::get('/{payment}/show', [PaymentController::class, 'show'])->name('user.payment.show');
            Route::patch('/{payment}/update', [PaymentController::class, 'update'])->name('user.payment.update');
            Route::delete('/{payment}/delete', [PaymentController::class, 'destroy'])->name('user.payment.destroy');
            Route::get('/check', [PaymentController::class, 'checkPaymentStatus'])->name('user.payment.check');
        });

        Route::prefix('faqs')->group(function () {
            Route::get('', [SystemSettingController::class, 'allFAQS'])->name('faqs.index');
            Route::get('/{faq}/show', [SystemSettingController::class, 'showFAQS'])->name('faqs.show');
            Route::patch('/{faq}/update', [SystemSettingController::class, 'updateFAQS'])->name('faqs.update');
            Route::post('/create', [SystemSettingController::class, 'addFAQS'])->name('faqs.store');
            Route::delete('/{faq}/delete', [SystemSettingController::class, 'deleteFAQS'])->name('faqs.destroy');
        });

        Route::prefix('support')->group(function () {
            Route::get('', [SystemSettingController::class, 'show'])->name('support.index');
            Route::post('/create', [SystemSettingController::class, 'store'])->name('support.store');
        });

        Route::prefix('billing-features')->group(function () {
            Route::get('', [SystemSettingController::class, 'getBillingFeatures'])->name('billing.features');           
        });

        Route::prefix('analytics')->group(function () {
            Route::get('/{metric_type}', [AnalyticsController::class, 'index'])->name('analytics.index');
            Route::post('/create', [AnalyticsController::class, 'store'])->name('analytics.store');           
        });

        Route::prefix('feedback')->group(function () {
            Route::get('', [SystemSettingController::class, 'showAllFeedback'])->name('feedback.index');
            Route::post('/create', [SystemSettingController::class, 'storeFeedback'])->name('feedback.store');
        });

        Route::prefix('billing')->group(function () {
            Route::get('/categories', [SystemSettingController::class, 'getBillingCategories'])->name('billing.categories'); 
            Route::get('/category/{category}/sub-category', [SystemSettingController::class, 'getBillingSubCategories'])->name('billing.subcategories');
            Route::get('/packages', [SystemSettingController::class, 'getBillingPackages'])->name('billing.packages');        
        });

        // bachelors degree results
        Route::prefix('bachelors-degree-results')->group(function () {
            Route::get('', [BachelorsDegreeResultsController::class, 'index'])->name('bachelors.degree.results.index');
            Route::get('/{result}', [BachelorsDegreeResultsController::class, 'show'])->name('bachelors.degree.results.show');
            Route::post('/create', [BachelorsDegreeResultsController::class, 'store'])->name('bachelors.degree.results.store')->middleware('permission:create result');
            Route::patch('/{result}/update', [BachelorsDegreeResultsController::class, 'update'])->name('bachelors.degree.results.update')->middleware('permission:update result');
            Route::delete('/{result}/delete', [BachelorsDegreeResultsController::class, 'destroy'])->name('bachelors.degree.results.destroy')->middleware('permission:delete result');
        });

        // post graduate results
        Route::prefix('post-graduate-results')->group(function () {
            Route::get('', [PostGraduateResultsController::class, 'index'])->name('post.graduate.results.index');
            Route::get('/{result}', [PostGraduateResultsController::class, 'show'])->name('post.graduate.results.show');
            Route::post('/create', [PostGraduateResultsController::class, 'store'])->name('post.graduate.results.store')->middleware('permission:create result');
            Route::patch('/{result}/update', [PostGraduateResultsController::class, 'update'])->name('post.graduate.results.update')->middleware('permission:update result');
            Route::delete('/{result}/delete', [PostGraduateResultsController::class, 'destroy'])->name('post.graduate.results.destroy')->middleware('permission:delete result');
        });

        // masters degree results
        Route::prefix('masters-degree-results')->group(function () {
            Route::get('', [MastersDegreeResultsController::class, 'index'])->name('masters.degree.results.index');
            Route::get('/{result}', [MastersDegreeResultsController::class, 'show'])->name('masters.degree.results.show');
            Route::post('/create', [MastersDegreeResultsController::class, 'store'])->name('masters.degree.results.store')->middleware('permission:create result');
            Route::patch('/{result}/update', [MastersDegreeResultsController::class, 'update'])->name('masters.degree.results.update')->middleware('permission:update result');
            Route::delete('/{result}/delete', [MastersDegreeResultsController::class, 'destroy'])->name('masters.degree.results.destroy')->middleware('permission:delete result');
        });

        // phd results
        Route::prefix('phd-results')->group(function () {
            Route::get('', [PhdResultsController::class, 'index'])->name('phd.results.index');
            Route::get('/{result}', [PhdResultsController::class, 'show'])->name('phd.results.show');
            Route::post('/create', [PhdResultsController::class, 'store'])->name('phd.results.store')->middleware('permission:create result');
            Route::patch('/{result}/update', [PhdResultsController::class, 'update'])->name('phd.results.update')->middleware('permission:update result');
            Route::delete('/{result}/delete', [PhdResultsController::class, 'destroy'])->name('phd.results.destroy')->middleware('permission:delete result');
        });

        Route::prefix('education-levels')->group(function () {
            Route::get('', [EducationLevelController::class, 'index'])->name('education.levels.index');
        });

        Route::prefix('university-list')->group(function () {
            Route::get('', [UniversityController::class, 'universityList'])->name('university.list.index');
        });

        Route::prefix('schools-list')->group(function () {
            Route::get('', [HighSchoolController::class, 'schoolsList'])->name('schools.list.index');
        });

        // agents galleries
        Route::prefix('agent-galleries')->group(function () {
            Route::get('', [AgentsGalleryController::class, 'index'])->name('agents.galleries.index');
            Route::get('/{gallery}', [AgentsGalleryController::class, 'show'])->name('agents.galleries.show');
            Route::post('/create', [AgentsGalleryController::class, 'store'])->name('agents.galleries.store')->middleware('permission:create agent gallery');
            Route::patch('/{gallery}/update', [AgentsGalleryController::class, 'update'])->name('agents.galleries.update')->middleware('permission:update agent gallery');
            Route::delete('/{gallery}/delete', [AgentsGalleryController::class, 'destroy'])->name('agents.galleries.destroy')->middleware('permission:delete agent gallery');
        });

        Route::prefix('invite')->group(function () {
            Route::post('/user', [InviteController::class, 'store'])->name('invite.store');
        });

        // phd results
        Route::prefix('policies')->group(function () {
            Route::post('/create', [PolicyController::class, 'store'])->name('policy.store');
            Route::patch('/{policy}/update', [PolicyController::class, 'update'])->name('policy.update');
            Route::delete('/{policy}/suspend', [PolicyController::class, 'suspend'])->name('policy.suspend');
            Route::delete('/{policy}/activate', [PolicyController::class, 'activate'])->name('policy.activate');
        });

        // system settings
        Route::prefix('settings')->group(function () {
            Route::post('/create', [SystemSettingController::class, 'store'])->name('settings.store');
            Route::get('', [SystemSettingController::class, 'show'])->name('settings.show');
            Route::patch('/update', [SystemSettingController::class, 'update'])->name('settings.update');
        });

        // scholarship applications
        Route::prefix('scholarships/applications')->group(function () {
            Route::get('/all', [ScholarshipApplicationController::class, 'index'])->name('scholarships.applications.index');
            Route::get('/{scholarshipApplication}', [ScholarshipApplicationController::class, 'show'])->name('scholarships.applications.show');
            Route::post('/create', [ScholarshipApplicationController::class, 'store'])->name('scholarships.applications.store');
            Route::patch('/{scholarshipApplication}/update', [ScholarshipApplicationController::class, 'update'])->name('scholarships.applications.update');
            Route::patch('/{scholarshipApplication}/approve', [ScholarshipApplicationController::class, 'approve'])->name('scholarships.applications.approve');
            Route::patch('/{scholarshipApplication}/reject', [ScholarshipApplicationController::class, 'reject'])->name('scholarships.applications.reject');
            Route::patch('/{scholarshipApplication}/suspend', [ScholarshipApplicationController::class, 'suspend'])->name('scholarships.applications.suspend');
            Route::delete('/{scholarshipApplication}/delete', [ScholarshipApplicationController::class, 'destroy'])->name('scholarships.applications.destroy');
        });

          // system settings
        Route::prefix('billing/packages')->group(function () {
            Route::post('/create', [BillingPackageController::class, 'store'])->name('billing.packages.store');
            Route::get('/{billingPackage}', [BillingPackageController::class, 'show'])->name('billing.packages.show');
            Route::patch('/{billingPackage}/update', [BillingPackageController::class, 'update'])->name('billing.packages.update');
            Route::delete('/{billingPackage}/delete', [BillingPackageController::class, 'destroy'])->name('billing.packages.destroy');
            Route::get('/list', [BillingPackageController::class, 'index'])->name('billing.packages.index');
        });
    }
);
