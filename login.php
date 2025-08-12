<?php
session_start();

// Check if already logged in
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: dashboard.php');
    exit();
}

// Handle login
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    // Hardcoded credentials
    $correct_username = 'amit1322';
    $correct_password = 'Amit@techcadd@job123';
    
    if ($username === $correct_username && $password === $correct_password) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username'] = $username;
        $_SESSION['login_success'] = "Welcome back, Admin!";
        header('Location: dashboard.php');
        exit();
    } else {
        $error_message = "Invalid username or password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechCad - Admin Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'poppins': ['Poppins', 'sans-serif'],
                    },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                        'pulse-slow': 'pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                        'slide-up': 'slideUp 0.8s ease-out',
                        'glow': 'glow 2s ease-in-out infinite alternate',
                    },
                    boxShadow: {
                        'neon': '0 0 20px rgba(59, 130, 246, 0.5)',
                        'glow': '0 0 40px rgba(139, 92, 246, 0.3)',
                    }
                }
            }
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(50px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes glow {
            from { box-shadow: 0 0 20px rgba(59, 130, 246, 0.4); }
            to { box-shadow: 0 0 40px rgba(139, 92, 246, 0.6); }
        }
        .glass-morphism {
            backdrop-filter: blur(16px);
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .gradient-text {
            background: linear-gradient(135deg, #3B82F6, #8B5CF6, #EC4899);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .tech-grid {
            background-image: 
                linear-gradient(rgba(59, 130, 246, 0.1) 1px, transparent 1px),
                linear-gradient(90deg, rgba(59, 130, 246, 0.1) 1px, transparent 1px);
            background-size: 20px 20px;
        }
        .login-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
        }
        .input-field {
            background: rgba(30, 41, 59, 0.8);
            border: 1px solid rgba(148, 163, 184, 0.3);
            transition: all 0.3s ease;
        }
        .input-field:focus {
            background: rgba(30, 41, 59, 0.9);
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }
    </style>
</head>

<body class="font-poppins bg-gradient-to-br from-slate-900 via-blue-900 to-purple-900 min-h-screen overflow-hidden">
    
    <!-- Animated Background -->
    <div class="fixed inset-0 tech-grid opacity-20"></div>
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-20 left-10 w-64 h-64 bg-blue-500/20 rounded-full blur-3xl animate-float"></div>
        <div class="absolute top-40 right-20 w-48 h-48 bg-purple-500/20 rounded-full blur-3xl animate-float" style="animation-delay: 2s;"></div>
        <div class="absolute bottom-20 left-1/3 w-80 h-80 bg-pink-500/20 rounded-full blur-3xl animate-float" style="animation-delay: 4s;"></div>
        <div class="absolute top-1/2 right-1/4 w-32 h-32 bg-cyan-500/20 rounded-full blur-2xl animate-pulse-slow"></div>
    </div>

    <!-- Navigation -->
    <nav class="relative z-50 py-6">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-purple-600 rounded-xl flex items-center justify-center shadow-neon">
                        <i class="fas fa-code text-white text-xl"></i>
                    </div>
                    <h1 class="text-2xl font-bold text-white">TechCad</h1>
                </div>
                <div class="flex items-center space-x-6">
                    <a href="index.php" class="text-slate-300 hover:text-white transition-colors flex items-center space-x-2">
                        <i class="fas fa-home"></i>
                        <span>Back to Home</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Login Section -->
    <div class="relative z-10 flex items-center justify-center min-h-[calc(100vh-120px)]">
        <div class="w-full max-w-md px-6">
            <!-- Login Card -->
            <div class="login-card rounded-3xl p-8 md:p-10 animate-slide-up">
                <!-- Header -->
                <div class="text-center mb-8">
                    <div class="w-20 h-20 bg-gradient-to-r from-blue-500 to-purple-600 rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-glow">
                        <i class="fas fa-user-shield text-white text-3xl"></i>
                    </div>
                    <h2 class="text-3xl font-bold gradient-text mb-2">Admin Login</h2>
                    <p class="text-slate-300">Access your dashboard to manage applications</p>
                </div>

                <!-- Error Message -->
                <?php if (isset($error_message)): ?>
                    <div class="mb-6 p-4 bg-red-500/10 border border-red-500/30 rounded-xl text-red-300 text-center">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        <?php echo htmlspecialchars($error_message); ?>
                    </div>
                <?php endif; ?>

                <!-- Login Form -->
                <form method="POST" action="" class="space-y-6">
                    <div class="space-y-2">
                        <label for="username" class="block text-sm font-semibold text-slate-300 mb-2">
                            <i class="fas fa-user mr-2 text-blue-400"></i>Username
                        </label>
                        <input type="text" id="username" name="username" required 
                            class="w-full px-6 py-4 input-field rounded-2xl focus:outline-none text-white placeholder-slate-400"
                            placeholder="Enter your username"
                            value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
                    </div>

                    <div class="space-y-2">
                        <label for="password" class="block text-sm font-semibold text-slate-300 mb-2">
                            <i class="fas fa-lock mr-2 text-blue-400"></i>Password
                        </label>
                        <div class="relative">
                            <input type="password" id="password" name="password" required 
                                class="w-full px-6 py-4 pr-12 input-field rounded-2xl focus:outline-none text-white placeholder-slate-400"
                                placeholder="Enter your password">
                            <button type="button" onclick="togglePassword()" 
                                class="absolute right-4 top-1/2 transform -translate-y-1/2 text-slate-400 hover:text-white transition-colors">
                                <i class="fas fa-eye" id="toggleIcon"></i>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between text-sm">
                        <label class="flex items-center text-slate-300">
                            <input type="checkbox" class="w-4 h-4 rounded border-slate-600 bg-slate-700 text-blue-600 focus:ring-blue-500 focus:ring-offset-0 mr-2">
                            Remember me
                        </label>
                        <a href="#" class="text-blue-400 hover:text-blue-300 transition-colors">Forgot password?</a>
                    </div>

                    <button type="submit" 
                        class="w-full bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 hover:from-blue-700 hover:via-purple-700 hover:to-pink-700 text-white font-bold py-4 px-6 rounded-2xl transition-all duration-300 transform hover:scale-[1.02] hover:shadow-glow focus:outline-none focus:ring-4 focus:ring-blue-500/50 active:scale-[0.98]">
                        <span class="flex items-center justify-center space-x-3">
                            <i class="fas fa-sign-in-alt"></i>
                            <span>Login to Dashboard</span>
                        </span>
                    </button>
                </form>

                <!-- Quick Access Info -->
                <div class="mt-8 p-4 bg-slate-800/30 rounded-xl border border-slate-600/30">
                    <h4 class="text-sm font-semibold text-slate-300 mb-3 flex items-center">
                        <i class="fas fa-info-circle mr-2 text-blue-400"></i>
                        Quick Access Credentials
                    </h4>
                    <div class="space-y-2 text-xs text-slate-400">
                        <div class="flex justify-between">
                            <span>Username:</span>
                            <code class="bg-slate-700 px-2 py-1 rounded text-blue-300">amit1322</code>
                        </div>
                        <div class="flex justify-between">
                            <span>Password:</span>
                            <code class="bg-slate-700 px-2 py-1 rounded text-purple-300">Amit@techcadd@job123</code>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Additional Info -->
            <div class="text-center mt-8">
                <p class="text-slate-400 text-sm">
                    <i class="fas fa-shield-alt mr-2"></i>
                    Secure admin portal for TechCad job management
                </p>
            </div>
        </div>
    </div>

    <!-- Floating Elements -->
    <div class="fixed bottom-8 right-8 z-20">
        <div class="flex flex-col space-y-4">
            <button onclick="autoFillCredentials()" 
                class="w-12 h-12 bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700 rounded-full flex items-center justify-center text-white shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-110"
                title="Auto-fill credentials">
                <i class="fas fa-magic"></i>
            </button>
        </div>
    </div>

    <script>
        // Toggle password visibility
        function togglePassword() {
            const passwordField = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');
            
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordField.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }

        // Auto-fill credentials
        function autoFillCredentials() {
            document.getElementById('username').value = 'amit1322';
            document.getElementById('password').value = 'Amit@techcadd@job123';
            
            // Add visual feedback
            const button = event.target.closest('button');
            const originalHTML = button.innerHTML;
            button.innerHTML = '<i class="fas fa-check"></i>';
            button.classList.add('bg-green-600');
            
            setTimeout(() => {
                button.innerHTML = originalHTML;
                button.classList.remove('bg-green-600');
            }, 1500);
        }

        // Add loading state to form submission
        document.querySelector('form').addEventListener('submit', function() {
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalHTML = submitBtn.innerHTML;
            
            submitBtn.innerHTML = `
                <span class="flex items-center justify-center space-x-3">
                    <i class="fas fa-spinner fa-spin"></i>
                    <span>Logging in...</span>
                </span>
            `;
            submitBtn.disabled = true;
        });

        // Add enter key support for auto-fill
        document.addEventListener('keydown', function(e) {
            if (e.ctrlKey && e.key === 'Enter') {
                autoFillCredentials();
            }
        });

        // Add smooth animations on load
        window.addEventListener('load', function() {
            const card = document.querySelector('.login-card');
            card.style.opacity = '0';
            card.style.transform = 'translateY(50px)';
            
            setTimeout(() => {
                card.style.transition = 'all 0.8s ease-out';
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, 100);
        });
    </script>
</body>
</html>
