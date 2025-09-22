<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AnnouncementsView;
use App\Models\Announcement;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Exception;

class AnnouncementsViewController extends Controller
{
    public function markViewed(Request $request)
    {
        try {
            Log::info('=== MARK VIEWED REQUEST ===');
            Log::info('Request data: ', $request->all());

            $announcementId = (int) $request->input('announcement_id');
            $userId = (int) $request->input('user_id');

            if (!$announcementId) {
                return response()->json(['error' => 'Missing announcement_id'], 400);
            }

            if (!$userId) {
                return response()->json(['error' => 'Missing user_id'], 400);
            }

            // Check if announcement exists
            $announcement = Announcement::find($announcementId);
            if (!$announcement) {
                return response()->json(['error' => 'Announcement not found'], 404);
            }

            // Check if user exists
            $user = User::find($userId);
            if (!$user) {
                return response()->json(['error' => 'User not found'], 404);
            }

            Log::info("Marking announcement $announcementId as viewed by user $userId");

            // Check if view record already exists
            $existingView = AnnouncementsView::where('announcement_id', $announcementId)
                ->where('user_id', $userId)
                ->first();

            if ($existingView) {
                // Update existing record
                $existingView->viewed = 1;
                $existingView->save();
                Log::info('Updated existing view record');
            } else {
                // Create new view record
                $newView = new AnnouncementsView();
                $newView->announcement_id = $announcementId;
                $newView->user_id = $userId;
                $newView->viewed = 1;
                $newView->save();
                Log::info('Created new view record');
            }

            return response()->json([
                'success' => true,
                'message' => 'Marked as viewed successfully'
            ]);

        } catch (Exception $e) {
            Log::error('Error marking as viewed: ' . $e->getMessage());
            
            return response()->json([
                'error' => 'Error marking as viewed',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function markAllViewed(Request $request)
    {
        try {
            Log::info('=== MARK ALL VIEWED REQUEST ===');
            Log::info('Request data: ', $request->all());

            $userId = (int) $request->input('user_id');
            $userRole = $request->input('role');

            if (!$userId) {
                return response()->json(['error' => 'Missing user_id'], 400);
            }

            if (!$userRole) {
                return response()->json(['error' => 'Missing role'], 400);
            }

            // Check if user exists
            $user = User::find($userId);
            if (!$user) {
                return response()->json(['error' => 'User not found'], 404);
            }

            Log::info("Marking all announcements as viewed for user $userId with role $userRole");

            // Get all announcements the user can see (same logic as in AnnouncementController)
            $query = Announcement::query();
            
            if ($userRole !== 'Admin') {
                $query->where(function($q) use ($userRole) {
                    $q->where('target_audience', $userRole)
                      ->orWhere('target_audience', 'All')
                      ->orWhere('target_audience', 'like', "%{$userRole}%");
                });
            } else {
                // For admins, show all announcements they created OR announcements targeting admins
                $query->where(function($q) use ($userId) {
                    $q->where('created_by', $userId)
                      ->orWhere('target_audience', 'Admin')
                      ->orWhere('target_audience', 'All')
                      ->orWhere('target_audience', 'like', '%Admin%');
                });
            }

            $announcementIds = $query->pluck('id')->toArray();
            Log::info('Found ' . count($announcementIds) . ' accessible announcements: ' . implode(', ', $announcementIds));

            // Mark all accessible announcements as viewed
            $markedCount = 0;
            foreach ($announcementIds as $announcementId) {
                $existingView = AnnouncementsView::where('announcement_id', $announcementId)
                    ->where('user_id', $userId)
                    ->first();

                if ($existingView) {
                    if ($existingView->viewed != 1) {
                        $existingView->viewed = 1;
                        $existingView->save();
                        $markedCount++;
                        Log::info("Updated existing view for announcement $announcementId");
                    } else {
                        Log::info("Announcement $announcementId already viewed");
                    }
                } else {
                    $newView = new AnnouncementsView();
                    $newView->announcement_id = $announcementId;
                    $newView->user_id = $userId;
                    $newView->viewed = 1;
                    $newView->save();
                    $markedCount++;
                    Log::info("Created new view for announcement $announcementId");
                }
            }

            Log::info("Marked $markedCount announcements as viewed");

            return response()->json([
                'success' => true,
                'message' => 'All announcements marked as viewed',
                'marked_count' => $markedCount,
                'total_announcements' => count($announcementIds)
            ]);

        } catch (Exception $e) {
            Log::error('Error marking all as viewed: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            
            return response()->json([
                'error' => 'Error marking all as viewed',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}