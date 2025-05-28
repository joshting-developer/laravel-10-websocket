<?php

namespace Tests\Unit;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LoginTest extends TestCase
{
    protected $user;
    protected $password = 'password';

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create([
            'account' => 'testing_account',
            'password' => Hash::make($this->password),
        ]);
    }

    /**
     * 登入測試
     */
    public function test_can_be_login(): void
    {
        $response = $this->post('/api/login', [
            'account' => $this->user->account,
            'password' => $this->password,
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'access_token',
            'token_type',
            'expires_in',
            'user'
        ]);
    }

    /**
     * 登出測試
     */
    public function test_can_be_logout(): void
    {
        $response = $this->post('/api/login', [
            'account' => $this->user->account,
            'password' => $this->password,
        ]);

        $token = $response->json('access_token');

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)->post('/api/logout');

        // 登出成功回傳200
        $response->assertStatus(200);

        // Api回傳401, 代表未授權
        $response = $this->withHeader('Authorization', 'Bearer ' . $token)->get('/api/me')->assertStatus(401);
    }

    /**
     * 測試 Token 刷新
     */
    public function test_can_be_refresh(): void
    {
        $response = $this->post('/api/login', [
            'account' => $this->user->account,
            'password' => $this->password,
        ]);

        $token = $response->json('access_token');

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)->post('/api/refresh');

        $response->assertStatus(200);
    }

    /**
     * 測試獲得目前使用者Api
     */
    public function test_can_be_get_self(): void
    {
        $response = $this->post('/api/login', [
            'account' => $this->user->account,
            'password' => $this->password,
        ]);

        $token = $response->json('access_token');

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)->get('/api/me');

        $response->assertStatus(200);

        $response->assertJsonStructure([
            'id',
            'uuid',
            'account',
            'name',
            'title',
            'enabled',
            'created_at',
            'updated_at',
            'role'
        ]);
    }
}
