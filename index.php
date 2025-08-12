<?php
session_start();
include 'config.php';

// Fetch open jobs from database
$sql = "SELECT * FROM open_jobs WHERE status = 'active' ORDER BY created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechCadd. - Join Our Innovation Team</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'poppins': ['Poppins', 'sans-serif'],
                        'inter': ['Inter', 'sans-serif'],
                    },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                        'pulse-slow': 'pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                        'slide-up': 'slideUp 0.8s ease-out',
                        'fade-in': 'fadeIn 1s ease-out',
                        'bounce-slow': 'bounce 3s infinite',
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
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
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
        .alert {
            padding: 1rem;
            margin-bottom: 1rem;
            border: 1px solid transparent;
            border-radius: 0.5rem;
        }
        .alert-success {
            color: #155724;
            background-color: #d4edda;
            border-color: #c3e6cb;
        }
        .alert-error {
            color: #721c24;
            background-color: #f8d7da;
            border-color: #f5c6cb;
        }
    </style>
</head>

<body class="font-poppins bg-gradient-to-br from-slate-900 via-blue-900 to-purple-900 min-h-screen overflow-x-hidden">
    
    <!-- Animated Background -->
    <div class="fixed inset-0 tech-grid opacity-30"></div>
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-20 left-10 w-64 h-64 bg-blue-500/20 rounded-full blur-3xl animate-float"></div>
        <div class="absolute top-40 right-20 w-48 h-48 bg-purple-500/20 rounded-full blur-3xl animate-float" style="animation-delay: 2s;"></div>
        <div class="absolute bottom-20 left-1/3 w-80 h-80 bg-pink-500/20 rounded-full blur-3xl animate-float" style="animation-delay: 4s;"></div>
    </div>

    <!-- Navigation -->
    <nav class="relative z-50 py-6">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-purple-600 rounded-xl flex items-center justify-center shadow-neon">
                        <i class="fas fa-code text-white text-xl"></i>
                    </div>
                    <h1 class="text-2xl font-bold text-white">TechCadd.</h1>
                </div>
                <div class="hidden md:flex items-center space-x-8">
                    <a href="#home" class="text-slate-300 hover:text-white transition-colors">Home</a>
                    <a href="#careers" class="text-slate-300 hover:text-white transition-colors">Careers</a>
                    <a href="login.php" class="bg-gradient-to-r from-blue-600 to-purple-600 text-white px-6 py-2 rounded-xl hover:scale-105 transition-transform">Admin Login</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
 <section id="home" class="relative z-10 py-20">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="text-center mb-16 animate-slide-up">
            <div class="inline-flex items-center space-x-2 bg-gradient-to-r from-blue-500/20 to-purple-500/20 backdrop-blur-sm rounded-full px-6 py-2 mb-8 border border-white/20">
                <i class="fas fa-graduation-cap text-blue-400"></i>
                <span class="text-slate-300 font-medium">Join Punjab's Leading IT Training Institute</span>
            </div>
            
            <h1 class="text-5xl md:text-7xl font-black mb-6 leading-tight">
                <span class="text-white">Build Your</span><br>
                <span class="gradient-text">IT Career Today</span>
            </h1>
            
            <p class="text-xl text-slate-300 max-w-3xl mx-auto mb-12 leading-relaxed">
                At TechCadd, we're empowering careers through technology education since 2016. 
                Join thousands of students who have transformed their futures with our industry-aligned training programs.
            </p>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-6">
                <button onclick="scrollToApplication()" class="group px-8 py-4 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white font-bold rounded-2xl transition-all duration-300 transform hover:scale-105 shadow-glow">
                    <span class="flex items-center space-x-2">
                        <span>Apply Now</span>
                        <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                    </span>
                </button>
            </div>
        </div>

        <!-- Stats Section -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 mt-20 animate-fade-in">
            <div class="text-center">
                <div class="text-4xl font-bold gradient-text mb-2">5000+</div>
                <div class="text-slate-400">Students Trained</div>
            </div>
            <div class="text-center">
                <div class="text-4xl font-bold gradient-text mb-2">8+</div>
                <div class="text-slate-400">Branches in Punjab</div>
            </div>
            <div class="text-center">
                <div class="text-4xl font-bold gradient-text mb-2">9+</div>
                <div class="text-slate-400">Years Experience</div>
            </div>
            <div class="text-center">
                <div class="text-4xl font-bold gradient-text mb-2">100%</div>
                <div class="text-slate-400">Job Placement Support</div>
            </div>
        </div>
    </div>
