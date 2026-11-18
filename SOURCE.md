# Community Pantry complete application source

Copy these application files over the Laravel scaffold. Each listing contains the complete file. Composer installs framework dependencies separately.

## Application file tree

```text
.env.example
README.md
app/Enums/Role.php
app/Http/Controllers/ActivityLogController.php
app/Http/Controllers/AuthController.php
app/Http/Controllers/CategoryController.php
app/Http/Controllers/Concerns/AjaxResponses.php
app/Http/Controllers/Controller.php
app/Http/Controllers/DashboardController.php
app/Http/Controllers/DonationController.php
app/Http/Controllers/DonorController.php
app/Http/Controllers/ItemController.php
app/Http/Controllers/ProfileController.php
app/Http/Controllers/ReportController.php
app/Http/Controllers/UserManagementController.php
app/Http/Middleware/EnsureRole.php
app/Http/Middleware/EnsureUserIsActive.php
app/Http/Middleware/PantryResponses.php
app/Http/Requests/StoreCategoryRequest.php
app/Http/Requests/StoreDonationRequest.php
app/Http/Requests/StoreDonorRequest.php
app/Http/Requests/StoreItemRequest.php
app/Http/Requests/UpdateCategoryRequest.php
app/Http/Requests/UpdateDonationRequest.php
app/Http/Requests/UpdateDonorRequest.php
app/Http/Requests/UpdateItemRequest.php
app/Models/ActivityLog.php
app/Models/Category.php
app/Models/Donation.php
app/Models/Donor.php
app/Models/Item.php
app/Models/User.php
app/Policies/CategoryPolicy.php
app/Policies/DonationPolicy.php
app/Policies/DonorPolicy.php
app/Policies/ItemPolicy.php
app/Policies/PantryPolicy.php
app/Policies/UserPolicy.php
app/Providers/AppServiceProvider.php
app/Services/ActivityLogger.php
app/Services/InventoryService.php
app/Services/UserAdministration.php
bootstrap/app.php
bootstrap/providers.php
database/migrations/0001_01_01_000000_create_users_table.php
database/migrations/0001_01_01_000001_create_cache_table.php
database/migrations/0001_01_01_000002_create_jobs_table.php
database/migrations/2026_11_18_000001_create_categories_table.php
database/migrations/2026_11_18_000002_create_items_table.php
database/migrations/2026_11_18_000003_create_donors_table.php
database/migrations/2026_11_18_000004_create_donations_table.php
database/migrations/2026_11_18_000005_add_access_and_audit.php
database/seeders/DatabaseSeeder.php
database/seeders/UserSeeder.php
phpunit.xml
public/css/app.css
public/css/harvest.css
public/js/app.js
resources/views/activity/index.blade.php
resources/views/auth/form.blade.php
resources/views/categories/form.blade.php
resources/views/categories/index.blade.php
resources/views/categories/list.blade.php
resources/views/dashboard.blade.php
resources/views/donations/_form.blade.php
resources/views/donations/create.blade.php
resources/views/donations/edit.blade.php
resources/views/donations/index.blade.php
resources/views/donations/show.blade.php
resources/views/donors/_form.blade.php
resources/views/donors/create.blade.php
resources/views/donors/edit.blade.php
resources/views/donors/index.blade.php
resources/views/donors/show.blade.php
resources/views/errors/403.blade.php
resources/views/items/_form.blade.php
resources/views/items/create.blade.php
resources/views/items/edit.blade.php
resources/views/items/index.blade.php
resources/views/items/show.blade.php
resources/views/layouts/app.blade.php
resources/views/layouts/guest.blade.php
resources/views/layouts/harvest.blade.php
resources/views/partials/flash.blade.php
resources/views/partials/modals.blade.php
resources/views/partials/sidebar.blade.php
resources/views/partials/status.blade.php
resources/views/partials/topbar.blade.php
resources/views/profile/edit.blade.php
resources/views/reports/index.blade.php
resources/views/users/form.blade.php
resources/views/users/index.blade.php
routes/console.php
routes/pantry.php
routes/web.php
tests/Feature/AuthTest.php
tests/Feature/ExampleTest.php
tests/Feature/InventoryServiceTest.php
tests/Feature/RbacTest.php
tests/Feature/UserManagementTest.php
tests/TestCase.php
tests/Unit/ExampleTest.php
```

## Foundation

### C:/ProjectTrackerSystem/pantryTrackerSystem/.env.example

````example
APP_NAME="Community Pantry"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost

APP_LOCALE=en
APP_FALLBACK_LOCALE=en
APP_FAKER_LOCALE=en_US

APP_MAINTENANCE_DRIVER=file
# APP_MAINTENANCE_STORE=database

# PHP_CLI_SERVER_WORKERS=4

BCRYPT_ROUNDS=12

LOG_CHANNEL=stack
LOG_STACK=single
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=debug

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=community_pantry
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
SESSION_PATH=/
SESSION_DOMAIN=null

BROADCAST_CONNECTION=log
FILESYSTEM_DISK=local
QUEUE_CONNECTION=database

CACHE_STORE=database
# CACHE_PREFIX=

MEMCACHED_HOST=127.0.0.1

REDIS_CLIENT=phpredis
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

MAIL_MAILER=log
MAIL_SCHEME=null
MAIL_HOST=127.0.0.1
MAIL_PORT=2525
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"

AWS_ACCESS_KEY_ID=
AWS_SECRET_ACCESS_KEY=
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=
AWS_USE_PATH_STYLE_ENDPOINT=false

VITE_APP_NAME="${APP_NAME}"
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/app/Enums/Role.php

````php
<?php
namespace App\Enums;
enum Role: string
{
    case Admin = 'admin';
    case AssistantAdmin = 'assistant_admin';
    case User = 'user';

    public function label(): string
    {
        return match ($this) { self::Admin => 'Admin', self::AssistantAdmin => 'Assistant Admin', self::User => 'User' };
    }

    public function badgeClass(): string
    {
        return 'role-'.$this->value;
    }
}
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/app/Models/ActivityLog.php

````php
<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ActivityLog extends Model
{
    protected $fillable = ['user_id','action','subject_type','subject_id','description','ip_address'];
    public function user() { return $this->belongsTo(User::class)->withTrashed(); }
    public function subject() { return $this->morphTo(); }
}
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/app/Models/Category.php

````php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = ['name'];
    public function items(): HasMany { return $this->hasMany(Item::class); }
}
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/app/Models/Donation.php

````php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Donation extends Model
{
    protected $fillable = ['donor_id', 'item_id', 'quantity', 'date_received', 'notes', 'created_by'];
    public function creator(): BelongsTo { return $this->belongsTo(User::class, 'created_by')->withTrashed(); }
    protected function casts(): array { return ['date_received' => 'date', 'quantity' => 'integer']; }
    public function donor(): BelongsTo { return $this->belongsTo(Donor::class); }
    public function item(): BelongsTo { return $this->belongsTo(Item::class)->withTrashed(); }
}
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/app/Models/Donor.php

````php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Donor extends Model
{
    protected $fillable = ['name', 'contact_number', 'email', 'address', 'type'];
    public function donations(): HasMany { return $this->hasMany(Donation::class); }
}
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/app/Models/Item.php

````php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Item extends Model
{
    use SoftDeletes;
    protected $fillable = ['category_id', 'name', 'description', 'unit', 'quantity', 'low_stock_threshold', 'created_by', 'updated_by'];
    public function creator(): BelongsTo { return $this->belongsTo(User::class, 'created_by')->withTrashed(); }
    public function updater(): BelongsTo { return $this->belongsTo(User::class, 'updated_by')->withTrashed(); }
    protected function casts(): array { return ['quantity' => 'integer', 'low_stock_threshold' => 'integer']; }
    public function category(): BelongsTo { return $this->belongsTo(Category::class); }
    public function donations(): HasMany { return $this->hasMany(Donation::class); }
    public function isLowStock(): bool { return $this->quantity <= $this->low_stock_threshold; }
    public function scopeLowStock(Builder $query): Builder { return $query->whereColumn('quantity', '<=', 'low_stock_threshold'); }
    public function stockStatus(): string { return $this->quantity === 0 ? 'out' : ($this->isLowStock() ? 'low' : 'ok'); }
}
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/app/Models/User.php

````php
<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enums\Role;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    protected $attributes = ['role'=>'user', 'is_active'=>true];

    public function hasRole(Role $role): bool { return $this->role === $role; }
    public function isAdmin(): bool { return $this->hasRole(Role::Admin); }
    public function isAssistantAdmin(): bool { return $this->hasRole(Role::AssistantAdmin); }

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => Role::class,
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
        ];
    }
}
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/database/migrations/0001_01_01_000000_create_users_table.php

````php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/database/migrations/0001_01_01_000001_create_cache_table.php

````php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('cache', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->mediumText('value');
            $table->integer('expiration')->index();
        });

        Schema::create('cache_locks', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->string('owner');
            $table->integer('expiration')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cache');
        Schema::dropIfExists('cache_locks');
    }
};
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/database/migrations/0001_01_01_000002_create_jobs_table.php

````php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('jobs', function (Blueprint $table) {
            $table->id();
            $table->string('queue')->index();
            $table->longText('payload');
            $table->unsignedTinyInteger('attempts');
            $table->unsignedInteger('reserved_at')->nullable();
            $table->unsignedInteger('available_at');
            $table->unsignedInteger('created_at');
        });

        Schema::create('job_batches', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('name');
            $table->integer('total_jobs');
            $table->integer('pending_jobs');
            $table->integer('failed_jobs');
            $table->longText('failed_job_ids');
            $table->mediumText('options')->nullable();
            $table->integer('cancelled_at')->nullable();
            $table->integer('created_at');
            $table->integer('finished_at')->nullable();
        });

        Schema::create('failed_jobs', function (Blueprint $table) {
            $table->id();
            $table->string('uuid')->unique();
            $table->text('connection');
            $table->text('queue');
            $table->longText('payload');
            $table->longText('exception');
            $table->timestamp('failed_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jobs');
        Schema::dropIfExists('job_batches');
        Schema::dropIfExists('failed_jobs');
    }
};
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/database/migrations/2026_11_18_000001_create_categories_table.php

````php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void { Schema::create('categories', function (Blueprint $table) { $table->id(); $table->string('name')->unique(); $table->timestamps(); }); }
    public function down(): void { Schema::dropIfExists('categories'); }
};
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/database/migrations/2026_11_18_000002_create_items_table.php

````php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void { Schema::create('items', function (Blueprint $table) {
        $table->id(); $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
        $table->string('name')->unique(); $table->text('description')->nullable(); $table->string('unit');
        $table->unsignedInteger('quantity')->default(0); $table->unsignedInteger('low_stock_threshold')->default(10);
        $table->timestamps(); $table->softDeletes(); $table->index('name');
    }); }
    public function down(): void { Schema::dropIfExists('items'); }
};
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/database/migrations/2026_11_18_000003_create_donors_table.php

````php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void { Schema::create('donors', function (Blueprint $table) {
        $table->id(); $table->string('name'); $table->string('contact_number')->nullable(); $table->string('email')->nullable();
        $table->text('address')->nullable(); $table->enum('type', ['individual', 'organization', 'anonymous'])->default('individual'); $table->timestamps();
        $table->index('name');
    }); }
    public function down(): void { Schema::dropIfExists('donors'); }
};
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/database/migrations/2026_11_18_000004_create_donations_table.php

````php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void { Schema::create('donations', function (Blueprint $table) {
        $table->id(); $table->foreignId('donor_id')->constrained()->restrictOnDelete(); $table->foreignId('item_id')->constrained()->restrictOnDelete();
        $table->unsignedInteger('quantity'); $table->date('date_received')->index(); $table->text('notes')->nullable(); $table->timestamps();
        $table->index('donor_id'); $table->index('item_id');
    }); }
    public function down(): void { Schema::dropIfExists('donations'); }
};
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/database/migrations/2026_11_18_000005_add_access_and_audit.php

````php
<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('user')->index();
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_login_at')->nullable();
            $table->softDeletes();
        });
        Schema::table('items', function (Blueprint $table) {
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
        });
        Schema::table('donations', function (Blueprint $table) {
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
        });
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('action')->index();
            $table->nullableMorphs('subject');
            $table->text('description');
            $table->ipAddress('ip_address')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
        Schema::table('donations', fn (Blueprint $table) => $table->dropConstrainedForeignId('created_by'));
        Schema::table('items', function (Blueprint $table) {
            $table->dropConstrainedForeignId('created_by');
            $table->dropConstrainedForeignId('updated_by');
        });
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn(['role','is_active','last_login_at','deleted_at']));
    }
};
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/database/seeders/UserSeeder.php

````php
<?php
namespace Database\Seeders;
use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
class UserSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['admin', 'Admin@12345', Role::Admin],
            ['assistant', 'Assistant@12345', Role::AssistantAdmin],
            ['user', 'User@12345', Role::User],
        ] as [$name, $password, $role]) {
            $email = $name.'@pantry.test';
            if (! User::withTrashed()->where('email', $email)->exists()) {
                $user = new User(['name'=>$role->label(),'email'=>$email,'password'=>$password]);
                $user->role = $role;
                $user->save();
            }
        }
        $this->command?->warn('Change the demo passwords outside local development.');
    }
}
````

## Authentication and roles

### C:/ProjectTrackerSystem/pantryTrackerSystem/app/Http/Controllers/AuthController.php

````php
<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login(Request $request, ActivityLogger $logger)
    {
        $data = $request->validate(['email'=>'required|email|max:255','password'=>'required|string']);
        $key = 'login:'.hash('sha256', strtolower($data['email']).'|'.$request->ip());

        if (RateLimiter::tooManyAttempts($key, 5)) {
            return response()->json(['success'=>false,'message'=>'Try again in '.RateLimiter::availableIn($key).' seconds.'], 429);
        }

        RateLimiter::hit($key, 60);
        if (! Auth::attempt($data + ['is_active'=>true], $request->boolean('remember'))) {
            throw ValidationException::withMessages(['email'=>'The credentials are incorrect or the account is inactive.']);
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();
        $request->user()->forceFill(['last_login_at'=>now()])->save();
        $logger->record('login', $request->user());
        return response()->json(['success'=>true,'message'=>'Signed in.','data'=>['url'=>route('dashboard')]]);
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name'=>'required|string|max:255',
            'email'=>'required|email|max:255|unique:users,email',
            'password'=>['required','confirmed',Password::defaults()],
        ]);

        User::create($data);
        return response()->json(['success'=>true,'message'=>'Account created. You can now sign in.','data'=>['url'=>route('login')]]);
    }

    public function logout(Request $request, ActivityLogger $logger)
    {
        $logger->record('logout', $request->user());
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return response()->json(['success'=>true,'message'=>'Signed out.','data'=>['url'=>route('login')]]);
    }
}
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/app/Http/Controllers/ProfileController.php

