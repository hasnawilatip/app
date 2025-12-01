@extends('layouts.admin')

@section('title', 'Workflow Automation')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-cogs me-2"></i>
                        Workflow Automation System
                    </h5>
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createWorkflowModal">
                        <i class="fas fa-plus me-1"></i>
                        Create Workflow
                    </button>
                </div>

                <div class="card-body">
                    <!-- Statistics Cards -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card border-primary">
                                <div class="card-body text-center">
                                    <h3 class="text-primary" id="totalWorkflows">0</h3>
                                    <p class="mb-0">Total Workflows</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border-success">
                                <div class="card-body text-center">
                                    <h3 class="text-success" id="activeWorkflows">0</h3>
                                    <p class="mb-0">Active Workflows</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border-info">
                                <div class="card-body text-center">
                                    <h3 class="text-info" id="totalExecutions">0</h3>
                                    <p class="mb-0">Total Executions</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border-warning">
                                <div class="card-body text-center">
                                    <h3 class="text-warning" id="successRate">0%</h3>
                                    <p class="mb-0">Success Rate</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Filters -->
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <select class="form-select" id="entityTypeFilter">
                                <option value="">All Entity Types</option>
                                <option value="App\Models\Siswa">Students</option>
                                <option value="App\Models\Tagihan">Bills</option>
                                <option value="App\Models\Pembayaran">Payments</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select class="form-select" id="statusFilter">
                                <option value="">All Status</option>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <input type="search" class="form-control" id="searchWorkflows" placeholder="Search workflows...">
                        </div>
                    </div>

                    <!-- Workflows Table -->
                    <div class="table-responsive">
                        <table class="table table-hover" id="workflowsTable">
                            <thead class="table-light">
                                <tr>
                                    <th>Name</th>
                                    <th>Entity Type</th>
                                    <th>Priority</th>
                                    <th>Status</th>
                                    <th>Executions</th>
                                    <th>Success Rate</th>
                                    <th>Last Run</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Data will be loaded via JavaScript -->
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <nav id="pagination" class="mt-3"></nav>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Create Workflow Modal -->
<div class="modal fade" id="createWorkflowModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Create New Workflow</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="createWorkflowForm">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="workflowName" class="form-label">Name</label>
                                <input type="text" class="form-control" id="workflowName" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="workflowEntityType" class="form-label">Entity Type</label>
                                <select class="form-select" id="workflowEntityType" required>
                                    <option value="">Select Entity Type</option>
                                    <option value="App\Models\Siswa">Students</option>
                                    <option value="App\Models\Tagihan">Bills</option>
                                    <option value="App\Models\Pembayaran">Payments</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="workflowDescription" class="form-label">Description</label>
                        <textarea class="form-control" id="workflowDescription" rows="3"></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="workflowPriority" class="form-label">Priority (1-10)</label>
                                <input type="number" class="form-control" id="workflowPriority" min="1" max="10" value="5">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="workflowActive" checked>
                                    <label class="form-check-label" for="workflowActive">
                                        Active
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Triggers -->
                    <div class="mb-3">
                        <label class="form-label">Triggers</label>
                        <div id="triggersContainer">
                            <div class="input-group mb-2">
                                <select class="form-select trigger-event">
                                    <option value="created">Created</option>
                                    <option value="updated">Updated</option>
                                    <option value="deleted">Deleted</option>
                                </select>
                                <button class="btn btn-outline-danger remove-trigger" type="button">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                        <button type="button" class="btn btn-outline-primary btn-sm" id="addTrigger">
                            <i class="fas fa-plus"></i> Add Trigger
                        </button>
                    </div>

                    <!-- Actions -->
                    <div class="mb-3">
                        <label class="form-label">Actions</label>
                        <div id="actionsContainer">
                            <div class="card mb-2 action-item">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <select class="form-select action-type">
                                                <option value="send_notification">Send Notification</option>
                                                <option value="send_email">Send Email</option>
                                                <option value="log_event">Log Event</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <button class="btn btn-outline-danger btn-sm remove-action" type="button">
                                                <i class="fas fa-times"></i> Remove
                                            </button>
                                        </div>
                                    </div>
                                    <div class="action-config mt-2"></div>
                                </div>
                            </div>
                        </div>
                        <button type="button" class="btn btn-outline-primary btn-sm" id="addAction">
                            <i class="fas fa-plus"></i> Add Action
                        </button>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create Workflow</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Workflow Details Modal -->
