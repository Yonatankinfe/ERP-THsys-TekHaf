# Tire Driver Portal and Inspection Workflow

**Work summary:** 23 November 2026  
**Area:** CodeIgniter 4 ERP, Tire module

This note summarizes the tire request, assignment, employee access, and interface work covered in this task thread. The database inventory below is taken from the module’s migration files. The final My Requests visual refresh did not introduce a database migration.

## What was delivered

### Driver sidebar and access

- Fixed the Tire menu registration so it gets or creates the sidebar collection before adding a menu item. This avoids calling `addItem()` on a missing collection.
- Made Tires available as a direct sidebar link for an employee with tire-request access and an active tire assigned to them. Employee accounts do not need to be in a particular department or rely only on a vehicle assignment when the tire assignment itself identifies them as responsible.
- Kept the inspection queue available to users who have inspection permission. Settings and broader tire navigation remain permission controlled.
- Request visibility is scoped: drivers see their own requests; users with view-all or inspection access can access the wider queue.

### Tire assignment and responsible employee

- Tire assignments retain the tire, vehicle, position, installation/removal readings, status, and responsible employee identity.
- The employee handover dialog shows the current driver, a searchable new employee field, and a required handover reason. The duplicate chooser wording was removed from the new responsible employee control.
- Handover validation checks that the assignment is active and that the selected employee is assigned to that vehicle. An authorized override can select another active employee and requires a reason of at least 10 characters.
- A successful handover updates the employee snapshot on the assignment and records the driver change in the tire activity/audit trail. The operation runs in a database transaction.

### Driver request and inspection flow

1. A driver opens **Request Tire Inspection** from the Tire page.
2. The five-step form collects a vehicle, request type, tire position, symptoms, priority, current odometer, issue description, and optional photo. It previews tire history for the selected position.
3. Vehicle choices are limited to the employee’s active vehicle/tire assignments. Trailer choices are limited to active trailers linked to that employee’s assignments; the form does not offer the entire trailer fleet.
4. Odometer input must not be below the last recorded vehicle reading. Position choices and tire history are loaded for the selected vehicle and request context.
5. Submitting creates a request for the tire inspection team. Authorized inspectors use the inspection queue to record the result, notes, pressure, and tread reading. The request has subsequent verification, approval, work-order/maintenance, completion, rejection, and cancellation fields in its workflow model.

### Page design

- **My Requests** follows the supplied Tire Master reference: four separate white metric cards; a rounded request button at the page heading’s upper right; and one bordered Tire requests card.
- The request card has its matching-record count, a search field, status and request-type selectors, a right-aligned Filter button, and expandable vehicle/date filters. The table uses page-length and paging controls and has a centered empty state.
- Removed the extra Driver Self Service and Assigned Tires promotional cards from the request-list page. Summary cards and the request button do not use decorative icons; the empty-state icon uses an available Font Awesome glyph.
- The request wizard uses the shared tire-request styling, a five-step progress indicator, larger full-width form sections, and rounded step controls.

## Routes and permissions

### Main routes

| Purpose | Route under the admin area | Method |
| --- | --- | --- |
| Driver request list | `/tires/my-requests` | GET |
| Start a request | `/tires/my-requests/create` | GET |
| Save/submit a request | `/tires/my-requests` | POST |
| View a request | `/tires/my-requests/{hash}` | GET |
| Edit a draft | `/tires/my-requests/{hash}/edit` | GET/POST |
| Cancel or comment on a request | `/tires/my-requests/{hash}/cancel`, `/comment` | POST |
| Inspector queue | `/tires/inspection-requests` | GET |
| Record inspection | `/tires/inspection-requests/{hash}/inspect` | POST |
| Driver vehicle/position/history lookups | `/api/tires/...` | GET |
| Tire assignment list and handover | `/tires/assignments`, `/tires/assignments/{hash}/change-driver` | GET/POST |

### Relevant permissions

- `tire.request.view` — view own requests and use the employee portal when access conditions are satisfied.
- `tire.request.create` — create and edit draft requests.
- `tire.request.cancel` — cancel an eligible own request.
- `tire.request.comment` — add request comments.
- `tire.request.viewall` — view/administer all requests.
- `tire.request.inspect` — inspect submitted requests and record findings.
- `tire.vehicle.card.view` — view the vehicle tire card.

## Database tables and relationships

The request workflow extends the existing `tire_requests` table so daily-check requests and employee-submitted requests use the same records. Table and column definitions are maintained in the Tire module migrations.

### `tire_requests` — request record and workflow state

Core identity and context fields include `id`, `hash_id`, `request_number`, `request_date`, `requested_by`, `requested_by_user_id`, `driver_employee_id`, `department_id`, `vehicle_id`, `trailer_id`, `position_id`, `tire_id`, `assignment_id`, `request_type`, `priority`, `current_odometer`, `location`, and `service_location_id`.

Issue/report fields include `reported_symptoms`, `problem_description`, `reason`, `photo_path`, `remarks`, and `flag_status`. Tire-history snapshots include `snapshot_installed_date`, `snapshot_installed_km`, `snapshot_segment_km`, `snapshot_total_km`, `snapshot_days_in_service`, `snapshot_repair_cost`, `snapshot_brand`, `snapshot_specification`, `snapshot_brand_category`, `snapshot_truck_limit`, and `snapshot_total_life_limit`.

