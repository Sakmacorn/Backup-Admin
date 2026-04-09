<?php
/* pages/logs.php
   BFP Admin — Activity Logs
   DB columns: id, user, action, module, created_at
   Frontend mock only — replace mock data with DB query later
-------------------------------------------------- */

/* Module → pill color mapping (reuse when wiring DB) */
$module_colors = [
    'Incidents' => 'pill-danger',
    'Users'     => 'pill-info',
    'Reports'   => 'pill-warning',
    'Auth'      => 'pill-gray',
    'System'    => 'pill-success',
];
?>

<div class="dash-card">

    <!-- Header -->
    <div class="dash-card-title">
        Activity Logs
        <button class="btn-outline-bfp"><i class="bi bi-download"></i> Export Logs</button>
    </div>

    <!-- Filter Bar -->
    <div class="filter-bar">
        <input type="text" class="form-control" placeholder="Search user or action…" style="max-width:220px;">
        <select class="form-select" style="max-width:140px;">
            <option value="">All Modules</option>
            <option>Incidents</option>
            <option>Users</option>
            <option>Reports</option>
            <option>Auth</option>
            <option>System</option>
        </select>
        <input type="date" class="form-control" style="max-width:160px;">
        <button class="btn-bfp"><i class="bi bi-search"></i> Search</button>
        <button class="btn btn-sm btn-light ms-auto text-danger border" onclick="if(confirm('Clear all logs?')){}">
            <i class="bi bi-trash"></i> Clear Logs
        </button>
    </div>

    <!-- Table -->
    <div class="table-responsive">
        <table class="table dash-table">
            <thead>
                <tr>
                    <th>#ID</th>
                    <th>User</th>
                    <th>Action</th>
                    <th>Module</th>
                    <th>Created At</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="text-muted">001</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div
                                style="width:26px;height:26px;border-radius:50%;background:var(--bfp-red);color:#fff;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:600;">
                                A</div>
                            admin
                        </div>
                    </td>
                    <td>Created incident record #INC-001</td>
                    <td><span class="pill pill-danger">Incidents</span></td>
                    <td>2026-04-08 07:32:15</td>
                </tr>
                <tr>
                    <td class="text-muted">002</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div
                                style="width:26px;height:26px;border-radius:50%;background:#3b82f6;color:#fff;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:600;">
                                J</div>
                            jreyes
                        </div>
                    </td>
                    <td>Updated own profile</td>
                    <td><span class="pill pill-info">Users</span></td>
                    <td>2026-04-08 07:15:44</td>
                </tr>
                <tr>
                    <td class="text-muted">003</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div
                                style="width:26px;height:26px;border-radius:50%;background:#f59e0b;color:#fff;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:600;">
                                M</div>
                            msantos
                        </div>
                    </td>
                    <td>Generated weekly report — Wk 14</td>
                    <td><span class="pill pill-warning">Reports</span></td>
                    <td>2026-04-07 17:30:02</td>
                </tr>
                <tr>
                    <td class="text-muted">004</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div
                                style="width:26px;height:26px;border-radius:50%;background:var(--bfp-red);color:#fff;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:600;">
                                A</div>
                            admin
                        </div>
                    </td>
                    <td>Changed incident #INC-002 status to Resolved</td>
                    <td><span class="pill pill-danger">Incidents</span></td>
                    <td>2026-04-07 15:10:38</td>
                </tr>
                <tr>
                    <td class="text-muted">005</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div
                                style="width:26px;height:26px;border-radius:50%;background:#6b7280;color:#fff;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:600;">
                                A</div>
                            adetorre
                        </div>
                    </td>
                    <td>Logged in</td>
                    <td><span class="pill pill-gray">Auth</span></td>
                    <td>2026-04-07 08:00:01</td>
                </tr>
                <tr>
                    <td class="text-muted">006</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div
                                style="width:26px;height:26px;border-radius:50%;background:var(--bfp-red);color:#fff;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:600;">
                                A</div>
                            admin
                        </div>
                    </td>
                    <td>Added new user blim</td>
                    <td><span class="pill pill-info">Users</span></td>
                    <td>2026-04-06 14:22:55</td>
                </tr>
                <tr>
                    <td class="text-muted">007</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div
                                style="width:26px;height:26px;border-radius:50%;background:#16a34a;color:#fff;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:600;">
                                R</div>
                            rcruz
                        </div>
                    </td>
                    <td>Generated daily dispatch log — Apr 6</td>
                    <td><span class="pill pill-warning">Reports</span></td>
                    <td>2026-04-06 23:59:00</td>
                </tr>
                <tr>
                    <td class="text-muted">008</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div
                                style="width:26px;height:26px;border-radius:50%;background:var(--bfp-red);color:#fff;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:600;">
                                A</div>
                            admin
                        </div>
                    </td>
                    <td>Logged in</td>
                    <td><span class="pill pill-gray">Auth</span></td>
                    <td>2026-04-06 07:55:12</td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-between align-items-center mt-3">
        <small class="text-muted">Showing 1–8 of 301 log entries</small>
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