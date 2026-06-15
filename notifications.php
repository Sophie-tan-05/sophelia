<?php
/**
 * File        : notifications.php
 * Description : In-app notifications page. Displays all notifications for
 *               the logged-in user (order confirmations, reward points,
 *               welcome messages, and system alerts). Automatically marks
 *               all notifications as read when this page is visited.
 * Author      : Tan Wei Ting (23094709)
 * Subject     : WEB2202 WEB PROGRAMMING
 * Date        : February 2026
 */

session_start();
require_once 'db.php';
require_once 'session_check.php';
require_once 'notif.php';

// Only logged-in users can view notifications
requireLogin();
checkSessionTimeout();

$pageTitle = "Notifications";
$userId    = $_SESSION['user_id'];

// Fetch all notifications before marking as read
$notifications = getNotifications($userId, 50);

// Mark all as read now that the user has visited this page
markAllRead($userId);
?>
<?php include 'header.php'; ?>

<style>
/* ══════════════════════════════════════
   NOTIFICATIONS PAGE STYLES
══════════════════════════════════════ */

.notif-hero {
    background: linear-gradient(135deg, #fef1f5 0%, #fce8f0 50%, #f5cede 100%);
    padding: 60px 40px;
    text-align: center;
    border-bottom: 1px solid var(--rose);
}
.notif-hero-tag {
    display: block;
    font-size: 0.68rem;
    letter-spacing: 0.3em;
    text-transform: uppercase;
    color: var(--dusty-rose);
    margin-bottom: 10px;
}
.notif-hero h1 {
    font-family: 'Playfair Display', serif;
    font-size: clamp(1.8rem, 3.5vw, 2.8rem);
    color: var(--text-dark);
    font-weight: 400;
    margin-bottom: 8px;
}
.notif-hero p {
    font-family: 'Cormorant Garamond', serif;
    font-size: 1.05rem;
    color: var(--text-mid);
}

/* MAIN SECTION */
.notif-section {
    padding: 60px 40px 100px;
    background: var(--blush);
}
.notif-inner {
    max-width: 720px;
    margin: 0 auto;
}

/* BACK LINK */
.notif-back {
    display: inline-block;
    font-size: 0.66rem;
    letter-spacing: 0.16em;
    text-transform: uppercase;
    color: var(--text-mid);
    text-decoration: none;
    margin-bottom: 28px;
    transition: color 0.2s;
}
.notif-back:hover { color: var(--deep-rose); }

/* NOTIFICATION ITEMS */
.notif-list { display: flex; flex-direction: column; gap: 12px; }

.notif-item {
    display: flex;
    gap: 16px;
    align-items: flex-start;
    background: var(--cream);
    border: 1px solid var(--rose);
    padding: 18px 20px;
    transition: border-color 0.2s;
}
.notif-item.unread {
    border-left: 3px solid var(--dusty-rose);
    background: #fff;
}
.notif-icon {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: var(--petal);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.notif-body { flex: 1; min-width: 0; }
.notif-message {
    font-family: 'Cormorant Garamond', serif;
    font-size: 1rem;
    color: var(--text-dark);
    line-height: 1.5;
    margin-bottom: 5px;
}
.notif-meta {
    font-size: 0.65rem;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: var(--text-light);
}
.notif-unread-dot {
    width: 8px;
    height: 8px;
    background: var(--dusty-rose);
    border-radius: 50%;
    flex-shrink: 0;
    margin-top: 6px;
}

/* EMPTY STATE */
.notif-empty {
    background: var(--cream);
    border: 1px solid var(--rose);
    padding: 70px 30px;
    text-align: center;
}
.notif-empty-icon {
    width: 64px;
    height: 64px;
    background: var(--petal);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
}
.notif-empty h3 {
    font-family: 'Playfair Display', serif;
    font-size: 1.3rem;
    color: var(--text-dark);
    font-weight: 400;
    margin-bottom: 10px;
}
.notif-empty p {
    font-family: 'Cormorant Garamond', serif;
    font-size: 1rem;
    color: var(--text-mid);
}

/* COUNT HEADER */
.notif-count-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}
.notif-count-label {
    font-size: 0.68rem;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    color: var(--text-mid);
}

@media (max-width: 600px) {
    .notif-section { padding: 40px 20px 60px; }
    .notif-hero { padding: 40px 20px; }
    .notif-item { padding: 14px 16px; }
}
</style>

<!-- HERO -->
<div class="notif-hero">
    <span class="notif-hero-tag">My Account</span>
    <h1>Notifications</h1>
    <p>Your latest updates from Sophielia Aura.</p>
</div>

<!-- NOTIFICATIONS -->
<section class="notif-section">
    <div class="notif-inner">

        <a href="dashboard.php" class="notif-back">&#8592; Back to Dashboard</a>

        <?php if (empty($notifications)): ?>
        <!-- EMPTY STATE -->
        <div class="notif-empty">
            <div class="notif-empty-icon">
                <svg width="26" height="26" fill="none" stroke="#b8607a" stroke-width="1.5" viewBox="0 0 24 24">
                    <path d="M18 8A6 6 0 006 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                    <path d="M13.73 21a2 2 0 01-3.46 0"/>
                </svg>
            </div>
            <h3>No notifications yet</h3>
            <p>When you place an order or earn reward points, you'll see updates here.</p>
        </div>

        <?php else: ?>

        <!-- NOTIFICATION LIST -->
        <div class="notif-count-bar">
            <span class="notif-count-label"><?= count($notifications) ?> notification<?= count($notifications) > 1 ? 's' : '' ?></span>
        </div>

        <div class="notif-list">
            <?php foreach ($notifications as $notif):
                $isUnread = !$notif['is_read'];

                // Choose icon SVG path based on notification type
                switch ($notif['type']) {
                    case 'order':
                        $iconPath = '<path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/>';
                        break;
                    case 'points':
                        $iconPath = '<polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>';
                        break;
                    case 'welcome':
                        $iconPath = '<path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/>';
                        break;
                    default:
                        $iconPath = '<circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>';
                }

                // Format the timestamp nicely
                $ts      = strtotime($notif['created_at']);
                $timeAgo = '';
                $diff    = time() - $ts;
                if ($diff < 60)          $timeAgo = 'Just now';
                elseif ($diff < 3600)    $timeAgo = floor($diff/60) . ' min ago';
                elseif ($diff < 86400)   $timeAgo = floor($diff/3600) . ' hr ago';
                elseif ($diff < 604800)  $timeAgo = floor($diff/86400) . ' day' . (floor($diff/86400)>1?'s':'') . ' ago';
                else                     $timeAgo = date('d M Y', $ts);
            ?>
            <div class="notif-item <?= $isUnread ? 'unread' : '' ?>">
                <div class="notif-icon">
                    <svg width="18" height="18" fill="none" stroke="#b8607a" stroke-width="1.5" viewBox="0 0 24 24">
                        <?= $iconPath ?>
                    </svg>
                </div>
                <div class="notif-body">
                    <div class="notif-message"><?= htmlspecialchars($notif['message']) ?></div>
                    <div class="notif-meta"><?= $timeAgo ?></div>
                </div>
                <?php if ($isUnread): ?>
                <div class="notif-unread-dot" title="Unread"></div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>

        <?php endif; ?>

    </div>
</section>

<?php include 'footer.php'; ?>
