<?php

namespace App\Enums\ViewPaths\Vendor;

/**
 * Notification Enum
 * 
 * Defines URI paths and view templates related to vendor notification functionality.
 * Each constant represents a specific notification action with associated routing
 * and view rendering information.
 * 
 * Constants use a standard structure with:
 * - URI: The endpoint path segment for routing
 * - VIEW: The blade template path for rendering (empty if no view needed)
 */
enum Notification
{
    /**
     * Constants for displaying notification modal in vendor panel
     * Used for showing notifications in a modal overlay
     */
    const INDEX = [
        URI => 'index',
        VIEW => 'vendor-views.partials.notification-modal',
    ];

    /**
     * Constants for marking notifications as read
     * API endpoint with no associated view
     */
    const MARK_AS_READ = [
        URI => 'mark-as-read',
        VIEW => '', // No view required for this action
    ];

    /**
     * Constants for checking/retrieving new notifications
     * API endpoint with no associated view
     */
    const NEW_NOTIFICATION = [
        URI => 'new-notification',
        VIEW => '', // No view required for this action
    ];

    /**
     * Constants for the main notifications index page
     * Displays full notification listing (separate from modal view)
     */
    const _INDEX = [
        URI => 'notifications',
        VIEW => 'vendor-views.notifications.index',
    ];

    const MARK_ALL_AS_READ = [
        URI => 'mark-all-as-read',
        VIEW => '', // No view required for this action
    ];
}