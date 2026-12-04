<?php

namespace App\Auth;

use App\Models\User;
use Illuminate\Auth\EloquentUserProvider;
use Illuminate\Contracts\Auth\Authenticatable as UserContract;
use Illuminate\Database\Eloquent\Model;

class HybridUserProvider extends EloquentUserProvider
{
    /**
     * Retrieve a user by their unique identifier, falling back to the configured treasurer account.
     *
     * @param  mixed  $identifier
     */
    public function retrieveById($identifier): ?UserContract
    {
        $user = parent::retrieveById($identifier);
        if ($user !== null) {
            return $user;
        }

        if ($this->isVirtualBendaharaId($identifier)) {
            return $this->buildVirtualBendaharaUser();
        }

        return null;
    }

    /**
     * Retrieve a user by their unique identifier and "remember me" token.
     *
     * @param  mixed  $identifier
     * @param  string  $token
     */
    public function retrieveByToken($identifier, #[\SensitiveParameter] $token): ?UserContract
    {
        if ($this->isVirtualBendaharaId($identifier) && parent::retrieveById($identifier) === null) {
            return null;
        }

        return parent::retrieveByToken($identifier, $token);
    }

    /**
     * Update the "remember me" token for the given user in storage when backed by the database.
     *
     * @param  string  $token
     */
    public function updateRememberToken(UserContract $user, #[\SensitiveParameter] $token): void
    {
        if ($user instanceof Model && ! $user->exists) {
            $user->setRememberToken($token);

            return;
        }

        parent::updateRememberToken($user, $token);
    }

    /**
     * Retrieve a user by the given credentials, falling back to the configured treasurer account.
     *
     * @param  array<string, mixed>  $credentials
     */
    public function retrieveByCredentials(#[\SensitiveParameter] array $credentials): ?UserContract
    {
        $user = parent::retrieveByCredentials($credentials);
        if ($user !== null) {
            return $user;
        }

        $nonPasswordKeys = array_keys(array_filter(
            $credentials,
            fn (mixed $value, string|int $key): bool => ! str_contains((string) $key, 'password'),
            ARRAY_FILTER_USE_BOTH
        ));

        $email = $credentials['email'] ?? null;
        $bendaharaEmail = $this->configuredBendaharaEmail();

        if ($nonPasswordKeys === ['email'] && is_string($email) && $bendaharaEmail !== '' && strtolower(trim($email)) === $bendaharaEmail) {
            return $this->buildVirtualBendaharaUser();
        }

        return null;
    }

    /**
     * Validate a user against the given credentials.
     *
     * @param  array<string, mixed>  $credentials
     */
    public function validateCredentials(UserContract $user, #[\SensitiveParameter] array $credentials): bool
    {
        if ($user instanceof Model && ! $user->exists && $user instanceof User && $user->isBendahara()) {
            $plainInput = $credentials['password'] ?? null;
            if (! is_string($plainInput) || $plainInput === '') {
                return false;
            }

            $plainOverride = config('auth.bendahara.password');
            if (is_string($plainOverride) && $plainOverride !== '') {
                return hash_equals($plainOverride, $plainInput);
            }

            $hashed = (string) $user->getAuthPassword();
            if ($hashed === '') {
                return false;
            }

            return $this->hasher->check($plainInput, $hashed);
        }

        return parent::validateCredentials($user, $credentials);
    }

    /**
     * Rehash the user's password if required and supported (skipped for virtual config-backed accounts).
     *
     * @param  array<string, mixed>  $credentials
     */
    public function rehashPasswordIfRequired(UserContract $user, #[\SensitiveParameter] array $credentials, bool $force = false): void
    {
        if ($user instanceof Model && ! $user->exists) {
            return;
        }

        parent::rehashPasswordIfRequired($user, $credentials, $force);
    }

    /**
     * Resolve the normalized configured treasurer email address.
     */
    protected function configuredBendaharaEmail(): string
    {
        return strtolower(trim((string) config('auth.bendahara.email', 'bendahara@pwiba.or.id')));
    }

    /**
     * Determine whether an identifier corresponds to the virtual treasurer account ID.
     */
    protected function isVirtualBendaharaId(mixed $identifier): bool
    {
        $virtualId = config('auth.bendahara.id');
        if ($virtualId === null || $identifier === null || $identifier === '') {
            return false;
        }

        return is_numeric($identifier) && (int) $identifier === (int) $virtualId;
    }

    /**
     * Construct an in-memory User model representing the configured treasurer account.
     */
    protected function buildVirtualBendaharaUser(): User
    {
        /** @var User $model */
        $model = $this->createModel();
        $model->forceFill([
            'id' => (int) config('auth.bendahara.id', 999001),
            'name' => (string) config('auth.bendahara.name', 'Bendahara PWI Banyuasin'),
            'email' => (string) config('auth.bendahara.email', 'bendahara@pwiba.or.id'),
            'password' => (string) config('auth.bendahara.password_hash', ''),
        ]);
        $model->exists = false;

        return $model;
    }
}
