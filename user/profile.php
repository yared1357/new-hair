<?php
/**
 * User Profile Settings
 */
session_start();
require_once '../includes/db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Get latest user info
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

$error = isset($_SESSION['prof_error']) ? $_SESSION['prof_error'] : '';
$success = isset($_SESSION['prof_success']) ? $_SESSION['prof_success'] : '';
unset($_SESSION['prof_error']);
unset($_SESSION['prof_success']);

include 'layout_header.php';
?>

<div class="max-w-4xl mx-auto">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Sidebar Info -->
        <div class="lg:col-span-1 space-y-6">
            <div class="glass-card rounded-[2rem] p-8 text-center">
                <div class="relative inline-block mb-6 cursor-pointer group" onclick="document.getElementById('profile_image_input').click()" title="Click to change profile picture">
                    <div class="w-24 h-24 rounded-3xl bg-slate-800 overflow-hidden mx-auto border-4 border-amber-500/20 group-hover:border-amber-500 transition-colors">
                        <?php if ($user['profile_image']): ?>
                            <img id="profile-preview" src="../assets/images/profiles/<?php echo $user['profile_image']; ?>" class="w-full h-full object-cover">
                        <?php else: ?>
                            <div id="profile-placeholder" class="w-full h-full flex items-center justify-center text-3xl text-slate-600">
                                <i class="fas fa-user text-4xl"></i>
                            </div>
                            <img id="profile-preview" src="" class="w-full h-full object-cover hidden">
                        <?php endif; ?>
                    </div>
                    <div class="absolute bottom-0 right-0 w-8 h-8 bg-amber-500 rounded-xl flex items-center justify-center text-slate-900 border-2 border-slate-900 group-hover:scale-110 transition-transform">
                        <i class="fas fa-camera text-xs"></i>
                    </div>
                </div>
                <h3 class="text-xl font-bold mb-1"><?php echo htmlspecialchars($user['full_name']); ?></h3>
                <p class="text-slate-500 text-sm mb-6"><?php echo htmlspecialchars($user['phone']); ?></p>
                <div class="flex flex-col gap-2">
                    <span class="text-[10px] uppercase font-bold text-amber-500 tracking-widest">Member Since</span>
                    <span class="text-slate-200"><?php echo date('F Y', strtotime($user['created_at'])); ?></span>
                </div>
            </div>

            <div class="glass-card rounded-[2rem] p-6">
                <h4 class="font-bold mb-4 flex items-center gap-2">
                    <i class="fas fa-chart-line text-amber-500"></i>
                    Activity Summary
                </h4>
                <div class="space-y-4">
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-slate-500">Total Visits</span>
                        <span class="font-bold">12</span>
                    </div>
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-slate-500">Preferred Stylist</span>
                        <span class="font-bold">Abebe K.</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit Form -->
        <div class="lg:col-span-2">
            <div class="glass-card rounded-[2rem] p-8 lg:p-10">
                <h3 class="text-2xl font-bold mb-8">Personal Information</h3>

                <?php if ($error): ?>
                    <div class="bg-red-500/10 border border-red-500/20 text-red-400 px-5 py-4 rounded-2xl mb-8 flex items-center gap-3 italic">
                        <i class="fas fa-exclamation-circle text-lg"></i>
                        <span><?php echo htmlspecialchars($error); ?></span>
                    </div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="bg-green-500/10 border border-green-500/20 text-green-400 px-5 py-4 rounded-2xl mb-8 flex items-center gap-3">
                        <i class="fas fa-check-circle text-lg"></i>
                        <span><?php echo htmlspecialchars($success); ?></span>
                    </div>
                <?php endif; ?>

                <form action="update_profile.php" method="POST" enctype="multipart/form-data" class="space-y-6">
                    <input type="file" name="profile_image" id="profile_image_input" class="hidden" accept="image/*" onchange="previewProfile(this)">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-bold text-slate-300 mb-2 ml-1">Full Name</label>
                            <input type="text" name="full_name" value="<?php echo htmlspecialchars($user['full_name']); ?>" required
                                   class="w-full px-5 py-3.5 rounded-2xl bg-slate-800 border border-white/5 text-white focus:border-amber-500 focus:outline-none transition-all">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-300 mb-2 ml-1">Phone Number</label>
                            <input type="text" value="<?php echo htmlspecialchars($user['phone']); ?>" disabled
                                   class="w-full px-5 py-3.5 rounded-2xl bg-slate-800/50 border border-white/5 text-slate-500 cursor-not-allowed">
                            <p class="text-[10px] text-slate-500 mt-1 ml-1">Contact support to change phone number.</p>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-300 mb-2 ml-1">Email Address</label>
                        <input type="email" name="email" value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>"
                               class="w-full px-5 py-3.5 rounded-2xl bg-slate-800 border border-white/5 text-white focus:border-amber-500 focus:outline-none transition-all">
                    </div>

                    <div class="pt-6">
                        <button type="submit" class="px-10 py-4 rounded-2xl gradient-btn shadow-lg">
                            Save Profile Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function previewProfile(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('profile-preview');
            const placeholder = document.getElementById('profile-placeholder');
            
            preview.src = e.target.result;
            preview.classList.remove('hidden');
            if(placeholder) placeholder.classList.add('hidden');
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>

<?php include 'layout_footer.php'; ?>
