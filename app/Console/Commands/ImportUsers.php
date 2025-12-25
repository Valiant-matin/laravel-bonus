<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class ImportUsers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:import-users';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    public function handle()
    {
        $response = Http::withToken($this->token())->get('https://team.site.ru/api/bonus-app/users');
        
        if (!$response->successful()) {
            $this->error('Failed to fetch users from API');
            return;
        }

        $users = $response->json();
        
        foreach ($users['data'] as $userData) {
            try {
                $this->importUser($userData);
            } catch (\Exception $e) {
                $this->error("Error importing user {$userData['ya_email']}: {$e->getMessage()}");
            }
        }

        $this->info("Successfully imported users");
    }

    /**
     * Импорт/обновление пользователя из внешних данных
     */
    protected function importUser(array $userData): ?User
    {
        if (empty($userData['id']) || empty($userData['name'])) {
            $this->error('Missing required fields in user data: ' . json_encode($userData));
            return null;
        }

        $userAttributes = [
            'name' => $userData['name'],
            'email' => $userData['ya_email'] ?: $userData['id'] . '@yandex.ru',
            'telegram_chat_id' => $userData['telegram_chat_id'] ?? null,
            'password' => $userData['password'] ? bcrypt($userData['password']) : '1',
            'external_id' => $userData['id'],
            'avatar' => $userData['avatar_url'] ?? null
        ];

        $user = User::where('external_id', $userData['id'])
                    ->withTrashed()
                    ->first();

        try {
            DB::beginTransaction();

            if ($user) {
                if ($user->trashed() && empty($userData['deleted_at'])) {
                    $user->restore();
                } elseif (!$user->trashed() && !empty($userData['deleted_at'])) {
                    $user->delete();
                }
                
                $user->update($userAttributes);
                $this->info("Updated user: {$user->email} (ID: {$user->external_id}, Status: " . ($user->trashed() ? 'trashed' : 'active' . ')'));
            } else {
                $user = User::create($userAttributes);

                if (!empty($userData['deleted_at'])) {
                    $user->delete();
                }

                $this->info("Created new user: {$user->email} (ID: {$user->external_id}, Status: " . ($user->trashed() ? 'trashed' : 'active' . ')'));
            }

            DB::commit();
            
            return $user;
        } catch (\Exception $e) {
            DB::rollBack();
            $this->error("Error processing user {$userData['id']}: {$e->getMessage()}");
            return null;
        }
    }

    /**
     * Token
     *
     * @return string
     */
    private function token(): string
    {
        $separator = config('site_auth.separator');
        $password = config('site_auth.password');
        $salt = date('Y-m-d');

        $hash = hash('sha256', $password . $separator . $salt);
    
        return $hash;
    }
}
