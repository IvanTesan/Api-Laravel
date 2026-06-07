<?php

namespace Tests\Feature;

use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentApiTest extends TestCase
{
    use RefreshDatabase;

    protected array $apiHeaders = [
        'Accept' => 'application/vnd.api+json',
        'Content-Type' => 'application/vnd.api+json',
    ];

    /**
     * Test list all students.
     */
    public function test_can_list_all_students(): void
    {
        $students = Student::factory()->count(3)->create();

        $response = $this->getJson('/api/students', $this->apiHeaders);

        $response->assertStatus(200)
            ->assertJsonFragment([
                'name' => $students[0]->name,
            ])
            ->assertJsonFragment([
                'name' => $students[1]->name,
            ]);
    }

    /**
     * Test show a single student.
     */
    public function test_can_get_one_student(): void
    {
        $student = Student::factory()->create();

        $response = $this->getJson('/api/students/' . $student->id, $this->apiHeaders);

        $response->assertStatus(200)
            ->assertJsonFragment([
                'name' => $student->name,
            ]);
    }

    /**
     * Test creating a student.
     */
    public function test_can_create_student(): void
    {
        $payload = [
            'name' => 'Pepito de los palotes',
            'email' => 'a@a.com',
            'age' => 21,
        ];

        $response = $this->postJson('/api/students', $payload, $this->apiHeaders);

        $response->assertStatus(201)
            ->assertJsonFragment([
                'name' => 'Pepito de los palotes',
            ]);

        $this->assertDatabaseHas('students', [
            'name' => 'Pepito de los palotes',
            'email' => 'a@a.com',
        ]);
    }

    /**
     * Test creating a student with JSON:API structure.
     */
    public function test_can_create_student_json_api(): void
    {
        $payload = [
            'data' => [
                'type' => 'student',
                'attributes' => [
                    'name' => 'Pepito JSON API',
                    'email' => 'jsonapi@a.com',
                    'age' => 22,
                ]
            ]
        ];

        $response = $this->postJson('/api/students', $payload, $this->apiHeaders);

        $response->assertStatus(201)
            ->assertJsonFragment([
                'name' => 'Pepito JSON API',
            ]);

        $this->assertDatabaseHas('students', [
            'name' => 'Pepito JSON API',
            'email' => 'jsonapi@a.com',
        ]);
    }

    /**
     * Test updating a student.
     */
    public function test_can_update_student(): void
    {
        $student = Student::factory()->create();

        $payload = [
            'name' => 'Nombre updated',
        ];

        $response = $this->patchJson('/api/students/' . $student->id, $payload, $this->apiHeaders);

        $response->assertStatus(200)
            ->assertJsonFragment([
                'name' => 'Nombre updated',
            ]);

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'name' => 'Nombre updated',
        ]);
    }

    /**
     * Test deleting a student.
     */
    public function test_can_delete_student(): void
    {
        $student = Student::factory()->create();

        $response = $this->deleteJson('/api/students/' . $student->id, [], $this->apiHeaders);

        $response->assertStatus(204);

        $this->assertDatabaseMissing('students', [
            'id' => $student->id,
        ]);
    }

    /**
     * Test Accept header validation.
     */
    public function test_invalid_accept_header_returns_406(): void
    {
        $response = $this->getJson('/api/students', [
            'Accept' => 'application/json',
        ]);

        $response->assertStatus(406);
    }

    /**
     * Test Content-Type header validation on POST/PATCH.
     */
    public function test_invalid_content_type_header_returns_415(): void
    {
        $response = $this->postJson('/api/students', [
            'name' => 'Test',
        ], [
            'Accept' => 'application/vnd.api+json',
            'Content-Type' => 'application/json',
        ]);

        $response->assertStatus(415);
    }
}
