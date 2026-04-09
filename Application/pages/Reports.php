<?php
/* pages/incidents.php
   BFP Admin — Incident Records
   DB columns: id, type, location, description, responder, status, date, created_at
   Frontend mock only — replace mock data with DB query later
-------------------------------------------------- */
?>

<div class="dash-card">

    <!-- Header -->
    <div class="dash-card-title">
        Incident Records
        <button class="btn-bfp" id="addIncidentBtn">
            <i class="bi bi-plus-lg"></i> Log Incident
        </button>
    </div>

    <!-- Filter Bar -->
    <div class="filter-bar">
        <input type="text" class="form-control" placeholder="Search location or type…" style="max-width:240px;">
        <select class="form-select" style="max-width:160px;">
            <option value="">All Types</option>
            <option>Structure Fire</option>
            <option>Grass Fire</option>
            <option>Vehicle Fire</option>
            <option>Electrical Fire</option>
            <option>Chemical Fire</option>
        </select>
        <select class="form-select" style="max-width:140px;">
            <option value="">All Status</option>
            <option>Active</option>
            <option>On-going</option>
            <option>Resolved</option>
        </select>
        <input type="date" class="form-control" style="max-width:160px;">
        <button class="btn-bfp"><i class="bi bi-search"></i> Search</button>
        <button class="btn-outline-bfp ms-auto"><i class="bi bi-download"></i> Export</button>
    </div>

    <!-- Table -->
    <div class="table-responsive">
        <table class="table dash-table">
            <thead>
                <tr>
                    <th>#ID</th>
                    <th>Type</th>
                    <th>Location</th>
                    <th>Description</th>
                    <th>Responder</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="text-muted">#001</td>
                    <td>Structure Fire</td>
                    <td>Brgy. Sta. Mesa, Manila</td>
                    <td style="max-width:180px;" class="text-truncate">2-storey residential building fully engulfed</td>
                    <td>Reyes, Juan</td>
                    <td>Apr 8, 2026</td>
                    <td><span class="pill pill-danger">Active</span></td>
                    <td>
                        <button class="btn btn-sm btn-light me-1" title="View"><i class="bi bi-eye"></i></button>
                        <button class="btn btn-sm btn-light me-1" title="Edit"><i class="bi bi-pencil"></i></button>
                        <button class="btn btn-sm btn-light text-danger" title="Delete"><i
                                class="bi bi-trash"></i></button>
                    </td>
                </tr>
                <tr>
                    <td class="text-muted">#002</td>
                    <td>Grass Fire</td>
                    <td>Quezon City, NCR</td>
                    <td style="max-width:180px;" class="text-truncate">Uncontrolled grass fire near residential area
                    </td>
                    <td>Santos, Maria</td>
                    <td>Apr 7, 2026</td>
                    <td><span class="pill pill-success">Resolved</span></td>
                    <td>
                        <button class="btn btn-sm btn-light me-1" title="View"><i class="bi bi-eye"></i></button>
                        <button class="btn btn-sm btn-light me-1" title="Edit"><i class="bi bi-pencil"></i></button>
                        <button class="btn btn-sm btn-light text-danger" title="Delete"><i
                                class="bi bi-trash"></i></button>
                    </td>
                </tr>
                <tr>
                    <td class="text-muted">#003</td>
                    <td>Vehicle Fire</td>
                    <td>EDSA, Pasig</td>
                    <td style="max-width:180px;" class="text-truncate">Passenger van caught fire along EDSA southbound
                    </td>
                    <td>Cruz, Ramon</td>
                    <td>Apr 7, 2026</td>
                    <td><span class="pill pill-warning">On-going</span></td>
                    <td>
                        <button class="btn btn-sm btn-light me-1" title="View"><i class="bi bi-eye"></i></button>
                        <button class="btn btn-sm btn-light me-1" title="Edit"><i class="bi bi-pencil"></i></button>
                        <button class="btn btn-sm btn-light text-danger" title="Delete"><i
                                class="bi bi-trash"></i></button>
                    </td>
                </tr>
                <tr>
                    <td class="text-muted">#004</td>
                    <td>Electrical Fire</td>
                    <td>Tondo, Manila</td>
                    <td style="max-width:180px;" class="text-truncate">Faulty wiring caused fire in commercial shop</td>
                    <td>Dela Torre, Ana</td>
                    <td>Apr 6, 2026</td>
                    <td><span class="pill pill-success">Resolved</span></td>
                    <td>
                        <button class="btn btn-sm btn-light me-1" title="View"><i class="bi bi-eye"></i></button>
                        <button class="btn btn-sm btn-light me-1" title="Edit"><i class="bi bi-pencil"></i></button>
                        <button class="btn btn-sm btn-light text-danger" title="Delete"><i
                                class="bi bi-trash"></i></button>
                    </td>
                </tr>
                <tr>
                    <td class="text-muted">#005</td>
                    <td>Chemical Fire</td>
                    <td>Caloocan, NCR</td>
                    <td style="max-width:180px;" class="text-truncate">Chemical warehouse fire with hazmat risk</td>
                    <td>Lim, Ben</td>
                    <td>Apr 5, 2026</td>
                    <td><span class="pill pill-danger">Active</span></td>
                    <td>
                        <button class="btn btn-sm btn-light me-1" title="View"><i class="bi bi-eye"></i></button>
                        <button class="btn btn-sm btn-light me-1" title="Edit"><i class="bi bi-pencil"></i></button>
                        <button class="btn btn-sm btn-light text-danger" title="Delete"><i
                                class="bi bi-trash"></i></button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-between align-items-center mt-3">
        <small class="text-muted">Showing 1–5 of 37 incidents</small>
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
                        <div style="font-size:14px;font-weight:500;">#INC-001</div>
                    </div>
                    <div class="col-md-6">
                        <div style="font-size:11px;color:#888;margin-bottom:2px;">Type</div>
                        <div style="font-size:14px;font-weight:500;">Structure Fire</div>
                    </div>
                    <div class="col-md-6">
                        <div style="font-size:11px;color:#888;margin-bottom:2px;">Location</div>
                        <div style="font-size:14px;">Brgy. Sta. Mesa, Manila</div>
                    </div>
                    <div class="col-md-6">
                        <div style="font-size:11px;color:#888;margin-bottom:2px;">Responder</div>
                        <div style="font-size:14px;">Reyes, Juan</div>
                    </div>
                    <div class="col-md-6">
                        <div style="font-size:11px;color:#888;margin-bottom:2px;">Date of Incident</div>
                        <div style="font-size:14px;">April 8, 2026</div>
                    </div>
                    <div class="col-md-6">
                        <div style="font-size:11px;color:#888;margin-bottom:2px;">Status</div>
                        <span class="pill pill-danger">Active</span>
                    </div>
                    <div class="col-12">
                        <div style="font-size:11px;color:#888;margin-bottom:4px;">Description</div>
                        <div
                            style="font-size:13.5px;background:#fafafa;border:1px solid #e9eaec;border-radius:8px;padding:12px;">
                            2-storey residential building fully engulfed in flames. Residents evacuated. Fire trucks on
                            scene.
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div style="font-size:11px;color:#888;margin-bottom:2px;">Created At</div>
                        <div style="font-size:13px;color:#555;">2026-04-08 07:32:15</div>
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
</script>