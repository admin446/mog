<?php

// @formatter:off
// phpcs:ignoreFile
/**
 * A helper file for your Eloquent Models
 * Copy the phpDocs from this file to the correct Model,
 * And remove them from this file, to prevent double declarations.
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */


namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property int $requirement_points
 * @property string $color_code
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\User> $users
 * @property-read int|null $users_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Level newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Level newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Level query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Level whereColorCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Level whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Level whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Level whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Level whereRequirementPoints($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Level whereUpdatedAt($value)
 */
	class Level extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $wallet_id
 * @property string $type
 * @property string $channel
 * @property int $amount
 * @property int $balance_before
 * @property int $balance_after
 * @property string|null $reference_type
 * @property int|null $reference_id
 * @property string $description
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent|null $reference
 * @property-read \App\Models\Wallet $wallet
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PointLog newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PointLog newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PointLog query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PointLog whereAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PointLog whereBalanceAfter($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PointLog whereBalanceBefore($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PointLog whereChannel($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PointLog whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PointLog whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PointLog whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PointLog whereReferenceId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PointLog whereReferenceType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PointLog whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PointLog whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PointLog whereWalletId($value)
 */
	class PointLog extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $code
 * @property int $points
 * @property bool $is_used
 * @property int|null $used_by
 * @property \Illuminate\Support\Carbon|null $used_at
 * @property \Illuminate\Support\Carbon|null $expires_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PointSerialCode newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PointSerialCode newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PointSerialCode query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PointSerialCode whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PointSerialCode whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PointSerialCode whereExpiresAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PointSerialCode whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PointSerialCode whereIsUsed($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PointSerialCode wherePoints($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PointSerialCode whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PointSerialCode whereUsedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PointSerialCode whereUsedBy($value)
 */
	class PointSerialCode extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $store_id
 * @property int $user_id
 * @property string $device_name
 * @property string $description
 * @property string|null $image_path
 * @property string $status
 * @property string|null $admin_note
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read array $status_badge
 * @property-read \App\Models\Store $store
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RepairRequest newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RepairRequest newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RepairRequest query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RepairRequest whereAdminNote($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RepairRequest whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RepairRequest whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RepairRequest whereDeviceName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RepairRequest whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RepairRequest whereImagePath($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RepairRequest whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RepairRequest whereStoreId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RepairRequest whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RepairRequest whereUserId($value)
 */
	class RepairRequest extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $user_id
 * @property string $provider
 * @property string $provider_id
 * @property string|null $provider_avatar
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SocialAccount newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SocialAccount newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SocialAccount query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SocialAccount whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SocialAccount whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SocialAccount whereProvider($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SocialAccount whereProviderAvatar($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SocialAccount whereProviderId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SocialAccount whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SocialAccount whereUserId($value)
 */
	class SocialAccount extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string|null $branch_code
 * @property string|null $phone
 * @property string|null $address
 * @property string|null $description
 * @property string|null $image_path
 * @property bool $is_active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\RepairRequest> $repairRequests
 * @property-read int|null $repair_requests_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Store newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Store newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Store query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Store whereAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Store whereBranchCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Store whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Store whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Store whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Store whereImagePath($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Store whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Store whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Store wherePhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Store whereUpdatedAt($value)
 */
	class Store extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int|null $level_id
 * @property string $name
 * @property string $email
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property string|null $password
 * @property string|null $avatar_path
 * @property string|null $two_factor_secret
 * @property bool $is_active
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $phone
 * @property string|null $real_name
 * @property string|null $gender
 * @property \Illuminate\Support\Carbon|null $birthday
 * @property string|null $country
 * @property string|null $zip_code
 * @property string|null $address
 * @property string|null $school
 * @property array<array-key, mixed>|null $social_links
 * @property string|null $phone_verified_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\UserCard> $cards
 * @property-read int|null $cards_count
 * @property-read \App\Models\Level|null $level
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Permission\Models\Permission> $permissions
 * @property-read int|null $permissions_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Permission\Models\Role> $roles
 * @property-read int|null $roles_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\SocialAccount> $socialAccounts
 * @property-read int|null $social_accounts_count
 * @property-read \App\Models\Wallet|null $wallet
 * @method static \Database\Factories\UserFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User permission($permissions, bool $without = false)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User role($roles, ?string $guard = null, bool $without = false)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereAvatarPath($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereBirthday($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCountry($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereGender($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereLevelId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePhoneVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRealName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereSchool($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereSocialLinks($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereTwoFactorSecret($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereZipCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User withoutPermission($permissions)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User withoutRole($roles, ?string $guard = null)
 */
	class User extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $user_id
 * @property string|null $uid
 * @property string|null $access_code
 * @property string|null $name
 * @property int $balance
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\PointLog> $logs
 * @property-read int|null $logs_count
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserCard newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserCard newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserCard query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserCard whereAccessCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserCard whereBalance($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserCard whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserCard whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserCard whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserCard whereUid($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserCard whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserCard whereUserId($value)
 */
	class UserCard extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $user_id
 * @property int $balance
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\PointLog> $logs
 * @property-read int|null $logs_count
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Wallet newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Wallet newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Wallet query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Wallet whereBalance($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Wallet whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Wallet whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Wallet whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Wallet whereUserId($value)
 */
	class Wallet extends \Eloquent {}
}