````php
<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        return view('profile.edit', ['user'=>$request->user()]);
    }

    public function update(Request $request)
    {
        $user = $request->user();
        $data = $request->validate([
            'name'=>'required|string|max:255',
            'email'=>['required','email','max:255',Rule::unique('users')->ignore($user)],
            'password'=>['nullable','confirmed',Password::defaults()],
            'current_password'=>'required_with:password|nullable|current_password',
        ]);
        $user->fill(collect($data)->except('current_password')->filter(fn ($value) => $value !== null)->all())->save();
        return $this->success('Profile updated.');
    }
}
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/app/Http/Middleware/EnsureRole.php

````php
<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles)
    {
        abort_unless(in_array($request->user()->role->value, $roles, true), 403);
        return $next($request);
    }
}
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/app/Http/Middleware/EnsureUserIsActive.php

````php
<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class EnsureUserIsActive
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->user()->is_active) {
            return $next($request);
        }
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        $message = 'Your account has been deactivated.';
        return $request->expectsJson() || $request->ajax()
            ? response()->json(['success'=>false,'message'=>$message], 401)
            : redirect()->route('login')->with('error', $message);
    }
}
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/app/Policies/CategoryPolicy.php

````php
<?php
namespace App\Policies;
use App\Models\User;
class CategoryPolicy extends PantryPolicy
{

}
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/app/Policies/DonationPolicy.php

````php
<?php
namespace App\Policies;
use App\Models\User;
class DonationPolicy extends PantryPolicy
{

}
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/app/Policies/DonorPolicy.php

````php
<?php
namespace App\Policies;
use App\Models\User;
class DonorPolicy extends PantryPolicy
{
    public function viewAny(User $user): bool { return $user->isAssistantAdmin(); }
}
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/app/Policies/ItemPolicy.php

````php
<?php
namespace App\Policies;
use App\Models\User;
class ItemPolicy extends PantryPolicy
{

}
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/app/Policies/PantryPolicy.php

````php
<?php
namespace App\Policies;
use App\Models\User;
class PantryPolicy
{
    public function before(User $user): ?bool { return $user->isAdmin() ? true : null; }
    public function viewAny(User $user): bool { return true; }
    public function view(User $user): bool { return $this->viewAny($user); }
    public function create(User $user): bool { return $user->isAssistantAdmin(); }
    public function update(User $user): bool { return $this->create($user); }
    public function delete(User $user): bool { return false; }
}
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/app/Policies/UserPolicy.php

````php
<?php
namespace App\Policies;
use App\Models\User;
class UserPolicy extends PantryPolicy
{
    public function viewAny(User $user): bool { return false; }
    public function create(User $user): bool { return false; }
}
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/app/Providers/AppServiceProvider.php

````php
<?php

namespace App\Providers;

use App\Models\Item;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();
        \Illuminate\Validation\Rules\Password::defaults(fn () => \Illuminate\Validation\Rules\Password::min(8)->mixedCase()->numbers());
        View::composer('layouts.harvest', function ($view) {
            $view->with('navLowStockCount', Item::lowStock()->count());
        });
        foreach ([Item::class, \App\Models\Category::class, \App\Models\Donor::class, \App\Models\Donation::class, \App\Models\User::class] as $model) {
            foreach (['created'=>'create','updated'=>'update','deleted'=>'delete'] as $event=>$action) {
                $model::$event(function ($record) use ($action) {
                    if (app()->runningInConsole() && ! app()->runningUnitTests()) { return; }
                    if ($action === 'update' && $record instanceof \App\Models\User && $record->wasChanged('last_login_at')) { return; }
                    app(\App\Services\ActivityLogger::class)->record($action, $record);
                });
            }
        }
    }
}
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/bootstrap/app.php

````php
<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'active' => \App\Http\Middleware\EnsureUserIsActive::class,
            'role' => \App\Http\Middleware\EnsureRole::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(fn ($request) => ! $request->isMethodSafe() || $request->ajax() || $request->expectsJson());
        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\HttpExceptionInterface $exception, \Illuminate\Http\Request $request) {
            if ($exception->getStatusCode() === 403 && ($request->ajax() || $request->expectsJson())) {
                return response()->json(['success'=>false,'message'=>'You do not have permission to do that.'], 403);
            }
        });
    })->create();
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/bootstrap/providers.php

````php
<?php

use App\Providers\AppServiceProvider;

return [
    AppServiceProvider::class,
];
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/auth/form.blade.php

````php
@extends('layouts.guest')
@section('title', $register ? 'Register' : 'Sign in')
@section('content')
<h2>{{ $register ? 'Create an account' : 'Sign in' }}</h2>
@if(session('error'))<p class="text-danger">{{ session('error') }}</p>@endif
<form method="post" data-auth-form action="{{ route($register ? 'register.store' : 'login.store') }}">
    @csrf
    @if($register)<label class="form-label mt-3" for="name">Name</label><input class="form-control" id="name" name="name" required maxlength="255" autocomplete="name">@endif
    <label class="form-label mt-3" for="email">Email</label>
    <input class="form-control" type="email" id="email" name="email" required autocomplete="email">
    <label class="form-label mt-3" for="password">Password</label>
    <div class="input-group"><input class="form-control" type="password" id="password" name="password" required autocomplete="{{ $register ? 'new-password' : 'current-password' }}"><button class="btn btn-outline-secondary" type="button" data-password-toggle="password">Show</button></div>
    @if($register)
    <meter class="w-100" min="0" max="4" value="0" data-strength aria-label="Password strength"></meter>
    <label class="form-label mt-3" for="password_confirmation">Confirm password</label>
    <input class="form-control" type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password">
    @else
    <label class="mt-3"><input type="checkbox" name="remember" value="1"> Remember me</label>
    @endif
    <p class="text-danger mt-2" role="alert" data-form-message></p>
    <button class="btn btn-primary w-100">{{ $register ? 'Register' : 'Sign in' }}</button>
</form>
<a class="mt-3" href="{{ route($register ? 'login' : 'register') }}">{{ $register ? 'Already registered? Sign in' : 'Create an account' }}</a>
@endsection
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/errors/403.blade.php

````php
@extends(auth()->check() ? 'layouts.app' : 'layouts.guest')
@section('title', 'Access denied')
@section('content')
<h1>Access denied</h1>
<p>Your account does not have permission to access this page.</p>
@endsection
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/profile/edit.blade.php

````php
@extends('layouts.app')
@section('title','Profile')
@section('content')
<h1 class="h3">Profile</h1>
<form method="post" action="{{ route('profile.update') }}" class="card p-4">
    @csrf @method('PUT')
    @foreach(['name'=>'Name','email'=>'Email','current_password'=>'Current password','password'=>'New password','password_confirmation'=>'Confirm new password'] as $field=>$label)
    <label class="form-label mt-2" for="profile-{{ $field }}">{{ $label }}</label>
    <input class="form-control" id="profile-{{ $field }}" name="{{ $field }}" type="{{ $field === 'name' ? 'text' : ($field === 'email' ? 'email' : 'password') }}" value="{{ in_array($field,['name','email']) ? $user->$field : '' }}">
    @endforeach
    <button class="btn btn-primary mt-3 align-self-start">Save changes</button>
</form>
@endsection
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/routes/console.php

````php
<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/routes/pantry.php

````php
<?php
use App\Http\Controllers\{AuthController, ProfileController, DashboardController, ItemController, DonorController, DonationController, CategoryController, ReportController, UserManagementController, ActivityLogController};
use App\Models\{Item, Donor, Donation, Category, User};
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('login', fn () => view('auth.form', ['register'=>false]))->name('login');
    Route::get('register', fn () => view('auth.form', ['register'=>true]))->name('register');
    Route::post('login', [AuthController::class, 'login'])->name('login.store');
    Route::post('register', [AuthController::class, 'register'])->middleware('throttle:5,1')->name('register.store');
});

Route::middleware(['auth','active', \App\Http\Middleware\PantryResponses::class])->group(function () {
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::get('profile', [ProfileController::class,'edit'])->name('profile.edit');
    Route::put('profile', [ProfileController::class,'update'])->name('profile.update');
    Route::get('items', [ItemController::class, 'index'])->name('items.index')->can('viewAny', Item::class);
    Route::get('items/create', [ItemController::class, 'create'])->name('items.create')->can('create', Item::class);
    Route::post('items', [ItemController::class, 'store'])->name('items.store')->can('create', Item::class);
    Route::get('items/{item}', [ItemController::class, 'show'])->name('items.show')->can('view', 'item');
    Route::get('items/{item}/edit', [ItemController::class, 'edit'])->name('items.edit')->can('update', 'item');
    Route::put('items/{item}', [ItemController::class, 'update'])->name('items.update')->can('update', 'item');
    Route::delete('items/{item}', [ItemController::class, 'destroy'])->name('items.destroy')->can('delete', 'item');
    Route::get('donors', [DonorController::class, 'index'])->name('donors.index')->can('viewAny', Donor::class);
    Route::get('donors/create', [DonorController::class, 'create'])->name('donors.create')->can('create', Donor::class);
    Route::post('donors', [DonorController::class, 'store'])->name('donors.store')->can('create', Donor::class);
    Route::get('donors/{donor}', [DonorController::class, 'show'])->name('donors.show')->can('view', 'donor');
    Route::get('donors/{donor}/edit', [DonorController::class, 'edit'])->name('donors.edit')->can('update', 'donor');
    Route::put('donors/{donor}', [DonorController::class, 'update'])->name('donors.update')->can('update', 'donor');
    Route::delete('donors/{donor}', [DonorController::class, 'destroy'])->name('donors.destroy')->can('delete', 'donor');
    Route::get('donations', [DonationController::class, 'index'])->name('donations.index')->can('viewAny', Donation::class);
    Route::get('donations/create', [DonationController::class, 'create'])->name('donations.create')->can('create', Donation::class);
    Route::post('donations', [DonationController::class, 'store'])->name('donations.store')->can('create', Donation::class);
    Route::get('donations/{donation}', [DonationController::class, 'show'])->name('donations.show')->can('view', 'donation');
    Route::get('donations/{donation}/edit', [DonationController::class, 'edit'])->name('donations.edit')->can('update', 'donation');
    Route::put('donations/{donation}', [DonationController::class, 'update'])->name('donations.update')->can('update', 'donation');
    Route::delete('donations/{donation}', [DonationController::class, 'destroy'])->name('donations.destroy')->can('delete', 'donation');
    Route::get('categories', [CategoryController::class, 'index'])->name('categories.index')->can('viewAny', Category::class);
    Route::get('categories/create', [CategoryController::class, 'create'])->name('categories.create')->can('create', Category::class);
    Route::post('categories', [CategoryController::class, 'store'])->name('categories.store')->can('create', Category::class);
    Route::get('categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit')->can('update', 'category');
    Route::put('categories/{category}', [CategoryController::class, 'update'])->name('categories.update')->can('update', 'category');
    Route::delete('categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy')->can('delete', 'category');
    Route::get('users', [UserManagementController::class, 'index'])->name('users.index')->can('viewAny', User::class);
    Route::get('users/create', [UserManagementController::class, 'create'])->name('users.create')->can('create', User::class);
    Route::post('users', [UserManagementController::class, 'store'])->name('users.store')->can('create', User::class);
    Route::get('users/{user}/edit', [UserManagementController::class, 'edit'])->name('users.edit')->can('update', 'user');
    Route::put('users/{user}', [UserManagementController::class, 'update'])->name('users.update')->can('update', 'user');
    Route::delete('users/{user}', [UserManagementController::class, 'destroy'])->name('users.destroy')->can('delete', 'user');
    Route::middleware('role:admin,assistant_admin')->group(function () {
        Route::get('reports', [ReportController::class,'index'])->name('reports.index');
        Route::get('reports/export', [ReportController::class,'export'])->name('reports.export');
    });
    Route::get('activity', ActivityLogController::class)->middleware('role:admin')->name('activity.index');
});
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/routes/web.php

````php
<?php

require __DIR__.'/pantry.php';
````

## AJAX, layout and theme

### C:/ProjectTrackerSystem/pantryTrackerSystem/app/Http/Controllers/Concerns/AjaxResponses.php

````php
<?php
namespace App\Http\Controllers\Concerns;

use Illuminate\Http\JsonResponse;

trait AjaxResponses
{
    protected function success(string $message, ?array $data = null): JsonResponse
    {
        return response()->json(['success'=>true,'message'=>$message] + ($data === null ? [] : ['data'=>$data]));
    }

    protected function conflict(string $message): JsonResponse
    {
        return response()->json(['success'=>false,'message'=>$message], 409);
    }
}
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/app/Http/Middleware/PantryResponses.php

````php
<?php
namespace App\Http\Middleware;

use App\Models\Item;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;

class PantryResponses
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);
        if ($request->isMethodSafe()) {
            $response->setVary('X-Requested-With', false);
            if ($request->ajax() && ! ($response instanceof \Symfony\Component\HttpFoundation\StreamedResponse)) {
                $response->headers->set('X-Low-Stock', (string) Item::lowStock()->count());
                $view = $response->getOriginalContent();
                if ($view instanceof View) {
                    foreach ($view->getData() as $value) {
                        if ($value instanceof LengthAwarePaginator) {
                            $response->headers->set('X-Last-Page', (string) $value->lastPage());
                            break;
                        }
                    }
                }
            }
        }
        return $response;
    }
}
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/public/css/app.css