</section>


    <!-- Job Opportunities Section -->
    <section id="careers" class="relative z-10 py-20">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold gradient-text mb-6">Open Positions</h2>
                <p class="text-xl text-slate-300 max-w-2xl mx-auto">
                    Discover exciting opportunities to grow your career with us
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 mb-16">
                <?php if ($result->num_rows > 0): ?>
                    <?php while($job = $result->fetch_assoc()): ?>
                        <div class="glass-morphism p-8 rounded-3xl hover:bg-white/20 transition-all duration-300 group cursor-pointer">
                            <div class="w-16 h-16 bg-gradient-to-r from-<?php echo $job['color_from']; ?>-500 to-<?php echo $job['color_to']; ?>-500 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                                <i class="fas fa-<?php echo $job['icon']; ?> text-white text-2xl"></i>
                            </div>
                            <h3 class="text-2xl font-bold text-white mb-4"><?php echo htmlspecialchars($job['title']); ?></h3>
                            <p class="text-slate-300 mb-6"><?php echo htmlspecialchars($job['description']); ?></p>
                            <div class="flex flex-wrap gap-2 mb-6">
                                <?php 
                                $skills = explode(',', $job['skills']);
                                foreach($skills as $skill): 
                                ?>
                                    <span class="px-3 py-1 bg-<?php echo $job['color_from']; ?>-500/20 text-<?php echo $job['color_from']; ?>-300 rounded-full text-sm"><?php echo trim(htmlspecialchars($skill)); ?></span>
                                <?php endforeach; ?>
                            </div>
                            <button onclick="applyForPosition('<?php echo htmlspecialchars($job['title']); ?>')" class="w-full py-3 bg-gradient-to-r from-<?php echo $job['color_from']; ?>-600 to-<?php echo $job['color_to']; ?>-600 text-white font-semibold rounded-xl hover:scale-105 transition-transform">
                                Apply Now
                            </button>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="col-span-full text-center py-12">
                        <p class="text-slate-300 text-xl">No open positions available at the moment.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Application Form Section -->
    <section id="application" class="relative z-10 py-20">
        <div class="max-w-4xl mx-auto px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold gradient-text mb-6">Apply to TechCadd.</h2>
                <p class="text-xl text-slate-300">Ready to join our innovative team? Submit your application below.</p>
            </div>

            <?php if (isset($_SESSION['success_message'])): ?>
                <div class="alert alert-success mb-8 rounded-2xl">
                    <i class="fas fa-check-circle mr-2"></i>
                    <?php 
                    echo $_SESSION['success_message'];
                    unset($_SESSION['success_message']);
                    ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['error_message'])): ?>
                <div class="alert alert-error mb-8 rounded-2xl">
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    <?php 
                    echo $_SESSION['error_message'];
                    unset($_SESSION['error_message']);
                    ?>
                </div>
            <?php endif; ?>

            <div class="glass-morphism p-8 md:p-12 rounded-3xl animate-slide-up">
                <form id="applicationForm" action="submit_application.php" method="POST" enctype="multipart/form-data" class="space-y-8">
                    <div class="grid md:grid-cols-2 gap-8">
                        <div class="space-y-2">
                            <label for="fullName" class="block text-sm font-semibold text-slate-300 mb-2">
                                <i class="fas fa-user mr-2 text-blue-400"></i>Full Name
                            </label>
                            <input type="text" id="fullName" name="fullName" required 
                                class="w-full px-6 py-4 bg-slate-800/50 border border-slate-600 rounded-2xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300 text-white placeholder-slate-400"
                                placeholder="Enter your full name">
                        </div>

                        <div class="space-y-2">
                            <label for="email" class="block text-sm font-semibold text-slate-300 mb-2">
                                <i class="fas fa-envelope mr-2 text-blue-400"></i>Email Address
                            </label>
                            <input type="email" id="email" name="email" required 
                                class="w-full px-6 py-4 bg-slate-800/50 border border-slate-600 rounded-2xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300 text-white placeholder-slate-400"
                                placeholder="your@email.com">
                        </div>
                    </div>

                    <div class="grid md:grid-cols-2 gap-8">
                        <div class="space-y-2">
                            <label for="phone" class="block text-sm font-semibold text-slate-300 mb-2">
                                <i class="fas fa-phone mr-2 text-blue-400"></i>Phone Number
                            </label>
                            <input type="tel" id="phone" name="phone" required 
                                class="w-full px-6 py-4 bg-slate-800/50 border border-slate-600 rounded-2xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300 text-white placeholder-slate-400"
                                placeholder="+1 (555) 123-4567">
                        </div>

                        <div class="space-y-2">
                            <label for="experience" class="block text-sm font-semibold text-slate-300 mb-2">
                                <i class="fas fa-briefcase mr-2 text-blue-400"></i>Experience Level
                            </label>
                            <select id="experience" name="experience" required 
                                class="w-full px-6 py-4 bg-slate-800/50 border border-slate-600 rounded-2xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300 text-white">
                                <option value="">Select experience level</option>
                                <option value="entry">Entry Level (0-2 years)</option>
                                <option value="mid">Mid Level (3-5 years)</option>
                                <option value="senior">Senior Level (6+ years)</option>
                            </select>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label for="position" class="block text-sm font-semibold text-slate-300 mb-2">
                            <i class="fas fa-code mr-2 text-blue-400"></i>Position Applied For <span class="text-red-400">*</span>
                        </label>
                        <input type="text" id="position" name="position" required 
                            class="w-full px-6 py-4 bg-slate-800/50 border border-slate-600 rounded-2xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300 text-white placeholder-slate-400"
                            placeholder="e.g., Frontend Developer">
                    </div>

                    <div class="space-y-2">
                        <label for="portfolio" class="block text-sm font-semibold text-slate-300 mb-2">
                            <i class="fas fa-globe mr-2 text-blue-400"></i>Portfolio/LinkedIn URL
                        </label>
                        <input type="url" id="portfolio" name="portfolio" 
                            class="w-full px-6 py-4 bg-slate-800/50 border border-slate-600 rounded-2xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300 text-white placeholder-slate-400"
                            placeholder="https://your-portfolio.com">
                    </div>

                    <div class="space-y-2">
                        <label for="coverLetter" class="block text-sm font-semibold text-slate-300 mb-2">
                            <i class="fas fa-file-alt mr-2 text-blue-400"></i>Cover Letter
                        </label>
                        <textarea id="coverLetter" name="coverLetter" rows="4" 
                            class="w-full px-6 py-4 bg-slate-800/50 border border-slate-600 rounded-2xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300 text-white placeholder-slate-400 resize-none"
                            placeholder="Tell us why you're perfect for this role..."></textarea>
                    </div>

                    <div class="space-y-2">
                        <label for="resume" class="block text-sm font-semibold text-slate-300 mb-2">
                            <i class="fas fa-upload mr-2 text-blue-400"></i>Upload Resume
                        </label>
                        <div class="relative">
                            <input type="file" id="resume" name="resume" accept=".pdf,.doc,.docx" required 
                                class="w-full px-6 py-4 bg-slate-800/50 border border-slate-600 rounded-2xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300 text-white file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-blue-600 file:text-white hover:file:bg-blue-700 file:cursor-pointer">
                        </div>
                    </div>

                    <button type="submit" 
                        class="w-full bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 hover:from-blue-700 hover:via-purple-700 hover:to-pink-700 text-white font-bold py-6 px-8 rounded-2xl transition-all duration-300 transform hover:scale-[1.02] hover:shadow-glow focus:outline-none focus:ring-4 focus:ring-blue-500/50 active:scale-[0.98] text-lg">
                        <span class="flex items-center justify-center space-x-3">
                            <i class="fas fa-paper-plane"></i>
                            <span>Submit Application</span>
                            <i class="fas fa-arrow-right"></i>
                        </span>
                    </button>
                </form>
            </div>

            
        </div>
    </section>
