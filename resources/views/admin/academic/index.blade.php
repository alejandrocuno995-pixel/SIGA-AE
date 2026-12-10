
@extends('layouts.app')

@section('title', 'Configuración académica')

@section('content')

<style>
    /* Mensajes de Programas de estudios: mismo estilo y dimensiones que las demás secciones */
    #programas .section-alert {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        margin: 14px 0 18px;
        padding: 13px 16px;
        border: 1px solid;
        border-radius: 10px;
        font-size: 14px;
        line-height: 1.5;
    }

    #programas .section-alert strong {
        display: block;
        margin-bottom: 2px;
        font-weight: 700;
    }

    #programas .section-alert-error {
        color: #991b1b;
        background: #fef2f2;
        border-color: #fecaca;
    }

    #programas .section-alert-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 22px;
        height: 22px;
        flex: 0 0 22px;
        border-radius: 50%;
        font-size: 14px;
        font-weight: 800;
        color: #991b1b;
        background: #fee2e2;
    }

    /* Mensajes dentro de la sección de matrículas */
    #matriculas .section-alert {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        margin: 14px 0 18px;
        padding: 13px 16px;
        border: 1px solid;
        border-radius: 10px;
        font-size: 14px;
        line-height: 1.5;
    }

    #matriculas .section-alert strong {
        display: block;
        margin-bottom: 2px;
        font-weight: 700;
    }

    #matriculas .section-alert-error {
        color: #991b1b;
        background: #fef2f2;
        border-color: #fecaca;
    }

    #matriculas .section-alert-success {
        color: #166534;
        background: #f0fdf4;
        border-color: #bbf7d0;
    }

    #matriculas .section-alert-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 22px;
        height: 22px;
        flex: 0 0 22px;
        border-radius: 50%;
        font-size: 14px;
        font-weight: 800;
    }

    #matriculas .section-alert-error .section-alert-icon {
        color: #991b1b;
        background: #fee2e2;
    }

    #matriculas .section-alert-success .section-alert-icon {
        color: #166534;
        background: #dcfce7;
    }

    /* Mensajes dentro de Aperturar curso: mismo estilo de Matrículas */
    #apertura-cursos .section-alert {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        margin: 14px 0 18px;
        padding: 13px 16px;
        border: 1px solid;
        border-radius: 10px;
        font-size: 14px;
        line-height: 1.5;
    }

    #apertura-cursos .section-alert strong {
        display: block;
        margin-bottom: 2px;
        font-weight: 700;
    }

    #apertura-cursos .section-alert-error {
        color: #991b1b;
        background: #fef2f2;
        border-color: #fecaca;
    }

    #apertura-cursos .section-alert-success {
        color: #166534;
        background: #f0fdf4;
        border-color: #bbf7d0;
    }

    #apertura-cursos .section-alert-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 22px;
        height: 22px;
        flex: 0 0 22px;
        border-radius: 50%;
        font-size: 14px;
        font-weight: 800;
    }

    #apertura-cursos .section-alert-error .section-alert-icon {
        color: #991b1b;
        background: #fee2e2;
    }

    #apertura-cursos .section-alert-success .section-alert-icon {
        color: #166534;
        background: #dcfce7;
    }

    /* Modal de edición de matrícula: versión blanca */
    #matriculas .enrollment-edit-modal[open] > .pop-panel {
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 1001;
        width: min(680px, calc(100vw - 32px));
        max-height: calc(100vh - 40px);
        overflow-y: auto;
        box-sizing: border-box;
        padding: 38px 40px;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        background: #ffffff;
        color: #1f2937;
        box-shadow: 0 0 0 100vmax rgba(15, 23, 42, .48),
                    0 20px 60px rgba(15, 23, 42, .20);
    }

    #matriculas .edit-modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin: 0;
    }

    #matriculas .edit-modal-title {
        margin: 0;
        color: #111827;
        font-size: 27px;
        line-height: 1.25;
        font-weight: 700;
    }

    #matriculas .edit-modal-description {
        margin: 12px 0 25px;
        color: #6b7280;
        font-size: 16px;
        line-height: 1.5;
        text-align: left;
    }

    #matriculas .edit-modal-close {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        border: 0;
        border-radius: 50%;
        background: #f3f4f6;
        color: #374151;
        font-size: 28px;
        line-height: 1;
        cursor: pointer;
    }

    #matriculas .edit-modal-close:hover {
        background: #e5e7eb;
    }

    #matriculas .edit-fields {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    #matriculas .edit-fields .field {
        width: 100%;
        min-width: 0;
        margin: 0;
    }

    #matriculas .edit-fields .field-label {
        display: block;
        margin: 0 0 10px;
        text-align: left;
        color: #374151;
        font-size: 15px;
        font-weight: 600;
    }

    #matriculas .edit-fields select {
        display: block;
        width: 100%;
        min-width: 0;
        min-height: 52px;
        box-sizing: border-box;
        padding: 12px 15px;
        border: 1px solid #d1d5db;
        border-radius: 9px;
        background: #ffffff;
        color: #374151;
        font-size: 14px;
    }

    /* Flecha personalizada, clara y visible en los select del modal */
    #matriculas .enrollment-edit-modal .edit-fields select {
        appearance: none !important;
        -webkit-appearance: none !important;
        -moz-appearance: none !important;
        cursor: pointer;
        padding: 12px 48px 12px 15px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        background-color: #ffffff;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='28' height='28' viewBox='0 0 28 28'%3E%3Ccircle cx='14' cy='14' r='12' fill='%23f1f5f9'/%3E%3Cpath d='m9 11.5 5 5 5-5' fill='none' stroke='%23334155' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E") !important;
        background-repeat: no-repeat !important;
        background-position: right 12px center !important;
        background-size: 28px 28px !important;
        transition: border-color .18s ease, box-shadow .18s ease, background-color .18s ease;
    }

    #matriculas .enrollment-edit-modal .edit-fields select:hover {
        border-color: #94a3b8;
        background-color: #fcfcfd;
    }

    #matriculas .enrollment-edit-modal .edit-fields select:focus {
        border-color: #64748b;
        outline: none;
        box-shadow: 0 0 0 3px rgba(100, 116, 139, .14);
    }

    #matriculas .enrollment-edit-modal .edit-fields select:disabled {
        cursor: not-allowed;
        opacity: .65;
    }

    #matriculas .edit-fields select:focus {
        border-color: #64748b;
        outline: none;
        box-shadow: 0 0 0 3px rgba(100, 116, 139, .12);
    }

    #matriculas .edit-modal-actions {
        display: flex;
        justify-content: flex-end;
        margin-top: 32px;
        padding-top: 0;
        border-top: 0;
    }

    #matriculas .edit-modal-save {
        min-height: 46px;
        padding: 12px 22px;
        border: 0;
        border-radius: 10px;
        background: #111111;
        color: #ffffff;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
    }

    #matriculas .edit-modal-save:hover {
        background: #374151;
    }

    /* Se puede arrastrar desde cualquier zona libre del modal */
    #matriculas .enrollment-edit-modal[open] > .pop-panel {
        cursor: grab;
    }

    #matriculas .enrollment-edit-modal[open] > .pop-panel.is-dragging {
        cursor: grabbing;
        user-select: none;
        -webkit-user-select: none;
    }

    /* Los controles conservan su comportamiento normal */
    #matriculas .enrollment-edit-modal[open] > .pop-panel select,
    #matriculas .enrollment-edit-modal[open] > .pop-panel button {
        cursor: pointer;
    }

    #matriculas .edit-modal-close {
        cursor: pointer;
    }

    @media (max-width: 600px) {
        #matriculas .enrollment-edit-modal[open] > .pop-panel {
            padding: 25px 20px;
        }

        #matriculas .edit-modal-title {
            font-size: 23px;
        }

        #matriculas .edit-modal-description {
            font-size: 14px;
        }
    }

    /* Sombra suave en los campos que se rellenan: Nuevo programa y Editar programa */
    #programas .pop-panel input[type="text"],
    #programas .pop-panel input:not([type]),
    #programas .program-edit-modal .edit-fields input {
        border: 1px solid #d1d5db;
        border-radius: 9px;
        background: #ffffff;
        box-shadow: none;
        transition: border-color .18s ease, box-shadow .18s ease;
    }

    #programas .pop-panel input[type="text"]:focus,
    #programas .pop-panel input:not([type]):focus,
    #programas .program-edit-modal .edit-fields input:focus {
        border-color: #94a3b8;
        outline: none;
        box-shadow: 0 0 0 3px rgba(100, 116, 139, .12),
                    0 3px 8px rgba(15, 23, 42, .10);
    }

    /* Modal de edición de programas: mismo diseño blanco y arrastrable */
    #programas .program-edit-modal[open] > .pop-panel {
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 1001;
        width: min(560px, calc(100vw - 32px));
        max-height: calc(100vh - 40px);
        overflow-y: auto;
        box-sizing: border-box;
        padding: 32px;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        background: #ffffff;
        color: #1f2937;
        box-shadow: 0 0 0 100vmax rgba(15, 23, 42, .48),
                    0 20px 60px rgba(15, 23, 42, .20);
        cursor: grab;
    }

    #programas .program-edit-modal[open] > .pop-panel.is-dragging {
        cursor: grabbing;
        user-select: none;
        -webkit-user-select: none;
    }

    #programas .program-edit-modal .edit-modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
    }

    #programas .program-edit-modal .edit-modal-title {
        margin: 0;
        color: #111827;
        font-size: 25px;
        line-height: 1.25;
        font-weight: 700;
    }

    #programas .program-edit-modal .edit-modal-description {
        margin: 10px 0 24px;
        color: #6b7280;
        font-size: 14px;
        line-height: 1.5;
    }

    #programas .program-edit-modal .edit-modal-close {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 38px;
        height: 38px;
        flex: 0 0 38px;
        border: 0;
        border-radius: 50%;
        background: #f3f4f6;
        color: #374151;
        font-size: 26px;
        line-height: 1;
        cursor: pointer;
    }

    #programas .program-edit-modal .edit-fields {
        display: flex;
        flex-direction: column;
        gap: 18px;
    }

    #programas .program-edit-modal .edit-fields .field {
        width: 100%;
        min-width: 0;
        margin: 0;
    }

    #programas .program-edit-modal .edit-fields .field-label {
        display: block;
        margin: 0 0 9px;
        color: #374151;
        font-size: 14px;
        font-weight: 600;
    }

    #programas .program-edit-modal .edit-fields input {
        width: 100%;
        min-height: 48px;
        box-sizing: border-box;
        padding: 11px 14px;
        border: 1px solid #d1d5db;
        border-radius: 9px;
        background: #fff;
        color: #374151;
        font-size: 14px;
    }

    #programas .program-edit-modal .edit-fields input:focus {
        border-color: #64748b;
        outline: none;
        box-shadow: 0 0 0 3px rgba(100, 116, 139, .14);
    }

    #programas .program-edit-modal .edit-modal-actions {
        display: flex;
        justify-content: flex-end;
        margin-top: 28px;
    }

    #programas .program-edit-modal .edit-modal-save {
        min-height: 44px;
        padding: 11px 20px;
        border: 0;
        border-radius: 9px;
        background: #111;
        color: #fff;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
    }

    #programas .program-edit-modal .edit-modal-save:hover {
        background: #374151;
    }

    @media (max-width: 600px) {
        #programas .program-edit-modal[open] > .pop-panel {
            padding: 24px 20px;
        }
        #programas .program-edit-modal .edit-modal-title {
            font-size: 22px;
        }
    }

    /* Modal de edición de unidades didácticas: mismo diseño blanco y arrastrable */
    #unidades .course-edit-modal[open] > .pop-panel {
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 1001;
        width: min(560px, calc(100vw - 32px));
        max-height: calc(100vh - 40px);
        overflow-y: auto;
        box-sizing: border-box;
        padding: 32px;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        background: #ffffff;
        color: #1f2937;
        box-shadow: 0 0 0 100vmax rgba(15, 23, 42, .48),
                    0 20px 60px rgba(15, 23, 42, .20);
        cursor: grab;
    }

    #unidades .course-edit-modal[open] > .pop-panel.is-dragging {
        cursor: grabbing;
        user-select: none;
        -webkit-user-select: none;
    }

    #unidades .course-edit-modal .edit-modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
    }

    #unidades .course-edit-modal .edit-modal-title {
        margin: 0;
        color: #111827;
        font-size: 25px;
        line-height: 1.25;
        font-weight: 700;
    }

    #unidades .course-edit-modal .edit-modal-description {
        margin: 10px 0 24px;
        color: #6b7280;
        font-size: 14px;
        line-height: 1.5;
    }

    #unidades .course-edit-modal .edit-modal-close {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 38px;
        height: 38px;
        flex: 0 0 38px;
        border: 0;
        border-radius: 50%;
        background: #f3f4f6;
        color: #374151;
        font-size: 26px;
        line-height: 1;
        cursor: pointer;
    }

    #unidades .course-edit-modal .edit-fields {
        display: flex;
        flex-direction: column;
        gap: 18px;
    }

    #unidades .course-edit-modal .edit-fields .field {
        width: 100%;
        min-width: 0;
        margin: 0;
    }

    #unidades .course-edit-modal .edit-fields .field-label {
        display: block;
        margin: 0 0 9px;
        color: #374151;
        font-size: 14px;
        font-weight: 600;
    }

    #unidades .course-edit-modal .edit-fields input {
        width: 100%;
        min-height: 48px;
        box-sizing: border-box;
        padding: 11px 14px;
        border: 1px solid #d1d5db;
        border-radius: 9px;
        background: #fff;
        color: #374151;
        font-size: 14px;
    }

    #unidades .course-edit-modal .edit-fields input:focus {
        border-color: #64748b;
        outline: none;
        box-shadow: 0 0 0 3px rgba(100, 116, 139, .14);
    }

    /* Selector de programa dentro del modal de edición de unidad didáctica */
    #unidades .course-edit-modal .edit-fields select {
        display: block;
        width: 100%;
        min-width: 0;
        min-height: 48px;
        box-sizing: border-box;
        padding: 11px 48px 11px 14px;
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        border: 1px solid #d1d5db;
        border-radius: 10px;
        background-color: #ffffff;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='32' height='32' viewBox='0 0 32 32'%3E%3Ccircle cx='16' cy='16' r='12' fill='%23f1f5f9'/%3E%3Cpath d='m11 14 5 5 5-5' fill='none' stroke='%23334155' stroke-width='2.2' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 12px center;
        background-size: 30px 30px;
        color: #1f2937;
        font: inherit;
        font-size: 14px;
        line-height: 1.4;
        cursor: pointer;
        transition: border-color .18s ease, box-shadow .18s ease, background-color .18s ease;
    }

    #unidades .course-edit-modal .edit-fields select:hover {
        border-color: #94a3b8;
        background-color: #fcfcfd;
    }

    #unidades .course-edit-modal .edit-fields select:focus {
        border-color: #64748b;
        outline: none;
        box-shadow: 0 0 0 3px rgba(100, 116, 139, .14);
    }

    #unidades .course-edit-modal .edit-fields select option {
        padding: 10px;
        background: #ffffff;
        color: #1f2937;
    }

    #unidades .course-edit-modal .edit-modal-actions {
        display: flex;
        justify-content: flex-end;
        margin-top: 28px;
    }

    #unidades .course-edit-modal .edit-modal-save {
        min-height: 44px;
        padding: 11px 20px;
        border: 0;
        border-radius: 9px;
        background: #111;
        color: #fff;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
    }

    #unidades .course-edit-modal .edit-modal-save:hover {
        background: #374151;
    }

    @media (max-width: 600px) {
        #unidades .course-edit-modal[open] > .pop-panel {
            padding: 24px 20px;
        }
        #unidades .course-edit-modal .edit-modal-title {
            font-size: 22px;
        }
    }

    /* Selectores académicos: flecha circular con una sombra suave */
    .stack select.select,
    .stack select.input-sm {
        appearance: none !important;
        -webkit-appearance: none !important;
        -moz-appearance: none !important;
        padding-right: 48px !important;
        background-color: #ffffff !important;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='32' height='32' viewBox='0 0 32 32'%3E%3Cdefs%3E%3Cfilter id='s' x='-50%25' y='-50%25' width='200%25' height='200%25'%3E%3CfeDropShadow dx='0' dy='1.2' stdDeviation='1.1' flood-color='%230f172a' flood-opacity='.20'/%3E%3C/filter%3E%3C/defs%3E%3Ccircle cx='16' cy='16' r='12' fill='%23f1f5f9' filter='url(%23s)'/%3E%3Cpath d='m11 14 5 5 5-5' fill='none' stroke='%23334155' stroke-width='2.2' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E") !important;
        background-repeat: no-repeat !important;
        background-position: right 12px center !important;
        background-size: 32px 32px !important;
        transition: border-color .18s ease, box-shadow .18s ease, background-color .18s ease;
    }

    .stack select.select:hover,
    .stack select.input-sm:hover {
        border-color: #a8b4c2;
    }

    .stack select.select:focus,
    .stack select.input-sm:focus {
        outline: none;
        border-color: #94a3b8;
        box-shadow: 0 0 0 3px rgba(148, 163, 184, .14);
    }


    /* Modales de Cursos abiertos: misma presentación de edición usada en Matrículas */
    #cursos-abiertos .section-alert { display:flex; align-items:flex-start; gap:11px; margin:14px 0 18px; padding:13px 16px; border:1px solid; border-radius:10px; font-size:14px; line-height:1.5; }
    #cursos-abiertos .section-alert strong { display:block; margin-bottom:2px; font-weight:700; }
    #cursos-abiertos .section-alert-error { color:#991b1b; background:#fef2f2; border-color:#fecaca; }
    #cursos-abiertos .section-alert-success { color:#166534; background:#f0fdf4; border-color:#bbf7d0; }
    #cursos-abiertos .section-alert-icon { display:inline-flex; align-items:center; justify-content:center; width:22px; height:22px; flex:0 0 22px; border-radius:50%; font-size:14px; font-weight:800; }
    #cursos-abiertos .section-alert-error .section-alert-icon { color:#991b1b; background:#fee2e2; }
    #cursos-abiertos .section-alert-success .section-alert-icon { color:#166534; background:#dcfce7; }
    #cursos-abiertos .offering-modal[open] > .pop-panel {
        position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);
        z-index: 1001; width: min(680px, calc(100vw - 32px));
        max-height: calc(100vh - 40px); overflow-y: auto; box-sizing: border-box;
        padding: 34px 38px; border: 1px solid #e5e7eb; border-radius: 16px;
        background: #fff; color: #1f2937;
        box-shadow: 0 0 0 100vmax rgba(15,23,42,.48), 0 20px 60px rgba(15,23,42,.20);
        cursor: grab;
        touch-action: pan-y;
    }
    #cursos-abiertos .offering-modal[open] > .pop-panel.is-dragging {
        cursor: grabbing;
        user-select: none;
        -webkit-user-select: none;
    }
    #cursos-abiertos .offering-modal .edit-modal-header { display:flex; align-items:center; justify-content:space-between; gap:16px; }
    #cursos-abiertos .offering-modal .edit-modal-title { margin:0; color:#111827; font-size:25px; font-weight:700; }
    #cursos-abiertos .offering-modal .edit-modal-description { margin:10px 0 22px; color:#6b7280; font-size:14px; }
    #cursos-abiertos .offering-modal .edit-modal-close { width:40px; height:40px; border:0; border-radius:50%; background:#f3f4f6; color:#374151; font-size:26px; cursor:pointer; }
    #cursos-abiertos .offering-modal .edit-fields { display:flex; flex-direction:column; gap:15px; }
    #cursos-abiertos .offering-modal .edit-fields .field { margin:0; }
    #cursos-abiertos .offering-modal .edit-fields .field-label { display:block; margin-bottom:7px; font-weight:600; color:#374151; }
    #cursos-abiertos .offering-modal .edit-fields select { width:100%; min-height:46px; padding:10px 12px; border:1px solid #d1d5db; border-radius:9px; background:#fff; color:#374151; }
    #cursos-abiertos .offering-modal .edit-modal-actions { display:flex; justify-content:flex-end; gap:10px; margin-top:24px; }
    #cursos-abiertos .offering-actions { display:flex; justify-content:flex-end; align-items:center; gap:12px; white-space:nowrap; }
    #cursos-abiertos .student-list { width:100%; border-collapse:collapse; margin-top:12px; }
    #cursos-abiertos .student-list th, #cursos-abiertos .student-list td { padding:10px; border-bottom:1px solid #e5e7eb; text-align:left; }
    @media(max-width:600px) { #cursos-abiertos .offering-modal[open] > .pop-panel { padding:24px 20px; } }

</style>

    <div class="page-head">
        <div>
            <h1 class="page-title">Configuración académica</h1>
            <p class="page-lead">Organiza los períodos, las unidades didácticas y las matrículas.</p>
        </div>
    </div>

    <div class="stack">

        {{-- Períodos académicos --}}
        <div class="card">
            <div class="card-body">
                <div class="card-head-row">
                    <h2 class="card-title mb-0">Períodos académicos</h2>

                    <details class="pop">
                        <summary class="btn btn-secondary btn-sm">+ Nuevo período</summary>

                        <div class="pop-panel">
                            <form method="POST" action="{{ route('admin.academic.periods.store') }}">
                                @csrf

                                <div class="field">
                                    <label class="field-label" for="period_name">Nombre</label>
                                    <input id="period_name" name="name" class="input input-sm"
                                           value="{{ old('name') }}" placeholder="2027-I" required>
                                    @error('name')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="field">
                                    <label class="field-label" for="period_start">Inicio</label>
                                    <input id="period_start" name="starts_on" type="date"
                                           class="input input-sm" value="{{ old('starts_on') }}" required>
                                    @error('starts_on')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="field">
                                    <label class="field-label" for="period_end">Fin</label>
                                    <input id="period_end" name="ends_on" type="date"
                                           class="input input-sm" value="{{ old('ends_on') }}" required>
                                    @error('ends_on')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <button type="submit" class="btn btn-primary btn-sm btn-block">
                                    Registrar
                                </button>
                            </form>
                        </div>
                    </details>
                </div>

                <div class="table-wrap mt-16">
                    <table class="table table-compact">
                        <thead>
                            <tr>
                                <th>Período</th>
                                <th>Inicio</th>
                                <th>Fin</th>
                                <th>Cursos</th>
                                <th class="actions">Estado</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($periods as $period)
                                <tr>
                                    <td>{{ $period->name }}</td>
                                    <td>{{ $period->starts_on->format('d/m/Y') }}</td>
                                    <td>{{ $period->ends_on->format('d/m/Y') }}</td>
                                    <td>{{ $period->offerings_count }}</td>
                                    <td class="actions">
                                        @if ($period->is_current)
                                            <span class="badge">Vigente</span>
                                        @else
                                            <form method="POST"
                                                  action="{{ route('admin.academic.periods.current', $period) }}">
                                                @csrf
                                                @method('PUT')

                                                <button type="submit" class="btn-link">
                                                    Marcar vigente
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="muted text-center">
                                        Sin períodos registrados.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Programas de estudios --}}
        <div class="card" id="programas" style="scroll-margin-top: 24px;">
            <div class="card-body">
                <div class="card-head-row">
                    <h2 class="card-title mb-0">Programas de estudios</h2>

                    <details class="pop">
                        <summary class="btn btn-secondary btn-sm">+ Nuevo programa</summary>
                        <div class="pop-panel">
                            <form method="POST" action="{{ route('admin.academic.programs.store') }}">
                                @csrf
                                <div class="field">
                                    <label class="field-label" for="program_name">Nombre del programa</label>
                                    <input id="program_name" name="program_name" class="input input-sm"
                                           value="{{ old('program_name') }}" maxlength="120"
                                           placeholder="Desarrollo de Sistemas de Información" required>
                                    @error('program_name')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="field">
                                    <label class="field-label" for="program_code">Código</label>
                                    <input id="program_code" name="program_code" class="input input-sm"
                                           value="{{ old('program_code') }}" maxlength="20"
                                           placeholder="DSI" required>
                                    @error('program_code')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                                <button type="submit" class="btn btn-primary btn-sm btn-block">
                                    Registrar programa
                                </button>
                            </form>
                        </div>
                    </details>
                </div>

                @if (session('program_error'))
                    <div class="section-alert section-alert-error" role="alert">
                        <span class="section-alert-icon" aria-hidden="true">!</span>
                        <div>
                            <strong>No se puede realizar esta acción</strong>
                            {{ session('program_error') }}
                        </div>
                    </div>
                @endif

                <div class="table-wrap mt-16">
                    <table class="table table-compact">
                        <thead>
                            <tr>
                                <th>Código</th>
                                <th>Programa de estudios</th>
                                <th class="num">Unidades</th>
                                <th class="actions">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($programs as $program)
                                <tr>
                                    <td>{{ $program->code }}</td>
                                    <td>{{ $program->name }}</td>
                                    <td class="num">{{ $program->courses_count }}</td>
                                    <td class="actions">
                                        <div style="display:flex;align-items:center;justify-content:flex-end;gap:12px;white-space:nowrap;">
                                            <details class="pop program-edit-modal">
                                                <summary class="btn-link">Editar</summary>
                                                <div class="pop-panel">
                                                    <div class="edit-modal-header">
                                                        <h3 class="edit-modal-title">Editar programa</h3>
                                                        <button type="button"
                                                                class="edit-modal-close"
                                                                aria-label="Cerrar ventana"
                                                                title="Cerrar"
                                                                onclick="this.closest('details').open = false;">
                                                            &times;
                                                        </button>
                                                    </div>
                                                    <p class="edit-modal-description">
                                                        Modifica el nombre o el código del programa y guarda los cambios.
                                                    </p>
                                                    <form method="POST"
                                                          action="{{ route('admin.academic.programs.update', $program) }}">
                                                        @csrf
                                                        @method('PUT')
                                                        <div class="edit-fields">
                                                            <div class="field">
                                                                <label class="field-label" for="edit_program_name_{{ $program->id }}">Nombre del programa</label>
                                                                <input id="edit_program_name_{{ $program->id }}"
                                                                       name="program_name"
                                                                       value="{{ $program->name }}"
                                                                       maxlength="120" required>
                                                            </div>
                                                            <div class="field">
                                                                <label class="field-label" for="edit_program_code_{{ $program->id }}">Código</label>
                                                                <input id="edit_program_code_{{ $program->id }}"
                                                                       name="program_code"
                                                                       value="{{ $program->code }}"
                                                                       maxlength="20" required>
                                                            </div>
                                                        </div>
                                                        <div class="edit-modal-actions">
                                                            <button type="submit" class="edit-modal-save">
                                                                Guardar cambios
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </details>

                                            <form method="POST"
                                                  action="{{ route('admin.academic.programs.destroy', $program) }}"
                                                  style="margin:0;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-link"
                                                        data-confirm="¿Eliminar el programa {{ $program->name }}? Solo se podrá eliminar si no tiene unidades didácticas asociadas.">
                                                    Eliminar
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="muted text-center">
                                        Sin programas de estudios registrados.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Unidades didácticas y apertura de cursos --}}
        <div class="grid-2">

            {{-- Unidades didácticas --}}
            <div class="card" id="unidades" style="scroll-margin-top: 24px;">
                <div class="card-body">
                    <h2 class="card-title">Unidades didácticas</h2>

                    <div class="table-wrap">
                        <table class="table table-compact">
                            <thead>
                                <tr>
                                    <th>Código</th>
                                    <th>Unidad didáctica</th>
                                    <th>Programa</th>
                                    <th class="num">Horas</th>
                                    <th class="num">Créditos</th>
                                    <th class="actions">Acciones</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($courses as $course)
                                    <tr>
                                        <td>{{ $course->code }}</td>
                                        <td>{{ $course->name }}</td>
                                        <td class="muted">{{ $course->program->code }}</td>
                                        <td class="num">{{ $course->total_hours }}</td>
                                        <td class="num">{{ $course->credits }}</td>
                                        <td class="actions">
                                            <details class="pop course-edit-modal">
                                                <summary class="btn-link">Editar</summary>
                                                <div class="pop-panel">
                                                    <div class="edit-modal-header">
                                                        <h3 class="edit-modal-title">Editar unidad didáctica</h3>
                                                        <button type="button" class="edit-modal-close" aria-label="Cerrar ventana" title="Cerrar" onclick="this.closest('details').open = false;">&times;</button>
                                                    </div>
                                                    <p class="edit-modal-description">Modifica los datos de la unidad didáctica y guarda los cambios.</p>
                                                    <form method="POST" action="{{ route('admin.academic.courses.update', $course) }}">
                                                        @csrf
                                                        @method('PUT')
                                                        <div class="edit-fields">
                                                            <div class="field">
                                                                <label class="field-label" for="edit_course_program_{{ $course->id }}">Programa de estudios</label>
                                                                <select id="edit_course_program_{{ $course->id }}" name="program_id" required>
                                                                    @foreach ($programs as $program)
                                                                        <option value="{{ $program->id }}" @selected($course->program_id == $program->id)>
                                                                            {{ $program->name }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                            <div class="field">
                                                                <label class="field-label" for="edit_course_name_{{ $course->id }}">Nombre de la unidad didáctica</label>
                                                                <input id="edit_course_name_{{ $course->id }}" name="name" value="{{ $course->name }}" maxlength="120" required>
                                                            </div>
                                                            <div class="field">
                                                                <label class="field-label" for="edit_course_code_{{ $course->id }}">Código</label>
                                                                <input id="edit_course_code_{{ $course->id }}" name="code" value="{{ $course->code }}" maxlength="20" required>
                                                            </div>
                                                            <div class="form-grid">
                                                                <div class="field">
                                                                    <label class="field-label" for="edit_course_hours_{{ $course->id }}">Horas totales</label>
                                                                    <input id="edit_course_hours_{{ $course->id }}" name="total_hours" type="number" value="{{ $course->total_hours }}" min="1" max="65535" required>
                                                                </div>
                                                                <div class="field">
                                                                    <label class="field-label" for="edit_course_credits_{{ $course->id }}">Créditos</label>
                                                                    <input id="edit_course_credits_{{ $course->id }}" name="credits" type="number" value="{{ $course->credits }}" min="1" max="255" required>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="edit-modal-actions">
                                                            <button type="submit" class="edit-modal-save">Guardar cambios</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </details>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="muted text-center">
                                            Sin unidades registradas.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Registrar unidad didáctica --}}
                    <form method="POST"
                          action="{{ route('admin.academic.courses.store') }}"
                          class="mt-16">
                        @csrf

                        <h3 class="card-title-sm">Registrar unidad didáctica</h3>

                        <div class="field">
                            <label class="field-label" for="course_program">
                                Programa de estudios
                            </label>

                            <select id="course_program" name="program_id" class="select input-sm" required>
                                <option value="">Seleccione un programa</option>

                                @foreach ($programs as $program)
                                    <option value="{{ $program->id }}"
                                        @selected(old('program_id') == $program->id)>
                                        {{ $program->name }}
                                    </option>
                                @endforeach
                            </select>

                            @error('program_id')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="field">
                            <label class="field-label" for="course_name">
                                Nombre de la unidad didáctica
                            </label>

                            <input id="course_name"
                                   name="name"
                                   class="input input-sm"
                                   value="{{ old('name') }}"
                                   placeholder="Redes de computadoras"
                                   maxlength="120"
                                   required>

                            @error('name')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="field">
                            <label class="field-label" for="course_code">Código</label>

                            <input id="course_code"
                                   name="code"
                                   class="input input-sm"
                                   value="{{ old('code') }}"
                                   placeholder="RC-501"
                                   maxlength="20"
                                   required>

                            @error('code')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Horas y créditos --}}
                        <div class="form-grid">
                            <div class="field">
                                <label class="field-label" for="course_hours">
                                    Horas totales
                                </label>

                                <input id="course_hours"
                                       name="total_hours"
                                       type="number"
                                       class="input input-sm"
                                       value="{{ old('total_hours') }}"
                                       placeholder="120"
                                       min="1"
                                       max="65535"
                                       required>

                                @error('total_hours')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="field">
                                <label class="field-label" for="course_credits">
                                    Créditos
                                </label>

                                <input id="course_credits"
                                       name="credits"
                                       type="number"
                                       class="input input-sm"
                                       value="{{ old('credits') }}"
                                       placeholder="4"
                                       min="1"
                                       max="255"
                                       required>

                                @error('credits')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary btn-sm">
                            Registrar unidad didáctica
                        </button>
                    </form>
                </div>
            </div>

            {{-- Apertura de cursos --}}
            <div class="card" id="apertura-cursos" style="scroll-margin-top: 24px;">
                <div class="card-body">
                    <h2 class="card-title">Aperturar curso en un período</h2>

                    {{-- Mensajes de resultado: dentro de Aperturar curso --}}
                    @if (session('apertura_status'))
                        <div class="section-alert section-alert-success" role="status">
                            <span class="section-alert-icon" aria-hidden="true">✓</span>
                            <div>
                                <strong>Operación realizada</strong>
                                {{ session('apertura_status') }}
                            </div>
                        </div>
                    @endif

                    @if (session('apertura_error'))
                        <div class="section-alert section-alert-error" role="alert">
                            <span class="section-alert-icon" aria-hidden="true">!</span>
                            <div>
                                <strong>No se pudo aperturar el curso</strong>
                                {{ session('apertura_error') }}
                            </div>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.academic.offerings.store') }}">
                        @csrf

                        <div class="field">
                            <label class="field-label" for="offering_course">
                                Unidad didáctica
                            </label>

                            <select id="offering_course" name="course_id" class="select input-sm" required>
                                @foreach ($courses as $course)
                                    <option value="{{ $course->id }}"
                                        @selected(old('course_id') == $course->id)>
                                        {{ $course->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="field">
                            <label class="field-label" for="offering_period">Período</label>

                            <select id="offering_period" name="period_id" class="select input-sm" required>
                                @foreach ($periods as $period)
                                    <option value="{{ $period->id }}"
                                        @selected(old('period_id', $period->is_current ? $period->id : '') == $period->id)>
                                        {{ $period->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="field">
                            <label class="field-label" for="offering_teacher">Docente</label>

                            <select id="offering_teacher" name="teacher_id" class="select input-sm" required>
                                @foreach ($teachers as $teacher)
                                    <option value="{{ $teacher->id }}"
                                        @selected(old('teacher_id') == $teacher->id)>
                                        {{ $teacher->full_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-grid">
                            <div class="field">
                                <label class="field-label" for="offering_semester">Semestre</label>
                                <input id="offering_semester"
                                       name="semester"
                                       class="input input-sm"
                                       value="{{ old('semester', 'IV') }}"
                                       required>
                            </div>

                            <div class="field">
                                <label class="field-label" for="offering_section">Sección</label>
                                <input id="offering_section"
                                       name="section"
                                       class="input input-sm"
                                       value="{{ old('section', 'Única') }}"
                                       required>
                            </div>
                        </div>

                        <div class="field">
                            <label class="field-label" for="offering_turn">Turno</label>

                            <select id="offering_turn" name="turn" class="select input-sm" required>
                                <option value="Mañana" @selected(old('turn') == 'Mañana')>Mañana</option>
                                <option value="Tarde" @selected(old('turn') == 'Tarde')>Tarde</option>
                                <option value="Noche" @selected(old('turn', 'Noche') == 'Noche')>Noche</option>
                            </select>
                        </div>

                        <p class="hint">
                            Se crean automáticamente las evaluaciones 30 % / 40 % / 30 %.
                        </p>

                        <button type="submit" class="btn btn-primary btn-sm">
                            Aperturar curso
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Cursos abiertos --}}
        <div class="card" id="cursos-abiertos" style="scroll-margin-top:24px;">
            <div class="card-body">
                <h2 class="card-title">Cursos abiertos</h2>

                @if (session('offering_status'))
                    <div class="section-alert section-alert-success" role="status">
                        <span class="section-alert-icon" aria-hidden="true">✓</span>
                        <div><strong>Operación realizada</strong>{{ session('offering_status') }}</div>
                    </div>
                @endif
                @if (session('offering_error'))
                    <div class="section-alert section-alert-error" role="alert">
                        <span class="section-alert-icon" aria-hidden="true">!</span>
                        <div><strong>No se pudo completar la operación</strong>{{ session('offering_error') }}</div>
                    </div>
                @endif

                <div class="table-wrap">
                    <table class="table table-compact">
                        <thead>
                            <tr>
                                <th>Unidad didáctica</th><th>Período</th><th>Docente</th>
                                <th>Semestre</th><th>Sección</th><th>Turno</th>
                                <th class="num">Matriculados</th><th class="actions">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($offerings as $offering)
                                <tr>
                                    <td>{{ $offering->course->name }}</td>
                                    <td>{{ $offering->period->name }}</td>
                                    <td>{{ $offering->teacher->full_name }}</td>
                                    <td>{{ $offering->semester }}</td>
                                    <td>{{ $offering->section }}</td>
                                    <td>{{ $offering->turn }}</td>
                                    <td class="num">{{ $offering->enrolled_count }}</td>
                                    <td class="actions">
                                        <div class="offering-actions">
                                            <details class="pop offering-modal">
                                                <summary class="btn-link">Editar</summary>
                                                <div class="pop-panel">
                                                    <div class="edit-modal-header">
                                                        <h3 class="edit-modal-title">Editar curso abierto</h3>
                                                        <button type="button" class="edit-modal-close" aria-label="Cerrar" onclick="this.closest('details').open=false;">&times;</button>
                                                    </div>
                                                    <p class="edit-modal-description">Actualiza los datos de apertura. Los cambios se guardarán en el registro del curso.</p>
                                                    <form method="POST" action="{{ route('admin.academic.offerings.update', $offering) }}">
                                                        @csrf
                                                        @method('PUT')
                                                        <div class="edit-fields">
                                                            <div class="field">
                                                                <label class="field-label" for="edit_offering_course_{{ $offering->id }}">Unidad didáctica</label>
                                                                <select id="edit_offering_course_{{ $offering->id }}" name="course_id" required>
                                                                    @foreach ($courses as $course)
                                                                        <option value="{{ $course->id }}" @selected($offering->course_id == $course->id)>{{ $course->name }} — {{ $course->program->name }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                            <div class="field">
                                                                <label class="field-label" for="edit_offering_period_{{ $offering->id }}">Período</label>
                                                                <select id="edit_offering_period_{{ $offering->id }}" name="period_id" required>
                                                                    @foreach ($periods as $period)
                                                                        <option value="{{ $period->id }}" @selected($offering->period_id == $period->id)>{{ $period->name }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                            <div class="field">
                                                                <label class="field-label" for="edit_offering_teacher_{{ $offering->id }}">Docente</label>
                                                                <select id="edit_offering_teacher_{{ $offering->id }}" name="teacher_id" required>
                                                                    @foreach ($teachers as $teacher)
                                                                        <option value="{{ $teacher->id }}" @selected($offering->teacher_id == $teacher->id)>{{ $teacher->full_name }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                            <div class="field">
                                                                <label class="field-label" for="edit_offering_semester_{{ $offering->id }}">Semestre</label>
                                                                <input class="input input-sm" id="edit_offering_semester_{{ $offering->id }}" name="semester" value="{{ $offering->semester }}" required>
                                                            </div>
                                                            <div class="field">
                                                                <label class="field-label" for="edit_offering_section_{{ $offering->id }}">Sección</label>
                                                                <input class="input input-sm" id="edit_offering_section_{{ $offering->id }}" name="section" value="{{ $offering->section }}" required>
                                                            </div>
                                                            <div class="field">
                                                                <label class="field-label" for="edit_offering_turn_{{ $offering->id }}">Turno</label>
                                                                <select id="edit_offering_turn_{{ $offering->id }}" name="turn" required>
                                                                    @foreach (['Mañana', 'Tarde', 'Noche'] as $turn)
                                                                        <option value="{{ $turn }}" @selected($offering->turn == $turn)>{{ $turn }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="edit-modal-actions">
                                                            <button type="button" class="btn btn-secondary btn-sm" onclick="this.closest('details').open=false;">Cancelar</button>
                                                            <button type="submit" class="btn btn-primary btn-sm">Guardar cambios</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </details>

                                            @if ((int) $offering->enrolled_count === 0)
                                                <form method="POST"
                                                      action="{{ route('admin.academic.offerings.destroy', $offering) }}"
                                                      onsubmit="return confirm('¿Estás seguro de eliminar esta apertura de curso? Esta acción no se puede deshacer.');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn-link text-danger">
                                                        Eliminar
                                                    </button>
                                                </form>
                                            @else
                                                <button type="button"
                                                        class="btn-link text-muted"
                                                        disabled
                                                        title="No se puede eliminar porque tiene estudiantes matriculados.">
                                                    Eliminar
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="8" class="muted text-center">Aún no hay cursos aperturados.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Matrículas --}}
        <div class="card" id="matriculas" style="scroll-margin-top: 24px;">
            <div class="card-body">
                <h2 class="card-title">Matrículas</h2>

                {{-- Mensajes de resultado de matrículas: siempre dentro de esta sección --}}
                @if (session('enrollment_status'))
                    <div class="section-alert section-alert-success" role="status">
                        <span class="section-alert-icon" aria-hidden="true">✓</span>
                        <div>
                            <strong>Operación realizada</strong>
                            {{ session('enrollment_status') }}
                        </div>
                    </div>
                @endif

                @error('enrollment')
                    <div class="section-alert section-alert-error" role="alert">
                        <span class="section-alert-icon" aria-hidden="true">!</span>
                        <div>
                            <strong>No se pudo registrar la matrícula</strong>
                            {{ $message }}
                        </div>
                    </div>
                @enderror

                <form method="POST"
                      action="{{ route('admin.academic.enrollments.store') }}"
                      class="filters-inline mb-16">
                    @csrf

                    <div class="field">
                        <label class="field-label" for="enroll_offering">Curso</label>

                        <select id="enroll_offering"
                                name="course_offering_id"
                                class="select input-sm"
                                required>
                            @foreach ($offerings as $offering)
                                <option value="{{ $offering->id }}"
                                    @selected(old('course_offering_id') == $offering->id)>
                                    {{ $offering->label }}
                                </option>
                            @endforeach
                        </select>

                        @error('course_offering_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="field">
                        <label class="field-label" for="enroll_student">Estudiante</label>

                        <select id="enroll_student"
                                name="student_id"
                                class="select input-sm"
                                required>
                            @foreach ($students as $student)
                                <option value="{{ $student->id }}"
                                    @selected(old('student_id') == $student->id)>
                                    {{ $student->academic_identifier }} · {{ $student->full_name }}
                                </option>
                            @endforeach
                        </select>

                        @error('student_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-secondary btn-sm">
                        Matricular
                    </button>
                </form>

                <div class="table-wrap">
                    <table class="table table-compact">
                        <thead>
                            <tr>
                                <th>Código</th>
                                <th>Estudiante</th>
                                <th>Curso</th>
                                <th>Estado</th>
                                <th class="actions">Acciones</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($enrollments as $enrollment)
                                <tr>
                                    <td>{{ $enrollment->student->academic_identifier }}</td>
                                    <td>{{ $enrollment->student->full_name }}</td>
                                    <td>{{ $enrollment->offering->course->name }}</td>
                                    <td>{{ ucfirst($enrollment->status) }}</td>
                                    <td class="actions">
                                        <div style="display: flex; align-items: center; justify-content: flex-end; gap: 14px; white-space: nowrap; padding-right: 8px;">
                                        <details class="pop enrollment-edit-modal">
                                            <summary class="btn-link">Editar</summary>

                                            <div class="pop-panel">
                                                <div class="edit-modal-header">
                                                    <h3 class="edit-modal-title">Editar matrícula</h3>
                                                    <button type="button"
                                                            class="edit-modal-close"
                                                            aria-label="Cerrar ventana"
                                                            title="Cerrar"
                                                            onclick="this.closest('details').open = false;">
                                                        &times;
                                                    </button>
                                                </div>
                                                <p class="edit-modal-description">Modifica el curso o el estudiante y guarda los cambios.</p>
                                                <form method="POST"
                                                      action="{{ route('admin.academic.enrollments.update', $enrollment) }}">
                                                    @csrf
                                                    @method('PUT')

                                                    <div class="edit-fields">
                                                        <div class="field">
                                                            <label class="field-label"
                                                                   for="edit_offering_{{ $enrollment->id }}">
                                                                Curso
                                                            </label>

                                                            <select id="edit_offering_{{ $enrollment->id }}"
                                                                    name="course_offering_id"
                                                                    class="select input-sm"
                                                                    required>
                                                                @foreach ($offerings as $offering)
                                                                    <option value="{{ $offering->id }}"
                                                                        @selected(old('course_offering_id', $enrollment->course_offering_id) == $offering->id)>
                                                                        {{ $offering->label }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>

                                                        <div class="field">
                                                            <label class="field-label"
                                                                   for="edit_student_{{ $enrollment->id }}">
                                                                Estudiante
                                                            </label>

                                                            <select id="edit_student_{{ $enrollment->id }}"
                                                                    name="student_id"
                                                                    class="select input-sm"
                                                                    required>
                                                                @foreach ($students as $student)
                                                                    <option value="{{ $student->id }}"
                                                                        @selected(old('student_id', $enrollment->student_id) == $student->id)>
                                                                        {{ $student->academic_identifier }} · {{ $student->full_name }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="edit-modal-actions">
                                                        <button type="submit" class="edit-modal-save">
                                                            Guardar cambios
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </details>

                                        <form method="POST"
                                              action="{{ route('admin.academic.enrollments.destroy', $enrollment) }}"
                                              style="margin: 0;">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn-link"
                                                    data-confirm="¿Retirar la matrícula de {{ $enrollment->student->full_name }}?">
                                                Retirar
                                            </button>
                                        </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="muted text-center">
                                        Sin matrículas registradas.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
<script>
(() => {
    // Permite mover el modal desde cualquier zona libre, excepto controles interactivos.
    document.querySelectorAll('#matriculas .enrollment-edit-modal, #programas .program-edit-modal, #unidades .course-edit-modal, #cursos-abiertos .offering-modal').forEach((details) => {
        const panel = details.querySelector(':scope > .pop-panel');
        if (!panel || details.dataset.dragReady === '1') return;
        details.dataset.dragReady = '1';

        let dragging = false;
        let startX = 0;
        let startY = 0;
        let startLeft = 0;
        let startTop = 0;

        details.addEventListener('toggle', () => {
            if (!details.open) {
                dragging = false;
                panel.classList.remove('is-dragging');
                return;
            }
            // Centra el modal cada vez que se abre.
            panel.style.left = '50%';
            panel.style.top = '50%';
            panel.style.transform = 'translate(-50%, -50%)';
        });

        panel.addEventListener('pointerdown', (event) => {
            if (!details.open || event.button !== 0) return;

            // No iniciar el arrastre al usar selects, botones u otros controles.
            if (event.target.closest('select, option, input, textarea, button, a, [contenteditable="true"]')) return;

            const rect = panel.getBoundingClientRect();
            dragging = true;
            startX = event.clientX;
            startY = event.clientY;
            startLeft = rect.left;
            startTop = rect.top;
            panel.style.left = `${rect.left}px`;
            panel.style.top = `${rect.top}px`;
            panel.style.transform = 'none';
            panel.classList.add('is-dragging');
            panel.setPointerCapture(event.pointerId);
            event.preventDefault();
        });

        panel.addEventListener('pointermove', (event) => {
            if (!dragging) return;
            const rect = panel.getBoundingClientRect();
            const maxLeft = Math.max(0, window.innerWidth - rect.width);
            const maxTop = Math.max(0, window.innerHeight - rect.height);
            const nextLeft = Math.min(maxLeft, Math.max(0, startLeft + event.clientX - startX));
            const nextTop = Math.min(maxTop, Math.max(0, startTop + event.clientY - startY));
            panel.style.left = `${nextLeft}px`;
            panel.style.top = `${nextTop}px`;
        });

        const stopDragging = () => {
            dragging = false;
            panel.classList.remove('is-dragging');
        };
        panel.addEventListener('pointerup', stopDragging);
        panel.addEventListener('pointercancel', stopDragging);
        window.addEventListener('resize', () => {
            if (!details.open) return;
            const rect = panel.getBoundingClientRect();
            panel.style.left = `${Math.min(Math.max(0, rect.left), Math.max(0, window.innerWidth - rect.width))}px`;
            panel.style.top = `${Math.min(Math.max(0, rect.top), Math.max(0, window.innerHeight - rect.height))}px`;
            panel.style.transform = 'none';
        });
    });

    // Mantener el aviso dentro de su sección, igual que en Matrículas.
    // Los controladores devuelven el hash de la sección correspondiente.
    const mantenerSeccionVisible = () => {
        const id = window.location.hash.slice(1);
        if (!id) return;
        const seccion = document.getElementById(id);
        if (!seccion || !seccion.querySelector('.section-alert')) return;
        seccion.scrollIntoView({ behavior: 'auto', block: 'start' });
    };

    if (['#programas', '#apertura-cursos', '#cursos-abiertos', '#matriculas'].includes(window.location.hash)) {
        window.addEventListener('load', () => {
            requestAnimationFrame(() => requestAnimationFrame(mantenerSeccionVisible));
            setTimeout(mantenerSeccionVisible, 250);
        }, { once: true });
    }
})();
</script>

    @include('admin.academic.completion')
@endsection
