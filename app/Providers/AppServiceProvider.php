<?php

namespace App\Providers;
 use App\Models\User;
 use App\Models\Course;
 use Illuminate\Support\Facades\Gate;
 use Illuminate\Support\ServiceProvider;
 class AppServiceProvider extends ServiceProvider {
     public function register(): void {}
     public function boot(): void {
         Gate::define('manage-course', function (User $user, Course $course): bool {
             if ($user->role === 'admin') { return true; }
             return $course->user_id === $user->id;
         });
     }
 }
