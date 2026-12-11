<?php
namespace Tests\Feature;
use App\Models\User;
use App\Models\Course;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;
class AccessTest extends TestCase {
    use RefreshDatabase;
    private function registration(): array {
        return ['name'=>'Example','email'=>'example@example.test','password'=>'Sample@123','password_confirmation'=>'Sample@123'];
    }
    private function courseData(): array {
        return ['name'=>'Private Course','duration'=>3,'fee'=>500,'difficulty'=>'Easy','is_active'=>1];
    }
    public function test_registration_and_password_security(): void {
        $this->post('/register', $this->registration()+['role'=>'admin'])->assertRedirect('/courses');
        $account = User::query()->firstOrFail();
        $this->assertAuthenticatedAs($account);
        $this->assertSame('user',$account->role);
        $this->assertNotSame('Sample@123',$account->password);
        $this->assertTrue(Hash::check('Sample@123',$account->password));
    }
    public function test_registration_validation(): void {
        User::factory()->create(['email'=>'example@example.test']);
        $this->post('/register', $this->registration())->assertSessionHasErrors('email');
        $this->post('/register', ['email'=>'invalid','password'=>'Sample@123','password_confirmation'=>'wrong'])->assertSessionHasErrors(['name','email','password']);
    }
    public function test_login_session_and_logout(): void {
        $this->get('/courses')->assertRedirect('/login');
        $this->get('/students')->assertRedirect('/login');
        $account = User::factory()->create(['password'=>'Sample@123']);
        $this->post('/login',['email'=>$account->email,'password'=>'wrong'])->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->get('/login')->assertOk();
        $before = session()->getId();
        $this->post('/login',['email'=>$account->email,'password'=>'Sample@123'])->assertRedirect('/courses');
        $this->assertAuthenticatedAs($account);
        $this->assertNotSame($before,session()->getId());
        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
        $this->get('/courses')->assertRedirect('/login');
    }
    public function test_ownership_and_admin(): void {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $this->actingAs($owner)->post('/courses',$this->courseData()+['user_id'=>$other->id])->assertRedirect('/courses');
        $course = Course::query()->firstOrFail();
        $this->assertEquals($owner->id,$course->user_id);
        $path = '/courses/'.$course->id;
        $this->actingAs($other)->get('/courses')->assertDontSee('Private Course');
        $this->get($path)->assertForbidden();
        $this->get($path.'/edit')->assertForbidden();
        $this->put($path,$this->courseData())->assertForbidden();
        $this->delete($path)->assertForbidden();
        $this->seed(AdminSeeder::class);
        $admin = User::query()->where('email','admin@example.com')->firstOrFail();
        $this->actingAs($admin)->get('/courses')->assertSee('Private Course');
        $this->get($path)->assertOk();
        $this->get($path.'/edit')->assertOk();
        $this->put($path,$this->courseData())->assertRedirect($path);
        $this->delete($path)->assertRedirect('/courses');
    }
    public function test_students_are_shared(): void {
        $first = User::factory()->create();
        $second = User::factory()->create();
        $this->actingAs($first)->post('/students',['name'=>'Shared Student','email'=>'shared@example.test','phone'=>'9800000000'])->assertRedirect('/students');
        $this->actingAs($second)->get('/students')->assertSee('Shared Student');
    }
}
