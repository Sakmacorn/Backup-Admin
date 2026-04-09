<?php

include __DIR__ . '/../connection/db_connect.php';

// Handle AJAX POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle delete incident
    if (isset($_POST['delete_incident'])) {
        $incidentId = intval($_POST['incident_id']);
        $deleteQuery = "DELETE FROM incidents WHERE id = $incidentId";
        $conn->query($deleteQuery);
        exit;
    }

    // Handle status change
    if (isset($_POST['update_status'])) {
        $incidentId = intval($_POST['incident_id']);
        $newStatus = $conn->real_escape_string($_POST['new_status']);
        $updateQuery = "UPDATE incidents SET status = '$newStatus' WHERE id = $incidentId";
        $conn->query($updateQuery);
        exit;
    }

    // Handle approve & respond
    if (isset($_POST['approve_incident'])) {
        $incidentId = intval($_POST['incident_id']);
        $message   = $conn->real_escape_string($_POST['response_message']);

        // Check if incident exists
        $checkQuery = "SELECT id FROM incidents WHERE id = $incidentId";
        $checkResult = $conn->query($checkQuery);
        if (!$checkResult || $checkResult->num_rows === 0) {
            echo json_encode(['success' => false, 'error' => 'Incident not found']);
            exit;
        }

        // Update incident status
        $statusQuery = "UPDATE incidents SET status = 'Approved' WHERE id = $incidentId";
        $statusResult = $conn->query($statusQuery);

        if (!$statusResult) {
            echo json_encode(['success' => false, 'error' => 'Failed to update status: ' . $conn->error]);
            exit;
        }

        // Check if admin_response column exists, create if not
        $colCheck = $conn->query("SHOW COLUMNS FROM incidents LIKE 'admin_response'");
        if ($colCheck && $colCheck->num_rows === 0) {
            $alterResult = $conn->query("ALTER TABLE incidents ADD COLUMN admin_response TEXT NULL AFTER status");
            if (!$alterResult) {
                echo json_encode(['success' => false, 'error' => 'Failed to add admin_response column: ' . $conn->error]);
                exit;
            }
        }

        // Update admin response
        $responseQuery = "UPDATE incidents SET admin_response = '$message' WHERE id = $incidentId";
        $responseResult = $conn->query($responseQuery);

        if (!$responseResult) {
            echo json_encode(['success' => false, 'error' => 'Failed to save response: ' . $conn->error]);
            exit;
        }

        echo json_encode(['success' => true, 'message' => 'Incident approved successfully!']);
        exit;
    }
}

// Continue with page display logic only if not an AJAX request
$searchTerm = trim($_GET['search'] ?? '');
$typeFilter = trim($_GET['incident_type'] ?? '');
$statusFilter = trim($_GET['status_filter'] ?? '');
$dateFilter = trim($_GET['date'] ?? '');

$filters = [];
if ($searchTerm !== '') {
    $search = $conn->real_escape_string($searchTerm);
    $clauses = [];
    foreach ($searchableFields as $field) {
        $clauses[] = "$field LIKE '%$search%'";
    }
    if (count($clauses) > 0) {
        $filters[] = '(' . implode(' OR ', $clauses) . ')';
    }
}
if ($typeFilter !== '') {
    $type = $conn->real_escape_string($typeFilter);
    $filters[] = "emergency_type = '$type'";
}
if ($statusFilter !== '') {
    $status = $conn->real_escape_string($statusFilter);
    $filters[] = "status = '$status'";
}
if ($dateFilter !== '' && $hasReportedAtDisplay) {
    $date = $conn->real_escape_string($dateFilter);
    $filters[] = "DATE(reported_at_display) = '$date'";
}

$incidents = [];
$query = "SELECT * FROM incidents";
if (count($filters) > 0) {
    $query .= ' WHERE ' . implode(' AND ', $filters);
}
$query .= " ORDER BY id DESC";
$result = $conn->query($query);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $incidents[] = $row;
    }
}

$totalIncidents = count($incidents);
?>

