# build.ps1
$ErrorActionPreference = "Stop"

# ---------- پوشه‌ها ----------
$dirs = @(
  "app/Http/Controllers/Admin",
  "app/Http/Middleware",
  "app/Models",
  "app/Mail",
  "database/migrations",
  "database/seeders",
  "lang/fa",
  "lang/en",
  "resources/views/layouts",
  "resources/views/auth",
  "resources/views/emails",
  "resources/views/products",
  "resources/views/rfq",
  "resources/views/admin",
  "public/assets/images/values",
  "public/assets/images/services",
  "public/assets/images/products",
  "public/assets/images/projects"
)
foreach ($d in $dirs) { New-Item -ItemType Directory -Force -Path $d | Out-Null }

# ---------- Middleware ----------
@'
<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
class SetLocale {
    public function handle(Request $request, Closure $next) {
        $locale = $request->route('locale') ?? 'fa';
        if (!in_array($locale, ['fa','en'])) $locale = 'fa';
        app()->setLocale($locale);
        return $next($request);
    }
}
'@ | Set-Content -Encoding UTF8 app/Http/Middleware/SetLocale.php

@'
<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
class RoleMiddleware {
    public function handle(Request $request, Closure $next, string ...$roles) {
        $user = $request->user();
        if (!$user || !in_array($user->role, $roles)) abort(403);
        return $next($request);
    }
}
'@ | Set-Content -Encoding UTF8 app/Http/Middleware/RoleMiddleware.php

@'
<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
class SecurityHeaders {
    public function handle(Request $request, Closure $next) {
        $response = $next($request);
        $response->headers->set('X-Content-Type-Options','nosniff');
        $response->headers->set('X-Frame-Options','SAMEORIGIN');
        $response->headers->set('Referrer-Policy','strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy','geolocation=(), microphone=()');
        $response->headers->set('Strict-Transport-Security','max-age=31536000; includeSubDomains');
        return $response;
    }
}
'@ | Set-Content -Encoding UTF8 app/Http/Middleware/SecurityHeaders.php

Write-Host "✅ پوشه‌ها و Middleware ساخته شدند." -ForegroundColor Green


# ---------- Models ----------
@'
<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;
    protected $fillable = ['name','email','password','role','is_active','two_factor_secret','two_factor_enabled','phone','company'];
    protected $hidden = ['password','remember_token','two_factor_secret'];
    protected $casts = ['email_verified_at'=>'datetime','is_active'=>'boolean','two_factor_enabled'=>'boolean','password'=>'hashed'];
    public function isAdmin(): bool { return $this->role === 'admin'; }
    public function isSales(): bool { return $this->role === 'sales'; }
}
'@ | Set-Content -Encoding UTF8 app/Models/User.php

@'
<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Product extends Model {
    protected $fillable = ['slug','title_fa','title_en','desc_fa','desc_en','image','icon','order','is_active'];
    public function rfqs() { return $this->hasMany(Rfq::class); }
    public function title() { return app()->getLocale() === 'fa' ? $this->title_fa : $this->title_en; }
    public function desc() { return app()->getLocale() === 'fa' ? $this->desc_fa : $this->desc_en; }
}
'@ | Set-Content -Encoding UTF8 app/Models/Product.php

@'
<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Catalog extends Model {
    protected $fillable = ['title_fa','title_en','desc_fa','desc_en','file_path','cover','is_active'];
    public function title() { return app()->getLocale() === 'fa' ? $this->title_fa : $this->title_en; }
    public function desc() { return app()->getLocale() === 'fa' ? $this->desc_fa : $this->desc_en; }
}
'@ | Set-Content -Encoding UTF8 app/Models/Catalog.php

@'
<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Project extends Model {
    protected $fillable = ['title_fa','title_en','desc_fa','desc_en','image','is_active'];
    public function title() { return app()->getLocale() === 'fa' ? $this->title_fa : $this->title_en; }
    public function desc() { return app()->getLocale() === 'fa' ? $this->desc_fa : $this->desc_en; }
}
'@ | Set-Content -Encoding UTF8 app/Models/Project.php

