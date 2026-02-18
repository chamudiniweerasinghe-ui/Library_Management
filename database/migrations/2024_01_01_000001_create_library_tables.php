<?php
// database/migrations/2024_01_01_000001_create_library_tables.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

return new class extends Migration {
    public function up(): void
    {
        // Users table (Laravel default + custom fields)
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('username')->unique();
            $table->string('email')->unique();
            $table->string('password');
            $table->enum('role', ['user', 'admin'])->default('user');
            $table->string('avatar')->nullable();
            $table->json('preferences')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        // Library Items
        Schema::create('library_items', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('author');
            $table->string('isbn')->nullable();
            $table->enum('type', ['book','article','paper','magazine','journal','ebook'])->default('book');
            $table->string('genre')->nullable();
            $table->text('description')->nullable();
            $table->string('cover_image')->nullable();
            $table->string('publisher')->nullable();
            $table->year('published_year')->nullable();
            $table->integer('total_copies')->default(1);
            $table->integer('available_copies')->default(1);
            $table->string('language')->default('English');
            $table->integer('pages')->nullable();
            $table->json('tags')->nullable();
            $table->enum('status', ['active','inactive'])->default('active');
            $table->timestamps();
        });

        // Reading Progress
        Schema::create('reading_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('library_item_id')->constrained('library_items')->onDelete('cascade');
            $table->enum('status', ['reading','completed','wishlist','dropped'])->default('reading');
            $table->integer('progress_percent')->default(0);
            $table->integer('current_page')->default(0);
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->tinyInteger('rating')->nullable();
            $table->text('review')->nullable();
            $table->timestamps();
            $table->unique(['user_id', 'library_item_id']);
        });

        // Book Requests
        Schema::create('book_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->string('author')->nullable();
            $table->enum('type', ['book','article','paper','magazine','journal','ebook'])->default('book');
            $table->text('reason')->nullable();
            $table->enum('status', ['pending','approved','rejected','fulfilled'])->default('pending');
            $table->text('admin_note')->nullable();
            $table->timestamps();
        });

        // Email Broadcasts
        Schema::create('email_broadcasts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admin_id')->constrained('users')->onDelete('cascade');
            $table->string('subject');
            $table->text('message');
            $table->enum('recipients', ['all','specific'])->default('all');
            $table->json('recipient_ids')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();
        });

        // Notifications (Laravel default)
        Schema::create('notifications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('type');
            $table->morphs('notifiable');
            $table->text('data');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('email_broadcasts');
        Schema::dropIfExists('book_requests');
        Schema::dropIfExists('reading_progress');
        Schema::dropIfExists('library_items');
        Schema::dropIfExists('users');
    }
};