````css
:root{--primary:#2E7D32;--primary-hover:#1B5E20;--accent:#F9A825;--background:#F7F5EF;--surface:#fff;--text:#263238;--muted:#607D8B;--success:#43A047;--warning:#F9A825;--danger:#D32F2F;--info:#0288D1}body{font-family:Poppins,system-ui,sans-serif;background:var(--background);color:var(--text)}.navbar{background:#1B5E20;box-shadow:0 2px 12px #0002}.navbar .nav-link{color:#fff!important;border-bottom:3px solid transparent}.navbar .nav-link.active{border-bottom-color:var(--accent)}.btn-primary{--bs-btn-bg:var(--primary);--bs-btn-border-color:var(--primary);--bs-btn-hover-bg:var(--primary-hover);--bs-btn-hover-border-color:var(--primary-hover)}.btn-outline-primary{--bs-btn-color:var(--primary);--bs-btn-border-color:var(--primary);--bs-btn-hover-bg:var(--primary);--bs-btn-hover-border-color:var(--primary)}a{color:var(--primary)}.card{border:0;border-radius:12px;box-shadow:0 4px 18px #26323812;overflow:hidden}.card-header,.card-footer{background:#fff;border-color:#eceee9;padding:1rem 1.25rem}.table>thead th{background:#f1f4ef;color:var(--muted);font-size:.78rem;text-transform:uppercase;letter-spacing:.04em}.table td,.table th{padding:.85rem 1rem}.low-stock-row>*{background:#fff8e3!important}.status-out{background:var(--danger)}.status-low{background:var(--warning);color:#402d00}.status-ok{background:var(--success)}.page-heading{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:1rem;margin-bottom:1.5rem}.page-heading p{margin:0}.filter-card{background:#fff;padding:1rem;border-radius:12px;box-shadow:0 3px 14px #2632380d}.stat-icon{font-size:1.5rem;color:var(--primary)}.stat-value{font-size:1.65rem;font-weight:700}.empty-state{text-align:center!important;color:var(--muted);padding:2rem!important}.category-stat{background:#f1f7f1;border-radius:10px;padding:1rem;text-align:center}.category-stat strong,.category-stat small{display:block}.pagination{margin:0;--bs-pagination-color:var(--primary);--bs-pagination-active-bg:var(--primary);--bs-pagination-active-border-color:var(--primary)}@media(max-width:767px){.table{min-width:680px}.stat-value{font-size:1.35rem}}@media print{.navbar,footer,.no-print{display:none!important}body{background:#fff}.card{box-shadow:none;border:1px solid #ddd;break-inside:avoid}main.container{max-width:none}.table{font-size:11px}}
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/public/css/harvest.css

````css
:root {
    --primary:#1f7a4d; --primary-hover:#165c3a; --primary-soft:#e7f5ec;
    --accent:#f5a524; --accent-soft:#fff3d6; --accent-text:#5a3b00;
    --background:#f3f5f2; --surface:#fff; --border:#e2e8e0;
    --text:#1c2b23; --muted:#66756c; --sidebar:#10261a; --sidebar-text:#cfe0d5;
    --success:#2e9e5b; --warning:#f5a524; --danger:#d64545; --info:#2f80c1;
    --admin:#6d28d9; --assistant:#0e7490; --user:#475569;
    --low:#fff8e6; --out:#fdecec; --row-hover:#f7faf7;
}
body { font-family:Inter,system-ui,sans-serif; }
.card { box-shadow:0 1px 3px rgba(16,38,26,.08); }
.btn { border-radius:8px; }
.modal-content { border-radius:16px; }
.harvest-dialog { border:0; border-radius:16px; padding:0; width:min(32rem,calc(100% - 2rem)); max-height:calc(100dvh - 2rem); }
.harvest-dialog::backdrop { background:rgba(16,38,26,.55); }
#formModal { width:min(48rem,calc(100% - 2rem)); }
body:has(.harvest-dialog[open]) { overflow:hidden; }
.notice-icon { display:inline-grid; place-items:center; border-radius:50%; width:2rem; height:2rem; margin-bottom:.75rem; font-weight:700; }
.role-admin { background:var(--admin); }
.role-assistant_admin { background:var(--assistant); }
.role-user { background:var(--user); }
.harvest-sidebar { background:var(--sidebar); color:var(--sidebar-text); --bs-offcanvas-width:240px; }
.harvest-link { display:block; border-left:3px solid transparent; border-radius:6px; color:inherit; padding:.75rem; text-decoration:none; margin-bottom:.25rem; }
.harvest-link:hover { color:white; background:#274437; }
.harvest-link.active { color:white; background:var(--primary); border-left-color:var(--accent); }
#low-stock-count { background:var(--accent-soft); color:var(--accent-text); }
.harvest-topbar { min-height:64px; background:white; border-bottom:1px solid var(--border); }
.avatar { background:var(--primary-soft); color:var(--primary-hover); font-weight:700; }
.low-stock-row>* { background:var(--low)!important; }
.low-stock-row:has(.status-out)>* { background:var(--out)!important; }
#app-content { transition:opacity 150ms ease; }
#app-content[aria-busy=true] { opacity:.55; }
#progress { position:fixed; height:3px; inset:0 0 auto; background:var(--accent); z-index:1100; animation:progress 1.25s infinite alternate; transform-origin:left; }
@keyframes progress { from { transform:scaleX(.15); } to { transform:scaleX(.95); } }
@media(min-width:992px) {
    .harvest-sidebar { position:fixed; inset:0 auto 0 0; width:240px; overflow:auto; }
    .harvest-main { margin-left:240px; }
    .sidebar-collapsed .harvest-sidebar { display:none; }
    .sidebar-collapsed .harvest-main { margin-left:0; }
}
@media(prefers-reduced-motion:reduce) { #app-content { transition:none; } }
@media print { #sidebar,.harvest-topbar { display:none!important; } .harvest-main { margin:0; } }
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/public/js/app.js

````js
'use strict';

document.addEventListener('click', event => {
    const button = event.target.closest('[data-password-toggle]');
    if (!button) return;
    const input = document.getElementById(button.dataset.passwordToggle);
    input.type = input.type === 'password' ? 'text' : 'password';
    button.textContent = input.type === 'password' ? 'Show' : 'Hide';
});

document.addEventListener('input', event => {
    const meter = document.querySelector('[data-strength]');
    if (!meter || event.target.name !== 'password') return;
    const value = event.target.value;
    meter.value = [value.length >= 8, /[a-z]/.test(value), /[A-Z]/.test(value), /[0-9]/.test(value)].filter(Boolean).length;
});

document.addEventListener('submit', async event => {
    const form = event.target.closest('[data-auth-form]');
    if (!form) return;
    event.preventDefault();
    const button = form.querySelector('button[type=submit], button:not([type])');
    const message = form.querySelector('[data-form-message]');
    const label = button.textContent;
    const spinner = document.createElement('span');
    spinner.className = 'spinner-border spinner-border-sm';
    spinner.setAttribute('aria-label', 'Submitting');
    button.disabled = true;
    button.replaceChildren(spinner);
    message.textContent = '';
    form.querySelectorAll('[data-field-error]').forEach(node => node.remove());
    try {
        const response = await fetch(form.action, {
            method: 'POST',
            headers: {'Accept':'application/json','X-Requested-With':'XMLHttpRequest','X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content},
            body: new FormData(form),
        });
        const result = await response.json();
        if (response.ok) {
            location.assign(result.data.url);
            return;
        }
        for (const [name, errors] of Object.entries(result.errors || {})) {
            const input = form.elements.namedItem(name);
            if (!input) continue;
            const node = document.createElement('small');
            node.dataset.fieldError = '';
            node.className = 'text-danger d-block';
            node.textContent = errors[0];
            (input.closest('.input-group') || input).after(node);
        }
        if (!result.errors) message.textContent = result.message || 'The request failed.';
    } catch {
        message.textContent = 'Unable to contact the server. Try again.';
    } finally {
        button.textContent = label;
        button.disabled = false;
    }
});

(() => {
    const content = document.getElementById('app-content');
    if (!content) return;

    const progress = document.getElementById('progress');
    const token = document.querySelector('meta[name="csrf-token"]').content;
    const modal = id => document.getElementById(id);
    let navigation;
    let searchTimer;
    let chart;
    let parentForm;

    function show(element) {
        if (!element.open) element.showModal();
    }

    function hide(element) {
        if (element.open) element.close();
    }

    function dialog(id, title, message, type) {
        const element = modal(id);
        const body = element.querySelector('[data-modal-body]');
        element.querySelector('.modal-title').textContent = title;
        const icon = document.createElement('span');
        icon.className = 'notice-icon text-bg-' + type;
        icon.textContent = {success:'✓', danger:'!', warning:'!', info:'i'}[type];
        const paragraph = document.createElement('p');
        paragraph.textContent = message || '';
        body.replaceChildren(icon, paragraph);
        const button = element.querySelector('[data-modal-action]');
        button.className = 'btn btn-' + (id === 'confirmModal' && type === 'danger' ? 'danger' : 'primary');
        return new Promise(resolve => {
            let accepted = false;
            button.onclick = () => { accepted = true; element.close(); };
            element.addEventListener('close', () => { button.onclick = null; resolve(accepted); }, {once:true});
            show(element);
        });
    }

    const App = window.App = {
        async confirm(title, message, danger = false) {
            return dialog('confirmModal', title, message, danger ? 'danger' : 'info');
        },
        async alert(title, message, type = 'danger') {
            return dialog('alertModal', title, message, type);
        },
        async http(url, options = {}) {
            const mutation = options.method && options.method !== 'GET';
            let response;
            try {
                response = await fetch(url, {
                    ...options,
                    headers: {
                        'X-Requested-With':'XMLHttpRequest',
                        'Accept': mutation ? 'application/json' : 'text/html, application/json;q=0.9',
                        ...(mutation ? {'X-CSRF-TOKEN':token} : {}),
                    },
                });
            } catch (error) {
                if (error.name !== 'AbortError') await App.alert('Connection error', 'Could not reach the pantry server.');
                return;
            }

            if (response.ok || response.status === 422) return response;
            const data = response.headers.get('Content-Type')?.includes('json') ? await response.json() : {};
            if (response.status === 401 || new URL(response.url).pathname === '/login') {
                await App.alert('Sign in again', data.message || 'Your session has expired.', 'warning');
                location.assign(document.body.dataset.loginUrl);
            } else if (response.status === 419) {
                const refresh = await App.confirm('Session token expired', 'Confirm to refresh this page.');
                if (refresh) location.reload();
            } else {
                await App.alert(
                    response.status === 403 ? 'Permission denied' : response.status === 429 ? 'Try again shortly' : 'Request failed',
                    data.message || 'The request could not be completed.',
                );
            }
        },
        async openForm(url, title) {
            const element = modal('formModal');
            const body = element.querySelector('[data-modal-body]');
            element.querySelector('.modal-title').textContent = title;
            const spinner = document.createElement('span');
            spinner.className = 'spinner-border';
            spinner.setAttribute('role','status');
            body.replaceChildren(spinner);
            show(element);
            const response = await App.http(url);
            if (!response?.ok) { await hide(element); return; }
            const page = parse(await response.text());
            const fragment = page.querySelector('[data-page-title]');
            if (!fragment || !element.open) { await hide(element); return; }
            const form = fragment.querySelector('form');
            if (form) {
                const cancel = [...form.querySelectorAll('a')].find(a => a.textContent.trim() === 'Cancel');
                if (cancel) {
                    const cancelButton = document.createElement('button');
                    cancelButton.type = 'button';
                    cancelButton.className = cancel.className;
                    cancelButton.textContent = cancel.textContent;
                    cancelButton.dataset.closeDialog = '';
                    cancel.replaceWith(cancelButton);
                }
            }
            body.replaceChildren(...fragment.childNodes);
            body.querySelector('input:not([type=hidden]), select, textarea')?.focus();
        },
    };

    function parse(html) {
        return new DOMParser().parseFromString(html, 'text/html');
    }

    function markNavigation(url) {
        const path = new URL(url, location.href).pathname;
        document.querySelectorAll('[data-nav]').forEach(link => {
            const active = new URL(link.href).pathname === path;
            link.classList.toggle('active', active);
            if (active) link.setAttribute('aria-current','page');
            else link.removeAttribute('aria-current');
        });
    }

    async function navigate(url, {historyMode='push', preserveScroll=false} = {}) {
        navigation?.abort();
        const controller = new AbortController();
        navigation = controller;
        progress.hidden = false;
        content.setAttribute('aria-busy','true');
        try {
            const response = await App.http(url, {signal:controller.signal});
            if (!response?.ok || controller.signal.aborted) return;
            const fragment = parse(await response.text()).querySelector('[data-page-title]');
            if (!fragment || controller.signal.aborted) return;
            const target = new URL(url, location.href);
            const lastPage = Number(response.headers.get('X-Last-Page'));
            if (lastPage >= 1 && Number(target.searchParams.get('page')) > lastPage) {
                if (lastPage === 1) target.searchParams.delete('page');
                else target.searchParams.set('page', lastPage);
                await navigate(target.href, {historyMode:'replace', preserveScroll});
                return;
            }
            const search = document.activeElement?.matches('#app-content input[name=search]') ? document.activeElement : null;
            const caret = search?.selectionStart;
            chart?.destroy();
            chart = null;
            content.replaceChildren(fragment);
            if (search) {
                const replacement = content.querySelector('input[name=search]');
                replacement?.focus({preventScroll:true});
                if (caret !== null && caret !== undefined) replacement?.setSelectionRange(caret, caret);
            }
            const title = fragment.dataset.pageTitle;
            document.title = title + ' · Community Pantry';
            document.getElementById('page-title').textContent = title;
            const count = response.headers.get('X-Low-Stock');
            if (count !== null) document.getElementById('low-stock-count').textContent = count;
            if (historyMode === 'push' && target.href !== location.href) history.pushState(null,'',target);
            if (historyMode === 'replace') history.replaceState(null,'',target);
            markNavigation(target);
            if (!preserveScroll) window.scrollTo(0,0);
            document.dispatchEvent(new Event('app:loaded'));
        } finally {
            if (navigation === controller) {
                content.removeAttribute('aria-busy');
                progress.hidden = true;
            }
        }
    }

    function filter(form) {
        const url = new URL(form.action || location.href);
        url.search = new URLSearchParams(new FormData(form));
        navigate(url.href);
    }

    function validation(form, errors) {
        form.querySelectorAll('[data-field-error]').forEach(node => node.remove());
        form.querySelectorAll('[aria-invalid]').forEach(node => node.removeAttribute('aria-invalid'));
        let first;
        for (const [name, messages] of Object.entries(errors)) {
            const field = form.elements.namedItem(name);
            if (!(field instanceof HTMLElement)) continue;
            first ||= field;
            field.setAttribute('aria-invalid','true');
            const error = document.createElement('small');
            error.className = 'd-block text-danger';
            error.dataset.fieldError = '';
            error.textContent = messages[0];
            field.after(error);
        }
        first?.focus();
    }

    async function mutate(url, method, body, form) {
        const response = await App.http(url, {method, body});
        if (!response) return;
        const data = await response.json();
        if (response.status === 422) {
            if (form && data.errors) validation(form, data.errors);
            else await App.alert('Check the form', data.message);
            return;
        }
        if (form?.matches('[data-logout]')) { location.assign(data.data.url); return; }
        if (parentForm && data.data?.donor) {
            const saved = parentForm;
            parentForm = null;
            restoreParent(saved);
            const donor = data.data.donor;
            saved.body.querySelector('[name=donor_id]').add(new Option(donor.name, donor.id, true, true));
            await App.alert('Success', data.message, 'success');
            return;
        }
        await hide(modal('formModal'));
        const notice = App.alert('Success', data.message, 'success');
        await navigate(location.href, {historyMode:'none',preserveScroll:true});
        await notice;
    }

    function restoreParent(saved) {
        const element = modal('formModal');
        element.querySelector('.modal-title').textContent = saved.title;
        saved.body.replaceChildren(...saved.nodes);
        show(element);
        saved.body.querySelector('[name=donor_id]')?.focus();
    }

    modal('formModal').addEventListener('close', () => {
        if (!parentForm) return;
        const saved = parentForm;
        parentForm = null;
        restoreParent(saved);
    });

    document.addEventListener('click', async event => {
        const close = event.target.closest('[data-close-dialog]');
        if (close) {
            close.closest('dialog').close();
            return;
        }
        if (event.target.closest('[data-sidebar-toggle]')) document.body.classList.toggle('sidebar-collapsed');
        const remove = event.target.closest('[data-delete-url]');
        if (remove) {
            event.preventDefault();
            if (await App.confirm(remove.dataset.confirmTitle || 'Delete this record?', remove.dataset.confirmMessage || 'This permanently removes the record from the list.', true)) {
                await mutate(remove.dataset.deleteUrl,'DELETE');
            }
            return;
        }
        const link = event.target.closest('a[href]');
        if (!link || event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || link.target || link.hasAttribute('download') || link.hasAttribute('data-no-ajax')) return;
        const url = new URL(link.href);
        if (url.origin !== location.origin || url.hash || !/^https?:$/.test(url.protocol)) return;
        event.preventDefault();

        if (url.pathname.endsWith('/reports/export')) {
            const response = await App.http(url);
            if (!response?.ok) return;
            const download = document.createElement('a');
            download.href = URL.createObjectURL(await response.blob());
            download.download = 'donation-history.csv';
            download.click();
            setTimeout(() => URL.revokeObjectURL(download.href), 1000);
        } else if (link.dataset.modalUrl || /\/(items|categories|donors|donations|users)\/(create|\d+(\/edit)?)$/.test(url.pathname)) {
            if (link.closest('#formModal') && url.pathname.endsWith('/donors/create')) {
                const element = modal('formModal');
                const body = element.querySelector('[data-modal-body]');
                parentForm = {body, nodes:[...body.childNodes], title:element.querySelector('.modal-title').textContent};
            }
            await App.openForm(link.dataset.modalUrl || url.href, link.getAttribute('aria-label') || link.textContent.trim() || 'Record details');
        } else {
            bootstrap.Offcanvas.getInstance(document.getElementById('sidebar'))?.hide();
            navigate(url.href);
        }
    });

    document.addEventListener('submit', async event => {
        const form = event.target;
        if (form.matches('[data-auth-form]')) return;
        event.preventDefault();
        if (form.method.toUpperCase() === 'GET') { filter(form); return; }
        if (form.dataset.pending || !form.reportValidity()) return;
        form.dataset.pending = 'true';
        const button = event.submitter;
        if (button) button.disabled = true;
        try {
            const data = new FormData(form);
            const title = form.dataset.confirmTitle || (data.get('_method') ? 'Save these changes?' : 'Add this record?');
            if (!await App.confirm(title, form.dataset.confirmMessage)) return;
            const spinner = document.createElement('span');
            spinner.className = 'spinner-border spinner-border-sm ms-2';
            button?.append(spinner);
            try { await mutate(form.action,'POST',data,form); } finally { spinner.remove(); }
        } finally {
            delete form.dataset.pending;
            if (button) button.disabled = false;
        }
    });
    document.addEventListener('input', event => {
        if (!event.target.matches('#app-content form input[name=search]')) return;
        const form = event.target.form;
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => { if (form.isConnected) filter(form); }, 300);
    });
    window.addEventListener('popstate', () => navigate(location.href, {historyMode:'none'}));
    document.addEventListener('app:loaded', () => {
        const canvas = content.querySelector('#monthlyChart[data-labels]');
        if (!canvas || !window.Chart) return;
        chart = new Chart(canvas, {
            type:'bar',
            data:{labels:JSON.parse(canvas.dataset.labels),datasets:[{label:'Units donated',data:JSON.parse(canvas.dataset.values),backgroundColor:'#1f7a4d'}]},
            options:{plugins:{legend:{display:false}},scales:{y:{beginAtZero:true}}},
        });
    });
    markNavigation(location.href);
    document.dispatchEvent(new Event('app:loaded'));
    const initial = document.getElementById('initial-form');
    if (initial) {
        const formUrl = location.href;
        const title = initial.content.firstElementChild.dataset.pageTitle;
        navigate(initial.dataset.list, {historyMode:'replace'}).then(() => App.openForm(formUrl,title));
    }
})();
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/layouts/app.blade.php

````php
@extends('layouts.harvest')
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/layouts/guest.blade.php

````php
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title') · Community Pantry</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="{{ asset('css/app.css') }}" rel="stylesheet">
<link href="{{ asset('css/harvest.css') }}" rel="stylesheet">
<script src="{{ asset('js/app.js') }}" defer></script>
</head>
<body>
<main class="row g-0 min-vh-100">
    <aside class="col-md-6 d-flex align-items-center p-5 text-white" style="background:linear-gradient(135deg,#10261a,#165c3a)">
        <div><h1>Community Pantry</h1><p>Track what comes in and see what your pantry needs.</p></div>
    </aside>
    <section class="col-md-6 d-flex align-items-center justify-content-center p-4">
        <div class="card w-100 p-4" style="max-width:28rem">@yield('content')</div>
    </section>
</main>
</body></html>
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/layouts/harvest.blade.php

````php
@if(request()->ajax())
<div data-page-title="@yield('title','Community Pantry')">@yield('content')</div>
@else
<!doctype html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title','Community Pantry') · Community Pantry</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="{{ asset('css/app.css') }}" rel="stylesheet"><link href="{{ asset('css/harvest.css') }}" rel="stylesheet">
<script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script defer src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script defer src="{{ asset('js/app.js') }}"></script>
</head><body data-login-url="{{ route('login') }}">
<div id="progress" hidden></div>
@include('partials.sidebar')
<div class="harvest-main">
@include('partials.topbar')
@php($resource = \Illuminate\Support\Str::before(request()->route()?->getName() ?? '', '.'))
<main id="app-content" class="container-fluid p-3 p-md-4" tabindex="-1">
@if(in_array($resource, ['items','categories','donations','donors','users']) && request()->routeIs('*.create','*.edit'))
<template id="initial-form" data-list="{{ route($resource.'.index') }}"><div data-page-title="@yield('title')">@yield('content')</div></template>
@else
<div data-page-title="@yield('title','Community Pantry')">@yield('content')</div>
@endif
</main>
</div>
@include('partials.modals')
</body></html>
@endif
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/partials/flash.blade.php

````php
@if(session('success'))<div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle me-2"></i>{{ session('success') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>@endif
@if(session('error'))<div class="alert alert-danger alert-dismissible fade show"><i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>@endif
@if($errors->any())<div class="alert alert-danger"><strong>Please correct the following:</strong><ul class="mb-0 mt-1">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/partials/modals.blade.php

````php
@foreach(['formModal'=>'Details','confirmModal'=>'Confirm','alertModal'=>'Notice'] as $id=>$heading)
<dialog class="harvest-dialog" id="{{ $id }}" aria-labelledby="{{ $id }}Title">
<div class="modal-content">
<div class="modal-header"><h2 class="modal-title fs-5" id="{{ $id }}Title">{{ $heading }}</h2><button type="button" class="btn-close" data-close-dialog aria-label="Close"></button></div>
<div class="modal-body" data-modal-body></div>
@if($id !== 'formModal')<div class="modal-footer">
@if($id==='confirmModal')<button type="button" class="btn btn-light" data-close-dialog>Cancel</button>@endif
<button type="button" class="btn btn-primary" data-modal-action>{{ $id==='confirmModal'?'Confirm':'OK' }}</button>
</div>@endif
</div></dialog>
@endforeach
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/partials/sidebar.blade.php

````php
<aside id="sidebar" class="offcanvas-lg offcanvas-start harvest-sidebar" tabindex="-1" aria-label="Pantry navigation">
<div class="offcanvas-header"><strong>Community Pantry</strong><button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" data-bs-target="#sidebar" aria-label="Close"></button></div>
<nav class="p-3">
<strong class="d-none d-lg-block mb-4"><i class="bi bi-basket2-fill me-2"></i>Community Pantry</strong>
@foreach([
    ['dashboard','Dashboard','speedometer2',true],
    ['items.index','Items','box-seam',true],
    ['categories.index','Categories','tags',true],
    ['donations.index','Donations','gift',true],
    ['donors.index','Donors','people',!auth()->user()->hasRole(\App\Enums\Role::User)],
    ['reports.index','Reports','bar-chart',!auth()->user()->hasRole(\App\Enums\Role::User)],
    ['users.index','Users','person-gear',auth()->user()->isAdmin()],
    ['activity.index','Activity log','clock-history',auth()->user()->isAdmin()],
] as [$route,$label,$icon,$allowed])
@if($allowed)<a class="harvest-link" data-nav href="{{ route($route) }}"><i class="bi bi-{{ $icon }} me-2"></i>{{ $label }} @if($route==='items.index')<span id="low-stock-count" class="badge float-end">{{ $navLowStockCount }}</span>@endif</a>@endif
@endforeach
</nav>
</aside>
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/partials/status.blade.php

````php
@php($status=$item->stockStatus())<span class="badge status-{{ $status }}">{{ ucfirst($status) }}</span>
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/partials/topbar.blade.php

````php
<header class="harvest-topbar d-flex align-items-center gap-3 px-3 px-md-4">
<button class="btn btn-light d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#sidebar" aria-label="Open menu"><i class="bi bi-list"></i></button>
<button class="btn btn-light d-none d-lg-block" data-sidebar-toggle aria-label="Toggle sidebar"><i class="bi bi-list"></i></button>
<strong id="page-title">@yield('title','Community Pantry')</strong>
<span class="badge ms-auto {{ auth()->user()->role->badgeClass() }}">{{ auth()->user()->role->label() }}</span>
<div class="dropdown"><button class="btn avatar dropdown-toggle" data-bs-toggle="dropdown" aria-label="Account menu">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(auth()->user()->name,0,2)) }}</button>
<div class="dropdown-menu dropdown-menu-end"><a class="dropdown-item" href="{{ route('profile.edit') }}">Profile</a>
<form method="post" action="{{ route('logout') }}" data-logout data-confirm-title="Sign out of your account?">@csrf<button class="dropdown-item">Sign out</button></form></div></div>
</header>
````

## Items and categories

### C:/ProjectTrackerSystem/pantryTrackerSystem/app/Http/Controllers/CategoryController.php

````php
<?php
namespace App\Http\Controllers;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
class CategoryController extends Controller {
    public function create() { return $this->edit(new Category); }
    public function edit(Category $category) { return view('categories.form', compact('category')); }
    public function index(){ return view('categories.list',['categories'=>Category::withCount('items')->orderBy('name')->get()]); }
    public function store(StoreCategoryRequest $request){ Category::create($request->validated()); return $this->success('Category created successfully.'); }
    public function update(UpdateCategoryRequest $request,Category $category){ $category->update($request->validated()); return $this->success('Category updated successfully.'); }
    public function destroy(Category $category){ if($category->items()->exists()) return $this->conflict('This category is in use and cannot be deleted.'); $category->delete(); return $this->success('Category deleted successfully.'); }
}
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/app/Http/Controllers/ItemController.php

````php
<?php
namespace App\Http\Controllers;
use App\Http\Requests\StoreItemRequest;
use App\Http\Requests\UpdateItemRequest;
use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;
class ItemController extends Controller {
    public function __construct(private \App\Services\InventoryService $inventory) {}
    public function index(Request $request) {
        $query=Item::with('category')->withCount('donations');
        $query->when($request->filled('search'), fn($q)=>$q->where(fn($x)=>$x->where('name','like','%'.$request->search.'%')->orWhere('description','like','%'.$request->search.'%')));
        $query->when($request->filled('category_id'), fn($q)=>$q->where('category_id',$request->category_id));
        match($request->stock_status){'ok'=>$query->whereColumn('quantity','>','low_stock_threshold'),'low'=>$query->where('quantity','>',0)->whereColumn('quantity','<=','low_stock_threshold'),'out'=>$query->where('quantity',0),default=>null};
        $sort=in_array($request->sort,['name','quantity'])?$request->sort:'name'; $direction=$request->direction==='desc'?'desc':'asc';
        return view('items.index',['items'=>$query->orderBy($sort,$direction)->paginate(10)->withQueryString(),'categories'=>Category::orderBy('name')->get()]);
    }
    public function create(){ return view('items.create',['categories'=>Category::orderBy('name')->get()]); }
    public function store(StoreItemRequest $request){ $item=$this->inventory->createItem($request->validated()); return $this->success('Item created successfully.'); }
    public function show(Item $item){ return view('items.show',['item'=>$item->load('category')->loadCount('donations'),'donations'=>$item->donations()->with('donor')->latest('date_received')->paginate(10)]); }
    public function edit(Item $item){ return view('items.edit',['item'=>$item,'categories'=>Category::orderBy('name')->get()]); }
    public function update(UpdateItemRequest $request,Item $item){ $this->inventory->updateItem($item,$request->validated()); return $this->success('Item updated successfully.'); }
    public function destroy(Item $item){ if(!$this->inventory->deleteItem($item)) return $this->conflict('This item has donation history and cannot be deleted.'); return $this->success('Item deleted successfully.'); }
}
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/app/Http/Requests/StoreCategoryRequest.php

````php
<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class StoreCategoryRequest extends FormRequest {
    public function authorize(): bool { return true; }
    public function rules(): array { return ['name'=>['required','string','max:255','unique:categories,name']]; }
    public function messages(): array { return ['name.unique'=>'That category already exists.']; }
}
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/app/Http/Requests/StoreItemRequest.php

````php
<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class StoreItemRequest extends FormRequest {
    public function authorize(): bool { return true; }
    public function rules(): array { return ['name'=>['required','string','max:255','unique:items,name'],'category_id'=>['nullable','exists:categories,id'],'description'=>['nullable','string'],'unit'=>['required','string','max:50'],'quantity'=>['required','integer','min:0'],'low_stock_threshold'=>['required','integer','min:0']]; }
    public function messages(): array { return ['name.unique'=>'An item with this name already exists.','quantity.min'=>'Initial quantity cannot be negative.']; }
}
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/app/Http/Requests/UpdateCategoryRequest.php

````php
<?php
namespace App\Http\Requests;
use Illuminate\Validation\Rule;
class UpdateCategoryRequest extends StoreCategoryRequest {
    public function rules(): array { return ['name'=>['required','string','max:255',Rule::unique('categories','name')->ignore($this->route('category'))]]; }
}
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/app/Http/Requests/UpdateItemRequest.php

````php
<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class UpdateItemRequest extends StoreItemRequest {
    public function rules(): array { $rules=parent::rules(); $rules['name']=['required','string','max:255',Rule::unique('items','name')->ignore($this->route('item'))]; return $rules; }
}
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/categories/form.blade.php

````php
@extends('layouts.app')
@section('title',$category->exists ? 'Edit category' : 'Add category')
@section('content')
<form method="post" action="{{ $category->exists ? route('categories.update',$category) : route('categories.store') }}">
@csrf @if($category->exists) @method('PUT') @endif
<label for="category-name" class="form-label">Category name</label>
<input class="form-control" id="category-name" name="name" value="{{ $category->name }}" required maxlength="255">
<button class="btn btn-primary mt-3">Save category</button>
</form>
@endsection
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/categories/index.blade.php

````php
@extends('layouts.app') @section('title','Categories') @section('content')<div class="page-heading"><div><h1 class="h3">Categories</h1><p class="text-muted">Organize pantry items into useful groups.</p></div></div><div class="row g-4"><div class="col-lg-4"><div class="card"><div class="card-header"><strong>Add Category</strong></div><div class="card-body"><form method="POST" action="{{ route('categories.store') }}">@csrf<label class="form-label">Name</label><input name="name" class="form-control mb-3" required><button class="btn btn-primary w-100"><i class="bi bi-plus-lg"></i> Add Category</button></form></div></div></div><div class="col-lg-8"><div class="card"><div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Name</th><th>Items</th><th></th></tr></thead><tbody>@foreach($categories as $category)<tr><td><form class="d-flex gap-2" method="POST" action="{{ route('categories.update',$category) }}">@csrf @method('PUT')<input name="name" value="{{ $category->name }}" class="form-control"><button class="btn btn-outline-primary"><i class="bi bi-check-lg"></i></button></form></td><td>{{ $category->items_count }}</td><td class="text-end"><button class="btn btn-sm btn-light text-danger" data-bs-toggle="modal" data-bs-target="#deleteModal" data-delete-url="{{ route('categories.destroy',$category) }}"><i class="bi bi-trash"></i></button></td></tr>@endforeach</tbody></table></div></div></div></div>@endsection
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/categories/list.blade.php

````php
@extends('layouts.app')
@section('title','Categories')
@section('content')
<div class="page-heading"><h1 class="h3">Categories</h1>
@can('create', \App\Models\Category::class)<a class="btn btn-primary" href="{{ route('categories.create') }}"><i class="bi bi-plus-lg"></i> Add category</a>@endcan
</div>
<div class="card table-responsive"><table class="table align-middle mb-0">
<thead><tr><th>Name</th><th>Items</th><th>Actions</th></tr></thead><tbody>
@forelse($categories as $category)
<tr><td>{{ $category->name }}</td><td>{{ $category->items_count }}</td><td>
@can('update',$category)<a class="btn btn-sm btn-light" href="{{ route('categories.edit',$category) }}">Edit</a>@endcan
@can('delete',$category)<button class="btn btn-sm btn-outline-danger" data-delete-url="{{ route('categories.destroy',$category) }}" data-confirm-title="Delete {{ $category->name }}?">Delete</button>@endcan
</td></tr>
@empty<tr><td colspan="3" class="empty-state">No categories found.</td></tr>@endforelse
</tbody></table></div>
@endsection
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/items/_form.blade.php

````php
<div class="row g-3"><div class="col-md-7"><label class="form-label">Item name *</label><input name="name" value="{{ old('name',$item->name) }}" class="form-control @error('name') is-invalid @enderror" required>@error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror</div><div class="col-md-5"><label class="form-label">Category</label><select name="category_id" class="form-select"><option value="">Uncategorized</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id',$item->category_id)==$category->id)>{{ $category->name }}</option>@endforeach</select></div>
<div class="col-12"><label class="form-label">Description</label><textarea name="description" rows="3" class="form-control">{{ old('description',$item->description) }}</textarea></div><div class="col-md-4"><label class="form-label">Unit *</label><input name="unit" value="{{ old('unit',$item->unit) }}" placeholder="pcs, kg, cans" class="form-control" required></div><div class="col-md-4"><label class="form-label">{{ $item->exists?'Current':'Initial' }} quantity *</label><input type="number" min="0" name="quantity" value="{{ old('quantity',$item->quantity??0) }}" class="form-control" required></div><div class="col-md-4"><label class="form-label">Low-stock threshold *</label><input type="number" min="0" name="low_stock_threshold" value="{{ old('low_stock_threshold',$item->low_stock_threshold??10) }}" class="form-control" required></div></div>
<div class="d-flex gap-2 mt-4"><button class="btn btn-primary"><i class="bi bi-check-lg"></i> {{ $item->exists?'Save Changes':'Create Item' }}</button><a class="btn btn-light" href="{{ route('items.index') }}">Cancel</a></div>
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/items/create.blade.php

````php
@extends('layouts.app') @section('title','Add Item') @section('content')<h1 class="h3 mb-4">Add Item</h1><div class="card"><div class="card-body p-4"><form method="POST" action="{{ route('items.store') }}">@csrf @include('items._form',['item'=>new \App\Models\Item])</form></div></div>@endsection
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/items/edit.blade.php

````php
@extends('layouts.app') @section('title','Edit Item') @section('content')<h1 class="h3 mb-4">Edit Item</h1><div class="card"><div class="card-body p-4"><form method="POST" action="{{ route('items.update',$item) }}">@csrf @method('PUT') @include('items._form')</form></div></div>@endsection
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/items/index.blade.php

````php
@extends('layouts.app') @section('title','Items') @section('content')
<div class="page-heading"><div><h1 class="h3">Items</h1><p class="text-muted">Manage pantry inventory and stock levels.</p></div>@can('create',\App\Models\Item::class)<a class="btn btn-primary" href="{{ route('items.create') }}"><i class="bi bi-plus-lg"></i> Add Item</a>@endcan</div>
<form class="filter-card row g-2 mb-4"><div class="col-lg-4"><input class="form-control" name="search" value="{{ request('search') }}" placeholder="Search items..."></div><div class="col-6 col-lg-2"><select class="form-select" name="category_id"><option value="">All categories</option>@foreach($categories as $c)<option value="{{ $c->id }}" @selected(request('category_id')==$c->id)>{{ $c->name }}</option>@endforeach</select></div><div class="col-6 col-lg-2"><select name="stock_status" class="form-select">@foreach([''=>'All stock','ok'=>'OK','low'=>'Low','out'=>'Out'] as $v=>$l)<option value="{{ $v }}" @selected(request('stock_status')===$v)>{{ $l }}</option>@endforeach</select></div><div class="col-6 col-lg-2"><select name="sort" class="form-select"><option value="name">Sort: Name</option><option value="quantity" @selected(request('sort')==='quantity')>Sort: Quantity</option></select></div><div class="col-6 col-lg-2 d-flex gap-1"><button class="btn btn-primary flex-grow-1"><i class="bi bi-funnel"></i></button><a href="{{ route('items.index') }}" class="btn btn-light">Reset</a></div></form>
<div class="card"><div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Item</th><th>Category</th><th>Stock</th><th>Threshold</th><th>Status</th><th></th></tr></thead><tbody>@forelse($items as $item)<tr class="{{ $item->isLowStock()?'low-stock-row':'' }}"><td><a class="fw-semibold text-decoration-none" href="{{ route('items.show',$item) }}">{{ $item->name }}</a><small class="d-block text-muted">{{ Str::limit($item->description,45) }}</small></td><td>{{ $item->category?->name??'—' }}</td><td><strong>{{ $item->quantity }}</strong> {{ $item->unit }}</td><td>{{ $item->low_stock_threshold }}</td><td>@include('partials.status')</td><td class="text-end text-nowrap">@can('update',$item)<a class="btn btn-sm btn-light" href="{{ route('items.edit',$item) }}"><i class="bi bi-pencil"></i></a>@endcan @can('delete',$item)<button class="btn btn-sm btn-light text-danger" data-confirm-title="Delete {{ $item->name ?? ('donation #'.$item->id) }}?" data-delete-url="{{ route('items.destroy',$item) }}"><i class="bi bi-trash"></i></button>@endcan</td></tr>@empty<tr><td colspan="6" class="empty-state">No items found.</td></tr>@endforelse</tbody></table></div>@if($items->hasPages())<div class="card-footer">{{ $items->links() }}</div>@endif</div>@endsection
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/items/show.blade.php

````php
@extends('layouts.app') @section('title',$item->name) @section('content')<div class="page-heading"><div><a href="{{ route('items.index') }}" class="small text-muted text-decoration-none"><i class="bi bi-arrow-left"></i> Items</a><h1 class="h3 mt-2">{{ $item->name }} @include('partials.status')</h1></div><div>@can('update',$item)<a class="btn btn-outline-primary" href="{{ route('items.edit',$item) }}"><i class="bi bi-pencil"></i> Edit</a>@endcan @can('create',\App\Models\Donation::class)<a class="btn btn-primary" href="{{ route('donations.create',['item_id'=>$item]) }}"><i class="bi bi-gift"></i> Record Donation</a>@endcan</div></div><div class="row g-4"><div class="col-md-5"><div class="card"><div class="card-body"><dl class="row mb-0"><dt class="col-5">Current stock</dt><dd class="col-7 fs-4 fw-bold text-primary">{{ $item->quantity }} {{ $item->unit }}</dd><dt class="col-5">Category</dt><dd class="col-7">{{ $item->category?->name??'Uncategorized' }}</dd><dt class="col-5">Threshold</dt><dd class="col-7">{{ $item->low_stock_threshold }} {{ $item->unit }}</dd><dt class="col-5">Description</dt><dd class="col-7">{{ $item->description??'—' }}</dd></dl></div></div></div><div class="col-md-7"><div class="card"><div class="card-header"><strong>Donation History</strong></div><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Date</th><th>Donor</th><th>Quantity</th></tr></thead><tbody>@forelse($donations as $d)<tr><td>{{ $d->date_received->format('M j, Y') }}</td><td>{{ $d->donor->name }}</td><td>+{{ $d->quantity }}</td></tr>@empty<tr><td colspan="3" class="empty-state">No donation history.</td></tr>@endforelse</tbody></table></div><div class="card-footer">{{ $donations->links() }}</div></div></div></div>@endsection
````

## Donors, donations and inventory

### C:/ProjectTrackerSystem/pantryTrackerSystem/app/Http/Controllers/DonationController.php

````php
<?php
namespace App\Http\Controllers;
use App\Http\Requests\StoreDonationRequest;
use App\Http\Requests\UpdateDonationRequest;
use App\Models\Donation;
use App\Models\Donor;
use App\Models\Item;
use App\Services\InventoryService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
class DonationController extends Controller {
    public function __construct(private InventoryService $inventory) {}
    public function index(Request $request){
        $query=Donation::with(['donor','item']);
        $query->when($request->filled('search'),fn($q)=>$q->where(fn($x)=>$x->whereHas('donor',fn($d)=>$d->where('name','like','%'.$request->search.'%'))->orWhereHas('item',fn($i)=>$i->where('name','like','%'.$request->search.'%'))));
        $query->when($request->filled('item_id'),fn($q)=>$q->where('item_id',$request->item_id))->when($request->filled('donor_id'),fn($q)=>$q->where('donor_id',$request->donor_id))->when($request->filled('from'),fn($q)=>$q->whereDate('date_received','>=',$request->from))->when($request->filled('to'),fn($q)=>$q->whereDate('date_received','<=',$request->to));
        return view('donations.index',['donations'=>$query->latest('date_received')->latest()->paginate(10)->withQueryString(),'items'=>Item::orderBy('name')->get(),'donors'=>Donor::orderBy('name')->get()]);
    }
    public function create(Request $request){ return view('donations.create',['donation'=>new Donation(['item_id'=>$request->item_id,'date_received'=>today()]),'items'=>Item::orderBy('name')->get(),'donors'=>Donor::orderBy('name')->get()]); }
    public function store(StoreDonationRequest $request){ $this->inventory->createDonation($request->validated()); return $this->success('Donation recorded and inventory updated.'); }
    public function show(Donation $donation){ return view('donations.show',['donation'=>$donation->load(['donor','item'])]); }
    public function edit(Donation $donation){ return view('donations.edit',['donation'=>$donation,'items'=>Item::orderBy('name')->get(),'donors'=>Donor::orderBy('name')->get()]); }
    public function update(UpdateDonationRequest $request,Donation $donation){ $this->inventory->updateDonation($donation,$request->validated()); return $this->success('Donation and inventory updated successfully.'); }
    public function destroy(Donation $donation){ try{$this->inventory->deleteDonation($donation);}catch(ValidationException $e){return $this->conflict(collect($e->errors())->flatten()->first());} return $this->success('Donation deleted and inventory reversed.'); }
}
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/app/Http/Controllers/DonorController.php

````php
<?php
namespace App\Http\Controllers;
use App\Http\Requests\StoreDonorRequest;
use App\Http\Requests\UpdateDonorRequest;
use App\Models\Donor;
use Illuminate\Http\Request;
class DonorController extends Controller {
    public function index(Request $request){ $donors=Donor::withCount('donations')->when($request->filled('search'),fn($q)=>$q->where(fn($x)=>$x->where('name','like','%'.$request->search.'%')->orWhere('email','like','%'.$request->search.'%')->orWhere('contact_number','like','%'.$request->search.'%')))->orderBy('name')->paginate(10)->withQueryString(); return view('donors.index',compact('donors')); }
    public function create(){ return view('donors.create'); }
    public function store(StoreDonorRequest $request){ $donor=Donor::create($request->validated()); return $this->success('Donor added successfully.', ['donor'=>$donor->only(['id','name'])]); }
    public function show(Donor $donor){ return view('donors.show',['donor'=>$donor->loadCount('donations'),'donations'=>$donor->donations()->with('item')->latest('date_received')->paginate(10)]); }
    public function edit(Donor $donor){ return view('donors.edit',compact('donor')); }
    public function update(UpdateDonorRequest $request,Donor $donor){ $donor->update($request->validated()); return $this->success('Donor updated successfully.'); }
    public function destroy(Donor $donor){ if($donor->donations()->exists()) return $this->conflict('This donor has donation history and cannot be deleted.'); $donor->delete(); return $this->success('Donor deleted successfully.'); }
}
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/app/Http/Requests/StoreDonationRequest.php

````php
<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class StoreDonationRequest extends FormRequest {
    public function authorize(): bool { return true; }
    public function rules(): array { return ['donor_id'=>['required','exists:donors,id'],'item_id'=>['required','exists:items,id,deleted_at,NULL'],'quantity'=>['required','integer','min:1'],'date_received'=>['required','date','before_or_equal:today'],'notes'=>['nullable','string']]; }
    public function messages(): array { return ['date_received.before_or_equal'=>'The received date cannot be in the future.','quantity.min'=>'Donation quantity must be at least 1.']; }
}
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/app/Http/Requests/StoreDonorRequest.php

````php
<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class StoreDonorRequest extends FormRequest {
    public function authorize(): bool { return true; }
    public function rules(): array { return ['name'=>['required','string','max:255'],'contact_number'=>['nullable','string','max:50'],'email'=>['nullable','email','max:255'],'address'=>['nullable','string'],'type'=>['required','in:individual,organization,anonymous']]; }
    public function messages(): array { return ['type.in'=>'Please choose a valid donor type.']; }
}
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/app/Http/Requests/UpdateDonationRequest.php

````php
<?php
namespace App\Http\Requests;
class UpdateDonationRequest extends StoreDonationRequest {}
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/app/Http/Requests/UpdateDonorRequest.php

````php
<?php
namespace App\Http\Requests;
class UpdateDonorRequest extends StoreDonorRequest {}
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/app/Services/InventoryService.php

````php
<?php

namespace App\Services;

use App\Models\Donation;
use App\Models\Item;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InventoryService
{
    public function createItem(array $data): Item
    {
        return DB::transaction(fn () => Item::create($data + ['created_by'=>auth()->id()]));
    }

    public function updateItem(Item $item, array $data): void
    {
        DB::transaction(function () use ($item, $data) {
            Item::lockForUpdate()->findOrFail($item->id)->update($data + ['updated_by'=>auth()->id()]);
        }, 3);
    }

    public function deleteItem(Item $item): bool
    {
        return DB::transaction(function () use ($item) {
            $item = Item::lockForUpdate()->findOrFail($item->id);
            return ! $item->donations()->exists() && $item->delete();
        }, 3);
    }

    public function createDonation(array $data): Donation
    {
        return DB::transaction(function () use ($data) {
            $item = Item::lockForUpdate()->findOrFail($data['item_id']);
            $donation = Donation::create($data + ['created_by'=>auth()->id()]);
            $item->increment('quantity', $data['quantity']);
            return $donation->load(['donor', 'item']);
        });
    }

    public function updateDonation(Donation $donation, array $data): Donation
    {
        return DB::transaction(function () use ($donation, $data) {
            $donation = Donation::lockForUpdate()->findOrFail($donation->id);
            $ids = collect([$donation->item_id, (int) $data['item_id']])->unique()->sort()->values();
            $items = Item::withTrashed()->whereIn('id', $ids)->orderBy('id')->lockForUpdate()->get()->keyBy('id');
            $oldItem = $items[$donation->item_id];
            $newItem = $items[(int) $data['item_id']];
            if ($newItem->trashed()) {
                throw ValidationException::withMessages(['item_id'=>'Choose an available inventory item.']);
            }
            if ($oldItem->quantity < $donation->quantity) {
                throw ValidationException::withMessages(['quantity' => 'This edit cannot reverse the old donation because current stock is too low.']);
            }
            $oldItem->decrement('quantity', $donation->quantity);
            $newItem->increment('quantity', $data['quantity']);
            $donation->update($data);
            return $donation->fresh(['donor', 'item']);
        });
    }

    public function deleteDonation(Donation $donation): void
    {
        DB::transaction(function () use ($donation) {
            $donation = Donation::lockForUpdate()->findOrFail($donation->id);
            $item = Item::withTrashed()->lockForUpdate()->findOrFail($donation->item_id);
            if ($item->quantity < $donation->quantity) {
                throw ValidationException::withMessages(['donation' => 'Donation cannot be deleted because reversing it would make stock negative.']);
            }
            $item->decrement('quantity', $donation->quantity);
            $donation->delete();
        });
    }
}
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/donations/_form.blade.php

````php
<div class="row g-3"><div class="col-md-6"><label class="form-label">Donor *</label><select name="donor_id" class="form-select" required><option value="">Choose donor</option>@foreach($donors as $donor)<option value="{{ $donor->id }}" @selected(old('donor_id',$donation->donor_id)==$donor->id)>{{ $donor->name }}</option>@endforeach</select><small><a href="{{ route('donors.create') }}">Add a new donor</a></small></div><div class="col-md-6"><label class="form-label">Item *</label><select name="item_id" class="form-select" required><option value="">Choose item</option>@foreach($items as $item)<option value="{{ $item->id }}" @selected(old('item_id',$donation->item_id)==$item->id)>{{ $item->name }} ({{ $item->quantity }} {{ $item->unit }})</option>@endforeach</select></div><div class="col-md-6"><label class="form-label">Quantity *</label><input type="number" min="1" name="quantity" value="{{ old('quantity',$donation->quantity??1) }}" class="form-control" required></div><div class="col-md-6"><label class="form-label">Date received *</label><input type="date" max="{{ today()->format('Y-m-d') }}" name="date_received" value="{{ old('date_received',optional($donation->date_received)->format('Y-m-d')??today()->format('Y-m-d')) }}" class="form-control" required></div><div class="col-12"><label class="form-label">Notes</label><textarea name="notes" rows="3" class="form-control">{{ old('notes',$donation->notes) }}</textarea></div></div><div class="mt-4"><button class="btn btn-primary"><i class="bi bi-check-lg"></i> {{ $donation->exists?'Save Changes':'Record Donation' }}</button> <a class="btn btn-light" href="{{ route('donations.index') }}">Cancel</a></div>
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/donations/create.blade.php

````php
@extends('layouts.app') @section('title','Record Donation') @section('content')<h1 class="h3 mb-4">Record Donation</h1><div class="card"><div class="card-body p-4"><form method="POST" action="{{ route('donations.store') }}">@csrf @include('donations._form')</form></div></div>@endsection
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/donations/edit.blade.php

````php
@extends('layouts.app') @section('title','Edit Donation') @section('content')<h1 class="h3 mb-4">Edit Donation</h1><div class="alert alert-info"><i class="bi bi-info-circle me-2"></i>Changing the item or quantity automatically corrects inventory.</div><div class="card"><div class="card-body p-4"><form method="POST" action="{{ route('donations.update',$donation) }}">@csrf @method('PUT') @include('donations._form')</form></div></div>@endsection
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/donations/index.blade.php

````php
@extends('layouts.app') @section('title','Donations') @section('content')<div class="page-heading"><div><h1 class="h3">Donations</h1><p class="text-muted">Track everything received by the pantry.</p></div>@can('create',\App\Models\Donation::class)<a class="btn btn-primary" href="{{ route('donations.create') }}"><i class="bi bi-gift"></i> Record Donation</a>@endcan</div><form class="filter-card row g-2 mb-4"><div class="col-lg-3"><input name="search" value="{{ request('search') }}" class="form-control" placeholder="Donor or item..."></div><div class="col-6 col-lg-2"><select name="item_id" class="form-select"><option value="">All items</option>@foreach($items as $i)<option value="{{ $i->id }}" @selected(request('item_id')==$i->id)>{{ $i->name }}</option>@endforeach</select></div><div class="col-6 col-lg-2"><select name="donor_id" class="form-select"><option value="">All donors</option>@foreach($donors as $d)<option value="{{ $d->id }}" @selected(request('donor_id')==$d->id)>{{ $d->name }}</option>@endforeach</select></div><div class="col-6 col-lg-2"><input type="date" name="from" value="{{ request('from') }}" class="form-control" title="From"></div><div class="col-6 col-lg-2"><input type="date" name="to" value="{{ request('to') }}" class="form-control" title="To"></div><div class="col-lg-1 d-flex gap-1"><button class="btn btn-primary"><i class="bi bi-funnel"></i></button><a href="{{ route('donations.index') }}" class="btn btn-light"><i class="bi bi-x-lg"></i></a></div></form><div class="card"><div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Date</th><th>Donor</th><th>Item</th><th>Quantity</th><th>Notes</th><th></th></tr></thead><tbody>@forelse($donations as $d)<tr><td>{{ $d->date_received->format('M j, Y') }}</td><td>{{ $d->donor->name }}</td><td>{{ $d->item->name }}</td><td class="text-success fw-semibold">+{{ $d->quantity }} {{ $d->item->unit }}</td><td>{{ Str::limit($d->notes,30) }}</td><td class="text-end text-nowrap"><a class="btn btn-sm btn-light" href="{{ route('donations.show',$d) }}"><i class="bi bi-eye"></i></a> @can('update',$d)<a class="btn btn-sm btn-light" href="{{ route('donations.edit',$d) }}"><i class="bi bi-pencil"></i></a>@endcan @can('delete',$d)<button class="btn btn-sm btn-light text-danger" data-confirm-title="Delete {{ $d->name ?? ('donation #'.$d->id) }}?" data-delete-url="{{ route('donations.destroy',$d) }}"><i class="bi bi-trash"></i></button>@endcan</td></tr>@empty<tr><td colspan="6" class="empty-state">No donations found.</td></tr>@endforelse</tbody></table></div><div class="card-footer">{{ $donations->links() }}</div></div>@endsection
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/donations/show.blade.php

````php
@extends('layouts.app') @section('title','Donation Details') @section('content')<div class="page-heading"><div><a href="{{ route('donations.index') }}" class="small text-muted text-decoration-none"><i class="bi bi-arrow-left"></i> Donations</a><h1 class="h3 mt-2">Donation Details</h1></div>@can('update',$donation)<a class="btn btn-outline-primary" href="{{ route('donations.edit',$donation) }}"><i class="bi bi-pencil"></i> Edit</a>@endcan</div><div class="card"><div class="card-body p-4"><dl class="row mb-0"><dt class="col-sm-3">Date received</dt><dd class="col-sm-9">{{ $donation->date_received->format('F j, Y') }}</dd><dt class="col-sm-3">Donor</dt><dd class="col-sm-9">@can('view',$donation->donor)<a href="{{ route('donors.show',$donation->donor) }}">{{ $donation->donor->name }}</a>@else {{ $donation->donor->name }}@endcan</dd><dt class="col-sm-3">Item</dt><dd class="col-sm-9"><a href="{{ route('items.show',$donation->item) }}">{{ $donation->item->name }}</a></dd><dt class="col-sm-3">Quantity</dt><dd class="col-sm-9 fw-bold text-success">+{{ $donation->quantity }} {{ $donation->item->unit }}</dd><dt class="col-sm-3">Notes</dt><dd class="col-sm-9">{{ $donation->notes??'—' }}</dd></dl></div></div>@endsection
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/donors/_form.blade.php

````php
<div class="row g-3"><div class="col-md-8"><label class="form-label">Name *</label><input name="name" value="{{ old('name',$donor->name) }}" class="form-control" required></div><div class="col-md-4"><label class="form-label">Type *</label><select name="type" class="form-select">@foreach(['individual'=>'Individual','organization'=>'Organization','anonymous'=>'Anonymous'] as $v=>$l)<option value="{{ $v }}" @selected(old('type',$donor->type??'individual')===$v)>{{ $l }}</option>@endforeach</select></div><div class="col-md-6"><label class="form-label">Contact number</label><input name="contact_number" value="{{ old('contact_number',$donor->contact_number) }}" class="form-control"></div><div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" value="{{ old('email',$donor->email) }}" class="form-control"></div><div class="col-12"><label class="form-label">Address</label><textarea name="address" class="form-control" rows="3">{{ old('address',$donor->address) }}</textarea></div></div><div class="mt-4"><button class="btn btn-primary"><i class="bi bi-check-lg"></i> {{ $donor->exists?'Save Changes':'Add Donor' }}</button> <a class="btn btn-light" href="{{ route('donors.index') }}">Cancel</a></div>
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/donors/create.blade.php

````php
@extends('layouts.app') @section('title','Add Donor') @section('content')<h1 class="h3 mb-4">Add Donor</h1><div class="card"><div class="card-body p-4"><form method="POST" action="{{ route('donors.store') }}">@csrf @include('donors._form',['donor'=>new \App\Models\Donor])</form></div></div>@endsection
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/donors/edit.blade.php

````php
@extends('layouts.app') @section('title','Edit Donor') @section('content')<h1 class="h3 mb-4">Edit Donor</h1><div class="card"><div class="card-body p-4"><form method="POST" action="{{ route('donors.update',$donor) }}">@csrf @method('PUT') @include('donors._form')</form></div></div>@endsection
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/donors/index.blade.php

````php
@extends('layouts.app') @section('title','Donors') @section('content')<div class="page-heading"><div><h1 class="h3">Donors</h1><p class="text-muted">People and organizations supporting the pantry.</p></div>@can('create',\App\Models\Donor::class)<a class="btn btn-primary" href="{{ route('donors.create') }}"><i class="bi bi-person-plus"></i> Add Donor</a>@endcan</div><form class="filter-card d-flex gap-2 mb-4"><input name="search" value="{{ request('search') }}" class="form-control" placeholder="Search name, email, or contact..."><button class="btn btn-primary"><i class="bi bi-search"></i></button><a href="{{ route('donors.index') }}" class="btn btn-light">Reset</a></form><div class="card"><div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Name</th><th>Type</th><th>Contact</th><th>Donations</th><th></th></tr></thead><tbody>@forelse($donors as $donor)<tr><td><a class="fw-semibold text-decoration-none" href="{{ route('donors.show',$donor) }}">{{ $donor->name }}</a><small class="d-block text-muted">{{ $donor->email }}</small></td><td><span class="badge bg-light text-dark">{{ ucfirst($donor->type) }}</span></td><td>{{ $donor->contact_number??'—' }}</td><td>{{ $donor->donations_count }}</td><td class="text-end">@can('update',$donor)<a class="btn btn-sm btn-light" href="{{ route('donors.edit',$donor) }}"><i class="bi bi-pencil"></i></a>@endcan @can('delete',$donor)<button class="btn btn-sm btn-light text-danger" data-confirm-title="Delete {{ $donor->name ?? ('donation #'.$donor->id) }}?" data-delete-url="{{ route('donors.destroy',$donor) }}"><i class="bi bi-trash"></i></button>@endcan</td></tr>@empty<tr><td colspan="5" class="empty-state">No donors found.</td></tr>@endforelse</tbody></table></div><div class="card-footer">{{ $donors->links() }}</div></div>@endsection
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/donors/show.blade.php

````php
@extends('layouts.app') @section('title',$donor->name) @section('content')<div class="page-heading"><div><a href="{{ route('donors.index') }}" class="small text-muted text-decoration-none"><i class="bi bi-arrow-left"></i> Donors</a><h1 class="h3 mt-2">{{ $donor->name }}</h1></div><a class="btn btn-outline-primary" href="{{ route('donors.edit',$donor) }}"><i class="bi bi-pencil"></i> Edit</a></div><div class="row g-4"><div class="col-md-4"><div class="card"><div class="card-body"><p><strong>Type</strong><br>{{ ucfirst($donor->type) }}</p><p><strong>Contact</strong><br>{{ $donor->contact_number??'—' }}</p><p><strong>Email</strong><br>{{ $donor->email??'—' }}</p><p class="mb-0"><strong>Address</strong><br>{{ $donor->address??'—' }}</p></div></div></div><div class="col-md-8"><div class="card"><div class="card-header"><strong>Donations ({{ $donor->donations_count }})</strong></div><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Date</th><th>Item</th><th>Quantity</th></tr></thead><tbody>@forelse($donations as $d)<tr><td>{{ $d->date_received->format('M j, Y') }}</td><td>{{ $d->item->name }}</td><td>{{ $d->quantity }} {{ $d->item->unit }}</td></tr>@empty<tr><td colspan="3" class="empty-state">No donations yet.</td></tr>@endforelse</tbody></table></div><div class="card-footer">{{ $donations->links() }}</div></div></div></div>@endsection
````

## Dashboard, reports and administration

### C:/ProjectTrackerSystem/pantryTrackerSystem/app/Http/Controllers/ActivityLogController.php

````php
<?php
namespace App\Http\Controllers;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
class ActivityLogController extends Controller
{
    public function __invoke(Request $request)
    {
        $filters = $request->validate(['search'=>'nullable|string|max:255','user_id'=>'nullable|integer','action'=>'nullable|string|max:50']);
        $logs = ActivityLog::with('user')
            ->when($filters['search'] ?? null, fn ($query, $value) => $query->where('description','like','%'.$value.'%'))
            ->when($filters['user_id'] ?? null, fn ($query, $value) => $query->where('user_id',$value))
            ->when($filters['action'] ?? null, fn ($query, $value) => $query->where('action',$value))
            ->latest('id')->paginate(20)->withQueryString();
        return view('activity.index',['logs'=>$logs,'users'=>User::withTrashed()->orderBy('name')->get()]);
    }
}
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/app/Http/Controllers/DashboardController.php

````php
<?php
namespace App\Http\Controllers;
use App\Models\Donation;
use App\Models\Donor;
use App\Models\Item;
class DashboardController extends Controller {
    public function __invoke(){ return view('dashboard',['itemCount'=>Item::count(),'totalStock'=>Item::sum('quantity'),'donationCount'=>Donation::count(),'donorCount'=>Donor::count(),'lowStockItems'=>Item::with('category')->lowStock()->orderBy('quantity')->get(),'recentDonations'=>Donation::with(['donor','item'])->latest('date_received')->latest()->limit(5)->get()]); }
}
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/app/Http/Controllers/ReportController.php

````php
<?php
namespace App\Http\Controllers;
use App\Models\Category;
use App\Models\Donation;
use App\Models\Donor;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class ReportController extends Controller {
    private function filtered(Request $request){ return Donation::with(['donor','item'])->when($request->filled('from'),fn($q)=>$q->whereDate('date_received','>=',$request->from))->when($request->filled('to'),fn($q)=>$q->whereDate('date_received','<=',$request->to)); }
    public function index(Request $request){
        $months=collect(range(11,0))->map(fn($n)=>now()->startOfMonth()->subMonths($n));
        $monthlyRaw=Donation::selectRaw("SUBSTR(date_received, 1, 7) as month, SUM(quantity) as total")->whereDate('date_received','>=',$months->first()->copy()->startOfMonth())->groupBy('month')->pluck('total','month');
        $topDonors=Donor::withSum('donations','quantity')->orderByDesc('donations_sum_quantity')->limit(5)->get();
        $categorySummary=Category::withSum('items as total','quantity')->orderBy('name')->get();
        return view('reports.index',['itemCount'=>Item::count(),'totalStock'=>Item::sum('quantity'),'donationCount'=>Donation::count(),'donorCount'=>Donor::count(),'lowStockCount'=>Item::lowStock()->count(),'donations'=>$this->filtered($request)->latest('date_received')->paginate(15)->withQueryString(),'monthLabels'=>$months->map->format('M Y'),'monthValues'=>$months->map(fn($m)=>(int)($monthlyRaw[$m->format('Y-m')]??0)),'topDonors'=>$topDonors,'categorySummary'=>$categorySummary]);
    }
    public function export(Request $request){ $file='donation-history-'.now()->format('Y-m-d').'.csv'; return response()->streamDownload(function()use($request){$out=fopen('php://output','w'); fputcsv($out,['Date Received','Donor','Item','Quantity','Unit','Notes']); $this->filtered($request)->orderBy('date_received')->chunk(500,function($rows)use($out){foreach($rows as $d)fputcsv($out,[$d->date_received->format('Y-m-d'),$d->donor->name,$d->item->name,$d->quantity,$d->item->unit,$d->notes]);}); fclose($out);},$file,['Content-Type'=>'text/csv']); }
}
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/app/Http/Controllers/UserManagementController.php

````php
<?php
namespace App\Http\Controllers;
use App\Enums\Role;
use App\Models\User;
use App\Services\UserAdministration;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserManagementController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate(['search'=>'nullable|string|max:255','role'=>['nullable',Rule::enum(Role::class)],'status'=>'nullable|in:active,inactive']);
        $users = User::query()
            ->when($filters['search'] ?? null, fn ($query,$value) => $query->where(fn ($q) => $q->where('name','like','%'.$value.'%')->orWhere('email','like','%'.$value.'%')))
            ->when($filters['role'] ?? null, fn ($query,$role) => $query->where('role',$role))
            ->when($filters['status'] ?? null, fn ($query,$status) => $query->where('is_active',$status === 'active'))
            ->orderBy('name')->orderBy('id')->paginate(10)->withQueryString();
        return view('users.index', compact('users'));
    }
    public function create() { return $this->edit(new User); }
    public function edit(User $user) { return view('users.form', compact('user')); }
    public function store(Request $request, UserAdministration $service) { return $this->update($request,new User,$service); }
    public function update(Request $request, User $user, UserAdministration $service)
    {
        $data = $request->validate([
            'name'=>'required|string|max:255',
            'email'=>['required','email','max:255',Rule::unique('users')->ignore($user)],
            'role'=>['required',Rule::enum(Role::class)],
            'is_active'=>'required|boolean',
            'password'=>[$user->exists ? 'nullable' : 'required','confirmed',Password::defaults()],
        ]);
        $service->save($request->user(),$user,$data);
        return $this->success('User saved.');
    }
    public function destroy(Request $request, User $user, UserAdministration $service)
    {
        $service->save($request->user(),$user,delete:true);
        return $this->success('User deleted.');
    }
}
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/app/Services/ActivityLogger.php