@'
<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Rfq extends Model {
    protected $fillable = ['user_id','product_id','name','email','phone','company','message','status'];
    public function product() { return $this->belongsTo(Product::class); }
    public function user() { return $this->belongsTo(User::class); }
}
'@ | Set-Content -Encoding UTF8 app/Models/Rfq.php

@'
<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Message extends Model {
    protected $fillable = ['name','email','subject','body','is_read'];
}
'@ | Set-Content -Encoding UTF8 app/Models/Message.php

@'
<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Setting extends Model {
    protected $fillable = ['key','value'];
    public static function get(string $key, $default = null) {
        return static::where('key', $key)->value('value') ?? $default;
    }
}
'@ | Set-Content -Encoding UTF8 app/Models/Setting.php

@'
<?php
namespace App\Mail;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
class VerifyEmailMail extends Mailable {
    use Queueable, SerializesModels;
    public function __construct(public $user, public string $token) {}
    public function build() {
        $locale = app()->getLocale();
        $url = route('verify', ['locale' => $locale, 'token' => $this->token]);
        return $this->subject(__('messages.verify_subject'))
            ->view('emails.verify')
            ->with(['url' => $url, 'name' => $this->user->name]);
    }
}
'@ | Set-Content -Encoding UTF8 app/Mail/VerifyEmailMail.php

Write-Host "✅ مدل‌ها و Mail ساخته شدند." -ForegroundColor Green
# ---------- Migrations ----------
@'
<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title_fa');
            $table->string('title_en');
            $table->text('desc_fa')->nullable();
            $table->text('desc_en')->nullable();
            $table->string('image')->nullable();
            $table->string('icon')->nullable();
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('products'); }
};
'@ | Set-Content -Encoding UTF8 database/migrations/2027_01_01_000002_create_products_table.php

@'
<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('catalogs', function (Blueprint $table) {
            $table->id();
            $table->string('title_fa');
            $table->string('title_en');
            $table->text('desc_fa')->nullable();
            $table->text('desc_en')->nullable();
            $table->string('file_path');
            $table->string('cover')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('catalogs'); }
};
'@ | Set-Content -Encoding UTF8 database/migrations/2027_01_01_000003_create_catalogs_table.php

@'
<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('title_fa');
            $table->string('title_en');
            $table->text('desc_fa')->nullable();
            $table->text('desc_en')->nullable();
            $table->string('image')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('projects'); }
};
'@ | Set-Content -Encoding UTF8 database/migrations/2027_01_01_000004_create_projects_table.php

@'
<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('rfqs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('email');
            $table->string('phone');
            $table->string('company')->nullable();
            $table->text('message');
            $table->enum('status', ['new','in_progress','done'])->default('new');
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('rfqs'); }
};
'@ | Set-Content -Encoding UTF8 database/migrations/2027_01_01_000005_create_rfqs_table.php

@'
<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('subject')->nullable();
            $table->text('body');
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('messages'); }
};
'@ | Set-Content -Encoding UTF8 database/migrations/2027_01_01_000006_create_messages_table.php

@'
<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('settings'); }
};
'@ | Set-Content -Encoding UTF8 database/migrations/2027_01_01_000007_create_settings_table.php

@'
<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('email_verifications', function (Blueprint $table) {
            $table->id();
            $table->string('email')->index();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });
    }
    public function down(): void { Schema::dropIfExists('email_verifications'); }
};
'@ | Set-Content -Encoding UTF8 database/migrations/2027_01_01_000008_create_email_verifications_table.php

Write-Host "✅ مایگریشن‌ها ساخته شدند." -ForegroundColor Green

