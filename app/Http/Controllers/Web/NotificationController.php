<?php

namespace App\Http\Controllers\Web;

use App\Contracts\Repositories\NotificationRepositoryInterface;
use App\Http\Controllers\Controller;
use App\Repositories\NotificationSeenRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

/**
 * Customer Web Notification Controller
 * 
 * Manages customer-facing notification functionality in the web interface,
 * including displaying notifications from sellers, marking them as read,
 * and retrieving new notification counts.
 * 
 * This controller provides the notification center functionality for customers
 * to stay informed about seller activities and updates.
 */
class NotificationController extends Controller
{
    /**
     * Controller constructor
     * 
     * Injects required repositories for notification handling:
     * - NotificationRepository: For accessing notification records
     * - NotificationSeenRepository: For tracking read notification status
     *
     * @param NotificationRepositoryInterface $notificationRepo Repository for notification data
     * @param NotificationSeenRepository $notificationSeenRepo Repository for notification seen status
     */
    public function __construct(
        private readonly NotificationRepositoryInterface $notificationRepo,
        private readonly NotificationSeenRepository $notificationSeenRepo,
    ) {}

    /**
     * Display customer notification index page
     * 
     * Retrieves all seller-originated notifications for the authenticated customer
     * and displays them in the customer notification center.
     *
     * @return \Illuminate\Contracts\View\View Customer notifications page
     */
    public function index()
    {
        $notifications = $this->notificationRepo->getListWhere(
            orderBy: ['id' => 'desc'],
            searchValue: null,
            filters: [
                'sent_by_role' => 'seller',
                'sent_to' => auth('customer')->id(), 
                'status' => 1
            ],
        );
        return view('web-views.users-profile.notifications', compact('notifications'));
    }

    /**
     * Mark notification as read for customer
     * 
     * Creates or updates a notification_seen record to track that
     * the customer has viewed the specified notification.
     *
     * @param int $id Notification ID to mark as read
     * @return JsonResponse Success status and message
     */
    public function markAsRead($id): JsonResponse
    {
        $notification = $this->notificationRepo->getFirstWhere(params:['id' => $id, 'sent_by_role' => 'seller']);
        $notificationSeenId = $this->notificationSeenRepo->getFirstWhere(params:['user_id' => auth('customer')->id(), 'notification_id' => $id]);

        if (!$notificationSeenId) {
            // Create new seen record if first time viewing
            $this->notificationSeenRepo->add(data: [
                'seller_id' => $notification->sent_by,
                'user_id' => auth('customer')->id(),
                'notification_id' => $id,
                'created_at' => now(),
            ]);
        } else {
            // Update existing seen record with current timestamp
            $this->notificationSeenRepo->update(id: $notificationSeenId['id'],data: [ 'created_at' => now()]);
        }

        return response()->json([
            'message' => translate('Notification marked as read'),
            'success' => true
        ]);
    }

    /**
     * Check for new customer notifications
     * 
     * Retrieves notifications from sellers that haven't been seen by the customer yet.
     * Used for real-time notification updates and badge counts in the customer interface.
     *
     * @return JsonResponse Count of unseen notifications and notification data
     */
    public function getNewNotification(): JsonResponse
    {
        $sellerId = auth('customer')->user()->id;

        // Get all notifications for this customer from sellers
        $newNotifications = $this->notificationRepo->getListWhereBetween(
            params:[auth('customer')->user()->created_at, now()],
            filters: [
                'sent_by_role' => 'seller',
                'sent_to'=> auth('customer')->id(), 
                'status' => 1
            ],
            relations: 'notificationSeenBy'
        );

        // Count notifications without corresponding seen records
        $unseenCount = 0;
        foreach ($newNotifications as $notification) {
            if (empty($notification->notificationSeenBy)) {
                $unseenCount++;
            }
        }

        return response()->json([
            'unseen_count' => $unseenCount,
            'notification' => $newNotifications,
            'success' => true
        ]);
    }

    /**
     * Mark all notifications as read for customer
     * 
     * Iterates through all unseen notifications and marks them as read
     * by creating notification_seen records for each.
     *
     * @return JsonResponse Success status and message
     */
    public function markAllAsRead(): RedirectResponse
    {
        $customerId = auth('customer')->id();
        $unseenNotifications = $this->notificationRepo->getListWhereBetween(
            params:[auth('customer')->user()->created_at, now()],
            filters: [
                'sent_by_role' => 'seller',
                'sent_to'=> $customerId, 
                'status' => 1
            ],
            relations: 'notificationSeenBy'
        );
        foreach ($unseenNotifications as $notification) {
            if (empty($notification->notificationSeenBy)) {
                $this->notificationSeenRepo->add(data: [
                    'seller_id' => $notification->sent_by,
                    'user_id' => $customerId,
                    'notification_id' => $notification->id,
                    'created_at' => now(),
                ]);
            }
        }
        return back()->with('success', translate('All notifications marked as read'));
    }
}