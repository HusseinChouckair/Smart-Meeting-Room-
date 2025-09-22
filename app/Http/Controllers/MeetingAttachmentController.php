<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MeetingAttachment;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class MeetingAttachmentController extends Controller
{
    /**
     * Upload attachment for a booking
     */
    public function uploadAttachment(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'booking_id' => 'required|integer|exists:bookings,BookingID',
            'file' => 'required|file|max:10240|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png,gif,txt,csv'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $file = $request->file('file');
            
            // Generate unique filename
            $originalName = $file->getClientOriginalName();
            $fileName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $originalName);
            
            // Store file in public disk under meeting_attachments folder
            $filePath = $file->storeAs('meeting_attachments', $fileName, 'public');
            
            if (!$filePath) {
                return response()->json(['message' => 'Failed to store file'], 500);
            }

            // Create database record
            $attachment = MeetingAttachment::create([
                'booking_id' => $request->booking_id,
                'file_name' => $fileName,
                'original_name' => $originalName,
                'file_path' => $filePath,
                'file_size' => $file->getSize(),
                'mime_type' => $file->getMimeType(),
                'uploaded_by' => Auth::id()
            ]);

            return response()->json([
                'message' => 'File uploaded successfully',
                'attachment' => $attachment->load('uploader:id,name')
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to upload file',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get all attachments for a booking
     */
    public function getAttachments($bookingId)
    {
        try {
            // Validate booking exists
            $bookingExists = \App\Models\Booking::where('BookingID', $bookingId)->exists();
            if (!$bookingExists) {
                return response()->json(['message' => 'Booking not found'], 404);
            }

            $attachments = MeetingAttachment::where('booking_id', $bookingId)
                ->with('uploader:id,name,email')
                ->orderBy('created_at', 'desc')
                ->get()
                ->map(function ($attachment) {
                    return [
                        'id' => $attachment->id,
                        'original_name' => $attachment->original_name,
                        'file_name' => $attachment->file_name,
                        'file_size' => $attachment->file_size,
                        'mime_type' => $attachment->mime_type,
                        'uploaded_by' => $attachment->uploader ? [
                            'id' => $attachment->uploader->id,
                            'name' => $attachment->uploader->name,
                            'email' => $attachment->uploader->email
                        ] : null,
                        'uploaded_at' => $attachment->created_at,
                        'download_url' => route('attachment.download', $attachment->id)
                    ];
                });

            return response()->json($attachments);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to fetch attachments',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Download attachment
     */
    public function downloadAttachment($id)
    {
        try {
            $attachment = MeetingAttachment::findOrFail($id);
            
            // Check if file exists in storage
            if (!Storage::disk('public')->exists($attachment->file_path)) {
                return response()->json(['message' => 'File not found on server'], 404);
            }

            // Get the full file path
            $filePath = Storage::disk('public')->path($attachment->file_path);
            
            // Check if file physically exists
            if (!file_exists($filePath)) {
                return response()->json(['message' => 'File not found on disk'], 404);
            }

            // Return file download response
            return response()->download($filePath, $attachment->original_name, [
                'Content-Type' => $attachment->mime_type,
                'Content-Length' => $attachment->file_size
            ]);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['message' => 'Attachment not found'], 404);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to download file',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete attachment
     */
    public function deleteAttachment($id)
    {
        try {
            $attachment = MeetingAttachment::findOrFail($id);
            
            // Check permissions - only admin or uploader can delete
            $user = Auth::user();
            if (!$user || ($user->role !== 'Admin' && $user->id !== $attachment->uploaded_by)) {
                return response()->json(['message' => 'Unauthorized to delete this file'], 403);
            }

            // Delete physical file if exists
            if (Storage::disk('public')->exists($attachment->file_path)) {
                Storage::disk('public')->delete($attachment->file_path);
            }

            // Delete database record
            $attachment->delete();

            return response()->json(['message' => 'Attachment deleted successfully']);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['message' => 'Attachment not found'], 404);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to delete attachment',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get attachment info without downloading
     */
    public function getAttachment($id)
    {
        try {
            $attachment = MeetingAttachment::with('uploader:id,name,email')
                ->findOrFail($id);

            return response()->json([
                'id' => $attachment->id,
                'booking_id' => $attachment->booking_id,
                'original_name' => $attachment->original_name,
                'file_name' => $attachment->file_name,
                'file_size' => $attachment->file_size,
                'mime_type' => $attachment->mime_type,
                'uploaded_by' => $attachment->uploader ? [
                    'id' => $attachment->uploader->id,
                    'name' => $attachment->uploader->name,
                    'email' => $attachment->uploader->email
                ] : null,
                'uploaded_at' => $attachment->created_at,
                'file_exists' => Storage::disk('public')->exists($attachment->file_path)
            ]);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['message' => 'Attachment not found'], 404);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to fetch attachment info',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}