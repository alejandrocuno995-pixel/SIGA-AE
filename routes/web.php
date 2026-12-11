
<?php

use App\Http\Controllers\Admin\AcademicController;
use App\Http\Controllers\Admin\AttendanceController as AdminAttendanceController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\EvaluationController as AdminEvaluationController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\InitialPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Coordinator\DashboardController as CoordinatorDashboardController;
use App\Http\Controllers\Coordinator\CourseController as CoordinatorCourseController;
use App\Http\Controllers\Coordinator\ItineraryController as CoordinatorItineraryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Reports\ActaController;
use App\Http\Controllers\Reports\AttendanceReportController;
use App\Http\Controllers\Reports\BoletaController;
use App\Http\Controllers\Student\AttendanceController as StudentAttendanceController;
use App\Http\Controllers\Student\DashboardController as StudentDashboardController;
use App\Http\Controllers\Student\GradeController;
use App\Http\Controllers\Student\ReportCardController;
use App\Http\Controllers\Teacher\AttendanceController as TeacherAttendanceController;
use App\Http\Controllers\Teacher\DashboardController as TeacherDashboardController;
use App\Http\Controllers\Teacher\EvaluationController as TeacherEvaluationController;
use App\Http\Controllers\Teacher\ReportController as TeacherReportController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Sesión
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [LoginController::class, 'create'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'store'])
        ->name('login.store');

});

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Rutas autenticadas
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'password.change'])->group(function () {

    Route::get('/', HomeController::class)->name('home');

    // Cambio de contraseña inicial obligatorio
    Route::get('/cambiar-contrasena', [InitialPasswordController::class, 'edit'])
        ->name('password.initial.edit');

    Route::put('/cambiar-contrasena', [InitialPasswordController::class, 'update'])
        ->name('password.initial.update');

    // Perfil personal
    Route::get('/perfil', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::put('/perfil', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::put('/perfil/contrasena', [ProfileController::class, 'updatePassword'])
        ->name('profile.password');

    /*
    |--------------------------------------------------------------------------
    | Administrador
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:Administrador')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {

            Route::get('/', AdminDashboardController::class)
                ->name('dashboard');

            // Usuarios
            Route::get('/usuarios', [UserController::class, 'index'])
                ->name('users.index');

            Route::get('/usuarios/crear', [UserController::class, 'create'])
                ->name('users.create');

            Route::post('/usuarios', [UserController::class, 'store'])
                ->name('users.store');

            Route::get('/usuarios/{user}/editar', [UserController::class, 'edit'])
                ->name('users.edit');

            Route::put('/usuarios/{user}', [UserController::class, 'update'])
                ->name('users.update');

            // Roles y permisos
            Route::get('/roles', [RoleController::class, 'index'])
                ->name('roles.index');

            Route::post('/roles', [RoleController::class, 'store'])
                ->name('roles.store');

            Route::put('/roles/{role}/permisos', [RoleController::class, 'updatePermissions'])
                ->name('roles.permissions');

            // Configuración académica
            Route::get('/configuracion', [AcademicController::class, 'index'])
                ->name('academic.index');

            // Períodos
            Route::post('/configuracion/periodos', [AcademicController::class, 'storePeriod'])
                ->name('academic.periods.store');

            Route::put('/configuracion/periodos/{period}/vigente', [AcademicController::class, 'setCurrentPeriod'])
                ->name('academic.periods.current');

            // Programas de estudios
            Route::post('/configuracion/programas', [AcademicController::class, 'storeProgram'])
                ->name('academic.programs.store');

            Route::put('/configuracion/programas/{program}', [AcademicController::class, 'updateProgram'])
                ->name('academic.programs.update');

            Route::delete('/configuracion/programas/{program}', [AcademicController::class, 'destroyProgram'])
                ->name('academic.programs.destroy');

            // Unidades didácticas
            Route::post('/configuracion/cursos', [AcademicController::class, 'storeCourse'])
                ->name('academic.courses.store');

            Route::put('/configuracion/cursos/{course}', [AcademicController::class, 'updateCourse'])
                ->name('academic.courses.update');

            // Cursos abiertos y secciones
            Route::post('/configuracion/secciones', [AcademicController::class, 'storeOffering'])
                ->name('academic.offerings.store');

            Route::put('/configuracion/secciones/{offering}', [AcademicController::class, 'updateOffering'])
                ->name('academic.offerings.update');

            Route::delete('/configuracion/secciones/{offering}', [AcademicController::class, 'destroyOffering'])
                ->name('academic.offerings.destroy');

            // Matrículas
            Route::post('/configuracion/matriculas', [AcademicController::class, 'storeEnrollment'])
                ->name('academic.enrollments.store');

            Route::put('/configuracion/matriculas/{enrollment}', [AcademicController::class, 'updateEnrollment'])
                ->name('academic.enrollments.update');

            Route::delete('/configuracion/matriculas/{enrollment}', [AcademicController::class, 'destroyEnrollment'])
                ->name('academic.enrollments.destroy');

            // Asistencia
            Route::get('/asistencia', [AdminAttendanceController::class, 'index'])
                ->name('attendance.index');

            // Evaluaciones
            Route::get('/evaluaciones', [AdminEvaluationController::class, 'index'])
                ->name('evaluations.index');

            // Reportes
            Route::get('/reportes', [AdminReportController::class, 'index'])
                ->name('reports.index');

        });

    /*
    |--------------------------------------------------------------------------
    | Coordinador
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:Coordinador')
        ->prefix('coordinador')
        ->name('coordinator.')
        ->group(function () {

            // Panel principal
            Route::get('/', CoordinatorDashboardController::class)
                ->name('dashboard');

            // Gestión de unidades didácticas
            Route::middleware('permission:modulos.gestionar')->group(function () {

                Route::get('/unidades-didacticas', [CoordinatorCourseController::class, 'index'])
                    ->name('courses.index');

                Route::post('/unidades-didacticas', [CoordinatorCourseController::class, 'store'])
                    ->name('courses.store');

                Route::put('/unidades-didacticas/{course}', [CoordinatorCourseController::class, 'update'])
                    ->name('courses.update');

            });

            // Gestión de itinerarios
            Route::middleware('permission:itinerarios.gestionar')->group(function () {

                Route::get('/itinerarios', [CoordinatorItineraryController::class, 'index'])
                    ->name('itineraries.index');

                Route::post('/itinerarios', [CoordinatorItineraryController::class, 'store'])
                    ->name('itineraries.store');

                Route::put('/itinerarios/{itinerary}', [CoordinatorItineraryController::class, 'update'])
                    ->name('itineraries.update');

            });

        });

    /*
    |--------------------------------------------------------------------------
    | Docente
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:Docente')
        ->prefix('docente')
        ->name('teacher.')
        ->group(function () {

            Route::get('/', TeacherDashboardController::class)
                ->name('dashboard');

            Route::get('/cursos', TeacherDashboardController::class)
                ->name('courses.index');

            // Asistencia
            Route::get('/asistencia', [TeacherAttendanceController::class, 'index'])
                ->middleware('permission:cursos.consultar')
                ->name('attendance.index');

            Route::post('/asistencia/sesiones', [TeacherAttendanceController::class, 'storeSession'])
                ->middleware('permission:asistencia.registrar')
                ->name('attendance.sessions.store');

            Route::put('/asistencia/sesiones/{session}', [TeacherAttendanceController::class, 'storeRecords'])
                ->middleware('permission:asistencia.registrar')
                ->name('attendance.records.update');

            Route::put('/asistencia/registros/{record}/justificar', [TeacherAttendanceController::class, 'justify'])
                ->middleware('permission:faltas.justificar')
                ->name('attendance.justify');

            // Evaluaciones
            Route::get('/evaluaciones', [TeacherEvaluationController::class, 'index'])
                ->middleware('permission:notas.registrar')
                ->name('evaluations.index');

            Route::put('/evaluaciones/{evaluation}', [TeacherEvaluationController::class, 'store'])
                ->middleware('permission:notas.registrar')
                ->name('evaluations.update');

            // Reportes
            Route::get('/reportes', [TeacherReportController::class, 'index'])
                ->middleware('permission:reportes.generar')
                ->name('reports.index');

        });

    /*
    |--------------------------------------------------------------------------
    | Estudiante
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:Estudiante')
        ->prefix('estudiante')
        ->name('student.')
        ->group(function () {

            Route::get('/', StudentDashboardController::class)
                ->name('dashboard');

            Route::get('/asistencia', [StudentAttendanceController::class, 'index'])
                ->name('attendance.index');

            Route::get('/notas', [GradeController::class, 'index'])
                ->name('grades.index');

            Route::get('/boleta', [ReportCardController::class, 'show'])
                ->name('report-card');

        });

    /*
    |--------------------------------------------------------------------------
    | Reportes y documentos
    |--------------------------------------------------------------------------
    */

    Route::prefix('reportes')
        ->name('reports.')
        ->group(function () {

            Route::get('/acta/{offering}', [ActaController::class, 'show'])
                ->name('acta');

            Route::get('/acta/{offering}/pdf', [ActaController::class, 'pdf'])
                ->name('acta.pdf');

            Route::get('/boleta/{enrollment}', [BoletaController::class, 'pdf'])
                ->name('boleta.pdf');

            Route::get('/asistencia/{offering}/exportar/{format}', [AttendanceReportController::class, 'export'])
                ->whereIn('format', ['excel', 'csv'])
                ->name('attendance.export');

            Route::get('/asistencia/{offering?}', [AttendanceReportController::class, 'index'])
                ->name('attendance');

        });

});