<!-- FAQ Section -->
<section class="relative z-10 py-20 bg-slate-800/30">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-bold gradient-text mb-6">Frequently Asked Questions</h2>
            <p class="text-xl text-slate-300 max-w-2xl mx-auto">
                Find answers to common questions about careers and opportunities at TechCadd
            </p>
        </div>
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8" id="faqAccordion">
            
            <!-- Left Column -->
            <div class="space-y-4">
                
                <!-- FAQ Item 1 -->
                <div class="glass-card rounded-2xl overflow-hidden">
                    <button class="faq-question w-full px-6 py-5 text-left text-white hover:bg-white/5 transition-all duration-200 flex items-center justify-between group" aria-expanded="false">
                        <span class="text-base font-semibold">How can I apply for a job at TechCadd?</span>
                        <span class="faq-toggle text-xl text-blue-300 group-hover:text-blue-200 transition-all duration-200">+</span>
                    </button>
                    <div class="faq-answer hidden px-6 pb-5 text-slate-300 leading-relaxed text-sm">
                        You can apply by filling out the application form on our careers page. Simply select the position you're interested in, upload your resume, and provide your details. Our HR team will review your application and contact you within 2-3 business days.
                    </div>
                </div>

                <!-- FAQ Item 2 -->
                <div class="glass-card rounded-2xl overflow-hidden">
                    <button class="faq-question w-full px-6 py-5 text-left text-white hover:bg-white/5 transition-all duration-200 flex items-center justify-between group" aria-expanded="false">
                        <span class="text-base font-semibold">What experience level do you require?</span>
                        <span class="faq-toggle text-xl text-blue-300 group-hover:text-blue-200 transition-all duration-200">+</span>
                    </button>
                    <div class="faq-answer hidden px-6 pb-5 text-slate-300 leading-relaxed text-sm">
                        We welcome candidates from all experience levels - from fresh graduates to seasoned professionals. We have entry-level positions for beginners, mid-level roles for experienced candidates, and senior positions for industry experts.
                    </div>
                </div>

                <!-- FAQ Item 3 -->
                <div class="glass-card rounded-2xl overflow-hidden">
                    <button class="faq-question w-full px-6 py-5 text-left text-white hover:bg-white/5 transition-all duration-200 flex items-center justify-between group" aria-expanded="false">
                        <span class="text-base font-semibold">What is the selection process?</span>
                        <span class="faq-toggle text-xl text-blue-300 group-hover:text-blue-200 transition-all duration-200">+</span>
                    </button>
                    <div class="faq-answer hidden px-6 pb-5 text-slate-300 leading-relaxed text-sm">
                        Our selection process includes: <br>
                        1. <strong>Application Review</strong> - We review your resume<br>
                        2. <strong>Technical Assessment</strong> - Skills evaluation<br>
                        3. <strong>Interview Rounds</strong> - Technical and HR interviews<br>
                        4. <strong>Final Selection</strong> - Offer and onboarding
                    </div>
                </div>

                <!-- FAQ Item 4 -->
                <div class="glass-card rounded-2xl overflow-hidden">
                    <button class="faq-question w-full px-6 py-5 text-left text-white hover:bg-white/5 transition-all duration-200 flex items-center justify-between group" aria-expanded="false">
                        <span class="text-base font-semibold">Do you offer remote work?</span>
                        <span class="faq-toggle text-xl text-blue-300 group-hover:text-blue-200 transition-all duration-200">+</span>
                    </button>
                    <div class="faq-answer hidden px-6 pb-5 text-slate-300 leading-relaxed text-sm">
                        Yes! We offer flexible work arrangements including remote, hybrid, and on-site positions. The work mode depends on the specific role and team requirements. Many positions offer the flexibility to work from home or any of our branch locations.
                    </div>
                </div>

            </div>

            <!-- Right Column -->
            <div class="space-y-4">
                
                <!-- FAQ Item 5 -->
                <div class="glass-card rounded-2xl overflow-hidden">
                    <button class="faq-question w-full px-6 py-5 text-left text-white hover:bg-white/5 transition-all duration-200 flex items-center justify-between group" aria-expanded="false">
                        <span class="text-base font-semibold">What branches does TechCadd have?</span>
                        <span class="faq-toggle text-xl text-blue-300 group-hover:text-blue-200 transition-all duration-200">+</span>
                    </button>
                    <div class="faq-answer hidden px-6 pb-5 text-slate-300 leading-relaxed text-sm">
                        TechCadd has multiple branches across Punjab: Jalandhar, Hoshiarpur, Phagwara, Ludhiana, and Chandigarh. You can work from any of our locations based on your preference and role requirements.
                    </div>
                </div>

                <!-- FAQ Item 6 -->
                <div class="glass-card rounded-2xl overflow-hidden">
                    <button class="faq-question w-full px-6 py-5 text-left text-white hover:bg-white/5 transition-all duration-200 flex items-center justify-between group" aria-expanded="false">
                        <span class="text-base font-semibold">What technologies do you work with?</span>
                        <span class="faq-toggle text-xl text-blue-300 group-hover:text-blue-200 transition-all duration-200">+</span>
                    </button>
                    <div class="faq-answer hidden px-6 pb-5 text-slate-300 leading-relaxed text-sm">
                        We work with cutting-edge technologies including Web Development (React, Node.js), Mobile Development (React Native, Flutter), Digital Marketing, 2D-3D Animation (Maya, Blender), UI/UX Design (Figma, Adobe), and many more.
                    </div>
                </div>

                <!-- FAQ Item 7 -->
                <div class="glass-card rounded-2xl overflow-hidden">
                    <button class="faq-question w-full px-6 py-5 text-left text-white hover:bg-white/5 transition-all duration-200 flex items-center justify-between group" aria-expanded="false">
                        <span class="text-base font-semibold">How long does hiring take?</span>
                        <span class="faq-toggle text-xl text-blue-300 group-hover:text-blue-200 transition-all duration-200">+</span>
                    </button>
                    <div class="faq-answer hidden px-6 pb-5 text-slate-300 leading-relaxed text-sm">
                        Our hiring process typically takes 1-2 weeks from application to final decision. We strive to keep candidates informed at every step and provide timely feedback.
                    </div>
                </div>

                <!-- FAQ Item 8 -->
                <div class="glass-card rounded-2xl overflow-hidden">
                    <button class="faq-question w-full px-6 py-5 text-left text-white hover:bg-white/5 transition-all duration-200 flex items-center justify-between group" aria-expanded="false">
                        <span class="text-base font-semibold">Do you provide training opportunities?</span>
                        <span class="faq-toggle text-xl text-blue-300 group-hover:text-blue-200 transition-all duration-200">+</span>
                    </button>
                    <div class="faq-answer hidden px-6 pb-5 text-slate-300 leading-relaxed text-sm">
                        Absolutely! As a technology training institute, we provide regular training sessions, workshops, certifications, and skill development programs to help our employees grow in their careers and stay updated with latest technologies.
                    </div>
                </div>

            </div>
        </div>

        
    </div>
