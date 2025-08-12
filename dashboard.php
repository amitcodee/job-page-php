<?php
session_start();
include 'config.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

// Get statistics
$total_applications = $conn->query("SELECT COUNT(*) as count FROM job_applications")->fetch_assoc()['count'];
$pending_applications = $conn->query("SELECT COUNT(*) as count FROM job_applications WHERE status = 'pending'")->fetch_assoc()['count'];
$total_jobs = $conn->query("SELECT COUNT(*) as count FROM open_jobs WHERE status = 'active'")->fetch_assoc()['count'];
$recent_applications = $conn->query("SELECT COUNT(*) as count FROM job_applications WHERE DATE(created_at) = CURDATE()")->fetch_assoc()['count'];

// Get recent applications for quick view
$recent_apps_query = "SELECT * FROM job_applications ORDER BY created_at DESC LIMIT 5";
$recent_apps_result = $conn->query($recent_apps_query);

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechCadd. - Admin Dashboard</title>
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
                        'pulse-slow': 'pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite',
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
        .gradient-text {
            background: linear-gradient(135deg, #3B82F6, #8B5CF6, #EC4899);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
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
    </style>
</head>

<body class="font-poppins bg-gradient-to-br from-slate-900 via-blue-900 to-purple-900 min-h-screen">

    <!-- Success Message -->
    <?php if (isset($_SESSION['login_success'])): ?>
        <div id="successAlert" class="fixed top-4 right-4 z-50 bg-green-500/90 backdrop-blur-sm text-white px-6 py-3 rounded-xl shadow-lg animate-slide-up">
            <div class="flex items-center space-x-2">
                <i class="fas fa-check-circle"></i>
                <span><?php echo $_SESSION['login_success']; unset($_SESSION['login_success']); ?></span>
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
                    <a href="dashboard.php" class="sidebar-active flex items-center space-x-3 px-4 py-3 text-white rounded-xl transition-all duration-200">
                        <i class="fas fa-home"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="cv.php" class="flex items-center space-x-3 px-4 py-3 text-slate-300 hover:text-white hover:bg-white/5 rounded-xl transition-all duration-200">
                        <i class="fas fa-file-alt"></i>
                        <span>Applications</span>
                        <?php if ($pending_applications > 0): ?>
                            <span class="ml-auto bg-red-500 text-white text-xs px-2 py-1 rounded-full"><?php echo $pending_applications; ?></span>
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
                        <a href="?logout=true" class="flex items-center space-x-2 text-red-400 hover:text-red-300 transition-colors">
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
                <h1 class="text-3xl font-bold text-white mb-2">Dashboard Overview</h1>
                <p class="text-slate-300">Welcome back! Here's what's happening at TechCadd. today.</p>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                
                <!-- Total Applications -->
                <div class="glass-card rounded-2xl p-6 animate-slide-up">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl flex items-center justify-center">
                            <i class="fas fa-file-alt text-white text-xl"></i>
                        </div>
                        <span class="text-2xl font-bold text-white"><?php echo $total_applications; ?></span>
                    </div>
                    <h3 class="text-slate-300 font-semibold mb-1">Total Applications</h3>
                    <p class="text-slate-400 text-sm">All time submissions</p>
                </div>

                <!-- Pending Applications -->
                <div class="glass-card rounded-2xl p-6 animate-slide-up" style="animation-delay: 0.1s;">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-gradient-to-r from-yellow-500 to-orange-500 rounded-xl flex items-center justify-center">
                            <i class="fas fa-clock text-white text-xl"></i>
                        </div>
                        <span class="text-2xl font-bold text-white"><?php echo $pending_applications; ?></span>
                    </div>
                    <h3 class="text-slate-300 font-semibold mb-1">Pending Review</h3>
                    <p class="text-slate-400 text-sm">Awaiting review</p>
                </div>

                <!-- Open Positions -->
                <div class="glass-card rounded-2xl p-6 animate-slide-up" style="animation-delay: 0.2s;">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-emerald-500 rounded-xl flex items-center justify-center">
                            <i class="fas fa-briefcase text-white text-xl"></i>
                        </div>
                        <span class="text-2xl font-bold text-white"><?php echo $total_jobs; ?></span>
                    </div>
                    <h3 class="text-slate-300 font-semibold mb-1">Open Positions</h3>
                    <p class="text-slate-400 text-sm">Active job listings</p>
                </div>

                <!-- Today's Applications -->
                <div class="glass-card rounded-2xl p-6 animate-slide-up" style="animation-delay: 0.3s;">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-pink-500 rounded-xl flex items-center justify-center">
                            <i class="fas fa-calendar-day text-white text-xl"></i>
                        </div>
                        <span class="text-2xl font-bold text-white"><?php echo $recent_applications; ?></span>
                    </div>
                    <h3 class="text-slate-300 font-semibold mb-1">Today's Applications</h3>
                    <p class="text-slate-400 text-sm">Received today</p>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
                
                <!-- Quick Actions Panel -->
                <div class="glass-card rounded-2xl p-6">
                    <h2 class="text-xl font-bold text-white mb-6 flex items-center">
                        <i class="fas fa-bolt mr-3 text-yellow-500"></i>
                        Quick Actions
                    </h2>
                    
                    <div class="space-y-4">
                        <a href="cv.php" class="flex items-center justify-between p-4 bg-blue-500/10 hover:bg-blue-500/20 rounded-xl transition-all duration-200 group">
                            <div class="flex items-center space-x-3">
                                <i class="fas fa-eye text-blue-400 group-hover:text-blue-300"></i>
                                <span class="text-white font-medium">View All Applications</span>
                            </div>
                            <i class="fas fa-arrow-right text-slate-400 group-hover:text-white group-hover:translate-x-1 transition-all"></i>
                        </a>
                        
                        <a href="open-job.php" class="flex items-center justify-between p-4 bg-green-500/10 hover:bg-green-500/20 rounded-xl transition-all duration-200 group">
                            <div class="flex items-center space-x-3">
                                <i class="fas fa-plus text-green-400 group-hover:text-green-300"></i>
                                <span class="text-white font-medium">Manage Job Positions</span>
                            </div>
                            <i class="fas fa-arrow-right text-slate-400 group-hover:text-white group-hover:translate-x-1 transition-all"></i>
                        </a>
                        
                        <a href="cv.php?status=pending" class="flex items-center justify-between p-4 bg-purple-500/10 hover:bg-purple-500/20 rounded-xl transition-all duration-200 group">
                            <div class="flex items-center space-x-3">
                                <i class="fas fa-filter text-purple-400 group-hover:text-purple-300"></i>
                                <span class="text-white font-medium">Review Pending Applications</span>
                            </div>
                            <i class="fas fa-arrow-right text-slate-400 group-hover:text-white group-hover:translate-x-1 transition-all"></i>
                        </a>
                        
                        <a href="index.php" target="_blank" class="flex items-center justify-between p-4 bg-orange-500/10 hover:bg-orange-500/20 rounded-xl transition-all duration-200 group">
                            <div class="flex items-center space-x-3">
                                <i class="fas fa-external-link-alt text-orange-400 group-hover:text-orange-300"></i>
                                <span class="text-white font-medium">View Public Site</span>
                            </div>
                            <i class="fas fa-arrow-right text-slate-400 group-hover:text-white group-hover:translate-x-1 transition-all"></i>
                        </a>
                    </div>
                </div>

                <!-- Recent Applications -->
                <div class="glass-card rounded-2xl p-6">
                    <h2 class="text-xl font-bold text-white mb-6 flex items-center">
                        <i class="fas fa-clock mr-3 text-blue-500"></i>
                        Recent Applications
                    </h2>
                    
                    <?php if ($recent_apps_result->num_rows > 0): ?>
                        <div class="space-y-4">
                            <?php while($app = $recent_apps_result->fetch_assoc()): ?>
                                <div class="flex items-center justify-between p-4 bg-slate-800/30 rounded-xl hover:bg-slate-800/50 transition-all duration-200">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full flex items-center justify-center text-white font-semibold">
                                            <?php echo strtoupper(substr($app['full_name'], 0, 1)); ?>
                                        </div>
                                        <div>
                                            <p class="text-white font-medium"><?php echo htmlspecialchars($app['full_name']); ?></p>
                                            <p class="text-slate-400 text-sm"><?php echo htmlspecialchars($app['position']); ?></p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <?php echo getStatusBadge($app['status']); ?>
                                        <p class="text-slate-400 text-xs mt-1"><?php echo formatDate($app['created_at']); ?></p>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                            
                            <a href="cv.php" class="block text-center py-3 text-blue-400 hover:text-blue-300 font-medium">
                                View All Applications →
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-8">
                            <i class="fas fa-inbox text-slate-600 text-3xl mb-3"></i>
                            <p class="text-slate-400">No applications yet</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- System Status -->
            <div class="glass-card rounded-2xl p-6">
                <h2 class="text-xl font-bold text-white mb-6 flex items-center">
                    <i class="fas fa-server mr-3 text-green-500"></i>
                    System Status
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-green-500/20 rounded-full flex items-center justify-center mx-auto mb-3">
                            <i class="fas fa-check text-green-400 text-xl"></i>
                        </div>
                        <h3 class="text-white font-semibold mb-1">Database</h3>
                        <p class="text-green-400 text-sm">Online</p>
                    </div>
                    
                    <div class="text-center">
                        <div class="w-16 h-16 bg-green-500/20 rounded-full flex items-center justify-center mx-auto mb-3">
                            <i class="fas fa-cloud text-green-400 text-xl"></i>
                        </div>
                        <h3 class="text-white font-semibold mb-1">File Upload</h3>
                        <p class="text-green-400 text-sm">Working</p>
                    </div>
                    
                    <div class="text-center">
                        <div class="w-16 h-16 bg-green-500/20 rounded-full flex items-center justify-center mx-auto mb-3">
                            <i class="fas fa-envelope text-green-400 text-xl"></i>
                        </div>
                        <h3 class="text-white font-semibold mb-1">Email Service</h3>
                        <p class="text-green-400 text-sm">Active</p>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script>
        // Auto-hide success alert
        setTimeout(() => {
            const alert = document.getElementById('successAlert');
            if (alert) {
                alert.style.opacity = '0';
                alert.style.transform = 'translateX(100%)';
                setTimeout(() => alert.remove(), 300);
            }
        }, 3000);

        // Add loading states for navigation
        document.querySelectorAll('nav a').forEach(link => {
            link.addEventListener('click', function() {
                if (this.href && !this.href.includes('#')) {
                    this.innerHTML = this.innerHTML.replace(/fas fa-\w+/, 'fas fa-spinner fa-spin');
                }
            });
        });

        // Animate cards on load
        const cards = document.querySelectorAll('.animate-slide-up');
        cards.forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(30px)';
            setTimeout(() => {
                card.style.transition = 'all 0.6s ease-out';
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, index * 100);
        });
    </script>
</body>
</html>
