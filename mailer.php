<?php
/**
 * File        : mailer.php
 * Description : Email helper functions. Uses PHP's built-in mail() function
 *               to send transactional emails to users (welcome email on
 *               registration, order confirmation after checkout).
 *               To enable actual email delivery in XAMPP, configure the
 *               sendmail_path or SMTP settings in your php.ini file.
 * Author      : Tan Wei Ting (23094709)
 * Subject     : WEB2202 WEB PROGRAMMING
 * Date        : February 2026
 */

// ─────────────────────────────────────────────────────────
// FUNCTION: sendWelcomeEmail
// Sends a welcome email to a newly registered user.
// Parameters:
//   $toEmail  — recipient email address
//   $toName   — recipient's full name
// Returns: true if mail() accepted the message, false otherwise
// ─────────────────────────────────────────────────────────
function sendWelcomeEmail(string $toEmail, string $toName): bool
{
    $subject = "Welcome to Sophielia Aura!";

    // Build plain-text email body
    $body  = "Dear " . $toName . ",\n\n";
    $body .= "Welcome to Sophielia Aura — your curated fashion destination!\n\n";
    $body .= "Your account has been created successfully. You can now log in\n";
    $body .= "and start exploring our Aura Collection.\n\n";
    $body .= "As a member, you earn 1 reward point for every RM 1 spent.\n";
    $body .= "100 points = RM 5 in savings!\n\n";
    $body .= "────────────────────────────\n";
    $body .= "Get started: http://localhost/sophelia/login.php\n";
    $body .= "────────────────────────────\n\n";
    $body .= "Thank you for joining us.\n";
    $body .= "The Sophielia Team\n";

    // Email headers
    $headers  = "From: Sophielia Aura <noreply@sophielia.com>\r\n";
    $headers .= "Reply-To: noreply@sophielia.com\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion();

    // The @ suppresses errors if mail is not configured (common in local XAMPP)
    return @mail($toEmail, $subject, $body, $headers);
}

// ─────────────────────────────────────────────────────────
// FUNCTION: sendOrderConfirmationEmail
// Sends an order confirmation email after a successful checkout.
// Parameters:
//   $toEmail      — recipient email address
//   $toName       — recipient's full name
//   $orderId      — the new order's database ID
//   $items        — array of ['Product Name' => quantity]
//   $prices       — array of ['Product Name' => unit_price]
//   $orderTotal   — total amount charged (including shipping)
//   $address      — delivery address string
//   $pointsEarned — reward points awarded (0 for guests)
// Returns: true if mail() accepted the message, false otherwise
// ─────────────────────────────────────────────────────────
function sendOrderConfirmationEmail(
    string $toEmail,
    string $toName,
    int    $orderId,
    array  $items,
    array  $prices,
    float  $orderTotal,
    string $address,
    int    $pointsEarned = 0
): bool {
    $subject = "Order Confirmed #" . $orderId . " — Sophielia Aura";

    // Build the list of purchased items
    $itemLines = '';
    foreach ($items as $product => $qty) {
        $lineTotal  = isset($prices[$product]) ? number_format($prices[$product] * $qty, 2) : '—';
        $itemLines .= "  • " . $product . " x" . $qty . "   RM " . $lineTotal . "\n";
    }

    // Build plain-text email body
    $body  = "Dear " . $toName . ",\n\n";
    $body .= "Thank you for shopping with Sophielia Aura!\n";
    $body .= "Your order has been confirmed and is being lovingly prepared.\n\n";
    $body .= "════════════════════════════\n";
    $body .= "  ORDER CONFIRMATION #" . $orderId . "\n";
    $body .= "════════════════════════════\n\n";
    $body .= "Items Ordered:\n";
    $body .= $itemLines . "\n";
    $body .= "Order Total  : RM " . number_format($orderTotal, 2) . "\n";
    $body .= "Deliver To   : " . $address . "\n";

    // Include points info for logged-in users
    if ($pointsEarned > 0) {
        $body .= "\nPoints Earned: " . number_format($pointsEarned) . " reward points added to your account!\n";
    }

    $body .= "\n────────────────────────────\n";
    $body .= "Estimated delivery: 3–5 business days.\n\n";
    $body .= "If you have any questions, please contact us at support@sophielia.com\n\n";
    $body .= "Thank you for choosing Sophielia Aura!\n";
    $body .= "The Sophielia Team\n";

    // Email headers
    $headers  = "From: Sophielia Aura <noreply@sophielia.com>\r\n";
    $headers .= "Reply-To: noreply@sophielia.com\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion();

    return @mail($toEmail, $subject, $body, $headers);
}
