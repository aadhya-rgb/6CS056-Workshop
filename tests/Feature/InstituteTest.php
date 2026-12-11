<?php
namespace Tests\Feature;
use App\Models\Student;
use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class InstituteTest extends TestCase {
    use RefreshDatabase;
    protected function setUp(): void {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }
    public function test_student_workflow(): void {
        $data = ['name'=>'Sample Student','email'=>'sample@example.test','phone'=>'9800000000','date_of_birth'=>'2004-01-01'];
        $this->get('/students/create')->assertOk();
        $this->post('/students', $data)->assertRedirect('/students');
        $student = Student::query()->firstOrFail();
        $this->get('/students')->assertOk()->assertSee('Sample Student');
        $this->get('/students/'.$student->id)->assertOk()->assertSee('Sample Student');
        $this->get('/students/'.$student->id.'/edit')->assertOk();
        $this->post('/students', $data)->assertSessionHasErrors('email');
        $data['name'] = 'Updated Student';
        $this->put('/students/'.$student->id, $data)->assertRedirect('/students/'.$student->id);
        $this->assertDatabaseHas('students', ['id'=>$student->id,'name'=>'Updated Student']);
        $this->delete('/students/'.$student->id)->assertRedirect('/students');
        $this->get('/students/'.$student->id)->assertNotFound();
    }
    public function test_course_workflow(): void {
        $data = ['name'=>'Web Basics','duration'=>4,'fee'=>1200,'difficulty'=>'Easy','is_active'=>1];
        $this->get('/courses/create')->assertOk();
        $this->post('/courses', $data)->assertRedirect('/courses');
        $course = Course::query()->firstOrFail();
        $this->get('/courses')->assertOk()->assertSee('Web Basics');
        $this->get('/courses/'.$course->id)->assertOk();
        $this->get('/courses/'.$course->id.'/edit')->assertOk();
        $data['is_active'] = 0;
        $this->put('/courses/'.$course->id,$data)->assertRedirect('/courses/'.$course->id);
        $this->assertDatabaseHas('courses',['id'=>$course->id,'is_active'=>0]);
        $this->delete('/courses/'.$course->id)->assertRedirect('/courses');
        $this->get('/courses/'.$course->id)->assertNotFound();
    }
    public function test_validation(): void {
        $this->post('/students',[])->assertSessionHasErrors(['name','email','phone']);
        $this->post('/courses',['name'=>'Invalid','duration'=>0,'fee'=>-1,'difficulty'=>'Other','is_active'=>1])->assertSessionHasErrors(['duration','fee','difficulty']);
        $this->assertDatabaseCount('students',0);
        $this->assertDatabaseCount('courses',0);
    }
}
