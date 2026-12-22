<?php
/**
 * User New Booking Page
 */
session_start();
require_once '../includes/db_connect.php';
require_once '../includes/calendar_utils.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Get services for dropdown
$services = [];
$servicesFile = '../data/services.json';
if (file_exists($servicesFile)) {
    $services = json_decode(file_get_contents($servicesFile), true);
}

// Get active stylists
$stylists = [];
$result = $conn->query("SELECT id, name, experience FROM stylists WHERE status = 'active' ORDER BY name ASC");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $stylists[] = $row;
    }
}

$error = isset($_SESSION['book_error']) ? $_SESSION['book_error'] : '';
$success = isset($_SESSION['book_success']) ? $_SESSION['book_success'] : '';
unset($_SESSION['book_error']);
unset($_SESSION['book_success']);

include 'layout_header.php';
?>

<div class="max-w-4xl mx-auto">
    <div class="glass-card rounded-[3rem] overflow-hidden">
        <div class="grid grid-cols-1">
            <!-- Booking Form -->
            <div class="p-8 lg:p-12 max-w-4xl mx-auto w-full">
                <h3 class="text-2xl font-bold mb-8">Reservation Form</h3>

                <?php if ($error): ?>
                    <div class="bg-red-500/10 border border-red-500/20 text-red-400 px-5 py-4 rounded-2xl mb-8 flex items-center gap-3">
                        <i class="fas fa-exclamation-circle"></i>
                        <span><?php echo htmlspecialchars($error); ?></span>
                    </div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="bg-green-500/10 border border-green-500/20 text-green-400 px-5 py-4 rounded-2xl mb-8 flex items-center gap-3">
                        <i class="fas fa-check-circle"></i>
                        <span><?php echo htmlspecialchars($success); ?></span>
                    </div>
                <?php endif; ?>

                <form action="process_new_booking.php" method="POST" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2 ml-1">Select Ethiopian Date</label>
                            <div class="grid grid-cols-3 gap-2">
                                <?php 
                                $currentEthDate = EthiopicCalendar::gregToEth(date('Y-m-d'));
                                $ethMonths = EthiopicCalendar::getMonths();
                                ?>
                                <select name="eth_day" required class="px-5 py-3.5 rounded-2xl bg-slate-800 border border-white/5 text-white focus:border-amber-500 focus:outline-none transition-all appearance-none">
                                    <?php for($i=1; $i<=30; $i++): ?>
                                        <option value="<?php echo $i; ?>" <?php echo $i == $currentEthDate['day'] ? 'selected' : ''; ?>><?php echo $i; ?></option>
                                    <?php endfor; ?>
                                </select>
                                <select name="eth_month" required class="px-5 py-3.5 rounded-2xl bg-slate-800 border border-white/5 text-white focus:border-amber-500 focus:outline-none transition-all appearance-none">
                                    <?php foreach($ethMonths as $num => $name): ?>
                                        <option value="<?php echo $num; ?>" <?php echo $num == $currentEthDate['month'] ? 'selected' : ''; ?>><?php echo $name; ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <select name="eth_year" required class="px-5 py-3.5 rounded-2xl bg-slate-800 border border-white/5 text-white focus:border-amber-500 focus:outline-none transition-all appearance-none">
                                    <?php for($y=2018; $y<=2030; $y++): ?>
                                        <option value="<?php echo $y; ?>" <?php echo $y == $currentEthDate['year'] ? 'selected' : ''; ?>><?php echo $y; ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2 ml-1">Preferred Time (Habesha S'at)</label>
                            <select name="booking_time" id="bookingTime" required
                                    class="w-full px-5 py-3.5 rounded-2xl bg-slate-800 border border-white/5 text-white focus:border-amber-500 focus:outline-none transition-all appearance-none">
                                <option value="" disabled selected>Choose Time</option>
                                <?php 
                                $times = [
                                    "08:00 AM", "09:00 AM", "10:00 AM", "11:00 AM", "12:00 PM",
                                    "01:00 PM", "02:00 PM", "03:00 PM", "04:00 PM",
                                    "05:00 PM", "06:00 PM", "07:00 PM", "08:00 PM", "09:00 PM"
                                ];
                                foreach($times as $gt): 
                                    $et = EthiopicCalendar::convertTimeToEth($gt);
                                ?>
                                    <option value="<?php echo $gt; ?>" data-hour="<?php echo (int)date('H', strtotime($gt)); ?>">
                                        <?php echo $et; ?> (<?php echo $gt; ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2 ml-1">Desired Service</label>
                        <select name="style_service" required
                                class="w-full px-5 py-3.5 rounded-2xl bg-slate-800 border border-white/5 text-white focus:border-amber-500 focus:outline-none transition-all appearance-none">
                            <option value="" disabled selected>Select a Service</option>
                            <?php foreach ($services as $service): ?>
                                <option value="<?php echo htmlspecialchars($service['name']); ?>" <?php echo isset($_GET['service']) && $_GET['service'] === $service['name'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($service['name']); ?><?php echo !empty($service['price']) ? ' - ' . htmlspecialchars((string) $service['price']) . ' ETB' : ''; ?>
                                </option>
                            <?php endforeach; ?>
                            <option value="Other">Other</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2 ml-1">Preferred Stylist <span class="text-slate-600 font-normal tracking-normal lowercase">(Optional)</span></label>
                        <select name="stylist_id"
                                class="w-full px-5 py-3.5 rounded-2xl bg-slate-800 border border-white/5 text-white focus:border-amber-500 focus:outline-none transition-all appearance-none">
                            <option value="">Select Stylist</option>
                            <?php foreach ($stylists as $stylist): ?>
                                <option value="<?php echo $stylist['id']; ?>">
                                    <?php echo htmlspecialchars($stylist['name']); ?> <?php echo $stylist['experience'] ? "(".htmlspecialchars($stylist['experience']).")" : ''; ?>
                                </option>
                            <?php endforeach; ?>
                            <option value="any">Any One</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2 ml-1">Special Instructions <span class="text-slate-600 font-normal tracking-normal lowercase">(Optional)</span></label>
                        <textarea name="message" rows="3" 
                                  class="w-full px-5 py-3.5 rounded-2xl bg-slate-800 border border-white/5 text-white focus:border-amber-500 focus:outline-none transition-all"
                                  placeholder="Tell us about any specific requirements..."></textarea>
                    </div>

                    <div class="pt-4">
                        <button type="submit" class="w-full py-4 rounded-2xl gradient-btn shadow-xl shadow-amber-500/10 flex items-center justify-center gap-3">
                            <i class="fas fa-paper-plane"></i>
                            Confirm My Booking
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    const ethDay = document.getElementsByName('eth_day')[0];
    const ethMonth = document.getElementsByName('eth_month')[0];
    const ethYear = document.getElementsByName('eth_year')[0];
    const timeSelect = document.getElementById('bookingTime');

    // Store today's Ethiopian date as strings for comparison
    const todayEth = {
        day: parseInt("<?php echo $currentEthDate['day']; ?>"),
        month: parseInt("<?php echo $currentEthDate['month']; ?>"),
        year: parseInt("<?php echo $currentEthDate['year']; ?>")
    };

    function updateDropdowns() {
        const selYear = parseInt(ethYear.value);
        const selMonth = parseInt(ethMonth.value);

        // Update Months based on Year
        Array.from(ethMonth.options).forEach(opt => {
            const m = parseInt(opt.value);
            if (selYear < todayEth.year) {
                opt.disabled = true;
                opt.style.color = '#444';
            } else if (selYear === todayEth.year && m < todayEth.month) {
                opt.disabled = true;
                opt.style.color = '#444';
            } else {
                opt.disabled = false;
                opt.style.color = '';
            }
        });

        // Update Days based on Year/Month
        Array.from(ethDay.options).forEach(opt => {
            const d = parseInt(opt.value);
            if (selYear < todayEth.year) {
                opt.disabled = true;
                opt.style.color = '#444';
            } else if (selYear === todayEth.year && selMonth < todayEth.month) {
                opt.disabled = true;
                opt.style.color = '#444';
            } else if (selYear === todayEth.year && selMonth === todayEth.month && d < todayEth.day) {
                opt.disabled = true;
                opt.style.color = '#444';
            } else {
                opt.disabled = false;
                opt.style.color = '';
            }
        });

        // If selected values are now disabled, reset them
        if (ethMonth.selectedOptions[0]?.disabled) {
            // Find first available month
            for(let opt of ethMonth.options) {
                if(!opt.disabled) { ethMonth.value = opt.value; break; }
            }
        }
        if (ethDay.selectedOptions[0]?.disabled) {
            for(let opt of ethDay.options) {
                if(!opt.disabled) { ethDay.value = opt.value; break; }
            }
        }

        updateTimeSlots();
    }

    function updateTimeSlots() {
        const selYear = parseInt(ethYear.value);
        const selMonth = parseInt(ethMonth.value);
        const selDay = parseInt(ethDay.value);

        const isToday = (selDay === todayEth.day && 
                         selMonth === todayEth.month && 
                         selYear === todayEth.year);
        
        const isPastDate = (selYear < todayEth.year) || 
                           (selYear === todayEth.year && selMonth < todayEth.month) ||
                           (selYear === todayEth.year && selMonth === todayEth.month && selDay < todayEth.day);

        const now = new Date();
        const currentHour = now.getHours();
        const currentMinute = now.getMinutes();

        Array.from(timeSelect.options).forEach(option => {
            if (option.hasAttribute('data-hour')) {
                const optionHour = parseInt(option.getAttribute('data-hour'));
                
                // If it's today, disable if hour is already passed
                // (e.g., if it's 10:15, 10:00 is passed)
                let shouldDisable = isPastDate;
                if (isToday) {
                    if (optionHour < currentHour) {
                        shouldDisable = true;
                    } else if (optionHour === currentHour) {
                        // Mark as passed even if we are in the same hour
                        // because you shouldn't book for an hour that already started
                        shouldDisable = true; 
                    }
                }
                
                if (shouldDisable) {
                    option.disabled = true;
                    option.style.opacity = '0.3';
                    if (!option.innerText.includes('(passed)')) {
                        option.innerText = option.innerText + ' (passed)';
                    }
                } else {
                    option.disabled = false;
                    option.style.opacity = '1';
                    option.innerText = option.innerText.replace(' (passed)', '');
                }
            }
        });

        if (timeSelect.selectedOptions[0]?.disabled) {
            timeSelect.value = "";
        }
    }

    [ethDay, ethMonth, ethYear].forEach(el => el.addEventListener('change', updateDropdowns));
    window.onload = updateDropdowns;
</script>

<?php include 'layout_footer.php'; ?>