Inspection and downstream workflow fields include `inspected_by`, `inspected_at`, `inspection_result`, `inspection_notes`, `inspected_pressure`, `inspected_tread`, `verified_by`, `verified_at`, `approved_by`, `approved_at`, `decision_reason`, `selected_source`, `work_order_id`, `maintenance_request_id`, `completed_at`, `cancelled_at`, and `cancel_reason`. `status`, `created_by`, `updated_by`, `created_at`, `updated_at`, and `deleted_at` track lifecycle and record metadata. Legacy links `daily_check_id` and `daily_check_item_id` preserve the daily-check workflow.

Request statuses include `DRAFT`, `SUBMITTED`, `INSPECTED`, `VERIFIED`, `PENDING_APPROVAL`, `APPROVED`, `IN_PROGRESS`, `COMPLETED`, `REJECTED`, and `CANCELLED`. Legacy `REQUESTED` records are also supported and displayed as submitted. Request types are `CHANGE_TIRE`, `NEW_TIRE`, `REPAIR`, and `ROTATE`.

Key relationships: vehicle to `vehicles.id`; tire position to `tire_positions.id`; optional tire to `tires.id`; optional daily check to `tire_daily_checks.id`; assignment and responsible employee fields connect the request to `tire_assignments` and `employees` by their IDs. The request migration adds indexes for owner/status, employee/status, vehicle/position/status, request date, status, and soft deletion.

### `tire_request_activity` — request timeline

Stores `request_id`, `action_type`, `field_changed`, `old_value`, `new_value`, `comment`, `created_by`, and `created_at`. Each entry belongs to a request, and the migration adds a request/date index. It records request comments and workflow changes without overwriting prior timeline entries.

### `tire_assignments` — tire installation and responsibility history

The assignment row links `tire_id`, `vehicle_id`, and `position_id` and records `asset_type`, `status`, `assignment_number`, `assignment_reason`, `installed_date`, `installed_odometer`, `removed_date`, `removed_odometer`, removal reason/condition, pressure and tread at installation/removal, segment kilometers, work-order/maintenance references, who assigned/removed the tire, and timestamps.

Responsible-employee columns are `employee_id`, `employee_code`, `employee_name`, `employee_source`, and `employee_override_reason`. `employee_id` links to `employees.id` when the migration can safely establish the foreign key; the text/code fields preserve a readable snapshot for assignment history. Indexes support employee/status and employee/installation lookups. Generated unique keys (where supported by the database) prevent duplicate active assignments of the same tire or duplicate active tire positions on one vehicle.

### Other related tables

| Table | Role in this workflow |
| --- | --- |
| `tires` | Tire master data: serial/barcode, brand/specification, condition and lifecycle status, current vehicle/position snapshot, and total life. |
| `tire_positions` | Position catalog keyed by `asset_type` and `position_code`, with axle, side, description, and active/deleted state. It supplies truck, trailer, and spare positions. |
| `vehicles` | Vehicle/trailer identity, status, type, and `current_odometer`; used to scope driver choices and validate readings. |
| `employees` | Employee identity and `user_id`, department, employment status, code, and job title; links the signed-in user to tire assignments. |
| `users` | Login identity, permission checks, and activity author references. |
| `vehicle_assignments` | Existing vehicle-driver assignment source used alongside tire assignments when determining linked vehicles/trailers. |
| `tire_activity_logs` | Tire and assignment audit events, including responsible-driver changes. |
| `tire_daily_checks`, `tire_daily_check_items` | Existing daily-check records that can create/link a tire request. |

## Files to review

- [Tire module menu registration](app/Modules/Tire/Module.php)
- [Driver access and request scoping](app/Modules/Tire/Services/TireAccessService.php)
- [Request controller](app/Modules/Tire/Controllers/TireRequestController.php)
- [Request workflow service](app/Modules/Tire/Services/TireRequestService.php)
- [My Requests page](app/Modules/Tire/Views/driver_requests/list.php)
- [Request wizard](app/Modules/Tire/Views/driver_requests/form.php)
- [Driver request styles](app/Modules/Tire/Views/assets/driver-tire-requests.css)
- [Responsible employee handover form](app/Modules/Tire/Views/tire_assignment/_change_driver_modal.php)
- [Request base schema migration](app/Modules/Tire/Database/Migrations/2026-11-19-102000_CreateTireRequests.php)
- [Request workflow schema migration](app/Modules/Tire/Database/Migrations/2026-11-20-110000_CreateDriverTireRequestWorkflow.php)
- [Responsible employee schema migration](app/Modules/Tire/Database/Migrations/2026-11-20-120000_AddResponsibleDriverToTireAssignments.php)

## Verification performed

- PHP syntax check passed for the My Requests view.
- `git diff --check` passed for the My Requests view and its stylesheet.
- The signed-in employee page was opened in the browser: the direct Tires sidebar link, four summary cards, top-right request action, request filters, and empty state were visible.

The schema section describes the repository migrations; it is not a claim that migrations were run against a separate database during this documentation task.
