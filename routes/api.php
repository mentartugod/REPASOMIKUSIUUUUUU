<?php

use Illuminate\Support\Facades\Route;

// Controllers
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserSettingController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\MessageController;


// ======================= USERS =======================
Route::get('users', [UserController::class, 'index'])->name('api.v1.users.index');
Route::post('users', [UserController::class, 'store'])->name('api.v1.users.store');
Route::get('users/{user}', [UserController::class, 'show'])->name('api.v1.users.show');


// ======================= USER SETTINGS (1:1) =======================
Route::get('user-settings', [UserSettingController::class, 'index'])->name('api.v1.user_settings.index');
Route::post('user-settings', [UserSettingController::class, 'store'])->name('api.v1.user_settings.store');
Route::get('user-settings/{user_setting}', [UserSettingController::class, 'show'])->name('api.v1.user_settings.show');


// ======================= EVENTS =======================
Route::get('events', [EventController::class, 'index'])->name('api.v1.events.index');
Route::post('events', [EventController::class, 'store'])->name('api.v1.events.store');
Route::get('events/{event}', [EventController::class, 'show'])->name('api.v1.events.show');


// ======================= PARTICIPANTS =======================
Route::get('participants', [ParticipantController::class, 'index'])->name('api.v1.participants.index');
Route::post('participants', [ParticipantController::class, 'store'])->name('api.v1.participants.store');
Route::get('participants/{participant}', [ParticipantController::class, 'show'])->name('api.v1.participants.show');


// ======================= CATEGORIES =======================
Route::get('categories', [CategorieController::class, 'index'])->name('api.v1.categories.index');
Route::post('categories', [CategorieController::class, 'store'])->name('api.v1.categories.store');
Route::get('categories/{categorie}', [CategorieController::class, 'show'])->name('api.v1.categories.show');


// ======================= ANNOUNCEMENTS (o Publications) =======================
Route::get('announcements', [AnnouncementController::class, 'index'])->name('api.v1.announcements.index');
Route::post('announcements', [AnnouncementController::class, 'store'])->name('api.v1.announcements.store');
Route::get('announcements/{announcement}', [AnnouncementController::class, 'show'])->name('api.v1.announcements.show');


// ======================= NOTIFICATIONS =======================
Route::get('notifications', [NotificationController::class, 'index'])->name('api.v1.notifications.index');
Route::post('notifications', [NotificationController::class, 'store'])->name('api.v1.notifications.store');
Route::get('notifications/{notification}', [NotificationController::class, 'show'])->name('api.v1.notifications.show');


// ======================= MESSAGES =======================
Route::get('messages', [MessageController::class, 'index'])->name('api.v1.messages.index');
Route::post('messages', [MessageController::class, 'store'])->name('api.v1.messages.store');
Route::get('messages/{message}', [MessageController::class, 'show'])->name('api.v1.messages.show');


