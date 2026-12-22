<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../includes/db_connect.php';
require_once __DIR__ . '/../includes/admin_roles.php';
require_once __DIR__ . '/../includes/site_branding.php';

if (!isSuperAdmin($conn, (int) ($_SESSION['admin_id'] ?? 0))) {
    http_response_code(403);
    exit('Super admin access is required to manage contact details.');
}
$_SESSION['admin_is_super_admin'] = true;

if (empty($_SESSION['contact_items_csrf'])) {
    $_SESSION['contact_items_csrf'] = bin2hex(random_bytes(32));
}

$settings = loadSiteBranding($conn);
$items = getSiteContactItems($settings);
$error = '';
$notice = $_SESSION['contact_items_notice'] ?? '';
unset($_SESSION['contact_items_notice']);
$platforms = [
    'facebook' => 'Facebook',
    'instagram' => 'Instagram',
    'x' => 'X',
    'youtube' => 'YouTube',
    'tiktok' => 'TikTok',
    'linkedin' => 'LinkedIn',
    'whatsapp' => 'WhatsApp',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrfToken = $_POST['csrf_token'] ?? '';
    if (!is_string($csrfToken) || !hash_equals($_SESSION['contact_items_csrf'], $csrfToken)) {
        $error = 'Your session expired. Reload the page and try again.';
    } else {
        $submittedJson = $_POST['contact_items_json'] ?? '';
        $submittedItems = is_string($submittedJson) ? json_decode($submittedJson, true) : null;
        if (!is_array($submittedItems) || count($submittedItems) > 50) {
            $error = 'Add no more than 50 contact items.';
            $items = [];
        } else {
            $items = [];
            foreach ($submittedItems as $submittedItem) {
                if (!is_array($submittedItem)) {
                    $error = 'One of the contact rows is invalid.';
                    break;
                }

                $type = is_string($submittedItem['type'] ?? null) ? $submittedItem['type'] : '';
                $value = is_string($submittedItem['value'] ?? null) ? trim($submittedItem['value']) : '';
                $platform = is_string($submittedItem['platform'] ?? null) ? $submittedItem['platform'] : '';
                if ($value === '') {
                    continue;
                }

                if ($type === 'address') {
                    if (mb_strlen($value) > 500) {
                        $error = 'Each address must be 500 characters or fewer.';
                        break;
                    }
                    $items[] = ['type' => 'address', 'value' => $value];
                } elseif ($type === 'phone') {
                    if (mb_strlen($value) > 40 || !preg_match('/^[0-9+().\-\s]+$/', $value)) {
                        $error = 'Phone numbers may contain digits, spaces, and + ( ) . - only, up to 40 characters.';
                        break;
                    }
                    $items[] = ['type' => 'phone', 'value' => $value];
                } elseif ($type === 'social') {
                    $scheme = strtolower((string) parse_url($value, PHP_URL_SCHEME));
                    if (!isset($platforms[$platform]) || mb_strlen($value) > 255 || !filter_var($value, FILTER_VALIDATE_URL)
                        || !in_array($scheme, ['http', 'https'], true)) {
                        $error = 'Choose a social platform and enter a valid HTTP or HTTPS profile URL.';
                        break;
                    }
                    $items[] = ['type' => 'social', 'platform' => $platform, 'value' => $value];
                } else {
                    $error = 'Choose Address, Phone, or Social for every completed row.';
                    break;
                }
            }
        }

        if (!$error) {
            $contactItemsJson = json_encode($items, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
            if ($contactItemsJson === false) {
                $error = 'Contact details could not be encoded. Please check the entered text.';
            } else {
                $stmt = $conn->prepare('UPDATE site_settings SET contact_items = ? WHERE id = 1');
                $stmt->bind_param('s', $contactItemsJson);
                $stmt->execute();
                $stmt->close();
                $_SESSION['contact_items_notice'] = 'Contact details saved.';
                header('Location: contact_social.php');
                exit;
            }
        }

    }
}

$iconByPlatform = [
    'address' => 'fas fa-map-marker-alt',
    'phone' => 'fas fa-phone',
    'facebook' => 'fab fa-facebook-f',
    'instagram' => 'fab fa-instagram',
    'x' => 'fab fa-x-twitter',
    'youtube' => 'fab fa-youtube',
    'tiktok' => 'fab fa-tiktok',
    'linkedin' => 'fab fa-linkedin-in',
    'whatsapp' => 'fab fa-whatsapp',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact & Social - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="dashboard-container bg-slate-950 text-white">
    <div class="admin-wrapper flex h-screen overflow-hidden">
        <?php include 'sidebar.php'; ?>
        <div id="sidebarOverlay" class="fixed inset-0 z-40 hidden bg-black/50 backdrop-blur-sm md:hidden"></div>
        <div class="flex h-full min-w-0 flex-1 flex-col overflow-hidden">
            <header class="z-30 flex h-20 items-center justify-between border-b border-slate-700 bg-slate-900/50 px-6 backdrop-blur-md">
                <div class="flex items-center space-x-4">
                    <button id="toggleSidebar" class="hidden text-gray-400 hover:text-white focus:outline-none md:block" aria-label="Toggle sidebar">
                        <i class="fas fa-bars text-xl" aria-hidden="true"></i>
                    </button>
                    <button id="mobileToggle" class="text-gray-400 hover:text-white focus:outline-none md:hidden" aria-label="Open sidebar">
                        <i class="fas fa-bars text-xl" aria-hidden="true"></i>
                    </button>
                    <h1 class="text-xl font-bold">Contact & Social</h1>
                </div>
                <a href="../index.php" target="_blank" class="rounded-lg border border-slate-700 px-4 py-2 text-sm text-slate-300 hover:bg-slate-800">
                    <i class="fas fa-external-link-alt mr-2" aria-hidden="true"></i>View site
                </a>
            </header>
            <main class="min-w-0 flex-1 overflow-y-auto bg-slate-900 p-6 pb-24">
                <div class="mx-auto max-w-4xl">

                <?php if ($notice): ?>
                    <div class="mb-5 rounded-lg border border-green-500/30 bg-green-500/10 p-4 text-sm text-green-300" role="status"><?php echo htmlspecialchars($notice); ?></div>
                <?php endif; ?>
                <?php if ($error): ?>
                    <div class="mb-5 rounded-lg border border-red-500/30 bg-red-500/10 p-4 text-sm text-red-300" role="alert"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <form id="contact-items-form" method="post" class="space-y-6" autocomplete="off">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['contact_items_csrf'], ENT_QUOTES, 'UTF-8'); ?>">
                    <input id="contact-items-json" type="hidden" name="contact_items_json" value="">
                    <div class="flex flex-wrap items-end justify-between gap-4">
                        <div>
                            <h2 class="text-lg font-semibold">Public contact details</h2>
                            <p class="mt-1 text-sm text-slate-400">Items are grouped by category. Add, edit, or remove entries individually; changes save immediately.</p>
                        </div>
                        <button id="add-contact-item" type="button" class="rounded-md bg-slate-700 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-600">
                            <i class="fas fa-plus mr-2" aria-hidden="true"></i>Add item
                        </button>
                    </div>

                    <div class="space-y-6">
                        <?php foreach (['address' => 'Addresses', 'phone' => 'Phone numbers', 'social' => 'Social media'] as $type => $label): ?>
                            <details class="group border-b border-slate-700 pb-4">
                                <summary class="flex cursor-pointer list-none items-center justify-between gap-4 rounded-md py-2 font-semibold text-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-500">
                                    <span><?php echo $label; ?></span>
                                    <span class="flex items-center gap-3 text-sm text-slate-400">
                                        <span data-category-count="<?php echo $type; ?>"></span>
                                        <i class="fas fa-chevron-down text-xs transition-transform group-open:rotate-180" aria-hidden="true"></i>
                                    </span>
                                </summary>
                                <div class="space-y-2 pt-2" data-category-list="<?php echo $type; ?>"></div>
                            </details>
                        <?php endforeach; ?>
                    </div>

                </form>

                <div id="contact-item-modal" class="fixed inset-0 z-[80] hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="contact-item-modal-title">
                    <button id="contact-item-backdrop" type="button" class="absolute inset-0 bg-black/75 backdrop-blur-sm" aria-label="Close item editor"></button>
                    <form id="contact-item-editor" class="relative z-10 w-full max-w-lg space-y-5 rounded-xl border border-slate-700 bg-slate-900 p-6 shadow-2xl">
                        <div class="flex items-center justify-between gap-4">
                            <h2 id="contact-item-modal-title" class="text-xl font-bold">Add contact item</h2>
                            <button id="contact-item-close" type="button" aria-label="Close item editor" class="flex h-9 w-9 items-center justify-center rounded-md text-slate-400 hover:bg-slate-800 hover:text-white">
                                <i class="fas fa-times" aria-hidden="true"></i>
                            </button>
                        </div>
                        <input id="contact-item-index" type="hidden" value="-1">
                        <label class="block text-sm font-medium text-slate-200" for="contact-item-type">
                            Category
                            <select id="contact-item-type" class="mt-2 w-full rounded-md border border-slate-600 bg-slate-950 px-3 py-2.5 text-white">
                                <option value="address">Address</option>
                                <option value="phone">Phone</option>
                                <option value="social">Social media</option>
                            </select>
                        </label>
                        <label id="contact-platform-field" class="hidden text-sm font-medium text-slate-200" for="contact-item-platform">
                            Social platform
                            <select id="contact-item-platform" class="mt-2 w-full rounded-md border border-slate-600 bg-slate-950 px-3 py-2.5 text-white">
                                <option value="">Choose a platform</option>
                                <?php foreach ($platforms as $platformKey => $platformLabel): ?>
                                    <option value="<?php echo htmlspecialchars($platformKey, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($platformLabel, ENT_QUOTES, 'UTF-8'); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                        <label class="block text-sm font-medium text-slate-200" for="contact-item-value">
                            <span id="contact-item-value-label">Address</span>
                            <span class="mt-2 flex items-center gap-3 rounded-md border border-slate-600 bg-slate-950 px-3">
                                <i id="contact-item-icon" class="fas fa-map-marker-alt w-5 text-center text-amber-500" aria-hidden="true"></i>
                                <input id="contact-item-value" type="text" required maxlength="500" class="min-w-0 flex-1 bg-transparent py-3 text-white focus:outline-none" placeholder="Enter address">
                            </span>
                        </label>
                        <div class="flex justify-end gap-3 border-t border-slate-700 pt-4">
                            <button id="contact-item-cancel" type="button" class="rounded-md px-4 py-2 text-sm text-slate-300 hover:bg-slate-800">Cancel</button>
                            <button type="submit" class="rounded-md bg-amber-500 px-4 py-2 text-sm font-semibold text-slate-950 hover:bg-amber-400">Save item</button>
                        </div>
                    </form>
                </div>
                </div>
            </main>
        </div>
    </div>
    <script>
        const contactItems = <?php echo json_encode(array_values($items), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE); ?>;
        const contactItemsForm = document.getElementById('contact-items-form');
        const contactItemsJson = document.getElementById('contact-items-json');
        const addContactItem = document.getElementById('add-contact-item');
        const itemModal = document.getElementById('contact-item-modal');
        const itemEditor = document.getElementById('contact-item-editor');
        const itemIndex = document.getElementById('contact-item-index');
        const itemType = document.getElementById('contact-item-type');
        const platformField = document.getElementById('contact-platform-field');
        const itemPlatform = document.getElementById('contact-item-platform');
        const itemValue = document.getElementById('contact-item-value');
        const itemValueLabel = document.getElementById('contact-item-value-label');
        const itemIcon = document.getElementById('contact-item-icon');
        const itemModalTitle = document.getElementById('contact-item-modal-title');
        const closeButtons = [
            document.getElementById('contact-item-backdrop'),
            document.getElementById('contact-item-close'),
            document.getElementById('contact-item-cancel')
        ];
        const platformLabels = <?php echo json_encode($platforms, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;
        const iconByPlatform = <?php echo json_encode($iconByPlatform, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;

        const categoryLists = {
            address: document.querySelector('[data-category-list="address"]'),
            phone: document.querySelector('[data-category-list="phone"]'),
            social: document.querySelector('[data-category-list="social"]')
        };

        function createContactRow(item, index) {
            const row = document.createElement('article');
            row.className = 'flex flex-wrap items-center justify-between gap-4 rounded-lg border border-slate-700 bg-slate-950/60 p-4';

            const info = document.createElement('div');
            info.className = 'flex min-w-0 items-center gap-3';
            const icon = document.createElement('i');
            const iconKey = item.type === 'social' ? item.platform : item.type;
            icon.className = `${iconByPlatform[iconKey] || 'fas fa-address-card'} w-5 flex-shrink-0 text-center text-amber-500`;
            icon.setAttribute('aria-hidden', 'true');

            const text = document.createElement('div');
            text.className = 'min-w-0';
            const label = document.createElement('p');
            label.className = 'text-xs font-semibold uppercase text-slate-500';
            label.textContent = item.type === 'social' ? (platformLabels[item.platform] || 'Social') : (item.type === 'phone' ? 'Phone' : 'Address');
            const value = document.createElement('p');
            value.className = 'mt-1 break-all text-sm text-slate-200';
            value.textContent = item.value;
            text.append(label, value);
            info.append(icon, text);

            const actions = document.createElement('div');
            actions.className = 'flex items-center gap-2';
            const editButton = document.createElement('button');
            editButton.type = 'button';
            editButton.className = 'flex h-9 w-9 items-center justify-center rounded-md text-slate-300 hover:bg-slate-800 hover:text-white';
            editButton.setAttribute('aria-label', `Edit ${label.textContent.toLowerCase()}`);
            editButton.title = 'Edit';
            editButton.innerHTML = '<i class="fas fa-pen" aria-hidden="true"></i>';
            editButton.addEventListener('click', () => openItemEditor(index));

            const deleteButton = document.createElement('button');
            deleteButton.type = 'button';
            deleteButton.className = 'flex h-9 w-9 items-center justify-center rounded-md text-red-400 hover:bg-red-500/10 hover:text-red-300';
            deleteButton.setAttribute('aria-label', `Delete ${label.textContent.toLowerCase()}`);
            deleteButton.title = 'Delete';
            deleteButton.innerHTML = '<i class="fas fa-trash" aria-hidden="true"></i>';
            deleteButton.addEventListener('click', () => {
                if (!window.confirm(`Remove this ${label.textContent.toLowerCase()}?`)) return;
                contactItems.splice(index, 1);
                submitContactItems();
            });
            actions.append(editButton, deleteButton);
            row.append(info, actions);
            return row;
        }

        function renderContactItems() {
            for (const [type, list] of Object.entries(categoryLists)) {
                list.replaceChildren();
                const entries = contactItems
                    .map((item, index) => ({ item, index }))
                    .filter(({ item }) => item.type === type);
                const count = document.querySelector(`[data-category-count="${type}"]`);
                const countLabel = type === 'address'
                    ? (entries.length === 1 ? 'address' : 'addresses')
                    : type === 'phone'
                        ? (entries.length === 1 ? 'phone' : 'phones')
                        : (entries.length === 1 ? 'social profile' : 'social profiles');
                count.textContent = `${entries.length} ${countLabel}`;

                if (entries.length === 0) {
                    const empty = document.createElement('p');
                    empty.className = 'rounded-md bg-slate-950/40 px-4 py-3 text-sm text-slate-500';
                    empty.textContent = `No ${type === 'social' ? 'social profiles' : `${type}s`} added.`;
                    list.appendChild(empty);
                    continue;
                }

                entries.forEach(({ item, index }) => list.appendChild(createContactRow(item, index)));
            }
        }

        function updateEditorFields() {
            const isSocial = itemType.value === 'social';
            platformField.classList.toggle('hidden', !isSocial);
            itemPlatform.required = isSocial;
            itemValue.type = isSocial ? 'url' : 'text';
            itemValue.maxLength = isSocial ? 255 : (itemType.value === 'phone' ? 40 : 500);
            itemValueLabel.textContent = isSocial ? 'Profile URL' : (itemType.value === 'phone' ? 'Phone number' : 'Address');
            itemValue.placeholder = isSocial ? 'https://profile-url' : (itemType.value === 'phone' ? '+1 555 123 4567' : 'Enter address');
            const iconKey = isSocial ? itemPlatform.value : itemType.value;
            itemIcon.className = `${iconByPlatform[iconKey] || 'fas fa-address-card'} w-5 text-center text-amber-500`;
        }

        function openItemEditor(index = -1) {
            const item = index >= 0 ? contactItems[index] : null;
            itemIndex.value = index;
            itemModalTitle.textContent = item ? 'Edit contact item' : 'Add contact item';
            itemType.value = item?.type || 'address';
            itemPlatform.value = item?.platform || '';
            itemValue.value = item?.value || '';
            updateEditorFields();
            itemModal.classList.remove('hidden');
            itemModal.classList.add('flex');
            document.body.style.overflow = 'hidden';
            itemValue.focus();
        }

        function closeItemEditor() {
            itemModal.classList.add('hidden');
            itemModal.classList.remove('flex');
            document.body.style.overflow = '';
            addContactItem.focus();
        }

        function submitContactItems() {
            contactItemsJson.value = JSON.stringify(contactItems);
            contactItemsForm.requestSubmit();
        }

        addContactItem.addEventListener('click', () => openItemEditor());
        itemType.addEventListener('change', updateEditorFields);
        itemPlatform.addEventListener('change', updateEditorFields);
        closeButtons.forEach(button => button.addEventListener('click', closeItemEditor));
        document.addEventListener('keydown', event => {
            if (event.key === 'Escape' && !itemModal.classList.contains('hidden')) closeItemEditor();
        });

        itemEditor.addEventListener('submit', event => {
            event.preventDefault();
            if (!itemEditor.reportValidity()) return;
            if (itemIndex.value === '-1' && contactItems.length >= 50) {
                window.alert('You can add up to 50 contact items.');
                return;
            }

            const type = itemType.value;
            const item = { type, value: itemValue.value.trim() };
            if (type === 'social') item.platform = itemPlatform.value;
            const index = Number(itemIndex.value);
            if (index >= 0) contactItems[index] = item;
            else contactItems.push(item);

            closeItemEditor();
            submitContactItems();
        });

        contactItemsForm.addEventListener('submit', () => {
            contactItemsJson.value = JSON.stringify(contactItems);
        });

        renderContactItems();
    </script>
</body>
</html>
