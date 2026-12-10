<?php

use App\Http\Controllers\Admin\AcademicCompletionController;
use App\Http\Controllers\Admin\AcademicController;
use App\Http\Controllers\Admin\AttendanceController as AdminAttendanceController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\EvaluationController as AdminEvaluationController;
use App\Http\Controllers\Admin\GradingDeadlineRequestController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AttendanceJustificationController;
use App\Http\Controllers\Auth\InitialPasswordController;
use App\Http\Controllers\Auth\LoginController;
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
use App\Http\Controllers\Teacher\GradingDeadlineController;
use App\Http\Controllers\Teacher\ReportController as TeacherReportController;
use App\Http\Middleware\EnsureReportAccess;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Sesión
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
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

    Route::get('/asistencia/justificaciones/{record}/archivo', [AttendanceJustificationController::class, 'download'])->name('attendance.attachment');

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

            /*
            |--------------------------------------------------------------------------
            | Configuración académica
            |--------------------------------------------------------------------------
            */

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

            // ACTUALIZAR unidad didáctica
            Route::put('/configuracion/cursos/{course}', [AcademicController::class, 'updateCourse'])
                ->name('academic.courses.update');

            // Cursos abiertos y secciones
            Route::post('/configuracion/secciones', [AcademicController::class, 'storeOffering'])
                ->name('academic.offerings.store');

            Route::put('/configuracion/secciones/{offering}', [AcademicController::class, 'updateOffering'])
                ->name('academic.offerings.update');

            Route::delete('/configuracion/secciones/{offering}', [AcademicController::class, 'destroyOffering'])
                ->name('academic.offerings.destroy');

            /*
            |--------------------------------------------------------------------------
            | Matrículas
            |--------------------------------------------------------------------------
            */

            Route::post('/configuracion/matriculas', [AcademicController::class, 'storeEnrollment'])
                ->name('academic.enrollments.store');

            Route::put('/configuracion/matriculas/{enrollment}', [AcademicController::class, 'updateEnrollment'])
                ->name('academic.enrollments.update');

            Route::delete('/configuracion/matriculas/{enrollment}', [AcademicController::class, 'destroyEnrollment'])
                ->name('academic.enrollments.destroy');

            // Asistencia
            Route::get('/asistencia', [AdminAttendanceController::class, 'index'])
                ->name('attendance.index');

            Route::put('/asistencia/registros/{record}/justificar', AttendanceJustificationController::class)
                ->middleware('permission:faltas.justificar')->name('attendance.justify');
            Route::put('/configuracion/secciones/{offering}/plazo-notas', [AcademicCompletionController::class, 'grading'])
                ->name('academic.grading.update');
            Route::post('/configuracion/matriculas-masivas', [AcademicCompletionController::class, 'enroll'])
                ->name('academic.enrollments.bulk');

            // Evaluaciones
            Route::get('/evaluaciones', [AdminEvaluationController::class, 'index'])
                ->name('evaluations.index');

            Route::put('/plazos/solicitudes/{extensionRequest}', [GradingDeadlineRequestController::class, 'update'])->name('grading.requests.update');

            // Reportes
            Route::get('/reportes', [AdminReportController::class, 'index'])
                ->name('reports.index');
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

            Route::get('/asistencia/sesion', [TeacherAttendanceController::class, 'screen'])->middleware('permission:asistencia.registrar')->name('attendance.session');
            Route::get('/asistencia/justificacion', [TeacherAttendanceController::class, 'screen'])->middleware('permission:faltas.justificar')->name('attendance.justification.form');
            Route::get('/asistencia/consulta-individual', [TeacherAttendanceController::class, 'screen'])->middleware('permission:cursos.consultar')->name('attendance.individual');
            Route::get('/asistencia/consolidado', [TeacherAttendanceController::class, 'screen'])->middleware('permission:cursos.consultar')->name('attendance.consolidated');

            Route::post('/asistencia/sesiones', [TeacherAttendanceController::class, 'storeSession'])
                ->middleware('permission:asistencia.registrar')
                ->name('attendance.sessions.store');

            Route::put('/asistencia/sesiones/{session}', [TeacherAttendanceController::class, 'storeRecords'])
                ->middleware('permission:asistencia.registrar')
                ->name('attendance.records.update');

            Route::put('/asistencia/registros/{record}/justificar', AttendanceJustificationController::class)
                ->middleware('permission:faltas.justificar')
                ->name('attendance.justify');

            // Evaluaciones
            Route::get('/evaluaciones', [TeacherEvaluationController::class, 'index'])
                ->middleware('permission:notas.registrar')
                ->name('evaluations.index');

            Route::post('/evaluaciones', [TeacherEvaluationController::class, 'storeEvaluation'])
                ->middleware('permission:notas.registrar')
                ->name('evaluations.store');

            Route::put('/evaluaciones/{evaluation}', [TeacherEvaluationController::class, 'store'])
                ->middleware('permission:notas.registrar')
                ->name('evaluations.update');

            Route::post('/cursos/{offering}/plazo/ampliar-dia', [GradingDeadlineController::class, 'extend'])->middleware('permission:notas.registrar')->name('grading.extend');
            Route::post('/cursos/{offering}/plazo/solicitudes', [GradingDeadlineController::class, 'store'])->middleware('permission:notas.registrar')->name('grading.requests.store');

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

            Route::get('/boleta/pdf', [ReportCardController::class, 'pdf'])->name('report-card.pdf');

            Route::get('/boleta', [ReportCardController::class, 'show'])
                ->name('report-card');
        });

    /*
    |--------------------------------------------------------------------------
    | Reportes y documentos
    |--------------------------------------------------------------------------
    */

    Route::middleware(EnsureReportAccess::class)->prefix('reportes')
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

require __DIR__.'/modulo4.php';