<div class="dash-card">

    <style>
    @media (max-width: 768px) {
        .filter-bar {
            flex-direction: column;
            align-items: stretch;
            gap: 10px;
        }

        .filter-bar .form-control,
        .filter-bar .form-select,
        .filter-bar .btn-bfp {
            width: 100% !important;
            min-width: 0;
        }

        .table-responsive {
            overflow-x: auto;
        }

        .dash-table th,
        .dash-table td {
            white-space: normal;
            font-size: 13px;
        }

        .dash-table td .btn {
            width: 100%;
        }
    }
    </style>

    <!-- Header -->
    <div class="dash-card-title">
        Incident Records
    </div>

    <!-- Filter Bar -->
    <form method="get" action="admin_page.php" class="filter-bar">
        <input type="hidden" name="page" value="incidents">
        <input type="text" name="search" class="form-control" placeholder="Search location or type…"
            value="<?php echo htmlspecialchars($searchTerm); ?>" style="max-width:240px;">
        <select name="incident_type" class="form-select" style="max-width:160px;">
            <option value="">All Types</option>
            <option value="Fire" <?php echo $typeFilter === 'Fire' ? ' selected' : ''; ?>>Fire</option>
            <option value="Flood" <?php echo $typeFilter === 'Flood' ? ' selected' : ''; ?>>Flood</option>
            <option value="Accident" <?php echo $typeFilter === 'Accident' ? ' selected' : ''; ?>>Accident</option>
            <option value="Earthquake" <?php echo $typeFilter === 'Earthquake' ? ' selected' : ''; ?>>Earthquake
            </option>
            <option value="Other" <?php echo $typeFilter === 'Other' ? ' selected' : ''; ?>>Other</option>
        </select>
        <select name="status_filter" class="form-select" style="max-width:140px;">
            <option value="">All Status</option>
            <option value="Active" <?php echo $statusFilter === 'Active' ? ' selected' : ''; ?>>Active</option>
            <option value="On-going" <?php echo $statusFilter === 'On-going' ? ' selected' : ''; ?>>On-going</option>
            <option value="Resolved" <?php echo $statusFilter === 'Resolved' ? ' selected' : ''; ?>>Resolved</option>
            <option value="Approved" <?php echo $statusFilter === 'Approved' ? ' selected' : ''; ?>>Approved</option>
            <option value="Accepted" <?php echo $statusFilter === 'Accepted' ? ' selected' : ''; ?>>Accepted</option>
            <option value="Rejected" <?php echo $statusFilter === 'Rejected' ? ' selected' : ''; ?>>Rejected</option>
            <option value="Pending" <?php echo $statusFilter === 'Pending' ? ' selected' : ''; ?>>Pending</option>
        </select>
        <input type="date" name="date" class="form-control" value="<?php echo htmlspecialchars($dateFilter); ?>"
            style="max-width:160px;">
        <button type="submit" class="btn-bfp"><i class="bi bi-search"></i> Search</button>
    </form>

    <!-- Table -->
    <div class="table-responsive">
        <table class="table dash-table">
            <thead>
                <tr>
                    <th>#ID</th>
                    <th>Reference #</th>
                    <th>Type</th>
                    <th>Location</th>
                    <th>Description</th>
                    <th>Reporter</th>
                    <th>Email</th>
                    <th>Contact</th>
                    <th>Date Reported</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($incidents) > 0) : ?>
                <?php foreach ($incidents as $incident) : ?>
                <tr>
                    <td class="text-muted">#<?php echo str_pad($incident['id'], 3, '0', STR_PAD_LEFT); ?></td>
                    <td><?php echo htmlspecialchars($incident['reference_number'] ?? 'N/A'); ?></td>
                    <td><?php echo htmlspecialchars($incident['emergency_type']); ?></td>
                    <td><?php echo htmlspecialchars($incident['location']); ?></td>
                    <td style="max-width:120px;" class="text-truncate">
                        <?php echo htmlspecialchars($incident['description']); ?></td>
                    <td><?php echo htmlspecialchars($incident['full_name']); ?></td>
                    <td style="font-size:12px;"><?php echo htmlspecialchars($incident['user_email'] ?? 'N/A'); ?></td>
                    <td><?php echo htmlspecialchars($incident['contact_number'] ?? 'N/A'); ?></td>
                    <td><?php echo htmlspecialchars($incident['reported_at_display']); ?></td>
                    <td>
                        <button class="btn btn-sm status-btn" style="font-size:11px;padding:4px 8px;"
                            data-incident-id="<?php echo $incident['id']; ?>"
                            data-incident-status="<?php echo htmlspecialchars($incident['status']); ?>"
                            data-change-status>
                            <?php
                                $statusClass = 'btn-secondary';
                                if (strtolower($incident['status']) == 'accepted') $statusClass = 'btn-success';
                                elseif (strtolower($incident['status']) == 'approved') $statusClass = 'btn-success';
                                elseif (strtolower($incident['status']) == 'rejected') $statusClass = 'btn-danger';
                                elseif (strtolower($incident['status']) == 'pending') $statusClass = 'btn-warning';
                                elseif (strtolower($incident['status']) == 'responding') $statusClass = 'btn-info';
                                ?>
                            <span class="<?php echo $statusClass; ?>">
                                <?php echo htmlspecialchars($incident['status']); ?>
                            </span>
                        </button>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-light me-1" title="View"
                            data-incident-id="<?php echo $incident['id']; ?>" data-view-incident
                            data-reference-number="<?php echo htmlspecialchars($incident['reference_number'] ?? ''); ?>"
                            data-emergency-type="<?php echo htmlspecialchars($incident['emergency_type'] ?? ''); ?>"
                            data-location="<?php echo htmlspecialchars($incident['location'] ?? ''); ?>"
                            data-description="<?php echo htmlspecialchars($incident['description'] ?? ''); ?>"
                            data-responder="<?php echo htmlspecialchars($incident['full_name'] ?? ''); ?>"
                            data-reported-at="<?php echo htmlspecialchars($incident['reported_at_display'] ?? ''); ?>"
                            data-status="<?php echo htmlspecialchars($incident['status'] ?? ''); ?>"
                            data-created-at="<?php echo htmlspecialchars($incident['created_at'] ?? ''); ?>"><i
                                class="bi bi-eye"></i></button>
                        <?php if (strtolower($incident['status']) === 'pending') : ?>
                        <button class="btn btn-sm btn-success me-1" title="Approve & Respond" data-approve-incident
                            data-incident-id="<?php echo $incident['id']; ?>"
                            data-reference-number="<?php echo htmlspecialchars($incident['reference_number'] ?? 'N/A'); ?>"
                            data-emergency-type="<?php echo htmlspecialchars($incident['emergency_type'] ?? ''); ?>"
                            data-location="<?php echo htmlspecialchars($incident['location'] ?? ''); ?>"
                            data-reporter="<?php echo htmlspecialchars($incident['full_name'] ?? ''); ?>"
                            data-contact="<?php echo htmlspecialchars($incident['contact_number'] ?? ''); ?>"
                            data-email="<?php echo htmlspecialchars($incident['user_email'] ?? ''); ?>"><i
                                class="bi bi-check-circle"></i> Approve</button>
                        <?php endif; ?>
                        <button class="btn btn-sm btn-light text-danger" title="Delete"
                            data-incident-id="<?php echo $incident['id']; ?>" data-delete-incident><i
                                class="bi bi-trash"></i></button>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php else : ?>
                <tr>
                    <td colspan="11" class="text-center text-muted py-4">No incidents found</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-between align-items-center mt-3">
        <small class="text-muted">Showing 1–<?php echo min(5, $totalIncidents); ?> of <?php echo $totalIncidents; ?>
            incidents</small>
        <nav>
            <ul class="pagination pagination-sm mb-0">
                <li class="page-item disabled"><a class="page-link" href="#">‹</a></li>
                <li class="page-item active"><a class="page-link" href="#"
                        style="background:var(--bfp-red);border-color:var(--bfp-red);">1</a></li>
                <li class="page-item"><a class="page-link" href="#">2</a></li>
                <li class="page-item"><a class="page-link" href="#">3</a></li>
                <li class="page-item"><a class="page-link" href="#">›</a></li>
            </ul>
        </nav>
    </div>

