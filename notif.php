<?php
/**
 * File        : notif.php
 * Description : Notification helper functions. Provides functions to create,
 *               retrieve, and manage in-app notifications stored in the
 *               notifications database table.
 *               Include this file wherever notification actions are needed.
 * Author      : Tan Wei Ting (23094709)
 * Subject     : WEB2202 WEB PROGRAMMING
 * Date        : February 2026
 */

require_once 'db.php';

// ─────────────────────────────────────────────────────────
// FUNCTION: addNotification
// Creates a new notification record for a specific user.
// Parameters:
//   $userId  — the ID of the user to notify
//   $type    — category: 'welcome' | 'order' | 'points' | 'system'
//   $message — the notification message text
// ─────────────────────────────────────────────────────────
function addNotification(int $userId, string $type, string $message): void
{
    try {
        getDB()->prepare(
            "INSERT INTO notifications (user_id, type, message) VALUES (?, ?, ?)"
        )->execute([$userId, $type, $message]);
    } catch (Exception $e) {
        // Fail silently — notifications are non-critical and should never
        // crash the main application flow
    }
}

// ─────────────────────────────────────────────────────────
// FUNCTION: getUnreadCount
// Returns the number of unread notifications for a user.
// Used to display the badge count on the notification bell.
// ─────────────────────────────────────────────────────────
function getUnreadCount(int $userId): int
{
    try {
        $stmt = getDB()->prepare(
            "SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0"
        );
        $stmt->execute([$userId]);
        return (int) $stmt->fetchColumn();
    } catch (Exception $e) {
        return 0;
    }
}

// ─────────────────────────────────────────────────────────
// FUNCTION: getNotifications
// Fetches all notifications for a user, newest first.
// Parameters:
//   $userId — the user's ID
//   $limit  — max number of notifications to return (default 50)
// Returns: array of notification rows from the database
// ─────────────────────────────────────────────────────────
function getNotifications(int $userId, int $limit = 50): array
{
    try {
        $stmt = getDB()->prepare(
            "SELECT * FROM notifications WHERE user_id = ?
             ORDER BY created_at DESC LIMIT ?"
        );
        // Bind both params as integers — LIMIT requires PDO::PARAM_INT
        // otherwise PDO passes it as a string and some MySQL versions return
        // an empty result set silently.
        $stmt->bindValue(1, $userId, PDO::PARAM_INT);
        $stmt->bindValue(2, $limit,  PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (Exception $e) {
        return [];
    }
}

// ─────────────────────────────────────────────────────────
// FUNCTION: markAllRead
// Marks all unread notifications as read for a user.
// Called when the user visits the notifications page.
// ─────────────────────────────────────────────────────────
function markAllRead(int $userId): void
{
    try {
        getDB()->prepare(
            "UPDATE notifications SET is_read = 1 WHERE user_id = ? AND is_read = 0"
        )->execute([$userId]);
    } catch (Exception $e) {
        // Fail silently
    }
}
