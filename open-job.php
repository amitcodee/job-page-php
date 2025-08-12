<?php
session_start();
include 'config.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

// Handle job creation
if (isset($_POST['create_job'])) {
    $title = sanitizeInput($_POST['title']);
    $description = sanitizeInput($_POST['description']);
    $skills = sanitizeInput($_POST['skills']);
    $icon = sanitizeInput($_POST['icon']);
    $color_from = sanitizeInput($_POST['color_from']);
    $color_to = sanitizeInput($_POST['color_to']);
    $status = sanitizeInput($_POST['status']);
    
    $stmt = $conn->prepare("INSERT INTO open_jobs (title, description, skills, icon, color_from, color_to, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $title, $description, $skills, $icon, $color_from, $color_to, $status);
    
    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Job position created successfully!";
    } else {
        $_SESSION['error_message'] = "Error creating job position!";
    }
    
    header('Location: open-job.php');
    exit();
}

// Handle job updates
if (isset($_POST['update_job'])) {
    $job_id = (int)$_POST['job_id'];
    $title = sanitizeInput($_POST['title']);
    $description = sanitizeInput($_POST['description']);
    $skills = sanitizeInput($_POST['skills']);
    $icon = sanitizeInput($_POST['icon']);
    $color_from = sanitizeInput($_POST['color_from']);
    $color_to = sanitizeInput($_POST['color_to']);
    $status = sanitizeInput($_POST['status']);
    
    $stmt = $conn->prepare("UPDATE open_jobs SET title = ?, description = ?, skills = ?, icon = ?, color_from = ?, color_to = ?, status = ? WHERE id = ?");
    $stmt->bind_param("sssssssi", $title, $description, $skills, $icon, $color_from, $color_to, $status, $job_id);
    
    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Job position updated successfully!";
    } else {
        $_SESSION['error_message'] = "Error updating job position!";
    }
    
    header('Location: open-job.php');
    exit();
}

// Handle job deletion
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $job_id = (int)$_GET['delete'];
    
    $stmt = $conn->prepare("DELETE FROM open_jobs WHERE id = ?");
    $stmt->bind_param("i", $job_id);
    
    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Job position deleted successfully!";
    } else {
        $_SESSION['error_message'] = "Error deleting job position!";
    }
    
    header('Location: open-job.php');
    exit();
}

// Handle status toggle
if (isset($_GET['toggle_status']) && is_numeric($_GET['toggle_status'])) {
    $job_id = (int)$_GET['toggle_status'];
    
    // Get current status
    $current_status_query = $conn->prepare("SELECT status FROM open_jobs WHERE id = ?");
    $current_status_query->bind_param("i", $job_id);
    $current_status_query->execute();
    $current_result = $current_status_query->get_result();
    
    if ($current_row = $current_result->fetch_assoc()) {
        $new_status = $current_row['status'] === 'active' ? 'inactive' : 'active';
        
        $stmt = $conn->prepare("UPDATE open_jobs SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $new_status, $job_id);
        
        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Job status updated successfully!";
        } else {
            $_SESSION['error_message'] = "Error updating job status!";
        }
    }
    
    header('Location: open-job.php');
    exit();
}

// Get all jobs
$jobs_query = "SELECT * FROM open_jobs ORDER BY created_at DESC";
$jobs_result = $conn->query($jobs_query);

// Get statistics
$total_jobs = $conn->query("SELECT COUNT(*) as count FROM open_jobs")->fetch_assoc()['count'];
$active_jobs = $conn->query("SELECT COUNT(*) as count FROM open_jobs WHERE status = 'active'")->fetch_assoc()['count'];
$inactive_jobs = $conn->query("SELECT COUNT(*) as count FROM open_jobs WHERE status = 'inactive'")->fetch_assoc()['count'];