</div>

<!-- APPROVE & RESPOND MODAL -->
<div class="modal fade" id="approveRespondModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content" style="border-radius:12px;">
            <div class="modal-header border-0 pb-0">
                <div>
                    <h6 class="modal-title fw-semibold"><i class="bi bi-check-circle-fill text-success me-2"></i>Approve
                        Incident &amp; Send Message</h6>
                    <p class="text-muted mb-0" style="font-size:12px;" id="approveModalSub">Incident · Location</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">

                <!-- Incident summary -->
                <div class="row g-2 mb-3 p-3" style="background:#f8f9fa;border-radius:8px;font-size:13px;">
                    <div class="col-6">
                        <span class="text-muted">Reporter:</span>
                        <strong id="approveReporter" class="ms-1">—</strong>
                    </div>
                    <div class="col-6">
                        <span class="text-muted">Contact:</span>
                        <strong id="approveContact" class="ms-1">—</strong>
                    </div>
                    <div class="col-6">
                        <span class="text-muted">Email:</span>
                        <strong id="approveEmail" class="ms-1">—</strong>
                    </div>
                    <div class="col-6">
                        <span class="text-muted">Type:</span>
                        <strong id="approveType" class="ms-1">—</strong>
                    </div>
                </div>

                <!-- Quick message chips -->
                <label class="form-label fw-semibold" style="font-size:12px;">Quick Messages</label>
                <div class="row g-2 mb-3" id="approveQuickMsgs">
                    <div class="col-md-6">
                        <button type="button" class="btn btn-outline-secondary w-100 text-start quick-msg-chip"
                            style="font-size:12px;border-radius:8px;padding:8px 12px;">
                            <i class="bi bi-truck me-1"></i> Fire truck is on the way. Please stay clear and wait for
                            our team.
                        </button>
                    </div>
                    <div class="col-md-6">
                        <button type="button" class="btn btn-outline-secondary w-100 text-start quick-msg-chip"
                            style="font-size:12px;border-radius:8px;padding:8px 12px;">
                            <i class="bi bi-clock me-1"></i> Help is on the way. Our responders will arrive in
                            approximately 8–12 minutes.
                        </button>
                    </div>
                    <div class="col-md-6">
                        <button type="button" class="btn btn-outline-secondary w-100 text-start quick-msg-chip"
                            style="font-size:12px;border-radius:8px;padding:8px 12px;">
                            <i class="bi bi-geo-alt me-1"></i> Your report has been approved. BFP unit has been
                            dispatched to your location.
                        </button>
                    </div>
                    <div class="col-md-6">
                        <button type="button" class="btn btn-outline-secondary w-100 text-start quick-msg-chip"
                            style="font-size:12px;border-radius:8px;padding:8px 12px;">
                            <i class="bi bi-exclamation-triangle me-1"></i> Emergency acknowledged. Please evacuate
                            immediately and keep bystanders away.
                        </button>
                    </div>
                </div>

                <!-- Custom message -->
                <label class="form-label fw-semibold" style="font-size:12px;">Message to Reporter <span
                        class="text-danger">*</span></label>
                <textarea id="approveResponseMsg" class="form-control" rows="3"
                    placeholder="Type a custom message or select one above…"
                    style="font-size:13px;border-radius:8px;"></textarea>
                <div id="approveMsgError" class="text-danger mt-1" style="font-size:12px;display:none;">Please enter a
                    message before sending.</div>

            </div>
            <div class="modal-footer border-0 pt-0">
                <button class="btn btn-sm btn-light" data-bs-dismiss="modal">Cancel</button>
                <button class="btn btn-success px-4" id="approveSendBtn"><i class="bi bi-send me-1"></i> Send Message & Approve</button>
            </div>
        </div>
    </div>