# ---------- Seeder ----------
@'
<?php
namespace Database\Seeders;
use App\Models\User;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder {
    public function run(): void {
        User::firstOrCreate(
            ['email' => 'admin@petroaral.ir'],
            ['name'=>'مدیر سیستم','password'=>Hash::make('Admin@12345'),'role'=>'admin','email_verified_at'=>now(),'is_active'=>true]
        );
        $products = [
            ['slug'=>'piping-valves','title_fa'=>'لوله و شیرآلات','title_en'=>'Piping & Valves','image'=>'piping-valves.jpg','order'=>1],
            ['slug'=>'pumps-compressors','title_fa'=>'پمپ و کمپرسور','title_en'=>'Pumps & Compressors','image'=>'pumps-compressors.jpg','order'=>2],
            ['slug'=>'heat-exchangers','title_fa'=>'مبدل‌های حرارتی','title_en'=>'Heat Exchangers','image'=>'heat-exchangers.jpg','order'=>3],
            ['slug'=>'pressure-vessels','title_fa'=>'مخازن تحت فشار','title_en'=>'Pressure Vessels & Tanks','image'=>'pressure-vessels.jpg','order'=>4],
            ['slug'=>'instrumentation','title_fa'=>'ابزار دقیق و کنترل','title_en'=>'Instrumentation & Process Control','image'=>'instrumentation.jpg','order'=>5],
            ['slug'=>'safety-equipment','title_fa'=>'تجهیزات ایمنی','title_en'=>'Safety Equipment','image'=>'safety-equipment.jpg','order'=>6],
            ['slug'=>'electrical-automation','title_fa'=>'برق و اتوماسیون','title_en'=>'Electrical & Automation','image'=>'electrical-automation.jpg','order'=>7],
        ];
        foreach ($products as $p) {
            Product::firstOrCreate(['slug'=>$p['slug']], $p + ['is_active'=>true]);
        }
    }
}
'@ | Set-Content -Encoding UTF8 database/seeders/DatabaseSeeder.php

# ---------- lang/fa ----------
@'
<?php
return [
    'home_title' => 'پترو آرال تجهیز | تأمین تجهیزات نفت، گاز و پتروشیمی',
    'hero_title' => 'پیشتاز در تأمین تجهیزات و راهکارهای مهندسی',
    'hero_sub' => 'تأمین‌کننده تجهیزات صنعتی نفت، گاز و پتروشیمی با راهکارهای مهندسی، تأمین کالا و اجرا',
    'nav_home' => 'خانه',
    'nav_about' => 'درباره ما',
    'nav_services' => 'خدمات',
    'nav_products' => 'محصولات',
    'nav_catalogs' => 'کاتالوگ‌ها',
    'nav_projects' => 'پروژه‌ها',
    'nav_contact' => 'تماس با ما',
    'login' => 'ورود',
    'register' => 'ثبت‌نام',
    'logout' => 'خروج',
    'email' => 'ایمیل',
    'password' => 'رمز عبور',
    'remember' => 'مرا به خاطر بسپار',
    'name' => 'نام و نام خانوادگی',
    'phone' => 'تلفن',
    'company' => 'شرکت',
    'message' => 'پیام',
    'send' => 'ارسال',
    'request_quote' => 'استعلام قیمت',
    'our_services' => 'خدمات ما',
    'our_products' => 'محصولات ما',
    'values_title' => 'ارزش‌های ما',
    'value_integrity' => 'صداقت',
    'value_excellence' => 'تعالی',
    'value_innovation' => 'نوآوری',
    'value_collaboration' => 'همکاری',
    'value_sustainability' => 'پایداری',
    'value_customer-focus' => 'مشتری‌محوری',
    'service_design' => 'طراحی و مهندسی فرآیند',
    'service_procurement' => 'تأمین تجهیزات و مواد',
    'service_construction' => 'ساخت و نصب',
    'service_commissioning' => 'راه‌اندازی و بهره‌برداری',
    'footer_about' => 'پترو آرال تجهیز؛ تأمین‌کننده تجهیزات صنعتی و راهکارهای مهندسی برای صنایع نفت، گاز و پتروشیمی.',
    'quick_links' => 'دسترسی سریع',
    'contact_us' => 'ارتباط با ما',
    'address' => 'آدرس شرکت',
    'all_rights' => 'تمامی حقوق محفوظ است.',
    'invalid_credentials' => 'ایمیل یا رمز عبور نادرست است.',
    'account_disabled' => 'حساب کاربری غیرفعال است.',
    'email_not_verified' => 'ایمیل شما تأیید نشده است.',
    'verify_sent' => 'ایمیل تأیید برای شما ارسال شد.',
    'verify_subject' => 'تأیید ایمیل ثبت‌نام',
    'verify_body' => 'برای تأیید ایمیل خود روی دکمه زیر کلیک کنید:',
    'verify_button' => 'تأیید ایمیل',
    'verify_ignore' => 'اگر شما ثبت‌نام نکرده‌اید این ایمیل را نادیده بگیرید.',
    'invalid_token' => 'لینک تأیید نامعتبر یا منقضی شده است.',
    'email_verified' => 'ایمیل شما با موفقیت تأیید شد.',
    'rfq_sent' => 'درخواست استعلام شما ثبت شد. کارشناسان ما به‌زودی تماس می‌گیرند.',
    'saved' => 'با موفقیت ذخیره شد.',
    'hello' => 'سلام',
];
'@ | Set-Content -Encoding UTF8 lang/fa/messages.php