````php
<?php
namespace App\Services;
use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
class ActivityLogger
{
    public function record(string $action, Model $subject): void
    {
        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'subject_type' => $subject->getMorphClass(),
            'subject_id' => $subject->getKey(),
            'description' => ucfirst($action).' '.class_basename($subject).' #'.$subject->getKey(),
            'ip_address' => request()->ip(),
        ]);
    }
}
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/app/Services/UserAdministration.php

````php
<?php
namespace App\Services;
use App\Enums\Role;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
class UserAdministration
{
    public function save(User $actor, User $target, array $data = [], bool $delete = false): User
    {
        return DB::transaction(function () use ($actor, $target, $data, $delete) {
            $admins = User::where('role', Role::Admin->value)->where('is_active', true)->orderBy('id')->lockForUpdate()->get();
            $target = $target->exists ? User::lockForUpdate()->findOrFail($target->id) : $target;
            $role = isset($data['role']) ? Role::from($data['role']) : $target->role;
            $active = isset($data['is_active']) ? (bool) $data['is_active'] : $target->is_active;
            if ($delete || $role !== Role::Admin || ! $active) {
                if ($actor->is($target)) {
                    throw ValidationException::withMessages(['role'=>'You cannot delete, deactivate, or demote your own account.']);
                }
                if ($admins->count() === 1 && $admins->first()->is($target)) {
                    throw ValidationException::withMessages(['role'=>'The last active admin cannot be removed.']);
                }
            }
            if ($delete) {
                $target->delete();
                return $target;
            }
            $target->fill(array_filter($data, fn ($value) => $value !== null));
            $target->role = $role;
            $target->is_active = $active;
            $target->save();
            return $target;
        }, 3);
    }
}
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/activity/index.blade.php