</div>

<!-- CHANGE STATUS MODAL -->
<div class="modal fade" id="changeStatusModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:12px;">
            <div class="modal-header border-0 pb-0">
                <h6 class="modal-title fw-semibold">Change Incident Status</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted mb-3">Select a new status for this incident:</p>
                <div class="d-grid gap-2">
                    <button class="btn btn-success" data-status="Approved"><i class="bi bi-check-circle"></i>
                        Approved</button>
                    <button class="btn btn-success" data-status="Accepted"><i class="bi bi-check-circle"></i>
                        Accepted</button>
                    <button class="btn btn-warning" data-status="Pending"><i class="bi bi-clock"></i> Pending</button>
                    <button class="btn btn-danger" data-status="Rejected"><i class="bi bi-x-circle"></i>
                        Rejected</button>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button class="btn btn-sm btn-light" data-bs-dismiss="modal">Cancel</button>
            </div>
        </div>
    </div>
</div>

<!-- VIEW INCIDENT MODAL -->
<div class="modal fade" id="viewIncidentModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content" style="border-radius:12px;">
            <div class="modal-header border-0 pb-0">
                <h6 class="modal-title fw-semibold">Incident Details</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div style="font-size:11px;color:#888;margin-bottom:2px;">Incident ID</div>
                        <div id="viewIncidentId" style="font-size:14px;font-weight:500;">#N/A</div>
                    </div>
                    <div class="col-md-6">
                        <div style="font-size:11px;color:#888;margin-bottom:2px;">Type</div>
                        <div id="viewIncidentType" style="font-size:14px;font-weight:500;">N/A</div>
                    </div>
                    <div class="col-md-6">
                        <div style="font-size:11px;color:#888;margin-bottom:2px;">Location</div>
                        <div id="viewIncidentLocation" style="font-size:14px;">N/A</div>
                    </div>
                    <div class="col-md-6">
                        <div style="font-size:11px;color:#888;margin-bottom:2px;">Responder</div>
                        <div id="viewIncidentResponder" style="font-size:14px;">N/A</div>
                    </div>
                    <div class="col-md-6">
                        <div style="font-size:11px;color:#888;margin-bottom:2px;">Date of Incident</div>
                        <div id="viewIncidentDate" style="font-size:14px;">N/A</div>
                    </div>
                    <div class="col-md-6">
                        <div style="font-size:11px;color:#888;margin-bottom:2px;">Status</div>
                        <span id="viewIncidentStatus" class="pill pill-secondary">N/A</span>
                    </div>
                    <div class="col-12">
                        <div style="font-size:11px;color:#888;margin-bottom:4px;">Description</div>
                        <div id="viewIncidentDescription"
                            style="font-size:13.5px;background:#fafafa;border:1px solid #e9eaec;border-radius:8px;padding:12px;">
                            N/A
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div style="font-size:11px;color:#888;margin-bottom:2px;">Created At</div>
                        <div id="viewIncidentCreatedAt" style="font-size:13px;color:#555;">N/A</div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button class="btn btn-sm btn-light" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- ADD / EDIT INCIDENT MODAL -->
