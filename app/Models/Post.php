<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Post
 *
 * @property int $id
 * @property bool $status
 * @property int $user_id
 * @property string $body
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @property User $user
 * @property Collection|Comment[] $comments
 *
 * @package App\Models
 */
class Post extends Model
{
    const ACTIVE = 1;
    const INACTIVE = 0;


	protected $table = 'posts';

	protected $casts = [
		'status' => 'bool',
		'user_id' => 'int'
	];

	protected $fillable = [
		'status',
		'user_id',
		'body'
	];

	public function user()
	{
		return $this->belongsTo(User::class);
	}

	public function comments()
	{
		return $this->hasMany(Comment::class);
	}
}
