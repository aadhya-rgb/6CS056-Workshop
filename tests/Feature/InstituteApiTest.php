<?php
namespace Tests\Feature;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class InstituteApiTest extends TestCase {
    use RefreshDatabase;
    public function test_student_endpoints(): void {
        $this->exerciseResource('students', ['name'=>'Sample','email'=>'sample@example.test','phone'=>'9800000000'], ['name'=>'Changed']);
    }
    public function test_course_endpoints(): void {
        $this->exerciseResource('courses', ['name'=>'Course','duration'=>4,'fee'=>1200,'difficulty'=>'Easy','is_active'=>1], ['fee'=>2000]);
    }
    private function exerciseResource(string $resource,array $data,array $changes): void {
        $path = '/api/'.$resource;
        $this->getJson($path)->assertOk()->assertJsonCount(0,'data');
        $response = $this->postJson($path,$data)->assertCreated();
        $id = $response->json('data.id');
        $this->getJson($path.'/'.$id)->assertOk()->assertJsonPath('data.id',$id);
        $this->putJson($path.'/'.$id,array_replace($data,$changes))->assertOk();
        $this->deleteJson($path.'/'.$id)->assertNoContent();
        $this->getJson($path.'/'.$id)->assertNotFound();
        $this->postJson($path,[])->assertUnprocessable();
    }
}