<div class="modal fade" id="incidentModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content" style="border-radius:12px;">
            <div class="modal-header border-0 pb-0">
                <h6 class="modal-title fw-semibold">Log New Incident</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" style="font-size:12px;font-weight:500;">Incident Type</label>
                        <select class="form-select form-select-sm">
                            <option>Structure Fire</option>
                            <option>Grass Fire</option>
                            <option>Vehicle Fire</option>
                            <option>Electrical Fire</option>
                            <option>Chemical Fire</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" style="font-size:12px;font-weight:500;">Location</label>
                        <input type="text" class="form-control form-control-sm"
                            placeholder="e.g. Brgy. Sta. Mesa, Manila">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" style="font-size:12px;font-weight:500;">Responder</label>
                        <input type="text" class="form-control form-control-sm" placeholder="Last, First name">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" style="font-size:12px;font-weight:500;">Date of Incident</label>
                        <input type="date" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" style="font-size:12px;font-weight:500;">Status</label>
                        <select class="form-select form-select-sm">
                            <option>Active</option>
                            <option>On-going</option>
                            <option>Resolved</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label" style="font-size:12px;font-weight:500;">Description</label>
                        <textarea class="form-control form-control-sm" rows="3"
                            placeholder="Brief description of the incident…"></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button class="btn btn-sm btn-light" data-bs-dismiss="modal">Cancel</button>
                <button class="btn-bfp" style="font-size:13px;padding:6px 18px;">Save Incident</button>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('addIncidentBtn')
    ?.addEventListener('click', () => new bootstrap.Modal(document.getElementById('incidentModal')).show());

/* Change status handler */
document.querySelectorAll('[data-change-status]').forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.preventDefault();
        const incidentId = this.dataset.incidentId;
        const currentStatus = this.dataset.incidentStatus;

        const modal = new bootstrap.Modal(document.getElementById('changeStatusModal'));
        modal.show();

        /* Handle status option clicks */
        document.querySelectorAll('#changeStatusModal [data-status]').forEach(statusBtn => {
            statusBtn.onclick = function() {
                const newStatus = this.dataset.status;
                const formData = new FormData();
                formData.append('update_status', 1);
                formData.append('incident_id', incidentId);
                formData.append('new_status', newStatus);

                fetch('pages/incidents.php', {
                        method: 'POST',
                        body: formData
                    }).then(response => response.text())
                    .then(() => {
                        modal.hide();
                        location.reload();
                    })
                    .catch(err => console.error('Status update failed:', err));
            };
        });
    });
});

/* Delete incident handler */
document.querySelectorAll('[data-delete-incident]').forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.preventDefault();
        const incidentId = this.dataset.incidentId;
        if (confirm('Are you sure you want to delete this incident?')) {
            const formData = new FormData();
            formData.append('delete_incident', 1);
            formData.append('incident_id', incidentId);

            fetch('pages/incidents.php', {
                    method: 'POST',
                    body: formData
                }).then(response => response.text())
                .then(() => location.reload())
                .catch(err => console.error('Delete failed:', err));
        }
    });
});

/* Approve & Respond handler */
let _approveIncidentId = null;

