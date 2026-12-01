<style>
    .period-editor-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, 1.35fr);
        grid-template-areas: "details schedule" "billing schedule";
        grid-template-rows: auto 1fr;
        gap: 1rem;
        align-items: start;
        min-width: 0;
    }
    .period-editor-details { grid-area: details; }
    .period-editor-billing { grid-area: billing; }
    .period-editor-schedule { grid-area: schedule; min-width: 0; }
    .period-editor-card,
    .period-workspace .period-form-panel {
        border: 1px solid #e1e9dc;
        border-radius: 1rem;
        background: #fff;
        box-shadow: 0 3px 12px rgba(33, 52, 29, .05);
    }
    .period-editor-card { padding: 1.15rem; min-width: 0; }
    .period-editor-heading {
        display: flex;
        align-items: center;
        gap: .65rem;
        margin: 0 0 1rem;
        color: #263b25;
        font-size: 1.05rem;
        font-weight: 700;
    }
    .period-editor-heading i,
    .period-workspace .period-form-panel__header i {
        display: grid;
        place-items: center;
        width: 2.25rem;
        height: 2.25rem;
        border-radius: .65rem;
        background: #eaf3e3;
        color: #477a32;
        font-size: 1.1rem;
    }
    .period-workspace .period-form-panel__header {
        color: #263b25;
        background: #fff;
        border-bottom: 1px solid #e8eee3;
    }
    .period-workspace .period-form-panel__header h5 { font-size: 1.05rem; }
    .period-workspace .billing-card { border: 0; box-shadow: none; background: none; }
    .period-workspace .form-label { font-size: .875rem; font-weight: 600; }
    .period-workspace .form-control,
    .period-workspace .form-select { border-radius: .55rem; }
    .period-workspace .input-group > .form-select { border-radius: .55rem 0 0 .55rem; }
    .period-plan-fieldset { min-width: 0; }
    .period-plan-options { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .5rem; }
    .period-plan-option {
        display: flex;
        align-items: center;
        gap: .45rem;
        padding: .55rem .65rem;
        border: 1px solid #dce8d3;
        border-radius: .65rem;
    }
    .period-plan-option:has(input:checked) { background: #eef7e8; border-color: #64994c; }
    .period-plan-option input { margin: 0; flex-shrink: 0; }
    .period-plan-option label { cursor: pointer; }
    .period-editor-actions {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-end;
        gap: .5rem;
        margin-top: 1rem;
        padding: .85rem 0;
        border-top: 1px solid #e1e9dc;
    }
    @media (max-width: 991.98px) {
        .period-editor-grid {
            grid-template-columns: minmax(0, 1fr);
            grid-template-areas: "details" "schedule" "billing";
            grid-template-rows: auto;
        }
    }
    .period-workspace .period-schedule-table { min-width: 0; }
    .period-form-panel {
        border: 0;
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 6px 22px rgba(33, 52, 29, .10);
        overflow: hidden;
    }
    .period-form-panel__header {
        display: flex;
        align-items: center;
        gap: .75rem;
        padding: 1rem 1.25rem;
        color: #fff;
        background: linear-gradient(135deg, #659a20, #8ec500);
    }
    .period-form-panel__header i { font-size: 1.35rem; }
    .period-form-panel__header h5 { margin: 0; font-weight: 700; }
    .period-form-panel__body { padding: 1rem 1.25rem 1.25rem; }
    .period-schedule-table { margin-bottom: .5rem; }
    .period-schedule-table thead th {
        border: 0;
        color: #506047;
        background: #eef5e7;
        font-size: .76rem;
        letter-spacing: .04em;
        text-transform: uppercase;
    }
    .period-schedule-table tbody tr { border-bottom: 1px solid #edf0eb; }
    .period-schedule-table tbody tr:last-child { border-bottom: 0; }
    .period-schedule-table td { padding: .65rem .5rem; }
    .period-schedule-table .day-name { font-weight: 600; text-transform: capitalize; }
    .period-schedule-table--edit thead {
        border-color: #dce8d3;
    }
    .period-schedule-table--edit thead th {
        background: #f4f8f0;
        padding: .65rem .75rem;
    }
    .period-schedule-table--edit tbody td {
        border: 0;
        padding: .65rem .75rem;
    }
    .schedule-date {
        color: #53634c;
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
    }
    .period-schedule-table .schedule-totals > tr > * {
        padding: .75rem;
        border: 0;
        border-top: 1px solid #dce8d3;
        background: #f4f8f0;
        color: #365b2a;
        white-space: nowrap;
    }
    .schedule-totals span {
        font-weight: 700;
        font-variant-numeric: tabular-nums;
    }
    .period-schedule-table .schedule-date-input {
        width: auto;
        max-width: 100%;
        color: #53634c;
        background-color: #f8faf6;
        border-color: #dce8d3;
        font-variant-numeric: tabular-nums;
    }
    .schedule-stepper {
        display: flex;
        align-items: center;
        width: max-content;
        margin-inline-start: auto;
        padding: .2rem;
        border-radius: .85rem;
        background: #eef5e7;
    }
    .schedule-stepper .menu-step {
        display: grid;
        place-items: center;
        width: 2.25rem;
        height: 2.25rem;
        padding: 0;
        border: 0;
        border-radius: .65rem;
        background: #fff;
        color: #365b2a;
        font-size: 1.15rem;
        line-height: 1;
    }
    .schedule-stepper .menu-step:hover:not(:disabled) { background: #dbeacd; }
    .schedule-stepper .menu-step:focus-visible { outline: 2px solid #477a32; }
    .schedule-stepper .menu-step:disabled { opacity: .55; }
    .schedule-stepper .day-qty {
        width: 2.75rem;
        padding: 0;
        border: 0;
        background: transparent;
        color: #243b20;
        font-weight: 700;
        text-align: center;
        appearance: textfield;
    }
    .schedule-stepper .day-qty::-webkit-inner-spin-button,
    .schedule-stepper .day-qty::-webkit-outer-spin-button { appearance: none; }
    .billing-toggle { border-radius: 10px; font-weight: 600; }
    .billing-card {
        border: 1px solid #dce8d3;
        border-radius: 14px;
        background: linear-gradient(180deg, #fbfdf9, #f3f8ef);
        box-shadow: 0 5px 16px rgba(56, 86, 45, .08);
    }
    .billing-card__title {
        display: flex;
        align-items: center;
        gap: .55rem;
        margin-bottom: 1rem;
        color: #477a32;
        font-weight: 700;
    }
    .billing-card label { color: #53634c; font-size: .82rem; font-weight: 600; }
    .billing-card .form-control {
        border-color: #cddac5;
        background-color: #fff;
        font-weight: 600;
    }
    .billing-card .form-control:focus {
        border-color: #8ec500;
        box-shadow: 0 0 0 .2rem rgba(142, 197, 0, .16);
    }
    .billing-card #valtotalprice { color: #477a32; font-size: 1.15rem; }
    @media (max-width: 767.98px) {
        .period-form-panel__body { padding: .75rem; }
        .period-schedule-table { min-width: 500px; }
        .period-schedule-table--edit { min-width: 0; }
    }
</style>