</section>

<script>
// FAQ Accordion Functionality
document.addEventListener('DOMContentLoaded', function() {
    const questions = document.querySelectorAll('.faq-question');
    
    questions.forEach(btn => {
        btn.addEventListener('click', function() {
            const expanded = this.getAttribute('aria-expanded') === 'true';
            const answer = this.nextElementSibling;
            const toggle = this.querySelector('.faq-toggle');
            
            // Close all other FAQs
            questions.forEach(q => {
                if (q !== this) {
                    q.setAttribute('aria-expanded', 'false');
                    q.nextElementSibling.classList.add('hidden');
                    q.querySelector('.faq-toggle').textContent = '+';
                }
            });
            
            // Toggle current FAQ
            if (!expanded) {
                this.setAttribute('aria-expanded', 'true');
                answer.classList.remove('hidden');
                toggle.textContent = '−';
            } else {
                this.setAttribute('aria-expanded', 'false');
                answer.classList.add('hidden');
                toggle.textContent = '+';
            }
        });
    });
});
</script>

<footer class="relative z-10 bg-slate-900/80 backdrop-blur-sm border-t border-white/10 py-16 mt-20">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            
            <!-- Company Info -->
            <div class="lg:col-span-2">
                <div class="flex items-center space-x-4 mb-6">
                    <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-purple-600 rounded-xl flex items-center justify-center shadow-neon">
                        <i class="fas fa-code text-white text-xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-white">TechCadd</h3>
                </div>
                <p class="text-slate-300 mb-6 max-w-md leading-relaxed">
                    We're a leading technology training institute dedicated to providing 
                    industry-relevant courses and creating skilled professionals for the digital world.
                </p>
                <div class="flex space-x-4">
                    <a href="https://in.linkedin.com/company/techcadd-computer-education-pvt-ltd" class="w-10 h-10 bg-blue-600/20 hover:bg-blue-600 rounded-xl flex items-center justify-center text-blue-400 hover:text-white transition-all">
                        <i class="fab fa-linkedin"></i>
                    </a>
                    <a href="https://www.facebook.com/techcaddcomputereducationjalandhar/" class="w-10 h-10 bg-blue-600/20 hover:bg-blue-600 rounded-xl flex items-center justify-center text-blue-400 hover:text-white transition-all">
                        <i class="fab fa-facebook"></i>
                    </a>
                    <a href="https://www.instagram.com/explore/locations/1849021578730215/techcadd-computer-education-jalandhar/" class="w-10 h-10 bg-blue-600/20 hover:bg-blue-600 rounded-xl flex items-center justify-center text-blue-400 hover:text-white transition-all">
                        <i class="fab fa-instagram"></i>
                    </a>
                </div>
            </div>

            <!-- Branches -->
            <div>
                <h4 class="text-white font-bold mb-6">Our Branches</h4>
                <ul class="space-y-3 text-slate-300">
                    <li class="hover:text-blue-400 transition-colors">Jalandhar, Punjab</li>
                    <li class="hover:text-blue-400 transition-colors">Hoshiarpur, Punjab</li>
                    <li class="hover:text-blue-400 transition-colors">Phagwara, Punjab</li>
                    <li class="hover:text-blue-400 transition-colors">Chandigarh</li>
                    <li class="hover:text-blue-400 transition-colors">Ludhiana, Punjab</li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div>
                <h4 class="text-white font-bold mb-6">Contact Info</h4>
                <ul class="space-y-3 text-slate-300">
                    <li class="flex items-center space-x-3">
                        <i class="fas fa-envelope text-blue-400"></i>
                        <span>hrmtechcadd@gmail.com</span>
                    </li>
                    <li class="flex items-center space-x-3">
                        <i class="fas fa-phone text-blue-400"></i>
                        <span>+91 9888-122291</span>
                    </li>
                    <li class="flex items-center space-x-3">
                        <i class="fas fa-globe text-blue-400"></i>
                        <span>www.techcadd.com</span>
                    </li>
                    <li class="flex items-center space-x-3">
                        <i class="fas fa-map-marker-alt text-blue-400"></i>
                        <span>Punjab, India</span>
                    </li>
                </ul>
            </div>
        </div>
        
        <div class="border-t border-white/10 mt-12 pt-8 text-center">
            <p class="text-slate-400">© 2025 TechCadd. All rights reserved. Empowering careers through technology education.</p>
        </div>
    </div>
</footer>


    <script>
        // Smooth scroll to application form
        function scrollToApplication() {
            document.getElementById('application').scrollIntoView({ 
                behavior: 'smooth' 
            });
        }

        // Apply for specific position
        function applyForPosition(position) {
            document.getElementById('position').value = position;
            scrollToApplication();
        }

        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Add scroll animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Observe elements for animation
        document.querySelectorAll('.animate-slide-up, .animate-fade-in').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(50px)';
            el.style.transition = 'all 0.8s ease-out';
            observer.observe(el);
        });
    </script>
</body>
</html>