````php
@extends('layouts.app')
@section('title','Activity log')
@section('content')
<h1 class="h3">Activity log</h1>
<form class="filter-card d-flex flex-wrap gap-2 mb-3">
<input class="form-control" name="search" placeholder="Search activity" value="{{ request('search') }}">
<select class="form-select" name="user_id"><option value="">All users</option>@foreach($users as $user)<option value="{{ $user->id }}" @selected(request('user_id') == $user->id)>{{ $user->name }}</option>@endforeach</select>
<select class="form-select" name="action"><option value="">All actions</option>@foreach(['create','update','delete','login','logout'] as $action)<option @selected(request('action') === $action)>{{ $action }}</option>@endforeach</select>
<button class="btn btn-primary">Filter</button><a class="btn btn-light" href="{{ route('activity.index') }}">Reset</a>
</form>
<div class="card table-responsive"><table class="table"><thead><tr><th>When</th><th>User</th><th>Action</th><th>Details</th><th>IP</th></tr></thead><tbody>
@forelse($logs as $log)<tr><td>{{ $log->created_at }}</td><td>{{ $log->user?->name ?? 'Guest' }}</td><td>{{ $log->action }}</td><td>{{ $log->description }}</td><td>{{ $log->ip_address }}</td></tr>@empty<tr><td colspan="5">No activity found.</td></tr>@endforelse
</tbody></table>{{ $logs->links() }}</div>
@endsection
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/dashboard.blade.php

