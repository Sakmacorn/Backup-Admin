<?php

require_once __DIR__ . '/../connection/db_connect.php';

$flash = '';
$searchValue = isset($_GET['q']) ? trim($_GET['q']) : '';
$roleFilter = isset($_GET['role']) ? trim($_GET['role']) : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['delete_user_id']) && is_numeric($_POST['delete_user_id'])) {
        $deleteId = intval($_POST['delete_user_id']);
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        if ($stmt) {
            $stmt->bind_param('i', $deleteId);
            $stmt->execute();
            $stmt->close();
            $flash = 'User deleted successfully.';
        }
    }

    if (isset($_POST['save_user'])) {
        $userId = !empty($_POST['id']) && is_numeric($_POST['id']) ? intval($_POST['id']) : 0;
        $firstName = trim($_POST['first_name'] ?? '');
        $lastName = trim($_POST['last_name'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');
        $role = trim($_POST['role'] ?? '');

        if ($firstName === '' || $lastName === '' || $username === '' || $role === '') {
            $flash = 'First name, last name, username and role are required.';
        } else {
            if ($userId > 0) {
                if ($password !== '') {
                    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $conn->prepare("UPDATE users SET firstname = ?, lastname = ?, username = ?, password = ?, role = ? WHERE id = ?");
                    if ($stmt) {
                        $stmt->bind_param('sssssi', $firstName, $lastName, $username, $hashedPassword, $role, $userId);
                        $stmt->execute();
                        $stmt->close();
                        $flash = 'User updated successfully.';
                    }
                } else {
                    $stmt = $conn->prepare("UPDATE users SET firstname = ?, lastname = ?, username = ?, role = ? WHERE id = ?");
                    if ($stmt) {
                        $stmt->bind_param('ssssi', $firstName, $lastName, $username, $role, $userId);
                        $stmt->execute();
                        $stmt->close();
                        $flash = 'User updated successfully.';
                    }
                }
            } else {
                if ($password === '') {
                    $flash = 'Password is required for new users.';
                } else {
                    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $conn->prepare("INSERT INTO users (firstname, lastname, username, password, role) VALUES (?, ?, ?, ?, ?)");
                    if ($stmt) {
                        $stmt->bind_param('sssss', $firstName, $lastName, $username, $hashedPassword, $role);
                        $stmt->execute();
                        $stmt->close();
                        $flash = 'New user added successfully.';
                    }
                }
            }
        }
    }
}

$users = [];
$optionalColumns = ['email', 'contact_number', 'address', 'phone', 'mobile'];
$availableExtraFields = [];
$columnResult = $conn->query("SHOW COLUMNS FROM users");
if ($columnResult) {
    while ($col = $columnResult->fetch_assoc()) {
        if (in_array($col['Field'], $optionalColumns, true)) {
            $availableExtraFields[] = $col['Field'];
        }
    }
}
$selectFields = array_merge(['id', 'firstname', 'lastname', 'username', 'role'], $availableExtraFields);
$sql = 'SELECT ' . implode(', ', $selectFields) . ' FROM users WHERE 1';
$params = [];
$types = '';

if ($searchValue !== '') {
    $sql .= " AND (firstname LIKE ? OR lastname LIKE ? OR username LIKE ?)";
    $searchTerm = "%{$searchValue}%";
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $types .= 'sss';
}

if ($roleFilter !== '') {
    $sql .= " AND role = ?";
    $params[] = $roleFilter;
    $types .= 's';
}

$sql .= " ORDER BY lastname, firstname";
$stmt = $conn->prepare($sql);
if ($stmt) {
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
    $stmt->close();
}
?>

<div class="dash-card">
    <?php if ($flash): ?>
        <div class="alert alert-success mb-3"><?php echo htmlspecialchars($flash, ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>

    <div class="dash-card-title">
        User Management

    </div>

    <!-- Filter Bar -->
    <form class="filter-bar" method="get" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8'); ?>?page=users">
        <input type="hidden" name="page" value="users">
        <input type="text" name="q" class="form-control" placeholder="Search name or username…" style="max-width:240px;" value="<?php echo htmlspecialchars($searchValue, ENT_QUOTES, 'UTF-8'); ?>">
        <select class="form-select" name="role" style="max-width:160px;">
            <option value="">All Roles</option>
            <option value="Admin"<?php echo $roleFilter === 'Admin' ? ' selected' : ''; ?>>Admin</option>
            <option value="User"<?php echo $roleFilter === 'User' ? ' selected' : ''; ?>>User</option>
        </select>
        <button class="btn-bfp"><i class="bi bi-search"></i> Search</button>
    </form>

    <!-- Table -->
    <div class="table-responsive">
        <table class="table dash-table">
            <thead>
                <tr>
                    <th>#ID</th>
                    <th>Full Name</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($users)): ?>
                    <?php foreach ($users as $user): ?>
                        <?php
                            $initials = strtoupper(substr($user['firstname'], 0, 1) . substr($user['lastname'], 0, 1));
                            $fullName = htmlspecialchars(trim($user['firstname'] . ' ' . $user['lastname']), ENT_QUOTES, 'UTF-8');
                            $username = htmlspecialchars($user['username'], ENT_QUOTES, 'UTF-8');
                            $role = htmlspecialchars($user['role'], ENT_QUOTES, 'UTF-8');
                            $roleLower = strtolower($user['role']);
                            $roleClass = 'pill-secondary';
                            switch ($roleLower) {
                                case 'admin':
                                    $roleClass = 'pill-danger';
                                    break;
                                case 'responder':
                                    $roleClass = 'pill-info';
                                    break;
                                case 'dispatcher':
                                    $roleClass = 'pill-warning';
                                    break;
                                case 'viewer':
                                    $roleClass = 'pill-gray';
                                    break;
                            }
                            $statusLabel = $roleLower === 'viewer' ? 'Inactive' : 'Active';
                            $statusClass = $roleLower === 'viewer' ? 'pill-warning' : 'pill-success';
                        ?>
                        <tr>
                            <td class="text-muted"><?php echo htmlspecialchars($user['id'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <button type="button" class="btn p-0 border-0" data-action="edit-user"
                                        data-user-id="<?php echo htmlspecialchars($user['id'], ENT_QUOTES, 'UTF-8'); ?>"
                                        data-first-name="<?php echo htmlspecialchars($user['firstname'], ENT_QUOTES, 'UTF-8'); ?>"
                                        data-last-name="<?php echo htmlspecialchars($user['lastname'], ENT_QUOTES, 'UTF-8'); ?>"
                                        data-username="<?php echo htmlspecialchars($user['username'], ENT_QUOTES, 'UTF-8'); ?>"
                                        data-role="<?php echo htmlspecialchars($user['role'], ENT_QUOTES, 'UTF-8'); ?>"
                                        style="background:none;padding:0;margin:0;cursor:pointer;">
                                        <div style="width:30px;height:30px;border-radius:50%;background:var(--bfp-red);color:#fff;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:600;">
                                            <?php echo $initials; ?></div>
                                    </button>
                                    <?php echo $fullName; ?>
                                </div>
                            </td>
                            <td><?php echo $username; ?></td>
                            <td><span class="pill <?php echo $roleClass; ?>"><?php echo $role; ?></span></td>
                            <td><span class="pill <?php echo $statusClass; ?>"><?php echo $statusLabel; ?></span></td>
                            <td>
                                <button type="button" class="btn btn-sm btn-light me-1" title="View" data-action="view-user"
                                data-user-id="<?php echo htmlspecialchars($user['id'], ENT_QUOTES, 'UTF-8'); ?>"
                                data-first-name="<?php echo htmlspecialchars($user['firstname'], ENT_QUOTES, 'UTF-8'); ?>"
                                data-last-name="<?php echo htmlspecialchars($user['lastname'], ENT_QUOTES, 'UTF-8'); ?>"
                                data-username="<?php echo htmlspecialchars($user['username'], ENT_QUOTES, 'UTF-8'); ?>"
                                data-role="<?php echo htmlspecialchars($user['role'], ENT_QUOTES, 'UTF-8'); ?>"
                                data-email="<?php echo htmlspecialchars($user['email'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                data-contact="<?php echo htmlspecialchars($user['contact_number'] ?? $user['phone'] ?? $user['mobile'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                data-address="<?php echo htmlspecialchars($user['address'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                            ><i class="bi bi-eye"></i></button>
                            <form method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8'); ?>?page=users" class="d-inline" onsubmit="return confirm('Delete this user?');">
                                    <input type="hidden" name="delete_user_id" value="<?php echo htmlspecialchars($user['id'], ENT_QUOTES, 'UTF-8'); ?>">
                                    <button type="submit" class="btn btn-sm btn-light text-danger" title="Delete"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center">No users found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-between align-items-center mt-3">
        <small class="text-muted">Showing <?php echo count($users); ?> users</small>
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

<!-- ADD / EDIT USER MODAL (frontend shell) -->
<div class="modal fade" id="userModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:12px;border:1px solid var(--border);">
            <form method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8'); ?>?page=users">
                <input type="hidden" id="userId" name="id" value="">
                <input type="hidden" name="save_user" value="1">
                <div class="modal-header border-0 pb-0">
                    <h6 class="modal-title fw-semibold">Add New User</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-6">
                            <label class="form-label" style="font-size:12px;font-weight:500;">First Name</label>
                            <input id="firstName" name="first_name" type="text" class="form-control form-control-sm" placeholder="e.g. Juan">
                        </div>
                        <div class="col-6">
                            <label class="form-label" style="font-size:12px;font-weight:500;">Last Name</label>
                            <input id="lastName" name="last_name" type="text" class="form-control form-control-sm" placeholder="e.g. Reyes">
                        </div>
                        <div class="col-12">
                            <label class="form-label" style="font-size:12px;font-weight:500;">Username</label>
                            <input id="username" name="username" type="text" class="form-control form-control-sm" placeholder="e.g. jreyes">
                        </div>
                        <div class="col-12">
                            <label class="form-label" style="font-size:12px;font-weight:500;">Password</label>
                            <input id="password" name="password" type="password" class="form-control form-control-sm" placeholder="••••••••">
                            <small class="text-muted">Leave blank to keep existing password when editing.</small>
                        </div>
                        <div class="col-12">
                            <label class="form-label" style="font-size:12px;font-weight:500;">Role</label>
                            <select id="role" name="role" class="form-select form-select-sm">
                                <option>Admin</option>
                                <option>Responder</option>
                                <option>Dispatcher</option>
                                <option>Viewer</option>
                                <option>User</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn-bfp" style="font-size:13px;padding:6px 18px;">Save User</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- VIEW USER DETAILS MODAL -->
<div class="modal fade" id="viewUserModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:12px;border:1px solid var(--border);">
            <div class="modal-header border-0 pb-0">
                <h6 class="modal-title fw-semibold">User Details</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <dl class="row">
                    <dt class="col-4 text-muted">Full Name</dt>
                    <dd class="col-8" id="viewUserFullName">N/A</dd>
                    <dt class="col-4 text-muted">Username</dt>
                    <dd class="col-8" id="viewUserUsername">N/A</dd>
                    <dt class="col-4 text-muted">Role</dt>
                    <dd class="col-8" id="viewUserRole">N/A</dd>
                    <dt class="col-4 text-muted">Email</dt>
                    <dd class="col-8" id="viewUserEmail">N/A</dd>
                    <dt class="col-4 text-muted">Contact</dt>
                    <dd class="col-8" id="viewUserContact">N/A</dd>
                    <dt class="col-4 text-muted">Address</dt>
                    <dd class="col-8" id="viewUserAddress">N/A</dd>
                </dl>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
