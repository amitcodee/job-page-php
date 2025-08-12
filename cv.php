<?php
session_start();
include 'config.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

// Handle status updates
if (isset($_POST['update_status'])) {
    $app_id = (int)$_POST['app_id'];
    $new_status = $_POST['status'];
    
    $stmt = $conn->prepare("UPDATE job_applications SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $new_status, $app_id);
    
    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Application status updated successfully!";
    } else {
        $_SESSION['error_message'] = "Error updating status!";
    }
    
    header('Location: cv.php');
    exit();
}

// Handle application deletion
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $app_id = (int)$_GET['delete'];
    
    // Get resume path for deletion
    $resume_query = $conn->prepare("SELECT resume_path FROM job_applications WHERE id = ?");
    $resume_query->bind_param("i", $app_id);
    $resume_query->execute();
    $resume_result = $resume_query->get_result();
    
    if ($resume_row = $resume_result->fetch_assoc()) {
        // Delete file if exists
        if (file_exists($resume_row['resume_path'])) {
            unlink($resume_row['resume_path']);
        }
        
        // Delete database record
        $delete_stmt = $conn->prepare("DELETE FROM job_applications WHERE id = ?");
        $delete_stmt->bind_param("i", $app_id);
        
        if ($delete_stmt->execute()) {
            $_SESSION['success_message'] = "Application deleted successfully!";
        } else {
            $_SESSION['error_message'] = "Error deleting application!";
        }
    }
    
    header('Location: cv.php');
    exit();
}

// Get filter parameters
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';
$search_filter = isset($_GET['search']) ? $_GET['search'] : '';
$position_filter = isset($_GET['position']) ? $_GET['position'] : '';

// Build query with filters
$where_conditions = [];
$params = [];
$param_types = '';

if (!empty($status_filter)) {
    $where_conditions[] = "status = ?";
    $params[] = $status_filter;
    $param_types .= 's';
}

if (!empty($search_filter)) {
    $where_conditions[] = "(full_name LIKE ? OR email LIKE ?)";
    $params[] = "%$search_filter%";
    $params[] = "%$search_filter%";
    $param_types .= 'ss';
}

if (!empty($position_filter)) {
    $where_conditions[] = "position LIKE ?";
    $params[] = "%$position_filter%";
    $param_types .= 's';
}

$where_clause = '';
if (!empty($where_conditions)) {
    $where_clause = "WHERE " . implode(" AND ", $where_conditions);
}

// Get applications with filters
$sql = "SELECT * FROM job_applications $where_clause ORDER BY created_at DESC";
$stmt = $conn->prepare($sql);

