<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Announcement;
use App\Models\AnnouncementsView;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Exception;

class AnnouncementController extends Controller
{
    public function index(Request $request)
    {
        try {
            Log::info('=== ANNOUNCEMENTS INDEX REQUEST ===');
            Log::info('Request params: ', $request->all());

            $userRole = $request->input('role');
            $userId = (int) $request->input('user_id');

            if (!$userRole || !$userId) {
                Log::error('Missing role or user_id');
                return response()->json(['error' => 'Missing role or user_id'], 400);
            }

            Log::info("Getting announcements for user $userId with role $userRole");

            // Start building query
            $query = Announcement::with(['reactions', 'views', 'creator']);

            // Filter by role access with new mixed audiences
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

            // Search filter
            $search = $request->input('search');
            if ($search) {
                $query->where(function($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('content', 'like', "%{$search}%");
                });
                Log::info("Applied search filter: $search");
            }

            // Audience filter
            $audience = $request->input('audience');
            if ($audience) {
                $query->where('target_audience', $audience);
                Log::info("Applied audience filter: $audience");
            }

            // Viewed filter
            $viewed = $request->input('viewed');
            if ($viewed) {
                if ($viewed === 'viewed') {
                    $query->whereHas('views', function($q) use ($userId) {
                        $q->where('user_id', $userId)->where('viewed', 1);
                    });
                } elseif ($viewed === 'unviewed') {
                    $query->whereDoesntHave('views', function($q) use ($userId) {
                        $q->where('user_id', $userId)->where('viewed', 1);
                    });
                }
                Log::info("Applied viewed filter: $viewed");
            }

            // Get announcements
            $announcements = $query->orderBy('created_at', 'desc')->get();

            Log::info("Found " . count($announcements) . " announcements");

            // Process each announcement
            foreach ($announcements as $announcement) {
                // Calculate reaction counts
                $reactionCounts = [
                    'like' => 0,
                    'dislike' => 0,
                    'love' => 0,
                    'haha' => 0,
                    'wow' => 0,
                    'sad' => 0,
                    'angry' => 0,
                ];

                foreach ($announcement->reactions as $reaction) {
                    if (isset($reactionCounts[$reaction->reaction_type])) {
                        $reactionCounts[$reaction->reaction_type]++;
                    }
                }

                $announcement->reaction_counts = $reactionCounts;

                // Check if user has viewed this announcement
                $userView = $announcement->views->where('user_id', $userId)->where('viewed', 1)->first();
                $announcement->user_viewed = $userView ? true : false;

                // Get user's current reaction
                $userReaction = $announcement->reactions->where('user_id', $userId)->first();
                $announcement->user_reaction = $userReaction ? $userReaction->reaction_type : null;

                // Check if current user is the creator
                $announcement->is_creator = ($announcement->created_by == $userId);

                Log::info("Announcement {$announcement->id}: reactions=" . json_encode($reactionCounts) . ", viewed=" . ($announcement->user_viewed ? 'yes' : 'no') . ", user_reaction=" . ($announcement->user_reaction ?? 'none'));
            }

            return response()->json($announcements);

        } catch (Exception $e) {
            Log::error('Error in announcements index: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            
            return response()->json([
                'error' => 'Error fetching announcements',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            Log::info('=== CREATE ANNOUNCEMENT ===');
            Log::info('Request data: ', $request->all());

            $title = $request->input('title');
            $content = $request->input('content');
            $targetAudience = $request->input('target_audience');
            $createdBy = (int) $request->input('created_by');

            // Simple validation
            if (!$title) {
                return response()->json(['error' => 'Title is required'], 400);
            }
            if (!$content) {
                return response()->json(['error' => 'Content is required'], 400);
            }
            if (!$targetAudience) {
                return response()->json(['error' => 'Target audience is required'], 400);
            }
            if (!$createdBy) {
                return response()->json(['error' => 'Created by is required'], 400);
            }

            // Validate target audience with new mixed options
            $validAudiences = [
                'Admin', 'Guest', 'Employee', 'All',
                'Admin+Employee', 'Admin+Guest', 'Employee+Guest'
            ];
            if (!in_array($targetAudience, $validAudiences)) {
                return response()->json(['error' => 'Invalid target audience'], 400);
            }

            // Create announcement
            $announcement = new Announcement();
            $announcement->title = $title;
            $announcement->content = $content;
            $announcement->target_audience = $targetAudience;
            $announcement->created_by = $createdBy;
            $announcement->created_at = now();
            $announcement->save();

            Log::info('Announcement created successfully: ', $announcement->toArray());

            return response()->json($announcement, 201);

        } catch (Exception $e) {
            Log::error('Error creating announcement: ' . $e->getMessage());
            
            return response()->json([
                'error' => 'Error creating announcement',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $announcement = Announcement::with(['reactions', 'views', 'creator'])->find($id);
            
            if (!$announcement) {
                return response()->json(['error' => 'Announcement not found'], 404);
            }

            return response()->json($announcement);

        } catch (Exception $e) {
            Log::error('Error fetching announcement: ' . $e->getMessage());
            
            return response()->json([
                'error' => 'Error fetching announcement',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function getUnviewedCount(Request $request)
    {
        try {
            Log::info('=== GET UNVIEWED COUNT ===');
            Log::info('Request params: ', $request->all());

            $userRole = $request->input('role');
            $userId = (int) $request->input('user_id');

            if (!$userRole || !$userId) {
                Log::error('Missing role or user_id for unviewed count');
                return response()->json(['error' => 'Missing role or user_id'], 400);
            }

            $query = Announcement::query();

            // Filter by role access with new mixed audiences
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

            // Count unviewed announcements
            $unviewedCount = $query->whereDoesntHave('views', function($q) use ($userId) {
                $q->where('user_id', $userId)->where('viewed', 1);
            })->count();

            Log::info("Unviewed count for user $userId: $unviewedCount");

            return response()->json(['unviewed_count' => $unviewedCount]);

        } catch (Exception $e) {
            Log::error('Error getting unviewed count: ' . $e->getMessage());
            
            return response()->json([
                'error' => 'Error getting unviewed count',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function getViewers(Request $request, $id)
    {
        try {
            Log::info("Getting viewers for announcement $id");

            $announcement = Announcement::find($id);
            if (!$announcement) {
                return response()->json(['error' => 'Announcement not found'], 404);
            }

            // Get target audience users
            $targetAudience = $announcement->target_audience;
            $userQuery = User::query();

            if ($targetAudience === 'All') {
                // All users
            } elseif (strpos($targetAudience, '+') !== false) {
                // Mixed audience
                $roles = explode('+', $targetAudience);
                $userQuery->whereIn('role', $roles);
            } else {
                // Single role
                $userQuery->where('role', $targetAudience);
            }

            $targetUsers = $userQuery->get();

            // Get who has viewed
            $viewers = AnnouncementsView::where('announcement_id', $id)
                ->where('viewed', 1)
                ->with('user')
                ->get();

            $viewedUserIds = $viewers->pluck('user_id')->toArray();

            $result = [
                'total_target_users' => $targetUsers->count(),
                'total_viewed' => count($viewedUserIds),
                'viewers' => [],
                'non_viewers' => []
            ];

            foreach ($targetUsers as $user) {
                $userData = [
                    'id' => $user->id,
                    'name' => $user->name,
                    'role' => $user->role
                ];

                if (in_array($user->id, $viewedUserIds)) {
                    $result['viewers'][] = $userData;
                } else {
                    $result['non_viewers'][] = $userData;
                }
            }

            return response()->json($result);

        } catch (Exception $e) {
            Log::error('Error getting viewers: ' . $e->getMessage());
            
            return response()->json([
                'error' => 'Error getting viewers',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}