document.querySelectorAll('[data-approve-incident]').forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.preventDefault();
        const d = this.dataset;
        _approveIncidentId = d.incidentId;

        document.getElementById('approveModalSub').textContent =
            (d.referenceNumber || ('#' + d.incidentId)) + ' · ' + (d.emergencyType || '') + ' · ' + (d
                .location || '');
        document.getElementById('approveReporter').textContent = d.reporter || 'N/A';
        document.getElementById('approveContact').textContent = d.contact || 'N/A';
        document.getElementById('approveEmail').textContent = d.email || 'N/A';
        document.getElementById('approveType').textContent = d.emergencyType || 'N/A';
        document.getElementById('approveResponseMsg').value = '';
        document.getElementById('approveMsgError').style.display = 'none';

        document.querySelectorAll('.quick-msg-chip').forEach(c => c.classList.remove('btn-success',
            'text-white', 'border-success'));
        document.querySelectorAll('.quick-msg-chip').forEach(c => c.classList.add(
            'btn-outline-secondary'));

        new bootstrap.Modal(document.getElementById('approveRespondModal')).show();
    });
});

/* Quick message chip selection */
document.querySelectorAll('.quick-msg-chip').forEach(chip => {
    chip.addEventListener('click', function() {
        document.querySelectorAll('.quick-msg-chip').forEach(c => {
            c.classList.remove('btn-success', 'text-white', 'border-success');
            c.classList.add('btn-outline-secondary');
        });
        this.classList.remove('btn-outline-secondary');
        this.classList.add('btn-success', 'text-white', 'border-success');
        document.getElementById('approveResponseMsg').value = this.textContent.trim();
        document.getElementById('approveMsgError').style.display = 'none';
    });
});

/* Send approval */
document.getElementById('approveSendBtn')?.addEventListener('click', function() {
    const msg = document.getElementById('approveResponseMsg').value.trim();
    if (!msg) {
        document.getElementById('approveMsgError').style.display = 'block';
        return;
    }
    const formData = new FormData();
    formData.append('approve_incident', 1);
    formData.append('incident_id', _approveIncidentId);
    formData.append('response_message', msg);

    console.log('Sending approval request:');
    console.log('Incident ID:', _approveIncidentId);
    console.log('Message:', msg);

    this.disabled = true;
    this.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Sending…';

    fetch('pages/incidents.php', {
            method: 'POST',
            body: formData
        })
        .then(r => {
            console.log('Response status:', r.status);
            console.log('Response headers:', r.headers);
            return r.text(); // Get text first to debug
        })
        .then(text => {
            console.log('Raw response:', text);
            try {
                const data = JSON.parse(text);
                if (data.success) {
                    bootstrap.Modal.getInstance(document.getElementById('approveRespondModal')).hide();
                    
                    // Show success notification
                    showNotification('✅ Incident approved successfully!', 'success');
                    
                    // Reload after a short delay to show the notification
                    setTimeout(() => {
                        location.reload();
                    }, 2000);
                } else {
                    console.error('Server error:', data.error);
                    showNotification('❌ ' + (data.error || 'Failed to approve incident. Please try again.'), 'error');
                }
            } catch (e) {
                console.error('JSON parse error:', e);
                console.error('Response text:', text);
                showNotification('❌ Server error. Please try again.', 'error');
            }
        })
        .catch(err => {
            console.error('Network error:', err);
            this.disabled = false;
            this.innerHTML = '<i class="bi bi-send me-1"></i> Send Message & Approve';
            showNotification('❌ Network error. Please check your connection and try again.', 'error');
        });
});
</script>

<!-- Notification Styles and Script -->
<style>
.notification {
    position: fixed;
    top: 20px;
    right: 20px;
    z-index: 9999;
    padding: 15px 20px;
    border-radius: 8px;
    color: white;
    font-weight: 500;
    font-size: 14px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    transform: translateX(400px);
    transition: transform 0.3s ease;
    max-width: 350px;
}

.notification.show {
    transform: translateX(0);
}

.notification.success {
    background: #28a745;
}

.notification.error {
    background: #dc3545;
}
</style>

<script>
function showNotification(message, type = 'success') {
    const notification = document.createElement('div');
    notification.className = `notification ${type}`;
    notification.textContent = message;
    
    document.body.appendChild(notification);
    
    // Trigger animation
    setTimeout(() => notification.classList.add('show'), 100);
    
    // Remove after 3 seconds
    setTimeout(() => {
        notification.classList.remove('show');
        setTimeout(() => {
            if (notification.parentNode) {
                notification.parentNode.removeChild(notification);
            }
        }, 300);
    }, 3000);
}
</script>