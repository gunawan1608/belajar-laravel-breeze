<?php

use App\Models\Post;
use App\Models\User;
use App\Models\Category;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    return view('home', [
        'title' => 'Home Page'
    ]);
});

Route::get('/about', function () {
    return view('about', [
        'name' => 'Gunawan Madia Pratama',
        'title' => 'About'
    ]);
});

Route::get('/contact', function () {
    return view('contact', [
        'title' => 'Contact'
    ]);
});

Route::get('/posts', function () {
    return view('posts', [
        'title' => request('search') ? 'Search Results for: ' . request('search') : 'Article',
        'posts' => Post::filter(request(['search', 'category', 'author']))->latest()->paginate(9)->withQueryString()
    ]);
});

Route::get('/posts/{post:slug}', function(Post $post){
    return view('post',['title' => $post->title, 'post' => $post]);
});

Route::get('/author/{user:username}', function(User $user){
    return view('posts', [
        'title' => 'Posts by ' . $user->name,
        'posts' => $user->posts()->with(['author', 'category'])->latest()->paginate(9)
    ]);
});

Route::get('/categories/{category:slug}', function(Category $category){
    return view('posts', [
        'title' => 'Category: ' . $category->name,
        'posts' => $category->posts()->with(['author', 'category'])->latest()->paginate(9)
    ]);
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
