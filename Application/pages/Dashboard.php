<?php
/* pages/dashboard.php
   BFP Admin — Dashboard Overview
   Frontend mock only — wire up DB queries here later
-------------------------------------------------- */
?>

<!-- STAT CARDS ROW -->
<div class="row g-3 mb-4">

    <!-- Total Users -->
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card d-flex justify-content-between align-items-start">
            <div>
                <div class="stat-label">Total Users</div>
                <div class="stat-num">48</div>
                <div class="stat-trend trend-up">
                    <i class="bi bi-arrow-up-short"></i> 4 this month
                </div>
            </div>
            <div class="stat-icon" style="background:#fff0f0; color:var(--bfp-red);">
                <i class="bi bi-people-fill"></i>
            </div>
        </div>
    </div>

    <!-- Active Incidents -->
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card d-flex justify-content-between align-items-start">
            <div>
                <div class="stat-label">Active Incidents</div>
                <div class="stat-num">7</div>
                <div class="stat-trend trend-down">
                    <i class="bi bi-arrow-down-short"></i> 2 resolved today
                </div>
            </div>
            <div class="stat-icon" style="background:#fff7ed; color:#ea580c;">
                <i class="bi bi-fire"></i>
            </div>
        </div>
    </div>

    <!-- Reports Generated -->
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card d-flex justify-content-between align-items-start">
            <div>
                <div class="stat-label">Reports Generated</div>
                <div class="stat-num">124</div>
                <div class="stat-trend trend-info">
                    <i class="bi bi-dash"></i> 12 this week
                </div>
            </div>
            <div class="stat-icon" style="background:#eff6ff; color:#3b82f6;">
                <i class="bi bi-file-earmark-bar-graph-fill"></i>
            </div>
        </div>
    </div>

    <!-- Activity Logs -->
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card d-flex justify-content-between align-items-start">
            <div>
                <div class="stat-label">Log Entries Today</div>
                <div class="stat-num">301</div>
                <div class="stat-trend trend-up">
                    <i class="bi bi-arrow-up-short"></i> Active system
                </div>
            </div>
            <div class="stat-icon" style="background:#f0fdf4; color:#16a34a;">
                <i class="bi bi-journal-check"></i>
            </div>
        </div>
    </div>

</div>

<!-- BOTTOM ROW -->
<div class="row g-3">

    <!-- Recent Incidents -->
    <div class="col-lg-8">
        <div class="dash-card">
            <div class="dash-card-title">
                Recent Incidents
                <a href="#" data-page="incidents">View all →</a>
            </div>
            <table class="table dash-table">
                <thead>
                    <tr>
                        <th>#ID</th>
                        <th>Type</th>
                        <th>Location</th>
                        <th>Responder</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="text-muted">#INC-001</td>
                        <td>Structure Fire</td>
                        <td>Brgy. Sta. Mesa, Manila</td>
                        <td>Reyes, J.</td>
                        <td>Apr 8, 2026</td>
                        <td><span class="pill pill-danger">Active</span></td>
                    </tr>
                    <tr>
                        <td class="text-muted">#INC-002</td>
                        <td>Grass Fire</td>
                        <td>Quezon City, NCR</td>
                        <td>Santos, M.</td>
                        <td>Apr 7, 2026</td>
                        <td><span class="pill pill-success">Resolved</span></td>
                    </tr>
                    <tr>
                        <td class="text-muted">#INC-003</td>
                        <td>Vehicle Fire</td>
                        <td>EDSA, Pasig</td>
                        <td>Cruz, R.</td>
                        <td>Apr 7, 2026</td>
                        <td><span class="pill pill-warning">On-going</span></td>
                    </tr>
                    <tr>
                        <td class="text-muted">#INC-004</td>
                        <td>Electrical Fire</td>
                        <td>Tondo, Manila</td>
                        <td>Dela Torre, A.</td>
                        <td>Apr 6, 2026</td>
                        <td><span class="pill pill-success">Resolved</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="col-lg-4">
        <div class="dash-card h-100">
            <div class="dash-card-title">
                Recent Activity
                <a href="#" data-page="logs">View all →</a>
            </div>

            <div class="activity-item">
                <div class="act-dot" style="background:#16a34a;"></div>
                <div>
                    <div class="act-text"><strong>admin</strong> created a new incident report</div>
                    <div class="act-time">2 minutes ago · Incidents</div>
                </div>
            </div>
            <div class="activity-item">
                <div class="act-dot" style="background:#3b82f6;"></div>
                <div>
                    <div class="act-text"><strong>jreyes</strong> updated user profile</div>
                    <div class="act-time">15 minutes ago · Users</div>
                </div>
            </div>
            <div class="activity-item">
                <div class="act-dot" style="background:#f59e0b;"></div>
                <div>
                    <div class="act-text"><strong>msantos</strong> generated a monthly report</div>
                    <div class="act-time">1 hour ago · Reports</div>
                </div>
            </div>
            <div class="activity-item">
                <div class="act-dot" style="background:#C0140A;"></div>
                <div>
                    <div class="act-text"><strong>admin</strong> changed incident #INC-002 to Resolved</div>
                    <div class="act-time">2 hours ago · Incidents</div>
                </div>
            </div>
            <div class="activity-item">
                <div class="act-dot" style="background:#6b7280;"></div>
                <div>
                    <div class="act-text"><strong>adetorre</strong> logged in</div>
                    <div class="act-time">3 hours ago · Auth</div>
                </div>
            </div>

        </div>
    </div>

</div>