if (!empty($params)) {
    $stmt->bind_param($param_types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();

// Get unique positions for filter dropdown
$positions_query = "SELECT DISTINCT position FROM job_applications ORDER BY position";
$positions_result = $conn->query($positions_query);

// Get statistics
$total_count = $conn->query("SELECT COUNT(*) as count FROM job_applications")->fetch_assoc()['count'];
$pending_count = $conn->query("SELECT COUNT(*) as count FROM job_applications WHERE status = 'pending'")->fetch_assoc()['count'];
$reviewed_count = $conn->query("SELECT COUNT(*) as count FROM job_applications WHERE status = 'reviewed'")->fetch_assoc()['count'];
$interview_count = $conn->query("SELECT COUNT(*) as count FROM job_applications WHERE status = 'interview'")->fetch_assoc()['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechCadd. - Job Applications</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'poppins': ['Poppins', 'sans-serif'],
                    },
                    animation: {
                        'slide-up': 'slideUp 0.8s ease-out',
                        'fade-in': 'fadeIn 1s ease-out',
                    }
                }
            }
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(50px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .sidebar-active {
            background: rgba(59, 130, 246, 0.1);
            border-right: 3px solid #3b82f6;
        }
        .modal {
            backdrop-filter: blur(8px);
        }
    </style>
</head>

<body class="font-poppins bg-gradient-to-br from-slate-900 via-blue-900 to-purple-900 min-h-screen">

    <!-- Success/Error Messages -->
    <?php if (isset($_SESSION['success_message'])): ?>
        <div id="successAlert" class="fixed top-4 right-4 z-50 bg-green-500/90 backdrop-blur-sm text-white px-6 py-3 rounded-xl shadow-lg animate-slide-up">
            <div class="flex items-center space-x-2">
                <i class="fas fa-check-circle"></i>
                <span><?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?></span>
            </div>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['error_message'])): ?>
        <div id="errorAlert" class="fixed top-4 right-4 z-50 bg-red-500/90 backdrop-blur-sm text-white px-6 py-3 rounded-xl shadow-lg animate-slide-up">
            <div class="flex items-center space-x-2">
                <i class="fas fa-exclamation-circle"></i>
                <span><?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?></span>
            </div>
        </div>
    <?php endif; ?>

    <div class="flex min-h-screen">
        
        <!-- Sidebar -->
        <div class="w-64 bg-slate-800/50 backdrop-blur-sm border-r border-white/10">
            <div class="p-6">
                <!-- Logo -->
                <div class="flex items-center space-x-3 mb-8">
                    <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-purple-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-code text-white"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-white">TechCadd.</h2>
                        <p class="text-sm text-slate-400">Admin Panel</p>
                    </div>
                </div>

                <!-- Navigation -->
                <nav class="space-y-2">
                    <a href="dashboard.php" class="flex items-center space-x-3 px-4 py-3 text-slate-300 hover:text-white hover:bg-white/5 rounded-xl transition-all duration-200">
                        <i class="fas fa-home"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="cv.php" class="sidebar-active flex items-center space-x-3 px-4 py-3 text-white rounded-xl transition-all duration-200">
                        <i class="fas fa-file-alt"></i>
                        <span>Applications</span>
                        <?php if ($pending_count > 0): ?>
                            <span class="ml-auto bg-red-500 text-white text-xs px-2 py-1 rounded-full"><?php echo $pending_count; ?></span>
                        <?php endif; ?>
                    </a>
                    <a href="open-job.php" class="flex items-center space-x-3 px-4 py-3 text-slate-300 hover:text-white hover:bg-white/5 rounded-xl transition-all duration-200">
                        <i class="fas fa-briefcase"></i>
                        <span>Job Positions</span>
                    </a>
                </nav>

                <!-- User Section -->
                <div class="absolute bottom-6 left-6 right-6">
                    <div class="glass-card rounded-xl p-4">
                        <div class="flex items-center space-x-3 mb-3">
                            <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full flex items-center justify-center">
                                <i class="fas fa-user text-white"></i>
                            </div>
                            <div>
                                <p class="text-white font-semibold"><?php echo $_SESSION['admin_username']; ?></p>
                                <p class="text-slate-400 text-sm">Administrator</p>
                            </div>
                        </div>
                        <a href="dashboard.php?logout=true" class="flex items-center space-x-2 text-red-400 hover:text-red-300 transition-colors">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Logout</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 p-8">
            
            <!-- Header -->
            <div class="mb-8">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-white mb-2">Job Applications</h1>
                        <p class="text-slate-300">Manage and review candidate applications</p>
                    </div>
                    <button onclick="exportApplications()" class="bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white font-semibold px-6 py-3 rounded-xl transition-all duration-200 transform hover:scale-105">
                        <i class="fas fa-download mr-2"></i>
                        Export CSV
                    </button>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="glass-card rounded-2xl p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl flex items-center justify-center">
                            <i class="fas fa-file-alt text-white text-xl"></i>
                        </div>
                        <span class="text-2xl font-bold text-white"><?php echo $total_count; ?></span>
                    </div>
                    <h3 class="text-slate-300 font-semibold">Total Applications</h3>
                </div>

                <div class="glass-card rounded-2xl p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-gradient-to-r from-yellow-500 to-orange-500 rounded-xl flex items-center justify-center">
                            <i class="fas fa-clock text-white text-xl"></i>
                        </div>
                        <span class="text-2xl font-bold text-white"><?php echo $pending_count; ?></span>
                    </div>
                    <h3 class="text-slate-300 font-semibold">Pending Review</h3>
                </div>

                <div class="glass-card rounded-2xl p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-indigo-500 rounded-xl flex items-center justify-center">
                            <i class="fas fa-eye text-white text-xl"></i>
                        </div>
                        <span class="text-2xl font-bold text-white"><?php echo $reviewed_count; ?></span>
                    </div>
                    <h3 class="text-slate-300 font-semibold">Reviewed</h3>
                </div>

                <div class="glass-card rounded-2xl p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-pink-500 rounded-xl flex items-center justify-center">
                            <i class="fas fa-users text-white text-xl"></i>
                        </div>
                        <span class="text-2xl font-bold text-white"><?php echo $interview_count; ?></span>
                    </div>
                    <h3 class="text-slate-300 font-semibold">Interviews</h3>
                </div>
            </div>

            <!-- Filters -->
            <div class="glass-card rounded-2xl p-6 mb-8">
                <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-2">Search</label>
                        <input type="text" name="search" value="<?php echo htmlspecialchars($search_filter); ?>" 
                               placeholder="Name or email..." 
                               class="w-full px-4 py-3 bg-slate-800/50 border border-slate-600 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 text-white placeholder-slate-400">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-2">Status</label>
                        <select name="status" class="w-full px-4 py-3 bg-slate-800/50 border border-slate-600 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 text-white">
                            <option value="">All Status</option>
                            <option value="pending" <?php echo $status_filter === 'pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="reviewed" <?php echo $status_filter === 'reviewed' ? 'selected' : ''; ?>>Reviewed</option>
                            <option value="interview" <?php echo $status_filter === 'interview' ? 'selected' : ''; ?>>Interview</option>
                            <option value="hired" <?php echo $status_filter === 'hired' ? 'selected' : ''; ?>>Hired</option>
                            <option value="rejected" <?php echo $status_filter === 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-2">Position</label>
                        <select name="position" class="w-full px-4 py-3 bg-slate-800/50 border border-slate-600 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 text-white">
                            <option value="">All Positions</option>
                            <?php if ($positions_result->num_rows > 0): ?>
                                <?php while($pos = $positions_result->fetch_assoc()): ?>
                                    <option value="<?php echo htmlspecialchars($pos['position']); ?>" 
                                            <?php echo $position_filter === $pos['position'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($pos['position']); ?>
                                    </option>
                                <?php endwhile; ?>
                            <?php endif; ?>
                        </select>
                    </div>

                    <div class="flex items-end space-x-2">
                        <button type="submit" class="flex-1 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white font-semibold py-3 px-4 rounded-xl transition-all duration-200">
                            <i class="fas fa-search mr-2"></i>
                            Filter
                        </button>
                        <a href="cv.php" class="bg-slate-600 hover:bg-slate-700 text-white py-3 px-4 rounded-xl transition-all duration-200">
                            <i class="fas fa-times"></i>
                        </a>
                    </div>
                </form>
            </div>

            <!-- Applications Table -->
            <div class="glass-card rounded-2xl overflow-hidden">
                <?php if ($result->num_rows > 0): ?>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-slate-800/50">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-medium text-slate-300 uppercase tracking-wider">Candidate</th>
                                    <th class="px-6 py-4 text-left text-xs font-medium text-slate-300 uppercase tracking-wider">Position</th>
                                    <th class="px-6 py-4 text-left text-xs font-medium text-slate-300 uppercase tracking-wider">Experience</th>
                                    <th class="px-6 py-4 text-left text-xs font-medium text-slate-300 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-4 text-left text-xs font-medium text-slate-300 uppercase tracking-wider">Applied Date</th>
                                    <th class="px-6 py-4 text-left text-xs font-medium text-slate-300 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-700/50">
                                <?php while($app = $result->fetch_assoc()): ?>
                                    <tr class="hover:bg-slate-800/30 transition-colors">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center">
                                                <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full flex items-center justify-center text-white font-semibold mr-3">
                                                    <?php echo strtoupper(substr($app['full_name'], 0, 1)); ?>
                                                </div>
                                                <div>
                                                    <div class="text-white font-medium"><?php echo htmlspecialchars($app['full_name']); ?></div>
                                                    <div class="text-slate-400 text-sm"><?php echo htmlspecialchars($app['email']); ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-white"><?php echo htmlspecialchars($app['position']); ?></td>
                                        <td class="px-6 py-4">
                                            <span class="px-2 py-1 bg-blue-500/20 text-blue-300 text-sm rounded-full">
                                                <?php echo ucfirst(htmlspecialchars($app['experience'])); ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4"><?php echo getStatusBadge($app['status']); ?></td>
                                        <td class="px-6 py-4 text-slate-300"><?php echo formatDate($app['created_at']); ?></td>
                                        <td class="px-6 py-4">
                                            <div class="flex items-center space-x-2">
                                                <button onclick="viewApplication(<?php echo $app['id']; ?>)" 
                                                        class="bg-blue-600 hover:bg-blue-700 text-white p-2 rounded-lg transition-colors" 
                                                        title="View Details">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <button onclick="changeStatus(<?php echo $app['id']; ?>, '<?php echo $app['status']; ?>')" 
                                                        class="bg-green-600 hover:bg-green-700 text-white p-2 rounded-lg transition-colors" 
                                                        title="Change Status">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <a href="<?php echo $app['resume_path']; ?>" target="_blank" 
                                                   class="bg-purple-600 hover:bg-purple-700 text-white p-2 rounded-lg transition-colors" 
                                                   title="View Resume">
                                                    <i class="fas fa-file-pdf"></i>
                                                </a>
                                                <button onclick="deleteApplication(<?php echo $app['id']; ?>)" 
                                                        class="bg-red-600 hover:bg-red-700 text-white p-2 rounded-lg transition-colors" 
                                                        title="Delete Application">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-12">
                        <i class="fas fa-inbox text-slate-600 text-5xl mb-4"></i>
                        <h3 class="text-xl font-semibold text-slate-400 mb-2">No Applications Found</h3>
                        <p class="text-slate-500">No applications match your current filters.</p>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </div>

    <!-- Application Details Modal -->
    <div id="applicationModal" class="fixed inset-0 z-50 hidden items-center justify-center modal bg-black/50">
        <div class="bg-slate-800 rounded-3xl shadow-2xl p-8 max-w-2xl w-full mx-4 max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold text-white">Application Details</h2>
                <button onclick="closeModal()" class="text-slate-400 hover:text-white">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <div id="modalContent">
                <!-- Content will be loaded here -->
            </div>
        </div>
    </div>

    <!-- Status Change Modal -->
    <div id="statusModal" class="fixed inset-0 z-50 hidden items-center justify-center modal bg-black/50">
        <div class="bg-slate-800 rounded-3xl shadow-2xl p-8 max-w-md w-full mx-4">
            <div class="text-center mb-6">
                <h2 class="text-2xl font-bold text-white mb-2">Change Application Status</h2>
                <p class="text-slate-400">Update the status of this application</p>
            </div>
            <form method="POST" id="statusForm">
                <input type="hidden" name="app_id" id="statusAppId">
                <div class="mb-6">
                    <select name="status" id="statusSelect" class="w-full px-4 py-3 bg-slate-700 border border-slate-600 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 text-white">
                        <option value="pending">Pending</option>
                        <option value="reviewed">Reviewed</option>
                        <option value="interview">Interview</option>
                        <option value="hired">Hired</option>
                        <option value="rejected">Rejected</option>
                    </select>
                </div>
                <div class="flex space-x-4">
                    <button type="button" onclick="closeStatusModal()" class="flex-1 bg-slate-600 hover:bg-slate-700 text-white py-3 px-4 rounded-xl transition-colors">
                        Cancel
                    </button>
                    <button type="submit" name="update_status" class="flex-1 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white py-3 px-4 rounded-xl transition-colors">
                        Update Status
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Auto-hide alerts
        setTimeout(() => {
            const alerts = document.querySelectorAll('#successAlert, #errorAlert');
            alerts.forEach(alert => {
                if (alert) {
                    alert.style.opacity = '0';
                    alert.style.transform = 'translateX(100%)';
                    setTimeout(() => alert.remove(), 300);
                }
            });
        }, 3000);

        // View application details
        function viewApplication(id) {
            fetch(`get_application.php?id=${id}`)
                .then(response => response.text())
                .then(data => {
                    document.getElementById('modalContent').innerHTML = data;
                    document.getElementById('applicationModal').classList.remove('hidden');
                    document.getElementById('applicationModal').classList.add('flex');
                });
        }

        // Close modal
        function closeModal() {
            document.getElementById('applicationModal').classList.add('hidden');
            document.getElementById('applicationModal').classList.remove('flex');
        }

        // Change status
        function changeStatus(id, currentStatus) {
            document.getElementById('statusAppId').value = id;
            document.getElementById('statusSelect').value = currentStatus;
            document.getElementById('statusModal').classList.remove('hidden');
            document.getElementById('statusModal').classList.add('flex');
        }

        // Close status modal
        function closeStatusModal() {
            document.getElementById('statusModal').classList.add('hidden');
            document.getElementById('statusModal').classList.remove('flex');
        }

        // Delete application
        function deleteApplication(id) {
            if (confirm('Are you sure you want to delete this application? This action cannot be undone.')) {
                window.location.href = `cv.php?delete=${id}`;
            }
        }

        // Export applications
        function exportApplications() {
            window.location.href = 'export_applications.php';
        }

        // Close modals when clicking outside
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('modal')) {
                closeModal();
                closeStatusModal();
            }
        });
    </script>
</body>
</html>
