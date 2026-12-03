<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<style>
.crm-dashboard .crm-todo .panel_s>.panel-body{padding:16px}
.crm-todo .crm-todo-header{display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;padding:0 0 14px;border-bottom:1px solid #e0e5eb;margin-bottom:16px}
.crm-todo .crm-todo-header p{font-size:15px;color:#253142;margin:0}
.crm-todo .crm-todo-actions{display:flex;align-items:center;gap:10px;flex-wrap:wrap}
.crm-todo .crm-todo-actions>a{font-size:12px;color:#475569}
.crm-todo .crm-todo-actions>a.btn-primary{color:#fff;background:#087f68;border-color:#087f68;border-radius:5px;padding:6px 10px}
.crm-todo .todo-title,.crm-todo .crm-todo-section{font-size:12px!important;font-weight:600;color:#475569;padding:8px 10px;margin:0 0 6px;border-radius:4px;background:#f1f5f9}
.crm-todo .todo-title i,.crm-todo .crm-todo-section i{font-size:11px;color:#64748b;margin-inline-end:4px}
.crm-todo .crm-todo-completed,.crm-todo .crm-todo-completed i{color:#087f68}
.crm-todo ul.todo{min-height:42px;margin:0 0 12px;padding:0}
.crm-todo ul.todo>li{margin:0;padding:8px 2px;border-bottom:1px solid #e8ecf0}
.crm-todo ul.todo>li:last-child{border-bottom:0}
.crm-todo ul.todo>li>.media{margin:0}
.crm-todo .todo-dragger{width:12px;cursor:grab;inset-inline-start:1px;top:9px}
.crm-todo .todo-checkbox{padding-inline-start:30px!important;padding-inline-end:0!important;float:none;margin:4px 0 0;min-height:20px}
.crm-todo .media-left{padding-inline-end:9px!important}
.crm-todo .todo-description{font-size:13px;line-height:1.5;color:#344256;padding:0 4px 4px 0;overflow-wrap:anywhere}
.crm-todo .todo-date{font-size:11px!important;color:#64748b;padding:0}
.crm-todo .media-body a.pull-right{padding:3px 4px;color:#64748b;font-size:12px;margin-inline-start:4px}
.crm-todo .media-body a.pull-right:hover{color:#087f68}
.crm-todo .finished-todos .todo-description{color:#64748b}
.crm-todo .finished-todos .todo-description.line-throught{text-decoration:line-through}
.crm-todo ul.todo>li.no-todos{padding:14px 10px;color:#64748b;font-size:12px;background:#f8fafb;border:1px dashed #e0e5eb;border-radius:5px}
.crm-todo .crm-todo-list-card{background:#fff;border:1px solid #e0e5eb;border-radius:6px;box-shadow:none;padding:14px}
.crm-todo .crm-todo-list-card .crm-todo-section{margin-bottom:10px}
#__todo .modal-content{border-radius:6px}
#__todo .modal-header,#__todo .modal-footer{background:#f8fafb;padding:14px 18px}
#__todo .modal-body{padding:18px}
#__todo textarea{min-height:130px;border-radius:6px;border-color:#d6dfe7}
#__todo .btn-primary{background:#087f68;border-color:#087f68}
</style>