(function () {
    'use strict';

    var root = document.querySelector('.bsc-employee-work');
    if (!root) { return; }

    var assignments = Array.isArray(window.BSC_EMPLOYEE_TASKS) ? window.BSC_EMPLOYEE_TASKS : [];
    var saveUrl = root.dataset.planSave;
    var useVersionUrl = root.dataset.planUseVersion;
    var submitUrl = root.dataset.planSubmit;
    var ganttHost = document.getElementById('ewGantt');
    var emptyState = root.querySelector('[data-gantt-empty]');
    var reportPane = root.querySelector('[data-report-pane]');
    var reportChartView = root.querySelector('[data-report-chart-view]');
    var reportHeatmapView = root.querySelector('[data-report-heatmap-view]');
    var ganttReady = false;
    var gantt = null;
    var chartScale = 'week';
    var taskActivityCalendar = null;
    var activityCalendarKey = '';
    var modalEl = document.getElementById('ewBreakdownModal');
    var form = document.getElementById('ewBreakdownForm');
    var modal = modalEl && window.bootstrap ? window.bootstrap.Modal.getOrCreateInstance(modalEl) : null;
    var reportModalEl = document.getElementById('ewAssignmentReportsModal');
    var reportModal = reportModalEl && window.bootstrap ? window.bootstrap.Modal.getOrCreateInstance(reportModalEl) : null;
    var reportModalState = null;
    var reportGanttInstances = Object.create(null);
    var reportHeatmapInstances = Object.create(null);
    var reportActivityStates = Object.create(null);
    var alertBox = modalEl && modalEl.querySelector('[data-form-alert]');
    var sequence = 0;
    var editingTaskId = null;
    var collapsedTasks = Object.create(null);
    var activeDetail = null;
    var detailReturnFocus = null;
    var detailPanel = root.querySelector('[data-task-detail]');
    var detailBackdrop = root.querySelector('[data-detail-backdrop]');
    var detailBody = root.querySelector('[data-detail-body]');
    var detailVersion = root.querySelector('[data-detail-version]');
    var detailKicker = root.querySelector('[data-detail-kicker]');

    function escapeHtml(value) {
        return String(value == null ? '' : value).replace(/[&<>"']/g, function (char) {
            return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' })[char];
        });
    }

    function idKey(value) {
        return value == null || value === '' ? '' : String(value);
    }

    function clone(value) {
        return JSON.parse(JSON.stringify(value || []));
    }

    function selectedVersion(assignment) {
        var selectedId = idKey(assignment.selectedVersionId);
        if (!selectedId) { return null; }
        return (assignment.versions || []).find(function (version) {
            return idKey(version.id) === selectedId;
        }) || null;
    }

    function latestVersion(assignment) {
        return (assignment.versions || [])[0] || null;
    }

    function isViewingLatest(assignment) {
        return idKey(assignment.selectedVersionId) === idKey(assignment.currentVersionId);
    }

    function isEditable(assignment) {
        var latest = latestVersion(assignment);
        return isViewingLatest(assignment) && (!latest || latest.status === 'draft');
    }

    function displayedTasks(assignment) {
        var selected = selectedVersion(assignment);
        if (selected && !isViewingLatest(assignment)) { return selected.tasks || []; }
        return assignment.workingTasks || [];
    }

    function flattenTree(tasks) {
        var byParent = Object.create(null);
        var rows = [];
        (tasks || []).forEach(function (task, index) {
            var key = idKey(task.parentId);
            (byParent[key] || (byParent[key] = [])).push({ task: task, index: index });
        });
        function visit(parentId) {
            (byParent[idKey(parentId)] || []).forEach(function (entry) {
                rows.push(entry.task);
                visit(entry.task.id);
            });
        }
        visit(null);
        return rows;
    }

    function taskSignature(tasks) {
        var rows = flattenTree(tasks);
        var positions = Object.create(null);
        rows.forEach(function (task, index) { positions[idKey(task.id)] = index; });
        return JSON.stringify(rows.map(function (task) {
            return {
                parent: task.parentId == null ? null : (positions[idKey(task.parentId)] == null ? -1 : positions[idKey(task.parentId)]),
                title: String(task.title || '').trim(),
                description: String(task.description || '').trim(),
                reason: String(task.reason || '').trim(),
                plannedStart: String(task.plannedStart || ''),
                plannedEnd: String(task.plannedEnd || ''),
                taskType: String(task.taskType || 'daily'),
                scheduleDetails: task.scheduleDetails || {},
                estimatedHours: Math.round((Number(task.estimatedHours) || 0) * 100) / 100,
                progressPct: Math.round((Number(task.progressPct) || 0) * 100) / 100
            };
        }));
    }

    function isDirty(assignment) {
        return taskSignature(assignment.workingTasks || []) !== (assignment.savedSignature || taskSignature([]));
    }

    function descendantsOf(taskId, tasks) {
        var descendants = Object.create(null);
        var changed = true;
        descendants[idKey(taskId)] = true;
        while (changed) {
            changed = false;
            (tasks || []).forEach(function (task) {
                if (descendants[idKey(task.parentId)] && !descendants[idKey(task.id)]) {
                    descendants[idKey(task.id)] = true;
                    changed = true;
                }
            });
        }
        return descendants;
    }

    function breakdownDepth(taskId, tasks) {
        var byId = Object.create(null);
        (tasks || []).forEach(function (task) { byId[idKey(task.id)] = task; });
        var current = byId[idKey(taskId)];
        var depth = 0;
        var visited = Object.create(null);
        while (current && !visited[idKey(current.id)]) {
            visited[idKey(current.id)] = true;
            depth++;
            current = current.parentId == null ? null : byId[idKey(current.parentId)];
        }
        return depth;
    }

    function updateCsrf(payload) {
        if (!payload || !payload.csrfName || !payload.csrfHash) { return; }
        document.querySelectorAll('input[name]').forEach(function (input) {
            if (input.name === payload.csrfName) {
                input.value = payload.csrfHash;
                input.defaultValue = payload.csrfHash;
            }
        });
    }

    function makeHelperAlert(message, type) {
        var template = root.querySelector('[data-alert-template]');
        var node = template && template.firstElementChild ? template.firstElementChild.cloneNode(true) : null;
        if (!node) { return null; }
        node.classList.remove('alert-danger');
        node.classList.add('alert-' + (type || 'info'));
        var messageNode = node.querySelector('[data-alert-message]');
        if (messageNode) { messageNode.textContent = String(message || ''); }
        return node;
    }

    function showAppAlert(message, type, serverHtml) {
        var wrap = root.querySelector('#alerts-wrapper');
        if (!wrap) { return; }
        var node = null;
        if (serverHtml) {
            var parsed = document.createElement('template');
            parsed.innerHTML = String(serverHtml).trim();
            node = parsed.content.firstElementChild;
        }
        if (!node) { node = makeHelperAlert(message, type); }
        if (node) { wrap.appendChild(node); }
    }

    function showFormAlert(message) {
        if (!alertBox) { return; }
        alertBox.replaceChildren();
        var node = makeHelperAlert(message, 'danger');
        if (node) { alertBox.appendChild(node); }
        alertBox.hidden = false;
    }

    function hideFormAlert() {
        if (!alertBox) { return; }
        alertBox.replaceChildren();
        alertBox.hidden = true;
    }

    function taskCollapseKey(assignmentId, taskId) {
        return String(assignmentId) + ':' + idKey(taskId);
    }

    function messageForVersion(version) {
        if (!version) { return 'Not saved'; }
        if (version.status === 'submitted') { return 'Submitted ' + version.label; }
        if (version.status === 'superseded') { return 'Archived ' + version.label; }
        return 'Draft ' + version.label;
    }

    function statusClass(version) {
        if (!version) { return ''; }
        if (version.status === 'submitted') { return ' is-submitted is-locked'; }
        if (version.status === 'draft') { return ' is-draft'; }
        return ' is-locked';
    }

    function assignmentProgress(assignment) {
        var tasks = displayedTasks(assignment);
        if (!tasks.length) { return Math.round(Number(assignment.progressPct) || 0); }
        var parents = Object.create(null);
        tasks.forEach(function (task) { if (task.parentId != null) { parents[idKey(task.parentId)] = true; } });
        var leaves = tasks.filter(function (task) { return !parents[idKey(task.id)]; });
        if (!leaves.length) { return 0; }
        return Math.round(leaves.reduce(function (sum, task) { return sum + (Number(task.progressPct) || 0); }, 0) / leaves.length);
    }

    function taskTypeLabel(task) {
        return ({ daily: 'Daily', weekly: 'Weekly', monthly: 'Monthly', quarterly: 'Quarterly' })[task.taskType || 'daily'] || 'Daily';
    }

    function renderTaskBranch(task, children, depth, editable, assignmentId) {
        var id = idKey(task.id);
        var progress = Math.round(Number(task.progressPct) || 0);
        var indent = Math.min(Math.max(0, depth - 1) * 27, 243);
        var taskChildren = children[id] || [];
        var collapseKey = taskCollapseKey(assignmentId, id);
        var isCollapsed = Boolean(collapsedTasks[collapseKey]);
        var actions = '<span class="ew-task-actions">';
        if (editable) {
            actions += '<button type="button" class="ew-task-action" data-add-child data-task-id="' + escapeHtml(id) + '" title="Add a child task" aria-label="Add a child task"><i class="fas fa-plus" aria-hidden="true"></i></button>'
                + '<button type="button" class="ew-task-action" data-edit-task data-task-id="' + escapeHtml(id) + '" title="Edit task" aria-label="Edit task"><i class="fas fa-pen" aria-hidden="true"></i></button>'
                + '<button type="button" class="ew-task-action is-danger" data-remove-task data-task-id="' + escapeHtml(id) + '" title="Remove task and its subtasks" aria-label="Remove task and its subtasks"><i class="fas fa-trash-can" aria-hidden="true"></i></button>';
        }
        actions += '</span>';
        var childrenHtml = isCollapsed ? '' : taskChildren.map(function (child) {
            return renderTaskBranch(child, children, depth + 1, editable, assignmentId);
        }).join('');
        var marker = depth === 1 ? '<i class="fas fa-list-check" aria-hidden="true"></i>' : '<i class="fas fa-turn-down" aria-hidden="true"></i>';
        return '<div class="ew-task-row" data-task-id="' + escapeHtml(id) + '" data-depth="' + depth + '" style="--task-indent:' + indent + 'px">'
            + (taskChildren.length ? '<button type="button" class="ew-tree-toggle" data-toggle-task data-task-id="' + escapeHtml(id) + '" aria-expanded="' + (isCollapsed ? 'false' : 'true') + '" title="' + (isCollapsed ? 'Expand subtasks' : 'Collapse subtasks') + '" aria-label="' + (isCollapsed ? 'Expand subtasks' : 'Collapse subtasks') + '"><i class="fas fa-chevron-' + (isCollapsed ? 'right' : 'down') + '" aria-hidden="true"></i></button>' : '<span class="ew-tree-toggle-placeholder"></span>')
            + '<span class="ew-task-marker">' + marker + '</span>'
            + '<span class="ew-task-main"><button type="button" class="ew-task-name" data-open-task data-task-id="' + escapeHtml(id) + '" aria-label="View details for ' + escapeHtml(task.title) + '"><strong>' + escapeHtml(task.title) + '</strong></button>'
            + '<small>' + escapeHtml(task.plannedStart) + ' – ' + escapeHtml(task.plannedEnd) + ' · ' + escapeHtml(taskTypeLabel(task))
            + ((task.taskType || 'daily') === 'daily' ? ' · ' + (Number(task.estimatedHours) || 0).toFixed(2) + ' planned hours' : '')
            + (task.reason ? ' · ' + escapeHtml(task.reason) : '') + '</small></span>'
            + '<span class="ew-task-progress">' + progress + '%</span>' + actions + '</div>' + childrenHtml;
    }

    function renderAssignment(assignment) {
        var card = root.querySelector('[data-assignment-card="' + Number(assignment.assignmentId) + '"]');
        if (!card) { return; }

        var versions = assignment.versions || [];
        var latest = latestVersion(assignment);
        var selected = selectedVersion(assignment);
        var current = isViewingLatest(assignment);
        var editable = isEditable(assignment);
        var shownVersion = current ? latest : selected;
        var versionSelect = card.querySelector('[data-version-select]');
        var status = card.querySelector('[data-plan-status]');
        var taskList = card.querySelector('[data-task-list]');
        var note = card.querySelector('[data-plan-note]');
        var dirtyState = card.querySelector('[data-dirty-state]');
        var saveButton = card.querySelector('[data-save-draft]');
        var submitButton = card.querySelector('[data-submit-plan]');
        var useVersionButton = card.querySelector('[data-use-version]');
        var addButton = card.querySelector('[data-add-task]');
        var progressValue = card.querySelector('[data-assigned-progress]');
        var dirty = editable && isDirty(assignment);

        if (versionSelect) {
            var options = versions.map(function (version) {
                return '<option value="' + Number(version.id) + '">' + escapeHtml(version.label) + ' · ' + escapeHtml(version.status) + '</option>';
            }).join('');
            if (versions.length === 0) {
                options = '<option value="">New plan · v1.0</option>';
            }
            versionSelect.innerHTML = options;
            versionSelect.value = idKey(assignment.selectedVersionId);
            versionSelect.disabled = versions.length < 2;
        }

        if (status) {
            status.textContent = current ? messageForVersion(latest) : (shownVersion ? 'Viewing ' + shownVersion.label : 'Not saved');
            status.className = 'ew-status-badge' + statusClass(shownVersion);
        }

        var tasks = displayedTasks(assignment);
        if (progressValue) { progressValue.textContent = String(assignmentProgress(assignment)) + '%'; }
        if (taskList) {
            if (tasks.length === 0) {
                taskList.innerHTML = '<div class="ew-empty-plan"><i class="fas fa-circle-info" aria-hidden="true"></i><span><strong>No breakdown tasks in this plan yet</strong><small>Add a task and schedule it before saving your first draft.</small></span></div>';
            } else {
                var children = Object.create(null);
                tasks.forEach(function (task) {
                    var parent = idKey(task.parentId);
                    (children[parent] || (children[parent] = [])).push(task);
                });
                taskList.innerHTML = '<div class="ew-task-tree">' + (children[''] || []).map(function (task) {
                    return renderTaskBranch(task, children, 1, editable, assignment.assignmentId);
                }).join('') + '</div>';
            }
        }

        var treeControls = card.querySelector('[data-tree-controls]');
        if (treeControls) { treeControls.hidden = !tasks.some(function (task) { return task.parentId != null; }); }
        var treeToggleAll = card.querySelector('[data-tree-toggle-all]');
        if (treeToggleAll) {
            var parentIds = Object.create(null);
            tasks.forEach(function (task) { if (task.parentId != null) { parentIds[idKey(task.parentId)] = true; } });
            var parentKeys = Object.keys(parentIds).map(function (taskId) { return taskCollapseKey(assignment.assignmentId, taskId); });
            var allCollapsed = parentKeys.length > 0 && parentKeys.every(function (key) { return Boolean(collapsedTasks[key]); });
            treeToggleAll.textContent = allCollapsed ? 'Expand all' : 'Collapse all';
            treeToggleAll.setAttribute('aria-expanded', allCollapsed ? 'false' : 'true');
        }

        if (dirtyState) {
            if (dirty) {
                var nextLabel = latest ? 'v' + latest.versionMajor + '.' + (Number(latest.versionMinor) + 1) : 'v1.0';
                dirtyState.textContent = 'Unsaved changes · next save ' + nextLabel;
            } else if (current && latest && latest.status === 'draft') {
                dirtyState.textContent = 'All changes saved';
            } else {
                dirtyState.textContent = '';
            }
        }

        if (note) {
            note.className = 'ew-plan-note' + (latest && latest.status === 'submitted' ? ' is-locked' : '');
            if (latest && latest.status === 'submitted') {
                note.textContent = (assignment.hasSupervisor ? 'Submitted to your supervisor' : 'Submitted') + (latest.submittedAt ? ' · ' + latest.submittedAt : '') + '. This version is locked.';
            } else if (!current && shownVersion) {
                note.textContent = 'Viewing a read-only snapshot. Use this version to create a new current draft.';
            } else if (latest && latest.status === 'draft') {
                note.textContent = 'Draft ' + latest.label + ' · changes are saved as a new version.';
            } else {
                note.textContent = 'Your first saved plan will be v1.0.';
            }
        }

        if (saveButton) {
            saveButton.hidden = !editable;
            saveButton.disabled = !editable || tasks.length === 0 || !dirty;
        }
        if (submitButton) {
            submitButton.hidden = !editable;
            submitButton.disabled = !editable || tasks.length === 0;
            if (!submitButton.dataset.originalHtml) {
                submitButton.innerHTML = '<i class="fas fa-paper-plane" aria-hidden="true"></i> ' + (assignment.hasSupervisor ? 'Submit to supervisor' : 'Submit');
            }
        }
        if (useVersionButton) {
            var canUseVersion = Boolean(!current && selected && latest && latest.status === 'draft');
            useVersionButton.hidden = !canUseVersion;
            useVersionButton.disabled = !canUseVersion;
        }
        if (addButton) { addButton.disabled = !editable; }
        card.dataset.editable = editable ? 'true' : 'false';
        card.dataset.dirty = dirty ? 'true' : 'false';
    }

    function allDisplayedTasks() {
        var rows = [];
        assignments.forEach(function (assignment) {
            displayedTasks(assignment).forEach(function (task) {
                rows.push({ assignment: assignment, task: task, editable: isEditable(assignment) });
            });
        });
        return rows;
    }

    function dateOnly(value) {
        if (!(value instanceof Date) || Number.isNaN(value.getTime())) { return ''; }
        return value.getFullYear() + '-' + String(value.getMonth() + 1).padStart(2, '0') + '-' + String(value.getDate()).padStart(2, '0');
    }

    function addDays(date, days) {
        var next = new Date(date.getFullYear(), date.getMonth(), date.getDate());
        next.setDate(next.getDate() + days);
        return next;
    }

    function dayCount(start, end) {
        return Math.max(1, Math.round((new Date(end + 'T00:00:00').getTime() - new Date(start + 'T00:00:00').getTime()) / 86400000) + 1);
    }

    function setScale(scale) {
        chartScale = scale;
        if (!gantt) { return; }
        if (scale === 'day') {
            gantt.config.scales = [
                { unit: 'month', step: 1, format: '%F %Y' },
                { unit: 'day', step: 1, format: '%d %D' }
            ];
            gantt.config.min_column_width = 64;
        } else if (scale === 'month') {
            gantt.config.scales = [
                { unit: 'year', step: 1, format: '%Y' },
                { unit: 'month', step: 1, format: '%F' }
            ];
            gantt.config.min_column_width = 82;
        } else {
            gantt.config.scales = [
                { unit: 'month', step: 1, format: '%F %Y' },
                { unit: 'week', step: 1, format: function (date) { return 'Week ' + gantt.date.getWeek(date); } }
            ];
            gantt.config.min_column_width = 56;
        }
        document.querySelectorAll('[data-gantt-scale]').forEach(function (button) {
            button.classList.toggle('is-active', button.dataset.ganttScale === scale);
        });
        if (ganttReady) { gantt.render(); }
    }

    function chartData() {
        if (!activeDetail || activeDetail.taskId == null) { return []; }
        var assignment = assignmentById(activeDetail.assignmentId);
        var tasks = assignment && displayedTasks(assignment);
        var rootTask = assignment && findDisplayedTask(assignment, activeDetail.taskId);
        if (!assignment || !tasks || !rootTask) { return []; }
        var included = descendantsOf(rootTask.id, tasks);
        return tasks.filter(function (task) { return included[idKey(task.id)]; }).map(function (task) {
            var chartId = 'breakdown-' + assignment.assignmentId + '-' + idKey(task.id);
            var isSelected = idKey(task.id) === idKey(rootTask.id);
            return {
                id: chartId,
                text: task.title,
                start_date: task.plannedStart,
                duration: dayCount(task.plannedStart, task.plannedEnd),
                progress: Math.max(0, Math.min(1, (Number(task.progressPct) || 0) / 100)),
                type: gantt.config.types.task,
                parent: isSelected ? 0 : 'breakdown-' + assignment.assignmentId + '-' + idKey(task.parentId),
                open: true,
                readonly: !isEditable(assignment),
                bscAssignmentId: Number(assignment.assignmentId),
                bscTaskId: idKey(task.id),
                bscRoot: isSelected
            };
        });
    }

    function initializeGantt() {
        if (ganttReady || !window.gantt || !ganttHost) { return; }
        gantt = window.gantt;
        gantt.setSkin('material');
        gantt.config.date_format = '%Y-%m-%d';
        gantt.config.grid_width = 390;
        gantt.config.row_height = 42;
        gantt.config.bar_height = 22;
        gantt.config.scale_height = 58;
        gantt.config.show_progress = true;
        gantt.config.readonly = false;
        gantt.config.drag_move = true;
        gantt.config.drag_resize = true;
        gantt.config.drag_progress = true;
        gantt.config.details_on_create = false;
        gantt.config.details_on_dblclick = false;
        gantt.config.columns = [
            { name: 'text', label: 'Task', tree: true, width: '*', resize: true },
            { name: 'start_date', label: 'Start', align: 'center', width: 94 },
            { name: 'duration', label: 'Days', align: 'center', width: 58 }
        ];
        gantt.templates.task_class = function (start, end, task) {
            if (task.bscRoot) { return 'ew-gantt-root'; }
            return task.readonly ? 'ew-gantt-locked' : 'ew-gantt-draft';
        };
        gantt.templates.task_text = function (start, end, task) {
            return escapeHtml(task.text || '');
        };
        gantt.attachEvent('onBeforeTaskDrag', function (id) {
            var task = gantt.getTask(id);
            return Boolean(task && !task.readonly);
        });
        gantt.attachEvent('onAfterTaskDrag', function (id, mode) {
            var chartTask = gantt.getTask(id);
            if (!chartTask || !chartTask.bscTaskId) { return; }
            var assignment = assignments.find(function (item) { return Number(item.assignmentId) === Number(chartTask.bscAssignmentId); });
            if (!assignment || !isEditable(assignment)) { return; }
            var task = (assignment.workingTasks || []).find(function (item) { return idKey(item.id) === idKey(chartTask.bscTaskId); });
            if (!task) { return; }
            if (mode === gantt.config.drag_mode.progress) {
                task.progressPct = Math.round((Number(chartTask.progress) || 0) * 100);
            } else {
                task.plannedStart = dateOnly(chartTask.start_date);
                task.plannedEnd = dateOnly(addDays(chartTask.end_date, -1));
            }
            renderAll(false);
            showAppAlert(mode === gantt.config.drag_mode.progress ? 'Progress updated in your draft.' : 'Schedule updated in your draft.', 'success');
        });
        gantt.attachEvent('onTaskDblClick', function (id) {
            var chartTask = gantt.getTask(id);
            if (!chartTask || chartTask.readonly) { return false; }
            openTaskModal(chartTask.bscAssignmentId, chartTask.bscTaskId);
            return false;
        });
        gantt.init('ewGantt');
        ganttReady = true;
        setScale(chartScale);
    }

    function renderChart() {
        if (!activeDetail || activeDetail.mode !== 'report' || activeDetail.reportView !== 'chart' || !ganttHost) { return; }
        initializeGantt();
        if (!ganttReady) {
            if (emptyState) {
                emptyState.hidden = false;
                emptyState.querySelector('strong').textContent = 'Chart unavailable';
                emptyState.querySelector('p').textContent = 'The task details remain available. Refresh the page to retry the chart.';
            }
            return;
        }

        var data = chartData();
        gantt.clearAll();
        if (data.length === 0) {
            if (emptyState) { emptyState.hidden = false; }
            return;
        }
        if (emptyState) { emptyState.hidden = true; }
        gantt.parse({ tasks: data, links: [] });
        gantt.setSizes();
    }

    function renderMetrics() {
        var all = [];
        assignments.forEach(function (assignment) {
            (assignment.workingTasks || []).forEach(function (task) { all.push(task); });
        });
        var count = root.querySelector('[data-breakdown-count]');
        var completed = root.querySelector('[data-completed-count]');
        if (count) { count.textContent = String(all.length); }
        if (completed) { completed.textContent = String(all.filter(function (task) { return Number(task.progressPct) >= 100; }).length); }
    }

    function renderAll(updateChart) {
        assignments.forEach(renderAssignment);
        renderMetrics();
        renderTaskDetails();
        if (updateChart !== false) { renderChart(); }
    }

    function assignmentById(assignmentId) {
        return assignments.find(function (assignment) { return Number(assignment.assignmentId) === Number(assignmentId); }) || null;
    }

    function findTask(assignment, taskId) {
        return (assignment.workingTasks || []).find(function (task) { return idKey(task.id) === idKey(taskId); }) || null;
    }

    function findDisplayedTask(assignment, taskId) {
        return displayedTasks(assignment).find(function (task) { return idKey(task.id) === idKey(taskId); }) || null;
    }

    function openTaskDetails(assignment, taskId) {
        var task = assignment && taskId != null ? findDisplayedTask(assignment, taskId) : null;
        if (!assignment || (taskId != null && !task) || !detailPanel) { return; }
        detailReturnFocus = document.activeElement;
        activeDetail = { assignmentId: Number(assignment.assignmentId), taskId: idKey(taskId), taskKey: task ? idKey(task.taskKey) : '', mode: 'details', reportView: 'chart' };
        renderTaskDetails();
        detailPanel.hidden = false;
        detailPanel.setAttribute('aria-hidden', 'false');
        if (detailBackdrop) { detailBackdrop.hidden = false; }
        window.requestAnimationFrame(function () {
            detailPanel.classList.add('is-open');
            var closeButton = detailPanel.querySelector('[data-detail-close]');
            if (closeButton) { closeButton.focus(); }
        });
    }

    function closeTaskDetails() {
        if (!detailPanel) { return; }
        detailPanel.classList.remove('is-open');
        detailPanel.setAttribute('aria-hidden', 'true');
        if (detailBackdrop) { detailBackdrop.hidden = true; }
        activeDetail = null;
        window.setTimeout(function () {
            if (!activeDetail) {
                detailPanel.hidden = true;
                if (detailReturnFocus && document.contains(detailReturnFocus)) { detailReturnFocus.focus(); }
            }
        }, 180);
    }

    function renderTaskDetails() {
        if (!activeDetail || !detailPanel || !detailBody) { return; }
        var assignment = assignmentById(activeDetail.assignmentId);
        var task = assignment && activeDetail.taskId != null ? findDisplayedTask(assignment, activeDetail.taskId) : null;
        if (!task && assignment && activeDetail.taskKey) {
            task = displayedTasks(assignment).find(function (item) { return idKey(item.taskKey) === idKey(activeDetail.taskKey); }) || null;
        }
        if (task) {
            activeDetail.taskId = idKey(task.id);
            activeDetail.taskKey = idKey(task.taskKey);
        }
        if (!assignment || (activeDetail.taskId != null && !task)) {
            closeTaskDetails();
            return;
        }
        var tasks = displayedTasks(assignment);
        var parent = task && task.parentId != null ? tasks.find(function (item) { return idKey(item.id) === idKey(task.parentId); }) : null;
        var children = task
            ? tasks.filter(function (item) { return idKey(item.parentId) === idKey(task.id); })
            : tasks.filter(function (item) { return item.parentId == null; });
        var selected = selectedVersion(assignment);
        var version = isViewingLatest(assignment) ? latestVersion(assignment) : selected;
        var reportMode = activeDetail.mode === 'report';
        if (detailKicker) { detailKicker.textContent = 'TASK DETAILS'; }
        detailPanel.setAttribute('aria-labelledby', reportMode && task ? 'ewTaskReportTitle' : 'ewTaskDetailTitle');
        var versionStatus = version ? version.status : 'draft';
        var versionLabel = version ? version.label : 'v1.0';
        var stateLabel = versionStatus === 'submitted' ? 'Submitted' : (versionStatus === 'superseded' ? 'Archived' : 'Draft');
        if (detailVersion) {
            detailVersion.innerHTML = '<span class="ew-report-status is-' + escapeHtml(versionStatus) + '">' + stateLabel + ' ' + escapeHtml(versionLabel) + '</span>';
        }
        var detailSummary = task
            ? '<span class="ew-task-detail-parent">' + escapeHtml(parent ? parent.title : ((assignment.wbsCode ? assignment.wbsCode + ' · ' : '') + assignment.taskDescription)) + '</span>'
                + '<h2 id="ewTaskDetailTitle">' + escapeHtml(task.title) + '</h2>'
                + '<p class="ew-task-detail-description">' + escapeHtml(task.description || 'No description added.') + '</p>'
                + '<div class="ew-detail-stats"><div><small>Schedule</small><strong>' + escapeHtml(task.plannedStart) + ' – ' + escapeHtml(task.plannedEnd) + '</strong></div><div><small>Task type</small><strong>' + escapeHtml(taskTypeLabel(task)) + '</strong></div>'
                + ((task.taskType || 'daily') === 'daily' ? '<div><small>Planned time</small><strong>' + (Number(task.estimatedHours) || 0).toFixed(2) + ' hours</strong></div>' : '')
                + '<div><small>Progress</small><strong>' + Math.round(Number(task.progressPct) || 0) + '%</strong></div></div>'
                + '<section class="ew-detail-section"><h3>Reason for this plan</h3><p>' + escapeHtml(task.reason || 'No reason added.') + '</p></section>'
            : '<span class="ew-task-detail-parent">Assigned BSC task · ' + escapeHtml(assignment.wbsCode || 'WBS') + '</span>'
                + '<h2 id="ewTaskDetailTitle">' + escapeHtml(assignment.taskDescription || 'Assigned task') + '</h2>'
                + '<p class="ew-task-detail-description">' + escapeHtml(assignment.measurementName || 'Break this responsibility into scheduled steps for your plan.') + '</p>'
                + '<div class="ew-detail-stats"><div><small>Assigned progress</small><strong>' + assignmentProgress(assignment) + '%</strong></div><div><small>Target</small><strong>' + Math.round(Number(assignment.targetPct) || 0) + '%</strong></div><div><small>Actual</small><strong>' + Math.round(Number(assignment.actualPct) || 0) + '%</strong></div></div>'
                + '<section class="ew-detail-section"><h3>Assignment</h3><p>' + escapeHtml([assignment.departmentName, assignment.level, assignment.corporateKpiName].filter(Boolean).join(' · ') || 'No additional assignment details.') + '</p></section>';
        detailBody.innerHTML = detailSummary
            + '<section class="ew-detail-section"><h3>Subtasks <span>' + children.length + '</span></h3>'
            + (children.length ? '<ul>' + children.map(function (child) { return '<li><span>' + escapeHtml(child.title) + '</span><small>' + escapeHtml(child.plannedStart) + ' – ' + escapeHtml(child.plannedEnd) + '</small></li>'; }).join('') + '</ul>' : '<p>No subtasks yet. Add a subtask to keep breaking this work into manageable steps.</p>')
            + '</section>';
        detailBody.hidden = reportMode;
        if (reportPane) { reportPane.hidden = !reportMode || !task; }
        detailPanel.querySelectorAll('[data-detail-tab]').forEach(function (tab) {
            var active = tab.dataset.detailTab === (reportMode ? 'report' : 'details');
            tab.setAttribute('aria-selected', active ? 'true' : 'false');
            tab.tabIndex = active ? 0 : -1;
            if (tab.dataset.detailTab === 'report') { tab.disabled = !task; }
        });
        renderTaskReport(assignment, task, version);
        var addButton = detailPanel.querySelector('[data-detail-add-subtask]');
        if (addButton) {
            addButton.disabled = !isEditable(assignment);
            addButton.title = isEditable(assignment) ? 'Add a subtask under this task' : 'Submitted plans are read only';
            addButton.closest('footer').hidden = reportMode;
        }
    }

    function taskStatus(task) {
        var progress = Number(task && task.progressPct) || 0;
        return {
            label: progress >= 100 ? 'Completed' : (progress > 0 ? 'In progress' : 'Not started'),
            className: progress >= 100 ? 'is-complete' : (progress > 0 ? 'is-progress' : 'is-pending')
        };
    }

    function renderTaskReport(assignment, task, version) {
        if (!reportPane || !task) { return; }
        var title = reportPane.querySelector('[data-report-task-title]');
        var state = reportPane.querySelector('[data-report-task-state]');
        var schedule = reportPane.querySelector('[data-report-task-schedule]');
        var versionStatus = version ? version.status : 'draft';
        var stateLabel = versionStatus === 'submitted' ? 'Submitted' : (versionStatus === 'superseded' ? 'Archived' : 'Draft');
        var versionLabel = version ? version.label : 'v1.0';
        var taskState = taskStatus(task);
        var cadence = taskTypeLabel(task);
        var scheduleDetails = task.scheduleDetails || {};
        if (task.taskType === 'weekly' && scheduleDetails.scheduleWeek) { cadence += ' · ' + scheduleDetails.scheduleWeek; }
        else if (task.taskType === 'monthly' && scheduleDetails.scheduleMonth) { cadence += ' · ' + scheduleDetails.scheduleMonth + ' · Week ' + (scheduleDetails.monthWeek || '1'); }
        else if (task.taskType === 'quarterly' && scheduleDetails.scheduleQuarter) { cadence += ' · Q' + scheduleDetails.scheduleQuarter + ' ' + (scheduleDetails.scheduleYear || ''); }
        if (title) { title.textContent = task.title; }
        if (state) {
            state.innerHTML = '<span class="ew-report-status is-' + escapeHtml(versionStatus) + '">' + stateLabel + ' ' + escapeHtml(versionLabel) + '</span>'
                + '<span class="ew-task-state ' + taskState.className + '">' + taskState.label + ' · ' + Math.round(Number(task.progressPct) || 0) + '%</span>';
        }
        if (schedule) { schedule.textContent = cadence + ' · ' + task.plannedStart + ' – ' + task.plannedEnd; }
        if (activeDetail.mode === 'report') {
            var reportView = activeDetail.reportView || 'chart';
            if (reportChartView) { reportChartView.hidden = reportView !== 'chart'; }
            if (reportHeatmapView) { reportHeatmapView.hidden = reportView !== 'heatmap'; }
            reportPane.querySelectorAll('[data-report-view]').forEach(function (button) {
                var active = button.dataset.reportView === reportView;
                button.classList.toggle('is-active', active);
                button.setAttribute('aria-pressed', active ? 'true' : 'false');
            });
            if (reportView === 'chart') { renderChart(); }
            else { renderTaskActivity(); }
        }
    }

    function setTaskTreeCollapsed(assignment, collapsed) {
        if (!assignment) { return; }
        var tasks = displayedTasks(assignment);
        var parentIds = Object.create(null);
        tasks.forEach(function (task) {
            if (task.parentId != null) { parentIds[idKey(task.parentId)] = true; }
        });
        Object.keys(parentIds).forEach(function (taskId) {
            var key = taskCollapseKey(assignment.assignmentId, taskId);
            if (collapsed) { collapsedTasks[key] = true; }
            else { delete collapsedTasks[key]; }
        });
        renderAll();
    }

    function eventsForActiveTask() {
        if (!activeDetail || activeDetail.taskId == null) { return []; }
        var assignment = assignmentById(activeDetail.assignmentId);
        var task = assignment && findDisplayedTask(assignment, activeDetail.taskId);
        if (!task) { return []; }
        return (Array.isArray(window.BSC_TASK_ACTIVITY) ? window.BSC_TASK_ACTIVITY : []).filter(function (event) {
            return Number(event.assignmentId) === Number(activeDetail.assignmentId) && idKey(event.taskKey) === idKey(task.taskKey);
        }).sort(function (left, right) { return String(left.createdAt).localeCompare(String(right.createdAt)); });
    }

    function activityCounts(events) {
        var counts = Object.create(null);
        events.forEach(function (event) {
            var key = String(event.date || '').slice(0, 10);
            if (key) { counts[key] = (counts[key] || 0) + 1; }
        });
        return counts;
    }

    function renderActivityFallback(host, events, reportDetailsId) {
        var countByDate = activityCounts(events);
        var max = Object.keys(countByDate).reduce(function (value, date) { return Math.max(value, countByDate[date]); }, 0);
        var today = new Date();
        var start = addDays(today, -364);
        start.setDate(start.getDate() - ((start.getDay() + 6) % 7));
        var weeks = [];
        var previousMonth = '';
        for (var week = 0; week < 53; week++) {
            var weekDate = addDays(start, week * 7);
            var monthLabel = '';
            var cells = [];
            for (var day = 0; day < 7; day++) {
                var date = addDays(weekDate, day);
                var monthKey = date.getFullYear() + '-' + date.getMonth();
                if (monthKey !== previousMonth) {
                    monthLabel = new Intl.DateTimeFormat(undefined, { month: 'short' }).format(date);
                    previousMonth = monthKey;
                }
                var key = dateOnly(date);
                var count = countByDate[key] || 0;
                var level = count === 0 ? 0 : (max < 2 || count === 1 ? 1 : (count < 4 ? 2 : (count < 7 ? 3 : 4)));
                var dayAction = reportDetailsId
                    ? 'data-dashboard-activity-day="' + key + '" data-dashboard-activity-details-id="' + escapeHtml(reportDetailsId) + '"'
                    : 'data-activity-day="' + key + '"';
                cells.push('<button type="button" class="ew-activity-cell" data-level="' + level + '" ' + dayAction + ' title="' + count + ' task change' + (count === 1 ? '' : 's') + ' · ' + key + '" aria-label="' + count + ' task changes on ' + key + '"></button>');
            }
            weeks.push('<div class="ew-activity-week"><span class="ew-activity-month">' + escapeHtml(monthLabel) + '</span>' + cells.join('') + '</div>');
        }
        host.innerHTML = '<div class="ew-activity-fallback"><div class="ew-activity-weekdays" aria-hidden="true"><span>Mon</span><span></span><span>Wed</span><span></span><span>Fri</span><span></span><span></span></div><div class="ew-activity-weeks">' + weeks.join('') + '</div></div>';
    }

    function activityEventLabel(type) {
        return ({
            task_created: 'Task added',
            progress_updated: 'Progress changed',
            status_changed: 'Status changed',
            task_updated: 'Task updated',
            task_removed: 'Task removed'
        })[type] || 'Task changed';
    }

    function activityValueMarkup(value) {
        if (value == null || value === '') { return '<span class="ew-activity-no-value">—</span>'; }
        var parsed = value;
        if (typeof value === 'string') {
            try { parsed = JSON.parse(value); } catch (error) { parsed = value; }
        }
        if (!parsed || typeof parsed !== 'object') { return '<span>' + escapeHtml(parsed) + '</span>'; }
        var labels = { plannedStart: 'Start', plannedEnd: 'Finish', progressPct: 'Progress', scheduleDetails: 'Schedule', taskType: 'Task type', estimatedHours: 'Planned hours', parentTask: 'Parent' };
        var rows = Object.keys(parsed).map(function (key) {
            var display = parsed[key];
            if (key === 'scheduleDetails') {
                return '<li><small>Schedule</small><span class="ew-activity-schedule">' + escapeHtml(scheduleDetailsLabel(display)) + '</span></li>';
            }
            if (key === 'taskType') { display = taskTypeLabel({ taskType: display }); }
            if (display && typeof display === 'object') { display = JSON.stringify(display); }
            if (key === 'progressPct') { display += '%'; }
            return '<li><small>' + escapeHtml(labels[key] || key.charAt(0).toUpperCase() + key.slice(1)) + '</small><span>' + escapeHtml(display) + '</span></li>';
        }).join('');
        return rows ? '<ul class="ew-activity-value-list">' + rows + '</ul>' : '<span>Task details saved</span>';
    }

    function scheduleDetailsLabel(value) {
        var details = value;
        if (typeof details === 'string') {
            try { details = JSON.parse(details); } catch (error) { details = null; }
        }
        if (!details || typeof details !== 'object') { return 'Schedule updated'; }

        var weekdayNames = ['', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        var startDay = Number(details.scheduleStartDay);
        var endDay = Number(details.scheduleEndDay);
        var dayRange = startDay >= 1 && startDay <= 7 && endDay >= startDay && endDay <= 7
            ? (weekdayNames[startDay] === weekdayNames[endDay] ? weekdayNames[startDay] : weekdayNames[startDay] + '–' + weekdayNames[endDay])
            : '';
        var monthFormatter = new Intl.DateTimeFormat(undefined, { month: 'long', year: 'numeric' });

        function dateRangeLabel(start, end) {
            var sameYear = start.getFullYear() === end.getFullYear();
            var sameMonth = sameYear && start.getMonth() === end.getMonth();
            var startOptions = sameYear ? { month: 'short', day: 'numeric' } : { month: 'short', day: 'numeric', year: 'numeric' };
            var endOptions = sameMonth ? { day: 'numeric', year: 'numeric' } : { month: 'short', day: 'numeric', year: 'numeric' };
            var startLabel = new Intl.DateTimeFormat(undefined, startOptions).format(start);
            var endLabel = new Intl.DateTimeFormat(undefined, endOptions).format(end);
            return startLabel + '–' + endLabel;
        }

        var weekMatch = String(details.scheduleWeek || '').match(/^(\d{4})-W(\d{2})$/);
        if (weekMatch) {
            var weekStart = isoWeekStart(details.scheduleWeek);
            var firstDay = startDay >= 1 && startDay <= 7 ? addDays(weekStart, startDay - 1) : weekStart;
            var lastDay = endDay >= 1 && endDay <= 7 ? addDays(weekStart, endDay - 1) : addDays(weekStart, 6);
            var weekLabel = 'Week ' + Number(weekMatch[2]) + ' · ' + dateRangeLabel(firstDay, lastDay);
            return weekLabel + (dayRange ? ' · ' + dayRange : '');
        }

        var monthMatch = String(details.scheduleMonth || '').match(/^(\d{4})-(\d{2})$/);
        if (monthMatch) {
            var monthDate = new Date(Number(monthMatch[1]), Number(monthMatch[2]) - 1, 1);
            var monthLabel = monthFormatter.format(monthDate);
            var monthWeek = Number(details.monthWeek);
            var monthParts = [monthLabel];
            if (monthWeek >= 1 && monthWeek <= 6) {
                var bounds = monthWeekBounds(details.scheduleMonth, monthWeek);
                var selectedStart = startDay >= 1 && startDay <= 7 ? addDays(bounds.anchor, startDay - 1) : bounds.min;
                var selectedEnd = endDay >= 1 && endDay <= 7 ? addDays(bounds.anchor, endDay - 1) : bounds.max;
                selectedStart = new Date(Math.max(bounds.min.getTime(), Math.min(bounds.max.getTime(), selectedStart.getTime())));
                selectedEnd = new Date(Math.max(bounds.min.getTime(), Math.min(bounds.max.getTime(), selectedEnd.getTime())));
                monthParts.push('Week ' + monthWeek + ' · ' + dateRangeLabel(selectedStart, selectedEnd));
            }
            if (dayRange) { monthParts.push(dayRange); }
            return monthParts.join(' · ');
        }

        var quarter = Number(details.scheduleQuarter);
        var year = Number(details.scheduleYear);
        if (quarter >= 1 && quarter <= 4 && year >= 2000) { return 'Q' + quarter + ' · ' + year; }

        return 'Schedule updated';
    }

    function renderActivityDetails(host, events, day) {
        if (!host) { return; }
        events = (events || []).filter(function (event) { return String(event.date || '').slice(0, 10) === day; });
        var formattedDay = new Date(day + 'T00:00:00').toLocaleDateString(undefined, { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
        if (!events.length) {
            host.innerHTML = '<div class="ew-activity-day-heading"><strong>' + escapeHtml(formattedDay) + '</strong><span>No saved task changes on this day.</span></div>';
            return;
        }
        host.innerHTML = '<div class="ew-activity-day-heading"><strong>' + escapeHtml(formattedDay) + '</strong><span>' + events.length + ' saved change' + (events.length === 1 ? '' : 's') + '</span></div>'
            + '<div class="ew-activity-event-list">' + events.map(function (event) {
                var time = String(event.createdAt || '').slice(11, 16);
                return '<article class="ew-activity-event"><span class="ew-activity-event-mark is-' + escapeHtml(event.eventType) + '"><i class="fas fa-' + (event.eventType === 'status_changed' ? 'circle-check' : (event.eventType === 'task_created' ? 'plus' : (event.eventType === 'task_removed' ? 'minus' : 'arrow-right-arrow-left'))) + '" aria-hidden="true"></i></span><div class="ew-activity-event-content"><div><strong>' + escapeHtml(activityEventLabel(event.eventType)) + '</strong><time>' + escapeHtml(time) + '</time></div><small>' + escapeHtml(event.taskTitle || 'Task') + '</small><div class="ew-activity-event-values"><section><small>Before</small>' + activityValueMarkup(event.oldValue) + '</section><i class="fas fa-arrow-right" aria-hidden="true"></i><section><small>After</small>' + activityValueMarkup(event.newValue) + '</section></div></div></article>';
            }).join('') + '</div>';
    }

    function renderTaskActivityDetails(day) {
        renderActivityDetails(root.querySelector('[data-task-activity-details]'), eventsForActiveTask(), day);
    }

    function renderDashboardActivityDetails(detailsId, day) {
        var state = reportActivityStates[String(detailsId)];
        var host = state && state.host;
        if (state && host) { renderActivityDetails(host, state.events, day); }
    }

    function allEventsForAssignment(assignment) {
        return (Array.isArray(window.BSC_TASK_ACTIVITY) ? window.BSC_TASK_ACTIVITY : []).filter(function (event) {
            return Number(event.assignmentId) === Number(assignment.assignmentId);
        }).sort(function (left, right) { return String(left.createdAt).localeCompare(String(right.createdAt)); });
    }

    function destroyDashboardReport() {
        Object.keys(reportGanttInstances).forEach(function (key) {
            var chart = reportGanttInstances[key];
            if (chart && typeof chart.destructor === 'function') {
                try { chart.destructor(); } catch (error) { /* Report chart cleanup is best-effort. */ }
            }
            delete reportGanttInstances[key];
        });
        Object.keys(reportHeatmapInstances).forEach(function (key) {
            var calendar = reportHeatmapInstances[key];
            if (calendar && typeof calendar.destroy === 'function') {
                try { calendar.destroy(); } catch (error) { /* Report heatmap cleanup is best-effort. */ }
            }
            delete reportHeatmapInstances[key];
        });
        reportActivityStates = Object.create(null);
    }

    function dashboardReportChartData(assignment, chart) {
        var tasks = displayedTasks(assignment) || [];
        var usable = tasks.filter(function (task) { return task.plannedStart && task.plannedEnd; });
        if (!usable.length) { return []; }
        var rootId = 'report-assignment-' + Number(assignment.assignmentId);
        var minStart = usable.reduce(function (value, task) { return task.plannedStart < value ? task.plannedStart : value; }, usable[0].plannedStart);
        var maxEnd = usable.reduce(function (value, task) { return task.plannedEnd > value ? task.plannedEnd : value; }, usable[0].plannedEnd);
        var children = Object.create(null);
        usable.forEach(function (task) {
            if (task.parentId != null) { children[idKey(task.parentId)] = true; }
        });
        return [{
            id: rootId,
            text: assignment.taskDescription || assignment.wbsCode || 'Assigned task',
            start_date: minStart,
            duration: dayCount(minStart, maxEnd),
            progress: Math.max(0, Math.min(1, assignmentProgress(assignment) / 100)),
            type: chart.config.types.project,
            open: true,
            readonly: true,
            bscRoot: true
        }].concat(usable.map(function (task) {
            var chartId = 'report-task-' + Number(assignment.assignmentId) + '-' + idKey(task.id);
            var parentTask = task.parentId == null ? null : usable.find(function (item) { return idKey(item.id) === idKey(task.parentId); });
            return {
                id: chartId,
                text: task.title,
                start_date: task.plannedStart,
                duration: dayCount(task.plannedStart, task.plannedEnd),
                progress: Math.max(0, Math.min(1, (Number(task.progressPct) || 0) / 100)),
                type: children[idKey(task.id)] ? chart.config.types.project : chart.config.types.task,
                parent: parentTask ? 'report-task-' + Number(assignment.assignmentId) + '-' + idKey(parentTask.id) : rootId,
                open: true,
                readonly: true,
                bscRoot: false
            };
        }));
    }

    function setReportChartScale(chart, scale) {
        if (!chart) { return; }
        if (scale === 'day') {
            chart.config.scales = [
                { unit: 'month', step: 1, format: '%F %Y' },
                { unit: 'day', step: 1, format: '%d %D' }
            ];
            chart.config.min_column_width = 52;
        } else if (scale === 'month') {
            chart.config.scales = [
                { unit: 'year', step: 1, format: '%Y' },
                { unit: 'month', step: 1, format: '%F' }
            ];
            chart.config.min_column_width = 75;
        } else {
            chart.config.scales = [
                { unit: 'month', step: 1, format: '%F %Y' },
                { unit: 'week', step: 1, format: function (date) { return 'Week ' + chart.date.getWeek(date); } }
            ];
            chart.config.min_column_width = 48;
        }
        chart.render();
    }

    function renderDashboardGantt(host, assignment) {
        var ganttFactory = window.Gantt;
        if (!ganttFactory || typeof ganttFactory.getGanttInstance !== 'function') {
            host.innerHTML = '<div class="ew-report-empty"><i class="fas fa-circle-exclamation" aria-hidden="true"></i><strong>Gantt chart unavailable</strong><span>Reload the page to retry the chart library.</span></div>';
            return;
        }
        var chart = ganttFactory.getGanttInstance();
        reportGanttInstances[host.id] = chart;
        chart.setSkin('material');
        chart.config.date_format = '%Y-%m-%d';
        chart.config.grid_width = 370;
        chart.config.row_height = 40;
        chart.config.bar_height = 21;
        chart.config.scale_height = 54;
        chart.config.show_progress = true;
        chart.config.readonly = true;
        chart.config.drag_move = false;
        chart.config.drag_resize = false;
        chart.config.drag_progress = false;
        chart.config.details_on_create = false;
        chart.config.details_on_dblclick = false;
        chart.config.columns = [
            { name: 'text', label: 'Task', tree: true, width: '*', resize: true },
            { name: 'start_date', label: 'Start', align: 'center', width: 96 },
            { name: 'duration', label: 'Days', align: 'center', width: 56 }
        ];
        chart.templates.task_class = function (start, end, task) { return task.bscRoot ? 'ew-gantt-root' : 'ew-gantt-locked'; };
        chart.templates.task_text = function (start, end, task) { return escapeHtml(task.text || ''); };
        chart.init(host.id);
        var data = dashboardReportChartData(assignment, chart);
        if (!data.length) {
            host.innerHTML = '<div class="ew-report-empty"><i class="fas fa-calendar-plus" aria-hidden="true"></i><strong>No scheduled breakdown tasks</strong><span>Add breakdown tasks to build this timeline.</span></div>';
            return;
        }
        chart.parse({ tasks: data, links: [] });
        setReportChartScale(chart, 'week');
        chart.setSizes();
    }

    function renderDashboardHeatmap(host, detailsHost, events) {
        if (!host || !detailsHost) { return; }
        var detailsId = detailsHost.dataset.dashboardActivityDetails || detailsHost.id;
        reportActivityStates[detailsId] = { host: detailsHost, events: events || [] };
        if (!window.CalHeatmap) {
            renderActivityFallback(host, events, detailsId);
            renderDashboardActivityDetails(detailsId, dateOnly(new Date()));
            return;
        }
        var counts = activityCounts(events || []);
        var entries = Object.keys(counts).map(function (day) { return { date: new Date(day + 'T00:00:00'), count: counts[day] }; });
        var today = new Date();
        var calendar = new window.CalHeatmap();
        reportHeatmapInstances[host.id] = calendar;
        if (typeof calendar.on === 'function') {
            calendar.on('click', function (event, timestamp) {
                renderDashboardActivityDetails(detailsId, dateOnly(new Date(timestamp)));
            });
        }
        var options = {
            itemSelector: '#' + host.id,
            date: { start: new Date(today.getFullYear(), today.getMonth() - 11, 1) },
            range: 12,
            domain: { type: 'month', gutter: 7, label: { position: 'top' } },
            subDomain: { type: 'day', radius: 2, width: 10, height: 10, gutter: 3 },
            data: { source: entries, x: 'date', y: 'count' },
            scale: { color: { type: 'threshold', domain: [1, 2, 4, 7], range: ['#eef2f7', '#d6e5f6', '#a8c8eb', '#6f9fd5', '#2d66a7'] } }
        };
        var plugins = [];
        if (window.Tooltip) {
            plugins.push([window.Tooltip, { text: function (timestamp, value, dayjsDate) {
                return (Number(value) || 0) + ' task change' + (Number(value) === 1 ? '' : 's') + ' on ' + dayjsDate.format('LL');
            } }]);
        }
        try {
            var paintResult = calendar.paint(options, plugins);
            if (paintResult && typeof paintResult.then === 'function') {
                paintResult.then(function () {
                    if (!host.querySelector('svg, .ch-container')) { renderActivityFallback(host, events, detailsId); }
                    renderDashboardActivityDetails(detailsId, dateOnly(today));
                }).catch(function () {
                    renderActivityFallback(host, events, detailsId);
                });
            } else {
                window.setTimeout(function () {
                    if (!host.querySelector('svg, .ch-container')) { renderActivityFallback(host, events, detailsId); }
                    renderDashboardActivityDetails(detailsId, dateOnly(today));
                }, 1200);
            }
        } catch (error) {
            renderActivityFallback(host, events, detailsId);
            renderDashboardActivityDetails(detailsId, dateOnly(today));
        }
    }

    function renderDashboardReport() {
        if (!reportModalEl || !reportModalState) { return; }
        destroyDashboardReport();
        var title = reportModalEl.querySelector('[data-dashboard-report-title]');
        var copy = reportModalEl.querySelector('[data-dashboard-report-copy]');
        var overallHeatmap = reportModalEl.querySelector('[data-overall-report-heatmap]');
        var list = reportModalEl.querySelector('[data-dashboard-report-list]');
        var overall = reportModalState.mode === 'overall';
        var selected = overall ? assignments : [assignmentById(reportModalState.assignmentId)].filter(Boolean);
        if (title) { title.textContent = overall ? 'Overall report' : (selected[0] ? selected[0].taskDescription || selected[0].wbsCode || 'Measurement report' : 'Measurement report'); }
        if (copy) { copy.textContent = overall ? 'Review the scheduled work and saved task changes across all your assigned measurements.' : 'Review this measurement’s schedule and saved task changes.'; }
        if (overallHeatmap) { overallHeatmap.hidden = !overall; }
        if (list) {
            if (!selected.length) {
                list.innerHTML = '<div class="ew-report-empty"><i class="fas fa-inbox" aria-hidden="true"></i><strong>No assigned measurements</strong><span>Assigned work will appear here when it is available.</span></div>';
                return;
            }
            list.innerHTML = selected.map(function (assignment, index) {
                var chartId = 'ewDashboardGantt' + Number(assignment.assignmentId);
                var heatId = 'ewDashboardHeatmap' + Number(assignment.assignmentId);
                var detailId = 'ewDashboardActivityDetails' + Number(assignment.assignmentId);
                var events = allEventsForAssignment(assignment);
                return '<section class="ew-dashboard-report-card"><header class="ew-dashboard-report-heading"><div><span class="ew-kicker">' + escapeHtml(assignment.wbsCode || 'MEASUREMENT ' + (index + 1)) + '</span><h3>' + escapeHtml(assignment.taskDescription || assignment.measurementName || 'Assigned task') + '</h3><p>' + escapeHtml(assignment.measurementName || 'Scheduled breakdown') + ' · ' + (displayedTasks(assignment) || []).length + ' breakdown tasks</p></div><span class="ew-report-progress">' + assignmentProgress(assignment) + '% progress</span></header>'
                    + '<div class="ew-dashboard-chart-toolbar"><div><strong>Gantt chart</strong><span>Scheduled work and child tasks</span></div><div class="ew-segmented" role="group" aria-label="Gantt chart time scale">' + ['day', 'week', 'month'].map(function (scale) { return '<button type="button" data-dashboard-scale="' + scale + '" data-dashboard-chart="' + chartId + '" class="' + (scale === 'week' ? 'is-active' : '') + '">' + scale.charAt(0).toUpperCase() + scale.slice(1) + '</button>'; }).join('') + '</div></div>'
                    + '<div id="' + chartId + '" class="ew-dashboard-gantt" aria-label="Gantt chart for ' + escapeHtml(assignment.taskDescription || 'assigned task') + '"></div>'
                    + (!overall ? '<div class="ew-dashboard-heatmap"><div class="ew-dashboard-report-heading"><div><strong>Calendar heatmap</strong><p>Saved progress, status, and task changes for this measurement.</p></div><div class="ew-activity-legend" aria-label="Activity legend"><span>Less</span><i data-level="0"></i><i data-level="1"></i><i data-level="2"></i><i data-level="3"></i><i data-level="4"></i><span>More</span></div></div><div class="ew-activity-scroll"><div id="' + heatId + '" class="ew-activity-heatmap" aria-label="Activity calendar for ' + escapeHtml(assignment.taskDescription || 'assigned task') + '"></div></div><div id="' + detailId + '" class="ew-task-activity-details" data-dashboard-activity-details="' + detailId + '"></div></div>' : '')
                    + '</section>';
            }).join('');
        }
        selected.forEach(function (assignment) {
            var chartHost = reportModalEl.querySelector('#ewDashboardGantt' + Number(assignment.assignmentId));
            if (chartHost) { renderDashboardGantt(chartHost, assignment); }
            if (!overall) {
                var heatHost = reportModalEl.querySelector('#ewDashboardHeatmap' + Number(assignment.assignmentId));
                var detailHost = reportModalEl.querySelector('#ewDashboardActivityDetails' + Number(assignment.assignmentId));
                renderDashboardHeatmap(heatHost, detailHost, allEventsForAssignment(assignment));
            }
        });
        if (overall && overallHeatmap) {
            var overallEvents = (Array.isArray(window.BSC_TASK_ACTIVITY) ? window.BSC_TASK_ACTIVITY : []).slice().sort(function (left, right) { return String(left.createdAt).localeCompare(String(right.createdAt)); });
            renderDashboardHeatmap(reportModalEl.querySelector('#ewOverallReportHeatmap'), overallHeatmap.querySelector('[data-dashboard-activity-details="overall"]'), overallEvents);
        }
    }

    function openDashboardReport(mode, assignmentId) {
        if (!reportModalEl || !reportModal) { return; }
        reportModalState = { mode: mode, assignmentId: assignmentId };
        reportModal.show();
    }

    function renderTaskActivity() {
        var host = root.querySelector('#ewTaskActivityHeatmap');
        if (!host || !activeDetail || activeDetail.mode !== 'report' || activeDetail.reportView !== 'heatmap') { return; }
        var events = eventsForActiveTask();
        var token = String(activeDetail.assignmentId) + ':' + String((findDisplayedTask(assignmentById(activeDetail.assignmentId), activeDetail.taskId) || {}).taskKey || '')
            + ':' + JSON.stringify(events.map(function (item) { return [item.createdAt, item.eventType, item.oldValue, item.newValue]; }));
        if (activityCalendarKey === token && (host.querySelector('svg, .ch-container, .ew-activity-fallback'))) { return; }
        if (taskActivityCalendar && typeof taskActivityCalendar.destroy === 'function') {
            try { taskActivityCalendar.destroy(); } catch (error) { /* Calendar cleanup is best-effort. */ }
        }
        taskActivityCalendar = null;
        activityCalendarKey = token;
        host.innerHTML = '';
        var today = new Date();
        var start = new Date(today.getFullYear(), today.getMonth() - 11, 1);
        if (!window.CalHeatmap) {
            renderActivityFallback(host, events);
            renderTaskActivityDetails(dateOnly(today));
            return;
        }
        var counts = activityCounts(events);
        var entries = Object.keys(counts).map(function (day) { return { date: new Date(day + 'T00:00:00'), count: counts[day] }; });
        taskActivityCalendar = new window.CalHeatmap();
        if (typeof taskActivityCalendar.on === 'function') {
            taskActivityCalendar.on('click', function (event, timestamp) {
                renderTaskActivityDetails(dateOnly(new Date(timestamp)));
            });
        }
        var options = {
            itemSelector: '#ewTaskActivityHeatmap',
            date: { start: start },
            range: 12,
            domain: { type: 'month', gutter: 7, label: { position: 'top' } },
            subDomain: { type: 'day', radius: 2, width: 10, height: 10, gutter: 3 },
            data: { source: entries, x: 'date', y: 'count' },
            scale: { color: { type: 'threshold', domain: [1, 2, 4, 7], range: ['#eef2f7', '#d6e5f6', '#a8c8eb', '#6f9fd5', '#2d66a7'] } }
        };
        var plugins = [];
        if (window.Tooltip) {
            plugins.push([window.Tooltip, {
                text: function (timestamp, value, dayjsDate) {
                    return (Number(value) || 0) + ' task change' + (Number(value) === 1 ? '' : 's') + ' on ' + dayjsDate.format('LL');
                }
            }]);
        }
        try {
            var paintResult = taskActivityCalendar.paint(options, plugins);
            if (paintResult && typeof paintResult.catch === 'function') {
                paintResult.then(function () {
                    if (token !== activityCalendarKey) { return; }
                    if (!host.querySelector('svg, .ch-container')) { renderActivityFallback(host, events); }
                    renderTaskActivityDetails(dateOnly(today));
                }).catch(function () {
                    if (token === activityCalendarKey) { renderActivityFallback(host, events); }
                });
            } else {
                window.setTimeout(function () {
                    if (token !== activityCalendarKey) { return; }
                    if (!host.querySelector('svg, .ch-container')) { renderActivityFallback(host, events); }
                    renderTaskActivityDetails(dateOnly(today));
                }, 1200);
            }
        } catch (error) {
            renderActivityFallback(host, events);
            renderTaskActivityDetails(dateOnly(today));
        }
    }

    function localDate(year, month, day) {
        return new Date(year, month, day);
    }

    function mondayOf(date) {
        var monday = new Date(date.getFullYear(), date.getMonth(), date.getDate());
        monday.setDate(monday.getDate() - ((monday.getDay() + 6) % 7));
        return monday;
    }

    function isoWeekStart(value) {
        var match = String(value || '').match(/^(\d{4})-W(\d{2})$/);
        if (!match) { return mondayOf(new Date()); }
        var jan4 = new Date(Number(match[1]), 0, 4);
        var firstMonday = mondayOf(jan4);
        firstMonday.setDate(firstMonday.getDate() + (Number(match[2]) - 1) * 7);
        return firstMonday;
    }

    function isoWeekValue(date) {
        var monday = mondayOf(date);
        var isoYear = addDays(monday, 3).getFullYear();
        var jan4 = new Date(isoYear, 0, 4);
        var weekOne = mondayOf(jan4);
        var weekNumber = Math.floor((monday.getTime() - weekOne.getTime()) / 604800000) + 1;
        return isoYear + '-W' + String(weekNumber).padStart(2, '0');
    }

    function monthWeekBounds(monthValue, weekNumber) {
        var match = String(monthValue || '').match(/^(\d{4})-(\d{2})$/);
        var current = new Date();
        var year = match ? Number(match[1]) : current.getFullYear();
        var month = match ? Number(match[2]) - 1 : current.getMonth();
        var first = localDate(year, month, 1);
        var last = localDate(year, month + 1, 0);
        var firstMonday = mondayOf(first);
        var monthWeeks = Math.ceil((((first.getDay() + 6) % 7) + last.getDate()) / 7);
        var safeWeek = Math.min(monthWeeks, Math.max(1, Number(weekNumber) || 1));
        var anchor = addDays(firstMonday, (safeWeek - 1) * 7);
        return {
            anchor: anchor,
            weekNumber: safeWeek,
            min: new Date(Math.max(first.getTime(), anchor.getTime())),
            max: new Date(Math.min(last.getTime(), addDays(anchor, 6).getTime()))
        };
    }

    function quarterBounds(quarter, year) {
        var q = Math.max(1, Math.min(4, Number(quarter) || 1));
        var y = Number(year) || new Date().getFullYear();
        return { min: localDate(y, (q - 1) * 3, 1), max: localDate(y, q * 3, 0) };
    }

    function setDateField(name, date) {
        var input = form && form.elements.namedItem(name);
        if (!input || !date) { return; }
        if (input._flatpickr) { input._flatpickr.setDate(date, false); }
        else { input.value = dateOnly(date); }
    }

    function scheduleBounds(type) {
        if (type === 'weekly') {
            var monday = isoWeekStart(form.elements.namedItem('schedule_week').value);
            return { anchor: monday, min: monday, max: addDays(monday, 6) };
        }
        if (type === 'monthly') {
            return monthWeekBounds(form.elements.namedItem('schedule_month').value, form.elements.namedItem('month_week').value);
        }
        if (type === 'quarterly') {
            return quarterBounds(form.elements.namedItem('schedule_quarter').value, form.elements.namedItem('schedule_year').value);
        }
        return null;
    }

    function syncWeekdayFromDate(input, date) {
        if (!input || !date || !form) { return; }
        var type = form.elements.namedItem('task_type').value;
        if (type !== 'weekly' && type !== 'monthly') { return; }
        var fieldName = input.name === 'planned_start' ? 'schedule_start_day' : 'schedule_end_day';
        var field = form.elements.namedItem(fieldName);
        if (field) { field.value = String(((date.getDay() + 6) % 7) + 1); }
    }

    function refreshScheduleControls(resetToSelectedDays) {
        if (!form) { return; }
        var typeField = form.elements.namedItem('task_type');
        var type = typeField ? typeField.value : 'daily';
        var dailyHours = form.querySelector('[data-daily-hours]');
        var hoursInput = form.elements.namedItem('estimated_hours');
        var isDaily = type === 'daily';
        if (dailyHours) { dailyHours.hidden = !isDaily; }
        if (hoursInput) {
            hoursInput.disabled = !isDaily;
            hoursInput.required = isDaily;
            if (!isDaily) { hoursInput.value = ''; }
        }
        var weekly = form.querySelector('[data-week-schedule]');
        var monthly = form.querySelector('[data-month-schedule]');
        var quarter = form.querySelector('[data-quarter-schedule]');
        var weekdays = form.querySelector('[data-weekdays]');
        if (weekly) { weekly.hidden = type !== 'weekly'; }
        if (monthly) { monthly.hidden = type !== 'monthly'; }
        if (quarter) { quarter.hidden = type !== 'quarterly'; }
        if (weekdays) { weekdays.hidden = type !== 'weekly' && type !== 'monthly'; }

        var now = new Date();
        var weekInput = form.elements.namedItem('schedule_week');
        var monthInput = form.elements.namedItem('schedule_month');
        var quarterInput = form.elements.namedItem('schedule_quarter');
        var yearInput = form.elements.namedItem('schedule_year');
        if (weekInput && !weekInput.value) { weekInput.value = isoWeekValue(now); }
        if (monthInput && !monthInput.value) { monthInput.value = now.getFullYear() + '-' + String(now.getMonth() + 1).padStart(2, '0'); }
        if (quarterInput && !quarterInput.value) { quarterInput.value = String(Math.floor(now.getMonth() / 3) + 1); }
        if (yearInput && !yearInput.value) { yearInput.value = String(now.getFullYear()); }
        var monthWeekInput = form.elements.namedItem('month_week');
        if (monthWeekInput && !monthWeekInput.value) {
            var firstOfMonth = localDate(now.getFullYear(), now.getMonth(), 1);
            monthWeekInput.value = String(Math.min(5, Math.floor((now.getDate() - 1 + ((firstOfMonth.getDay() + 6) % 7)) / 7) + 1));
        }

        var bounds = scheduleBounds(type);
        if (type === 'monthly' && bounds && form.elements.namedItem('month_week')) {
            form.elements.namedItem('month_week').value = String(bounds.weekNumber);
        }
        var startInput = form.elements.namedItem('planned_start');
        var endInput = form.elements.namedItem('planned_end');
        if (startInput && startInput._flatpickr) {
            startInput._flatpickr.set('minDate', bounds ? bounds.min : null);
            startInput._flatpickr.set('maxDate', bounds ? bounds.max : null);
        }
        if (endInput && endInput._flatpickr) {
            endInput._flatpickr.set('minDate', bounds ? bounds.min : null);
            endInput._flatpickr.set('maxDate', bounds ? bounds.max : null);
        }
        if (!bounds) { return; }

        var startDate = startInput && startInput.value ? new Date(startInput.value + 'T00:00:00') : null;
        var endDate = endInput && endInput.value ? new Date(endInput.value + 'T00:00:00') : null;
        var startInside = startDate && startDate >= bounds.min && startDate <= bounds.max;
        var endInside = endDate && endDate >= bounds.min && endDate <= bounds.max;
        if ((type === 'weekly' || type === 'monthly') && (resetToSelectedDays || !startInside || !endInside)) {
            var startDay = Number(form.elements.namedItem('schedule_start_day').value) || 1;
            var endDay = Number(form.elements.namedItem('schedule_end_day').value) || 7;
            var computedStart = addDays(bounds.anchor, startDay - 1);
            var computedEnd = addDays(bounds.anchor, endDay - 1);
            if (computedStart < bounds.min) { computedStart = bounds.min; }
            if (computedEnd > bounds.max) { computedEnd = bounds.max; }
            setDateField('planned_start', computedStart);
            setDateField('planned_end', computedEnd);
            form.elements.namedItem('schedule_start_day').value = String(((computedStart.getDay() + 6) % 7) + 1);
            form.elements.namedItem('schedule_end_day').value = String(((computedEnd.getDay() + 6) % 7) + 1);
        } else {
            if (!startInside) { setDateField('planned_start', bounds.min); }
            if (!endInside) { setDateField('planned_end', bounds.max); }
        }
    }

    function initializeDatePickers() {
        if (!window.flatpickr || !form) { return; }
        form.querySelectorAll('[data-plan-date]').forEach(function (input) {
            window.flatpickr(input, {
                dateFormat: 'Y-m-d',
                allowInput: true,
                disableMobile: true,
                onChange: function (dates) { syncWeekdayFromDate(input, dates[0]); }
            });
        });
    }

    function setFormValue(name, value) {
        var field = form && form.elements.namedItem(name);
        if (!field) { return; }
        var normalized = value == null ? '' : String(value);
        if (field._flatpickr) { field._flatpickr.setDate(normalized, false); }
        else { field.value = normalized; }
    }

    function setParentOptions(assignment, currentTaskId, preferredParentId) {
        var select = form && form.querySelector('[data-parent-select]');
        if (!select) { return; }
        var tasks = assignment ? assignment.workingTasks || [] : [];
        var excluded = currentTaskId ? descendantsOf(currentTaskId, tasks) : Object.create(null);
        var options = '<option value="">Main assigned task</option>';
        tasks.forEach(function (task) {
            if (excluded[idKey(task.id)]) { return; }
            var depth = breakdownDepth(task.id, tasks);
            var prefix = depth > 1 ? '↳ ' : '';
            var indent = '\u00a0\u00a0'.repeat(Math.max(0, depth - 1));
            options += '<option value="' + escapeHtml(idKey(task.id)) + '">' + indent + prefix + escapeHtml(task.title) + '</option>';
        });
        select.innerHTML = options;
        select.value = preferredParentId == null ? '' : idKey(preferredParentId);
    }

    function openTaskModal(assignmentId, taskId, parentId) {
        if (!form || !modal) { return; }
        var assignment = assignmentById(assignmentId);
        if (!assignment || !isEditable(assignment)) {
            showAppAlert('Submitted task plans are locked. Select an editable draft to make changes.', 'danger');
            return;
        }

        editingTaskId = taskId == null ? null : idKey(taskId);
        var task = editingTaskId ? findTask(assignment, editingTaskId) : null;
        var title = modalEl.querySelector('#ewBreakdownTitle');
        var subtitle = modalEl.querySelector('[data-modal-subtitle]');
        var saveButton = modalEl.querySelector('[data-save-breakdown]');
        if (title) { title.textContent = task ? 'Edit breakdown task' : 'Add a breakdown task'; }
        if (subtitle) { subtitle.textContent = task ? 'Update the deliverable, cadence, dates, and reason.' : 'Choose a cadence, schedule its dates, and explain your plan.'; }
        if (saveButton) { saveButton.innerHTML = task ? '<i class="fas fa-check" aria-hidden="true"></i> Update task' : '<i class="fas fa-check" aria-hidden="true"></i> Add task'; }
        form.reset();
        var assignmentField = form.elements.namedItem('employee_kpi_id');
        if (assignmentField) { assignmentField.disabled = Boolean(task); }
        hideFormAlert();
        setFormValue('employee_kpi_id', assignment.assignmentId);
        setParentOptions(assignment, editingTaskId, task ? task.parentId : parentId);
        var now = new Date();
        setFormValue('planned_start', dateOnly(now));
        setFormValue('planned_end', dateOnly(addDays(now, 7)));
        var monthValue = now.getFullYear() + '-' + String(now.getMonth() + 1).padStart(2, '0');
        var firstOfMonth = localDate(now.getFullYear(), now.getMonth(), 1);
        setFormValue('task_type', task ? (task.taskType || 'daily') : 'daily');
        setFormValue('schedule_week', isoWeekValue(now));
        setFormValue('schedule_month', monthValue);
        setFormValue('month_week', String(Math.min(6, Math.floor((now.getDate() - 1 + ((firstOfMonth.getDay() + 6) % 7)) / 7) + 1)));
        setFormValue('schedule_start_day', '1');
        setFormValue('schedule_end_day', '5');
        setFormValue('schedule_quarter', String(Math.floor(now.getMonth() / 3) + 1));
        setFormValue('schedule_year', String(now.getFullYear()));
        if (task) {
            setFormValue('title', task.title);
            setFormValue('description', task.description);
            setFormValue('planned_start', task.plannedStart);
            setFormValue('planned_end', task.plannedEnd);
            setFormValue('estimated_hours', (task.taskType || 'daily') === 'daily' ? task.estimatedHours : '');
            setFormValue('progress_pct', task.progressPct);
            setFormValue('reason', task.reason);
            var savedSchedule = task.scheduleDetails || {};
            if (savedSchedule.scheduleWeek) { setFormValue('schedule_week', savedSchedule.scheduleWeek); }
            if (savedSchedule.scheduleMonth) { setFormValue('schedule_month', savedSchedule.scheduleMonth); }
            if (savedSchedule.monthWeek) { setFormValue('month_week', savedSchedule.monthWeek); }
            if (savedSchedule.scheduleStartDay) { setFormValue('schedule_start_day', savedSchedule.scheduleStartDay); }
            if (savedSchedule.scheduleEndDay) { setFormValue('schedule_end_day', savedSchedule.scheduleEndDay); }
            if (savedSchedule.scheduleQuarter) { setFormValue('schedule_quarter', savedSchedule.scheduleQuarter); }
            if (savedSchedule.scheduleYear) { setFormValue('schedule_year', savedSchedule.scheduleYear); }
        }
        refreshScheduleControls(true);
        modal.show();
    }

    function formTaskData() {
        var taskType = form.elements.namedItem('task_type').value || 'daily';
        return {
            title: String(form.elements.namedItem('title').value || '').trim(),
            description: String(form.elements.namedItem('description').value || '').trim(),
            parentId: form.elements.namedItem('parent_id').value || null,
            plannedStart: form.elements.namedItem('planned_start').value,
            plannedEnd: form.elements.namedItem('planned_end').value,
            taskType: taskType,
            scheduleDetails: {
                scheduleWeek: form.elements.namedItem('schedule_week').value,
                scheduleMonth: form.elements.namedItem('schedule_month').value,
                monthWeek: form.elements.namedItem('month_week').value,
                scheduleStartDay: form.elements.namedItem('schedule_start_day').value,
                scheduleEndDay: form.elements.namedItem('schedule_end_day').value,
                scheduleQuarter: form.elements.namedItem('schedule_quarter').value,
                scheduleYear: form.elements.namedItem('schedule_year').value
            },
            estimatedHours: taskType === 'daily' ? Math.round((Number(form.elements.namedItem('estimated_hours').value) || 0) * 100) / 100 : 0,
            progressPct: Math.max(0, Math.min(100, Number(form.elements.namedItem('progress_pct').value) || 0)),
            reason: String(form.elements.namedItem('reason').value || '').trim()
        };
    }

    function parentTaskError(assignment, data) {
        if (data.plannedEnd < data.plannedStart) { return 'Planned finish must be on or after the start date.'; }
        if ((data.taskType === 'weekly' || data.taskType === 'monthly') && Number(data.scheduleDetails.scheduleStartDay) > Number(data.scheduleDetails.scheduleEndDay)) {
            return 'The start day must come before the end day in the selected week.';
        }
        if (data.taskType === 'weekly' && !data.scheduleDetails.scheduleWeek) { return 'Choose a week for this task.'; }
        if (data.taskType === 'monthly' && (!data.scheduleDetails.scheduleMonth || !data.scheduleDetails.monthWeek)) { return 'Choose a month and week for this task.'; }
        if (data.taskType === 'quarterly' && (!data.scheduleDetails.scheduleQuarter || !data.scheduleDetails.scheduleYear)) { return 'Choose a quarter and year for this task.'; }
        var bounds = scheduleBounds(data.taskType);
        if (bounds) {
            var startDate = new Date(data.plannedStart + 'T00:00:00');
            var endDate = new Date(data.plannedEnd + 'T00:00:00');
            if (startDate < bounds.min || startDate > bounds.max || endDate < bounds.min || endDate > bounds.max) {
                return 'Keep the planned dates inside the selected ' + taskTypeLabel(data).toLowerCase() + ' period.';
            }
        }
        if (data.parentId === null) { return ''; }
        var parent = findTask(assignment, data.parentId);
        if (!parent) { return 'Choose a parent task from this assignment.'; }
        if (editingTaskId && descendantsOf(editingTaskId, assignment.workingTasks || [])[idKey(data.parentId)]) {
            return 'A task cannot be moved under itself or one of its subtasks.';
        }
        return '';
    }

    function setButtonBusy(button, busy, busyText) {
        if (!button) { return; }
        if (busy) {
            button.dataset.originalHtml = button.innerHTML;
            button.disabled = true;
            button.innerHTML = '<span class="spinner-border spinner-border-sm" aria-hidden="true"></span> ' + escapeHtml(busyText || 'Saving…');
        } else {
            button.disabled = false;
            if (button.dataset.originalHtml) {
                button.innerHTML = button.dataset.originalHtml;
                delete button.dataset.originalHtml;
            }
        }
    }

    function requestFormData() {
        var data = new FormData();
        var csrf = form && form.querySelector('input[type="hidden"][name]');
        if (csrf) { data.append(csrf.name, csrf.value); }
        return data;
    }

    async function postForm(url, data) {
        var response = await fetch(url, {
            method: 'POST',
            body: data,
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin'
        });
        var payload;
        try { payload = await response.json(); }
        catch (error) { throw new Error('The server returned an unreadable response. Refresh the page and try again.'); }
        updateCsrf(payload);
        if (!response.ok || !payload.success) {
            var requestError = new Error((payload.errors || ['Could not save the task plan.']).join(' '));
            requestError.alertHtml = payload.alertHtml || '';
            throw requestError;
        }
        return payload;
    }

    function setPlanVersion(assignment, version) {
        if (!version) { return; }
        assignment.versions = assignment.versions || [];
        var existing = assignment.versions.find(function (item) { return Number(item.id) === Number(version.id); });
        if (existing) { Object.assign(existing, version); }
        else { assignment.versions.unshift(version); }
        if (version.status === 'draft') {
            assignment.versions.forEach(function (item) {
                if (Number(item.id) !== Number(version.id) && item.status === 'draft') { item.status = 'superseded'; }
            });
        }
        assignment.currentVersionId = Number(version.id);
        assignment.selectedVersionId = String(version.id);
        assignment.workingTasks = clone(version.tasks || []);
        assignment.savedSignature = taskSignature(assignment.workingTasks);
        assignment.versions.sort(function (left, right) {
            return Number(right.versionMajor) - Number(left.versionMajor)
                || Number(right.versionMinor) - Number(left.versionMinor)
                || Number(right.id) - Number(left.id);
        });
    }

    function payloadTasks(assignment) {
        return flattenTree(assignment.workingTasks || []).map(function (task) {
            return {
                id: idKey(task.id),
                task_key: idKey(task.taskKey || task.id),
                parent_id: task.parentId == null ? null : idKey(task.parentId),
                title: task.title,
                description: task.description,
                reason: task.reason,
                planned_start: task.plannedStart,
                planned_end: task.plannedEnd,
                task_type: task.taskType || 'daily',
                schedule_details: task.scheduleDetails || {},
                estimated_hours: task.estimatedHours,
                progress_pct: task.progressPct
            };
        });
    }

    async function saveDraft(assignment, button) {
        if (!isEditable(assignment)) { throw new Error('This task plan is locked.'); }
        if ((assignment.workingTasks || []).length === 0) { throw new Error('Add at least one breakdown task before saving a draft.'); }
        var data = requestFormData();
        data.append('employee_kpi_id', String(assignment.assignmentId));
        data.append('base_version_id', String(assignment.currentVersionId || 0));
        data.append('tasks', JSON.stringify(payloadTasks(assignment)));
        setButtonBusy(button, true, 'Saving…');
        try {
            var result = await postForm(saveUrl, data);
            setPlanVersion(assignment, result.version);
            if (Array.isArray(result.activityEvents)) {
                window.BSC_TASK_ACTIVITY = (Array.isArray(window.BSC_TASK_ACTIVITY) ? window.BSC_TASK_ACTIVITY : []).concat(result.activityEvents);
            }
            renderAll();
            showAppAlert(result.changed ? 'Draft ' + result.version.label + ' saved.' : 'Your draft is already up to date.', 'success', result.alertHtml);
            return result.version;
        } finally {
            setButtonBusy(button, false);
            if (button) { renderAssignment(assignment); }
        }
    }

    async function useSelectedVersion(assignment, button) {
        var selected = selectedVersion(assignment);
        var latest = latestVersion(assignment);
        if (!selected || !latest || Number(selected.id) === Number(latest.id) || latest.status !== 'draft') { return; }

        var nextLabel = 'v' + latest.versionMajor + '.' + (Number(latest.versionMinor) + 1);
        var warning = isDirty(assignment)
            ? 'This creates ' + nextLabel + ' from the selected snapshot and replaces your unsaved changes.'
            : 'This creates ' + nextLabel + ' from the selected snapshot. Your version history will stay intact.';
        var confirmed = await confirmAction('Use ' + selected.label + ' as your current plan?', warning, 'Use this version');
        if (!confirmed) { return; }

        var data = requestFormData();
        data.append('employee_kpi_id', String(assignment.assignmentId));
        data.append('version_id', String(selected.id));
        data.append('base_version_id', String(assignment.currentVersionId || 0));
        setButtonBusy(button, true, 'Creating draft…');
        try {
            var result = await postForm(useVersionUrl, data);
            setPlanVersion(assignment, result.version);
            if (Array.isArray(result.activityEvents)) {
                window.BSC_TASK_ACTIVITY = (Array.isArray(window.BSC_TASK_ACTIVITY) ? window.BSC_TASK_ACTIVITY : []).concat(result.activityEvents);
            }
            renderAll();
            showAppAlert(result.changed
                ? 'Draft ' + result.version.label + ' is now current, using ' + result.usedVersion + '.'
                : 'The current draft already matches ' + result.usedVersion + '.', 'success', result.alertHtml);
        } catch (error) {
            showAppAlert(error.message, 'danger', error.alertHtml);
        } finally {
            setButtonBusy(button, false);
            renderAssignment(assignment);
        }
    }

    async function confirmAction(title, message, confirmText) {
        if (window.Swal && typeof window.Swal.fire === 'function') {
            var result = await window.Swal.fire({
                title: title,
                text: message,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: confirmText,
                cancelButtonText: 'Keep editing',
                reverseButtons: true,
            confirmButtonColor: '#1d66b3'
            });
            return Boolean(result.isConfirmed);
        }
        return window.confirm(message);
    }

    async function submitPlan(assignment, button) {
        if (!isEditable(assignment)) { return; }
        var latest = latestVersion(assignment);
        var nextLabel = latest ? latest.label : 'v1.0';
        var destination = assignment.hasSupervisor ? ' to your supervisor' : '';
        var confirmed = await confirmAction(
            'Submit ' + nextLabel + destination + '?',
            'Your submitted version will be locked and cannot be changed.',
            'Submit plan'
        );
        if (!confirmed) { return; }

        setButtonBusy(button, true, 'Submitting…');
        try {
            if (isDirty(assignment) || !latest) {
                latest = await saveDraft(assignment, null);
            }
            var data = requestFormData();
            data.append('employee_kpi_id', String(assignment.assignmentId));
            data.append('version_id', String(latest.id));
            var result = await postForm(submitUrl, data);
            setPlanVersion(assignment, result.version);
            renderAll();
            showAppAlert(result.version.label + (assignment.hasSupervisor ? ' was submitted to your supervisor and locked.' : ' was submitted and locked.'), 'success', result.alertHtml);
        } catch (error) {
            showAppAlert(error.message, 'danger', error.alertHtml);
        } finally {
            setButtonBusy(button, false);
            renderAll();
        }
    }

    async function removeTask(assignment, taskId) {
        var task = findTask(assignment, taskId);
        if (!task || !isEditable(assignment)) { return; }
        var descendants = descendantsOf(taskId, assignment.workingTasks || []);
        var count = Object.keys(descendants).length;
        var confirmed = await confirmAction(
            count > 1 ? 'Remove this task and its subtasks?' : 'Remove this breakdown task?',
            'The removal will be included in the next saved draft version.',
            'Remove task'
        );
        if (!confirmed) { return; }
        assignment.workingTasks = (assignment.workingTasks || []).filter(function (item) { return !descendants[idKey(item.id)]; });
        renderAll();
    }

    assignments.forEach(function (assignment) {
        assignment.versions = Array.isArray(assignment.versions) ? assignment.versions : [];
        assignment.currentVersionId = assignment.currentVersionId == null ? null : Number(assignment.currentVersionId);
        assignment.selectedVersionId = assignment.currentVersionId == null ? '' : String(assignment.currentVersionId);
        assignment.workingTasks = clone(assignment.breakdowns || []);
        assignment.savedSignature = taskSignature(assignment.workingTasks);
    });
    if (reportModalEl) {
        reportModalEl.addEventListener('shown.bs.modal', renderDashboardReport);
        reportModalEl.addEventListener('hidden.bs.modal', function () {
            destroyDashboardReport();
            reportModalState = null;
        });
    }
    initializeDatePickers();
    refreshScheduleControls(false);
    root.addEventListener('click', async function (event) {
        var detailClose = event.target.closest('[data-detail-close], [data-detail-backdrop]');
        if (detailClose) {
            closeTaskDetails();
            return;
        }

        var detailAdd = event.target.closest('[data-detail-add-subtask]');
        if (detailAdd && activeDetail) {
            var detailAssignment = assignmentById(activeDetail.assignmentId);
            if (detailAssignment) { openTaskModal(detailAssignment.assignmentId, null, activeDetail.taskId); }
            return;
        }

        var detailTab = event.target.closest('[data-detail-tab]');
        if (detailTab && activeDetail && !detailTab.disabled) {
            activeDetail.mode = detailTab.dataset.detailTab;
            renderTaskDetails();
            return;
        }

        var reportViewButton = event.target.closest('[data-report-view]');
        if (reportViewButton && activeDetail && activeDetail.mode === 'report') {
            activeDetail.reportView = reportViewButton.dataset.reportView;
            renderTaskDetails();
            return;
        }

        var overallReportButton = event.target.closest('[data-overall-report]');
        if (overallReportButton) {
            openDashboardReport('overall', null);
            return;
        }

        var assignmentReportButton = event.target.closest('[data-assignment-report]');
        if (assignmentReportButton) {
            openDashboardReport('assignment', assignmentReportButton.dataset.assignmentId);
            return;
        }

        var dashboardScaleButton = event.target.closest('[data-dashboard-scale]');
        if (dashboardScaleButton) {
            var dashboardChart = reportGanttInstances[dashboardScaleButton.dataset.dashboardChart];
            setReportChartScale(dashboardChart, dashboardScaleButton.dataset.dashboardScale);
            dashboardScaleButton.closest('.ew-segmented').querySelectorAll('[data-dashboard-scale]').forEach(function (button) {
                button.classList.toggle('is-active', button === dashboardScaleButton);
            });
            return;
        }

        var dashboardActivityDay = event.target.closest('[data-dashboard-activity-day]');
        if (dashboardActivityDay) {
            renderDashboardActivityDetails(dashboardActivityDay.dataset.dashboardActivityDetailsId, dashboardActivityDay.dataset.dashboardActivityDay);
            return;
        }

        var activityDay = event.target.closest('[data-activity-day]');
        if (activityDay) {
            renderTaskActivityDetails(activityDay.dataset.activityDay);
            return;
        }

        var taskName = event.target.closest('[data-open-task]');
        if (taskName) {
            var taskCard = taskName.closest('[data-assignment-card]');
            var taskAssignment = taskCard && assignmentById(taskCard.dataset.assignmentCard);
            if (taskAssignment) { openTaskDetails(taskAssignment, taskName.dataset.taskId); }
            return;
        }

        var assignmentName = event.target.closest('[data-open-assignment]');
        if (assignmentName) {
            var assignmentCard = assignmentName.closest('[data-assignment-card]');
            var assignedTask = assignmentCard && assignmentById(assignmentCard.dataset.assignmentCard);
            if (assignedTask) { openTaskDetails(assignedTask, null); }
            return;
        }

        var treeToggle = event.target.closest('[data-toggle-task]');
        if (treeToggle) {
            var toggleCard = treeToggle.closest('[data-assignment-card]');
            var toggleAssignment = toggleCard && assignmentById(toggleCard.dataset.assignmentCard);
            if (toggleAssignment) {
                var collapseKey = taskCollapseKey(toggleAssignment.assignmentId, treeToggle.dataset.taskId);
                if (collapsedTasks[collapseKey]) { delete collapsedTasks[collapseKey]; }
                else { collapsedTasks[collapseKey] = true; }
                renderAll();
            }
            return;
        }

        var toggleAll = event.target.closest('[data-tree-toggle-all]');
        if (toggleAll) {
            var treeCard = toggleAll.closest('[data-assignment-card]');
            var treeAssignment = treeCard && assignmentById(treeCard.dataset.assignmentCard);
            if (treeAssignment) {
                var treeTasks = displayedTasks(treeAssignment);
                var parentKeys = Object.create(null);
                treeTasks.forEach(function (task) { if (task.parentId != null) { parentKeys[idKey(task.parentId)] = true; } });
                var keys = Object.keys(parentKeys).map(function (taskId) { return taskCollapseKey(treeAssignment.assignmentId, taskId); });
                var collapsed = keys.length > 0 && keys.every(function (key) { return Boolean(collapsedTasks[key]); });
                setTaskTreeCollapsed(treeAssignment, !collapsed);
            }
            return;
        }

        var add = event.target.closest('[data-add-task]');
        if (add) {
            var assignmentId = add.dataset.assignmentId;
            if (!assignmentId) {
                var firstEditable = assignments.find(isEditable);
                assignmentId = firstEditable ? firstEditable.assignmentId : null;
            }
            if (assignmentId) { openTaskModal(assignmentId, null, null); }
            return;
        }

        var addChild = event.target.closest('[data-add-child]');
        if (addChild) {
            var childCard = addChild.closest('[data-assignment-card]');
            var childAssignment = childCard && assignmentById(childCard.dataset.assignmentCard);
            if (childAssignment) { openTaskModal(childAssignment.assignmentId, null, addChild.dataset.taskId); }
            return;
        }

        var edit = event.target.closest('[data-edit-task]');
        if (edit) {
            var editCard = edit.closest('[data-assignment-card]');
            var editAssignment = editCard && assignmentById(editCard.dataset.assignmentCard);
            if (editAssignment) { openTaskModal(editAssignment.assignmentId, edit.dataset.taskId, null); }
            return;
        }

        var remove = event.target.closest('[data-remove-task]');
        if (remove) {
            var removeCard = remove.closest('[data-assignment-card]');
            var removeAssignment = removeCard && assignmentById(removeCard.dataset.assignmentCard);
            if (removeAssignment) { await removeTask(removeAssignment, remove.dataset.taskId); }
            return;
        }

        var save = event.target.closest('[data-save-draft]');
        if (save) {
            var saveCard = save.closest('[data-assignment-card]');
            var saveAssignment = saveCard && assignmentById(saveCard.dataset.assignmentCard);
            if (!saveAssignment) { return; }
            try { await saveDraft(saveAssignment, save); }
            catch (error) { showAppAlert(error.message, 'danger', error.alertHtml); }
            return;
        }

        var useVersion = event.target.closest('[data-use-version]');
        if (useVersion) {
            var versionCard = useVersion.closest('[data-assignment-card]');
            var versionAssignment = versionCard && assignmentById(versionCard.dataset.assignmentCard);
            if (versionAssignment) { await useSelectedVersion(versionAssignment, useVersion); }
            return;
        }

        var submit = event.target.closest('[data-submit-plan]');
        if (submit) {
            var submitCard = submit.closest('[data-assignment-card]');
            var submitAssignment = submitCard && assignmentById(submitCard.dataset.assignmentCard);
            if (submitAssignment) { await submitPlan(submitAssignment, submit); }
            return;
        }

        var scaleButton = event.target.closest('[data-gantt-scale]');
        if (scaleButton) {
            setScale(scaleButton.dataset.ganttScale);
            return;
        }

        var todayButton = event.target.closest('[data-gantt-today]');
        if (todayButton && ganttReady) { gantt.showDate(new Date()); }
    });

    root.addEventListener('change', async function (event) {
        if (form && event.target.form === form) {
            if (event.target.name === 'task_type' || event.target.name === 'schedule_week' || event.target.name === 'schedule_month'
                || event.target.name === 'month_week' || event.target.name === 'schedule_start_day' || event.target.name === 'schedule_end_day'
                || event.target.name === 'schedule_quarter' || event.target.name === 'schedule_year') {
                refreshScheduleControls(true);
                return;
            }
            if (event.target.matches('[data-plan-date]') && event.target.value) {
                var chosenDate = new Date(event.target.value + 'T00:00:00');
                if (!Number.isNaN(chosenDate.getTime())) { syncWeekdayFromDate(event.target, chosenDate); }
                return;
            }
        }
        if (event.target.matches('[data-version-select]')) {
            var card = event.target.closest('[data-assignment-card]');
            var assignment = card && assignmentById(card.dataset.assignmentCard);
            if (!assignment) { return; }
            if (isDirty(assignment)) {
                var continueChange = await confirmAction('Leave this draft?', 'Your unsaved changes will stay here until you return to the latest draft, but they are not saved yet.', 'View version');
                if (!continueChange) {
                    event.target.value = idKey(assignment.currentVersionId);
                    return;
                }
            }
            assignment.selectedVersionId = event.target.value;
            renderAll();
            return;
        }
        if (event.target.name === 'employee_kpi_id') {
            var assignmentForModal = assignmentById(event.target.value);
            editingTaskId = null;
            setParentOptions(assignmentForModal, null, null);
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && activeDetail && (!modalEl || !modalEl.classList.contains('show'))) { closeTaskDetails(); }
    });

    if (form) {
        form.addEventListener('submit', function (event) {
            event.preventDefault();
            if (!form.reportValidity()) { return; }
            var assignmentId = form.elements.namedItem('employee_kpi_id').value;
            var assignment = assignmentById(assignmentId);
            if (!assignment || !isEditable(assignment)) {
                showFormAlert('This task plan is locked. Choose an editable draft to continue.');
                return;
            }

            var data = formTaskData();
            var hierarchyError = parentTaskError(assignment, data);
            if (hierarchyError) {
                showFormAlert(hierarchyError);
                return;
            }
            hideFormAlert();

            if (editingTaskId) {
                var existing = findTask(assignment, editingTaskId);
                if (!existing) { return; }
                Object.assign(existing, data);
            } else {
                sequence++;
                var localTaskId = 'local-' + Date.now() + '-' + sequence;
                assignment.workingTasks.push(Object.assign({ id: localTaskId, taskKey: localTaskId }, data));
            }

            renderAll();
            if (modal) { modal.hide(); }
        });
    }

    if (modalEl) {
        modalEl.addEventListener('hidden.bs.modal', function () {
            if (form) { form.reset(); }
            editingTaskId = null;
            hideFormAlert();
        });
    }

    renderAll(false);
})();
