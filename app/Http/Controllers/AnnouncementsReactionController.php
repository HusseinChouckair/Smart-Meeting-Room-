<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AnnouncementsReaction;
use App\Models\User;
use App\Models\Announcement;
use Illuminate\Support\Facades\Log;
use Exception;

class AnnouncementsReactionController extends Controller
{
    public function react(Request $request)
    {
        try {
            // Log everything for debugging
            Log::info('=== REACTION REQUEST START ===');
            Log::info('Request method: ' . $request->method());
            Log::info('Request URL: ' . $request->url());
            Log::info('Request data: ', $request->all());

            // Simple validation
            $announcementId = $request->input('announcement_id');
            $userId = $request->input('user_id');
            $reactionType = $request->input('reaction_type');

            // Check if all required fields exist
            if (!$announcementId) {
                Log::error('Missing announcement_id');
                return response()->json(['error' => 'Missing announcement_id'], 400);
            }

            if (!$userId) {
                Log::error('Missing user_id');
                return response()->json(['error' => 'Missing user_id'], 400);
            }

            if (!$reactionType) {
                Log::error('Missing reaction_type');
                return response()->json(['error' => 'Missing reaction_type'], 400);
            }

            // Convert to integers
            $announcementId = (int) $announcementId;
            $userId = (int) $userId;

            Log::info("Processing reaction: User $userId reacting to announcement $announcementId with $reactionType");

            // Check if announcement exists
            $announcement = Announcement::find($announcementId);
            if (!$announcement) {
                Log::error("Announcement $announcementId not found");
                return response()->json(['error' => 'Announcement not found'], 404);
            }

            // Check if user exists
            $user = User::find($userId);
            if (!$user) {
                Log::error("User $userId not found");
                return response()->json(['error' => 'User not found'], 404);
            }

            // Validate reaction type
            $validReactions = ['like', 'dislike', 'love', 'haha', 'wow', 'sad', 'angry'];
            if (!in_array($reactionType, $validReactions)) {
                Log::error("Invalid reaction type: $reactionType");
                return response()->json(['error' => 'Invalid reaction type'], 400);
            }

            // Check if user already has a reaction on this announcement
            $existingReaction = AnnouncementsReaction::where('announcement_id', $announcementId)
                ->where('user_id', $userId)
                ->first();

            Log::info('Existing reaction: ', $existingReaction ? $existingReaction->toArray() : ['none']);

            if ($existingReaction) {
                if ($existingReaction->reaction_type === $reactionType) {
                    // Same reaction - remove it
                    $existingReaction->delete();
                    Log::info('Reaction removed successfully');
                    
                    return response()->json([
                        'success' => true,
                        'status' => 'removed',
                        'message' => 'Reaction removed successfully'
                    ]);
                } else {
                    // Different reaction - update it
                    $existingReaction->reaction_type = $reactionType;
                    $existingReaction->save();
                    
                    Log::info('Reaction updated successfully: ', $existingReaction->toArray());
                    
                    return response()->json([
                        'success' => true,
                        'status' => 'updated',
                        'reaction' => $existingReaction,
                        'message' => 'Reaction updated successfully'
                    ]);
                }
            }

            // No existing reaction - create new one
            $newReaction = new AnnouncementsReaction();
            $newReaction->announcement_id = $announcementId;
            $newReaction->user_id = $userId;
            $newReaction->reaction_type = $reactionType;
            $newReaction->save();

            Log::info('New reaction created successfully: ', $newReaction->toArray());

            return response()->json([
                'success' => true,
                'status' => 'created',
                'reaction' => $newReaction,
                'message' => 'Reaction created successfully'
            ]);

        } catch (Exception $e) {
            Log::error('=== REACTION ERROR ===');
            Log::error('Error message: ' . $e->getMessage());
            Log::error('Error file: ' . $e->getFile());
            Log::error('Error line: ' . $e->getLine());
            Log::error('Stack trace: ' . $e->getTraceAsString());

            return response()->json([
                'success' => false,
                'error' => 'Server error occurred',
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => basename($e->getFile())
            ], 500);
        }
    }

    public function reactionUsers($announcement_id, $reaction_type)
    {
        try {
            Log::info("Getting users for announcement $announcement_id with reaction $reaction_type");

            $reactions = AnnouncementsReaction::where('announcement_id', $announcement_id)
                ->where('reaction_type', $reaction_type)
                ->with('user')
                ->get();

            $users = [];
            foreach ($reactions as $reaction) {
                $users[] = [
                    'user_id' => $reaction->user_id,
                    'name' => $reaction->user ? $reaction->user->name : 'Unknown User'
                ];
            }

            Log::info("Found " . count($users) . " users with reaction $reaction_type");

            return response()->json($users);

        } catch (Exception $e) {
            Log::error('Error in reactionUsers: ' . $e->getMessage());
            
            return response()->json([
                'error' => 'Error fetching reaction users',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function testReact(Request $request)
    {
        Log::info('=== TEST REACT CALLED ===');
        Log::info('Request data: ', $request->all());
        
        return response()->json([
            'success' => true,
            'message' => 'Test endpoint working perfectly!',
            'received_data' => $request->all(),
            'timestamp' => now(),
            'controller' => 'AnnouncementsReactionController is working!'
        ]);
    }
}