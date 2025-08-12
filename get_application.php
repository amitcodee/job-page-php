<?php
session_start();
include 'config.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    exit('Unauthorized');
}

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $app_id = (int)$_GET['id'];
    
    $stmt = $conn->prepare("SELECT * FROM job_applications WHERE id = ?");
    $stmt->bind_param("i", $app_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($app = $result->fetch_assoc()) {
        ?>
        <div class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h3 class="text-sm font-medium text-slate-400 mb-2">Full Name</h3>
                    <p class="text-white"><?php echo htmlspecialchars($app['full_name']); ?></p>
                </div>
                <div>
                    <h3 class="text-sm font-medium text-slate-400 mb-2">Email</h3>
                    <p class="text-white"><?php echo htmlspecialchars($app['email']); ?></p>
                </div>
                <div>
                    <h3 class="text-sm font-medium text-slate-400 mb-2">Phone</h3>
                    <p class="text-white"><?php echo htmlspecialchars($app['phone']); ?></p>
                </div>
                <div>
                    <h3 class="text-sm font-medium text-slate-400 mb-2">Experience Level</h3>
                    <p class="text-white"><?php echo ucfirst(htmlspecialchars($app['experience'])); ?></p>
                </div>
                <div>
                    <h3 class="text-sm font-medium text-slate-400 mb-2">Position Applied</h3>
                    <p class="text-white"><?php echo htmlspecialchars($app['position']); ?></p>
                </div>
                <div>
                    <h3 class="text-sm font-medium text-slate-400 mb-2">Status</h3>
                    <?php echo getStatusBadge($app['status']); ?>
                </div>
            </div>
            
            <?php if (!empty($app['portfolio'])): ?>
                <div>
                    <h3 class="text-sm font-medium text-slate-400 mb-2">Portfolio/LinkedIn</h3>
                    <a href="<?php echo htmlspecialchars($app['portfolio']); ?>" target="_blank" class="text-blue-400 hover:text-blue-300">
                        <?php echo htmlspecialchars($app['portfolio']); ?>
                    </a>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($app['cover_letter'])): ?>
                <div>
                    <h3 class="text-sm font-medium text-slate-400 mb-2">Cover Letter</h3>
                    <div class="bg-slate-700/50 rounded-xl p-4">
                        <p class="text-white leading-relaxed"><?php echo nl2br(htmlspecialchars($app['cover_letter'])); ?></p>
                    </div>
                </div>
            <?php endif; ?>
            
            <div class="flex space-x-4">
                <a href="<?php echo $app['resume_path']; ?>" target="_blank" 
                   class="flex-1 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white py-3 px-4 rounded-xl transition-colors text-center">
                    <i class="fas fa-file-pdf mr-2"></i>
                    View Resume
                </a>
                <button onclick="changeStatus(<?php echo $app['id']; ?>, '<?php echo $app['status']; ?>')" 
                        class="flex-1 bg-green-600 hover:bg-green-700 text-white py-3 px-4 rounded-xl transition-colors">
                    <i class="fas fa-edit mr-2"></i>
                    Change Status
                </button>
            </div>
            
            <div class="text-center text-slate-400 text-sm">
                Applied on <?php echo formatDateTime($app['created_at']); ?>
            </div>
        </div>
        <?php
    } else {
        echo '<p class="text-red-400">Application not found.</p>';
    }
} else {
    echo '<p class="text-red-400">Invalid application ID.</p>';
}
?>
