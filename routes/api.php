<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\MeetingController;
use App\Http\Controllers\AttendeeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MeetingsLogController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\AnnouncementsReactionController;
use App\Http\Controllers\AnnouncementsViewController;

// Public Auth routes
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

// Users
Route::get('/users', [UserController::class, 'readUsers']);
Route::get('/user/{id}', [UserController::class, 'readUser']);
Route::post('/user/new', [UserController::class, 'createUser']);
Route::put('/user/update/{id}', [UserController::class, 'updateUser']);
Route::delete('/user/delete/{id}', [UserController::class, 'deleteUser']);
Route::get('/me', [UserController::class, 'me']);

// Rooms
Route::get('/rooms', [RoomController::class, 'readRooms']);
Route::get('/room/{id}', [RoomController::class, 'readRoom']);
Route::post('/room/new', [RoomController::class, 'createRoom']);
Route::put('/room/update/{id}', [RoomController::class, 'updateRoom']);
Route::delete('/room/delete/{id}', [RoomController::class, 'deleteRoom']);

// Bookings
Route::get('/bookings', [BookingController::class, 'readBookings']);
Route::get('/bookings/pending', [BookingController::class, 'pendingBookings']);
Route::get('/booking/{BookingID}', [BookingController::class, 'readBooking']);
Route::post('/booking/new', [BookingController::class, 'createBooking']);
Route::put('/booking/update/{BookingID}', [BookingController::class, 'updateBooking']);
Route::post('/booking/cancel/{BookingID}', [BookingController::class, 'cancelBooking']);
Route::post('/booking/confirm/{BookingID}', [BookingController::class, 'confirmBooking']);
Route::delete('/booking/delete/{BookingID}', [BookingController::class, 'cancelBooking']); // alias
Route::get('/booking/{bookingID}/attendees', [BookingController::class, 'getBookingAttendees']);

// Meetings
Route::get('/meetings', [MeetingController::class, 'currentMeetings']); // Current & future
Route::get('/meetings/past', [MeetingController::class, 'pastMeetings']); // Past (admin)
Route::get('/meeting/{MeetingID}', [MeetingController::class, 'readMeeting']);
Route::post('/meeting/cancel/{MeetingID}', [MeetingController::class, 'cancelMeeting']); // Admin only

// Attendees
Route::post('/attendee/new', [AttendeeController::class, 'createAttendee']);
Route::get('/attendees', [AttendeeController::class, 'readAttendees']);
Route::get('/attendee/{id}', [AttendeeController::class, 'readAttendee']);
Route::put('/attendee/update/{id}', [AttendeeController::class, 'updateAttendee']);
Route::delete('/attendee/delete/{id}', [AttendeeController::class, 'deleteAttendee']);

// Meetings Log
Route::get('/meetings-log', [MeetingsLogController::class, 'index']);
Route::get('/meetings-log/{meetingId}/booking', [MeetingsLogController::class, 'bookingInfo']);

// ========================================
// ANNOUNCEMENT ROUTES - ORDER IS CRITICAL!
// ========================================
// Put specific routes BEFORE parameter routes to avoid conflicts

// Test route for debugging (remove after testing)
Route::post('/announcements/test-react', [AnnouncementsReactionController::class, 'testReact']);

// Specific announcement routes (MUST come before parameter routes)
Route::get('/announcements/unviewed-count', [AnnouncementController::class, 'getUnviewedCount']);
Route::post('/announcements/react', [AnnouncementsReactionController::class, 'react']);
Route::post('/announcements/view', [AnnouncementsViewController::class, 'markViewed']);
Route::post('/announcements/view-all', [AnnouncementsViewController::class, 'markAllViewed']);

// General announcement routes
Route::get('/announcements', [AnnouncementController::class, 'index']);
Route::post('/announcements', [AnnouncementController::class, 'store']);

// Parameter routes (MUST come LAST to avoid route conflicts)
Route::get('/announcements/{id}/viewers', [AnnouncementController::class, 'getViewers']);
Route::get('/announcements/{id}/reaction-users/{type}', [AnnouncementsReactionController::class, 'reactionUsers']);
Route::get('/announcements/{id}', [AnnouncementController::class, 'show']);