(function () {
    'use strict';

    var root = document.querySelector('.bsc-employee-work');
    if (!root) { return; }

    var assignments = Array.isArray(window.BSC_EMPLOYEE_TASKS) ? window.BSC_EMPLOYEE_TASKS : [];
    var saveUrl = root.dataset.planSave;
    var useVersionUrl = root.dataset.planUseVersion;
    var submitUrl = root.dataset.planSubmit;
    var chartPanel = root.querySelector('[data-chart-panel]');
    var ganttHost = document.getElementById('ewGantt');
    var emptyState = root.querySelector('[data-gantt-empty]');
    var chartVisible = false;
    var ganttReady = false;
    var gantt = null;
    var chartScale = 'week';
    var modalEl = document.getElementById('ewBreakdownModal');
    var form = document.getElementById('ewBreakdownForm');
    var modal = modalEl && window.bootstrap ? window.bootstrap.Modal.getOrCreateInstance(modalEl) : null;
    var alertBox = modalEl && modalEl.querySelector('[data-form-alert]');
    var sequence = 0;
    var editingTaskId = null;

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

    function showToast(message, isError) {
        var wrap = document.querySelector('.ew-toast-wrap');
        if (!wrap) {
            wrap = document.createElement('div');
            wrap.className = 'ew-toast-wrap';
            document.body.appendChild(wrap);
        }
        var toast = document.createElement('div');
        toast.className = 'ew-toast' + (isError ? ' is-error' : '');
        toast.innerHTML = '<i class="fas ' + (isError ? 'fa-circle-exclamation' : 'fa-circle-check') + '" aria-hidden="true"></i><span>' + escapeHtml(message) + '</span>';
        wrap.appendChild(toast);
        window.setTimeout(function () { toast.classList.add('is-leaving'); }, 3200);
        window.setTimeout(function () { toast.remove(); }, 3500);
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

    function renderTaskBranch(task, children, depth, editable) {
        var id = idKey(task.id);
        var progress = Math.round(Number(task.progressPct) || 0);
        var indent = Math.min(Math.max(0, depth - 1) * 27, 243);
        var actions = '';
        if (editable) {
            actions = '<span class="ew-task-actions">'
                + '<button type="button" class="ew-task-action" data-add-child data-task-id="' + escapeHtml(id) + '" title="Add a child task" aria-label="Add a child task"><i class="fas fa-level-down-alt" aria-hidden="true"></i></button>'
                + '<button type="button" class="ew-task-action" data-edit-task data-task-id="' + escapeHtml(id) + '" title="Edit task" aria-label="Edit task"><i class="fas fa-pen" aria-hidden="true"></i></button>'
                + '<button type="button" class="ew-task-action is-danger" data-remove-task data-task-id="' + escapeHtml(id) + '" title="Remove task" aria-label="Remove task and its subtasks"><i class="fas fa-trash-can" aria-hidden="true"></i></button>'
                + '</span>';
        }
        var childrenHtml = (children[id] || []).map(function (child) {
            return renderTaskBranch(child, children, depth + 1, editable);
        }).join('');
        var marker = depth === 1 ? '<i class="fas fa-list-check" aria-hidden="true"></i>' : '<i class="fas fa-turn-down" aria-hidden="true"></i>';
        return '<div class="ew-task-row" data-task-id="' + escapeHtml(id) + '" data-depth="' + depth + '" style="--task-indent:' + indent + 'px">'
            + '<span class="ew-task-marker">' + marker + '</span>'
            + '<span class="ew-task-main"><strong>' + escapeHtml(task.title) + '</strong>'
            + '<small>' + escapeHtml(task.plannedStart) + ' – ' + escapeHtml(task.plannedEnd) + ' · ' + (Number(task.estimatedHours) || 0).toFixed(2) + ' planned hours'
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
                    return renderTaskBranch(task, children, 1, editable);
                }).join('') + '</div>';
            }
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
        var records = allDisplayedTasks();
        if (records.length === 0) { return []; }
        var byAssignment = Object.create(null);
        records.forEach(function (record) {
            var key = String(record.assignment.assignmentId);
            (byAssignment[key] || (byAssignment[key] = [])).push(record);
        });

        var ganttTasks = [];
        Object.keys(byAssignment).forEach(function (assignmentId) {
            var rows = byAssignment[assignmentId];
            var assignment = rows[0].assignment;
            var starts = rows.map(function (record) { return record.task.plannedStart; }).sort();
            var ends = rows.map(function (record) { return record.task.plannedEnd; }).sort();
            var rootId = 'assignment-' + assignmentId;
            ganttTasks.push({
                id: rootId,
                text: (assignment.wbsCode ? assignment.wbsCode + ' · ' : '') + (assignment.taskDescription || 'Assigned task'),
                start_date: starts[0],
                duration: dayCount(starts[0], ends[ends.length - 1]),
                type: gantt.config.types.project,
                parent: 0,
                open: true,
                readonly: true,
                bscAssignmentId: Number(assignmentId),
                bscRoot: true
            });
            rows.forEach(function (record) {
                var item = record.task;
                var chartId = 'breakdown-' + assignmentId + '-' + idKey(item.id);
                var parentId = item.parentId == null
                    ? rootId
                    : 'breakdown-' + assignmentId + '-' + idKey(item.parentId);
                ganttTasks.push({
                    id: chartId,
                    text: item.title,
                    start_date: item.plannedStart,
                    duration: dayCount(item.plannedStart, item.plannedEnd),
                    progress: Math.max(0, Math.min(1, (Number(item.progressPct) || 0) / 100)),
                    parent: parentId,
                    open: true,
                    readonly: !record.editable,
                    bscAssignmentId: Number(assignmentId),
                    bscTaskId: idKey(item.id),
                    bscRoot: false
                });
            });
        });
        return ganttTasks;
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
            return Boolean(task && !task.readonly && !task.bscRoot);
        });
        gantt.attachEvent('onAfterTaskDrag', function (id, mode) {
            var chartTask = gantt.getTask(id);
            if (!chartTask || chartTask.bscRoot || !chartTask.bscTaskId) { return; }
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
            showToast(mode === gantt.config.drag_mode.progress ? 'Progress updated in your draft.' : 'Schedule updated in your draft.');
        });
        gantt.attachEvent('onTaskDblClick', function (id) {
            var chartTask = gantt.getTask(id);
            if (!chartTask || chartTask.bscRoot || chartTask.readonly) { return false; }
            openTaskModal(chartTask.bscAssignmentId, chartTask.bscTaskId);
            return false;
        });
        gantt.init('ewGantt');
        ganttReady = true;
        setScale(chartScale);
    }

    function renderChart() {
        if (!chartVisible || !ganttHost) { return; }
        initializeGantt();
        if (!ganttReady) {
            if (emptyState) {
                emptyState.hidden = false;
                emptyState.querySelector('strong').textContent = 'Timeline is unavailable right now';
                emptyState.querySelector('p').textContent = 'Your task plans remain available below. Refresh the page to retry the chart.';
                var firstTask = emptyState.querySelector('[data-first-task]');
                if (firstTask) { firstTask.hidden = true; }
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
        if (updateChart !== false) { renderChart(); }
    }

    function assignmentById(assignmentId) {
        return assignments.find(function (assignment) { return Number(assignment.assignmentId) === Number(assignmentId); }) || null;
    }

    function findTask(assignment, taskId) {
        return (assignment.workingTasks || []).find(function (task) { return idKey(task.id) === idKey(taskId); }) || null;
    }

    function setFormValue(name, value) {
        var field = form && form.elements.namedItem(name);
        if (field) { field.value = value == null ? '' : String(value); }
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
            showToast('Submitted task plans are locked. Select an editable draft to make changes.', true);
            return;
        }

        editingTaskId = taskId == null ? null : idKey(taskId);
        var task = editingTaskId ? findTask(assignment, editingTaskId) : null;
        var title = modalEl.querySelector('#ewBreakdownTitle');
        var subtitle = modalEl.querySelector('[data-modal-subtitle]');
        var saveButton = modalEl.querySelector('[data-save-breakdown]');
        if (title) { title.textContent = task ? 'Edit breakdown task' : 'Add a breakdown task'; }
        if (subtitle) { subtitle.textContent = task ? 'Update the deliverable, schedule, time estimate, and reason.' : 'Set the deliverable, plan the time, and explain your estimate.'; }
        if (saveButton) { saveButton.innerHTML = task ? '<i class="fas fa-check" aria-hidden="true"></i> Update task' : '<i class="fas fa-check" aria-hidden="true"></i> Add task'; }
        form.reset();
        var assignmentField = form.elements.namedItem('employee_kpi_id');
        if (assignmentField) { assignmentField.disabled = Boolean(task); }
        if (alertBox) { alertBox.hidden = true; alertBox.textContent = ''; }
        setFormValue('employee_kpi_id', assignment.assignmentId);
        setParentOptions(assignment, editingTaskId, task ? task.parentId : parentId);
        if (task) {
            setFormValue('title', task.title);
            setFormValue('description', task.description);
            setFormValue('planned_start', task.plannedStart);
            setFormValue('planned_end', task.plannedEnd);
            setFormValue('estimated_hours', task.estimatedHours);
            setFormValue('progress_pct', task.progressPct);
            setFormValue('reason', task.reason);
        }
        modal.show();
    }

    function formTaskData() {
        return {
            title: String(form.elements.namedItem('title').value || '').trim(),
            description: String(form.elements.namedItem('description').value || '').trim(),
            parentId: form.elements.namedItem('parent_id').value || null,
            plannedStart: form.elements.namedItem('planned_start').value,
            plannedEnd: form.elements.namedItem('planned_end').value,
            estimatedHours: Math.round((Number(form.elements.namedItem('estimated_hours').value) || 0) * 100) / 100,
            progressPct: Math.max(0, Math.min(100, Number(form.elements.namedItem('progress_pct').value) || 0)),
            reason: String(form.elements.namedItem('reason').value || '').trim()
        };
    }

    function parentTaskError(assignment, data) {
        if (data.plannedEnd < data.plannedStart) { return 'Planned finish must be on or after the start date.'; }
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
            throw new Error((payload.errors || ['Could not save the task plan.']).join(' '));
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
                parent_id: task.parentId == null ? null : idKey(task.parentId),
                title: task.title,
                description: task.description,
                reason: task.reason,
                planned_start: task.plannedStart,
                planned_end: task.plannedEnd,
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
            renderAll();
            showToast(result.changed ? 'Draft ' + result.version.label + ' saved.' : 'Your draft is already up to date.');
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
            renderAll();
            showToast(result.changed
                ? 'Draft ' + result.version.label + ' is now current, using ' + result.usedVersion + '.'
                : 'The current draft already matches ' + result.usedVersion + '.');
        } catch (error) {
            showToast(error.message, true);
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
                confirmButtonColor: '#168263'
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
            showToast(result.version.label + (assignment.hasSupervisor ? ' was submitted to your supervisor and locked.' : ' was submitted and locked.'));
        } catch (error) {
            showToast(error.message, true);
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

    root.addEventListener('click', async function (event) {
        var toggle = event.target.closest('[data-chart-toggle]');
        if (toggle) {
            chartVisible = !chartVisible;
            if (chartPanel) { chartPanel.hidden = !chartVisible; }
            toggle.setAttribute('aria-expanded', chartVisible ? 'true' : 'false');
            var label = toggle.querySelector('span');
            if (label) { label.textContent = chartVisible ? 'Hide chart' : 'Show chart'; }
            renderChart();
            return;
        }

        var add = event.target.closest('[data-add-task], [data-first-task]');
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
            catch (error) { showToast(error.message, true); }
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

    if (form) {
        form.addEventListener('submit', function (event) {
            event.preventDefault();
            if (!form.reportValidity()) { return; }
            var assignmentId = form.elements.namedItem('employee_kpi_id').value;
            var assignment = assignmentById(assignmentId);
            if (!assignment || !isEditable(assignment)) {
                if (alertBox) { alertBox.textContent = 'This task plan is locked. Choose an editable draft to continue.'; alertBox.hidden = false; }
                return;
            }

            var data = formTaskData();
            var hierarchyError = parentTaskError(assignment, data);
            if (hierarchyError) {
                if (alertBox) { alertBox.textContent = hierarchyError; alertBox.hidden = false; }
                return;
            }
            if (alertBox) { alertBox.hidden = true; alertBox.textContent = ''; }

            if (editingTaskId) {
                var existing = findTask(assignment, editingTaskId);
                if (!existing) { return; }
                Object.assign(existing, data);
            } else {
                sequence++;
                assignment.workingTasks.push(Object.assign({ id: 'local-' + Date.now() + '-' + sequence }, data));
            }

            renderAll();
            if (modal) { modal.hide(); }
        });
    }

    if (modalEl) {
        modalEl.addEventListener('hidden.bs.modal', function () {
            if (form) { form.reset(); }
            editingTaskId = null;
            if (alertBox) { alertBox.hidden = true; alertBox.textContent = ''; }
        });
    }

    renderAll(false);
})();
