<?php
/**
 * User Services Catalog
 */
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

$services = [];
$servicesFile = '../data/services.json';
if (file_exists($servicesFile)) {
    $decodedServices = json_decode(file_get_contents($servicesFile), true);
    if (is_array($decodedServices)) {
        $services = $decodedServices;
    }
}

include 'layout_header.php';
$servicePhones = array_values(array_filter(getSiteContactItems($siteBranding), static fn(array $item): bool => $item['type'] === 'phone'));
?>

<div class="mb-8 flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="mb-2 text-xs font-bold uppercase tracking-widest text-amber-500">Our Menu</p>
        <h2 class="text-3xl font-bold lg:text-4xl">Available Services</h2>
        <p class="mt-2 text-sm text-slate-400">Choose a service, then select your preferred date and stylist.</p>
    </div>
    <a href="book_now.php" class="gradient-btn inline-flex items-center justify-center gap-2 rounded-xl px-5 py-3 text-sm">
        <i class="fas fa-calendar-plus"></i>
        Book a Service
    </a>
</div>

<?php if (!empty($services)): ?>
    <div class="grid grid-cols-2 gap-3 sm:gap-5 md:grid-cols-2 xl:grid-cols-3">
        <?php foreach ($services as $service): ?>
            <?php
            $name = trim((string) ($service['name'] ?? ''));
            $description = trim((string) ($service['description'] ?? ''));
            $price = $service['price'] ?? null;
            $image = trim((string) ($service['image'] ?? ''));
            if (str_starts_with($image, '../')) {
                $image = substr($image, 3);
            }
            ?>
            <article class="glass-card flex min-h-64 flex-col overflow-hidden rounded-2xl">
                <?php if ($image !== ''): ?>
                    <div class="h-[180px] w-full bg-slate-900/60 sm:h-[220px] lg:h-[240px]">
                        <img src="../<?php echo htmlspecialchars($image, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>" class="h-full w-full object-contain">
                    </div>
                <?php endif; ?>
                <div class="flex flex-1 flex-col p-4 sm:p-6">
                <div class="mb-3 flex items-start justify-between gap-3">
                    <h3 class="min-w-0 flex-1 break-words text-lg font-bold text-slate-100 sm:text-xl">
                        <?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>
                    </h3>
                    <?php if ($price !== null && $price !== ''): ?>
                        <span class="flex-shrink-0 rounded-full border border-amber-500/20 bg-amber-500/10 px-2 py-1 text-xs font-bold text-amber-500 sm:px-3 sm:text-sm">
                            <?php echo htmlspecialchars((string) $price, ENT_QUOTES, 'UTF-8'); ?> ETB
                        </span>
                    <?php endif; ?>
                </div>

                <?php if ($description !== ''): ?>
                    <p class="mb-6 flex-1 text-sm leading-6 text-slate-400">
                        <?php echo htmlspecialchars($description, ENT_QUOTES, 'UTF-8'); ?>
                    </p>
                <?php else: ?>
                    <div class="mb-6 flex-1"></div>
                <?php endif; ?>

                <div class="mt-auto flex gap-2">
                    <a href="book_now.php?service=<?php echo urlencode($name); ?>" class="flex flex-1 items-center justify-between rounded-xl border border-white/5 bg-slate-800 px-4 py-3 text-sm font-semibold text-slate-200 transition-colors hover:border-amber-500/40 hover:text-amber-500">
                        <span>Book this service</span>
                        <i class="fas fa-arrow-right text-xs"></i>
                    </a>
                    <?php if (!empty($servicePhones)): ?>
                        <details class="phone-menu relative flex-shrink-0">
                            <summary class="flex h-[46px] w-[46px] cursor-pointer list-none items-center justify-center rounded-xl border border-amber-500/30 bg-amber-500/10 text-amber-500 transition-colors hover:border-amber-500/60 hover:bg-amber-500/20" aria-label="Show phone numbers">
                                <i class="fas fa-phone"></i>
                            </summary>
                            <div class="absolute bottom-[52px] right-0 z-20 w-52 rounded-xl border border-slate-700 bg-slate-950 p-2 shadow-2xl">
                                <?php foreach ($servicePhones as $phone): ?>
                                    <a href="tel:<?php echo htmlspecialchars(preg_replace('/[^0-9+]/', '', $phone['value']), ENT_QUOTES, 'UTF-8'); ?>" class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-slate-200 hover:bg-slate-800 hover:text-amber-500">
                                        <i class="fas fa-phone text-xs text-amber-500"></i>
                                        <span><?php echo htmlspecialchars($phone['value'], ENT_QUOTES, 'UTF-8'); ?></span>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </details>
                    <?php endif; ?>
                </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="glass-card rounded-2xl py-16 text-center">
        <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-slate-800 text-slate-500">
            <i class="fas fa-concierge-bell text-2xl"></i>
        </div>
        <h3 class="text-xl font-bold">No services available</h3>
        <p class="mt-2 text-sm text-slate-400">Please check back later or contact the salon.</p>
    </div>
<?php endif; ?>

<script>
    document.querySelectorAll('.phone-menu').forEach(menu => {
        menu.addEventListener('toggle', () => {
            if (!menu.open) return;
            document.querySelectorAll('.phone-menu[open]').forEach(otherMenu => {
                if (otherMenu !== menu) otherMenu.removeAttribute('open');
            });
        });
    });

    document.addEventListener('click', event => {
        if (!event.target.closest('.phone-menu')) {
            document.querySelectorAll('.phone-menu[open]').forEach(menu => menu.removeAttribute('open'));
        }
    });
</script>

<?php include 'layout_footer.php'; ?>
