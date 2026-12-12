<?php
// User model (User.php)
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\DB;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'email', 'password', 'username', 'first_name', 'last_name', 'gender', 'age', 'privacy', 'role', 'sub_plan', 'status'
    ];

    public $timestamps = false; // Disable timestamps

    public function categories()
    {
        return $this->belongsToMany(Category::class);
    }

    public function subscription()
    {
        return $this->belongsTo(Subscription::class, 'sub_plan');
    }
    public function user_privacy()
    {
        return $this->belongsTo(Privacy::class, 'privacy');
    }

    public function user_role()
    {
        return $this->belongsTo(Role::class, 'role');
    }

    public function interests()
    {
        return $this->belongsToMany(Interest::class);
    }

    public function cultures()
    {
        return $this->belongsToMany(Culture::class);
    }

    public function isAdmin()
    {
        if ($this->role === 1) {
            return true;
        } else {
            return false;
        }
    }

    public function badges()
    {
        return $this->hasMany(Badge::class);
    }

    public function engagements()
    {
        return $this->hasMany(Engagement::class);
    }

    public function discussions()
    {
        return $this->hasMany(Discussion::class);
    }


    public function activities()
    {
        return $this->hasMany(Activity::class);
    }

    public function info()
    {
        return $this->hasOne(UserInfo::class);
    }

    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function awards()
    {
        return $this->belongsToMany(Badge::class, 'badges_users');
    }

    /**
     * Members who chose a public profile and are not suspended.
     */
    public function scopePublicProfile($query)
    {
        return $query->whereHas('user_privacy', fn ($query) => $query->where('title', 'Public'))
            ->where(fn ($query) => $query->whereNull('status')->orWhere('status', '!=', 2));
    }

    /**
     * Removes the members of the CommunitySeeder with everything they wrote, and what
     * others wrote in their discussions. Returns how many members there were.
     */
    public static function removeDemo(): int
    {
        $members = static::where('email', 'like', '%@demo.example')->pluck('id');
        $discussions = DB::table('discussions')->whereIn('user_id', $members)->pluck('id');
        $comments = DB::table('comments')->whereIn('user_id', $members)->orWhereIn('discussion_id', $discussions)->pluck('id');

        DB::transaction(function () use ($members, $discussions, $comments) {
            DB::table('comment_reports')->whereIn('comment_id', $comments)->orWhereIn('report_owner', $members)->delete();
            DB::table('reports')->whereIn('report_owner', $members)->orWhereIn('reported_user', $members)->delete();
            DB::table('comments')->whereIn('id', $comments)->delete();
            DB::table('engagements')->whereIn('user_id', $members)->orWhereIn('discussion_id', $discussions)->delete();
            DB::table('discussions')->whereIn('id', $discussions)->delete();
            foreach (['ratings', 'activities', 'user_infos', 'category_user', 'culture_user', 'interest_user', 'badges_users', 'user_messages'] as $table) {
                DB::table($table)->whereIn('user_id', $members)->delete();
            }
            static::whereIn('id', $members)->delete();
        });

        return $members->count();
    }
}