# ---------- lang/en ----------
@'
<?php
return [
    'home_title' => 'PETRO ARAL TAJHIZ | Oil, Gas & Petrochemical Equipment Supplier',
    'hero_title' => 'Leading in Equipment Supply and Engineering Solutions',
    'hero_sub' => 'Industrial equipment supplier for oil, gas and petrochemical industries',
    'nav_home' => 'Home',
    'nav_about' => 'About Us',
    'nav_services' => 'Services',
    'nav_products' => 'Products',
    'nav_catalogs' => 'Catalogs',
    'nav_projects' => 'Projects',
    'nav_contact' => 'Contact',
    'login' => 'Login',
    'register' => 'Register',
    'logout' => 'Logout',
    'email' => 'Email',
    'password' => 'Password',
    'remember' => 'Remember me',
    'name' => 'Full Name',
    'phone' => 'Phone',
    'company' => 'Company',
    'message' => 'Message',
    'send' => 'Send',
    'request_quote' => 'Request a Quote',
    'our_services' => 'Our Services',
    'our_products' => 'Our Products',
    'values_title' => 'Our Values',
    'value_integrity' => 'Integrity',
    'value_excellence' => 'Excellence',
    'value_innovation' => 'Innovation',
    'value_collaboration' => 'Collaboration',
    'value_sustainability' => 'Sustainability',
    'value_customer-focus' => 'Customer Focus',
    'service_design' => 'Process Design & Engineering',
    'service_procurement' => 'Procurement of Equipment & Materials',
    'service_construction' => 'Construction & Installation',
    'service_commissioning' => 'Commissioning & Start-up',
    'footer_about' => 'PETRO ARAL TAJHIZ; industrial equipment supplier and engineering solutions for oil, gas and petrochemical industries.',
    'quick_links' => 'Quick Links',
    'contact_us' => 'Contact Us',
    'address' => 'Company Address',
    'all_rights' => 'All rights reserved.',
    'invalid_credentials' => 'Invalid email or password.',
    'account_disabled' => 'Account is disabled.',
    'email_not_verified' => 'Your email is not verified.',
    'verify_sent' => 'Verification email has been sent.',
    'verify_subject' => 'Email Verification',
    'verify_body' => 'Click the button below to verify your email:',
    'verify_button' => 'Verify Email',
    'verify_ignore' => 'If you did not register, ignore this email.',
    'invalid_token' => 'Invalid or expired verification link.',
    'email_verified' => 'Your email has been verified successfully.',
    'rfq_sent' => 'Your RFQ has been submitted. Our experts will contact you soon.',
    'saved' => 'Saved successfully.',
    'hello' => 'Hello',
];
'@ | Set-Content -Encoding UTF8 lang/en/messages.php

Write-Host "✅ Seeder و فایل‌های زبان ساخته شدند." -ForegroundColor Green
Write-Host "`n🎉 مرحله اول کامل شد!" -ForegroundColor Cyan
Write-Host "حالا این دستور را اجرا کنید: php artisan migrate:fresh --seed" -ForegroundColor Yellow