````php
@extends('layouts.app') @section('title','Dashboard') @section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4"><div><h1 class="h3 mb-1">Pantry Dashboard</h1><p class="text-muted mb-0">A quick look at the pantry today.</p></div><div class="d-flex gap-2">@can('create',\App\Models\Item::class)<a class="btn btn-outline-primary" href="{{ route('items.create') }}"><i class="bi bi-plus-lg"></i> Add Item</a>@endcan @can('create',\App\Models\Donation::class)<a class="btn btn-primary" href="{{ route('donations.create') }}"><i class="bi bi-gift"></i> Record Donation</a>@endcan</div></div>
<div class="row g-3 mb-4">@foreach([['bi-box-seam','Item Types',$itemCount],['bi-stack','Units in Stock',number_format($totalStock)],['bi-gift','Donations',$donationCount],['bi-people','Donors',$donorCount]] as [$icon,$label,$value])<div class="col-6 col-lg-3"><div class="card stat-card h-100"><div class="card-body"><i class="bi {{ $icon }} stat-icon"></i><div class="stat-value">{{ $value }}</div><div class="text-muted">{{ $label }}</div></div></div></div>@endforeach</div>
<div class="row g-4"><div class="col-lg-7"><div class="card h-100"><div class="card-header d-flex justify-content-between"><strong><i class="bi bi-exclamation-triangle text-warning me-2"></i>Low Stock Alerts</strong><span class="badge text-bg-warning">{{ $lowStockItems->count() }}</span></div><div class="card-body p-0"><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Item</th><th>Stock</th><th>Status</th><th></th></tr></thead><tbody>@forelse($lowStockItems as $item)<tr class="low-stock-row"><td><strong>{{ $item->name }}</strong><small class="d-block text-muted">{{ $item->category?->name ?? 'Uncategorized' }}</small></td><td>{{ $item->quantity }} {{ $item->unit }}</td><td>@include('partials.status')</td><td class="text-end">@can('create',\App\Models\Donation::class)<a class="btn btn-sm btn-primary" href="{{ route('donations.create',['item_id'=>$item]) }}">Donate</a>@endcan</td></tr>@empty<tr><td colspan="4" class="empty-state">All items are well stocked.</td></tr>@endforelse</tbody></table></div></div></div></div>
@can('viewAny', \App\Models\Donor::class)<div class="col-lg-5"><div class="card h-100"><div class="card-header"><strong><i class="bi bi-clock-history me-2"></i>Recent Donations</strong></div><div class="list-group list-group-flush">@forelse($recentDonations as $d)<a href="{{ route('donations.show',$d) }}" class="list-group-item list-group-item-action py-3"><div class="d-flex justify-content-between"><strong>{{ $d->item->name }}</strong><span class="text-success fw-semibold">+{{ $d->quantity }}</span></div><small class="text-muted">{{ $d->donor->name }} · {{ $d->date_received->format('M j, Y') }}</small></a>@empty<div class="empty-state">No donations yet.</div>@endforelse</div></div></div>@endcan</div>
@endsection
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/reports/index.blade.php