<div class="modal fade" id="workflowDetailsModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Workflow Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="workflowDetailsContent">
                <!-- Content loaded via JavaScript -->
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    let currentPage = 1;
    let workflowsData = [];

    // Load workflows on page load
    loadWorkflows();

    // Event handlers
    $('#entityTypeFilter, #statusFilter').change(loadWorkflows);
    $('#searchWorkflows').on('input', debounce(loadWorkflows, 300));

    // Create workflow form
    $('#createWorkflowForm').submit(function(e) {
        e.preventDefault();
        createWorkflow();
    });

    // Add trigger functionality
    $('#addTrigger').click(function() {
        addTriggerRow();
    });

    // Add action functionality
    $('#addAction').click(function() {
        addActionRow();
    });

    // Remove trigger
    $(document).on('click', '.remove-trigger', function() {
        $(this).closest('.input-group').remove();
    });

    // Remove action
    $(document).on('click', '.remove-action', function() {
        $(this).closest('.action-item').remove();
    });

    // Action type change
    $(document).on('change', '.action-type', function() {
        updateActionConfig($(this));
    });

    function loadWorkflows() {
        const params = {
            page: currentPage,
            entity_type: $('#entityTypeFilter').val(),
            status: $('#statusFilter').val(),
            search: $('#searchWorkflows').val()
        };

        $.get('/api/workflows', params)
            .done(function(response) {
                if (response.success) {
                    workflowsData = response.data.data;
                    renderWorkflowsTable(response.data);
                    updateStatistics(response.summary);
                    renderPagination(response.data);
                }
            })
            .fail(function() {
                showAlert('Failed to load workflows', 'danger');
            });
    }

    function renderWorkflowsTable(data) {
        const tbody = $('#workflowsTable tbody');
        tbody.empty();

        data.data.forEach(function(workflow) {
            const stats = workflow.statistics || {};
            const successRate = stats.total_executions > 0 
                ? Math.round((stats.successful_executions / stats.total_executions) * 100)
                : 0;

            const row = `
                <tr>
                    <td>
                        <strong>${workflow.name}</strong>
                        <br><small class="text-muted">${workflow.description || ''}</small>
                    </td>
                    <td>
                        <span class="badge bg-secondary">${getEntityDisplayName(workflow.entity_type)}</span>
                    </td>
                    <td>
                        <span class="badge bg-${getPriorityColor(workflow.priority)}">${workflow.priority}</span>
                    </td>
                    <td>
                        <span class="badge bg-${workflow.is_active ? 'success' : 'secondary'}">
                            ${workflow.is_active ? 'Active' : 'Inactive'}
                        </span>
                    </td>
                    <td>${stats.total_executions || 0}</td>
                    <td>
                        <span class="badge bg-${getSuccessRateColor(successRate)}">${successRate}%</span>
                    </td>
                    <td>${stats.last_execution ? formatDate(stats.last_execution) : 'Never'}</td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <button class="btn btn-outline-primary" onclick="viewWorkflow(${workflow.id})">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn btn-outline-warning" onclick="testWorkflow(${workflow.id})">
                                <i class="fas fa-flask"></i>
                            </button>
                            <button class="btn btn-outline-${workflow.is_active ? 'secondary' : 'success'}" 
                                    onclick="toggleWorkflow(${workflow.id})">
                                <i class="fas fa-${workflow.is_active ? 'pause' : 'play'}"></i>
                            </button>
                            <button class="btn btn-outline-danger" onclick="deleteWorkflow(${workflow.id})">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            `;
            tbody.append(row);
        });
    }

    function updateStatistics(summary) {
        $('#totalWorkflows').text(summary.total_workflows || 0);
        $('#activeWorkflows').text(summary.active_workflows || 0);
        $('#totalExecutions').text(summary.total_executions || 0);
        
        const successRate = summary.total_executions > 0 
            ? Math.round((summary.successful_executions / summary.total_executions) * 100)
            : 0;
        $('#successRate').text(successRate + '%');
    }

    function createWorkflow() {
        const triggers = [];
        $('.trigger-event').each(function() {
            triggers.push({
                event: $(this).val(),
                conditions: []
            });
        });

        const actions = [];
        $('.action-item').each(function() {
            const type = $(this).find('.action-type').val();
            const config = getActionConfig($(this));
            actions.push({ type, config });
        });

        const workflowData = {
            name: $('#workflowName').val(),
            description: $('#workflowDescription').val(),
            entity_type: $('#workflowEntityType').val(),
            triggers: triggers,
            actions: actions,
            priority: parseInt($('#workflowPriority').val()),
            is_active: $('#workflowActive').is(':checked')
        };

        $.post('/api/workflows', workflowData)
            .done(function(response) {
                if (response.success) {
                    $('#createWorkflowModal').modal('hide');
                    $('#createWorkflowForm')[0].reset();
                    loadWorkflows();
                    showAlert('Workflow created successfully', 'success');
                }
            })
            .fail(function(xhr) {
                const errors = xhr.responseJSON?.errors || {};
                showValidationErrors(errors);
            });
    }

    function addTriggerRow() {
        const html = `
            <div class="input-group mb-2">
                <select class="form-select trigger-event">
                    <option value="created">Created</option>
                    <option value="updated">Updated</option>
                    <option value="deleted">Deleted</option>
                </select>
                <button class="btn btn-outline-danger remove-trigger" type="button">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        `;
        $('#triggersContainer').append(html);
    }

    function addActionRow() {
        const html = `
            <div class="card mb-2 action-item">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <select class="form-select action-type">
                                <option value="send_notification">Send Notification</option>
                                <option value="send_email">Send Email</option>
                                <option value="log_event">Log Event</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <button class="btn btn-outline-danger btn-sm remove-action" type="button">
                                <i class="fas fa-times"></i> Remove
                            </button>
                        </div>
                    </div>
                    <div class="action-config mt-2"></div>
                </div>
            </div>
        `;
        $('#actionsContainer').append(html);
        updateActionConfig($('#actionsContainer .action-item:last .action-type'));
    }

    function updateActionConfig($select) {
        const type = $select.val();
        const container = $select.closest('.action-item').find('.action-config');
        
        let configHtml = '';
        
        switch(type) {
            case 'send_notification':
                configHtml = `
                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label">Title</label>
                            <input type="text" class="form-control config-title" placeholder="Notification title">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Priority</label>
                            <select class="form-select config-priority">
                                <option value="low">Low</option>
                                <option value="normal" selected>Normal</option>
                                <option value="high">High</option>
                            </select>
                        </div>
                    </div>
                    <div class="mt-2">
                        <label class="form-label">Message</label>
                        <textarea class="form-control config-message" rows="2" placeholder="Notification message"></textarea>
                    </div>
                `;
                break;
            case 'send_email':
                configHtml = `
                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label">Subject</label>
                            <input type="text" class="form-control config-subject" placeholder="Email subject">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Template</label>
                            <input type="text" class="form-control config-template" placeholder="Email template">
                        </div>
                    </div>
                `;
                break;
            case 'log_event':
                configHtml = `
                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label">Message</label>
                            <input type="text" class="form-control config-message" placeholder="Log message">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Level</label>
                            <select class="form-select config-level">
                                <option value="info" selected>Info</option>
                                <option value="warning">Warning</option>
                                <option value="error">Error</option>
                            </select>
                        </div>
                    </div>
                `;
                break;
        }
        
        container.html(configHtml);
    }

    function getActionConfig($item) {
        const type = $item.find('.action-type').val();
        const config = {};
        
        $item.find('.action-config input, .action-config select, .action-config textarea').each(function() {
            const key = $(this).attr('class').replace('form-control', '').replace('form-select', '').replace('config-', '').trim();
            if (key) {
                config[key] = $(this).val();
            }
        });
        
        return config;
    }

    // Utility functions
    function getEntityDisplayName(entityType) {
        const map = {
            'App\\Models\\Siswa': 'Students',
            'App\\Models\\Tagihan': 'Bills', 
            'App\\Models\\Pembayaran': 'Payments'
        };
        return map[entityType] || entityType;
    }

    function getPriorityColor(priority) {
        if (priority >= 8) return 'danger';
        if (priority >= 6) return 'warning';
        if (priority >= 4) return 'info';
        return 'secondary';
    }

    function getSuccessRateColor(rate) {
        if (rate >= 90) return 'success';
        if (rate >= 70) return 'warning';
        return 'danger';
    }

    function formatDate(dateString) {
        return new Date(dateString).toLocaleDateString();
    }

    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }

    function showAlert(message, type) {
        // Implement your alert system here
        console.log(`${type}: ${message}`);
    }

    function showValidationErrors(errors) {
        // Implement validation error display
        console.log('Validation errors:', errors);
    }

    // Global functions for button actions
    window.viewWorkflow = function(id) {
        // Implement workflow details view
        console.log('View workflow:', id);
    };

    window.testWorkflow = function(id) {
        // Implement workflow testing
        console.log('Test workflow:', id);
    };

    window.toggleWorkflow = function(id) {
        $.post(`/api/workflows/${id}/toggle`)
            .done(function(response) {
                if (response.success) {
                    loadWorkflows();
                    showAlert('Workflow status updated', 'success');
                }
            })
            .fail(function() {
                showAlert('Failed to update workflow status', 'danger');
            });
    };

    window.deleteWorkflow = function(id) {
        if (confirm('Are you sure you want to delete this workflow?')) {
            $.ajax({
                url: `/api/workflows/${id}`,
                method: 'DELETE'
            })
            .done(function(response) {
                if (response.success) {
                    loadWorkflows();
                    showAlert('Workflow deleted successfully', 'success');
                }
            })
            .fail(function() {
                showAlert('Failed to delete workflow', 'danger');
            });
        }
    };
});
</script>
@endpush
