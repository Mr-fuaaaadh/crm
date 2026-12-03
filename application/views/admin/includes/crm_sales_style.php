<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<style>
#wrapper.crm-sales{background:#f5f7fa;min-height:100vh}
.crm-sales .content{padding-top:24px}
.crm-sales .panel_s{background:#fff;border:1px solid #e0e5eb;border-radius:6px;box-shadow:none}
.crm-sales .panel_s>.panel-body{padding:18px}
.crm-sales .btn,#sales_item_modal .btn{border-radius:6px;font-weight:600}
.crm-sales .btn-primary,#sales_item_modal .btn-primary{background:#087f68;border-color:#087f68;color:#fff}
.crm-sales .btn-primary:hover,#sales_item_modal .btn-primary:hover{background:#066653;border-color:#066653}
.crm-sales .content h4.tw-text-xl{font-size:23px;font-weight:650;letter-spacing:-.5px;color:#253142}
.crm-sales :is(.table-estimates,.table-invoices,.table-payments,.table-credit-notes,.table-subscriptions,.table-expenses,.table-expenses-categories,.table-contracts,.table-contract-types,.table-projects,.table-tasks,.table-invoice-items)>thead>tr>th{background:#f1f5f9;color:#475569;font-size:11px;font-weight:600;padding:9px 10px;white-space:nowrap;border-bottom:1px solid #dce3ea}
.crm-sales :is(.table-estimates,.table-invoices,.table-payments,.table-credit-notes,.table-subscriptions,.table-expenses,.table-expenses-categories,.table-contracts,.table-contract-types,.table-projects,.table-tasks,.table-invoice-items)>tbody>tr>td{height:40px;padding:7px 10px;font-size:12px;line-height:1.4;vertical-align:middle!important;border-color:#e8ecf0}
.crm-sales :is(.table-estimates,.table-invoices,.table-payments,.table-credit-notes,.table-subscriptions,.table-expenses,.table-expenses-categories,.table-contracts,.table-contract-types,.table-projects,.table-tasks,.table-invoice-items)>tbody>tr:hover>td{background:#f6f8fa}
.crm-sales :is(.table-estimates,.table-invoices,.table-payments,.table-credit-notes,.table-subscriptions,.table-expenses,.table-expenses-categories,.table-contracts,.table-contract-types,.table-projects,.table-tasks,.table-invoice-items)>:is(thead,tbody)>tr>:is(th,td):first-child{padding-inline-start:18px!important}
.crm-sales :is(.table-estimates,.table-invoices,.table-payments,.table-credit-notes,.table-subscriptions,.table-expenses,.table-expenses-categories,.table-contracts,.table-contract-types,.table-projects,.table-tasks,.table-invoice-items)>:is(thead,tbody)>tr>:is(th,td):last-child{padding-inline-end:18px!important}
.crm-sales :is(.table-estimates,.table-invoices,.table-payments,.table-credit-notes,.table-subscriptions,.table-expenses,.table-expenses-categories,.table-contracts,.table-contract-types,.table-projects,.table-tasks)>tbody>tr>td:first-child>a{white-space:nowrap;word-break:normal;color:#344b5b;font-weight:600;font-variant-numeric:tabular-nums}
.crm-sales :is(.table-estimates,.table-invoices,.table-payments,.table-credit-notes,.table-subscriptions,.table-expenses,.table-expenses-categories,.table-contracts,.table-contract-types,.table-projects,.table-tasks,.table-invoice-items) .row-options{display:none;margin:3px 0 0;height:auto;min-height:0;font-size:10px;line-height:1.3}
.crm-sales :is(.table-estimates,.table-invoices,.table-payments,.table-credit-notes,.table-subscriptions,.table-expenses,.table-expenses-categories,.table-contracts,.table-contract-types,.table-projects,.table-tasks,.table-invoice-items) tr:hover .row-options,.crm-sales :is(.table-estimates,.table-invoices,.table-payments,.table-credit-notes,.table-subscriptions,.table-expenses,.table-expenses-categories,.table-contracts,.table-contract-types,.table-projects,.table-tasks,.table-invoice-items) tr:focus-within .row-options{display:block;visibility:visible;opacity:1}
.crm-sales .form-group,#sales_item_modal .form-group{margin-bottom:16px}
.crm-sales .form-group label,#sales_item_modal .form-group label{font-size:12px;font-weight:600;color:#344256;margin-bottom:7px}
.crm-sales .form-control,.crm-sales .bootstrap-select>.btn,#sales_item_modal .form-control,#sales_item_modal .bootstrap-select>.btn{border-color:#d6dfe7;border-radius:6px;box-shadow:none;min-height:38px}
.crm-sales .form-control:focus,#sales_item_modal .form-control:focus{border-color:#087f68;box-shadow:0 0 0 2px #087f6820}
.crm-sales .nav-tabs>li>a{font-weight:600}
.crm-sales .nav-tabs>li.active>a{color:#087f68;border-bottom-color:#087f68}
.crm-sales .quick-top-stats>div{gap:12px}
.crm-sales .quick-top-stats button{background:#fff;border:1px solid #e0e5eb;border-radius:6px;box-shadow:none;padding:13px 14px;min-height:105px}
.crm-sales .quick-top-stats button:hover{background:#f8fafb}
.crm-sales .quick-top-stats button>div:first-child{flex-wrap:wrap;gap:4px}
.crm-sales .quick-top-stats button>div:first-child>span:first-child{font-size:11px;font-weight:500;color:#64748b!important}
.crm-sales .quick-top-stats button .tw-font-semibold{font-size:23px;color:#253142;font-weight:600;letter-spacing:-.5px;font-variant-numeric:tabular-nums}
.crm-sales .crm-sales-track{height:5px;background:#edf1f4;border-radius:2px;overflow:hidden;margin-top:8px}
.crm-sales .crm-sales-track>i{display:block;height:100%;background:#8296a7;border-radius:2px}
.crm-sales .modal-content,#sales_item_modal .modal-content{border-radius:8px}
.crm-sales .modal-header,.crm-sales .modal-footer,#sales_item_modal .modal-header,#sales_item_modal .modal-footer{background:#f6f8fa}
@media(hover:none){.crm-sales :is(.table-estimates,.table-invoices,.table-payments,.table-credit-notes,.table-subscriptions,.table-expenses,.table-expenses-categories,.table-contracts,.table-contract-types,.table-projects,.table-tasks,.table-invoice-items) .row-options{display:block}}
@media(max-width:767px){.crm-sales .panel_s>.panel-body{padding:12px}.crm-sales .quick-top-stats>div{gap:8px}}
.crm-sales .crm-subscription-summary{display:grid;grid-template-columns:repeat(auto-fit,minmax(125px,1fr));gap:12px;margin-bottom:18px}
.crm-sales .crm-subscription-stat{background:#fff;border:1px solid #e0e5eb;border-radius:6px;padding:13px 14px;min-height:105px}
.crm-sales .crm-subscription-stat-label{font-size:11px;color:#64748b;font-weight:500}
.crm-sales .crm-subscription-stat-count{font-size:24px;color:#253142;font-weight:600;letter-spacing:-.5px;font-variant-numeric:tabular-nums;margin:4px 0}
.crm-sales .crm-subscription-stat small{font-size:10px;color:#64748b}
.crm-sales .crm-subscription-stat[data-status="active"] .crm-sales-track>i{background:#5b9b87}
@media(max-width:767px){.crm-sales .crm-subscription-summary{grid-template-columns:repeat(2,minmax(0,1fr));gap:8px}}
.crm-sales .crm-expense-summary{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:12px;margin-top:10px}
.crm-sales .crm-expense-stat{background:#fff;border:1px solid #e0e5eb;border-radius:6px;padding:13px 14px;min-height:90px;box-shadow:none}
.crm-sales .crm-expense-stat dt{font-size:11px;font-weight:500;color:#64748b}
.crm-sales .crm-expense-stat dd{margin-top:7px}
.crm-sales .crm-expense-stat dd>div{font-size:clamp(15px,1.5vw,23px);font-weight:600;color:#253142;letter-spacing:-.4px;overflow-wrap:anywhere;font-variant-numeric:tabular-nums}
.crm-sales #expense-form .crm-expense-amount{background:#f8fafb;border:1px solid #e0e5eb;border-radius:6px;box-shadow:none;padding:16px;margin:16px 0}
.crm-sales #expense-form #dropzoneDragArea{border:1px dashed #cbd5e1;border-radius:6px;background:#fff}
.crm-sales #expenses_total .simple-bootstrap-select .btn{min-height:24px}
@media(max-width:1100px){.crm-sales .crm-expense-summary{grid-template-columns:repeat(3,minmax(0,1fr))}}
@media(max-width:600px){.crm-sales .crm-expense-summary{grid-template-columns:repeat(2,minmax(0,1fr));gap:8px}}
.crm-sales .crm-contract-summary{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:12px}
.crm-sales .crm-contract-stat{display:flex;flex-direction:column;align-items:flex-start;gap:5px;background:#fff;border:1px solid #e0e5eb;border-radius:6px;padding:13px 14px;min-height:90px}
.crm-sales .crm-contract-stat>span:first-child{font-size:24px;font-weight:600;color:#253142;line-height:1.3;font-variant-numeric:tabular-nums}
.crm-sales .crm-contract-stat>span:last-child{order:-1;font-size:11px;font-weight:500;color:#64748b}
.crm-sales .crm-contract-chart{height:220px;position:relative}
.crm-sales .crm-contract-chart-heading{font-size:14px;font-weight:600;color:#344256;margin:0 0 16px}
.crm-sales .crm-contract-detail .nav-tabs-segmented{background:#fff;border:1px solid #e0e5eb;border-radius:6px;padding:4px}
.crm-sales .crm-contract-detail .nav-tabs-segmented>li>a{font-size:12px;padding:10px 12px;border-radius:4px}
.crm-sales .crm-contract-detail .nav-tabs-segmented>li.active>a{background:#e5f4ef;color:#087f68}
.crm-sales #contract-form .crm-contract-fields{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:0 20px}
.crm-sales #contract-form .crm-contract-fields>.row{grid-column:1/-1}
.crm-sales #contract-form .crm-contract-fields>.form-group:has(textarea),.crm-sales #contract-form .crm-contract-fields>.form-group:has(#subject){grid-column:1/-1}
.crm-sales #contract-form .crm-contract-save{border-top:1px solid #e0e5eb;padding-top:16px;margin-top:12px}
.crm-sales #tab_content .tc-content{padding:20px;min-height:180px!important;border-color:#dce4eb!important;border-radius:6px!important}
@media(max-width:1100px){.crm-sales .crm-contract-summary{grid-template-columns:repeat(3,minmax(0,1fr))}}
@media(max-width:767px){.crm-sales .crm-contract-summary{grid-template-columns:repeat(2,minmax(0,1fr));gap:8px}.crm-sales #contract-form .crm-contract-fields{grid-template-columns:minmax(0,1fr)}}
.crm-sales .crm-project-stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(125px,1fr));gap:12px;margin:0 0 18px}
.crm-sales .crm-project-stat{display:flex;flex-direction:column;gap:5px;background:#fff;border:1px solid #e0e5eb;border-radius:6px;padding:13px 14px;min-height:100px;color:#253142;text-decoration:none}
.crm-sales .crm-project-stat:hover,.crm-sales .crm-project-stat:focus{border-color:#8296a7;background:#f8fafb}
.crm-sales .crm-project-stat-label{font-size:11px;color:#64748b}
.crm-sales .crm-project-stat-count{font-size:24px;font-weight:600;font-variant-numeric:tabular-nums}
.crm-sales .crm-project-full{width:100%;max-width:none;margin:0}
.crm-sales .crm-project-full>.panel_s>.panel-body{padding:24px}
.crm-sales .crm-project-form-pair{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:24px}
.crm-sales .crm-project-progress-settings{background:#f8fafb;border:1px solid #e0e5eb;border-radius:6px;padding:16px;margin-bottom:20px}
.crm-sales .crm-project-workspace .project-menu-panel{background:#fff;border:1px solid #e0e5eb;border-radius:6px;padding:4px 0}
.crm-sales .project-tabs>li>a{font-size:12px;padding:11px 12px;border-radius:4px}
.crm-sales .project-tabs>li.active>a{background:#e5f4ef;color:#087f68}
.crm-sales .crm-project-header{background:#fff;border:1px solid #e0e5eb;border-radius:6px;padding:16px}
.crm-sales .crm-project-workspace .table>thead>tr>th{background:#f1f5f9;font-size:11px;color:#475569;padding:9px 10px}
.crm-sales .crm-project-workspace .table>tbody>tr>td{font-size:12px;padding:7px 10px;vertical-align:middle;border-color:#e8ecf0}
.crm-sales .crm-project-workspace .table>:is(thead,tbody)>tr>:is(th,td):first-child{padding-inline-start:18px}
.crm-sales .crm-project-workspace .table>:is(thead,tbody)>tr>:is(th,td):last-child{padding-inline-end:18px}
.crm-sales .crm-project-overview-progress{background:#fff;border:1px solid #e0e5eb;border-radius:6px;padding:16px;margin-bottom:16px}
.crm-sales .crm-project-overview-progress .progress{margin:8px 0 0;height:7px}
.crm-sales .crm-project-workspace .project-progress-bars>div{border-radius:6px}
.crm-sales .crm-project-workspace .progress-bar-success{background:#5b9b87}
.crm-sales .crm-project-gantt #gantt{background:#fff;border:1px solid #e0e5eb;border-radius:6px;overflow:auto}
.crm-sales .crm-project-gantt #ganttFiltersForm{background:#fff;border:1px solid #e0e5eb;border-radius:6px;padding:16px}
@media(max-width:767px){.crm-sales .crm-project-form-pair{grid-template-columns:minmax(0,1fr);gap:0}.crm-sales .crm-project-full>.panel_s>.panel-body{padding:14px}.crm-sales .crm-project-stats{grid-template-columns:repeat(2,minmax(0,1fr));gap:8px}}
.crm-sales .table-projects .crm-project-table-progress{min-width:76px;font-variant-numeric:tabular-nums}
.crm-sales .table-projects .crm-project-table-progress .crm-sales-track{margin-top:4px;height:4px}
.crm-sales .table-projects .crm-project-table-progress .crm-sales-track>i{background:#5b9b87}
.crm-sales .table-projects>tbody>tr>td{white-space:nowrap}
.crm-sales .table-projects>tbody>tr>td:nth-child(2){white-space:normal;min-width:145px}
.crm-sales .crm-task-summary{display:grid;grid-template-columns:repeat(auto-fit,minmax(135px,1fr));gap:12px}
.crm-sales .crm-task-stat{background:#fff;border:1px solid #e0e5eb;border-radius:6px;padding:13px 14px;min-height:105px;text-align:start}
.crm-sales .crm-task-stat:hover{background:#f8fafb;border-color:#8296a7}
.crm-sales .crm-task-stat-label{display:block;font-size:11px;color:#64748b}
.crm-sales .crm-task-stat-count{display:block;font-size:24px;font-weight:600;color:#253142}
.crm-sales .table-tasks .main-tasks-table-href-name{font-size:12px;color:#344b5b}
.crm-sales .table-tasks .task-table-related{font-size:11px;color:#64748b}
.crm-sales .table-tasks .checkbox{margin:0}
.crm-sales .tasks-overview th{background:#f1f5f9;font-size:11px;padding:9px 10px}
.crm-sales .tasks-overview td{font-size:12px;padding:7px 10px;vertical-align:middle}
.crm-sales .tasks-kanban .panel-heading{background:#f1f5f9!important;color:#344256!important;border-color:#e0e5eb!important}
.crm-sales .crm-task-kanban-card{border:1px solid #e0e5eb;border-radius:6px;box-shadow:none;background:#fff;margin-bottom:10px}
.crm-sales .crm-task-kanban-card>.panel-body{padding:12px}
@media(max-width:767px){.crm-sales .crm-task-summary{grid-template-columns:repeat(2,minmax(0,1fr));gap:8px}}
.crm-sales .crm-ticket-summary{display:grid;grid-template-columns:repeat(auto-fit,minmax(130px,1fr));gap:12px;margin-bottom:18px}
.crm-sales .crm-ticket-stat{display:flex;flex-direction:column;gap:6px;background:#fff;border:1px solid #e0e5eb;border-radius:6px;padding:14px;min-height:100px;text-decoration:none}
.crm-sales .crm-ticket-stat:hover{background:#f8fafb;border-color:#8296a7}
.crm-sales .crm-ticket-stat-label{font-size:12px;color:#64748b}
.crm-sales .crm-ticket-stat-count{font-size:24px;font-weight:600;color:#253142;font-variant-numeric:tabular-nums}
.crm-sales.crm-support .table>thead>tr>th{background:#f1f5f9;color:#475569;font-size:11px;padding:9px 10px;white-space:nowrap}
.crm-sales.crm-support .table>tbody>tr>td{height:40px;padding:7px 10px;font-size:12px;vertical-align:middle;border-color:#e8ecf0}
.crm-sales.crm-support .table>:is(thead,tbody)>tr>:is(th,td):first-child{padding-inline-start:18px}
.crm-sales.crm-support .table>:is(thead,tbody)>tr>:is(th,td):last-child{padding-inline-end:18px}
.crm-sales .table-tickets .row-options{font-size:10px;line-height:1.3}
.crm-sales .table-tickets .checkbox{margin:0}
.crm-sales .crm-ticket-header{background:#fff!important;border-bottom:1px solid #e0e5eb}
.crm-sales .crm-ticket-conversation{min-width:0}
.crm-sales .crm-ticket-sidebar{background:#fff;border-inline-start:1px solid #e0e5eb;min-width:0}
.crm-sales .ticket-thread{background:#fff;border-radius:6px;line-height:1.65}
.crm-sales .ticket-thread.client-reply{background:#f8fafb}
.crm-sales #addreply .tox,.crm-sales #new_ticket_form .tox{border-radius:6px;border-color:#d6dfe7}
.crm-sales #new_ticket_form .panel-body{padding:24px}
.crm-sales .crm-ticket-full{width:100%;max-width:none;margin:0}
@media(max-width:767px){.crm-sales .crm-ticket-summary{grid-template-columns:repeat(2,minmax(0,1fr));gap:8px}.crm-sales #new_ticket_form .panel-body{padding:14px}.crm-sales .crm-ticket-sidebar{border-inline-start:0}}
.crm-sales .crm-lead-summary{display:grid;grid-template-columns:repeat(auto-fit,minmax(130px,1fr));gap:12px}
.crm-sales .crm-lead-stat{display:flex;flex-direction:column;gap:5px;text-align:start;background:#fff;border:1px solid #e0e5eb;border-radius:6px;padding:13px 14px;min-height:100px;color:#253142}
.crm-sales button.crm-lead-stat:hover{background:#f8fafb;border-color:#8296a7}
.crm-sales .crm-lead-stat-label{font-size:11px;color:#64748b}
.crm-sales .crm-lead-stat-count{font-size:24px;font-weight:600;font-variant-numeric:tabular-nums}
.crm-sales.crm-leads .table>thead>tr>th{background:#f1f5f9;color:#475569;font-size:11px;padding:9px 10px;white-space:nowrap}
.crm-sales.crm-leads .table>tbody>tr>td{height:40px;padding:7px 10px;font-size:12px;vertical-align:middle;border-color:#e8ecf0}
.crm-sales.crm-leads .table>:is(thead,tbody)>tr>:is(th,td):first-child{padding-inline-start:18px}
.crm-sales.crm-leads .table>:is(thead,tbody)>tr>:is(th,td):last-child{padding-inline-end:18px}
.crm-sales .table-leads .row-options{font-size:10px;line-height:1.3}
.crm-sales .table-leads .checkbox{margin:0}
.crm-sales .leads-kan-ban .lead-kan-ban{background:#fff;border:1px solid #e0e5eb;border-radius:6px;box-shadow:none;margin-bottom:10px}
.crm-sales .leads-kan-ban .lead-body{padding:12px}
.crm-sales .leads-kan-ban .panel-heading{border-radius:6px 6px 0 0;font-size:12px}
.crm-sales .kanban-leads-sort{background:#fff;border:1px solid #e0e5eb;border-radius:6px;padding:12px;margin-bottom:12px}
.crm-sales .crm-lead-full{width:100%;max-width:none;margin:0}
@media(max-width:767px){.crm-sales .crm-lead-summary{grid-template-columns:repeat(2,minmax(0,1fr));gap:8px}}
.crm-estimate-request .crm-request-summary{display:grid;grid-template-columns:repeat(auto-fit,minmax(140px,1fr));gap:12px;margin-bottom:18px}
.crm-estimate-request .crm-request-stat{background:#fff;border:1px solid #e0e5eb;border-radius:6px;padding:14px;min-height:100px}
.crm-estimate-request .crm-request-stat strong{display:block;font-size:24px;color:#253142;font-weight:600;margin:5px 0}
.crm-estimate-request .crm-request-stat span{font-size:11px;color:#64748b}
.crm-estimate-request .table>thead>tr>th{background:#f1f5f9;color:#475569;font-size:11px;padding:9px 10px;white-space:nowrap}
.crm-estimate-request .table>tbody>tr>td{height:40px;padding:7px 10px;font-size:12px;vertical-align:middle;border-color:#e8ecf0}
.crm-estimate-request .table>:is(thead,tbody)>tr>:is(th,td):first-child{padding-inline-start:18px}
.crm-estimate-request .table>:is(thead,tbody)>tr>:is(th,td):last-child{padding-inline-end:18px}
.crm-estimate-request #table-estimate-request .row-options{font-size:10px;line-height:1.3}
.crm-estimate-request .crm-request-full{width:100%;max-width:none;margin:0}
.crm-estimate-request .crm-request-fields{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:0 24px}
.crm-estimate-request .crm-request-fields>div{margin:0;padding:14px 0;border-bottom:1px solid #edf0f4;overflow-wrap:anywhere}
.crm-estimate-request .crm-request-fields>div>p:first-child{font-size:12px;color:#64748b}
.crm-estimate-request .crm-request-fields>div>p:last-child{font-size:14px;color:#253142}
#convert_estimate_request_form .modal-dialog{width:calc(100% - 48px);max-width:1100px}
#convert_estimate_request_form .modal-content{border-radius:8px}
#convert_estimate_request_form .modal-header,#convert_estimate_request_form .modal-footer{background:#f8fafb;padding:16px 24px}
#convert_estimate_request_form .modal-body{padding:24px}
#convert_estimate_request_form #create_customer_fields:not(.hide){display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:0 20px}
#convert_estimate_request_form #create_customer_fields>.form-group:has(textarea){grid-column:1/-1}
#convert_estimate_request_form .form-control,#convert_estimate_request_form .bootstrap-select>.btn{border-radius:6px;border-color:#d6dfe7;min-height:38px}
@media(max-width:767px){.crm-estimate-request .crm-request-summary{grid-template-columns:repeat(2,minmax(0,1fr));gap:8px}.crm-estimate-request .crm-request-fields,#convert_estimate_request_form #create_customer_fields:not(.hide){grid-template-columns:1fr}#convert_estimate_request_form .modal-dialog{width:auto;margin:10px}}
.crm-kb .table>thead>tr>th{background:#f1f5f9;color:#475569;font-size:11px;padding:9px 10px}
.crm-kb .table>tbody>tr>td{height:40px;padding:7px 10px;font-size:12px;vertical-align:middle;border-color:#e8ecf0}
.crm-kb .table>:is(thead,tbody)>tr>:is(th,td):first-child{padding-inline-start:18px}
.crm-kb .table>:is(thead,tbody)>tr>:is(th,td):last-child{padding-inline-end:18px}
.crm-kb .crm-kb-full{width:100%;max-width:none;margin:0}
.crm-kb #article-form .panel-body{padding:24px}
.crm-kb #article-form .tox{border:1px solid #d6dfe7;border-radius:6px}
.crm-kb #article-form .panel-footer{background:#f8fafb;padding:16px 24px}
.crm-kb .crm-kb-options{display:flex;flex-wrap:wrap;gap:12px 24px;background:#f8fafb;border:1px solid #e0e5eb;border-radius:6px;padding:12px 16px;margin-bottom:20px}
.crm-kb .crm-kb-options .checkbox{margin:0}
.crm-kb .kb-kan-ban .article-group>li{background:#fff;border:1px solid #e0e5eb;border-radius:6px;box-shadow:none;margin-bottom:10px}
.crm-kb .kb-kan-ban .article-group>li>.panel-body{padding:14px}
.crm-kb .kb-kan-ban .panel-heading{border-radius:6px 6px 0 0}
.crm-kb .crm-kb-reading .kb-article{font-size:15px;line-height:1.8;overflow-wrap:anywhere}
.crm-kb .crm-kb-reading .kb-article img{max-width:100%;height:auto}
.crm-kb .crm-kb-reading .panel-body{padding:24px}
.crm-kb .articles_list{padding:0;list-style:none}
.crm-kb .articles_list li{line-height:1.6}
#kb_group_modal .modal-content{border-radius:8px}
#kb_group_modal .modal-header,#kb_group_modal .modal-footer{background:#f8fafb;padding:16px 20px}
#kb_group_modal .modal-body{padding:20px}
#kb_group_modal .form-control{border-radius:6px;border-color:#d6dfe7;min-height:38px}
#kb_group_modal .btn-primary{background:#087f68;border-color:#087f68}
@media(max-width:767px){.crm-kb #article-form .panel-body,.crm-kb .crm-kb-reading .panel-body{padding:14px}}
.crm-utilities :is(.table-activity-log,.table-announcements)>thead>tr>th{background:#f1f5f9;color:#475569;font-size:11px;padding:9px 10px;white-space:nowrap}
.crm-utilities :is(.table-activity-log,.table-announcements)>tbody>tr>td{height:40px;padding:7px 10px;font-size:12px;vertical-align:middle;border-color:#e8ecf0;overflow-wrap:anywhere}
.crm-utilities :is(.table-activity-log,.table-announcements)>:is(thead,tbody)>tr>:is(th,td):first-child{padding-inline-start:18px}
.crm-utilities :is(.table-activity-log,.table-announcements)>:is(thead,tbody)>tr>:is(th,td):last-child{padding-inline-end:18px}
.crm-utilities .crm-utility-full{width:100%;max-width:none;margin:0}
.crm-utilities .crm-utility-toolbar{background:#fff;border:1px solid #e0e5eb;border-radius:6px;padding:14px 16px 0;margin:0 0 12px}
.crm-utilities #calendar_filters{background:#f8fafb;border:1px solid #e0e5eb;border-radius:6px;padding:16px;margin-bottom:16px}
.crm-utilities #calendar .fc-toolbar{margin-bottom:16px}
.crm-utilities #calendar .fc-toolbar h2{font-size:20px;font-weight:600;color:#253142}
.crm-utilities #calendar .fc-button{border-radius:5px;box-shadow:none;text-shadow:none}
.crm-utilities #calendar .fc-event{border-radius:4px;padding:2px 4px;font-size:11px}
.crm-utilities #calendar .fc-day-header{background:#f1f5f9;padding:8px;color:#475569}
.crm-utilities #elfinder{border:1px solid #e0e5eb;border-radius:6px}
.crm-utilities .crm-export-fields{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:0 20px}
.crm-utilities .crm-export-fields>.form-group:first-child{grid-column:1/-1}
.crm-utilities .shifter:not(.hide){background:#f8fafb;border:1px solid #e0e5eb;border-radius:6px;padding:14px}
.crm-utilities .crm-announcement-reading .tc-content{font-size:15px;line-height:1.8;overflow-wrap:anywhere;padding:24px}
.crm-utilities .crm-announcement-reading img{max-width:100%;height:auto}
.crm-utilities .crm-utility-full .tox{border:1px solid #d6dfe7;border-radius:6px}
.crm-utilities .crm-utility-full .panel-footer{background:#f8fafb;padding:16px 20px}
.crm-utilities .crm-utility-full .panel-footer>.tw-flex{flex-wrap:wrap;gap:12px}
body:has(#wrapper.crm-utilities) :is(#newEventModal,#viewEvent) .modal-content{border-radius:8px}
body:has(#wrapper.crm-utilities) :is(#newEventModal,#viewEvent) :is(.modal-header,.modal-footer){background:#f8fafb;padding:16px 20px}
body:has(#wrapper.crm-utilities) :is(#newEventModal,#viewEvent) .modal-body{padding:20px}
body:has(#wrapper.crm-utilities) :is(#newEventModal,#viewEvent) .form-control{border-radius:6px;border-color:#d6dfe7;min-height:38px}
@media(max-width:767px){.crm-utilities .crm-export-fields{grid-template-columns:1fr}.crm-utilities .crm-announcement-reading .tc-content{padding:14px}}

.crm-hrm-suite .crm-suite-title{font-size:23px;font-weight:600;color:#253142;margin:0 0 18px}
.crm-hrm-suite .nav-stacked{background:#fff;border:1px solid #e0e5eb;border-radius:6px;padding:6px;margin-bottom:16px}
.crm-hrm-suite .nav-stacked>li>a{padding:11px 12px;border:0;border-radius:4px;color:#475569;font-size:13px}
.crm-hrm-suite .nav-stacked>li.active>a{background:#eaf3ef;color:#087f68;font-weight:600}
.crm-hrm-suite .table:not(.htCore)>thead>tr>th{background:#f1f5f9;color:#475569;font-size:11px;font-weight:600;padding:9px 10px;white-space:nowrap}
.crm-hrm-suite .table:not(.htCore)>tbody>tr>td{height:40px;padding:7px 10px;font-size:12px;vertical-align:middle!important;border-color:#e8ecf0}
.crm-hrm-suite .table:not(.htCore)>:is(thead,tbody)>tr>:is(th,td):first-child{padding-inline-start:18px}
.crm-hrm-suite .table:not(.htCore)>:is(thead,tbody)>tr>:is(th,td):last-child{padding-inline-end:18px}
.crm-hrm-suite .filter_by{background:#f8fafb;border:1px solid #e0e5eb;border-radius:6px;padding:12px 4px;margin:0 0 16px}
.crm-hrm-suite #small-table>.panel_s{border:0;box-shadow:none}
.crm-hrm-suite #small-table>.panel_s>.panel-body{padding:0}
.crm-hrm-suite :is(.insurance-form,.payroll-type-form) .panel-body{padding:24px}
.crm-hrm-suite :is(.insurance-form,.payroll-type-form) label{font-size:12px;font-weight:600;color:#344256}
.crm-hrm-suite :is(.insurance-form,.payroll-type-form) .modal-footer{background:#f8fafb;border-top:1px solid #e0e5eb}
.crm-hrm-suite .handsontable{font-size:12px}
.crm-hrm-suite .handsontable th{background:#f1f5f9;color:#475569}
.crm-hrm-suite .handsontable td{font-variant-numeric:tabular-nums}
body:has(#wrapper.crm-hrm-suite) .modal-content{border-radius:6px}
body:has(#wrapper.crm-hrm-suite) .modal-header,body:has(#wrapper.crm-hrm-suite) .modal-footer{background:#f8fafb}
body:has(#wrapper.crm-hrm-suite) .modal .form-control{border-radius:6px;border-color:#d6dfe7}
@media(max-width:767px){.crm-hrm-suite :is(.insurance-form,.payroll-type-form) .panel-body{padding:14px}.crm-hrm-suite .nav-stacked{display:flex;flex-wrap:wrap;gap:4px}}
</style>