````php
@extends('layouts.app') @section('title','Reports') @section('content')<div class="page-heading no-print"><div><h1 class="h3">Reports & History</h1><p class="text-muted">Inventory trends and donation activity.</p></div><button onclick="window.print()" class="btn btn-outline-primary"><i class="bi bi-printer"></i> Print</button></div><div class="row g-3 mb-4">@foreach([['Item Types',$itemCount],['Units in Stock',number_format($totalStock)],['Donations',$donationCount],['Donors',$donorCount],['Low Stock',$lowStockCount]] as [$label,$value])<div class="col-6 col-lg"><div class="card stat-card"><div class="card-body"><div class="stat-value">{{ $value }}</div><div class="text-muted small">{{ $label }}</div></div></div></div>@endforeach</div>
<div class="row g-4 mb-4"><div class="col-lg-8"><div class="card h-100"><div class="card-header"><strong>Donations per Month</strong></div><div class="card-body"><canvas id="monthlyChart" data-labels="{{ $monthLabels->toJson() }}" data-values="{{ $monthValues->toJson() }}" height="110"></canvas></div></div></div><div class="col-lg-4"><div class="card h-100"><div class="card-header"><strong>Top Donors</strong></div><ol class="list-group list-group-numbered list-group-flush">@foreach($topDonors as $donor)<li class="list-group-item d-flex justify-content-between"><span>{{ $donor->name }}</span><strong>{{ number_format($donor->donations_sum_quantity??0) }}</strong></li>@endforeach</ol></div></div></div>
<div class="card mb-4"><div class="card-header"><strong>Inventory by Category</strong></div><div class="card-body"><div class="row g-3">@foreach($categorySummary as $c)<div class="col-6 col-md-4 col-lg-2"><div class="category-stat"><strong>{{ number_format($c->total) }}</strong><small>{{ $c->name }}</small></div></div>@endforeach</div></div></div>
<div class="card"><div class="card-header d-flex flex-wrap justify-content-between gap-2"><strong>Donation History</strong><form class="d-flex flex-wrap gap-2 no-print"><input type="date" name="from" value="{{ request('from') }}" class="form-control form-control-sm"><input type="date" name="to" value="{{ request('to') }}" class="form-control form-control-sm"><button class="btn btn-sm btn-primary">Filter</button><a href="{{ route('reports.index') }}" class="btn btn-sm btn-light">Reset</a><a href="{{ route('reports.export',request()->only('from','to')) }}" class="btn btn-sm btn-success"><i class="bi bi-download"></i> CSV</a></form></div><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Date</th><th>Donor</th><th>Item</th><th>Quantity</th><th>Notes</th></tr></thead><tbody>@forelse($donations as $d)<tr><td>{{ $d->date_received->format('M j, Y') }}</td><td>{{ $d->donor->name }}</td><td>{{ $d->item->name }}</td><td>{{ $d->quantity }} {{ $d->item->unit }}</td><td>{{ $d->notes }}</td></tr>@empty<tr><td colspan="5" class="empty-state">No donations in this period.</td></tr>@endforelse</tbody></table></div><div class="card-footer no-print">{{ $donations->links() }}</div></div>@endsection
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/users/form.blade.php

````php
@extends('layouts.app')
@section('title',$user->exists ? 'Edit user' : 'Add user')
@section('content')
<form method="post" action="{{ $user->exists ? route('users.update',$user) : route('users.store') }}">
@csrf @if($user->exists) @method('PUT') @endif
@foreach(['name'=>'Name','email'=>'Email','password'=>'Password','password_confirmation'=>'Confirm password'] as $field=>$label)
<label class="form-label mt-2" for="account-{{ $field }}">{{ $label }}</label>
<input class="form-control" name="{{ $field }}" id="account-{{ $field }}" type="{{ $field==='email' ? 'email' : ($field==='name' ? 'text' : 'password') }}" value="{{ in_array($field,['name','email']) ? $user->$field : '' }}">
@endforeach
<label class="form-label mt-2" for="account-role">Role</label>
<select class="form-select" name="role" id="account-role">@foreach(\App\Enums\Role::cases() as $role)<option value="{{ $role->value }}" @selected($user->role===$role)>{{ $role->label() }}</option>@endforeach</select>
<label class="form-label mt-2" for="account-active">Status</label>
<select class="form-select" name="is_active" id="account-active"><option value="1" @selected($user->is_active)>Active</option><option value="0" @selected(!$user->is_active)>Inactive</option></select>
<button class="btn btn-primary mt-3">Save user</button>
</form>
@endsection
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/resources/views/users/index.blade.php