// Get applications per job
$app_stats_query = "SELECT position, COUNT(*) as app_count FROM job_applications GROUP BY position";
$app_stats_result = $conn->query($app_stats_query);
$application_stats = [];
while ($row = $app_stats_result->fetch_assoc()) {
    $application_stats[$row['position']] = $row['app_count'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechCadd. - Job Positions</title>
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
                    <a href="cv.php" class="flex items-center space-x-3 px-4 py-3 text-slate-300 hover:text-white hover:bg-white/5 rounded-xl transition-all duration-200">
                        <i class="fas fa-file-alt"></i>
                        <span>Applications</span>
                    </a>
                    <a href="open-job.php" class="sidebar-active flex items-center space-x-3 px-4 py-3 text-white rounded-xl transition-all duration-200">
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
                        <h1 class="text-3xl font-bold text-white mb-2">Job Positions</h1>
                        <p class="text-slate-300">Manage and create job openings</p>
                    </div>
                    <button onclick="openCreateModal()" class="bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white font-semibold px-6 py-3 rounded-xl transition-all duration-200 transform hover:scale-105">
                        <i class="fas fa-plus mr-2"></i>
                        Create New Job
                    </button>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="glass-card rounded-2xl p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl flex items-center justify-center">
                            <i class="fas fa-briefcase text-white text-xl"></i>
                        </div>
                        <span class="text-2xl font-bold text-white"><?php echo $total_jobs; ?></span>
                    </div>
                    <h3 class="text-slate-300 font-semibold">Total Positions</h3>
                </div>

                <div class="glass-card rounded-2xl p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-emerald-500 rounded-xl flex items-center justify-center">
                            <i class="fas fa-check-circle text-white text-xl"></i>
                        </div>
                        <span class="text-2xl font-bold text-white"><?php echo $active_jobs; ?></span>
                    </div>
                    <h3 class="text-slate-300 font-semibold">Active Positions</h3>
                </div>

                <div class="glass-card rounded-2xl p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-gradient-to-r from-red-500 to-pink-500 rounded-xl flex items-center justify-center">
                            <i class="fas fa-pause-circle text-white text-xl"></i>
                        </div>
                        <span class="text-2xl font-bold text-white"><?php echo $inactive_jobs; ?></span>
                    </div>
                    <h3 class="text-slate-300 font-semibold">Inactive Positions</h3>
                </div>
            </div>

            <!-- Jobs Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-6">
                <?php if ($jobs_result->num_rows > 0): ?>
                    <?php while($job = $jobs_result->fetch_assoc()): ?>
                        <div class="glass-card rounded-2xl p-6 hover:bg-white/10 transition-all duration-300 group">
                            <div class="flex items-start justify-between mb-4">
                                <div class="w-16 h-16 bg-gradient-to-r from-<?php echo $job['color_from']; ?>-500 to-<?php echo $job['color_to']; ?>-500 rounded-2xl flex items-center justify-center">
                                    <i class="fas fa-<?php echo $job['icon']; ?> text-white text-2xl"></i>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <?php if ($job['status'] === 'active'): ?>
                                        <span class="px-3 py-1 bg-green-100 text-green-800 text-xs font-medium rounded-full">Active</span>
                                    <?php else: ?>
                                        <span class="px-3 py-1 bg-red-100 text-red-800 text-xs font-medium rounded-full">Inactive</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <h3 class="text-xl font-bold text-white mb-3"><?php echo htmlspecialchars($job['title']); ?></h3>
                            <p class="text-slate-300 mb-4 line-clamp-3"><?php echo htmlspecialchars($job['description']); ?></p>
                            
                            <div class="flex flex-wrap gap-2 mb-6">
                                <?php 
                                $skills = explode(',', $job['skills']);
                                $displaySkills = array_slice($skills, 0, 3);
                                foreach($displaySkills as $skill): 
                                ?>
                                    <span class="px-2 py-1 bg-<?php echo $job['color_from']; ?>-500/20 text-<?php echo $job['color_from']; ?>-300 text-xs rounded-full">
                                        <?php echo trim(htmlspecialchars($skill)); ?>
                                    </span>
                                <?php endforeach; ?>
                                <?php if (count($skills) > 3): ?>
                                    <span class="px-2 py-1 bg-slate-500/20 text-slate-300 text-xs rounded-full">
                                        +<?php echo count($skills) - 3; ?> more
                                    </span>
                                <?php endif; ?>
                            </div>
                            
                            <div class="flex items-center justify-between mb-4">
                                <div class="text-sm text-slate-400">
                                    <i class="fas fa-calendar mr-1"></i>
                                    Created <?php echo formatDate($job['created_at']); ?>
                                </div>
                                <div class="text-sm text-slate-400">
                                    <i class="fas fa-users mr-1"></i>
                                    <?php echo isset($application_stats[$job['title']]) ? $application_stats[$job['title']] : 0; ?> applications
                                </div>
                            </div>
                            
                            <div class="flex items-center space-x-2">
                                <button onclick="editJob(<?php echo htmlspecialchars(json_encode($job)); ?>)" 
                                        class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-2 px-3 rounded-lg transition-colors text-sm">
                                    <i class="fas fa-edit mr-1"></i>
                                    Edit
                                </button>
                                <button onclick="toggleStatus(<?php echo $job['id']; ?>)" 
                                        class="bg-<?php echo $job['status'] === 'active' ? 'orange' : 'green'; ?>-600 hover:bg-<?php echo $job['status'] === 'active' ? 'orange' : 'green'; ?>-700 text-white py-2 px-3 rounded-lg transition-colors text-sm">
                                    <i class="fas fa-<?php echo $job['status'] === 'active' ? 'pause' : 'play'; ?>"></i>
                                </button>
                                <button onclick="deleteJob(<?php echo $job['id']; ?>)" 
                                        class="bg-red-600 hover:bg-red-700 text-white py-2 px-3 rounded-lg transition-colors text-sm">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="col-span-full glass-card rounded-2xl p-12 text-center">
                        <i class="fas fa-briefcase text-slate-600 text-5xl mb-4"></i>
                        <h3 class="text-xl font-semibold text-slate-400 mb-2">No Job Positions Yet</h3>
                        <p class="text-slate-500 mb-6">Create your first job position to get started.</p>
                        <button onclick="openCreateModal()" class="bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white font-semibold px-6 py-3 rounded-xl transition-all duration-200">
                            <i class="fas fa-plus mr-2"></i>
                            Create First Job
                        </button>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </div>

    <!-- Create/Edit Job Modal -->
    <div id="jobModal" class="fixed inset-0 z-50 hidden items-center justify-center modal bg-black/50">
        <div class="bg-slate-800 rounded-3xl shadow-2xl p-8 max-w-2xl w-full mx-4 max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between mb-6">
                <h2 id="modalTitle" class="text-2xl font-bold text-white">Create New Job Position</h2>
                <button onclick="closeJobModal()" class="text-slate-400 hover:text-white">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            
            <form method="POST" id="jobForm" class="space-y-6">
                <input type="hidden" name="job_id" id="jobId">
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-2">Job Title</label>
                        <input type="text" name="title" id="jobTitle" required 
                               class="w-full px-4 py-3 bg-slate-700 border border-slate-600 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 text-white placeholder-slate-400"
                               placeholder="e.g., Frontend Developer">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-2">Status</label>
                        <select name="status" id="jobStatus" required 
                                class="w-full px-4 py-3 bg-slate-700 border border-slate-600 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 text-white">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Job Description</label>
                    <textarea name="description" id="jobDescription" rows="3" required 
                              class="w-full px-4 py-3 bg-slate-700 border border-slate-600 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 text-white placeholder-slate-400 resize-none"
                              placeholder="Describe the role and responsibilities..."></textarea>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Required Skills</label>
                    <input type="text" name="skills" id="jobSkills" required 
                           class="w-full px-4 py-3 bg-slate-700 border border-slate-600 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 text-white placeholder-slate-400"
                           placeholder="React, TypeScript, CSS (comma separated)">
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-2">Icon</label>
                        <select name="icon" id="jobIcon" required 
                                class="w-full px-4 py-3 bg-slate-700 border border-slate-600 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 text-white">
                            <option value="code">Code</option>
                            <option value="server">Server</option>
                            <option value="mobile-alt">Mobile</option>
                            <option value="paint-brush">Design</option>
                            <option value="chart-line">Analytics</option>
                            <option value="shield-alt">Security</option>
                            <option value="database">Database</option>
                            <option value="cloud">Cloud</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-2">Primary Color</label>
                        <select name="color_from" id="jobColorFrom" required 
                                class="w-full px-4 py-3 bg-slate-700 border border-slate-600 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 text-white">
                            <option value="blue">Blue</option>
                            <option value="purple">Purple</option>
                            <option value="green">Green</option>
                            <option value="red">Red</option>
                            <option value="yellow">Yellow</option>
                            <option value="indigo">Indigo</option>
                            <option value="pink">Pink</option>
                            <option value="cyan">Cyan</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-2">Secondary Color</label>
                        <select name="color_to" id="jobColorTo" required 
                                class="w-full px-4 py-3 bg-slate-700 border border-slate-600 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 text-white">
                            <option value="purple">Purple</option>
                            <option value="blue">Blue</option>
                            <option value="emerald">Emerald</option>
                            <option value="pink">Pink</option>
                            <option value="orange">Orange</option>
                            <option value="cyan">Cyan</option>
                            <option value="violet">Violet</option>
                            <option value="teal">Teal</option>
                        </select>
                    </div>
                </div>
                
                <div class="flex space-x-4 pt-4">
                    <button type="button" onclick="closeJobModal()" 
                            class="flex-1 bg-slate-600 hover:bg-slate-700 text-white py-3 px-4 rounded-xl transition-colors">
                        Cancel
                    </button>
                    <button type="submit" name="create_job" id="submitBtn" 
                            class="flex-1 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white py-3 px-4 rounded-xl transition-colors">
                        <i class="fas fa-plus mr-2"></i>
                        Create Job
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

        // Open create modal
        function openCreateModal() {
            document.getElementById('modalTitle').textContent = 'Create New Job Position';
            document.getElementById('jobForm').reset();
            document.getElementById('jobId').value = '';
            document.getElementById('submitBtn').innerHTML = '<i class="fas fa-plus mr-2"></i>Create Job';
            document.getElementById('submitBtn').name = 'create_job';
            document.getElementById('jobModal').classList.remove('hidden');
            document.getElementById('jobModal').classList.add('flex');
        }

        // Edit job
        function editJob(job) {
            document.getElementById('modalTitle').textContent = 'Edit Job Position';
            document.getElementById('jobId').value = job.id;
            document.getElementById('jobTitle').value = job.title;
            document.getElementById('jobDescription').value = job.description;
            document.getElementById('jobSkills').value = job.skills;
            document.getElementById('jobIcon').value = job.icon;
            document.getElementById('jobColorFrom').value = job.color_from;
            document.getElementById('jobColorTo').value = job.color_to;
            document.getElementById('jobStatus').value = job.status;
            document.getElementById('submitBtn').innerHTML = '<i class="fas fa-save mr-2"></i>Update Job';
            document.getElementById('submitBtn').name = 'update_job';
            document.getElementById('jobModal').classList.remove('hidden');
            document.getElementById('jobModal').classList.add('flex');
        }

        // Close modal
        function closeJobModal() {
            document.getElementById('jobModal').classList.add('hidden');
            document.getElementById('jobModal').classList.remove('flex');
        }

        // Toggle job status
        function toggleStatus(id) {
            if (confirm('Are you sure you want to change the status of this job position?')) {
                window.location.href = `open-job.php?toggle_status=${id}`;
            }
        }

        // Delete job
        function deleteJob(id) {
            if (confirm('Are you sure you want to delete this job position? This action cannot be undone.')) {
                window.location.href = `open-job.php?delete=${id}`;
            }
        }

        // Close modal when clicking outside
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('modal')) {
                closeJobModal();
            }
        });

        // Form validation
        document.getElementById('jobForm').addEventListener('submit', function(e) {
            const title = document.getElementById('jobTitle').value.trim();
            const description = document.getElementById('jobDescription').value.trim();
            const skills = document.getElementById('jobSkills').value.trim();
            
            if (!title || !description || !skills) {
                e.preventDefault();
                alert('Please fill in all required fields.');
                return false;
            }
        });
    </script>
</body>
</html>