````php
@extends('layouts.app')
@section('title','User management')
@section('content')
<div class="page-heading"><h1 class="h3">User management</h1><a class="btn btn-primary" href="{{ route('users.create') }}"><i class="bi bi-person-plus"></i> Add user</a></div>
<form class="filter-card d-flex flex-wrap gap-2 mb-3">
<input class="form-control" name="search" value="{{ request('search') }}" placeholder="Name or email">
<select class="form-select" name="role"><option value="">All roles</option>@foreach(\App\Enums\Role::cases() as $role)<option value="{{ $role->value }}" @selected(request('role')===$role->value)>{{ $role->label() }}</option>@endforeach</select>
<select class="form-select" name="status"><option value="">All statuses</option>@foreach(['active','inactive'] as $status)<option @selected(request('status')===$status)>{{ $status }}</option>@endforeach</select>
<button class="btn btn-primary">Filter</button><a class="btn btn-light" href="{{ route('users.index') }}">Reset</a></form>
<div class="card table-responsive"><table class="table"><thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Actions</th></tr></thead><tbody>
@forelse($users as $user)<tr><td>{{ $user->name }}</td><td>{{ $user->email }}</td><td><span class="badge {{ $user->role->badgeClass() }}">{{ $user->role->label() }}</span></td><td>{{ $user->is_active ? 'Active' : 'Inactive' }}</td>
<td><a href="{{ route('users.edit',$user) }}" class="btn btn-sm btn-light">Edit</a> @unless(auth()->user()->is($user))<button class="btn btn-sm btn-outline-danger" data-delete-url="{{ route('users.destroy',$user) }}" data-confirm-title="Delete {{ $user->name }}?">Delete</button>@endunless</td></tr>
@empty<tr><td class="empty-state" colspan="5">No users found.</td></tr>@endforelse
</tbody></table>{{ $users->links() }}</div>
@endsection
````

## Pantry seed, tests and setup

### C:/ProjectTrackerSystem/pantryTrackerSystem/app/Http/Controllers/Controller.php

````php
<?php

namespace App\Http\Controllers;

abstract class Controller
{
    use Concerns\AjaxResponses;
}
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/database/seeders/DatabaseSeeder.php

````php
<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Donor;
use App\Models\Item;
use App\Services\InventoryService;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(UserSeeder::class);
        $categories=collect(['Canned Goods','Grains and Rice','Noodles','Beverages','Hygiene','Fresh Produce'])->mapWithKeys(fn($name)=>[$name=>Category::create(compact('name'))]);
        $specs=[['Rice','Grains and Rice','kg',8,15],['Sardines','Canned Goods','cans',24,12],['Corned Beef','Canned Goods','cans',6,10],['Instant Noodles','Noodles','packs',30,15],['Cooking Oil','Grains and Rice','bottles',5,8],['Coffee','Beverages','packs',18,10],['Bottled Water','Beverages','bottles',40,20],['Bath Soap','Hygiene','bars',7,10],['Toothpaste','Hygiene','tubes',12,8],['Shampoo','Hygiene','sachets',25,15],['Mung Beans','Grains and Rice','kg',4,8],['Evaporated Milk','Canned Goods','cans',14,10],['Fresh Eggs','Fresh Produce','trays',3,5],['Vegetables','Fresh Produce','kg',9,10],['Sugar','Grains and Rice','kg',0,10]];
        $items=collect($specs)->mapWithKeys(function($s)use($categories){[$name,$cat,$unit,$target,$threshold]=$s;return[$name=>Item::create(['name'=>$name,'category_id'=>$categories[$cat]->id,'description'=>'Community pantry '.$name,'unit'=>$unit,'quantity'=>0,'low_stock_threshold'=>$threshold])];});
        $donorData=[['Maria Santos','individual'],['Bayanihan Youth Group','organization'],['Juan Dela Cruz','individual'],['Barangay San Isidro Council','organization'],['Ana Reyes','individual'],['Helping Hands Foundation','organization'],['Anonymous Neighbor','anonymous'],['Roberto Garcia','individual']];
        $donors=collect($donorData)->map(fn($d)=>Donor::create(['name'=>$d[0],'type'=>$d[1],'contact_number'=>$d[1]==='anonymous'?null:'0917'.random_int(1000000,9999999),'email'=>$d[1]==='anonymous'?null:strtolower(str_replace(' ','',$d[0])).'@example.test','address'=>$d[1]==='anonymous'?null:'Quezon City, Metro Manila']));
        $entries=[];foreach($specs as [$name,$cat,$unit,$target]){if($target===0)continue;$first=max(1,intdiv($target,2));$entries[]=[$name,$first];$entries[]=[$name,$target-$first];}
        while(count($entries)<30){foreach($entries as $k=>$entry){if(count($entries)>=30)break;if($entry[1]>1){$split=max(1,intdiv($entry[1],2));$entries[$k][1]-=$split;$entries[]=[$entry[0],$split];}}}
        $service=app(InventoryService::class);foreach($entries as $index=>$entry){$service->createDonation(['donor_id'=>$donors[$index%8]->id,'item_id'=>$items[$entry[0]]->id,'quantity'=>$entry[1],'date_received'=>now()->subDays(($index*6)%180)->toDateString(),'notes'=>$index%4===0?'Bayanihan community drive':null]);}
    }
}
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/phpunit.xml

````xml
<?xml version="1.0" encoding="UTF-8"?>
<phpunit xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
         xsi:noNamespaceSchemaLocation="vendor/phpunit/phpunit/phpunit.xsd"
         bootstrap="vendor/autoload.php"
         colors="true"
>
    <testsuites>
        <testsuite name="Unit">
            <directory>tests/Unit</directory>
        </testsuite>
        <testsuite name="Feature">
            <directory>tests/Feature</directory>
        </testsuite>
    </testsuites>
    <source>
        <include>
            <directory>app</directory>
        </include>
    </source>
    <php>
        <env name="APP_ENV" value="testing"/>
        <env name="APP_MAINTENANCE_DRIVER" value="file"/>
        <env name="BCRYPT_ROUNDS" value="4"/>
        <env name="BROADCAST_CONNECTION" value="null"/>
        <env name="CACHE_STORE" value="array"/>
        <env name="DB_CONNECTION" value="sqlite"/>
        <env name="DB_DATABASE" value=":memory:"/>
        <env name="DB_URL" value=""/>
        <env name="MAIL_MAILER" value="array"/>
        <env name="QUEUE_CONNECTION" value="sync"/>
        <env name="SESSION_DRIVER" value="array"/>
        <env name="PULSE_ENABLED" value="false"/>
        <env name="TELESCOPE_ENABLED" value="false"/>
        <env name="NIGHTWATCH_ENABLED" value="false"/>
    </php>
</phpunit>
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/README.md

````md
# Community Pantry Inventory and Donation Tracker

A Laravel 12 / PHP 8.2 application with session login, three roles, and AJAX navigation. The interface uses Blade, Bootstrap 5.3, Bootstrap Icons, Chart.js, and Inter from CDNs. No asset build is required.

| Role | Demo email | Password |
| --- | --- | --- |
| Admin | admin@pantry.test | Admin@12345 |
| Assistant Admin | assistant@pantry.test | Assistant@12345 |
| User | user@pantry.test | User@12345 |

Change the demo passwords outside local development. On an existing pantry database, run `php artisan migrate` and `php artisan db:seed --class=UserSeeder` to preserve pantry data.

## XAMPP setup

1. Start **Apache** and **MySQL** in XAMPP.
2. In phpMyAdmin, create a database named `community_pantry` with collation `utf8mb4_unicode_ci`, or run:

   ```sql
   CREATE DATABASE community_pantry CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

3. For a fresh installation, create the Laravel project and enter it:

   ```powershell
   composer create-project laravel/laravel community-pantry
   cd community-pantry
   ```

   This repository is already created, so from the current workspace use:

   ```powershell
   cd C:\ProjectTrackerSystem\pantryTrackerSystem
   composer install
   if (-not (Test-Path .env)) {
       Copy-Item .env.example .env
       php artisan key:generate
   }
   ```

4. Use these database settings in `.env`:

   ```dotenv
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=community_pantry
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. Build and seed the database:

   ```powershell
   php artisan migrate --seed
   ```

6. Start the app:

   ```powershell
   php artisan serve
   ```

7. Open [http://127.0.0.1:8000](http://127.0.0.1:8000).

For a complete reset of local data, run `php artisan migrate:fresh --seed`.

## Required PHP extensions

Enable `pdo_mysql`, `mbstring`, `fileinfo`, `openssl`, `tokenizer`, `xml`, `ctype`, `bcmath`, and `filter` in XAMPP's `php.ini`. The tests use `pdo_sqlite` and an in-memory database.

## Application files

```text
app/
├── Http/
│   ├── Controllers/{Dashboard,Category,Item,Donor,Donation,Report}Controller.php
│   └── Requests/{Store,Update}{Category,Item,Donor,Donation}Request.php
├── Models/{Category,Item,Donor,Donation}.php
├── Providers/AppServiceProvider.php
└── Services/InventoryService.php
database/
├── migrations/2026_11_18_00000{1..4}_create_*_table.php
└── seeders/DatabaseSeeder.php
public/css/app.css
resources/views/
├── layouts/app.blade.php
├── partials/{flash,status}.blade.php
├── dashboard.blade.php
├── categories/index.blade.php
├── items/{index,create,edit,show,_form}.blade.php
├── donors/{index,create,edit,show,_form}.blade.php
├── donations/{index,create,edit,show,_form}.blade.php
└── reports/index.blade.php
routes/web.php
tests/Feature/InventoryServiceTest.php
```

## Verification

```powershell
php artisan test
php artisan route:list --except-vendor
php artisan view:cache
```
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/tests/Feature/AuthTest.php

````php
<?php
namespace Tests\Feature;
use App\Enums\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_ignores_role_and_status(): void
    {
        $this->postJson(route('register.store'), ['name'=>'A Person','email'=>'person@example.test',
            'password'=>'Example123','password_confirmation'=>'Example123','role'=>'admin','is_active'=>false])->assertOk();
        $user = User::firstOrFail();
        $this->assertSame(Role::User, $user->role);
        $this->assertTrue($user->is_active);
        $this->assertDatabaseHas('activity_logs', ['action'=>'create','subject_id'=>$user->id]);
    }

    public function test_inactive_account_is_blocked_and_attempts_are_throttled(): void
    {
        $user = User::factory()->create(['password'=>'Example123']);
        $user->forceFill(['is_active'=>false])->save();
        $payload = ['email'=>$user->email,'password'=>'Example123'];
        for ($attempt=0; $attempt<5; $attempt++) {
            $this->postJson(route('login.store'), $payload)->assertUnprocessable();
        }
        $this->postJson(route('login.store'), $payload)->assertTooManyRequests();
        $this->assertGuest();
        $this->actingAs($user)->getJson(route('dashboard'))->assertUnauthorized();
        $this->assertGuest();
    }
}
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/tests/Feature/ExampleTest.php

````php
<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('login'));
    }
}
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/tests/Feature/InventoryServiceTest.php

````php
<?php
namespace Tests\Feature;
use App\Models\Category;use App\Models\Donation;use App\Models\Donor;use App\Models\Item;use App\Services\InventoryService;use Illuminate\Foundation\Testing\RefreshDatabase;use Illuminate\Validation\ValidationException;use Tests\TestCase;
class InventoryServiceTest extends TestCase {
 use RefreshDatabase;
 private function records():array{$category=Category::create(['name'=>'Food']);$donor=Donor::create(['name'=>'Test Donor','type'=>'individual']);$a=Item::create(['name'=>'Rice','category_id'=>$category->id,'unit'=>'kg','quantity'=>5,'low_stock_threshold'=>2]);$b=Item::create(['name'=>'Beans','category_id'=>$category->id,'unit'=>'cans','quantity'=>3,'low_stock_threshold'=>2]);return compact('donor','a','b');}
 public function test_create_update_item_change_and_delete_keep_stock_correct():void{extract($this->records());$service=app(InventoryService::class);$donation=$service->createDonation(['donor_id'=>$donor->id,'item_id'=>$a->id,'quantity'=>20,'date_received'=>today()->toDateString(),'notes'=>null]);$this->assertSame(25,$a->fresh()->quantity);$service->updateDonation($donation,['donor_id'=>$donor->id,'item_id'=>$b->id,'quantity'=>7,'date_received'=>today()->toDateString(),'notes'=>null]);$this->assertSame(5,$a->fresh()->quantity);$this->assertSame(10,$b->fresh()->quantity);$service->deleteDonation($donation->fresh());$this->assertSame(3,$b->fresh()->quantity);$this->assertDatabaseMissing('donations',['id'=>$donation->id]);}
 public function test_delete_is_blocked_if_reversal_would_make_stock_negative():void{extract($this->records());$donation=Donation::create(['donor_id'=>$donor->id,'item_id'=>$a->id,'quantity'=>10,'date_received'=>today()]);$this->expectException(ValidationException::class);app(InventoryService::class)->deleteDonation($donation);}
}
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/tests/Feature/RbacTest.php

````php
<?php
namespace Tests\Feature;
use App\Enums\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;
class RbacTest extends TestCase
{
    use RefreshDatabase;

    public static function roles(): array
    {
        return array_map(fn (Role $role) => [$role], Role::cases());
    }

    #[DataProvider('roles')]
    public function test_role_navigation_and_route_permissions(Role $role): void
    {
        $user = User::factory()->create();
        $user->forceFill(['role'=>$role])->save();
        $this->actingAs($user);
        $staff = $role !== Role::User;
        $admin = $role === Role::Admin;
        foreach ([
            'dashboard'=>true,'profile.edit'=>true,'items.index'=>true,'categories.index'=>true,'donations.index'=>true,
            'items.create'=>$staff,'categories.create'=>$staff,'donors.index'=>$staff,'donations.create'=>$staff,
            'donors.create'=>$staff,'reports.index'=>$staff,'reports.export'=>$staff,
            'users.index'=>$admin,'users.create'=>$admin,'activity.index'=>$admin,
        ] as $name=>$allowed) {
            $this->get(route($name))->assertStatus($allowed ? 200 : 403);
            $response = $this->get(route($name), ['X-Requested-With'=>'XMLHttpRequest'])->assertStatus($allowed ? 200 : 403);
            if (! $allowed) $response->assertJson(['success'=>false]);
        }
        if (! $staff) {
            $this->postJson(route('items.store'), [])->assertForbidden();
            $this->get(route('dashboard'))->assertDontSee('Recent Donations');
        }
    }
}
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/tests/Feature/UserManagementTest.php

````php
<?php
namespace Tests\Feature;
use App\Enums\Role;
use App\Models\User;
use App\Services\UserAdministration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;
class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_cannot_delete_or_demote_self(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role'=>Role::Admin])->save();
        $this->actingAs($admin)->deleteJson(route('users.destroy',$admin))->assertUnprocessable();
        $this->putJson(route('users.update',$admin), [
            'name'=>$admin->name,'email'=>$admin->email,'role'=>'user','is_active'=>true,
        ])->assertUnprocessable();
        $this->assertSame(Role::Admin,$admin->fresh()->role);
    }

    public function test_last_active_admin_is_protected_in_service(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role'=>Role::Admin])->save();
        $other = User::factory()->create();
        $this->expectException(ValidationException::class);
        app(UserAdministration::class)->save($other,$admin,['is_active'=>false]);
    }
}
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/tests/TestCase.php

````php
<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    //
}
````

### C:/ProjectTrackerSystem/pantryTrackerSystem/tests/Unit/ExampleTest.php

````php
<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_that_true_is_true(): void
    {
        $this->assertTrue(true);
    }
}
````
